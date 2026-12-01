<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class StaffDashboardController extends Controller
{
    private const TZ = 'Africa/Lagos';

    public function index()
    {
        $user  = Auth::user();
        $staff = $user->staff;

        if (! $staff) {
            return response()->view('errors.pending', [
                'reason' => 'Your staff profile is still being set up. '
                          . 'Please contact the school office if this persists.',
            ], 503);
        }

        $scope       = $this->safe(fn () => $this->scope($staff), $this->emptyScope());
        $attendance  = $this->safe(fn () => $this->attendance($scope), $this->emptyAttendance());
        $scores      = $this->safe(fn () => $this->scores($staff), $this->emptyScores());
        $assignments = $this->safe(fn () => $this->assignments($staff), $this->emptyAssignments());
        $perClass    = $this->safe(fn () => $this->studentsPerClass($scope), $this->emptyPerClass());

        return view('dashboard.staff.index', [
            'user'          => $user,
            'staff'         => $staff,
            'stats'         => $this->buildStats($staff, $scope, $attendance, $scores, $assignments, $perClass),
            'charts'        => [
                'attendance'  => $attendance,
                'scores'      => $scores,
                'assignments' => $assignments,
                'classes'     => $perClass,
            ],
            'upcoming'      => $this->safe(fn () => $this->upcoming($staff), []),
            'announcements' => $this->safe(fn () => $this->announcements(), []),
        ]);
    }

    /* ============================================================
       KPI STATS
       ============================================================ */
    protected function buildStats($staff, array $scope, array $att, array $scores, array $asg, array $perClass): array
    {
        $classCount   = $scope['ids']->count();
        $studentCount = $perClass['total'];

        // New students this month
        $newStudents = null;
        if ($classCount && $scope['studentCol'] && Schema::hasColumn($scope['studentTable'], 'created_at')) {
            $newStudents = $this->safe(fn () => Student::whereIn($scope['studentCol'], $scope['ids'])
                ->where('created_at', '>=', now(self::TZ)->startOfMonth())->count(), null);
        }

        $pendingScores = $scores['pending'];
        $scoresTotal   = $scores['entered'] + $pendingScores;

        return [
            'staff_number' => $staff->staff_number,
            'position'     => $staff->position,
            'department'   => $staff->department,
            'status'       => ucfirst($staff->user->status ?? 'active'),
            'joined'       => optional($staff->created_at)->format('M Y'),

            // KPI values
            'classes'        => $classCount,
            'students'       => $studentCount,
            'pending_scores' => $pendingScores,
            'to_mark'        => $asg['to_mark'] + $asg['overdue'],

            // Small chips on each card (null = hidden)
            'trends' => [
                'classes' => $classCount && $att['has']
                    ? ['text' => $att['taken_today'] . '/' . $classCount . ' registers today', 'dir' => $att['taken_today'] >= $classCount ? 'up' : 'down']
                    : null,
                'students' => $newStudents !== null
                    ? ['text' => '+' . $newStudents . ' this month', 'dir' => $newStudents > 0 ? 'up' : '']
                    : null,
                'pending_scores' => $scoresTotal > 0
                    ? ['text' => round(100 * $scores['entered'] / $scoresTotal) . '% complete', 'dir' => $pendingScores > 0 ? 'down' : 'up']
                    : null,
                'to_mark' => $asg['total'] > 0
                    ? ['text' => $asg['overdue'] > 0 ? $asg['overdue'] . ' overdue' : 'On track', 'dir' => $asg['overdue'] > 0 ? 'down' : 'up']
                    : null,
            ],

            // Progress rings (0–100)
            'rings' => [
                'classes'        => $classCount ? (int) round(100 * min($att['taken_today'], $classCount) / $classCount) : 0,
                'students'       => (int) round($att['rate'] ?? 0),
                'pending_scores' => $scoresTotal ? (int) round(100 * $scores['entered'] / $scoresTotal) : 0,
                'to_mark'        => $asg['total'] ? (int) round(100 * $asg['graded'] / $asg['total']) : 0,
            ],
        ];
    }

    /* ============================================================
       SCOPE: classes owned by this staff member
       ============================================================ */
    private function scope($staff): array
    {
        $classTable = (new SchoolClass)->getTable();
        $ownerCol   = $this->firstColumn($classTable, ['staff_id', 'form_teacher_id', 'class_teacher_id', 'teacher_id']);
        $nameCol    = $this->firstColumn($classTable, ['name', 'class_name', 'title']);

        $classes = $ownerCol ? SchoolClass::where($ownerCol, $staff->id)->get() : collect();

        $studentTable = (new Student)->getTable();

        return [
            'classes'      => $classes,
            'ids'          => $classes->pluck('id'),
            'nameCol'      => $nameCol,
            'studentTable' => $studentTable,
            'studentCol'   => $this->firstColumn($studentTable, ['school_class_id', 'class_id']),
        ];
    }

    private function emptyScope(): array
    {
        return ['classes' => collect(), 'ids' => collect(), 'nameCol' => null,
                'studentTable' => (new Student)->getTable(), 'studentCol' => null];
    }

    /* ============================================================
       CHART: attendance over the last 7 school days
       ============================================================ */
    private function attendance(array $scope): array
    {
        $empty = $this->emptyAttendance();
        if (! class_exists(Attendance::class) || $scope['ids']->isEmpty()) {
            return $empty;
        }

        $t         = (new Attendance)->getTable();
        $dateCol   = $this->firstColumn($t, ['date', 'attendance_date', 'created_at']);
        $statusCol = $this->firstColumn($t, ['status']);
        $classCol  = $this->firstColumn($t, ['school_class_id', 'class_id']);
        if (! $dateCol || ! $statusCol || ! $classCol) {
            return $empty;
        }

        $rows = Attendance::whereIn($classCol, $scope['ids'])
            ->where($dateCol, '>=', now(self::TZ)->subDays(30)->startOfDay())
            ->get([$dateCol, $statusCol, $classCol]);

        if ($rows->isEmpty()) {
            return $empty;
        }

        $byDate = $rows->groupBy(fn ($r) => Carbon::parse($r->{$dateCol})->toDateString())->sortKeys();

        $tally = function (Collection $group) use ($statusCol): array {
            $p = $l = $a = 0;
            foreach ($group as $r) {
                $s = strtolower((string) $r->{$statusCol});
                if (in_array($s, ['present', 'p'], true))  { $p++; }
                elseif (in_array($s, ['late', 'l'], true)) { $l++; }
                else                                        { $a++; }
            }
            return [$p, $l, $a];
        };

        $days     = $byDate->keys();
        $recent   = $days->slice(-7)->values();
        $previous = $days->slice(-14, 7)->values();

        $labels = $present = $late = $absent = [];
        $sumGood = $sumAll = 0;
        foreach ($recent as $d) {
            [$p, $l, $a] = $tally($byDate[$d]);
            $labels[]  = Carbon::parse($d)->format('D j');
            $present[] = $p; $late[] = $l; $absent[] = $a;
            $sumGood += $p + $l; $sumAll += $p + $l + $a;
        }

        $prevGood = $prevAll = 0;
        foreach ($previous as $d) {
            [$p, $l, $a] = $tally($byDate[$d]);
            $prevGood += $p + $l; $prevAll += $p + $l + $a;
        }

        $rate  = $sumAll ? round(100 * $sumGood / $sumAll, 1) : null;
        $prev  = $prevAll ? round(100 * $prevGood / $prevAll, 1) : null;
        $delta = ($rate !== null && $prev !== null) ? round($rate - $prev, 1) : null;

        $today      = now(self::TZ)->toDateString();
        $takenToday = isset($byDate[$today]) ? $byDate[$today]->pluck($classCol)->unique()->count() : 0;

        $insight = "Attendance averaged {$rate}% over the last " . count($recent) . ' school days';
        if ($delta !== null) {
            $insight .= $delta >= 0 ? ", up {$delta} pts on the period before." : ', down ' . abs($delta) . ' pts on the period before.';
        } else {
            $insight .= '.';
        }

        return compact('labels', 'present', 'late', 'absent', 'rate', 'delta', 'insight')
            + ['has' => true, 'taken_today' => $takenToday];
    }

    private function emptyAttendance(): array
    {
        return ['has' => false, 'labels' => [], 'present' => [], 'late' => [], 'absent' => [],
                'rate' => null, 'delta' => null, 'taken_today' => 0,
                'insight' => 'No attendance has been recorded for your classes yet.'];
    }

    /* ============================================================
       CHART: grade distribution of scores this staff member entered
       ============================================================ */
    private function scores($staff): array
    {
        $empty = $this->emptyScores();
        if (! class_exists(Score::class)) {
            return $empty;
        }

        $t        = (new Score)->getTable();
        $staffCol = $this->firstColumn($t, ['staff_id']);
        $valueCol = $this->firstColumn($t, ['total', 'total_score', 'score', 'marks']);
        if (! $staffCol) {
            return $empty;
        }

        $pending = 0;
        if (Schema::hasColumn($t, 'status')) {
            $pending = Score::where($staffCol, $staff->id)->where('status', 'pending')->count();
        }

        if (! $valueCol) {
            return ['pending' => $pending] + $empty;
        }

        $values = Score::where($staffCol, $staff->id)->whereNotNull($valueCol)->pluck($valueCol)
            ->map(fn ($v) => (float) $v);

        if ($values->isEmpty()) {
            return ['pending' => $pending] + $empty;
        }

        $bands = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0, 'F' => 0];
        foreach ($values as $v) {
            $g = $v >= 70 ? 'A' : ($v >= 60 ? 'B' : ($v >= 50 ? 'C' : ($v >= 45 ? 'D' : ($v >= 40 ? 'E' : 'F'))));
            $bands[$g]++;
        }

        $avg     = round($values->avg(), 1);
        $passPct = round(100 * $values->filter(fn ($v) => $v >= 40)->count() / $values->count());
        $top     = array_search(max($bands), $bands, true);

        return [
            'has'     => true,
            'labels'  => array_keys($bands),
            'data'    => array_values($bands),
            'avg'     => $avg,
            'pass'    => $passPct,
            'entered' => $values->count(),
            'pending' => $pending,
            'insight' => "Average score {$avg}% · {$passPct}% scored 40 or above · most common grade: {$top}.",
        ];
    }

    private function emptyScores(): array
    {
        return ['has' => false, 'labels' => [], 'data' => [], 'avg' => null, 'pass' => null,
                'entered' => 0, 'pending' => 0, 'insight' => 'No scores entered yet.'];
    }

    /* ============================================================
       CHART: assignment marking status
       ============================================================ */
    private function assignments($staff): array
    {
        $empty = $this->emptyAssignments();
        if (! class_exists(Assignment::class)) {
            return $empty;
        }

        $t        = (new Assignment)->getTable();
        $staffCol = $this->firstColumn($t, ['staff_id']);
        $gradeCol = $this->firstColumn($t, ['graded_at']);
        $dueCol   = $this->firstColumn($t, ['due_date', 'due_at', 'deadline']);
        if (! $staffCol) {
            return $empty;
        }

        $base  = Assignment::where($staffCol, $staff->id);
        $total = (clone $base)->count();
        if ($total === 0) {
            return $empty;
        }

        $graded  = $gradeCol ? (clone $base)->whereNotNull($gradeCol)->count() : 0;
        $open    = $gradeCol ? (clone $base)->whereNull($gradeCol) : (clone $base);
        $overdue = $dueCol ? (clone $open)->where($dueCol, '<', now(self::TZ))->count() : 0;
        $toMark  = max(0, $total - $graded - $overdue);

        return [
            'has'     => true,
            'total'   => $total,
            'graded'  => $graded,
            'to_mark' => $toMark,
            'overdue' => $overdue,
            'labels'  => ['Graded', 'To mark', 'Overdue'],
            'data'    => [$graded, $toMark, $overdue],
            'insight' => "{$graded} of {$total} assignments graded" . ($overdue ? " · {$overdue} overdue." : ' · nothing overdue.'),
        ];
    }

    private function emptyAssignments(): array
    {
        return ['has' => false, 'total' => 0, 'graded' => 0, 'to_mark' => 0, 'overdue' => 0,
                'labels' => [], 'data' => [], 'insight' => 'You have not set any assignments yet.'];
    }

    /* ============================================================
       CHART: students per class
       ============================================================ */
    private function studentsPerClass(array $scope): array
    {
        $empty = $this->emptyPerClass();
        if ($scope['ids']->isEmpty() || ! $scope['studentCol']) {
            return $empty;
        }

        $col    = $scope['studentCol'];
        $counts = Student::whereIn($col, $scope['ids'])
            ->selectRaw("{$col} as cid, COUNT(*) as c")->groupBy($col)->pluck('c', 'cid');

        $labels = $data = [];
        foreach ($scope['classes'] as $class) {
            $labels[] = $scope['nameCol'] ? (string) $class->{$scope['nameCol']} : 'Class ' . $class->id;
            $data[]   = (int) ($counts[$class->id] ?? 0);
        }

        $total   = array_sum($data);
        $insight = 'No students are enrolled in your classes yet.';
        if ($total > 0) {
            $max     = max($data);
            $largest = $labels[array_search($max, $data, true)];
            $insight = "{$total} students across " . count($labels) . ' classes · largest: ' . $largest . " ({$max}).";
        }

        return ['has' => $total > 0, 'labels' => $labels, 'data' => $data, 'total' => $total, 'insight' => $insight];
    }

    private function emptyPerClass(): array
    {
        return ['has' => false, 'labels' => [], 'data' => [], 'total' => 0,
                'insight' => 'No classes are assigned to you yet.'];
    }

    /* ============================================================
       UPCOMING: assignment deadlines + exams (real records)
       ============================================================ */
    private function upcoming($staff): array
    {
        $items = collect();
        $now   = now(self::TZ);

        if (class_exists(Assignment::class)) {
            $t        = (new Assignment)->getTable();
            $staffCol = $this->firstColumn($t, ['staff_id']);
            $dueCol   = $this->firstColumn($t, ['due_date', 'due_at', 'deadline']);
            $titleCol = $this->firstColumn($t, ['title', 'name']);
            if ($staffCol && $dueCol) {
                Assignment::where($staffCol, $staff->id)
                    ->where($dueCol, '>=', $now->copy()->startOfDay())
                    ->orderBy($dueCol)->take(6)->get()
                    ->each(function ($a) use ($items, $dueCol, $titleCol) {
                        $items->push([
                            'at'    => Carbon::parse($a->{$dueCol}),
                            'title' => $titleCol ? (string) $a->{$titleCol} : 'Assignment',
                            'sub'   => 'Assignment due',
                        ]);
                    });
            }
        }

        foreach (['App\\Models\\Exam', 'App\\Models\\CbtExam'] as $model) {
            if (! class_exists($model)) { continue; }
            $t       = (new $model)->getTable();
            $dateCol = $this->firstColumn($t, ['exam_date', 'starts_at', 'start_time', 'scheduled_at', 'date']);
            $title   = $this->firstColumn($t, ['title', 'name']);
            if (! $dateCol) { continue; }

            $model::where($dateCol, '>=', $now->copy()->startOfDay())
                ->orderBy($dateCol)->take(4)->get()
                ->each(function ($e) use ($items, $dateCol, $title, $model) {
                    $items->push([
                        'at'    => Carbon::parse($e->{$dateCol}),
                        'title' => $title ? (string) $e->{$title} : 'Exam',
                        'sub'   => str_contains($model, 'Cbt') ? 'CBT exam' : 'Exam',
                    ]);
                });
        }

        return $items->sortBy(fn ($i) => $i['at']->timestamp)->take(5)->values()
            ->map(function ($i) {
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
       ANNOUNCEMENTS
       ============================================================ */
    private function announcements(): array
    {
        if (! class_exists(Announcement::class)) {
            return [];
        }

        return Announcement::latest()->take(4)->get()->map(fn ($a) => [
            'title' => (string) ($a->title ?? $a->subject ?? $a->heading ?? 'Announcement'),
            'when'  => optional($a->created_at)->diffForHumans(),
        ])->all();
    }

    /* ============================================================
       HELPERS
       ============================================================ */
    /** First column from $candidates that exists on $table, or null. */
    private function firstColumn(string $table, array $candidates): ?string
    {
        foreach ($candidates as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }
        return null;
    }

    /** Run a data builder; on a schema mismatch log it and fall back so the dashboard never 500s. */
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