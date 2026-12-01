<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('result_entries', function (Blueprint $table) {
            if (! Schema::hasColumn('result_entries', 'source')) {
                $table->string('source', 20)->default('admin')->after('subject');
            }
            if (! Schema::hasColumn('result_entries', 'updated_by')) {
                $table->foreignId('updated_by')->nullable()->after('source')
                      ->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('result_entries', 'last_imported_at')) {
                $table->timestamp('last_imported_at')->nullable()->after('updated_by');
            }
        });

        // Unique indexes — only add if not present, and only after dedupe.
        Schema::table('result_entries', function (Blueprint $table) {
            $table->unique(
                ['result_sheet_id', 'subject'],
                'result_entries_sheet_subject_unique'
            );
        });

        Schema::table('result_sheets', function (Blueprint $table) {
            $table->unique(
                ['student_id', 'school_class_id', 'term', 'session'],
                'result_sheets_student_class_term_session_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('result_entries', function (Blueprint $table) {
            $table->dropUnique('result_entries_sheet_subject_unique');
            $table->dropConstrainedForeignId('updated_by');
            $table->dropColumn(['source', 'last_imported_at']);
        });

        Schema::table('result_sheets', function (Blueprint $table) {
            $table->dropUnique('result_sheets_student_class_term_session_unique');
        });
    }
};