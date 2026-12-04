<?php

namespace Database\Seeders;

use App\Models\PickupSlot;
use Illuminate\Database\Seeder;

class PickupSlotDummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $timeWindows = [
            ['start' => '08:30:00', 'end' => '11:00:00', 'capacity' => 15],
            ['start' => '11:00:00', 'end' => '14:00:00', 'capacity' => 15],
            ['start' => '14:00:00', 'end' => '16:00:00', 'capacity' => 12],
            ['start' => '16:00:00', 'end' => '18:00:00', 'capacity' => 12],
        ];

        for ($dayOffset = 0; $dayOffset <= 3; $dayOffset++) {
            $date = now()->addDays($dayOffset)->toDateString();

            foreach ($timeWindows as $window) {
                PickupSlot::firstOrCreate(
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
