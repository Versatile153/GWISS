<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CbtExam;
use App\Models\CbtAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Http\RedirectResponse;

class CbtExamController extends Controller
{
    public function index()
    {
        $rows = CbtExam::where('status', 'approved')
            ->withCount('questions')
            ->orderByDesc('id')
            ->get();

        $exams = $rows
            ->groupBy(fn ($r) => $r->group_code ?: 'single-' . $r->id)
            ->map(function ($group) {
                $head = $group->first();
                $head->setAttribute('subjects_count', $group->count());
                $head->setAttribute('questions_count_sum', $group->sum('questions_count'));
                $head->setAttribute('sibling_ids', $group->pluck('id')->all());
                return $head;
            })
            ->sortByDesc('id')
            ->values();

        $attempts = CbtAttempt::where('student_id', auth()->id())
            ->get()
            ->keyBy('cbt_exam_id');

        return view('student.cbt.index', compact('exams', 'attempts'));
    }

    public function start(CbtExam $exam)
    {
        abort_if($exam->status !== 'approved', 403);
        $exam->load('questions');

        if ($exam->questions->isEmpty()) {
            return back()->withErrors(['error' => 'This exam has no questions yet.']);
        }

        $siblings = $exam->group_code
            ? CbtExam::where('status', 'approved')
                ->where('group_code', $exam->group_code)
                ->withCount('questions')
                ->orderBy('id')
                ->get()
            : collect([$exam]);

        $attempt = CbtAttempt::where('cbt_exam_id', $exam->id)
            ->where('student_id', auth()->id())
            ->first();

        if ($attempt && $attempt->submitted_at) {
            return redirect()
                ->route('portal.student.exams')
                ->with('status', 'You have already submitted this exam.');
        }

        return view('student.cbt.start', compact('exam', 'siblings', 'attempt'));
    }

    /**
     * THE ACTUAL EXAM SCREEN — this is where the timer starts.
     */
    public function take(CbtExam $exam)
    {
        abort_if($exam->status !== 'approved', 403);
        $exam->load('questions');

        if ($exam->questions->isEmpty()) {
            return back()->withErrors(['error' => 'This exam has no questions yet.']);
        }

        $userId = auth()->id();

        // 1. Find the attempt.
        $attempt = CbtAttempt::where('cbt_exam_id', $exam->id)
            ->where('student_id', $userId)
            ->first();

        // 2. If none, create one AND stamp started_at.
        if (! $attempt) {
            $attempt = CbtAttempt::create([
                'cbt_exam_id'     => $exam->id,
                'student_id'      => $userId,
                'started_at'      => now(),
                'answers'         => [],
                'score'           => 0,
                'total_questions' => $exam->questions->count(),
            ]);
        }

        // 3. If it exists but started_at is null (old row), backfill it ONCE.
        if (! $attempt->started_at) {
            $attempt->started_at = now();
            $attempt->save();
        }

        // 4. Already submitted? Bounce.
        if ($attempt->submitted_at) {
            return redirect()
                ->route('portal.student.exams')
                ->with('status', 'You have already submitted this exam.');
        }

        // 5. Compute remaining seconds from started_at.
        $elapsed = Carbon::parse($attempt->started_at)->diffInSeconds(now(), true);
        $remainingSeconds = max(0, ($exam->duration_minutes * 60) - $elapsed);

        // 6. Expired? Finalize with whatever was saved.
        if ($remainingSeconds <= 0) {
            return $this->finalize($exam, $attempt, $attempt->answers ?? []);
        }

        return view('student.cbt.take', [
            'exam'             => $exam,
            'attempt'          => $attempt,
            'remainingSeconds' => $remainingSeconds,
        ]);
    }

    public function submit(Request $request, CbtExam $exam)
    {
        abort_if($exam->status !== 'approved', 403);
        $exam->load('questions');

        if ($exam->questions->isEmpty()) {
            return back()->withErrors(['error' => 'This exam has no questions yet.']);
        }

        $userId = auth()->id();

        $attempt = CbtAttempt::where('cbt_exam_id', $exam->id)
            ->where('student_id', $userId)
            ->first();

        if (! $attempt) {
            $attempt = CbtAttempt::create([
                'cbt_exam_id' => $exam->id,
                'student_id'  => $userId,
                'started_at'  => now(),
                'answers'     => [],
            ]);
        } elseif (! $attempt->started_at) {
            $attempt->started_at = now();
            $attempt->save();
        }

        if ($attempt->submitted_at) {
            return redirect()
                ->route('portal.student.exams')
                ->with('status', 'You have already submitted this exam.');
        }

        return $this->finalize($exam, $attempt, $request->input('answers', []));
    }

    private function finalize(CbtExam $exam, CbtAttempt $attempt, array $answers): RedirectResponse
    {
        $score = 0;
        $totalQuestions = $exam->questions->count();

        foreach ($exam->questions as $question) {
            $studentAnswer = $answers[$question->id] ?? null;
            if ($studentAnswer === null || $studentAnswer === '') {
                continue;
            }
            if (strtoupper(trim((string) $studentAnswer))
                === strtoupper(trim((string) $question->correct_answer))) {
                $score += (int) $question->marks;
            }
        }

        $attempt->update([
            'score'           => $score,
            'total_questions' => $totalQuestions,
            'answers'         => $answers,
            'submitted_at'    => now(),
        ]);

        return redirect()
            ->route('portal.student.exams')
            ->with('status', "Exam completed! Your score: {$score} / {$totalQuestions}");
    }
}