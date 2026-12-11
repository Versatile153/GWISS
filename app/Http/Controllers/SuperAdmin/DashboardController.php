<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\CbtAttempt;
use App\Models\ContactMessage;
use App\Models\EntranceExam;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Models\GradeBoundary;
use App\Models\HybridExamAnswer;
use App\Models\HybridExamAttempt;
use App\Models\HybridExamAuditLog;
use App\Models\HybridExamPaper;
use App\Models\HybridExamQuestion;
use App\Models\LessonPlan;
use App\Models\MidTermResult;
use App\Models\PageContent;
use App\Models\ParentModel;
use App\Models\Permission;
use App\Models\Resource;
use App\Models\ResultCard;
use App\Models\ResultCardView;
use App\Models\ResultEntry;
use App\Models\ResultSheet;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use App\Models\VideoResource;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    /** Shared with QuickActionController so a decision or a manual refresh clears the same cache. */
    public const ANALYTICS_CACHE_KEY = 'superadmin.analytics.v2';

    public function index()
    {
        // Live figures (cheap counts) for the headline strip.
        $stats = [
            'total_users'          => User::count(),
            'pending_applications' => Application::where('status', 'submitted')->count(),
            'exams_today'          => CbtAttempt::whereDate('created_at', today())->count(),
        ];

        // Heavier analytics are cached for a minute.
        $analytics = Cache::remember(self::ANALYTICS_CACHE_KEY, 60, fn () => $this->analytics());

        $recentActivity = Activity::with('causer')->latest()->take(10)->get();

        // Review queues are always live: the super admin decides on these straight from the dashboard.
        $queues = [
            'applications' => $this->safe(fn () => Application::where('status', 'submitted')->latest()->take(5)->get(), collect()),
            'videos'       => $this->safe(fn () => VideoResource::pending()->latest()->take(5)->get(), collect()),
        ];

        return view('superadmin.dashboard', compact('stats', 'analytics', 'recentActivity', 'queues'));
    }

    /* ---------------------------------------------------------
     | Analytics
     | --------------------------------------------------------- */

    private function analytics(): array
    {
        $s = fn (callable $fn, $default = 0) => $this->safe($fn, $default);

        /* ---------- People ---------- */
        $people = [
            'users'          => $s(fn () => User::count()),
            'students'       => $s(fn () => Student::count()),
            'staff'          => $s(fn () => Staff::count()),
            'parents'        => $s(fn () => ParentModel::count()),
            'new_30d'        => $s(fn () => User::where('created_at', '>=', now()->subDays(30))->count()),
            'active_7d'      => $s(fn () => User::where('last_login_at', '>=', now()->subDays(7))->count()),
            'never_logged'   => $s(fn () => User::whereNull('last_login_at')->count()),
            'by_role'        => $s(fn () => Role::withCount('users')->get()
                                    ->mapWithKeys(fn ($r) => [($r->label ?: ucfirst($r->name)) => (int) $r->users_count])->all(), []),
            'by_status'      => $s(fn () => $this->counts(User::query(), 'status'), []),
            'staff_by_dept'  => $s(fn () => $this->counts(Staff::query(), 'department'), []),
            'registrations'  => $s(fn () => $this->monthlyTrend(User::class, 'created_at', 6), ['labels' => [], 'values' => []]),
        ];

        /* ---------- Academics ---------- */
        $attendance = $s(fn () => $this->counts(Attendance::where('date', '>=', now()->subDays(30)->toDateString()), 'status'), []);
        $attendance = collect($attendance)->mapWithKeys(fn ($v, $k) => [strtolower((string) $k) => $v])->all();
        $attTotal   = array_sum($attendance);

        $academics = [
            'classes'          => $s(fn () => SchoolClass::count()),
            'subjects'         => $s(fn () => Subject::count()),
            'subjects_active'  => $s(fn () => Subject::active()->count()),
            'assignments'      => $s(fn () => Assignment::count()),
            'assignments_due'  => $s(fn () => Assignment::whereDate('due_date', '>=', today())->count()),
            'lesson_plans'     => $s(fn () => LessonPlan::count()),
            'lessons_by_status'=> $s(fn () => $this->counts(LessonPlan::query(), 'status'), []),
            'resources'        => $s(fn () => Resource::count()),
            'resources_by_type'=> $s(fn () => $this->counts(Resource::query(), 'file_type'), []),
            'class_sizes'      => $s(fn () => SchoolClass::withCount('students')->orderByDesc('students_count')->take(8)->get()
                                    ->pluck('students_count', 'name')->all(), []),
            'attendance'       => $attendance,
            'attendance_rate'  => $attTotal ? round(($attendance['present'] ?? 0) / $attTotal * 100, 1) : null,
            'attendance_total' => $attTotal,
        ];

        /* ---------- Exams ---------- */
        $hybridOpen = fn () => HybridExamPaper::where('status', 'published')
            ->where(fn ($q) => $q->whereNull('opens_at')->orWhere('opens_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('closes_at')->orWhere('closes_at', '>=', now()))
            ->count();

        $exams = [
            // Staff-authored exams
            'exams'             => $s(fn () => Exam::count()),
            'exams_by_status'   => $s(fn () => $this->counts(Exam::query(), 'status'), []),
            'exam_questions'    => $s(fn () => ExamQuestion::count()),
            'exam_attempts'     => $s(fn () => ExamAttempt::count()),
            'exam_completed'    => $s(fn () => ExamAttempt::whereNotNull('completed_at')->count()),
            'exam_avg_pct'      => $s(fn () => round((float) ExamAttempt::where('total_questions', '>', 0)
                                    ->avg(DB::raw('score * 100.0 / total_questions')), 1), null),
            // Hybrid papers
            'papers'            => $s(fn () => HybridExamPaper::count()),
            'papers_by_status'  => $s(fn () => $this->counts(HybridExamPaper::query(), 'status'), []),
            'papers_open'       => $s($hybridOpen),
            'paper_questions'   => $s(fn () => HybridExamQuestion::count()),
            'question_types'    => $s(fn () => $this->counts(HybridExamQuestion::query(), 'type'), []),
            'attempts'          => $s(fn () => HybridExamAttempt::count()),
            'attempts_today'    => $s(fn () => HybridExamAttempt::whereDate('created_at', today())->count()),
            'attempts_by_status'=> $s(fn () => $this->counts(HybridExamAttempt::query(), 'status'), []),
            'avg_total_score'   => $s(fn () => round((float) HybridExamAttempt::whereNotNull('total_score')->avg('total_score'), 1), null),
            'avg_minutes'       => $s(fn () => round((float) HybridExamAttempt::whereNotNull('time_spent_seconds')->avg('time_spent_seconds') / 60, 1), null),
            'flagged_answers'   => $s(fn () => HybridExamAnswer::where('is_flagged', true)->count()),
            'awaiting_grading'  => $s(fn () => HybridExamAnswer::whereNotNull('theory_answer')->whereNull('awarded_marks')->count()),
            'audit_events'      => $s(fn () => HybridExamAuditLog::select('event', DB::raw('COUNT(*) as c'))
                                    ->groupBy('event')->orderByDesc('c')->take(6)->pluck('c', 'event')->all(), []),
            // CBT + entrance
            'cbt_total'         => $s(fn () => CbtAttempt::count()),
            'cbt_trend'         => $s(fn () => $this->dailyTrend(CbtAttempt::class, 'created_at', 14), ['labels' => [], 'values' => []]),
            'entrance_exams'    => $s(fn () => EntranceExam::count()),
            'entrance_active'   => $s(fn () => EntranceExam::where('is_active', true)->count()),
            'entrance_upcoming' => $s(fn () => EntranceExam::where('exam_date', '>=', now())->count()),
            'applications'      => $s(fn () => Application::count()),
            'applications_by_status' => $s(fn () => $this->counts(Application::query(), 'status'), []),
        ];

        /* ---------- Results ---------- */
        $subjectAvg = $s(fn () => ResultEntry::select('subject', DB::raw('AVG(total) as a'))
            ->groupBy('subject')->orderByDesc('a')->get()
            ->mapWithKeys(fn ($r) => [$r->subject => round((float) $r->a, 1)])->all(), []);

        $results = [
            'sheets'         => $s(fn () => ResultSheet::count()),
            'entries'        => $s(fn () => ResultEntry::count()),
            'avg_total'      => $s(fn () => round((float) ResultEntry::avg('total'), 1), null),
            'grades'         => $s(fn () => $this->counts(ResultEntry::query(), 'grade'), []),
            'sources'        => $s(fn () => $this->counts(ResultEntry::query(), 'source'), []),
            'top_subjects'   => array_slice($subjectAvg, 0, 5, true),
            'low_subjects'   => array_slice(array_reverse($subjectAvg, true), 0, 5, true),
            'midterm'        => $s(fn () => MidTermResult::count()),
            'midterm_avg'    => $s(fn () => round((float) MidTermResult::avg('percentage'), 1), null),
            'midterm_grades' => $s(fn () => $this->counts(MidTermResult::query(), 'grade'), []),
            'cards'          => $s(fn () => ResultCard::count()),
            'cards_used'     => $s(fn () => ResultCard::where('used_count', '>', 0)->count()),
            'cards_exhausted'=> $s(fn () => ResultCard::whereColumn('used_count', '>=', 'max_uses')->count()),
            'cards_expired'  => $s(fn () => ResultCard::whereNotNull('expires_at')->where('expires_at', '<', now())->count()),
            'card_views'     => $s(fn () => ResultCardView::count()),
            'grade_bands'    => $s(fn () => GradeBoundary::count()),
        ];

        /* ---------- Content & communication ---------- */
        $labels = ContactMessage::DEPARTMENTS;
        $content = [
            'videos'         => $s(fn () => VideoResource::count()),
            'videos_status'  => $s(fn () => $this->counts(VideoResource::query(), 'status'), []),
            'videos_pending' => $s(fn () => VideoResource::pending()->count()),
            'videos_featured'=> $s(fn () => VideoResource::featured()->count()),
            'video_views'    => $s(fn () => (int) VideoResource::sum('views')),
            'video_likes'    => $s(fn () => (int) VideoResource::sum('likes')),
            'top_videos'     => $s(fn () => VideoResource::orderByDesc('views')->take(5)->get(['title', 'views', 'likes', 'status'])->toArray(), []),
            'messages'       => $s(fn () => ContactMessage::count()),
            'messages_unread'=> $s(fn () => ContactMessage::unread()->count()),
            'messages_dept'  => $s(fn () => collect($this->counts(ContactMessage::query(), 'department'))
                                    ->mapWithKeys(fn ($v, $k) => [$labels[$k] ?? ucfirst((string) $k) => $v])->all(), []),
            'pages_content'  => $s(fn () => PageContent::count()),
            'settings'       => $s(fn () => Setting::count()),
            'roles'          => $s(fn () => Role::count()),
            'permissions'    => $s(fn () => Permission::count()),
        ];

        /* ---------- Audit activity ---------- */
        $activity = [
            'total'    => $s(fn () => Activity::count()),
            'last_24h' => $s(fn () => Activity::where('created_at', '>=', now()->subDay())->count()),
            'by_event' => $s(fn () => $this->counts(Activity::where('created_at', '>=', now()->subDays(30)), 'event'), []),
            'by_model' => $s(fn () => Activity::select('subject_type', DB::raw('COUNT(*) as c'))
                                ->whereNotNull('subject_type')->groupBy('subject_type')->orderByDesc('c')->take(8)->get()
                                ->mapWithKeys(fn ($r) => [class_basename($r->subject_type) => (int) $r->c])->all(), []),
            'trend'    => $s(fn () => $this->dailyTrend(Activity::class, 'created_at', 14), ['labels' => [], 'values' => []]),
        ];

        /* ---------- Trends: this period against the one before ---------- */
        $attPrev = $s(fn () => $this->counts(Attendance::whereBetween('date', [
            now()->subDays(60)->toDateString(), now()->subDays(31)->toDateString(),
        ]), 'status'), []);
        $attPrev      = collect($attPrev)->mapWithKeys(fn ($v, $k) => [strtolower((string) $k) => $v])->all();
        $attPrevTotal = array_sum($attPrev);

        $trends = [
            'new_prev_30d'    => $s(fn () => User::whereBetween('created_at', [now()->subDays(60), now()->subDays(30)])->count()),
            'cbt_7d'          => $s(fn () => CbtAttempt::where('created_at', '>=', now()->subDays(7))->count()),
            'cbt_prev_7d'     => $s(fn () => CbtAttempt::whereBetween('created_at', [now()->subDays(14), now()->subDays(7)])->count()),
            'dormant_30d'     => $s(fn () => User::where(fn ($q) => $q->whereNull('last_login_at')
                                    ->orWhere('last_login_at', '<', now()->subDays(30)))->count()),
            'attendance_prev' => $attPrevTotal ? round(($attPrev['present'] ?? 0) / $attPrevTotal * 100, 1) : null,
            'attendance_weekly' => $s(fn () => $this->weeklyAttendance(8), ['labels' => [], 'values' => []]),
            'busy_hours'      => $s(fn () => $this->hourlyActivity(14), ['labels' => [], 'values' => []]),
            'top_actors'      => $s(fn () => Activity::select('causer_type', 'causer_id', DB::raw('COUNT(*) as c'))
                                    ->whereNotNull('causer_id')->where('created_at', '>=', now()->subDays(30))
                                    ->groupBy('causer_type', 'causer_id')->orderByDesc('c')->take(5)->get()
                                    ->mapWithKeys(fn ($r) => [($r->causer?->name ?? 'Account #' . $r->causer_id) => (int) $r->c])->all(), []),
        ];

        /* ---------- Needs attention ---------- */
        $pendingApps = $s(fn () => Application::where('status', 'submitted')->count());

        $attention = [
            ['label' => 'Applications awaiting review',    'value' => $pendingApps, 'route' => 'superadmin.admissions.index'],
            ['label' => 'Unread contact messages',         'value' => $content['messages_unread']],
            ['label' => 'Videos pending approval',         'value' => $content['videos_pending']],
            ['label' => 'Theory answers awaiting grading', 'value' => $exams['awaiting_grading']],
            ['label' => 'Flagged exam answers',            'value' => $exams['flagged_answers']],
            ['label' => 'Result cards expired',            'value' => $results['cards_expired']],
        ];

        $insights = $this->insights($people, $academics, $exams, $results, $content, $trends, (int) $pendingApps);

        return compact('people', 'academics', 'exams', 'results', 'content', 'activity', 'trends', 'insights', 'attention');
    }

    /* ---------------------------------------------------------
     | Plain-language readout of the numbers
     | --------------------------------------------------------- */

    private function insights(array $people, array $academics, array $exams, array $results, array $content, array $trends, int $pendingApps): array
    {
        $out = [];
        $pct = fn ($now, $prev) => $prev > 0 ? (int) round(($now - $prev) / $prev * 100) : null;
        $n   = fn ($v) => number_format((int) $v);

        if ($pendingApps > 0) {
            $out[] = ['tone' => 'warn', 'text' => $n($pendingApps) . ($pendingApps === 1 ? ' application is' : ' applications are') . ' waiting for a decision.'];
        }
        if (($exams['awaiting_grading'] ?? 0) > 0) {
            $out[] = ['tone' => 'warn', 'text' => $n($exams['awaiting_grading']) . ' theory answers are waiting for a grader.'];
        }
        if (($exams['flagged_answers'] ?? 0) > 0) {
            $out[] = ['tone' => 'warn', 'text' => $n($exams['flagged_answers']) . ' exam answers have been flagged for review.'];
        }
        if (($content['messages_unread'] ?? 0) > 0) {
            $out[] = ['tone' => 'warn', 'text' => $n($content['messages_unread']) . ' contact messages have not been read.'];
        }

        // Sign-ups against the previous 30 days
        $change = $pct($people['new_30d'], $trends['new_prev_30d']);
        if ($change !== null) {
            $out[] = [
                'tone' => $change >= 0 ? 'good' : 'info',
                'text' => 'New accounts: ' . $n($people['new_30d']) . ' in the last 30 days, ' . ($change >= 0 ? 'up ' : 'down ') . abs($change) . '% on the 30 days before.',
            ];
        } elseif ($people['new_30d'] > 0) {
            $out[] = ['tone' => 'good', 'text' => $n($people['new_30d']) . ' new accounts in the last 30 days, none in the 30 days before.'];
        }

        // Attendance movement
        if ($academics['attendance_rate'] !== null && $trends['attendance_prev'] !== null) {
            $pts = round($academics['attendance_rate'] - $trends['attendance_prev'], 1);
            $out[] = [
                'tone' => $pts <= -2 ? 'warn' : ($pts >= 0 ? 'good' : 'info'),
                'text' => 'Attendance is ' . $academics['attendance_rate'] . '%, '
                    . ($pts == 0 ? 'level with' : (abs($pts) . ' points ' . ($pts > 0 ? 'above' : 'below'))) . ' the previous 30 days.',
            ];
        }

        // Dormant accounts
        if (($people['users'] ?? 0) > 0 && ($trends['dormant_30d'] ?? 0) > 0) {
            $share = (int) round($trends['dormant_30d'] / $people['users'] * 100);
            $out[] = [
                'tone' => $share >= 30 ? 'warn' : 'info',
                'text' => $n($trends['dormant_30d']) . ' accounts (' . $share . '%) have not logged in for 30 days.',
            ];
        }

        // CBT week on week
        $cbt = $pct($trends['cbt_7d'], $trends['cbt_prev_7d']);
        if ($cbt !== null) {
            $out[] = ['tone' => 'info', 'text' => 'CBT attempts this week: ' . $n($trends['cbt_7d']) . ', ' . ($cbt >= 0 ? 'up ' : 'down ') . abs($cbt) . '% on last week.'];
        }

        // Subject spread
        $best  = array_key_first($results['top_subjects']);
        $worst = array_key_first($results['low_subjects']);
        if ($best !== null && $worst !== null && $best !== $worst) {
            $gap = round($results['top_subjects'][$best] - $results['low_subjects'][$worst], 1);
            $out[] = ['tone' => 'info', 'text' => "Strongest subject is {$best} (average {$results['top_subjects'][$best]}), weakest is {$worst} ({$results['low_subjects'][$worst]}): a gap of {$gap} points."];
        }

        $rank = ['warn' => 0, 'good' => 1, 'info' => 2];
        usort($out, fn ($a, $b) => $rank[$a['tone']] <=> $rank[$b['tone']]);

        return $out;
    }

    /* ---------------------------------------------------------
     | Helpers
     | --------------------------------------------------------- */

    /** Run a query; if a table/column is missing, log it and return a default instead of breaking the page. */
    private function safe(callable $fn, $default = 0)
    {
        try {
            return $fn();
        } catch (\Throwable $e) {
            report($e);
            return $default;
        }
    }

    /** SELECT col, COUNT(*) GROUP BY col → [value => count] */
    private function counts($query, string $column): array
    {
        return $query->select($column, DB::raw('COUNT(*) as c'))
            ->groupBy($column)
            ->orderByDesc('c')
            ->pluck('c', $column)
            ->map(fn ($v) => (int) $v)
            ->all();
    }

    private function dailyTrend(string $model, string $column, int $days): array
    {
        $from = today()->subDays($days - 1);

        $byDay = $model::query()->where($column, '>=', $from)->pluck($column)
            ->groupBy(fn ($d) => Carbon::parse($d)->format('Y-m-d'));

        $labels = $values = [];
        for ($i = 0; $i < $days; $i++) {
            $d = $from->copy()->addDays($i);
            $labels[] = $d->format('d M');
            $values[] = $byDay->get($d->format('Y-m-d'))?->count() ?? 0;
        }

        return compact('labels', 'values');
    }

    private function monthlyTrend(string $model, string $column, int $months): array
    {
        $from = now()->startOfMonth()->subMonths($months - 1);

        $byMonth = $model::query()->where($column, '>=', $from)->pluck($column)
            ->groupBy(fn ($d) => Carbon::parse($d)->format('Y-m'));

        $labels = $values = [];
        for ($i = 0; $i < $months; $i++) {
            $m = $from->copy()->addMonths($i);
            $labels[] = $m->format('M Y');
            $values[] = $byMonth->get($m->format('Y-m'))?->count() ?? 0;
        }

        return compact('labels', 'values');
    }

    /** Attendance rate (% present) for each of the last N weeks; null where no register was taken. */
    private function weeklyAttendance(int $weeks): array
    {
        $from = now()->startOfWeek()->subWeeks($weeks - 1);

        $byWeek = Attendance::where('date', '>=', $from->toDateString())->get(['date', 'status'])
            ->groupBy(fn ($r) => Carbon::parse($r->date)->startOfWeek()->format('Y-m-d'));

        $labels = $values = [];
        for ($i = 0; $i < $weeks; $i++) {
            $w    = $from->copy()->addWeeks($i);
            $rows = $byWeek->get($w->format('Y-m-d'), collect());
            $labels[] = $w->format('d M');
            $values[] = $rows->count()
                ? round($rows->filter(fn ($r) => strtolower((string) $r->status) === 'present')->count() / $rows->count() * 100, 1)
                : null;
        }

        return compact('labels', 'values');
    }

    /** Audit events by hour of day over the last N days: when the system is busiest. */
    private function hourlyActivity(int $days): array
    {
        $byHour = Activity::where('created_at', '>=', now()->subDays($days))->pluck('created_at')
            ->groupBy(fn ($d) => (int) Carbon::parse($d)->format('G'));

        $labels = $values = [];
        for ($h = 0; $h < 24; $h++) {
            $labels[] = sprintf('%02d:00', $h);
            $values[] = $byHour->get($h)?->count() ?? 0;
        }

        return compact('labels', 'values');
    }
}