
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
        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();

            // Related lead
            $table->foreignId('lead_id')
                ->constrained('leads')
                ->restrictOnDelete();

            // Sales staff member
            $table->foreignId('sales_executive_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Activity details
            $table->string('activity_type', 50);
            $table->text('notes')->nullable();

            // Follow-up details
            $table->text('next_action')->nullable();
            $table->timestamp('next_action_date')->nullable();
            $table->timestamp('activity_date')->useCurrent();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('activity_type');
            $table->index('next_action_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_activities');
    }
};
