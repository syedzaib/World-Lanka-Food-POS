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
        Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->string('sale_no')->unique(); // SL-0001
        $table->enum('type', ['retail', 'wholesale', 'thakubin']);
        $table->enum('payment_method', [
            'cash',
            'card',
            'credit',
            'online',
            'bank_transfer',
            'cod'
        ]);
        $table->string('customer_name')->nullable(); // for credit / wholesale
        $table->decimal('total', 10, 2);
        $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
