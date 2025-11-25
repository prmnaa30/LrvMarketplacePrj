<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $productName = $this->faker->words(2, true);
        return [
            'product_name' => $productName,
            'slug' => Str::slug($productName) . "-" . uniqid(),
            'price' => $this->faker->numberBetween(100000, 1000000),
            'stock' => $this->faker->numberBetween(10, 100),
            'status' => $this->faker->randomElement(['active', 'draft']),
            'description' => $this->faker->paragraph()
        ];
    }
}
