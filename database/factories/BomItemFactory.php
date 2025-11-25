<?php

namespace Database\Factories;

use App\Models\Ingredient;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

class BomItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'menu_id' => Menu::factory(),
            'ingredient_id' => Ingredient::factory(),
            'qty_used' => $this->faker->randomFloat(3, 0.1, 2.0),
        ];
    }
}