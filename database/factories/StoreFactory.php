<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Store>
 */
class StoreFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->company().' Official';

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'description' => fake()->sentence(12),
            'city' => fake()->randomElement(['Jakarta Selatan', 'Bandung', 'Surabaya', 'Yogyakarta', 'Semarang']),
            'phone' => '08'.fake()->numerify('##########'),
            'is_active' => true,
            'user_id' => User::factory()->state(['role' => 'seller']),
        ];
    }
}
