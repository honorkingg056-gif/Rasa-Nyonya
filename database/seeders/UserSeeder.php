<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Dapur
        User::updateOrCreate(
            ['email' => 'admin@rasanyonya.id'],
            [
                'name' => 'Chef Wijaya (Admin)',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Dapur Pusat Rasa Nyonya Menteng',
            ]
        );

        // 2. Akun Mitra Kurir
        User::updateOrCreate(
            ['email' => 'kurir@rasanyonya.id'],
            [
                'name' => 'Pak Joko Susilo',
                'password' => Hash::make('password123'),
                'role' => 'courier',
                'phone' => '081234567801',
                'address' => 'Pool Kurir Menteng',
                'vehicle' => 'Honda Vario 160 (B 4567 KLA)',
            ]
        );

        // 3. Akun Customer
        User::updateOrCreate(
            ['email' => 'customer@rasanyonya.id'],
            [
                'name' => 'Siti Rahma',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '081298765432',
                'address' => 'Jl. Melati Indah No. 14, Menteng, Jakarta Pusat',
            ]
        );
    }
}