<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Term;
use App\Models\Classroom;
use App\Models\Curriculum;
use App\Models\Result;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

use App\Models\Assignment;
use App\Models\Event;

class StudentDashboardController extends Controller
{
 public function index()
    {
        $student = Auth::guard('student')->user();

        // Fetch recent results with filters
        $results = Result::where('student_id', $student->id)
            ->when(request('class_id'), function ($query) {
                return $query->where('classroom_id', request('class_id'));
            })
            ->when(request('term_id'), function ($query) {
                return $query->where('term_id', request('term_id'));
            })
            ->with(['subject', 'term', 'classroom'])
            ->latest()
            ->take(5)
            ->get();

        // Fetch assignments for the student's classroom
        $assignments = Assignment::where('classroom_id', $student->classroom_id)
            ->where('due_date', '>=', now())
            ->latest()
            ->take(5)
            ->get();

        // Fetch curriculum items, with fallback if no subject matches
        $subjects = $results->pluck('subject.name')->filter()->unique()->map(function ($subject) {
            return trim(strtolower($subject));
        })->toArray();

        $curriculumItems = Curriculum::whereIn(\DB::raw('LOWER(subject)'), $subjects)
            ->latest()
            ->take(5)
            ->get();

        // Fallback: If no curriculum items match subjects, fetch recent ones
        if ($curriculumItems->isEmpty()) {
            $curriculumItems = Curriculum::latest()->take(5)->get();
        }

        // Fetch events
        $events = Event::where('event_date', '>=', now())
            ->latest()
            ->take(5)
            ->get();

        // Pending assignments count for the student's classroom
        $pendingAssignmentsCount = Assignment::where('classroom_id', $student->classroom_id)
            ->where('due_date', '>=', now())
            ->where('status', 'pending')
            ->count();

        // Average grade
        $averageGrade = Result::where('student_id', $student->id)
            ->avg('total_score') ?? 0;

        $completedModules = 0; // Placeholder for e-learning modules

        // Current term and year
        $currentTerm = Term::where('is_active', true)->first()->name ?? 'First Term';
        $currentYear = now()->year;

        $term = Term::where('name', $currentTerm)->first();
        $termId = $term ? $term->id : 0;

        // Grade data for chart
        $gradeResults = Result::where('student_id', $student->id)
            ->where('term_id', $termId)
            ->whereYear('created_at', $currentYear)
            ->with('subject')
            ->get();

        $gradeData = $gradeResults->pluck('total_score')->toArray();
        $subjects = $gradeResults->whereNotNull('subject')->pluck('subject.name')->filter()->unique()->toArray();

        // Classrooms and terms
        $classrooms = Classroom::whereIn('id', $student->results()->pluck('classroom_id')->unique())->get();
        $terms = Term::whereIn('id', $student->results()->pluck('term_id')->unique())->get();

        return view('student.dashboard', compact(
            'results',
            'assignments',
            'curriculumItems',
            'events',
            'pendingAssignmentsCount',
            'averageGrade',
            'completedModules',
            'currentTerm',
            'currentYear',
            'gradeData',
            'subjects',
            'classrooms',
            'terms'
        ));
    }
    public function profile()
    {
        $student = auth()->user();
        return view('student.profile', compact('student'));
    }

    public function results()
    {
        // Get the authenticated student
        $student = auth()->user();

        // Get filter parameters from the request
        $termId = request()->query('term_id');
        $classId = request()->query('class_id');

        // Fetch results for the student, with optional term and class filters
        $resultsQuery = $student->results()->with(['subject', 'classroom', 'term']);
        
        if ($termId) {
            $resultsQuery->where('term_id', $termId);
        }

        if ($classId) {
            $resultsQuery->where('classroom_id', $classId);
        }

        $results = $resultsQuery->get();

        // Fetch all terms and classrooms for the filter dropdowns
        $terms = Term::all();
        $classrooms = Classroom::all();

        // Count total results for the student
        $resultCount = $student->results()->count();

        return view('student.results', compact('results', 'terms', 'classrooms', 'resultCount'));
    }

    public function showResult($resultId, $termId, $classroomId)
    {
        $result = Result::where('id', $resultId)
            ->where('student_id', auth()->id())
            ->where('term_id', $termId)
            ->where('classroom_id', $classroomId)
            ->with(['subject', 'term', 'classroom'])
            ->firstOrFail();

        return view('student.results.show', compact('result'));
    }

    public function downloadResult($resultId, $termId, $classroomId)
    {
        $result = Result::where('id', $resultId)
            ->where('student_id', auth()->id())
            ->where('term_id', $termId)
            ->where('classroom_id', $classroomId)
            ->with(['subject', 'term', 'classroom', 'student'])
            ->firstOrFail();

        $pdf = Pdf::loadView('student.results.pdf', compact('result'));
        return $pdf->download('result_' . auth()->user()->reg_no . '_' . $termId . '.pdf');
    }

    public function eLearning()
    {
        // Placeholder for e-learning content
        return view('student.e-learning');
    }

    public function assignments()
    {
        // Placeholder for assignments content
        return view('student.assignments');
    }

    

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}