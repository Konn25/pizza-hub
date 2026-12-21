<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Ingredient;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_can_be_listed(): void
    {
        Category::factory()->create([
            'name' => 'Dairy',
        ]);

        $response = $this->get(route('categories.index'));

        $response->assertOk();
        $response->assertSee('Dairy');
    }

    public function test_create_form_can_be_displayed(): void
    {
        $response = $this->get(route('categories.create'));

        $response->assertOk();
        $response->assertViewIs('categories.create');
    }

    public function test_category_can_be_created(): void
    {
        $response = $this->post(route('categories.store'), [
            'name' => 'Spices',
            'description' => 'Herbs and spices',
        ]);

        $response->assertRedirect(route('categories.index'));

        $response->assertSessionHas(
            'success',
            'Category created successfully!'
        );

        $this->assertDatabaseHas('categories', [
            'name' => 'Spices',
            'description' => 'Herbs and spices',
        ]);
    }

    public function test_category_name_is_required(): void
    {
        $response = $this->post(route('categories.store'), [
            'name' => '',
            'description' => 'Test description',
        ]);

        $response->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 0);
    }

    public function test_category_name_must_be_unique(): void
    {
        Category::factory()->create([
            'name' => 'Dairy',
        ]);

        $response = $this->post(route('categories.store'), [
            'name' => 'Dairy',
        ]);

        $response->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_category_details_can_be_displayed(): void
    {
        $category = Category::factory()->create();

        $response = $this->get(
            route('categories.show', $category)
        );

        $response->assertOk();
        $response->assertSee($category->name);
    }

    public function test_edit_form_can_be_displayed(): void
    {
        $category = Category::factory()->create();

        $response = $this->get(
            route('categories.edit', $category)
        );

        $response->assertOk();
        $response->assertViewIs('categories.edit');
        $response->assertSee($category->name);
    }

    public function test_category_can_be_updated(): void
    {
        $category = Category::factory()->create([
            'name' => 'Dairy',
        ]);

        $response = $this->put(
            route('categories.update', $category),
            [
                'name' => 'Dairy Products',
                'description' => 'Updated description',
            ]
        );

        $response->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Dairy Products',
            'description' => 'Updated description',
        ]);
    }

    public function test_category_can_keep_its_existing_name(): void
    {
        $category = Category::factory()->create([
            'name' => 'Dairy',
        ]);

        $response = $this->put(
            route('categories.update', $category),
            [
                'name' => 'Dairy',
                'description' => 'New description',
            ]
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'description' => 'New description',
        ]);
    }

    public function test_category_cannot_use_another_category_name(): void
    {
        $category = Category::factory()->create([
            'name' => 'Dairy',
        ]);

        Category::factory()->create([
            'name' => 'Meat',
        ]);

        $response = $this->put(
            route('categories.update', $category),
            [
                'name' => 'Meat',
            ]
        );

        $response->assertSessionHasErrors('name');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Dairy',
        ]);
    }

    public function test_category_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $response = $this->delete(
            route('categories.destroy', $category)
        );

        $response->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_non_existing_category_returns_404(): void
    {
        $response = $this->get(
            route('categories.show', 999999)
        );

        $response->assertNotFound();
    }

    public function test_categories_can_be_searched(): void
    {
        Category::factory()->create([
            'name' => 'Dairy',
            'description' => 'Cheese products',
        ]);

        Category::factory()->create([
            'name' => 'Meat',
            'description' => 'Fresh meat',
        ]);

        $response = $this->get(
            route('categories.index', [
                'search' => 'DAIRY',
            ])
        );

        $response->assertOk();
        $response->assertSee('Dairy');
        $response->assertDontSee('Meat');
    }

    public function test_categories_are_paginated(): void
    {
        Category::factory()->count(15)->create();

        $response = $this->get(route('categories.index'));

        $response->assertOk();

        $response->assertViewHas(
            'categories',
            function ($categories) {
                return $categories->count() === 10
                    && $categories->total() === 15
                    && $categories->lastPage() === 2;
            }
        );
    }

    public function test_category_with_ingredients_cannot_be_deleted(): void
    {
        $category = Category::factory()
            ->has(Ingredient::factory()->count(3))
            ->create();

        $this->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas(
                'error',
                'Cannot delete a category containing ingredients.'
            );

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
        ]);

        $this->assertDatabaseCount('ingredients', 3);
    }

    public function test_category_can_be_deleted_after_ingredients_are_removed(): void
    {
        $category = Category::factory()
            ->has(Ingredient::factory()->count(3))
            ->create();

        $category->ingredients()->delete();

        $this->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }
}
