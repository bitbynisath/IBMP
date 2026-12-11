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
        Schema::create('position_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('position_id')->constrained('positions')->restrictOnDelete();
            $table->date('effective_from');
            $table->integer('target_leads_assigned')->nullable();
            $table->integer('target_qualified_leads')->nullable();
            $table->integer('target_consultations')->nullable();
            $table->integer('target_bookings')->nullable();
            $table->integer('target_conversions')->nullable();
            $table->integer('target_avg_first_response_minutes')->nullable();
            $table->decimal('target_revenue', 14, 2)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->unique(['position_id', 'effective_from']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('position_targets');
    }
};
