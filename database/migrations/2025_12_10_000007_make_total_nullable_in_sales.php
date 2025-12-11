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
            // Make total nullable with default 0
            if (Schema::hasColumn('sales', 'total')) {
                $table->decimal('total', 10, 2)->default(0)->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            if (Schema::hasColumn('sales', 'total')) {
                $table->decimal('total', 10, 2)->nullable(false)->change();
            }
        });
    }
};
