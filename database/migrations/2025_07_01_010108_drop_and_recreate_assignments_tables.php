<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropAndRecreateAssignmentsTables extends Migration
{
    public function up()
    {
        // Drop assignment_student first due to foreign key constraints
        Schema::dropIfExists('assignment_student');
        Schema::dropIfExists('assignments');

        // Create assignments table
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('due_date')->nullable();
            $table->string('status')->nullable();
            $table->string('file_path')->nullable();
            $table->string('teacher_name')->nullable();
            $table->foreignId('teacher_id')->nullable()->constrained()->onDelete('set null');
            $table->string('external_link')->nullable();
            $table->timestamps();
        });

        // Recreate assignment_student pivot table
        Schema::create('assignment_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        // Drop tables in reverse order
        Schema::dropIfExists('assignment_student');
        Schema::dropIfExists('assignments');
    }
}