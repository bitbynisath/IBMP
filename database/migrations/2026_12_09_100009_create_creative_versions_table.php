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
        Schema::create('creative_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creative_id')->constrained('creatives')->restrictOnDelete();
            $table->integer('version_no');
            // TODO: add ->constrained()->restrictOnDelete() when attachments module is connected
            $table->foreignId('attachment_id')->nullable()->index();
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('creative_versions');
    }
};
