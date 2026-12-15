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

            $table->increments('inquiry_id');

            $table->unsignedInteger('customer_id');

            // Branch ID - Foreign Key will be added later
             $table->foreignId('branch_id');
            $table->unsignedInteger('item_id')->nullable();

            $table->enum('source', [
                'CALL',
                'WHATSAPP',
                'WEB_FORM',
                'WALK_IN',
                'SOCIAL_MEDIA',
                'REFERRAL'
            ]);

            $table->string('phone', 20);

            $table->enum('status', [
                'NEW',
                'ASSIGNED'
            ])->default('NEW');

            // Staff relationship will be added after confirming staff table
            $table->unsignedInteger('assigned_staff_id')->nullable();

            $table->dateTime('assigned_at')->nullable();

            $table->dateTime('created_at')->useCurrent();

            // Customer Foreign Key
            $table->foreign('customer_id')
                ->references('customer_id')
                ->on('customers')
                ->restrictOnDelete();

            // Service Item Foreign Key
            $table->foreign('item_id')
                ->references('item_id')
                ->on('service_items')
                ->nullOnDelete();
                // Staff Foreign Key
$table->foreign('assigned_staff_id')
    ->references('staff_id')
    ->on('staff')
    ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};