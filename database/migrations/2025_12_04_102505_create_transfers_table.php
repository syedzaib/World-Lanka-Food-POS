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
        if (!Schema::hasTable('transfers')) {
            Schema::create('transfers', function (Blueprint $table) {
                $table->id();
                $table->string('transfer_no')->unique(); // TRF-0001, auto-generated
                $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
                $table->json('items'); // [{product_id, qty}]
                $table->enum('status', ['pending', 'completed', 'cancelled'])->default('completed');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
