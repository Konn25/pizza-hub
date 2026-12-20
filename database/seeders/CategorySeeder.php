<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Dairy',
                'description' => 'Cheese and dairy products'
            ],
            [
                'name' => 'Meat',
                'description' => 'Meat products and toppings'
            ],
            [
                'name' => 'Vegetables',
                'description' => 'Fresh vegetables'
            ],
            [
                'name' => 'Dry Goods',
                'description' => 'Flour, yeast and spices'
            ],
            [
                'name' => 'Sauces',
                'description' => 'Tomato sauce and other sauces'
            ],
            [
                'name' => 'Packaging',
                'description' => 'Pizza boxes and packaging'
            ],
            [
                'name' => 'Beverages',
                'description' => 'Soft drinks and beverages'
            ],
            [
                'name' => 'Oils',
                'description' => 'Cooking oils and fats'
            ],
            [
                'name' => 'Frozen Goods',
                'description' => 'Frozen ingredients'
            ],
            [
                'name' => 'Cleaning Supplies',
                'description' => 'Cleaning and hygiene products'
            ]
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
