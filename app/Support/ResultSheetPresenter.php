<?php

namespace App\Support;

use App\Models\ResultSheet;
use Illuminate\Support\Str;

class ResultSheetPresenter
{
    /**
     * Shape a ResultSheet into the variable set expected by
     * resources/views/student/results/print.blade.php.
     */
    public static function for(ResultSheet $sheet, ?array $overrides = []): array
    {
        $sheet->loadMissing(['student', 'schoolClass', 'entries']);

        $student = $sheet->student;

        /* ---- Entries keyed by subject name ---- */
        $entries = $sheet->entries->mapWithKeys(function ($e) {
            return [
                $e->subject => (object) [
                    'total'  => (float) $e->total,
                    'scores' => (array) ($e->scores ?? []),
                ],
            ];
        });

        /* ---- Input columns derived from the first entry's scores keys ---- */
        $firstScores = $sheet->entries->first()?->scores ?? [];
        $inputColumns = collect(array_keys((array) $firstScores))
            ->map(fn ($k) => (object) [
                'key'   => $k,
                'label' => Str::headline($k),
            ]);

        /* ---- Class stats — already stored per entry ---- */
        $classStats = $sheet->entries->mapWithKeys(function ($e) {
            return [
                $e->subject => [
                    'highest' => $e->highest_in_class,
                    'lowest'  => $e->lowest_in_class,
                    'average' => $e->average,
                ],
            ];
        })->all();

        /* ---- Attendance (optional) ---- */
        $attendance = ['opened' => null, 'present' => null];
        if (class_exists(\App\Models\Attendance::class)) {
            $attendance['opened']  = \App\Models\Attendance::where('student_id', $sheet->student_id)->count() ?: null;
            $attendance['present'] = \App\Models\Attendance::where('student_id', $sheet->student_id)
                ->whereIn('status', ['present', 'late'])->count() ?: null;
        }

        $base = [
            'sheet'            => $sheet,
            'studentName'      => $student?->name ?? 'Student',
            'regNo'            => $student?->registration_number ?? $student?->id ?? '—',
            'gender'           => $sheet->gender ?? $student?->gender ?? 'N/A',
            'age'              => $student?->age ?? '—',
            'house'            => $student?->house ?? null,
            'photo'            => null,
            'entries'          => $entries,
            'inputColumns'     => $inputColumns,
            'classStats'       => $classStats,
            'teacherComment'   => $sheet->teacher_comment,
            'principalComment' => $sheet->principal_comment,
            'attendance'       => $attendance,
            'traits'           => [],
            'skills'           => [],
        ];

        return array_merge($base, $overrides);
    }
}