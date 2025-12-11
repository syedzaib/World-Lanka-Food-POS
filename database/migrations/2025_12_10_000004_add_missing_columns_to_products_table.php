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
        Schema::table('products', function (Blueprint $table) {
            // Add name column if missing
            if (!Schema::hasColumn('products', 'name')) {
                $table->string('name')->nullable()->after('sku');
            }

            // Add category_id if missing
            if (!Schema::hasColumn('products', 'category_id')) {
                $table->foreignId('category_id')->nullable()->constrained('categories')->cascadeOnDelete()->after('name');
            }

            // Add price columns if missing
            if (!Schema::hasColumn('products', 'retail_price')) {
                $table->decimal('retail_price', 10, 2)->nullable()->after('category_id');
            }

            if (!Schema::hasColumn('products', 'wholesale_price')) {
                $table->decimal('wholesale_price', 10, 2)->nullable()->after('retail_price');
            }

            if (!Schema::hasColumn('products', 'thakubin_price')) {
                $table->decimal('thakubin_price', 10, 2)->nullable()->after('wholesale_price');
            }

            // Add feature flags if missing
            if (!Schema::hasColumn('products', 'is_grocery')) {
                $table->boolean('is_grocery')->default(false)->after('thakubin_price');
            }

            if (!Schema::hasColumn('products', 'show_on_frontend')) {
                $table->boolean('show_on_frontend')->default(true)->after('is_grocery');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop columns if they exist
            $columns = ['name', 'category_id', 'retail_price', 'wholesale_price', 'thakubin_price', 'is_grocery', 'show_on_frontend'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
