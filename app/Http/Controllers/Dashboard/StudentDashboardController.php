<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Timetable;
use App\Models\VideoResource;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudentDashboardController extends Controller
{
    private const TZ    = 'Africa/Lagos';
    private const TERMS = ['First Term', 'Second Term', 'Third Term'];

    public function index()
    {
        $user = Auth::user();

        /*
         * Which id does `scores.student_id` / `attendances.student_id` hold?
         * Attendance::student() points to User, so the user's id is used.
         * If scores.student_id points to the `students` table instead, use:
         *   $user->student->id ?? $user->id
         */
        $studentKey = $user->id;

        // ── Class, subjects and teachers (class_student / class_subject / staff_classes) ──
        $class     = $this->safe(fn () => $this->classInfo($user), $this->emptyClass());
        $classId   = $class['id'];
        $className = $class['name'];

        // ── Current session / term ──
        $session = class_exists(\App\Models\Setting::class) ? \App\Models\Setting::get('current_session', '2026/2027') : '2026/2027';
        $term    = class_exists(\App\Models\Setting::class) ? \App\Models\Setting::get('current_term', 'First Term') : 'First Term';

        $academic    = $this->safe(fn () => $this->academic($studentKey, $session, $term), $this->emptyAcademic($session, $term));
        $attendance  = $this->safe(fn () => $this->attendance($studentKey), $this->emptyAttendance());
        $assignments = $this->safe(fn () => $this->assignments($classId), ['rows' => [], 'count' => 0, 'soon' => 0]);
        $lessons     = $this->safe(fn () => $this->lessons($classId, $academic['session'], $academic['term']), ['today' => [], 'next' => null]);
        $resources   = $this->safe(fn () => $this->resources($class), ['rows' => [], 'count' => 0]);

        $stats = [
            'avg_score'        => $academic['avg'] ?? 0,
            'attendance_pct'   => $attendance['rate'] ?? 0,
            'assignments_due'  => $assignments['count'],
            'subjects'         => count($class['subjects']),
            'resources'        => $resources['count'],
            'fees_outstanding' => $this->safe(fn () => $this->fees($studentKey), null),
            'trends' => [
                'avg'         => $academic['trend'],
                'attendance'  => $attendance['chip'],
                'assignments' => $assignments['count'] === 0
                    ? ['text' => 'All caught up', 'dir' => 'up']
                    : ['text' => $assignments['soon'] . ' due soon', 'dir' => $assignments['soon'] > 0 ? 'warn' : ''],
                'subjects'    => $class['level'] ? ['text' => $class['level'], 'dir' => ''] : null,
                'resources'   => $resources['count'] > 0 ? ['text' => 'Available', 'dir' => 'up'] : null,
            ],
        ];

        return view('student.dashboard', [
            'className'       => $className,
            'classInfo'       => $class,
            'profile'         => $this->safe(fn () => $this->profile($user), null),
            'session'         => $academic['session'],
            'term'            => $academic['term'],
            'stats'           => $stats,
            'assignments'     => $assignments['rows'],
            'subjectAverages' => $academic['subjects'],
            'todayLessons'    => $lessons['today'],
            'nextLesson'      => $lessons['next'],
            'resources'       => $resources['rows'],
            'upcoming'        => $this->safe(fn () => $this->upcoming($classId), []),
            'charts'          => [
                'subjects'   => $academic['chart_subjects'],
                'trend'      => $academic['chart_trend'],
                'grades'     => $academic['chart_grades'],
                'attendance' => $attendance['chart'],
            ],
        ]);
    }

    /* ============================================================
       PROFILE: photo and key details from the students table
       (medical notes and home address are deliberately left out)
       ============================================================ */
    private function profile($user): ?array
    {
        $student = Student::where('user_id', $user->id)->first();
        if (! $student) {
            return null;
        }

        $nice = fn ($v) => $v ? ucwords(str_replace('_', ' ', (string) $v)) : null;

        return [
            'name'             => $student->full_name ?: (string) $user->name,
            'initials'         => $student->initials,
            'photo'            => $student->photo_url,
            'admission_number' => $student->admission_number,
            // Empty values are removed so the view only shows what is on record
            'details'          => array_filter([
                'Gender'          => $nice($student->gender),
                'Date of birth'   => $student->date_of_birth?->format('j F Y'),
                'Class level'     => $student->class_level,
                'Stream'          => $nice($student->stream),
                'House'           => $nice($student->house),
                'Boarding status' => $nice($student->boarding_status),
                'Date enrolled'   => $student->enrolled_at?->format('j F Y'),
                'Blood group'     => $student->blood_group,
                'Genotype'        => $student->genotype,
                'Guardian'        => $student->guardian_name,
                'Guardian phone'  => $student->guardian_phone,
            ], fn ($v) => filled($v)),
        ];
    }

    /* ============================================================
       CLASS: class_student pivot → class, subjects, teachers
       ============================================================ */
    private function classInfo($user): array
    {
        $classId = null;

        if (Schema::hasTable('class_student')) {
            $q = DB::table('class_student')->where('user_id', $user->id);
            if (Schema::hasColumn('class_student', 'created_at')) {
                $q->orderByDesc('created_at');
            }
            $classId = optional($q->first())->school_class_id;
        }

        // Fallback: a direct column on the student record
        if (! $classId) {
            $classId = $user->student->school_class_id ?? $user->student->class_id ?? null;
        }

        $class = $classId ? SchoolClass::with('subjects')->find($classId) : null;
        if (! $class) {
            return $this->emptyClass();
        }

        // Teachers: staff_classes (user_id + subject)
        $teachers = Schema::hasTable('staff_classes')
            ? DB::table('staff_classes')
                ->join('users', 'users.id', '=', 'staff_classes.user_id')
                ->where('staff_classes.school_class_id', $class->id)
                ->get(['users.name as teacher', 'staff_classes.subject'])
            : collect();

        $teacherBySubject = $teachers->filter(fn ($r) => $r->subject)
            ->groupBy(fn ($r) => strtolower(trim($r->subject)))
            ->map(fn ($g) => $g->pluck('teacher')->unique()->implode(', '));

        // Subjects from class_subject, plus any a teacher is assigned to that aren't listed there
        $subjects = $class->subjects->map(fn ($s) => [
            'name'    => (string) $s->name,
            'teacher' => $teacherBySubject[strtolower(trim($s->name))] ?? null,
        ]);

        $known = $subjects->pluck('name')->map(fn ($n) => strtolower(trim($n)));
        foreach ($teacherBySubject as $key => $teacher) {
            if (! $known->contains($key)) {
                $subjects->push(['name' => ucwords($key), 'teacher' => $teacher]);
            }
        }

        // Classmates: everyone else in class_student for this class (names only)
        $classmates = $class->students()
            ->where('users.id', '!=', $user->id)
            ->orderBy('users.name')
            ->get(['users.id', 'users.name'])
            ->unique('id')
            ->map(fn ($u) => ['name' => (string) $u->name])
            ->values();

        return [
            'id'         => $class->id,
            'name'       => (string) $class->name,
            'level'      => $class->level,
            'classmates' => $classmates->count(),
            'classmate_list' => $classmates->all(),
            'subjects'   => $subjects->sortBy('name')->values()->all(),
        ];
    }

    private function emptyClass(): array
    {
        return ['id' => null, 'name' => 'No Class Assigned', 'level' => null, 'classmates' => 0, 'classmate_list' => [], 'subjects' => []];
    }

    /* ============================================================
       LESSONS: today's timetable for the class + next lesson
       ============================================================ */
    private function lessons($classId, string $session, string $term): array
    {
        $out = ['today' => [], 'next' => null];
        if (! $classId || ! Schema::hasTable('timetables')) {
            return $out;
        }

        $rows = Timetable::with(['subject', 'staff.user'])->where('school_class_id', $classId)->get();

        // Prefer the current session/term, fall back to whatever exists
        $scoped = $rows->filter(fn ($r) => $r->session === $session && $r->term === $term);
        $rows   = $scoped->isNotEmpty() ? $scoped : $rows;

        $now    = now(self::TZ);
        $dayKey = strtolower(substr($now->format('l'), 0, 3));

        $today = $rows->filter(fn ($r) => strtolower(substr((string) $r->day, 0, 3)) === $dayKey)
            ->sortBy('start_time')->values();

        $fmt = fn ($t) => $t ? Carbon::parse($t, self::TZ)->format('g:i A') : '';

        $out['today'] = $today->map(function ($r) use ($now, $fmt) {
            $start = $r->start_time ? Carbon::parse($r->start_time, self::TZ) : null;
            $end   = $r->end_time ? Carbon::parse($r->end_time, self::TZ) : null;
            $state = 'later';
            if ($start && $end && $now->between($start, $end)) { $state = 'now'; }
            elseif ($end && $now->gt($end))                     { $state = 'done'; }

            return [
                'subject' => (string) optional($r->subject)->name ?: 'Lesson',
                'teacher' => optional(optional($r->staff)->user)->name,
                'time'    => trim($fmt($r->start_time) . ' – ' . $fmt($r->end_time), ' –'),
                'room'    => $r->room,
                'state'   => $state,
            ];
        })->all();

        $out['next'] = collect($out['today'])->first(fn ($l) => in_array($l['state'], ['now', 'later'], true));

        return $out;
    }

    /* ============================================================
       RESOURCES: approved video resources (matched to the class level when possible)
       ============================================================ */
    private function resources(array $class): array
    {
        if (! class_exists(VideoResource::class) || ! Schema::hasTable((new VideoResource)->getTable())) {
            return ['rows' => [], 'count' => 0];
        }

        $base = VideoResource::approved();

        if ($class['level']) {
            $matched = (clone $base)->where(function ($q) use ($class) {
                $q->where('level', $class['level'])->orWhere('level', 'Both')->orWhereNull('level');
            });
            // If the level labels don't line up, show everything approved instead of nothing
            if ((clone $matched)->exists()) {
                $base = $matched;
            }
        }

        $count = (clone $base)->count();
        $rows  = (clone $base)->latest('published_at')->take(5)->get()->map(fn ($v) => [
            'title'    => (string) $v->title,
            'subject'  => (string) ($v->subject ?: $v->category ?: 'Video'),
            'duration' => $v->duration,
        ])->all();

        return ['rows' => $rows, 'count' => $count];
    }

    /* ============================================================
       ACADEMICS: scores for the current term (falls back to latest term with data)
       ============================================================ */
    private function academic($studentKey, string $session, string $term): array
    {
        $t = (new Score)->getTable();
        $subjectCol = $this->firstColumn($t, ['subject', 'subject_id']);
        $termCol    = $this->firstColumn($t, ['term']);
        $sessionCol = $this->firstColumn($t, ['session']);

        if (! $this->firstColumn($t, ['student_id']) || ! $this->firstColumn($t, ['total'])) {
            return $this->emptyAcademic($session, $term);
        }

        $all = Score::where('student_id', $studentKey)->whereNotNull('total')->get();
        if ($all->isEmpty()) {
            return $this->emptyAcademic($session, $term);
        }

        // Pick the working term: current if it has scores, otherwise the most recent one
        $current = $all->filter(fn ($s) => (! $termCol || $s->{$termCol} === $term) && (! $sessionCol || $s->{$sessionCol} === $session));
        if ($current->isEmpty() && $termCol && $sessionCol) {
            $latest  = $all->sortBy(fn ($s) => $this->termRank($s->{$sessionCol}, $s->{$termCol}))->last();
            $session = $latest->{$sessionCol};
            $term    = $latest->{$termCol};
            $current = $all->filter(fn ($s) => $s->{$termCol} === $term && $s->{$sessionCol} === $session);
        }

        $names = ($subjectCol === 'subject_id') ? Subject::pluck('name', 'id') : collect();
        $subjectOf = function ($s) use ($subjectCol, $names) {
            if (! $subjectCol) { return 'Subject'; }
            $v = $s->{$subjectCol};
            return $subjectCol === 'subject_id' ? (string) ($names[$v] ?? 'Subject') : (string) $v;
        };

        // Subject averages for the working term
        $subjects = $current->groupBy($subjectOf)->map(fn ($g) => (int) round($g->avg('total')))->sortDesc();
        $avg      = $current->isNotEmpty() ? round($current->avg('total'), 1) : 0;

        // Previous term average → trend chip
        $trend = null;
        if ($termCol && $sessionCol) {
            [$pSession, $pTerm] = $this->previousTerm($session, $term);
            $prev = $all->filter(fn ($s) => $s->{$termCol} === $pTerm && $s->{$sessionCol} === $pSession);
            if ($prev->isNotEmpty()) {
                $delta = round($avg - $prev->avg('total'), 1);
                $trend = ['text' => ($delta >= 0 ? '+' : '−') . abs($delta) . ' vs last term', 'dir' => $delta >= 0 ? 'up' : 'down'];
            }
        }
        $trend = $trend ?? ['text' => $term, 'dir' => ''];

        // Chart: average per subject
        $strong = $subjects->keys()->first();
        $weak   = $subjects->keys()->last();
        $subjInsight = $subjects->count() > 1
            ? "Strongest: {$strong} ({$subjects[$strong]}%). Needs attention: {$weak} ({$subjects[$weak]}%)."
            : ($subjects->count() === 1 ? "Only {$strong} has been recorded so far." : 'No subject scores yet.');

        // Chart: average per term (last 6 terms)
        $chartTrend = ['has' => false, 'labels' => [], 'data' => [], 'insight' => 'Results from more terms will show your progress here.'];
        if ($termCol && $sessionCol) {
            $byTerm = $all->groupBy(fn ($s) => $s->{$sessionCol} . '|' . $s->{$termCol})
                ->map(fn ($g, $k) => ['key' => $k, 'rank' => $this->termRank(...explode('|', $k)), 'avg' => round($g->avg('total'), 1)])
                ->sortBy('rank')->values()->slice(-6)->values();

            if ($byTerm->count() >= 2) {
                $labels = $byTerm->map(function ($r) {
                    [$sess, $tm] = explode('|', $r['key']);
                    $n = array_search($tm, self::TERMS, true);
                    return 'T' . (($n === false ? 0 : $n) + 1) . ' · ' . substr($sess, 2, 2) . '/' . substr($sess, -2);
                })->all();
                $data  = $byTerm->pluck('avg')->all();
                $first = $data[0];
                $last  = end($data);
                $diff  = round($last - $first, 1);
                $chartTrend = [
                    'has' => true, 'labels' => $labels, 'data' => $data,
                    'insight' => $diff >= 0
                        ? "Your average is up {$diff} points since {$labels[0]}."
                        : 'Your average is down ' . abs($diff) . " points since {$labels[0]} — worth a closer look.",
                ];
            }
        }

        // Chart: grade distribution of this term's scores
        $bands = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0, 'F' => 0];
        foreach ($current as $s) {
            $v = (float) $s->total;
            $g = $v >= 70 ? 'A' : ($v >= 60 ? 'B' : ($v >= 50 ? 'C' : ($v >= 45 ? 'D' : ($v >= 40 ? 'E' : 'F'))));
            $bands[$g]++;
        }
        $totalScores = array_sum($bands);
        $goodCount   = $bands['A'] + $bands['B'];
        $failCount   = $bands['F'];
        $gradeInsight = $totalScores
            ? "{$goodCount} of {$totalScores} subjects at grade B or better" . ($failCount ? " · {$failCount} below the pass mark." : ' · no failed subjects.')
            : 'No grades yet.';

        return [
            'session'  => $session,
            'term'     => $term,
            'avg'      => $avg,
            'trend'    => $trend,
            'subjects' => $subjects->take(6)->all(),
            'chart_subjects' => [
                'has' => $subjects->isNotEmpty(), 'labels' => $subjects->keys()->all(),
                'data' => $subjects->values()->all(), 'insight' => $subjInsight,
            ],
            'chart_trend'  => $chartTrend,
            'chart_grades' => [
                'has' => $totalScores > 0, 'labels' => array_keys($bands),
                'data' => array_values($bands), 'insight' => $gradeInsight,
            ],
        ];
    }

    private function emptyAcademic(string $session, string $term): array
    {
        return [
            'session' => $session, 'term' => $term, 'avg' => 0,
            'trend' => ['text' => $term, 'dir' => ''], 'subjects' => [],
            'chart_subjects' => ['has' => false, 'labels' => [], 'data' => [], 'insight' => 'No subject scores recorded yet.'],
            'chart_trend'    => ['has' => false, 'labels' => [], 'data' => [], 'insight' => 'Results from more terms will show your progress here.'],
            'chart_grades'   => ['has' => false, 'labels' => [], 'data' => [], 'insight' => 'No grades yet.'],
        ];
    }

    /* ============================================================
       ATTENDANCE: overall rate + weekly trend
       ============================================================ */
    private function attendance($studentKey): array
    {
        $empty = $this->emptyAttendance();
        $t = (new Attendance)->getTable();
        $dateCol = $this->firstColumn($t, ['date', 'attendance_date', 'created_at']);
        if (! $dateCol || ! $this->firstColumn($t, ['student_id']) || ! $this->firstColumn($t, ['status'])) {
            return $empty;
        }

        $rows = Attendance::where('student_id', $studentKey)->get([$dateCol, 'status']);
        if ($rows->isEmpty()) {
            return $empty;
        }

        $isGood = fn ($r) => in_array(strtolower((string) $r->status), ['present', 'p', 'late', 'l'], true);
        $total  = $rows->count();
        $good   = $rows->filter($isGood)->count();
        $rate   = (int) round(100 * $good / $total);

        $weeks = $rows->groupBy(fn ($r) => Carbon::parse($r->{$dateCol})->startOfWeek()->toDateString())
            ->sortKeys()->slice(-8);

        $labels = $data = [];
        foreach ($weeks as $start => $group) {
            $labels[] = Carbon::parse($start)->format('j M');
            $data[]   = (int) round(100 * $group->filter($isGood)->count() / max(1, $group->count()));
        }

        $absent  = $total - $good;
        $insight = "Present or late on {$good} of {$total} school days ({$rate}%)"
                 . ($absent ? " · {$absent} " . ($absent === 1 ? 'absence' : 'absences') . '.' : ' · no absences.');

        return [
            'rate' => $rate,
            'chip' => $rate >= 90 ? ['text' => 'On track', 'dir' => 'up']
                    : ($rate >= 75 ? ['text' => 'Needs attention', 'dir' => 'warn'] : ['text' => 'Low attendance', 'dir' => 'down']),
            'chart' => ['has' => count($data) > 0, 'labels' => $labels, 'data' => $data, 'insight' => $insight],
        ];
    }

    private function emptyAttendance(): array
    {
        return [
            'rate' => 0,
            'chip' => ['text' => 'No records yet', 'dir' => ''],
            'chart' => ['has' => false, 'labels' => [], 'data' => [], 'insight' => 'No attendance has been recorded for you yet.'],
        ];
    }

    /* ============================================================
       ASSIGNMENTS due from today (for the student's class)
       ============================================================ */
    private function assignments($classId): array
    {
        $out = ['rows' => [], 'count' => 0, 'soon' => 0];
        if (! $classId) {
            return $out;
        }

        $t = (new Assignment)->getTable();
        $classCol = $this->firstColumn($t, ['school_class_id', 'class_id']);
        $dueCol   = $this->firstColumn($t, ['due_date', 'due_at', 'deadline']);
        if (! $classCol || ! $dueCol) {
            return $out;
        }

        $today = now(self::TZ)->startOfDay();
        $base  = Assignment::where($classCol, $classId)->where($dueCol, '>=', $today);

        $out['count'] = (clone $base)->count();
        $subjectNames = Schema::hasColumn($t, 'subject_id') ? Subject::pluck('name', 'id') : collect();

        $out['rows'] = (clone $base)->orderBy($dueCol)->take(4)->get()->map(function ($a) use ($dueCol, $today, $subjectNames) {
            $due  = Carbon::parse($a->{$dueCol})->startOfDay();
            $days = (int) $today->diffInDays($due, false);
            $sub  = $a->subject ?? null;
            if (is_object($sub)) { $sub = $sub->name ?? null; }
            if (! $sub && isset($a->subject_id)) { $sub = $subjectNames[$a->subject_id] ?? null; }

            return [
                'title'   => (string) ($a->title ?? 'Assignment'),
                'subject' => (string) ($sub ?: 'Assignment'),
                'due'     => $days <= 0 ? 'Due today' : ($days === 1 ? 'Due tomorrow' : 'Due ' . $due->format('D j M')),
                'urgent'  => $days <= 1,
            ];
        })->all();

        $out['soon'] = (clone $base)->where($dueCol, '<=', $today->copy()->addDays(2)->endOfDay())->count();

        return $out;
    }

    /* ============================================================
       FEES: only shown if an invoice-style table exists
       ============================================================ */
    private function fees($studentKey): ?string
    {
        foreach (['App\\Models\\FeeInvoice', 'App\\Models\\Invoice', 'App\\Models\\Fee'] as $model) {
            if (! class_exists($model)) { continue; }
            $t = (new $model)->getTable();
            if (! Schema::hasColumn($t, 'student_id')) { continue; }

            $balanceCol = $this->firstColumn($t, ['balance', 'outstanding']);
            if ($balanceCol) {
                return '₦' . number_format((float) $model::where('student_id', $studentKey)->sum($balanceCol));
            }
            if (Schema::hasColumn($t, 'amount') && Schema::hasColumn($t, 'amount_paid')) {
                $row = $model::where('student_id', $studentKey)->selectRaw('SUM(amount) a, SUM(amount_paid) p')->first();
                return '₦' . number_format(max(0, (float) $row->a - (float) $row->p));
            }
        }
        return null; // shown as "—" in the view
    }

    /* ============================================================
       UPCOMING: assignment deadlines + exams for this class
       ============================================================ */
    private function upcoming($classId): array
    {
        $items = collect();
        $now   = now(self::TZ);

        if ($classId && class_exists(Assignment::class)) {
            $t = (new Assignment)->getTable();
            $classCol = $this->firstColumn($t, ['school_class_id', 'class_id']);
            $dueCol   = $this->firstColumn($t, ['due_date', 'due_at', 'deadline']);
            if ($classCol && $dueCol) {
                Assignment::where($classCol, $classId)->where($dueCol, '>=', $now->copy()->startOfDay())
                    ->orderBy($dueCol)->take(5)->get()
                    ->each(fn ($a) => $items->push([
                        'at' => Carbon::parse($a->{$dueCol}), 'title' => (string) ($a->title ?? 'Assignment'), 'sub' => 'Assignment due',
                    ]));
            }
        }

        foreach (['App\\Models\\Exam', 'App\\Models\\CbtExam'] as $model) {
            if (! class_exists($model)) { continue; }
            $t = (new $model)->getTable();
            $dateCol  = $this->firstColumn($t, ['exam_date', 'starts_at', 'start_time', 'scheduled_at', 'date']);
            $titleCol = $this->firstColumn($t, ['title', 'name']);
            $classCol = $this->firstColumn($t, ['school_class_id', 'class_id']);
            if (! $dateCol) { continue; }

            $q = $model::where($dateCol, '>=', $now->copy()->startOfDay())->orderBy($dateCol)->take(4);
            if ($classCol && $classId) { $q->where($classCol, $classId); }

            $q->get()->each(fn ($e) => $items->push([
                'at' => Carbon::parse($e->{$dateCol}), 'title' => $titleCol ? (string) $e->{$titleCol} : 'Exam',
                'sub' => str_contains($model, 'Cbt') ? 'CBT exam' : 'Exam',
            ]));
        }

        return $items->sortBy(fn ($i) => $i['at']->timestamp)->take(5)->values()->map(function ($i) {
            $hasTime = $i['at']->format('H:i') !== '00:00';
            return [
                'day'    => $i['at']->isToday() ? 'Today' : ($i['at']->isTomorrow() ? 'Tomorrow' : $i['at']->format('D j M')),
                'time'   => $hasTime ? $i['at']->format('g:i A') : 'All day',
                'title'  => $i['title'],
                'sub'    => $i['sub'],
                'is_now' => $i['at']->isToday(),
            ];
        })->all();
    }

    /* ============================================================
       HELPERS
       ============================================================ */
    private function termRank($session, $term): int
    {
        $n = array_search($term, self::TERMS, true);
        return ((int) substr((string) $session, 0, 4)) * 10 + ($n === false ? 0 : $n);
    }

    /** @return array{0:string,1:string} [session, term] */
    private function previousTerm(string $session, string $term): array
    {
        $n = array_search($term, self::TERMS, true);
        if ($n === false || $n > 0) {
            return [$session, self::TERMS[max(0, ($n === false ? 0 : $n) - 1)]];
        }
        $start = ((int) substr($session, 0, 4)) - 1;
        return [$start . '/' . ($start + 1), 'Third Term'];
    }

    private function firstColumn(string $table, array $candidates): ?string
    {
        foreach ($candidates as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }
        return null;
    }

    private function safe(callable $fn, $fallback)
    {
        try {
            return $fn();
        } catch (\Throwable $e) {
            report($e);
            return $fallback;
        }
    }
}