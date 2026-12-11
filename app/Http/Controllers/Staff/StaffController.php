<?php

namespace App\Http\Controllers\Staff;

use App\Exports\ResultTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\StaffResultsImport;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\LessonPlan;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ResultEntry;
use App\Models\ResultSheet;
use App\Models\ResultColumn;

class StaffController extends Controller
{
    // ==========================================
    // HELPERS
    // ==========================================

    /** Cached per request so we don't re-query for every authorization check. */
    private $myClasses = null;

    private function getMyClasses()
    {
        return $this->myClasses ??= SchoolClass::whereHas('staff', function ($q) {
                $q->where('users.id', Auth::id());
            })
            ->orderBy('name')
            ->get();
    }

    /** Single source of truth for the active term/session (see config/school.php). */
    private function currentTerm(): string
    {
        return config('school.term', 'First Term');
    }

    private function currentSession(): string
    {
        return config('school.session', '2026/2027');
    }

    /** Does the logged-in teacher teach this class? */
    private function teachesClass($classId): bool
    {
        return $classId && $this->getMyClasses()->contains('id', (int) $classId);
    }

    /** Abort with 403 unless the teacher teaches this class. */
    private function authorizeClass($classId): void
    {
        abort_unless($this->teachesClass($classId), 403, 'You are not assigned to this class.');
    }

    /** Class from ?class_id= (must be one of mine) or fall back to my first class. */
    private function resolveSelectedClass(Request $request)
    {
        $classId = $request->query('class_id');

        if ($classId) {
            $this->authorizeClass($classId);
            return (int) $classId;
        }

        return $this->getMyClasses()->first()?->id;
    }

    /** Students belonging to a specific class. */
    private function getClassStudents($classId)
    {
        $class = SchoolClass::find($classId);
        return $class ? $class->students : collect();
    }

    /**
     * Normalise term values so "first term", "1", "First " etc. are accepted.
     */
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
            return ['First', 'Second', 'Third'][(int) $m[1] - 1];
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

    // ==========================================
    // 1. CLASSES TAB
    // ==========================================
    public function classes()
    {
        $classes = $this->getMyClasses()->load('subjects');
        return view('staff.classes.index', compact('classes'));
    }

    // ==========================================
    // 2. ATTENDANCE TAB
    // ==========================================
    public function attendance(Request $request)
    {
        $classes = $this->getMyClasses();
        $selectedClass = $this->resolveSelectedClass($request);
        $date = $request->query('date', date('Y-m-d'));

        $students = [];
        $existingAttendance = [];

        if ($selectedClass) {
            $students = $this->getClassStudents($selectedClass);
            $existingAttendance = Attendance::where('school_class_id', $selectedClass)
                ->where('date', $date)
                ->pluck('status', 'student_id')
                ->toArray();
        }

        return view('staff.attendance.index', compact('classes', 'selectedClass', 'date', 'students', 'existingAttendance'));
    }

    public function storeAttendance(Request $request)
    {
        $request->validate([
            'class_id'     => 'required|exists:school_classes,id',
            'date'         => 'required|date',
            'attendance'   => 'required|array',
            'attendance.*' => 'in:present,absent,late,excused',
        ]);

        $this->authorizeClass($request->class_id);

        $validStudentIds = $this->getClassStudents($request->class_id)->pluck('id')->map(fn ($id) => (int) $id)->all();

        foreach ($request->attendance as $studentId => $status) {
            if (! in_array((int) $studentId, $validStudentIds, true)) {
                continue;
            }

            Attendance::updateOrCreate(
                [
                    'school_class_id' => $request->class_id,
                    'student_id'      => $studentId,
                    'date'            => $request->date,
                ],
                [
                    'status'    => $status,
                    'marked_by' => Auth::id(),
                ]
            );
        }

        return back()->with('status', 'Attendance marked successfully.');
    }

    // ==========================================
    // 3. LESSON PLANS TAB
    // ==========================================
    public function lessonPlans()
    {
        $plans = LessonPlan::where('staff_id', Auth::id())->with('schoolClass')->orderBy('created_at', 'desc')->get();
        $classes = $this->getMyClasses();
        return view('staff.lesson-plans.index', compact('plans', 'classes'));
    }

    public function storeLessonPlan(Request $request)
    {
        $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'subject'         => 'required|string',
            'topic'           => 'required|string',
            'objectives'      => 'nullable|string',
            'content'         => 'nullable|string',
            'week'            => 'nullable|string',
        ]);

        $this->authorizeClass($request->school_class_id);

        LessonPlan::create([
            'staff_id'        => Auth::id(),
            'school_class_id' => $request->school_class_id,
            'subject'         => $request->subject,
            'topic'           => $request->topic,
            'objectives'      => $request->objectives,
            'content'         => $request->content,
            'week'            => $request->week,
            'status'          => 'submitted',
        ]);

        return back()->with('status', 'Lesson plan saved successfully.');
    }

    // ==========================================
    // 4. ASSIGNMENTS TAB
    // ==========================================
    public function assignments()
    {
        $assignments = Assignment::where('staff_id', Auth::id())->with('schoolClass')->orderBy('created_at', 'desc')->get();
        $classes = $this->getMyClasses();
        return view('staff.assignments.index', compact('assignments', 'classes'));
    }

    public function storeAssignment(Request $request)
    {
        $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'due_date'        => 'required|date',
            'total_marks'     => 'required|integer|min:1',
        ]);

        $this->authorizeClass($request->school_class_id);

        Assignment::create([
            'staff_id'        => Auth::id(),
            'school_class_id' => $request->school_class_id,
            'title'           => $request->title,
            'description'     => $request->description,
            'due_date'        => $request->due_date,
            'total_marks'     => $request->total_marks,
        ]);

        return back()->with('status', 'Assignment created successfully.');
    }

    // ==========================================
    // 5. SCORE ENTRY TAB
    // ==========================================
    public function scores(Request $request)
    {
        $classes       = $this->getMyClasses();
        $selectedClass = $this->resolveSelectedClass($request);
        $subject       = $request->query('subject', '');
        $term          = $request->query('term', $this->currentTerm());
        $session       = $request->query('session', $this->currentSession());

        $students          = [];
        $scores            = [];
        $availableSubjects = collect();

        if ($selectedClass) {
            $students = $this->getClassStudents($selectedClass);

            // 1) Subjects linked to this class
            $classModel = $classes->firstWhere('id', $selectedClass)
                ?? SchoolClass::find($selectedClass);

            if ($classModel) {
                $availableSubjects = $classModel->subjects()->orderBy('name')->pluck('name');
            }

            // 2) Subjects already scored in this class
            if ($availableSubjects->isEmpty()) {
                $availableSubjects = Score::where('school_class_id', $selectedClass)
                    ->whereNotNull('subject')
                    ->distinct()
                    ->orderBy('subject')
                    ->pluck('subject');
            }

            // 3) Last resort: every subject in the school
            if ($availableSubjects->isEmpty()) {
                $availableSubjects = Subject::orderBy('name')->pluck('name');
            }

            $availableSubjects = $availableSubjects->filter()->unique()->values();

            if ($subject) {
                $scores = Score::where('school_class_id', $selectedClass)
                    ->where('subject', $subject)
                    ->where('term', $term)
                    ->where('session', $session)
                    ->get()
                    ->keyBy('student_id')
                    ->toArray();
            }
        }

        return view('staff.scores.index', compact(
            'classes', 'selectedClass', 'subject', 'term', 'session',
            'students', 'scores', 'availableSubjects'
        ));
    }

    public function storeScores(Request $request)
    {
        $request->validate([
            'class_id'      => 'required|exists:school_classes,id',
            'subject'       => 'required|string',
            'term'          => 'nullable|string',
            'session'       => 'nullable|string',
            'scores'        => 'required|array',
            'scores.*.ca1'  => 'nullable|numeric|min:0|max:5',
            'scores.*.ca2'  => 'nullable|numeric|min:0|max:5',
            'scores.*.exam' => 'nullable|numeric|min:0|max:60',
        ]);

        $this->authorizeClass($request->class_id);

        $classModel = $this->getMyClasses()->firstWhere('id', (int) $request->class_id);
        $classSubjects = $classModel ? $classModel->subjects()->pluck('name') : collect();
        if (! $classSubjects->contains($request->subject)) {
            return back()->withErrors(['subject' => 'This subject is not assigned to the selected class.']);
        }

        $term = $request->input('term', $this->currentTerm());
        $session = $request->input('session', $this->currentSession());

        $validStudentIds = $this->getClassStudents($request->class_id)->pluck('id')->map(fn ($id) => (int) $id)->all();

        foreach ($request->scores as $studentId => $data) {
            if (! in_array((int) $studentId, $validStudentIds, true)) {
                continue;
            }

            $ca1  = (float) ($data['ca1'] ?? 0);
            $ca2  = (float) ($data['ca2'] ?? 0);
            $exam = (float) ($data['exam'] ?? 0);

            Score::updateOrCreate(
                [
                    'school_class_id' => $request->class_id,
                    'student_id'      => $studentId,
                    'subject'         => $request->subject,
                    'term'            => $term,
                    'session'         => $session,
                ],
                [
                    'staff_id' => Auth::id(),
                    'ca1'      => $ca1,
                    'ca2'      => $ca2,
                    'exam'     => $exam,
                    'total'    => $ca1 + $ca2 + $exam,
                ]
            );
        }

        return back()->with('status', 'Scores saved successfully.');
    }

    // ==========================================
    // 6. RESULTS TAB
    // ==========================================
    public function results(Request $request)
    {
        $classes = $this->getMyClasses();

        // Default to the first assigned class if none is selected
        $selectedClass = $request->query('class_id');
        if (! $selectedClass && $classes->isNotEmpty()) {
            $selectedClass = $classes->first()->id;
        }

        $search = trim($request->query('search', ''));
        $term = $this->normaliseTerm($request->query('term', $this->currentTerm()));
        $session = $request->query('session', $this->currentSession());

        $sheets = collect();
        $paginator = null;
        $columns = ResultColumn::ordered()->get();

        if ($selectedClass) {
            // Fetch from ResultSheet, ONLY unique students to prevent duplicates
            $query = ResultSheet::with(['student', 'entries'])
                ->where('school_class_id', $selectedClass)
                ->where('term', $term)
                ->where('session', $session)
                ->when($search !== '', function ($q) use ($search) {
                    $q->whereHas('student', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
                })
                ->orderBy('id');

            $paginator = $query->paginate(15)->appends($request->only(['class_id', 'search', 'term', 'session']));
            $sheets = $paginator->getCollection();
        }

        return view('staff.results.index', compact(
            'classes',
            'selectedClass',
            'sheets',
            'paginator',
            'search',
            'term',
            'session',
            'columns'
        ));
    }

    // ==========================================
    // 7. REPORTS TAB
    // ==========================================
    public function reports(Request $request)
    {
        $classes = $this->getMyClasses();
        $selectedClass = $this->resolveSelectedClass($request);
        $term = $request->query('term', $this->currentTerm());
        $session = $request->query('session', $this->currentSession());

        $summary = collect();
        $subjectStats = collect();
        $classAverage = null;

        if ($selectedClass) {
            $scores = Score::with('student')
                ->where('school_class_id', $selectedClass)
                ->where('term', $term)
                ->where('session', $session)
                ->get();

            $rank = 0;
            $prevAverage = null;

            $summary = $scores
                ->groupBy('student_id')
                ->map(fn ($rows) => [
                    'student'  => $rows->first()->student,
                    'subjects' => $rows->count(),
                    'total'    => $rows->sum('total'),
                    'average'  => round($rows->avg('total'), 1),
                ])
                ->sortByDesc('average')
                ->values()
                ->map(function ($row, $i) use (&$rank, &$prevAverage) {
                    if ($prevAverage === null || $row['average'] !== $prevAverage) {
                        $rank = $i + 1;
                        $prevAverage = $row['average'];
                    }
                    $row['position'] = $rank;
                    return $row;
                });

            $subjectStats = $scores
                ->groupBy('subject')
                ->map(fn ($rows, $subject) => [
                    'subject'  => $subject,
                    'students' => $rows->count(),
                    'average'  => round($rows->avg('total'), 1),
                    'highest'  => $rows->max('total'),
                    'lowest'   => $rows->min('total'),
                ])
                ->sortBy('subject')
                ->values();

            $classAverage = $scores->isNotEmpty() ? round($scores->avg('total'), 1) : null;
        }

        return view('staff.reports.index', compact(
            'classes',
            'selectedClass',
            'term',
            'session',
            'summary',
            'subjectStats',
            'classAverage'
        ));
    }

    // ==========================================
    // 8. ANNOUNCEMENTS TAB
    // ==========================================
    public function announcements()
    {
        $announcements = Announcement::orderBy('created_at', 'desc')->paginate(15);
        return view('staff.announcements.index', compact('announcements'));
    }

    // ==========================================
    // PROFILE
    // ==========================================
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'                    => 'required|string|max:255',
            'phone'                   => 'nullable|string|max:20',
            'gender'                  => 'nullable|in:male,female,other',
            'qualification'           => 'nullable|string|max:255',
            'bio'                     => 'nullable|string|max:1000',
            'address'                 => 'nullable|string|max:255',
            'emergency_contact_name'  => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'profile_photo'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_1'                 => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_2'                 => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_3'                 => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->update([
            'name'  => $request->name,
            'phone' => $request->phone,
        ]);

        if (! $user->staff) {
            $user->staff()->create([
                'first_name' => explode(' ', $user->name)[0] ?? 'Staff',
                'last_name'  => explode(' ', $user->name)[1] ?? '',
            ]);
            $user->refresh();
        }

        $staff = $user->staff;

        $imageFields = ['profile_photo', 'image_1', 'image_2', 'image_3'];
        $imageData = [];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                if ($staff->$field && Storage::disk('public')->exists($staff->$field)) {
                    Storage::disk('public')->delete($staff->$field);
                }
                $imageData[$field] = $request->file($field)->store('staff-images', 'public');
            }
        }

        $staff->update(array_merge([
            'gender'                  => $request->gender,
            'qualification'           => $request->qualification,
            'bio'                     => $request->bio,
            'address'                 => $request->address,
            'emergency_contact_name'  => $request->emergency_contact_name,
            'emergency_contact_phone' => $request->emergency_contact_phone,
        ], $imageData));

        return back()->with('status', 'Profile updated successfully.');
    }

    // ==========================================
    // EXCEL TEMPLATE / IMPORT
    // ==========================================

    /**
     * Download the result import template.
     * Uses the same ResultTemplateExport as the admin portal:
     * ADM NO | FULL NAME | CAT 1 | CAT 2 | EXAM (60)
     */
    public function downloadTemplate(Request $request)
    {
        $request->validate([
            'class_id'   => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'term'       => 'required|string',
            'session'    => 'required|string',
        ]);

        $this->authorizeClass($request->class_id);

        $class   = SchoolClass::findOrFail($request->class_id);
        $subject = Subject::find($request->input('subject_id'));
        $term    = $this->normaliseTerm($request->input('term'));
        $session = (string) $request->input('session');

        return Excel::download(
            new ResultTemplateExport($class->id, $term, $session),
            ResultTemplateExport::fileName($class, $term, $session, $subject?->name)
        );
    }

    /**
     * Import result spreadsheet.
     */
    public function importResults(Request $request)
    {
        // Normalise term BEFORE validating.
        $request->merge([
            'term' => $this->normaliseTerm($request->input('term')),
        ]);

        $data = $request->validate([
            'class_id'   => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'term'       => 'required|string|in:First,Second,Third',
            'session'    => 'required|string|regex:/^\d{4}\/\d{4}$/',
            'file'       => 'required|mimes:xlsx,xls,csv|max:5120',
        ], [
            'term.in'       => 'Term must be one of: First, Second, Third.',
            'session.regex' => 'Session must look like 2024/2025.',
        ]);

        $this->authorizeClass($data['class_id']);

        $import = new StaffResultsImport(
            (int) $data['class_id'],
            (int) $data['subject_id'],
            $data['term'],
            $data['session'],
            Auth::id()
        );

        try {
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors(['file' => 'Import failed: ' . $e->getMessage()]);
        }

        $s = $import->summary();

        $msg = sprintf(
            'Imported %d entr%s. %d skipped, %d overwritten.',
            $s['entries'],
            $s['entries'] === 1 ? 'y' : 'ies',
            $s['skipped'],
            $s['overwritten'] ?? 0
        );

        return back()
            ->with('status', $msg)
            ->with('import_errors', $s['errors']);
    }

    // ==========================================
    // SINGLE SCORE EDIT / DELETE
    // ==========================================
    public function editScore($scoreId)
    {
        $score = Score::findOrFail($scoreId);
        $this->authorizeClass($score->school_class_id);

        return view('staff.results.edit', compact('score'));
    }

    public function updateScore(Request $request, $scoreId)
    {
        $score = Score::findOrFail($scoreId);
        $this->authorizeClass($score->school_class_id);

        $data = $request->validate([
            'ca1'  => 'required|numeric|min:0|max:5',
            'ca2'  => 'required|numeric|min:0|max:5',
            'exam' => 'required|numeric|min:0|max:60',
        ]);

        $data['total'] = $data['ca1'] + $data['ca2'] + $data['exam'];

        $score->update($data);

        return redirect()
            ->route('staff.results', [
                'class_id' => $score->school_class_id,
                'term'     => $score->term,
                'session'  => $score->session,
            ])
            ->with('status', 'Score updated successfully.');
    }

    public function destroyScore($scoreId)
    {
        $score = Score::findOrFail($scoreId);
        $this->authorizeClass($score->school_class_id);

        $classId = $score->school_class_id;
        $term = $score->term;
        $session = $score->session;

        $score->delete();

        return redirect()
            ->route('staff.results', ['class_id' => $classId, 'term' => $term, 'session' => $session])
            ->with('status', 'Score deleted.');
    }

    public function destroyStudentScores($studentId, Request $request)
    {
        $classId = $request->query('class_id');

        if (! $classId) {
            return back()->withErrors(['class_id' => 'Missing class.']);
        }

        $this->authorizeClass($classId);

        $term = $request->query('term', $this->currentTerm());
        $session = $request->query('session', $this->currentSession());

        $deleted = Score::where('student_id', $studentId)
            ->where('school_class_id', $classId)
            ->where('term', $term)
            ->where('session', $session)
            ->delete();

        return redirect()
            ->route('staff.results', ['class_id' => $classId, 'term' => $term, 'session' => $session])
            ->with('status', "Deleted {$deleted} score entries for this student ({$term}, {$session}).");
    }

    // ==========================================
    // MY SUBJECTS
    // ==========================================
    public function mySubjects()
    {
        $rows = DB::table('staff_classes')
            ->join('school_classes', 'school_classes.id', '=', 'staff_classes.school_class_id')
            ->where('staff_classes.user_id', Auth::id())
            ->select(
                'school_classes.id as class_id',
                'school_classes.name as class_name',
                'school_classes.level',
                'staff_classes.subject'
            )
            ->orderBy('school_classes.name')
            ->orderBy('staff_classes.subject')
            ->get();

        $studentCounts = SchoolClass::withCount('students')
            ->whereIn('id', $rows->pluck('class_id')->unique())
            ->pluck('students_count', 'id');

        $assignments = $rows->groupBy('class_id')->map(function ($group, $classId) use ($studentCounts) {
            return [
                'id'       => $classId,
                'name'     => $group->first()->class_name,
                'level'    => $group->first()->level,
                'students' => (int) ($studentCounts[$classId] ?? 0),
                'subjects' => $group->pluck('subject')->unique()->values(),
            ];
        })->values();

        $stats = [
            'classes'  => $assignments->count(),
            'subjects' => $rows->pluck('subject')->unique()->count(),
            'students' => $assignments->sum('students'),
        ];

        return view('staff.subjects.index', compact('assignments', 'stats'));
    }

    // ==========================================
    // RESULTS UPLOADS (staff-facing import page)
    // ==========================================
    public function uploads(Request $request)
    {
        $classes = $this->getMyClasses();

        $selectedClass = $request->query('class_id');
        if ($selectedClass) {
            $this->authorizeClass($selectedClass);
            $selectedClass = (int) $selectedClass;
        } else {
            $selectedClass = $classes->first()?->id;
        }

        $term    = $request->query('term', $this->currentTerm());
        $session = $request->query('session', $this->currentSession());

        $subjects = collect();
        if ($selectedClass) {
            $classModel = $classes->firstWhere('id', $selectedClass);
            if ($classModel) {
                $subjects = $classModel->subjects()->orderBy('name')->get();
            }
        }
        if ($subjects->isEmpty()) {
            $subjects = Subject::orderBy('name')->get();
        }

        $recent = collect();
        if ($selectedClass) {
            $recent = Score::where('school_class_id', $selectedClass)
                ->where('term', $term)
                ->where('session', $session)
                ->select('subject', DB::raw('COUNT(*) as entries'), DB::raw('MAX(updated_at) as last_update'))
                ->groupBy('subject')
                ->orderBy('subject')
                ->get();
        }

        return view('staff.results.uploads', [
            'classes'       => $classes,
            'subjects'      => $subjects,
            'terms'         => ['First', 'Second', 'Third'],
            'selectedClass' => $selectedClass,
            'term'          => $term,
            'session'       => $session,
            'recent'        => $recent,
            'action'        => route('staff.results.import'),
            'templateUrl'   => route('staff.results.template'),
        ]);
    }

    /** Alias for named route `staff.results.uploads.template`. */
    public function uploadTemplate(Request $request)
    {
        return $this->downloadTemplate($request);
    }

    // ==========================================
    // UPLOADED RESULTS — view / edit / delete
    // ==========================================

    /** Tab: list results the staff has imported for a class/term/session. */
    public function uploadedResults(Request $request)
    {
        $classes       = $this->getMyClasses();
        $selectedClass = $this->resolveSelectedClass($request);

        $term    = $this->normaliseTerm($request->query('term', $this->currentTerm()));
        $session = $request->query('session', $this->currentSession());
        $search  = trim($request->query('search', ''));

        $subjects  = collect();
        $sheets    = collect();
        $paginator = null;

        if ($selectedClass) {
            $classModel = $classes->firstWhere('id', $selectedClass);
            if ($classModel) {
                $subjects = $classModel->subjects()->orderBy('name')->pluck('name');
            }

            // Get unique student IDs to prevent duplicates
            $uniqueStudentIds = ResultSheet::where('school_class_id', $selectedClass)
                ->where('term', $term)
                ->where('session', $session)
                ->distinct()
                ->pluck('student_id');

            // Paginate the actual ResultSheets, one per student
            $paginator = ResultSheet::with(['student', 'entries'])
                ->whereIn('student_id', $uniqueStudentIds)
                ->where('school_class_id', $selectedClass)
                ->where('term', $term)
                ->where('session', $session)
                ->when($search !== '', function ($q) use ($search) {
                    $q->whereHas('student', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
                })
                ->orderBy('id')
                ->paginate(15)
                ->appends($request->only(['class_id', 'term', 'session', 'search']));

            $sheets = $paginator->getCollection();
        }

        return view('staff.results.uploads_view', [
            'classes'       => $classes,
            'subjects'      => $subjects,
            'selectedClass' => $selectedClass,
            'term'          => $term,
            'session'       => $session,
            'search'        => $search,
            'sheets'        => $sheets,
            'paginator'     => $paginator,
        ]);
    }

    /** Show a student's full result sheet for editing. */
    public function editStudentResult(Request $request, $studentId)
    {
        $classId = $request->query('class_id');
        $term    = $this->normaliseTerm($request->query('term', $this->currentTerm()));
        $session = $request->query('session', $this->currentSession());

        $this->authorizeClass($classId);

        // Find the exact sheet
        $sheet = ResultSheet::with(['student', 'entries'])
            ->where('student_id', $studentId)
            ->where('school_class_id', $classId)
            ->where('term', $term)
            ->where('session', $session)
            ->firstOrFail();

        return view('staff.results.upload_entry_edit', [
            'sheet'   => $sheet,
            'columns' => ResultColumn::ordered()->get(),
            'entries' => $sheet->entries->keyBy('subject'), // Group by subject for easy lookup
        ]);
    }

    /** Save all subject scores for a student at once. */
    public function updateStudentResult(Request $request, $studentId)
    {
        $classId = $request->input('class_id');
        $term    = $request->input('term');
        $session = $request->input('session');

        $this->authorizeClass($classId);

        $sheet = ResultSheet::where('student_id', $studentId)
            ->where('school_class_id', $classId)
            ->where('term', $term)
            ->where('session', $session)
            ->firstOrFail();

        $columns = ResultColumn::ordered()->get();
        $scoresInput = $request->input('scores', []);

        foreach ($scoresInput as $subject => $subjectScores) {
            $total = 0;
            $cleanScores = [];
            foreach ($columns as $col) {
                $val = $subjectScores[$col->key] ?? null;
                $cleanScores[$col->key] = ($val === null || $val === '') ? null : (float) $val;
                if ($cleanScores[$col->key] !== null) {
                    $total += $cleanScores[$col->key];
                }
            }

            // Update or create the entry for this subject
            ResultEntry::updateOrCreate(
                [
                    'result_sheet_id' => $sheet->id,
                    'subject'         => $subject,
                ],
                [
                    'scores' => $cleanScores,
                    'total'  => $total,
                ]
            );
        }

        return redirect()
            ->route('staff.results.uploads.view', [
                'class_id' => $classId,
                'term'     => $term,
                'session'  => $session,
            ])
            ->with('status', 'All subjects updated successfully for this student.');
    }

    /** Delete a single uploaded entry. */
    public function destroyResultEntry(ResultEntry $entry)
    {
        $entry->load('sheet');
        $this->authorizeClass($entry->sheet->school_class_id);

        $classId = $entry->sheet->school_class_id;
        $term    = $entry->sheet->term;
        $session = $entry->sheet->session;

        $entry->delete();

        return redirect()
            ->route('staff.results.uploads.view', [
                'class_id' => $classId,
                'term'     => $term,
                'session'  => $session,
            ])
            ->with('status', 'Result entry deleted.');
    }
}