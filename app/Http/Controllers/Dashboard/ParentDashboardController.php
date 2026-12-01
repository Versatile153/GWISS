<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Score;
use App\Models\Attendance;
use App\Models\Assignment;
use App\Models\User;
use App\Models\SchoolClass;

class ParentDashboardController extends Controller
{
    public function index()
    {
        $parent = Auth::user();
        
        // Get the parent's first child (for simplicity, assuming 1 child per parent for now)
        $child = $parent->children()->first();

        if (!$child) {
            return view('dashboard.parent-empty'); // We'll create a simple empty state view
        }

        // Get child's class
        $childClass = $child->classes()->first();
        $className = $childClass ? $childClass->name : 'No Class';
        $classId = $childClass ? $childClass->id : null;

        // 1. Calculate Average Score
        $scores = Score::where('student_id', $child->id)
            ->where('term', 'Third Term')
            ->where('session', '2025/2026')
            ->get();
        $avgScore = $scores->count() > 0 ? round($scores->avg('total'), 1) : 0;

        // 2. Calculate Attendance
        $attendanceQuery = Attendance::where('student_id', $child->id);
        $totalDays = $attendanceQuery->count();
        $presentDays = (clone $attendanceQuery)->whereIn('status', ['present', 'late'])->count();
        $attendancePct = $totalDays > 0 ? round(($presentDays / $totalDays) * 100) : 100;

        // 3. Pending Assignments
        $assignments = $classId 
            ? Assignment::where('school_class_id', $classId)
                ->where('due_date', '>=', now()->toDateString())
                ->orderBy('due_date', 'asc')
                ->take(3)
                ->get()
            : collect();

        // 4. Subject Averages (for the chart/list)
        $subjectAverages = $scores->groupBy('subject')->map(function ($subjectScores) {
            return round($subjectScores->avg('total'), 0);
        });

        $stats = [
            'avg_score' => $avgScore,
            'attendance_pct' => $attendancePct,
            'assignments_due' => $assignments->count(),
            'fees_outstanding' => '₦0', // Placeholder
        ];

        return view('dashboard.parent', compact(
            'parent',
            'child',
            'className',
            'stats', 
            'assignments', 
            'subjectAverages'
        ));
    }
}