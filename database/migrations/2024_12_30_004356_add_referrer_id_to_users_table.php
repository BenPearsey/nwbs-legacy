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
        Schema::table('users', function (Blueprint $table) {
            // Add referrer_id column to track the agent who recruited the user
            $table->unsignedBigInteger('referrer_id')->nullable();

            // Create foreign key constraint to reference the same table (users)
            $table->foreign('referrer_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the referrer_id column and foreign key constraint
            $table->dropForeign(['referrer_id']);
            $table->dropColumn('referrer_id');
        });
    }
};
