
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('finance_releases')) {
            Schema::create('finance_releases', function (Blueprint $table) {
                $table->id();

                $table->foreignId('budget_request_id')
                    ->constrained('budget_requests')
                    ->restrictOnDelete();

                $table->string('release_number', 50)->unique();

                $table->decimal('released_amount', 12, 2);

                $table->date('release_date');

                $table->string('payment_method', 50)->nullable();

                $table->string('payment_reference', 100)->nullable();

                $table->string('proof_file', 255)->nullable();

                $table->foreignId('released_by')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->string('status', 30)->default('pending');

                $table->text('remarks')->nullable();

                $table->timestamps();

                $table->index(
                    ['budget_request_id', 'status'],
                    'finance_releases_request_status_index'
                );

                $table->index('release_date');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_releases');
    }
};
