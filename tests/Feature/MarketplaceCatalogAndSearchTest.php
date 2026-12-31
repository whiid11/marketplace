<?php

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceCatalogAndSearchTest extends TestCase
{
    use RefreshDatabase;

    private function createSellerWithStore(): array
    {
        $seller = User::factory()->seller()->create();
        $store = Store::factory()->create(['user_id' => $seller->id, 'name' => 'Toko Uji Resmi', 'slug' => 'toko-uji-resmi']);

        return [$seller, $store];
    }

    public function test_homepage_and_catalog_only_display_approved_products(): void
    {
        [$seller, $store] = $this->createSellerWithStore();
        $category = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik']);

        $approved = Product::factory()->create([
            'name' => 'Laptop Pro Disetujui',
            'status' => ProductStatus::APPROVED->value,
            'category_id' => $category->id,
            'category' => $category->name,
            'user_id' => $seller->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
        ]);

        $pending = Product::factory()->create([
            'name' => 'Gadget Rahasia Pending',
            'status' => ProductStatus::PENDING->value,
            'category_id' => $category->id,
            'category' => $category->name,
            'user_id' => $seller->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee($approved->name)
            ->assertDontSee($pending->name);

        $this->get('/catalog')
            ->assertOk()
            ->assertSee($approved->name)
            ->assertDontSee($pending->name);

        // Pending product cannot be viewed publicly
        $this->get(route('catalog.show', $pending))->assertNotFound();

        // Owner seller can preview their pending product
        $this->actingAs($seller)->get(route('catalog.show', $pending))->assertOk();
    }

    public function test_search_returns_multiple_paginated_results_without_crashing(): void
    {
        [$seller, $store] = $this->createSellerWithStore();

        Product::factory()->create([
            'name' => 'Keyboard Gaming Merah',
            'status' => ProductStatus::APPROVED->value,
            'user_id' => $seller->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
        ]);

        Product::factory()->create([
            'name' => 'Keyboard Wireless Putih',
            'status' => ProductStatus::APPROVED->value,
            'user_id' => $seller->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
        ]);

        $this->get('/search?q=Keyboard')
            ->assertOk()
            ->assertSee('Keyboard Gaming Merah')
            ->assertSee('Keyboard Wireless Putih');
    }

    public function test_catalog_filtering_and_public_storefront_work(): void
    {
        [$seller, $store] = $this->createSellerWithStore();
        $catElec = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $catSport = Category::create(['name' => 'Olahraga', 'slug' => 'olahraga']);

        Product::factory()->create([
            'name' => 'Mouse Murah',
            'price' => 100000,
            'category_id' => $catElec->id,
            'category' => 'Elektronik',
            'status' => ProductStatus::APPROVED->value,
            'user_id' => $seller->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
        ]);

        Product::factory()->create([
            'name' => 'Sepeda Mahal',
            'price' => 5000000,
            'category_id' => $catSport->id,
            'category' => 'Olahraga',
            'status' => ProductStatus::APPROVED->value,
            'user_id' => $seller->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
        ]);

        $this->get('/catalog?category=elektronik&max_price=200000')
            ->assertOk()
            ->assertSee('Mouse Murah')
            ->assertDontSee('Sepeda Mahal');

        $this->get(route('stores.public', $store))
            ->assertOk()
            ->assertSee('Toko Uji Resmi')
            ->assertSee('Mouse Murah');
    }
}
