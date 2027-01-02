<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Services\SlugGenerator;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $slugGenerator = app(SlugGenerator::class);

        $menu = [
            'Burgers' => [
                ['name' => 'Classic Beef Burger', 'price' => 14.99, 'description' => 'Beef patty, lettuce, tomato, house sauce'],
                ['name' => 'Crispy Chicken Burger', 'price' => 13.99, 'description' => 'Fried chicken, pickles, mayo'],
                ['name' => 'Veggie Burger', 'price' => 12.99, 'description' => 'Plant-based patty, avocado, greens'],
            ],
            'Pizza' => [
                ['name' => 'Margherita', 'price' => 16.99, 'description' => 'Tomato, mozzarella, basil'],
                ['name' => 'Pepperoni', 'price' => 18.99, 'description' => 'Pepperoni, mozzarella, oregano'],
            ],
            'Drinks' => [
                ['name' => 'Coca-Cola', 'price' => 2.99, 'description' => '355ml can'],
                ['name' => 'Fresh Lemonade', 'price' => 4.99, 'description' => 'Made daily'],
            ],
            'Desserts' => [
                ['name' => 'Chocolate Cake', 'price' => 7.99, 'description' => 'Dark chocolate layers'],
                ['name' => 'Cheesecake', 'price' => 8.99, 'description' => 'New York style'],
            ],
        ];

        foreach ($menu as $categoryName => $items) {
            $category = MenuCategory::firstOrCreate(
                ['slug' => $slugGenerator->generate($categoryName, MenuCategory::class)],
                ['name' => $categoryName, 'is_active' => true]
            );

            foreach ($items as $index => $item) {
                MenuItem::firstOrCreate(
                    ['slug' => $slugGenerator->generate($item['name'], MenuItem::class)],
                    [
                        'menu_category_id' => $category->id,
                        'name' => $item['name'],
                        'description' => $item['description'],
                        'price' => $item['price'],
                        'is_available' => true,
                        'is_taxable' => true,
                        'sort_order' => $index + 1,
                    ]
                );
            }
        }
    }
}
