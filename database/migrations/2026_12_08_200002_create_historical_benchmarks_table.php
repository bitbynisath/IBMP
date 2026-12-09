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
        Schema::create('historical_benchmarks', function (Blueprint $table) {
            $table->id();
            // TODO: add ->constrained()->restrictOnDelete() when Business Items module is connected
            $table->foreignId('business_item_id')->nullable()->index();
            // TODO: add ->constrained('campaigns')->restrictOnDelete() when Campaign submodule is connected
            $table->foreignId('source_campaign_id')->nullable()->index();
            $table->string('period', 60);
            $table->string('audience', 100)->nullable();
            $table->string('location', 100)->nullable();
            $table->string('language', 50)->nullable();
            $table->string('creative', 150)->nullable();
            $table->decimal('spend', 15, 2)->default(0);
            $table->integer('leads')->default(0);
            $table->integer('qualified_leads')->default(0);
            $table->integer('conversions')->default(0);
            $table->decimal('revenue', 15, 2)->default(0);
            $table->string('method', 30);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historical_benchmarks');
    }
};
