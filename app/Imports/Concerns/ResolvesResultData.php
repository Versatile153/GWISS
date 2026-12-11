<?php

namespace App\Imports\Concerns;

use App\Models\ResultSheet;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

/**
 * Shared helpers for ResultsImport (admin) and StaffResultsImport (staff).
 *
 * The using class must declare: int $classId, string $term, string $session, array $errors.
 */
trait ResolvesResultData
{
    /**
     * "Exam (60)" -> "exam_60".
     * Lower-case FIRST, then collapse symbols. (The old code ran the regex on the
     * original-case label, which turned "Exam" into "xam" and "CA1" into "1".)
     */
    protected function normalise(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '_', $value);

        return trim((string) $value, '_');
    }

    /**
     * Match each result column (CA1, CA2, Exam ...) to a heading in the uploaded file.
     *
     * @return array{0: array<string,string>, 1: array<int,string>}
     *         [ column key => file heading, labels of columns that were not found ]
     */
    protected function buildColumnMap(Collection $dbColumns, array $headings): array
    {
        $headings = array_map('strval', $headings);
        $compact  = fn (string $v): string => str_replace('_', '', $this->normalise($v));

        $targetsFor = fn ($col): array => array_values(array_unique(array_filter([
            $compact((string) $col->label),
            $compact((string) $col->key),
        ])));

        $map  = [];
        $used = [];

        // Pass 1: exact match on label or key ("Exam", "exam", "CA 1" = "ca1").
        foreach ($dbColumns as $col) {
            $targets = $targetsFor($col);

            foreach ($headings as $heading) {
                if (isset($used[$heading])) {
                    continue;
                }
                if (in_array($compact($heading), $targets, true)) {
                    $map[$col->key]  = $heading;
                    $used[$heading]  = true;
                    break;
                }
            }
        }

        // Pass 2: "Exam (60)" -> exam60, "Exam Score" -> examscore.
        foreach ($dbColumns as $col) {
            if (isset($map[$col->key])) {
                continue;
            }
            $targets = $targetsFor($col);

            foreach ($headings as $heading) {
                if (isset($used[$heading])) {
                    continue;
                }
                $h = $compact($heading);

                foreach ($targets as $t) {
                    if (preg_match('/^' . preg_quote($t, '/') . '(\d+|score|scores|mark|marks)$/', $h)) {
                        $map[$col->key] = $heading;
                        $used[$heading] = true;
                        break 2;
                    }
                }
            }
        }

        $missing = [];
        foreach ($dbColumns as $col) {
            if (! isset($map[$col->key])) {
                $missing[] = (string) $col->label;
            }
        }

        return [$map, $missing];
    }

    /** Turn a cell into a float, or null if blank / not a number (and say so). */
    protected function parseScore($raw, string $label, int $rowNum, string $name): ?float
    {
        if ($raw === null) {
            return null;
        }
        if (is_string($raw)) {
            $raw = str_replace(',', '', trim($raw));
            if ($raw === '') {
                return null;
            }
        }
        if (is_numeric($raw)) {
            return (float) $raw;
        }

        $this->errors[] = "Row {$rowNum}: '{$raw}' is not a valid number for {$label} ({$name}); left blank.";

        return null;
    }

    /** Decode an existing entry's scores into an array. */
    protected function oldScores($entry): array
    {
        if (! $entry) {
            return [];
        }
        $old = $entry->scores;
        if (is_string($old)) {
            $old = json_decode($old, true);
        }

        return is_array($old) ? $old : [];
    }

    /**
     * Find the sheet using the SAME columns as the unique index
     * (student_id + term + session). Looking it up with school_class_id too is what
     * caused "Duplicate entry '137-First-2026/2027' for key 'unique_student_sheet'".
     */
    protected function findOrCreateSheet($studentFk, ?string $nextTermDate = null): ResultSheet
    {
        $keys = [
            'student_id' => $studentFk,
            'term'       => $this->term,
            'session'    => $this->session,
        ];

        $sheet = ResultSheet::where($keys)->first();

        if (! $sheet) {
            try {
                $sheet = ResultSheet::create($keys + ['school_class_id' => $this->classId]
                    + ($nextTermDate ? ['next_term_date' => $nextTermDate] : []));
            } catch (QueryException $e) {
                // Created by a parallel request between our read and write.
                $sheet = ResultSheet::where($keys)->first();
                if (! $sheet) {
                    throw $e;
                }
            }
        }

        if ($nextTermDate) {
            $current = $sheet->next_term_date instanceof \DateTimeInterface
                ? $sheet->next_term_date->format('Y-m-d')
                : substr((string) $sheet->next_term_date, 0, 10);

            if ($current !== substr($nextTermDate, 0, 10)) {
                $sheet->update(['next_term_date' => $nextTermDate]);
            }
        }

        return $sheet;
    }

    /** If the sheet sits under another class, move it to the class being imported. */
    protected function alignSheetClass(ResultSheet $sheet, int $rowNum, string $name): void
    {
        if ((int) $sheet->school_class_id === $this->classId) {
            return;
        }

        $from = $sheet->school_class_id;
        $sheet->update(['school_class_id' => $this->classId]);

        $this->errors[] = "Row {$rowNum}: Notice: {$name}'s {$this->term} term sheet was filed under class #{$from}; moved it to this class.";
    }
}