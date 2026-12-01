<?php

namespace App\Exports;

use App\Models\SchoolClass;
use App\Models\Subject;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ResultTemplateExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $class;
    protected $term;
    protected $session;
    protected $rows = [];

    public function __construct($classId, $term, $session)
    {
        $this->class   = SchoolClass::find($classId);
        $this->term    = $term;
        $this->session = $session;

        // Build template rows: one row per student per subject
        $students = $this->class ? $this->class->students : collect();
        $subjects = $this->class
            ? $this->class->subjects()->orderBy('name')->get()
            : collect();

        foreach ($students as $student) {
            foreach ($subjects as $subject) {
                $this->rows[] = [
                    'admission_number' => $student->id,   // used for matching
                    'student_name'     => $student->name,
                    'subject'          => $subject->name,
                    'kick_off'         => 0,
                    'weekly'           => 0,
                    'assign'           => 0,
                    'project'          => 0,
                    'mid_term'         => 0,
                    'exam'             => 0,
                ];
            }
        }
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'admission_number',
            'student_name',
            'subject',
            'kick_off',
            'weekly',
            'assign',
            'project',
            'mid_term',
            'exam',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Style header row
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0A1F44']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Style the data rows lightly
        $lastRow = count($this->rows) + 1;
        if ($lastRow > 1) {
            $sheet->getStyle('A2:I' . $lastRow)->applyFromArray([
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        // Freeze first row
        $sheet->freezePane('A2');

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 18,
            'B' => 28,
            'C' => 26,
            'D' => 12,
            'E' => 12,
            'F' => 12,
            'G' => 12,
            'H' => 14,
            'I' => 12,
        ];
    }

    public function title(): string
    {
        return 'Result Template';
    }
}