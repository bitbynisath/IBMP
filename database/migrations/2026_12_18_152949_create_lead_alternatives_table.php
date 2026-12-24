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
        Schema::create('lead_alternatives', function (Blueprint $table) {
            $table->id();

            // Related lead
            $table->foreignId('lead_id')
                ->constrained('leads')
                ->restrictOnDelete();

            // TODO: add ->constrained('business_items')->restrictOnDelete() when Business Item Master is connected
            $table->foreignId('alternative_business_item_id')->nullable()->index();

            // Suggestion details
            $table->text('suggestion_reason')->nullable();
            $table->string('customer_response', 30)->nullable();

            // Staff who suggested the alternative
            $table->foreignId('suggested_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('suggested_at')->useCurrent();

            $table->timestamps();

            // Indexes
            $table->index('customer_response');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_alternatives');
    }
};
