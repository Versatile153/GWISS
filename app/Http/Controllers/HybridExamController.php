<?php
namespace App\Http\Controllers;

use App\Models\HybridExamPaper;
use App\Models\HybridExamQuestion;
use App\Models\HybridExamOption;
use App\Models\HybridExamAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class HybridExamController extends Controller
{
    /** Statuses that mean "waiting for a grader". */
    private const PENDING = ['submitted', 'pending_grading'];

    /** Admins see every paper's attempts; staff only see their own papers'. */
    private function isAdmin(): bool
    {
        return strtolower((string) auth()->user()?->role?->name) === 'admin';
    }

    /**
     * Attach each attempt's student name, taken from the user account
     * that made the attempt. Changed in memory only; nothing is saved.
     */
    private function attachStudentNames(Collection $attempts): void
    {
        $users = User::with('student')
            ->whereIn('id', $attempts->pluck('user_id'))
            ->get()
            ->keyBy('id');

        foreach ($attempts as $attempt) {
            $user = $users->get($attempt->user_id);
            $name = $user?->student?->full_name ?: $user?->name ?: 'Unknown student';

            $attempt->display_name = $name;

            // Lets views that use $attempt->student->name show it too.
            if ($user) {
                $user->name = $name;
                $attempt->setRelation('student', $user);
            }
        }
    }

    // ---- Staff dashboard ----
    public function staffDashboard()
    {
        // Admins see every paper; staff only the papers assigned to them.
        $papers = fn () => HybridExamPaper::query()
            ->when(! $this->isAdmin(), fn ($q) => $q->where('created_by', auth()->id()));

        $stats = [
            'total'     => $papers()->count(),
            'draft'     => $papers()->where('status', 'draft')->count(),
            'published' => $papers()->where('status', 'published')->count(),
            'closed'    => $papers()->where('status', 'closed')->count(),
        ];

        $recentPapers = $papers()
            ->withCount('questions')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // Attempts needing manual grading (theory/practical answers)
        $pendingGrading = HybridExamAttempt::with('paper')
            ->when(! $this->isAdmin(), fn ($q) => $q->whereHas(
                'paper', fn ($p) => $p->where('created_by', auth()->id())
            ))
            ->whereIn('status', self::PENDING)
            ->orderByDesc('submitted_at')
            ->limit(10)
            ->get();

        $this->attachStudentNames($pendingGrading);

        return view('hybrid.manage.dashboard', compact('stats', 'recentPapers', 'pendingGrading'));
    }

    // ---- Student list: exams for their own class only ----
    public function index()
    {
        $user = auth()->user();

        // Base query: only published papers
        $papersQuery = HybridExamPaper::query()
            ->where('status', 'published')
            ->orderByDesc('opens_at');

        // Students only see papers for their own class
        if ($user->isStudent()) {
            $papersQuery->forStudent($user);
        }

        $papers = $papersQuery->get();

        // Attempt map: only the current user's attempts
        $myAttempts = $user->hybridAttempts()
            ->with('paper')
            ->get()
            ->keyBy('hybrid_exam_paper_id');

        // Student name + class for the page subheader
        $studentName = $user->isStudent()
            ? $user->studentName()
            : $user->name;

        $studentClass = $user->isStudent()
            ? $user->classLevel()
            : null;

        return view('hybrid.exams.index', compact(
            'papers', 'myAttempts', 'studentName', 'studentClass'
        ));
    }

    public function show(HybridExamPaper $paper)
    {
        abort_unless($paper->status === 'published', 404);

        // Students can only see papers for their own class
        $user = auth()->user();
        if ($user->isStudent()) {
            abort_unless($paper->isForUser($user), 403, 'This exam is not available for your class.');
        }

        $attempt = $user->hybridAttempts()
            ->where('hybrid_exam_paper_id', $paper->id)
            ->first();

        return view('hybrid.exams.show', compact('paper', 'attempt'));
    }

    // ---- Teacher: manage ----
    public function manage()
    {
        $papers = HybridExamPaper::withCount('questions')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('hybrid.manage.papers', compact('papers'));
    }

    public function create()
    {
        $classes = HybridExamPaper::classOptions();
        return view('hybrid.manage.create', compact('classes'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'title'            => 'required|string|max:200',
            'subject'          => 'required|string|max:100',
            'class_level'      => ['required', 'string', Rule::in(HybridExamPaper::classOptions())],
            'term'             => 'required|in:first,second,third',
            'session'          => 'required|string|max:20',
            'duration_minutes' => 'required|integer|min:5|max:300',
        ], [
            'class_level.in' => 'Please select a class from the dropdown.',
        ]);

        // Unchecked checkboxes are not submitted, so set them explicitly.
        $data['has_mcq']       = $r->boolean('has_mcq');
        $data['has_theory']    = $r->boolean('has_theory');
        $data['has_practical'] = $r->boolean('has_practical');
        $data['created_by']    = auth()->id();

        $paper = HybridExamPaper::create($data);

        return redirect()->route('staff.hybrid.papers.edit', $paper)
            ->with('ok', 'Paper created. Add questions below.');
    }

    public function edit(HybridExamPaper $paper)
    {
        $paper->load('questions.options');
        $classes = HybridExamPaper::classOptions();

        // Only admins can choose who owns (and grades) a paper.
        $teachers = $this->isAdmin()
            ? User::whereHas('role', fn ($q) => $q->whereIn('name', ['staff', 'admin']))
                ->orderBy('name')
                ->get()
            : collect();

        return view('hybrid.manage.edit', compact('paper', 'classes', 'teachers'));
    }

    // ---- Admin: assign a paper to the staff member who set it ----
    public function assignTeacher(Request $r, HybridExamPaper $paper)
    {
        abort_unless($this->isAdmin(), 403);

        $data = $r->validate(
            ['teacher_id' => 'required|integer'],
            ['teacher_id.required' => 'Choose a staff member.']
        );

        $teacher = User::whereHas('role', fn ($q) => $q->whereIn('name', ['staff', 'admin']))
            ->find($data['teacher_id']);

        if (! $teacher) {
            return back()->withErrors(['teacher_id' => 'Choose a staff member from the list.']);
        }

        $paper->forceFill(['created_by' => $teacher->id])->save();

        return back()->with('ok', 'Paper assigned to ' . $teacher->name . '.');
    }

    // ---- Staff / Admin: preview a paper as a student (nothing is saved) ----
    public function preview(HybridExamPaper $paper)
    {
        $role = strtolower((string) auth()->user()?->role?->name);
        abort_unless(in_array($role, ['admin', 'staff'], true), 403);

        $paper->load('questions.options');
        $questions = $paper->questions->sortBy('sort_order')->values();

        if ($questions->isEmpty()) {
            return redirect()->route('staff.hybrid.papers.edit', $paper)
                ->withErrors(['preview' => 'Add at least one question before previewing.']);
        }

        return view('hybrid.manage.preview', compact('paper', 'questions'));
    }

    public function publish(HybridExamPaper $paper)
    {
        if ($paper->questions()->count() === 0) {
            return back()->withErrors(['publish' => 'Add at least one question before publishing.']);
        }

        $paper->update(['status' => 'published']);
        return back()->with('ok', 'Exam published.');
    }

    public function close(HybridExamPaper $paper)
    {
        if ($paper->status !== 'published') {
            return back()->withErrors(['close' => 'Only a published exam can be closed.']);
        }

        $paper->update(['status' => 'closed']);
        return back()->with('ok', 'Exam closed. Students can no longer start it.');
    }

    public function addQuestion(Request $r, HybridExamPaper $paper)
    {
        $data = $r->validate([
            'type'             => 'required|in:mcq,theory,practical',
            'prompt'           => 'required|string',
            'marks'            => 'required|integer|min:1',
            'practical_accept' => 'nullable|string|max:100',
            'options'          => 'array',
            'options.*.text'   => 'nullable|string',
            'correct_index'    => 'nullable|integer',
        ]);

        $options = [];
        if ($data['type'] === 'mcq') {
            foreach ($data['options'] ?? [] as $i => $opt) {
                $text = trim($opt['text'] ?? '');
                if ($text !== '') {
                    $options[$i] = $text;
                }
            }

            if (count($options) < 2) {
                return back()->withInput()->withErrors(['options' => 'Add at least two options.']);
            }
            if (! array_key_exists((int) ($data['correct_index'] ?? -1), $options)) {
                return back()->withInput()->withErrors(['options' => 'Select a correct answer that has text.']);
            }
        }

        DB::transaction(function () use ($data, $paper, $options) {
            $q = HybridExamQuestion::create([
                'hybrid_exam_paper_id' => $paper->id,
                'type'                 => $data['type'],
                'prompt'               => $data['prompt'],
                'marks'                => $data['marks'],
                'sort_order'           => ($paper->questions()->max('sort_order') ?? 0) + 1,
                'practical_accept'     => $data['practical_accept'] ?? null,
            ]);

            $n = 0;
            foreach ($options as $i => $text) {
                HybridExamOption::create([
                    'hybrid_exam_question_id' => $q->id,
                    'label'       => chr(65 + $n++),
                    'option_text' => $text,
                    'is_correct'  => (int) $data['correct_index'] === $i,
                ]);
            }
        });

        return back()->with('ok', 'Question added.');
    }

    // ---- Teacher: Excel template ----
    public function downloadTemplate()
    {
        $book  = new Spreadsheet();
        $sheet = $book->getActiveSheet()->setTitle('Questions');

        $headers = ['type', 'question', 'marks', 'option_a', 'option_b', 'option_c', 'option_d', 'option_e', 'correct', 'accepted_files'];
        $sheet->fromArray($headers, null, 'A1');

        $sheet->fromArray([
            ['mcq', 'Which of these is a prime number?', 1, '4', '6', '7', '9', '', 'C', ''],
            ['mcq', 'The capital of Nigeria is ____.', 1, 'Lagos', 'Abuja', 'Kano', 'Port Harcourt', '', 'B', ''],
            ['theory', 'Explain the process of photosynthesis.', 10, '', '', '', '', '', '', ''],
            ['practical', 'Upload a photo of your completed circuit diagram.', 15, '', '', '', '', '', '', 'pdf,jpg,png'],
        ], null, 'A2');

        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '0A1F44']],
        ]);
        foreach (['A' => 12, 'B' => 60, 'C' => 8, 'D' => 22, 'E' => 22, 'F' => 22, 'G' => 22, 'H' => 22, 'I' => 10, 'J' => 18] as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }
        $sheet->freezePane('A2');

        $help = $book->createSheet()->setTitle('Instructions');
        $help->fromArray([
            ['Column', 'What to enter'],
            ['type', 'mcq, theory or practical (required)'],
            ['question', 'The question text (required)'],
            ['marks', 'Whole number, 1 or more. Blank means 1'],
            ['option_a to option_e', 'MCQ only. Fill at least two options'],
            ['correct', 'MCQ only. The letter of the correct option, A to E'],
            ['accepted_files', 'Practical only. File types students may upload, e.g. pdf,jpg,png. Blank means pdf,jpg,png'],
            ['', ''],
            ['Notes', 'Delete the example rows before uploading. Up to 500 rows per file. If any row has a problem, nothing is imported and you will see which rows to fix.'],
        ], null, 'A1');
        $help->getStyle('A1:B1')->getFont()->setBold(true);
        $help->getColumnDimension('A')->setWidth(22);
        $help->getColumnDimension('B')->setWidth(90);
        $book->setActiveSheetIndex(0);

        return response()->streamDownload(function () use ($book) {
            (new Xlsx($book))->save('php://output');
        }, 'hybrid_exam_questions_template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    // ---- Teacher: import questions ----
    public function importQuestions(Request $r, HybridExamPaper $paper)
    {
        if ($paper->status !== 'draft') {
            return back()->withErrors(['import_file' => 'Questions can only be imported while the paper is a draft.']);
        }

        $r->validate([
            'import_file' => 'required|file|mimes:xlsx,xls,csv,txt|max:5120',
        ], [
            'import_file.required' => 'Choose an Excel or CSV file to upload.',
            'import_file.mimes'    => 'The file must be .xlsx, .xls or .csv.',
            'import_file.max'      => 'The file must be 5 MB or smaller.',
        ]);

        try {
            $rows = IOFactory::load($r->file('import_file')->getRealPath())
                ->getSheet(0)
                ->toArray(null, true, true, false);
        } catch (\Throwable $e) {
            return back()->withErrors(['import_file' => 'That file could not be read. Download the template and try again.']);
        }

        if (count($rows) < 2) {
            return back()->withErrors(['import_file' => 'The file has no questions. Add rows under the header row.']);
        }

        $aliases = [
            'type'           => ['type', 'question_type'],
            'question'       => ['question', 'prompt', 'question_text'],
            'marks'          => ['marks', 'mark', 'score'],
            'option_a'       => ['option_a', 'a'],
            'option_b'       => ['option_b', 'b'],
            'option_c'       => ['option_c', 'c'],
            'option_d'       => ['option_d', 'd'],
            'option_e'       => ['option_e', 'e'],
            'correct'        => ['correct', 'correct_answer', 'answer', 'correct_option'],
            'accepted_files' => ['accepted_files', 'accept', 'file_types', 'practical_accept'],
        ];

        $col = [];
        foreach ($rows[0] as $i => $h) {
            $h = strtolower(trim(preg_replace('/[\s\-]+/', '_', (string) $h), '_'));
            foreach ($aliases as $key => $names) {
                if (in_array($h, $names, true) && ! isset($col[$key])) {
                    $col[$key] = $i;
                }
            }
        }

        foreach (['type', 'question'] as $need) {
            if (! isset($col[$need])) {
                return back()->withErrors(['import_file' => "The header row is missing a \"{$need}\" column. Use the template."]);
            }
        }

        $cell = fn (array $row, string $key) => isset($col[$key]) ? trim((string) ($row[$col[$key]] ?? '')) : '';

        $typeMap = [
            'mcq' => 'mcq', 'multiple choice' => 'mcq', 'multiple_choice' => 'mcq', 'objective' => 'mcq',
            'theory' => 'theory', 'essay' => 'theory', 'written' => 'theory',
            'practical' => 'practical', 'upload' => 'practical', 'file upload' => 'practical',
        ];

        $parsed = [];
        $errors = [];

        foreach ($rows as $idx => $row) {
            if ($idx === 0) continue;
            $line = $idx + 1;

            if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) continue;

            if (count($parsed) >= 500) {
                $errors[] = 'Only the first 500 questions can be imported at a time. Split the file and upload it in parts.';
                break;
            }

            $type   = $typeMap[strtolower($cell($row, 'type'))] ?? null;
            $prompt = $cell($row, 'question');
            $marksRaw = $cell($row, 'marks');

            if (! $type) { $errors[] = "Row {$line}: type must be mcq, theory or practical."; continue; }
            if ($prompt === '') { $errors[] = "Row {$line}: the question text is empty."; continue; }

            if ($marksRaw === '') {
                $marks = 1;
            } elseif (is_numeric($marksRaw) && (int) $marksRaw == (float) $marksRaw && (int) $marksRaw >= 1) {
                $marks = (int) $marksRaw;
            } else {
                $errors[] = "Row {$line}: marks must be a whole number of 1 or more.";
                continue;
            }

            $item = ['type' => $type, 'prompt' => $prompt, 'marks' => $marks, 'options' => [], 'correct' => null, 'accept' => null];

            if ($type === 'mcq') {
                foreach (['a', 'b', 'c', 'd', 'e'] as $letter) {
                    $text = $cell($row, "option_{$letter}");
                    if ($text !== '') $item['options'][strtoupper($letter)] = $text;
                }

                $correct = strtoupper($cell($row, 'correct'));
                if (ctype_digit($correct) && (int) $correct >= 1 && (int) $correct <= 5) {
                    $correct = chr(64 + (int) $correct);
                }

                if (count($item['options']) < 2) { $errors[] = "Row {$line}: an MCQ needs at least two options."; continue; }
                if (! isset($item['options'][$correct])) { $errors[] = "Row {$line}: \"correct\" must be the letter of a filled option (A to E)."; continue; }

                $item['correct'] = $correct;
            }

            if ($type === 'practical') {
                $accept = strtolower(preg_replace('/[^a-z0-9,]/i', '', str_replace([' ', ';', '.'], ['', ',', ''], $cell($row, 'accepted_files'))));
                $item['accept'] = $accept !== '' ? mb_substr($accept, 0, 100) : 'pdf,jpg,png';
            }

            $parsed[] = $item;
        }

        if ($errors) {
            return back()->with('import_errors', array_slice($errors, 0, 25))
                ->withErrors(['import_file' => count($errors) . ' problem' . (count($errors) === 1 ? '' : 's') . ' found. Nothing was imported. Fix the rows below and upload again.']);
        }

        if (! $parsed) {
            return back()->withErrors(['import_file' => 'No questions were found in the file.']);
        }

        DB::transaction(function () use ($parsed, $paper) {
            $order = ($paper->questions()->max('sort_order') ?? 0);

            foreach ($parsed as $p) {
                $q = HybridExamQuestion::create([
                    'hybrid_exam_paper_id' => $paper->id,
                    'type'                 => $p['type'],
                    'prompt'               => $p['prompt'],
                    'marks'                => $p['marks'],
                    'sort_order'           => ++$order,
                    'practical_accept'     => $p['accept'],
                ]);

                foreach ($p['options'] as $label => $text) {
                    HybridExamOption::create([
                        'hybrid_exam_question_id' => $q->id,
                        'label'       => $label,
                        'option_text' => $text,
                        'is_correct'  => $label === $p['correct'],
                    ]);
                }
            }

            $types = collect($parsed)->pluck('type')->unique();
            $paper->update([
                'has_mcq'       => $paper->has_mcq       || $types->contains('mcq'),
                'has_theory'    => $paper->has_theory    || $types->contains('theory'),
                'has_practical' => $paper->has_practical || $types->contains('practical'),
            ]);
        });

        $c = collect($parsed)->countBy('type');
        $summary = collect(['mcq' => 'multiple choice', 'theory' => 'theory', 'practical' => 'practical'])
            ->filter(fn ($l, $k) => $c->get($k))
            ->map(fn ($l, $k) => $c->get($k) . ' ' . $l)
            ->implode(', ');

        return back()->with('ok', count($parsed) . ' questions imported (' . $summary . ').');
    }

    // ---- Teacher: attempts / grading queue ----
    public function attempts(Request $r)
    {
        $status = in_array($r->query('status'), ['pending', 'graded', 'all'], true)
            ? $r->query('status')
            : 'pending';

        $base = HybridExamAttempt::query()
            ->when(! $this->isAdmin(), fn ($q) => $q->whereHas(
                'paper', fn ($p) => $p->where('created_by', auth()->id())
            ));

        $counts = [
            'pending' => (clone $base)->whereIn('status', self::PENDING)->count(),
            'graded'  => (clone $base)->where('status', 'graded')->count(),
            'all'     => (clone $base)->whereNotNull('submitted_at')->count(),
        ];

        $attempts = (clone $base)
            ->with('paper')
            ->when($status === 'pending', fn ($q) => $q->whereIn('status', self::PENDING))
            ->when($status === 'graded',  fn ($q) => $q->where('status', 'graded'))
            ->when($status === 'all',     fn ($q) => $q->whereNotNull('submitted_at'))
            ->orderByDesc('submitted_at')
            ->paginate(20)
            ->withQueryString();

        $this->attachStudentNames($attempts->getCollection());

        return view('hybrid.manage.attempts', compact('attempts', 'status', 'counts'));
    }

    // ---- Teacher: save grades and finalise ----
    public function saveGrades(Request $r, HybridExamAttempt $attempt)
    {
        $attempt->loadMissing('paper.questions');

        abort_unless(
            $this->isAdmin() || (int) $attempt->paper->created_by === (int) auth()->id(),
            403
        );
        abort_unless(
            in_array($attempt->status, [...self::PENDING, 'graded'], true),
            403,
            'This attempt has not been submitted yet.'
        );

        $questions = $attempt->paper->questions->whereIn('type', ['theory', 'practical']);

        $rules = ['marks' => 'array', 'notes' => 'array'];
        $names = [];
        $number = 0;

        foreach ($questions as $q) {
            $number++;
            $rules["marks.{$q->id}"] = ['required', 'integer', 'min:0', 'max:' . $q->marks];
            $rules["notes.{$q->id}"] = ['nullable', 'string', 'max:1000'];
            $names["marks.{$q->id}"] = "marks for question {$number}";
            $names["notes.{$q->id}"] = "note for question {$number}";
        }

        $data = $r->validate($rules, [], $names);

        DB::transaction(function () use ($attempt, $questions, $data) {
            $scores = ['theory' => 0, 'practical' => 0];

            foreach ($questions as $q) {
                $marks = (int) $data['marks'][$q->id];

                $attempt->answers()
                    ->firstOrNew(['hybrid_exam_question_id' => $q->id])
                    ->forceFill([
                        'awarded_marks' => $marks,
                        'grader_note'   => $data['notes'][$q->id] ?? null,
                    ])
                    ->save();

                $scores[$q->type] += $marks;
            }

            $summary = [
                'status'          => 'graded',
                'theory_score'    => $scores['theory'],
                'practical_score' => $scores['practical'],
                'total_score'     => (int) $attempt->mcq_score + array_sum($scores),
                'graded_by'       => auth()->id(),
                'graded_at'       => now(),
            ];

            // Only write the columns that exist on the attempts table.
            $columns = Schema::getColumnListing($attempt->getTable());

            $attempt->forceFill(Arr::only($summary, $columns))->save();
        });

        return back()->with('ok', 'Grades saved and finalised.');
    }
}