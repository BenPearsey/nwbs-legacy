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
    Schema::table('commissions', function (Blueprint $table) {
        $table->string('agent_id')->after('id'); // Add agent_id column
    });
}

public function down()
{
    Schema::table('commissions', function (Blueprint $table) {
        $table->dropColumn('agent_id');
    });
}
};