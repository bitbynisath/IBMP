<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_types', function (Blueprint $table) {
            $table->increments('consultation_type_id');
            $table->string('name', 100)->unique();
            $table->boolean('is_active')->default(true);
        });

        Schema::create('consultations', function (Blueprint $table) {
            $table->increments('consultation_id');

            $table->unsignedInteger('booking_id');
            $table->foreign('booking_id')->references('booking_id')->on('bookings');

            $table->unsignedInteger('customer_id');
            $table->foreign('customer_id')->references('customer_id')->on('customers');

            $table->foreignId('branch_id')->constrained('branches');

            $table->unsignedInteger('staff_id')->nullable();
            $table->foreign('staff_id')->references('staff_id')->on('staff');

            $table->unsignedInteger('consultation_type_id')->nullable();
            $table->foreign('consultation_type_id')->references('consultation_type_id')->on('consultation_types');

            $table->date('consultation_date');
            $table->text('findings')->nullable();
            $table->text('recommendation')->nullable();

            $table->unsignedInteger('item_id')->nullable();
            $table->foreign('item_id')->references('item_id')->on('service_items');

            $table->decimal('quotation', 10, 2)->nullable();
            $table->string('next_action', 255)->nullable();
            $table->date('follow_up_date')->nullable();
            $table->enum('status', ['SCHEDULED', 'COMPLETED', 'QUOTATION_GIVEN', 'ACCEPTED', 'NOT_PROCEEDING'])->default('SCHEDULED');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('consultation_types');
    }
};