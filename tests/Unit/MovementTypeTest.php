<?php

namespace Tests\Unit;

use App\Enums\MovementType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MovementTypeTest extends TestCase
{
    public static function movementTypes(): array
    {
        return [
            'stock in' => [
                MovementType::IN,
                'IN',
                'Stock IN',
                'bg-success',
            ],

            'stock out' => [
                MovementType::OUT,
                'OUT',
                'Stock OUT',
                'bg-danger',
            ],

            'opening balance' => [
                MovementType::OPENING,
                'OPENING',
                'Opening balance',
                'bg-secondary',
            ],
        ];
    }

    #[DataProvider('movementTypes')]
    public function test_movement_type_properties(
        MovementType $type,
        string $value,
        string $label,
        string $badgeClass
    ): void {
        $this->assertSame($value, $type->value);
        $this->assertSame($label, $type->label());
        $this->assertSame($badgeClass, $type->badgeClass());
    }

    public function test_invalid_movement_type_returns_null(): void
    {
        $this->assertNull(
            MovementType::tryFrom('INVALID')
        );
    }
}
