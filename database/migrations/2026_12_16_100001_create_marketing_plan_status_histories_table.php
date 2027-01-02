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
        Schema::create('marketing_plan_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marketing_plan_id')->constrained()->cascadeOnDelete();
            $table->string('event', 30); // created, revised, submitted, approved, rejected, activated, closed
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->integer('version');
            $table->string('comment', 255)->nullable();
            $table->text('changes_summary')->nullable(); // One change per line: Label|old value|new value
            $table->foreignId('changed_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            // Own name: the automatic one is longer than MySQL allows
            $table->index(['marketing_plan_id', 'created_at'], 'plan_status_histories_plan_created_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketing_plan_status_histories');
    }
};
