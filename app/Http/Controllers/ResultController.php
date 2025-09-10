<?php
namespace App\Http\Controllers;

use App\Imports\ResultsImport;
use App\Models\ResultUpload;
use App\Models\SchoolClass;
use App\Models\Term;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Result;
use App\Models\Classroom;
class ResultController extends Controller
{
    public function showUploadForm()
    {
        $classes = SchoolClass::all();
        $terms = Term::all();
        return view('teacher.upload', compact('classes', 'terms'));
    }

    public function upload(Request $request)
    {
        try {
            $request->validate([
                'excel_file' => 'required|mimes:xlsx,xls',
                'class_id' => 'required|exists:classes,id',
                'term_id' => 'required|exists:terms,id',
            ]);

            $file = $request->file('excel_file');
            $path = $file->store('result_uploads');
            Log::info('File stored at: ' . $path);

            $data = Excel::toArray(new ResultsImport($request->class_id, $request->term_id, auth()->id()), $file);
            Log::info('Excel file contents: ' . json_encode($data[0], JSON_PRETTY_PRINT));

            $importer = new ResultsImport($request->class_id, $request->term_id, auth()->id());
            Excel::import($importer, $file);
            Log::info('Excel import completed for class_id: ' . $request->class_id . ', term_id: ' . $request->term_id);

            ResultUpload::create([
                'teacher_id' => auth()->id(),
                'class_id' => $request->class_id,
                'term_id' => $request->term_id,
                'file_path' => $path,
            ]);

            

            return redirect()->route('teacher.upload.form')->with('success', 'Results uploaded successfully.');
        } catch (\Exception $e) {
            Log::error('Upload failed: ' . $e->getMessage() . ' | Stack: ' . $e->getTraceAsString());
            return redirect()->back()->withErrors(['error' => 'Upload failed. Ensure the Excel file has valid student IDs (e.g., STU001) and subjects (e.g., English Language).']);
        }
    }

    public function downloadTemplate()
    {
        $filePath = resource_path('templates/result_template.xlsx');
        if (!file_exists($filePath)) {
            abort(404, 'Template file not found.');
        }
        return response()->download($filePath, 'result_template.xlsx');
    }
 public function showStudentResults(Request $request)
    {
        $student = auth()->guard('student')->user();

        if (!$student) {
            return redirect()->route('student.login')->with('error', 'Please log in to view results.');
        }

        $terms = Term::all();
        $classrooms = Classroom::whereIn('id', $student->results()->pluck('classroom_id')->unique())->get();
        $activeTerm = $terms->where('is_active', true)->first();
        $selectedTerm = $request->input('term_id', $activeTerm ? $activeTerm->id : null);
        $selectedClass = $request->input('class_id');

        $results = Result::with(['subject', 'classroom', 'term'])
            ->where('student_id', $student->id)
            ->when($selectedTerm, fn($query) => $query->where('term_id', $selectedTerm))
            ->when($selectedClass, fn($query) => $query->where('classroom_id', $selectedClass))
            ->get();

        return view('student.results', compact('results', 'terms', 'classrooms', 'selectedTerm', 'selectedClass', 'student'));
    }

public function downloadResultPdf(Request $request)
    {
        $student = auth()->guard('student')->user();

        if (!$student) {
            return redirect()->route('student.login')->with('error', 'Please log in to download results.');
        }

        $termId = $request->input('term_id');
        $term = Term::findOrFail($termId);

        $results = Result::with(['subject', 'classroom', 'term'])
            ->where('student_id', $student->id)
            ->where('term_id', $termId)
            ->get();

        if ($results->isEmpty()) {
            return redirect()->route('student.results')->with('error', 'No results found for the selected term.');
        }

        $data = [
            'student' => $student,
            'term' => $term,
            'results' => $results,
        ];

        $pdf = PDF::loadView('student.result_pdf', $data);
        return $pdf->download('result_' . ($student->registration_number ?? $student->id) . '_term_' . $termId . '.pdf');
    }
}