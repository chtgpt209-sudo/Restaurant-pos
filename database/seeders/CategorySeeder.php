<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Appetizers'],
            ['name' => 'Main Courses'],
            ['name' => 'Desserts'],
            ['name' => 'Beverages'],
            ['name' => 'Salads'],
            ['name' => 'Soups'],
            ['name' => 'Seafood'],
            ['name' => 'Vegetarian'],
            ['name' => 'Specials'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}