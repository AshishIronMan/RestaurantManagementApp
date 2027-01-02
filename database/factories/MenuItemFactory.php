<?php

namespace Database\Factories;

use App\Models\MenuCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MenuItemFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'menu_category_id' => MenuCategory::inRandomOrder()->first()?->id
                ?? MenuCategory::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(1000, 9999),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 3, 35),
            'is_available' => fake()->boolean(90),
            'is_taxable' => true,
            'sort_order' => fake()->numberBetween(1, 100),
        ];
    }
}
