<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'sku' => 'MENU' . $this->faker->unique()->numberBetween(1000, 9999),
            'price' => $this->faker->numberBetween(25000, 150000),
            'category_id' => Category::factory(),
            'image' => $this->faker->optional()->imageUrl(400, 300, 'food'),
            'prep_time' => $this->faker->numberBetween(5, 45),
            'is_active' => $this->faker->boolean(85),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function withCategory($categoryId): static
    {
        return $this->state(fn (array $attributes) => [
            'category_id' => $categoryId,
        ]);
    }
}