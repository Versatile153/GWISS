<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Imports\MidTermResultImport;
use App\Exports\MidTermTemplateExport;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Setting;
use App\Models\MidTermResult;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MidTermResultController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        return view('staff.results.midterm-import', compact('classes', 'subjects'));
    }

    public function downloadTemplate(Request $request)
    {
        $request->validate(['class_level' => 'required|string', 'subject_id' => 'required|exists:subjects,id']);
        $subject = Subject::findOrFail($request->subject_id);
        $session = Setting::get('current_session', '2026/2027');
        $term = Setting::get('current_term', 'First Term');

        return Excel::download(
            new MidTermTemplateExport($request->class_level, $subject->name, $session, $term), 
            "MidTerm_{$subject->name}_{$request->class_level}.xlsx"
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'class_level' => 'required|string',
            'subject_id'  => 'required|exists:subjects,id',
            'excel_file'  => 'required|mimes:xlsx,xls,csv|max:10240'
        ]);

        $subject = Subject::findOrFail($request->subject_id);
        $classModel = SchoolClass::where('name', $request->class_level)->first();
        
        $session = Setting::get('current_session', '2026/2027');
        $term = Setting::get('current_term', 'First Term');

        try {
            Excel::import(
                new MidTermResultImport($session, $term, $classModel->id, $subject->name), 
                $request->file('excel_file')
            );

            return back()->with('status', "Mid-Term results for {$subject->name} imported successfully!");
        } catch (\Throwable $e) {
            return back()->withErrors(['excel_file' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function viewResults(Request $request)
    {
        $classes = SchoolClass::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        
        $session = Setting::get('current_session', '2026/2027');
        $term = Setting::get('current_term', 'First Term');

        $classFilter = $request->query('class_level');
        $subjectFilter = $request->query('subject_id');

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

        // Group results by student_id
        $groupedResults = $query->get()->groupBy('student_id');

        return view('staff.results.midterm-view', compact(
            'classes', 'subjects', 'groupedResults', 'session', 'term', 'classFilter', 'subjectFilter'
        ));
    }

    public function printResult($studentId, Request $request)
    {
        $session = Setting::get('current_session', '2026/2027');
        $term = Setting::get('current_term', 'First Term');
        $classId = $request->query('class_id');

        $results = MidTermResult::with('student')
            ->where('student_id', $studentId)
            ->where('session', $session)
            ->where('term', $term)
            ->when($classId, fn($q) => $q->where('school_class_id', $classId))
            ->get();

        if ($results->isEmpty()) {
            return back()->withErrors(['error' => 'No results found for this student.']);
        }

        $student = $results->first()->student;
        $schoolClass = SchoolClass::find($classId);

        return view('staff.results.midterm-print', compact('results', 'student', 'schoolClass', 'session', 'term'));
    }
}