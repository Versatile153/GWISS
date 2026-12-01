@extends('layouts.dashboard')

@section('title', 'Staff Dashboard')
@section('hide_head', '1')

@push('styles')
<style>
/* ============================================================
   STAFF DASHBOARD — live data + analytics
   ============================================================ */
.dashboard-wrap { position: relative; z-index: 1; }

/* ---------- Hero ---------- */
.hero {
  position: relative; overflow: hidden; border-radius: 20px;
  padding: clamp(18px, 3.5vw, 36px); color: #fff; margin-bottom: 16px;
  background:
    linear-gradient(125deg, rgba(2,8,20,.95), rgba(10,31,68,.88) 55%, rgba(19,48,100,.80)),
    radial-gradient(circle at 82% 18%, rgba(212,175,55,.42), transparent 55%),
    radial-gradient(circle at 15% 85%, rgba(155,32,51,.24), transparent 55%),
    var(--brand-navy);
  box-shadow: 0 20px 48px -24px rgba(10,31,68,.6), 0 0 0 1px rgba(212,175,55,.10) inset;
}
.hero::before {
  content: ''; position: absolute; right: -40px; top: 50%; width: min(52%, 380px);
  aspect-ratio: 1; transform: translateY(-50%);
  background: url('{{ asset('images/logo.png') }}') center/contain no-repeat;
  opacity: .10; filter: grayscale(1) brightness(1.7) contrast(.85); pointer-events: none; z-index: 0;
}
.hero::after {
  content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 4px;
  background: var(--grad-gold); border-radius: 0 0 20px 20px;
}
.hero > * { position: relative; z-index: 1; }
.hero-seal {
  position: absolute; top: 16px; right: 16px; width: 44px; height: 44px; border-radius: 50%;
  background: radial-gradient(circle at 30% 30%, #fff 0%, var(--brand-cream) 55%, var(--brand-parchment) 100%);
  border: 2px solid var(--brand-gold);
  box-shadow: 0 0 0 4px rgba(212,175,55,.14), 0 6px 18px -8px rgba(0,0,0,.55);
  padding: 5px; object-fit: contain; z-index: 2; pointer-events: none;
}
.hero .meta { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 10px; }
.hero .date-badge {
  display: inline-flex; align-items: center; gap: 6px; font-size: .68rem; letter-spacing: .14em;
  text-transform: uppercase; font-weight: 600; color: var(--brand-gold-light);
  background: rgba(212,175,55,.12); padding: 5px 10px; border-radius: 999px;
  border: 1px solid rgba(212,175,55,.32); backdrop-filter: blur(8px);
}
.hero .date-badge svg { font-size: 12px; }
.hero .live-clock { font-size: .8rem; color: var(--brand-cream); opacity: .85; font-variant-numeric: tabular-nums; font-weight: 500; }
.hero h1 {
  font-family: var(--head); font-size: clamp(1.6rem, 4vw, 2.6rem); line-height: 1.1;
  margin: 0 0 6px; color: #fff; overflow-wrap: anywhere; font-weight: 700; letter-spacing: -.02em;
}
.hero p { color: rgba(247,241,227,.85); max-width: 55ch; font-size: .9rem; line-height: 1.5; }
.hero .acts { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 16px; align-items: center; }
.hero .acts .spacer { flex: 1; }

/* ---------- Theme Switch ---------- */
.theme-switch {
  display: inline-flex; align-items: center; gap: 2px; padding: 3px; border-radius: 999px;
  background: rgba(255,255,255,.06); border: 1px solid rgba(212,175,55,.28); backdrop-filter: blur(10px);
}
.theme-switch button {
  display: grid; place-items: center; width: 30px; height: 30px; border-radius: 999px;
  color: var(--brand-cream); opacity: .65;
  transition: background .2s, color .2s, transform .2s var(--spring), opacity .2s;
}
.theme-switch button:hover { color: #fff; background: rgba(212,175,55,.18); opacity: 1; }
.theme-switch button svg { font-size: 15px; }
.theme-switch button.on { background: var(--brand-gold); color: var(--brand-navy); opacity: 1; box-shadow: 0 2px 8px -2px rgba(0,0,0,.4); }
.theme-switch button.on:hover { background: var(--brand-gold-light); color: var(--brand-navy); }
.theme-switch button:active { transform: scale(.92); }

/* ---------- Stats ---------- */
.bento { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 16px; }
.bento .stat-mini {
  grid-column: span 1; padding: 16px; position: relative; overflow: hidden;
  display: flex; flex-direction: column; gap: 10px; border-radius: 16px;
  transition: transform .3s var(--ease), box-shadow .3s var(--ease), border-color .3s;
}
.bento .stat-mini::before {
  content: ''; position: absolute; right: -18px; bottom: -18px; width: 96px; height: 96px;
  background: url('{{ asset('images/logo.png') }}') center/contain no-repeat;
  opacity: .045; filter: grayscale(1) brightness(1.4); pointer-events: none; z-index: 0;
}
.bento .stat-mini > * { position: relative; z-index: 1; }
.bento .stat-mini:hover { transform: translateY(-3px); box-shadow: var(--shadow-md), 0 0 0 1px rgba(212,175,55,.20); border-color: var(--line-strong); }
.stat-mini .top-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; min-height: 38px; }
.stat-mini .ic { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; font-size: 18px; color: #fff; flex-shrink: 0; box-shadow: 0 4px 12px -4px rgba(0,0,0,.25); }
.stat-mini .trend { font-size: .65rem; font-weight: 600; display: inline-flex; align-items: center; gap: 3px; padding: 3px 8px; border-radius: 999px; background: rgba(10,31,68,.06); color: var(--muted); white-space: nowrap; }
.stat-mini .trend.up { background: rgba(31,107,84,.14); color: #1F6B54; }
.stat-mini .trend.down { background: rgba(155,32,51,.10); color: var(--brand-crimson); }
.stat-mini .num-row { display: flex; align-items: flex-end; justify-content: space-between; gap: 6px; }
.stat-mini b { font-family: var(--head); font-size: 2rem; line-height: 1; color: var(--brand-navy); font-weight: 700; letter-spacing: -.03em; display: block; }
[data-theme="dark"] .stat-mini b { color: var(--ink); }
.stat-mini span.lbl { font-size: .75rem; color: var(--muted); font-weight: 500; margin-top: 2px; display: block; }
.stat-mini .ring { width: 36px; height: 36px; flex: none; transform: rotate(-90deg); }
.stat-mini .ring circle { fill: none; stroke-width: 5; stroke-linecap: round; transition: stroke-dasharray 1s var(--ease); }
.stat-mini .ring .bg { stroke: var(--bg-tint); }
.stat-mini .ring .fg { stroke: var(--brand-gold); }
.c-navy { background: linear-gradient(135deg, #0A1F44, #133064); }
.c-steel { background: linear-gradient(135deg, #2C6E9B, #4A96C9); }
.c-crimson { background: linear-gradient(135deg, #8B1E2D, #B83245); }
.c-gold { background: linear-gradient(135deg, #8B6B12, #C9A227); }

/* ---------- Analytics (charts) ---------- */
.section-title { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; margin: 6px 2px 10px; }
.section-title h2 { font-family: var(--head); font-size: 1.35rem; color: var(--ink); font-weight: 700; }
.section-title small { color: var(--muted); font-size: .76rem; }
.charts { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-bottom: 16px; }
.chart-card { border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; min-width: 0; }
.chart-card .card-h { padding: 14px 18px; }
.chart-card .card-h h2 { font-size: 1.05rem; }
.chart-card .kpi { font-size: .74rem; font-weight: 700; color: var(--brand-gold-deep); background: rgba(212,175,55,.14); padding: 3px 10px; border-radius: 999px; white-space: nowrap; }
.chart-card .chart-body { padding: 14px 16px 6px; flex: 1; }
.chart-box { position: relative; height: 230px; }
.chart-box.donut { height: 210px; }
.chart-empty { height: 230px; display: grid; place-items: center; text-align: center; color: var(--muted); font-size: .85rem; padding: 0 20px; border: 1px dashed var(--line-strong); border-radius: 12px; }
.insight { display: flex; gap: 8px; align-items: flex-start; padding: 12px 18px 16px; font-size: .8rem; color: var(--ink-soft); line-height: 1.45; }
.insight::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: var(--brand-gold); flex: none; margin-top: 6px; box-shadow: 0 0 0 3px rgba(212,175,55,.18); }

/* ---------- Quick Action Tiles ---------- */
.quick { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 16px; }
.q {
  display: flex; align-items: center; gap: 10px; padding: 14px; text-decoration: none;
  color: var(--ink); transition: transform .3s var(--ease), border-color .3s, box-shadow .3s;
  position: relative; overflow: hidden; border-radius: 16px;
}
.q::before {
  content: ''; position: absolute; right: -22px; top: -22px; width: 88px; height: 88px;
  background: url('{{ asset('images/logo.png') }}') center/contain no-repeat;
  opacity: .05; filter: grayscale(1) brightness(1.4); pointer-events: none; z-index: 0; transition: opacity .3s;
}
.q::after { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, transparent 60%, rgba(212,175,55,.14)); opacity: 0; transition: opacity .3s; pointer-events: none; z-index: 0; }
.q > * { position: relative; z-index: 1; }
.q:hover { transform: translateY(-3px); border-color: var(--brand-gold); box-shadow: var(--shadow-md), 0 0 0 1px rgba(212,175,55,.18); }
.q:hover::after { opacity: 1; }
.q:hover::before { opacity: .09; }
.q .ic { width: 40px; height: 40px; border-radius: 11px; display: grid; place-items: center; font-size: 18px; background: var(--brand-parchment); color: var(--brand-gold-deep); flex: none; transition: transform .3s var(--spring), background .25s, color .25s; box-shadow: 0 0 0 1px rgba(139,107,18,.14) inset; }
.q:hover .ic { transform: scale(1.08) rotate(-3deg); background: var(--brand-gold); color: var(--brand-navy); }
.q .q-text { flex: 1; min-width: 0; }
.q b { display: block; font-size: .88rem; line-height: 1.2; font-weight: 600; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.q span { font-size: .72rem; color: var(--muted); display: block; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.q .arrow { color: var(--muted); transition: transform .3s, color .2s; flex-shrink: 0; font-size: 14px; }
.q:hover .arrow { transform: translateX(3px); color: var(--brand-gold-deep); }

/* ---------- Upcoming & Announcements ---------- */
.cols-2 { display: grid; grid-template-columns: 1.5fr 1fr; gap: 16px; }
.cols-2 .card { border-radius: 16px; overflow: hidden; }
.timeline { display: flex; flex-direction: column; }
.tl-item { display: flex; gap: 12px; padding: 14px 16px; border-bottom: 1px solid var(--line); position: relative; transition: background .2s; }
.tl-item:last-child { border-bottom: 0; }
.tl-item:hover { background: var(--bg-tint); }
.tl-time { font-size: .76rem; font-weight: 600; color: var(--brand-navy); flex: none; min-width: 78px; font-variant-numeric: tabular-nums; line-height: 1.3; }
.tl-time small { display: block; font-weight: 500; color: var(--muted); font-size: .68rem; }
[data-theme="dark"] .tl-time { color: var(--ink); }
.tl-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--brand-gold); flex: none; margin-top: 6px; box-shadow: 0 0 0 3px rgba(212,175,55,.18); }
.tl-body { flex: 1; min-width: 0; }
.tl-body b { display: block; font-size: .88rem; font-weight: 600; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tl-body span { font-size: .75rem; color: var(--muted); display: block; margin-top: 1px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tl-now { background: linear-gradient(90deg, rgba(212,175,55,.09), transparent); }
.tl-now .tl-dot { animation: pulse 2s infinite; }
@keyframes pulse { 0%,100% { box-shadow: 0 0 0 3px rgba(212,175,55,.18); } 50% { box-shadow: 0 0 0 6px rgba(212,175,55,.04); } }
.empty-note { padding: 28px 18px; text-align: center; color: var(--muted); font-size: .85rem; }

.ann { display: flex; flex-direction: column; }
.ann-item { display: flex; gap: 10px; padding: 12px 14px; border-bottom: 1px solid var(--line); transition: background .2s; text-decoration: none; color: inherit; }
.ann-item:last-child { border-bottom: 0; }
.ann-item:hover { background: var(--bg-tint); }
.ann-ic { width: 32px; height: 32px; border-radius: 9px; background: radial-gradient(circle at 30% 30%, #fff 0%, var(--brand-parchment) 70%); color: var(--brand-gold-deep); display: grid; place-items: center; flex: none; font-size: 14px; box-shadow: 0 0 0 1px rgba(139,107,18,.12) inset; }
.ann-item .ann-text { flex: 1; min-width: 0; }
.ann-item b { display: block; font-size: .82rem; font-weight: 600; color: var(--ink); line-height: 1.3; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ann-item span { font-size: .7rem; color: var(--muted); display: flex; align-items: center; gap: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ann-item span svg { font-size: 10px; flex-shrink: 0; }

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width: 1100px) {
  .bento { grid-template-columns: repeat(2, 1fr); }
  .quick { grid-template-columns: repeat(2, 1fr); }
  .cols-2 { grid-template-columns: 1fr; }
}
@media (max-width: 900px) {
  .charts { grid-template-columns: 1fr; }
}
@media (max-width: 720px) {
  .hero { padding: 16px; border-radius: 16px; margin-bottom: 12px; }
  .hero-seal { width: 34px; height: 34px; top: 12px; right: 12px; padding: 4px; }
  .hero::before { width: min(64%, 260px); right: -30px; opacity: .08; }
  .hero .meta { margin-bottom: 8px; gap: 6px; }
  .hero .date-badge { font-size: .6rem; padding: 4px 8px; }
  .hero .live-clock { font-size: .7rem; }
  .hero h1 { font-size: 1.45rem; margin-bottom: 4px; padding-right: 44px; }
  .hero p { font-size: .82rem; line-height: 1.4; }
  .hero .acts { margin-top: 12px; gap: 6px; }
  .hero .acts .btn { min-height: 36px; padding: 6px 12px; font-size: .8rem; flex: 1; }
  .hero .acts .spacer { display: none; }
  .theme-switch { width: 100%; justify-content: center; margin-bottom: 4px; background: rgba(255,255,255,.03); }
  .theme-switch button { width: 32px; height: 32px; flex: 1; }

  .bento { gap: 8px; margin-bottom: 12px; }
  .bento .stat-mini { padding: 12px; gap: 8px; border-radius: 12px; }
  .stat-mini .ic { width: 32px; height: 32px; font-size: 15px; border-radius: 8px; }
  .stat-mini .top-row { min-height: 32px; }
  .stat-mini .trend { font-size: .55rem; padding: 2px 6px; }
  .stat-mini b { font-size: 1.5rem; }
  .stat-mini span.lbl { font-size: .65rem; }
  .stat-mini .ring { width: 28px; height: 28px; }

  .charts { gap: 10px; margin-bottom: 12px; }
  .chart-card { border-radius: 12px; }
  .chart-card .card-h { padding: 10px 14px; }
  .chart-card .card-h h2 { font-size: .95rem; }
  .chart-card .chart-body { padding: 10px 10px 4px; }
  .chart-box, .chart-empty { height: 200px; }
  .chart-box.donut { height: 190px; }
  .insight { padding: 8px 14px 12px; font-size: .75rem; }

  .quick { gap: 8px; margin-bottom: 12px; }
  .q { padding: 12px; gap: 8px; border-radius: 12px; flex-direction: column; align-items: flex-start; }
  .q .ic { width: 34px; height: 34px; font-size: 16px; border-radius: 8px; }
  .q .q-text { width: 100%; }
  .q b { font-size: .8rem; white-space: normal; }
  .q span, .q .arrow { display: none; }

  .cols-2 { gap: 10px; }
  .cols-2 .card { border-radius: 12px; }
  .card-h { padding: 10px 14px; }
  .card-h h2 { font-size: .95rem; }
  .card-h .btn { padding: 4px 10px; font-size: .7rem; min-height: 28px; }
  .tl-item { padding: 10px 14px; gap: 8px; }
  .tl-time { font-size: .7rem; min-width: 64px; }
  .tl-body b { font-size: .8rem; }
  .tl-body span { font-size: .68rem; }
  .ann-item { padding: 10px 14px; gap: 8px; }
  .ann-ic { width: 28px; height: 28px; font-size: 13px; border-radius: 7px; }
  .ann-item b { font-size: .78rem; }
  .ann-item span { font-size: .65rem; }
}
@media (max-width: 380px) {
  .bento { grid-template-columns: 1fr; }
  .hero h1 { font-size: 1.35rem; padding-right: 38px; }
  .hero-seal { width: 30px; height: 30px; top: 10px; right: 10px; }
}
</style>
@endpush

@section('content')
  @php
    $now = now('Africa/Lagos');
    $h = $now->hour;
    $first = explode(' ', trim(auth()->user()->name))[0];
    $greeting = $h < 12 ? 'Good morning' : ($h < 17 ? 'Good afternoon' : 'Good evening');

    $cards = [
      ['classes',        'Assigned classes',    'i-users',     'c-navy'],
      ['students',       'Students',            'i-user',      'c-steel'],
      ['pending_scores', 'Scores to enter',     'i-edit',      'c-crimson'],
      ['to_mark',        'Assignments to mark', 'i-clipboard', 'c-gold'],
    ];
  @endphp

  <div class="dash-bg" aria-hidden="true"></div>

  <div class="dashboard-wrap">
    <section class="hero">
      <img class="hero-seal" src="{{ asset('images/logo.png') }}" alt="" aria-hidden="true">

      <div class="meta">
        <span class="date-badge"><svg class="i"><use href="#i-cal"/></svg>{{ $now->format('l, j F Y') }}</span>
        <span class="live-clock" id="liveClock">{{ $now->format('g:i A') }}</span>
      </div>
      <h1>{{ $greeting }}, {{ $first }}</h1>
      <p>Welcome back. Take attendance, enter scores, and keep your classes on track.</p>
      <div class="acts">
        <a href="{{ url('/staff/attendance') }}" class="btn btn-crimson"><svg class="i"><use href="#i-check"/></svg>Take Attendance</a>
        <a href="{{ url('/staff/scores') }}" class="btn btn-light"><svg class="i"><use href="#i-edit"/></svg>Enter Scores</a>
        <span class="spacer"></span>
        <div class="theme-switch" role="group" aria-label="Theme">
          <button type="button" data-set-theme="light" aria-label="Light theme" title="Light"><svg class="i"><use href="#i-sun"/></svg></button>
          <button type="button" data-set-theme="auto" aria-label="System theme" title="System"><svg class="i"><use href="#i-monitor"/></svg></button>
          <button type="button" data-set-theme="dark" aria-label="Dark theme" title="Dark"><svg class="i"><use href="#i-moon"/></svg></button>
        </div>
      </div>
    </section>

    {{-- KPI cards: real numbers, chips and rings from the database --}}
    <div class="bento">
      @foreach ($cards as $c)
        @php
          $trend = $stats['trends'][$c[0]] ?? null;
          $ring  = max(0, min(100, (int) ($stats['rings'][$c[0]] ?? 0)));
        @endphp
        <div class="card stat-mini">
          <div class="top-row">
            <div class="ic {{ $c[3] }}"><svg class="i"><use href="#{{ $c[2] }}"/></svg></div>
            @if ($trend)<span class="trend {{ $trend['dir'] }}">{{ $trend['text'] }}</span>@endif
          </div>
          <div class="num-row">
            <div>
              <b>{{ number_format($stats[$c[0]] ?? 0) }}</b>
              <span class="lbl">{{ $c[1] }}</span>
            </div>
            <svg class="ring" viewBox="0 0 40 40" role="img" aria-label="{{ $ring }} percent">
              <circle class="bg" cx="20" cy="20" r="16" pathLength="100"/>
              <circle class="fg" cx="20" cy="20" r="16" pathLength="100" stroke-dasharray="{{ $ring }} 100" stroke-dashoffset="0"/>
            </svg>
          </div>
        </div>
      @endforeach
    </div>

    {{-- ANALYTICS --}}
    <div class="section-title">
      <h2>Class analytics</h2>
      <small>Based on your classes and the records you've entered</small>
    </div>

    <div class="charts">
      {{-- Attendance --}}
      <section class="card chart-card">
        <div class="card-h">
          <h2>Attendance · last 7 school days</h2>
          @if ($charts['attendance']['rate'] !== null)<span class="kpi">{{ $charts['attendance']['rate'] }}%</span>@endif
        </div>
        <div class="chart-body">
          @if ($charts['attendance']['has'])
            <div class="chart-box"><canvas id="chAttendance" aria-label="Attendance chart" role="img"></canvas></div>
          @else
            <div class="chart-empty">No attendance recorded yet. Take attendance to see this chart.</div>
          @endif
        </div>
        <p class="insight">{{ $charts['attendance']['insight'] }}</p>
      </section>

      {{-- Score distribution --}}
      <section class="card chart-card">
        <div class="card-h">
          <h2>Score distribution</h2>
          @if ($charts['scores']['avg'] !== null)<span class="kpi">Avg {{ $charts['scores']['avg'] }}%</span>@endif
        </div>
        <div class="chart-body">
          @if ($charts['scores']['has'])
            <div class="chart-box"><canvas id="chScores" aria-label="Score distribution chart" role="img"></canvas></div>
          @else
            <div class="chart-empty">No scores entered yet. Enter scores to see the grade spread.</div>
          @endif
        </div>
        <p class="insight">{{ $charts['scores']['insight'] }}</p>
      </section>

      {{-- Students per class --}}
      <section class="card chart-card">
        <div class="card-h">
          <h2>Students per class</h2>
          @if ($charts['classes']['total'] > 0)<span class="kpi">{{ number_format($charts['classes']['total']) }} total</span>@endif
        </div>
        <div class="chart-body">
          @if ($charts['classes']['has'])
            <div class="chart-box"><canvas id="chClasses" aria-label="Students per class chart" role="img"></canvas></div>
          @else
            <div class="chart-empty">No students are enrolled in your classes yet.</div>
          @endif
        </div>
        <p class="insight">{{ $charts['classes']['insight'] }}</p>
      </section>

      {{-- Assignment status --}}
      <section class="card chart-card">
        <div class="card-h">
          <h2>Assignment marking</h2>
          @if ($charts['assignments']['total'] > 0)<span class="kpi">{{ $charts['assignments']['total'] }} set</span>@endif
        </div>
        <div class="chart-body">
          @if ($charts['assignments']['has'])
            <div class="chart-box donut"><canvas id="chAssignments" aria-label="Assignment status chart" role="img"></canvas></div>
          @else
            <div class="chart-empty">You haven't set any assignments yet.</div>
          @endif
        </div>
        <p class="insight">{{ $charts['assignments']['insight'] }}</p>
      </section>
    </div>

    <div class="quick">
      <a href="{{ url('/staff/attendance') }}" class="card q">
        <span class="ic"><svg class="i"><use href="#i-check"/></svg></span>
        <div class="q-text"><b>Attendance</b><span>Mark register</span></div>
        <svg class="i arrow"><use href="#i-arrow"/></svg>
      </a>
      <a href="{{ url('/staff/scores') }}" class="card q">
        <span class="ic"><svg class="i"><use href="#i-edit"/></svg></span>
        <div class="q-text"><b>Score Entry</b><span>CA & exam scores</span></div>
        <svg class="i arrow"><use href="#i-arrow"/></svg>
      </a>
      <a href="{{ url('/staff/assignments') }}" class="card q">
        <span class="ic"><svg class="i"><use href="#i-plus"/></svg></span>
        <div class="q-text"><b>New Assignment</b><span>Set class work</span></div>
        <svg class="i arrow"><use href="#i-arrow"/></svg>
      </a>
      <a href="{{ url('/staff/lesson-plans') }}" class="card q">
        <span class="ic"><svg class="i"><use href="#i-book"/></svg></span>
        <div class="q-text"><b>Lesson Plans</b><span>Schemes of work</span></div>
        <svg class="i arrow"><use href="#i-arrow"/></svg>
      </a>
    </div>

    <div class="cols-2">
      {{-- Upcoming: real assignment deadlines and exams --}}
      <section class="card">
        <div class="card-h">
          <h2>Upcoming</h2>
          <a href="{{ url('/staff/assignments') }}" class="btn btn-ghost">Assignments</a>
        </div>
        @if (count($upcoming))
          <div class="timeline">
            @foreach ($upcoming as $u)
              <div class="tl-item {{ $u['is_now'] ? 'tl-now' : '' }}">
                <span class="tl-time">{{ $u['day'] }}<small>{{ $u['time'] }}</small></span>
                <span class="tl-dot"></span>
                <div class="tl-body"><b>{{ $u['title'] }}</b><span>{{ $u['sub'] }}</span></div>
              </div>
            @endforeach
          </div>
        @else
          <div class="empty-note">Nothing due soon. Assignment deadlines and exams will appear here.</div>
        @endif
      </section>

      {{-- Announcements: latest from the database --}}
      <section class="card">
        <div class="card-h">
          <h2>Announcements</h2>
          <a href="{{ url('/staff/announcements') }}" class="btn btn-ghost">All</a>
        </div>
        @if (count($announcements))
          <div class="ann">
            @foreach ($announcements as $a)
              <a href="{{ url('/staff/announcements') }}" class="ann-item">
                <span class="ann-ic"><svg class="i"><use href="#i-message"/></svg></span>
                <div class="ann-text"><b>{{ $a['title'] }}</b><span><svg class="i"><use href="#i-clock"/></svg>{{ $a['when'] }}</span></div>
              </a>
            @endforeach
          </div>
        @else
          <div class="empty-note">No announcements yet.</div>
        @endif
      </section>
    </div>
  </div>
@endsection

@push('scripts')
<style>
.dash-bg {
  position: fixed; inset: var(--top) 0 0 var(--side); z-index: 0; pointer-events: none;
  background:
    radial-gradient(60% 50% at 15% 10%, rgba(212,175,55,.10) 0%, transparent 60%),
    radial-gradient(50% 45% at 85% 15%, rgba(155,32,51,.06) 0%, transparent 60%),
    radial-gradient(55% 55% at 70% 90%, rgba(10,31,68,.06) 0%, transparent 60%),
    radial-gradient(45% 40% at 25% 95%, rgba(212,175,55,.05) 0%, transparent 60%);
  transition: opacity .35s, left .32s var(--ease);
}
[data-theme="dark"] .dash-bg {
  background:
    radial-gradient(60% 50% at 15% 10%, rgba(212,175,55,.10) 0%, transparent 60%),
    radial-gradient(50% 45% at 85% 15%, rgba(155,32,51,.08) 0%, transparent 60%),
    radial-gradient(55% 55% at 70% 90%, rgba(59,130,246,.06) 0%, transparent 60%),
    radial-gradient(45% 40% at 25% 95%, rgba(212,175,55,.05) 0%, transparent 60%);
}
@media (max-width: 1024px) { .dash-bg { left: 0; } }
@media print { .dash-bg { display: none; } }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function(){
  /* ---------- Theme switch ---------- */
  var root = document.documentElement;
  var buttons = document.querySelectorAll('.theme-switch [data-set-theme]');
  function currentStored(){ try{ return localStorage.getItem('gwiss_theme') || 'auto'; }catch(e){ return 'auto'; } }
  function applyTheme(t){
    try{ localStorage.setItem('gwiss_theme', t); }catch(e){}
    var dark = t === 'dark' || (t === 'auto' && matchMedia('(prefers-color-scheme:dark)').matches);
    root.setAttribute('data-theme', dark ? 'dark' : 'light');
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', dark ? '#04101F' : '#0A1F44');
    syncButtons(t);
  }
  function syncButtons(t){ buttons.forEach(function(b){ b.classList.toggle('on', b.dataset.setTheme === t); }); }
  buttons.forEach(function(b){
    b.addEventListener('click', function(){
      applyTheme(b.dataset.setTheme);
      if (window.GWISS && window.GWISS.toast){
        var label = b.dataset.setTheme === 'auto' ? 'System theme' : (b.dataset.setTheme + ' theme');
        window.GWISS.toast('Switched to ' + label, 'success', 1400);
      }
    });
  });
  syncButtons(currentStored());

  /* ---------- Live clock (Lagos time) ---------- */
  var clock = document.getElementById('liveClock');
  function tick(){
    if (!clock) return;
    clock.textContent = new Date().toLocaleTimeString('en-NG', { hour: 'numeric', minute: '2-digit', timeZone: 'Africa/Lagos' });
  }
  tick(); setInterval(tick, 30000);

  /* ---------- Charts ---------- */
  var D = @json($charts);
  var charts = [];

  function palette(){
    var dark = root.getAttribute('data-theme') === 'dark';
    return {
      navy:    dark ? '#4A96C9' : '#0A1F44',
      royal:   '#2C6E9B',
      gold:    '#C9A227',
      crimson: dark ? '#D9475C' : '#9B2033',
      green:   dark ? '#3FA37F' : '#1F6B54',
      grid:    dark ? 'rgba(255,255,255,.08)' : 'rgba(10,31,68,.08)',
      text:    dark ? '#B8C4D9' : '#6B748A',
      card:    dark ? '#0F1F3A' : '#FFFFFF'
    };
  }

  function el(id){ return document.getElementById(id); }

  function build(){
    if (!window.Chart) return;
    charts.forEach(function(c){ c.destroy(); });
    charts = [];

    var p = palette();
    var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.font.size = 11;
    Chart.defaults.color = p.text;
    Chart.defaults.animation = reduce ? false : { duration: 700 };

    var tooltip = { backgroundColor: '#0A1F44', titleColor: '#fff', bodyColor: '#E8EEF8', padding: 10, cornerRadius: 8, boxPadding: 4 };
    var legend  = { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 14 } };
    var gridY   = { beginAtZero: true, grid: { color: p.grid }, border: { display: false }, ticks: { precision: 0 } };
    var gridX   = { grid: { display: false }, border: { display: false } };

    /* Attendance: stacked daily bars */
    if (D.attendance.has && el('chAttendance')) {
      charts.push(new Chart(el('chAttendance'), {
        type: 'bar',
        data: {
          labels: D.attendance.labels,
          datasets: [
            { label: 'Present', data: D.attendance.present, backgroundColor: p.green,   borderRadius: 4, stack: 's' },
            { label: 'Late',    data: D.attendance.late,    backgroundColor: p.gold,    borderRadius: 4, stack: 's' },
            { label: 'Absent',  data: D.attendance.absent,  backgroundColor: p.crimson, borderRadius: 4, stack: 's' }
          ]
        },
        options: { responsive: true, maintainAspectRatio: false,
          plugins: { legend: legend, tooltip: tooltip },
          scales: { x: Object.assign({ stacked: true }, gridX), y: Object.assign({ stacked: true }, gridY) } }
      }));
    }

    /* Scores: grade distribution */
    if (D.scores.has && el('chScores')) {
      var gradeColors = [p.green, p.royal, p.navy, p.gold, '#E08A3C', p.crimson];
      charts.push(new Chart(el('chScores'), {
        type: 'bar',
        data: { labels: D.scores.labels.map(function(g){ return 'Grade ' + g; }),
                datasets: [{ label: 'Students', data: D.scores.data, backgroundColor: gradeColors, borderRadius: 6 }] },
        options: { responsive: true, maintainAspectRatio: false,
          plugins: { legend: { display: false }, tooltip: tooltip },
          scales: { x: gridX, y: gridY } }
      }));
    }

    /* Students per class: horizontal bars */
    if (D.classes.has && el('chClasses')) {
      charts.push(new Chart(el('chClasses'), {
        type: 'bar',
        data: { labels: D.classes.labels,
                datasets: [{ label: 'Students', data: D.classes.data, backgroundColor: p.navy, borderRadius: 6, maxBarThickness: 26 }] },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false,
          plugins: { legend: { display: false }, tooltip: tooltip },
          scales: { x: gridY, y: gridX } }
      }));
    }

    /* Assignments: doughnut */
    if (D.assignments.has && el('chAssignments')) {
      charts.push(new Chart(el('chAssignments'), {
        type: 'doughnut',
        data: { labels: D.assignments.labels,
                datasets: [{ data: D.assignments.data, backgroundColor: [p.green, p.gold, p.crimson], borderColor: p.card, borderWidth: 3, hoverOffset: 6 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '66%',
          plugins: { legend: legend, tooltip: tooltip } }
      }));
    }
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', build); else build();

  // Redraw with the right colours whenever the theme changes
  new MutationObserver(function(){
    syncButtons(currentStored());
    build();
  }).observe(root, { attributes: true, attributeFilter: ['data-theme'] });
})();
</script>
@endpush