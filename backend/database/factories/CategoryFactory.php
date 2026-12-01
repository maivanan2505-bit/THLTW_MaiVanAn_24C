<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Category> */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999),
            'parent_id' => null,
            'description' => fake()->sentence(),
            'image_path' => null,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function child(?Category $parent = null): static
    {
        return $this->state(fn () => [
            'parent_id' => $parent?->getKey() ?? Category::factory(),
        ]);
    }
}
