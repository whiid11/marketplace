<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            UserSeeder::class,
            StoreSeeder::class,
            ProductSeeder::class,
            VoucherSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
