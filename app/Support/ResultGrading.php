<?php

namespace App\Support;

use App\Models\GradeBoundary;

/**
 * Grade and remark for a total.
 *
 * The scale is read from the grade_boundaries table, so it can be edited on the admin
 * "Grades" page. If that table is empty (or missing) the school's agreed scale below is used.
 * Run  php artisan db:seed --class=GradeBoundarySeeder  to load the agreed scale into the table.
 *
 *   80-100  A1  Distinction        50-59  C6  Credit
 *   75-79   B2  Very Good          45-49  D7  Pass
 *   70-74   B3  Very Good          40-44  E8  Poor Pass   (the list said 40-46, which overlaps D7)
 *   65-69   C4  Good               0-39   F9  Fail
 *   60-64   C5  Good
 *
 * Bands are matched on their MINIMUM, so a total such as 79.5 or 44.5 always lands in a band.
 */
class ResultGrading
{
    public const BOUNDARIES = [
        ['min' => 80, 'max' => 100, 'grade' => 'A1', 'remark' => 'Distinction'],
        ['min' => 75, 'max' => 79,  'grade' => 'B2', 'remark' => 'Very Good'],
        ['min' => 70, 'max' => 74,  'grade' => 'B3', 'remark' => 'Very Good'],
        ['min' => 65, 'max' => 69,  'grade' => 'C4', 'remark' => 'Good'],
        ['min' => 60, 'max' => 64,  'grade' => 'C5', 'remark' => 'Good'],
        ['min' => 50, 'max' => 59,  'grade' => 'C6', 'remark' => 'Credit'],
        ['min' => 45, 'max' => 49,  'grade' => 'D7', 'remark' => 'Pass'],
        ['min' => 40, 'max' => 44,  'grade' => 'E8', 'remark' => 'Poor Pass'],
        ['min' => 0,  'max' => 39,  'grade' => 'F9', 'remark' => 'Fail'],
    ];

    /** @var array<int,array>|null  cached for the request */
    protected static ?array $bands = null;

    /** Bands highest first: from the database if it has any, otherwise the agreed scale. */
    public static function bands(): array
    {
        if (static::$bands !== null) {
            return static::$bands;
        }

        try {
            $rows = GradeBoundary::query()->orderByDesc('min_score')->get();

            if ($rows->isNotEmpty()) {
                return static::$bands = $rows->map(fn ($r) => [
                    'min'    => (float) $r->min_score,
                    'max'    => (float) $r->max_score,
                    'grade'  => (string) $r->grade,
                    'remark' => (string) $r->remark,
                ])->all();
            }
        } catch (\Throwable $e) {
            // table not created yet: use the defaults
        }

        return static::$bands = self::BOUNDARIES;
    }

    /** Call after the boundaries are edited so the new scale is used straight away. */
    public static function flush(): void
    {
        static::$bands = null;
    }

    public static function band($total): ?array
    {
        if ($total === null || $total === '') {
            return null;
        }

        $bands = static::bands();

        foreach ($bands as $band) {
            if ((float) $total >= $band['min']) {
                return $band;
            }
        }

        return end($bands) ?: null;   // below every band: the lowest one
    }

    /** "A1" ... "F9" */
    public static function grade($total): ?string
    {
        return static::band($total)['grade'] ?? null;
    }

    /** "Distinction", "Very Good", "Good", "Credit", "Pass", "Poor Pass", "Fail" */
    public static function remark($total): ?string
    {
        return static::band($total)['remark'] ?? null;
    }

    /** A pass is anything above the lowest band. */
    public static function isPass($total): ?bool
    {
        $band = static::band($total);
        if (! $band) {
            return null;
        }

        $bands = static::bands();

        return $band['grade'] !== end($bands)['grade'];
    }

    /** Rows for printing the key on a report card. */
    public static function legend(): array
    {
        $n = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');

        return array_map(fn ($b) => [
            'range'  => $n($b['min']) . ' - ' . $n($b['max']),
            'grade'  => $b['grade'],
            'remark' => $b['remark'],
        ], static::bands());
    }

    /** 1 => "1st", 2 => "2nd", 11 => "11th" */
    public static function ordinal(?int $n): ?string
    {
        if ($n === null) {
            return null;
        }
        if (in_array($n % 100, [11, 12, 13], true)) {
            return $n . 'th';
        }

        return $n . match ($n % 10) { 1 => 'st', 2 => 'nd', 3 => 'rd', default => 'th' };
    }
}