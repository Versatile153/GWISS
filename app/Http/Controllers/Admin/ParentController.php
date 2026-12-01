<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParentModel;
use App\Models\SchoolClass;
use App\Models\Attendance;
use App\Models\Assignment;
use App\Models\ResultSheet;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    public function index(Request $request)
    {
        $query = ParentModel::with(['user', 'students.studentRecord']);

        // 1. Search Filter (Name, Email, or Phone)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('email', 'LIKE', "%{$search}%");
                  });
            });
        }

        // 2. Class Filter (Find parents who have a child in the selected class)
        if ($request->filled('class')) {
            $query->whereHas('students', function ($q) use ($request) {
                $q->where('class_level', $request->class);
            });
        }

        // 3. Status Filter (Active/Pending)
        if ($request->filled('status')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        $parents = $query->latest()->paginate(20)->withQueryString();

        // Stats (Unfiltered totals)
        $stats = [
            'total' => ParentModel::count(),
            'active' => ParentModel::whereHas('user', fn($q) => $q->where('status', 'active'))->count(),
            'with_children' => ParentModel::has('students')->count(),
        ];

        // Dropdown options
        $classes = SchoolClass::orderBy('name')->pluck('name');

        return view('admin.parents.index', compact('parents', 'stats', 'classes'));
    }

   public function letter(ParentModel $parent)
{
    // 1. Direct DB query to get the student IDs linked to this parent
    $studentIds = \DB::table('parent_student')
        ->where('parent_id', $parent->id)
        ->pluck('student_id')
        ->toArray();

    // 2. Fetch the students
    $students = \App\Models\Student::whereIn('id', $studentIds)->get();

    $studentData = [];

    foreach ($students as $student) {
        $userId = $student->user_id;

        // Results
        $latestResult = ResultSheet::where('student_id', $userId)
            ->orderByDesc('session')
            ->orderByDesc('term')
            ->first();

        // Attendance
        $totalDays = Attendance::where('student_id', $userId)->count();
        $presentDays = Attendance::where('student_id', $userId)
            ->whereIn('status', ['present', 'late'])
            ->count();
        $attendanceRate = $totalDays > 0 ? round(($presentDays / $totalDays) * 100) : 100;

        // Assignments (match by class name)
        $class = \App\Models\SchoolClass::where('name', $student->class_level)->first();
        $classId = $class ? $class->id : null;
        
        $pendingAssignments = 0;
        $totalAssignments = 0;
        if ($classId) {
            $pendingAssignments = Assignment::where('school_class_id', $classId)
                ->where('due_date', '>=', now())
                ->count();
            $totalAssignments = Assignment::where('school_class_id', $classId)->count();
        }

        $studentData[] = [
            'student' => $student,
            'result' => $latestResult,
            'attendance' => [
                'total' => $totalDays,
                'present' => $presentDays,
                'rate' => $attendanceRate,
            ],
            'assignments' => [
                'pending' => $pendingAssignments,
                'total' => $totalAssignments,
            ]
        ];
    }

    return view('admin.parents.letter', compact('parent', 'studentData'));
}
}