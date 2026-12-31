<?php

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $techStore = Store::where('slug', 'arkana-tech-official')->first();
        $styleStore = Store::where('slug', 'nusantara-style-sport')->first();

        if (! $techStore || ! $styleStore) {
            return;
        }

        $categories = Category::pluck('id', 'slug');

        $products = [
            [
                'name' => 'iPhone 16 Pro Max 256GB Garansi Resmi',
                'slug' => 'iphone-16-pro-max-256gb-garansi-resmi',
                'description' => 'Layar Super Retina XDR 6,9 inci dengan ProMotion 120Hz, chip A18 Pro, kamera Pro 48MP dengan telefoto 5x, dan bodi titanium kelas dirgantara. Garansi resmi Indonesia 1 tahun.',
                'price' => 21499000,
                'image' => '1753066015.jpg',
                'quantity' => 14,
                'weight_grams' => 550,
                'sold_count' => 38,
                'status' => ProductStatus::APPROVED->value,
                'is_featured' => true,
                'category' => 'Elektronik',
                'category_id' => $categories['elektronik'] ?? null,
                'store' => $techStore,
            ],
            [
                'name' => 'iPad Pro M4 11-Inch Wi-Fi 256GB',
                'slug' => 'ipad-pro-m4-11-inch-wifi-256gb',
                'description' => 'Layar Ultra Retina XDR Tandem OLED super tipis dengan performa chip Apple M4. Ideal untuk ilustrator, editor video, dan produktivitas profesional.',
                'price' => 16999000,
                'image' => '1753072593.jpg',
                'quantity' => 22,
                'weight_grams' => 850,
                'sold_count' => 19,
                'status' => ProductStatus::APPROVED->value,
                'is_featured' => true,
                'category' => 'Elektronik',
                'category_id' => $categories['elektronik'] ?? null,
                'store' => $techStore,
            ],
            [
                'name' => 'Mechanical Keyboard Wireless Tactile Brown Switch',
                'slug' => 'mechanical-keyboard-wireless-tactile-brown',
                'description' => 'Keyboard mekanikal 75% hot-swappable dengan konektivitas tri-mode (Bluetooth 5.1, 2.4GHz, USB-C), keycaps PBT double-shot, dan baterai 4000mAh.',
                'price' => 750000,
                'image' => 'product-keyboard.jpg',
                'quantity' => 40,
                'weight_grams' => 1100,
                'sold_count' => 64,
                'status' => ProductStatus::APPROVED->value,
                'is_featured' => true,
                'category' => 'Elektronik',
                'category_id' => $categories['elektronik'] ?? null,
                'store' => $techStore,
            ],
            [
                'name' => 'Gaming Mouse Ultralight RGB 26.000 DPI',
                'slug' => 'gaming-mouse-ultralight-rgb-26000-dpi',
                'description' => 'Mouse gaming ergonomis berbobot 58 gram dengan sensor optik presisi tinggi, switch optikal 80 juta klik, dan pencahayaan RGB yang dapat dikustomisasi.',
                'price' => 285000,
                'image' => 'product-mouse.jpg',
                'quantity' => 60,
                'weight_grams' => 250,
                'sold_count' => 92,
                'status' => ProductStatus::APPROVED->value,
                'is_featured' => false,
                'category' => 'Elektronik',
                'category_id' => $categories['elektronik'] ?? null,
                'store' => $techStore,
            ],
            [
                'name' => 'Jersey Sepak Bola Home Edition 25/26 Player Issue',
                'slug' => 'jersey-sepak-bola-home-edition-25-26',
                'description' => 'Bahan breathable dry-fit premium yang sejuk dan cepat menyerap keringat. Jahitan rapi dengan detail emblem woven high-definition.',
                'price' => 450000,
                'image' => '1753024894.jpg',
                'quantity' => 55,
                'weight_grams' => 300,
                'sold_count' => 127,
                'status' => ProductStatus::APPROVED->value,
                'is_featured' => true,
                'category' => 'Olahraga',
                'category_id' => $categories['olahraga'] ?? null,
                'store' => $styleStore,
            ],
            [
                'name' => 'Nike Spark Cushioned Crew Running Socks',
                'slug' => 'nike-spark-cushioned-crew-running-socks',
                'description' => 'Kaos kaki lari dengan bantalan ergonomis di telapak kaki, dukungan arch support, dan ventilasi mesh untuk lari jarak jauh.',
                'price' => 390000,
                'image' => '1752649071.png',
                'quantity' => 50,
                'weight_grams' => 150,
                'sold_count' => 45,
                'status' => ProductStatus::APPROVED->value,
                'is_featured' => false,
                'category' => 'Olahraga',
                'category_id' => $categories['olahraga'] ?? null,
                'store' => $styleStore,
            ],
            [
                'name' => 'Matras Yoga Anti-Slip TPE 8mm + Tas Strap',
                'slug' => 'matras-yoga-anti-slip-tpe-8mm',
                'description' => 'Matras yoga ramah lingkungan berbahan TPE dua lapis anti-selip dengan ketebalan 8mm yang empuk melindungi sendi lutut dan siku.',
                'price' => 165000,
                'image' => '1752827312.png',
                'quantity' => 80,
                'weight_grams' => 950,
                'sold_count' => 73,
                'status' => ProductStatus::APPROVED->value,
                'is_featured' => false,
                'category' => 'Olahraga',
                'category_id' => $categories['olahraga'] ?? null,
                'store' => $styleStore,
            ],
            [
                'name' => 'Kacamata Anti Radiasi Blueray Pria & Wanita',
                'slug' => 'kacamata-anti-radiasi-blueray-unisex',
                'description' => 'Melindungi mata dari paparan sinar biru layar komputer dan ponsel. Frame ringan TR90 lentur dan nyaman dipakai seharian.',
                'price' => 89000,
                'image' => '1752304362.png',
                'quantity' => 100,
                'weight_grams' => 150,
                'sold_count' => 210,
                'status' => ProductStatus::APPROVED->value,
                'is_featured' => true,
                'category' => 'Fashion',
                'category_id' => $categories['fashion'] ?? null,
                'store' => $styleStore,
            ],
            [
                'name' => 'Kacamata Hitam Polarized UV400 + Kotak Eksklusif',
                'slug' => 'kacamata-hitam-polarized-uv400',
                'description' => 'Lensa polarized mengurangi silau saat berkendara atau beraktivitas di luar ruangan. Dilengkapi hardcase dan kain microfiber.',
                'price' => 129000,
                'image' => '1752304362.png',
                'quantity' => 75,
                'weight_grams' => 200,
                'sold_count' => 84,
                'status' => ProductStatus::APPROVED->value,
                'is_featured' => false,
                'category' => 'Fashion',
                'category_id' => $categories['fashion'] ?? null,
                'store' => $styleStore,
            ],
            [
                'name' => 'Sepatu Boot Anak Perempuan Kulit Sintetis Import',
                'slug' => 'sepatu-boot-anak-perempuan-kulit-import',
                'description' => 'Sepatu boot anak stylish berbahan kulit sintetis lembut dengan sol karet anti-licin dan ritsleting samping yang mudah dipakai.',
                'price' => 149000,
                'image' => '1752649829.png',
                'quantity' => 30,
                'weight_grams' => 500,
                'sold_count' => 51,
                'status' => ProductStatus::APPROVED->value,
                'is_featured' => false,
                'category' => 'Anak & Bayi',
                'category_id' => $categories['anak-bayi'] ?? null,
                'store' => $styleStore,
            ],
            [
                'name' => 'Lampu Meja LED Minimalis Touch Dimmer',
                'slug' => 'lampu-meja-led-minimalis-touch-dimmer',
                'description' => 'Lampu meja belajar dan kerja dengan 3 mode warna cahaya (Warm, Natural, Cool White) serta pengatur kecerahan sentuh hemat energi.',
                'price' => 195000,
                'image' => '1752920981.png',
                'quantity' => 35,
                'weight_grams' => 600,
                'sold_count' => 29,
                'status' => ProductStatus::APPROVED->value,
                'is_featured' => false,
                'category' => 'Rumah Tangga',
                'category_id' => $categories['rumah-tangga'] ?? null,
                'store' => $techStore,
            ],
            [
                'name' => 'Headphone Studio ANC Wireless (Menunggu Moderasi)',
                'slug' => 'headphone-studio-anc-wireless-pending',
                'description' => 'Headphone over-ear dengan Active Noise Cancellation hingga 42dB dan daya tahan baterai 50 jam. Contoh produk baru yang menunggu persetujuan admin.',
                'price' => 1250000,
                'image' => '1752921819.png',
                'quantity' => 18,
                'weight_grams' => 450,
                'sold_count' => 0,
                'status' => ProductStatus::PENDING->value,
                'is_featured' => false,
                'category' => 'Elektronik',
                'category_id' => $categories['elektronik'] ?? null,
                'store' => $techStore,
            ],
        ];

        foreach ($products as $item) {
            $store = $item['store'];
            unset($item['store']);

            Product::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'store_id' => $store->id,
                    'seller_id' => $store->user_id,
                    'user_id' => $store->user_id,
                ])
            );
        }
    }
}
