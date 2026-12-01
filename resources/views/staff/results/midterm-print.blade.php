<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mid-Term Report - {{ $student->name ?? 'Student' }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

@php
    // Calculate overall statistics for this student
    $totalScore = $results->sum('total');
    $totalObtainable = $results->count() * 20; // Assuming max is 20 per subject
    $average = $totalObtainable > 0 ? round(($totalScore / $totalObtainable) * 100, 1) : 0;
    
    // Determine overall grade based on average
    $overallGrade = 'F';
    if ($average >= 75) $overallGrade = 'A';
    elseif ($average >= 60) $overallGrade = 'B';
    elseif ($average >= 50) $overallGrade = 'C';
    elseif ($average >= 40) $overallGrade = 'D';
@endphp

<style>
  :root {
    --navy: #0A1F44;
    --gold: #B8892B;
    --bg: #F1F5F9;
    --text: #333;
    --muted: #64748B;
    --line: #E2E8F0;
  }
  
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Inter', sans-serif; background: var(--bg); padding: 40px 20px; color: var(--text); }
  
  .sheet { background: #fff; max-width: 900px; margin: 0 auto; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
  
  /* Header */
  .header { background: var(--navy); padding: 30px 40px; display: flex; align-items: center; gap: 20px; border-bottom: 4px solid var(--gold); }
  .header img { width: 70px; height: 70px; border-radius: 50%; background: #fff; padding: 4px; object-fit: contain; }
  .header-text h1 { font-family: 'Playfair Display', serif; color: #fff; font-size: 24px; margin-bottom: 5px; letter-spacing: 0.5px; }
  .header-text p { color: #94A3B8; font-size: 13px; letter-spacing: 1px; text-transform: uppercase; }
  .header-right { margin-left: auto; text-align: right; }
  .header-right h2 { color: var(--gold); font-size: 18px; font-family: 'Playfair Display', serif; font-style: italic; }
  .header-right p { color: #94A3B8; font-size: 12px; margin-top: 4px; font-weight: 600; }

  /* Student Info */
  .student-info { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; padding: 25px 40px; background: #F8FAFC; border-bottom: 1px solid var(--line); }
  .info-group { display: flex; flex-direction: column; }
  .info-group label { font-size: 10px; text-transform: uppercase; color: var(--muted); font-weight: 700; letter-spacing: 0.5px; margin-bottom: 4px; }
  .info-group span { font-size: 14px; font-weight: 600; color: var(--navy); }

  /* Stats Banner */
  .stats-banner { display: grid; grid-template-columns: repeat(3, 1fr); border-bottom: 1px solid var(--line); }
  .stat { padding: 20px; text-align: center; border-right: 1px solid var(--line); }
  .stat:last-child { border-right: none; }
  .stat label { display: block; font-size: 11px; color: var(--muted); text-transform: uppercase; font-weight: 700; margin-bottom: 5px; }
  .stat span { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--navy); font-weight: 700; }
  .stat.highlight span { color: var(--gold); }

  /* Table */
  .table-container { padding: 30px 40px; }
  table { width: 100%; border-collapse: collapse; }
  th { background: var(--navy); color: #fff; padding: 12px 15px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
  th:nth-child(n+2) { text-align: center; }
  td { padding: 12px 15px; border-bottom: 1px solid var(--line); font-size: 13px; }
  td:nth-child(n+2) { text-align: center; font-weight: 600; }
  tr:nth-child(even) { background: #F8FAFC; }
  tr:hover { background: #F1F5F9; }
  
  /* Grade Pills */
  .grade-pill { display: inline-block; padding: 4px 12px; border-radius: 99px; font-weight: 700; font-size: 11px; }
  .grade-A, .grade-B { background: #ecfdf5; color: #065f46; }
  .grade-C { background: #eff6ff; color: #1d4ed8; }
  .grade-D { background: #fffbeb; color: #b45309; }
  .grade-F { background: #fef2f2; color: #991b1b; }

  /* Footer */
  .footer { padding: 30px 40px; background: #F8FAFC; border-top: 1px solid var(--line); display: flex; justify-content: space-between; align-items: flex-end; }
  .signature { text-align: center; width: 200px; }
  .signature .line { border-bottom: 1.5px solid #94A3B8; height: 30px; margin-bottom: 10px; }
  .signature p { font-size: 11px; font-weight: 600; color: var(--navy); text-transform: uppercase; }
  
  .stamp { width: 70px; height: 70px; border: 2px dashed #CBD5E1; border-radius: 50%; display: grid; place-items: center; font-size: 10px; font-weight: 600; color: var(--muted); text-align: center; line-height: 1.2; }

  /* Actions */
  .actions { max-width: 900px; margin: 20px auto 0; display: flex; gap: 15px; justify-content: center; }
  .btn { padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; border: none; text-decoration: none; font-family: 'Inter', sans-serif; transition: all 0.2s; }
  .btn-print { background: var(--navy); color: #fff; }
  .btn-print:hover { background: #1E293B; }
  .btn-back { background: #fff; color: var(--navy); border: 1px solid var(--line); }
  .btn-back:hover { background: #F1F5F9; }

  /* Print Settings */
  @page { size: A4 portrait; margin: 0; }
  @media print {
    body { background: #fff; padding: 0; }
    .sheet { box-shadow: none; border-radius: 0; max-width: 100%; }
    .actions { display: none; }
    .table-container { padding: 20px 40px; }
    * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }
</style>
</head>
<body>

<div class="sheet">
  <!-- Header -->
  <div class="header">
    <img src="https://i.imgur.com/hVYde0j.png" alt="School Logo">
    <div class="header-text">
      <h1>God's Wisdom International Secondary School</h1>
      <p>Mid-Term Assessment Report</p>
    </div>
    <div class="header-right">
      <h2>{{ $term }}</h2>
      <p>{{ $session }}</p>
    </div>
  </div>

  <!-- Student Info -->
  <div class="student-info">
    <div class="info-group">
      <label>Student Name</label>
      <span>{{ $student->name ?? 'Unknown' }}</span>
    </div>
    <div class="info-group">
      <label>Class</label>
      <span>{{ $schoolClass->name ?? 'N/A' }}</span>
    </div>
    <div class="info-group">
      <label>Admission No</label>
      <span>{{ $student->admission_number ?? 'N/A' }}</span>
    </div>
    <div class="info-group">
      <label>Total Subjects</label>
      <span>{{ $results->count() }}</span>
    </div>
  </div>

  <!-- Quick Stats -->
  <div class="stats-banner">
    <div class="stat">
      <label>Total Score</label>
      <span>{{ $totalScore }} <small style="font-size: 14px; color: var(--muted);">/ {{ $totalObtainable }}</small></span>
    </div>
    <div class="stat highlight">
      <label>Average</label>
      <span>{{ $average }}%</span>
    </div>
    <div class="stat">
      <label>Overall Grade</label>
      <span style="color: var(--navy);">{{ $overallGrade }}</span>
    </div>
  </div>

  <!-- Results Table -->
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Subject</th>
          <th>TMA (10)</th>
          <th>CAT 1 (10)</th>
          <th>Total (20)</th>
          <th>Percentage</th>
          <th>Grade</th>
          <th style="text-align: left;">Remark</th>
        </tr>
      </thead>
      <tbody>
        @foreach($results as $result)
          <tr>
            <td style="font-weight: 600; color: var(--navy);">{{ $result->subject }}</td>
            <td>{{ $result->tma }}</td>
            <td>{{ $result->cat_1 }}</td>
            <td style="font-weight: 700; color: var(--navy);">{{ $result->total }}</td>
            <td>{{ $result->percentage }}%</td>
            <td>
              <span class="grade-pill grade-{{ $result->grade }}">{{ $result->grade }}</span>
            </td>
            <td style="text-align: left; color: var(--muted);">{{ $result->remarks }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <!-- Footer Signatures -->
  <div class="footer">
    <div class="signature">
      <div class="line"></div>
      <p>Class Teacher</p>
    </div>
    
    <div class="stamp">School<br>Stamp</div>
    
    <div class="signature">
      <div class="line"></div>
      <p>Principal</p>
    </div>
  </div>
</div>

<!-- Action Buttons -->
<div class="actions">
  <button class="btn btn-print" onclick="window.print()">🖨 Print Report</button>
  <a href="{{ url()->previous() }}" class="btn btn-back">Go Back</a>
</div>

</body>
</html>