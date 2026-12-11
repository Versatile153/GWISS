<?php

namespace App\Imports;

use App\Imports\Concerns\ResolvesResultData;
use App\Models\ResultColumn;
use App\Models\ResultEntry;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ResultsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    use ResolvesResultData;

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
        $headings  = array_keys($rows->first()->toArray());

        [$columnMap, $missing] = $this->buildColumnMap($dbColumns, $headings);

        if ($columnMap === []) {
            $this->errors[] = 'No score columns matched the template. '
                . 'Expected headers for: ' . $dbColumns->pluck('label')->implode(', ')
                . '. Got: ' . implode(', ', $headings);
            return;
        }

        // Tell the user about any column that was not found instead of silently blanking it.
        foreach ($missing as $label) {
            $this->errors[] = "Column '{$label}' was not found in the uploaded file, so it was not imported "
                . '(existing values were kept). Headings found: ' . implode(', ', $headings);
        }

        foreach ($rows as $index => $row) {
            $excelRowNum = $index + 2;

            $admNo = trim((string) ($row['adm_no'] ?? ''));
            $name  = trim((string) ($row['full_name'] ?? ''));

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

            // Scores that are actually present in the file.
            $fileScores = [];
            $hasScores  = false;

            foreach ($dbColumns as $col) {
                if (! isset($columnMap[$col->key])) {
                    continue;
                }

                $value = $this->parseScore($row[$columnMap[$col->key]] ?? null, (string) $col->label, $excelRowNum, $name);
                $fileScores[$col->key] = $value;

                if ($value !== null) {
                    $hasScores = true;
                }
            }

            if (! $hasScores) {
                continue;
            }

            $studentFk = $student->user_id ?? $student->id;

            if (! $studentFk) {
                $this->skippedCount++;
                $this->errors[] = "Row {$excelRowNum}: Student '{$name}' has no user_id/id; cannot create result sheet.";
                continue;
            }

            try {
                $sheet = $this->findOrCreateSheet($studentFk, $this->nextTermDate);
                $this->alignSheetClass($sheet, $excelRowNum, $name);

                $existing = ResultEntry::where('result_sheet_id', $sheet->id)
                    ->where('subject', $subjectName)
                    ->first();

                // Columns missing from the file keep whatever was saved before.
                $old    = $this->oldScores($existing);
                $scores = [];
                foreach ($dbColumns as $col) {
                    $scores[$col->key] = array_key_exists($col->key, $fileScores)
                        ? $fileScores[$col->key]
                        : ($old[$col->key] ?? null);
                }

                $total = array_sum(array_filter($scores, fn ($v) => $v !== null));

                ResultEntry::updateOrCreate(
                    ['result_sheet_id' => $sheet->id, 'subject' => $subjectName],
                    ['scores' => $scores, 'total' => $total]
                );

                if ($existing) {
                    $this->overwrittenCount++;
                }
                $this->entriesCount++;
            } catch (\Throwable $e) {
                // One bad row must not stop the whole import.
                $this->skippedCount++;
                $this->errors[] = "Row {$excelRowNum}: Could not save {$subjectName} for '{$name}': " . $e->getMessage();
            }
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