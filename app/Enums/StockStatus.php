<?php

namespace App\Enums;

enum StockStatus: string
{
    case IN_STOCK = 'in_stock';
    case LOW_STOCK = 'low_stock';
    case OUT_OF_STOCK = 'out_of_stock';

    public function label(): string
    {
        return match ($this) {
            self::IN_STOCK => 'In stock',
            self::LOW_STOCK => 'Low stock',
            self::OUT_OF_STOCK => 'Out of stock',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::IN_STOCK => 'bg-success',
            self::LOW_STOCK => 'bg-warning text-dark',
            self::OUT_OF_STOCK => 'bg-danger',
        };
    }
}
