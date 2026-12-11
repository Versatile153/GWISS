@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('hide_head', '1')

@push('styles')
<style>
/* Admin dashboard: uses the layout's tokens, so light and dark themes both work */
.dash{--c-navy:linear-gradient(135deg,#062E4E,#0D4570);--c-steel:linear-gradient(135deg,#2F6FA8,#4F8FC7);--c-crimson:linear-gradient(135deg,#9A0E18,#C8323C);--c-ember:linear-gradient(135deg,#E8640F,#F47B20);--c-green:linear-gradient(135deg,#1F7A5C,#2FA37C);--c-slate:linear-gradient(135deg,#475569,#64748B)}
.c-navy{background:var(--c-navy)}.c-steel{background:var(--c-steel)}.c-crimson{background:var(--c-crimson)}
.c-ember,.c-gold{background:var(--c-ember)}.c-green{background:var(--c-green)}.c-slate{background:var(--c-slate)}

/* Hero */
.hero-admin{position:relative;overflow:hidden;border-radius:var(--r);padding:clamp(24px,5vw,44px);color:#fff;margin-bottom:20px;
  background:radial-gradient(circle at 85% 10%,rgba(154,14,24,.45),transparent 55%),linear-gradient(125deg,#041F36,#062E4E 60%,#0D4570)}
.hero-admin::before{content:'';position:absolute;right:-60px;top:50%;width:min(52%,420px);aspect-ratio:1;transform:translateY(-50%);
  background:url('https://i.imgur.com/hVYde0j.png') center/contain no-repeat;opacity:.14;pointer-events:none}
.hero-admin::after{content:'';position:absolute;left:0;right:0;bottom:0;height:4px;background:linear-gradient(90deg,#B4B9C2,#9A0E18 55%,#F47B20)}
.hero-admin>*{position:relative;z-index:1}
.hero-meta{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
.hero-meta span{display:inline-flex;align-items:center;gap:8px;padding:6px 14px;border-radius:999px;border:1px solid rgba(255,255,255,.2);background:rgba(255,255,255,.07);font-size:.86rem;color:#D8DFEA;font-variant-numeric:tabular-nums}
.hero-meta svg{color:#F47B20}
.hero-admin h1{font:700 clamp(1.9rem,4.4vw,2.9rem)/1.1 var(--head);letter-spacing:-.02em;margin-bottom:12px;color:#fff}
.hero-admin p{max-width:58ch;color:#C9D3E3;font-size:1rem}
.acts{display:flex;gap:10px;flex-wrap:wrap;margin-top:24px}
.btn-light{background:#fff;color:#062E4E}.btn-light:hover{background:#E8EEF5}
.hero-admin .btn-ghost{background:rgba(255,255,255,.08);color:#fff;border-color:rgba(255,255,255,.28)}
.hero-admin .btn-ghost:hover{background:rgba(255,255,255,.16)}
@media(max-width:480px){.acts .btn{width:100%}}

/* KPIs */
.kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:20px}
.kpi{display:flex;flex-direction:column;gap:18px;padding:20px;background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow-sm);text-decoration:none;color:inherit;transition:transform .2s,border-color .2s,box-shadow .2s}
.kpi:hover{transform:translateY(-3px);border-color:var(--accent);box-shadow:var(--shadow-md)}
.kpi-top{display:flex;justify-content:space-between;align-items:center;gap:10px}
.kpi .ic{width:44px;height:44px;border-radius:13px;display:grid;place-items:center;color:#fff;font-size:20px}
.kpi b{display:block;font:700 clamp(2rem,3vw,2.5rem)/1 var(--head);letter-spacing:-.02em;color:var(--ink)}
.kpi small{display:block;margin-top:6px;font-size:.9rem;color:var(--muted)}

/* Charts */
.charts{display:grid;grid-template-columns:repeat(12,1fr);gap:14px;margin-bottom:20px}
.chart-box{grid-column:span 6;background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow-sm);padding:22px;min-width:0}
.chart-box.wide{grid-column:span 7}.chart-box.narrow{grid-column:span 5}
.chart-box h3{font:700 1.1rem var(--head);margin-bottom:4px}
.chart-box p{font-size:.86rem;color:var(--muted);margin-bottom:16px}
.chart-container{position:relative;height:clamp(210px,30vh,290px);width:100%}
@media(max-width:960px){.chart-box,.chart-box.wide,.chart-box.narrow{grid-column:span 12}}

/* Panels */
.panels{display:grid;grid-template-columns:1.5fr 1fr;gap:14px;align-items:start}
@media(max-width:1100px){.panels{grid-template-columns:1fr}}
.stack{display:flex;flex-direction:column;gap:14px;min-width:0}
.act-row{display:grid;grid-template-columns:40px 1fr auto;gap:14px;align-items:center;padding:14px 22px;border-bottom:1px solid var(--line);transition:background .15s}
.act-row:hover{background:var(--bg-tint)}
.act-row:last-child{border:0}
.act-ic{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;color:#fff;font-size:16px}
.act-row b{display:block;font-size:.94rem}
.act-row .d{display:block;font-size:.86rem;color:var(--muted);line-height:1.4}
.act-row time{font-size:.8rem;color:var(--muted);white-space:nowrap;padding:3px 10px;border-radius:999px;background:var(--bg-tint)}
@media(max-width:480px){.act-row{grid-template-columns:40px 1fr;padding:14px 16px}.act-row time{grid-column:2;justify-self:start}}

.quick{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px;padding:18px}
.qa{display:flex;flex-direction:column;gap:8px;padding:16px;border-radius:14px;background:var(--bg-tint);border:1px solid transparent;text-decoration:none;transition:transform .2s,border-color .2s,background .2s}
.qa:hover{transform:translateY(-2px);border-color:var(--accent);background:var(--card)}
.qa .ic{width:38px;height:38px;border-radius:11px;display:grid;place-items:center;background:var(--accent-soft);color:var(--accent-deep);font-size:18px}
.qa b{font-size:.94rem}.qa span.s{font-size:.82rem;color:var(--muted)}

.health-row{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 0;border-bottom:1px solid var(--line)}
.health-row:last-child{border:0;padding-bottom:0}
.health-row b{display:block;font-size:.94rem}.health-row span{font-size:.84rem;color:var(--muted)}
.meter{height:6px;border-radius:6px;background:var(--bg-tint);overflow:hidden;margin:6px 0 2px}
.meter i{display:block;height:100%;border-radius:6px;background:var(--ok)}
</style>
@endpush

@section('content')
  @php
    $now = now('Africa/Lagos');
    $h = $now->hour;
    $first = explode(' ', trim(auth()->user()->name))[0];
    $greeting = $h < 12 ? 'Good morning' : ($h < 17 ? 'Good afternoon' : 'Good evening');
    $attRate  = $stats['attendance_rate'] ?? 'N/A';
    $passRate = $stats['pass_rate'] ?? 'N/A';
    $pending  = (int) ($stats['pending_results'] ?? 0);

    $kpis = [
      ['Total users', number_format($stats['total_users'] ?? 0),    'i-users', 'c-navy',    '/portal/admin/users',    'Accounts', ''],
      ['Students',    number_format($stats['total_students'] ?? 0), 'i-user',  'c-steel',   '/portal/admin/students', 'Enrolled', ''],
      ['Staff',       number_format($stats['total_staff'] ?? 0),    'i-badge', 'c-slate',   '/portal/admin/staff',    'Active',   ''],
      ['Attendance rate', $attRate,                                 'i-check', 'c-green',   '/portal/admin/attendance', 'Overall', $attRate === 'N/A' ? '' : 'ok'],
      ['Pass rate',   $passRate,                                    'i-award', 'c-ember',   '/portal/admin/results',  'Overall',  $passRate === 'N/A' ? '' : 'ok'],
      ['Unpublished results', number_format($pending),              'i-file',  'c-crimson', '/portal/admin/results',  $pending > 0 ? 'Action needed' : 'All clear', $pending > 0 ? 'warn' : 'ok'],
    ];
  @endphp

  <div class="dash">

  <section class="hero-admin">
    <div class="hero-meta">
      <span><svg class="i"><use href="#i-shield"/></svg>Administrator</span>
      <span><svg class="i"><use href="#i-cal"/></svg>{{ $now->format('l, j F Y') }}</span>
      <span class="live-clock">...</span>
    </div>
    <h1>{{ $greeting }}, {{ $first }}</h1>
    <p>You have full oversight of GWISS operations: users, academics, finance and communications. Here is the state of the school today.</p>
    <div class="acts">
      <a href="{{ url('/portal/admin/users') }}" class="btn btn-light">Manage users</a>
      <a href="{{ url('/portal/admin/announcements') }}" class="btn btn-ghost">Post an announcement</a>
    </div>
  </section>

  {{-- KPIs --}}
  <div class="kpis">
    @foreach($kpis as [$label, $value, $icon, $color, $href, $note, $tone])
      <a href="{{ url($href) }}" class="kpi">
        <div class="kpi-top">
          <span class="ic {{ $color }}"><svg class="i"><use href="#{{ $icon }}"/></svg></span>
          <span class="pill {{ $tone }}">{{ $note }}</span>
        </div>
        <div><b>{{ $value }}</b><small>{{ $label }}</small></div>
      </a>
    @endforeach
  </div>

  {{-- Charts --}}
  <div class="charts">
    <div class="chart-box wide">
      <h3>Student enrollment</h3><p>New students over the last 6 months</p>
      <div class="chart-container"><canvas id="enrollmentChart"></canvas></div>
    </div>
    <div class="chart-box narrow">
      <h3>Result performance</h3><p>Grade distribution, overall</p>
      <div class="chart-container"><canvas id="gradeChart"></canvas></div>
    </div>
    <div class="chart-box narrow">
      <h3>Attendance</h3><p>Present and absent, last 7 days</p>
      <div class="chart-container"><canvas id="attendanceChart"></canvas></div>
    </div>
    <div class="chart-box wide">
      <h3>CBT exam attempts</h3><p>Attempts per day, last 7 days</p>
      <div class="chart-container"><canvas id="examChart"></canvas></div>
    </div>
  </div>

  <div class="panels">
    {{-- Recent activity --}}
    <section class="card">
      <div class="card-h">
        <h2>Recent activity</h2>
        <a href="{{ url('/portal/admin/notifications') }}" class="btn btn-ghost" style="min-height:36px;padding:6px 14px;font-size:.85rem">View all</a>
      </div>
      <div>
        @forelse($recentActivities as $activity)
          <div class="act-row">
            <span class="act-ic {{ $activity['color'] }}"><svg class="i"><use href="#{{ $activity['icon'] }}"/></svg></span>
            <div><b>{{ $activity['title'] }}</b><span class="d">{{ $activity['desc'] }}</span></div>
            <time>{{ $activity['time']->diffForHumans() }}</time>
          </div>
        @empty
          <div class="empty">No recent activity yet.</div>
        @endforelse
      </div>
    </section>

    <div class="stack">
      <section class="card">
        <div class="card-h"><h2>Quick actions</h2></div>
        <div class="quick">
          @foreach([
            ['Users','Manage access','i-users','/portal/admin/users'],
            ['Fees','Track payments','i-coin','/portal/admin/fees'],
            ['Results','Review and publish','i-award','/portal/admin/results'],
            ['Classes','Organise','i-grid','/portal/admin/classes'],
            ['Announce','Broadcast','i-message','/portal/admin/announcements'],
            ['Settings','Configure','i-settings','/portal/admin/settings'],
          ] as [$t,$s,$i,$u])
            <a href="{{ url($u) }}" class="qa"><span class="ic"><svg class="i"><use href="#{{ $i }}"/></svg></span><b>{{ $t }}</b><span class="s">{{ $s }}</span></a>
          @endforeach
        </div>
      </section>

      {{-- System health: shows real figures only if the controller passes $health --}}
      <section class="card">
        <div class="card-h">
          <h2>System health</h2>
          <a href="{{ url('/portal/admin/settings/system') }}" class="btn btn-ghost" style="min-height:36px;padding:6px 14px;font-size:.85rem">Open</a>
        </div>
        <div class="card-b">
          @if(!empty($health))
            @foreach($health as $row)
              <div class="health-row">
                <div><b>{{ $row['label'] }}</b><span>{{ $row['detail'] ?? '' }}</span></div>
                <b>{{ $row['value'] ?? '' }}</b>
              </div>
              @isset($row['percent'])<div class="meter"><i style="width:{{ (int) $row['percent'] }}%"></i></div>@endisset
            @endforeach
          @else
            <p style="color:var(--muted);font-size:.92rem">Storage, database and backup status are on the System Health page.</p>
          @endif
        </div>
      </section>
    </div>
  </div>

  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function(){
  /* Live clock */
  var el = document.querySelector('.live-clock');
  if (el) {
    (function tick(){
      var d = new Date(), h = d.getHours(), ap = h >= 12 ? 'PM' : 'AM';
      el.textContent = (h % 12 || 12) + ':' + String(d.getMinutes()).padStart(2,'0') + ':' + String(d.getSeconds()).padStart(2,'0') + ' ' + ap;
      setTimeout(tick, 1000);
    })();
  }
  if (typeof Chart === 'undefined') return;

  var data = {
    months: @json($chartMonths ?? []), counts: @json($chartCounts ?? []),
    grades: @json(array_keys($grades ?? [])), gradeVals: @json(array_values($grades ?? [])),
    attDays: @json($attDays ?? []), attPresent: @json($attPresent ?? []), attAbsent: @json($attAbsent ?? []),
    examDays: @json($examDays ?? []), examCounts: @json($examCounts ?? [])
  };
  var charts = [];

  function build(){
    charts.forEach(function(c){ c.destroy(); }); charts = [];
    var root = document.documentElement, cs = getComputedStyle(root);
    var dark = root.getAttribute('data-theme') === 'dark';
    var muted = cs.getPropertyValue('--muted').trim(), line = cs.getPropertyValue('--line').trim(), card = cs.getPropertyValue('--card').trim();
    var navy = dark ? '#7DB4E6' : '#062E4E', crimson = dark ? '#E0525C' : '#9A0E18', green = '#1F9D74', ember = '#F47B20', blue = '#4F8FC7';

    Chart.defaults.font.family = "'DM Sans', system-ui, sans-serif";
    Chart.defaults.color = muted;
    Chart.defaults.animation = matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 600 };
    var grid = { color: line, drawBorder: false };
    var opts = { responsive: true, maintainAspectRatio: false };
    function add(id, cfg){ var c = document.getElementById(id); if (c) charts.push(new Chart(c, cfg)); }

    add('enrollmentChart', { type: 'line', data: { labels: data.months, datasets: [{
      label: 'New students', data: data.counts, borderColor: navy, backgroundColor: dark ? 'rgba(125,180,230,.12)' : 'rgba(6,46,78,.08)',
      borderWidth: 3, pointBackgroundColor: crimson, pointBorderColor: card, pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 6, fill: true, tension: .4 }] },
      options: Object.assign({}, opts, { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: grid, ticks: { stepSize: 1 } }, x: { grid: { display: false } } } }) });

    add('gradeChart', { type: 'doughnut', data: { labels: data.grades, datasets: [{ data: data.gradeVals, backgroundColor: [green, blue, ember, crimson], borderColor: card, borderWidth: 3, hoverOffset: 4 }] },
      options: Object.assign({}, opts, { cutout: '68%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16 } } } }) });

    add('attendanceChart', { type: 'bar', data: { labels: data.attDays, datasets: [
      { label: 'Present / late', data: data.attPresent, backgroundColor: green, borderRadius: 4 },
      { label: 'Absent', data: data.attAbsent, backgroundColor: crimson, borderRadius: 4 }] },
      options: Object.assign({}, opts, { plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } }, scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, grid: grid } } }) });

    add('examChart', { type: 'bar', data: { labels: data.examDays, datasets: [{ label: 'Attempts', data: data.examCounts, backgroundColor: navy, hoverBackgroundColor: crimson, borderRadius: 6, maxBarThickness: 40 }] },
      options: Object.assign({}, opts, { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: grid, ticks: { stepSize: 1 } }, x: { grid: { display: false } } } }) });
  }

  build();
  /* Redraw with the right colours when the theme is toggled */
  new MutationObserver(build).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
})();
</script>
@endpush