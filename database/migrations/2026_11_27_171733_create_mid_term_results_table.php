<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mid_term_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('subject');
            $table->string('session');
            $table->string('term');
            
            // Mid-term specific columns
            $table->decimal('tma', 5, 2)->default(0);
            $table->decimal('cat_1', 5, 2)->default(0);
            $table->decimal('total', 5, 2)->default(0);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->string('grade', 2)->nullable();
            $table->string('remarks')->nullable();
            
            $table->timestamps();
            
            // Prevent duplicate entries for the same student/subject/term/session
            $table->unique(['student_id', 'subject', 'session', 'term'], 'unique_midterm_entry');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mid_term_results');
    }
};