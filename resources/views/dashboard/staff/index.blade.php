@extends('layouts.dashboard')

@section('title', 'Staff Dashboard')
@section('hide_head', '1')

@push('styles')
<style>
/* ============================================================
   STAFF DASHBOARD
   Layout: hero → KPI strip → [ analytics | right rail ]
   Uses container queries, so it adapts to the space beside the
   sidebar rather than to the viewport.
   ============================================================ */
.dash {
  --gap: clamp(12px, 1.8vw, 20px);
  --radius: 16px;
  container: dash / inline-size;
  display: grid; gap: var(--gap);
}
.dash :where(a, button):focus-visible { outline: 2px solid var(--brand-gold); outline-offset: 2px; }

/* ---------- Hero ---------- */
.hero {
  position: relative; overflow: hidden; isolation: isolate;
  display: grid; gap: 14px;
  padding: clamp(18px, 3vw, 32px); border-radius: 20px; color: #fff;
  background:
    radial-gradient(circle at 88% 0%, rgb(212 175 55 / .28), transparent 50%),
    linear-gradient(125deg, #020814, var(--brand-navy) 60%, #133064);
  border-block-end: 4px solid var(--brand-gold);
}
.hero::before {
  content: ''; position: absolute; inset-inline-end: -30px; inset-block: 0; width: min(46%, 340px); z-index: -1;
  background: url('{{ asset('images/logo.png') }}') center / contain no-repeat;
  opacity: .09; filter: grayscale(1) brightness(1.7); pointer-events: none;
}
.hero-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; }
.hero .meta { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.hero .date-badge {
  display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px;
  font-size: .75rem; font-weight: 600; color: var(--brand-gold-light);
  background: rgb(212 175 55 / .12); border: 1px solid rgb(212 175 55 / .3);
}
.hero .live-clock { font-size: .85rem; color: var(--brand-cream); font-variant-numeric: tabular-nums; }
.hero h1 {
  font-family: var(--head); font-size: clamp(1.6rem, 4vw, 2.5rem); line-height: 1.1;
  font-weight: 700; letter-spacing: -.02em; color: #fff; text-wrap: balance; overflow-wrap: anywhere;
}
.hero p { color: rgb(247 241 227 / .88); max-inline-size: 60ch; font-size: .95rem; line-height: 1.5; text-wrap: pretty; }
.hero p strong { color: var(--brand-gold-light); font-weight: 600; }
.hero .acts { display: flex; flex-wrap: wrap; gap: 8px; }

.theme-switch {
  display: inline-flex; gap: 2px; padding: 3px; border-radius: 999px;
  background: rgb(255 255 255 / .06); border: 1px solid rgb(212 175 55 / .28);
}
.theme-switch button {
  display: grid; place-items: center; inline-size: 30px; block-size: 30px; border-radius: 999px;
  color: var(--brand-cream); opacity: .7; transition: background .2s, color .2s, opacity .2s;
}
.theme-switch button:hover { opacity: 1; background: rgb(212 175 55 / .18); }
.theme-switch button.on { background: var(--brand-gold); color: var(--brand-navy); opacity: 1; }
.theme-switch svg { font-size: 15px; }

/* ---------- KPI strip ---------- */
.kpis { display: grid; gap: var(--gap); grid-template-columns: repeat(2, minmax(0, 1fr)); }
@container dash (min-width: 700px)  { .kpis { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@container dash (min-width: 1250px) { .kpis { grid-template-columns: repeat(6, minmax(0, 1fr)); } }
.kpi-card {
  display: grid; grid-template-columns: 1fr auto; align-items: center; gap: 4px 12px;
  padding: 16px; min-inline-size: 0; border-radius: var(--radius); text-decoration: none; color: inherit; box-shadow: 0 1px 3px rgb(10 31 68 / .06);
  border-inline-start: 4px solid transparent;
  transition: transform .2s var(--ease), border-color .2s, box-shadow .2s;
}
a.kpi-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); border-color: var(--line-strong); }
.kpi-card.needs { border-inline-start-color: var(--brand-crimson); }
.kpi-card .ic { grid-column: 1; inline-size: 36px; block-size: 36px; border-radius: 10px; display: grid; place-items: center; color: #fff; font-size: 17px; }
.kpi-card .trend {
  grid-column: 2; justify-self: end; font-size: .68rem; font-weight: 600; padding: 3px 8px; border-radius: 999px;
  background: color-mix(in srgb, var(--muted) 14%, transparent); color: var(--muted); white-space: nowrap;
}
.kpi-card .trend.up   { background: rgb(31 107 84 / .14); color: #1F6B54; }
.kpi-card .trend.down { background: rgb(155 32 51 / .1);  color: var(--brand-crimson); }
.kpi-card .val { grid-column: 1; margin-block-start: 6px; }
.kpi-card b { display: block; font-family: var(--head); font-size: 2rem; line-height: 1; font-weight: 700; letter-spacing: -.03em; color: var(--brand-navy); font-variant-numeric: tabular-nums; }
[data-theme="dark"] .kpi-card b { color: var(--ink); }
.kpi-card .lbl { display: block; margin-block-start: 3px; font-size: .78rem; color: var(--muted); }
.kpi-card .ring { grid-column: 2; grid-row: 2; inline-size: 40px; block-size: 40px; transform: rotate(-90deg); }
.kpi-card .ring circle { fill: none; stroke-width: 5; stroke-linecap: round; }
.kpi-card .ring .bg { stroke: var(--bg-tint); }
.kpi-card .ring .fg { stroke: var(--brand-gold); transition: stroke-dasharray 1s var(--ease); }
.c-navy    { background: linear-gradient(135deg, #0A1F44, #133064); }
.c-steel   { background: linear-gradient(135deg, #2C6E9B, #4A96C9); }
.c-crimson { background: linear-gradient(135deg, #8B1E2D, #B83245); }
.c-gold    { background: linear-gradient(135deg, #8B6B12, #C9A227); }
.c-green   { background: linear-gradient(135deg, #14523F, #1F6B54); }

/* ---------- Main layout: analytics + rail ---------- */
.layout { display: grid; gap: var(--gap); grid-template-columns: minmax(0, 1fr); align-items: start; }
@container dash (min-width: 1000px) {
  .layout { grid-template-columns: minmax(0, 1fr) 340px; }
}
.stack { display: grid; gap: var(--gap); min-inline-size: 0; }
.section-title { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
.section-title h2 { font-family: var(--head); font-size: 1.3rem; font-weight: 700; color: var(--ink); }
.section-title small { color: var(--muted); font-size: .78rem; }

/* ---------- Charts (bento) ---------- */
.charts-wrap { container: charts / inline-size; }
.charts { display: grid; gap: var(--gap); grid-template-columns: minmax(0, 1fr); }
.chart-card { display: flex; flex-direction: column; border-radius: var(--radius); overflow: hidden; min-inline-size: 0; }
.chart-card .card-h { padding: 14px 18px; align-items: flex-start; gap: 10px; }
.chart-card .card-h h2 { font-size: 1.02rem; }
.chart-card .card-h small { display: block; margin-block-start: 2px; font-size: .74rem; color: var(--muted); font-weight: 400; }
.chart-card .kpi { font-size: .75rem; font-weight: 700; color: var(--brand-gold-deep); background: rgb(212 175 55 / .15); padding: 3px 10px; border-radius: 999px; white-space: nowrap; }
.chart-body { padding: 8px 16px; flex: 1; }
.chart-box { position: relative; block-size: 230px; }
.chart-box.donut { block-size: 210px; }
.chart-empty {
  display: grid; place-content: center; justify-items: center; gap: 10px; text-align: center;
  block-size: 230px; padding: 0 20px; color: var(--muted); font-size: .85rem;
  border: 1px dashed var(--line-strong); border-radius: 12px;
}
.insight { padding: 8px 18px 16px; font-size: .82rem; line-height: 1.5; color: var(--ink-soft); text-wrap: pretty; }
@container charts (min-width: 600px) {
  .charts { grid-template-columns: repeat(6, minmax(0, 1fr)); }
  .span-4, .span-2, .span-6 { grid-column: span 6; }
  .span-3 { grid-column: span 3; }
}
@container charts (min-width: 820px) {
  .span-4 { grid-column: span 4; }
  .span-2 { grid-column: span 2; }
}

/* ---------- My classes table (main column) ---------- */
.class-table { inline-size: 100%; border-collapse: collapse; font-size: .85rem; }
.class-table th {
  text-align: start; padding: 10px 18px; font-size: .72rem; font-weight: 600; letter-spacing: .04em;
  text-transform: uppercase; color: var(--muted); border-block-end: 1px solid var(--line);
}
.class-table td { padding: 12px 18px; border-block-end: 1px solid var(--line); color: var(--ink); vertical-align: top; }
.class-table tr:last-child td { border-block-end: 0; }
.class-table td b { font-weight: 600; }
.class-table td small { display: block; color: var(--muted); font-size: .72rem; margin-block-start: 2px; }
.chip {
  display: inline-block; margin: 2px 4px 2px 0; padding: 2px 9px; border-radius: 999px;
  font-size: .72rem; font-weight: 600; color: var(--brand-gold-deep); background: rgb(212 175 55 / .15);
}
.table-scroll { overflow-x: auto; }

/* ---------- Right rail ---------- */
.rail { display: grid; gap: var(--gap); min-inline-size: 0; align-items: start; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); }
@container dash (min-width: 1000px) { .rail { grid-template-columns: minmax(0, 1fr); } }
.rail .card { border-radius: var(--radius); overflow: hidden; }

.profile { display: grid; margin: 0; }
.profile div { display: flex; justify-content: space-between; gap: 12px; padding: 10px 16px; border-block-end: 1px solid var(--line); font-size: .84rem; }
.profile div:last-child { border-block-end: 0; }
.profile dt { color: var(--muted); }
.profile dd { margin: 0; font-weight: 600; color: var(--ink); text-align: end; overflow-wrap: anywhere; }

.res-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); text-align: center; border-block-end: 1px solid var(--line); }
.res-stats div { padding: 12px 6px; }
.res-stats b { display: block; font-family: var(--head); font-size: 1.25rem; color: var(--ink); font-variant-numeric: tabular-nums; }
.res-stats small { font-size: .7rem; color: var(--muted); }
.status-pill { font-size: .68rem; font-weight: 600; padding: 2px 8px; border-radius: 999px; background: var(--bg-tint); color: var(--muted); text-transform: capitalize; }
.status-pill.approved { background: rgb(31 107 84 / .14); color: #1F6B54; }
.status-pill.rejected { background: rgb(155 32 51 / .1); color: var(--brand-crimson); }
.status-pill.pending  { background: rgb(212 175 55 / .15); color: var(--brand-gold-deep); }

.shortcuts { display: grid; gap: var(--gap); grid-template-columns: repeat(2, minmax(0, 1fr)); }
.shortcut {
  display: flex; align-items: center; gap: 12px; padding: 14px; min-inline-size: 0; border-radius: var(--radius);
  text-decoration: none; color: var(--ink); font-size: .86rem; font-weight: 600; transition: transform .2s, box-shadow .2s;
}
.shortcut:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
.shortcut .ic { inline-size: 40px; block-size: 40px; border-radius: 12px; display: grid; place-items: center; flex: none; font-size: 18px; background: var(--brand-parchment); color: var(--brand-gold-deep); }
.shortcut small { display: block; font-weight: 400; font-size: .72rem; color: var(--muted); }
@container dash (min-width: 760px) { .shortcuts { grid-template-columns: repeat(4, minmax(0, 1fr)); } }

.timeline, .ann { display: flex; flex-direction: column; }
.tl-item, .ann-item { display: flex; gap: 12px; padding: 12px 16px; border-block-end: 1px solid var(--line); text-decoration: none; color: inherit; transition: background .2s; }
.tl-item:last-child, .ann-item:last-child { border-block-end: 0; }
.tl-item:hover, .ann-item:hover { background: var(--bg-tint); }
.tl-time { flex: none; min-inline-size: 72px; font-size: .78rem; font-weight: 600; line-height: 1.3; color: var(--brand-navy); font-variant-numeric: tabular-nums; }
[data-theme="dark"] .tl-time { color: var(--ink); }
.tl-time small { display: block; font-weight: 400; font-size: .7rem; color: var(--muted); }
.tl-dot { inline-size: 8px; block-size: 8px; border-radius: 50%; background: var(--brand-gold); flex: none; margin-block-start: 6px; }
.tl-body { flex: 1; min-inline-size: 0; }
.tl-body b, .ann-text b { display: block; font-size: .86rem; font-weight: 600; color: var(--ink); overflow-wrap: anywhere; }
.tl-body span, .ann-text span { display: flex; align-items: center; gap: 4px; margin-block-start: 2px; font-size: .74rem; color: var(--muted); overflow-wrap: anywhere; }
.tl-now { background: linear-gradient(90deg, rgb(212 175 55 / .1), transparent); }
.tl-now .tl-dot { animation: pulse 2s infinite; }
@keyframes pulse { 50% { box-shadow: 0 0 0 6px rgb(212 175 55 / .15); } }
.ann-ic { inline-size: 32px; block-size: 32px; border-radius: 9px; display: grid; place-items: center; flex: none; font-size: 14px; background: var(--brand-parchment); color: var(--brand-gold-deep); }
.empty-note { padding: 24px 18px; text-align: center; color: var(--muted); font-size: .85rem; }

/* ---------- Small screens ---------- */
@container dash (max-width: 520px) {
  .dash > * { min-inline-size: 0; }
  .hero { border-radius: 16px; }
  .hero .acts .btn { flex: 1 1 140px; min-block-size: 44px; justify-content: center; }
  .theme-switch { margin-inline-start: auto; }
  .kpi-card { padding: 12px; gap: 4px 6px; }
  .kpi-card b { font-size: 1.6rem; }
  .kpi-card .trend { white-space: normal; text-align: end; }
  .kpi-card .ring { inline-size: 32px; block-size: 32px; }
  .shortcut { padding: 10px; gap: 8px; }
  .shortcut .ic { inline-size: 34px; block-size: 34px; }
  .shortcut small { display: none; }
  .chart-box, .chart-empty { block-size: 210px; }

  .class-table, .class-table tbody, .class-table tr, .class-table td { display: block; }
  .class-table thead { display: none; }
  .class-table tr { padding: 12px 16px; border-block-end: 1px solid var(--line); }
  .class-table td { display: flex; justify-content: space-between; gap: 12px; padding: 4px 0; border: 0; }
  .class-table td[data-label]::before { content: attr(data-label); color: var(--muted); font-size: .75rem; }
  .class-table td:first-child { font-size: 1rem; }
  .class-table td:last-child { display: block; padding-block-start: 8px; }
}
@media (prefers-reduced-motion: reduce) {
  .dash *, .dash *::before { animation: none !important; transition: none !important; }
}

/* ---------- Phone safety net (works without container queries) ---------- */
.dash { grid-template-columns: minmax(0, 1fr); inline-size: 100%; max-inline-size: 100%; min-inline-size: 0; }
.dash *, .dash *::before { box-sizing: border-box; }
.dash > *, .stack > *, .charts > *, .rail > * { min-inline-size: 0; max-inline-size: 100%; }
.dash canvas { max-inline-size: 100%; }
@media (max-width: 700px) {
  .dash .layout, .dash .charts, .dash .rail { grid-template-columns: minmax(0, 1fr); }
  .dash .charts > * { grid-column: 1 / -1; }
  .dash .kpis, .dash .shortcuts { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .dash .card-h { flex-wrap: wrap; }
}
</style>
@endpush

@section('content')
  @php
    $now = now('Africa/Lagos');
    $h = $now->hour;
    $first = explode(' ', trim(auth()->user()->name))[0];
    $greeting = $h < 12 ? 'Good morning' : ($h < 17 ? 'Good afternoon' : 'Good evening');

    $toScore = (int) ($stats['pending_scores'] ?? 0);
    $toMark  = (int) ($stats['to_mark'] ?? 0);

    // [key, label, icon, colour, link, needs-action]
    $cards = [
      ['classes',        'Assigned classes',    'i-users',     'c-navy',    null,                       false],
      ['students',       'Students',            'i-user',      'c-steel',   null,                       false],
      ['subjects',       'Subjects taught',     'i-book',      'c-green',   null,                       false],
      ['pending_scores', 'Scores to enter',     'i-edit',      'c-crimson', url('/staff/scores'),       $toScore > 0],
      ['to_mark',        'Assignments to mark', 'i-clipboard', 'c-gold',    url('/staff/assignments'),  $toMark > 0],
      ['resources',      'My resources',        'i-book',      'c-steel',   url('/staff/resources'),    false],
    ];

    $shortcuts = [
      ['Attendance',     'Mark register',    'i-check', '/staff/attendance'],
      ['Score entry',    'CA and exam',      'i-edit',  '/staff/scores'],
      ['New assignment', 'Set class work',   'i-plus',  '/staff/assignments'],
      ['Lesson plans',   'Schemes of work',  'i-book',  '/staff/lesson-plans'],
    ];
  @endphp

  <div class="dash">

    {{-- HERO --}}
    <section class="hero">
      <div class="hero-top">
        <div class="meta">
          <span class="date-badge"><svg class="i"><use href="#i-cal"/></svg>{{ $now->format('l, j F Y') }}</span>
          <span class="live-clock" id="liveClock">{{ $now->format('g:i A') }}</span>
        </div>
        <div class="theme-switch" role="group" aria-label="Theme">
          <button type="button" data-set-theme="light" aria-label="Light theme" title="Light"><svg class="i"><use href="#i-sun"/></svg></button>
          <button type="button" data-set-theme="auto" aria-label="System theme" title="System"><svg class="i"><use href="#i-monitor"/></svg></button>
          <button type="button" data-set-theme="dark" aria-label="Dark theme" title="Dark"><svg class="i"><use href="#i-moon"/></svg></button>
        </div>
      </div>

      <div>
        <h1>{{ $greeting }}, {{ $first }}</h1>
        @if ($toScore || $toMark)
          <p>
            You have
            @if ($toScore)<strong>{{ number_format($toScore) }} {{ Str::plural('score', $toScore) }} to enter</strong>@endif
            @if ($toScore && $toMark) and @endif
            @if ($toMark)<strong>{{ number_format($toMark) }} {{ Str::plural('assignment', $toMark) }} to mark</strong>@endif.
          </p>
        @else
          <p>You are all caught up. Take attendance or set new class work.</p>
        @endif
      </div>

      <div class="acts">
        <a href="{{ url('/staff/attendance') }}" class="btn btn-crimson"><svg class="i"><use href="#i-check"/></svg>Take attendance</a>
        <a href="{{ url('/staff/scores') }}" class="btn btn-light"><svg class="i"><use href="#i-edit"/></svg>Enter scores</a>
      </div>
    </section>

    {{-- KPI STRIP --}}
    <div class="kpis">
      @foreach ($cards as [$key, $label, $icon, $colour, $href, $needs])
        @php
          $trend   = $stats['trends'][$key] ?? null;
          $hasRing = isset($stats['rings'][$key]);
          $ring    = $hasRing ? max(0, min(100, (int) $stats['rings'][$key])) : 0;
          $tag     = $href ? 'a' : 'div';
        @endphp
        <{{ $tag }} @if ($href) href="{{ $href }}" @endif class="card kpi-card {{ $needs ? 'needs' : '' }}">
          <span class="ic {{ $colour }}"><svg class="i"><use href="#{{ $icon }}"/></svg></span>
          @if ($trend)<span class="trend {{ $trend['dir'] }}">{{ $trend['text'] }}</span>@endif
          <div class="val">
            <b>{{ number_format($stats[$key] ?? 0) }}</b>
            <span class="lbl">{{ $label }}</span>
          </div>
          @if ($hasRing)
            <svg class="ring" viewBox="0 0 40 40" role="img" aria-label="{{ $ring }} percent">
              <circle class="bg" cx="20" cy="20" r="16" pathLength="100"/>
              <circle class="fg" cx="20" cy="20" r="16" pathLength="100" stroke-dasharray="{{ $ring }} 100"/>
            </svg>
          @endif
        </{{ $tag }}>
      @endforeach
    </div>

    {{-- QUICK ACTIONS --}}
    <nav class="shortcuts" aria-label="Shortcuts">
      @foreach ($shortcuts as [$title, $sub, $icon, $path])
        <a href="{{ url($path) }}" class="card shortcut">
          <span class="ic"><svg class="i"><use href="#{{ $icon }}"/></svg></span>
          <span>{{ $title }}<small>{{ $sub }}</small></span>
        </a>
      @endforeach
    </nav>

    <div class="layout">

      {{-- ANALYTICS --}}
      <div class="stack">
        <div class="section-title">
          <h2>Class analytics</h2>
          <small>From your classes and the records you have entered</small>
        </div>

        <div class="charts-wrap">
          <div class="charts">

            <section class="card chart-card span-4">
              <div class="card-h">
                <div><h2>Attendance</h2><small>Last 7 school days</small></div>
                @if ($charts['attendance']['rate'] !== null)<span class="kpi">{{ $charts['attendance']['rate'] }}%</span>@endif
              </div>
              <div class="chart-body">
                @if ($charts['attendance']['has'])
                  <div class="chart-box"><canvas id="chAttendance" aria-label="Attendance chart" role="img"></canvas></div>
                @else
                  <div class="chart-empty">
                    <span>No attendance recorded yet.</span>
                    <a href="{{ url('/staff/attendance') }}" class="btn btn-ghost">Take attendance</a>
                  </div>
                @endif
              </div>
              <p class="insight">{{ $charts['attendance']['insight'] }}</p>
            </section>

            <section class="card chart-card span-2">
              <div class="card-h">
                <div><h2>Assignment marking</h2><small>Status of work you set</small></div>
                @if ($charts['assignments']['total'] > 0)<span class="kpi">{{ $charts['assignments']['total'] }} set</span>@endif
              </div>
              <div class="chart-body">
                @if ($charts['assignments']['has'])
                  <div class="chart-box donut"><canvas id="chAssignments" aria-label="Assignment status chart" role="img"></canvas></div>
                @else
                  <div class="chart-empty">
                    <span>You have not set any assignments yet.</span>
                    <a href="{{ url('/staff/assignments') }}" class="btn btn-ghost">New assignment</a>
                  </div>
                @endif
              </div>
              <p class="insight">{{ $charts['assignments']['insight'] }}</p>
            </section>

            <section class="card chart-card span-3">
              <div class="card-h">
                <div><h2>Score distribution</h2><small>Students by grade</small></div>
                @if ($charts['scores']['avg'] !== null)<span class="kpi">Avg {{ $charts['scores']['avg'] }}%</span>@endif
              </div>
              <div class="chart-body">
                @if ($charts['scores']['has'])
                  <div class="chart-box"><canvas id="chScores" aria-label="Score distribution chart" role="img"></canvas></div>
                @else
                  <div class="chart-empty">
                    <span>No scores entered yet.</span>
                    <a href="{{ url('/staff/scores') }}" class="btn btn-ghost">Enter scores</a>
                  </div>
                @endif
              </div>
              <p class="insight">{{ $charts['scores']['insight'] }}</p>
            </section>

            <section class="card chart-card span-3">
              <div class="card-h">
                <div><h2>Students per class</h2><small>Current enrolment</small></div>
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

            {{-- MY CLASSES --}}
            <section class="card chart-card span-6">
              <div class="card-h">
                <div><h2>My classes</h2><small>Classes and subjects assigned to you</small></div>
                @if (count($classList))<span class="kpi">{{ count($classList) }} {{ Str::plural('class', count($classList)) }}</span>@endif
              </div>
              @if (count($classList))
                <div class="table-scroll">
                  <table class="class-table">
                    <thead>
                      <tr><th>Class</th><th>Level</th><th>Students</th><th>Subjects</th></tr>
                    </thead>
                    <tbody>
                      @foreach ($classList as $c)
                        <tr>
                          <td><b>{{ $c['name'] }}</b></td>
                          <td data-label="Level">{{ $c['level'] ?: '—' }}</td>
                          <td data-label="Students">{{ number_format($c['students']) }}</td>
                          <td>
                            @forelse ($c['subjects'] as $s)
                              <span class="chip">{{ $s }}</span>
                            @empty
                              <small>Timetable only</small>
                            @endforelse
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @else
                <div class="empty-note">No classes are assigned to you yet.</div>
              @endif
            </section>

          </div>
        </div>
      </div>

      {{-- RIGHT RAIL --}}
      <aside class="rail" aria-label="Profile, resources, deadlines and announcements">

        {{-- PROFILE --}}
        <section class="card">
          <div class="card-h"><h2>My profile</h2></div>
          <dl class="profile">
            <div><dt>Staff no.</dt><dd>{{ $stats['staff_number'] ?: '—' }}</dd></div>
            <div><dt>Position</dt><dd>{{ $stats['position'] ?: '—' }}</dd></div>
            <div><dt>Department</dt><dd>{{ $stats['department'] ?: '—' }}</dd></div>
            <div><dt>Status</dt><dd>{{ $stats['status'] }}</dd></div>
            <div><dt>Joined</dt><dd>{{ $stats['joined'] ?: '—' }}</dd></div>
          </dl>
        </section>

        {{-- RESOURCES --}}
        <section class="card">
          <div class="card-h">
            <h2>Resources</h2>
            <a href="{{ url('/staff/resources') }}" class="btn btn-ghost">Manage</a>
          </div>
          @if ($resources['total'] > 0)
            <div class="res-stats">
              <div><b>{{ $resources['approved'] }}</b><small>Approved</small></div>
              <div><b>{{ $resources['pending'] }}</b><small>Pending</small></div>
              <div><b>{{ $resources['rejected'] }}</b><small>Rejected</small></div>
            </div>
            <div class="res-stats">
              <div style="grid-column: span 2"><b>{{ number_format($resources['views']) }}</b><small>Total views</small></div>
              <div><b>{{ number_format($resources['likes']) }}</b><small>Likes</small></div>
            </div>
            <div class="timeline">
              @foreach ($resources['recent'] as $r)
                <div class="tl-item">
                  <div class="tl-body">
                    <b>{{ $r['title'] }}</b>
                    <span>{{ number_format($r['views']) }} views</span>
                  </div>
                  <span class="status-pill {{ $r['status'] }}">{{ $r['status'] }}</span>
                </div>
              @endforeach
            </div>
          @else
            <div class="empty-note">You have not uploaded any resources yet.</div>
          @endif
        </section>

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

        <section class="card">
          <div class="card-h">
            <h2>Announcements</h2>
            <a href="{{ url('/staff/announcements') }}" class="btn btn-ghost">View all</a>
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

      </aside>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  const root = document.documentElement;
  const buttons = document.querySelectorAll('.theme-switch [data-set-theme]');

  /* ---------- Theme switch ---------- */
  const stored = () => { try { return localStorage.getItem('gwiss_theme') || 'auto'; } catch (e) { return 'auto'; } };
  const syncButtons = t => buttons.forEach(b => b.classList.toggle('on', b.dataset.setTheme === t));

  function applyTheme(t) {
    try { localStorage.setItem('gwiss_theme', t); } catch (e) {}
    const dark = t === 'dark' || (t === 'auto' && matchMedia('(prefers-color-scheme: dark)').matches);
    root.setAttribute('data-theme', dark ? 'dark' : 'light');
    document.querySelector('meta[name="theme-color"]')?.setAttribute('content', dark ? '#04101F' : '#0A1F44');
    syncButtons(t);
  }
  buttons.forEach(b => b.addEventListener('click', () => {
    applyTheme(b.dataset.setTheme);
    const label = b.dataset.setTheme === 'auto' ? 'System theme' : b.dataset.setTheme + ' theme';
    window.GWISS?.toast?.('Switched to ' + label, 'success', 1400);
  }));
  syncButtons(stored());

  /* ---------- Live clock (Lagos time) ---------- */
  const clock = document.getElementById('liveClock');
  const tick = () => { if (clock) clock.textContent = new Date().toLocaleTimeString('en-NG', { hour: 'numeric', minute: '2-digit', timeZone: 'Africa/Lagos' }); };
  tick(); setInterval(tick, 30000);

  /* ---------- Charts ---------- */
  const D = @json($charts);
  const $ = id => document.getElementById(id);
  let charts = [];

  const palette = () => {
    const dark = root.getAttribute('data-theme') === 'dark';
    return {
      navy: dark ? '#4A96C9' : '#0A1F44', royal: '#2C6E9B', gold: '#C9A227',
      crimson: dark ? '#D9475C' : '#9B2033', green: dark ? '#3FA37F' : '#1F6B54',
      grid: dark ? 'rgba(255,255,255,.08)' : 'rgba(10,31,68,.08)',
      text: dark ? '#B8C4D9' : '#6B748A', card: dark ? '#0F1F3A' : '#FFFFFF'
    };
  };

  function build() {
    if (!window.Chart) return;
    charts.forEach(c => c.destroy()); charts = [];

    const p = palette();
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.font.size = 11;
    Chart.defaults.color = p.text;
    Chart.defaults.animation = reduce ? false : { duration: 700 };

    const tooltip = { backgroundColor: '#0A1F44', titleColor: '#fff', bodyColor: '#E8EEF8', padding: 10, cornerRadius: 8, boxPadding: 4 };
    const legend  = { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 14 } };
    const gridY   = { beginAtZero: true, grid: { color: p.grid }, border: { display: false }, ticks: { precision: 0 } };
    const gridX   = { grid: { display: false }, border: { display: false } };
    const base    = { responsive: true, maintainAspectRatio: false };
    const add     = (id, cfg) => charts.push(new Chart($(id), cfg));

    if (D.attendance.has && $('chAttendance')) add('chAttendance', {
      type: 'bar',
      data: { labels: D.attendance.labels, datasets: [
        { label: 'Present', data: D.attendance.present, backgroundColor: p.green,   borderRadius: 4, stack: 's' },
        { label: 'Late',    data: D.attendance.late,    backgroundColor: p.gold,    borderRadius: 4, stack: 's' },
        { label: 'Absent',  data: D.attendance.absent,  backgroundColor: p.crimson, borderRadius: 4, stack: 's' }
      ] },
      options: { ...base, plugins: { legend, tooltip },
        scales: { x: { ...gridX, stacked: true }, y: { ...gridY, stacked: true } } }
    });

    if (D.scores.has && $('chScores')) add('chScores', {
      type: 'bar',
      data: { labels: D.scores.labels.map(g => 'Grade ' + g),
              datasets: [{ label: 'Students', data: D.scores.data, borderRadius: 6,
                           backgroundColor: [p.green, p.royal, p.navy, p.gold, '#E08A3C', p.crimson] }] },
      options: { ...base, plugins: { legend: { display: false }, tooltip }, scales: { x: gridX, y: gridY } }
    });

    if (D.classes.has && $('chClasses')) add('chClasses', {
      type: 'bar',
      data: { labels: D.classes.labels,
              datasets: [{ label: 'Students', data: D.classes.data, backgroundColor: p.navy, borderRadius: 6, maxBarThickness: 26 }] },
      options: { ...base, indexAxis: 'y', plugins: { legend: { display: false }, tooltip }, scales: { x: gridY, y: gridX } }
    });

    if (D.assignments.has && $('chAssignments')) add('chAssignments', {
      type: 'doughnut',
      data: { labels: D.assignments.labels,
              datasets: [{ data: D.assignments.data, backgroundColor: [p.green, p.gold, p.crimson], borderColor: p.card, borderWidth: 3, hoverOffset: 6 }] },
      options: { ...base, cutout: '66%', plugins: { legend, tooltip } }
    });
  }

  document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', build) : build();

  // Redraw with the right colours whenever the theme changes
  new MutationObserver(() => { syncButtons(stored()); build(); })
    .observe(root, { attributes: true, attributeFilter: ['data-theme'] });
})();
</script>
@endpush