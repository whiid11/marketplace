<?php

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_cannot_edit_update_or_delete_another_sellers_store_idor(): void
    {
        $sellerA = User::factory()->seller()->create();
        $storeA = Store::factory()->create(['user_id' => $sellerA->id, 'name' => 'Toko A']);

        $sellerB = User::factory()->seller()->create();
        Store::factory()->create(['user_id' => $sellerB->id, 'name' => 'Toko B']);

        $this->actingAs($sellerB)->get(route('seller.stores.edit', $storeA))->assertForbidden();

        $this->actingAs($sellerB)->put(route('seller.stores.update', $storeA), [
            'name' => 'Dibajak',
            'city' => 'Jakarta',
            'user_id' => $sellerB->id,
        ])->assertForbidden();

        $this->actingAs($sellerB)->delete(route('seller.stores.destroy', $storeA))->assertForbidden();

        $this->assertSame('Toko A', $storeA->fresh()->name);
        $this->assertSame($sellerA->id, $storeA->fresh()->user_id);
    }

    public function test_product_creation_sets_store_id_pending_status_blocks_svg_and_preserves_edit_price(): void
    {
        Storage::fake('public');

        $seller = User::factory()->seller()->create();
        $store = Store::factory()->create(['user_id' => $seller->id]);
        $category = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik']);

        // SVG upload must be rejected to prevent Stored XSS
        $svgFile = UploadedFile::fake()->create('xss.svg', 10, 'image/svg+xml');
        $this->actingAs($seller)->post(route('seller.products.store'), [
            'name' => 'Produk SVG',
            'description' => 'Deskripsi produk',
            'price' => '150000',
            'quantity' => 5,
            'category_id' => $category->id,
            'image' => $svgFile,
        ])->assertSessionHasErrors('image');

        // Valid product creation
        $this->actingAs($seller)->post(route('seller.products.store'), [
            'name' => 'Monitor 4K',
            'description' => 'Monitor jernih 27 inci',
            'price' => 'Rp 1.200.000',
            'quantity' => 10,
            'category_id' => $category->id,
        ])->assertRedirect(route('seller.products.index'));

        $product = Product::where('name', 'Monitor 4K')->firstOrFail();
        $this->assertSame($store->id, $product->store_id);
        $this->assertSame(ProductStatus::PENDING->value, $product->status);
        $this->assertSame('1200000.00', (string) $product->price);

        // Editing with decimal string "1200000.00" must NOT multiply price by 100x
        $this->actingAs($seller)->put(route('seller.products.update', $product), [
            'name' => 'Monitor 4K Updated',
            'description' => 'Monitor jernih 27 inci HDR',
            'price' => '1200000.00',
            'quantity' => 12,
            'category_id' => $category->id,
        ])->assertRedirect(route('seller.products.index'));

        $this->assertSame('1200000.00', (string) $product->fresh()->price);
    }

    public function test_admin_moderation_user_suspension_and_role_guards(): void
    {
        $admin = User::factory()->admin()->create();
        $seller = User::factory()->seller()->create();
        $store = Store::factory()->create(['user_id' => $seller->id]);
        $buyer = User::factory()->create();

        $product = Product::factory()->create([
            'status' => ProductStatus::PENDING->value,
            'user_id' => $seller->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
        ]);

        // Buyer cannot access admin or seller panels
        $this->actingAs($buyer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($buyer)->get(route('seller.dashboard'))->assertForbidden();

        // Admin can access all admin pages & moderate product
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.vouchers.index'))->assertOk();

        $this->actingAs($admin)->patch(route('admin.products.reject', $product), [
            'rejection_reason' => 'Foto buram',
        ])->assertRedirect();
        $this->assertSame(ProductStatus::REJECTED->value, $product->fresh()->status);
        $this->assertSame('Foto buram', $product->fresh()->rejection_reason);

        $this->actingAs($admin)->patch(route('admin.products.approve', $product))->assertRedirect();
        $this->assertSame(ProductStatus::APPROVED->value, $product->fresh()->status);

        // Admin suspends buyer -> buyer cannot log in
        $this->actingAs($admin)->patch(route('admin.users.toggleStatus', $buyer))->assertRedirect();
        $this->assertFalse($buyer->fresh()->is_active);

        $this->post('/logout');
        $this->post('/login', [
            'email' => $buyer->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_wishlist_toggle_works_for_authenticated_buyer(): void
    {
        $seller = User::factory()->seller()->create();
        $store = Store::factory()->create(['user_id' => $seller->id]);
        $buyer = User::factory()->create();
        $product = Product::factory()->create([
            'status' => ProductStatus::APPROVED->value,
            'user_id' => $seller->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
        ]);

        $this->actingAs($buyer)->post(route('wishlist.toggle', $product))->assertRedirect();
        $this->assertDatabaseHas('wishlists', ['user_id' => $buyer->id, 'product_id' => $product->id]);

        $this->actingAs($buyer)->get(route('wishlist.index'))->assertOk()->assertSee($product->name);

        $this->actingAs($buyer)->post(route('wishlist.toggle', $product))->assertRedirect();
        $this->assertDatabaseMissing('wishlists', ['user_id' => $buyer->id, 'product_id' => $product->id]);
    }
}
