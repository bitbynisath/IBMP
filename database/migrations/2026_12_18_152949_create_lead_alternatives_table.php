
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lead_alternatives', function (Blueprint $table) {
            $table->id();

            // Related lead
            $table->foreignId('lead_id')
                ->constrained('leads')
                ->restrictOnDelete();

            // Suggested alternative business item
            // Business Item Master is not available yet
            $table->unsignedBigInteger('alternative_business_item_id')->nullable();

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

            $table->index('customer_response');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_alternatives');
    }
};
