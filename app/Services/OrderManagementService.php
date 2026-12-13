<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderManagementService
{
    public function __construct(
        private readonly CheckoutService $checkoutService,
        private readonly LoyaltyService $loyaltyService
    ) {
    }

    /**
     * Allowed next statuses for admin transitions.
     *
     * @return array<int, string>
     */
    public function allowedAdminTransitions(string $currentStatus): array
    {
        return match ($currentStatus) {
            'pending_payment' => ['paid', 'cancelled'],
            'paid' => ['processing', 'cancelled'],
            'processing' => ['ready_for_pickup', 'cancelled'],
            'ready_for_pickup' => ['completed', 'cancelled'],
            default => [],
        };
    }

    /**
     * Transition an order to a new status on behalf of an admin.
     *
     * @throws ValidationException
     */
    public function updateStatusByAdmin(Order $order, string $targetStatus, User $admin, ?string $note = null): Order
    {
        $this->checkoutService->syncOrderPaymentStatus($order);
        $order->refresh();

        $allowed = $this->allowedAdminTransitions($order->order_status);
        if (! in_array($targetStatus, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => "Transisi status dari '{$order->order_status}' ke '{$targetStatus}' tidak diizinkan.",
            ]);
        }

        if ($targetStatus === 'paid') {
            return $this->checkoutService->confirmQrisPayment($order, $admin);
        }

        if ($targetStatus === 'cancelled') {
            return $this->cancelOrder($order, $admin, $note ?: 'Pesanan dibatalkan oleh admin.');
        }

        return DB::transaction(function () use ($order, $targetStatus, $admin, $note) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $lockedOrder->order_status;
            if (! in_array($targetStatus, $this->allowedAdminTransitions($oldStatus), true)) {
                throw ValidationException::withMessages([
                    'status' => "Transisi status dari '{$oldStatus}' ke '{$targetStatus}' tidak valid.",
                ]);
            }

            $lockedOrder->update(['order_status' => $targetStatus]);

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'changed_by' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => $targetStatus,
                'note' => $note ?: $this->defaultTransitionNote($targetStatus),
            ]);

            if ($targetStatus === 'completed') {
                $this->loyaltyService->awardPointsForCompletedOrder($lockedOrder);
            }

            return $lockedOrder->fresh(['items.product', 'pickupSlot', 'promotion', 'payment', 'statusHistories.changedBy', 'user']);
        });
    }

    /**
     * Cancel an order, release/restore stock, record refund if already paid, and log status history.
     *
     * @throws ValidationException
     */
    public function cancelOrder(Order $order, User $actor, ?string $reason = null): Order
    {
        $this->checkoutService->syncOrderPaymentStatus($order);

        return DB::transaction(function () use ($order, $actor, $reason) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $lockedOrder->order_status;
            $cancellable = ['pending_payment', 'paid', 'processing', 'ready_for_pickup'];
            if (! in_array($oldStatus, $cancellable, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan dengan status saat ini tidak dapat dibatalkan.',
                ]);
            }

            if ($actor->role !== 'admin' && $oldStatus !== 'pending_payment') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan yang sudah dibayar hanya dapat dibatalkan melalui admin toko.',
                ]);
            }

            $now = now();
            $wasPaid = in_array($oldStatus, ['paid', 'processing', 'ready_for_pickup'], true);

            if ($wasPaid) {
                $committedReservations = $lockedOrder->stockReservations()
                    ->where('status', 'committed')
                    ->orderBy('product_id')
                    ->lockForUpdate()
                    ->get();

                $productIds = $committedReservations->pluck('product_id')->unique()->values()->all();
                $lockedProducts = Product::query()
                    ->whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($committedReservations as $reservation) {
                    $product = $lockedProducts->get($reservation->product_id);
                    if ($product) {
                        $product->increment('stock', $reservation->quantity);
                    }
                    $reservation->update([
                        'status' => 'released',
                        'released_at' => $now,
                    ]);
                }

                $lockedOrder->payments()
                    ->where('status', 'paid')
                    ->update(['status' => 'refunded']);

                Refund::create([
                    'order_id' => $lockedOrder->id,
                    'amount' => $lockedOrder->total_amount,
                    'reason' => $reason ?: 'Pesanan dibatalkan setelah pembayaran.',
                    'status' => 'completed',
                    'processed_by' => $actor->id,
                    'processed_at' => $now,
                ]);
            } else {
                $lockedOrder->stockReservations()
                    ->where('status', 'active')
                    ->update([
                        'status' => 'released',
                        'released_at' => $now,
                    ]);

                $lockedOrder->payments()
                    ->where('status', 'pending')
                    ->update(['status' => 'failed']);
            }

            $lockedOrder->update(['order_status' => 'cancelled']);
            $this->checkoutService->restoreVoucherIfUsed($lockedOrder);

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'changed_by' => $actor->id,
                'old_status' => $oldStatus,
                'new_status' => 'cancelled',
                'note' => $reason ?: 'Pesanan dibatalkan.',
            ]);

            return $lockedOrder->fresh(['items.product', 'pickupSlot', 'promotion', 'payment', 'refunds', 'statusHistories.changedBy', 'user']);
        });
    }

    private function defaultTransitionNote(string $targetStatus): string
    {
        return match ($targetStatus) {
            'processing' => 'Pesanan masuk ke antrean oven / sedang dipanggang.',
            'ready_for_pickup' => 'Pesanan matang dan siap diambil di Bakehouse Senopati.',
            'completed' => 'Pesanan telah diambil oleh pelanggan (selesai).',
            default => "Status pesanan diperbarui ke {$targetStatus}.",
        };
    }
}
