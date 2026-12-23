<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings');
            $table->foreignId('customer_id')->constrained('customers');

            $table->foreignId('branch_id')->constrained('branches');

            $table->foreignId('staff_id')->nullable()->constrained('staff');
            $table->foreignId('consultation_type_id')->nullable()->constrained('consultation_types');

            $table->date('consultation_date');
            $table->text('findings')->nullable();
            $table->text('recommendation')->nullable();

            $table->foreignId('item_id')->nullable()->constrained('service_items');

            $table->decimal('quotation', 10, 2)->nullable();
            $table->string('next_action', 255)->nullable();
            $table->date('follow_up_date')->nullable();
            $table->enum('status', ['SCHEDULED', 'COMPLETED', 'QUOTATION_GIVEN', 'ACCEPTED', 'NOT_PROCEEDING'])->default('SCHEDULED');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('consultation_types');
    }
};