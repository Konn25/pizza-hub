<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Services\InventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InventoryMovementTest extends TestCase
{
    use RefreshDatabase;

    private Ingredient $ingredient;

    private InventoryService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ingredient = Ingredient::factory()->create([
            'name' => 'Mozzarella',
            'quantity' => '0.000',
            'unit' => 'kg',
        ]);

        $this->service = app(InventoryService::class);
    }

    private function validPayload(
        array $overrides = []
    ): array {
        return array_replace([
            'ingredient_id' => $this->ingredient->id,
            'type' => 'IN',
            'quantity' => '10.000',
            'note' => 'Supplier delivery',
        ], $overrides);
    }

    public function test_movement_list_can_be_displayed(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '10.000'
        );

        $this->get(route('inventory-movements.index'))
            ->assertOk()
            ->assertViewIs('inventory_movements.index')
            ->assertSee('Mozzarella');
    }

    public function test_create_form_can_be_displayed(): void
    {
        $this->get(route('inventory-movements.create'))
            ->assertOk()
            ->assertViewIs('inventory_movements.create')
            ->assertSee('Mozzarella');
    }

    public function test_stock_in_can_be_created(): void
    {
        $response = $this->post(
            route('inventory-movements.store'),
            $this->validPayload()
        );

        $movement = $this->ingredient->movements()
            ->firstOrFail();

        $response
            ->assertRedirect(
                route('inventory-movements.show', $movement)
            )
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertSame(
            '10.000',
            $this->ingredient->fresh()->quantity
        );

        $this->assertDatabaseCount('inventory_movements', 1);
    }

    public function test_stock_out_can_be_created(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '20.000'
        );

        $this->post(
            route('inventory-movements.store'),
            $this->validPayload([
                'type' => 'OUT',
                'quantity' => '5.000',
            ])
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame(
            '15.000',
            $this->ingredient->fresh()->quantity
        );

        $this->assertDatabaseCount('inventory_movements', 2);
    }

    public function test_insufficient_stock_returns_validation_error(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '5.000'
        );

        $this->from(route('inventory-movements.create'))
            ->post(
                route('inventory-movements.store'),
                $this->validPayload([
                    'type' => 'OUT',
                    'quantity' => '10.000',
                ])
            )
            ->assertRedirect(
                route('inventory-movements.create')
            )
            ->assertSessionHasErrors('quantity')
            ->assertSessionHasInput('quantity', '10.000');

        $this->assertSame(
            '5.000',
            $this->ingredient->fresh()->quantity
        );

        $this->assertDatabaseCount('inventory_movements', 1);
    }

    public function test_movement_details_can_be_displayed(): void
    {
        $movement = $this->service->stockIn(
            $this->ingredient->id,
            '10.000',
            'Test delivery'
        );

        $this->get(
            route('inventory-movements.show', $movement)
        )
            ->assertOk()
            ->assertViewIs('inventory_movements.show')
            ->assertSee('Mozzarella')
            ->assertSee('Test delivery');
    }

    public function test_missing_movement_returns_404(): void
    {
        $this->get(
            route('inventory-movements.show', 999999)
        )->assertNotFound();
    }

    public static function invalidPayloads(): array
    {
        return [
            'missing ingredient' => [
                'ingredient_id',
                null,
            ],
            'invalid ingredient' => [
                'ingredient_id',
                999999,
            ],
            'invalid ingredient format' => [
                'ingredient_id',
                'abc',
            ],
            'missing type' => [
                'type',
                null,
            ],
            'invalid type' => [
                'type',
                'INVALID',
            ],
            'opening movement' => [
                'type',
                'OPENING',
            ],
            'missing quantity' => [
                'quantity',
                null,
            ],
            'zero quantity' => [
                'quantity',
                '0.000',
            ],
            'negative quantity' => [
                'quantity',
                '-5.000',
            ],
            'invalid quantity' => [
                'quantity',
                'abc',
            ],
            'too many decimals' => [
                'quantity',
                '1.1234',
            ],
            'quantity overflow' => [
                'quantity',
                '1000000000.000',
            ],
            'note too long' => [
                'note',
                str_repeat('a', 501),
            ],
        ];
    }

    #[DataProvider('invalidPayloads')]
    public function test_invalid_movement_is_rejected(
        string $field,
        mixed $value
    ): void {
        $this->post(
            route('inventory-movements.store'),
            $this->validPayload([
                $field => $value,
            ])
        )->assertSessionHasErrors($field);

        $this->assertDatabaseCount(
            'inventory_movements',
            0
        );

        $this->assertSame(
            '0.000',
            $this->ingredient->fresh()->quantity
        );
    }

    public function test_movements_can_be_searched_by_ingredient(): void
    {
        $other = Ingredient::factory()->create([
            'name' => 'Tomato Sauce',
        ]);

        $this->service->stockIn(
            $this->ingredient->id,
            '10.000'
        );

        $this->service->stockIn(
            $other->id,
            '5.000'
        );

        $this->get(route('inventory-movements.index', [
            'search' => 'mozzarella',
        ]))
            ->assertOk()
            ->assertViewHas('movements', function ($movements) {
                return $movements->total() === 1
                    && $movements->first()->ingredient_id
                    === $this->ingredient->id;
            });
    }

    public function test_movements_can_be_filtered_by_type(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '10.000'
        );

        $this->service->stockOut(
            $this->ingredient->id,
            '2.000'
        );

        $this->get(route('inventory-movements.index', [
            'type' => 'OUT',
        ]))
            ->assertOk()
            ->assertViewHas('movements', function ($movements) {
                return $movements->total() === 1
                    && $movements->first()->type->value === 'OUT';
            });
    }

    public function test_movements_are_paginated(): void
    {
        for ($i = 0; $i < 15; $i++) {
            $this->service->stockIn(
                $this->ingredient->id,
                '1.000'
            );
        }

        $this->get(route('inventory-movements.index', [
            'per_page' => 10,
        ]))
            ->assertOk()
            ->assertViewHas('movements', function ($movements) {
                return $movements->count() === 10
                    && $movements->total() === 15
                    && $movements->lastPage() === 2;
            });
    }

    public function test_movement_cannot_be_deleted_through_http(): void
    {
        $movement = $this->service->stockIn(
            $this->ingredient->id,
            '10.000'
        );

        $this->delete(
            route('inventory-movements.show', $movement)
        )->assertStatus(405);

        $this->assertDatabaseHas('inventory_movements', [
            'id' => $movement->id,
        ]);
    }
}
