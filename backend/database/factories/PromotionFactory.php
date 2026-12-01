<?php

namespace Database\Factories;

use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Promotion> */
class PromotionFactory extends Factory
{
    protected $model = Promotion::class;

    public function definition(): array
    {
        return [
            'code' => Str::upper(fake()->unique()->bothify('FRUIT-####')),
            'name' => fake()->words(3, true),
            'discount_type' => 'percent',
            'discount_value' => fake()->numberBetween(5, 30),
            'minimum_order_amount' => fake()->numberBetween(0, 500000),
            'maximum_discount_amount' => fake()->numberBetween(20000, 100000),
            'usage_limit' => fake()->numberBetween(10, 500),
            'usage_count' => 0,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
            'is_active' => true,
        ];
    }
}
