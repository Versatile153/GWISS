<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE cbt_exams
            MODIFY status ENUM('draft','pending','approved','rejected')
            NOT NULL DEFAULT 'draft'
        ");
    }

    public function down(): void
    {
        // Note: any existing 'draft' rows will be coerced to '' when reverting,
        // so re-draft them to 'pending' first if you ever roll back.
        DB::table('cbt_exams')->where('status', 'draft')->update(['status' => 'pending']);

        DB::statement("
            ALTER TABLE cbt_exams
            MODIFY status ENUM('pending','approved','rejected')
            NOT NULL DEFAULT 'pending'
        ");
    }
};