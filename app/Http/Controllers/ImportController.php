<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Classroom;
use App\Imports\StudentsImport;
use App\Imports\ResultsImport;
    use App\Models\Student;
use App\Models\Term;
use App\Models\Result;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    /**
     * Show the student/result import form with subject and class dropdowns.
     */
    public function showForms()
    {
        $subjects = Subject::all();
        $classes = Classroom::all(); // Cleaner than using \App\Models\...

        return view('student', compact('subjects', 'classes'));
    }
    
      public function showadmin()
    {
       
   $subjects = Subject::all();
        $classes = Classroom::all(); // Cleaner than using \App\Models\...
  $terms = Term::all();
        return view('teacher.admin', compact('subjects', 'classes','terms'));
    }
    
    
    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'reg_no' => 'required|string|unique:students,reg_no',
            'name' => 'required|string|max:255',
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        Student::create($validated);

        return redirect()->route('teacher.admin')->with('success', 'Student added successfully.');
    }

    /**
     * Import students from uploaded Excel file.
     */
 public function importStudents(Request $request)
{
    $request->validate([
        'students_excel' => 'required|file|mimes:xlsx,xls',
        'classroom_id' => 'required|exists:classrooms,id',
    ]);

    try {
        Excel::import(new StudentsImport($request->classroom_id), $request->file('students_excel'));
        return back()->with('successivadualce', 'Students imported successfully! Check logs for any skipped rows (duplicates).');
    } catch (\Exception $e) {
        \Log::error('Student import failed: ' . $e->getMessage(), [
            'classroom_id' => $request->classroom_id,
            'file' => $request->file('students_excel')->getClientOriginalName(),
        ]);
        return back()->with('error', 'Failed to import students. Please check the file and try again.');
    }
}

    /**
     * Import results for a subject and class from uploaded Excel file.
     */
public function importResults(Request $request)
{
    try {
        $request->validate([
            'results_excel' => 'required|file|mimes:xlsx,xls,csv',
            'subject_id' => 'required|exists:subjects,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'term_id' => 'required|exists:terms,id',
        ]);

        $subject_id = $request->input('subject_id');
        $classroom_id = $request->input('classroom_id');
        $term_id = $request->input('term_id');

        \Excel::import(new ResultsImport($subject_id, $classroom_id, $term_id), $request->file('results_excel'));

        // Return JSON response on success
        return response()->json(['message' => 'Results imported successfully!'], 200);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['message' => $e->errors()[array_key_first($e->errors())]], 422);
    } catch (\Exception $e) {
        return response()->json(['message' => 'An error occurred during import: ' . $e->getMessage()], 500);
    }
}
    



    public function dashboard()
    {
        // Fetch all subjects, classes, and terms
        $subjects = Subject::all();
        $classes = Classroom::all();
        $terms = Term::where('is_active', true)->get(); // Filter active terms for consistency

        // Fetch students with their classroom and results
        $students = Student::with(['classroom', 'results.subject'])->get();

        // Calculate info card data
        $teacherCount = 14; // Static or replace with Teacher::count() if model exists
        $studentCount = $students->count();
        $resultCount = Result::count();

        // Data for user growth chart (e.g., student enrollment by year)
        $years = range(date('Y') - 4, date('Y')); // Last 5 years
        $userGrowthData = [];
        foreach ($years as $year) {
            $userGrowthData[] = [
                'year' => $year,
                'students' => Student::whereYear('created_at', $year)->count(),
            ];
        }

        // Top performers (top 5 students by average result score)
        $topPerformers = Student::with(['results', 'classroom'])
            ->get()
            ->map(function ($student) {
                $averageScore = $student->results->avg('total_score');
                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'classroom' => $student->classroom ? $student->classroom->name : 'N/A',
                    'average_score' => round($averageScore, 2),
                    'subjects' => $student->results->pluck('subject.name')->unique()->implode(', '),
                ];
            })
            ->sortByDesc('average_score')
            ->take(5);

        return view('teacher.dashboard', compact(
            'subjects',
            'classes',
            'terms',
            'students',
            'teacherCount',
            'studentCount',
            'resultCount',
            'userGrowthData',
            'topPerformers'
        ));
    }




public function upload()
{
    $subjects = Subject::all();
    $classes = Classroom::all(); // Use $classes to match the view
    $terms = Term::where('is_active', true)->get(); // Only select active terms

    return view('teacher.results', compact('subjects', 'classes', 'terms'));
}


public function students()
{
    $subjects = Subject::all();
    $classes = Classroom::all();
    $terms = Term::all(); // Add this line

    return view('teacher.results', compact('subjects', 'classes', 'terms'));
}



public function showResults(Student $student)
{
    $results = $student->results()->with(['subject', 'classroom'])->get();
    return view('teacher.show', compact('student', 'results'));
}


    public function curi()
    {

        return view('teacher.curi');
    }
}
