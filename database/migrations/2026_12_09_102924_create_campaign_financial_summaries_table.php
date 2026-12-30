
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_financial_summaries', function (Blueprint $table) {
            $table->id();

            // TODO: add ->constrained('campaigns')->restrictOnDelete() when campaign is connected
            $table->foreignId('campaign_id')->nullable()->index();

            $table->decimal('total_budget_requested', 12, 2)->default(0);

            $table->decimal('total_budget_approved', 12, 2)->default(0);

            $table->decimal('total_released', 12, 2)->default(0);

            $table->decimal('total_expenses', 12, 2)->default(0);

            $table->decimal('remaining_budget', 12, 2)->default(0);

            $table->timestamp('generated_at')->nullable();

            $table->foreignId('generated_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_financial_summaries');
    }
};
