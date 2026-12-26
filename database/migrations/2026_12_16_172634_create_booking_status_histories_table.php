<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->restrictOnDelete();
            $table->enum('old_status', ['SCHEDULED', 'CONFIRMED', 'ARRIVED', 'COMPLETED', 'RESCHEDULED', 'CANCELLED', 'NO_SHOW'])->nullable();
            $table->enum('new_status', ['SCHEDULED', 'CONFIRMED', 'ARRIVED', 'COMPLETED', 'RESCHEDULED', 'CANCELLED', 'NO_SHOW']);
            $table->date('old_date')->nullable();
            $table->time('old_time')->nullable();
            $table->date('new_date')->nullable();
            $table->time('new_time')->nullable();
            $table->string('reason', 255)->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('staff')->restrictOnDelete();
            $table->dateTime('changed_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_status_histories');
    }
};
