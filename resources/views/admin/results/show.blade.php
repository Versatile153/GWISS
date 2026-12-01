<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Report Card — {{ $studentName }}</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Inter', sans-serif; font-size: 12px; color: #1f2937; background: #f3f4f6; padding: 40px 20px; -webkit-print-color-adjust: exact; }
  
  .report-card { max-width: 900px; margin: 0 auto; background: #fff; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); overflow: hidden; }
  
  /* Header */
  .header { display: flex; align-items: center; gap: 20px; padding: 30px 40px; background: #0A1F44; color: #fff; }
  .header img { width: 80px; height: 80px; object-fit: contain; background: #fff; border-radius: 50%; padding: 4px; }
  .header h1 { font-size: 22px; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase; }
  .header p { font-size: 11px; color: #cbd5e1; margin-top: 4px; }

  /* Student Info */
  .student-info { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; padding: 20px 40px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .info-item { font-size: 11px; }
  .info-label { font-weight: 700; color: #64748b; text-transform: uppercase; font-size: 9px; letter-spacing: 0.5px; margin-bottom: 2px; }
  .info-value { font-weight: 600; color: #0f172a; font-size: 12px; }

  /* Table */
  .table-container { padding: 0 40px; margin-top: 20px; }
  table { width: 100%; border-collapse: collapse; font-size: 11px; }
  th { background: #f1f5f9; color: #475569; font-weight: 700; text-transform: uppercase; font-size: 9px; padding: 10px 8px; border-bottom: 2px solid #e2e8f0; text-align: center; }
  th:first-child { text-align: left; }
  td { padding: 10px 8px; border-bottom: 1px solid #f1f5f9; text-align: center; font-weight: 500; }
  td:first-child { text-align: left; font-weight: 700; color: #0f172a; }
  tr:last-child td { border-bottom: none; }
  
  /* Grade Colors */
  .grade-pass { color: #059669; font-weight: 800; }
  .grade-fail { color: #dc2626; font-weight: 800; }

  /* Summary */
  .summary { display: flex; justify-content: flex-end; gap: 30px; padding: 20px 40px; background: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }
  .summary-box { text-align: right; }
  .summary-box span { display: block; font-size: 10px; color: #64748b; font-weight: 700; text-transform: uppercase; }
  .summary-box strong { font-size: 18px; color: #0A1F44; }

  /* Comments */
  .comments-section { padding: 30px 40px; display: grid; gap: 20px; }
  .comment-box { background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 4px solid #0A1F44; }
  .comment-box p { font-size: 11px; color: #334155; margin-top: 5px; font-style: italic; }
  .comment-label { font-size: 9px; font-weight: 800; color: #0A1F44; text-transform: uppercase; letter-spacing: 0.5px; }

  /* Footer */
  .footer { padding: 20px 40px; display: flex; justify-content: space-between; align-items: flex-end; border-top: 1px solid #e2e8f0; }
  .signature { border-top: 1px solid #94a3b8; width: 180px; text-align: center; padding-top: 5px; font-size: 10px; color: #64748b; font-weight: 600; }
  
  /* Print Button (Hidden on print) */
  .actions { text-align: center; margin-top: 30px; }
  .btn { padding: 10px 24px; border-radius: 6px; font-weight: 600; text-decoration: none; cursor: pointer; border: none; font-size: 13px; }
  .btn-print { background: #0A1F44; color: #fff; }
  .btn-back { background: #e2e8f0; color: #334155; margin-left: 10px; }

  @media print {
    body { background: #fff; padding: 0; }
    .report-card { box-shadow: none; border-radius: 0; max-width: 100%; }
    .actions { display: none; }
  }
</style>
</head>
<body>

<div class="report-card">
  
  <!-- Header -->
  <div class="header">
    <img src="https://i.imgur.com/hVYde0j.png" alt="School Logo">
    <div>
      <h1>God's Wisdom International Secondary School</h1>
      <p>Behind UNIZIK Teaching Hospital, Ozubulu, Anambra State</p>
      <p>Email: info@gwiss.edu.ng | Phone: +234 000 000 0000</p>
    </div>
  </div>

  <!-- Student Info -->
  <div class="student-info">
    <div class="info-item">
      <div class="info-label">Full Name</div>
      <div class="info-value">{{ strtoupper($studentName) }}</div>
    </div>
    <div class="info-item">
      <div class="info-label">Registration No</div>
      <div class="info-value">{{ $regNo }}</div>
    </div>
    <div class="info-item">
      <div class="info-label">Class</div>
      <div class="info-value">{{ $sheet->schoolClass->name ?? 'N/A' }}</div>
    </div>
    <div class="info-item">
      <div class="info-label">Term / Session</div>
      <div class="info-value">{{ $sheet->term }} Term, {{ $sheet->session }}</div>
    </div>
    <div class="info-item">
      <div class="info-label">Gender</div>
      <div class="info-value">{{ ucfirst($gender) }}</div>
    </div>
    <div class="info-item">
      <div class="info-label">Age</div>
      <div class="info-value">{{ $age }}</div>
    </div>
    <div class="info-item">
      <div class="info-label">House</div>
      <div class="info-value">{{ $house }}</div>
    </div>
    <div class="info-item">
      <div class="info-label">Next Term Begins</div>
      <div class="info-value">{{ $sheet->next_term_date ?? '—' }}</div>
    </div>
  </div>

  <!-- Results Table -->
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Subjects</th>
          @foreach($inputColumns as $col)
            <th>{{ $col->label }}</th>
          @endforeach
          <th>Total</th>
          <th>Grade</th>
          <th>Highest</th>
          <th>Lowest</th>
          <th>Average</th>
          <th>Remark</th>
        </tr>
      </thead>
      <tbody>
        @foreach($entries as $subject => $entry)
          @php
            $total = $entry->total;
            $grade = $total >= 75 ? 'A' : ($total >= 60 ? 'B' : ($total >= 50 ? 'C' : ($total >= 40 ? 'D' : 'F')));
            $remark = $total >= 50 ? 'PASS' : 'FAIL';
            $stats = $classStats[$subject] ?? ['highest' => '—', 'lowest' => '—', 'average' => '—'];
          @endphp
          <tr>
            <td>{{ strtoupper($subject) }}</td>
            @foreach($inputColumns as $col)
              <td>{{ $entry->scores[$col->key] ?? '-' }}</td>
            @endforeach
            <td style="font-weight: 700; color: #0A1F44;">{{ $total }}</td>
            <td class="{{ $total >= 50 ? 'grade-pass' : 'grade-fail' }}">{{ $grade }}</td>
            <td>{{ is_numeric($stats['highest']) ? $stats['highest'] : '—' }}</td>
            <td>{{ is_numeric($stats['lowest']) ? $stats['lowest'] : '—' }}</td>
            <td>{{ is_numeric($stats['average']) ? round($stats['average'], 1) : '—' }}</td>
            <td class="{{ $total >= 50 ? 'grade-pass' : 'grade-fail' }}">{{ $remark }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <!-- Summary -->
  <div class="summary">
    <div class="summary-box">
      <span>Total Marks</span>
      <strong>{{ $sheet->total_marks }}</strong>
    </div>
    <div class="summary-box">
      <span>Average Score</span>
      <strong>{{ number_format($sheet->avg_score, 1) }}%</strong>
    </div>
    <div class="summary-box">
      <span>Position in Class</span>
      <strong>
        @php
            // Calculates the overall position of the student in the class
            $higherAvgCount = \App\Models\ResultSheet::where('school_class_id', $sheet->school_class_id)
                ->where('term', $sheet->term)
                ->where('session', $sheet->session)
                ->where('avg_score', '>', $sheet->avg_score)
                ->count();
            
            $position = $higherAvgCount + 1;

            if (($position % 100) >= 11 && ($position % 100) <= 13) {
                $suffix = 'th';
            } else {
                $suffix = ['th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th'][$position % 10];
            }
            
            echo $position . $suffix;
        @endphp
      </strong>
    </div>
  </div>

  <!-- Comments -->
  <div class="comments-section">
    <div class="comment-box">
      <div class="comment-label">Class Teacher's Comment</div>
      <p>"{{ $teacherComment }}"</p>
    </div>
    <div class="comment-box" style="border-left-color: #059669;">
      <div class="comment-label" style="color: #059669;">Principal's Remark</div>
      <p>"{{ $principalComment }}"</p>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <div class="signature">Class Teacher's Signature</div>
    <div class="signature">Principal's Signature & Stamp</div>
  </div>

</div>

<!-- Action Buttons -->
<div class="actions">
  <button onclick="window.print()" class="btn btn-print">🖨️ Print Report Card</button>
  <a href="{{ route('portal.admin.results.sheets') }}" class="btn btn-back">Back to Results</a>
</div>

</body>
</html>