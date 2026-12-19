<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_reminders', function (Blueprint $table) {
            $table->increments('reminder_id');

            $table->unsignedInteger('customer_id');
            $table->foreign('customer_id')->references('customer_id')->on('customers');

            $table->unsignedInteger('booking_id');
            $table->foreign('booking_id')->references('booking_id')->on('bookings')->cascadeOnDelete();

            $table->enum('channel', ['IN_APP', 'EMAIL']);
            $table->string('message', 500)->nullable();
            $table->dateTime('remind_at');
            $table->dateTime('sent_at')->nullable();

            $table->index('remind_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_reminders');
    }
};