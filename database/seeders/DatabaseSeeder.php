<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\Courier;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        $userAdmin = User::create([
            'email' => 'admin@rasanyonya.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        Admin::create([
            'user_id' => $userAdmin->id_user,
            'employee_id' => 'ADM-001',
            'name' => 'Risa Adelia',
            'phone' => '081234567890',
            'position' => 'Admin Operasional',
        ]);

        // 2. Akun Customer
        $userCust = User::create([
            'email' => 'customer@rasanyonya.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);
        Customer::create([
            'user_id' => $userCust->id_user,
            'name' => ' Afni Customer',
            'phone' => '089876543210',
            'address' => 'Jl. biola No. 10, Tangerang',
        ]);

        // 3. Akun Kurir
        $userCourier = User::create([
            'email' => 'courier@rasanyonya.com',
            'password' => Hash::make('password'),
            'role' => 'courier',
        ]);
        Courier::create([
            'user_id' => $userCourier->id_user,
            'name' => 'Budi Kurir',
            'phone' => '087711223344',
            'vehicle' => 'Honda Vario - B 1234 CD',
            'pool_address' => 'Pangkalan Dapur Pusat Rasa Nyonya',
        ]);

        // 4. Sample Menu
        Menu::create([
            'code' => 'BOX-01',
            'name' => 'Paket Nasi Box Ayam Bakar Madu',
            'category' => 'box',
            'price' => 35000,
            'description' => 'Ayam bakar madu, tahu tempe, sambal terasi, lalapan.',
            'min_order' => 5,
            'is_active' => 1,
        ]);
    }
}