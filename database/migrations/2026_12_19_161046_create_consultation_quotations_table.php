<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_quotations', function (Blueprint $table) {
            $table->id();

            // Related consultation
            $table->foreignId('consultation_id')
                ->constrained('consultations')
                ->restrictOnDelete();

            // Quotation details
            $table->string('quotation_number', 50)->unique();
            $table->date('quotation_date');
            $table->date('valid_until')->nullable();

            // Amount details
            $table->string('currency', 10)->default('LKR');
            $table->decimal('total_amount', 15, 2)->default(0);

            // Quotation status
            $table->string('quotation_status', 30)->default('Draft');
            $table->text('notes')->nullable();

            // Created by
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('quotation_status');
            $table->index('quotation_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_quotations');
    }
};
