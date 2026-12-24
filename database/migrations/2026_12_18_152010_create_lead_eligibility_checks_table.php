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
        Schema::create('lead_eligibility_checks', function (Blueprint $table) {
            $table->id();

            // Related lead
            $table->foreignId('lead_id')
                ->constrained('leads')
                ->restrictOnDelete();

            // Eligibility result
            $table->boolean('is_eligible')->nullable();
            $table->text('eligibility_notes')->nullable();
            $table->text('documents_needed')->nullable();

            // Staff who checked eligibility
            $table->foreignId('checked_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('checked_at')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('is_eligible');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_eligibility_checks');
    }
};
