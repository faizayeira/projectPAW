<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Services\CheckoutService;
use App\Services\OrderManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly CheckoutService $checkoutService,
        private readonly OrderManagementService $orderManagementService
    ) {
    }

    /**
     * Display Admin Order Management console with operational metrics, filters, and order list.
     */
    public function index(Request $request): View
    {
        $this->checkoutService->releaseExpiredPendingOrders();

        $activeTab = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));
        $pickupDate = $request->query('pickup_date');
        $pickupSlotId = $request->query('pickup_slot_id');

        $counts = [
            'all' => Order::query()->count(),
            'pending_payment' => Order::query()->where('order_status', 'pending_payment')->count(),
            'paid' => Order::query()->where('order_status', 'paid')->count(),
            'processing' => Order::query()->where('order_status', 'processing')->count(),
            'ready_for_pickup' => Order::query()->where('order_status', 'ready_for_pickup')->count(),
            'completed' => Order::query()->where('order_status', 'completed')->count(),
            'cancelled' => Order::query()->whereIn('order_status', ['cancelled', 'expired'])->count(),
        ];

        $todayOvenQueue = Order::query()
            ->whereDate('created_at', today())
            ->whereIn('order_status', ['paid', 'processing'])
            ->count();

        $readyPickupCount = Order::query()
            ->where('order_status', 'ready_for_pickup')
            ->count();

        $totalNonExpired = Order::query()->whereNotIn('order_status', ['expired'])->count();
        $paidTotalCount = Order::query()
            ->whereIn('order_status', ['paid', 'processing', 'ready_for_pickup', 'completed'])
            ->count();

        $qrisSettlementRate = $totalNonExpired > 0
            ? round(($paidTotalCount / $totalNonExpired) * 100, 1)
            : 0.0;

        $totalRevenue = (float) Order::query()
            ->whereIn('order_status', ['paid', 'processing', 'ready_for_pickup', 'completed'])
            ->sum('total_amount');

        $ordersQuery = Order::query()
            ->with(['user', 'pickupSlot', 'items', 'payment'])
            ->latest();

        match ($activeTab) {
            'pending_payment' => $ordersQuery->where('order_status', 'pending_payment'),
            'paid' => $ordersQuery->where('order_status', 'paid'),
            'processing' => $ordersQuery->where('order_status', 'processing'),
            'ready_for_pickup' => $ordersQuery->where('order_status', 'ready_for_pickup'),
            'completed' => $ordersQuery->where('order_status', 'completed'),
            'cancelled' => $ordersQuery->whereIn('order_status', ['cancelled', 'expired']),
            default => null,
        };

        if ($search !== '') {
            $ordersQuery->where(function ($query) use ($search) {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($pickupDate) {
            $ordersQuery->whereHas('pickupSlot', fn ($slotQuery) => $slotQuery->whereDate('pickup_date', $pickupDate));
        }

        if ($pickupSlotId) {
            $ordersQuery->where('pickup_slot_id', $pickupSlotId);
        }

        $orders = $ordersQuery->paginate(10)->withQueryString();

        $selectedOrder = null;
        if ($request->filled('order')) {
            $selectedOrder = Order::query()
                ->with(['user', 'pickupSlot', 'promotion', 'items', 'payment', 'statusHistories.changedBy', 'refunds'])
                ->find($request->query('order'));
        } elseif ($orders->isNotEmpty()) {
            $selectedOrder = Order::query()
                ->with(['user', 'pickupSlot', 'promotion', 'items', 'payment', 'statusHistories.changedBy', 'refunds'])
                ->find($orders->first()->id);
        }

        $pickupSlots = PickupSlot::query()
            ->orderByDesc('pickup_date')
            ->orderBy('start_time')
            ->limit(24)
            ->get();

        return view('admin.orders.index', [
            'orders' => $orders,
            'selectedOrder' => $selectedOrder,
            'activeTab' => $activeTab,
            'counts' => $counts,
            'search' => $search,
            'pickupDate' => $pickupDate,
            'pickupSlotId' => $pickupSlotId,
            'pickupSlots' => $pickupSlots,
            'metrics' => [
                'today_oven_queue' => $todayOvenQueue,
                'ready_pickup_count' => $readyPickupCount,
                'qris_settlement_rate' => $qrisSettlementRate,
                'total_revenue' => $totalRevenue,
            ],
            'allowedTransitions' => $selectedOrder
                ? $this->orderManagementService->allowedAdminTransitions($selectedOrder->order_status)
                : [],
        ]);
    }

    /**
     * Display dedicated detail view for a single order in Admin console.
     */
    public function show(Order $order): View
    {
        $order = $this->checkoutService->syncOrderPaymentStatus($order);
        $order->load([
            'user',
            'pickupSlot',
            'promotion',
            'items.product',
            'payment',
            'refunds.processedBy',
            'statusHistories' => fn ($q) => $q->latest(),
            'statusHistories.changedBy',
        ]);

        return view('admin.orders.show', [
            'order' => $order,
            'taxAmount' => $order->tax_amount,
            'netSubtotal' => $order->net_subtotal,
            'allowedTransitions' => $this->orderManagementService->allowedAdminTransitions($order->order_status),
        ]);
    }

    /**
     * Update an order's operational status from Admin console.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['paid', 'processing', 'ready_for_pickup', 'completed', 'cancelled'])],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->orderManagementService->updateStatusByAdmin(
                $order,
                $validated['status'],
                $request->user(),
                $validated['note'] ?? null
            );
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('success', "Status pesanan #{$order->order_number} berhasil diperbarui.");
    }
}
