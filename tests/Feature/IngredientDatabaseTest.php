<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class IngredientDatabaseTest extends TestCase
{
    use RefreshDatabase;

    private function validRow(array $overrides = []): array
    {
        return array_replace([
            'category_id' => Category::factory()->create()->id,
            'name' => 'Mozzarella',
            'quantity' => '25.500',
            'min_quantity' => '5.000',
            'unit' => 'kg',
            'purchase_price' => '2490.00',
        ], $overrides);
    }

    private function assertSqlState(string $expected, callable $operation): void
    {
        try {
            DB::transaction($operation);
        } catch (QueryException $exception) {
            $this->assertSame(
                $expected,
                $exception->errorInfo[0] ?? null
            );

            return;
        }

        $this->fail(
            "Expected SQLSTATE {$expected} was not thrown."
        );
    }

    public function test_invalid_category_is_rejected_by_database(): void
    {
        $row = $this->validRow([
            'category_id' => 999999,
        ]);

        $this->assertSqlState('23503', function () use ($row) {
            DB::table('ingredients')->insert($row);
        });
    }

    public function test_duplicate_name_is_rejected_by_database(): void
    {
        $ingredient = Ingredient::factory()->create([
            'name' => 'Mozzarella',
        ]);

        $row = $this->validRow([
            'category_id' => $ingredient->category_id,
            'name' => 'Mozzarella',
        ]);

        $this->assertSqlState('23505', function () use ($row) {
            DB::table('ingredients')->insert($row);
        });
    }

    public function test_category_with_ingredients_cannot_be_deleted(): void
    {
        $ingredient = Ingredient::factory()->create();

        $this->assertSqlState('23503', function () use ($ingredient) {
            DB::table('categories')
                ->where('id', $ingredient->category_id)
                ->delete();
        });

        $this->assertDatabaseHas('categories', [
            'id' => $ingredient->category_id,
        ]);
    }

    public static function invalidDatabaseValues(): array
    {
        return [
            'negative quantity' => [
                'quantity',
                '-1',
            ],

            'negative minimum' => [
                'min_quantity',
                '-1',
            ],

            'negative price' => [
                'purchase_price',
                '-1',
            ],

            'invalid unit' => [
                'unit',
                'invalid',
            ],
        ];
    }

    #[DataProvider('invalidDatabaseValues')]
    public function test_check_constraints_reject_invalid_values(string $field, string $value): void
    {
        $row = $this->validRow([
            $field => $value,
        ]);

        $this->assertSqlState('23514', function () use ($row) {
            DB::table('ingredients')->insert($row);
        });

        $this->assertDatabaseCount('ingredients', 0);
    }
}
