<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create specific users for each role
        User::create([
            'name' => 'Restaurant Owner',
            'email' => 'owner@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'locale' => 'id',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Manager',
            'email' => 'manager@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'locale' => 'id',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Cashier',
            'email' => 'cashier@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
            'locale' => 'id',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Waiter 1',
            'email' => 'waiter1@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'waiter',
            'locale' => 'id',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Chef',
            'email' => 'chef@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'chef',
            'locale' => 'id',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Finance Admin',
            'email' => 'finance@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'admin_finance',
            'locale' => 'id',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Purchasing Officer',
            'email' => 'purchasing@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'purchasing_officer',
            'locale' => 'id',
            'is_active' => true,
        ]);

        // Create additional random users
        User::factory()->count(10)->create();
    }
}