<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'icon' => 'cpu', 'description' => 'Smartphone, laptop, aksesori komputer, dan gadget terbaru'],
            ['name' => 'Fashion', 'slug' => 'fashion', 'icon' => 'shirt', 'description' => 'Pakaian, kacamata, sepatu, dan aksesori gaya terkini'],
            ['name' => 'Olahraga', 'slug' => 'olahraga', 'icon' => 'trophy', 'description' => 'Perlengkapan lari, fitness, yoga, dan jersey olahraga'],
            ['name' => 'Rumah Tangga', 'slug' => 'rumah-tangga', 'icon' => 'home', 'description' => 'Dekorasi, peralatan dapur, dan perlengkapan hunian nyaman'],
            ['name' => 'Anak & Bayi', 'slug' => 'anak-bayi', 'icon' => 'sparkles', 'description' => 'Sepatu, pakaian, dan perlengkapan terbaik untuk buah hati'],
            ['name' => 'Buku & Hobi', 'slug' => 'buku-hobi', 'icon' => 'book', 'description' => 'Buku bacaan, koleksi, dan perlengkapan hobi kreatif'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
