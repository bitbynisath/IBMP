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
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();

            // Related lead
            $table->foreignId('lead_id')
                ->constrained('leads')
                ->restrictOnDelete();

            // Consultant / Doctor
            $table->foreignId('consultant_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Consultation branch
            $table->foreignId('branch_id')
                ->constrained('branches')
                ->restrictOnDelete();

            // Consultation details
            $table->timestamp('consultation_date');
            $table->string('consultation_type', 30);
            $table->string('consultation_status', 30)->default('Scheduled');
            $table->text('notes')->nullable();

            // Follow-up details
            $table->text('next_action')->nullable();
            $table->timestamp('follow_up_date')->nullable();
            $table->string('follow_up_status', 30)->nullable();

            // Service-level deadline
            $table->timestamp('sla_due_at')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('consultation_date');
            $table->index('consultation_status');
            $table->index('follow_up_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
