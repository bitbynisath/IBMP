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
        Schema::create('what_if_scenarios', function (Blueprint $table) {
            $table->id();
            // TODO: add ->constrained()->restrictOnDelete() when Business Items module is connected
            $table->foreignId('business_item_id')->nullable()->index();
            $table->string('name', 150);
            $table->string('type', 20); // Budget, CPL, Conversion
            $table->decimal('budget', 15, 2)->nullable(); // Budget scenario
            $table->decimal('cpl', 15, 2)->nullable(); // CPL scenario
            $table->decimal('lead_to_qualified_rate', 6, 3)->nullable(); // Conversion scenario
            $table->decimal('qualified_to_conversion_rate', 6, 3)->nullable(); // Conversion scenario
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('what_if_scenarios');
    }
};
