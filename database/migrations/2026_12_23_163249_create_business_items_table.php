<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_items', function (Blueprint $table) {
            $table->id();

            // Relationships
            $table->foreignId('business_unit_id')
                ->constrained('business_units')
                ->restrictOnDelete();

            $table->foreignId('branch_id')
                ->nullable()
                ->constrained('branches')
                ->restrictOnDelete();

            // Business Item Information
            $table->string('item_code', 30)->unique();

            $table->enum('item_type', [
                'course',
                'treatment',
                'service',
            ]);

            $table->string('name', 255);
            $table->string('category', 255)->nullable();
            $table->text('description')->nullable();

            // Availability Information
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('registration_close_date')->nullable();

            // Additional Information
            $table->text('eligibility')->nullable();
            $table->json('languages')->nullable();
            $table->text('locations')->nullable();

            // Status
            $table->enum('status', [
                'draft',
                'active',
                'inactive',
            ])->default('draft');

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

            // Indexes
            $table->index(['business_unit_id', 'item_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_items');
    }
};
