<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('sales', function (Blueprint $table) {
        $table->enum('progress_status', ['pending', 'in_progress', 'completed'])->default('pending');
        $table->json('progress_stages')->nullable(); // Store serialized stages
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            //
        });
    }
};
