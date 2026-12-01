<?php
namespace App\Imports;

use App\Models\CbtQuestion;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class CbtQuestionsImport implements ToModel, WithHeadingRow, SkipsOnFailure
{
    use SkipsFailures;

    public function __construct(private int $examId) {}

    public function model(array $row)
    {
        // Normalise header keys once (trim + lowercase + collapse spaces to _)
        $r = [];
        foreach ($row as $k => $v) {
            $key = strtolower(trim((string) $k));
            $key = preg_replace('/[\s\-]+/', '_', $key);
            $r[$key] = is_string($v) ? trim($v) : $v;
        }

        $question = $r['question'] ?? $r['question_text'] ?? $r['question_'] ?? null;
        $correct  = $r['correct_answer'] ?? $r['correct_option'] ?? $r['answer'] ?? null;

        // Skip completely empty rows (excel often leaves trailing blanks)
        if (blank($question) && blank($correct)) {
            return null;
        }

        // Validate minimum required fields before attempting insert
        if (blank($question)) {
            throw new \RuntimeException(
                'Row is missing the "question" column. Make sure the header row contains: ' .
                'question, option_a, option_b, option_c, option_d, correct_answer, marks.'
            );
        }

        $correct = strtoupper((string) $correct);
        if (! in_array($correct, ['A', 'B', 'C', 'D'], true)) {
            throw new \RuntimeException(
                "Row's correct_answer must be A, B, C, or D (got: \"{$correct}\")."
            );
        }

        return new CbtQuestion([
            'cbt_exam_id'    => $this->examId,
            'question'       => $question,
            'option_a'       => $r['option_a'] ?? $r['a'] ?? null,
            'option_b'       => $r['option_b'] ?? $r['b'] ?? null,
            'option_c'       => $r['option_c'] ?? $r['c'] ?? null,
            'option_d'       => $r['option_d'] ?? $r['d'] ?? null,
            'correct_answer' => $correct,
            'marks'          => (int) ($r['marks'] ?? 1),
        ]);
    }
}