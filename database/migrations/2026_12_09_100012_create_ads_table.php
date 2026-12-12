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
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creative_version_id')->constrained('creative_versions')->restrictOnDelete();
            $table->enum('type', ['Paid', 'Organic']);
            $table->enum('platform', ['Facebook', 'Instagram', 'Google', 'TikTok', 'YouTube', 'WhatsApp']);
            $table->string('ad_ref', 100)->nullable();
            $table->enum('status', ['Draft', 'Active', 'Paused', 'Stopped'])->default('Draft');
            $table->timestamp('launched_at')->nullable();
            $table->foreignId('launched_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
