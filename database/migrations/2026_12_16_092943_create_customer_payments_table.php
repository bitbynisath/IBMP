
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_payments', function (Blueprint $table) {
            $table->id();

            $table->string('payment_number')->unique();

            // TODO: add ->constrained('customers')->restrictOnDelete() when customer is connected
            $table->foreignId('customer_id')->nullable()->index();

            $table->decimal('total_amount', 12, 2);

            $table->decimal('paid_amount', 12, 2)->default(0);

            $table->decimal('balance_amount', 12, 2);

            $table->enum('payment_type', [
                'full',
                'installment'
            ]);

            $table->enum('payment_status', [
                'pending',
                'partially_paid',
                'paid',
                'cancelled'
            ])->default('pending');

            $table->text('description')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_payments');
    }
};
