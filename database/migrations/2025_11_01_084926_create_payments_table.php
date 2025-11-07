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
            $table->id('payment_id');
            $table->foreignId('order_number')
                ->constrained('orders', 'order_number')
                ->onUpdate('cascade');
            $table->enum('payment_method', ['BCA', 'Mandiri']);
            $table->integer('total_payment');
            $table->string('payment_proof', 255);
            $table->enum('payment_status', ['Sedang Dikonfirmasi', 'Lunas']);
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
