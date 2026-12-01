<?php

namespace App\Http\Controllers;

use App\Models\HybridExamAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HybridResultController extends Controller
{
    /** Change these to suit the school. */
    private const SCHOOL_NAME = 'GWISS';
    private const SCHOOL_LOGO = 'https://i.imgur.com/hVYde0j.png';

    /** Grading scale: minimum percentage, grade, remark. */
    private const SCALE = [
        [70, 'A', 'Excellent'],
        [60, 'B', 'Very good'],
        [50, 'C', 'Good'],
        [45, 'D', 'Fair'],
        [40, 'E', 'Pass'],
        [0,  'F', 'Fail'],
    ];

    /**
     * Show every exam out of this many marks. Raw marks are converted
     * (e.g. 37 out of 73 becomes 50.7 out of 100). Set to null to show raw marks.
     */
    private const OUT_OF = 100;

    /** Student: own report card. */
    public function mine(Request $request)
    {
        abort_unless($this->role() === 'student', 403);

        return $this->reportCard($request, $request->user());
    }

    /** Staff / Admin: list of student results. */
    public function index(Request $request)
    {
        $this->authorizeStaff();

        $search = trim((string) $request->query('q'));

        $results = $this->onlyFinal($this->visibleAttempts())
            ->with(['paper.questions', 'user.student'])
            ->orderByDesc('submitted_at')
            ->get()
            ->filter(fn ($a) => $a->user)
            ->groupBy(fn ($a) => $a->user_id . '|' . $this->periodKey($a))
            ->map(function ($group) {
                $first  = $group->first();
                $scores = $group->map(fn ($a) => $this->score($a));
                $total  = $scores->sum('total');
                $max    = $scores->sum('max');
                $percent = $this->percent($total, $max);

                return [
                    'user_id' => $first->user_id,
                    'name'    => $this->displayName($first->user),
                    'class'   => $first->user->student?->class_level ?: $first->paper->class_level,
                    'period'  => $this->periodKey($first),
                    'label'   => $this->periodLabel($first),
                    'exams'   => $group->count(),
                    'total'   => $total,
                    'max'     => $max,
                    'percent' => $percent,
                    'grade'   => $this->grade($percent)[0],
                ];
            })
            ->when($search !== '', fn ($rows) => $rows->filter(
                fn ($row) => Str::contains(Str::lower($row['name'] . ' ' . $row['class']), Str::lower($search))
            ))
            ->sortBy('name')
            ->values();

        return view('hybrid.results.index', compact('results', 'search'));
    }

    /** Staff / Admin: one student's report card. */
    public function show(Request $request, User $user)
    {
        $this->authorizeStaff();

        // Staff may only open students who sat one of their papers.
        abort_unless(
            $this->role() === 'admin' || $this->visibleAttempts()->where('user_id', $user->id)->exists(),
            403
        );

        return $this->reportCard($request, $user);
    }

    private function reportCard(Request $request, User $student)
    {
        $student->loadMissing('student');
        $profile = $student->student;

        $submitted = $this->visibleAttempts()->where('user_id', $student->id);

        $final = $this->onlyFinal(clone $submitted)
            ->with('paper.questions')
            ->orderByDesc('submitted_at')
            ->get();

        $pending = $submitted->count() - $final->count();

        $periods = $final->mapWithKeys(fn ($a) => [$this->periodKey($a) => $this->periodLabel($a)]);

        // "?period=all" shows every term and session on record for this student.
        $viewAll = $request->query('period') === 'all';

        $selected = (string) $request->query('period');
        if (! $viewAll && ! $periods->has($selected)) {
            $selected = $periods->keys()->first();
        }

        $inPeriod = $viewAll
            ? $final
            : $final->filter(fn ($a) => $this->periodKey($a) === $selected);

        $rows = $inPeriod->map(fn ($a) => $this->score($a))
            ->sortBy('subject')
            ->values();

        $total   = $rows->sum('total');
        $max     = $rows->sum('max');
        $percent = $this->percent($total, $max);
        [$grade, $remark] = $this->grade($percent);

        $role = $this->role();
        $dashboard = $request->user()->getDashboardRoute();

        return view('hybrid.results.report-card', [
            'schoolName' => self::SCHOOL_NAME,
            'schoolLogo' => self::SCHOOL_LOGO,
            'scale'      => self::SCALE,
            'name'       => $this->displayName($student),
            'photo'      => $this->photoUrl($student),
            'class'      => $profile?->class_level ?: $inPeriod->first()?->paper->class_level,
            'admission'  => $profile?->admission_no ?: ($profile?->admission_number ?: 'ID ' . $student->id),
            'periods'    => $periods,
            'selected'   => $viewAll ? 'all' : $selected,
            'periodName' => $viewAll ? 'All terms' : $periods->get($selected),
            'viewAll'    => $viewAll,
            'history'    => $this->history($final),
            'rows'       => $rows,
            'pending'    => $pending,
            'total'      => $total,
            'max'        => $max,
            'percent'    => $percent,
            'grade'      => $grade,
            'remark'     => $remark,
            'partial'    => $role === 'staff',
            'backUrl'    => $role === 'student'
                ? ($dashboard ? route($dashboard) : url('/'))
                : route('staff.hybrid.results.index'),
        ]);
    }

    /**
     * Every final result for one student, grouped by term and session
     * (newest first), each with its own subject rows, total, grade and remark.
     */
    private function history(Collection $final): Collection
    {
        return $final
            ->groupBy(fn ($a) => $this->periodKey($a))
            ->map(function ($group, $key) {
                $rows = $group->map(fn ($a) => $this->score($a))
                    ->sortBy('subject')
                    ->values();

                $total   = $rows->sum('total');
                $max     = $rows->sum('max');
                $percent = $this->percent($total, $max);
                [$grade, $remark] = $this->grade($percent);

                return [
                    'key'     => $key,
                    'label'   => $this->periodLabel($group->first()),
                    'rows'    => $rows,
                    'total'   => $total,
                    'max'     => $max,
                    'percent' => $percent,
                    'grade'   => $grade,
                    'remark'  => $remark,
                ];
            })
            ->values();
    }

    /** Submitted attempts the current user is allowed to see. */
    private function visibleAttempts(): Builder
    {
        $role = $this->role();

        return HybridExamAttempt::query()
            ->whereNotNull('submitted_at')
            ->whereHas('paper', function ($paper) use ($role) {
                if ($role === 'staff') {
                    $paper->where('created_by', auth()->id());
                }
            })
            ->when($role === 'student', fn ($q) => $q->where('user_id', auth()->id()));
    }

    /** Graded attempts, plus submitted papers that need no manual marking. */
    private function onlyFinal(Builder $query): Builder
    {
        return $query->where(function ($final) {
            $final->where('status', 'graded')
                ->orWhere(function ($auto) {
                    $auto->whereIn('status', ['submitted', 'pending_grading'])
                        ->whereDoesntHave('paper.questions', fn ($q) => $q->whereIn('type', ['theory', 'practical']));
                });
        });
    }

    private function score(HybridExamAttempt $attempt): array
    {
        $questions = $attempt->paper->questions;

        // null means the paper has no questions of that type.
        $section = fn (string $type, $score) => $questions->contains('type', $type) ? (int) $score : null;

        $mcq       = $section('mcq', $attempt->mcq_score);
        $theory    = $section('theory', $attempt->theory_score);
        $practical = $section('practical', $attempt->practical_score);

        // Raw marks first, so the percentage and grade are always exact.
        $total   = (int) $mcq + (int) $theory + (int) $practical;
        $max     = (int) $questions->sum('marks');
        $percent = $this->percent($total, $max);

        return [
            'subject'   => $attempt->paper->subject,
            'title'     => $attempt->paper->title,
            'mcq'       => $this->scaled($mcq, $max),
            'theory'    => $this->scaled($theory, $max),
            'practical' => $this->scaled($practical, $max),
            'total'     => $this->scaled($total, $max),
            'max'       => self::OUT_OF !== null && $max > 0 ? self::OUT_OF : $max,
            'percent'   => $percent,
            'grade'     => $this->grade($percent)[0],
        ];
    }

    /** Convert a raw mark to the OUT_OF scale (one decimal place). */
    private function scaled(?int $value, int $max): int|float|null
    {
        if ($value === null || self::OUT_OF === null || $max <= 0) {
            return $value;
        }

        return round($value / $max * self::OUT_OF, 1);
    }

    private function percent(float $total, float $max): float
    {
        return $max > 0 ? round($total / $max * 100, 1) : 0.0;
    }

    private function grade(float $percent): array
    {
        foreach (self::SCALE as [$minimum, $grade, $remark]) {
            if ($percent >= $minimum) {
                return [$grade, $remark];
            }
        }

        return ['F', 'Fail'];
    }

    private function periodKey(HybridExamAttempt $attempt): string
    {
        return $attempt->paper->term . '|' . $attempt->paper->session;
    }

    private function periodLabel(HybridExamAttempt $attempt): string
    {
        return ucfirst((string) $attempt->paper->term) . ' Term, ' . $attempt->paper->session;
    }

    private function displayName(User $user): string
    {
        return $user->student?->full_name ?: ($user->name ?: 'Unknown student');
    }

    /** Student photo from the database, as a URL the browser can load. */
    private function photoUrl(User $user): ?string
    {
        $profile = $user->student;

        $path = collect([
            $profile?->photo,
            $profile?->passport,
            $profile?->passport_photo,
            $profile?->photo_path,
            $profile?->image,
            $profile?->avatar,
            $user->avatar,
        ])->first(fn ($value) => is_string($value) && trim($value) !== '');

        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', 'data:'])) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (is_file(public_path($path)) || Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        return Storage::disk('public')->url(Str::after($path, 'public/'));
    }

    private function role(): string
    {
        return strtolower((string) auth()->user()?->role?->name);
    }

    private function authorizeStaff(): void
    {
        abort_unless(in_array($this->role(), ['admin', 'staff'], true), 403);
    }
}