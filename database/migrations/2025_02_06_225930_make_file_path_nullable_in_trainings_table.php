<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('trainings', function (Blueprint $table) {
            // Modify file_path to allow null values
            $table->string('file_path')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('trainings', function (Blueprint $table) {
            // Revert file_path back to non-nullable if needed
            $table->string('file_path')->nullable(false)->change();
        });
    }
};
