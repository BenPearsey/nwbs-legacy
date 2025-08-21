<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTasksTable extends Migration
{
    public function up()
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // User (Agent or Admin) assigned to the task
            $table->string('task_name');  // Task description
            $table->enum('status', ['pending', 'completed', 'in_progress']); // Task status
            $table->timestamp('due_date'); // Task due date
            $table->timestamps();

            // Foreign key to User
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tasks');
    }
}
