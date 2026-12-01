<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. CBT Exams Table
        Schema::create('cbt_exams', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('exam_type', ['JAMB', 'WAEC', 'BECE', 'Practice']);
            $table->string('subject');
            $table->integer('duration_minutes')->default(60);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('staff_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('admin_feedback')->nullable();
            $table->timestamps();
        });

        // 2. CBT Questions Table
        Schema::create('cbt_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cbt_exam_id')->constrained('cbt_exams')->onDelete('cascade');
            $table->text('question');
            $table->string('option_a');
            $table->string('option_b');
            $table->string('option_c');
            $table->string('option_d');
            $table->enum('correct_answer', ['a', 'b', 'c', 'd']);
            $table->decimal('marks', 5, 2)->default(1);
            $table->timestamps();
        });

        // 3. CBT Attempts Table
        Schema::create('cbt_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cbt_exam_id')->constrained('cbt_exams')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->integer('score')->default(0);
            $table->integer('total_questions')->default(0);
            $table->json('answers')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cbt_attempts');
        Schema::dropIfExists('cbt_questions');
        Schema::dropIfExists('cbt_exams');
    }
};