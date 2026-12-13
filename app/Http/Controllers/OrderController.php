<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CheckoutService;
use App\Services\LoyaltyService;
use App\Services\OrderManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly CheckoutService $checkoutService,
        private readonly OrderManagementService $orderManagementService,
        private readonly LoyaltyService $loyaltyService
    ) {
    }

    /**
     * Display authenticated customer's order history with status filter tabs.
     */
    public function index(Request $request): View
    {
        $this->checkoutService->releaseExpiredPendingOrders();

        $user = $request->user();
        $activeTab = $request->query('status', 'all');

        $baseQuery = Order::query()->where('user_id', $user->id);

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'pending_payment' => (clone $baseQuery)->where('order_status', 'pending_payment')->count(),
            'processing' => (clone $baseQuery)->whereIn('order_status', ['paid', 'processing'])->count(),
            'ready_for_pickup' => (clone $baseQuery)->where('order_status', 'ready_for_pickup')->count(),
            'completed' => (clone $baseQuery)->where('order_status', 'completed')->count(),
            'cancelled' => (clone $baseQuery)->whereIn('order_status', ['cancelled', 'expired'])->count(),
        ];

        $ordersQuery = Order::query()
            ->with(['items.product', 'pickupSlot', 'payment'])
            ->where('user_id', $user->id)
            ->latest();

        match ($activeTab) {
            'pending_payment' => $ordersQuery->where('order_status', 'pending_payment'),
            'processing' => $ordersQuery->whereIn('order_status', ['paid', 'processing']),
            'ready_for_pickup' => $ordersQuery->where('order_status', 'ready_for_pickup'),
            'completed' => $ordersQuery->where('order_status', 'completed'),
            'cancelled' => $ordersQuery->whereIn('order_status', ['cancelled', 'expired']),
            default => null,
        };

        $orders = $ordersQuery->paginate(10)->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'activeTab' => $activeTab,
            'counts' => $counts,
        ]);
    }

    /**
     * Display detailed information and 4-step progress timeline for a customer's order.
     */
    public function show(Order $order): View
    {
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $order = $this->checkoutService->syncOrderPaymentStatus($order);
        $order->load([
            'items.product.category',
            'pickupSlot',
            'promotion',
            'rewardRedemption.reward',
            'payment',
            'statusHistories' => fn ($q) => $q->latest(),
            'statusHistories.changedBy',
            'user',
        ]);

        return view('orders.show', [
            'order' => $order,
            'taxAmount' => $order->tax_amount,
            'netSubtotal' => $order->net_subtotal,
            'loyaltySettings' => $this->loyaltyService->getSettings(),
            'earnedOrderPoints' => $this->loyaltyService->earnedPointsForOrder($order),
            'estimatedOrderPoints' => $this->loyaltyService->estimatePointsForOrder($order),
        ]);
    }

    /**
     * Allow customer to cancel an unpaid (pending_payment) order.
     */
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->orderManagementService->cancelOrder(
                $order,
                $request->user(),
                $validated['reason'] ?? 'Dibatalkan oleh pelanggan.'
            );
        } catch (ValidationException $e) {
            return redirect()
                ->route('orders.show', $order)
                ->withErrors($e->errors());
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibatalkan dan reservasi stok telah dilepaskan.');
    }
}
