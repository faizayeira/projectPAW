<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserDummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Ovenoma',
            'email' => 'admin@ovenoma.test',
            'phone' => '081234567890',
            'password' => 'password123', 
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Budi Customer',
            'email' => 'budi@gmail.com',
            'phone' => '089876543210',
            'password' => 'password123',
            'role' => 'customer',
        ]);
    }
}
