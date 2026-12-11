<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ResultTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\ResultsImport;
use App\Models\ResultEntry;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class ResultImportController extends Controller
{
    private const TERMS = ['First', 'Second', 'Third'];

    public function show()
    {
        $classes  = SchoolClass::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('admin.results.import', [
            'classes'  => $classes,
            'subjects' => $subjects,
            'terms'    => self::TERMS,
        ]);
    }

    public function store(Request $request)
    {
        // Normalise BEFORE validating
        $request->merge([
            'term' => $this->normaliseTerm($request->input('term')),
        ]);

        $data = $request->validate([
            'file'       => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
            'class_id'   => ['required', 'exists:school_classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'term'       => ['required', 'string', 'in:' . implode(',', self::TERMS)],
            'session'    => ['required', 'string', 'regex:/^\d{4}\/\d{4}$/'],
            'next_term_date' => ['nullable', 'date'],
        ], [
            'term.in'       => 'Term must be one of: ' . implode(', ', self::TERMS) . '.',
            'session.regex' => 'Session must look like 2024/2025.',
        ]);

        try {
            $import = new ResultsImport(
                (int) $data['class_id'],
                (int) $data['subject_id'],
                $data['term'],
                $data['session'],
                $data['next_term_date'] ?? null
            );

            // NO DB::beginTransaction() HERE!
            // This is what was causing the silent failure.
            Excel::import($import, $request->file('file'));

            $s = $import->summary();

            // Verify data actually saved to the database
            $subject = Subject::find($data['subject_id']);
            $persisted = 0;

            if ($subject) {
                $persisted = ResultEntry::where('subject', $subject->name)
                    ->whereHas('sheet', function ($q) use ($data) {
                        $q->where('school_class_id', $data['class_id'])
                          ->where('term', $data['term'])
                          ->where('session', $data['session']);
                    })->count();
            }

            // If it parsed rows but saved 0, FAIL loudly
            if ($s['entries'] > 0 && $persisted === 0) {
                return back()->withInput()->withErrors([
                    'file' => 'Import parsed rows but nothing was saved to the database. Check storage/logs/laravel.log.'
                ]);
            }

            $status = sprintf(
                'Imported %d entr%s (%d persisted). %d skipped, %d overwritten.',
                $s['entries'],
                $s['entries'] === 1 ? 'y' : 'ies',
                $persisted,
                $s['skipped'],
                $s['overwritten']
            );

            return back()
                ->with('status', $status)
                ->with('import_errors', $s['errors']);

        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'file' => 'Import failed: ' . $e->getMessage(),
                ]);
        }
    }

    /**
     * Download the score template: ADM NO, FULL NAME, then one column per score
     * (CAT 1, CAT 2, EXAM). Total, grade and position are filled in by the system.
     */
    public function downloadTemplate(Request $request)
    {
        $classId = $request->integer('class_id');
        $term    = $this->normaliseTerm($request->input('term'));
        $session = (string) $request->input('session');

        $schoolClass = $classId ? SchoolClass::find($classId) : null;
        $subject     = $request->filled('subject_id') ? Subject::find($request->integer('subject_id')) : null;

        return Excel::download(
            new ResultTemplateExport($schoolClass?->id, $term, $session),
            ResultTemplateExport::fileName($schoolClass, $term, $session, $subject?->name)
        );
    }

    private function normaliseTerm($raw): string
    {
        $value = strtolower(trim((string) $raw));

        if ($value === '') {
            return '';
        }

        $value = preg_replace('/\bterm\b/', '', $value);
        $value = preg_replace('/(?<=\d)\s*(st|nd|rd|th)\b/', '', $value);
        $value = trim(preg_replace('/[^a-z0-9]+/', ' ', $value));

        if (preg_match('/^0?([123])$/', $value, $m)) {
            return self::TERMS[(int) $m[1] - 1];
        }

        $map = [
            'first'  => 'First',
            'one'    => 'First',
            'second' => 'Second',
            'two'    => 'Second',
            'third'  => 'Third',
            'three'  => 'Third',
        ];

        return $map[$value] ?? (string) $raw;
    }
}