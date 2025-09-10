<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\Result;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Str;

class ResultsImport implements ToCollection
{
    protected $subject_id;
    protected $classroom_id;
    protected $term_id;
    protected $errors = [];
    protected $successCount = 0;
    protected $createdStudents = 0;

    public function __construct($subject_id, $classroom_id, $term_id = null)
    {
        $this->subject_id = $subject_id;
        $this->classroom_id = $classroom_id;
        $this->term_id = $term_id;
    }

    public function collection(Collection $rows)
    {
        $studentNames = [];

        // Gather student names for bulk fetching
        foreach ($rows as $index => $row) {
            if ($index === 0) continue; // Skip header
            $name = trim($row[2] ?? '');
            if ($name) {
                $studentNames[] = $name;
            }
        }

        // Bulk fetch existing students by name and classroom_id
        $students = Student::whereIn('name', $studentNames)
            ->where('classroom_id', $this->classroom_id)
            ->get()
            ->keyBy('name');

        foreach ($rows as $index => $row) {
            if ($index === 0) continue;

            $name = trim($row[2] ?? '');

            // Validate name
            if (!$name) {
                $this->errors[] = "Row {$index}: Empty student name.";
                Log::warning("Empty student name at row {$index}.");
                continue;
            }

            // Skip if student name exists in this classroom
            if ($students->has($name)) {
                $this->errors[] = "Row {$index}: Student name already exists: {$name}";
                Log::info("Skipping existing student: {$name} in classroom {$this->classroom_id}");
                $student = $students->get($name);
            } else {
                // Generate unique reg_no
                $regNo = $this->generateUniqueRegNo();

                // Create new student
                $student = Student::create([
                    'reg_no' => $regNo,
                    'name' => $name,
                    'classroom_id' => $this->classroom_id,
                    'gender' => null, // No gender data
                ]);

                $this->createdStudents++;
                $students->put($name, $student);
                Log::info("Created student: {$name} (Reg No: {$regNo})");
            }

            // Score fields (based on JS1 Excel structure)
            $kick_off      = min(floatval($row[3] ?? 0), 5);
            $weekly        = min(floatval($row[4] ?? 0), 5);
            $assignment    = min(floatval($row[5] ?? 0), 5);
            $project       = min(floatval($row[6] ?? 0), 5);
            $mid_term_test = min(floatval($row[7] ?? 0), 20);
            $exam          = min(floatval($row[8] ?? 0), 60);

            $total = $kick_off + $weekly + $assignment + $project + $mid_term_test + $exam;

            // Updated grade logic
            if ($total >= 90) {
                $grade = 'A1';
                $remark = 'Excellent';
            } elseif ($total >= 80) {
                $grade = 'A';
                $remark = 'Excellent';
            } elseif ($total >= 70) {
                $grade = 'B';
                $remark = 'Very Good';
            } elseif ($total >= 55) {
                $grade = 'C';
                $remark = 'Credit';
            } elseif ($total >= 45) {
                $grade = 'P';
                $remark = 'Pass';
            } else {
                $grade = 'F';
                $remark = 'Fail';
            }

            // Save or update result
            $result = Result::updateOrCreate(
                [
                    'student_id'   => $student->id,
                    'subject_id'   => $this->subject_id,
                    'classroom_id' => $this->classroom_id,
                    'term_id'      => $this->term_id,
                ],
                [
                    'kick_off_test'     => $kick_off,
                    'weekly_exercise'   => $weekly,
                    'take_home_assignment' => $assignment,
                    'project'           => $project,
                    'mid_term_test'     => $mid_term_test,
                    'exam'              => $exam,
                    'total_score'       => $total,
                    'grade'             => $grade,
                    'remark'            => $remark,
                ]
            );

            $this->successCount++;
            Log::info("Result saved for student: {$name} (Reg No: {$student->reg_no}, Total: {$total})");
        }

        // Rank results
        $results = Result::where('subject_id', $this->subject_id)
            ->where('classroom_id', $this->classroom_id)
            ->when($this->term_id, function ($query) {
                $query->where('term_id', $this->term_id);
            })
            ->orderByDesc('total_score')
            ->get();

        $highest = $results->max('total_score') ?? 0;
        $lowest  = $results->min('total_score') ?? 0;
        $average = $results->avg('total_score') ?? 0;

        $rank = 1;
        foreach ($results as $result) {
            $result->update([
                'position'      => $rank++,
                'highest_score' => $highest,
                'lowest_score'  => $lowest,
                'average'       => $average,
            ]);
        }

        // Final log
        Log::info("Import finished for Subject ID {$this->subject_id}, Class ID {$this->classroom_id}, Term ID {$this->term_id}. Success: {$this->successCount}, New Students: {$this->createdStudents}, Errors: " . count($this->errors));
        if (!empty($this->errors)) {
            Log::warning("Import Errors:\n" . implode("\n", $this->errors));
        }
    }

    protected function generateUniqueRegNo()
    {
        do {
            $year = date('Y'); // Current year, e.g., 2025
            $code = strtoupper(Str::random(2)); // Random 2-letter code
            $number = mt_rand(1000, 9999); // Random 4-digit number
            $regNo = "$code/$year/$number";
        } while (Student::where('reg_no', $regNo)->exists());

        return $regNo;
    }

    public function getErrors()
    {
        return $this->errors;
    }
}