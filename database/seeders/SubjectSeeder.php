<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            'Igbo',
            'Business Study',
            'Civic',
            'Physical and Health Education',
            'Agricultural Science',
            'Home Economics',
            'Social Studies',
            'Christian and Religious Study',
            'Computer',
            'History',
            'Basic Science',
            'Commerce',
            'Physis',
            'Economics',
            'Literature',
            'Government',
            'Further Mathematics',
            'Marketing',
        ];

        foreach ($subjects as $subject) {
            DB::table('subjects')->updateOrInsert(
                ['name' => $subject],
                ['name' => $subject]
            );
        }
    }
}
