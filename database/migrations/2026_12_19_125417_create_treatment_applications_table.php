
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatment_applications', function (Blueprint $table) {
            $table->id();

            // Related application
            $table->foreignId('application_id')
                ->constrained('applications')
                ->restrictOnDelete();

            // Treatment details
            $table->text('treatment_plan')->nullable();
            $table->date('proposed_start_date')->nullable();

            // Customer preferred appointment
            $table->date('preferred_date')->nullable();
            $table->time('preferred_time')->nullable();

            // Customer acceptance
            $table->boolean('customer_accepted')->nullable();
            $table->timestamp('accepted_at')->nullable();

            $table->timestamps();

            $table->unique('application_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_applications');
    }
};
