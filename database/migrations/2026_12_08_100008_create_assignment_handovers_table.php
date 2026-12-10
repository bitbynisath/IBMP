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
        Schema::create('assignment_handovers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_assignment_id')->constrained('position_assignments')->restrictOnDelete();
            $table->foreignId('to_user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->enum('item_type', ['lead', 'follow_up', 'case', 'booking']);
            $table->foreignId('item_id');
            $table->foreignId('done_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('handed_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignment_handovers');
    }
};
