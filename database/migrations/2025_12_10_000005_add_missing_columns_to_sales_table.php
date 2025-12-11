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
            // Add items column if missing
            if (!Schema::hasColumn('sales', 'items')) {
                $table->json('items')->nullable()->after('type');
            }

            // Add credit_name if missing
            if (!Schema::hasColumn('sales', 'credit_name')) {
                $table->string('credit_name')->nullable()->after('payment_method');
            }

            // Add user_id if missing (for consistency with Sale model)
            if (!Schema::hasColumn('sales', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete()->after('id');
            }

            // Add invoice_no if missing
            if (!Schema::hasColumn('sales', 'invoice_no')) {
                $table->string('invoice_no')->unique()->nullable()->after('user_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $columns = ['items', 'credit_name', 'user_id', 'invoice_no'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('sales', $column)) {
                    if ($column === 'user_id') {
                        $table->dropForeignKeyIfExists(['user_id']);
                    }
                    $table->dropColumn($column);
                }
            }
        });
    }
};
