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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agent_id'); // Linking to the agent (user)
            $table->unsignedBigInteger('client_id');  // Links to a client
            $table->decimal('sale_amount', 8, 2);    // Sale amount
            $table->boolean('is_first_month')->default(true);  // Whether it is the first month of subscription
            $table->timestamps();

            // Foreign keys
            $table->foreign('agent_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
