<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExamApprovalController extends Controller
{
    public function index(): View
    {
        $exams = Exam::whereIn('status', ['pending', 'approved', 'rejected'])
            ->with(['staff', 'schoolClass'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.exams.index', compact('exams'));
    }

    /** Read-only review page */
    public function show(Exam $exam): View
    {
        $exam->load(['staff', 'schoolClass']);
        if (method_exists($exam, 'questions')) {
            $exam->load('questions');
        }

        return view('admin.exams.show', compact('exam'));
    }

    /** Edit form (only while the exam is pending) */
    public function edit(Exam $exam): View|RedirectResponse
    {
        if ($blocked = $this->ensurePending($exam)) {
            return $blocked;
        }

        $exam->load(['staff', 'schoolClass']);
        if (method_exists($exam, 'questions')) {
            $exam->load('questions');
        }

        $classRelation = $exam->schoolClass();
        $classes       = $classRelation->getRelated()->newQuery()->orderBy('name')->get();

        return view('admin.exams.edit', [
            'exam'       => $exam,
            'classes'    => $classes,
            'classKey'   => $classRelation->getForeignKeyName(),
        ]);
    }

    /** Save edits. With "approve=1" the exam is approved straight after saving. */
    public function update(Request $request, Exam $exam): RedirectResponse
    {
        if ($blocked = $this->ensurePending($exam)) {
            return $blocked;
        }

        $classRelation = $exam->schoolClass();
        $classTable    = $classRelation->getRelated()->getTable();
        $classKey      = $classRelation->getForeignKeyName();

        $data = $request->validate([
            'title'                  => ['required', 'string', 'max:180'],
            'subject'                => ['required', 'string', 'max:120'],
            $classKey                => ['required', Rule::exists($classTable, $classRelation->getOwnerKeyName())],
            'duration_minutes'       => ['nullable', 'integer', 'min:1', 'max:600'],
            'instructions'           => ['nullable', 'string', 'max:3000'],

            'questions'                  => ['nullable', 'array'],
            'questions.*.question_text'  => ['required_with:questions', 'string', 'max:2000'],
            'questions.*.option_a'       => ['nullable', 'string', 'max:500'],
            'questions.*.option_b'       => ['nullable', 'string', 'max:500'],
            'questions.*.option_c'       => ['nullable', 'string', 'max:500'],
            'questions.*.option_d'       => ['nullable', 'string', 'max:500'],
            'questions.*.correct_option' => ['nullable', Rule::in(['a', 'b', 'c', 'd', 'A', 'B', 'C', 'D'])],
        ]);

        DB::transaction(function () use ($exam, $data, $classKey) {
            $exam->update([
                'title'            => $data['title'],
                'subject'          => $data['subject'],
                $classKey          => $data[$classKey],
                'duration_minutes' => $data['duration_minutes'] ?? $exam->duration_minutes,
                'instructions'     => $data['instructions'] ?? null,
            ]);

            // Update only questions that belong to THIS exam
            if (method_exists($exam, 'questions') && ! empty($data['questions'])) {
                $existing = $exam->questions()->get()->keyBy('id');

                foreach ($data['questions'] as $questionId => $q) {
                    $row = $existing->get((int) $questionId);
                    if (! $row) {
                        continue; // ignore ids that are not part of this exam
                    }

                    // Keep the same letter case already used in the database (a vs A)
                    $correct = $q['correct_option'] ?? null;
                    if ($correct !== null && $correct !== '') {
                        $correct = ctype_upper((string) $row->correct_option)
                            ? strtoupper($correct)
                            : strtolower($correct);
                    }

                    $row->update([
                        'question_text'  => $q['question_text'],
                        'option_a'       => $q['option_a'] ?? null,
                        'option_b'       => $q['option_b'] ?? null,
                        'option_c'       => $q['option_c'] ?? null,
                        'option_d'       => $q['option_d'] ?? null,
                        'correct_option' => $correct ?: $row->correct_option,
                    ]);
                }
            }
        });

        if ($request->boolean('approve')) {
            $exam->update(['status' => 'approved', 'admin_feedback' => null]);

            return redirect()->route('portal.admin.exams.index')
                ->with('status', 'Exam updated, approved and published to students.');
        }

        return redirect()->route('portal.admin.exams.show', $exam)
            ->with('status', 'Exam changes saved. It is still pending approval.');
    }

    public function approve(Exam $exam): RedirectResponse
    {
        if ($blocked = $this->ensurePending($exam)) {
            return $blocked;
        }

        $exam->update(['status' => 'approved', 'admin_feedback' => null]);

        return redirect()->route('portal.admin.exams.index')
            ->with('status', 'Exam approved and published to students.');
    }

    public function reject(Request $request, Exam $exam): RedirectResponse
    {
        if ($blocked = $this->ensurePending($exam)) {
            return $blocked;
        }

        $request->validate(['feedback' => 'required|string|max:500']);
        $exam->update(['status' => 'rejected', 'admin_feedback' => $request->feedback]);

        return redirect()->route('portal.admin.exams.index')
            ->with('status', 'Exam rejected and returned to staff.');
    }

    /** Only pending exams can be edited, approved or rejected. */
    private function ensurePending(Exam $exam): ?RedirectResponse
    {
        if ($exam->status !== 'pending') {
            return redirect()->route('portal.admin.exams.index')
                ->withErrors(['status' => 'Only exams that are pending review can be edited, approved or rejected.']);
        }

        return null;
    }
}