<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->words(2, true);
        return [
            'category_id' => Category::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(100, 999),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 5, 250),
            'image' => '/images/products/default.png',
            'stock' => fake()->numberBetween(10, 100),
            'unit' => fake()->randomElement(['kg', 'pcs', 'pack', 'liter']),
            'is_featured' => fake()->boolean(20),
        ];
    }
}

