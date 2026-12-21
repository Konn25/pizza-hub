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
        DB::statement("
            ALTER TABLE ingredients
            ADD CONSTRAINT ingredients_quantity_check
            CHECK (quantity >= 0)
        ");

        DB::statement("
            ALTER TABLE ingredients
            ADD CONSTRAINT ingredients_min_quantity_check
            CHECK (min_quantity >= 0)
        ");

        DB::statement("
            ALTER TABLE ingredients
            ADD CONSTRAINT ingredients_purchase_price_check
            CHECK (purchase_price >= 0)
        ");

        DB::statement("
            ALTER TABLE ingredients
            ADD CONSTRAINT ingredients_unit_check
            CHECK (unit IN ('kg', 'g', 'l', 'ml', 'pcs'))
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE ingredients
            DROP CONSTRAINT ingredients_quantity_check,
            DROP CONSTRAINT ingredients_min_quantity_check,
            DROP CONSTRAINT ingredients_purchase_price_check,
            DROP CONSTRAINT ingredients_unit_check
        ");
    }
};
