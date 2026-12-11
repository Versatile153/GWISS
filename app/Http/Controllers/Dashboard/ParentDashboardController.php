<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\ParentModel;
use App\Models\ResultSheet;
use App\Models\Score;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParentDashboardController extends Controller
{
    private const TERMS = ['First Term', 'Second Term', 'Third Term'];

    public function index(Request $request)
    {
        $parent = Auth::user();

        // Every student linked to this parent.
        $parentRecord = ParentModel::where('user_id', $parent->id)->first();

        $students = $parentRecord
            ? $parentRecord->students()
                ->with('user')        // eager-load the login account
                ->get()
                ->unique('id')        // drop duplicates from the pivot
                ->values()
            : collect();

        if ($students->isEmpty()) {
            return view('dashboard.parent-empty');
        }

        // Child switcher (?child=STUDENT_ID), default = first child
        $studentRecord = $students->firstWhere('id', (int) $request->query('child'))
            ?? $students->first();

        // Scores & attendance are keyed by users.id.
        // Fall back to a virtual User so the page still renders
        // for a student who has no login account yet.
        $child = $studentRecord->user
            ?? tap(new User(), function ($u) use ($studentRecord) {
                $u->name = $studentRecord->full_name ?: 'Student';
                $u->id   = 0; // sentinel — never matches real rows
            });

        $uid = $child->exists && $child->id > 0 ? $child->id : null;

        $childClass = $uid ? $child->classes()->first() : null;
        $className  = $childClass->name ?? ($studentRecord->class_level ?: 'No Class');
        $classId    = $childClass->id ?? null;

        /* ------------------------------------------------------------
         | Term / session selection
         * ----------------------------------------------------------*/
        $allScores = $uid ? Score::where('student_id', $uid)->get() : collect();

        $sessions = $allScores->pluck('session')->filter()->unique()->sortDesc()->values();
        $session  = $request->query('session');
        if (!$sessions->contains($session)) {
            $session = $sessions->first();
        }

        $sessionScores = $allScores->where('session', $session);
        $terms = $sessionScores->pluck('term')->filter()->unique()
            ->sortBy(fn ($t) => array_search($t, self::TERMS))->values();

        $term = $request->query('term');
        if (!$terms->contains($term)) {
            $term = $terms->last();
        }

        $scores    = $sessionScores->where('term', $term);
        $hasScores = $scores->isNotEmpty();

        /* ------------------------------------------------------------
         | Class comparison (anonymous averages + position only)
         * ----------------------------------------------------------*/
        $classScores = collect();
        $mateIds = $this->classmateIds($childClass);
        if ($hasScores && $mateIds) {
            $classScores = Score::whereIn('student_id', $mateIds)
                ->where('term', $term)
                ->where('session', $session)
                ->get();
        }

        $classAvgBySubject = $classScores
            ->groupBy('subject')
            ->map(fn ($r) => round($r->avg('total'), 1));

        $position = $classSize = null;
        if ($classScores->isNotEmpty() && $uid) {
            $perStudent = $classScores->groupBy('student_id')->map(fn ($r) => $r->avg('total'));
            if ($perStudent->has($uid)) {
                $mine      = $perStudent[$uid];
                $position  = $perStudent->filter(fn ($a) => $a > $mine)->count() + 1;
                $classSize = $perStudent->count();
            }
        }

        /* ------------------------------------------------------------
         | Previous term (for change per subject)
         * ----------------------------------------------------------*/
        $prevBySubject = collect();
        $prevTerm = $terms->search($term);
        if ($prevTerm !== false && $prevTerm > 0) {
            $prevBySubject = $sessionScores->where('term', $terms[$prevTerm - 1])
                ->groupBy('subject')->map(fn ($r) => round($r->avg('total'), 1));
        }

        /* ------------------------------------------------------------
         | Subjects
         * ----------------------------------------------------------*/
        $subjects = $scores->groupBy('subject')->map(function ($rows, $name) use ($classAvgBySubject, $prevBySubject) {
            $avg   = round($rows->avg('total'), 1);
            $g     = $this->grade($avg);
            $class = $classAvgBySubject[$name] ?? null;
            $prev  = $prevBySubject[$name] ?? null;

            return [
                'name'      => $name,
                'score'     => $avg,
                'grade'     => $g['letter'],
                'remark'    => $g['remark'],
                'class_avg' => $class,
                'diff'      => $class !== null ? round($avg - $class, 1) : null,
                'change'    => $prev !== null ? round($avg - $prev, 1) : null,
            ];
        })->sortByDesc('score')->values();

        $overall  = $hasScores ? round($scores->avg('total'), 1) : null;
        $overallG = $overall !== null ? $this->grade($overall) : null;
        $classAvg = $classScores->isNotEmpty() ? round($classScores->avg('total'), 1) : null;

        $summary = [
            'average'    => $overall,
            'grade'      => $overallG['letter'] ?? null,
            'remark'     => $overallG['remark'] ?? null,
            'class_avg'  => $classAvg,
            'diff'       => ($overall !== null && $classAvg !== null) ? round($overall - $classAvg, 1) : null,
            'position'   => $position,
            'class_size' => $classSize,
            'subjects'   => $subjects->count(),
        ];

        $distribution = collect(['A', 'B', 'C', 'D', 'E', 'F'])
            ->mapWithKeys(fn ($l) => [$l => $subjects->where('grade', $l)->count()]);

        $strengths = $subjects->filter(fn ($s) => $s['score'] >= 60)->take(3)->values();
        $focus     = $subjects->filter(fn ($s) => $s['score'] < 60)->sortBy('score')->take(3)->values();

        $withChange = $subjects->filter(fn ($s) => $s['change'] !== null);
        $movers = [
            'up'   => $withChange->filter(fn ($s) => $s['change'] > 0)->sortByDesc('change')->take(2)->values(),
            'down' => $withChange->filter(fn ($s) => $s['change'] < 0)->sortBy('change')->take(2)->values(),
        ];

        $trend = $terms->map(fn ($t) => [
            'term' => $t,
            'avg'  => round($sessionScores->where('term', $t)->avg('total'), 1),
        ])->values();

        /* ------------------------------------------------------------
         | Result sheet (teacher/principal remarks)
         * ----------------------------------------------------------*/
        $sheet = ($uid && $term)
            ? ResultSheet::where('student_id', $uid)
                ->where('term', $term)
                ->where('session', $session)
                ->first()
            : null;

        $nextTerm = null;
        if ($sheet && $sheet->next_term_date) {
            try {
                $nextTerm = Carbon::parse($sheet->next_term_date)->format('l, j F Y');
            } catch (\Throwable $e) {
                $nextTerm = (string) $sheet->next_term_date;
            }
        }

        /* ------------------------------------------------------------
         | Student profile (from the students table)
         * ----------------------------------------------------------*/
        $dob = $studentRecord->date_of_birth;

        $profileRows = collect([
            'Admission number' => $studentRecord->admission_number,
            'Class'            => $className,
            'Stream'           => $studentRecord->stream,
            'House'            => $studentRecord->house,
            'Boarding status'  => $studentRecord->boarding_status ? ucfirst($studentRecord->boarding_status) : null,
            'Gender'           => $studentRecord->gender ? ucfirst($studentRecord->gender) : null,
            'Date of birth'    => $dob ? $dob->format('j M Y') . ' (' . $dob->age . ' yrs)' : null,
            'Enrolled'         => $studentRecord->enrolled_at ? $studentRecord->enrolled_at->format('j M Y') : null,
            'Blood group'      => $studentRecord->blood_group,
            'Genotype'         => $studentRecord->genotype,
            'Previous school'  => $studentRecord->previous_school,
        ])->filter(fn ($v) => filled($v));

        $contactRows = collect([
            'Guardian' => $studentRecord->guardian_name,
            'Phone'    => $studentRecord->guardian_phone,
            'Email'    => $studentRecord->guardian_email,
            'Address'  => $studentRecord->address,
        ])->filter(fn ($v) => filled($v));

        /* ------------------------------------------------------------
         | Attendance
         * ----------------------------------------------------------*/
        $att = $uid ? Attendance::where('student_id', $uid)->get() : collect();

        $present = $att->where('status', 'present')->count();
        $late    = $att->where('status', 'late')->count();
        $absent  = $att->where('status', 'absent')->count();
        $total   = $att->count();

        $weeks = collect(range(7, 0))->map(function ($i) use ($att) {
            $start = now()->startOfWeek()->subWeeks($i);
            $end   = $start->copy()->endOfWeek();
            $rows  = $att->filter(fn ($a) => Carbon::parse($a->date)->between($start, $end));
            $days  = $rows->count();
            $ok    = $rows->whereIn('status', ['present', 'late'])->count();

            return [
                'label' => $start->format('j M'),
                'days'  => $days,
                'pct'   => $days ? round($ok / $days * 100) : null,
            ];
        });

        $recent4 = $weeks->slice(4)->pluck('pct')->filter(fn ($v) => $v !== null);
        $prior4  = $weeks->slice(0, 4)->pluck('pct')->filter(fn ($v) => $v !== null);

        $attendance = [
            'pct'      => $total ? round(($present + $late) / $total * 100) : null,
            'total'    => $total,
            'present'  => $present,
            'late'     => $late,
            'absent'   => $absent,
            'other'    => max(0, $total - $present - $late - $absent),
            'weeks'    => $weeks,
            'delta'    => ($recent4->isNotEmpty() && $prior4->isNotEmpty())
                            ? round($recent4->avg() - $prior4->avg()) : null,
            'absences' => $att->where('status', 'absent')->sortByDesc('date')->take(3)
                            ->map(fn ($a) => Carbon::parse($a->date)->format('D, j M'))->values(),
        ];

        /* ------------------------------------------------------------
         | Assignments
         * ----------------------------------------------------------*/
        $assignments = $classId
            ? Assignment::where('school_class_id', $classId)
                ->whereDate('due_date', '>=', now()->toDateString())
                ->orderBy('due_date')->take(5)->get()
                ->each(fn ($a) => $a->days_left = (int) now()->startOfDay()->diffInDays(Carbon::parse($a->due_date)->startOfDay(), false))
            : collect();

        /* ------------------------------------------------------------
         | Plain-language insights
         * ----------------------------------------------------------*/
        $insights = $this->insights($subjects, $summary, $attendance, $assignments, $trend, $child);

        $fees = ['outstanding' => 0, 'currency' => '₦']; // TODO: wire to your fees model

        return view('dashboard.parent', compact(
            'parent', 'students', 'studentRecord', 'child', 'className',
            'sessions', 'session', 'terms', 'term', 'hasScores',
            'summary', 'subjects', 'distribution', 'strengths', 'focus', 'movers', 'trend',
            'sheet', 'nextTerm', 'profileRows', 'contactRows',
            'attendance', 'assignments', 'insights', 'fees'
        ));
    }

    private function grade(float $score): array
    {
        return match (true) {
            $score >= 70 => ['letter' => 'A', 'remark' => 'Excellent'],
            $score >= 60 => ['letter' => 'B', 'remark' => 'Very good'],
            $score >= 50 => ['letter' => 'C', 'remark' => 'Good'],
            $score >= 45 => ['letter' => 'D', 'remark' => 'Fair'],
            $score >= 40 => ['letter' => 'E', 'remark' => 'Pass'],
            default      => ['letter' => 'F', 'remark' => 'Needs work'],
        };
    }

    private function classmateIds($class): ?array
    {
        if (!$class) {
            return null;
        }
        try {
            if (method_exists($class, 'students')) {
                return $class->students()->pluck('users.id')->all();
            }
        } catch (\Throwable $e) {
            // fall through: class comparison is simply hidden
        }
        return null;
    }

    private function insights($subjects, array $summary, array $att, $assignments, $trend, $child): array
    {
        $out = [];
        $first = explode(' ', trim($child->name))[0];

        if ($subjects->isNotEmpty()) {
            $top = $subjects->first();
            $out[] = ['tone' => 'good', 'text' => "{$first}'s strongest subject is {$top['name']} at {$top['score']}% (grade {$top['grade']})."];

            $low = $subjects->last();
            if ($low['score'] < 50) {
                $out[] = ['tone' => 'bad', 'text' => "{$low['name']} is below the pass line at {$low['score']}%. Consider extra practice or a chat with the subject teacher."];
            }
        }

        if ($summary['diff'] !== null) {
            $d = abs($summary['diff']);
            $out[] = $summary['diff'] >= 0
                ? ['tone' => 'good', 'text' => "Overall average is {$d} points above the class average."]
                : ['tone' => 'warn', 'text' => "Overall average is {$d} points below the class average."];
        }

        if ($trend->count() >= 2) {
            $delta = round($trend->last()['avg'] - $trend[$trend->count() - 2]['avg'], 1);
            if (abs($delta) >= 0.5) {
                $out[] = $delta > 0
                    ? ['tone' => 'good', 'text' => "Average is up {$delta} points compared with last term."]
                    : ['tone' => 'warn', 'text' => 'Average is down ' . abs($delta) . ' points compared with last term.'];
            }
        }

        if ($att['pct'] !== null && $att['pct'] < 90) {
            $out[] = ['tone' => 'warn', 'text' => "Attendance is {$att['pct']}%. Schools usually look for at least 90%."];
        } elseif ($att['delta'] !== null && $att['delta'] <= -10) {
            $out[] = ['tone' => 'warn', 'text' => "Attendance dipped " . abs($att['delta']) . " points over the last four weeks."];
        }

        $soon = $assignments->filter(fn ($a) => $a->days_left <= 2)->count();
        if ($soon) {
            $out[] = ['tone' => 'info', 'text' => $soon . ($soon === 1 ? ' assignment is' : ' assignments are') . ' due within two days.'];
        }

        return array_slice($out, 0, 5);
    }
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    /* ============================================================
 | Shared context resolver
 * ==========================================================*/
private function context(Request $request): array
{
    $parent = Auth::user();

    $parentRecord = ParentModel::where('user_id', $parent->id)->first();

    $students = $parentRecord
        ? $parentRecord->students()->with('user')->get()->unique('id')->values()
        : collect();

    $studentRecord = $students->firstWhere('id', (int) $request->query('child'))
        ?? $students->first();

    $child = $studentRecord?->user
        ?? tap(new User(), function ($u) use ($studentRecord) {
            $u->name = $studentRecord->full_name ?? 'Student';
            $u->id   = 0;
        });

    $uid = $child->exists && $child->id > 0 ? $child->id : null;

    $childClass = $uid ? $child->classes()->first() : null;

    return compact(
        'parent', 'students', 'studentRecord', 'child', 'uid', 'childClass'
    );
}

/* ============================================================
 | Results page
 * ==========================================================*/
public function results(Request $request)
{
    $ctx = $this->context($request);

    if ($ctx['students']->isEmpty()) {
        return view('dashboard.parent-empty');
    }

    extract($ctx); // $uid, $child, $studentRecord, $childClass

    $className = $childClass->name ?? ($studentRecord->class_level ?: 'No Class');

    // Session/term selection — reuse the same logic as the dashboard
    $allScores = $uid ? Score::where('student_id', $uid)->get() : collect();

    $sessions = $allScores->pluck('session')->filter()->unique()->sortDesc()->values();
    $session  = $request->query('session');
    if (!$sessions->contains($session)) {
        $session = $sessions->first();
    }

    $sessionScores = $allScores->where('session', $session);
    $terms = $sessionScores->pluck('term')->filter()->unique()
        ->sortBy(fn ($t) => array_search($t, self::TERMS))->values();

    $term = $request->query('term');
    if (!$terms->contains($term)) {
        $term = $terms->last();
    }

    $scores    = $sessionScores->where('term', $term);
    $hasScores = $scores->isNotEmpty();

    // Full per-subject breakdown (avg of all rows per subject)
    $subjects = $scores->groupBy('subject')->map(function ($rows, $name) {
        $avg = round($rows->avg('total'), 1);
        $g   = $this->grade($avg);

        return [
            'name'    => $name,
            'score'   => $avg,
            'grade'   => $g['letter'],
            'remark'  => $g['remark'],
            'entries' => $rows->map(fn ($r) => [
                'label' => $r->assessment ?? 'Assessment',
                'score' => $r->score ?? $r->total,
                'max'   => $r->max_score ?? null,
            ])->values(),
        ];
    })->sortByDesc('score')->values();

    $overall  = $hasScores ? round($scores->avg('total'), 1) : null;
    $overallG = $overall !== null ? $this->grade($overall) : null;

    $sheet = ($uid && $term)
        ? ResultSheet::where('student_id', $uid)
            ->where('term', $term)
            ->where('session', $session)
            ->first()
        : null;

    return view('dashboard.parent-results', compact(
        'child', 'studentRecord', 'className',
        'sessions', 'session', 'terms', 'term', 'hasScores',
        'subjects', 'overall', 'overallG', 'sheet'
    ));
}

/* ============================================================
 | Attendance page
 * ==========================================================*/
public function attendance(Request $request)
{
    $ctx = $this->context($request);

    if ($ctx['students']->isEmpty()) {
        return view('dashboard.parent-empty');
    }

    extract($ctx);

    $att = $uid ? Attendance::where('student_id', $uid)->get() : collect();

    $present = $att->where('status', 'present')->count();
    $late    = $att->where('status', 'late')->count();
    $absent  = $att->where('status', 'absent')->count();
    $total   = $att->count();

    $pct = $total ? round(($present + $late) / $total * 100) : null;

    // Per-week history (last 12 weeks)
    $weeks = collect(range(11, 0))->map(function ($i) use ($att) {
        $start = now()->startOfWeek()->subWeeks($i);
        $end   = $start->copy()->endOfWeek();
        $rows  = $att->filter(fn ($a) => Carbon::parse($a->date)->between($start, $end));
        $days  = $rows->count();
        $ok    = $rows->whereIn('status', ['present', 'late'])->count();

        return [
            'label'   => $start->format('j M'),
            'days'    => $days,
            'present' => $rows->where('status', 'present')->count(),
            'late'    => $rows->where('status', 'late')->count(),
            'absent'  => $rows->where('status', 'absent')->count(),
            'pct'     => $days ? round($ok / $days * 100) : null,
        ];
    });

    // Recent absence log
    $absences = $att->where('status', 'absent')
        ->sortByDesc('date')->take(20)
        ->map(fn ($a) => [
            'date'   => Carbon::parse($a->date)->format('D, j M Y'),
            'reason' => $a->reason ?? null,
        ])->values();

    $summary = compact('pct', 'total', 'present', 'late', 'absent');

    return view('dashboard.parent-attendance', compact(
        'child', 'studentRecord', 'summary', 'weeks', 'absences'
    ));
}

/* ============================================================
 | Assignments page
 * ==========================================================*/
public function assignments(Request $request)
{
    $ctx = $this->context($request);

    if ($ctx['students']->isEmpty()) {
        return view('dashboard.parent-empty');
    }

    extract($ctx);

    $classId = $childClass->id ?? null;

    $upcoming = $classId
        ? Assignment::where('school_class_id', $classId)
            ->whereDate('due_date', '>=', now()->toDateString())
            ->orderBy('due_date')->get()
            ->each(fn ($a) => $a->days_left = (int) now()->startOfDay()
                ->diffInDays(Carbon::parse($a->due_date)->startOfDay(), false))
        : collect();

    $past = $classId
        ? Assignment::where('school_class_id', $classId)
            ->whereDate('due_date', '<', now()->toDateString())
            ->orderByDesc('due_date')->take(20)->get()
        : collect();

    return view('dashboard.parent-assignments', compact(
        'child', 'studentRecord', 'upcoming', 'past'
    ));
}

/* ============================================================
 | Fees page
 * ==========================================================*/
public function fees(Request $request)
{
    $ctx = $this->context($request);

    if ($ctx['students']->isEmpty()) {
        return view('dashboard.parent-empty');
    }

    extract($ctx);

    // TODO: swap in your real fees model (e.g. Invoice / FeePayment).
    // For now, return an empty placeholder so the page renders.
    $invoices = collect();
    $payments = collect();

    $outstanding = 0;
    $currency    = '₦';

    return view('dashboard.parent-fees', compact(
        'child', 'studentRecord', 'invoices', 'payments', 'outstanding', 'currency'
    ));
}
}