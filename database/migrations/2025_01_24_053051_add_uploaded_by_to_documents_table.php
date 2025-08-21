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
    Schema::table('documents', function (Blueprint $table) {
        $table->unsignedBigInteger('uploaded_by')->nullable()->after('file_path'); // Add the uploaded_by column
        $table->foreign('uploaded_by')->references('id')->on('users')->onDelete('set null'); // Set foreign key constraint
    });
}

public function down()
{
    Schema::table('documents', function (Blueprint $table) {
        $table->dropForeign(['uploaded_by']); // Drop the foreign key
        $table->dropColumn('uploaded_by'); // Drop the uploaded_by column
    });
}
};