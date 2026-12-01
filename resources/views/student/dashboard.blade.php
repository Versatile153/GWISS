@extends('layouts.student')

@section('title', 'Dashboard')
@section('hide_head', '1')

@push('styles')
<style>
.hero-stu{
  position:relative;overflow:hidden;border-radius:22px;
  padding:clamp(24px,4.5vw,42px);color:#fff;margin-bottom:20px;
  background:
    linear-gradient(125deg,rgba(3,6,15,.90),rgba(10,31,68,.80) 55%,rgba(44,110,155,.60)),
    radial-gradient(circle at 82% 18%,rgba(201,162,39,.35),transparent 55%),
    radial-gradient(circle at 15% 85%,rgba(44,110,155,.28),transparent 55%),
    var(--brand-navy);
}
.hero-stu::before{content:'';position:absolute;right:-80px;top:50%;width:min(60%,440px);aspect-ratio:1;
  transform:translateY(-50%);background:url('https://i.imgur.com/hVYde0j.png') center/contain no-repeat;
  opacity:.14;filter:blur(.5px)}
.hero-stu::after{content:'';position:absolute;left:0;right:0;bottom:0;height:4px;
  background:linear-gradient(90deg,var(--brand-royal),var(--brand-gold))}
.hero-stu>*{position:relative;z-index:1}
.hero-stu .meta{display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:10px}
.hero-stu .badge-stu{display:inline-flex;align-items:center;gap:8px;
  font-size:.72rem;letter-spacing:.16em;text-transform:uppercase;color:var(--brand-gold-light);
  background:rgba(201,162,39,.10);padding:6px 12px;border-radius:999px;border:1px solid rgba(201,162,39,.32)}
.hero-stu .live-clock{font-size:.85rem;color:var(--brand-cream);opacity:.85;font-variant-numeric:tabular-nums;font-weight:500}
.hero-stu h1{font-family:var(--head);font-size:clamp(1.8rem,4.6vw,2.8rem);line-height:1.08;
  margin:0 0 8px;color:#fff;font-weight:700;letter-spacing:-.02em}
.hero-stu p{color:rgba(247,241,227,.85);max-width:55ch;font-size:.95rem;line-height:1.55}
.hero-stu .acts{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}

.kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px}
.kpi{padding:20px;display:flex;flex-direction:column;gap:12px;position:relative;overflow:hidden}
.kpi .top-row{display:flex;align-items:center;justify-content:space-between}
.kpi .ic{width:44px;height:44px;border-radius:13px;display:grid;place-items:center;font-size:20px;color:#fff}
.kpi .trend{font-size:.7rem;font-weight:600;display:inline-flex;align-items:center;gap:4px;padding:3px 8px;border-radius:999px;
  background:rgba(10,31,68,.06);color:var(--muted)}
.kpi .trend.up{background:rgba(44,110,155,.14);color:var(--brand-royal)}
.kpi .trend.warn{background:rgba(201,162,39,.16);color:var(--brand-gold-deep)}
.kpi .trend.down{background:rgba(139,30,45,.10);color:var(--brand-crimson)}
.kpi b{font-family:var(--head);font-size:2.2rem;line-height:1;color:var(--ink);font-weight:700;letter-spacing:-.025em;display:block}
.kpi span{font-size:.82rem;color:var(--muted);font-weight:500;margin-top:2px;display:block}
.c-navy{background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft))}
.c-royal{background:linear-gradient(135deg,var(--brand-royal),var(--brand-royal-light))}
.c-gold{background:linear-gradient(135deg,var(--brand-gold),var(--brand-gold-deep))}
.c-crimson{background:linear-gradient(135deg,var(--brand-crimson),#6E0F22)}

.panel-grid{display:grid;grid-template-columns:1.5fr 1fr;gap:18px;margin-bottom:18px}
@media (max-width:1100px){.panel-grid{grid-template-columns:1fr}}

/* Assignments */
.assign{display:flex;flex-direction:column;gap:0}
.assign-row{display:flex;gap:12px;padding:14px 20px;border-bottom:1px solid var(--line);align-items:flex-start}
.assign-row:last-child{border-bottom:0}
.assign-ic{width:36px;height:36px;border-radius:10px;display:grid;place-items:center;flex:none;font-size:16px;color:#fff}
.assign-body{flex:1;min-width:0}
.assign-body b{display:block;font-size:.88rem;color:var(--ink);font-weight:600;margin-bottom:2px}
.assign-body span{font-size:.76rem;color:var(--muted)}
.assign-due{font-size:.72rem;color:var(--brand-crimson);font-weight:700;white-space:nowrap}
.assign-due.urgent{color:var(--brand-crimson)}
.assign-due.muted{color:var(--muted)}

/* Upcoming list */
.up-list{display:flex;flex-direction:column}
.up-row{display:flex;gap:12px;padding:13px 20px;border-bottom:1px solid var(--line);align-items:center}
.up-row:last-child{border-bottom:0}
.up-row.is-now{background:linear-gradient(90deg,rgba(44,110,155,.08),transparent)}
.up-when{display:flex;flex-direction:column;min-width:74px;text-align:left}
.up-when b{font-size:.78rem;color:var(--brand-royal);font-weight:700}
.up-when span{font-size:.7rem;color:var(--muted);font-variant-numeric:tabular-nums}
.up-body{flex:1;min-width:0}
.up-body b{display:block;font-size:.88rem;color:var(--ink);font-weight:600}
.up-body span{font-size:.74rem;color:var(--muted)}
.up-tag{padding:3px 10px;border-radius:999px;font-size:.66rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em}
.up-tag.now{background:rgba(44,110,155,.14);color:var(--brand-royal)}
.up-tag.soon{background:rgba(201,162,39,.16);color:var(--brand-gold-deep)}

/* Subjects card */
.subjects{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.sub{padding:14px;border-radius:12px;background:var(--bg-tint);border:1px solid var(--line);text-align:center}
.sub b{display:block;font-family:var(--head);font-size:1.5rem;color:var(--brand-royal);line-height:1}
.sub span{font-size:.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;display:block;margin-top:4px}

/* Charts */
.charts{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:18px}
@media (max-width:1100px){.charts{grid-template-columns:1fr}}
.chart-card .card-b{padding:18px 20px}
.chart-box{position:relative;height:220px}
.chart-empty{display:grid;place-items:center;height:220px;color:var(--muted);font-size:.85rem;text-align:center;padding:0 20px}
.chart-insight{font-size:.8rem;color:var(--muted);margin-top:12px;line-height:1.45;padding:10px 12px;
  background:var(--bg-tint);border:1px solid var(--line);border-radius:10px}
.chart-insight b{color:var(--ink);font-weight:600}

@media (max-width:900px){.kpis{grid-template-columns:repeat(2,1fr)}}
@media (max-width:540px){
  .kpis{grid-template-columns:1fr 1fr}
  .kpi b{font-size:1.7rem}
  .subjects{grid-template-columns:1fr 1fr}
}
</style>
@endpush

@section('content')
  @php
    $user = auth()->user();
    $now = now('Africa/Lagos');
    $h = $now->hour;
    $first = explode(' ', trim($user->name))[0];
    $greeting = $h < 12 ? 'Good morning' : ($h < 17 ? 'Good afternoon' : 'Good evening');

    // safe accessors for controller data that may be null/absent
    $trend = $stats['trends'] ?? [];
    $avgTrend   = $trend['avg']         ?? ['text' => $term ?? '', 'dir' => ''];
    $attTrend   = $trend['attendance']  ?? ['text' => 'No records yet', 'dir' => ''];
    $asgTrend   = $trend['assignments'] ?? ['text' => 'All caught up', 'dir' => 'up'];

    $charts = $charts ?? [];
    $chartSubjects   = $charts['subjects']   ?? ['has' => false, 'labels' => [], 'data' => [], 'insight' => ''];
    $chartTrend      = $charts['trend']      ?? ['has' => false, 'labels' => [], 'data' => [], 'insight' => ''];
    $chartGrades     = $charts['grades']     ?? ['has' => false, 'labels' => [], 'data' => [], 'insight' => ''];
    $chartAttendance = $charts['attendance'] ?? ['has' => false, 'labels' => [], 'data' => [], 'insight' => ''];
  @endphp

  <section class="hero-stu">
    <div class="meta">
      <span class="badge-stu">🎓 Student</span>
      <span class="live-clock">—</span>
    </div>
    <h1>{{ $greeting }}, {{ $first }}</h1>
    <p>Welcome back, <strong>{{ $className }}</strong>. Here's your day at a glance — classes, assignments, results and more.</p>
    <div class="acts">
      <a href="{{ url('/portal/student/timetable') }}" class="btn btn-gold">View Timetable</a>
      <a href="{{ url('/portal/student/assignments') }}" class="btn btn-ghost" style="background:rgba(255,255,255,.12);color:#fff;border-color:rgba(255,255,255,.3)">See Assignments</a>
    </div>
  </section>

  {{-- KPIs (now using controller trend data) --}}
  <div class="kpis">
    <div class="card kpi">
      <div class="top-row">
        <div class="ic c-royal"><svg class="i"><use href="#i-award"/></svg></div>
        <span class="trend {{ $avgTrend['dir'] }}">{{ $avgTrend['text'] }}</span>
      </div>
      <div><b>{{ $stats['avg_score'] }}%</b><span>Average Score</span></div>
    </div>
    <div class="card kpi">
      <div class="top-row">
        <div class="ic c-navy"><svg class="i"><use href="#i-check"/></svg></div>
        <span class="trend {{ $attTrend['dir'] }}">{{ $attTrend['text'] }}</span>
      </div>
      <div><b>{{ $stats['attendance_pct'] }}%</b><span>Attendance</span></div>
    </div>
    <div class="card kpi">
      <div class="top-row">
        <div class="ic c-gold"><svg class="i"><use href="#i-clipboard"/></svg></div>
        <span class="trend {{ $asgTrend['dir'] }}">{{ $asgTrend['text'] }}</span>
      </div>
      <div><b>{{ $stats['assignments_due'] }}</b><span>Assignments Due</span></div>
    </div>
    <div class="card kpi">
      <div class="top-row">
        <div class="ic c-crimson"><svg class="i"><use href="#i-coin"/></svg></div>
        <span class="trend {{ ($stats['fees_outstanding'] ?? null) ? 'down' : 'up' }}">
          {{ ($stats['fees_outstanding'] ?? null) ? 'Outstanding' : 'Cleared' }}
        </span>
      </div>
      <div><b>{{ $stats['fees_outstanding'] ?? '�' }}</b><span>Fees Outstanding</span></div>
    </div>
  </div>

  <div class="panel-grid">
    {{-- Upcoming: assignments + exams (from controller's $upcoming) --}}
    <section class="card">
      <div class="card-h">
        <h2>Coming Up</h2>
        <a href="{{ url('/portal/student/timetable') }}" class="btn btn-ghost">Full week</a>
      </div>
      <div class="up-list">
        @forelse($upcoming as $item)
          <div class="up-row {{ $item['is_now'] ? 'is-now' : '' }}">
            <div class="up-when">
              <b>{{ $item['day'] }}</b>
              <span>{{ $item['time'] }}</span>
            </div>
            <div class="up-body">
              <b>{{ $item['title'] }}</b>
              <span>{{ $item['sub'] }}</span>
            </div>
            @if($item['is_now'])
              <span class="up-tag now">Today</span>
            @else
              <span class="up-tag soon">Soon</span>
            @endif
          </div>
        @empty
          <div style="padding:30px; text-align:center; color:var(--muted);">Nothing scheduled yet.</div>
        @endforelse
      </div>
    </section>

    {{-- Assignments (controller's flat array shape: title/subject/due/urgent) --}}
    <section class="card">
      <div class="card-h">
        <h2>Assignments</h2>
        <a href="{{ url('/portal/student/assignments') }}" class="btn btn-ghost">View all</a>
      </div>
      <div class="assign">
        @forelse($assignments as $assignment)
          <a href="{{ url('/portal/student/assignments') }}" class="assign-row" style="text-decoration:none;color:inherit">
            <span class="assign-ic c-gold"><svg class="i"><use href="#i-clipboard"/></svg></span>
            <div class="assign-body">
              <b>{{ $assignment['title'] }}</b>
              <span>{{ $assignment['subject'] }} · {{ $className }}</span>
            </div>
            <span class="assign-due {{ !empty($assignment['urgent']) ? 'urgent' : 'muted' }}">{{ $assignment['due'] }}</span>
          </a>
        @empty
          <div style="padding:30px; text-align:center; color:var(--muted);">
            <p>No pending assignments. You're all caught up!</p>
          </div>
        @endforelse
      </div>
    </section>
  </div>

  {{-- Subject Averages --}}
  <section class="card" style="margin-top:18px">
    <div class="card-h"><h2>Subject Averages</h2><a href="{{ url('/portal/student/results') }}" class="btn btn-ghost">Full results</a></div>
    <div class="card-b">
      <div class="subjects">
        @forelse($subjectAverages as $subject => $avg)
          <div class="sub"><b>{{ $avg }}</b><span>{{ $subject }}</span></div>
        @empty
          <div style="grid-column: 1 / -1; text-align:center; color:var(--muted);">No scores recorded yet.</div>
        @endforelse
      </div>
    </div>
  </section>

  {{-- Performance charts (from controller's $charts) --}}
  <div class="charts">
    <section class="card chart-card">
      <div class="card-h"><h2>Subject Performance</h2><span style="font-size:.78rem;color:var(--muted)">{{ $term ?? '' }}</span></div>
      <div class="card-b">
        @if($chartSubjects['has'])
          <div class="chart-box"><canvas id="chartSubjects"></canvas></div>
        @else
          <div class="chart-empty">No subject scores recorded yet.</div>
        @endif
        @if(!empty($chartSubjects['insight']))
          <div class="chart-insight">{{ $chartSubjects['insight'] }}</div>
        @endif
      </div>
    </section>

    <section class="card chart-card">
      <div class="card-h"><h2>Grade Distribution</h2><span style="font-size:.78rem;color:var(--muted)">{{ $term ?? '' }}</span></div>
      <div class="card-b">
        @if($chartGrades['has'])
          <div class="chart-box"><canvas id="chartGrades"></canvas></div>
        @else
          <div class="chart-empty">No grades yet.</div>
        @endif
        @if(!empty($chartGrades['insight']))
          <div class="chart-insight">{{ $chartGrades['insight'] }}</div>
        @endif
      </div>
    </section>

    <section class="card chart-card">
      <div class="card-h"><h2>Term Progress</h2></div>
      <div class="card-b">
        @if($chartTrend['has'])
          <div class="chart-box"><canvas id="chartTrend"></canvas></div>
        @else
          <div class="chart-empty">{{ $chartTrend['insight'] ?: 'Results from more terms will show your progress here.' }}</div>
        @endif
        @if($chartTrend['has'] && !empty($chartTrend['insight']))
          <div class="chart-insight">{{ $chartTrend['insight'] }}</div>
        @endif
      </div>
    </section>

    <section class="card chart-card">
      <div class="card-h"><h2>Attendance Trend</h2></div>
      <div class="card-b">
        @if($chartAttendance['has'])
          <div class="chart-box"><canvas id="chartAttendance"></canvas></div>
        @else
          <div class="chart-empty">{{ $chartAttendance['insight'] ?: 'No attendance has been recorded for you yet.' }}</div>
        @endif
        @if($chartAttendance['has'] && !empty($chartAttendance['insight']))
          <div class="chart-insight">{{ $chartAttendance['insight'] }}</div>
        @endif
      </div>
    </section>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function(){
  // live clock
  var el = document.querySelector('.live-clock');
  if (el) {
    function tick(){
      var d = new Date();
      var h = d.getHours(), m = d.getMinutes(), s = d.getSeconds();
      var ap = h >= 12 ? 'PM' : 'AM';
      h = h % 12 || 12;
      el.textContent = h + ':' + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0') + ' ' + ap;
    }
    tick(); setInterval(tick, 1000);
  }

  // charts (only render if Chart.js loaded and canvas exists)
  if (typeof Chart === 'undefined') return;
  Chart.defaults.font.family = getComputedStyle(document.body).fontFamily || 'sans-serif';
  Chart.defaults.color = '#6b748a';

  var royal = '#2C6E9B', gold = '#C9A227', navy = '#0A1F44', crimson = '#8B1E2D';

  var subjects = @json($chartSubjects);
  if (subjects.has && document.getElementById('chartSubjects')) {
    new Chart(document.getElementById('chartSubjects'), {
      type: 'bar',
      data: {
        labels: subjects.labels,
        datasets: [{ data: subjects.data, backgroundColor: royal, borderRadius: 6, maxBarThickness: 42 }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, suggestedMax: 100, grid: { color: 'rgba(10,31,68,.06)' } },
          x: { grid: { display: false } }
        }
      }
    });
  }

  var grades = @json($chartGrades);
  if (grades.has && document.getElementById('chartGrades')) {
    new Chart(document.getElementById('chartGrades'), {
      type: 'doughnut',
      data: {
        labels: grades.labels,
        datasets: [{
          data: grades.data,
          backgroundColor: ['#2C6E9B','#4E9AC7','#C9A227','#D9BE5B','#8B1E2D','#6E0F22'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false, cutout: '62%',
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, padding: 12 } } }
      }
    });
  }

  var trend = @json($chartTrend);
  if (trend.has && document.getElementById('chartTrend')) {
    new Chart(document.getElementById('chartTrend'), {
      type: 'line',
      data: {
        labels: trend.labels,
        datasets: [{
          data: trend.data, borderColor: royal, backgroundColor: 'rgba(44,110,155,.12)',
          fill: true, tension: .35, pointRadius: 4, pointBackgroundColor: royal, borderWidth: 2
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, suggestedMax: 100, grid: { color: 'rgba(10,31,68,.06)' } },
          x: { grid: { display: false } }
        }
      }
    });
  }

  var att = @json($chartAttendance);
  if (att.has && document.getElementById('chartAttendance')) {
    new Chart(document.getElementById('chartAttendance'), {
      type: 'line',
      data: {
        labels: att.labels,
        datasets: [{
          data: att.data, borderColor: gold, backgroundColor: 'rgba(201,162,39,.14)',
          fill: true, tension: .35, pointRadius: 4, pointBackgroundColor: gold, borderWidth: 2
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, suggestedMax: 100, grid: { color: 'rgba(10,31,68,.06)' } },
          x: { grid: { display: false } }
        }
      }
    });
  }
})();
</script>
@endpush