<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('licence_applications', function (Blueprint $table) {
            $table->increments('licence_id');

            $table->unsignedInteger('delivery_id')->unique();
            $table->foreign('delivery_id')->references('delivery_id')->on('service_deliveries');

            $table->unsignedInteger('licence_officer_id')->nullable();
            $table->foreign('licence_officer_id')->references('staff_id')->on('staff');

            $table->string('licence_type', 100);
            $table->enum('status', ['DOCUMENTS_COLLECTED', 'VERIFICATION', 'ON_HOLD', 'REJECTED', 'SUBMITTED', 'PROCESSING', 'ISSUED', 'CLOSED'])->default('DOCUMENTS_COLLECTED');
            $table->string('hold_reason', 255)->nullable();
            $table->string('reject_reason', 255)->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->dateTime('issued_at')->nullable();
            $table->string('licence_number', 100)->nullable()->unique();
        });

        Schema::create('licence_documents', function (Blueprint $table) {
            $table->increments('document_id');

            $table->unsignedInteger('licence_id');
            $table->foreign('licence_id')->references('licence_id')->on('licence_applications')->cascadeOnDelete();

            $table->string('document_name', 150);
            $table->string('file_url', 255)->nullable();
            $table->enum('verification_status', ['PENDING', 'VERIFIED', 'MISSING', 'REJECTED'])->default('PENDING');
            $table->string('remarks', 255)->nullable();

            $table->unsignedInteger('verified_by')->nullable();
            $table->foreign('verified_by')->references('staff_id')->on('staff');

            $table->dateTime('collected_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licence_documents');
        Schema::dropIfExists('licence_applications');
    }
};