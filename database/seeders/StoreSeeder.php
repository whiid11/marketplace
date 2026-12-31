<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $storeProfiles = [
            'seller@example.com' => [
                'name' => 'Arkana Tech Official',
                'slug' => 'arkana-tech-official',
                'description' => 'Pusat gadget, periferal gaming, dan perangkat elektronik bergaransi resmi dengan pengiriman cepat.',
                'city' => 'Bandung',
                'phone' => '081234567890',
                'is_active' => true,
            ],
            'fashion@example.com' => [
                'name' => 'Nusantara Style & Sport',
                'slug' => 'nusantara-style-sport',
                'description' => 'Koleksi fashion modern, kacamata premium, sepatu anak, serta perlengkapan olahraga pilihan.',
                'city' => 'Surabaya',
                'phone' => '081298765432',
                'is_active' => true,
            ],
        ];

        foreach ($storeProfiles as $email => $profile) {
            $seller = User::where('email', $email)->first();
            if ($seller) {
                $store = Store::firstOrNew(['slug' => $profile['slug']]);
                $store->fill($profile);
                $store->user_id = $seller->id;
                $store->save();
            }
        }
    }
}
