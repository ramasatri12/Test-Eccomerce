<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder Admin dan User
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Regular User',
            'email' => 'user@mail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Seeder Produk
        Product::insert([
            ['name' => 'Laptop ROG', 'description' => 'Laptop Gaming', 'price' => 15000000, 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mouse Logitech', 'description' => 'Mouse Wireless', 'price' => 250000, 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Keyboard Rusak', 'description' => 'Tidak untuk dijual', 'price' => 50000, 'status' => 'inactive', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}