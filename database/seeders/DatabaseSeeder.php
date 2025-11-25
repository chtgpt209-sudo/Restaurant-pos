<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Clear all tables
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            IngredientSeeder::class,
            MenuSeeder::class,
            InventorySeeder::class,
            SupplierSeeder::class,
            OrderSeeder::class,
        ]);
    }
}