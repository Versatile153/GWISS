@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('hide_head', '1')

@push('styles')
{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* ============================================================
   ADMIN DASHBOARD — fully responsive, fluid, premium
   ============================================================ */

:root {
  --dash-bg: #f8fafc;
  --dash-card: #ffffff;
  --dash-text: #1e293b;
  --dash-muted: #64748b;
  --dash-border: #e2e8f0;
  --dash-navy: #0A1F44;
  --dash-gold: #C9A227;
  --dash-gold-light: #E8C766;
  --dash-crimson: #8B1E2D;
  --dash-shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
  --dash-shadow-md: 0 4px 12px -2px rgba(0,0,0,0.08);
  --dash-shadow-lg: 0 12px 32px -8px rgba(10,31,68,0.12);
  --dash-radius: 16px;
  --dash-radius-sm: 12px;
  --dash-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Hero */
.hero-admin {
  position: relative;
  overflow: hidden;
  border-radius: var(--dash-radius);
  padding: clamp(24px, 5vw, 48px);
  color: #fff;
  margin-bottom: clamp(16px, 3vw, 24px);
  background:
    linear-gradient(125deg, rgba(3,6,15,.96), rgba(10,31,68,.88) 55%, rgba(16,42,92,.82)),
    radial-gradient(circle at 82% 18%, rgba(201,162,39,.4), transparent 55%),
    radial-gradient(circle at 15% 85%, rgba(139,30,45,.25), transparent 55%),
    var(--dash-navy);
  box-shadow: 0 24px 60px -32px rgba(6,21,48,.65), 0 2px 6px -2px rgba(6,21,48,.2);
}

.hero-admin::before {
  content: '';
  position: absolute;
  right: -100px;
  top: 50%;
  width: min(64%, 480px);
  aspect-ratio: 1;
  transform: translateY(-50%);
  background: url('https://i.imgur.com/hVYde0j.png') center/contain no-repeat;
  opacity: .12;
  filter: drop-shadow(0 12px 32px rgba(0,0,0,.4));
  animation: heroFloat 14s ease-in-out infinite;
  pointer-events: none;
}

.hero-admin::after {
  content: '';
  position: absolute;
  left: 0; right: 0; bottom: 0;
  height: 4px;
  background: linear-gradient(90deg, var(--dash-gold), var(--dash-gold-light));
  box-shadow: 0 -2px 20px rgba(201,162,39,.35);
}

@keyframes heroFloat {
  0%,100% { transform: translateY(-50%) rotate(0deg); }
  50% { transform: translateY(-52%) rotate(2deg); }
}

.hero-admin > * { position: relative; z-index: 1; }

.hero-admin .meta {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  margin-bottom: 16px;
}

.hero-admin .badge-adm {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 0.72rem;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: var(--dash-gold-light);
  background: rgba(201,162,39,.12);
  padding: 7px 14px;
  border-radius: 999px;
  border: 1px solid rgba(201,162,39,.35);
  box-shadow: inset 0 1px 0 rgba(255,255,255,.08);
  backdrop-filter: blur(4px);
}

.hero-admin .live-clock {
  font-size: 0.85rem;
  color: rgba(247,241,227,.85);
  font-variant-numeric: tabular-nums;
  font-weight: 500;
  padding: 7px 12px;
  border-radius: 999px;
  background: rgba(255,255,255,.06);
  border: 1px solid rgba(255,255,255,.08);
}

.hero-admin h1 {
  font-family: var(--head, 'Inter', sans-serif);
  font-size: clamp(1.8rem, 4.5vw, 2.8rem);
  line-height: 1.1;
  margin: 0 0 12px;
  color: #fff;
  font-weight: 700;
  letter-spacing: -0.025em;
  text-shadow: 0 2px 20px rgba(0,0,0,.25);
}

.hero-admin p {
  color: rgba(247,241,227,.88);
  max-width: 60ch;
  font-size: clamp(0.9rem, 1.5vw, 1rem);
  line-height: 1.6;
}

.hero-admin .acts {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
  margin-top: 24px;
}

.hero-admin .acts .btn {
  padding: 11px 22px;
  font-size: 0.9rem;
  border-radius: 12px;
  transition: var(--dash-transition);
}

.hero-admin .acts .btn-ghost {
  background: rgba(255,255,255,.10);
  color: #fff;
  border-color: rgba(255,255,255,.22);
  backdrop-filter: blur(8px);
}

.hero-admin .acts .btn-ghost:hover {
  background: rgba(255,255,255,.2);
  border-color: rgba(255,255,255,.4);
  transform: translateY(-2px);
}

/* KPI Grid — Fluid */
.kpis {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 16px;
  margin-bottom: clamp(16px, 3vw, 24px);
}

.kpi {
  padding: clamp(18px, 3vw, 24px);
  position: relative;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  gap: 16px;
  background: var(--dash-card);
  border: 1px solid var(--dash-border);
  border-radius: var(--dash-radius);
  box-shadow: var(--dash-shadow-sm);
  transition: var(--dash-transition);
}

.kpi:hover {
  transform: translateY(-4px);
  box-shadow: var(--dash-shadow-lg);
  border-color: rgba(201,162,39,0.3);
}

.kpi::after {
  content: '';
  position: absolute;
  right: -30px;
  top: -30px;
  width: 120px;
  height: 120px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(201,162,39,0.08), transparent 70%);
  pointer-events: none;
}

.kpi .top-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}

.kpi .ic {
  width: 46px;
  height: 46px;
  border-radius: 14px;
  display: grid;
  place-items: center;
  font-size: 20px;
  color: #fff;
  box-shadow: 0 8px 20px -8px rgba(10,31,68,.4), inset 0 1px 0 rgba(255,255,255,.15);
}

.kpi .trend {
  font-size: 0.72rem;
  font-weight: 700;
  padding: 5px 10px;
  border-radius: 999px;
  background: rgba(10,31,68,.05);
  color: var(--dash-muted);
  white-space: nowrap;
}

.kpi .trend.up {
  background: rgba(201,162,39,.15);
  color: #8B6B12;
}

.kpi .trend.down {
  background: rgba(139,30,45,.1);
  color: var(--dash-crimson);
}

.kpi b {
  font-family: var(--head, 'Inter', sans-serif);
  font-size: clamp(2rem, 3vw, 2.5rem);
  line-height: 1;
  color: var(--dash-text);
  font-weight: 700;
  letter-spacing: -0.03em;
  display: block;
}

.kpi span {
  font-size: 0.85rem;
  color: var(--dash-muted);
  font-weight: 500;
  margin-top: 4px;
  display: block;
}

.kpi .bottom { margin-top: auto; }

/* Colors */
.c-navy { background: linear-gradient(135deg, #0A1F44, #102a5c); }
.c-gold { background: linear-gradient(135deg, #E8C766, #C9A227); color: #0A1F44; }
.c-crimson { background: linear-gradient(135deg, #8B1E2D, #6E0F22); }
.c-steel { background: linear-gradient(135deg, #2f5f94, #4a82bd); }

/* Charts — Fluid Grid */
.charts-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 16px;
  margin-bottom: clamp(16px, 3vw, 24px);
}

.chart-box {
  background: var(--dash-card);
  padding: clamp(16px, 3vw, 24px);
  border-radius: var(--dash-radius);
  border: 1px solid var(--dash-border);
  box-shadow: var(--dash-shadow-sm);
  transition: var(--dash-transition);
}

.chart-box:hover {
  box-shadow: var(--dash-shadow-md);
}

.chart-box h3 {
  font-family: var(--head, 'Inter', sans-serif);
  font-size: 1rem;
  color: var(--dash-text);
  margin-bottom: 20px;
  font-weight: 600;
}

.chart-container {
  position: relative;
  height: clamp(200px, 30vh, 280px);
  width: 100%;
}

/* Panels — Fluid */
.panel-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
  align-items: start;
}

@media (min-width: 1100px) {
  .panel-grid { grid-template-columns: 1.6fr 1fr; }
}

/* Activity */
.card {
  background: var(--dash-card);
  border: 1px solid var(--dash-border);
  border-radius: var(--dash-radius);
  box-shadow: var(--dash-shadow-sm);
  overflow: hidden;
}

.card-h {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: clamp(16px, 2vw, 20px) clamp(16px, 3vw, 24px);
  border-bottom: 1px solid var(--dash-border);
  background: rgba(248, 250, 252, 0.5);
}

.card-h h2 {
  font-family: var(--head, 'Inter', sans-serif);
  font-size: 1.1rem;
  font-weight: 600;
  color: var(--dash-text);
  margin: 0;
}

.activity { display: flex; flex-direction: column; }

.act-row {
  display: flex;
  gap: 16px;
  padding: 16px clamp(16px, 3vw, 24px);
  border-bottom: 1px solid var(--dash-border);
  align-items: flex-start;
  transition: background 0.2s ease;
  flex-wrap: wrap;
}

.act-row:hover { background: #f8fafc; }
.act-row:last-child { border-bottom: 0; }

.act-ic {
  width: 40px;
  height: 40px;
  border-radius: 12px;
  display: grid;
  place-items: center;
  flex: none;
  font-size: 16px;
  color: #fff;
  box-shadow: 0 6px 14px -6px rgba(10,31,68,.3);
}

.act-content {
  flex: 1 1 200px;
  min-width: 0;
}

.act-row b {
  display: block;
  font-size: 0.9rem;
  color: var(--dash-text);
  font-weight: 600;
  margin-bottom: 4px;
}

.act-row span {
  font-size: 0.8rem;
  color: var(--dash-muted);
  display: block;
  line-height: 1.4;
}

.act-row time {
  font-size: 0.72rem;
  color: var(--dash-muted);
  white-space: nowrap;
  margin-left: auto;
  padding: 4px 10px;
  border-radius: 999px;
  background: #f1f5f9;
  font-weight: 500;
  margin-top: 4px;
}

/* Quick Actions */
.quick {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 12px;
  padding: clamp(16px, 3vw, 24px);
}

.qa {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 10px;
  padding: 16px;
  text-decoration: none;
  border-radius: 14px;
  background: #f8fafc;
  border: 1px solid var(--dash-border);
  transition: var(--dash-transition);
}

.qa:hover {
  transform: translateY(-3px);
  border-color: rgba(201,162,39,0.5);
  box-shadow: var(--dash-shadow-md);
  background: #ffffff;
}

.qa .ic {
  width: 40px;
  height: 40px;
  border-radius: 10px;
  background: rgba(201,162,39,0.1);
  color: #8B6B12;
  display: grid;
  place-items: center;
  font-size: 18px;
  transition: var(--dash-transition);
}

.qa:hover .ic {
  transform: scale(1.08) rotate(-4deg);
  background: rgba(201,162,39,0.2);
}

.qa b { font-size: 0.85rem; color: var(--dash-text); font-weight: 600; }
.qa span { font-size: 0.75rem; color: var(--dash-muted); }

/* System health */
.card-b { padding: clamp(16px, 3vw, 24px); }

.health-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid var(--dash-border);
  flex-wrap: wrap;
  gap: 8px;
}

.health-row:last-child { border-bottom: 0; padding-bottom: 0; }
.health-row b { font-size: 0.9rem; font-weight: 600; color: var(--dash-text); }
.health-row span { font-size: 0.75rem; color: var(--dash-muted); }

.bar {
  height: 6px;
  border-radius: 6px;
  background: #f1f5f9;
  overflow: hidden;
  margin-top: 8px;
  margin-bottom: 8px;
}

.bar i {
  display: block;
  height: 100%;
  border-radius: 6px;
  background: linear-gradient(90deg, #C9A227, #E8C766);
  transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.bar.ok i { background: linear-gradient(90deg, #10b981, #34d399); }

@media (max-width: 480px) {
  .hero-admin .acts .btn { width: 100%; justify-content: center; }
  .act-row { flex-direction: column; gap: 8px; }
  .act-row time { margin-left: 0; align-self: flex-start; }
}
</style>
@endpush

@section('content')
  @php
    $now = now('Africa/Lagos');
    $h = $now->hour;
    $first = explode(' ', trim(auth()->user()->name))[0];
    $greeting = $h < 12 ? 'Good morning' : ($h < 17 ? 'Good afternoon' : 'Good evening');
  @endphp

  <section class="hero-admin">
    <div class="meta">
      <span class="badge-adm">🛡 Administrator</span>
      <span class="live-clock">—</span>
    </div>
    <h1>{{ $greeting }}, {{ $first }}</h1>
    <p>You have full oversight of GWISS operations — users, academics, finance, and communications. Here's the state of the school today.</p>
    <div class="acts">
      <a href="{{ url('/portal/admin/users') }}" class="btn btn-gold">Manage Users</a>
      <a href="{{ url('/portal/admin/announcements') }}" class="btn btn-ghost">Post Announcement</a>
    </div>
  </section>

  {{-- KPIs --}}
  <div class="kpis">
    
    {{-- Total Users --}}
    <div class="kpi">
      <div class="top-row">
        <div class="ic c-navy"><svg class="i" width="20" height="20"><use href="#i-users"/></svg></div>
        <span class="trend up">Active</span>
      </div>
      <div class="bottom"><b>{{ number_format($stats['total_users'] ?? 0) }}</b><span>Total Users</span></div>
    </div>
    
    {{-- Students --}}
    <div class="kpi">
      <div class="top-row">
        <div class="ic c-steel"><svg class="i" width="20" height="20"><use href="#i-user"/></svg></div>
        <span class="trend up">Enrolled</span>
      </div>
      <div class="bottom"><b>{{ number_format($stats['total_students'] ?? 0) }}</b><span>Students</span></div>
    </div>
    
    {{-- Staff --}}
    <div class="kpi">
      <div class="top-row">
        <div class="ic c-gold"><svg class="i" width="20" height="20"><use href="#i-badge"/></svg></div>
        <span class="trend">Active</span>
      </div>
      <div class="bottom"><b>{{ number_format($stats['total_staff'] ?? 0) }}</b><span>Staff</span></div>
    </div>
    
    {{-- Attendance Rate --}}
    <div class="kpi">
      <div class="top-row">
        <div class="ic c-navy"><svg class="i" width="20" height="20"><use href="#i-check"/></svg></div>
        <span class="trend {{ $stats['attendance_rate'] === 'N/A' ? '' : 'up' }}">Overall</span>
      </div>
      <div class="bottom"><b>{{ $stats['attendance_rate'] }}</b><span>Attendance Rate</span></div>
    </div>

    {{-- Pass Rate --}}
    <div class="kpi">
      <div class="top-row">
        <div class="ic c-gold"><svg class="i" width="20" height="20"><use href="#i-award"/></svg></div>
        <span class="trend {{ $stats['pass_rate'] === 'N/A' ? '' : 'up' }}">Overall</span>
      </div>
      <div class="bottom"><b>{{ $stats['pass_rate'] }}</b><span>Pass Rate</span></div>
    </div>
    
    {{-- Pending Results --}}
    <div class="kpi">
      <div class="top-row">
        <div class="ic c-crimson"><svg class="i" width="20" height="20"><use href="#i-file"/></svg></div>
        <span class="trend down">{{ $stats['pending_results'] > 0 ? 'Action Needed' : 'Clear' }}</span>
      </div>
      <div class="bottom"><b>{{ number_format($stats['pending_results'] ?? 0) }}</b><span>Unpublished Results</span></div>
    </div>
    
  </div>

  {{-- Analytics Charts Row 1 --}}
  <div class="charts-grid">
    <div class="chart-box">
      <h3>Student Enrollment (Last 6 Months)</h3>
      <div class="chart-container">
        <canvas id="enrollmentChart"></canvas>
      </div>
    </div>

    <div class="chart-box">
      <h3>Result Performance (Overall)</h3>
      <div class="chart-container">
        <canvas id="gradeChart"></canvas>
      </div>
    </div>
  </div>

  {{-- Analytics Charts Row 2 --}}
  <div class="charts-grid">
    <div class="chart-box">
      <h3>Attendance Overview (Last 7 Days)</h3>
      <div class="chart-container">
        <canvas id="attendanceChart"></canvas>
      </div>
    </div>

    <div class="chart-box">
      <h3>CBT Exam Attempts (Last 7 Days)</h3>
      <div class="chart-container">
        <canvas id="examChart"></canvas>
      </div>
    </div>
  </div>

  <div class="panel-grid">
    {{-- Recent activity --}}
    <section class="card">
      <div class="card-h">
        <h2>Recent Activity</h2>
        <a href="{{ url('/portal/admin/notifications') }}" class="btn btn-ghost" style="padding: 6px 12px; font-size: 0.8rem;">View all</a>
      </div>
      <div class="activity">
        @forelse($recentActivities as $activity)
          <div class="act-row">
            <span class="act-ic {{ $activity['color'] }}"><svg class="i" width="16" height="16"><use href="#{{ $activity['icon'] }}"/></svg></span>
            <div class="act-content">
              <b>{{ $activity['title'] }}</b>
              <span>{{ $activity['desc'] }}</span>
            </div>
            <time>{{ $activity['time']->diffForHumans() }}</time>
          </div>
        @empty
          <div class="act-row" style="justify-content:center; padding: 40px 20px;">
            <span style="color: var(--dash-muted); font-size: .9rem;">No recent activity found.</span>
          </div>
        @endforelse
      </div>
    </section>

    {{-- Quick actions + system health --}}
    <div style="display:flex;flex-direction:column;gap:16px">
      <section class="card">
        <div class="card-h"><h2>Quick Actions</h2></div>
        <div class="quick">
          <a href="{{ url('/portal/admin/users') }}" class="qa"><span class="ic"><svg class="i" width="18" height="18"><use href="#i-users"/></svg></span><b>Users</b><span>Manage access</span></a>
          <a href="{{ url('/portal/admin/fees') }}" class="qa"><span class="ic"><svg class="i" width="18" height="18"><use href="#i-coin"/></svg></span><b>Fees</b><span>Track payments</span></a>
          <a href="{{ url('/portal/admin/results') }}" class="qa"><span class="ic"><svg class="i" width="18" height="18"><use href="#i-award"/></svg></span><b>Results</b><span>Approve</span></a>
          <a href="{{ url('/portal/admin/classes') }}" class="qa"><span class="ic"><svg class="i" width="18" height="18"><use href="#i-grid"/></svg></span><b>Classes</b><span>Manage</span></a>
          <a href="{{ url('/portal/admin/announcements') }}" class="qa"><span class="ic"><svg class="i" width="18" height="18"><use href="#i-message"/></svg></span><b>Announce</b><span>Broadcast</span></a>
          <a href="{{ url('/portal/admin/settings') }}" class="qa"><span class="ic"><svg class="i" width="18" height="18"><use href="#i-settings"/></svg></span><b>Settings</b><span>Configure</span></a>
        </div>
      </section>

      <section class="card">
        <div class="card-h"><h2>System Health</h2></div>
        <div class="card-b">
          <div class="health-row">
            <div><b>Storage</b><br><span>42 GB used of 100 GB</span></div>
            <div style="text-align:right"><b>42%</b></div>
          </div>
          <div class="bar ok"><i style="width:42%"></i></div>
          
          <div class="health-row" style="margin-top:10px">
            <div><b>Database</b><br><span>All queries responding</span></div>
            <div style="text-align:right;color:#10b981"><b>Healthy</b></div>
          </div>
          <div class="bar ok"><i style="width:100%"></i></div>
          
          <div class="health-row" style="margin-top:10px">
            <div><b>Backups</b><br><span>Last run: 4 hrs ago</span></div>
            <div style="text-align:right"><b>Good</b></div>
          </div>
          <div class="bar ok"><i style="width:100%"></i></div>
        </div>
      </section>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function(){
  // 1. Live Clock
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

  // 2. Chart Defaults
  const brandNavy = '#0A1F44';
  const brandGold = '#C9A227';
  const brandGreen = '#10b981';
  const brandRed = '#ef4444';
  
  Chart.defaults.font.family = "'Inter', -apple-system, sans-serif";
  Chart.defaults.color = '#64748b';

  // --- Chart 1: Enrollment (Line) ---
  var ctxEnroll = document.getElementById('enrollmentChart');
  if (ctxEnroll) {
    new Chart(ctxEnroll, {
      type: 'line',
      data: {
        labels: {!! json_encode($chartMonths) !!},
        datasets: [{
          label: 'New Students',
          data: {!! json_encode($chartCounts) !!},
          borderColor: brandNavy,
          backgroundColor: 'rgba(10, 31, 68, 0.05)',
          borderWidth: 3,
          pointBackgroundColor: brandGold,
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 4,
          pointHoverRadius: 6,
          fill: true,
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#e2e8f0' }, ticks: { stepSize: 1 } },
          x: { grid: { display: false } }
        }
      }
    });
  }

  // --- Chart 2: Performance (Doughnut) ---
  var ctxGrade = document.getElementById('gradeChart');
  if (ctxGrade) {
    new Chart(ctxGrade, {
      type: 'doughnut',
      data: {
        labels: {!! json_encode(array_keys($grades)) !!},
        datasets: [{
          data: {!! json_encode(array_values($grades)) !!},
          backgroundColor: [brandGreen, '#3b82f6', brandGold, brandRed],
          borderWidth: 0,
          hoverOffset: 4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
          legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 8, padding: 20 } }
        }
      }
    });
  }

  // --- Chart 3: Attendance (Stacked Bar) ---
  var ctxAtt = document.getElementById('attendanceChart');
  if (ctxAtt) {
    new Chart(ctxAtt, {
      type: 'bar',
      data: {
        labels: {!! json_encode($attDays) !!},
        datasets: [
          {
            label: 'Present/Late',
            data: {!! json_encode($attPresent) !!},
            backgroundColor: brandGreen,
            borderRadius: 4
          },
          {
            label: 'Absent',
            data: {!! json_encode($attAbsent) !!},
            backgroundColor: brandRed,
            borderRadius: 4
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } }
        },
        scales: {
          x: { stacked: true, grid: { display: false } },
          y: { stacked: true, beginAtZero: true, grid: { borderDash: [4, 4], color: '#e2e8f0' } }
        }
      }
    });
  }

  // --- Chart 4: CBT Attempts (Bar) ---
  var ctxExam = document.getElementById('examChart');
  if (ctxExam) {
    new Chart(ctxExam, {
      type: 'bar',
      data: {
        labels: {!! json_encode($examDays) !!},
        datasets: [{
          label: 'Attempts',
          data: {!! json_encode($examCounts) !!},
          backgroundColor: brandNavy,
          hoverBackgroundColor: brandGold,
          borderRadius: 6,
          barThickness: 'flex',
          maxBarThickness: 40
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#e2e8f0' }, ticks: { stepSize: 1 } },
          x: { grid: { display: false } }
        }
      }
    });
  }
})();
</script>
@endpush