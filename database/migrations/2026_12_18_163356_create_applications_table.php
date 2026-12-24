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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            // Related lead
            $table->foreignId('lead_id')
                ->constrained('leads')
                ->restrictOnDelete();

            // TODO: add ->constrained('business_items')->restrictOnDelete() when Business Item Master is connected
            $table->foreignId('business_item_id')->nullable()->index();

            // Related consultation (optional)
            $table->foreignId('consultation_id')
                ->nullable()
                ->constrained('consultations')
                ->restrictOnDelete();

            // Application details
            $table->string('application_number', 50)->unique();
            $table->string('application_type', 30);
            $table->date('application_date');

            // Customer confirmation
            $table->boolean('customer_interest_confirmed')->default(false);
            $table->timestamp('customer_interest_confirmed_at')->nullable();

            // Application status
            $table->string('application_status', 30)->default('Pending');
            $table->text('notes')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('application_type');
            $table->index('application_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
