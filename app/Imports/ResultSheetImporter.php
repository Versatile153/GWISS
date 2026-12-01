<?php

namespace App\Imports;

use App\Models\ResultColumn;
use App\Models\ResultEntry;
use App\Models\ResultSheet;
use App\Models\User;
use App\Support\GradeCalculator;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class ResultSheetImporter implements ToCollection, WithCalculatedFormulas
{
    private const NAME_LABELS = [
        'fullname', 'name', 'student', 'studentname', 'studentsname',
        'pupil', 'pupilname',
    ];

    private const SUBJECT_HEADER_LABELS = ['subjects', 'subject'];

    public function __construct(
        private int $schoolClassId,
        private string $term,
        private string $session,
        private ImportSummary $summary
    ) {}

    public function collection(Collection $rows)
    {
        // ---- 1. Locate student info ----
        $fullName = $this->findLabelValue($rows, self::NAME_LABELS, 20);
        $gender   = $this->findLabelValue($rows, ['gender', 'sex'], 20);
        $regNo    = $this->findLabelValue($rows, ['regno', 'registrationno', 'registrationnumber'], 20);

        if (!$fullName) {
            $this->summary->skipped++;
            $this->summary->errors[] = 'Skipped a sheet: no "FULL NAME:" found.';
            return;
        }

        // ---- 2. Resolve student ----
        $student = $this->resolveStudent($fullName, $regNo);
        if (!$student) {
            $this->summary->skipped++;
            $this->summary->errors[] = "Student '{$fullName}' (reg: " . ($regNo ?: '—') . ') not found.';
            return;
        }

        // ---- 3. SUBJECTS header ----
        [$headerRowIndex, $subjectColIndex] = $this->findSubjectHeaderRow($rows);
        if ($headerRowIndex === null) {
            $this->summary->skipped++;
            $this->summary->errors[] = "No 'SUBJECTS' header row found for {$fullName}.";
            return;
        }

        // ---- 4. Map columns ----
        $columns   = ResultColumn::ordered()->get();
        $headerRow = $rows[$headerRowIndex] ?? collect();
        $colMap    = [];

        foreach ($headerRow as $index => $text) {
            if ($index === $subjectColIndex) continue;
            $norm = $this->normalise($text);
            if ($norm === '') continue;

            $match = $columns->first(fn (ResultColumn $col) =>
                $this->normalise($col->label) === $norm
                || $this->normalise($col->key)   === $norm
            );
            if ($match && !$match->is_calculated) {
                $colMap[$index] = $match;
            }
        }

        if (empty($colMap)) {
            $this->summary->skipped++;
            $this->summary->errors[] = "No score columns matched for {$fullName}.";
            return;
        }

        // ---- 5. Sheet ----
        $sheet = ResultSheet::updateOrCreate(
            [
                'student_id' => $student->id,
                'term'       => $this->term,
                'session'    => $this->session,
            ],
            [
                'school_class_id' => $this->schoolClassId,
                'gender'          => $gender ?: null,
            ]
        );

        if (!$sheet->wasRecentlyCreated) {
            $sheet->entries()->delete();
        }

        // ---- 6. Walk subject rows ----
        $grandTotal       = 0.0;
        $subjectCount     = 0;
        $totalColMaxScore = (float) $columns->where('is_calculated', false)->sum('max_score');

        for ($r = $headerRowIndex + 1; $r < $rows->count(); $r++) {
            $row     = $rows[$r] ?? collect();
            $subject = trim((string) ($row[$subjectColIndex] ?? ''));
            if ($subject === '') continue;

            $upper = strtoupper($subject);
            if (str_starts_with($upper, 'TOTAL MARKS')
                || str_starts_with($upper, 'AVERAGE')
                || str_starts_with($upper, 'CLASS TEACHER')
                || str_starts_with($upper, 'PRINCIPAL')
                || str_starts_with($upper, 'TMA')) {
                break;
            }

            $scores = [];
            $total  = 0.0;
            foreach ($colMap as $excelColIndex => $col) {
                $raw   = $row[$excelColIndex] ?? null;
                $value = is_numeric($raw) ? (float) $raw : 0.0;
                $scores[$col->key] = $value;
                $total += $value;
            }

            [$grade, $remark] = $totalColMaxScore > 0
                ? GradeCalculator::grade(($total / $totalColMaxScore) * 100)
                : ['F', 'Fail'];

            ResultEntry::updateOrCreate(
                [
                    'result_sheet_id' => $sheet->id,
                    'subject'         => $subject,
                ],
                [
                    'scores' => $scores,
                    'total'  => $total,
                    'grade'  => $grade,
                    'remark' => $remark,
                ]
            );

            $this->summary->entries++;
            $grandTotal   += $total;
            $subjectCount++;
        }

        if ($subjectCount === 0) {
            $this->summary->skipped++;
            $this->summary->errors[] = "No subject rows found for {$fullName}.";
            return;
        }

        $sheet->update([
            'total_marks'      => $grandTotal,
            'total_obtainable' => $subjectCount * $totalColMaxScore,
            'avg_score'        => round($grandTotal / $subjectCount, 2),
        ]);

        $this->summary->sheets++;
    }

    // ----- helpers (same as before) -----

    private function findLabelValue(Collection $rows, array $labels, int $limit = 20): ?string
    {
        $limit = min($limit, $rows->count());
        for ($r = 0; $r < $limit; $r++) {
            $row = $rows[$r] ?? collect();
            if ($row->isEmpty()) continue;

            foreach ($row as $colIndex => $cell) {
                $norm = rtrim($this->normalise($cell), ':');
                if (!in_array($norm, $labels, true)) continue;

                for ($offset = 1; $offset <= 5; $offset++) {
                    $candidate = $row[$colIndex + $offset] ?? null;
                    if ($candidate === null) continue;
                    if (is_object($candidate) && method_exists($candidate, '__toString')) {
                        $candidate = (string) $candidate;
                    }
                    $candidate = trim((string) $candidate);
                    if ($candidate !== '') return $candidate;
                }

                for ($offset = 1; $offset <= 3; $offset++) {
                    $candidate = $row[$colIndex - $offset] ?? null;
                    if ($candidate === null) continue;
                    if (is_object($candidate) && method_exists($candidate, '__toString')) {
                        $candidate = (string) $candidate;
                    }
                    $candidate = trim((string) $candidate);
                    if ($candidate !== '' && !$this->looksLikeLabel($candidate)) {
                        return $candidate;
                    }
                }
            }
        }
        return null;
    }

    private function findSubjectHeaderRow(Collection $rows): array
    {
        $limit = min(40, $rows->count());
        for ($r = 0; $r < $limit; $r++) {
            $row = $rows[$r] ?? collect();
            foreach ($row as $colIndex => $cell) {
                if (in_array($this->normalise($cell), self::SUBJECT_HEADER_LABELS, true)) {
                    return [$r, $colIndex];
                }
            }
        }
        return [null, null];
    }

    private function normalise($text): string
    {
        return strtolower(preg_replace('/[^a-z0-9]+/i', '', (string) $text));
    }

    private function looksLikeLabel(string $s): bool
    {
        $s = strtolower(trim($s));
        return str_ends_with($s, ':')
            || in_array($s, self::NAME_LABELS, true);
    }

    private function resolveStudent(string $fullName, ?string $regNo): ?User
    {
        // 1. Prefer admission_number (reg_no in the template).
        if ($regNo) {
            $byReg = User::whereHas('role', fn ($q) => $q->where('name', 'student'))
                ->whereHas('student', fn ($q) => $q->where('admission_number', $regNo))
                ->first();
            if ($byReg) return $byReg;
        }

        // 2. Exact name.
        $byName = User::whereHas('role', fn ($q) => $q->where('name', 'student'))
            ->where('name', $fullName)
            ->first();
        if ($byName) return $byName;

        // 3. Partial name — last resort.
        return User::whereHas('role', fn ($q) => $q->where('name', 'student'))
            ->where('name', 'like', "%{$fullName}%")
            ->first();
    }
}