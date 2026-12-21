<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\IngredientUnit;
use App\Enums\StockStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'description', 'quantity', 'min_quantity', 'unit', 'purchase_price',];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'min_quantity' => 'decimal:3',
            'purchase_price' => 'decimal:2',
            'unit' => IngredientUnit::class,
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    protected function stockStatus(): Attribute
    {
        return Attribute::make(
            get: fn() => match (true) {
                $this->quantity == 0 => StockStatus::OUT_OF_STOCK,

                $this->quantity < $this->min_quantity => StockStatus::LOW_STOCK,

                default => StockStatus::IN_STOCK,
            }
        );
    }


    #[Scope]
    protected function lowStock(Builder $query): Builder
    {
        return $query->where('quantity', '>', 0)
            ->whereColumn('quantity', '<', 'min_quantity');
    }

    #[Scope]
    protected function outOfStock(Builder $query): Builder
    {
        return $query->where('quantity', 0);
    }

    #[Scope]
    protected function inStock(Builder $query): Builder
    {
        return $query->where('quantity', '>', 0)
            ->whereColumn('quantity', '>=', 'min_quantity');
    }
}
