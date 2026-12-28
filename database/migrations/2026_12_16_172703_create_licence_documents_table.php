<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('licence_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('licence_id')->constrained('licence_applications')->restrictOnDelete();
            $table->string('document_name', 150);
            $table->string('file_url', 255)->nullable();
            $table->enum('verification_status', [
                'PENDING',
                'VERIFIED',
                'MISSING',
                'REJECTED',
            ])->default('PENDING');
            $table->string('remarks', 255)->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('staff')->restrictOnDelete();
            $table->dateTime('collected_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licence_documents');
    }
};
