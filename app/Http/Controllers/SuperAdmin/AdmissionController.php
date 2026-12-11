<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\Audits;
use App\Models\Application;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * CHECK BEFORE USE: the status values below must match what your application form and
 * any existing approval code already write. If approving an application also sends an
 * email, creates a student record, etc., call that code from applyDecision().
 */
class AdmissionController extends Controller
{
    use Audits;

  public const PENDING  = 'submitted';
public const APPROVED = 'accepted';   // ← was 'approved' (not in enum)
public const DECLINED = 'rejected';  // ← already correct

    public const SORTS = ['newest' => 'Newest first', 'oldest' => 'Oldest first'];

    public function index(Request $request)
    {
        $applications = $this->filtered($request)->paginate(20)->withQueryString();

        $byStatus = Application::select('status', DB::raw('COUNT(*) as c'))
            ->groupBy('status')->pluck('c', 'status')->map(fn ($v) => (int) $v)->all();

        $total    = array_sum($byStatus);
        $pending  = $byStatus[self::PENDING] ?? 0;
        $approved = $byStatus[self::APPROVED] ?? 0;
        $declined = $byStatus[self::DECLINED] ?? 0;

        $oldest = Application::where('status', self::PENDING)->oldest()->take(5)->get();

        $counts = [
            'total'         => $total,
            'pending'       => $pending,
            'approved'      => $approved,
            'declined'      => $declined,
            'approval_rate' => ($approved + $declined) > 0 ? (int) round($approved / ($approved + $declined) * 100) : null,
            'new_7d'        => Application::where('created_at', '>=', now()->subDays(7))->count(),
            'new_30d'       => Application::where('created_at', '>=', now()->subDays(30))->count(),
            'prev_30d'      => Application::whereBetween('created_at', [now()->subDays(60), now()->subDays(30)])->count(),
            'oldest_days'   => $oldest->first()?->created_at ? (int) $oldest->first()->created_at->diffInDays(now()) : null,
        ];

        return view('superadmin.admissions.index', [
            'applications' => $applications,
            'byStatus'     => $byStatus,
            'counts'       => $counts,
            'oldest'       => $oldest,
            'trend'        => $this->dailyTrend(14),
            'statuses'     => Application::query()->whereNotNull('status')->distinct()->orderBy('status')->pluck('status'),
            'q'            => trim((string) $request->query('q', '')),
            'status'       => $request->query('status'),
            'from'         => $request->query('from'),
            'to'           => $request->query('to'),
            'sort'         => $request->query('sort', 'newest'),
        ]);
    }

    /** Approve, decline or reopen a single application. */
    public function decide(Request $request, Application $application)
    {
        $data = $request->validate(['decision' => 'required|in:approve,decline,reopen']);

        if (! $this->applyDecision($application, $data['decision'])) {
            return back()->with('error', $data['decision'] === 'reopen'
                ? 'Only decided applications can be reopened.'
                : 'That application has already been decided.');
        }

        $verb = ['approve' => 'approved', 'decline' => 'declined', 'reopen' => 'reopened'][$data['decision']];

        return back()->with('success', "Application {$application->reference} {$verb}.");
    }

    /** Approve or decline several pending applications at once. Applications already decided are skipped. */
    public function bulk(Request $request)
    {
        $data = $request->validate([
            'ids'      => 'required|array|min:1|max:200',
            'ids.*'    => 'integer|exists:applications,id',
            'decision' => 'required|in:approve,decline',
        ]);

        $done = 0;
        $skipped = 0;

        foreach (Application::whereIn('id', $data['ids'])->get() as $application) {
            $this->applyDecision($application, $data['decision']) ? $done++ : $skipped++;
        }

        if ($done === 0) {
            return back()->with('error', 'Nothing was changed. Those applications have already been decided.');
        }

        $verb = $data['decision'] === 'approve' ? 'Approved' : 'Declined';

        return back()->with('success', "{$verb} {$done} " . Str::plural('application', $done) . ($skipped ? " ({$skipped} skipped)." : '.'));
    }

    /** Download the current (filtered) list as CSV. */
    public function export(Request $request)
    {
        $query = $this->filtered($request);
        $safe  = fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : (string) $v; // stop spreadsheet formula injection

        return response()->streamDownload(function () use ($query, $safe) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Reference', 'Student', 'Parent email', 'Class', 'Status', 'Submitted']);

            $query->chunk(500, function ($rows) use ($out, $safe) {
                foreach ($rows as $a) {
                    fputcsv($out, [
                        $safe($a->reference),
                        $safe($a->student_full_name),
                        $safe($a->parent_email),
                        $safe($a->class_label),
                        $safe($a->status_label),
                        optional($a->created_at)->format('Y-m-d H:i'),
                    ]);
                }
            });

            fclose($out);
        }, 'gwiss-applications-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /* --------------------------------------------------------- */

    /** Returns false when the change isn't allowed from the application's current status. */
    private function applyDecision(Application $application, string $decision): bool
    {
        $pending = $application->status === self::PENDING;
        $decided = in_array($application->status, [self::APPROVED, self::DECLINED], true);

        if (in_array($decision, ['approve', 'decline'], true) && ! $pending) {
            return false;
        }
        if ($decision === 'reopen' && ! $decided) {
            return false;
        }

        $old = $application->status;
        $application->status = match ($decision) {
            'approve' => self::APPROVED,
            'decline' => self::DECLINED,
            'reopen'  => self::PENDING,
        };
        $application->save();

        // Plug in your existing approval side effects here (emails, student record, etc.).

        $this->audit($decision === 'reopen' ? 'reopened' : ($decision === 'approve' ? 'approved' : 'declined'),
            $application,
            ucfirst($decision) . " application {$application->reference}",
            ['from' => $old, 'to' => $application->status]);

        if (defined(DashboardController::class . '::ANALYTICS_CACHE_KEY')) {
            Cache::forget(DashboardController::ANALYTICS_CACHE_KEY);
        }

        return true;
    }

    private function filtered(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = $request->query('status');
        $sort   = $request->query('sort', 'newest');
        $from   = $this->date($request->query('from'));
        $to     = $this->date($request->query('to'));

        $table      = (new Application)->getTable();
        $hasStudent = Schema::hasColumn($table, 'student_full_name');

        return Application::query()
            ->when($q !== '', fn ($w) => $w->where(function ($x) use ($q, $hasStudent) {
                $x->where('reference', 'like', "%{$q}%")->orWhere('parent_email', 'like', "%{$q}%");
                if ($hasStudent) {
                    $x->orWhere('student_full_name', 'like', "%{$q}%");
                }
            }))
            ->when($status, fn ($w) => $w->where('status', $status))
            ->when($from, fn ($w) => $w->where('created_at', '>=', $from->startOfDay()))
            ->when($to, fn ($w) => $w->where('created_at', '<=', $to->endOfDay()))
            ->when($sort === 'oldest', fn ($w) => $w->oldest(), fn ($w) => $w->latest());
    }

    private function date($value): ?Carbon
    {
        try {
            return $value ? Carbon::parse($value) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** Applications received per day over the last N days. */
    private function dailyTrend(int $days): array
    {
        $from  = today()->subDays($days - 1);
        $byDay = Application::where('created_at', '>=', $from)->pluck('created_at')
            ->groupBy(fn ($d) => Carbon::parse($d)->format('Y-m-d'));

        $labels = $values = [];
        for ($i = 0; $i < $days; $i++) {
            $d = $from->copy()->addDays($i);
            $labels[] = $d->format('d M');
            $values[] = $byDay->get($d->format('Y-m-d'))?->count() ?? 0;
        }

        return compact('labels', 'values');
    }
    
    /** Show a single application in detail. */
public function show(Application $application)
{
    $application->loadMissing(['reviewer', 'entranceExam', 'student']);

    // Build a timeline of status changes from the activity log
    $timeline = \Spatie\Activitylog\Models\Activity::query()
        ->where('subject_type', Application::class)
        ->where('subject_id', $application->id)
        ->latest()
        ->limit(50)
        ->get();

    return view('superadmin.admissions.show', [
        'application' => $application,
        'timeline'    => $timeline,
    ]);
}
}