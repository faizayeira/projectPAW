<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reward extends Model
{
    protected $fillable = [
        'name',
        'description',
        'reward_type',
        'discount_type',
        'discount_value',
        'points_required',
        'stock',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'points_required' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(RewardRedemption::class);
    }

    public function isVoucher(): bool
    {
        return $this->reward_type === 'voucher' && (float) $this->discount_value > 0;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal <= 0 || ! $this->isVoucher()) {
            return 0.0;
        }

        if ($this->discount_type === 'percentage') {
            $discount = round($subtotal * ((float) $this->discount_value / 100));

            return min($subtotal, max(0.0, $discount));
        }

        return min($subtotal, max(0.0, (float) $this->discount_value));
    }

    public function discountLabel(): string
    {
        if (! $this->isVoucher()) {
            return 'Produk Gratis';
        }

        if ($this->discount_type === 'percentage') {
            return 'Diskon ' . rtrim(rtrim(number_format((float) $this->discount_value, 2, '.', ''), '0'), '.') . '%';
        }

        return 'Potongan Rp ' . number_format((float) $this->discount_value, 0, ',', '.');
    }

    public function imageUrl(): ?string
    {
        return \App\Services\LoyaltyService::resolveImageUrl($this->image);
    }
}
