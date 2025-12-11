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
        if (! Schema::hasTable('sales')) {
            Schema::create('sales', function (Blueprint $table) {
                $table->id();
                $table->string('invoice_no')->unique();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->enum('type', ['retail', 'wholesale', 'thakubin']);
                $table->json('items');
                $table->decimal('total_amount', 10, 2);
                $table->enum('payment_method', ['cash', 'card', 'credit', 'online', 'bank_transfer', 'cod'])->nullable();
                $table->string('credit_name')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};