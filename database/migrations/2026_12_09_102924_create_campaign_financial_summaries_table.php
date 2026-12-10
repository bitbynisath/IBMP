
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('campaign_financial_summaries')) {
            Schema::create('campaign_financial_summaries', function (Blueprint $table) {
                $table->id();

                $table->foreignId('campaign_id')
                    ->constrained('campaigns')
                    ->restrictOnDelete();

                $table->decimal('total_budget_requested', 12, 2)->default(0);

                $table->decimal('total_budget_approved', 12, 2)->default(0);

                $table->decimal('total_released', 12, 2)->default(0);

                $table->decimal('total_expenses', 12, 2)->default(0);

                $table->decimal('remaining_budget', 12, 2)->default(0);

                $table->timestamp('generated_at')->nullable();

                $table->foreignId('generated_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->timestamps();

                $table->index('campaign_id');

                $table->index('generated_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_financial_summaries');
    }
};
