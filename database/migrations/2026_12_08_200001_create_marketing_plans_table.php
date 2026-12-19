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
        Schema::create('marketing_plans', function (Blueprint $table) {
            $table->id();
            // TODO: add ->constrained()->restrictOnDelete() when Business Items module is connected
            $table->foreignId('business_item_id')->nullable()->index();
            $table->string('name', 200);
            $table->string('objective', 255)->nullable();
            // Nullable from here to testing_reserve (except the source): a draft can be unfinished
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->decimal('lead_to_qualified_rate', 6, 3)->nullable();
            $table->decimal('qualified_to_conversion_rate', 6, 3)->nullable();
            $table->string('assumption_source', 20); // Historical, Industry, Manual
            $table->string('assumption_note', 255)->nullable();
            $table->integer('target_enrollment')->nullable();
            $table->decimal('target_revenue', 15, 2)->nullable();
            $table->decimal('expected_cpl', 15, 2)->nullable();
            $table->decimal('testing_reserve', 15, 2)->nullable();
            $table->string('status', 30)->default('Draft'); // Draft, Pending Approval, Approved, Rejected, Active, Closed
            $table->integer('version')->default(1);
            $table->foreignId('approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->string('approval_comment', 255)->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketing_plans');
    }
};
