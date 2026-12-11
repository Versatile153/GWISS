<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    /** Attributes that must never be written back by a revert. */
    private const NEVER_REVERT = ['password', 'remember_token', 'two_factor_secret'];

    private function admin()
    {
        return auth('super_admin')->user();
    }

    /** Throws 403 unless the signed-in super admin holds the privilege. */
    private function allow(string $ability): void
    {
        Gate::forUser($this->admin())->authorize($ability);
    }

    private function can(string $ability): bool
    {
        return Gate::forUser($this->admin())->allows($ability);
    }

    private function filtered(Request $request): Builder
    {
        return Activity::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->query('q') . '%';
                $q->where(function ($w) use ($request, $term) {
                    $w->where('description', 'like', $term)
                      ->orWhere('subject_id', $request->query('q'))
                      ->orWhere('properties', 'like', $term);
                });
            })
            ->when($request->filled('event'), fn ($q) => $q->where('event', $request->query('event')))
            ->when($request->filled('subject'), fn ($q) => $q->where('subject_type', $request->query('subject')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->query('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->query('to')));
    }

    public function index(Request $request)
    {
        $this->allow('audit.view');

        $logs = $this->filtered($request)
            ->with(['causer', 'subject'])
            ->latest()
            ->paginate(50)
            ->withQueryString();

        return view('superadmin.audit.index', [
            'logs'     => $logs,
            'events'   => Activity::whereNotNull('event')->distinct()->orderBy('event')->pluck('event'),
            'subjects' => Activity::whereNotNull('subject_type')->distinct()->orderBy('subject_type')->pluck('subject_type'),
            'filters'  => $request->only(['q', 'event', 'subject', 'from', 'to']),
            'can'      => [
                'export' => $this->can('audit.export'),
                'revert' => $this->can('audit.revert'),
                'prune'  => $this->can('audit.prune'),
            ],
        ]);
    }

    public function show(Activity $activity)
    {
        $this->allow('audit.view');

        $activity->load(['causer', 'subject']);

        $new = collect($activity->properties->get('attributes', []));
        $old = collect($activity->properties->get('old', []));

        return view('superadmin.audit.show', [
            'log'       => $activity,
            'new'       => $new,
            'old'       => $old,
            'keys'      => $new->keys()->merge($old->keys())->unique()->values(),
            'canRevert' => $this->can('audit.revert') && $this->revertable($activity),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $this->allow('audit.export');

        $query = $this->filtered($request)->with('causer');

        activity()->causedBy($this->admin())->event('exported')
            ->withProperties(['filters' => $request->only(['q', 'event', 'subject', 'from', 'to'])])
            ->log('Exported audit log to CSV');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Timestamp', 'Actor', 'Actor email', 'Event', 'Model', 'Model ID', 'Description', 'Properties']);

            $query->chunkById(500, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, [
                        $r->id,
                        $r->created_at->toDateTimeString(),
                        $r->causer->name ?? 'System/Guest',
                        $r->causer->email ?? '',
                        $r->event,
                        class_basename((string) $r->subject_type),
                        $r->subject_id,
                        $r->description,
                        json_encode($r->properties),
                    ]);
                }
            });

            fclose($out);
        }, 'audit-log-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv']);
    }

    /** Roll a record back to the values it had before an "updated" change, or restore a soft-deleted record. */
    public function revert(Activity $activity)
    {
        $this->allow('audit.revert');

        // Restore a soft-deleted record
        if ($activity->event === 'deleted') {
            $class = $activity->subject_type;
            if ($class && class_exists($class) && in_array(SoftDeletes::class, class_uses_recursive($class), true)) {
                $record = $class::withTrashed()->find($activity->subject_id);
                if ($record && $record->trashed()) {
                    activity()->withoutLogs(fn () => $record->restore());
                    activity()->causedBy($this->admin())->performedOn($record)->event('restored')
                        ->withProperties(['source_activity_id' => $activity->id])
                        ->log("Restored record from change #{$activity->id}");

                    return back()->with('status', 'Record restored.');
                }
            }

            return back()->withErrors(['revert' => 'This record cannot be restored.']);
        }

        if (! $this->revertable($activity)) {
            return back()->withErrors(['revert' => 'This change cannot be reverted (record missing or no previous values were logged).']);
        }

        $subject = $activity->subject;
        $old     = collect($activity->properties->get('old', []))->except(self::NEVER_REVERT)->all();
        $before  = collect($subject->only(array_keys($old)))->all();

        activity()->withoutLogs(fn () => $subject->forceFill($old)->save());

        activity()->causedBy($this->admin())->performedOn($subject)->event('reverted')
            ->withProperties(['attributes' => $old, 'old' => $before, 'source_activity_id' => $activity->id])
            ->log("Reverted change #{$activity->id}");

        return back()->with('status', "Change #{$activity->id} was reverted.");
    }

    /** Permanently delete old log rows. The prune itself is logged. */
    public function prune(Request $request)
    {
        $this->allow('audit.prune');

        $data = $request->validate([
            'days'    => 'required|integer|min:30|max:3650',
            'confirm' => 'required|in:PRUNE',
        ]);

        $deleted = Activity::where('created_at', '<', now()->subDays($data['days']))->delete();

        activity()->causedBy($this->admin())->event('pruned')
            ->withProperties(['older_than_days' => (int) $data['days'], 'deleted' => $deleted])
            ->log("Pruned {$deleted} audit entries older than {$data['days']} days");

        return back()->with('status', "{$deleted} audit entries older than {$data['days']} days were deleted.");
    }

    private function revertable(Activity $activity): bool
    {
        return $activity->event === 'updated'
            && $activity->subject !== null
            && collect($activity->properties->get('old', []))->except(self::NEVER_REVERT)->isNotEmpty();
    }
}