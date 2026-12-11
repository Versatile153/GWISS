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

    /* ---------- Psychomotor / Affective / Cognitive ratings ---------- */
    $ratingGroups = array_filter([
        'Psychomotor Domain' => $sheet->psychomotor,
        'Affective Domain'   => $sheet->affective,
        'Cognitive Domain'   => $sheet->cognitive,
    ]);

    /* ---------- Misc ---------- */
    $photo      = $photo ?? null;
    $initials   = $initials ?? collect(explode(' ', trim($studentName)))->filter()->take(2)
                    ->map(fn ($n) => mb_strtoupper(mb_substr($n, 0, 1)))->implode('');
    $termLabel  = Str::endsWith(strtolower($sheet->term), 'term') ? $sheet->term : $sheet->term . ' Term';
    $verifyCode = strtoupper(substr(md5($regNo . $sheet->term . $sheet->session . ($sheet->id ?? '')), 0, 10));
    $backUrl    = url()->previous();
    $subjectCount = max(collect($entries)->count(), 1);

    /* Tighten the table when there are many subjects so everything fits on one page */
    $density = $subjectCount > 16 ? 'dense-3' : ($subjectCount > 12 ? 'dense-2' : '');

    /* ---------- Signatures (uploaded from the edit page → Signatures tab) ---------- */
    $teacherSig   = \App\Support\Signatures::url($sheet->schoolClass->teacher_signature ?? null);
    $principalSig = \App\Support\Signatures::principalUrl();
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
  body { font-family: 'Inter', system-ui, sans-serif; font-size: 11px; line-height: 1.4; color: var(--text); background: var(--bg); padding: 30px 15px; }

  /* ---------- One fixed A4 page ---------- */
  .sheet {
    width: 210mm;
    height: 296mm;               /* a hair under 297mm so it never spills to page 2 */
    max-width: none;
    margin: 0 auto;
    background: #fff;
    box-shadow: 0 20px 40px -10px rgba(11,31,68,.18);
    overflow: hidden;
    position: relative;
  }
  /* Inner wrapper: scaled down automatically by the script if content is too tall */
  .fit {
    display: flex;
    flex-direction: column;
    transform-origin: top left;
    width: 100%;
    min-height: 100%;
  }

  /* Header */
  .header { background: var(--navy); color: #fff; padding: 16px 28px; display: flex; align-items: center; gap: 16px; }
  .logo { width: 62px; height: 62px; border-radius: 50%; background: #fff; padding: 3px; object-fit: contain; flex-shrink: 0; }
  .school h1 { font-size: 17px; font-weight: 800; letter-spacing: .3px; text-transform: uppercase; line-height: 1.2; margin-bottom: 3px; }
  .school p { font-size: 9.5px; color: #C9D4EA; line-height: 1.5; }
  .school p .sep { color: var(--crimson); margin: 0 4px; }

  /* Student info */
  .info { background: var(--soft); border-bottom: 1px solid var(--line); padding: 12px 28px; display: flex; gap: 18px; align-items: center; }
  .photo { width: 70px; height: 84px; border-radius: 8px; overflow: hidden; flex-shrink: 0; background: var(--navy-2); color: #fff; display: grid; place-items: center; font-size: 22px; font-weight: 700; border: 2px solid #fff; box-shadow: 0 2px 8px rgba(11,31,68,.2); }
  .photo img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .facts { flex: 1; display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px 16px; }
  .fact dt { font-size: 8px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 1px; }
  .fact dd { font-size: 11.5px; font-weight: 700; color: var(--ink); min-height: 15px; }
  .fact.wide { grid-column: span 2; }

  /* Results table */
  .results { padding: 10px 28px 4px; }
  table { width: 100%; border-collapse: collapse; }
  thead th { background: #EDF1F7; color: #475569; font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; padding: 6px 4px; text-align: center; border-bottom: 2px solid var(--line); }
  thead th:first-child { text-align: left; padding-left: 6px; }
  tbody td { padding: 5px 4px; text-align: center; border-bottom: 1px solid var(--line); font-size: 10.5px; }
  tbody td:first-child { text-align: left; padding-left: 6px; font-weight: 700; color: var(--ink); text-transform: uppercase; font-size: 9.5px; }
  tbody tr:last-child td { border-bottom: none; }
  .total { font-weight: 800; color: var(--ink); }
  .pass { color: var(--pass); font-weight: 800; }
  .fail { color: var(--fail); font-weight: 800; }

  .dense-2 tbody td { padding: 3.5px 4px; font-size: 10px; }
  .dense-2 tbody td:first-child { font-size: 9px; }
  .dense-3 tbody td { padding: 2px 4px; font-size: 9.5px; }
  .dense-3 tbody td:first-child { font-size: 8.5px; }
  .dense-3 thead th { padding: 4px 3px; }

  /* Summary */
  .summary { background: var(--soft); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); padding: 8px 28px; display: flex; justify-content: flex-end; gap: 28px; }
  .sum-item { text-align: right; }
  .sum-item .k { font-size: 8px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .4px; }
  .sum-item .v { font-size: 17px; font-weight: 800; color: var(--ink); line-height: 1.2; }
  .sum-item .v small { font-size: 9.5px; font-weight: 600; color: var(--muted); }

  /* Ratings */
  .ratings { padding: 10px 28px 0; display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
  .rating-box { border: 1px solid var(--line); border-radius: 6px; overflow: hidden; break-inside: avoid; align-self: start; }
  .rating-box h4 { background: #EDF1F7; color: var(--navy); font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; padding: 4px 8px; }
  .rating-box .row { display: flex; justify-content: space-between; gap: 6px; padding: 2px 8px; border-top: 1px solid var(--line); font-size: 9.5px; line-height: 1.35; }
  .rating-box .row b { color: var(--ink); }
  .rating-legend { padding: 3px 28px 0; font-size: 8.5px; color: var(--muted); }

  /* Comments (side by side to save height) */
  .comments { padding: 10px 28px 0; display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .comment { background: var(--soft); border-left: 3px solid var(--navy); border-radius: 0 6px 6px 0; padding: 7px 10px; break-inside: avoid; }
  .comment.principal { border-left-color: var(--crimson); }
  .comment h4 { font-size: 8px; font-weight: 700; color: var(--navy); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 2px; }
  .comment p { font-size: 10px; line-height: 1.4; color: var(--text); }

  /* Grade key — pushed to the bottom of the page together with the signatures */
  .key { margin: auto 28px 0; padding-top: 8px; border-top: 1px dashed var(--line); display: flex; flex-wrap: wrap; gap: 3px 14px; font-size: 8.5px; color: var(--muted); }
  .key b { color: var(--ink); }

  /* Footer */
  .footer { padding: 16px 28px 10px; display: flex; justify-content: space-between; align-items: flex-end; }
  .signature { width: 170px; text-align: center; }
  .signature .line { position: relative; border-bottom: 1px solid #94A3B8; height: 34px; margin-bottom: 4px; }
  .signature .line img { position: absolute; left: 50%; bottom: 2px; transform: translateX(-50%); max-height: 36px; max-width: 150px; object-fit: contain; }
  .signature .title { font-size: 8.5px; font-weight: 700; color: var(--navy); text-transform: uppercase; letter-spacing: .4px; }
  .stamp { width: 56px; height: 56px; border: 2px dashed #CBD5E1; border-radius: 50%; display: grid; place-items: center; font-size: 8px; font-weight: 600; color: var(--muted); text-align: center; line-height: 1.2; }

  .verify { background: var(--navy); color: #AAB8D4; padding: 7px 28px; display: flex; justify-content: space-between; gap: 10px; font-size: 8.5px; letter-spacing: .3px; }
  .verify strong { color: #fff; }

  /* Actions (screen only) */
  .actions { margin: 26px auto 0; display: flex; justify-content: center; gap: 14px; flex-wrap: wrap; }
  .btn { padding: 12px 24px; border-radius: 10px; font: 600 13px 'Inter', sans-serif; text-decoration: none; cursor: pointer; border: none; }
  .btn-primary { background: var(--navy); color: #fff; }
  .btn-primary:hover { background: var(--navy-2); }
  .btn-secondary { background: #fff; color: var(--navy); border: 1px solid var(--line); }

  /* Small screens: scroll the page sideways */
  @media (max-width: 820px) {
    body { padding: 12px 0; }
    .page-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
  }

  /* ---------- Print: exactly one A4 page ---------- */
  @page { size: A4 portrait; margin: 0; }
  @media print {
    html, body { width: 210mm; height: 296mm; margin: 0; padding: 0; background: #fff; overflow: hidden; }
    .page-scroll { overflow: visible; }
    .sheet { box-shadow: none; margin: 0; width: 210mm; height: 296mm; page-break-after: avoid; page-break-inside: avoid; break-after: avoid; break-inside: avoid; }
    .actions { display: none !important; }
    * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }
</style>
</head>
<body>

<div class="page-scroll">
<article class="sheet">
<div class="fit {{ $density }}">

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
      <div class="fact"><dt>Admission No</dt><dd>{{ $regNo ?: '' }}</dd></div>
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
          <tr><td colspan="{{ count($inputColumns) + 7 }}" style="text-align:center; padding:18px;">No results recorded yet.</td></tr>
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

  <!-- Ratings (only shown when a teacher has entered at least one) -->
  @if(count($ratingGroups))
    <section class="ratings">
      @foreach($ratingGroups as $title => $items)
        <div class="rating-box">
          <h4>{{ $title }}</h4>
          @foreach($items as $trait => $score)
            <div class="row"><span>{{ $trait }}</span><b>{{ $score }}</b></div>
          @endforeach
        </div>
      @endforeach
    </section>
    <div class="rating-legend">Rating scale: 5 Excellent · 4 Very Good · 3 Good · 2 Fair · 1 Poor</div>
  @endif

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
    <div class="signature">
      <div class="line">@if($teacherSig)<img src="{{ $teacherSig }}" alt="">@endif</div>
      <div class="title">Class Teacher</div>
    </div>
    <div class="stamp">School<br>Stamp</div>
    <div class="signature">
      <div class="line">@if($principalSig)<img src="{{ $principalSig }}" alt="">@endif</div>
      <div class="title">Principal</div>
    </div>
  </footer>

  <div class="verify">
    <span>Verification Code: <strong>{{ $verifyCode }}</strong></span>
    <span>Generated on {{ now()->format('j M Y') }} &middot; Valid only with school stamp</span>
  </div>

</div>
</article>
</div>

<div class="actions">
  <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
  <a href="{{ $backUrl }}" class="btn btn-secondary">Go Back</a>
</div>

<script>
/* Guarantee one page: if the content is taller than the A4 sheet, scale it down to fit. */
(function () {
  var sheet = document.querySelector('.sheet');
  var fit   = document.querySelector('.fit');

  function fitToPage() {
    fit.style.transform = '';
    fit.style.width = '';
    fit.style.minHeight = '';

    var H = sheet.clientHeight;
    fit.style.minHeight = H + 'px';

    var need = fit.scrollHeight;
    if (need > H) {
      var s = Math.floor((H / need) * 1000) / 1000;
      fit.style.width = (100 / s) + '%';
      fit.style.transform = 'scale(' + s + ')';
      fit.style.minHeight = (H / s) + 'px';
    }
  }

  window.addEventListener('load', fitToPage);
  window.addEventListener('beforeprint', fitToPage);
  /* Signature images load after first paint, so re-fit once each has loaded */
  document.querySelectorAll('.signature img, .photo img, .logo').forEach(function (img) {
    if (!img.complete) { img.addEventListener('load', fitToPage); }
  });
  if (document.fonts && document.fonts.ready) { document.fonts.ready.then(fitToPage); }
  fitToPage();
})();
</script>

</body>
</html>