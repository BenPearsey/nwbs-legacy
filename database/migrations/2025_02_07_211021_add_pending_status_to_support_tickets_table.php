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
    Schema::table('support_tickets', function (Blueprint $table) {
        // Change the enum to include "pending" in addition to "open" and "resolved"
        $table->enum('status', ['open', 'pending', 'resolved'])->default('open')->change();
    });
}

    /**
     * Reverse the migrations.
     */
   public function down()
{
    Schema::table('support_tickets', function (Blueprint $table) {
        $table->enum('status', ['open', 'resolved'])->default('open')->change();
    });
}

};
