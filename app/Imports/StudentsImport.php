<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Str;

class StudentsImport implements ToModel, WithChunkReading
{
    protected $classroomId;

    public function __construct($classroomId)
    {
        $this->classroomId = $classroomId;
    }

    public function model(array $row)
    {
        // Skip header row or empty rows
        if (empty($row) || (isset($row[0]) && strtoupper(trim($row[0])) === 'REGNO')) {
            return null;
        }

        // Use STUDENT NAMES (index 2) for name, default to 'Unknown' if missing
        $name = !empty($row[2]) ? trim($row[2]) : 'Unknown';

        // Skip if name already exists in the same classroom
        if (Student::where('name', $name)->where('classroom_id', $this->classroomId)->exists()) {
            \Log::info('Skipping student with duplicate name in classroom', [
                'name' => $name,
                'classroom_id' => $this->classroomId,
            ]);
            return null;
        }

        // Generate a unique reg_no for every student
        $regNo = $this->generateUniqueRegNo();

        // Log import details for debugging
        \Log::info('Importing new student', [
            'reg_no' => $regNo,
            'name' => $name,
            'classroom_id' => $this->classroomId,
        ]);

        return new Student([
            'reg_no' => $regNo,
            'name' => $name,
            'classroom_id' => $this->classroomId,
            'gender' => null, // No gender data in Excel
        ]);
    }

    protected function generateUniqueRegNo()
    {
        do {
            // Generate a reg_no like XX/YYYY/XXXX
            $year = date('Y'); // Current year, e.g., 2025
            $code = strtoupper(Str::random(2)); // Random 2-letter code
            $number = mt_rand(1000, 9999); // Random 4-digit number
            $regNo = "$code/$year/$number";
        } while (Student::where('reg_no', $regNo)->exists());

        return $regNo;
    }

    public function chunkSize(): int
    {
        return 1000; // Process 1000 rows at a time
    }
}