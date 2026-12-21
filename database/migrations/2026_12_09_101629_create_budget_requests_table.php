
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('budget_requests')) {
            Schema::create('budget_requests', function (Blueprint $table) {
                $table->id();

                $table->string('request_number')->unique();

                $table->foreignId('business_item_id')
                    ->constrained('business_items')
                    ->restrictOnDelete();

                $table->foreignId('campaign_id')
                    ->constrained('campaigns')
                    ->restrictOnDelete();

                $table->decimal('requested_amount', 12, 2);

                $table->text('request_description');

                $table->string('attachment')->nullable();

                $table->foreignId('created_by')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->string('status')->default('draft');

                $table->foreignId('reviewed_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->text('review_reason')->nullable();

                $table->timestamp('reviewed_at')->nullable();

                $table->foreignId('approved_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->decimal('approved_amount', 12, 2)->nullable();

                $table->text('approval_reason')->nullable();

                $table->timestamp('approved_at')->nullable();

                $table->text('rejection_reason')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_requests');
    }
};
