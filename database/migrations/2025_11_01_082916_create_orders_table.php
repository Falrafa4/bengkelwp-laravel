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
        Schema::create('orders', function (Blueprint $table) {
            $table->id('order_number');
            $table->foreignId('customer_id')
                ->constrained('customers', 'customer_id')
                ->onUpdate('cascade');
            $table->foreignId('service_id')
                ->constrained('services', 'service_id');
            $table->date('order_date');
            $table->string('street_name', 100);
            $table->string('district', 100);
            $table->string('city/regency', 100);
            $table->string('province', 100);
            $table->string('postal_code', 5);
            $table->string('detail_address', 255)->nullable();
            $table->date('estimate_time')->nullable();
            $table->enum('status', ['Menunggu Penawaran', 'Penawaran Diterbitkan', 'Negosiasi Penawaran', 'Dalam Proses', 'Menunggu Pembayaran', 'Pembayaran Sedang Dikonfirmasi', 'Selesai', 'Dibatalkan'])
                ->default('Menunggu Penawaran');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
