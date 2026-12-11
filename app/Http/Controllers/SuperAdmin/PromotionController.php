<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\StudentPromotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $classes  = SchoolClass::with('nextClass')
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        $class    = null;
        $students = collect();

        if ($request->filled('class_id')) {
            $class    = SchoolClass::with('nextClass')->findOrFail($request->class_id);
            $students = $class->students()->orderBy('name')->get();
        }

        return view('super_admin.promotions.index', compact('classes', 'class', 'students'));
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'from_class_id' => 'required|exists:school_classes,id',
        'to_class_id'   => 'nullable|exists:school_classes,id|different:from_class_id',
        'session'       => ['required', 'string', 'max:20', 'regex:/^\d{4}\/\d{4}$/'],
        'decisions'     => 'required|array|min:1',
        'decisions.*'   => 'in:promote,repeat,graduate,skip',
    ], [
        'session.regex' => 'The academic session must be in the format YYYY/YYYY (e.g. 2026/2027).',
    ]);

    $from = SchoolClass::findOrFail($data['from_class_id']);
    $to   = $data['to_class_id']
        ? SchoolClass::findOrFail($data['to_class_id'])
        : null;

    if (in_array('promote', $data['decisions'], true) && !$to) {
        return back()
            ->withInput()
            ->with('error', 'Select a destination class to promote students into.');
    }

    $counts = [
        'promoted'     => 0,
        'repeated'     => 0,
        'graduated'    => 0,
        'already_done' => 0,
    ];

    DB::transaction(function () use ($data, $from, $to, &$counts) {
        $enrolled = $from->students()->pluck('users.id')->all();

        foreach ($data['decisions'] as $userId => $decision) {
            $userId = (int) $userId;

            if ($decision === 'skip' || !in_array($userId, $enrolled, true)) {
                continue;
            }

            $logExists = StudentPromotion::where([
                'user_id'       => $userId,
                'from_class_id' => $from->id,
                'session'       => $data['session'],
            ])->exists();

            if ($logExists) {
                $counts['already_done']++;
                continue;
            }

            $action = match ($decision) {
                'promote'  => 'promoted',
                'repeat'   => 'repeated',
                'graduate' => 'graduated',
            };

            if ($decision === 'promote') {
                $from->students()->detach($userId);
                $to->students()->syncWithoutDetaching([$userId]);
            } elseif ($decision === 'graduate') {
                $from->students()->detach($userId);
            }

            StudentPromotion::create([
                'user_id'       => $userId,
                'from_class_id' => $from->id,
                'to_class_id'   => $decision === 'promote' ? $to->id : null,
                'session'       => $data['session'],
                'action'        => $action,
                'processed_by'  => auth('super_admin')->id(),
            ]);

            $counts[$action]++;
        }
    });

    $message = "Done: {$counts['promoted']} promoted, "
        . "{$counts['repeated']} repeating, "
        . "{$counts['graduated']} graduated"
        . ($counts['already_done']
            ? ", {$counts['already_done']} skipped (already processed)."
            : '.');

    return redirect()
        ->route('portal.admin.promotions.index', ['class_id' => $from->id])
        ->with('success', $message);
}

    public function history(Request $request)
    {
        $promotions = StudentPromotion::with(['student', 'fromClass', 'toClass'])
            ->when($request->session, fn ($q, $s) => $q->where('session', $s))
            ->latest()
            ->paginate(30);

        return view('super_admin.promotions.history', compact('promotions'));
    }
}