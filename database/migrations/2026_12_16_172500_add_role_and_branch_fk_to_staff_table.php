<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->enum('role', ['DOCTOR', 'THERAPIST', 'CONSULTANT', 'LICENCE_OFFICER', 'RECEPTIONIST', 'ADMIN'])
                  ->nullable()
                  ->after('full_name');

            $table->foreign('branch_id')->references('id')->on('branches');
        });
    }

    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn('role');
        });
    }
};