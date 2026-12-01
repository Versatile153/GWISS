<?php

namespace App\Imports;

use App\Models\ResultColumn;
use App\Models\ResultEntry;
use App\Models\ResultSheet;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StaffResultsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    private int $classId;
    private int $subjectId;
    private string $term;
    private string $session;
    private ?int $userId;

    private int $entriesCount = 0;
    private int $skippedCount = 0;
    private int $overwrittenCount = 0;
    private array $errors = [];

    public function __construct(
        int $classId,
        int $subjectId,
        string $term,
        string $session,
        ?int $userId = null
    ) {
        $this->classId   = $classId;
        $this->subjectId = $subjectId;
        $this->term      = $term;
        $this->session   = $session;
        $this->userId    = $userId;
    }

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            return;
        }

        $subject     = Subject::find($this->subjectId);
        $subjectName = $subject ? $subject->name : 'Unknown Subject';

        $dbColumns = ResultColumn::ordered()->get();
        $headings  = array_keys($rows->first()->toArray());

        $columnMap = [];
        foreach ($dbColumns as $col) {
            $targetHeading = strtolower(trim(preg_replace('/[^a-z0-9]+/', '_', $col->label), '_'));
            $rawKey        = strtolower(trim($col->key));

            foreach ($headings as $heading) {
                if ($heading === $targetHeading || $heading === $rawKey) {
                    $columnMap[$col->key] = $heading;
                    break;
                }
            }
        }

        foreach ($rows as $index => $row) {
            $excelRowNum = $index + 2;

            $admNo = trim($row['adm_no'] ?? '');
            $name  = trim($row['full_name'] ?? '');

            if ($admNo === '' && $name === '') {
                continue;
            }
            if (str_contains(strtoupper($admNo), 'TMA =') || strlen($admNo) > 30) {
                continue;
            }

            $student = Student::where('admission_number', $admNo)->first();

            if (! $student) {
                $this->skippedCount++;
                $this->errors[] = "Row {$excelRowNum}: Student '{$name}' (reg: {$admNo}) not found in database.";
                continue;
            }

            $scores    = [];
            $hasScores = false;

            foreach ($dbColumns as $col) {
                if (isset($columnMap[$col->key])) {
                    $excelHeading = $columnMap[$col->key];
                    $score        = $row[$excelHeading] ?? null;

                    if ($score !== null && $score !== '') {
                        $scores[$col->key] = (float) $score;
                        $hasScores = true;
                    } else {
                        $scores[$col->key] = null;
                    }
                } else {
                    $scores[$col->key] = null;
                }
            }

            if (! $hasScores) {
                continue;
            }

            $total = array_sum(array_filter($scores, fn ($v) => $v !== null));

            // CANONICAL KEY — must match ResultsImport exactly.
            $sheet = ResultSheet::firstOrCreate([
                'student_id'      => $student->user_id,
                'school_class_id' => $this->classId,
                'term'            => $this->term,
                'session'         => $this->session,
            ]);

            $existing = ResultEntry::where('result_sheet_id', $sheet->id)
                ->where('subject', $subjectName)
                ->first();

            // POLICY: Admin wins. Staff may not overwrite admin rows.
            if ($existing && $existing->source === 'admin') {
                $this->skippedCount++;
                $this->errors[] = "Row {$excelRowNum}: {$subjectName} for {$name} was already imported by admin — skipped.";
                continue;
            }

            // Staff may overwrite staff rows (any staff member).
            ResultEntry::updateOrCreate(
                [
                    'result_sheet_id' => $sheet->id,
                    'subject'         => $subjectName,
                ],
                [
                    'scores'           => $scores,
                    'total'            => $total,
                    'source'           => 'staff',
                    'updated_by'       => $this->userId,
                    'last_imported_at' => now(),
                ]
            );

            if ($existing) {
                $this->overwrittenCount++;
            }

            $this->entriesCount++;
        }
    }

    public function summary(): array
    {
        return [
            'sheets'      => 1,
            'entries'     => $this->entriesCount,
            'skipped'     => $this->skippedCount,
            'overwritten' => $this->overwrittenCount,
            'errors'      => $this->errors,
        ];
    }

    // Back-compat accessors
    public function getSuccessCount(): int { return $this->entriesCount; }
    public function getErrorCount(): int   { return $this->skippedCount; }
    public function getErrors(): array     { return $this->errors; }
}