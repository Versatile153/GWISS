<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Report Card — {{ $studentName }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

@php
    use Illuminate\Support\Str;
    use App\Models\ResultSheet;

    /* ---------- Grading scale ---------- */
    $scale = [
        ['min' => 75, 'grade' => 'A', 'remark' => 'Excellent', 'color' => '#10B981', 'bg' => '#D1FAE5'], // Emerald
        ['min' => 60, 'grade' => 'B', 'remark' => 'Very Good', 'color' => '#3B82F6', 'bg' => '#DBEAFE'], // Blue
        ['min' => 50, 'grade' => 'C', 'remark' => 'Good',      'color' => '#8B5CF6', 'bg' => '#EDE9FE'], // Violet
        ['min' => 40, 'grade' => 'D', 'remark' => 'Fair',      'color' => '#F59E0B', 'bg' => '#FEF3C7'], // Amber
        ['min' => 0,  'grade' => 'F', 'remark' => 'Fail',      'color' => '#EF4444', 'bg' => '#FEE2E2'], // Red
    ];
    $passMark = 50;
    $gradeOf = function ($score) use ($scale) {
        foreach ($scale as $row) { if ($score >= $row['min']) return $row; }
        return end($scale);
    };

    $ordinal = function ($n) {
        $n = (int) $n;
        if (in_array($n % 100, [11, 12, 13])) return $n . 'th';
        return $n . (['th','st','nd','rd','th','th','th','th','th','th'][$n % 10]);
    };

    /* ---------- Class position & size (LIVE CALCULATION) ---------- */
    $classSheets = ResultSheet::with('entries')
        ->where('school_class_id', $sheet->school_class_id)
        ->where('term', $sheet->term)
        ->where('session', $sheet->session)
        ->get();
        
    $classSize = $classSheets->count();
    
    $studentAverages = $classSheets->map(function($s) {
        return ['sheet_id' => $s->id, 'avg' => $s->avg_score];
    })->sortByDesc('avg')->values();

    $position = $studentAverages->search(fn($item) => $item['sheet_id'] === $sheet->id) + 1;

    /* ---------- Subject insights ---------- */
    $subjects     = collect($entries);
    $subjectCount = max($subjects->count(), 1);
    $passed       = $subjects->filter(fn ($e) => $e->total >= $passMark)->count();
    $sorted       = $subjects->sortByDesc('total');
    $bestSubject  = $sorted->keys()->first();
    $weakSubject  = $sorted->keys()->last();
    $overall      = $gradeOf($sheet->avg_score);

    /* ---------- Optional data ---------- */
    $photo      = $photo ?? null;
    $attendance = $attendance ?? [];
    $opened     = $attendance['opened']  ?? null;
    $present    = $attendance['present'] ?? null;
    $attPercent = ($opened && $present !== null) ? round(($present / $opened) * 100) : null;
    $traits     = $traits ?? [];
    $skills     = $skills ?? [];
    $ratingRows = [
        'Punctuality' => $traits, 'Neatness' => $traits, 'Politeness' => $traits,
        'Leadership' => $traits, 'Sports' => $skills, 'Handwriting' => $skills,
    ];
    $verifyCode = strtoupper(substr(md5($regNo . $sheet->term . $sheet->session . ($sheet->id ?? '')), 0, 10));
    $initials   = collect(explode(' ', trim($studentName)))->filter()->take(2)->map(fn ($n) => strtoupper(substr($n, 0, 1)))->implode('');
@endphp

<style>
  :root {
    --navy: #0F172A; 
    --navy-light: #1E293B;
    --gold: #D4AF37; 
    --bg: #F1F5F9;
    --card: #FFFFFF;
    --text: #334155;
    --muted: #64748B;
    --line: #E2E8F0;
  }
  
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  body { 
    font-family: 'Inter', system-ui, sans-serif; 
    font-size: 11px; line-height: 1.5; color: var(--text); 
    background: var(--bg); padding: 30px 15px; 
  }
  
  .display { font-family: 'Playfair Display', Georgia, serif; }

  /* Container */
  .sheet { 
    width: 210mm; max-width: 100%; margin: 0 auto; background: var(--card); 
    box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.15); 
    border-radius: 16px; overflow: hidden; position: relative;
  }

  /* Watermark */
  .watermark { 
    position: absolute; inset: 0; display: grid; place-items: center; 
    pointer-events: none; z-index: 0; overflow: hidden; 
  }
  .watermark span { 
    transform: rotate(-35deg); font-family: 'Playfair Display', serif; 
    font-size: 100px; font-weight: 700; color: var(--navy); opacity: .03; 
    white-space: nowrap; user-select: none; 
  }

  /* Header */
  .header { 
    background: var(--navy); color: #fff; padding: 30px 40px; 
    display: flex; justify-content: space-between; align-items: center; 
    border-bottom: 4px solid var(--gold); position: relative; z-index: 1;
  }
  .header-left { display: flex; align-items: center; gap: 20px; }
  .logo { width: 65px; height: 65px; border-radius: 50%; background: #fff; padding: 4px; object-fit: contain; }
  .school-info h1 { font-size: 20px; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 4px; }
  .school-info p { font-size: 10px; color: #94A3B8; text-transform: uppercase; letter-spacing: 1px; }
  .doc-type { text-align: right; }
  .doc-type h2 { font-size: 18px; color: var(--gold); font-style: italic; }
  .doc-type p { font-size: 11px; color: #94A3B8; margin-top: 4px; font-weight: 500; }

  /* Profile Banner */
  .profile-banner { 
    display: grid; grid-template-columns: auto 1fr; gap: 30px; 
    padding: 25px 40px; background: #F8FAFC; border-bottom: 1px solid var(--line);
    position: relative; z-index: 1; align-items: center;
  }
  .avatar { 
    width: 80px; height: 80px; border-radius: 16px; 
    background: var(--navy-light); color: var(--gold); 
    display: grid; place-items: center; font-family: 'Playfair Display', serif; 
    font-size: 28px; font-weight: 700; border: 2px solid #fff; 
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1); overflow: hidden;
  }
  .avatar img { width: 100%; height: 100%; object-fit: cover; }
  
  .student-details h2 { font-size: 22px; color: var(--navy); margin-bottom: 12px; letter-spacing: 0.5px; }
  .facts { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
  .fact dt { font-size: 9px; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; }
  .fact dd { font-size: 12px; font-weight: 600; color: var(--text); }

  /* Stat Cards */
  .stats-grid { 
    display: grid; grid-template-columns: repeat(4, 1fr); 
    gap: 15px; padding: 25px 40px 10px; position: relative; z-index: 1;
  }
  .stat-card { 
    background: #F8FAFC; border: 1px solid var(--line); border-radius: 12px; 
    padding: 15px 20px; display: flex; flex-direction: column; justify-content: center;
  }
  .stat-card.highlight { background: var(--navy); color: #fff; border-color: var(--navy); }
  .stat-card.highlight .stat-label { color: #94A3B8; }
  .stat-card.highlight .stat-value { color: var(--gold); }
  
  .stat-label { font-size: 10px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; }
  .stat-value { font-size: 24px; font-weight: 700; font-family: 'Playfair Display', serif; color: var(--navy); line-height: 1; }
  .stat-value small { font-family: 'Inter', sans-serif; font-size: 12px; font-weight: 500; color: var(--muted); }
  .stat-card.highlight .stat-value small { color: #94A3B8; }

  /* Main Content Grid */
  .content-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; padding: 20px 40px 30px; position: relative; z-index: 1; }
  
  /* Results Table */
  .section-title { 
    font-size: 13px; font-weight: 700; color: var(--navy); 
    text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;
    display: flex; align-items: center; gap: 10px;
  }
  .section-title::after { content: ""; flex: 1; height: 1px; background: var(--line); }
  
  .table-wrap { border-radius: 10px; overflow: hidden; border: 1px solid var(--line); }
  table { width: 100%; border-collapse: collapse; font-size: 10.5px; }
  thead th { 
    background: #F8FAFC; color: var(--navy); font-weight: 700; font-size: 9px; 
    text-transform: uppercase; padding: 10px 8px; text-align: center; border-bottom: 2px solid var(--line);
  }
  thead th:first-child { text-align: left; padding-left: 15px; }
  tbody td { padding: 8px; text-align: center; border-bottom: 1px solid var(--line); font-weight: 500; }
  tbody tr:last-child td { border-bottom: none; }
  tbody td:first-child { text-align: left; padding-left: 15px; font-weight: 600; color: var(--navy); }
  
  .grade-pill { 
    display: inline-flex; align-items: center; justify-content: center;
    padding: 3px 10px; border-radius: 99px; font-weight: 700; font-size: 10px; min-width: 28px;
  }

  /* Right Sidebar */
  .sidebar { display: flex; flex-direction: column; gap: 20px; }
  
  .attendance-box { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 10px; }
  .att-item { background: #F8FAFC; border: 1px solid var(--line); border-radius: 8px; padding: 10px; text-align: center; }
  .att-item .val { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: var(--navy); }
  .att-item .key { font-size: 9px; color: var(--muted); text-transform: uppercase; font-weight: 600; }

  .rating-row { display: flex; align-items: center; justify-content: space-between; padding: 6px 0; border-bottom: 1px dashed var(--line); font-size: 10px; font-weight: 500; }
  .rating-row:last-child { border-bottom: none; }
  .dots { display: flex; gap: 3px; }
  .dots i { width: 10px; height: 10px; border-radius: 50%; background: #E2E8F0; }
  .dots i.on { background: var(--navy); }

  .comments-box { display: flex; flex-direction: column; gap: 12px; }
  .comment { background: #F8FAFC; border: 1px solid var(--line); border-left: 4px solid var(--gold); border-radius: 8px; padding: 12px 15px; }
  .comment h4 { font-size: 10px; font-weight: 700; color: var(--navy); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }
  .comment p { font-size: 10px; color: var(--text); font-style: italic; line-height: 1.6; }

  /* Footer */
  .footer { 
    border-top: 1px solid var(--line); padding: 30px 40px 20px; 
    display: flex; justify-content: space-between; align-items: flex-end;
    background: #F8FAFC; position: relative; z-index: 1;
  }
  .signature { text-align: center; width: 200px; }
  .signature .line { border-bottom: 1px solid #94A3B8; margin-bottom: 6px; height: 30px; }
  .signature .title { font-size: 10px; font-weight: 600; color: var(--navy); text-transform: uppercase; letter-spacing: 0.5px; }
  
  .stamp { width: 70px; height: 70px; border: 2px dashed #CBD5E1; border-radius: 50%; display: grid; place-items: center; font-size: 9px; font-weight: 600; color: var(--muted); text-align: center; line-height: 1.2; }

  .verify-bar { background: var(--navy); color: #94A3B8; padding: 10px 40px; display: flex; justify-content: space-between; font-size: 9px; letter-spacing: 0.5px; position: relative; z-index: 1; }
  .verify-bar strong { color: #fff; }

  /* Actions */
  .actions { margin: 30px auto 0; display: flex; justify-content: center; gap: 15px; }
  .btn { padding: 12px 24px; border-radius: 10px; font: 600 13px 'Inter', sans-serif; text-decoration: none; cursor: pointer; transition: all 0.2s; border: none; }
  .btn-primary { background: var(--navy); color: #fff; box-shadow: 0 4px 12px rgba(15,23,42,0.2); }
  .btn-primary:hover { background: var(--navy-light); transform: translateY(-2px); }
  .btn-secondary { background: #fff; color: var(--navy); border: 1px solid var(--line); }
  .btn-secondary:hover { background: #F8FAFC; }

  /* Print Settings */
  @page { size: A4 portrait; margin: 0; }
  @media print {
    body { background: #fff; padding: 0; }
    .sheet { box-shadow: none; border-radius: 0; width: 100%; max-width: 100%; margin: 0; }
    .actions { display: none; }
    * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }
</style>
</head>
<body>

<article class="sheet" id="sheet">
  
  <!-- Watermark -->
  <div class="watermark" aria-hidden="true"><span>{{ strtoupper($studentName) }}</span></div>

  <!-- Header -->
  <header class="header">
    <div class="header-left">
      <img class="logo" src="https://i.imgur.com/hVYde0j.png" alt="Logo">
      <div class="school-info">
        <h1 class="display">God's Wisdom International School</h1>
        <p>Behind UNIZIK Teaching Hospital, Ozubulu, Anambra State</p>
      </div>
    </div>
    <div class="doc-type">
      <h2 class="display">Report Card</h2>
      <p>{{ $sheet->term }} Term &middot; {{ $sheet->session }}</p>
    </div>
  </header>

  <!-- Student Banner -->
  <section class="profile-banner">
    <div class="avatar">
      @if($photo) <img src="{{ $photo }}" alt="Photo"> @else {{ $initials }} @endif
    </div>
    <div class="student-details">
      <h2 class="display">{{ Str::title($studentName) }}</h2>
      <dl class="facts">
        <div class="fact"><dt>Registration No</dt><dd>{{ $regNo ?: '—' }}</dd></div>
        <div class="fact"><dt>Class</dt><dd>{{ $sheet->schoolClass->name ?? 'N/A' }}</dd></div>
        <div class="fact"><dt>Gender</dt><dd>{{ ucfirst($gender) }}</dd></div>
        <div class="fact"><dt>Age</dt><dd>{{ $age ?: '—' }}</dd></div>
        <div class="fact"><dt>House</dt><dd>{{ $house ?: '—' }}</dd></div>
        <div class="fact"><dt>Next Term</dt><dd>{{ $sheet->next_term_date ?? '—' }}</dd></div>
        <div class="fact"><dt>Total Subjects</dt><dd>{{ $subjects->count() }}</dd></div>
        <div class="fact"><dt>Class Size</dt><dd>{{ $classSize }} Students</dd></div>
      </dl>
    </div>
  </section>

  <!-- Stat Cards -->
  <section class="stats-grid">
    <div class="stat-card">
      <span class="stat-label">Total Marks</span>
      <span class="stat-value">{{ $sheet->total_marks }} <small>/ {{ $subjectCount * 100 }}</small></span>
    </div>
    <div class="stat-card">
      <span class="stat-label">Average Score</span>
      <span class="stat-value">{{ number_format($sheet->avg_score, 1) }}<small>%</small></span>
    </div>
    <div class="stat-card highlight">
      <span class="stat-label">Class Position</span>
      <span class="stat-value">{{ $ordinal($position) }} <small>of {{ $classSize }}</small></span>
    </div>
    <div class="stat-card">
      <span class="stat-label">Overall Grade</span>
      <span class="stat-value" style="color: {{ $overall['color'] }}">{{ $overall['grade'] }} <small>{{ $overall['remark'] }}</small></span>
    </div>
  </section>

  <!-- Main Grid -->
  <div class="content-grid">
    
    <!-- Left: Subjects Table -->
    <div class="main-col">
      <h3 class="section-title">Academic Performance</h3>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Subject</th>
              @foreach($inputColumns as $col) <th>{{ $col->label }}</th> @endforeach
              <th>Total</th>
              <th>Grade</th>
              <th>Remark</th>
            </tr>
          </thead>
          <tbody>
            @forelse($entries as $subject => $entry)
              @php $g = $gradeOf($entry->total); @endphp
              <tr>
                <td>{{ Str::title($subject) }}</td>
                @foreach($inputColumns as $col)
                  <td>{{ $entry->scores[$col->key] ?? '-' }}</td>
                @endforeach
                <td style="font-weight: 700; color: var(--navy);">{{ $entry->total }}</td>
                <td>
                  <span class="grade-pill" style="background: {{ $g['bg'] }}; color: {{ $g['color'] }};">{{ $g['grade'] }}</span>
                </td>
                <td style="color: {{ $g['color'] }}; font-weight: 600;">{{ $g['remark'] }}</td>
              </tr>
            @empty
              <tr><td colspan="{{ count($inputColumns) + 3 }}" style="text-align:center; padding: 20px;">No results recorded yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      
      @if($subjects->isNotEmpty())
      <div style="margin-top: 15px; font-size: 10px; color: var(--muted); display: flex; gap: 20px;">
        <span><strong style="color: var(--navy);">Passed:</strong> {{ $passed }} of {{ $subjects->count() }} subjects</span>
        <span><strong style="color: var(--navy);">Strongest:</strong> {{ Str::title($bestSubject) }}</span>
        <span><strong style="color: var(--navy);">Needs Attention:</strong> {{ Str::title($weakSubject) }}</span>
      </div>
      @endif
    </div>

    <!-- Right: Sidebar -->
    <div class="sidebar">
      
      <!-- Attendance -->
      <div>
        <h3 class="section-title">Attendance</h3>
        <div class="attendance-box">
          <div class="att-item"><div class="val">{{ $opened ?: '—' }}</div><div class="key">Days Open</div></div>
          <div class="att-item"><div class="val">{{ $present ?: '—' }}</div><div class="key">Present</div></div>
          <div class="att-item"><div class="val">{{ $attPercent !== null ? $attPercent . '%' : '—' }}</div><div class="key">Rate</div></div>
        </div>
      </div>

      <!-- Behaviour -->
      <div>
        <h3 class="section-title">Behaviour</h3>
        @foreach($ratingRows as $name => $source)
          @php $r = (int) ($source[$name] ?? 0); @endphp
          <div class="rating-row">
            <span>{{ $name }}</span>
            <span class="dots">
              @for($d = 1; $d <= 5; $d++)<i class="{{ $d <= $r ? 'on' : '' }}"></i>@endfor
            </span>
          </div>
        @endforeach
      </div>

      <!-- Comments -->
      <div>
        <h3 class="section-title">Remarks</h3>
        <div class="comments-box">
          <div class="comment">
            <h4>Class Teacher</h4>
            <p>"{{ $teacherComment ?: 'No comment.' }}"</p>
          </div>
          <div class="comment" style="border-left-color: var(--navy);">
            <h4>Principal</h4>
            <p>"{{ $principalComment ?: 'No comment.' }}"</p>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Footer Signatures -->
  <footer class="footer">
    <div class="signature">
      <div class="line"></div>
      <div class="title">Class Teacher</div>
    </div>
    <div class="stamp">School<br>Stamp</div>
    <div class="signature">
      <div class="line"></div>
      <div class="title">Principal</div>
    </div>
  </footer>

  <!-- Verify Bar -->
  <div class="verify-bar">
    <span>Verification Code: <strong>{{ $verifyCode }}</strong></span>
    <span>Generated on {{ now()->format('j M Y') }} &middot; Valid only with school stamp</span>
  </div>

</article>

<!-- Action Buttons -->
<div class="actions">
  <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
  <a href="{{ url()->previous() }}" class="btn btn-secondary">Go Back</a>
</div>

</body>
</html>