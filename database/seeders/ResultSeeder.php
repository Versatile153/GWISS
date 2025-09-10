<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Result;
use App\Models\Subject;
use App\Models\Term;
use App\Models\User;
use Illuminate\Database\Seeder;

class ResultSeeder extends Seeder
{
    public function run()
    {
        $class = SchoolClass::where('name', 'Junior Secondary Class 2')->first();
        $term = Term::where('name', 'Second Term 2024/2025')->first();
        $teacher = User::where('role', 'teacher')->first();
        $student = User::where('registration_number', 'STU001')->first();
        $subject = Subject::where('name', 'English Language')->first();

        Result::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'term_id' => $term->id,
            'teacher_id' => $teacher->id,
            'first_ca' => 20,
            'second_ca' => 18,
            'exam' => 50,
            'total' => 88,
            'class_avg' => 73,
            'grade' => 'A',
            'remark' => 'Excellent',
        ]);
    }
}