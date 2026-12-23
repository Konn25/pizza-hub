<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Services\InventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryProtectionTest extends TestCase
{
    use RefreshDatabase;

    private function payload(
        Ingredient $ingredient,
        array $overrides = []
    ): array {
        return array_replace([
            'category_id' => $ingredient->category_id,
            'name' => $ingredient->name,
            'description' => $ingredient->description,
            'min_quantity' => $ingredient->min_quantity,
            'unit' => $ingredient->unit->value,
            'purchase_price' => $ingredient->purchase_price,
        ], $overrides);
    }

    public function test_quantity_cannot_be_updated_directly(): void
    {
        $ingredient = Ingredient::factory()->create();

        $this->put(
            route('ingredients.update', $ingredient),
            $this->payload($ingredient, [
                'quantity' => '50.000',
            ])
        )->assertSessionHasErrors('quantity');

        $this->assertSame(
            '0.000',
            $ingredient->fresh()->quantity
        );
    }

    public function test_unit_can_be_changed_without_history(): void
    {
        $ingredient = Ingredient::factory()->create([
            'unit' => 'kg',
        ]);

        $this->put(
            route('ingredients.update', $ingredient),
            $this->payload($ingredient, [
                'unit' => 'g',
            ])
        )->assertSessionHasNoErrors();

        $this->assertSame(
            'g',
            $ingredient->fresh()->unit->value
        );
    }

    public function test_unit_cannot_be_changed_with_stock(): void
    {
        $ingredient = Ingredient::factory()->create([
            'unit' => 'kg',
        ]);

        app(InventoryService::class)->stockIn(
            $ingredient->id,
            '10.000'
        );

        $this->put(
            route('ingredients.update', $ingredient),
            $this->payload($ingredient, [
                'unit' => 'g',
            ])
        )->assertSessionHasErrors('unit');

        $this->assertSame(
            'kg',
            $ingredient->fresh()->unit->value
        );
    }

    public function test_ingredient_with_history_cannot_be_deleted(): void
    {
        $ingredient = Ingredient::factory()->create();

        $service = app(InventoryService::class);

        $service->stockIn($ingredient->id, '10.000');
        $service->stockOut($ingredient->id, '10.000');

        $this->assertSame(
            '0.000',
            $ingredient->fresh()->quantity
        );

        $this->delete(
            route('ingredients.destroy', $ingredient)
        )->assertSessionHas('error');

        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
        ]);

        $this->assertDatabaseCount(
            'inventory_movements',
            2
        );
    }

    public function test_empty_ingredient_without_history_can_be_deleted(): void
    {
        $ingredient = Ingredient::factory()->create();

        $this->delete(
            route('ingredients.destroy', $ingredient)
        )
            ->assertRedirect(route('ingredients.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('ingredients', [
            'id' => $ingredient->id,
        ]);
    }
}
