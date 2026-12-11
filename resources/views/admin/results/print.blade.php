{{-- resources/views/admin/results/print.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Report Card — {{ $studentName }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

@php
    use Illuminate\Support\Str;
    use App\Models\ResultSheet;

    /* ---------- GWISS agreed 9-point grading system ---------- */
    $passMark = 40; // F9 (0–39) is the only true fail

    $gradeOf = function ($score) {
        $score = (float) $score;
        if ($score >= 80) return 'A1';
        if ($score >= 75) return 'B2';
        if ($score >= 70) return 'B3';
        if ($score >= 65) return 'C4';
        if ($score >= 60) return 'C5';
        if ($score >= 50) return 'C6';
        if ($score >= 45) return 'D7';
        if ($score >= 40) return 'E8';
        return 'F9';
    };

    $remarkOf = function ($score) {
        $score = (float) $score;
        if ($score >= 80) return 'Distinction';
        if ($score >= 75) return 'Very Good';
        if ($score >= 70) return 'Very Good';
        if ($score >= 65) return 'Good';
        if ($score >= 60) return 'Good';
        if ($score >= 50) return 'Credit';
        if ($score >= 45) return 'Pass';
        if ($score >= 40) return 'Poor Pass';
        return 'Fail';
    };

    $gradeKey = [
        ['A1', '80 – 100', 'Distinction'],
        ['B2', '75 – 79',  'Very Good'],
        ['B3', '70 – 74',  'Very Good'],
        ['C4', '65 – 69',  'Good'],
        ['C5', '60 – 64',  'Good'],
        ['C6', '50 – 59',  'Credit'],
        ['D7', '45 – 49',  'Pass'],
        ['E8', '40 – 44',  'Poor Pass'],
        ['F9', '0 – 39',   'Fail'],
    ];

    $ordinal = function ($n) {
        $n = (int) $n;
        if (in_array($n % 100, [11, 12, 13])) return $n . 'th';
        return $n . (['th','st','nd','rd','th','th','th','th','th','th'][$n % 10]);
    };

    /* ---------- Class position (ties share a rank) ---------- */
    $classSheets = ResultSheet::where('school_class_id', $sheet->school_class_id)
        ->where('term', $sheet->term)
        ->where('session', $sheet->session)
        ->get();
    $classSize = $classSheets->count();
    $position  = $classSheets->filter(fn ($s) => (float) $s->avg_score > (float) $sheet->avg_score)->count() + 1;

    /* ---------- Misc ---------- */
    $photo      = $photo ?? null;
    $initials   = $initials ?? collect(explode(' ', trim($studentName)))->filter()->take(2)
                    ->map(fn ($n) => mb_strtoupper(mb_substr($n, 0, 1)))->implode('');
    $termLabel  = Str::endsWith(strtolower($sheet->term), 'term') ? $sheet->term : $sheet->term . ' Term';
    $verifyCode = strtoupper(substr(md5($regNo . $sheet->term . $sheet->session . ($sheet->id ?? '')), 0, 10));
    $backUrl    = url()->previous();
    $subjectCount = max(collect($entries)->count(), 1);
@endphp

<style>
  :root {
    --navy: #0B1F44;
    --navy-2: #12295A;
    --crimson: #C8102E;
    --pass: #059669;
    --fail: #DC2626;
    --ink: #0F172A;
    --text: #334155;
    --muted: #64748B;
    --line: #E5E9F0;
    --soft: #F8FAFC;
    --bg: #EEF1F6;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  body { font-family: 'Inter', system-ui, sans-serif; font-size: 12px; line-height: 1.5; color: var(--text); background: var(--bg); padding: 30px 15px; }

  .sheet { width: 210mm; max-width: 100%; margin: 0 auto; background: #fff; box-shadow: 0 20px 40px -10px rgba(11,31,68,.18); overflow: hidden; }

  /* Header */
  .header { background: var(--navy); color: #fff; padding: 36px 40px; display: flex; align-items: center; gap: 22px; }
  .logo { width: 80px; height: 80px; border-radius: 50%; background: #fff; padding: 3px; object-fit: contain; flex-shrink: 0; }
  .school h1 { font-size: 22px; font-weight: 800; letter-spacing: .3px; text-transform: uppercase; line-height: 1.2; margin-bottom: 6px; }
  .school p { font-size: 11px; color: #C9D4EA; line-height: 1.6; }
  .school p .sep { color: var(--crimson); margin: 0 4px; }

  /* Student info */
  .info { background: var(--soft); border-bottom: 1px solid var(--line); padding: 24px 40px; display: flex; gap: 26px; align-items: center; }
  .photo { width: 92px; height: 108px; border-radius: 10px; overflow: hidden; flex-shrink: 0; background: var(--navy-2); color: #fff; display: grid; place-items: center; font-size: 28px; font-weight: 700; border: 3px solid #fff; box-shadow: 0 3px 10px rgba(11,31,68,.2); }
  .photo img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .facts { flex: 1; display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px 20px; }
  .fact dt { font-size: 9px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .6px; margin-bottom: 2px; }
  .fact dd { font-size: 13px; font-weight: 700; color: var(--ink); min-height: 18px; }
  .fact.wide { grid-column: span 2; }

  /* Results table */
  .results { padding: 20px 40px 6px; }
  table { width: 100%; border-collapse: collapse; }
  thead th { background: #EDF1F7; color: #475569; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; padding: 11px 6px; text-align: center; border-bottom: 2px solid var(--line); }
  thead th:first-child { text-align: left; padding-left: 8px; }
  tbody td { padding: 11px 6px; text-align: center; border-bottom: 1px solid var(--line); font-size: 11.5px; }
  tbody td:first-child { text-align: left; padding-left: 8px; font-weight: 700; color: var(--ink); text-transform: uppercase; font-size: 11px; }
  tbody tr:last-child td { border-bottom: none; }
  .total { font-weight: 800; color: var(--ink); }
  .pass { color: var(--pass); font-weight: 800; }
  .fail { color: var(--fail); font-weight: 800; }

  /* Summary */
  .summary { background: var(--soft); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); padding: 18px 40px; display: flex; justify-content: flex-end; gap: 36px; }
  .sum-item { text-align: right; }
  .sum-item .k { font-size: 9px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; }
  .sum-item .v { font-size: 22px; font-weight: 800; color: var(--ink); line-height: 1.2; }
  .sum-item .v small { font-size: 11px; font-weight: 600; color: var(--muted); }

  /* Comments */
  .comments { padding: 24px 40px 8px; display: grid; gap: 14px; }
  .comment { background: var(--soft); border-left: 4px solid var(--navy); border-radius: 0 8px 8px 0; padding: 12px 16px; break-inside: avoid; }
  .comment.principal { border-left-color: var(--crimson); }
  .comment h4 { font-size: 9px; font-weight: 700; color: var(--navy); text-transform: uppercase; letter-spacing: .6px; margin-bottom: 4px; }
  .comment p { font-size: 12px; color: var(--text); }

  /* Grade key */
  .key { margin: 16px 40px 0; display: flex; flex-wrap: wrap; gap: 6px 18px; font-size: 10px; color: var(--muted); padding-top: 14px; border-top: 1px dashed var(--line); }
  .key b { color: var(--ink); }

  /* Footer */
  .footer { padding: 34px 40px 22px; display: flex; justify-content: space-between; align-items: flex-end; }
  .signature { width: 200px; text-align: center; }
  .signature .line { border-bottom: 1px solid #94A3B8; height: 28px; margin-bottom: 6px; }
  .signature .title { font-size: 10px; font-weight: 700; color: var(--navy); text-transform: uppercase; letter-spacing: .5px; }
  .stamp { width: 74px; height: 74px; border: 2px dashed #CBD5E1; border-radius: 50%; display: grid; place-items: center; font-size: 9px; font-weight: 600; color: var(--muted); text-align: center; line-height: 1.2; }

  .verify { background: var(--navy); color: #AAB8D4; padding: 10px 40px; display: flex; justify-content: space-between; gap: 10px; font-size: 9.5px; letter-spacing: .3px; }
  .verify strong { color: #fff; }

  /* Actions */
  .actions { margin: 26px auto 0; display: flex; justify-content: center; gap: 14px; flex-wrap: wrap; }
  .btn { padding: 12px 24px; border-radius: 10px; font: 600 13px 'Inter', sans-serif; text-decoration: none; cursor: pointer; border: none; }
  .btn-primary { background: var(--navy); color: #fff; }
  .btn-primary:hover { background: var(--navy-2); }
  .btn-secondary { background: #fff; color: var(--navy); border: 1px solid var(--line); }

  /* Small screens: scroll the sheet sideways */
  @media (max-width: 820px) {
    body { padding: 12px 0; }
    .sheet { width: 210mm; max-width: none; }
    .page-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
  }

  @page { size: A4 portrait; margin: 0; }
  @media print {
    body { background: #fff; padding: 0; font-size: 11px; }
    .page-scroll { overflow: visible; }
    .sheet { box-shadow: none; width: 100%; max-width: 100%; margin: 0; }
    .actions { display: none; }
    tr { break-inside: avoid; }
    * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }
</style>
</head>
<body>

<div class="page-scroll">
<article class="sheet">

  <!-- Header -->
  <header class="header">
    <img class="logo" src="https://i.imgur.com/hVYde0j.png" alt="School logo">
    <div class="school">
      <h1>God's Wisdom International Secondary School</h1>
      <p>Behind UNIZIK Teaching Hospital, Ozubulu, Anambra State</p>
      <p>Email: info@gwiss.edu.ng <span class="sep">|</span> Phone: +234 000 000 0000</p>
    </div>
  </header>

  <!-- Student info -->
  <section class="info">
    <div class="photo">
      @if($photo)
        <img src="{{ $photo }}" alt="{{ $studentName }}" data-initials="{{ $initials }}"
             onerror="this.remove(); this.parentNode.textContent=this.dataset.initials">
      @else
        {{ $initials }}
      @endif
    </div>
    <dl class="facts">
      <div class="fact wide"><dt>Full Name</dt><dd>{{ strtoupper($studentName) }}</dd></div>
      <div class="fact"><dt>Registration No</dt><dd>{{ $regNo ?: '' }}</dd></div>
      <div class="fact"><dt>Class</dt><dd>{{ $sheet->schoolClass->name ?? 'N/A' }}</dd></div>
      <div class="fact"><dt>Term / Session</dt><dd>{{ $termLabel }}, {{ $sheet->session }}</dd></div>
      <div class="fact"><dt>Gender</dt><dd>{{ ucfirst($gender) }}</dd></div>
      <div class="fact"><dt>Age</dt><dd>{{ $age ?: '' }}</dd></div>
      <div class="fact"><dt>House</dt><dd>{{ $house ?: '' }}</dd></div>
      <div class="fact"><dt>Next Term Begins</dt><dd>{{ $sheet->next_term_date ?? '—' }}</dd></div>
    </dl>
  </section>

  <!-- Results -->
  <section class="results">
    <table>
      <thead>
        <tr>
          <th>Subjects</th>
          @foreach($inputColumns as $col) <th>{{ $col->label }}</th> @endforeach
          <th>Total</th>
          <th>Grade</th>
          <th>Highest</th>
          <th>Lowest</th>
          <th>Average</th>
          <th>Remark</th>
        </tr>
      </thead>
      <tbody>
        @forelse($entries as $subject => $entry)
          @php
            $ok    = (float) $entry->total >= $passMark;
            $stats = $classStats[$subject] ?? null;
          @endphp
          <tr>
            <td>{{ $subject }}</td>
            @foreach($inputColumns as $col)
              <td>{{ $entry->scores[$col->key] ?? '-' }}</td>
            @endforeach
            <td class="total">{{ $entry->total }}</td>
            <td class="{{ $ok ? 'pass' : 'fail' }}">{{ $gradeOf($entry->total) }}</td>
            <td>{{ $stats ? rtrim(rtrim(number_format($stats['highest'], 1), '0'), '.') : '-' }}</td>
            <td>{{ $stats ? rtrim(rtrim(number_format($stats['lowest'], 1), '0'), '.') : '-' }}</td>
            <td>{{ $stats ? number_format($stats['average'], 1) : '-' }}</td>
            <td class="{{ $ok ? 'pass' : 'fail' }}">{{ $remarkOf($entry->total) }}</td>
          </tr>
        @empty
          <tr><td colspan="{{ count($inputColumns) + 7 }}" style="text-align:center; padding:24px;">No results recorded yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </section>

  <!-- Summary -->
  <section class="summary">
    <div class="sum-item"><div class="k">Total Marks</div><div class="v">{{ $sheet->total_marks }}</div></div>
    <div class="sum-item"><div class="k">Average Score</div><div class="v">{{ number_format($sheet->avg_score, 1) }}%</div></div>
    <div class="sum-item"><div class="k">Position in Class</div><div class="v">{{ $ordinal($position) }} <small>of {{ $classSize }}</small></div></div>
  </section>

  <!-- Comments -->
  <section class="comments">
    <div class="comment">
      <h4>Class Teacher's Comment</h4>
      <p>{{ $teacherComment ?: 'No comment.' }}</p>
    </div>
    <div class="comment principal">
      <h4>Principal's Comment</h4>
      <p>{{ $principalComment ?: 'No comment.' }}</p>
    </div>
  </section>

  <!-- Grade key -->
  <div class="key">
    @foreach($gradeKey as [$g, $range, $remark])
      <span><b>{{ $g }}</b> {{ $range }} · {{ $remark }}</span>
    @endforeach
    <span>Pass mark: <b>{{ $passMark }}</b></span>
  </div>

  <!-- Signatures -->
  <footer class="footer">
    <div class="signature"><div class="line"></div><div class="title">Class Teacher</div></div>
    <div class="stamp">School<br>Stamp</div>
    <div class="signature"><div class="line"></div><div class="title">Principal</div></div>
  </footer>

  <div class="verify">
    <span>Verification Code: <strong>{{ $verifyCode }}</strong></span>
    <span>Generated on {{ now()->format('j M Y') }} &middot; Valid only with school stamp</span>
  </div>

</article>
</div>

<div class="actions">
  <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
  <a href="{{ $backUrl }}" class="btn btn-secondary">Go Back</a>
</div>

</body>
</html>