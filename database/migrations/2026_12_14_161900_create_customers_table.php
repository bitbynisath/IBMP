
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {

            $table->increments('customer_id');

            $table->string('full_name', 150);

            $table->string('phone', 20);

            $table->string('email', 150)->nullable();

            $table->dateTime('created_at')->useCurrent();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
