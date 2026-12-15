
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

            $table->boolean('is_active')->default(true);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_items');
    }
};
