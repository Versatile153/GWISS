<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MidTermTemplateExport implements FromCollection, WithHeadings, WithStyles
{
    protected $classLevel;
    protected $subjectName;

    // Add $subjectName to constructor
    public function __construct($classLevel, $subjectName, $session, $term)
    {
        $this->classLevel = $classLevel;
        $this->subjectName = $subjectName;
    }

    public function collection()
    {
        $students = Student::where('class_level', $this->classLevel)->orderBy('last_name')->get();
        
        $rows = [];
        foreach ($students as $student) {
            $rows[] = [
                'ADM NO'     => $student->admission_number,
                'FULL NAME'  => $student->first_name . ' ' . $student->last_name,
                'GENDER'     => ucfirst($student->gender),
                'SUBJECTS'   => $this->subjectName, // AUTO-FILL THE SUBJECT HERE
                'TMA'        => '',
                'CAT 1'      => '',
                'TOTAL'      => '', 
                'PERCENTAGE' => '',
                'GRADE'      => '',
                'REMARKS'    => ''
            ];
        }

        return collect($rows);
    }

    public function headings(): array
    {
        return [
            'ADM NO', 'FULL NAME', 'GENDER', 'SUBJECTS', 'TMA', 'CAT 1', 'TOTAL', 'PERCENTAGE', 'GRADE', 'REMARKS'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:J1')->getFont()->setBold(true);
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }
}