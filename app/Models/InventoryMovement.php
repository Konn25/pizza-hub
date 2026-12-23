<?php

namespace App\Models;

use App\Enums\IngredientUnit;
use App\Enums\MovementType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = [
        'ingredient_id',
        'type',
        'quantity',
        'quantity_before',
        'quantity_after',
        'unit',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'type' => MovementType::class,
            'unit' => IngredientUnit::class,
            'quantity' => 'decimal:3',
            'quantity_before' => 'decimal:3',
            'quantity_after' => 'decimal:3',
        ];
    }

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }
}
