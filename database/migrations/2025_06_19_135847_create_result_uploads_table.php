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
       Schema::create('result_uploads', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('teacher_id');
    $table->unsignedBigInteger('class_id');
    $table->unsignedBigInteger('term_id');
    $table->string('file_path'); // Path to stored Excel file
    $table->foreign('teacher_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
    $table->foreign('term_id')->references('id')->on('terms')->onDelete('cascade');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('result_uploads');
    }
};
