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
        Schema::create('customers', function (Blueprint $table) {
            $table->id('customer_id');
            $table->string('email', '100')->unique();
            $table->string('customer_name', '50');
            $table->string('password', '255');
            $table->string('phone', '12');
            $table->enum('account_type', ['Pribadi', 'Perusahaan'])->default('Pribadi');
            $table->string('company_name', '100')->nullable();
            $table->enum('role', ['Admin', 'User'])->default('User');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
