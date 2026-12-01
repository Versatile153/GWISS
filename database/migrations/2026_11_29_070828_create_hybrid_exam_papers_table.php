<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('hybrid_exam_papers', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('subject');
            $t->string('class_level');
            $t->enum('term', ['first','second','third']);
            $t->string('session');
            $t->unsignedInteger('duration_minutes')->default(60);
            $t->boolean('has_mcq')->default(true);
            $t->boolean('has_theory')->default(false);
            $t->boolean('has_practical')->default(false);
            $t->enum('status', ['draft','published','closed'])->default('draft');
            $t->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $t->timestamp('opens_at')->nullable();
            $t->timestamp('closes_at')->nullable();
            $t->timestamps();
        });

        Schema::create('hybrid_exam_questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('hybrid_exam_paper_id')->constrained('hybrid_exam_papers')->cascadeOnDelete();
            $t->enum('type', ['mcq','theory','practical']);
            $t->text('prompt');
            $t->unsignedInteger('marks')->default(1);
            $t->unsignedInteger('sort_order')->default(0);
            $t->string('practical_accept')->nullable();
            $t->timestamps();
        });

        Schema::create('hybrid_exam_options', function (Blueprint $t) {
            $t->id();
            $t->foreignId('hybrid_exam_question_id')->constrained('hybrid_exam_questions')->cascadeOnDelete();
            $t->string('label');
            $t->text('option_text');
            $t->boolean('is_correct')->default(false);
            $t->timestamps();
        });

        Schema::create('hybrid_exam_attempts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('hybrid_exam_paper_id')->constrained('hybrid_exam_papers')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->timestamp('started_at');
            $t->timestamp('submitted_at')->nullable();
            $t->unsignedInteger('time_spent_seconds')->default(0);
            $t->enum('status', ['in_progress','submitted','auto_submitted','graded'])->default('in_progress');
            $t->decimal('mcq_score', 8, 2)->default(0);
            $t->decimal('theory_score', 8, 2)->nullable();
            $t->decimal('practical_score', 8, 2)->nullable();
            $t->decimal('total_score', 8, 2)->nullable();
            $t->string('ip_address', 45)->nullable();
            $t->string('user_agent')->nullable();
            $t->timestamps();

            // ✅ Explicit short name — was: hybrid_exam_attempts_hybrid_exam_paper_id_user_id_unique (59 chars, but be safe)
            $t->unique(['hybrid_exam_paper_id','user_id'], 'hyb_attempt_paper_user_uq');
        });

        Schema::create('hybrid_exam_answers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('hybrid_exam_attempt_id')->constrained('hybrid_exam_attempts')->cascadeOnDelete();
            $t->foreignId('hybrid_exam_question_id')->constrained('hybrid_exam_questions')->cascadeOnDelete();
            $t->foreignId('selected_option_id')->nullable()->constrained('hybrid_exam_options')->nullOnDelete();
            $t->text('theory_answer')->nullable();
            $t->string('practical_file_path')->nullable();
            $t->boolean('is_flagged')->default(false);
            $t->decimal('awarded_marks', 8, 2)->nullable();
            $t->text('grader_note')->nullable();
            $t->timestamps();

            // ✅ Explicit short name — this was the offending one (85 chars)
            $t->unique(
                ['hybrid_exam_attempt_id','hybrid_exam_question_id'],
                'hyb_ans_attempt_question_uq'
            );
        });

        Schema::create('hybrid_exam_audit_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('hybrid_exam_attempt_id')->constrained('hybrid_exam_attempts')->cascadeOnDelete();
            $t->enum('event', ['started','focus_lost','focus_gained','tab_hidden','fullscreen_exit','answered','flagged','submitted','auto_submitted']);
            $t->json('meta')->nullable();
            $t->string('ip_address', 45)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('hybrid_exam_audit_logs');
        Schema::dropIfExists('hybrid_exam_answers');
        Schema::dropIfExists('hybrid_exam_attempts');
        Schema::dropIfExists('hybrid_exam_options');
        Schema::dropIfExists('hybrid_exam_questions');
        Schema::dropIfExists('hybrid_exam_papers');
    }
};