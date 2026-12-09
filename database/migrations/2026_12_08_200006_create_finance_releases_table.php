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
        Schema::create('finance_releases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_request_id')->constrained('budget_requests')->restrictOnDelete();
            $table->decimal('released_amount', 15, 2);
            $table->date('release_date');
            $table->string('payment_method', 20); // Bank Transfer, Cheque, Cash, Card
            $table->string('reference_no', 100)->nullable();
            // TODO: add ->constrained('attachments')->restrictOnDelete() when Attachments module is connected
            $table->foreignId('proof_attachment_id')->nullable()->index();
            $table->foreignId('finance_officer_id')->constrained('users')->restrictOnDelete();
            $table->string('notes', 255)->nullable();
            $table->string('reconciliation_status', 20)->default('Pending'); // Pending, Reconciled
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_releases');
    }
};
