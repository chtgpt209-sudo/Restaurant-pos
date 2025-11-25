<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $categories = [
            'Appetizers', 'Main Courses', 'Desserts', 'Beverages', 
            'Salads', 'Soups', 'Seafood', 'Vegetarian', 'Specials'
        ];

        return [
            'name' => $this->faker->randomElement($categories),
        ];
    }

    public function appetizers(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Appetizers',
        ]);
    }

    public function mainCourses(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Main Courses',
        ]);
    }

    public function desserts(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Desserts',
        ]);
    }

    public function beverages(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Beverages',
        ]);
    }
}