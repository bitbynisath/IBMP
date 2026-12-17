<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('item_type_id')->constrained('item_types');
            $table->foreignId('business_unit_id')->constrained('business_units');
            $table->foreignId('branch_id')->nullable()->constrained('branches');

            $table->string('item_code')->unique();
            $table->string('name');
            $table->string('category')->nullable();
            $table->text('description')->nullable();

            $table->decimal('regular_price', 12, 2)->default(0);
            $table->decimal('offer_price', 12, 2)->nullable();
            $table->string('currency', 3)->default('LKR');

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('registration_close_date')->nullable();

            $table->unsignedInteger('capacity')->nullable();
            $table->unsignedInteger('target_sales')->nullable();
            $table->decimal('target_revenue', 12, 2)->nullable();

            $table->text('eligibility')->nullable();
            $table->json('languages')->nullable();
            $table->text('locations')->nullable();

            $table->string('status')->default('draft');

            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_items');
    }
};