<?php

namespace Database\Seeders;

use App\Models\Reward;
use Illuminate\Database\Seeder;

class RewardDummySeeder extends Seeder
{
    /**
     * Seed default OVEnoma loyalty rewards idempotently.
     */
    public function run(): void
    {
        $rewards = [
            [
                'name' => 'Gratis 1 Canelé de Bordeaux',
                'description' => 'Tukarkan poin untuk 1 pcs Canelé de Bordeaux berkulit karamel renyah (ambil di Bakehouse Senopati).',
                'reward_type' => 'product',
                'discount_type' => null,
                'discount_value' => null,
                'points_required' => 18,
                'stock' => 20,
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Gratis 1 Almond Croissant de Paris',
                'description' => '1 pcs Almond Croissant de Paris hangat dari oven Bakehouse Senopati (ambil di toko).',
                'reward_type' => 'product',
                'discount_type' => null,
                'discount_value' => null,
                'points_required' => 25,
                'stock' => 15,
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Voucher Potongan Rp 15.000',
                'description' => 'Voucher potongan langsung Rp 15.000 yang bisa langsung dipilih pada halaman Checkout.',
                'reward_type' => 'voucher',
                'discount_type' => 'fixed',
                'discount_value' => 15000,
                'points_required' => 30,
                'stock' => 25,
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => '1 Loaf Campagne Sourdough',
                'description' => '1 loaf roti sourdough fermentasi alami 48 jam khas OVEnoma (ambil di toko).',
                'reward_type' => 'product',
                'discount_type' => null,
                'discount_value' => null,
                'points_required' => 45,
                'stock' => 10,
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($rewards as $rewardData) {
            $reward = Reward::firstOrCreate(
                ['name' => $rewardData['name']],
                $rewardData
            );

            if ($reward->reward_type !== $rewardData['reward_type']
                || ($rewardData['reward_type'] === 'voucher' && $reward->discount_value === null)) {
                $reward->update([
                    'reward_type' => $rewardData['reward_type'],
                    'discount_type' => $rewardData['discount_type'],
                    'discount_value' => $rewardData['discount_value'],
                    'description' => $rewardData['description'],
                ]);
            }
        }
    }
}
