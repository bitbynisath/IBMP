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
        Schema::create('forecasts', function (Blueprint $table) {
            $table->id();
            // TODO: add ->constrained()->restrictOnDelete() when Campaign submodule is connected
            $table->foreignId('campaign_id')->nullable()->index();
            $table->decimal('target', 15, 2);
            $table->decimal('current_value', 15, 2);
            $table->decimal('assumption_rate', 6, 3);
            $table->string('assumption_source', 20); // Historical, Industry, Manual
            $table->integer('days_remaining');
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forecasts');
    }
};
