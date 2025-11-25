<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $waiters = User::where('role', 'waiter')->get();
        $menus = Menu::where('is_active', true)->get();

        // Create hold orders
        Order::factory()->count(3)->hold()->create()->each(function ($order) use ($menus) {
            $menuCount = rand(1, 4);
            $selectedMenus = $menus->random($menuCount);
            
            foreach ($selectedMenus as $menu) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'qty' => rand(1, 3),
                    'unit_price' => $menu->price,
                    'status' => 'new',
                ]);
            }
            
            $order->updateTotals();
        });

        // Create open orders
        Order::factory()->count(5)->open()->create()->each(function ($order) use ($menus) {
            $menuCount = rand(2, 6);
            $selectedMenus = $menus->random($menuCount);
            
            foreach ($selectedMenus as $menu) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'qty' => rand(1, 3),
                    'unit_price' => $menu->price,
                    'status' => $this->faker->randomElement(['new', 'cooking', 'done']),
                ]);
            }
            
            $order->updateTotals();
        });

        // Create paid orders
        Order::factory()->count(10)->paid()->create()->each(function ($order) use ($menus) {
            $menuCount = rand(1, 5);
            $selectedMenus = $menus->random($menuCount);
            
            foreach ($selectedMenus as $menu) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'qty' => rand(1, 4),
                    'unit_price' => $menu->price,
                    'status' => 'done',
                ]);
            }
            
            $order->updateTotals();
        });

        // Create some canceled orders
        Order::factory()->count(2)->cancel()->create()->each(function ($order) use ($menus) {
            $menuCount = rand(1, 3);
            $selectedMenus = $menus->random($menuCount);
            
            foreach ($selectedMenus as $menu) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'qty' => rand(1, 2),
                    'unit_price' => $menu->price,
                    'status' => 'new',
                ]);
            }
            
            $order->updateTotals();
        });
    }
}