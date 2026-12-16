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
        Schema::create('creative_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creative_id')->constrained('creatives')->restrictOnDelete();
            $table->foreignId('assignee_id')->constrained('users')->restrictOnDelete();
            $table->enum('role', ['Designer', 'Copywriter']);
            $table->date('request_date');
            $table->date('due_date')->nullable();
            $table->enum('status', ['Pending', 'In Progress', 'Done'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('creative_assignments');
    }
};
