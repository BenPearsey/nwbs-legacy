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
    Schema::create('marketing_materials', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description')->nullable();
        $table->string('file_path'); // Path to the uploaded file
        $table->string('file_type'); // e.g., 'image', 'pdf', 'video'
        $table->string('folder')->nullable(); // Optional: folder/category
        $table->unsignedBigInteger('uploaded_by'); // ID of admin uploading
        $table->foreign('uploaded_by')->references('id')->on('users')->onDelete('cascade');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('marketing_materials');
}

};
