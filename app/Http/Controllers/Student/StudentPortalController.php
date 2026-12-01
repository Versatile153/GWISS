<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Score;
use App\Models\Attendance;
use App\Models\Assignment;
use App\Models\ResultSheet;
use App\Models\ResultColumn;
use App\Models\SchoolClass;


class StudentPortalController extends Controller
{
    // Helper to get the logged-in student's class
    private function getStudentClass()
    {
        return Auth::user()->classes()->first();
    }

    // ==========================================
    // 1. RESULTS
    // ==========================================
    public function results()
    {
        $user = Auth::user();
        
        $sheets = ResultSheet::where('student_id', $user->id)
            ->orderBy('session', 'desc')
            ->orderBy('term', 'desc')
            ->get();

        // Fetch raw scores if a formal ResultSheet hasn't been generated yet
        $rawScores = Score::where('student_id', $user->id)
            ->orderBy('subject')
            ->get()
            ->groupBy('term');

        return view('student.results', compact('sheets', 'rawScores'));
    }

    // ==========================================
    // 2. TIMETABLE
    // ==========================================
   // app/Http/Controllers/Student/StudentPortalController.php

public function timetable()
{
    
    
    $class     = $this->getStudentClass();
    $className = $class->name ?? 'Your Class';

    // current session / term (same source as the staff Timetable Manager)
    $session = class_exists(\App\Models\Setting::class)
        ? \App\Models\Setting::get('current_session', '2026/2027') : '2026/2027';
    $term = class_exists(\App\Models\Setting::class)
        ? \App\Models\Setting::get('current_term', 'First Term') : 'First Term';

    // Real slots saved for this student's class
    $slots = $class
        ? \App\Models\Timetable::with(['subject', 'staff'])
            ->where('school_class_id', $class->id)
            ->forTerm($session, $term)
            ->orderByRaw("FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')")
            ->orderBy('start_time')
            ->get()
        : collect();

    // "08:00:00" (or a Carbon/DateTime value) -> "08:00"
    $hm = fn ($t) => \Carbon\Carbon::parse($t)->format('H:i');
    $rangeOf = fn ($s) => $hm($s->start_time) . ' - ' . $hm($s->end_time);

    // Columns: Monday-Friday, plus Saturday only if the class actually has Saturday lessons
    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
    if ($slots->contains('day', 'Saturday')) {
        $days[] = 'Saturday';
    }

    // Rows: every distinct time range, sorted by start time (not by day),
    // so the grid stays in order even if Monday is missing a period that Tuesday has.
    $times = $slots
        ->sortBy(fn ($s) => $hm($s->start_time) . '|' . $hm($s->end_time))
        ->map($rangeOf)
        ->unique()
        ->values()
        ->all();

    // Grid lookup: $grid[day][time range] = slot
    $grid = [];
    foreach ($slots as $s) {
        $grid[$s->day][$rangeOf($s)] = $s;
    }

    // "Today" strip
    $today      = now('Africa/Lagos')->format('l');
    $todaySlots = $slots->where('day', $today)->sortBy('start_time')->values();

    return view('student.timetable', compact(
        'class', 'className', 'session', 'term',
        'slots', 'days', 'times', 'grid', 'today', 'todaySlots'
    ));
}
    // ==========================================
    // 3. ASSIGNMENTS
    // ==========================================
    public function assignments()
    {
        $class = $this->getStudentClass();
        $className = $class ? $class->name : 'Your Class';

        // Fetch ALL assignments for the student's class (not just pending ones)
        $assignments = $class 
            ? Assignment::where('school_class_id', $class->id)->orderBy('due_date', 'asc')->get()
            : collect();

        // Count pending (future due date) assignments for the sidebar badge
        $pendingCount = $assignments->filter(function($a) {
            return \Carbon\Carbon::parse($a->due_date)->isFuture() || \Carbon\Carbon::parse($a->due_date)->isToday();
        })->count();

        return view('student.assignments', compact('assignments', 'className', 'pendingCount'));
    }

    // ==========================================
    // 4. ATTENDANCE
    // ==========================================
    public function attendance()
    {
        $user = Auth::user();
        $records = Attendance::where('student_id', $user->id)
            ->orderBy('date', 'desc')
            ->paginate(20);

        $total = Attendance::where('student_id', $user->id)->count();
        $present = Attendance::where('student_id', $user->id)->whereIn('status', ['present', 'late'])->count();
        $pct = $total > 0 ? round(($present / $total) * 100) : 100;

        return view('student.attendance', compact('records', 'total', 'present', 'pct'));
    }

    // ==========================================
    // 5. LIBRARY (RESOURCES)
    // ==========================================
      // ==========================================
    // 5. LIBRARY (RESOURCES)
    // ==========================================
    public function resources()
    {
        $user = Auth::user();
        
        // 1. Get the logged-in student's class directly from the pivot table
        $class = $user->classes()->first();
        $className = $class ? $class->name : 'No Class Assigned';
        $classId = $class ? $class->id : 0;

        // 2. Fetch resources directly using the class ID
        $resources = \App\Models\Resource::where('school_class_id', $classId)
            ->with('staff')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.resources', compact('resources', 'class', 'className'));
    }

    // ==========================================
    // 6. SCHOOL FEES
    // ==========================================
    public function fees()
    {
        return view('student.fees');
    }
    
        // ==========================================
    // 5. LIBRARY (RESOURCES)
    // ==========================================
   
   
/**
 * Print a single result sheet — students may only print their own.
 */
 public function printSheet(ResultSheet $sheet)
{
    abort_unless(
        (int) $sheet->student_id === (int) Auth::id(),
        403,
        'You can only print your own result sheet.'
    );

    // 'subject' is a COLUMN on ResultEntry, not a relation — do not eager-load it.
    $sheet->load(['student', 'schoolClass', 'entries']);

    $student = $sheet->student;

    // Entries keyed by subject name; Blade expects ->total and ->scores[key]
    $entries = $sheet->entries->mapWithKeys(function ($entry) {
        return [
            $entry->subject => (object) [
                'total'  => (float) $entry->total,
                'scores' => (array) ($entry->scores ?? []),   // already cast to array on the model
            ],
        ];
    });

    // Input columns = the keys present in the first entry's scores array.
    // (If you have a ResultColumn model that defines order/labels, swap this block.)
    $firstScores = $sheet->entries->first()?->scores ?? [];
    $inputColumns = collect(array_keys((array) $firstScores))
        ->map(fn ($k) => (object) [
            'key'   => $k,
            'label' => \Illuminate\Support\Str::headline($k),
        ]);

    // Class stats are already stored on each entry — no aggregation query needed.
    $classStats = $sheet->entries->mapWithKeys(function ($entry) {
        return [
            $entry->subject => [
                'highest' => $entry->highest_in_class,
                'lowest'  => $entry->lowest_in_class,
                'average' => $entry->average,
            ],
        ];
    })->all();

    // Attendance (optional — Blade handles nulls)
    $attendance = ['opened' => null, 'present' => null];
    if (class_exists(\App\Models\Attendance::class)) {
        $attendance['opened']  = \App\Models\Attendance::where('student_id', $sheet->student_id)->count() ?: null;
        $attendance['present'] = \App\Models\Attendance::where('student_id', $sheet->student_id)
            ->whereIn('status', ['present', 'late'])->count() ?: null;
    }

    return view('student.results.print', [
        'sheet'            => $sheet,
        'studentName'      => $student?->name ?? 'Student',
        'regNo'            => $student?->registration_number ?? $student?->id ?? '—',
        'gender'           => $sheet->gender ?? $student?->gender ?? 'N/A',
        'age'              => $student?->age ?? '—',
        'house'            => $student?->house ?? null,
        'photo'            => null,                       // fill in if you store avatars
        'entries'          => $entries,
        'inputColumns'     => $inputColumns,
        'classStats'       => $classStats,
        'teacherComment'   => $sheet->teacher_comment,
        'principalComment' => $sheet->principal_comment,
        'attendance'       => $attendance,
        'traits'           => [],
        'skills'           => [],
    ]);
}
}