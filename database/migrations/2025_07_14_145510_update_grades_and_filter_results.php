<?php

use App\Models\Result;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    public function up()
    {
        // Update grades and remarks
        DB::table('results')->update([
            'grade' => DB::raw("
                CASE
                    WHEN total_score >= 90 THEN 'A1'
                    WHEN total_score >= 80 THEN 'A'
                    WHEN total_score >= 70 THEN 'B'
                    WHEN total_score >= 55 THEN 'C'
                    WHEN total_score >= 45 THEN 'P'
                    ELSE 'F'
                END
            "),
            'remark' => DB::raw("
                CASE
                    WHEN total_score >= 90 THEN 'Excellent'
                    WHEN total_score >= 80 THEN 'Excellent'
                    WHEN total_score >= 70 THEN 'Very Good'
                    WHEN total_score >= 55 THEN 'Credit'
                    WHEN total_score >= 45 THEN 'Pass'
                    ELSE 'Fail'
                END
            "),
            'updated_at' => now(),
        ]);

        Log::info('Updated grades and remarks for all results with new grading logic.');

        // Recalculate rankings and statistics
        $this->recalculateRankings();
    }

    public function down()
    {
        // Revert to original grading logic (0–54 as F)
        DB::table('results')->update([
            'grade' => DB::raw("
                CASE
                    WHEN total_score >= 90 THEN 'A1'
                    WHEN total_score >= 80 THEN 'A'
                    WHEN total_score >= 70 THEN 'B'
                    WHEN total_score >= 55 THEN 'C'
                    ELSE 'F'
                END
            "),
            'remark' => DB::raw("
                CASE
                    WHEN total_score >= 90 THEN 'Excellent'
                    WHEN total_score >= 80 THEN 'Excellent'
                    WHEN total_score >= 70 THEN 'Very Good'
                    WHEN total_score >= 55 THEN 'Credit'
                    ELSE 'Fail'
                END
            "),
            'updated_at' => now(),
        ]);

        Log::info('Reverted grades and remarks to original grading logic.');

        // Recalculate rankings and statistics
        $this->recalculateRankings();
    }

    protected function recalculateRankings()
    {
        // Group results by subject_id, classroom_id, and term_id (if not null)
        $groups = Result::select('subject_id', 'classroom_id', 'term_id')
            ->distinct()
            ->get();

        foreach ($groups as $group) {
            $query = Result::where('subject_id', $group->subject_id)
                ->where('classroom_id', $group->classroom_id);

            if ($group->term_id) {
                $query->where('term_id', $group->term_id);
            }

            $results = $query->orderByDesc('total_score')->get();

            if ($results->isEmpty()) {
                continue;
            }

            $highest = $results->max('total_score') ?? 0;
            // Find the lowest non-zero total_score
            $nonZeroScores = $results->where('total_score', '>', 0)->pluck('total_score');
            $lowest = $nonZeroScores->isEmpty() ? 0 : $nonZeroScores->min();
            $average = $results->avg('total_score') ?? 0;

            $rank = 1;
            foreach ($results as $result) {
                try {
                    $result->update([
                        'position' => $rank++,
                        'highest_score' => $highest,
                        'lowest_score' => $lowest,
                        'average' => $average,
                        'updated_at' => now(),
                    ]);
                    Log::info("Updated ranking for result ID {$result->id} (Student ID: {$result->student_id}, Position: {$result->position}, Lowest Score: {$lowest})");
                } catch (\Exception $e) {
                    Log::error("Error updating ranking for result ID {$result->id}: {$e->getMessage()}");
                }
            }
        }

        Log::info('Recalculated rankings and statistics for all result groups, with lowest non-zero score logic.');
    }
};