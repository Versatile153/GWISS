<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MidTermResult;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Setting;
use Illuminate\Http\Request;

class MidTermAdminController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        
        $session = Setting::get('current_session', '2026/2027');
        $term = Setting::get('current_term', 'First Term');

        $classFilter = $request->query('class_level');
        $subjectFilter = $request->query('subject_id');

        // We group by student so the Admin sees one row per student
        $query = MidTermResult::with('student')->latest();

        if ($classFilter) {
            $classModel = SchoolClass::where('name', $classFilter)->first();
            if ($classModel) {
                $query->where('school_class_id', $classModel->id);
            }
        }

        if ($subjectFilter) {
            $subject = Subject::find($subjectFilter);
            if ($subject) {
                $query->where('subject', $subject->name);
            }
        }

        $groupedResults = $query->get()->groupBy('student_id');

        return view('admin.results.midterm.index', compact(
            'classes', 'subjects', 'groupedResults', 'session', 'term', 'classFilter', 'subjectFilter'
        ));
    }
    public function edit($studentId, Request $request)
    {
        $classId = $request->query('class_id');
        $session = Setting::get('current_session', '2026/2027');
        $term = Setting::get('current_term', 'First Term');

        $results = MidTermResult::with('student')
            ->where('student_id', $studentId)
            ->where('session', $session)
            ->where('term', $term)
            ->when($classId, fn($q) => $q->where('school_class_id', $classId))
            ->get();

        if ($results->isEmpty()) {
            return back()->withErrors(['error' => 'No results found.']);
        }

        $student = $results->first()->student;

        // PASS $studentId TO THE VIEW HERE
        return view('admin.results.midterm.edit', compact('results', 'student', 'classId', 'studentId'));
    }

       public function update(Request $request, $studentId)
    {
        // 1. Relaxed validation (max 100 instead of max 10)
        $request->validate([
            'scores' => 'required|array',
            'scores.*.tma' => 'nullable|numeric|min:0|max:100',
            'scores.*.cat_1' => 'nullable|numeric|min:0|max:100',
            'scores.*.cat_2' => 'nullable|numeric|min:0|max:100', // Added CAT 2
            'scores.*.exam' => 'nullable|numeric|min:0|max:100',  // Added Exam
        ]);

        foreach ($request->scores as $resultId => $data) {
            $result = MidTermResult::findOrFail($resultId);
            
            $tma = (float) ($data['tma'] ?? 0);
            $cat1 = (float) ($data['cat_1'] ?? 0);
            $cat2 = (float) ($data['cat_2'] ?? 0);
            $exam = (float) ($data['exam'] ?? 0);
            
            // Calculate Total (Assuming TMA + CAT 1 + CAT 2 + Exam)
            // If your TMA is out of 10 and CAT out of 10, adjust this math accordingly
            $total = $tma + $cat1 + $cat2 + $exam;

            // If total is 100, percentage is total. If max is different, adjust the divisor.
            $maxScore = 100; 
            $percentage = $maxScore > 0 ? round(($total / $maxScore) * 100, 1) : 0;

            $grade = 'F';
            if ($percentage >= 75) $grade = 'A';
            elseif ($percentage >= 60) $grade = 'B';
            elseif ($percentage >= 50) $grade = 'C';
            elseif ($percentage >= 40) $grade = 'D';

            $remark = match($grade) {
                'A' => 'Excellent', 'B' => 'Very Good',
                'C' => 'Good', 'D' => 'Fair', default => 'Fail',
            };

            $result->update([
                'tma' => $tma,
                'cat_1' => $cat1,
                // 'cat_2' => $cat2, // Uncomment if you added cat_2 to your database
                // 'exam' => $exam,  // Uncomment if you added exam to your database
                'total' => $total,
                'percentage' => $percentage,
                'grade' => $grade,
                'remarks' => $remark,
            ]);
        }

        return redirect()->route('portal.admin.results.midterm')
            ->with('status', 'Mid-Term results updated successfully.');
    }
    public function print($studentId, Request $request)
    {
        $classId = $request->query('class_id');
        $session = Setting::get('current_session', '2026/2027');
        $term = Setting::get('current_term', 'First Term');

        $results = MidTermResult::with('student')
            ->where('student_id', $studentId)
            ->where('session', $session)
            ->where('term', $term)
            ->when($classId, fn($q) => $q->where('school_class_id', $classId))
            ->get();

        if ($results->isEmpty()) {
            return back()->withErrors(['error' => 'No results found.']);
        }

        $student = $results->first()->student;
        $schoolClass = SchoolClass::find($classId);

        // We reuse the exact same print view we built for staff!
        return view('staff.results.midterm-print', compact('results', 'student', 'schoolClass', 'session', 'term'));
    }
}