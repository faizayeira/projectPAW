<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\PickupSlot;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\RewardRedemption;
use App\Models\StockReservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public const TAX_RATE = 0.11;

    public const PAYMENT_EXPIRY_MINUTES = 15;

    /**
     * Calculate subtotal, discount, net subtotal, 11% PPN (without a DB column), and grand total.
     */
    public function calculateTotals(float $subtotal, float $discountAmount = 0.0): array
    {
        $subtotal = max(0.0, round($subtotal, 2));
        $discount = min($subtotal, max(0.0, round($discountAmount, 2)));
        $netSubtotal = max(0.0, round($subtotal - $discount, 2));
        $taxAmount = round($netSubtotal * self::TAX_RATE);
        $totalAmount = $netSubtotal + $taxAmount;

        return [
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'net_subtotal' => $netSubtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
        ];
    }

    /**
     * Validate and resolve an optional promotion code for a given subtotal.
     *
     * @throws ValidationException
     */
    public function resolvePromotion(?string $promoCode, float $subtotal): ?Promotion
    {
        $normalized = strtoupper(trim((string) $promoCode));
        if ($normalized === '') {
            return null;
        }

        $promotion = Promotion::query()
            ->whereRaw('UPPER(code) = ?', [$normalized])
            ->first();

        if (! $promotion) {
            throw ValidationException::withMessages([
                'promo_code' => 'Kode promo tidak ditemukan.',
            ]);
        }

        if (! $promotion->isCurrentlyActive()) {
            throw ValidationException::withMessages([
                'promo_code' => 'Kode promo sudah tidak aktif atau di luar periode berlaku.',
            ]);
        }

        if ($subtotal < (float) $promotion->minimum_order) {
            $minFormatted = number_format((float) $promotion->minimum_order, 0, ',', '.');
            throw ValidationException::withMessages([
                'promo_code' => "Minimal pembelian untuk promo {$promotion->code} adalah Rp {$minFormatted}.",
            ]);
        }

        return $promotion;
    }

    /**
     * Validate and resolve an optional approved voucher reward redemption for the user.
     *
     * @throws ValidationException
     */
    public function resolveRewardRedemption(User $user, ?int $redemptionId, bool $lockForUpdate = false): ?RewardRedemption
    {
        if (! $redemptionId) {
            return null;
        }

        $query = RewardRedemption::query()->with(['reward', 'loyaltyAccount']);
        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $redemption = $query->whereKey($redemptionId)->first();

        if (! $redemption || $redemption->loyaltyAccount?->user_id !== $user->id) {
            throw ValidationException::withMessages([
                'reward_redemption_id' => 'Voucher reward tidak ditemukan pada akun Anda.',
            ]);
        }

        if ($redemption->status !== 'approved') {
            throw ValidationException::withMessages([
                'reward_redemption_id' => 'Voucher reward sudah dipakai, dibatalkan, atau belum aktif.',
            ]);
        }

        if (! $redemption->reward || ! $redemption->reward->isVoucher()) {
            throw ValidationException::withMessages([
                'reward_redemption_id' => 'Reward yang dipilih bukan voucher potongan Checkout.',
            ]);
        }

        return $redemption;
    }

    /**
     * Restore a voucher redemption back to 'approved' if an order is cancelled or expired.
     */
    public function restoreVoucherIfUsed(Order $order): void
    {
        if (! $order->reward_redemption_id) {
            return;
        }

        $redemption = RewardRedemption::query()
            ->whereKey($order->reward_redemption_id)
            ->lockForUpdate()
            ->first();

        if ($redemption && $redemption->status === 'completed') {
            $redemption->update(['status' => 'approved']);
        }
    }

    /**
     * Expire timed-out pending_payment orders and release their active stock reservations.
     */
    public function releaseExpiredPendingOrders(): int
    {
        $expiredOrders = Order::query()
            ->where('order_status', 'pending_payment')
            ->where('expires_at', '<=', now())
            ->get();

        $count = 0;
        foreach ($expiredOrders as $order) {
            DB::transaction(function () use ($order, &$count) {
                $lockedOrder = Order::query()->whereKey($order->id)->lockForUpdate()->first();
                if (! $lockedOrder || $lockedOrder->order_status !== 'pending_payment' || $lockedOrder->expires_at->isFuture()) {
                    return;
                }

                $this->markOrderExpired($lockedOrder, 'Batas waktu pembayaran QRIS telah berakhir.');
                $count++;
            });
        }

        return $count;
    }

    /**
     * Create an order, order items, stock reservations, initial status history, and pending QRIS payment.
     *
     * @throws ValidationException
     */
    public function createOrder(User $user, array $payload): Order
    {
        $this->releaseExpiredPendingOrders();

        return DB::transaction(function () use ($user, $payload) {
            $user->update([
                'name' => $payload['name'],
                'phone' => $payload['phone'],
                'email' => $payload['email'],
            ]);

            [$requestedItems, $cart] = $this->resolveRequestedItems($user, $payload);

            $productIds = array_keys($requestedItems);
            sort($productIds);

            $lockedProducts = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $orderItemsData = [];
            $subtotal = 0.0;

            foreach ($requestedItems as $productId => $qty) {
                /** @var Product|null $product */
                $product = $lockedProducts->get($productId);
                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu produk tidak ditemukan atau sedang tidak tersedia.',
                    ]);
                }

                $available = $product->availableStock();
                if ($available < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi (tersedia {$available} pcs).",
                    ]);
                }

                $unitPrice = (float) $product->price;
                $lineSubtotal = round($unitPrice * $qty, 2);
                $subtotal += $lineSubtotal;

                $orderItemsData[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $lineSubtotal,
                ];
            }

            /** @var PickupSlot|null $slot */
            $slot = PickupSlot::query()
                ->whereKey($payload['pickup_slot_id'])
                ->lockForUpdate()
                ->first();

            if (! $slot || ! $slot->is_active || $slot->pickup_date->lt(today())) {
                throw ValidationException::withMessages([
                    'pickup_slot_id' => 'Jadwal pengambilan yang dipilih tidak tersedia.',
                ]);
            }

            if ($slot->remainingCapacity() < 1) {
                throw ValidationException::withMessages([
                    'pickup_slot_id' => 'Kapasitas slot pengambilan ini sudah penuh. Silakan pilih jadwal lain.',
                ]);
            }

            $promoCode = trim((string) ($payload['promo_code'] ?? ''));
            $rewardRedemptionId = ! empty($payload['reward_redemption_id']) ? (int) $payload['reward_redemption_id'] : null;

            if ($promoCode !== '' && $rewardRedemptionId !== null) {
                throw ValidationException::withMessages([
                    'promo_code' => 'Setiap checkout hanya dapat menggunakan satu kode promo atau satu voucher reward.',
                ]);
            }

            $promotion = $this->resolvePromotion($promoCode, $subtotal);
            $rewardRedemption = $this->resolveRewardRedemption($user, $rewardRedemptionId, true);
            $discountAmount = $promotion
                ? $promotion->calculateDiscount($subtotal)
                : ($rewardRedemption?->reward?->calculateDiscount($subtotal) ?? 0.0);
            $totals = $this->calculateTotals($subtotal, $discountAmount);

            $now = now();
            $expiresAt = $now->copy()->addMinutes(self::PAYMENT_EXPIRY_MINUTES);
            $orderNumber = $this->generateUniqueOrderNumber();

            $order = Order::create([
                'user_id' => $user->id,
                'pickup_slot_id' => $slot->id,
                'promotion_id' => $promotion?->id,
                'reward_redemption_id' => $rewardRedemption?->id,
                'order_number' => $orderNumber,
                'order_status' => 'pending_payment',
                'subtotal' => $totals['subtotal'],
                'discount_amount' => $totals['discount_amount'],
                'total_amount' => $totals['total_amount'],
                'notes' => $payload['notes'] ?? null,
                'expires_at' => $expiresAt,
            ]);

            if ($rewardRedemption) {
                $rewardRedemption->update(['status' => 'completed']);
            }

            foreach ($orderItemsData as $itemData) {
                /** @var Product $product */
                $product = $itemData['product'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $itemData['unit_price'],
                    'quantity' => $itemData['quantity'],
                    'subtotal' => $itemData['subtotal'],
                ]);

                StockReservation::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $itemData['quantity'],
                    'status' => 'active',
                    'reserved_at' => $now,
                    'expires_at' => $expiresAt,
                ]);
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'changed_by' => $user->id,
                'old_status' => null,
                'new_status' => 'pending_payment',
                'note' => 'Pesanan dibuat melalui Checkout dan menunggu pembayaran QRIS.',
            ]);

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'qris',
                'provider' => 'OVEnoma QRIS Gateway',
                'provider_reference' => 'TRX-QRIS-' . strtoupper(Str::random(8)),
                'qr_code' => $this->buildQrisPayload($orderNumber, (float) $totals['total_amount']),
                'amount' => $totals['total_amount'],
                'status' => 'pending',
                'expired_at' => $expiresAt,
            ]);

            if ($cart) {
                $cart->items()->delete();
            }

            return $order->load(['items.product', 'pickupSlot', 'promotion', 'rewardRedemption.reward', 'payment']);
        });
    }

    /**
     * Confirm QRIS payment, commit stock reservations, deduct product stock, and log history.
     *
     * @throws ValidationException
     */
    public function confirmQrisPayment(Order $order, User $actor): Order
    {
        return DB::transaction(function () use ($order, $actor) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($lockedOrder->order_status, ['paid', 'processing', 'ready_for_pickup', 'completed'], true)) {
                return $lockedOrder->load(['items.product', 'pickupSlot', 'promotion', 'payment']);
            }

            if ($lockedOrder->order_status !== 'pending_payment') {
                throw ValidationException::withMessages([
                    'payment' => 'Pesanan tidak dalam status menunggu pembayaran.',
                ]);
            }

            if ($lockedOrder->expires_at->isPast()) {
                $this->markOrderExpired($lockedOrder, 'Pembayaran ditolak karena melewati batas waktu QRIS.');
                throw ValidationException::withMessages([
                    'payment' => 'Batas waktu transaksi QRIS telah habis. Silakan buat pesanan baru.',
                ]);
            }

            $reservations = $lockedOrder->stockReservations()
                ->where('status', 'active')
                ->orderBy('product_id')
                ->lockForUpdate()
                ->get();

            $productIds = $reservations->pluck('product_id')->unique()->values()->all();
            $lockedProducts = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $now = now();

            foreach ($reservations as $reservation) {
                /** @var Product|null $product */
                $product = $lockedProducts->get($reservation->product_id);
                if (! $product || $product->stock < $reservation->quantity) {
                    throw ValidationException::withMessages([
                        'payment' => 'Stok fisik produk tidak mencukupi untuk menyelesaikan transaksi.',
                    ]);
                }

                $product->decrement('stock', $reservation->quantity);
                $reservation->update([
                    'status' => 'committed',
                    'commited_at' => $now,
                ]);
            }

            $payment = $lockedOrder->payment()->lockForUpdate()->first();
            if ($payment) {
                $payment->update([
                    'status' => 'paid',
                    'paid_at' => $now,
                ]);
            }

            $lockedOrder->update([
                'order_status' => 'paid',
            ]);

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'changed_by' => $actor->id,
                'old_status' => 'pending_payment',
                'new_status' => 'paid',
                'note' => 'Pembayaran QRIS berhasil diverifikasi.',
            ]);

            return $lockedOrder->fresh(['items.product', 'pickupSlot', 'promotion', 'payment', 'user']);
        });
    }

    /**
     * Synchronize order status if payment deadline has elapsed.
     */
    public function syncOrderPaymentStatus(Order $order): Order
    {
        if ($order->order_status === 'pending_payment' && $order->expires_at->isPast()) {
            DB::transaction(function () use ($order) {
                $lockedOrder = Order::query()->whereKey($order->id)->lockForUpdate()->first();
                if ($lockedOrder && $lockedOrder->order_status === 'pending_payment' && $lockedOrder->expires_at->isPast()) {
                    $this->markOrderExpired($lockedOrder, 'Batas waktu pembayaran QRIS telah berakhir.');
                }
            });
        }

        return $order->fresh(['items.product', 'pickupSlot', 'promotion', 'payment', 'user']);
    }

    /**
     * Resolve requested product quantities either from Cart or Direct Buy.
     *
     * @return array{0: array<int, int>, 1: ?\App\Models\Cart}
     *
     * @throws ValidationException
     */
    private function resolveRequestedItems(User $user, array $payload): array
    {
        if (($payload['mode'] ?? 'cart') === 'direct') {
            $productId = (int) ($payload['product_id'] ?? 0);
            $qty = max(1, (int) ($payload['quantity'] ?? 1));

            return [[$productId => $qty], null];
        }

        $cart = $user->cart()->with('items')->first();
        if (! $cart || $cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Keranjang belanja Anda masih kosong.',
            ]);
        }

        $items = [];
        foreach ($cart->items as $cartItem) {
            $items[(int) $cartItem->product_id] = (int) $cartItem->quantity;
        }

        return [$items, $cart];
    }

    private function markOrderExpired(Order $order, string $reason): void
    {
        $now = now();

        $order->update(['order_status' => 'expired']);
        $this->restoreVoucherIfUsed($order);

        $order->stockReservations()
            ->where('status', 'active')
            ->update([
                'status' => 'expired',
                'released_at' => $now,
            ]);

        $order->payments()
            ->where('status', 'pending')
            ->update(['status' => 'expired']);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'changed_by' => null,
            'old_status' => 'pending_payment',
            'new_status' => 'expired',
            'note' => $reason,
        ]);
    }

    private function generateUniqueOrderNumber(): string
    {
        do {
            $candidate = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Order::query()->where('order_number', $candidate)->exists());

        return $candidate;
    }

    private function buildQrisPayload(string $orderNumber, float $amount): string
    {
        $nominal = number_format($amount, 0, '', '');

        return "OVENOMA-QRIS|NMID:ID1020039281092|INV:{$orderNumber}|AMT:{$nominal}";
    }
}
