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
            $table->foreignId('customer_id')->constrained('customers');

            $table->foreignId('branch_id')->constrained('branches');

            $table->foreignId('staff_id')->nullable()->constrained('staff');
            $table->foreignId('item_id')->nullable()->constrained('service_items');

            $table->date('appointment_date');
            $table->time('appointment_time');

            $table->foreignId('payment_id')->nullable()->constrained('payments');

            $table->enum('status', ['SCHEDULED', 'CONFIRMED', 'ARRIVED', 'COMPLETED', 'RESCHEDULED', 'CANCELLED', 'NO_SHOW'])->default('SCHEDULED');
            $table->string('case_reason', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['appointment_date', 'branch_id']);
        });

        Schema::create('booking_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();

            $table->enum('old_status', ['SCHEDULED', 'CONFIRMED', 'ARRIVED', 'COMPLETED', 'RESCHEDULED', 'CANCELLED', 'NO_SHOW'])->nullable();
            $table->enum('new_status', ['SCHEDULED', 'CONFIRMED', 'ARRIVED', 'COMPLETED', 'RESCHEDULED', 'CANCELLED', 'NO_SHOW']);
            $table->date('old_date')->nullable();
            $table->time('old_time')->nullable();
            $table->date('new_date')->nullable();
            $table->time('new_time')->nullable();
            $table->string('reason', 255)->nullable();

            $table->foreignId('changed_by')->nullable()->constrained('staff');

            $table->dateTime('changed_at')->useCurrent();
            $table->timestamps();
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
        Schema::dropIfExists('booking_status_histories');
        Schema::dropIfExists('bookings');
    }
};