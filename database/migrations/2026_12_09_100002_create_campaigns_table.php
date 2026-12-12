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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            // TODO: add ->constrained()->restrictOnDelete() when marketing_plans module is connected
            $table->foreignId('marketing_plan_id')->index();
            $table->string('name', 200);
            // TODO: add ->constrained('attachments')->restrictOnDelete() when attachments module is connected
            $table->foreignId('image_attachment_id')->nullable()->index();
            $table->enum('objective', ['Awareness', 'Lead Generation', 'Conversion', 'Retargeting']);
            $table->enum('platform', ['Facebook', 'Instagram', 'Google', 'TikTok', 'YouTube', 'WhatsApp'])->nullable();
            $table->string('language', 100)->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('lead_target')->nullable();
            $table->integer('conversion_target')->nullable();
            $table->decimal('revenue_target', 15, 2)->nullable();
            $table->decimal('proposed_budget', 15, 2)->nullable();
            $table->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $table->enum('status', ['Draft', 'Planning', 'Approval Pending', 'Approved', 'Finance Pending', 'Funded', 'Ready to Launch', 'Scheduled', 'Active', 'Paused', 'Completed', 'Closed'])->default('Draft');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
