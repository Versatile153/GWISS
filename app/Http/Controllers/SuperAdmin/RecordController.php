<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Spatie\Activitylog\Models\Activity;

/**
 * Read-only browser for every model registered in config/superadmin.php.
 */
class RecordController extends Controller
{
    public function index(Request $request, string $model)
    {
        $entry = $this->entry($model);
        $q     = trim((string) $request->query('q', ''));

        $query = $entry['class']::query();

        if ($q !== '' && ! empty($entry['search'])) {
            $query->where(function ($w) use ($entry, $q) {
                foreach ($entry['search'] as $col) {
                    $w->orWhere($col, 'like', "%{$q}%");
                }
            });
        }

        $rows    = $query->orderByDesc('id')->paginate(20)->withQueryString();
        $columns = $entry['columns'] ?: $this->guessColumns($rows->first());

        return view('superadmin.records.index', compact('entry', 'model', 'rows', 'columns', 'q'));
    }

    public function show(string $model, int $id)
    {
        $entry  = $this->entry($model);
        $record = $entry['class']::findOrFail($id);

        $attributes = Arr::except($record->attributesToArray(), config('superadmin.hidden_columns', []));

        // Mask secret-looking settings.
        if ($record instanceof Setting && preg_match(config('superadmin.masked_setting_pattern'), (string) $record->key)) {
            $attributes['value'] = '••••••••';
        }

        $history = Activity::where('subject_type', $record->getMorphClass())
            ->where('subject_id', $record->getKey())
            ->with('causer')
            ->latest()
            ->take(25)
            ->get();

        return view('superadmin.records.show', compact('entry', 'model', 'record', 'attributes', 'history'));
    }

    private function entry(string $model): array
    {
        $entry = config("superadmin.models.{$model}");
        abort_unless($entry, 404);

        return $entry + ['columns' => [], 'search' => []];
    }

    /** For models with no configured columns: first few short, non-hidden attributes of the first row. */
    private function guessColumns($first): array
    {
        if (! $first) {
            return ['id'];
        }

        $hidden = config('superadmin.hidden_columns', []);

        return collect($first->getAttributes())
            ->reject(fn ($v, $k) => in_array($k, $hidden, true) || (is_string($v) && strlen($v) > 80))
            ->keys()
            ->take(7)
            ->all();
    }
}