<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatments', function (Blueprint $table) {
            $table->id();

            // Business Item Relationship
            $table->foreignId('business_item_id')
                ->unique()
                ->constrained('business_items')
                ->restrictOnDelete();

            // Treatment Information
            $table->string('duration')->nullable();
            $table->unsignedInteger('daily_capacity')->nullable();
            $table->boolean('consultation_required')->default(false);

            // Treatment Details
            $table->text('suitable_patient_profile')->nullable();
            $table->text('treatment_concern')->nullable();
            $table->text('operational_requirements')->nullable();
            $table->text('responsible_team')->nullable();
            $table->boolean('is_multi_session')->default(false);

            // Audit Information
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};
