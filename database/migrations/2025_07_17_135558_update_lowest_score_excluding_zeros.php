<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateLowestScoreExcludingZeros extends Migration
{
    public function up()
    {
        // Get distinct groups of subject_id, classroom_id, and term_id
        $groups = DB::table('results')
            ->select('subject_id', 'classroom_id', 'term_id')
            ->distinct()
            ->get();

        foreach ($groups as $group) {
            // Calculate lowest_score excluding total_score = 0
            $lowestScore = DB::table('results')
                ->where('subject_id', $group->subject_id)
                ->where('classroom_id', $group->classroom_id)
                ->where('term_id', $group->term_id)
                ->where('total_score', '>', 0)
                ->min('total_score') ?? 0;

            // Update lowest_score for all results in this group
            DB::table('results')
                ->where('subject_id', $group->subject_id)
                ->where('classroom_id', $group->classroom_id)
                ->where('term_id', $group->term_id)
                ->update(['lowest_score' => $lowestScore]);
        }
    }

    public function down()
    {
        // Revert to original lowest_score calculation (including total_score = 0)
        $groups = DB::table('results')
            ->select('subject_id', 'classroom_id', 'term_id')
            ->distinct()
            ->get();

        foreach ($groups as $group) {
            $lowestScore = DB::table('results')
                ->where('subject_id', $group->subject_id)
                ->where('classroom_id', $group->classroom_id)
                ->where('term_id', $group->term_id)
                ->min('total_score') ?? 0;

            DB::table('results')
                ->where('subject_id', $group->subject_id)
                ->where('classroom_id', $group->classroom_id)
                ->where('term_id', $group->term_id)
                ->update(['lowest_score' => $lowestScore]);
        }
    }
}
