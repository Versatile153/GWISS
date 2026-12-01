<?php

namespace App\Http\Controllers;

use App\Models\CbtExam;
use App\Models\CbtQuestion;
use Illuminate\Http\Request;

class ExamPracticeController extends Controller
{
    /**
     * Display all practice exams (public).
     */
    public function index()
    {
        // One card per group: take the first row of each group_code
        $exams = CbtExam::query()
            ->whereIn('id', function ($query) {
                $query->selectRaw('MIN(id)')
                    ->from('cbt_exams')
                    ->whereNotNull('group_code')
                    ->groupBy('group_code');
            })
            ->latest('id')
            ->paginate(12);

        // Add up the questions from every subject in each group
        $totals = CbtExam::query()
            ->whereIn('group_code', $exams->pluck('group_code'))
            ->withCount('questions')
            ->get()
            ->groupBy('group_code')
            ->map(fn ($group) => $group->sum('questions_count'));

        $exams->getCollection()->each(function ($exam) use ($totals) {
            $exam->questions_count = $totals->get($exam->group_code, 0);
        });

        // Standalone (non-grouped) exams
        $standalone = CbtExam::query()
            ->whereNull('group_code')
            ->withCount('questions')
            ->latest('id')
            ->get();

        return view('exam-practice.index', compact('exams', 'standalone'));
    }

    /**
     * Take an exam (every subject, if it is a grouped exam).
     */
    public function show(CbtExam $exam)
    {
        [$papers, $examIds] = $this->loadPapers($exam);
        $result = null;

        return view('exam-practice.show', compact('exam', 'papers', 'examIds', 'result'));
    }

    /**
     * Mark the submitted answers and show the result slip. Nothing is saved.
     */
    public function submit(Request $request, CbtExam $exam)
    {
        $data = $request->validate([
            'candidate' => ['nullable', 'string', 'max:80'],
            'answers'   => ['nullable', 'array'],
            'answers.*' => ['in:A,B,C,D,E'],
        ]);

        [$papers, $examIds] = $this->loadPapers($exam);

        $answers = $data['answers'] ?? [];
        $rows    = [];
        $correct = $total = $unmarked = 0;

        foreach ($papers as $paper) {
            $score = $marked = 0;

            foreach ($paper['questions'] as $question) {
                // Questions without a readable correct answer are not counted
                if ($question['correct'] === null) {
                    $unmarked++;
                    continue;
                }

                $marked++;

                if (($answers[$question['id']] ?? null) === $question['correct']) {
                    $score++;
                }
            }

            $rows[]   = ['name' => $paper['name'], 'correct' => $score, 'total' => $marked];
            $correct += $score;
            $total   += $marked;
        }

        $result = [
            'candidate' => $data['candidate'] ?? null,
            'answers'   => $answers,
            'rows'      => $rows,
            'correct'   => $correct,
            'total'     => $total,
            'unmarked'  => $unmarked,
        ];

        return view('exam-practice.show', compact('exam', 'papers', 'examIds', 'result'));
    }

    /**
     * Returns [papers, exam ids]. A paper is one subject with its questions.
     */
    private function loadPapers(CbtExam $exam): array
    {
        $subjects = CbtExam::query()
            ->when(
                $exam->group_code,
                fn ($query) => $query->where('group_code', $exam->group_code),
                fn ($query) => $query->whereKey($exam->id)
            )
            ->orderBy('id')
            ->get();

        $questions = CbtQuestion::query()
            ->whereIn('cbt_exam_id', $subjects->pluck('id'))
            ->orderBy('id')
            ->get()
            ->groupBy('cbt_exam_id');

        $papers = [];

        foreach ($subjects as $subject) {
            $items = [];

            foreach ($questions->get($subject->id, []) as $question) {
                $items[] = $this->present($question);
            }

            if ($items) {
                $papers[] = [
                    'name'      => ucfirst($subject->subject ?: 'Paper'),
                    'questions' => $items,
                ];
            }
        }

        return [$papers, $subjects->pluck('id')];
    }

    /**
     * Puts a question row into one standard shape, whichever common column names it uses.
     */
    private function present(CbtQuestion $question): array
    {
        $row = array_change_key_case($question->getAttributes(), CASE_LOWER);

        // Some tables keep all options in one JSON "options" column
        $list = $row['options'] ?? null;
        $list = is_string($list) ? json_decode($list, true) : $list;

        $options = [];

        foreach (['A', 'B', 'C', 'D', 'E'] as $index => $letter) {
            $l     = strtolower($letter);
            $value = $this->firstFilled($row, ["option_{$l}", "opt_{$l}", "option{$l}", $l]);

            if ($value === null && is_array($list)) {
                $value = $this->firstFilled($list, [$letter, $l, $index]);
            }

            if ($value !== null) {
                $options[$letter] = $value;
            }
        }

        return [
            'id'      => $question->id,
            'text'    => $this->firstFilled($row, ['question_text', 'question', 'text', 'body']),
            'options' => $options,
            'correct' => $this->correctLetter(
                $this->firstFilled($row, ['correct_option', 'correct_answer', 'answer', 'correct']),
                $options
            ),
        ];
    }

    /** First non-empty value among the given keys. */
    private function firstFilled(array $row, array $keys): ?string
    {
        foreach ($keys as $key) {
            $value = $row[$key] ?? null;

            if (is_scalar($value) && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        return null;
    }

    /**
     * Reads the correct answer as a letter.
     * Accepts "A", "a", "option_a" or the full text of the correct option.
     */
    private function correctLetter(?string $raw, array $options): ?string
    {
        if ($raw === null) {
            return null;
        }

        $letter = rtrim(str_replace(['OPTION_', 'OPTION '], '', strtoupper($raw)), '.)');

        if (isset($options[$letter])) {
            return $letter;
        }

        foreach ($options as $label => $text) {
            if (strcasecmp($raw, $text) === 0) {
                return $label;
            }
        }

        return null;
    }
}