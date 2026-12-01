<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\MidTermResult;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;

class MidTermResultImport implements ToCollection, WithHeadingRow
{
    protected $session;
    protected $term;
    protected $classId;
    protected $subjectName;

    public function __construct($session, $term, $classId, $subjectName)
    {
        $this->session = $session;
        $this->term = $term; 
        $this->classId = $classId;
        $this->subjectName = $subjectName;
    }

    public function collection(Collection $rows)
    {
        DB::beginTransaction();
        try {
            foreach ($rows as $row) {
                $admNo = trim($row['adm_no'] ?? '');
                $subject = trim($row['subjects'] ?? '') ?: $this->subjectName;

                if (empty($admNo)) {
                    continue; 
                }

                $student = Student::where('admission_number', $admNo)->first();
                if (!$student) continue; 

                $tma = (float) ($row['tma'] ?? 0);
                $cat1 = (float) ($row['cat_1'] ?? 0);
                $total = $tma + $cat1;
                
                // Max score is 20 (e.g. 10 for TMA, 10 for CAT 1)
                $maxScore = 20; 
                $percentage = $maxScore > 0 ? round(($total / $maxScore) * 100, 1) : 0;

                $grade = 'F';
                if ($percentage >= 75) $grade = 'A';
                elseif ($percentage >= 60) $grade = 'B';
                elseif ($percentage >= 50) $grade = 'C';
                elseif ($percentage >= 40) $grade = 'D';

                $remark = match($grade) {
                    'A' => 'Excellent', 'B' => 'Very Good',
                    'C' => 'Good', 'D' => 'Fair', default => 'Fail',
                };

                MidTermResult::updateOrCreate(
                    [
                        'student_id' => $student->user_id ?? $student->id, 
                        'subject'    => $subject,
                        'session'    => $this->session,
                        'term'       => $this->term, 
                    ],
                    [
                        'school_class_id' => $this->classId, // Now saves the correct Class ID
                        'tma'             => $tma,
                        'cat_1'           => $cat1,
                        'total'           => $total,
                        'percentage'      => $percentage,
                        'grade'           => $grade,
                        'remarks'         => $remark,
                    ]
                );
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}