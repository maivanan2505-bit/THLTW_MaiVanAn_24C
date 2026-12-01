<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);
        $price = fake()->numberBetween(20000, 250000);

        return [
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999),
            'sku' => 'FR-'.fake()->unique()->bothify('???-#####'),
            'description' => fake()->paragraph(),
            'price' => $price,
            'sale_price' => null,
            'stock' => fake()->numberBetween(0, 100),
            'unit' => fake()->randomElement(['kg', 'hộp', 'quả', 'túi']),
            'origin' => fake()->randomElement(['Việt Nam', 'Thái Lan', 'Úc', 'New Zealand', 'Nhật Bản']),
            'is_active' => true,
            'is_featured' => false,
        ];
    }
}
