<?php

namespace Tests\Feature;

use App\Enums\MovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\Ingredient;
use App\Models\InventoryMovement;
use App\Services\InventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class InventoryServiceTest extends TestCase
{
    use RefreshDatabase;

    private InventoryService $service;

    private Ingredient $ingredient;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(InventoryService::class);

        $this->ingredient = Ingredient::factory()->create([
            'quantity' => '0.000',
            'min_quantity' => '5.000',
            'unit' => 'kg',
        ]);
    }

    public function test_stock_in_increases_quantity(): void
    {
        $movement = $this->service->stockIn(
            $this->ingredient->id,
            '10.500',
            'Supplier delivery'
        );

        $this->assertSame(
            '10.500',
            $this->ingredient->fresh()->quantity
        );

        $this->assertSame(
            MovementType::IN,
            $movement->type
        );

        $this->assertSame('0.000', $movement->quantity_before);
        $this->assertSame('10.500', $movement->quantity);
        $this->assertSame('10.500', $movement->quantity_after);

        $this->assertDatabaseHas('inventory_movements', [
            'ingredient_id' => $this->ingredient->id,
            'type' => 'IN',
            'quantity' => '10.500',
            'quantity_before' => '0.000',
            'quantity_after' => '10.500',
            'unit' => 'kg',
            'note' => 'Supplier delivery',
        ]);
    }

    public function test_stock_out_decreases_quantity(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '20.000'
        );

        $movement = $this->service->stockOut(
            $this->ingredient->id,
            '7.500',
            'Pizza production'
        );

        $this->assertSame(
            '12.500',
            $this->ingredient->fresh()->quantity
        );

        $this->assertSame(MovementType::OUT, $movement->type);
        $this->assertSame('20.000', $movement->quantity_before);
        $this->assertSame('7.500', $movement->quantity);
        $this->assertSame('12.500', $movement->quantity_after);

        $this->assertDatabaseCount('inventory_movements', 2);
    }

    public function test_entire_stock_can_be_removed(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '10.000'
        );

        $this->service->stockOut(
            $this->ingredient->id,
            '10.000'
        );

        $this->assertSame(
            '0.000',
            $this->ingredient->fresh()->quantity
        );
    }

    public function test_insufficient_stock_throws_exception(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '5.000'
        );

        $this->expectException(
            InsufficientStockException::class
        );

        $this->service->stockOut(
            $this->ingredient->id,
            '10.000'
        );
    }

    public function test_insufficient_stock_does_not_modify_inventory(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '5.000'
        );

        try {
            $this->service->stockOut(
                $this->ingredient->id,
                '10.000'
            );

            $this->fail(
                'Expected InsufficientStockException.'
            );
        } catch (InsufficientStockException $exception) {
            $this->assertSame('5.000', $exception->available);
            $this->assertSame('10.000', $exception->requested);
        }

        $this->assertSame(
            '5.000',
            $this->ingredient->fresh()->quantity
        );

        $this->assertDatabaseCount('inventory_movements', 1);
    }

    public function test_decimal_calculation_is_precise(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '0.100'
        );

        $this->service->stockIn(
            $this->ingredient->id,
            '0.200'
        );

        $this->assertSame(
            '0.300',
            $this->ingredient->fresh()->quantity
        );
    }

    public function test_multiple_movements_are_recorded(): void
    {
        $this->service->stockIn($this->ingredient->id, '10.000');
        $this->service->stockIn($this->ingredient->id, '5.000');
        $this->service->stockOut($this->ingredient->id, '3.000');

        $this->assertSame(
            '12.000',
            $this->ingredient->fresh()->quantity
        );

        $this->assertDatabaseCount('inventory_movements', 3);

        $latestMovement = InventoryMovement::latest('id')
            ->firstOrFail();

        $this->assertSame(
            '12.000',
            $latestMovement->quantity_after
        );
    }

    public static function invalidQuantities(): array
    {
        return [
            'zero' => ['0'],
            'decimal zero' => ['0.000'],
            'negative' => ['-5.000'],
            'empty' => [''],
            'text' => ['invalid'],
            'too many decimals' => ['1.1234'],
            'too large' => ['1000000000.000'],
            'scientific notation' => ['1e3'],
            'comma separator' => ['1,500'],
            'whitespace' => [' 5.000 '],
        ];
    }

    #[DataProvider('invalidQuantities')]
    public function test_invalid_quantity_is_rejected(
        string $quantity
    ): void {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->service->stockIn(
            $this->ingredient->id,
            $quantity
        );
    }


    public function test_minimum_quantity_is_accepted(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '0.001'
        );

        $this->assertSame(
            '0.001',
            $this->ingredient->fresh()->quantity
        );
    }

    public function test_maximum_quantity_is_accepted(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '999999999.999'
        );

        $this->assertSame(
            '999999999.999',
            $this->ingredient->fresh()->quantity
        );
    }

    public function test_stock_overflow_is_rejected(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '999999999.999'
        );

        $this->expectException(
            InvalidArgumentException::class
        );

        $this->service->stockIn(
            $this->ingredient->id,
            '0.001'
        );
    }

    public function test_note_cannot_exceed_500_characters(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        $this->service->stockIn(
            $this->ingredient->id,
            '1.000',
            str_repeat('a', 501)
        );
    }

    public function test_stock_is_rolled_back_when_movement_insert_fails(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '10.000'
        );

        DB::statement("
        ALTER TABLE inventory_movements
        ADD CONSTRAINT test_reject_movement
        CHECK (note IS DISTINCT FROM 'FORCE_FAILURE')
    ");

        try {
            try {
                $this->service->stockIn(
                    $this->ingredient->id,
                    '5.000',
                    'FORCE_FAILURE'
                );

                $this->fail(
                    'Expected a database constraint violation.'
                );
            } catch (QueryException $exception) {
                $this->assertSame(
                    '23514',
                    $exception->errorInfo[0]
                );
            }

            $this->assertSame(
                '10.000',
                $this->ingredient->fresh()->quantity
            );

            $this->assertDatabaseCount(
                'inventory_movements',
                1
            );
        } finally {
            DB::statement("
            ALTER TABLE inventory_movements
            DROP CONSTRAINT test_reject_movement
        ");
        }
    }

    public function test_inventory_matches_movement_history(): void
    {
        $this->service->stockIn(
            $this->ingredient->id,
            '20.500'
        );

        $this->service->stockOut(
            $this->ingredient->id,
            '5.200'
        );

        $this->service->stockIn(
            $this->ingredient->id,
            '3.100'
        );

        $this->service->stockOut(
            $this->ingredient->id,
            '2.400'
        );

        $result = DB::table('inventory_movements')
            ->where('ingredient_id', $this->ingredient->id)
            ->selectRaw("
            COALESCE(
                SUM(
                    CASE
                        WHEN type IN ('IN', 'OPENING')
                            THEN quantity
                        WHEN type = 'OUT'
                            THEN -quantity
                        ELSE 0
                    END
                ),
                0
            ) AS calculated_stock
        ")
            ->first();

        $this->assertSame(
            '16.000',
            $this->ingredient->fresh()->quantity
        );

        $this->assertSame(
            $this->ingredient->fresh()->quantity,
            (string) $result->calculated_stock
        );
    }

    public function test_movement_history_forms_a_consistent_chain(): void
    {
        $this->service->stockIn($this->ingredient->id, '10.000');
        $this->service->stockOut($this->ingredient->id, '3.000');
        $this->service->stockIn($this->ingredient->id, '5.000');

        $movements = $this->ingredient->movements()
            ->orderBy('id')
            ->get();

        $previousQuantity = '0.000';

        foreach ($movements as $movement) {
            $this->assertSame(
                $previousQuantity,
                $movement->quantity_before
            );

            $previousQuantity = $movement->quantity_after;
        }

        $this->assertSame(
            $previousQuantity,
            $this->ingredient->fresh()->quantity
        );
    }
}
