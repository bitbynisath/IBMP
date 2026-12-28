<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->restrictOnDelete();
            $table->foreignId('item_id')->nullable()->constrained('service_items')->restrictOnDelete();
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->foreignId('payment_id')->nullable()->constrained('payments')->restrictOnDelete();
            $table->enum('status', ['SCHEDULED', 'CONFIRMED', 'ARRIVED', 'COMPLETED', 'RESCHEDULED', 'CANCELLED', 'NO_SHOW'])->default('SCHEDULED');
            $table->string('case_reason', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['appointment_date', 'branch_id']);
        });

        Schema::table('service_deliveries', function (Blueprint $table) {
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('service_deliveries', function (Blueprint $table) {
            $table->dropForeign(['booking_id']);
        });
        Schema::dropIfExists('bookings');
    }
};
