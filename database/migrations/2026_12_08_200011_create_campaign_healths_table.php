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
        Schema::create('campaign_healths', function (Blueprint $table) {
            $table->id();
            // TODO: add ->constrained()->restrictOnDelete() when Campaign submodule is connected
            $table->foreignId('campaign_id')->nullable()->index();
            $table->string('status', 20); // On Track, At Risk, Off Track
            $table->decimal('expected_pct', 6, 2);
            $table->decimal('actual_pct', 6, 2);
            $table->integer('days_remaining');
            $table->string('reason', 255)->nullable();
            $table->timestamp('evaluated_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_healths');
    }
};
