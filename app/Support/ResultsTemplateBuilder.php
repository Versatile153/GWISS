<?php

namespace App\Support;

use App\Models\ResultColumn;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResultsTemplateBuilder
{
    public static function downloadForClass(
        ?SchoolClass $schoolClass,
        string $term,
        ?string $session
    ): StreamedResponse {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(self::sheetTitle($schoolClass));

        // 1. Fetch dynamic columns from the database
        $dbColumns = ResultColumn::ordered()->get();
        
        // If the DB is empty, fallback to defaults so the sheet doesn't break
        if ($dbColumns->isEmpty()) {
            $dbColumns = collect([
                (object)['label' => 'CAT 1'],
                (object)['label' => 'CAT 2'],
                (object)['label' => 'EXAM (60)'],
            ]);
        }

        $students = self::studentsForClass($schoolClass);

        $row = 1;

        // ---- Header Row ----
        $col = 1; // A
        $sheet->setCellValueByColumnAndRow($col++, $row, 'ADM NO');
        $sheet->setCellValueByColumnAndRow($col++, $row, 'FULL NAME');
        $sheet->setCellValueByColumnAndRow($col++, $row, 'GENDER');
        
        // Inject SUBJECTS column
        $subjectCol = $col;
        $sheet->setCellValueByColumnAndRow($col++, $row, 'SUBJECTS');

        // Dynamic Score Columns
        $scoreStartCol = $col;
        foreach ($dbColumns as $sc) {
            $sheet->setCellValueByColumnAndRow($col++, $row, $sc->label);
            $sheet->getColumnDimensionByColumn($col - 1)->setWidth(max(12, strlen($sc->label) + 2));
        }
        $scoreEndCol = $col - 1;

        // Append Tail Columns
        $totalCol    = $col++;
        $gradeCol    = $col++;
        $positionCol = $col++;
        $remarkCol   = $col++;

        $sheet->setCellValueByColumnAndRow($totalCol,    $row, 'TOTAL (100)');
        $sheet->setCellValueByColumnAndRow($gradeCol,    $row, 'GRADE');
        $sheet->setCellValueByColumnAndRow($positionCol, $row, 'POSITION');
        $sheet->setCellValueByColumnAndRow($remarkCol,   $row, 'REMARK');

        $lastCol = $col - 1;
        self::styleHeaderRow($sheet, 1, $lastCol, $row);
        $row++;

        // Set column widths for readability
        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getColumnDimension('B')->setWidth(28);
        $sheet->getColumnDimension('C')->setWidth(10);
        $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($subjectCol))->setWidth(28);
        $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($positionCol))->setWidth(12);
        $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($remarkCol))->setWidth(14);

        // ---- Student Rows (Each student appears exactly ONCE) ----
        foreach ($students as $student) {
            /** @var Student|null $profile */
            $profile = $student->studentProfile;

            $admNo  = $profile?->admission_number ?? '';
            $name   = $profile?->full_name ?: $student->name;
            $gender = $profile?->gender ?? '';

            $sheet->setCellValueByColumnAndRow(1, $row, $admNo);
            $sheet->setCellValueByColumnAndRow(2, $row, $name);
            $sheet->setCellValueByColumnAndRow(3, $row, $gender);
            
            // SUBJECTS column is left blank
            $sheet->setCellValueByColumnAndRow($subjectCol, $row, '');
            
            // Blank score cells
            for ($c = $scoreStartCol; $c <= $scoreEndCol; $c++) {
                $sheet->setCellValueByColumnAndRow($c, $row, '');
            }

            // Total Formula
            $totalLetter = Coordinate::stringFromColumnIndex($totalCol);
            $scoreRange  = Coordinate::stringFromColumnIndex($scoreStartCol)
                . $row . ':' . Coordinate::stringFromColumnIndex($scoreEndCol) . $row;

            $sheet->setCellValueByColumnAndRow(
                $totalCol,
                $row,
                "=IF(COUNT({$scoreRange})=0,\"\",SUM({$scoreRange}))"
            );

            // Grade Formula
            $gradeLetter = Coordinate::stringFromColumnIndex($gradeCol);
            $sheet->setCellValueByColumnAndRow(
                $gradeCol,
                $row,
                "=IF({$totalLetter}{$row}=\"\",\"\","
                . "IF({$totalLetter}{$row}>=75,\"A\","
                . "IF({$totalLetter}{$row}>=60,\"B\","
                . "IF({$totalLetter}{$row}>=50,\"C\","
                . "IF({$totalLetter}{$row}>=40,\"D\",\"F\")))))"
            );

            // POSITION is left blank
            $sheet->setCellValueByColumnAndRow($positionCol, $row, '');

            // Remark Formula
            $sheet->setCellValueByColumnAndRow(
                $remarkCol,
                $row,
                "=IF({$totalLetter}{$row}=\"\",\"\","
                . "IF({$totalLetter}{$row}>=50,\"DIST\",\"FAIL\"))"
            );

            $row++;
        }

        $filename = sprintf(
            'results_%s_%s_%s.xlsx',
            preg_replace('/\s+/', '_', $schoolClass?->name ?? 'class'),
            preg_replace('/\s+/', '_', $term ?: 'term'),
            preg_replace('#[^0-9]#', '', $session ?? '') ?: 'session'
        );

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private static function sheetTitle(?SchoolClass $schoolClass): string
    {
        $name = $schoolClass?->name ?? 'Results';
        return substr(preg_replace('#[:\\\\/?*\[\]]#', '_', $name), 0, 31);
    }

    private static function studentsForClass(?SchoolClass $schoolClass)
    {
        if (!$schoolClass) {
            return User::whereHas('role', fn ($q) => $q->where('name', 'student'))
                ->with('studentProfile')
                ->orderBy('name')
                ->get();
        }

        $query = User::query()
            ->with('studentProfile')
            ->whereHas('role', fn ($q) => $q->where('name', 'student'));

        $viaPivot = (clone $query)
            ->whereHas('classes', fn ($q) => $q->where('school_classes.id', $schoolClass->id))
            ->orderBy('name')
            ->get();

        if ($viaPivot->isNotEmpty()) {
            return $viaPivot;
        }

        return $query
            ->whereHas('studentProfile', fn ($q) => $q->where('class_level', $schoolClass->name))
            ->orderBy('name')
            ->get();
    }

    private static function styleHeaderRow($sheet, int $startCol, int $endCol, int $row): void
    {
        for ($c = $startCol; $c <= $endCol; $c++) {
            $letter = Coordinate::stringFromColumnIndex($c);
            $cell = "{$letter}{$row}";
            $sheet->getStyle($cell)->getFont()->setBold(true);
            $sheet->getStyle($cell)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($cell)->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);
        }
    }
}