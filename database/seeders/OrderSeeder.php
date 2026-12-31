<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $buyer = User::where('email', 'buyer@example.com')->first();
        $keyboard = Product::where('slug', 'mechanical-keyboard-wireless-tactile-brown')->first();
        $jersey = Product::where('slug', 'jersey-sepak-bola-home-edition-25-26')->first();
        $glasses = Product::where('slug', 'kacamata-anti-radiasi-blueray-unisex')->first();

        if (! $buyer || ! $keyboard || ! $jersey || ! $glasses) {
            return;
        }

        // Completed order so buyer already has verified reviews & real seller sales
        $completedOrder = Order::updateOrCreate(
            ['order_number' => 'ARK-20261220-DEMO01'],
            [
                'user_id' => $buyer->id,
                'subtotal' => 1200000,
                'shipping_cost' => 0,
                'discount_amount' => 0,
                'total' => 1200000,
                'status' => OrderStatus::COMPLETED->value,
                'payment_method' => PaymentMethod::BANK_TRANSFER->value,
                'payment_status' => 'paid',
                'paid_at' => now()->subDays(5),
                'completed_at' => now()->subDays(2),
                'recipient_name' => $buyer->name,
                'recipient_phone' => $buyer->phone,
                'shipping_address' => $buyer->address,
                'shipping_city' => $buyer->city,
                'shipping_postal_code' => $buyer->postal_code,
                'shipping_method' => 'regular',
                'tracking_number' => 'JNE-ARK88291033',
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $completedOrder->id, 'product_id' => $keyboard->id],
            [
                'store_id' => $keyboard->store_id,
                'product_name' => $keyboard->name,
                'product_image' => $keyboard->image,
                'unit_price' => $keyboard->price,
                'quantity' => 1,
                'subtotal' => $keyboard->price,
                'item_status' => OrderStatus::COMPLETED->value,
                'tracking_number' => 'JNE-ARK88291033',
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $completedOrder->id, 'product_id' => $jersey->id],
            [
                'store_id' => $jersey->store_id,
                'product_name' => $jersey->name,
                'product_image' => $jersey->image,
                'unit_price' => $jersey->price,
                'quantity' => 1,
                'subtotal' => $jersey->price,
                'item_status' => OrderStatus::COMPLETED->value,
                'tracking_number' => 'SICEPAT-99401288',
            ]
        );

        // Active order waiting for seller to pack/ship
        $activeOrder = Order::updateOrCreate(
            ['order_number' => 'ARK-20261230-DEMO02'],
            [
                'user_id' => $buyer->id,
                'subtotal' => 178000,
                'shipping_cost' => 15000,
                'discount_amount' => 0,
                'total' => 193000,
                'status' => OrderStatus::BEING_PACKED->value,
                'payment_method' => PaymentMethod::EWALLET->value,
                'payment_status' => 'paid',
                'paid_at' => now()->subHours(6),
                'recipient_name' => $buyer->name,
                'recipient_phone' => $buyer->phone,
                'shipping_address' => $buyer->address,
                'shipping_city' => $buyer->city,
                'shipping_postal_code' => $buyer->postal_code,
                'shipping_method' => 'regular',
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $activeOrder->id, 'product_id' => $glasses->id],
            [
                'store_id' => $glasses->store_id,
                'product_name' => $glasses->name,
                'product_image' => $glasses->image,
                'unit_price' => $glasses->price,
                'quantity' => 2,
                'subtotal' => $glasses->price * 2,
                'item_status' => OrderStatus::BEING_PACKED->value,
            ]
        );

        // Verified reviews from the completed order
        Review::updateOrCreate(
            ['user_id' => $buyer->id, 'product_id' => $keyboard->id],
            [
                'rating' => 5,
                'comment' => 'Build quality mantap, feel ketikan brown switch empuk banget dan koneksi wireless super stabil!',
                'is_verified_purchase' => true,
            ]
        );

        Review::updateOrCreate(
            ['user_id' => $buyer->id, 'product_id' => $jersey->id],
            [
                'rating' => 5,
                'comment' => 'Bahan adem, jahitan rapi, pengiriman ke Jakarta cepat sekali. Recommended seller!',
                'is_verified_purchase' => true,
            ]
        );
    }
}
