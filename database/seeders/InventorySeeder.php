<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Inventory;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = Ingredient::all();

        foreach ($ingredients as $ingredient) {
            Inventory::create([
                'ingredient_id' => $ingredient->id,
                'qty_on_hand' => rand(0, 50),
                'reorder_point' => rand(5, 15),
            ]);
        }

        // Create some low stock items
        $lowStockIngredients = $ingredients->random(3);
        foreach ($lowStockIngredients as $ingredient) {
            $ingredient->inventory->update([
                'qty_on_hand' => rand(1, 4)
            ]);
        }

        // Create some out of stock items
        $outOfStockIngredients = $ingredients->random(2);
        foreach ($outOfStockIngredients as $ingredient) {
            $ingredient->inventory->update([
                'qty_on_hand' => 0
            ]);
        }
    }
}