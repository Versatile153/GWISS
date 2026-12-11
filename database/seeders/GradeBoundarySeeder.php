<?php

namespace Database\Seeders;

use App\Models\GradeBoundary;
use Illuminate\Database\Seeder;

class GradeBoundarySeeder extends Seeder
{
    public function run(): void
    {
        $scale = [
            ['A1', 80, 100, 'Distinction'],
            ['B2', 75, 79,  'Very Good'],
            ['B3', 70, 74,  'Very Good'],
            ['C4', 65, 69,  'Good'],
            ['C5', 60, 64,  'Good'],
            ['C6', 50, 59,  'Credit'],
            ['D7', 45, 49,  'Pass'],
            ['E8', 40, 44,  'Poor Pass'],
            ['F9', 0,  39,  'Fail'],
        ];

        foreach ($scale as [$grade, $min, $max, $remark]) {
            GradeBoundary::updateOrCreate(
                ['grade' => $grade],
                ['min_score' => $min, 'max_score' => $max, 'remark' => $remark]
            );
        }

        GradeBoundary::whereNotIn('grade', array_column($scale, 0))->delete();
    }
}
