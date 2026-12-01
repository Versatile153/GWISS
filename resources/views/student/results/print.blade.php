<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Report Card — {{ $studentName }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

@php
    use Illuminate\Support\Str;
    use App\Models\ResultSheet;

    /* ---------- Grading scale (edit here to change everywhere) ---------- */
    $scale = [
        ['min' => 75, 'grade' => 'A', 'remark' => 'Excellent', 'tone' => 'a'],
        ['min' => 60, 'grade' => 'B', 'remark' => 'Very Good', 'tone' => 'b'],
        ['min' => 50, 'grade' => 'C', 'remark' => 'Good',      'tone' => 'c'],
        ['min' => 40, 'grade' => 'D', 'remark' => 'Fair',      'tone' => 'd'],
        ['min' => 0,  'grade' => 'F', 'remark' => 'Fail',      'tone' => 'f'],
    ];
    $passMark = 50;
    $gradeOf = function ($score) use ($scale) {
        foreach ($scale as $row) { if ($score >= $row['min']) return $row; }
        return end($scale);
    };

    /* ---------- Ordinal helper (1st, 2nd, 3rd, 11th...) ---------- */
    $ordinal = function ($n) {
        $n = (int) $n;
        if (in_array($n % 100, [11, 12, 13])) return $n . 'th';
        return $n . (['th','st','nd','rd','th','th','th','th','th','th'][$n % 10]);
    };

    /* ---------- Class position & size ---------- */
    $classSheets = ResultSheet::where('school_class_id', $sheet->school_class_id)
        ->where('term', $sheet->term)
        ->where('session', $sheet->session);
    $position  = (clone $classSheets)->where('avg_score', '>', $sheet->avg_score)->count() + 1;
    $classSize = (clone $classSheets)->count();

    /* ---------- Subject insights ---------- */
    $subjects     = collect($entries);
    $subjectCount = max($subjects->count(), 1);
    $passed       = $subjects->filter(fn ($e) => $e->total >= $passMark)->count();
    $sorted       = $subjects->sortByDesc('total');
    $bestSubject  = $sorted->keys()->first();
    $weakSubject  = $sorted->keys()->last();
    $overall      = $gradeOf($sheet->avg_score);

    /* ---------- Optional data (pass from controller; safe if missing) ---------- */
    $photo      = $photo ?? null;
    $attendance = $attendance ?? [];
    $opened     = $attendance['opened']  ?? null;
    $present    = $attendance['present'] ?? null;
    $attPercent = ($opened && $present !== null) ? round(($present / $opened) * 100) : null;
    $traits     = $traits ?? [];
    $skills     = $skills ?? [];
    $ratingRows = [
        'Punctuality' => $traits, 'Neatness' => $traits, 'Honesty' => $traits,
        'Politeness' => $traits, 'Leadership' => $traits,
        'Sports' => $skills, 'Handwriting' => $skills, 'Music & Arts' => $skills,
        'Practical Skills' => $skills,
    ];
    $verifyCode = strtoupper(substr(md5($regNo . $sheet->term . $sheet->session . ($sheet->id ?? '')), 0, 10));
    $wmText     = strtoupper(trim($studentName));
    $wmSize     = (int) max(24, min(64, 620 / max(mb_strlen($wmText) * 0.72, 1))); // shrink for long names
    $initials   = collect(explode(' ', trim($studentName)))->filter()->take(2)->map(fn ($n) => strtoupper(substr($n, 0, 1)))->implode('');
@endphp

<style>
  :root {
    --navy: #0A1F44; --navy-2: #14305F; --gold: #B8892B; --gold-soft: #F6EEDB;
    --ink: #172033; --muted: #5B667A; --line: #E3E7EF; --mist: #F5F7FB; --paper: #fff;
    --green: #0F7B5F; --green-soft: #E3F4EE; --red: #BF3B2E; --red-soft: #FBE8E5;
    --amber: #A66A0A; --amber-soft: #FBF0DA; --blue: #1D5FB4; --blue-soft: #E5EEFA;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  body { font-family: 'Public Sans', system-ui, sans-serif; font-size: 10.5px; line-height: 1.35; color: var(--ink); background: #E9EDF4; padding: 24px 12px; }
  h1, h2, h3, .display { font-family: 'Fraunces', Georgia, serif; }

  /* The sheet is exactly the printable width of A4 (210mm minus 6mm margins each side) */
  .sheet { width: 198mm; max-width: 100%; margin: 0 auto; background: var(--paper); overflow: hidden; box-shadow: 0 18px 40px -18px rgba(10,31,68,.35); position: relative; border-radius: 10px; }
  .sheet > * { position: relative; }
  /* Student name watermark: diagonal, centred, sits over the content but never blocks it */
  .sheet > .watermark { position: absolute; inset: 0; display: grid; place-items: center; pointer-events: none; z-index: 5; overflow: hidden; }
  .watermark span { transform: rotate(-30deg); font-family: 'Fraunces', Georgia, serif; font-weight: 700; color: var(--navy); opacity: .055; white-space: nowrap; letter-spacing: 3px; user-select: none; }

  /* ---------- Masthead ---------- */
  .masthead { background: var(--navy); color: #fff; padding: 12px 22px; display: grid; grid-template-columns: auto 1fr auto; gap: 14px; align-items: center; border-bottom: 4px solid var(--gold); }
  .masthead .logo { width: 56px; height: 56px; border-radius: 50%; background: #fff; padding: 3px; object-fit: contain; }
  .masthead h1 { font-size: 16px; font-weight: 700; line-height: 1.2; }
  .masthead .meta { font-size: 9.5px; color: #C5D0E4; margin-top: 2px; }
  .doc-title { text-align: right; }
  .doc-title .t { font-family: 'Fraunces', serif; font-size: 13.5px; font-weight: 600; color: #F2D58B; }
  .doc-title .s { font-size: 9.5px; color: #C5D0E4; margin-top: 2px; }

  /* ---------- Student profile + key figures ---------- */
  .profile { display: grid; grid-template-columns: 70px 1fr; gap: 14px; padding: 10px 22px; align-items: center; background: var(--mist); border-bottom: 1px solid var(--line); }
  .avatar { width: 70px; height: 82px; border-radius: 8px; background: var(--navy-2); color: #F2D58B; display: grid; place-items: center; font-family: 'Fraunces', serif; font-size: 24px; font-weight: 700; overflow: hidden; border: 2px solid #fff; box-shadow: 0 0 0 1px var(--line); }
  .avatar img { width: 100%; height: 100%; object-fit: cover; }
  .student-name { font-family: 'Fraunces', serif; font-size: 17px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
  .facts { display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px 14px; }
  .fact dt { font-size: 9px; color: var(--muted); font-weight: 500; }
  .fact dd { font-size: 10.5px; font-weight: 600; color: var(--ink); }

  .figures { display: grid; grid-template-columns: repeat(4, 1fr); border-bottom: 1px solid var(--line); }
  .figure { padding: 7px 14px; border-right: 1px solid var(--line); display: flex; align-items: baseline; justify-content: space-between; gap: 8px; }
  .figure:first-child { padding-left: 22px; }
  .figure:last-child { border-right: none; padding-right: 22px; }
  .figure .k { font-size: 9.5px; color: var(--muted); font-weight: 500; }
  .figure .v { font-family: 'Fraunces', serif; font-size: 16px; font-weight: 700; color: var(--navy); white-space: nowrap; }
  .figure .v small { font-family: 'Public Sans', sans-serif; font-size: 9px; font-weight: 500; color: var(--muted); }
  .figure.highlight .v { color: var(--gold); }

  /* ---------- Section heading ---------- */
  .section { padding: 10px 22px 0; }
  .section-title { font-family: 'Fraunces', serif; font-size: 12px; font-weight: 700; color: var(--navy); margin-bottom: 5px; display: flex; align-items: center; gap: 8px; }
  .section-title::after { content: ""; flex: 1; height: 1px; background: var(--line); }

  /* ---------- Results table ---------- */
  .table-wrap { border: 1px solid var(--line); border-radius: 8px; overflow: hidden; }
  table { width: 100%; border-collapse: collapse; font-size: 10px; }
  thead th { background: var(--navy); color: #fff; font-weight: 600; font-size: 9px; padding: 5px 5px; text-align: center; }
  thead th:first-child { text-align: left; padding-left: 10px; }
  tbody td { padding: 3px 5px; text-align: center; border-bottom: 1px solid var(--line); font-variant-numeric: tabular-nums; line-height: 1.25; }
  tbody tr:nth-child(even) td { background: #FAFBFD; }
  tbody tr:last-child td { border-bottom: none; }
  tbody td:first-child { text-align: left; padding-left: 10px; font-weight: 600; color: var(--navy); }
  .total-cell { min-width: 62px; }
  .total-cell .num { font-weight: 700; color: var(--navy); }
  .bar { height: 3px; background: var(--line); border-radius: 99px; margin-top: 2px; overflow: hidden; }
  .bar i { display: block; height: 100%; border-radius: 99px; }
  .tone-a i, .tone-b i { background: var(--green); }
  .tone-c i { background: var(--blue); }
  .tone-d i { background: var(--amber); }
  .tone-f i { background: var(--red); }
  .pill { display: inline-block; min-width: 20px; padding: 1px 6px; border-radius: 99px; font-weight: 700; font-size: 9.5px; }
  .pill.a, .pill.b { background: var(--green-soft); color: var(--green); }
  .pill.c { background: var(--blue-soft); color: var(--blue); }
  .pill.d { background: var(--amber-soft); color: var(--amber); }
  .pill.f { background: var(--red-soft); color: var(--red); }
  .remark { font-weight: 600; white-space: nowrap; }
  .remark.a, .remark.b { color: var(--green); }
  .remark.c { color: var(--blue); }
  .remark.d { color: var(--amber); }
  .remark.f { color: var(--red); }
  .muted { color: var(--muted); }

  .insights { display: flex; gap: 8px; margin-top: 6px; }
  .insight { flex: 1; background: var(--gold-soft); border-radius: 6px; padding: 4px 9px; font-size: 9.5px; color: #7A5A17; }
  .insight b { color: var(--navy); font-weight: 700; }

  /* ---------- Bottom three-column band ---------- */
  .band { display: grid; grid-template-columns: 1fr 1.1fr 1.25fr; gap: 16px; }
  .band .col { break-inside: avoid; }
  .att-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 5px; margin-bottom: 8px; }
  .att { background: var(--mist); border-radius: 6px; padding: 4px 6px; text-align: center; }
  .att .k { font-size: 8.5px; color: var(--muted); line-height: 1.2; }
  .att .v { font-family: 'Fraunces', serif; font-size: 13px; font-weight: 700; color: var(--navy); min-height: 16px; }

  .key { width: 100%; font-size: 9.5px; border-collapse: collapse; }
  .key td { padding: 2px 4px; border-bottom: 1px solid var(--line); text-align: left; }
  .key tr:last-child td { border-bottom: none; }

  .rating-row { display: flex; align-items: center; justify-content: space-between; padding: 2.5px 0; border-bottom: 1px dashed var(--line); font-size: 9.5px; }
  .rating-row:last-of-type { border-bottom: none; }
  .dots { display: flex; gap: 3px; }
  .dots i { width: 9px; height: 9px; border-radius: 50%; border: 1.2px solid #C3CBDA; }
  .dots i.on { background: var(--navy); border-color: var(--navy); }
  .rating-hint { font-size: 8.5px; color: var(--muted); margin-top: 3px; }

  .comment { border: 1px solid var(--line); border-left: 3px solid var(--navy); border-radius: 7px; padding: 6px 9px; margin-bottom: 7px; break-inside: avoid; }
  .comment.principal { border-left-color: var(--gold); margin-bottom: 0; }
  .comment h3 { font-size: 9.5px; font-weight: 700; color: var(--navy); margin-bottom: 1px; }
  .comment p { font-size: 9.5px; color: #35405A; min-height: 26px; }

  /* ---------- Footer ---------- */
  .signoff { display: grid; grid-template-columns: 1fr auto 1fr; gap: 20px; padding: 20px 22px 0; align-items: end; }
  .sig { border-top: 1px solid #98A2B8; padding-top: 3px; text-align: center; font-size: 9px; color: var(--muted); font-weight: 500; }
  .stamp { width: 52px; height: 52px; border: 1.2px dashed #C3CBDA; border-radius: 50%; display: grid; place-items: center; font-size: 7.5px; color: #A5AFC2; text-align: center; line-height: 1.15; }
  .verify { margin-top: 8px; padding: 6px 22px; background: var(--mist); border-top: 1px solid var(--line); display: flex; justify-content: space-between; gap: 10px; font-size: 8.5px; color: var(--muted); }
  .verify strong { color: var(--navy); letter-spacing: .5px; }

  /* ---------- Screen actions ---------- */
  .actions { margin: 20px auto 0; display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; }
  .btn { padding: 10px 22px; border-radius: 8px; font: 600 13px 'Public Sans', sans-serif; text-decoration: none; cursor: pointer; border: 1px solid transparent; }
  .btn:focus-visible { outline: 3px solid var(--gold); outline-offset: 2px; }
  .btn-print { background: var(--navy); color: #fff; }
  .btn-print:hover { background: var(--navy-2); }
  .btn-back { background: #fff; color: var(--navy); border-color: #C3CBDA; }
  .btn-back:hover { background: var(--mist); }

  /* ---------- Small screens ---------- */
  @media screen and (max-width: 760px) {
    .sheet { width: 100%; }
    .table-wrap { overflow-x: auto; }
    .profile { grid-template-columns: 1fr; }
    .facts, .figures { grid-template-columns: 1fr 1fr; }
    .band, .signoff { grid-template-columns: 1fr; }
    .insights { flex-direction: column; }
    .masthead { grid-template-columns: auto 1fr; }
    .doc-title { grid-column: 1 / -1; text-align: left; }
  }

  /* ---------- Print: exactly one A4 page ---------- */
  @page { size: A4 portrait; margin: 6mm; }
  @media print {
    body { background: #fff; padding: 0; }
    .sheet { box-shadow: none; border-radius: 0; width: 100%; max-width: 100%; }
    .actions { display: none; }
    .sheet, .band, .comment, tr { break-inside: avoid; page-break-inside: avoid; }
  }
</style>
</head>
<body>

<article class="sheet" id="sheet">

  <!-- Masthead -->
  <header class="masthead">
    <img class="logo" src="https://i.imgur.com/hVYde0j.png" alt="School logo">
    <div>
      <h1>God's Wisdom International Secondary School</h1>
      <p class="meta">Behind UNIZIK Teaching Hospital, Ozubulu, Anambra State &nbsp;|&nbsp; info@gwiss.edu.ng &nbsp;|&nbsp; +234 000 000 0000</p>
    </div>
    <div class="doc-title">
      <p class="t">Terminal Report Card</p>
      <p class="s">{{ $sheet->term }} Term &middot; {{ $sheet->session }}</p>
    </div>
  </header>

  <!-- Student profile -->
  <section class="profile">
    <div class="avatar">
      @if($photo)
        <img src="{{ $photo }}" alt="Photo of {{ $studentName }}">
      @else
        {{ $initials }}
      @endif
    </div>
    <div>
      <h2 class="student-name">{{ Str::title($studentName) }}</h2>
      <dl class="facts">
        <div class="fact"><dt>Registration no.</dt><dd>{{ $regNo }}</dd></div>
        <div class="fact"><dt>Class</dt><dd>{{ $sheet->schoolClass->name ?? 'N/A' }}</dd></div>
        <div class="fact"><dt>Gender</dt><dd>{{ ucfirst($gender) }}</dd></div>
        <div class="fact"><dt>Age</dt><dd>{{ $age }}</dd></div>
        <div class="fact"><dt>House</dt><dd>{{ $house ?: '—' }}</dd></div>
        <div class="fact"><dt>Students in class</dt><dd>{{ $classSize }}</dd></div>
        <div class="fact"><dt>Next term begins</dt><dd>{{ $sheet->next_term_date ?? '—' }}</dd></div>
        <div class="fact"><dt>Subjects offered</dt><dd>{{ $subjects->count() }}</dd></div>
      </dl>
    </div>
  </section>

  <!-- Key figures -->
  <section class="figures" aria-label="Performance summary">
    <div class="figure"><span class="k">Total marks</span><span class="v">{{ $sheet->total_marks }} <small>/ {{ $subjectCount * 100 }}</small></span></div>
    <div class="figure"><span class="k">Average</span><span class="v">{{ number_format($sheet->avg_score, 1) }}<small>%</small></span></div>
    <div class="figure highlight"><span class="k">Position</span><span class="v">{{ $ordinal($position) }} <small>of {{ $classSize }}</small></span></div>
    <div class="figure"><span class="k">Overall</span><span class="v">{{ $overall['grade'] }} <small>{{ $overall['remark'] }}</small></span></div>
  </section>

  <!-- Results -->
  <section class="section">
    <h2 class="section-title">Academic performance</h2>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Subject</th>
            @foreach($inputColumns as $col)
              <th>{{ $col->label }}</th>
            @endforeach
            <th>Total</th>
            <th>Grade</th>
            <th>High</th>
            <th>Low</th>
            <th>Avg.</th>
            <th>Remark</th>
          </tr>
        </thead>
        <tbody>
          @forelse($entries as $subject => $entry)
            @php
              $total = $entry->total;
              $g     = $gradeOf($total);
              $stats = $classStats[$subject] ?? ['highest' => null, 'lowest' => null, 'average' => null];
            @endphp
            <tr>
              <td>{{ Str::title($subject) }}</td>
              @foreach($inputColumns as $col)
                <td>{{ $entry->scores[$col->key] ?? '-' }}</td>
              @endforeach
              <td class="total-cell tone-{{ $g['tone'] }}">
                <span class="num">{{ $total }}</span>
                <div class="bar"><i style="width: {{ min(max($total, 0), 100) }}%"></i></div>
              </td>
              <td><span class="pill {{ $g['tone'] }}">{{ $g['grade'] }}</span></td>
              <td class="muted">{{ is_numeric($stats['highest']) ? $stats['highest'] : '—' }}</td>
              <td class="muted">{{ is_numeric($stats['lowest']) ? $stats['lowest'] : '—' }}</td>
              <td class="muted">{{ is_numeric($stats['average']) ? round($stats['average'], 1) : '—' }}</td>
              <td class="remark {{ $g['tone'] }}">{{ $g['remark'] }}</td>
            </tr>
          @empty
            <tr><td colspan="{{ count($inputColumns) + 7 }}" class="muted" style="text-align:center;padding:14px">No results have been recorded for this term yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($subjects->isNotEmpty())
    <div class="insights">
      <div class="insight">Passed: <b>{{ $passed }} of {{ $subjects->count() }}</b></div>
      <div class="insight">Strongest: <b>{{ Str::title($bestSubject) }} ({{ $subjects[$bestSubject]->total }})</b></div>
      <div class="insight">Needs attention: <b>{{ Str::title($weakSubject) }} ({{ $subjects[$weakSubject]->total }})</b></div>
    </div>
    @endif
  </section>

  <!-- Attendance + key | behaviour | remarks -->
  <section class="section">
    <div class="band">
      <div class="col">
        <h2 class="section-title">Attendance</h2>
        <div class="att-row">
          <div class="att"><div class="k">School days</div><div class="v">{{ $opened }}</div></div>
          <div class="att"><div class="k">Present</div><div class="v">{{ $present }}</div></div>
          <div class="att"><div class="k">Rate</div><div class="v">{{ $attPercent !== null ? $attPercent . '%' : '' }}</div></div>
        </div>
        <h2 class="section-title">Grading key</h2>
        <table class="key">
          @foreach($scale as $i => $row)
            @php $upper = $i === 0 ? 100 : $scale[$i - 1]['min'] - 1; @endphp
            <tr>
              <td><span class="pill {{ $row['tone'] }}">{{ $row['grade'] }}</span></td>
              <td>{{ $row['min'] }} – {{ $upper }}</td>
              <td class="remark {{ $row['tone'] }}">{{ $row['remark'] }}</td>
            </tr>
          @endforeach
        </table>
      </div>

      <div class="col">
        <h2 class="section-title">Behaviour &amp; skills</h2>
        @foreach($ratingRows as $name => $source)
          @php $r = (int) ($source[$name] ?? 0); @endphp
          <div class="rating-row">
            <span>{{ $name }}</span>
            <span class="dots" role="img" aria-label="{{ $r }} out of 5">
              @for($d = 1; $d <= 5; $d++)<i class="{{ $d <= $r ? 'on' : '' }}"></i>@endfor
            </span>
          </div>
        @endforeach
        <p class="rating-hint">5 Excellent · 4 Very good · 3 Good · 2 Fair · 1 Poor</p>
      </div>

      <div class="col">
        <h2 class="section-title">Remarks</h2>
        <div class="comment">
          <h3>Class teacher</h3>
          <p>{{ $teacherComment ?: 'No comment recorded.' }}</p>
        </div>
        <div class="comment principal">
          <h3>Principal</h3>
          <p>{{ $principalComment ?: 'No comment recorded.' }}</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Signatures -->
  <footer>
    <div class="signoff">
      <div class="sig">Class teacher's signature</div>
      <div class="stamp">School<br>stamp</div>
      <div class="sig">Principal's signature</div>
    </div>
    <div class="verify">
      <span>Verification code: <strong>{{ $verifyCode }}</strong></span>
      <span>Printed {{ now()->format('j M Y') }} &middot; Not valid without the school stamp</span>
    </div>
  </footer>

  <!-- Watermark -->
  <div class="watermark" aria-hidden="true"><span style="font-size: {{ $wmSize }}px">{{ $wmText }}</span></div>

</article>

<!-- Actions (hidden on print) -->
<div class="actions">
  <button type="button" onclick="window.print()" class="btn btn-print">Print report card</button>
  
  @if(isset($isPublicView) && $isPublicView)
    {{-- Parents using a scratch card go back to the checker form --}}
    <a href="{{ route('results.check.form') }}" class="btn btn-back">Check another result</a>
  @elseif(auth()->check() && auth()->user()->role?->name === 'admin')
    {{-- Admins go back to the admin results dashboard --}}
    <a href="{{ route('portal.admin.results.sheets') }}" class="btn btn-back">Back to results</a>
  @else
    {{-- Logged-in students go back to their portal --}}
    <a href="{{ route('portal.student.results') }}" class="btn btn-back">Back to my results</a>
  @endif
</div>

<script>
  /* Guarantees one page: if there are many subjects and the card is taller than an A4 sheet,
     it is scaled down just enough while printing. */
  (function () {
    var sheet = document.getElementById('sheet');
    var PAGE_PX = 1060; // printable A4 height (297mm - 12mm margins) in CSS px, with a small safety margin
    function fit() {
      sheet.style.zoom = '';
      var h = sheet.offsetHeight;
      if (h > PAGE_PX) sheet.style.zoom = (PAGE_PX / h).toFixed(3);
    }
    function reset() { sheet.style.zoom = ''; }
    window.addEventListener('beforeprint', fit);
    window.addEventListener('afterprint', reset);
  })();
</script>

</body>
</html>