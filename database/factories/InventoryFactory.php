<?php

namespace Database\Factories;

use App\Models\Ingredient;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ingredient_id' => Ingredient::factory(),
            'qty_on_hand' => $this->faker->randomFloat(3, 0, 50),
            'reorder_point' => $this->faker->randomFloat(3, 5, 15),
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'qty_on_hand' => $this->faker->randomFloat(3, 0, 5),
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'qty_on_hand' => 0,
        ]);
    }

    public function inStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'qty_on_hand' => $this->faker->randomFloat(3, 20, 100),
        ]);
    }
}