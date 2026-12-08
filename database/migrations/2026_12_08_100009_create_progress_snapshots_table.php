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
            $table->unsignedInteger('leads_assigned')->nullable();
            $table->unsignedInteger('leads_contacted')->nullable();
            $table->unsignedInteger('avg_first_response_minutes')->nullable();
            $table->unsignedInteger('followups_completed')->nullable();
            $table->unsignedInteger('followups_overdue')->nullable();
            $table->unsignedInteger('qualified_leads')->nullable();
            $table->unsignedInteger('consultations')->nullable();
            $table->unsignedInteger('bookings')->nullable();
            $table->unsignedInteger('conversions')->nullable();
            $table->decimal('revenue', 14, 2)->nullable();
            $table->decimal('lead_quality', 5, 2)->nullable();
            $table->unsignedInteger('workload_open_items')->nullable();
            $table->unsignedInteger('inherited_conversions')->nullable();
            $table->unsignedInteger('inherited_overdue_followups')->nullable();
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
