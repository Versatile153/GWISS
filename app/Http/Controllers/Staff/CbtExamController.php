<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\CbtExam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CbtQuestionsImport;

class CbtExamController extends Controller
{
    public function index()
    {
        // Group sibling rows into one card per exam.
        $rows = CbtExam::where('staff_id', auth()->id())
            ->orderByDesc('id')
            ->get();

        $exams = $rows
            ->groupBy(fn ($r) => $r->group_code ?: 'single-' . $r->id)
            ->map(function ($group) {
                $head = $group->first();
                $head->setRelation('siblingsCollection', $group->sortBy('id')->values());
                return $head;
            })
            ->values();

        return view('staff.cbt.index', compact('exams'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'     => 'required|string|max:255',
            'exam_type' => 'required|in:JAMB,WAEC,BECE,Practice',
            'subjects'  => 'required|array|min:1',
            'subjects.*.subject'          => 'required|string|max:120',
            'subjects.*.duration_minutes' => 'required|integer|min:5|max:300',
        ]);

        $expected = $data['exam_type'] === 'JAMB' ? 4 : 1;
        if (count($data['subjects']) !== $expected) {
            return back()->withInput()->withErrors([
                'subjects' => "{$data['exam_type']} requires exactly {$expected} subject(s).",
            ]);
        }

        $names = collect($data['subjects'])->pluck('subject')->map(fn ($s) => strtolower(trim($s)));
        if ($names->duplicates()->isNotEmpty()) {
            return back()->withInput()->withErrors([
                'subjects' => 'Each subject may only be added once.',
            ]);
        }

        $groupCode = CbtExam::newGroupCode();

        DB::transaction(function () use ($data, $groupCode) {
            foreach ($data['subjects'] as $s) {
                CbtExam::create([
                    'staff_id'         => auth()->id(),
                    'title'            => $data['title'],
                    'exam_type'        => $data['exam_type'],
                    'subject'          => trim($s['subject']),
                    'duration_minutes' => (int) $s['duration_minutes'],
                    'status'           => 'draft',
                    'group_code'       => $groupCode,
                ]);
            }
        });

        // Redirect to the first row's show page — it displays all siblings.
        $first = CbtExam::where('group_code', $groupCode)->orderBy('id')->first();

        return redirect()
            ->route('staff.exams.show', $first)
            ->with('status', 'CBT Exam created. Upload questions for each subject.');
    }

    public function show(CbtExam $exam)
    {
        abort_if($exam->staff_id !== auth()->id(), 403);

        $exam->load('questions');
        $siblings = $exam->siblings()->each->load('questions');

        return view('staff.cbt.show', compact('exam', 'siblings'));
    }

    public function importQuestions(Request $request, CbtExam $exam)
    {
        abort_if($exam->staff_id !== auth()->id(), 403);

        $request->validate(['excel_file' => 'required|mimes:xlsx,xls,csv|max:5120']);

        try {
            Excel::import(new CbtQuestionsImport($exam->id), $request->file('excel_file'));
            return back()->with('status', "Questions uploaded for {$exam->subject}.");
        } catch (\Exception $e) {
            return back()->withErrors(['excel_file' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function submitForApproval(CbtExam $exam)
    {
        abort_if($exam->staff_id !== auth()->id(), 403);

        $siblings = $exam->siblings();
        $missing  = $siblings->filter(fn ($s) => $s->questions()->count() === 0);

        if ($missing->isNotEmpty()) {
            return back()->withErrors([
                'questions' => 'Upload questions for: ' . $missing->pluck('subject')->implode(', '),
            ]);
        }

        CbtExam::whereIn('id', $siblings->pluck('id'))
            ->where('staff_id', auth()->id())
            ->update(['status' => 'pending']);

        return back()->with('status', 'CBT Exam submitted to Admin for approval.');
    }
    
    
    public function downloadTemplate()
{
    // Build the CSV in-memory. No dependency on maatwebsite for generation.
    $headers = [
        'Content-Type'        => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="cbt-questions-template.csv"',
    ];

    $callback = function () {
        $out = fopen('php://output', 'w');

        // Header row — MUST match what the importer expects.
        fputcsv($out, [
            'question', 'option_a', 'option_b', 'option_c', 'option_d',
            'correct_answer', 'marks',
        ]);

        // Two sample rows so the user can see the shape.
        fputcsv($out, [
            'What is 2 + 2?',
            '1', '2', '3', '4',
            'D', '1',
        ]);
        fputcsv($out, [
            'Which of these is a prime number?',
            '4', '6', '7', '9',
            'C', '1',
        ]);

        fclose($out);
    };

    return response()->stream($callback, 200, $headers);
}
}