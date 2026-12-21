<?php


namespace App\Enums;

enum IngredientUnit: string
{
    case KILOGRAM = 'kg';
    case GRAM = 'g';
    case LITER = 'l';
    case MILLILITER = 'ml';
    case PIECE = 'pcs';

    public function label(): string
    {
        return match ($this) {
            self::KILOGRAM => 'Kilogram (kg)',
            self::GRAM => 'Gram (g)',
            self::LITER => 'Liter (l)',
            self::MILLILITER => 'Milliliter (ml)',
            self::PIECE => 'Piece (pcs)',
        };
    }
}
