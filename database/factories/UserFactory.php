<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        $roles = ['owner', 'manager', 'cashier', 'waiter', 'chef', 'admin_finance', 'purchasing_officer'];
        
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => $this->faker->randomElement($roles),
            'locale' => $this->faker->randomElement(['id', 'en', 'ar']),
            'is_active' => $this->faker->boolean(90),
            'remember_token' => Str::random(10),
        ];
    }

    public function owner(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'owner',
            'email' => 'owner@restaurant.com',
        ]);
    }

    public function manager(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'manager',
        ]);
    }

    public function cashier(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'cashier',
        ]);
    }

    public function waiter(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'waiter',
        ]);
    }

    public function chef(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'chef',
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}