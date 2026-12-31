<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Arkana',
                'email' => 'admin@example.com',
                'phone' => '081100001111',
                'address' => 'Jl. Sudirman Kav. 52, SCBD',
                'city' => 'Jakarta Selatan',
                'postal_code' => '12190',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'Arkana Tech Seller',
                'email' => 'seller@example.com',
                'phone' => '081234567890',
                'address' => 'Jl. Braga No. 88',
                'city' => 'Bandung',
                'postal_code' => '40111',
                'password' => Hash::make('password'),
                'role' => 'seller',
                'is_active' => true,
            ],
            [
                'name' => 'Nusantara Style Seller',
                'email' => 'fashion@example.com',
                'phone' => '081298765432',
                'address' => 'Jl. Tunjungan No. 45',
                'city' => 'Surabaya',
                'postal_code' => '60275',
                'password' => Hash::make('password'),
                'role' => 'seller',
                'is_active' => true,
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'buyer@example.com',
                'phone' => '085611223344',
                'address' => 'Jl. Kemang Raya No. 21, Bangka',
                'city' => 'Jakarta Selatan',
                'postal_code' => '12730',
                'password' => Hash::make('password'),
                'role' => 'buyer',
                'is_active' => true,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(['email' => $data['email']], $data);
        }
    }
}
