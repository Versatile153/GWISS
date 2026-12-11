<?php

namespace App\Http\Controllers;

use App\Models\ResultColumn;
use App\Models\ResultSheet;
use App\Models\Student;
use App\Support\GradeCalculator;
use Illuminate\Http\Request;

class ResultCheckController extends Controller
{
    /**
     * Show the public result-check form.
     */
    public function form()
    {
        return view('results.check-form');
    }

    /**
     * Look up the student by admission number and grant temporary access.
     */
    public function check(Request $request)
    {
        $data = $request->validate([
            'admission_number' => 'required|string|max:40',
        ]);

        $fail = fn (string $msg) => back()
            ->withInput($request->only('admission_number'))
            ->withErrors(['check' => $msg]);

        // Normalise: uppercase, keep letters and digits only.
        $supplied = preg_replace('/[^A-Z0-9]/', '', strtoupper($data['admission_number']));

        if ($supplied === '') {
            return $fail('Please enter a valid admission number.');
        }

        // Compare with slashes, dashes, spaces and dots stripped on the DB side too.
        $student = Student::whereRaw(
            "UPPER(REPLACE(REPLACE(REPLACE(REPLACE(admission_number, '/', ''), '-', ''), ' ', ''), '.', '')) = ?",
            [$supplied]
        )->first();

        if (! $student) {
            return $fail('Admission number not recognised. Please check and try again.');
        }

        // result_sheets.student_id references the USERS table.
        if (! $student->user_id) {
            return $fail('This student account is not fully set up. Please contact the school office.');
        }

        // Only published results are visible to the public.
        $sheet = ResultSheet::where('student_id', $student->user_id)
            ->where('status', 'published')
            ->latest('id')
            ->first();

        if (! $sheet) {
            return $fail('No published result is available for this student yet.');
        }

        // Short-lived viewing grant.
        $request->session()->put('result_check_sheet_id', $sheet->id);
        $request->session()->put(
            'result_check_expires',
            now()->addMinutes(30)->timestamp
        );

        return redirect()->route('results.check.view');
    }

    /**
     * Show the result sheet (same output as the admin print page).
     */
    public function view(Request $request)
    {
        $id  = $request->session()->get('result_check_sheet_id');
        $exp = $request->session()->get('result_check_expires');

        if (! $id || ! $exp || now()->timestamp >= $exp) {
            return redirect()
                ->route('results.check.form')
                ->withErrors(['check' => 'Your session expired. Please enter the admission number again.']);
        }

        $sheet = ResultSheet::findOrFail($id);

        // If the school unpublished it after access was granted, revoke access.
        if (! $sheet->isPublished()) {
            $request->session()->forget(['result_check_sheet_id', 'result_check_expires']);

            return redirect()
                ->route('results.check.form')
                ->withErrors(['check' => 'This result is not available at the moment. Please contact the school office.']);
        }

        return $this->render($sheet, 'results.public-print');
    }

    /* ---------------------------------------------------------
     | Report rendering
     | --------------------------------------------------------- */

    private function render(ResultSheet $sheet, string $view)
    {
        $sheet->load([
            'student.studentProfile',
            'schoolClass',
            'entries',
        ]);

        $columns            = ResultColumn::ordered()->get();
        $inputColumns       = $columns->where('is_calculated', false);
        $calculatedColumns  = $columns->where('is_calculated', true);

        $entries = $sheet->entries->keyBy('subject');

        $positions  = $this->subjectPositions($sheet);
        $classStats = $this->classSubjectStats($sheet);

        // Derived header values
        $profile       = $sheet->student->studentProfile ?? null;
        $studentName   = $sheet->student->name ?? '—';
        $previousClass = $profile->previous_class ?? '';

        // The Student record (photo, admission no, DOB, house) links to the user via user_id
        $studentRecord = Student::where('user_id', $sheet->student_id)->first();

        $photo    = $studentRecord?->photo_url;
        $initials = $studentRecord?->initials;
        $regNo    = $studentRecord?->admission_number ?? '';   // shown as "Admission No"
        $gender   = $studentRecord?->gender ?: ($sheet->gender ?? $profile->gender ?? '');
        $house    = $studentRecord?->house ?: ($profile->house ?? '');
        $age      = $studentRecord?->date_of_birth?->age ?? ($profile->age ?? '');

        // Auto-generate comments (A1-F9 scale, same as the admin report card)
        $avg = $sheet->avg_score;

        if ($avg >= 80) {
            $autoTeacherComment   = "An outstanding performance — A1 distinction. Keep up the excellent work.";
            $autoPrincipalComment = "Excellent result. A1 distinction. Promoted to the next class.";
        } elseif ($avg >= 70) {
            $autoTeacherComment   = "A very good result (B2/B3). You can do even better with more focus.";
            $autoPrincipalComment = "Very good performance. Keep it up.";
        } elseif ($avg >= 60) {
            $autoTeacherComment   = "A good result (C4/C5). More effort is needed in weaker subjects.";
            $autoPrincipalComment = "Good performance. You can still improve next term.";
        } elseif ($avg >= 50) {
            $autoTeacherComment   = "A credit pass (C6). Aim higher next term.";
            $autoPrincipalComment = "Satisfactory result. Work harder to improve.";
        } elseif ($avg >= 45) {
            $autoTeacherComment   = "A pass (D7). You must sit up and study harder.";
            $autoPrincipalComment = "Needs improvement. Please see the principal.";
        } elseif ($avg >= 40) {
            $autoTeacherComment   = "A poor pass (E8). This requires urgent attention and serious effort.";
            $autoPrincipalComment = "Weak result. Parental attention is required.";
        } else {
            $autoTeacherComment   = "Poor performance (F9). This requires urgent attention.";
            $autoPrincipalComment = "Unsatisfactory result. Parental attention is required.";
        }

        // Use saved comments if they exist, otherwise fall back to auto-generated
        $teacherComment   = $sheet->teacher_comment ?? $autoTeacherComment;
        $principalComment = $sheet->principal_comment ?? $autoPrincipalComment;

        // Grade scale for the legend
        $gradeScale = method_exists(GradeCalculator::class, 'scale')
            ? GradeCalculator::scale()
            : [];

        return view($view, compact(
            'sheet',
            'columns',
            'inputColumns',
            'calculatedColumns',
            'entries',
            'positions',
            'classStats',
            'studentName',
            'gender',
            'previousClass',
            'age',
            'regNo',
            'house',
            'photo',
            'initials',
            'teacherComment',
            'principalComment',
            'gradeScale'
        ));
    }

    /**
     * Rank each subject's total within the class for this term/session.
     * Returns [subject => [sheet_id => '1st', '2nd', ...]]. Ties share a rank.
     */
    private function subjectPositions(ResultSheet $sheet): array
    {
        $siblings = ResultSheet::with('entries')
            ->where('school_class_id', $sheet->school_class_id)
            ->where('term', $sheet->term)
            ->where('session', $sheet->session)
            ->get();

        $bySubject = [];
        foreach ($siblings as $sib) {
            foreach ($sib->entries as $entry) {
                $bySubject[$entry->subject][$sib->id] = (float) $entry->total;
            }
        }

        $positions = [];
        foreach ($bySubject as $subject => $sheetTotals) {
            arsort($sheetTotals);

            $rank = 0;
            $prev = null;
            $seen = 0;

            foreach ($sheetTotals as $sid => $total) {
                $seen++;
                if ($total !== $prev) {
                    $rank = $seen;
                    $prev = $total;
                }
                $positions[$subject][$sid] = $this->ordinal($rank);
            }
        }

        return $positions;
    }

    /**
     * Highest / lowest / average per subject for the class.
     */
    private function classSubjectStats(ResultSheet $sheet): array
    {
        $siblings = ResultSheet::with('entries')
            ->where('school_class_id', $sheet->school_class_id)
            ->where('term', $sheet->term)
            ->where('session', $sheet->session)
            ->get();

        $totals = [];
        foreach ($siblings as $sib) {
            foreach ($sib->entries as $entry) {
                $totals[$entry->subject][] = (float) $entry->total;
            }
        }

        $stats = [];
        foreach ($totals as $subject => $list) {
            $stats[$subject] = [
                'highest' => $list ? max($list) : 0,
                'lowest'  => $list ? min($list) : 0,
                'average' => $list ? round(array_sum($list) / count($list), 2) : 0,
                'count'   => count($list),
            ];
        }

        return $stats;
    }

    private function ordinal(int $n): string
    {
        if (($n % 100) >= 11 && ($n % 100) <= 13) {
            return $n . 'th';
        }
        return $n . ['th','st','nd','rd','th','th','th','th','th','th'][$n % 10];
    }
}