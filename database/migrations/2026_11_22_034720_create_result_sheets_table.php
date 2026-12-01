<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('result_sheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->string('term');              // 'First Term', 'Second Term', 'Third Term'
            $table->string('session');           // '2025/2026'
            $table->decimal('total_marks', 8, 2)->default(0);
            $table->decimal('total_obtainable', 8, 2)->default(0);
            $table->decimal('avg_score', 5, 2)->default(0);
            $table->string('next_term_date')->nullable();
            $table->string('gender')->nullable();
            $table->text('teacher_comment')->nullable();
            $table->text('principal_comment')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'term', 'session'], 'unique_student_sheet');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_sheets');
    }
};