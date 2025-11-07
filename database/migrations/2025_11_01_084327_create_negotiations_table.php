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
        Schema::create('negotiations', function (Blueprint $table) {
            $table->id('negotiation_id');
            $table->foreignId('offer_id')
                ->constrained('offers', 'offer_id');
            $table->dateTime('negotiation_time');
            $table->enum('negotiation_type', ['Harga', 'Estimasi', 'Harga & Estimasi', 'Lainnya']);
            $table->integer('price')->nullable();
            $table->date('estimate')->nullable();
            $table->text('note');
            $table->enum('status', ['Menunggu', 'Diterbitkan Penawaran Baru']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('negotiations');
    }
};
