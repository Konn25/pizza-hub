<?php

namespace Tests\Unit;

use App\Enums\IngredientUnit;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ValueError;

class IngredientUnitTest extends TestCase
{
    public static function unitData(): array
    {
        return [
            'kilogram' => [
                'kg',
                IngredientUnit::KILOGRAM,
                'Kilogram (kg)',
            ],

            'gram' => [
                'g',
                IngredientUnit::GRAM,
                'Gram (g)',
            ],

            'liter' => [
                'l',
                IngredientUnit::LITER,
                'Liter (l)',
            ],

            'milliliter' => [
                'ml',
                IngredientUnit::MILLILITER,
                'Milliliter (ml)',
            ],

            'piece' => [
                'pcs',
                IngredientUnit::PIECE,
                'Piece (pcs)',
            ],
        ];
    }

    #[DataProvider('unitData')]
    public function test_unit_values_and_labels(
        string $value,
        IngredientUnit $expected,
        string $label
    ): void {
        $unit = IngredientUnit::from($value);

        $this->assertSame($expected, $unit);
        $this->assertSame($value, $unit->value);
        $this->assertSame($label, $unit->label());
    }

    public function test_try_from_returns_null_for_invalid_unit(): void
    {
        $this->assertNull(
            IngredientUnit::tryFrom('invalid')
        );
    }

    public function test_from_throws_exception_for_invalid_unit(): void
    {
        $this->expectException(ValueError::class);

        IngredientUnit::from('invalid');
    }
}
