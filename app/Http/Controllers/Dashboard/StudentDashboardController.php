<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Score;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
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
         * Your original code used the user's id, so that is kept. If those columns
         * actually point to the `students` table, change this to: $user->student->id ?? $user->id
         */
        $studentKey = $user->id;

        // ── Class (pivot first, then a direct column on the student record) ──
        $studentClass = null;
        if (method_exists($user, 'classes')) {
            $studentClass = $this->safe(fn () => $user->classes()->first(), null);
        }
        $classId   = $studentClass->id ?? ($user->student->school_class_id ?? $user->student->class_id ?? null);
        $className = $studentClass->name ?? ($user->student->class_level ?? 'No Class Assigned');

        // ── Current session / term (from Settings, same source as the layout) ──
        $session = class_exists(\App\Models\Setting::class) ? \App\Models\Setting::get('current_session', '2026/2027') : '2026/2027';
        $term    = class_exists(\App\Models\Setting::class) ? \App\Models\Setting::get('current_term', 'First Term') : 'First Term';

        $academic    = $this->safe(fn () => $this->academic($studentKey, $session, $term), $this->emptyAcademic($session, $term));
        $attendance  = $this->safe(fn () => $this->attendance($studentKey), $this->emptyAttendance());
        $assignments = $this->safe(fn () => $this->assignments($classId), ['rows' => [], 'count' => 0, 'soon' => 0]);

        $stats = [
            'avg_score'        => $academic['avg'] ?? 0,
            'attendance_pct'   => $attendance['rate'] ?? 0,
            'assignments_due'  => $assignments['count'],
            'fees_outstanding' => $this->safe(fn () => $this->fees($studentKey), null),
            'trends' => [
                'avg'         => $academic['trend'],
                'attendance'  => $attendance['chip'],
                'assignments' => $assignments['count'] === 0
                    ? ['text' => 'All caught up', 'dir' => 'up']
                    : ['text' => $assignments['soon'] . ' due soon', 'dir' => $assignments['soon'] > 0 ? 'warn' : ''],
            ],
        ];

        return view('student.dashboard', [
            'className'       => $className,
            'session'         => $academic['session'],
            'term'            => $academic['term'],
            'stats'           => $stats,
            'assignments'     => $assignments['rows'],
            'subjectAverages' => $academic['subjects'],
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
            $days = $today->diffInDays($due, false);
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