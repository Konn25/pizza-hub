<?php

namespace Database\Factories;

use App\Models\Ingredient;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ingredient>
 */
class IngredientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(),
            'quantity' => fake()->randomFloat(3, 0, 100),
            'min_quantity' => fake()->randomFloat(3, 1, 10),
            'unit' => fake()->randomElement([
                'kg',
                'g',
                'l',
                'ml',
                'pcs',
            ]),
            'purchase_price' => fake()->randomFloat(2, 100, 10000),
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn(array $attributes) => [
            'quantity' => 2.000,
            'min_quantity' => 10.000,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn(array $attributes) => [
            'quantity' => 0.000,
            'min_quantity' => 5.000,
        ]);
    }

    public function inStock(): static
    {
        return $this->state(fn(array $attributes) => [
            'quantity' => 50.000,
            'min_quantity' => 10.000,
        ]);
    }
}
