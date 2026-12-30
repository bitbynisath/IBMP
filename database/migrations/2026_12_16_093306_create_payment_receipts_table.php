
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_receipts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_payment_id')
                ->constrained('customer_payments')
                ->restrictOnDelete();

            $table->foreignId('payment_transaction_id')
                ->unique()
                ->constrained('payment_transactions')
                ->restrictOnDelete();

            $table->string('receipt_number')->unique();
            $table->decimal('amount', 12, 2);
            $table->dateTime('issued_at');

            $table->string('file_path')->nullable();

            $table->foreignId('generated_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_receipts');
    }
};
