<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Term;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SchoolSetupSeeder extends Seeder
{
    public function run()
    {
        // Create Teacher Account (only if it doesn't exist)
        User::updateOrCreate(
            ['email' => 'teacher@school.com'],
            [
                'name' => 'Teacher One',
                'registration_number' => 'TCH001',
                'password' => Hash::make('password'),
                'role' => 'teacher',
            ]
        );

        // Create Terms for 2024/2025 Session
        $terms = [
            [
                'name' => 'First Term 2024/2025',
                'start_date' => '2024-09-01',
                'end_date' => '2024-12-15',
                'is_active' => false,
            ],
            [
                'name' => 'Second Term 2024/2025',
                'start_date' => '2025-01-07',
                'end_date' => '2025-04-10',
                'is_active' => true,
            ],
            [
                'name' => 'Third Term 2024/2025',
                'start_date' => '2025-04-20',
                'end_date' => '2025-07-25',
                'is_active' => false,
            ],
        ];

        foreach ($terms as $term) {
            Term::updateOrCreate(
                ['name' => $term['name']],
                $term
            );
        }

        // Create Classes from JS1 to SS3
        $classes = [
            'Junior Secondary 1',
            'Junior Secondary 2',
            'Junior Secondary 3',
            'Senior Secondary 1',
            'Senior Secondary 2',
            'Senior Secondary 3',
        ];

        foreach ($classes as $className) {
            SchoolClass::updateOrCreate(['name' => $className]);
        }

        // Create Mathematics Subject for Each Class
        $classIds = SchoolClass::pluck('id')->toArray();

        foreach ($classIds as $classId) {
            Subject::updateOrCreate([
                'name' => 'Mathematics',
                'class_id' => $classId,
            ]);
        }
    }
}
