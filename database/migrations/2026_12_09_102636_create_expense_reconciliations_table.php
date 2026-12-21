
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('expense_reconciliations')) {
            Schema::create('expense_reconciliations', function (Blueprint $table) {
                $table->id();

                $table->foreignId('finance_release_id')
                    ->constrained('finance_releases')
                    ->restrictOnDelete();

                $table->foreignId('reconciled_by')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->decimal('total_released', 12, 2);

                $table->decimal('total_spent', 12, 2)->default(0);

                $table->decimal('remaining_amount', 12, 2)->default(0);

                $table->decimal('discrepancy_amount', 12, 2)->default(0);

                $table->string('status', 30)->default('pending');

                $table->text('comments')->nullable();

                $table->timestamp('reconciled_at')->nullable();

                $table->timestamps();

                $table->index(
                    ['finance_release_id', 'status'],
                    'expense_reconciliations_release_status_index'
                );

                $table->index('reconciled_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_reconciliations');
    }
};
