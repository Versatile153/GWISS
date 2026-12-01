<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExamTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [
            ['What is 2 + 2?', '1', '2', '3', '4', 'D'],
            ['Who is the father of Computer?', 'Charles Babbage', 'Bill Gates', 'Steve Jobs', 'Mark Zuckerberg', 'A'],
        ];
    }

    public function headings(): array
    {
        return ['question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_option'];
    }
}