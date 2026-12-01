<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentClassImport implements ToModel, WithHeadingRow
{
    protected $classLevel;

    public function __construct($classLevel)
    {
        $this->classLevel = $classLevel;
    }

    public function model(array $row)
    {
        // Find the student by Admission Number and update their class
        // The WithHeadingRow trait converts "Admission Number" to "admission_number"
        $admissionNumber = $row['admission_number'] ?? $row['admission_no'] ?? null;

        if ($admissionNumber) {
            $student = Student::where('admission_number', $admissionNumber)->first();
            if ($student) {
                $student->update(['class_level' => $this->classLevel]);
            }
        }
    }
}