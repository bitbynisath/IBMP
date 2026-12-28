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
        Schema::create('course_applications', function (Blueprint $table) {
            $table->id();

            // Related application
            $table->foreignId('application_id')
                ->unique()
                ->constrained('applications')
                ->restrictOnDelete();

            // Course details
            $table->date('requested_start_date')->nullable();
            $table->string('preferred_study_mode', 30)->nullable();
            $table->string('preferred_schedule', 30)->nullable();
            $table->string('previous_qualification', 150)->nullable();

            // Applicant notes
            $table->text('applicant_notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_applications');
    }
};
