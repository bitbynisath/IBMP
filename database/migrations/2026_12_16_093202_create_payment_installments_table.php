
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_installments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_payment_id')
                ->constrained('customer_payments')
                ->cascadeOnDelete();

            $table->unsignedInteger('installment_number');

            $table->decimal('installment_amount', 12, 2);
            $table->decimal('paid_amount', 12, 2)->default(0);

            $table->date('due_date');

            $table->enum('status', [
                'pending',
                'partially_paid',
                'paid',
                'overdue',
            ])->default('pending');

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->unique(
                ['customer_payment_id', 'installment_number'],
                'pay_inst_cust_inst_no_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_installments');
    }
};
