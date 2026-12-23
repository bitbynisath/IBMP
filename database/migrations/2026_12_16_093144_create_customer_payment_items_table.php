
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_payment_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_payment_id')
                ->constrained('customer_payments')
                ->restrictOnDelete();

            $table->enum('item_type', [
                'course',
                'treatment',
                'service'
            ]);

            // TODO: add ->constrained('<table>')->restrictOnDelete() when item is connected
            $table->foreignId('item_id')->nullable()->index();

            $table->string('item_name');

            $table->integer('quantity')->default(1);

            $table->decimal('unit_price', 12, 2);

            $table->decimal('total_price', 12, 2);

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_payment_items');
    }
};
