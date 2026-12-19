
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
                ->unique()
                ->constrained('applications')
                ->restrictOnDelete();

            // Treatment details
            $table->text('treatment_plan')->nullable();
            $table->date('proposed_start_date')->nullable();
            $table->date('preferred_date')->nullable();
            $table->time('preferred_time')->nullable();

            // Customer acceptance
            $table->boolean('customer_accepted')->default(false);
            $table->timestamp('accepted_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_applications');
    }
};
