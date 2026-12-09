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
        Schema::create('progress_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('position_assignments')->restrictOnDelete();
            $table->enum('snapshot_type', ['month_end', 'assignment_close', 'on_demand']);
            $table->date('period_start');
            $table->date('period_end');
            $table->integer('leads_assigned')->nullable();
            $table->integer('leads_contacted')->nullable();
            $table->integer('avg_first_response_minutes')->nullable();
            $table->integer('followups_completed')->nullable();
            $table->integer('followups_overdue')->nullable();
            $table->integer('qualified_leads')->nullable();
            $table->integer('consultations')->nullable();
            $table->integer('bookings')->nullable();
            $table->integer('conversions')->nullable();
            $table->decimal('revenue', 14, 2)->nullable();
            $table->decimal('lead_quality', 5, 2)->nullable();
            $table->integer('workload_open_items')->nullable();
            $table->integer('inherited_conversions')->nullable();
            $table->integer('inherited_overdue_followups')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['assignment_id', 'snapshot_type', 'period_start'], 'ps_assignment_type_period_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress_snapshots');
    }
};
