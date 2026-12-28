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
            $table->foreignId('delivery_id')->unique()->constrained('service_deliveries')->restrictOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('staff')->restrictOnDelete();
            $table->integer('total_sessions');
            $table->integer('completed_sessions')->default(0);
            $table->enum('status', ['IN_PROGRESS', 'COMPLETED', 'DROPPED'])->default('IN_PROGRESS');
            $table->string('closed_reason', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_cases');
    }
};
