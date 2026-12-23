<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatment_cases', function (Blueprint $table) {
            $table->increments('treatment_id');

            $table->unsignedInteger('delivery_id')->unique();
            $table->foreign('delivery_id')->references('delivery_id')->on('service_deliveries');

            $table->unsignedInteger('customer_id');
            $table->foreign('customer_id')->references('customer_id')->on('customers');

            $table->unsignedInteger('doctor_id')->nullable();
            $table->foreign('doctor_id')->references('staff_id')->on('staff');

            $table->unsignedInteger('total_sessions');
            $table->unsignedInteger('completed_sessions')->default(0);
            $table->enum('status', ['IN_PROGRESS', 'COMPLETED', 'DROPPED'])->default('IN_PROGRESS');
            $table->string('closed_reason', 255)->nullable();
        });

        Schema::create('treatment_sessions', function (Blueprint $table) {
            $table->increments('session_id');

            $table->unsignedInteger('treatment_id');
            $table->foreign('treatment_id')->references('treatment_id')->on('treatment_cases')->cascadeOnDelete();

            $table->unsignedInteger('therapist_id')->nullable();
            $table->foreign('therapist_id')->references('staff_id')->on('staff');

            $table->unsignedInteger('session_no');
            $table->date('scheduled_date');
            $table->time('scheduled_time');
            $table->enum('status', ['SCHEDULED', 'ARRIVED', 'NOT_ARRIVED', 'RESCHEDULED', 'COMPLETED', 'DROPPED'])->default('SCHEDULED');
            $table->text('notes')->nullable();
            $table->string('not_arrived_reason', 255)->nullable();

            $table->unique(['treatment_id', 'session_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_sessions');
        Schema::dropIfExists('treatment_cases');
    }
};