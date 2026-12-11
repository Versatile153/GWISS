<?php

namespace App\Exports;

use App\Models\ResultColumn;
use App\Models\SchoolClass;
use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Pre-filled score template for one class:
 *
 *     ADM NO | FULL NAME | CAT 1 | CAT 2 | EXAM (60)
 *
 * Only the score columns from the result_columns table are included. TOTAL, GRADE, POSITION
 * and REMARK are worked out by the system, so they are not in the template.
 * The headings come from the database, so the template and the importer always agree.
 *
 * Tip: put the maximum in each column label in result_columns, e.g. "CAT 1 (20)",
 * "CAT 2 (20)", "EXAM (60)". The number in brackets becomes the validation limit.
 */
class ResultTemplateExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    /** Columns before the scores: A = ADM NO, B = FULL NAME. Scores start at column C. */
    private const FIRST_SCORE_COLUMN = 3;

    private const NAVY       = '0A1F44';
    private const INPUT_FILL = 'FFF9E6';
    private const BAND_FILL  = 'F3F5F9';
    private const BORDER     = 'BFC7D5';

    protected $class;
    protected $term;
    protected $session;
    protected $columns;
    protected array $rows = [];

    public function __construct($classId, $term, $session)
    {
        $this->class   = $classId ? SchoolClass::find($classId) : null;
        $this->term    = $term;
        $this->session = $session;
        $this->columns = ResultColumn::ordered()->get();

        $students = $this->class ? $this->class->students : collect();

        // $class->students may hand back Student models OR User accounts that have a
        // student profile. Work out both the profile and the account for either case.
        // Students rows are linked to User accounts by students.user_id (one query for all).
        $profiles = ($students->isNotEmpty() && ! ($students->first() instanceof Student))
            ? Student::whereIn('user_id', $students->pluck('id'))->get()->keyBy('user_id')
            : collect();

        $profile = function ($s) use ($profiles) {
            if ($s instanceof Student) {
                return $s;
            }

            return $profiles->get($s->id);
        };

        $account = fn ($s) => $s instanceof Student ? $s->user : $s;

        $tidy = fn ($v) => strtoupper(trim(preg_replace('/\s+/', ' ', (string) $v)));

        // Name: the student profile's full name first, then the user account's name.
        $name = function ($s) use ($profile, $account, $tidy) {
            $p    = $profile($s);
            $full = $p ? $tidy($p->full_name) : '';

            if ($full !== '') {
                return $full;
            }

            $acc = $account($s);

            return $tidy($acc->name ?? '');
        };

        // Admission number lives on the student profile.
        $adm = function ($s) use ($profile) {
            $p = $profile($s);

            return trim((string) ($p->admission_number ?? $s->admission_number ?? ''));
        };

        foreach ($students->sortBy(fn ($s) => $name($s))->values() as $student) {
            $row = [
                $adm($student),                        // the importer matches students on this
                $name($student),
            ];

            foreach ($this->columns as $col) {
                $row[] = null;                          // left blank for the teacher to fill
            }

            $this->rows[] = $row;
        }
    }

    /** results_Basic_7_Diamond_Mathematics_First_20252026.xlsx (the subject is optional) */
    public static function fileName($class, $term, $session, ?string $subject = null): string
    {
        $clean = fn ($v) => trim((string) preg_replace('/[^A-Za-z0-9]+/', '_', (string) $v), '_');

        $parts = array_filter([
            'results',
            $clean($class->name ?? ''),
            $subject ? $clean($subject) : null,
            $clean($term),
            preg_replace('/[^0-9A-Za-z]/', '', (string) $session),
        ]);

        return implode('_', $parts) . '.xlsx';
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return array_merge(
            ['ADM NO', 'FULL NAME'],
            $this->columns->map(fn ($c) => (string) $c->label)->all()
        );
    }

    public function styles(Worksheet $sheet)
    {
        $lastCol = Coordinate::stringFromColumnIndex(self::FIRST_SCORE_COLUMN - 1 + max(1, $this->columns->count()));
        $lastRow = count($this->rows) + 1;

        $border = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => self::BORDER],
                ],
            ],
        ];

        // ---- Header row ----
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray($border + [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::NAVY]],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'wrapText'   => true,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        if ($lastRow > 1) {
            // ---- Body: borders, vertical centring, row height ----
            $sheet->getStyle("A2:{$lastCol}{$lastRow}")->applyFromArray($border + [
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            for ($r = 2; $r <= $lastRow; $r++) {
                $sheet->getRowDimension($r)->setRowHeight(20);

                // Light banding on ADM NO / FULL NAME for easier reading across the row.
                if ($r % 2 === 1) {
                    $sheet->getStyle("A{$r}:B{$r}")->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB(self::BAND_FILL);
                }
            }

            // ADM NO: stored as text so leading zeros are never lost.
            $sheet->getStyle("A2:A{$lastRow}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            $sheet->getStyle("A2:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // FULL NAME: bold, left aligned with a little padding.
            $sheet->getStyle("B2:B{$lastRow}")->applyFromArray([
                'font'      => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'indent' => 1],
            ]);

            // ---- Score columns ----
            foreach ($this->columns as $i => $col) {
                $letter = Coordinate::stringFromColumnIndex(self::FIRST_SCORE_COLUMN + $i);
                $range  = "{$letter}2:{$letter}{$lastRow}";

                // Light fill so teachers can see which cells to type in.
                $sheet->getStyle($range)->applyFromArray([
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::INPUT_FILL]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Numbers only, and never above the maximum written in the heading,
                // e.g. "EXAM (60)" only accepts 0 to 60.
                $max = preg_match('/\((\d+(?:\.\d+)?)\)/', (string) $col->label, $m) ? $m[1] : null;

                $v = new DataValidation();
                $v->setType(DataValidation::TYPE_DECIMAL)
                  ->setErrorStyle(DataValidation::STYLE_STOP)
                  ->setAllowBlank(true)
                  ->setShowErrorMessage(true)
                  ->setErrorTitle('Invalid score');

                if ($max !== null) {
                    $v->setOperator(DataValidation::OPERATOR_BETWEEN)
                      ->setFormula1('0')
                      ->setFormula2($max)
                      ->setError("Enter a number from 0 to {$max}.")
                      ->setShowInputMessage(true)
                      ->setPromptTitle((string) $col->label)
                      ->setPrompt("Score from 0 to {$max}. Leave blank if absent.");
                } else {
                    // No maximum in the label: at least stop text and negative numbers.
                    $v->setOperator(DataValidation::OPERATOR_GREATERTHANOREQUAL)
                      ->setFormula1('0')
                      ->setError('Enter a number of 0 or more.');
                }

                // One rule for the whole column range (much lighter than one per cell).
                $sheet->setDataValidation($range, $v);
            }
        }

        // ---- View and print ----
        $sheet->freezePane('C2');
        $sheet->getSheetView()->setZoomScale(110);
        $sheet->getPageSetup()
            ->setOrientation('portrait')
            ->setFitToPage(true)
            ->setFitToWidth(1)
            ->setFitToHeight(0)
            ->setRowsToRepeatAtTopByStartAndEnd(1, 1);

        return [];
    }

    public function columnWidths(): array
    {
        $widths = ['A' => 16, 'B' => 40];

        foreach ($this->columns as $i => $col) {
            $widths[Coordinate::stringFromColumnIndex(self::FIRST_SCORE_COLUMN + $i)] = 14;
        }

        return $widths;
    }

    public function title(): string
    {
        $name = $this->class->name ?? 'Result Template';

        return mb_substr((string) preg_replace('/[\\\\\/\?\*\[\]:]/', ' ', (string) $name), 0, 31);
    }
}