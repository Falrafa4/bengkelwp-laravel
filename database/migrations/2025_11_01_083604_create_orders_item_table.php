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
        Schema::create('orders_item', function (Blueprint $table) {
            $table->id('item_id');
            $table->foreignId('order_number')
                ->constrained('orders', 'order_number')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('item_name', 100);
            $table->string('image_design', 255);
            $table->text('material');
            $table->integer('quantity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders_item');
    }
};
