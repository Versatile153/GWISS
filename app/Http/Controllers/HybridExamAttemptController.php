<?php
namespace App\Http\Controllers;

use App\Models\HybridExamPaper;
use App\Models\HybridExamAttempt;
use App\Models\HybridExamAnswer;
use App\Models\HybridExamQuestion;
use App\Models\HybridExamAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HybridExamAttemptController extends Controller
{
    public function start(HybridExamPaper $paper)
    {
        $user = auth()->user();
        abort_unless($user, 403);

        abort_unless($user->isStudent(), 403, 'Only students can take exams.');
        abort_unless($paper->isOpen(), 403, 'This exam is not open.');
        abort_unless($paper->isForUser($user), 403,
            'This exam is not available for your class.');

        $attempt = HybridExamAttempt::firstOrCreate(
            ['hybrid_exam_paper_id' => $paper->id, 'user_id' => $user->id],
            [
                'started_at' => now(),
                'status'     => 'in_progress',
                'ip_address' => request()->ip(),
                'user_agent' => substr((string) request()->userAgent(), 0, 500),
            ]
        );

        if (!$attempt->status) {
            $attempt->forceFill(['status' => 'in_progress'])->save();
        }

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('hybrid.attempts.result', $attempt);
        }

        HybridExamAuditLog::create([
            'hybrid_exam_attempt_id' => $attempt->id,
            'event'      => 'started',
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('hybrid.attempts.take', $attempt);
    }

    public function take(HybridExamAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('hybrid.attempts.result', $attempt);
        }

        $paper = $attempt->paper()
            ->with([
                'questions' => fn ($q) => $q->orderBy('sort_order'),
                'questions.options',
            ])
            ->first();

        $answers   = $attempt->answers()->get()->keyBy('hybrid_exam_question_id');
        $remaining = $attempt->remainingSeconds();

        // Include the student's display name for the top bar
        $studentName = $attempt->user?->studentName() ?? $attempt->user?->name ?? 'Student';

        return view('hybrid.attempts.take', [
            'attempt'     => $attempt,
            'paper'       => $paper,
            'answers'     => $answers,
            'remaining'   => $remaining,
            'studentName' => $studentName,
        ]);
    }

    public function saveAnswer(Request $r, HybridExamAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);

        if ($attempt->status !== 'in_progress') {
            return response()->json([
                'ok' => false, 'error' => 'exam_closed',
                'redirect' => route('hybrid.attempts.result', $attempt),
            ], 409);
        }

        $data = $r->validate([
            'question_id'        => 'required|exists:hybrid_exam_questions,id',
            'selected_option_id' => 'nullable|exists:hybrid_exam_options,id',
            'theory_answer'      => 'nullable|string',
            'is_flagged'         => 'nullable|boolean',
        ]);

        $q = HybridExamQuestion::findOrFail($data['question_id']);
        abort_unless((int) $q->hybrid_exam_paper_id === (int) $attempt->hybrid_exam_paper_id, 403);

        $answer = HybridExamAnswer::firstOrNew([
            'hybrid_exam_attempt_id'  => $attempt->id,
            'hybrid_exam_question_id' => $q->id,
        ]);

        if (array_key_exists('selected_option_id', $data)) {
            $answer->selected_option_id = $data['selected_option_id'] !== null
                ? (int) $data['selected_option_id'] : null;
        }
        if (array_key_exists('theory_answer', $data)) {
            $answer->theory_answer = $data['theory_answer'];
        }
        if (array_key_exists('is_flagged', $data)) {
            $answer->is_flagged = (bool) $data['is_flagged'];
        }
        $answer->save();

        return response()->json(['ok' => true, 'saved_at' => now()->toIso8601String()]);
    }

    public function uploadPractical(Request $r, HybridExamAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);

        if ($attempt->status !== 'in_progress') {
            return response()->json([
                'ok' => false, 'error' => 'exam_closed',
                'redirect' => route('hybrid.attempts.result', $attempt),
            ], 409);
        }

        $r->validate([
            'question_id' => 'required|exists:hybrid_exam_questions,id',
            'file'        => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png',
        ]);

        $q = HybridExamQuestion::findOrFail($r->question_id);
        abort_unless((int) $q->hybrid_exam_paper_id === (int) $attempt->hybrid_exam_paper_id, 403);

        $path = $r->file('file')->store("hybrid/exams/{$attempt->id}", 'local');

        HybridExamAnswer::updateOrCreate(
            ['hybrid_exam_attempt_id' => $attempt->id, 'hybrid_exam_question_id' => $q->id],
            ['practical_file_path' => $path]
        );

        return response()->json(['ok' => true, 'path' => $path, 'filename' => basename($path)]);
    }

    public function submit(Request $request, HybridExamAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);

        if ($attempt->status !== 'in_progress') {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'redirect' => route('hybrid.attempts.result', $attempt),
                ]);
            }
            return redirect()->route('hybrid.attempts.result', $attempt);
        }

        DB::transaction(function () use ($attempt) {
            $paper   = $attempt->paper()->with(['questions.options'])->first();
            $answers = $attempt->answers()->get()->keyBy('hybrid_exam_question_id');

            $mcqScore = 0.0;
            foreach ($paper->questions->where('type', 'mcq') as $q) {
                $a       = $answers->get($q->id);
                $correct = $q->options->first(fn ($o) => (bool) $o->is_correct);

                if ($a && $correct && (int) $a->selected_option_id === (int) $correct->id) {
                    $mcqScore += (float) $q->marks;
                    $a->awarded_marks = (float) $q->marks;
                    $a->save();
                } elseif ($a) {
                    $a->awarded_marks = 0.0;
                    $a->save();
                }
            }

            $attempt->forceFill([
                'status'             => 'submitted',
                'submitted_at'       => now(),
                'time_spent_seconds' => (int) $attempt->started_at->diffInSeconds(now()),
                'mcq_score'          => round($mcqScore, 2),
                'total_score'        => round($mcqScore, 2),
            ])->save();

            HybridExamAuditLog::create([
                'hybrid_exam_attempt_id' => $attempt->id,
                'event'      => 'submitted',
                'ip_address' => request()->ip(),
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'redirect' => route('hybrid.attempts.result', $attempt),
            ]);
        }
        return redirect()->route('hybrid.attempts.result', $attempt);
    }

    public function logEvent(Request $r, HybridExamAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);

        $r->validate([
            'event' => 'required|in:focus_lost,focus_gained,tab_hidden,fullscreen_exit,flagged,heartbeat',
            'meta'  => 'nullable|array',
        ]);

        HybridExamAuditLog::create([
            'hybrid_exam_attempt_id' => $attempt->id,
            'event'      => $r->event,
            'meta'       => $r->input('meta'),
            'ip_address' => $r->ip(),
        ]);

        return response()->json(['ok' => true]);
    }

  public function result(\App\Models\HybridExamAttempt $attempt)
{
    $role   = strtolower((string) auth()->user()?->role?->name);
    $period = $attempt->paper->term . '|' . $attempt->paper->session;

    if (in_array($role, ['admin', 'staff'], true)) {
        return redirect()->route('staff.hybrid.results.show', [
            'user'   => $attempt->user_id,
            'period' => $period,
        ]);
    }

    abort_unless((int) $attempt->user_id === (int) auth()->id(), 403);

    if ($attempt->status === 'in_progress') {
        return redirect()->route('hybrid.attempts.take', $attempt);
    }

    return redirect()->route('hybrid.report-card', ['period' => $period]);
}

    private function authorizeAttempt(HybridExamAttempt $attempt): void
    {
        $user = auth()->user();
        if (!$user) abort(403);

        $isOwner = (int) $attempt->user_id === (int) $user->id;
        $isStaff = $user->isStaffOrAdmin();

        abort_unless($isOwner || $isStaff, 403);

        if ($isOwner && !$isStaff && $user->isStudent()) {
            abort_unless(
                $attempt->paper->isForUser($user),
                403,
                'This exam is not available for your class.'
            );
        }
    }
}