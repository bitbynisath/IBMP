
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_item_id')
                ->unique()
                ->constrained('business_items');

            $table->string('duration')->nullable();

            $table->unsignedInteger('daily_capacity')->nullable();
            $table->unsignedInteger('target_patients')->nullable();

            $table->decimal('consultation_fee', 12, 2)->nullable();
            $table->decimal('package_price', 12, 2)->nullable();

            $table->date('offer_start')->nullable();
            $table->date('offer_expiry')->nullable();

            $table->boolean('consultation_required')->default(false);

            $table->text('suitable_patient_profile')->nullable();
            $table->text('treatment_concern')->nullable();
            $table->text('operational_requirements')->nullable();
            $table->text('responsible_team')->nullable();

            $table->boolean('is_multi_session')->default(false);

            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};
