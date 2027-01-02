<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('historical_benchmark_breakdowns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('historical_benchmark_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20); // Audience, Location, Language, Creative
            $table->string('segment', 150);
            $table->integer('leads')->default(0);
            $table->decimal('cpl', 15, 2)->default(0);
            $table->decimal('conversion_rate', 6, 3)->default(0); // Conversions / leads as a fraction: 15% = 0.150
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historical_benchmark_breakdowns');
    }
};
