<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@inventory.test',
            'password' => bcrypt('password123'),
            'phone' => '081234567890',
            'role' => 'admin',
            'is_active' => true,
        ]);

        \App\Models\User::create([
            'name' => 'Gudang',
            'email' => 'gudang@inventory.test',
            'password' => bcrypt('password123'),
            'phone' => '081234567891',
            'role' => 'gudang',
            'is_active' => true,
        ]);

        \App\Models\User::create([
            'name' => 'Kasir',
            'email' => 'kasir@inventory.test',
            'password' => bcrypt('password123'),
            'phone' => '081234567892',
            'role' => 'gudang',
            'is_active' => true,
        ]);
    }
}
