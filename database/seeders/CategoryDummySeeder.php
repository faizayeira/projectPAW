<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryDummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name'        => 'Croissant',
            'description' => 'pastry berlapis mentega berbentuk bulan sabit dengan tekstur luar yang renyah 
                        dan bagian dalam yang lembut serta berongga.',
            'is_active'   => true,
        ]);


    }
}
