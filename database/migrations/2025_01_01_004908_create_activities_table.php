<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivitiesTable extends Migration
{
    public function up()
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');  // User (Agent or Admin) performing the activity
            $table->text('message');  // Activity message (e.g., 'Agent created', 'Sale completed')
            $table->string('activity_type');  // Type of activity (e.g., 'sale', 'login', 'document upload')
            $table->timestamps();

            // Foreign key to User
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('activities');
    }
}
