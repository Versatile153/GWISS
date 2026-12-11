<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Score;
use App\Models\SchoolClass;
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
        // scores.student_id is a students.id, so load the student profile
        // (and its user account for the email fallback).
        // `subject` is a plain column on scores, not a relationship.
        $query = Score::query()
            ->with(['studentProfile.user', 'schoolClass'])
            ->when($term, fn ($q) => $q->where('term', $term))
            ->when($session, fn ($q) => $q->where('session', $session))
            ->when($subject, fn ($q) => $q->where('subject', $subject))
            ->when($class, fn ($q) => $q->where('school_class_id', $class));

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
        $score->load(['studentProfile.user', 'schoolClass']);

        return view('admin.scores.show', compact('score'));
    }
}