<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductDummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'category_id'   => 1,
            'name'          => 'Almond Croissant de Paris',
            'description'   => 'Croissant mentega dengan isian almond',
            'composition'   => 'Tepung, mentega, almond, gula',
            'price'         => 38000,
            'stock'         => 25,
            'image'         => null,
            'is_active'     => true,
        ]);
    }
}
