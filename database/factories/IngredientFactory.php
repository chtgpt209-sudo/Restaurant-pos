<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class IngredientFactory extends Factory
{
    public function definition(): array
    {
        $ingredients = [
            ['name' => 'Beef', 'unit' => 'kg', 'cost' => 120000],
            ['name' => 'Chicken', 'unit' => 'kg', 'cost' => 45000],
            ['name' => 'Rice', 'unit' => 'kg', 'cost' => 15000],
            ['name' => 'Potato', 'unit' => 'kg', 'cost' => 20000],
            ['name' => 'Tomato', 'unit' => 'kg', 'cost' => 18000],
            ['name' => 'Onion', 'unit' => 'kg', 'cost' => 15000],
            ['name' => 'Garlic', 'unit' => 'kg', 'cost' => 35000],
            ['name' => 'Cooking Oil', 'unit' => 'liter', 'cost' => 25000],
            ['name' => 'Salt', 'unit' => 'kg', 'cost' => 8000],
            ['name' => 'Sugar', 'unit' => 'kg', 'cost' => 12000],
            ['name' => 'Flour', 'unit' => 'kg', 'cost' => 15000],
            ['name' => 'Egg', 'unit' => 'pcs', 'cost' => 2500],
            ['name' => 'Milk', 'unit' => 'liter', 'cost' => 20000],
            ['name' => 'Butter', 'unit' => 'kg', 'cost' => 80000],
            ['name' => 'Cheese', 'unit' => 'kg', 'cost' => 95000],
        ];

        $ingredient = $this->faker->randomElement($ingredients);

        return [
            'name' => $ingredient['name'],
            'unit' => $ingredient['unit'],
            'cost_per_unit' => $ingredient['cost'],
        ];
    }
}