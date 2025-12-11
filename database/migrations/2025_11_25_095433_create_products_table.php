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
        Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('sku')->nullable()->unique();
        $table->string('name');
        $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
        $table->decimal('retail_price', 10, 2)->default(0);
        $table->decimal('wholesale_price', 10, 2)->default(0);
        $table->decimal('thakubin_price', 10, 2)->default(0);
        $table->boolean('is_grocery')->default(false);
        $table->boolean('show_on_frontend')->default(false);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
