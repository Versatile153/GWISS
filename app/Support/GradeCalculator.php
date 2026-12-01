<?php

namespace App\Support;

use App\Models\GradeBoundary;

class GradeCalculator
{
    public static function grade(float $percent): array
    {
        // Fetch from DB, sorted highest to lowest
        $boundaries = GradeBoundary::orderByDesc('min_score')->get();

        if ($boundaries->isNotEmpty()) {
            foreach ($boundaries as $b) {
                if ($percent >= $b->min_score && $percent <= $b->max_score) {
                    return [$b->grade, $b->remark];
                }
            }
            // If it doesn't fall in a range, give the lowest grade
            $lowest = $boundaries->last();
            return [$lowest->grade, $lowest->remark];
        }

        // Fallback if DB is empty
        return match (true) {
            $percent >= 70 => ['A', 'DIST'],
            $percent >= 60 => ['B', 'V.GOOD'],
            $percent >= 50 => ['C', 'GOOD'],
            $percent >= 40 => ['D', 'PASS'],
            $percent >= 30 => ['E', 'FAIR'],
            default        => ['F', 'FAIL'],
        };
    }

    public static function total(array $scores): float
    {
        return array_sum(array_map('floatval', $scores));
    }

    public static function scale(): array
    {
        $boundaries = GradeBoundary::orderByDesc('min_score')->get();

        if ($boundaries->isNotEmpty()) {
            $scale = [];
            foreach ($boundaries as $b) {
                $scale[$b->grade] = [
                    'min'    => $b->min_score,
                    'max'    => $b->max_score,
                    'remark' => $b->remark,
                ];
            }
            return $scale;
        }

        // Fallback
        return [
            'A' => ['min' => 70, 'max' => 100, 'remark' => 'DIST'],
            'B' => ['min' => 60, 'max' => 69,  'remark' => 'V.GOOD'],
            'C' => ['min' => 50, 'max' => 59,  'remark' => 'GOOD'],
            'D' => ['min' => 40, 'max' => 49,  'remark' => 'PASS'],
            'E' => ['min' => 30, 'max' => 39,  'remark' => 'FAIR'],
            'F' => ['min' => 0,  'max' => 29,  'remark' => 'FAIL'],
        ];
    }
}