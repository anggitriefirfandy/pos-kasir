<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();          // nomor struk
            $table->foreignId('user_id')->constrained(); // kasir
            $table->decimal('subtotal', 14, 2);
            $table->decimal('discount', 14, 2)->default(0);
            $table->decimal('tax', 14, 2)->default(0);
            $table->decimal('total', 14, 2);
            $table->decimal('total_cost', 14, 2)->default(0); // total modal
            $table->decimal('profit', 14, 2)->default(0);     // laba kotor
            $table->decimal('paid', 14, 2);
            $table->decimal('change', 14, 2)->default(0);
            $table->string('payment_method')->default('cash'); // cash, qris, transfer, debit
            $table->string('customer_name')->nullable();
            $table->string('status')->default('completed');    // completed, refunded
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
