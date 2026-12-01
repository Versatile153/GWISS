<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('staff_id')->constrained('users')->cascadeOnDelete();
            $table->string('subject');
            $table->string('term'); // e.g., First Term
            $table->string('session'); // e.g., 2026/2027
            $table->decimal('ca1', 5, 2)->default(0);
            $table->decimal('ca2', 5, 2)->default(0);
            $table->decimal('exam', 5, 2)->default(0);
            $table->decimal('total', 5, 2)->default(0);
            $table->timestamps();
            
            // Prevent duplicate score records for the same student, subject, and term
            $table->unique(['student_id', 'subject', 'term', 'session'], 'unique_student_score');
        });
    }
    public function down(): void { Schema::dropIfExists('scores'); }
};