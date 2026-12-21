<?php

namespace Tests\Feature;

use App\Enums\IngredientUnit;
use App\Enums\StockStatus;
use App\Models\Ingredient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class IngredientStockStatusTest extends TestCase
{
    use RefreshDatabase;

    public static function stockStatusData(): array
    {
        return [
            'zero quantity' => [
                '0.000',
                '5.000',
                StockStatus::OUT_OF_STOCK,
            ],

            'small positive quantity' => [
                '0.001',
                '5.000',
                StockStatus::LOW_STOCK,
            ],

            'just below minimum' => [
                '4.999',
                '5.000',
                StockStatus::LOW_STOCK,
            ],

            'exact minimum' => [
                '5.000',
                '5.000',
                StockStatus::IN_STOCK,
            ],

            'just above minimum' => [
                '5.001',
                '5.000',
                StockStatus::IN_STOCK,
            ],

            'zero quantity and minimum' => [
                '0.000',
                '0.000',
                StockStatus::OUT_OF_STOCK,
            ],

            'zero minimum' => [
                '1.000',
                '0.000',
                StockStatus::IN_STOCK,
            ],
        ];
    }

    #[DataProvider('stockStatusData')]
    public function test_stock_status_is_calculated_correctly(
        string $quantity,
        string $minimum,
        StockStatus $expected
    ): void {
        $ingredient = Ingredient::factory()->create([
            'quantity' => $quantity,
            'min_quantity' => $minimum,
        ]);

        $this->assertSame(
            $expected,
            $ingredient->stock_status
        );
    }

    public function test_low_stock_scope(): void
    {
        $low = Ingredient::factory()->lowStock()->create();

        Ingredient::factory()->inStock()->create();
        Ingredient::factory()->outOfStock()->create();

        $result = Ingredient::query()->lowStock()->get();

        $this->assertCount(1, $result);
        $this->assertTrue($result->first()->is($low));
    }

    public function test_out_of_stock_scope(): void
    {
        $out = Ingredient::factory()->outOfStock()->create();

        Ingredient::factory()->lowStock()->create();
        Ingredient::factory()->inStock()->create();

        $result = Ingredient::query()->outOfStock()->get();

        $this->assertCount(1, $result);
        $this->assertTrue($result->first()->is($out));
    }

    public function test_in_stock_scope(): void
    {
        $in = Ingredient::factory()->inStock()->create();

        Ingredient::factory()->lowStock()->create();
        Ingredient::factory()->outOfStock()->create();

        $result = Ingredient::query()->inStock()->get();

        $this->assertCount(1, $result);
        $this->assertTrue($result->first()->is($in));
    }

    public function test_unit_is_cast_to_enum(): void
    {
        $ingredient = Ingredient::factory()->create([
            'unit' => 'kg',
        ]);

        $this->assertSame(
            IngredientUnit::KILOGRAM,
            $ingredient->fresh()->unit
        );
    }

    public function test_decimal_values_are_cast_correctly(): void
    {
        $ingredient = Ingredient::factory()->create([
            'quantity' => '25.5',
            'min_quantity' => '5',
            'purchase_price' => '2490',
        ])->fresh();

        $this->assertSame('25.500', $ingredient->quantity);
        $this->assertSame('5.000', $ingredient->min_quantity);
        $this->assertSame('2490.00', $ingredient->purchase_price);
    }
}
