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

class ResultsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    private int $classId;
    private int $subjectId;
    private string $term;
    private string $session;
    private ?string $nextTermDate;

    private int $entriesCount = 0;
    private int $skippedCount = 0;
    private int $overwrittenCount = 0;
    private array $errors = [];

    public function __construct(
        int $classId,
        int $subjectId,
        string $term,
        string $session,
        ?string $nextTermDate = null
    ) {
        $this->classId      = $classId;
        $this->subjectId    = $subjectId;
        $this->term         = $term;
        $this->session      = $session;
        $this->nextTermDate = $nextTermDate;
    }

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            return;
        }

        $subject     = Subject::find($this->subjectId);
        $subjectName = $subject ? $subject->name : 'Unknown Subject';

        $dbColumns = ResultColumn::ordered()->get();

        // Map DB column keys -> actual Excel heading keys.
        $headings = array_keys($rows->first()->toArray());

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

        if ($columnMap === []) {
            $this->errors[] = 'No score columns matched the template. '
                . 'Expected headers for: ' . $dbColumns->pluck('label')->implode(', ')
                . '. Got: ' . implode(', ', $headings);
            return;
        }

        foreach ($rows as $index => $row) {
            $excelRowNum = $index + 2;

            $admNo = trim((string) ($row['adm_no'] ?? ''));
            $name  = trim((string) ($row['full_name'] ?? ''));

            // Ignore empty rows.
            if ($admNo === '' && $name === '') {
                continue;
            }

            // Ignore footer legend rows.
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
                $key = $col->key;

                if (! isset($columnMap[$key])) {
                    $scores[$key] = null;
                    continue;
                }

                $raw = $row[$columnMap[$key]] ?? null;

                if ($raw === null || $raw === '') {
                    $scores[$key] = null;
                } else {
                    $scores[$key] = (float) $raw;
                    $hasScores    = true;
                }
            }

            if (! $hasScores) {
                continue;
            }

            $total = array_sum(array_filter($scores, fn ($v) => $v !== null));

            // Resolve the FK column name once. Staff import uses
            // $student->user_id and works; keep that — but fall back to
            // $student->id if user_id is null so we never write a null FK.
            $studentFk = $student->user_id ?? $student->id;

            if (! $studentFk) {
                $this->skippedCount++;
                $this->errors[] = "Row {$excelRowNum}: Student '{$name}' has no user_id/id — cannot create result sheet.";
                continue;
            }

            $sheet = ResultSheet::firstOrCreate(
                [
                    'student_id'      => $studentFk,
                    'school_class_id' => $this->classId,
                    'term'            => $this->term,
                    'session'         => $this->session,
                ],
                $this->nextTermDate
                    ? ['next_term_date' => $this->nextTermDate]
                    : []
            );

            // If the sheet existed but a new next_term_date was supplied,
            // update it so all sheets reflect the latest date.
            if ($this->nextTermDate && $sheet->next_term_date !== $this->nextTermDate) {
                $sheet->update(['next_term_date' => $this->nextTermDate]);
            }

            if (! $sheet->id) {
                $this->skippedCount++;
                $this->errors[] = "Row {$excelRowNum}: Could not create result sheet for student '{$name}'.";
                continue;
            }

            $existed = ResultEntry::where('result_sheet_id', $sheet->id)
                ->where('subject', $subjectName)
                ->exists();

            ResultEntry::updateOrCreate(
                [
                    'result_sheet_id' => $sheet->id,
                    'subject'         => $subjectName,
                ],
                [
                    'scores' => $scores,
                    'total'  => $total,
                ]
            );

            if ($existed) {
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
}