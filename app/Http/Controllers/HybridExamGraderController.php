<?php
namespace App\Http\Controllers;

use App\Models\HybridExamAttempt;
use App\Models\HybridExamAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HybridExamGraderController extends Controller
{
    public function show(HybridExamAttempt $attempt)
    {
        abort_if($attempt->status === 'in_progress', 422, 'Not submitted yet.');
        $attempt->load(['paper.questions.options', 'answers']);
        return view('hybrid.manage.grading', compact('attempt'));
    }

    public function save(Request $r, HybridExamAttempt $attempt)
    {
        $r->validate([
            'marks' => 'required|array',
            'marks.*' => 'nullable|numeric|min:0',
            'notes' => 'array',
        ]);

        DB::transaction(function () use ($r, $attempt) {
            $theoryTotal = 0; $practicalTotal = 0;

            foreach ($r->marks as $questionId => $mark) {
                if ($mark === null || $mark === '') continue;
                $answer = HybridExamAnswer::where('hybrid_exam_attempt_id', $attempt->id)
                    ->where('hybrid_exam_question_id', $questionId)->first();
                if (!$answer) continue;

                $answer->update([
                    'awarded_marks' => $mark,
                    'grader_note'   => $r->notes[$questionId] ?? null,
                ]);

                if ($answer->question->type === 'theory')    $theoryTotal    += (float) $mark;
                if ($answer->question->type === 'practical') $practicalTotal += (float) $mark;
            }

            $total = $attempt->mcq_score + $theoryTotal + $practicalTotal;

            $attempt->update([
                'theory_score'    => $theoryTotal,
                'practical_score' => $practicalTotal,
                'total_score'     => $total,
                'status'          => 'graded',
            ]);
        });

        return back()->with('ok','Grades saved.');
    }
}