<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PickupSlot;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CheckoutService $checkoutService
    ) {
    }

    /**
     * Display the Checkout page sourced from the user's Cart.
     */
    public function index(Request $request): View
    {
        $this->checkoutService->releaseExpiredPendingOrders();

        $user = $request->user();
        $cart = $user->cart()->with('items.product.category')->first();

        $items = collect();
        if ($cart) {
            $items = $cart->items
                ->filter(fn ($item) => $item->product !== null)
                ->map(function ($item) {
                    $product = $item->product;
                    $unitPrice = (float) $product->price;
                    $qty = (int) $item->quantity;

                    return [
                        'product' => $product,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                        'subtotal' => round($unitPrice * $qty, 2),
                        'available_stock' => $product->availableStock(),
                    ];
                })->values();
        }

        return $this->renderCheckoutView($request, 'cart', $items);
    }

    /**
     * Display the Checkout page for Direct Buy of a single product.
     */
    public function direct(Request $request, Product $product): View
    {
        $this->checkoutService->releaseExpiredPendingOrders();

        if (! $product->is_active) {
            abort(404);
        }

        $product->load('category');
        $qty = max(1, (int) $request->query('qty', 1));
        $unitPrice = (float) $product->price;

        $items = collect([[
            'product' => $product,
            'quantity' => $qty,
            'unit_price' => $unitPrice,
            'subtotal' => round($unitPrice * $qty, 2),
            'available_stock' => $product->availableStock(),
        ]]);

        return $this->renderCheckoutView($request, 'direct', $items, $product, $qty);
    }

    /**
     * Validate a promotion code and return updated pricing breakdown.
     */
    public function previewPromo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'promo_code' => ['nullable', 'string', 'max:50'],
            'mode' => ['required', Rule::in(['cart', 'direct'])],
            'product_id' => ['required_if:mode,direct', 'nullable', 'integer', 'exists:products,id'],
            'quantity' => ['required_if:mode,direct', 'nullable', 'integer', 'min:1'],
        ]);

        $subtotal = $this->computePreviewSubtotal($request->user(), $validated);
        $promoCode = trim((string) ($validated['promo_code'] ?? ''));

        if ($promoCode === '') {
            $totals = $this->checkoutService->calculateTotals($subtotal, 0.0);

            return response()->json([
                'valid' => true,
                'cleared' => true,
                'message' => 'Kode promo dihapus.',
                'code' => null,
                'totals' => $totals,
            ]);
        }

        try {
            $promotion = $this->checkoutService->resolvePromotion($promoCode, $subtotal);
            $discount = $promotion ? $promotion->calculateDiscount($subtotal) : 0.0;
            $totals = $this->checkoutService->calculateTotals($subtotal, $discount);

            return response()->json([
                'valid' => true,
                'cleared' => false,
                'message' => "Promo {$promotion->code} berhasil diterapkan.",
                'code' => $promotion->code,
                'discount_label' => $promotion->discount_type === 'percentage'
                    ? '-' . rtrim(rtrim(number_format((float) $promotion->discount_value, 2, '.', ''), '0'), '.') . '%'
                    : 'Potongan Tetap',
                'totals' => $totals,
            ]);
        } catch (ValidationException $e) {
            $totals = $this->checkoutService->calculateTotals($subtotal, 0.0);

            return response()->json([
                'valid' => false,
                'message' => collect($e->errors())->flatten()->first() ?? 'Kode promo tidak valid.',
                'totals' => $totals,
            ], 422);
        }
    }

    /**
     * Store a new order with StockReservation, OrderStatusHistory, and pending QRIS Payment.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'mode' => ['required', Rule::in(['cart', 'direct'])],
            'product_id' => ['required_if:mode,direct', 'nullable', 'integer', 'exists:products,id'],
            'quantity' => ['required_if:mode,direct', 'nullable', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'pickup_slot_id' => ['required', 'integer', 'exists:pickup_slots,id'],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'pickup_slot_id.required' => 'Silakan pilih tanggal dan jam pengambilan pesanan.',
        ]);

        $order = $this->checkoutService->createOrder($user, $validated);

        return redirect()
            ->route('checkout.payment', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran QRIS sebelum batas waktu berakhir.');
    }

    /**
     * Display the interactive QRIS Payment Terminal for a pending order.
     */
    public function payment(Order $order): View|RedirectResponse
    {
        $this->authorizeOrderOwner($order);

        $order = $this->checkoutService->syncOrderPaymentStatus($order);

        if (in_array($order->order_status, ['paid', 'processing', 'ready_for_pickup', 'completed'], true)) {
            return redirect()->route('checkout.confirmation', $order);
        }

        $taxAmount = $order->tax_amount;
        $netSubtotal = $order->net_subtotal;

        return view('checkout.payment', compact('order', 'taxAmount', 'netSubtotal'));
    }

    /**
     * Simulate/confirm QRIS payment completion and redirect to Order Confirmation.
     */
    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrderOwner($order);

        try {
            $confirmedOrder = $this->checkoutService->confirmQrisPayment($order, $request->user());
        } catch (ValidationException $e) {
            return redirect()
                ->route('checkout.payment', $order)
                ->withErrors($e->errors());
        }

        return redirect()
            ->route('checkout.confirmation', $confirmedOrder)
            ->with('success', 'Pembayaran QRIS berhasil diverifikasi!');
    }

    /**
     * Check current QRIS payment status (supports JSON polling or regular refresh).
     */
    public function checkStatus(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $this->authorizeOrderOwner($order);

        $order = $this->checkoutService->syncOrderPaymentStatus($order);

        if ($request->expectsJson()) {
            return response()->json([
                'order_status' => $order->order_status,
                'payment_status' => $order->payment?->status,
                'redirect_url' => in_array($order->order_status, ['paid', 'processing', 'ready_for_pickup', 'completed'], true)
                    ? route('checkout.confirmation', $order)
                    : null,
            ]);
        }

        if (in_array($order->order_status, ['paid', 'processing', 'ready_for_pickup', 'completed'], true)) {
            return redirect()->route('checkout.confirmation', $order);
        }

        $message = $order->order_status === 'expired'
            ? 'Batas waktu pembayaran QRIS telah berakhir.'
            : 'Pembayaran masih menunggu konfirmasi QRIS.';

        return redirect()->route('checkout.payment', $order)->with('status_info', $message);
    }

    /**
     * Display Order Confirmation & Invoice Receipt after payment succeeds.
     */
    public function confirmation(Order $order): View|RedirectResponse
    {
        $this->authorizeOrderOwner($order);

        $order = $this->checkoutService->syncOrderPaymentStatus($order);

        if ($order->order_status === 'pending_payment' || $order->order_status === 'expired' || $order->order_status === 'cancelled') {
            return redirect()->route('checkout.payment', $order);
        }

        $taxAmount = $order->tax_amount;
        $netSubtotal = $order->net_subtotal;

        return view('checkout.confirmation', compact('order', 'taxAmount', 'netSubtotal'));
    }

    private function renderCheckoutView(
        Request $request,
        string $mode,
        Collection $items,
        ?Product $directProduct = null,
        int $directQuantity = 1
    ): View {
        $subtotal = (float) $items->sum('subtotal');
        $oldPromoCode = old('promo_code', (string) $request->query('promo', ''));

        $appliedPromo = null;
        $promoError = null;
        $discountAmount = 0.0;

        if ($oldPromoCode !== '' && $subtotal > 0) {
            try {
                $appliedPromo = $this->checkoutService->resolvePromotion($oldPromoCode, $subtotal);
                $discountAmount = $appliedPromo ? $appliedPromo->calculateDiscount($subtotal) : 0.0;
            } catch (ValidationException $e) {
                $promoError = collect($e->errors())->flatten()->first();
            }
        }

        $totals = $this->checkoutService->calculateTotals($subtotal, $discountAmount);

        $pickupSlots = $this->fetchAvailablePickupSlots();
        if ($pickupSlots->isEmpty()) {
            PickupSlot::ensureUpcomingSlots();
            $pickupSlots = $this->fetchAvailablePickupSlots();
        }

        $activePromosCount = Promotion::query()
            ->where('is_active', true)
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->count();

        return view('checkout.index', [
            'mode' => $mode,
            'items' => $items,
            'directProduct' => $directProduct,
            'directQuantity' => $directQuantity,
            'pickupSlots' => $pickupSlots,
            'activePromosCount' => $activePromosCount,
            'appliedPromo' => $appliedPromo,
            'promoCode' => $appliedPromo?->code ?? $oldPromoCode,
            'promoError' => $promoError,
            'totals' => $totals,
            'user' => $request->user(),
        ]);
    }

    private function fetchAvailablePickupSlots(): Collection
    {
        $nowWib = now('Asia/Jakarta');
        $todayWib = $nowWib->toDateString();
        $currentTimeWib = $nowWib->format('H:i:s');

        return PickupSlot::query()
            ->where('is_active', true)
            ->whereDate('pickup_date', '>=', $todayWib)
            ->orderBy('pickup_date')
            ->orderBy('start_time')
            ->get()
            ->filter(function (PickupSlot $slot) use ($todayWib, $currentTimeWib) {
                if ($slot->pickup_date?->toDateString() === $todayWib && $slot->end_time <= $currentTimeWib) {
                    return false;
                }

                return true;
            })
            ->map(function (PickupSlot $slot) {
                $slot->setAttribute('remaining_capacity', $slot->remainingCapacity());

                return $slot;
            })
            ->filter(fn (PickupSlot $slot) => $slot->remaining_capacity > 0)
            ->values();
    }

    private function computePreviewSubtotal($user, array $validated): float
    {
        if ($validated['mode'] === 'direct') {
            $product = Product::query()->findOrFail($validated['product_id']);
            $qty = max(1, (int) $validated['quantity']);

            return round((float) $product->price * $qty, 2);
        }

        $cart = $user->cart()->with('items.product')->first();
        if (! $cart) {
            return 0.0;
        }

        return (float) $cart->items->sum(function ($item) {
            return $item->product ? round((float) $item->product->price * (int) $item->quantity, 2) : 0.0;
        });
    }

    private function authorizeOrderOwner(Order $order): void
    {
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }
    }
}
