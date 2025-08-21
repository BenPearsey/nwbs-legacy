<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateNotificationsTable extends Migration
{
    public function up()
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('type')->nullable(); // Type of notification (e.g., support, sales)
            $table->text('message')->nullable(); // Notification message
            $table->string('link')->nullable(); // URL for notification actions
            $table->boolean('is_read')->default(false); // Track if notification has been read
        });
    }

    public function down()
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn(['type', 'message', 'link', 'is_read']);
        });
    }
}
