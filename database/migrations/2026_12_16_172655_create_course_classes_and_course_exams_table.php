<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_classes', function (Blueprint $table) {
            $table->increments('class_id');

            $table->unsignedInteger('delivery_id');
            $table->foreign('delivery_id')->references('delivery_id')->on('service_deliveries')->cascadeOnDelete();

            $table->unsignedInteger('trainer_id')->nullable();
            $table->foreign('trainer_id')->references('staff_id')->on('staff');

            $table->string('module_name', 150);
            $table->date('scheduled_date');
            $table->time('scheduled_time');
            $table->enum('status', ['SCHEDULED', 'ARRIVED', 'NOT_ARRIVED', 'RESCHEDULED', 'COMPLETED', 'DROPPED'])->default('SCHEDULED');
            $table->enum('attendance', ['PRESENT', 'ABSENT'])->nullable();
            $table->string('not_arrived_reason', 255)->nullable();
        });

        Schema::create('course_exams', function (Blueprint $table) {
            $table->increments('exam_id');

            $table->unsignedInteger('delivery_id');
            $table->foreign('delivery_id')->references('delivery_id')->on('service_deliveries')->cascadeOnDelete();

            $table->date('exam_date');
            $table->decimal('score', 5, 2)->nullable();
            $table->enum('eligibility', ['ELIGIBLE', 'NOT_ELIGIBLE'])->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_exams');
        Schema::dropIfExists('course_classes');
    }
};