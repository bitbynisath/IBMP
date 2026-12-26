<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();

            $table->decimal('amount', 10, 2);
            $table->enum('payment_type', ['FULL_PAYMENT', 'HALF_PAYMENT']);
            $table->enum('payment_status', ['PENDING', 'PAYMENT_SUCCESSFUL'])->default('PENDING');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
