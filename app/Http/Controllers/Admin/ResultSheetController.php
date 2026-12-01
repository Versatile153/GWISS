<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResultColumn;
use App\Models\ResultSheet;
use App\Models\SchoolClass;
use App\Support\GradeCalculator;
use Illuminate\Http\Request;

class ResultSheetController extends Controller
{
        public function index(Request $request)
    {
        // 1. Fetch classes for the filter dropdown
        $classes = SchoolClass::orderBy('name')->get();

        // 2. Fetch result sheets with filters
        $query = ResultSheet::with(['student', 'schoolClass'])
            ->when($request->term,    fn ($q) => $q->where('term', $request->term))
            ->when($request->session, fn ($q) => $q->where('session', $request->session))
            ->when($request->class_id, fn ($q) => $q->where('school_class_id', $request->class_id));

        // 3. Prevent duplicate names using DISTINCT
        // This tells the DB to only return one row per student.
        $sheets = $query->select('result_sheets.*')
            ->distinct('student_id') 
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.results.sheets', compact('sheets', 'classes'));
    }
    public function show(ResultSheet $sheet)
    {
        return $this->render($sheet, 'admin.results.show');
    }

    public function print(ResultSheet $sheet)
    {
        return $this->render($sheet, 'admin.results.print');
    }

    /**
     * Shared renderer for show() and print() so the two views can
     * never drift apart. Builds every value the Blade template needs.
     */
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

        $positions   = $this->subjectPositions($sheet);
        $classStats  = $this->classSubjectStats($sheet);

        // Derived header values from the Excel template
        $profile       = $sheet->student->studentProfile ?? null;
        $studentName   = $sheet->student->name ?? '—';
        $gender        = $sheet->gender ?? $profile->gender ?? '';
        $previousClass = $profile->previous_class ?? '';
        $age           = $profile->age ?? '';
        $regNo         = $profile->reg_no ?? $sheet->student->reg_no ?? '';
        $house         = $profile->house ?? '';

        // ---------------------------------------------------------
        // AUTO-GENERATE COMMENTS BASED ON AVERAGE
        // ---------------------------------------------------------
        $avg = $sheet->avg_score;
        
        if ($avg >= 75) {
            $autoTeacherComment = "An outstanding performance! Keep up the excellent work.";
            $autoPrincipalComment = "Excellent result. Promoted to the next class.";
        } elseif ($avg >= 60) {
            $autoTeacherComment = "A very good result. You can do even better with more focus.";
            $autoPrincipalComment = "Very good performance. Keep it up.";
        } elseif ($avg >= 50) {
            $autoTeacherComment = "A fair performance. More effort is needed in weaker subjects.";
            $autoPrincipalComment = "Satisfactory result. You need to improve next term.";
        } elseif ($avg >= 40) {
            $autoTeacherComment = "Below average. You must sit up and study harder.";
            $autoPrincipalComment = "Needs serious improvement. Please see the principal.";
        } else {
            $autoTeacherComment = "Poor performance. This requires urgent attention.";
            $autoPrincipalComment = "Unsatisfactory result. Parental attention is required.";
        }

        // Use saved comments if they exist, otherwise fallback to auto-generated
        $teacherComment   = $sheet->teacher_comment ?? $autoTeacherComment;
        $principalComment = $sheet->principal_comment ?? $autoPrincipalComment;

        // Grade scale for the legend (if your GradeCalculator exposes one)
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
            'teacherComment',
            'principalComment',
            'gradeScale'
        ));
    }

    /**
     * Rank each subject's total within the class for this term/session.
     * Returns [subject => [sheet_id => '1ST', '2nd', ...]].
     * Ties share the same rank (competition ranking).
     */
    private function subjectPositions(ResultSheet $sheet): array
    {
        $siblings = ResultSheet::with('entries')
            ->where('school_class_id', $sheet->school_class_id)
            ->where('term', $sheet->term)
            ->where('session', $sheet->session)
            ->get();

        $bySubject = []; // [subject => [sheet_id => total]]
        foreach ($siblings as $sib) {
            foreach ($sib->entries as $entry) {
                $bySubject[$entry->subject][$sib->id] = (float) $entry->total;
            }
        }

        $positions = [];
        foreach ($bySubject as $subject => $sheetTotals) {
            arsort($sheetTotals);              // highest first

            $rank = 0;
            $prev = null;
            $seen = 0;

            foreach ($sheetTotals as $sid => $total) {
                $seen++;
                if ($total !== $prev) {
                    $rank = $seen;            // ties share rank
                    $prev = $total;
                }
                $positions[$subject][$sid] = $this->ordinal($rank);
            }
        }

        return $positions;
    }

    /**
     * Highest / lowest / average per subject for the class.
     * Returns [subject => ['highest'=>..,'lowest'=>..,'average'=>..,'count'=>..]].
     */
    private function classSubjectStats(ResultSheet $sheet): array
    {
        $siblings = ResultSheet::with('entries')
            ->where('school_class_id', $sheet->school_class_id)
            ->where('term', $sheet->term)
            ->where('session', $sheet->session)
            ->get();

        $totals = []; // [subject => [float, float, ...]]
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