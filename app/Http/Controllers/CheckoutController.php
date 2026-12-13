<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PickupSlot;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\RewardRedemption;
use App\Services\CheckoutService;
use App\Services\LoyaltyService;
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
        private readonly CheckoutService $checkoutService,
        private readonly LoyaltyService $loyaltyService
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
            'reward_redemption_id' => ['nullable', 'integer'],
            'mode' => ['required', Rule::in(['cart', 'direct'])],
            'product_id' => ['required_if:mode,direct', 'nullable', 'integer', 'exists:products,id'],
            'quantity' => ['required_if:mode,direct', 'nullable', 'integer', 'min:1'],
        ]);

        $subtotal = $this->computePreviewSubtotal($request->user(), $validated);
        $promoCode = trim((string) ($validated['promo_code'] ?? ''));
        $rewardRedemptionId = ! empty($validated['reward_redemption_id']) ? (int) $validated['reward_redemption_id'] : null;

        if ($promoCode !== '' && $rewardRedemptionId !== null) {
            $totals = $this->checkoutService->calculateTotals($subtotal, 0.0);

            return response()->json([
                'valid' => false,
                'message' => 'Setiap checkout hanya dapat menggunakan satu kode promo atau satu voucher reward.',
                'totals' => $totals,
                'estimated_points' => $this->loyaltyService->calculatePointsForAmount($totals['net_subtotal']),
            ], 422);
        }

        if ($promoCode === '' && $rewardRedemptionId === null) {
            $totals = $this->checkoutService->calculateTotals($subtotal, 0.0);

            return response()->json([
                'valid' => true,
                'cleared' => true,
                'discount_source' => null,
                'reward_redemption_id' => null,
                'message' => 'Diskon / voucher dihapus.',
                'code' => null,
                'totals' => $totals,
                'estimated_points' => $this->loyaltyService->calculatePointsForAmount($totals['net_subtotal']),
            ]);
        }

        try {
            if ($rewardRedemptionId !== null) {
                $redemption = $this->checkoutService->resolveRewardRedemption($request->user(), $rewardRedemptionId);
                $reward = $redemption->reward;
                $discount = $reward->calculateDiscount($subtotal);
                $totals = $this->checkoutService->calculateTotals($subtotal, $discount);

                return response()->json([
                    'valid' => true,
                    'cleared' => false,
                    'discount_source' => 'voucher',
                    'reward_redemption_id' => $redemption->id,
                    'message' => "Voucher {$reward->name} berhasil diterapkan.",
                    'code' => $reward->name,
                    'discount_label' => $reward->discountLabel(),
                    'totals' => $totals,
                    'estimated_points' => $this->loyaltyService->calculatePointsForAmount($totals['net_subtotal']),
                ]);
            }

            $promotion = $this->checkoutService->resolvePromotion($promoCode, $subtotal);
            $discount = $promotion ? $promotion->calculateDiscount($subtotal) : 0.0;
            $totals = $this->checkoutService->calculateTotals($subtotal, $discount);

            return response()->json([
                'valid' => true,
                'cleared' => false,
                'discount_source' => 'promo',
                'reward_redemption_id' => null,
                'message' => "Promo {$promotion->code} berhasil diterapkan.",
                'code' => $promotion->code,
                'discount_label' => $promotion->discount_type === 'percentage'
                    ? '-' . rtrim(rtrim(number_format((float) $promotion->discount_value, 2, '.', ''), '0'), '.') . '%'
                    : 'Potongan Tetap',
                'totals' => $totals,
                'estimated_points' => $this->loyaltyService->calculatePointsForAmount($totals['net_subtotal']),
            ]);
        } catch (ValidationException $e) {
            $totals = $this->checkoutService->calculateTotals($subtotal, 0.0);

            return response()->json([
                'valid' => false,
                'message' => collect($e->errors())->flatten()->first() ?? 'Promo atau voucher tidak valid.',
                'totals' => $totals,
                'estimated_points' => $this->loyaltyService->calculatePointsForAmount($totals['net_subtotal']),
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
            'reward_redemption_id' => ['nullable', 'integer', 'exists:reward_redemptions,id'],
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
        $order->load(['items.product', 'pickupSlot', 'promotion', 'rewardRedemption.reward', 'payment']);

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
        $order->load(['items.product', 'pickupSlot', 'promotion', 'rewardRedemption.reward', 'payment']);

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
        $order->load(['items.product', 'pickupSlot', 'promotion', 'rewardRedemption.reward', 'payment']);

        if ($order->order_status === 'pending_payment' || $order->order_status === 'expired' || $order->order_status === 'cancelled') {
            return redirect()->route('checkout.payment', $order);
        }

        $taxAmount = $order->tax_amount;
        $netSubtotal = $order->net_subtotal;
        $loyaltySettings = $this->loyaltyService->getSettings();
        $earnedOrderPoints = $this->loyaltyService->earnedPointsForOrder($order);
        $estimatedOrderPoints = $order->order_status === 'completed'
            ? $earnedOrderPoints
            : $this->loyaltyService->estimatePointsForOrder($order);

        return view('checkout.confirmation', compact(
            'order',
            'taxAmount',
            'netSubtotal',
            'loyaltySettings',
            'earnedOrderPoints',
            'estimatedOrderPoints'
        ));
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
        $oldRewardRedemptionId = old('reward_redemption_id');

        $appliedPromo = null;
        $appliedVoucher = null;
        $promoError = null;
        $discountAmount = 0.0;

        if ($oldPromoCode !== '' && $subtotal > 0) {
            try {
                $appliedPromo = $this->checkoutService->resolvePromotion($oldPromoCode, $subtotal);
                $discountAmount = $appliedPromo ? $appliedPromo->calculateDiscount($subtotal) : 0.0;
            } catch (ValidationException $e) {
                $promoError = collect($e->errors())->flatten()->first();
            }
        } elseif (! empty($oldRewardRedemptionId) && $subtotal > 0) {
            try {
                $appliedVoucher = $this->checkoutService->resolveRewardRedemption($request->user(), (int) $oldRewardRedemptionId);
                $discountAmount = $appliedVoucher?->reward?->calculateDiscount($subtotal) ?? 0.0;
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

        $activePromotions = Promotion::query()
            ->where('is_active', true)
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->orderBy('minimum_order')
            ->get();

        $availableVouchers = RewardRedemption::query()
            ->with('reward')
            ->whereHas('loyaltyAccount', fn ($q) => $q->where('user_id', $request->user()->id))
            ->where('status', 'approved')
            ->whereHas('reward', fn ($q) => $q->where('reward_type', 'voucher')->where('discount_value', '>', 0))
            ->latest()
            ->get();

        $activePromosCount = $activePromotions->count() + $availableVouchers->count();

        $loyaltySettings = $this->loyaltyService->getSettings();
        $estimatedPoints = $this->loyaltyService->calculatePointsForAmount($totals['net_subtotal']);

        return view('checkout.index', [
            'mode' => $mode,
            'items' => $items,
            'directProduct' => $directProduct,
            'directQuantity' => $directQuantity,
            'pickupSlots' => $pickupSlots,
            'activePromotions' => $activePromotions,
            'availableVouchers' => $availableVouchers,
            'activePromosCount' => $activePromosCount,
            'appliedPromo' => $appliedPromo,
            'appliedVoucher' => $appliedVoucher,
            'promoCode' => $appliedPromo?->code ?? $oldPromoCode,
            'rewardRedemptionId' => $appliedVoucher?->id,
            'promoError' => $promoError,
            'totals' => $totals,
            'loyaltySettings' => $loyaltySettings,
            'estimatedPoints' => $estimatedPoints,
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
