<?php

namespace App\Http\Controllers;

use App\Models\HybridExamAttempt;
use Illuminate\Support\Facades\Gate;

class HybridExamGraderController extends Controller
{
    /** Statuses that can be opened for grading (same as HybridExamController). */
    private const GRADABLE = ['submitted', 'pending_grading', 'graded'];

    public function show(HybridExamAttempt $attempt)
    {
        // Admins: any attempt. Staff: only attempts on papers they created.
        Gate::authorize('grade', $attempt);

        abort_unless(in_array($attempt->status, self::GRADABLE, true), 422, 'Not submitted yet.');

        $attempt->load(['paper.questions.options', 'answers']);

        return view('hybrid.manage.grading', compact('attempt'));
    }

    // Saving grades now lives in HybridExamController@saveGrades, which checks
    // ownership, caps each mark at the question's maximum and finalises the attempt.
    // Point the grading form's POST route there and remove the old save() route.
}