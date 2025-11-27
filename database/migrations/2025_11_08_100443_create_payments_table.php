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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('payment_type'); // bank_transfer, credit_card, gopay, dll
            $table->string('transaction_id')->unique(); // ID transaksi dari Midtrans
            $table->decimal('gross_amount', 10, 2);
            $table->string('currency')->default('IDR');
            $table->string('transaction_status');
            $table->string('payment_code')->nullable();
            $table->dateTime('transaction_time');
            $table->dateTime('payment_time')->nullable();
            $table->dateTime('expiry_time')->nullable();
            $table->text('metadata')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
