<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class IngredientTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_replace([
            'category_id' => Category::factory()->create()->id,
            'name' => 'Mozzarella',
            'description' => 'Pizza cheese',
            'min_quantity' => '5.000',
            'unit' => 'kg',
            'purchase_price' => '2490.00',
        ], $overrides);
    }

    public static function invalidIngredientData(): array
    {
        return [
            'missing name' => [
                'name',
                '',
            ],

            'short name' => [
                'name',
                'AB',
            ],

            'long name' => [
                'name',
                str_repeat('A', 151),
            ],

            'missing category' => [
                'category_id',
                null,
            ],

            'invalid category' => [
                'category_id',
                999999,
            ],

            'long description' => [
                'description',
                str_repeat('A', 501),
            ],

            'negative quantity' => [
                'quantity',
                '-1',
            ],

            'non numeric quantity' => [
                'quantity',
                'abc',
            ],

            'too many quantity decimals' => [
                'quantity',
                '1.1234',
            ],

            'quantity overflow' => [
                'quantity',
                '1000000000',
            ],

            'negative minimum' => [
                'min_quantity',
                '-10',
            ],

            'negative price' => [
                'purchase_price',
                '-100',
            ],

            'too many price decimals' => [
                'purchase_price',
                '10.123',
            ],

            'price overflow' => [
                'purchase_price',
                '10000000000',
            ],

            'invalid unit' => [
                'unit',
                'invalid',
            ],

            'missing unit' => [
                'unit',
                null,
            ],
        ];
    }

    #[DataProvider('invalidIngredientData')]
    public function test_invalid_ingredient_data_is_rejected(string $field, mixed $value): void
    {
        $payload = $this->validPayload([
            $field => $value,
        ]);

        $this->post(route('ingredients.store'), $payload)
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('ingredients', 0);
    }

    public function test_ingredients_can_be_listed(): void
    {
        $category = Category::factory()->create([
            'name' => 'Dairy',
        ]);

        Ingredient::factory()->for($category)->create([
            'name' => 'Mozzarella',
        ]);

        $response = $this->get(route('ingredients.index'));

        $response->assertOk()
            ->assertViewIs('ingredients.index')
            ->assertSee('Mozzarella')
            ->assertSee('Dairy');
    }

    public function test_create_form_can_be_displayed(): void
    {
        Category::factory()->create([
            'name' => 'Dairy',
        ]);

        $this->get(route('ingredients.create'))
            ->assertOk()
            ->assertViewIs('ingredients.create')
            ->assertSee('Dairy')
            ->assertSee('Kilogram (kg)');
    }

    public function test_ingredient_can_be_created(): void
    {
        $payload = $this->validPayload();

        $this->post(route('ingredients.store'), $payload)
            ->assertRedirect(route('ingredients.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas(
                'success',
                'Ingredient created successfully!'
            );

        $this->assertDatabaseHas('ingredients', $payload);
    }

    public function test_ingredient_details_can_be_displayed(): void
    {
        $ingredient = Ingredient::factory()->create([
            'name' => 'Mozzarella',
        ]);

        $this->get(route('ingredients.show', $ingredient))
            ->assertOk()
            ->assertViewIs('ingredients.show')
            ->assertSee('Mozzarella');
    }

    public function test_edit_form_can_be_displayed(): void
    {
        $ingredient = Ingredient::factory()->create([
            'name' => 'Mozzarella',
        ]);

        $this->get(route('ingredients.edit', $ingredient))
            ->assertOk()
            ->assertViewIs('ingredients.edit')
            ->assertSee('Mozzarella');
    }

    public function test_ingredient_can_be_updated(): void
    {
        $ingredient = Ingredient::factory()->create([
            'quantity' => '25.000',
            'unit' => 'kg',
        ]);

        $payload = $this->validPayload([
            'category_id' => $ingredient->category_id,
            'name' => 'Updated Ingredient',
            'description' => 'Updated description',
            'min_quantity' => '10.000',
            'unit' => $ingredient->unit->value,
            'purchase_price' => '2990.00',
        ]);

        $this->put(
            route('ingredients.update', $ingredient),
            $payload
        )
            ->assertRedirect(route('ingredients.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'name' => 'Updated Ingredient',
            'description' => 'Updated description',
            'min_quantity' => '10.000',
            'purchase_price' => '2990.00',
            'quantity' => '25.000',
        ]);
    }

    public function test_ingredient_can_keep_its_existing_name(): void
    {
        $ingredient = Ingredient::factory()->create([
            'name' => 'Mozzarella',
        ]);

        $payload = $this->validPayload([
            'category_id' => $ingredient->category_id,
            'name' => $ingredient->name,
        ]);

        $this->put(
            route('ingredients.update', $ingredient),
            $payload
        )->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'name' => 'Mozzarella',
        ]);
    }

    public function test_quantity_cannot_be_updated_directly(): void
    {
        $ingredient = Ingredient::factory()->create([
            'quantity' => '10.000',
        ]);

        $payload = $this->validPayload([
            'category_id' => $ingredient->category_id,
            'name' => $ingredient->name,
            'unit' => $ingredient->unit->value,
            'quantity' => '50.000',
        ]);

        $this->put(
            route('ingredients.update', $ingredient),
            $payload
        )->assertSessionHasErrors('quantity');

        $this->assertSame(
            '10.000',
            $ingredient->fresh()->quantity
        );
    }

    public function test_ingredient_can_be_deleted(): void
    {
        $ingredient = Ingredient::factory()->outOfStock()->create();

        $this->delete(route('ingredients.destroy', $ingredient))
            ->assertRedirect(route('ingredients.index'))
            ->assertSessionHas(
                'success',
                'Ingredient deleted successfully!'
            );

        $this->assertDatabaseMissing('ingredients', [
            'id' => $ingredient->id,
        ]);
    }

    public function test_missing_ingredient_returns_404(): void
    {
        $this->get(route('ingredients.show', 999999))
            ->assertNotFound();
    }

    public function test_duplicate_name_in_same_category_is_rejected(): void
    {
        $ingredient = Ingredient::factory()->create([
            'name' => 'Mozzarella',
        ]);

        $payload = $this->validPayload([
            'category_id' => $ingredient->category_id,
            'name' => 'Mozzarella',
        ]);

        $this->post(route('ingredients.store'), $payload)
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('ingredients', 1);
    }

    public function test_same_name_in_different_categories_is_allowed(): void
    {
        Ingredient::factory()->create([
            'name' => 'Mozzarella',
        ]);

        $payload = $this->validPayload();

        $this->post(route('ingredients.store'), $payload)
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('ingredients', 2);
    }

    public function test_ingredients_can_be_searched(): void
    {
        Ingredient::factory()->create([
            'name' => 'Mozzarella',
            'description' => 'Pizza cheese',
        ]);

        Ingredient::factory()->create([
            'name' => 'Salami',
            'description' => 'Meat topping',
        ]);

        $this->get(route('ingredients.index', [
            'search' => 'MOZZARELLA',
        ]))
            ->assertOk()
            ->assertSee('Mozzarella')
            ->assertDontSee('Salami');
    }

    public function test_ingredients_can_be_filtered_by_category(): void
    {
        $dairy = Category::factory()->create();
        $meat = Category::factory()->create();

        Ingredient::factory()->for($dairy)->create([
            'name' => 'Mozzarella',
        ]);

        Ingredient::factory()->for($meat)->create([
            'name' => 'Salami',
        ]);

        $this->get(route('ingredients.index', [
            'category_id' => $dairy->id,
        ]))
            ->assertOk()
            ->assertSee('Mozzarella')
            ->assertDontSee('Salami');
    }

    public function test_ingredients_can_be_filtered_by_stock_status(): void
    {
        Ingredient::factory()->lowStock()->create([
            'name' => 'Parmesan',
        ]);

        Ingredient::factory()->inStock()->create([
            'name' => 'Mozzarella',
        ]);

        Ingredient::factory()->outOfStock()->create([
            'name' => 'Olive Oil',
        ]);

        $this->get(route('ingredients.index', [
            'stock_status' => 'low_stock',
        ]))
            ->assertOk()
            ->assertSee('Parmesan')
            ->assertDontSee('Mozzarella')
            ->assertDontSee('Olive Oil');
    }

    public function test_ingredients_are_paginated(): void
    {
        $category = Category::factory()->create();

        Ingredient::factory()
            ->count(30)
            ->for($category)
            ->create();

        $this->get(route('ingredients.index', [
            'per_page' => 25,
        ]))
            ->assertOk()
            ->assertViewHas('ingredients', function ($ingredients) {
                return $ingredients->count() === 25
                    && $ingredients->total() === 30
                    && $ingredients->lastPage() === 2;
            });
    }
}
