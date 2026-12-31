<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\ProductStatus;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndCheckoutFlowTest extends TestCase
{
    use RefreshDatabase;

    private function seedProduct(int $stock = 10, float $price = 200000): array
    {
        $seller = User::factory()->seller()->create();
        $store = Store::factory()->create(['user_id' => $seller->id]);
        $category = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik']);

        $product = Product::factory()->create([
            'name' => 'Headphone Studio',
            'price' => $price,
            'quantity' => $stock,
            'sold_count' => 0,
            'status' => ProductStatus::APPROVED->value,
            'category_id' => $category->id,
            'category' => $category->name,
            'user_id' => $seller->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
        ]);

        return [$seller, $store, $product];
    }

    public function test_cart_rejects_negative_and_excess_quantities(): void
    {
        [$seller, $store, $product] = $this->seedProduct(stock: 3);
        $buyer = User::factory()->create();

        $this->actingAs($buyer)
            ->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect();

        $cartItem = CartItem::where('user_id', $buyer->id)->firstOrFail();
        $this->assertSame(2, $cartItem->quantity);

        // Negative quantity must be rejected
        $this->actingAs($buyer)
            ->patch(route('cart.update', $cartItem), ['quantity' => -5])
            ->assertSessionHasErrors('quantity');

        // Quantity exceeding stock must be rejected
        $this->actingAs($buyer)
            ->patch(route('cart.update', $cartItem), ['quantity' => 10])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(2, $cartItem->fresh()->quantity);
    }

    public function test_full_end_to_end_order_voucher_payment_fulfillment_and_verified_review(): void
    {
        [$seller, $store, $product] = $this->seedProduct(stock: 10, price: 300000);
        $buyer = User::factory()->create();
        $otherBuyer = User::factory()->create();

        $voucher = Voucher::create([
            'code' => 'TEST10',
            'name' => 'Diskon 10%',
            'type' => 'percentage',
            'value' => 10,
            'min_purchase' => 100000,
            'max_discount' => 100000,
            'is_active' => true,
        ]);

        // Non-buyer cannot submit a review
        $this->actingAs($buyer)
            ->post(route('reviews.store', $product), ['rating' => 5, 'comment' => 'Belum beli tapi review'])
            ->assertSessionHas('error');
        $this->assertDatabaseCount('reviews', 0);

        // Add 2 items -> subtotal 600.000 (>= 500.000 so regular shipping is FREE), voucher 10% = 60.000 -> total 540.000
        $this->actingAs($buyer)->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2]);

        $response = $this->actingAs($buyer)->post(route('checkout.store'), [
            'recipient_name' => 'Budi Pembeli',
            'recipient_phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 10',
            'shipping_city' => 'Jakarta Selatan',
            'shipping_postal_code' => '12190',
            'shipping_method' => 'regular',
            'payment_method' => PaymentMethod::BANK_TRANSFER->value,
            'voucher_code' => 'TEST10',
        ]);

        $order = Order::with('items')->firstOrFail();
        $response->assertRedirect(route('orders.show', $order));

        $this->assertSame('540000.00', (string) $order->total);
        $this->assertSame('60000.00', (string) $order->discount_amount);
        $this->assertSame('0.00', (string) $order->shipping_cost);
        $this->assertSame(OrderStatus::PENDING_PAYMENT->value, $order->status);
        $this->assertSame(8, $product->fresh()->quantity);
        $this->assertSame(2, $product->fresh()->sold_count);
        $this->assertSame(1, $voucher->fresh()->used_count);
        $this->assertDatabaseCount('cart_items', 0);

        // Authorization check: buyer, seller, and admin can view order; otherBuyer gets 403
        $this->actingAs($buyer)->get(route('orders.show', $order))->assertOk();
        $this->actingAs($buyer)->get(route('orders.invoice', $order))->assertOk();
        $this->actingAs($seller)->get(route('orders.show', $order))->assertOk();
        $this->actingAs($otherBuyer)->get(route('orders.show', $order))->assertForbidden();

        // Buyer confirms simulated payment
        $this->actingAs($buyer)->post(route('orders.pay', $order))->assertRedirect();
        $this->assertSame(OrderStatus::BEING_PACKED->value, $order->fresh()->status);
        $this->assertSame('paid', $order->fresh()->payment_status);

        // Seller ships item with tracking number
        $orderItem = $order->items->first();
        $this->actingAs($seller)
            ->patch(route('seller.orders.updateStatus', $orderItem), [
                'item_status' => OrderStatus::SHIPPED->value,
                'tracking_number' => 'JNE-999888777',
            ])
            ->assertRedirect();

        $this->assertSame(OrderStatus::SHIPPED->value, $order->fresh()->status);
        $this->assertSame('JNE-999888777', $orderItem->fresh()->tracking_number);

        // Buyer confirms delivery -> completes order
        $this->actingAs($buyer)->post(route('orders.confirmDelivery', $order))->assertRedirect();
        $this->assertSame(OrderStatus::COMPLETED->value, $order->fresh()->status);

        // Now buyer CAN submit verified review
        $this->actingAs($buyer)
            ->post(route('reviews.store', $product), [
                'rating' => 5,
                'comment' => 'Produk sangat bagus dan sesuai deskripsi!',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', [
            'user_id' => $buyer->id,
            'product_id' => $product->id,
            'rating' => 5,
            'is_verified_purchase' => true,
        ]);
    }

    public function test_cancelling_order_restores_product_stock(): void
    {
        [$seller, $store, $product] = $this->seedProduct(stock: 5, price: 150000);
        $buyer = User::factory()->create();

        $this->actingAs($buyer)->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 3]);
        $this->actingAs($buyer)->post(route('checkout.store'), [
            'recipient_name' => 'Buyer Cancel',
            'recipient_phone' => '08111111111',
            'shipping_address' => 'Jl. Test 1',
            'shipping_city' => 'Bandung',
            'shipping_method' => 'regular',
            'payment_method' => PaymentMethod::COD->value,
        ]);

        $order = Order::firstOrFail();
        $this->assertSame(2, $product->fresh()->quantity);

        $this->actingAs($buyer)->post(route('orders.cancel', $order))->assertRedirect();

        $this->assertSame(OrderStatus::CANCELLED->value, $order->fresh()->status);
        $this->assertSame(5, $product->fresh()->quantity);
        $this->assertSame(0, $product->fresh()->sold_count);
    }
}
