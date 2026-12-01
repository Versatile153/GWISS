<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResultColumn;
use App\Models\ResultEntry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResultColumnController extends Controller
{
    public function index()
    {
        $columns = ResultColumn::ordered()->get();
        return view('admin.results.columns', compact('columns'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'key'           => [
                'required', 'string', 'max:50', 'regex:/^[a-z][a-z0-9_]*$/',
                'unique:result_columns,key',
            ],
            'label'         => 'required|string|max:100',
            'max_score'     => 'required|integer|min:1|max:1000',
            'is_calculated' => 'sometimes|boolean',
            'order'         => 'nullable|integer|min:0',
        ]);

        $data['is_calculated'] = (bool) ($data['is_calculated'] ?? false);

        // If no order given, put it at the end.
        if (!isset($data['order'])) {
            $data['order'] = (int) ResultColumn::max('order') + 1;
        }

        // A calculated column can't also be entered by hand — but
        // that's fine; the form controls this. Just keep the flag honest.

        ResultColumn::create($data);

        return back()->with('status', 'Column added.');
    }

    public function update(Request $request, ResultColumn $column)
    {
        $data = $request->validate([
            'label'         => 'required|string|max:100',
            'max_score'     => 'required|integer|min:1|max:1000',
            'is_calculated' => 'sometimes|boolean',
            'order'         => 'nullable|integer|min:0',
        ]);

        // Changing is_calculated on a column that already has data
        // is dangerous (the view uses it to decide editable vs computed).
        if (array_key_exists('is_calculated', $data)
            && (bool) $data['is_calculated'] !== (bool) $column->is_calculated
            && $this->columnHasData($column)) {
            return back()->withErrors([
                'is_calculated' => "Can't change 'calculated' flag on '{$column->key}' — it already has data.",
            ]);
        }

        $column->update($data);

        return back()->with('status', 'Column updated.');
    }

    public function destroy(ResultColumn $column)
    {
        if ($this->columnHasData($column)) {
            return back()->withErrors([
                'column' => "Can't delete '{$column->key}' — it still has score data. Remove the data first.",
            ]);
        }

        $column->delete();

        return back()->with('status', 'Column removed.');
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'order'   => 'required|array|min:1',
            'order.*' => 'integer|exists:result_columns,id',
        ]);

        // One query instead of one-per-row.
        $case = '';
        $ids  = [];
        foreach ($data['order'] as $i => $id) {
            $case .= "WHEN {$id} THEN {$i} ";
            $ids[] = $id;
        }
        $ids = implode(',', $ids);

        ResultColumn::whereIn('id', $data['order'])
            ->update(['order' => \DB::raw("CASE id {$case}END")]);

        return response()->json(['ok' => true, 'count' => count($data['order'])]);
    }

    /** Does any ResultEntry currently store a value for this column's key? */
    private function columnHasData(ResultColumn $column): bool
    {
        // JSON containment check — MySQL 5.7+ / SQLite 3.9+ / Postgres all support this.
        return ResultEntry::whereNotNull("scores->{$column->key}")->exists();
    }
}