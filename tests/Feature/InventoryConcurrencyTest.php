<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InventoryConcurrencyTest extends TestCase
{
    use DatabaseMigrations;

    public function test_ingredient_row_is_locked_against_other_connections(): void
    {
        $ingredient = Ingredient::factory()->create();

        $default = config('database.default');

        config([
            'database.connections.pgsql_second' =>
            config("database.connections.{$default}"),
        ]);

        DB::purge('pgsql_second');

        $first = DB::connection($default);
        $second = DB::connection('pgsql_second');

        try {
            $first->beginTransaction();

            $first->table('ingredients')
                ->where('id', $ingredient->id)
                ->lockForUpdate()
                ->first();

            $second->beginTransaction();

            $second->statement(
                "SET LOCAL lock_timeout = '500ms'"
            );

            try {
                $second->table('ingredients')
                    ->where('id', $ingredient->id)
                    ->lockForUpdate()
                    ->first();

                $this->fail(
                    'Expected row lock timeout.'
                );
            } catch (QueryException $exception) {
                $this->assertSame(
                    '55P03',
                    $exception->errorInfo[0]
                );
            }
        } finally {
            if ($second->transactionLevel() > 0) {
                $second->rollBack();
            }

            if ($first->transactionLevel() > 0) {
                $first->rollBack();
            }

            DB::disconnect('pgsql_second');
        }
    }
}
