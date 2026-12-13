<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'pickup_slot_id', 'promotion_id', 'reward_redemption_id', 'order_number',
        'order_status', 'subtotal', 'discount_amount', 'total_amount',
        'notes', 'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pickupSlot()
    {
        return $this->belongsTo(PickupSlot::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function rewardRedemption()
    {
        return $this->belongsTo(RewardRedemption::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function stockReservations()
    {
        return $this->hasMany(StockReservation::class);
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    public function loyaltyTransactions()
    {
        return $this->hasMany(LoyaltyTransaction::class);
    }

    /**
     * Subtotal after discount before 11% PPN.
     */
    public function getNetSubtotalAttribute(): float
    {
        return max(0.0, (float) $this->subtotal - (float) $this->discount_amount);
    }

    /**
     * Deterministic 11% PPN derived without requiring a dedicated database column.
     */
    public function getTaxAmountAttribute(): float
    {
        return max(0.0, round((float) $this->total_amount - $this->net_subtotal, 2));
    }

    public function discountLabel(): string
    {
        if ($this->promotion) {
            return "Diskon Promo ({$this->promotion->code})";
        }

        if ($this->rewardRedemption?->reward) {
            return "Voucher Loyalty ({$this->rewardRedemption->reward->name})";
        }

        return 'Diskon / Potongan';
    }
}
