<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SuperAdmin;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    /** Allowed values for the "prune older than" option. */
    public const PRUNE_DAYS = [30, 90, 180, 365];

    /** Event filters offered when pruning ('' = every event). */
    public const PRUNE_EVENTS = [
        ''        => 'All events',
        'request' => 'Page requests only',
        'login'   => 'Sign-ins only',
        'logout'  => 'Sign-outs only',
    ];

    /** Trace entries written by this controller. They can never be deleted from the UI. */
    private const PROTECTED_LOG = 'activity-log';

    /* ---------------------------------------------------------
     | Privileges (see config/superadmin.php => audit_roles)
     | --------------------------------------------------------- */
    private function allow(string $ability): void
    {
        Gate::forUser(auth('super_admin')->user())->authorize($ability);
    }

    /* ---------------------------------------------------------
     | One entry as JSON (for the "View" modal)
     | --------------------------------------------------------- */
    public function show(int $log)
    {
        $this->allow('audit.view');

        $a = Activity::with('causer')->findOrFail($log);

        return response()->json([
            'id'          => $a->id,
            'date'        => $a->created_at?->format('d M Y, H:i:s'),
            'log'         => $a->log_name,
            'event'       => $a->event,
            'description' => $a->description,
            'actor'       => $a->causer?->name ?? 'System',
            'subject'     => $a->subject_type ? class_basename($a->subject_type) . ' #' . $a->subject_id : null,
            'properties'  => $this->mask($a->properties?->toArray() ?? []),
            'protected'   => $a->log_name === self::PROTECTED_LOG,
        ]);
    }

    /* ---------------------------------------------------------
     | Export a person's logs as CSV (scope + event + date range)
     | --------------------------------------------------------- */
    public function export(Request $request, string $kind, int $id)
    {
        $this->allow('audit.export');

        $person = $this->resolve($kind, $id);
        $scope  = $request->query('scope') === 'on' ? 'on' : 'by';
        $event  = $request->query('event');

        $query = $this->scoped($person, $scope, $event, $request->query('from'), $request->query('to'))
            ->with('causer')->orderBy('id');

        $this->audit($request, "Exported activity of {$person->name} ({$scope}) to CSV");

        return $this->streamCsv($query, 'activity-' . str($person->name)->slug() . "-{$scope}-" . now()->format('Ymd-His') . '.csv');
    }

    /* ---------------------------------------------------------
     | Export every account's logs (event + date range + search)
     | --------------------------------------------------------- */
    public function exportAll(Request $request)
    {
        $this->allow('audit.export');

        $query = Activity::query()
            ->when($request->filled('event'), fn ($q) => $q->where('event', $request->query('event')))
            ->when($request->filled('q'), fn ($q) => $q->where('description', 'like', '%' . $request->query('q') . '%'))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->query('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->query('to')))
            ->with('causer')->orderBy('id');

        $this->audit($request, 'Exported the full activity log to CSV');

        return $this->streamCsv($query, 'activity-all-' . now()->format('Ymd-His') . '.csv');
    }

    /* ---------------------------------------------------------
     | Delete one entry
     | --------------------------------------------------------- */
    public function destroy(Request $request, int $log)
    {
        $this->allow('audit.delete');

        // 404s for protected trace entries
        $activity = $this->deletable()->findOrFail($log);
        $activity->delete();

        $this->audit($request, "Deleted activity log entry #{$log}");

        return back()->with('success', 'Log entry deleted.');
    }

    /* ---------------------------------------------------------
     | Delete the selected entries
     | --------------------------------------------------------- */
    public function bulkDestroy(Request $request)
    {
        $this->allow('audit.delete');

        $data = $request->validate([
            'ids'   => 'required|array|min:1|max:500',
            'ids.*' => 'integer',
        ]);

        $count   = $this->deletable()->whereIn('id', $data['ids'])->delete();
        $skipped = count($data['ids']) - $count;

        $this->audit($request, "Deleted {$count} activity log entries");

        $msg = "{$count} log " . str('entry')->plural($count) . ' deleted.';
        if ($skipped > 0) {
            $msg .= " {$skipped} protected or missing " . str('entry')->plural($skipped) . ' skipped.';
        }

        return back()->with('success', $msg);
    }

    /* ---------------------------------------------------------
     | Clear a person's logs (scope + event + optional date range)
     | --------------------------------------------------------- */
    public function clear(Request $request, string $kind, int $id)
    {
        $this->allow('audit.delete');

        $person = $this->resolve($kind, $id);

        // Nobody clears their own trail
        $me = auth('super_admin')->user();
        if ($kind === 'super-admin' && $me && (int) $me->id === (int) $person->id) {
            return back()->with('error', 'You cannot clear your own activity log.');
        }

        $scope = $request->input('scope') === 'on' ? 'on' : 'by';
        $event = $request->input('event');
        $from  = $request->input('from');
        $to    = $request->input('to');

        $count = $this->scoped($person, $scope, $event, $from, $to, forDelete: true)->delete();

        $label = $scope === 'on' ? 'activity done to' : 'activity by';
        $extra = collect([
            $event ? "event: {$event}" : null,
            $from  ? "from {$from}" : null,
            $to    ? "to {$to}" : null,
        ])->filter()->implode(', ');

        $this->audit($request, "Cleared {$count} log entries of {$label} {$person->name}" . ($extra ? " ({$extra})" : ''));

        return back()->with('success', "{$count} log " . str('entry')->plural($count) . " cleared for {$person->name}.");
    }

    /* ---------------------------------------------------------
     | Delete logs older than N days, across all accounts
     | (optionally only one kind of event, e.g. noisy page requests)
     | --------------------------------------------------------- */
    public function prune(Request $request)
    {
        $this->allow('audit.prune');

        $data = $request->validate([
            'days'  => ['required', 'integer', 'in:' . implode(',', self::PRUNE_DAYS)],
            'event' => ['nullable', Rule::in(array_keys(self::PRUNE_EVENTS))],
        ]);

        $count = $this->deletable()
            ->where('created_at', '<', now()->subDays($data['days']))
            ->when(! empty($data['event']), fn ($q) => $q->where('event', $data['event']))
            ->delete();

        $what = empty($data['event']) ? 'activity log entries' : strtolower(self::PRUNE_EVENTS[$data['event']]) . ' entries';
        $this->audit($request, "Pruned {$count} {$what} older than {$data['days']} days");

        return back()->with('success', "{$count} log " . str('entry')->plural($count) . " older than {$data['days']} days deleted.");
    }

    /* --------------------------------------------------------- */

    private function resolve(string $kind, int $id)
    {
        abort_unless(in_array($kind, ['user', 'super-admin'], true), 404);

        return $kind === 'super-admin' ? SuperAdmin::findOrFail($id) : User::findOrFail($id);
    }

    /** Everything except the protected trace entries. */
    private function deletable(): Builder
    {
        return Activity::query()->where(function ($q) {
            $q->whereNull('log_name')->orWhere('log_name', '!=', self::PROTECTED_LOG);
        });
    }

    private function scoped($person, string $scope, ?string $event, ?string $from = null, ?string $to = null, bool $forDelete = false): Builder
    {
        $morph = $person->getMorphClass();
        $query = $forDelete ? $this->deletable() : Activity::query();

        $scope === 'on'
            ? $query->where('subject_type', $morph)->where('subject_id', $person->id)
            : $query->where('causer_type', $morph)->where('causer_id', $person->id);

        return $query
            ->when($event, fn ($q) => $q->where('event', $event))
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to));
    }

    private function streamCsv(Builder $query, string $filename)
    {
        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads it correctly
            fputcsv($out, ['ID', 'Date', 'Log', 'Event', 'Description', 'Done by', 'Subject type', 'Subject ID', 'Properties']);

            $query->chunkById(500, function ($rows) use ($out) {
                foreach ($rows as $a) {
                    fputcsv($out, array_map([$this, 'csvSafe'], [
                        $a->id,
                        $a->created_at?->format('Y-m-d H:i:s'),
                        $a->log_name,
                        $a->event,
                        $a->description,
                        $a->causer?->name ?? 'System',
                        $a->subject_type ? class_basename($a->subject_type) : '',
                        $a->subject_id,
                        json_encode($this->mask($a->properties?->toArray() ?? [])),
                    ]));
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Hide sensitive attributes (config/superadmin.php => hidden_columns) wherever they appear in a payload. */
    private function mask($data)
    {
        if (! is_array($data)) {
            return $data;
        }

        $hidden = config('superadmin.hidden_columns', []);

        foreach ($data as $k => $v) {
            $data[$k] = in_array($k, $hidden, true) ? '••••••' : $this->mask($v);
        }

        return $data;
    }

    /** Neutralise spreadsheet formula injection in exported cells. */
    private function csvSafe($value)
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }

    /** Leave a trace of exports and removals (never silent, never deletable). */
    private function audit(Request $request, string $message): void
    {
        try {
            activity(self::PROTECTED_LOG)->causedBy(auth('super_admin')->user())->log($message);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}