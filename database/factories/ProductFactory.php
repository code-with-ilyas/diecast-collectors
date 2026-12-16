<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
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

        return [
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(6),
            'sku' => 'HW-' . strtoupper(Str::random(8)),
            'description' => fake()->sentence(),
            'series' => 'Mainline',
            'scale' => '1:64',
            'condition' => 'new',
            'cost_price' => 500,
            'selling_price' => 1000,
            'discount_price' => null,
            'stock_quantity' => 5,
            'status' => 'available',
            'is_featured' => false,
            'view_count' => 0,
        ];
    }

    public function condition(string $condition): static
    {
        return $this->state(fn (array $attributes) => [
            'condition' => $condition,
        ]);
    }
}
