<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TimetableController extends Controller
{
    private const DAYS = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

    public function index(Request $request)
    {
        $session = $request->get('session', \App\Models\Setting::get('current_session', '2026/2027'));
        $term    = $request->get('term',    \App\Models\Setting::get('current_term',    'First Term'));
        $classId = $request->get('class_id');

        $classes = SchoolClass::orderBy('name')->get();
        $class   = $classId ? $classes->firstWhere('id', $classId) : null;

        // Needed by the "Add Slot" dropdowns in the view
        $subjects = Subject::orderBy('name')->get();
        $teachers = User::orderBy('name')->get(); // narrow to your staff role if you have one

        $slots = Timetable::with(['subject','staff'])
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId))
            ->forTerm($session, $term)
            ->orderByRaw("FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')")
            ->orderBy('start_time')
            ->get();

        return view('staff.timetable.index', compact(
            'classes','class','slots','session','term','classId','subjects','teachers'
        ));
    }

    public function storeManual(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'session'         => ['required', 'string', 'max:20'],
            'term'            => ['required', 'in:First Term,Second Term,Third Term'],
            'day'             => ['required', 'in:' . implode(',', self::DAYS)],
            'start_time'      => ['required', 'date_format:H:i'],
            'end_time'        => ['required', 'date_format:H:i', 'after:start_time'],
            'subject_id'      => ['nullable', 'exists:subjects,id'],
            'staff_id'        => ['nullable', 'exists:users,id'],
            'room'            => ['nullable', 'string', 'max:50'],
        ]);

        $conflict = Timetable::where('school_class_id', $data['school_class_id'])
            ->where('day', $data['day'])
            ->where(function ($q) use ($data) {
                $q->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                  ->orWhereBetween('end_time',   [$data['start_time'], $data['end_time']])
                  ->orWhere(fn ($q2) =>
                      $q2->where('start_time', '<=', $data['start_time'])
                         ->where('end_time',   '>=', $data['end_time']));
            })->exists();

        if ($conflict) {
            return back()->withErrors(['start_time' => 'This slot overlaps an existing timetable entry for that class.'])->withInput();
        }

        Timetable::create($data);

        return back()->with('status', 'Slot added.');
    }

    public function destroy(Timetable $timetable)
    {
        $timetable->delete();
        return back()->with('status', 'Slot removed.');
    }

    /**
     * Download a ready-to-fill Excel template (list layout).
     * The Subject and Teacher-email dropdowns come from your own database,
     * so names always match what the importer expects.
     */
    public function template()
    {
        $subjects = Subject::orderBy('name')->pluck('name')->values();
        $teachers = User::orderBy('name')->get(['name', 'email']);

        $book = new Spreadsheet();
        $book->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);

        // ---------- Sheet 1: Timetable (the sheet to fill in) ----------
        $ws = $book->getActiveSheet();
        $ws->setTitle('Timetable');

        foreach (['day', 'start_time', 'end_time', 'subject', 'teacher_email', 'room'] as $i => $h) {
            $ws->setCellValue(chr(65 + $i) . '1', $h);
        }
        $ws->getStyle('A1:F1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F3864']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $ws->getStyle('B2:C300')->getNumberFormat()->setFormatCode('h:mm AM/PM');
        foreach (['A' => 14, 'B' => 13, 'C' => 13, 'D' => 30, 'E' => 32, 'F' => 14] as $col => $w) {
            $ws->getColumnDimension($col)->setWidth($w);
        }
        $ws->freezePane('A2');

        $makeList = function (string $formula): DataValidation {
            $dv = new DataValidation();
            $dv->setType(DataValidation::TYPE_LIST);
            $dv->setErrorStyle(DataValidation::STYLE_WARNING);
            $dv->setAllowBlank(true);
            $dv->setShowErrorMessage(true);
            $dv->setErrorTitle('Check this value');
            $dv->setError('This value is not in the list. Please pick from the dropdown.');
            $dv->setFormula1($formula);
            return $dv;
        };

        $dayDv  = $makeList('"Monday,Tuesday,Wednesday,Thursday,Friday,Saturday"');
        $subjDv = $subjects->isNotEmpty() ? $makeList('Subjects!$A$2:$A$' . ($subjects->count() + 1)) : null;
        $mailDv = $teachers->isNotEmpty() ? $makeList('Teachers!$B$2:$B$' . ($teachers->count() + 1)) : null;

        for ($r = 2; $r <= 300; $r++) {
            $ws->getCell("A{$r}")->setDataValidation(clone $dayDv);
            if ($subjDv) $ws->getCell("D{$r}")->setDataValidation(clone $subjDv);
            if ($mailDv) $ws->getCell("E{$r}")->setDataValidation(clone $mailDv);
        }

        // ---------- Sheet 2: Instructions ----------
        $help = $book->createSheet();
        $help->setTitle('Instructions');
        $lines = [
            'HOW TO USE THIS TEMPLATE',
            '1. Fill in the "Timetable" sheet - one lesson per row. Do not change the headers in row 1.',
            '2. day: pick from the dropdown (Monday to Saturday).',
            '3. start_time / end_time: type a time such as 8:00 AM and 8:40 AM.',
            '4. subject: pick from the dropdown. The list comes from your school\'s Subjects, so names always match.',
            '5. teacher_email (optional): pick from the dropdown - see the "Teachers" sheet. room (optional): free text.',
            '6. Save, then go to Timetable Manager, choose the class, session and term, and upload this file.',
            '7. Tick "Replace existing" if you want this file to overwrite the current timetable for that class and term.',
            '',
            'EXAMPLE ROW (for reference only - this sheet is ignored by the importer)',
        ];
        foreach ($lines as $i => $line) {
            $help->setCellValue('A' . ($i + 1), $line);
        }
        $help->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $help->getStyle('A10')->getFont()->setBold(true);

        foreach (['day', 'start_time', 'end_time', 'subject', 'teacher_email', 'room'] as $i => $h) {
            $help->setCellValue(chr(65 + $i) . '11', $h);
        }
        $help->getStyle('A11:F11')->getFont()->setBold(true);
        foreach (['Monday', '8:00 AM', '8:40 AM', $subjects->first() ?? 'Mathematics', 'teacher@example.com', 'Room 1'] as $i => $v) {
            $help->setCellValueExplicit(chr(65 + $i) . '12', $v, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        }
        foreach (['A' => 14, 'B' => 13, 'C' => 13, 'D' => 30, 'E' => 32, 'F' => 14] as $col => $w) {
            $help->getColumnDimension($col)->setWidth($w);
        }

        // ---------- Sheet 3: Subjects ----------
        $sub = $book->createSheet();
        $sub->setTitle('Subjects');
        $sub->setCellValue('A1', 'Subject');
        $sub->getStyle('A1')->getFont()->setBold(true);
        if ($subjects->isNotEmpty()) {
            $sub->fromArray($subjects->map(fn ($n) => [$n])->all(), null, 'A2');
        }
        $sub->getColumnDimension('A')->setWidth(34);

        // ---------- Sheet 4: Teachers ----------
        $tea = $book->createSheet();
        $tea->setTitle('Teachers');
        $tea->setCellValue('A1', 'Name');
        $tea->setCellValue('B1', 'Email');
        $tea->getStyle('A1:B1')->getFont()->setBold(true);
        if ($teachers->isNotEmpty()) {
            $tea->fromArray($teachers->map(fn ($u) => [$u->name, $u->email])->all(), null, 'A2');
        }
        $tea->getColumnDimension('A')->setWidth(30);
        $tea->getColumnDimension('B')->setWidth(36);

        $book->setActiveSheetIndex(0);

        return response()->streamDownload(function () use ($book) {
            (new Xlsx($book))->save('php://output');
        }, 'timetable_template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Import a timetable from CSV / TXT / XLSX / XLS.
     *
     * Two layouts are understood (detected automatically):
     *  1) FLAT: a header row with  day, start_time, end_time, subject, [teacher_email], [room]
     *  2) GRID: a weekly grid — Monday..Friday across the top, a time range
     *           such as "8:00 AM - 8:40 AM" down the side, subjects in the cells.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'session'         => ['required', 'string', 'max:20'],
            'term'            => ['required', 'in:First Term,Second Term,Third Term'],
            'file'            => ['required', 'file', 'mimes:csv,txt,xlsx,xls', 'max:5120'],
            'replace'         => ['nullable', 'boolean'],
        ]);

        $classId = $request->input('school_class_id');
        $session = $request->input('session');
        $term    = $request->input('term');

        try {
            $sheets = $this->readSheets($request->file('file'));
            [$records, $errors] = $this->extractRecords($sheets);
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        if (! $records) {
            $msg = 'No valid lessons were found in the file.';
            if ($errors) $msg .= ' ' . implode('; ', array_slice($errors, 0, 5));
            return back()->withErrors(['file' => $msg]);
        }

        $subjectCache = [];
        $staffCache   = [];
        $unmatched    = [];
        $rows         = [];

        DB::beginTransaction();
        try {
            if ($request->boolean('replace')) {
                Timetable::where('school_class_id', $classId)->forTerm($session, $term)->delete();
            }

            foreach ($records as $rec) {
                $subjectId = null;
                if ($rec['subject'] !== '') {
                    $key = strtolower($rec['subject']);
                    if (! array_key_exists($key, $subjectCache)) {
                        $subjectCache[$key] = Subject::whereRaw('LOWER(name) = ?', [$key])->value('id');
                    }
                    $subjectId = $subjectCache[$key];
                    if (! $subjectId) $unmatched[$key] = $rec['subject'];
                }

                $staffId = null;
                if ($rec['teacher_email'] !== '') {
                    $ek = strtolower($rec['teacher_email']);
                    if (! array_key_exists($ek, $staffCache)) {
                        $staffCache[$ek] = User::where('email', $rec['teacher_email'])->value('id');
                    }
                    $staffId = $staffCache[$ek];
                }

                $rows[] = [
                    'school_class_id' => $classId,
                    'subject_id'      => $subjectId,
                    'staff_id'        => $staffId,
                    'session'         => $session,
                    'term'            => $term,
                    'day'             => $rec['day'],
                    'start_time'      => $rec['start'],
                    'end_time'        => $rec['end'],
                    'room'            => $rec['room'] !== '' ? $rec['room'] : null,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ];
            }

            Timetable::insert($rows);

            DB::table('timetable_uploads')->insert([
                'school_class_id' => $classId,
                'uploaded_by'     => Auth::id(),
                'session'         => $session,
                'term'            => $term,
                'original_name'   => $request->file('file')->getClientOriginalName(),
                'rows_imported'   => count($rows),
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->withErrors(['file' => 'Import failed: ' . $e->getMessage()]);
        }

        $msg = count($rows) . ' slot(s) imported.';
        if ($errors) {
            $msg .= ' Skipped ' . count($errors) . ' row(s): ' . implode('; ', array_slice($errors, 0, 5));
        }
        if ($unmatched) {
            $msg .= ' Subjects not found in your Subjects list (shown as "Untitled slot"): '
                  . implode(', ', array_slice(array_values($unmatched), 0, 10)) . '.';
        }

        return back()->with('status', $msg);
    }

    /* ==================================================================
       FILE READING
       ================================================================== */

    /** Returns an array of sheets; each sheet is an array of rows. */
    private function readSheets(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());

        if (in_array($ext, ['xlsx', 'xls'], true)) {
            $spreadsheet = IOFactory::load($file->getRealPath());
            $out = [];
            foreach ($spreadsheet->getWorksheetIterator() as $ws) {
                // raw values (no formatting) so Excel times arrive as fractions of a day
                $out[] = $ws->toArray(null, true, false, false);
            }
            return $out;
        }

        $rows = [];
        $handle = fopen($file->getRealPath(), 'r');
        while (($r = fgetcsv($handle)) !== false) {
            $rows[] = $r;
        }
        fclose($handle);

        return [$rows];
    }

    /** Tries every sheet with the flat parser, then the grid parser. */
    private function extractRecords(array $sheets): array
    {
        foreach ($sheets as $sheet) {
            $res = $this->parseFlat($sheet);
            if ($res !== null) return $res;

            $res = $this->parseGrid($sheet);
            if ($res !== null) return $res;
        }

        throw new \RuntimeException(
            'Could not recognise the layout of this file. Use either: (1) a header row with the columns '
            . 'day, start_time, end_time, subject (optional: teacher_email, room); or (2) a weekly grid with '
            . 'Monday–Friday across the top and a time range such as "8:00 AM - 8:40 AM" down the side.'
        );
    }

    /* ==================================================================
       PARSER 1 — FLAT (one lesson per row)
       ================================================================== */
    private function parseFlat(array $sheet): ?array
    {
        $aliases = [
            'day' => 'day',
            'start' => 'start_time', 'starttime' => 'start_time',
            'end' => 'end_time', 'endtime' => 'end_time',
            'subject' => 'subject',
            'teacheremail' => 'teacher_email', 'email' => 'teacher_email',
            'room' => 'room',
        ];

        foreach (array_slice($sheet, 0, 10, true) as $hi => $row) {
            $map = [];
            foreach ($row as $ci => $cell) {
                $key = strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $cell)));
                $key = preg_replace('/[\s_\-]+/', '', $key);
                $name = $aliases[$key] ?? null;
                if ($name && ! isset($map[$name])) $map[$name] = $ci;
            }

            if (! isset($map['day'], $map['start_time'], $map['end_time'], $map['subject'])) {
                continue;
            }

            $records = []; $errors = [];
            foreach (array_slice($sheet, $hi + 1, null, true) as $ri => $r) {
                $line = $ri + 1;
                if (trim(implode('', array_map('strval', $r))) === '') continue;

                $cell = fn (string $n) => isset($map[$n]) ? trim((string) ($r[$map[$n]] ?? '')) : '';

                $day = $this->normalizeDay($cell('day'));
                if (! $day) { $errors[] = "Line {$line}: invalid day '{$cell('day')}'"; continue; }

                $start = $this->normalizeTime($r[$map['start_time']] ?? '');
                $end   = $this->normalizeTime($r[$map['end_time']]   ?? '');
                if (! $start || ! $end || $end <= $start) { $errors[] = "Line {$line}: bad time range"; continue; }

                $records[] = [
                    'day' => $day, 'start' => $start, 'end' => $end,
                    'subject' => $cell('subject'),
                    'teacher_email' => $cell('teacher_email'),
                    'room' => $cell('room'),
                ];
            }

            return [$records, $errors];
        }

        return null;
    }

    /* ==================================================================
       PARSER 2 — GRID (days across, time ranges down the side)
       ================================================================== */
    private function parseGrid(array $sheet): ?array
    {
        foreach (array_slice($sheet, 0, 15, true) as $hi => $row) {
            $dayCols = [];
            foreach ($row as $ci => $cell) {
                $d = $this->normalizeDay((string) $cell);
                if ($d && ! in_array($d, $dayCols, true)) $dayCols[$ci] = $d;
            }
            if (count($dayCols) < 3) continue;

            $firstDayCol = min(array_keys($dayCols));
            $records = []; $errors = [];

            foreach (array_slice($sheet, $hi + 1, null, true) as $r) {
                // the time range lives in a column to the left of the first day column
                $range = null;
                for ($c = 0; $c < $firstDayCol; $c++) {
                    $range = $this->parseRange((string) ($r[$c] ?? ''));
                    if ($range) break;
                }
                if (! $range) continue;

                foreach ($dayCols as $ci => $day) {
                    $subject = trim((string) ($r[$ci] ?? ''));
                    if ($subject === '') continue;
                    if (preg_match('/break|lunch|recess|assembly/i', $subject)) continue; // break bands

                    $records[] = [
                        'day' => $day, 'start' => $range[0], 'end' => $range[1],
                        'subject' => $subject, 'teacher_email' => '', 'room' => '',
                    ];
                }
            }

            return [$records, $errors];
        }

        return null;
    }

    /* ==================================================================
       HELPERS
       ================================================================== */

    private function normalizeDay(string $v): ?string
    {
        $v = strtolower(trim($v));
        if ($v === '') return null;

        foreach (self::DAYS as $d) {
            if ($v === strtolower($d) || $v === strtolower(substr($d, 0, 3))) return $d;
        }
        return null;
    }

    /** "8:00 AM - 8:40 AM" / "08:00–08:40" → ['08:00','08:40'] */
    private function parseRange(string $v): ?array
    {
        $re = '/(\d{1,2}:\d{2}\s*(?:AM|PM)?)\s*(?:-|–|—|to)\s*(\d{1,2}:\d{2}\s*(?:AM|PM)?)/iu';
        if (! preg_match($re, $v, $m)) return null;

        $start = $this->normalizeTime(strtoupper(trim($m[1])));
        $end   = $this->normalizeTime(strtoupper(trim($m[2])));

        return ($start && $end && $end > $start) ? [$start, $end] : null;
    }

    /**
     * Converts a cell value to "H:i".
     * Accepts Excel time fractions (0.3333 = 08:00) and text like 8:00, 08:00:00, 8:00 AM.
     */
    private function normalizeTime(mixed $v): ?string
    {
        if (is_numeric($v) && (float) $v >= 0 && (float) $v < 1) {
            $mins = (int) round((float) $v * 1440);
            return sprintf('%02d:%02d', intdiv($mins, 60) % 24, $mins % 60);
        }

        $v = strtoupper(trim((string) $v));
        if ($v === '') return null;

        foreach (['H:i', 'H:i:s', 'g:i A', 'g:iA', 'G:i'] as $fmt) {
            $d = \DateTime::createFromFormat($fmt, $v);
            if ($d) return $d->format('H:i');
        }

        return null;
    }
}