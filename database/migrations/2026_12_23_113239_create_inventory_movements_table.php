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
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ingredient_id')
                ->constrained('ingredients')
                ->restrictOnDelete();

            $table->string('type', 20);

            $table->decimal('quantity', 12, 3);
            $table->decimal('quantity_before', 12, 3);
            $table->decimal('quantity_after', 12, 3);

            $table->string('unit', 20);
            $table->text('note')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index(['ingredient_id', 'created_at']);
            $table->index('created_at');
        });

        DB::statement("ALTER TABLE inventory_movements
            ADD CONSTRAINT inventory_movements_quantity_check
            CHECK (quantity > 0)");

        DB::statement("ALTER TABLE inventory_movements
            ADD CONSTRAINT inventory_movements_balance_check
            CHECK (
                quantity_before >= 0
                AND quantity_after >= 0
            )
        ");

        DB::statement("ALTER TABLE inventory_movements
            ADD CONSTRAINT inventory_movements_type_check
            CHECK (type IN ('IN', 'OUT', 'OPENING'))
        ");

        DB::statement("ALTER TABLE inventory_movements
            ADD CONSTRAINT inventory_movements_unit_check
            CHECK (unit IN ('kg', 'g', 'l', 'ml', 'pcs'))
        ");

        DB::statement("ALTER TABLE inventory_movements
                        ADD CONSTRAINT inventory_movements_calculation_check
                        CHECK ((
                                    type = 'IN'
                                    AND quantity_after = quantity_before + quantity
                                )
                                OR
                                (
                                    type = 'OUT'
                                    AND quantity_after = quantity_before - quantity
                                )
                                OR
                                (
                                    type = 'OPENING'
                                    AND quantity_before = 0
                                    AND quantity_after = quantity
                                )
                            )
        ");

        DB::statement("CREATE UNIQUE INDEX inventory_movements_opening_unique
                        ON inventory_movements (ingredient_id)
                        WHERE type = 'OPENING'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};
