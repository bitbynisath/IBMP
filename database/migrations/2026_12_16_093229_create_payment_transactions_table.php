
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_payment_id')
                ->constrained('customer_payments')
                ->restrictOnDelete();

            $table->foreignId('payment_installment_id')
                ->nullable()
                ->constrained('payment_installments')
                ->restrictOnDelete();

            $table->string('transaction_number')->unique();

            $table->decimal('amount', 12, 2);

            $table->enum('payment_method', [
                'cash',
                'card',
                'bank_transfer',
                'online'
            ]);

            $table->string('reference_number')->nullable();

            $table->dateTime('payment_date');

            $table->enum('status', [
                'pending',
                'successful',
                'failed',
                'refunded'
            ])->default('pending');

            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
