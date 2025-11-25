<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = [
            ['name' => 'Beef', 'unit' => 'kg', 'cost_per_unit' => 120000],
            ['name' => 'Chicken', 'unit' => 'kg', 'cost_per_unit' => 45000],
            ['name' => 'Rice', 'unit' => 'kg', 'cost_per_unit' => 15000],
            ['name' => 'Potato', 'unit' => 'kg', 'cost_per_unit' => 20000],
            ['name' => 'Tomato', 'unit' => 'kg', 'cost_per_unit' => 18000],
            ['name' => 'Onion', 'unit' => 'kg', 'cost_per_unit' => 15000],
            ['name' => 'Garlic', 'unit' => 'kg', 'cost_per_unit' => 35000],
            ['name' => 'Cooking Oil', 'unit' => 'liter', 'cost_per_unit' => 25000],
            ['name' => 'Salt', 'unit' => 'kg', 'cost_per_unit' => 8000],
            ['name' => 'Sugar', 'unit' => 'kg', 'cost_per_unit' => 12000],
            ['name' => 'Flour', 'unit' => 'kg', 'cost_per_unit' => 15000],
            ['name' => 'Egg', 'unit' => 'pcs', 'cost_per_unit' => 2500],
            ['name' => 'Milk', 'unit' => 'liter', 'cost_per_unit' => 20000],
            ['name' => 'Butter', 'unit' => 'kg', 'cost_per_unit' => 80000],
            ['name' => 'Cheese', 'unit' => 'kg', 'cost_per_unit' => 95000],
            ['name' => 'Bread', 'unit' => 'pcs', 'cost_per_unit' => 5000],
            ['name' => 'Lettuce', 'unit' => 'kg', 'cost_per_unit' => 12000],
            ['name' => 'Carrot', 'unit' => 'kg', 'cost_per_unit' => 10000],
            ['name' => 'Fish', 'unit' => 'kg', 'cost_per_unit' => 55000],
            ['name' => 'Shrimp', 'unit' => 'kg', 'cost_per_unit' => 85000],
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::create($ingredient);
        }
    }
}