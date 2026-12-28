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
        Schema::create('service_applications', function (Blueprint $table) {
            $table->id();

            // Related application
            $table->foreignId('application_id')
                ->constrained('applications')
                ->restrictOnDelete();

            // Service details
            $table->date('requested_service_date')->nullable();
            $table->text('service_details')->nullable();

            $table->timestamps();

            // Unique constraints
            $table->unique('application_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_applications');
    }
};
