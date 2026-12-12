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
        Schema::create('creatives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('campaigns')->restrictOnDelete();
            $table->foreignId('campaign_phase_id')->nullable()->constrained('campaign_phases')->restrictOnDelete();
            $table->enum('type', ['Image', 'Video', 'Carousel', 'Reel', 'Story', 'Copy']);
            $table->string('title', 200);
            $table->enum('status', ['Requested', 'In Progress', 'Submitted', 'Changes Requested', 'Approved', 'Archived'])->default('Requested');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('creatives');
    }
};
