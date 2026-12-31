<?php

namespace Database\Factories;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(3, true);
        $seller = User::factory()->state(['role' => 'seller']);

        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'description' => fake()->paragraph(2),
            'category' => 'Electronics',
            'category_id' => null,
            'price' => fake()->numberBetween(25, 2500) * 1000,
            'quantity' => fake()->numberBetween(5, 80),
            'weight_grams' => fake()->randomElement([250, 500, 1000, 1500]),
            'sold_count' => fake()->numberBetween(0, 50),
            'status' => ProductStatus::APPROVED->value,
            'is_featured' => false,
            'user_id' => $seller,
            'seller_id' => $seller,
            'store_id' => Store::factory(),
        ];
    }
}
