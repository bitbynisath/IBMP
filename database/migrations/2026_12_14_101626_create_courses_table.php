
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_item_id')
                ->unique()
                ->constrained('business_items');

            $table->string('qualification_type')->nullable();
            $table->string('duration')->nullable();
            $table->string('delivery_method')->nullable();

            $table->date('registration_open_date')->nullable();

            $table->unsignedInteger('max_seats')->nullable();
            $table->unsignedInteger('min_students')->nullable();
            $table->unsignedInteger('target_enrollments')->nullable();

            $table->decimal('registration_fee', 12, 2)->nullable();
            $table->decimal('initial_payment', 12, 2)->nullable();
            $table->boolean('installment_available')->default(false);

            $table->decimal('expected_revenue_per_student', 12, 2)
                ->nullable();

            $table->text('benefits')->nullable();
            $table->text('certification')->nullable();
            $table->text('trainers')->nullable();
            $table->text('career_outcomes')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
