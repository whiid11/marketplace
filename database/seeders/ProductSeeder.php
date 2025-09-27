<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Store;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stores = Store::all();

        if ($stores->isEmpty()) {
            $this->command->info('No stores found. Please seed the stores table first.');
            return;
        }

        Product::create([
            'name' => 'AZAHRA Kacamata antiradisi Pria Kaca Mata...',
            'price' => 8900,
            'description' => 'Kacamata anti radiasi untuk pria',
            'image' => '1752304362.png',
            'seller_id' => 2,
            'user_id' => 2,
            'quantity' => 100,
            'status' => 'approved',
            'category' => 'Fashion',
            'store_id' => $stores->random()->id,
        ]);

        Product::create([
            'name' => 'Nike Spark Cushioned Crew Running Socks',
            'price' => 390000,
            'description' => 'Kaos kaki lari dari Nike',
            'image' => '1752649071.png',
            'seller_id' => 2,
            'user_id' => 2,
            'quantity' => 50,
            'status' => 'approved',
            'category' => 'Sports',
            'store_id' => $stores->random()->id,
        ]);

        Product::create([
            'name' => 'sepatu boot anak perempuan import leather 998...',
            'price' => 140000,
            'description' => 'Sepatu boot anak perempuan import',
            'image' => '1752649829.png',
            'seller_id' => 2,
            'user_id' => 2,
            'quantity' => 30,
            'status' => 'approved',
            'category' => 'Kids',
            'store_id' => $stores->random()->id,
        ]);

        Product::create([
            'name' => 'COD [Paket Kotak&Lap] - MG822 Kacamata Hitam...',
            'price' => 47999,
            'description' => 'Kacamata hitam model MG822',
            'image' => '1752304362.png',
            'seller_id' => 2,
            'user_id' => 2,
            'quantity' => 75,
            'status' => 'approved',
            'category' => 'Fashion',
            'store_id' => $stores->random()->id,
        ]);

        Product::create([
            'name' => '[COD] OFM C93 C95 kacamata Gaya Wanita...',
            'price' => 7301,
            'description' => 'Kacamata gaya untuk wanita',
            'image' => '1752649071.png',
            'seller_id' => 2,
            'user_id' => 2,
            'quantity' => 120,
            'status' => 'approved',
            'category' => 'Fashion',
            'store_id' => $stores->random()->id,
        ]);

        Product::create([
            'name' => 'kacamata pesta pria wanita lucu unik difoto -...',
            'price' => 20000,
            'description' => 'Kacamata pesta unik untuk pria dan wanita',
            'image' => '1752649829.png',
            'seller_id' => 2,
            'user_id' => 2,
            'quantity' => 200,
            'status' => 'approved',
            'category' => 'Fashion',
            'store_id' => $stores->random()->id,
        ]);

        Product::create([
            'name' => 'Gaming Mouse with RGB',
            'price' => 250000,
            'description' => 'A high-performance gaming mouse with customizable RGB lighting.',
            'image' => '1752650364.png',
            'seller_id' => 2,
            'user_id' => 2,
            'quantity' => 60,
            'status' => 'approved',
            'category' => 'Electronics',
            'store_id' => $stores->random()->id,
        ]);

        Product::create([
            'name' => 'Mechanical Keyboard',
            'price' => 750000,
            'description' => 'A mechanical keyboard with brown switches, perfect for typing and gaming.',
            'image' => '1752650364.png',
            'seller_id' => 2,
            'user_id' => 2,
            'quantity' => 40,
            'status' => 'approved',
            'category' => 'Electronics',
            'store_id' => $stores->random()->id,
        ]);

        Product::create([
            'name' => 'Yoga Mat',
            'price' => 150000,
            'description' => 'A comfortable and non-slip yoga mat.',
            'image' => '1752650364.png',
            'seller_id' => 2,
            'user_id' => 2,
            'quantity' => 80,
            'status' => 'approved',
            'category' => 'Sports',
            'store_id' => $stores->random()->id,
        ]);
    }
}
