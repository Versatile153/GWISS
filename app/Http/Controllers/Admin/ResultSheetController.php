<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResultColumn;
use App\Models\ResultEntry;
use App\Models\ResultSheet;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Support\GradeCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Support\Signatures;

class ResultSheetController extends Controller
{
    private const RATING_TRAITS = [
        'psychomotor' => [
            'Handwriting', 'Verbal Fluency', 'Games', 'Sports',
            'Handling Tools', 'Drawing and Painting', 'Musical Skills',
        ],
        'affective' => [
            'Punctuality', 'Neatness', 'Politeness', 'Honesty', 'Attentiveness',
            'Leadership', 'Cooperation with Others', 'Self-Control', 'Perseverance',
        ],
        'cognitive' => [
            'Class Participation', 'Retentiveness', 'Reasoning',
            'Problem Solving', 'Reading Ability', 'Creativity',
        ],
    ];

    /* =========================================================
     |  LIST
     ========================================================= */

    public function index(Request $request)
    {
        $classes = SchoolClass::orderBy('name')->get();

        $sheets = $this->filteredSheets($request)
            ->with(['student.studentRecord', 'schoolClass'])
            ->withCount('entries')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.results.sheets', compact('sheets', 'classes'));
    }

    /**
     * Shared filters for the report cards list and the bulk publish action.
     */
    private function filteredSheets(Request $request)
    {
        $query = ResultSheet::query()
            ->when($request->term,     fn ($q) => $q->where('term', $request->term))
            ->when($request->session,  fn ($q) => $q->where('session', $request->session))
            ->when($request->class_id, fn ($q) => $q->where('school_class_id', $request->class_id));

        if ($request->filled('name')) {
            $name = trim($request->name);
            $query->whereHas('student', function ($q) use ($name) {
                $q->where('name', 'like', "%{$name}%")
                  ->orWhereHas('studentRecord', function ($s) use ($name) {
                      $s->where('first_name', 'like', "%{$name}%")
                        ->orWhere('last_name', 'like', "%{$name}%")
                        ->orWhere('other_name', 'like', "%{$name}%");
                  });
            });
        }

        if ($request->filled('admission')) {
            $adm = trim($request->admission);
            $query->whereHas('student.studentRecord', function ($q) use ($adm) {
                $q->where('admission_number', 'like', "%{$adm}%");
            });
        }

        return $query;
    }

    /* =========================================================
     |  PUBLISH / UNPUBLISH
     ========================================================= */

    public function bulkPublish(Request $request)
    {
        $data = $request->validate([
            'action' => 'required|in:publish,unpublish',
        ]);

        $publishing = $data['action'] === 'publish';

        $query = $this->filteredSheets($request);

        // Don't publish report cards that have no results yet
        if ($publishing) {
            $query->has('entries');
        }

        $count = $query->update([
            'status' => $publishing ? 'published' : 'not_published',
        ]);

        return back()->with('success', $count . ' report card(s) ' . ($publishing ? 'published.' : 'unpublished.'));
    }

    public function togglePublish(ResultSheet $sheet)
    {
        $sheet->update([
            'status' => $sheet->isPublished() ? 'not_published' : 'published',
        ]);

        return back()->with('success', $sheet->isPublished()
            ? 'Report card published.'
            : 'Report card unpublished.');
    }

    /* =========================================================
     |  COMMENTS & RATINGS
     ========================================================= */
public function edit(ResultSheet $sheet)
{
    $sheet->load(['student.studentRecord', 'schoolClass']);

    return view('admin.results.edit', [
        'sheet'              => $sheet,
        'traits'             => self::RATING_TRAITS,
        'teacherSignature'   => Signatures::url($sheet->schoolClass?->teacher_signature),
        'principalSignature' => Signatures::principalUrl(),
    ]);
}

public function update(Request $request, ResultSheet $sheet)
{
    $rules = [
        'teacher_comment'            => 'nullable|string|max:500',
        'principal_comment'          => 'nullable|string|max:500',
        'status'                     => 'required|in:published,not_published',
        'teacher_signature'          => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024',
        'principal_signature'        => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024',
        'remove_teacher_signature'   => 'nullable|boolean',
        'remove_principal_signature' => 'nullable|boolean',
    ];

    foreach (array_keys(self::RATING_TRAITS) as $group) {
        $rules[$group]       = 'nullable|array';
        $rules["{$group}.*"] = 'nullable|integer|between:1,5';
    }

    $data = $request->validate($rules);

    // ---- Signatures ----
    $class = $sheet->schoolClass;

    if ($class) {
        if ($request->hasFile('teacher_signature')) {
            $class->teacher_signature = Signatures::storeForClass(
                $request->file('teacher_signature'),
                $class->teacher_signature
            );
            $class->save();
        } elseif ($request->boolean('remove_teacher_signature')) {
            Signatures::delete($class->teacher_signature);
            $class->teacher_signature = null;
            $class->save();
        }
    }

    if ($request->hasFile('principal_signature')) {
        Signatures::storePrincipal($request->file('principal_signature'));
    } elseif ($request->boolean('remove_principal_signature')) {
        Signatures::deletePrincipal();
    }

    unset(
        $data['teacher_signature'], $data['principal_signature'],
        $data['remove_teacher_signature'], $data['remove_principal_signature']
    );

    // Keep only known traits with a chosen score
    foreach (self::RATING_TRAITS as $group => $list) {
        $ratings = collect($data[$group] ?? [])
            ->only($list)
            ->filter(fn ($v) => $v !== null && $v !== '')
            ->map(fn ($v) => (int) $v)
            ->all();

        $data[$group] = $ratings ?: null;
    }

    $sheet->update($data);

    return redirect()
        ->route('portal.admin.results.sheets.edit', $sheet)
        ->with('success', 'Comments, ratings, signatures and status saved.');
}
    /* =========================================================
     |  VIEW / PRINT
     ========================================================= */

    public function show(ResultSheet $sheet)
    {
        return $this->render($sheet, 'admin.results.show');
    }

    public function print(ResultSheet $sheet)
    {
        return $this->render($sheet, 'admin.results.print');
    }

    /* =========================================================
     |  BROADSHEET
     ========================================================= */

    public function broadsheet(Request $request)
    {
        $classes  = SchoolClass::orderBy('name')->get();
        $sessions = ResultSheet::query()->distinct()->orderByDesc('session')->pluck('session');

        $rows = collect();
        $subjects = collect();
        $subjectAverages = [];
        $class = null;

        if ($request->filled(['class_id', 'term', 'session'])) {
            $class = $classes->firstWhere('id', (int) $request->class_id);

            $sheets = ResultSheet::with(['student.studentRecord', 'entries'])
                ->where('school_class_id', $request->class_id)
                ->where('term', $request->term)
                ->where('session', $request->session)
                ->get()
                ->filter(fn ($s) => $s->entries->isNotEmpty());

            $entries  = $sheets->flatMap(fn ($s) => $s->entries);
            $subjects = $entries->pluck('subject')->unique()->sort(SORT_NATURAL | SORT_FLAG_CASE)->values();

            $subjectAverages = $entries->groupBy('subject')
                ->map(fn ($list) => round($list->avg('total'), 1))
                ->all();

            $rows = $sheets->map(fn ($s) => [
                'name'      => $s->student->name ?? '—',
                'admission' => $s->student?->studentRecord?->admission_number,
                'scores'    => $s->entries->pluck('total', 'subject')->all(),
                'total'     => $s->total_marks,
                'average'   => $s->avg_score,
            ])->sortByDesc('average')->values();

            $position = 0;
            $previous = null;
            $rows = $rows->map(function ($row, $i) use (&$position, &$previous) {
                if ($row['average'] !== $previous) {
                    $position = $i + 1;
                    $previous = $row['average'];
                }
                $row['position'] = $this->ordinal($position);
                return $row;
            });
        }

        return view('admin.results.broadsheet', compact(
            'classes', 'sessions', 'class', 'rows', 'subjects', 'subjectAverages'
        ));
    }

    /* =========================================================
     |  SUBJECTS
     ========================================================= */

    public function subjects(Request $request)
    {
        $groups = ResultEntry::query()
            ->when($request->class_id, fn ($q) => $q->where('result_sheets.school_class_id', $request->class_id))
            ->when($request->term,     fn ($q) => $q->where('result_sheets.term', $request->term))
            ->when($request->session,  fn ($q) => $q->where('result_sheets.session', $request->session))
            ->join('result_sheets', 'result_sheets.id', '=', 'result_entries.result_sheet_id')
            ->leftJoin('school_classes', 'school_classes.id', '=', 'result_sheets.school_class_id')
            ->select(
                'result_entries.subject',
                'result_sheets.school_class_id',
                'school_classes.name as class_name',
                'result_sheets.term',
                'result_sheets.session'
            )
            ->selectRaw('COUNT(*) as results_count')
            ->groupBy(
                'result_entries.subject',
                'result_sheets.school_class_id',
                'school_classes.name',
                'result_sheets.term',
                'result_sheets.session'
            )
            ->orderByDesc('result_sheets.session')
            ->orderBy('result_sheets.term')
            ->orderBy('school_classes.name')
            ->orderBy('result_entries.subject')
            ->toBase()
            ->get();

        return view('admin.results.subjects', compact('groups'));
    }

    public function destroySubject(Request $request)
    {
        $data = $request->validate([
            'subject'         => 'required|string',
            'school_class_id' => 'nullable|integer',
            'term'            => 'required|string',
            'session'         => 'required|string',
        ]);

        $deleted = DB::transaction(function () use ($data) {
            $query = ResultEntry::where('subject', $data['subject'])
                ->whereHas('sheet', fn ($q) => $q
                    ->where('school_class_id', $data['school_class_id'] ?? null)
                    ->where('term', $data['term'])
                    ->where('session', $data['session']));

            $sheetIds = (clone $query)->pluck('result_sheet_id')->unique();
            $deleted  = $query->delete();

            ResultSheet::whereIn('id', $sheetIds)->get()
                ->each(fn ($sheet) => $this->syncSheet($sheet));

            return $deleted;
        });

        return back()->with('success', "Deleted {$deleted} {$data['subject']} result(s).");
    }

    public function manage(ResultSheet $sheet)
    {
        return redirect()->route('portal.admin.results.subjects', [
            'class_id' => $sheet->school_class_id,
            'term'     => $sheet->term,
            'session'  => $sheet->session,
        ]);
    }

    /* =========================================================
     |  HELPERS
     ========================================================= */

    private function render(ResultSheet $sheet, string $view)
    {
        $sheet->load([
            'student.studentProfile',
            'schoolClass',
            'entries',
        ]);

        $columns            = ResultColumn::ordered()->get();
        $inputColumns       = $columns->where('is_calculated', false);
        $calculatedColumns  = $columns->where('is_calculated', true);

        $entries = $sheet->entries->keyBy('subject');

        $positions  = $this->subjectPositions($sheet);
        $classStats = $this->classSubjectStats($sheet);

        // Derived header values
        $profile = $sheet->student->studentProfile ?? null;

        // ---------------------------------------------------------
        // EXACT SAME LOOKUP AS RESULTCHECKCONTROLLER (Working Public View)
        // ---------------------------------------------------------
        $studentName   = $sheet->student->name ?? '—';
        $studentRecord = Student::where('user_id', $sheet->student_id)->first();

        $photo         = $studentRecord?->photo_url;
        $initials      = $studentRecord?->initials;
        $regNo         = $studentRecord?->admission_number ?? '';
        $gender        = $studentRecord?->gender ?: ($sheet->gender ?? $profile->gender ?? '');
        $house         = $studentRecord?->house ?: ($profile->house ?? '');
        $age           = $studentRecord?->date_of_birth?->age ?? ($profile->age ?? '');
        $previousClass = $profile->previous_class ?? '';

        // Auto-generate comments (A1-F9 scale)
        $avg = $sheet->avg_score;

        if ($avg >= 80) {
            $autoTeacherComment   = "An outstanding performance — A1 distinction. Keep up the excellent work.";
            $autoPrincipalComment = "Excellent result. A1 distinction. Promoted to the next class.";
        } elseif ($avg >= 70) {
            $autoTeacherComment   = "A very good result (B2/B3). You can do even better with more focus.";
            $autoPrincipalComment = "Very good performance. Keep it up.";
        } elseif ($avg >= 60) {
            $autoTeacherComment   = "A good result (C4/C5). More effort is needed in weaker subjects.";
            $autoPrincipalComment = "Good performance. You can still improve next term.";
        } elseif ($avg >= 50) {
            $autoTeacherComment   = "A credit pass (C6). Aim higher next term.";
            $autoPrincipalComment = "Satisfactory result. Work harder to improve.";
        } elseif ($avg >= 45) {
            $autoTeacherComment   = "A pass (D7). You must sit up and study harder.";
            $autoPrincipalComment = "Needs improvement. Please see the principal.";
        } elseif ($avg >= 40) {
            $autoTeacherComment   = "A poor pass (E8). This requires urgent attention and serious effort.";
            $autoPrincipalComment = "Weak result. Parental attention is required.";
        } else {
            $autoTeacherComment   = "Poor performance (F9). This requires urgent attention.";
            $autoPrincipalComment = "Unsatisfactory result. Parental attention is required.";
        }

        $teacherComment   = $sheet->teacher_comment ?? $autoTeacherComment;
        $principalComment = $sheet->principal_comment ?? $autoPrincipalComment;

        $gradeScale = method_exists(GradeCalculator::class, 'scale')
            ? GradeCalculator::scale()
            : [];

        return view($view, compact(
            'sheet', 'columns', 'inputColumns', 'calculatedColumns', 'entries',
            'positions', 'classStats', 'studentName', 'gender', 'previousClass',
            'age', 'regNo', 'house', 'photo', 'initials', 'teacherComment',
            'principalComment', 'gradeScale'
        ));
    }

    private function subjectPositions(ResultSheet $sheet): array
    {
        $siblings = ResultSheet::with('entries')
            ->where('school_class_id', $sheet->school_class_id)
            ->where('term', $sheet->term)
            ->where('session', $sheet->session)
            ->get();

        $bySubject = [];
        foreach ($siblings as $sib) {
            foreach ($sib->entries as $entry) {
                $bySubject[$entry->subject][$sib->id] = (float) $entry->total;
            }
        }

        $positions = [];
        foreach ($bySubject as $subject => $sheetTotals) {
            arsort($sheetTotals);
            $rank = 0;
            $prev = null;
            $seen = 0;

            foreach ($sheetTotals as $sid => $total) {
                $seen++;
                if ($total !== $prev) {
                    $rank = $seen;
                    $prev = $total;
                }
                $positions[$subject][$sid] = $this->ordinal($rank);
            }
        }

        return $positions;
    }

    private function classSubjectStats(ResultSheet $sheet): array
    {
        $siblings = ResultSheet::with('entries')
            ->where('school_class_id', $sheet->school_class_id)
            ->where('term', $sheet->term)
            ->where('session', $sheet->session)
            ->get();

        $totals = [];
        foreach ($siblings as $sib) {
            foreach ($sib->entries as $entry) {
                $totals[$entry->subject][] = (float) $entry->total;
            }
        }

        $stats = [];
        foreach ($totals as $subject => $list) {
            $stats[$subject] = [
                'highest' => $list ? max($list) : 0,
                'lowest'  => $list ? min($list) : 0,
                'average' => $list ? round(array_sum($list) / count($list), 2) : 0,
                'count'   => count($list),
            ];
        }

        return $stats;
    }

    private function ordinal(int $n): string
    {
        if (($n % 100) >= 11 && ($n % 100) <= 13) {
            return $n . 'th';
        }
        return $n . ['th','st','nd','rd','th','th','th','th','th','th'][$n % 10];
    }

    private function syncSheet(ResultSheet $sheet): void
    {
        $entries = $sheet->entries()->get();

        $sheet->forceFill([
            'total_marks' => $entries->sum('total'),
            'avg_score'   => $entries->isEmpty() ? 0 : round($entries->avg('total'), 2),
        ])->save();
    }
}