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
    // The role column already exists, so no need to add it again.
    // Remove the code that adds the role column to the users table.
}

public function down()
{
    // Optional: If you want to drop the column when rolling back
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('role');
    });
}

};
