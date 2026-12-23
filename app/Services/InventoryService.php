<?php

namespace App\Services;

use App\Enums\MovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\Ingredient;
use App\Models\InventoryMovement;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryService
{
    public function stockIn(
        int $ingredientId,
        string $quantity,
        ?string $note = null
    ): InventoryMovement {
        return $this->move(
            $ingredientId,
            MovementType::IN,
            $quantity,
            $note
        );
    }

    public function stockOut(
        int $ingredientId,
        string $quantity,
        ?string $note = null
    ): InventoryMovement {
        return $this->move(
            $ingredientId,
            MovementType::OUT,
            $quantity,
            $note
        );
    }

    private function move(
        int $ingredientId,
        MovementType $type,
        string $quantity,
        ?string $note
    ): InventoryMovement {
        if (! preg_match('/^\d{1,9}(\.\d{1,3})?$/D', $quantity)) {
            throw new InvalidArgumentException(
                'Invalid quantity format.'
            );
        }

        $amount = BigDecimal::of($quantity)->toScale(3, RoundingMode::UNNECESSARY);

        if ($amount->isLessThanOrEqualTo('0')) {
            throw new InvalidArgumentException(
                'Quantity must be greater than zero.'
            );
        }

        if ($note !== null && mb_strlen($note) > 500) {
            throw new InvalidArgumentException(
                'Note cannot exceed 500 characters.'
            );
        }

        return DB::transaction(function () use (
            $ingredientId,
            $type,
            $amount,
            $note
        ) {
            $ingredient = Ingredient::query()
                ->lockForUpdate()
                ->findOrFail($ingredientId);

            $before = BigDecimal::of(
                $ingredient->quantity
            );

            if (
                $type === MovementType::OUT
                && $amount->isGreaterThan($before)
            ) {
                throw new InsufficientStockException(
                    (string) $before,
                    (string) $amount
                );
            }

            $after = match ($type) {
                MovementType::IN => $before->plus($amount),

                MovementType::OUT => $before->minus($amount),

                default => throw new InvalidArgumentException(
                    'Unsupported movement type.'
                ),
            };

            if ($after->isGreaterThan('999999999.999')) {
                throw new InvalidArgumentException(
                    'Maximum stock quantity exceeded.'
                );
            }

            $ingredient->quantity = (string) $after;
            $ingredient->save();

            return $ingredient->movements()->create([
                'type' => $type,
                'quantity' => (string) $amount,
                'quantity_before' => (string) $before,
                'quantity_after' => (string) $after,
                'unit' => $ingredient->unit,
                'note' => $note,
            ]);
        }, 3);
    }
}
