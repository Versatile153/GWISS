<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Score;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function index(Request $request)
    {
        // ----- Filters -----
        $term    = $request->get('term');
        $session = $request->get('session');
        $class   = $request->get('class');   // school_classes.id
        $subject = $request->get('subject'); // subject name as stored in scores.subject

        // ----- Base query -----
        // `subject` is a plain column on scores, not a relationship,
        // so it must NOT be eager-loaded with with().
        $query = Score::query()
            ->with('student')
            ->when($term, fn ($q) => $q->where('term', $term))
            ->when($session, fn ($q) => $q->where('session', $session))
            ->when($subject, fn ($q) => $q->where('subject', $subject));

        // Filter by class: Score.student_id is users.id, so find the users whose
        // student record is in the chosen class (spaces and case ignored).
        if ($class) {
            $className = str_replace(' ', '', strtolower(SchoolClass::find($class)?->name ?? ''));

            $userIds = User::whereHas('studentRecord', function ($q) use ($className) {
                $q->whereRaw("LOWER(REPLACE(TRIM(class_level), ' ', '')) = ?", [$className]);
            })->pluck('id');

            $query->whereIn('student_id', $userIds);
        }

        $scores = $query->orderBy('student_id')
            ->orderBy('term')
            ->orderBy('subject')
            ->paginate(50)
            ->withQueryString();

        // ----- Stats (unfiltered totals for the summary tiles) -----
        $stats = [
            'total'    => Score::count(),
            'students' => Score::distinct('student_id')->count('student_id'),
            'subjects' => Score::distinct('subject')->count('subject'),
            'avg'      => round((float) Score::avg('total'), 2),
        ];

        // ----- Filter options -----
        $classes  = SchoolClass::orderBy('name')->get();
        $subjects = Score::query()->select('subject')->distinct()->orderBy('subject')->pluck('subject');
        $terms    = Score::query()->select('term')->distinct()->orderBy('term')->pluck('term');
        $sessions = Score::query()->select('session')->distinct()->orderByDesc('session')->pluck('session');

        return view('admin.scores.index', compact(
            'scores', 'stats', 'classes', 'subjects', 'terms', 'sessions',
            'term', 'session', 'class', 'subject'
        ));
    }

    public function show(Score $score)
    {
        // `subject` is a column, not a relationship, so only load the student.
        $score->load('student');

        return view('admin.scores.show', compact('score'));
    }
}