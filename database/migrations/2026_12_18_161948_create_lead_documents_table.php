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
        Schema::create('lead_documents', function (Blueprint $table) {
            $table->id();

            // Related lead
            $table->foreignId('lead_id')
                ->constrained('leads')
                ->restrictOnDelete();

            // Existing uploaded attachment
            $table->foreignId('attachment_id')
                ->constrained('attachments')
                ->restrictOnDelete();

            // Document details
            $table->string('document_type', 100);
            $table->string('document_status', 30)->default('Pending');

            // Verification details
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('verified_at')->nullable();
            $table->text('remarks')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('document_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_documents');
    }
};
