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
        Schema::create('transfers', function (Blueprint $table) {
        $table->id();
        $table->string('transfer_no')->unique(); // TRF-0001
        $table->enum('from_type', ['warehouse']);
        $table->enum('to_type', ['shop']);
        $table->json('items'); // [{product_id, qty}]
        $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
        $table->string('status')->default('completed');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
