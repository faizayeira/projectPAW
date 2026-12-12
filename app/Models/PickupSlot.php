<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PickupSlot extends Model
{
    protected $fillable = [
        'pickup_date',
        'start_time',
        'end_time',
        'capacity',
        'is_active',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'capacity' => 'integer',
        'is_active' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Count active orders occupying this slot (ignoring cancelled, expired, or timed-out pending orders).
     */
    public function usedCapacity(): int
    {
        return $this->orders()
            ->whereNotIn('order_status', ['cancelled', 'expired'])
            ->where(function ($query) {
                $query->where('order_status', '!=', 'pending_payment')
                    ->orWhere('expires_at', '>', now());
            })
            ->count();
    }

    public function remainingCapacity(): int
    {
        return max(0, $this->capacity - $this->usedCapacity());
    }

    public function formattedTimeRange(): string
    {
        $start = substr((string) $this->start_time, 0, 5);
        $end = substr((string) $this->end_time, 0, 5);

        return "{$start} - {$end} WIB";
    }

    /**
     * Ensure default daily pickup slots exist from today (WIB) through the next $days days.
     */
    public static function ensureUpcomingSlots(int $days = 3): void
    {
        $timeWindows = [
            ['start' => '08:30:00', 'end' => '11:00:00', 'capacity' => 15],
            ['start' => '11:00:00', 'end' => '14:00:00', 'capacity' => 15],
            ['start' => '14:00:00', 'end' => '16:00:00', 'capacity' => 12],
            ['start' => '16:00:00', 'end' => '18:00:00', 'capacity' => 12],
        ];

        $baseDate = now('Asia/Jakarta')->startOfDay();

        for ($dayOffset = 0; $dayOffset <= $days; $dayOffset++) {
            $date = $baseDate->copy()->addDays($dayOffset)->toDateString();

            foreach ($timeWindows as $window) {
                static::firstOrCreate(
                    [
                        'pickup_date' => $date,
                        'start_time' => $window['start'],
                        'end_time' => $window['end'],
                    ],
                    [
                        'capacity' => $window['capacity'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
