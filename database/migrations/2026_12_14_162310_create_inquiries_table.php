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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();


            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            // Branch ID
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();

            $table->foreignId('item_id')->nullable()->constrained('service_items')->restrictOnDelete();

            // Inquiry Source
            $table->enum('source', [
                'CALL',
                'WHATSAPP',
                'WEB_FORM',
                'WALK_IN',
                'SOCIAL_MEDIA',
                'REFERRAL'
            ]);

            $table->string('phone', 20);

            // Inquiry Status
            $table->enum('status', [
                'NEW',
                'ASSIGNED'
            ])->default('NEW');

            // Staff Assignment
            $table->foreignId('assigned_staff_id')->nullable()->constrained('staff')->restrictOnDelete();

            $table->dateTime('assigned_at')->nullable();

            $table->timestamps();

    });
} 

public function down(): void
{
    Schema::dropIfExists('inquiries');
}

};
