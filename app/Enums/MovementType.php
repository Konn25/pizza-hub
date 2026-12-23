<?php

namespace App\Enums;

enum MovementType: string
{
    case IN = 'IN';
    case OUT = 'OUT';
    case OPENING = 'OPENING';

    public function label(): string
    {
        return match ($this) {
            self::IN => 'Stock IN',
            self::OUT => 'Stock OUT',
            self::OPENING => 'Opening balance',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::IN => 'bg-success',
            self::OUT => 'bg-danger',
            self::OPENING => 'bg-secondary',
        };
    }
}
