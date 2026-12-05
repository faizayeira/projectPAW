<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionDummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $promotions = [
            [
                'code' => 'OVENOMA10',
                'name' => 'Diskon 10% OVEnoma',
                'description' => 'Potongan 10% untuk semua roti & pastry artisan dengan minimal pembelian Rp 50.000.',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'minimum_order' => 50000,
                'start_at' => now()->subDays(7),
                'end_at' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'PAGIHANGAT15',
                'name' => 'Promo Pagi Hangat 15%',
                'description' => 'Diskon 15% untuk paket sourdough & croissant minimal Rp 75.000.',
                'discount_type' => 'percentage',
                'discount_value' => 15,
                'minimum_order' => 75000,
                'start_at' => now()->subDays(7),
                'end_at' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'HEMAT15K',
                'name' => 'Potongan Langsung Rp 15.000',
                'description' => 'Potongan harga Rp 15.000 untuk pesanan minimal Rp 100.000.',
                'discount_type' => 'fixed',
                'discount_value' => 15000,
                'minimum_order' => 100000,
                'start_at' => now()->subDays(7),
                'end_at' => now()->addMonths(6),
                'is_active' => true,
            ],
        ];

        foreach ($promotions as $promo) {
            Promotion::updateOrCreate(
                ['code' => $promo['code']],
                $promo
            );
        }
    }
}
