<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Imports\ExamQuestionsImport;
use App\Exports\ExamTemplateExport;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::where('staff_id', Auth::id())->with('schoolClass')->orderBy('created_at', 'desc')->get();
        $classes = Auth::user()->staffClasses;
        return view('staff.exams.index', compact('exams', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:100',
            'school_class_id' => 'required|exists:school_classes,id',
            'duration_minutes' => 'required|integer|min:5',
        ]);

        Exam::create([
            'staff_id' => Auth::id(),
            'school_class_id' => $request->school_class_id,
            'title' => $request->title,
            'subject' => $request->subject,
            'duration_minutes' => $request->duration_minutes,
            'status' => 'draft',
        ]);

        return back()->with('status', 'Exam created. You can now upload questions.');
    }

    public function show(Exam $exam)
    {
        if ($exam->staff_id !== Auth::id()) abort(403);
        $exam->load('questions');
        return view('staff.exams.show', compact('exam'));
    }

    public function importQuestions(Request $request, Exam $exam)
    {
        if ($exam->staff_id !== Auth::id()) abort(403);
        
        $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);

        Excel::import(new ExamQuestionsImport($exam->id), $request->file('file'));

        // Recalculate total marks
        $exam->update(['total_marks' => $exam->questions()->count()]);

        return back()->with('status', 'Questions imported successfully.');
    }

    public function destroyQuestion(Exam $exam, ExamQuestion $question)
    {
        if ($exam->staff_id !== Auth::id()) abort(403);
        $question->delete();
        $exam->update(['total_marks' => $exam->questions()->count()]);
        return back()->with('status', 'Question deleted.');
    }

    public function submitForApproval(Exam $exam)
    {
        if ($exam->staff_id !== Auth::id()) abort(403);
        if ($exam->questions()->count() === 0) {
            return back()->withErrors(['msg' => 'You cannot submit an exam with no questions.']);
        }

        $exam->update(['status' => 'pending']);
        return back()->with('status', 'Exam submitted for admin approval.');
    }
}