<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->increments('payment_id');

            $table->unsignedInteger('customer_id');
            $table->foreign('customer_id')->references('customer_id')->on('customers');

            $table->decimal('amount', 10, 2);
            $table->enum('payment_type', ['FULL_PAYMENT', 'HALF_PAYMENT']);
            $table->enum('payment_status', ['PENDING', 'PAYMENT_SUCCESSFUL'])->default('PENDING');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};