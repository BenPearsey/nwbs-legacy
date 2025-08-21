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
      Schema::table('documents', function (Blueprint $table) {
    $table->unsignedBigInteger('agent_id');
    $table->foreign('agent_id')->references('id')->on('users')->onDelete('cascade');
});
}};