<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Make sale_no nullable so it can be auto-generated
            if (Schema::hasColumn('sales', 'sale_no')) {
                $table->string('sale_no')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Revert back to not nullable if needed
            if (Schema::hasColumn('sales', 'sale_no')) {
                $table->string('sale_no')->nullable(false)->change();
            }
        });
    }
};
