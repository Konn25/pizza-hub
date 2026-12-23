<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InventoryMovementDatabaseTest extends TestCase
{
    use RefreshDatabase;

    private function validMovement(
        array $overrides = []
    ): array {
        return array_replace([
            'ingredient_id' => Ingredient::factory()->create()->id,
            'type' => 'IN',
            'quantity' => '5.000',
            'quantity_before' => '0.000',
            'quantity_after' => '5.000',
            'unit' => 'kg',
            'note' => 'Database test',
            'created_at' => now(),
        ], $overrides);
    }

    public static function invalidMovements(): array
    {
        return [
            'invalid foreign key' => [
                ['ingredient_id' => 999999],
                '23503',
            ],

            'zero quantity' => [
                ['quantity' => '0.000'],
                '23514',
            ],

            'negative quantity' => [
                ['quantity' => '-5.000'],
                '23514',
            ],

            'negative quantity before' => [
                ['quantity_before' => '-1.000'],
                '23514',
            ],

            'negative quantity after' => [
                ['quantity_after' => '-1.000'],
                '23514',
            ],

            'invalid movement type' => [
                ['type' => 'INVALID'],
                '23514',
            ],

            'invalid unit' => [
                ['unit' => 'invalid'],
                '23514',
            ],

            'invalid stock calculation' => [
                ['quantity_after' => '99.000'],
                '23514',
            ],

            'invalid opening balance' => [
                [
                    'type' => 'OPENING',
                    'quantity_before' => '2.000',
                    'quantity_after' => '7.000',
                ],
                '23514',
            ],
        ];
    }

    #[DataProvider('invalidMovements')]
    public function test_database_rejects_invalid_movement(
        array $overrides,
        string $expectedSqlState
    ): void {
        $payload = $this->validMovement($overrides);

        try {
            DB::transaction(function () use ($payload) {
                DB::table('inventory_movements')
                    ->insert($payload);
            });

            $this->fail(
                'Expected database constraint violation.'
            );
        } catch (QueryException $exception) {
            $this->assertSame(
                $expectedSqlState,
                $exception->errorInfo[0]
            );
        }

        $this->assertDatabaseCount(
            'inventory_movements',
            0
        );
    }

    public function test_only_one_opening_movement_is_allowed(): void
    {
        $payload = $this->validMovement([
            'type' => 'OPENING',
        ]);

        DB::table('inventory_movements')
            ->insert($payload);

        try {
            DB::transaction(function () use ($payload) {
                DB::table('inventory_movements')
                    ->insert($payload);
            });

            $this->fail(
                'Expected unique constraint violation.'
            );
        } catch (QueryException $exception) {
            $this->assertSame(
                '23505',
                $exception->errorInfo[0]
            );
        }

        $this->assertDatabaseCount(
            'inventory_movements',
            1
        );
    }
}
