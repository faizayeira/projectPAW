<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'discount_type',
        'discount_value',
        'minimum_order',
        'start_at',
        'end_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'minimum_order' => 'decimal:2',
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isCurrentlyActive(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = now();

        return $now->greaterThanOrEqualTo($this->start_at)
            && $now->lessThanOrEqualTo($this->end_at);
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal <= 0 || ! $this->isCurrentlyActive()) {
            return 0.0;
        }

        if ($subtotal < (float) $this->minimum_order) {
            return 0.0;
        }

        if ($this->discount_type === 'percentage') {
            $discount = round($subtotal * ((float) $this->discount_value / 100));

            return min($subtotal, max(0.0, $discount));
        }

        return min($subtotal, max(0.0, (float) $this->discount_value));
    }
}
