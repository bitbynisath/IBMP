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
        Schema::create('budget_requests', function (Blueprint $table) {
            $table->id();
            // TODO: add ->constrained()->restrictOnDelete() when Campaign submodule is connected
            $table->foreignId('campaign_id')->nullable()->index();
            $table->string('budget_type', 30); // Media, Creative Production, Testing, Influencer, Other
            $table->decimal('requested_amount', 15, 2);
            $table->string('currency', 3)->default('LKR'); // LKR, USD
            $table->string('purpose', 255);
            $table->date('date_required');
            // TODO: add ->constrained('attachments')->restrictOnDelete() when Attachments module is connected
            $table->foreignId('quotation_attachment_id')->nullable()->index();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 20)->default('Draft'); // Draft, Submitted, Approved L1, Approved L2, Rejected, Released
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_requests');
    }
};
