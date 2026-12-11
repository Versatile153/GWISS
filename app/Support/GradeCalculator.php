<?php

namespace App\Support;

use App\Models\GradeBoundary;

class GradeCalculator
{
    /** Cached for the current request so the table is queried once, not once per subject. */
    protected static ?array $scaleCache = null;

    /**
     * Returns [grade, remark] for a score.
     * Boundaries are checked from highest to lowest using only the minimum score,
     * so decimal scores like 79.5 never fall into a gap between bands.
     */
    public static function grade(float $percent): array
    {
        foreach (self::scale() as $grade => $range) {
            if ($percent >= $range['min']) {
                return [$grade, $range['remark']];
            }
        }

        return ['F9', 'Fail'];
    }

    public static function total(array $scores): float
    {
        return array_sum(array_map('floatval', $scores));
    }

    /**
     * Grade scale, ordered highest to lowest.
     * Uses the grade_boundaries table; falls back to the school scale if the table is empty or missing.
     */
    public static function scale(): array
    {
        if (self::$scaleCache !== null) {
            return self::$scaleCache;
        }

        try {
            $boundaries = GradeBoundary::orderByDesc('min_score')->get();
        } catch (\Throwable $e) {
            $boundaries = collect();
        }

        if ($boundaries->isNotEmpty()) {
            $scale = [];
            foreach ($boundaries as $b) {
                $scale[$b->grade] = [
                    'min'    => (float) $b->min_score,
                    'max'    => (float) $b->max_score,
                    'remark' => $b->remark,
                ];
            }
            return self::$scaleCache = $scale;
        }

        // Fallback (same as GradeBoundarySeeder)
        return self::$scaleCache = [
            'A1' => ['min' => 80, 'max' => 100, 'remark' => 'Distinction'],
            'B2' => ['min' => 75, 'max' => 79,  'remark' => 'Very Good'],
            'B3' => ['min' => 70, 'max' => 74,  'remark' => 'Very Good'],
            'C4' => ['min' => 65, 'max' => 69,  'remark' => 'Good'],
            'C5' => ['min' => 60, 'max' => 64,  'remark' => 'Good'],
            'C6' => ['min' => 50, 'max' => 59,  'remark' => 'Credit'],
            'D7' => ['min' => 45, 'max' => 49,  'remark' => 'Pass'],
            'E8' => ['min' => 40, 'max' => 44,  'remark' => 'Poor Pass'],
            'F9' => ['min' => 0,  'max' => 39,  'remark' => 'Fail'],
        ];
    }
}