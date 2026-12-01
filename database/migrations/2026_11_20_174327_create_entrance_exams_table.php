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
    Schema::create('entrance_exams', function (Blueprint $table) {
        $table->id();
        $table->string('name');                 // e.g. "2026 JSS 1 Entrance Exam"
        $table->dateTime('exam_date');          // When the exam is held
        $table->integer('duration_minutes')->default(60);
        $table->integer('max_score')->default(100);
        $table->string('venue')->nullable();    // e.g. "Main Hall"
        $table->text('instructions')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entrance_exams');
    }
};
