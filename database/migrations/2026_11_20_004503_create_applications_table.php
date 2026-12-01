<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            // === Reference ===
            $table->string('reference', 32)->unique()->index();
            $table->enum('status', [
                'draft',
                'submitted',
                'under_review',
                'exam_scheduled',
                'exam_completed',
                'offered',
                'accepted',
                'enrolled',
                'rejected',
                'withdrawn',
            ])->default('submitted')->index();

            // === Parent / Guardian ===
            $table->string('parent_first_name', 100);
            $table->string('parent_last_name', 100);
            $table->string('parent_email', 150)->index();
            $table->string('parent_phone', 30);
            $table->text('parent_address');
            $table->enum('parent_relation', ['mother', 'father', 'guardian', 'other']);
            $table->string('parent_occupation', 100)->nullable();

            // === Scholar ===
            $table->string('student_first_name', 100);
            $table->string('student_last_name', 100);
            $table->date('student_dob')->index();
            $table->enum('student_gender', ['male', 'female']);
            $table->string('student_state', 100);
            $table->string('student_lga', 100)->nullable();
            $table->enum('class_applying', ['jss1', 'jss2', 'jss3'])->index();
            $table->enum('boarding_pref', ['boarding', 'day']);

            // === Academic ===
            $table->string('prev_school', 200);
            $table->string('prev_class', 50);
            $table->string('prev_year', 4);
            $table->string('prev_school_location', 150)->nullable();
            $table->json('interests')->nullable(); // ['mathematics', 'sciences', ...]
            $table->text('learning_needs')->nullable();

            // === Documents (private disk paths) ===
            $table->string('doc_birth_cert_path')->nullable();
            $table->string('doc_results_path')->nullable();
            $table->string('doc_passport_path')->nullable();
            $table->string('doc_extra_path')->nullable();

            // === Declaration (audit trail — critical) ===
            $table->timestamp('declaration_confirmed_at')->nullable();
            $table->timestamp('declaration_consented_at')->nullable();
            $table->ipAddress('submitted_ip')->nullable();
            $table->string('submitted_user_agent', 500)->nullable();

            // === Admin workflow ===
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();

            $table->foreignId('entrance_exam_id')->nullable()->constrained('entrance_exams')->nullOnDelete();
            $table->decimal('entrance_score', 5, 2)->nullable();

            $table->timestamp('offer_sent_at')->nullable();
            $table->timestamp('offer_accepted_at')->nullable();

            // === Fee tracking ===
            $table->decimal('application_fee', 10, 2)->default(5000.00);
            $table->enum('fee_status', ['pending', 'paid', 'waived'])->default('pending')->index();
            $table->string('payment_reference', 100)->nullable();
            $table->timestamp('fee_paid_at')->nullable();

            // === Enrollment link (populated on acceptance) ===
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // === Indexes for common queries ===
            $table->index(['status', 'created_at']);
            $table->index(['class_applying', 'status']);
            $table->index(['parent_email', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};