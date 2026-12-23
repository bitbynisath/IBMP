<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatment_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_id')->unique()->constrained('service_deliveries');
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('doctor_id')->nullable()->constrained('staff');

            $table->integer('total_sessions');
            $table->integer('completed_sessions')->default(0);
            $table->enum('status', ['IN_PROGRESS', 'COMPLETED', 'DROPPED'])->default('IN_PROGRESS');
            $table->string('closed_reason', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('treatment_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('treatment_id')->constrained('treatment_cases')->cascadeOnDelete();
            $table->foreignId('therapist_id')->nullable()->constrained('staff');

            $table->integer('session_no');
            $table->date('scheduled_date');
            $table->time('scheduled_time');
            $table->enum('status', ['SCHEDULED', 'ARRIVED', 'NOT_ARRIVED', 'RESCHEDULED', 'COMPLETED', 'DROPPED'])->default('SCHEDULED');
            $table->text('notes')->nullable();
            $table->string('not_arrived_reason', 255)->nullable();
            $table->timestamps();

            $table->unique(['treatment_id', 'session_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_sessions');
        Schema::dropIfExists('treatment_cases');
    }
};