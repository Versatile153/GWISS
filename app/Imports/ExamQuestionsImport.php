<?php
namespace App\Imports;

use App\Models\Exam;
use App\Models\ExamQuestion;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ExamQuestionsImport implements ToModel, WithHeadingRow
{
    public function __construct(public int $examId) {}

    public function model(array $row)
    {
        return new ExamQuestion([
            'exam_id' => $this->examId,
            'question_text' => $row['question'] ?? $row['question_text'] ?? 'Missing Question',
            'option_a' => $row['option_a'] ?? 'N/A',
            'option_b' => $row['option_b'] ?? 'N/A',
            'option_c' => $row['option_c'] ?? 'N/A',
            'option_d' => $row['option_d'] ?? 'N/A',
            'correct_option' => strtoupper($row['correct_option'] ?? 'A'),
        ]);
    }
}