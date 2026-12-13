<?php

namespace App\Services;

use App\Models\LoyaltyAccount;
use App\Models\LoyaltyTransaction;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LoyaltyService
{
    public const DEFAULT_MINIMUM_PURCHASE = 10000;
    public const DEFAULT_POINTS_EARNED = 1;

    /**
     * Retrieve active loyalty point settings, falling back to safe defaults when unconfigured.
     */
    public function getSettings(): object
    {
        $default = (object) [
            'minimum_purchase' => self::DEFAULT_MINIMUM_PURCHASE,
            'points_earned' => self::DEFAULT_POINTS_EARNED,
            'is_active' => true,
        ];

        try {
            if (! Schema::hasTable('loyalty_settings')) {
                return $default;
            }

            $row = DB::table('loyalty_settings')->first();
            if (! $row) {
                return $default;
            }

            return (object) [
                'minimum_purchase' => max(1, (int) $row->minimum_purchase),
                'points_earned' => max(1, (int) $row->points_earned),
                'is_active' => (bool) $row->is_active,
            ];
        } catch (\Throwable) {
            return $default;
        }
    }

    /**
     * Calculate earnable loyalty points for an eligible IDR amount (subtotal after discount, before PPN).
     */
    public function calculatePointsForAmount(float $eligibleAmount): int
    {
        $settings = $this->getSettings();
        if (! $settings->is_active || $eligibleAmount <= 0) {
            return 0;
        }

        $multiples = (int) floor($eligibleAmount / $settings->minimum_purchase);

        return max(0, $multiples * $settings->points_earned);
    }

    /**
     * Calculate estimated or recorded loyalty points for an order based on net_subtotal.
     */
    public function estimatePointsForOrder(Order $order): int
    {
        return $this->calculatePointsForAmount($order->net_subtotal);
    }

    /**
     * Return points actually credited in loyalty_transactions for the given order.
     */
    public function earnedPointsForOrder(Order $order): int
    {
        try {
            if (! Schema::hasTable('loyalty_transactions')) {
                return 0;
            }

            return (int) LoyaltyTransaction::query()
                ->where('order_id', $order->id)
                ->where('type', 'earn')
                ->sum('points');
        } catch (\Throwable) {
            return 0;
        }
    }

    /**
     * Credit loyalty points to the customer once when an order reaches 'completed'.
     * Designed to run inside an active database transaction.
     */
    public function awardPointsForCompletedOrder(Order $order): int
    {
        if ($order->order_status !== 'completed' || ! $order->user_id) {
            return 0;
        }

        if (! Schema::hasTable('loyalty_accounts') || ! Schema::hasTable('loyalty_transactions')) {
            return 0;
        }

        $points = $this->calculatePointsForAmount($order->net_subtotal);
        if ($points <= 0) {
            return 0;
        }

        $account = LoyaltyAccount::query()
            ->where('user_id', $order->user_id)
            ->lockForUpdate()
            ->first();

        if (! $account) {
            $account = LoyaltyAccount::create([
                'user_id' => $order->user_id,
                'points_balance' => 0,
            ]);

            $account = LoyaltyAccount::query()
                ->whereKey($account->id)
                ->lockForUpdate()
                ->firstOrFail();
        }

        $alreadyAwarded = LoyaltyTransaction::query()
            ->where('loyalty_account_id', $account->id)
            ->where('order_id', $order->id)
            ->where('type', 'earn')
            ->exists();

        if ($alreadyAwarded) {
            return 0;
        }

        $account->increment('points_balance', $points);

        LoyaltyTransaction::create([
            'loyalty_account_id' => $account->id,
            'order_id' => $order->id,
            'points' => $points,
            'type' => 'earn',
            'description' => "Poin dari pesanan #{$order->order_number}",
        ]);

        return $points;
    }

    /**
     * Resolve displayable image URL for loyalty rewards (URL, public/uploads, or storage).
     */
    public static function resolveImageUrl(?string $imagePath): ?string
    {
        if (! $imagePath) {
            return null;
        }

        if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://') || str_starts_with($imagePath, '/')) {
            return $imagePath;
        }

        if (str_starts_with($imagePath, 'uploads/')) {
            return asset($imagePath);
        }

        return asset('storage/' . ltrim($imagePath, '/'));
    }
}
