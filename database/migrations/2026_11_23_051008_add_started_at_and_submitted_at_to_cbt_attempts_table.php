<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cbt_attempts', function (Blueprint $table) {
            // When the student first opened the exam.
            // Nullable so pre-existing rows don't break.
            $table->timestamp('started_at')->nullable()->after('answers');

            // When they hit Submit (or the clock expired).
            // NULL = still in progress. NON-NULL = locked.
            $table->timestamp('submitted_at')->nullable()->after('started_at');

            // Optional: marks attempts that came in after the deadline.
            // Flip this to `true` if you want the audit trail.
            $table->boolean('late')->default(false)->after('submitted_at');

            // Index for "give me this student's active attempt for exam X".
            $table->index(['cbt_exam_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::table('cbt_attempts', function (Blueprint $table) {
            $table->dropIndex(['cbt_exam_id', 'student_id']);
            $table->dropColumn(['started_at', 'submitted_at', 'late']);
        });
    }
};