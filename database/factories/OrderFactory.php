<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $tables = ['A1', 'A2', 'A3', 'B1', 'B2', 'B3', 'C1', 'C2', 'VIP1', 'VIP2'];
        
        return [
            'table_number' => $this->faker->randomElement($tables),
            'waiter_id' => User::factory()->waiter(),
            'status' => $this->faker->randomElement(['hold', 'open', 'paid', 'cancel']),
            'subtotal' => $this->faker->numberBetween(50000, 500000),
            'tax' => $this->faker->numberBetween(5000, 50000),
            'discount' => $this->faker->numberBetween(0, 50000),
            'total' => $this->faker->numberBetween(55000, 550000),
        ];
    }

    public function hold(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'hold',
        ]);
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'open',
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paid',
        ]);
    }

    public function cancel(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancel',
        ]);
    }
}