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
        Schema::create('marketing_expenses', function (Blueprint $table) {
            $table->id();
            // TODO: add ->constrained()->restrictOnDelete() when Campaign submodule is connected
            $table->foreignId('campaign_id')->nullable()->index();
            $table->string('category', 20); // Ad Spend, Boosting, Printing, Production, Influencer, Other
            $table->string('description', 255);
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('LKR'); // LKR, USD
            $table->date('spent_on');
            // TODO: add ->constrained('attachments')->restrictOnDelete() when Attachments module is connected
            $table->foreignId('receipt_attachment_id')->nullable()->index();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketing_expenses');
    }
};
