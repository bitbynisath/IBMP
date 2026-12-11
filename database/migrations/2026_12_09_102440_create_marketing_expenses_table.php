
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('marketing_expenses')) {
            Schema::create('marketing_expenses', function (Blueprint $table) {
                $table->id();

                $table->foreignId('finance_release_id')
                    ->constrained('finance_releases')
                    ->restrictOnDelete();

                $table->string('expense_title', 150);

                $table->text('description')->nullable();

                $table->string('category', 100)->nullable();

                $table->decimal('expense_amount', 12, 2);

                $table->date('expense_date');

                $table->string('receipt_file', 255)->nullable();

                $table->string('status', 30)->default('recorded');

                $table->foreignId('recorded_by')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->timestamps();

                $table->index(
                    ['finance_release_id', 'expense_date'],
                    'marketing_expenses_release_date_index'
                );

                $table->index('category');
                $table->index('status');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_expenses');
    }
};
