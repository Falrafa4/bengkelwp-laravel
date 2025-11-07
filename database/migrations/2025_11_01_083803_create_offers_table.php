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
        Schema::create('offers', function (Blueprint $table) {
            $table->id('offer_id');
            $table->foreignId('order_number')
                ->constrained('orders', 'order_number')
                ->onUpdate('cascade');
            $table->string('letter', 255);
            $table->integer('price');
            $table->date('estimate_time');
            $table->date('offer_date');
            $table->time('offer_time');
            $table->enum('status', ['Diterbitkan', 'Negosiasi', 'Disetujui', 'Terbit Baru'])
                ->default('Diterbitkan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
