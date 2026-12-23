
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_items', function (Blueprint $table) {
            $table->id();
            $table->string('item_name', 150);
            $table->enum('item_type', [
                'TREATMENT',
                'COURSE',
                'LICENCE'
            ]);
            $table->decimal('price', 10, 2);
            $table->integer('total_sessions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('service_deliveries', function (Blueprint $table) {
            $table->id();

            // TODO: add ->constrained('bookings')->restrictOnDelete() when the bookings module is connected
            $table->foreignId('booking_id')->nullable()->index();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('item_id')->constrained('service_items');

            $table->enum('status', ['IN_PROGRESS', 'COMPLETED', 'DROPPED'])->default('IN_PROGRESS');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_deliveries');
        Schema::dropIfExists('service_items');
    }
};
