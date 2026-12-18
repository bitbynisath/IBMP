<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->increments('booking_id');

            $table->unsignedInteger('customer_id');
            $table->foreign('customer_id')->references('customer_id')->on('customers');

            $table->foreignId('branch_id')->constrained('branches');

            $table->unsignedInteger('staff_id')->nullable();
            $table->foreign('staff_id')->references('staff_id')->on('staff');

            $table->unsignedInteger('item_id')->nullable();
            $table->foreign('item_id')->references('item_id')->on('service_items');

            $table->date('appointment_date');
            $table->time('appointment_time');

            $table->unsignedInteger('payment_id')->nullable();
            $table->foreign('payment_id')->references('payment_id')->on('payments');

            $table->enum('status', ['SCHEDULED', 'CONFIRMED', 'ARRIVED', 'COMPLETED', 'RESCHEDULED', 'CANCELLED', 'NO_SHOW'])->default('SCHEDULED');
            $table->string('case_reason', 255)->nullable();
            $table->text('notes')->nullable();
            $table->dateTime('created_at')->useCurrent();

            $table->index(['appointment_date', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};