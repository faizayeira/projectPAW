<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyTransaction extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'loyalty_account_id',
        'order_id',
        'reward_redemption_id',
        'points',
        'type',
        'description',
    ];

    public function loyaltyAccount()
    {
        return $this->belongsTo(LoyaltyAccount::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}