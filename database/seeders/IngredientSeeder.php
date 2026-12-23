<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Database\Seeder;
use App\Services\InventoryService;
use Illuminate\Support\Facades\DB;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ingredients = [
            [
                'category' => 'Dairy',
                'name' => 'Mozzarella',
                'quantity' => 25.500,
                'min_quantity' => 5.000,
                'unit' => 'kg',
                'purchase_price' => 2490,
            ],
            [
                'category' => 'Dairy',
                'name' => 'Parmesan',
                'quantity' => 3.200,
                'min_quantity' => 5.000,
                'unit' => 'kg',
                'purchase_price' => 5990,
            ],
            [
                'category' => 'Dry Goods',
                'name' => 'Pizza Flour',
                'quantity' => 100,
                'min_quantity' => 20,
                'unit' => 'kg',
                'purchase_price' => 450,
            ],
            [
                'category' => 'Sauces',
                'name' => 'Tomato Sauce',
                'quantity' => 15.500,
                'min_quantity' => 10,
                'unit' => 'l',
                'purchase_price' => 890,
            ],
            [
                'category' => 'Meat',
                'name' => 'Salami',
                'quantity' => 8.500,
                'min_quantity' => 3,
                'unit' => 'kg',
                'purchase_price' => 3200,
            ],
            [
                'category' => 'Vegetables',
                'name' => 'Mushrooms',
                'quantity' => 2.500,
                'min_quantity' => 5,
                'unit' => 'kg',
                'purchase_price' => 1290,
            ],
            [
                'category' => 'Packaging',
                'name' => 'Pizza Box 32cm',
                'quantity' => 250,
                'min_quantity' => 50,
                'unit' => 'pcs',
                'purchase_price' => 120,
            ],
            [
                'category' => 'Oils',
                'name' => 'Olive Oil',
                'quantity' => 0,
                'min_quantity' => 5,
                'unit' => 'l',
                'purchase_price' => 3490,
            ],
        ];

        $service = app(InventoryService::class);

        foreach ($ingredients as $ingredient) {
            DB::transaction(function () use ($ingredient, $service) {
                $category = Category::where('name', $ingredient['category'])->firstOrFail();

                $model = Ingredient::firstOrCreate(
                    [
                        'category_id' => $category->id,
                        'name' => $ingredient['name'],
                    ],
                    [
                        'min_quantity' => $ingredient['min_quantity'],
                        'unit' => $ingredient['unit'],
                        'purchase_price' => $ingredient['purchase_price'],
                    ]
                );

                if ($model->wasRecentlyCreated && $ingredient['quantity'] > 0) {
                    $service->stockIn($model->id, number_format($ingredient['quantity'], 3, '.', ''), 'Initial demo inventory');
                }
            });
        }
    }
}
