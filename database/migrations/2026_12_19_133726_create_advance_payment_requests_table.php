
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advance_payment_requests', function (Blueprint $table) {
            $table->id();

            // Related application
            $table->foreignId('application_id')
                ->constrained('applications')
                ->restrictOnDelete();

            // Request details
            $table->string('request_number', 50)->unique();
            $table->decimal('requested_amount', 12, 2);
            $table->string('currency', 10)->default('LKR');

            // Request dates
            $table->date('request_date');
            $table->date('due_date')->nullable();

            // Finance payment status
            $table->string('payment_status', 30)->default('Pending');

            $table->timestamps();

            $table->index('payment_status');
            $table->index('request_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advance_payment_requests');
    }
};
