<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SuperAdmin;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    /** Allowed values for the "prune older than" option. */
    public const PRUNE_DAYS = [30, 90, 180, 365];

    /* ---------------------------------------------------------
     | Export a person's logs as CSV (respects scope + event filters)
     | --------------------------------------------------------- */
    public function export(Request $request, string $kind, int $id)
    {
        $person = $this->resolve($kind, $id);
        $scope  = $request->query('scope') === 'on' ? 'on' : 'by';
        $event  = $request->query('event');

        $filename = 'activity-' . str($person->name)->slug() . "-{$scope}-" . now()->format('Ymd-His') . '.csv';
        $query    = $this->scoped($person, $scope, $event)->with('causer')->orderBy('id');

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
                        $a->properties?->toJson() ?? '',
                    ]));
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /* ---------------------------------------------------------
     | Delete one entry
     | --------------------------------------------------------- */
    public function destroy(Request $request, int $log)
    {
        $activity = Activity::findOrFail($log);
        $activity->delete();

        $this->audit($request, "Deleted activity log entry #{$log}");

        return back()->with('success', 'Log entry deleted.');
    }

    /* ---------------------------------------------------------
     | Delete the selected entries
     | --------------------------------------------------------- */
    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids'   => 'required|array|min:1|max:500',
            'ids.*' => 'integer',
        ]);

        $count = Activity::whereIn('id', $data['ids'])->delete();

        $this->audit($request, "Deleted {$count} activity log entries");

        return back()->with('success', "{$count} log " . str('entry')->plural($count) . ' deleted.');
    }

    /* ---------------------------------------------------------
     | Clear everything for one person (honours scope + event filter)
     | --------------------------------------------------------- */
    public function clear(Request $request, string $kind, int $id)
    {
        $person = $this->resolve($kind, $id);
        $scope  = $request->input('scope') === 'on' ? 'on' : 'by';
        $event  = $request->input('event');

        $count = $this->scoped($person, $scope, $event)->delete();

        $label = $scope === 'on' ? 'activity done to' : 'activity by';
        $this->audit($request, "Cleared {$count} log entries of {$label} {$person->name}" . ($event ? " (event: {$event})" : ''));

        return back()->with('success', "{$count} log " . str('entry')->plural($count) . " cleared for {$person->name}.");
    }

    /* ---------------------------------------------------------
     | Delete logs older than N days, across all accounts
     | --------------------------------------------------------- */
    public function prune(Request $request)
    {
        $data = $request->validate(['days' => ['required', 'integer', 'in:' . implode(',', self::PRUNE_DAYS)]]);

        $count = Activity::where('created_at', '<', now()->subDays($data['days']))->delete();

        $this->audit($request, "Pruned {$count} activity log entries older than {$data['days']} days");

        return back()->with('success', "{$count} log " . str('entry')->plural($count) . " older than {$data['days']} days deleted.");
    }

    /* --------------------------------------------------------- */

    private function resolve(string $kind, int $id)
    {
        abort_unless(in_array($kind, ['user', 'super-admin'], true), 404);

        return $kind === 'super-admin' ? SuperAdmin::findOrFail($id) : User::findOrFail($id);
    }

    private function scoped($person, string $scope, ?string $event)
    {
        $morph = $person->getMorphClass();
        $query = Activity::query();

        $scope === 'on'
            ? $query->where('subject_type', $morph)->where('subject_id', $person->id)
            : $query->where('causer_type', $morph)->where('causer_id', $person->id);

        return $query->when($event, fn ($q) => $q->where('event', $event));
    }

    /** Neutralise spreadsheet formula injection in exported cells. */
    private function csvSafe($value)
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }

    /** Leave a trace that logs were removed (deleting logs shouldn't be silent). */
    private function audit(Request $request, string $message): void
    {
        try {
            activity('activity-log')->causedBy(auth('super_admin')->user())->log($message);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}