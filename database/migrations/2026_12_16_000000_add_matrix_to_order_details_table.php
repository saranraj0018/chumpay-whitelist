<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The column was later added to the original create migration, so databases
     * migrated before that change never received it.
     */
    public function up(): void
    {
        if (Schema::hasColumn('order_details', 'matrix')) {
            return;
        }

        Schema::table('order_details', function (Blueprint $table) {
            $table->json('matrix')->nullable()->after('weight');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left as a no-op: on fresh databases the column belongs
        // to the original create migration and must not be dropped here.
    }
};
