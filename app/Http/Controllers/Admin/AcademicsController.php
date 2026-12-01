<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicsController extends Controller
{
    /**
     * Academics overview page
     */
    public function index()
    {
        $stats = [
            'classes'   => SchoolClass::count(),
            'students'  => User::whereHas('role', fn($q) => $q->where('name', 'student'))->count(),
            'subjects'  => Score::distinct('subject')->count('subject'),
            'attendance_today' => Attendance::whereDate('date', today())->count(),
        ];

        $classes = SchoolClass::withCount('students')->orderBy('name')->take(10)->get();

        return view('admin.academics.index', compact('stats', 'classes'));
    }

    /**
     * List all classes with their teacher/subject assignments
     */
    public function classes()
    {
        $classes = SchoolClass::withCount('students')
            ->with('subjects')
            ->orderBy('name')
            ->get();

        // Every teacher/subject assignment, grouped by class id
        $assignments = DB::table('staff_classes')
            ->join('users', 'users.id', '=', 'staff_classes.user_id')
            ->select('staff_classes.school_class_id', 'staff_classes.user_id', 'staff_classes.subject', 'users.name')
            ->orderBy('users.name')
            ->orderBy('staff_classes.subject')
            ->get()
            ->groupBy('school_class_id');

        $staffMembers = User::whereHas('role', fn ($q) => $q->where('name', 'staff'))
            ->orderBy('name')
            ->get(['id', 'name']);

        // Fallback list for classes that have no subjects linked yet
        $allSubjects = \App\Models\Subject::orderBy('name')->pluck('name');

        return view('admin.academics.classes', compact('classes', 'assignments', 'staffMembers', 'allSubjects'));
    }

    /**
     * Create a new class
     */
    public function storeClass(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:50|unique:school_classes,name',
            'level' => 'required|in:JSS,SSS',
        ]);

        SchoolClass::create($data);

        return back()->with('status', 'Class created successfully.');
    }

    /**
     * Delete a class
     */
    public function destroyClass(SchoolClass $class)
    {
        $class->delete();
        return back()->with('status', 'Class deleted.');
    }

    /**
     * Assign a staff member to a class for a specific subject
     */
    public function assignStaff(Request $request, SchoolClass $class)
    {
        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'subject' => 'required|string|max:100|exists:subjects,name',
        ]);

        // Only users who really have the staff role can be assigned
        $isStaff = User::where('id', $data['user_id'])
            ->whereHas('role', fn ($q) => $q->where('name', 'staff'))
            ->exists();

        if (!$isStaff) {
            return back()->withErrors(['user_id' => 'Please choose a valid staff member.']);
        }

        $alreadyAssigned = DB::table('staff_classes')
            ->where('user_id', $data['user_id'])
            ->where('school_class_id', $class->id)
            ->where('subject', $data['subject'])
            ->exists();

        if ($alreadyAssigned) {
            return back()->withErrors(['subject' => 'That teacher already teaches ' . $data['subject'] . ' in ' . $class->name . '.']);
        }

        DB::table('staff_classes')->insert([
            'user_id'         => $data['user_id'],
            'school_class_id' => $class->id,
            'subject'         => $data['subject'],
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        $teacher = User::find($data['user_id']);

        return back()->with('status', $teacher->name . ' assigned to ' . $class->name . ' (' . $data['subject'] . ').');
    }

    /**
     * Remove a staff member from a class.
     * If ?subject= / a "subject" field is sent, only that subject is removed;
     * otherwise every subject the teacher has in this class is removed.
     */
    public function unassignStaff(Request $request, SchoolClass $class, User $user)
    {
        $query = DB::table('staff_classes')
            ->where('user_id', $user->id)
            ->where('school_class_id', $class->id);

        if ($request->filled('subject')) {
            $query->where('subject', $request->input('subject'));
        }

        $query->delete();

        return back()->with('status', $user->name . ' removed from ' . $class->name . '.');
    }

    /**
     * List subjects (derived from score entries)
     */
    public function subjects()
    {
        $subjects = \App\Models\Subject::orderBy('name')->get();

        // Add usage stats
        $subjects->each(function ($subject) {
            $subject->entries_count = \App\Models\Score::where('subject', $subject->name)->count();
            $subject->average_score = round((float) (\App\Models\Score::where('subject', $subject->name)->avg('total') ?? 0), 2);
            $subject->highest_score = (float) (\App\Models\Score::where('subject', $subject->name)->max('total') ?? 0);
        });

        return view('admin.academics.subjects', compact('subjects'));
    }

    public function storeSubject(Request $request)
    {
        $data = $request->validate([
            'name'   => 'required|string|max:100|unique:subjects,name',
            'code'   => 'nullable|string|max:20',
            'level'  => 'required|in:JSS,SSS,Both',
            'description' => 'nullable|string|max:500',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        \App\Models\Subject::create($data);

        return back()->with('status', 'Subject created successfully.');
    }

    public function updateSubject(Request $request, \App\Models\Subject $subject)
    {
        $data = $request->validate([
            'name'   => 'required|string|max:100|unique:subjects,name,' . $subject->id,
            'code'   => 'nullable|string|max:20',
            'level'  => 'required|in:JSS,SSS,Both',
            'description' => 'nullable|string|max:500',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        $subject->update($data);

        return back()->with('status', 'Subject updated successfully.');
    }

    public function destroySubject(\App\Models\Subject $subject)
    {
        // Detach from classes
        $subject->classes()->detach();

        // Delete subject (scores keep the name in the `subject` string column for history)
        $subject->delete();

        return back()->with('status', 'Subject deleted. Historical scores are preserved.');
    }

    /**
     * Timetable (placeholder — extend with a real table when ready)
     */
 public function timetable(Request $request)
{
    $classes = SchoolClass::orderBy('name')->get();
    $session = \App\Models\Setting::get('current_session', '2025/2026');
    $term = \App\Models\Setting::get('current_term', 'First');
    
    $classId = $request->query('class_id') ?: $classes->first()->id ?? null;
    $selectedClass = $classId ? SchoolClass::find($classId) : null;

    // Fetch all staff members from the staff table
    $staffMembers = \App\Models\Staff::orderBy('first_name')->get();

    $slots = collect();
    if ($classId) {
        $slots = \App\Models\Timetable::with(['subject', 'staff'])
            ->where('school_class_id', $classId)
            ->where('session', $session)
            ->where('term', $term)
            ->orderByRaw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday')")
            ->orderBy('start_time')
            ->get();
    }

    return view('admin.academics.timetable', compact('classes', 'slots', 'session', 'term', 'classId', 'selectedClass', 'staffMembers'));
}

// Approve a timetable slot
public function approveTimetable(\App\Models\Timetable $timetable)
{
    $timetable->update(['status' => 'approved']);
    return back()->with('status', 'Timetable slot approved successfully.');
}

// Delete a timetable slot
public function deleteTimetable(\App\Models\Timetable $timetable)
{
    $timetable->delete();
    return back()->with('status', 'Timetable slot deleted.');
}
public function updateTimetable(Request $request, \App\Models\Timetable $timetable)
{
    $request->validate([
        'staff_id'   => 'required|exists:staff,id', // Point to staff table
        'room'       => 'nullable|string|max:50',
    ]);

    $timetable->update([
        'staff_id'   => $request->staff_id,
        'room'       => $request->room,
    ]);

    return back()->with('status', 'Timetable slot updated.');
}

    /**
     * Legacy results route — redirects to the new Report Cards screen
     */
    public function results()
    {
        return redirect()->route('portal.admin.results.sheets');
    }

    /**
     * Attendance overview across all classes
     */
    public function attendance(Request $request)
    {
        $date = $request->query('date', today()->toDateString());

        $classes = SchoolClass::orderBy('name')->get();

        $records = Attendance::with(['student', 'schoolClass'])
            ->whereDate('date', $date)
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        $summary = [
            'present' => Attendance::whereDate('date', $date)->where('status', 'present')->count(),
            'absent'  => Attendance::whereDate('date', $date)->where('status', 'absent')->count(),
            'late'    => Attendance::whereDate('date', $date)->where('status', 'late')->count(),
            'excused' => Attendance::whereDate('date', $date)->where('status', 'excused')->count(),
        ];

        return view('admin.academics.attendance', compact('classes', 'records', 'summary', 'date'));
    }
    
    
    // Add a new timetable slot
public function storeTimetable(Request $request)
{
    $request->validate([
        'school_class_id' => 'required|exists:school_classes,id',
        'subject_id'      => 'required|exists:subjects,id',
        'staff_id'        => 'required|exists:staff,id',
        'session'         => 'required|string',
        'term'            => 'required|string',
        'day'             => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
        'start_time'      => 'required',
        'end_time'        => 'required|after:start_time',
        'room'            => 'nullable|string|max:50',
    ]);

    \App\Models\Timetable::create([
        'school_class_id' => $request->school_class_id,
        'subject_id'      => $request->subject_id,
        'staff_id'        => $request->staff_id,
        'session'         => $request->session,
        'term'            => $request->term,
        'day'             => $request->day,
        'start_time'      => $request->start_time,
        'end_time'        => $request->end_time,
        'room'            => $request->room,
        'status'          => 'approved', // Default new slots to approved
    ]);

    return back()->with('status', 'Timetable slot added successfully.');
}
}