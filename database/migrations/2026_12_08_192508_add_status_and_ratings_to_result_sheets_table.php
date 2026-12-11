<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('result_sheets', function (Blueprint $table) {
            $table->string('status', 20)->default('not_published')->index();

            // Rating scales (JSON, e.g. {"Punctuality": 4, "Neatness": 5})
            $table->json('psychomotor')->nullable();
            $table->json('affective')->nullable();
            $table->json('cognitive')->nullable();
        });

        // teacher_comment is already in your model's $fillable, so the column
        // probably exists. Only add it if it doesn't.
        if (! Schema::hasColumn('result_sheets', 'teacher_comment')) {
            Schema::table('result_sheets', function (Blueprint $table) {
                $table->text('teacher_comment')->nullable();
            });
        }

        // Keep existing results visible: mark everything already in the table as published.
        DB::table('result_sheets')->update(['status' => 'published']);
    }

    public function down(): void
    {
        Schema::table('result_sheets', function (Blueprint $table) {
            $table->dropColumn(['status', 'psychomotor', 'affective', 'cognitive']);
        });
    }
};