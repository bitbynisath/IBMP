<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained('permission_categories')->restrictOnDelete();
            $table->foreignId('scope_branch_id')->nullable()->constrained('branches')->restrictOnDelete();
            $table->foreignId('scope_department_id')->nullable()->constrained('departments')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['scope_branch_id']);
            $table->dropForeign(['scope_department_id']);
            $table->dropColumn(['category_id', 'scope_branch_id', 'scope_department_id']);
        });
    }
};
