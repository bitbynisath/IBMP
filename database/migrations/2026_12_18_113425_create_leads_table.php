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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            // Customer details
            $table->string('customer_name', 150);
            $table->string('phone', 20);
            $table->string('email', 150)->nullable();

            // Lead classification
            $table->string('lead_type', 30);

            // Organization details
            $table->foreignId('business_unit_id')
                ->constrained('business_units')
                ->restrictOnDelete();

            $table->foreignId('branch_id')
                ->constrained('branches')
                ->restrictOnDelete();

            // TODO: add ->constrained('business_items')->restrictOnDelete() when Business Item Master is connected
            $table->foreignId('business_item_id')->nullable()->index();

            // Lead source and pipeline status
            $table->string('lead_source', 50)->nullable();
            $table->string('lead_status', 30)->default('New');

            // Customer interest
            $table->string('interest_level', 20)->nullable();

            // Lost lead details
            $table->string('lost_reason', 100)->nullable();
            $table->text('lost_reason_details')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('lead_type');
            $table->index('lead_status');
            $table->index('interest_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
