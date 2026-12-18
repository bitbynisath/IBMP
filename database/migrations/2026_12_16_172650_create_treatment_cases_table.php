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
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_cases');
    }
};