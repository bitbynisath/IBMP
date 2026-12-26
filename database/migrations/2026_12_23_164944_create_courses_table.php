<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            // Business Item Relationship
            $table->foreignId('business_item_id')
                ->unique()
                ->constrained('business_items')
                ->restrictOnDelete();

            // Course Information
            $table->string('qualification_type')->nullable();
            $table->string('duration')->nullable();
            $table->string('delivery_method')->nullable();

            // Registration Information
            $table->date('registration_open_date')->nullable();
            $table->unsignedInteger('max_seats')->nullable();
            $table->unsignedInteger('min_students')->nullable();

            // Additional Information
            $table->text('benefits')->nullable();
            $table->text('certification')->nullable();
            $table->text('trainers')->nullable();
            $table->text('career_outcomes')->nullable();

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
        Schema::dropIfExists('courses');
    }
};
