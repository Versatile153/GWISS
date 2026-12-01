<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamAnswer;

class ExamController extends Controller
{
    public function index()
    {
        $class = Auth::user()->classes()->first();
        $exams = $class ? Exam::where('school_class_id', $class->id)->where('status', 'approved')->get() : collect();
        
        // Get completed attempts
        $attempts = ExamAttempt::where('student_id', Auth::id())->get()->keyBy('exam_id');

        return view('student.exams.index', compact('exams', 'attempts'));
    }

    public function start(Exam $exam)
    {
        if ($exam->status !== 'approved') abort(403);
        
        // Check if already completed
        $existing = ExamAttempt::where('exam_id', $exam->id)->where('student_id', Auth::id())->first();
        if ($existing) {
            return redirect()->route('student.exams.result', $exam);
        }

        $exam->load('questions');
        if ($exam->questions->isEmpty()) return back()->withErrors(['msg' => 'This exam has no questions.']);

        return view('student.exams.take', compact('exam'));
    }

    public function submit(Request $request, Exam $exam)
    {
        if ($exam->status !== 'approved') abort(403);
        
        $existing = ExamAttempt::where('exam_id', $exam->id)->where('student_id', Auth::id())->first();
        if ($existing) return redirect()->route('student.exams.result', $exam);

        $exam->load('questions');
        $score = 0;
        $total = $exam->questions->count();

        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => Auth::id(),
            'total_questions' => $total,
            'completed_at' => now(),
        ]);

        foreach ($exam->questions as $q) {
            $selected = $request->input('q_' . $q->id);
            $isCorrect = ($selected === $q->correct_option);
            
            if ($isCorrect) $score++;

            ExamAnswer::create([
                'exam_attempt_id' => $attempt->id,
                'exam_question_id' => $q->id,
                'selected_option' => $selected,
                'is_correct' => $isCorrect,
            ]);
        }

        $attempt->update(['score' => $score]);

        return redirect()->route('student.exams.result', $exam)->with('status', 'Exam submitted successfully!');
    }

    public function result(Exam $exam)
    {
        $attempt = ExamAttempt::where('exam_id', $exam->id)->where('student_id', Auth::id())->with('answers.question')->firstOrFail();
        return view('student.exams.result', compact('exam', 'attempt'));
    }
}