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
// database/migrations/2025_07_16_120000_add_is_recruiter_to_users_table.php
Schema::table('users', function (Blueprint $table) {
    $table->boolean('is_recruiter')
          ->default(false)
          ->after('role');   // 👈 shows up in phpMyAdmin right under “role”
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
