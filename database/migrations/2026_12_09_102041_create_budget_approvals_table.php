
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('budget_approvals')) {
            Schema::create('budget_approvals', function (Blueprint $table) {
                $table->id();

                $table->foreignId('budget_request_id')
                    ->constrained('budget_requests')
                    ->restrictOnDelete();

                $table->foreignId('reviewer_id')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->string('decision', 30)->default('pending');

                $table->text('comments')->nullable();

                $table->timestamp('reviewed_at')->nullable();

                $table->timestamps();

                $table->index(
                    ['budget_request_id', 'decision'],
                    'budget_approvals_request_decision_index'
                );

                $table->index('reviewer_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_approvals');
    }
};
