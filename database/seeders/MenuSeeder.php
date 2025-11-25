<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $ingredients = Ingredient::all();

        $menus = [
            // Appetizers
            ['name' => 'Spring Rolls', 'sku' => 'APP001', 'price' => 35000, 'category' => 'Appetizers', 'prep_time' => 10],
            ['name' => 'Garlic Bread', 'sku' => 'APP002', 'price' => 25000, 'category' => 'Appetizers', 'prep_time' => 5],
            ['name' => 'Chicken Wings', 'sku' => 'APP003', 'price' => 45000, 'category' => 'Appetizers', 'prep_time' => 15],
            
            // Main Courses
            ['name' => 'Beef Steak', 'sku' => 'MAIN001', 'price' => 125000, 'category' => 'Main Courses', 'prep_time' => 25],
            ['name' => 'Grilled Chicken', 'sku' => 'MAIN002', 'price' => 75000, 'category' => 'Main Courses', 'prep_time' => 20],
            ['name' => 'Fish & Chips', 'sku' => 'MAIN003', 'price' => 65000, 'category' => 'Main Courses', 'prep_time' => 15],
            ['name' => 'Pasta Carbonara', 'sku' => 'MAIN004', 'price' => 55000, 'category' => 'Main Courses', 'prep_time' => 12],
            ['name' => 'Fried Rice', 'sku' => 'MAIN005', 'price' => 40000, 'category' => 'Main Courses', 'prep_time' => 10],
            
            // Desserts
            ['name' => 'Chocolate Cake', 'sku' => 'DES001', 'price' => 35000, 'category' => 'Desserts', 'prep_time' => 5],
            ['name' => 'Ice Cream', 'sku' => 'DES002', 'price' => 25000, 'category' => 'Desserts', 'prep_time' => 2],
            ['name' => 'Fruit Salad', 'sku' => 'DES003', 'price' => 30000, 'category' => 'Desserts', 'prep_time' => 8],
            
            // Beverages
            ['name' => 'Orange Juice', 'sku' => 'BEV001', 'price' => 20000, 'category' => 'Beverages', 'prep_time' => 3],
            ['name' => 'Coffee', 'sku' => 'BEV002', 'price' => 15000, 'category' => 'Beverages', 'prep_time' => 5],
            ['name' => 'Tea', 'sku' => 'BEV003', 'price' => 12000, 'category' => 'Beverages', 'prep_time' => 3],
            ['name' => 'Soda', 'sku' => 'BEV004', 'price' => 18000, 'category' => 'Beverages', 'prep_time' => 2],
        ];

        foreach ($menus as $menuData) {
            $category = $categories->where('name', $menuData['category'])->first();
            
            $menu = Menu::create([
                'name' => $menuData['name'],
                'sku' => $menuData['sku'],
                'price' => $menuData['price'],
                'category_id' => $category->id,
                'prep_time' => $menuData['prep_time'],
                'is_active' => true,
            ]);

            // Add BOM items (random ingredients)
            $randomIngredients = $ingredients->random(rand(2, 5));
            foreach ($randomIngredients as $ingredient) {
                $menu->ingredients()->attach($ingredient->id, [
                    'qty_used' => rand(1, 10) / 10 // 0.1 to 1.0
                ]);
            }
        }

        // Create some inactive menus
        Menu::factory()->count(5)->inactive()->create();
    }
}