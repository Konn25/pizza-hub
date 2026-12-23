<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("INSERT INTO inventory_movements (
                ingredient_id,
                type,
                quantity,
                quantity_before,
                quantity_after,
                unit,
                note,
                created_at
            )
            SELECT
                id,
                'OPENING',
                quantity,
                0,
                quantity,
                unit,
                'Opening balance imported from existing inventory',
                CURRENT_TIMESTAMP
            FROM ingredients
            WHERE quantity > 0
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        DB::table('inventory_movements')
            ->where('type', 'OPENING')
            ->delete();
    }
};
