<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Report Card - {{ $name }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--navy:#0A1F44;--gold:#D4AF37;--gold-deep:#8B6B12;--parchment:#F3ECDD;--muted:#55607a;--line:#d9dce5}
    *{box-sizing:border-box;-webkit-print-color-adjust:exact;print-color-adjust:exact}
    body{margin:0;background:#e9e7e0;color:var(--navy);font:400 13px/1.5 Inter,system-ui,sans-serif}

    .bar{max-width:210mm;margin:0 auto;padding:16px;display:flex;gap:10px;flex-wrap:wrap;justify-content:space-between;align-items:center}
    .bar form{margin:0}
    .btn{display:inline-block;padding:10px 20px;border-radius:99px;border:1.5px solid var(--navy);background:#fff;color:var(--navy);font:600 13px Inter,sans-serif;text-decoration:none;cursor:pointer}
    .btn-gold{background:var(--gold);border-color:var(--gold)}
    select{padding:9px 12px;border-radius:8px;border:1.5px solid var(--line);font:inherit;color:inherit;background:#fff}

    .sheet{position:relative;max-width:210mm;min-height:277mm;margin:0 auto 30px;background:#fff;padding:7mm;box-shadow:0 20px 50px -25px rgba(10,31,68,.45)}
    .frame{position:relative;border:3px solid var(--navy);outline:1px solid var(--gold);outline-offset:-7px;min-height:263mm;padding:10mm 9mm;display:flex;flex-direction:column;gap:16px}
    .watermark{position:absolute;top:50%;left:50%;width:55%;transform:translate(-50%,-50%);opacity:.05;pointer-events:none}

    .head{display:grid;grid-template-columns:96px 1fr 96px;gap:14px;align-items:center;padding-bottom:14px;border-bottom:3px solid var(--gold)}
    .logo{width:96px;height:96px;object-fit:contain}
    .head-text{text-align:center}
    .head h1{margin:0;font:700 34px/1.1 'Cormorant Garamond',Georgia,serif}
    .head p{margin:4px 0 10px;color:var(--muted)}
    .ribbon{display:inline-block;background:var(--navy);color:#fff;padding:5px 18px;border-radius:99px;font-weight:700;font-size:12px;letter-spacing:.08em;text-transform:uppercase}
    .photo{width:96px;height:112px;border:2px solid var(--gold);border-radius:8px;overflow:hidden;background:var(--parchment);position:relative;display:grid;place-items:center;font:700 40px 'Cormorant Garamond',Georgia,serif;color:var(--gold-deep)}
    .photo img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}

    .info{display:grid;grid-template-columns:2fr 1fr;gap:1px;background:var(--line);border:1px solid var(--line)}
    .info div{background:#fff;padding:8px 12px}
    .info small,.stat small{display:block;color:var(--muted);font-size:11px;font-weight:600}
    .info b{font-size:14px}

    .table-wrap{position:relative;overflow-x:auto}
    table{width:100%;border-collapse:collapse}
    th{background:var(--navy);color:#fff;font-size:11px;padding:9px 6px;text-align:center}
    td{padding:9px 6px;border-bottom:1px solid var(--line);text-align:center;font-variant-numeric:tabular-nums}
    th.left,td.left{text-align:left;padding-left:10px}
    td small{display:block;color:var(--muted);font-size:11px}
    tr{break-inside:avoid}
    tfoot td{background:var(--parchment);font-weight:700;border-bottom:2px solid var(--gold)}

    /* All-terms view: one block per term */
    tr.term{break-after:avoid}
    tr.term td{background:var(--parchment);color:var(--gold-deep);font-weight:700;text-align:left;padding-left:10px;border-bottom:1px solid var(--gold)}
    tr.subtotal td{background:#faf7ee;font-weight:600}

    .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;break-inside:avoid}
    .stat{border:1px solid var(--line);border-top:4px solid var(--gold);border-radius:8px;padding:10px;text-align:center}
    .stat b{display:block;font:700 28px/1.3 Inter,sans-serif}
    .stat.main{background:var(--navy);color:#fff;border-color:var(--navy);border-top-color:var(--gold)}
    .stat.main small{color:#F0D77A}

    .key{font-size:11px;color:var(--muted);text-align:center}
    .note{background:#fff4e5;border:1px solid #F0D77A;border-radius:8px;padding:9px 12px}
    .sign{margin-top:auto;display:grid;grid-template-columns:1fr 1fr;gap:40px;padding-top:36px;break-inside:avoid}
    .sign div{border-top:1.5px solid var(--navy);padding-top:6px;text-align:center;font-weight:600;font-size:12px}
    .foot{text-align:center;color:var(--muted);font-size:10px}

    @media screen and (max-width:640px){
      .sheet{padding:8px}
      .frame{padding:20px 14px}
      .head{grid-template-columns:1fr 1fr;justify-items:center}
      .head-text{grid-column:1/-1;grid-row:2}
      .photo{grid-column:2;grid-row:1}
      .info{grid-template-columns:1fr}
      .stats{grid-template-columns:1fr 1fr}
      table{min-width:520px}
    }
    @page{size:A4;margin:8mm}
    @media print{
      body{background:#fff}
      .bar{display:none}
      .sheet{max-width:none;min-height:0;margin:0;padding:0;box-shadow:none}
      .frame{min-height:276mm;padding:7mm 7mm;gap:10px}
      body{font-size:12px}
      td{padding:4px 6px;line-height:1.35}
      th{padding:6px}
      .stat{padding:6px}
      .stat b{font-size:22px}
      .note{padding:6px 10px}
      .sign{padding-top:28px}
      .table-wrap{overflow:visible}
    }
  </style>
</head>
<body>

  <div class="bar">
    <a href="{{ $backUrl }}" class="btn">Back</a>

    @if (count($periods) > 1)
      <form method="GET">
        <label for="period">Term</label>
        <select id="period" name="period" onchange="this.form.submit()">
          <option value="all" @if ($viewAll) selected @endif>All terms</option>
          @foreach ($periods as $key => $label)
            <option value="{{ $key }}" @if (! $viewAll && $key === $selected) selected @endif>{{ $label }}</option>
          @endforeach
        </select>
      </form>
    @endif

    @if (count($rows))
      <button type="button" class="btn btn-gold" onclick="window.print()">Print report card</button>
    @endif
  </div>

  <main class="sheet">
    <div class="frame">
      <img class="watermark" src="{{ $schoolLogo }}" alt="">

      <header class="head">
        <img class="logo" src="{{ $schoolLogo }}" alt="{{ $schoolName }} logo">
        <div class="head-text">
          <h1>{{ $schoolName }}</h1>
          <p>Examination results</p>
          <span class="ribbon">Student report card</span>
        </div>
        <div class="photo">
          <span aria-hidden="true">{{ mb_strtoupper(mb_substr($name, 0, 1)) }}</span>
          @if ($photo)
            <img src="{{ $photo }}" alt="Photo of {{ $name }}" onerror="this.remove()">
          @endif
        </div>
      </header>

      <section class="info">
        <div><small>Student name</small><b>{{ $name }}</b></div>
        <div><small>Admission number</small><b>{{ $admission }}</b></div>
        <div><small>Term and session</small><b>{{ $periodName ?: 'Not available' }}</b></div>
        <div><small>Class</small><b>{{ $class ?: 'Not available' }}</b></div>
      </section>

      @if (count($rows))
        @php
          // One group for a single term; one group per term for "All terms".
          $groups = $viewAll ? $history : collect([['label' => null, 'rows' => $rows]]);
        @endphp

        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th class="left">Subject and exam</th>
                <th>Objective</th>
                <th>Theory</th>
                <th>Practical</th>
                <th>Score</th>
                <th>Out of</th>
                <th>%</th>
                <th>Grade</th>
              </tr>
            </thead>

            @foreach ($groups as $group)
              <tbody>
                @if ($viewAll)
                  <tr class="term"><td colspan="8">{{ $group['label'] }}</td></tr>
                @endif

                @foreach ($group['rows'] as $row)
                  <tr>
                    <td class="left"><b>{{ $row['subject'] }}</b><small>{{ $row['title'] }}</small></td>
                    <td>{{ $row['mcq'] ?? '-' }}</td>
                    <td>{{ $row['theory'] ?? '-' }}</td>
                    <td>{{ $row['practical'] ?? '-' }}</td>
                    <td><b>{{ $row['total'] }}</b></td>
                    <td>{{ $row['max'] }}</td>
                    <td>{{ $row['percent'] }}</td>
                    <td><b>{{ $row['grade'] }}</b></td>
                  </tr>
                @endforeach

                @if ($viewAll)
                  <tr class="subtotal">
                    <td class="left" colspan="4">Term total &middot; {{ $group['remark'] }}</td>
                    <td>{{ $group['total'] }}</td>
                    <td>{{ $group['max'] }}</td>
                    <td>{{ $group['percent'] }}</td>
                    <td>{{ $group['grade'] }}</td>
                  </tr>
                @endif
              </tbody>
            @endforeach

            <tfoot>
              <tr>
                <td class="left" colspan="4">{{ $viewAll ? 'Grand total (all terms)' : 'Grand total' }}</td>
                <td>{{ $total }}</td>
                <td>{{ $max }}</td>
                <td>{{ $percent }}</td>
                <td>{{ $grade }}</td>
              </tr>
            </tfoot>
          </table>
        </div>

        <section class="stats">
          <div class="stat main"><small>Total score</small><b>{{ $total }} / {{ $max }}</b></div>
          <div class="stat"><small>Percentage</small><b>{{ $percent }}%</b></div>
          <div class="stat"><small>Overall grade</small><b>{{ $grade }}</b></div>
          <div class="stat"><small>Remark</small><b style="font-size:19px">{{ $remark }}</b></div>
        </section>

        <div class="key">
          Grading key:
          @foreach ($scale as $step)
            <b>{{ $step[1] }}</b> {{ $step[2] }} ({{ $step[0] }}%+)&nbsp;
          @endforeach
        </div>
      @else
        <div class="note">No graded results yet. Results appear here once marking is complete.</div>
      @endif

      @if ($pending > 0)
        <div class="note">Exams still awaiting grading: {{ $pending }}. They are not included in this total.</div>
      @endif

      @if ($partial)
        <div class="note">This copy includes only the papers assigned to you.</div>
      @endif

      <div class="sign">
        <div>Class teacher's signature and date</div>
        <div>Principal's signature and stamp</div>
      </div>

      <div class="foot">Generated on {{ now()->format('j F Y, g:i A') }}</div>
    </div>
  </main>
</body>
</html>