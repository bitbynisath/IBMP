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
        Schema::create('consultation_findings', function (Blueprint $table) {
            $table->id();

            // Related consultation
            $table->foreignId('consultation_id')
                ->constrained('consultations')
                ->restrictOnDelete();

            // Clinical findings
            $table->text('findings')->nullable();

            // Doctor's recommendations
            $table->text('recommendations')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('consultation_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_findings');
    }
};
