
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_items', function (Blueprint $table) {
            $table->increments('item_id');
            $table->string('item_name', 150);
            $table->enum('item_type', [
                'TREATMENT',
                'COURSE',
                'LICENCE'
            ]);
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('total_sessions')->nullable();
            $table->boolean('is_active')->default(true);
        });

        Schema::create('service_deliveries', function (Blueprint $table) {
            $table->increments('delivery_id');

            $table->unsignedInteger('booking_id');

            $table->unsignedInteger('customer_id');
            $table->foreign('customer_id')->references('customer_id')->on('customers');

            $table->unsignedInteger('item_id');
            $table->foreign('item_id')->references('item_id')->on('service_items');

            $table->enum('status', ['IN_PROGRESS', 'COMPLETED', 'DROPPED'])->default('IN_PROGRESS');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_deliveries');
        Schema::dropIfExists('service_items');
    }
};
