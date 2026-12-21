<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IngredientRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_ingredient_belongs_to_category(): void
    {
        $category = Category::factory()->create();

        $ingredient = Ingredient::factory()
            ->for($category)
            ->create();

        $this->assertInstanceOf(
            Category::class,
            $ingredient->category
        );

        $this->assertTrue(
            $ingredient->category->is($category)
        );
    }

    public function test_category_has_many_ingredients(): void
    {
        $category = Category::factory()
            ->has(Ingredient::factory()->count(3))
            ->create();

        $this->assertCount(3, $category->ingredients);
    }

    public function test_category_can_create_ingredient(): void
    {
        $category = Category::factory()->create();

        $ingredient = $category->ingredients()->create([
            'name' => 'Mozzarella',
            'quantity' => '25.500',
            'min_quantity' => '5.000',
            'unit' => 'kg',
            'purchase_price' => '2490.00',
        ]);

        $this->assertEquals(
            $category->id,
            $ingredient->category_id
        );

        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_category_ingredient_count_is_correct(): void
    {
        $category = Category::factory()
            ->has(Ingredient::factory()->count(5))
            ->create();

        $category->loadCount('ingredients');

        $this->assertEquals(
            5,
            $category->ingredients_count
        );
    }

    public function test_ingredient_category_is_eager_loaded(): void
    {
        Ingredient::factory()->create();

        $ingredient = Ingredient::with('category')->firstOrFail();

        $this->assertTrue(
            $ingredient->relationLoaded('category')
        );
    }
}
