
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reconciliation_discrepancies')) {
            Schema::create('reconciliation_discrepancies', function (Blueprint $table) {
                $table->id();

                $table->foreignId('reconciliation_id')
                    ->constrained('expense_reconciliations')
                    ->restrictOnDelete();

                $table->string('discrepancy_type', 100)->nullable();

                $table->text('description');

                $table->decimal('discrepancy_amount', 12, 2);

                $table->string('resolution_status', 30)
                    ->default('pending');

                $table->text('resolution_notes')->nullable();

                $table->foreignId('reported_by')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->foreignId('resolved_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->timestamp('reported_at')->nullable();

                $table->timestamp('resolved_at')->nullable();

                $table->timestamps();

                $table->index(
                    ['reconciliation_id', 'resolution_status'],
                    'reconciliation_discrepancies_status_index'
                );

                $table->index('discrepancy_type');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reconciliation_discrepancies');
    }
};
