<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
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
    }
};