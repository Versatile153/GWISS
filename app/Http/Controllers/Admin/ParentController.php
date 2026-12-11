<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParentModel;
use App\Models\SchoolClass;
use App\Models\Attendance;
use App\Models\Assignment;
use App\Models\ResultSheet;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ParentController extends Controller
{
    /* =====================================================
     |  Directory
     ===================================================== */

    public function index(Request $request)
    {
        $query = ParentModel::with(['user', 'students.user']);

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

        // 2. Class Filter (parents who have a child in the selected class)
        if ($request->filled('class')) {
            $query->whereHas('students', function ($q) use ($request) {
                $q->where('class_level', $request->class);
            });
        }

        // 3. Status Filter (Active / Pending / Suspended)
        if ($request->filled('status')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        $parents = $query->latest()->paginate(20)->withQueryString();

        // Stats (unfiltered totals)
        $stats = [
            'total'         => ParentModel::count(),
            'active'        => ParentModel::whereHas('user', fn($q) => $q->where('status', 'active'))->count(),
            'pending'       => ParentModel::whereHas('user', fn($q) => $q->where('status', 'pending'))->count(),
            'with_children' => ParentModel::has('students')->count(),
        ];

        // Dropdown options
        $classes = SchoolClass::orderBy('name')->pluck('name');

        return view('admin.parents.index', compact('parents', 'stats', 'classes'));
    }

    /* =====================================================
     |  Report letter
     ===================================================== */

    public function letter(ParentModel $parent)
    {
        // 1. Student IDs linked to this parent
        $studentIds = DB::table('parent_student')
            ->where('parent_id', $parent->id)
            ->pluck('student_id')
            ->toArray();

        // 2. Fetch the students
        $students = Student::whereIn('id', $studentIds)->get();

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
            $class = SchoolClass::where('name', $student->class_level)->first();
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
                ],
            ];
        }

        return view('admin.parents.letter', compact('parent', 'studentData'));
    }

    /* =====================================================
     |  Status actions
     ===================================================== */

    private function setStatus(ParentModel $parent, string $status): bool
    {
        if (! $parent->user) {
            return false;
        }

        $parent->user->update(['status' => $status]);

        return true;
    }

    public function approve(ParentModel $parent)
    {
        if (! $this->setStatus($parent, 'active')) {
            return back()->with('error', 'This parent has no user account to approve.');
        }

        return back()->with('success', "{$parent->full_name} has been approved.");
    }

    public function suspend(ParentModel $parent)
    {
        if (! $this->setStatus($parent, 'suspended')) {
            return back()->with('error', 'This parent has no user account.');
        }

        return back()->with('success', "{$parent->full_name} has been suspended.");
    }

    public function reactivate(ParentModel $parent)
    {
        if (! $this->setStatus($parent, 'active')) {
            return back()->with('error', 'This parent has no user account.');
        }

        return back()->with('success', "{$parent->full_name} has been reactivated.");
    }

    public function bulkApprove(Request $request)
    {
        $data = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:parents,id'],
        ]);

        $userIds = ParentModel::whereIn('id', $data['ids'])->pluck('user_id')->filter();

        $count = User::whereIn('id', $userIds)
            ->where('status', '!=', 'active')
            ->update(['status' => 'active']);

        return back()->with('success', "{$count} parent(s) approved.");
    }

    public function destroy(ParentModel $parent)
    {
        $name = $parent->full_name;

        DB::transaction(function () use ($parent) {
            $parent->students()->detach();
            $user = $parent->user;
            $parent->delete();
            $user?->delete(); // remove this line if you want to keep the login account
        });

        return redirect()->route('portal.admin.parents')->with('success', "{$name} was deleted.");
    }

    /* =====================================================
     |  Student linking
     ===================================================== */

    public function searchStudents(Request $request, ParentModel $parent)
    {
        $q = trim($request->query('q', ''));
        $linked = $parent->students()->pluck('students.id');

        $students = Student::with('user')
            ->whereNotIn('id', $linked)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('first_name', 'LIKE', "%{$q}%")
                      ->orWhere('last_name', 'LIKE', "%{$q}%")
                      ->orWhereHas('user', fn($u) => $u->where('name', 'LIKE', "%{$q}%"));
                });
            })
            ->orderBy('first_name')
            ->limit(15)
            ->get()
            ->map(fn($s) => [
                'id'    => $s->id,
                'name'  => trim(($s->first_name ?? '') . ' ' . ($s->last_name ?? '')) ?: ($s->user->name ?? 'Unnamed'),
                'class' => $s->class_level ?? 'No class',
            ]);

        return response()->json($students);
    }

    public function linkStudent(Request $request, ParentModel $parent)
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
        ]);

        $parent->students()->syncWithoutDetaching([$data['student_id']]);

        return back()->with('success', 'Student linked successfully.');
    }

    public function unlinkStudent(ParentModel $parent, Student $student)
    {
        $parent->students()->detach($student->id);

        return back()->with('success', 'Student unlinked.');
    }
}