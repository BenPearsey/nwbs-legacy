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
        Schema::create('commissions', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('user_id'); // Foreign key for user (agent)
            $table->decimal('commission_amount', 8, 2); // Commission amount
            $table->string('commission_type'); // Type of commission (first_month, residual, etc.)
            $table->unsignedBigInteger('sale_id')->nullable(); // Foreign key for sales (if applicable)
            $table->timestamps();

            // Foreign key constraint to link user_id to users table
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Foreign key constraint to link sale_id to sales table (if applicable)
            $table->foreign('sale_id')->references('id')->on('sales')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commissions');
    }
};
