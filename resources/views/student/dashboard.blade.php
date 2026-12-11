@extends('layouts.student')

@section('title', 'Dashboard')
@section('hide_head', '1')

@push('styles')
<style>
/* ============================================================
   STUDENT DASHBOARD
   hero, KPI strip, then analytics beside a right rail.
   Container queries respond to the space next to the sidebar.
   ============================================================ */
.dash { --gap: clamp(12px, 1.8vw, 20px); container: dash / inline-size; display: grid; gap: var(--gap); }

/* ---------- Hero ---------- */
.hero-stu {
  position: relative; overflow: hidden; isolation: isolate; display: grid; gap: 14px;
  padding: clamp(20px, 3.5vw, 36px); border-radius: 20px; color: #fff;
  background: radial-gradient(circle at 90% 0%, rgb(242 138 46 / .22), transparent 50%),
              linear-gradient(125deg, var(--navy-deep), var(--navy) 60%, var(--navy-soft));
  border-block-end: 4px solid var(--flame);
}
.hero-stu::before {
  content: ''; position: absolute; inset-inline-end: -30px; inset-block: 0; inline-size: min(46%, 340px); z-index: -1;
  background: url('https://i.imgur.com/hVYde0j.png') center / contain no-repeat; opacity: .12; pointer-events: none;
}
.hero-stu .meta { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
.hero-stu .date-badge { padding: 5px 12px; border-radius: 999px; font-size: .78rem; font-weight: 600; color: #fff; background: rgb(255 255 255 / .1); border: 1px solid rgb(255 255 255 / .22); }
.hero-stu .live-clock { font-size: .85rem; color: var(--silver); font-variant-numeric: tabular-nums; }
.hero-stu h1 { font: 700 clamp(1.8rem, 4.6vw, 2.8rem)/1.08 var(--head); letter-spacing: -.02em; color: #fff; text-wrap: balance; overflow-wrap: anywhere; }
.hero-stu p { max-inline-size: 58ch; font-size: .95rem; line-height: 1.55; color: rgb(234 241 249 / .88); text-wrap: pretty; }
.hero-stu p strong { color: #fff; font-weight: 600; }
.hero-stu .acts { display: flex; flex-wrap: wrap; gap: 10px; }
.next-chip { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 12px; justify-self: start; max-inline-size: 100%; padding: 10px 14px; border-radius: 12px; font-size: .84rem; background: rgb(255 255 255 / .09); border: 1px solid rgb(255 255 255 / .2); }
.next-chip em { padding: 2px 9px; border-radius: 999px; font-size: .7rem; font-style: normal; font-weight: 700; background: var(--flame); color: #1B1205; }
.next-chip span { color: rgb(234 241 249 / .82); }
.btn-glass { background: rgb(255 255 255 / .1); color: #fff; border-color: rgb(255 255 255 / .3); }
.btn-glass:hover { background: rgb(255 255 255 / .18); }

/* ---------- Student profile ---------- */
.profile { display: grid; grid-template-columns: auto minmax(0, 1fr); gap: clamp(16px, 3vw, 28px); align-items: start; padding: clamp(18px, 2.5vw, 26px); }
.photo { position: relative; overflow: hidden; inline-size: 148px; aspect-ratio: 4 / 5; display: grid; place-items: center; border-radius: 16px; font: 700 2.6rem var(--head); color: #fff; background: linear-gradient(135deg, var(--navy), var(--navy-soft)); border: 3px solid var(--flame); }
.photo img { position: absolute; inset: 0; inline-size: 100%; block-size: 100%; object-fit: cover; object-position: center top; background: var(--bg-tint); }
.profile-info { display: grid; gap: 16px; min-inline-size: 0; }
.profile-head h2 { font: 700 1.45rem/1.2 var(--head); color: var(--ink); overflow-wrap: anywhere; }
.profile-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-block-start: 8px; }
.profile-tags span { padding: 4px 11px; border-radius: 999px; font-size: .75rem; font-weight: 600; color: var(--ink-soft); background: var(--bg-tint); border: 1px solid var(--line); overflow-wrap: anywhere; }
.facts { display: grid; gap: 14px 20px; grid-template-columns: repeat(auto-fill, minmax(min(100%, 150px), 1fr)); margin: 0; padding-block-start: 16px; border-block-start: 1px solid var(--line); }
.facts div { min-inline-size: 0; }
.facts dt { font-size: .72rem; color: var(--muted); }
.facts dd { margin: 2px 0 0; font-size: .88rem; font-weight: 600; color: var(--ink); overflow-wrap: anywhere; }
.profile-note { font-size: .85rem; color: var(--muted); }

/* ---------- KPI strip ---------- */
.kpis { display: grid; gap: var(--gap); grid-template-columns: minmax(0, 1fr); }
@container dash (min-width: 340px)  { .kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@container dash (min-width: 720px)  { .kpis { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@container dash (min-width: 1320px) { .kpis { grid-template-columns: repeat(6, minmax(0, 1fr)); } }
.kpi { display: grid; align-content: space-between; gap: 14px; min-inline-size: 0; padding: 18px; text-decoration: none; color: inherit; transition: transform .2s var(--ease), box-shadow .2s, border-color .2s; }
a.kpi:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); border-color: var(--line-strong); }
.kpi .top-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; }
.kpi .ic { inline-size: 42px; block-size: 42px; border-radius: 12px; display: grid; place-items: center; font-size: 19px; color: #fff; }
.kpi .trend { max-inline-size: 100%; overflow: hidden; text-overflow: ellipsis; padding: 3px 9px; border-radius: 999px; font-size: .7rem; font-weight: 600; white-space: nowrap; background: var(--bg-tint); color: var(--muted); }
.kpi .trend.up   { background: color-mix(in srgb, #1F9D70 15%, transparent); color: #0F7A55; }
.kpi .trend.warn { background: color-mix(in srgb, var(--flame) 18%, transparent); color: #B85A12; }
.kpi .trend.down { background: color-mix(in srgb, var(--crimson) 12%, transparent); color: var(--accent); }
[data-theme="dark"] .kpi .trend.up { color: #5FD3A5; }
[data-theme="dark"] .kpi .trend.warn { color: var(--brand-gold-light); }
.kpi b { display: block; font: 700 2.1rem/1 var(--head); letter-spacing: -.02em; color: var(--ink); font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.kpi b.money { font-size: 1.55rem; line-height: 1.35; }
.kpi span.lbl { display: block; margin-block-start: 4px; font-size: .82rem; color: var(--muted); }
.c-navy    { background: linear-gradient(135deg, var(--navy), var(--navy-soft)); }
.c-royal   { background: linear-gradient(135deg, var(--navy-soft), #3B7DB5); }
.c-flame   { background: var(--grad-flame); }
.c-crimson { background: linear-gradient(135deg, var(--crimson), var(--crimson-deep)); }
.c-green   { background: linear-gradient(135deg, #1F9D70, #0F7A55); }

/* ---------- Main layout ---------- */
.layout { display: grid; gap: var(--gap); grid-template-columns: minmax(0, 1fr); align-items: start; }
@container dash (min-width: 1000px) { .layout { grid-template-columns: minmax(0, 1fr) 340px; } }
.stack, .rail { display: grid; gap: var(--gap); min-inline-size: 0; }
.section-title { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 10px; }
.section-title h2 { font: 700 1.3rem var(--head); }
.section-title small { font-size: .78rem; color: var(--muted); }

/* ---------- Charts ---------- */
.charts-wrap { container: charts / inline-size; }
.charts { display: grid; gap: var(--gap); grid-template-columns: minmax(0, 1fr); }
.chart-card { display: flex; flex-direction: column; min-inline-size: 0; overflow: hidden; }
.chart-card .card-h { padding: 14px 18px; }
.chart-card .card-h h2 { font-size: 1.05rem; }
.chart-card .card-b { flex: 1; padding: 14px 18px 8px; }
.chart-box { position: relative; block-size: 220px; }
.chart-empty { display: grid; place-content: center; justify-items: center; gap: 10px; block-size: 220px; padding: 0 20px; text-align: center; font-size: .85rem; color: var(--muted); border: 1px dashed var(--line-strong); border-radius: 12px; }
.chart-insight { margin: 0 18px 16px; padding: 10px 12px; font-size: .8rem; line-height: 1.5; color: var(--ink-soft); background: var(--bg-tint); border: 1px solid var(--line); border-radius: 10px; text-wrap: pretty; }
@container charts (min-width: 640px) {
  .charts { grid-template-columns: repeat(6, minmax(0, 1fr)); }
  .span-4 { grid-column: span 4; } .span-3 { grid-column: span 3; } .span-2 { grid-column: span 2; }
}

/* ---------- My subjects: teacher + average meter ---------- */
#my-subjects, #video-lessons { scroll-margin-block-start: 90px; }
.subjects { display: grid; gap: 18px 28px; grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr)); }
.sub { display: grid; gap: 6px; min-inline-size: 0; }
.sub-top { display: flex; justify-content: space-between; gap: 10px; font-size: .86rem; }
.sub-top span { color: var(--ink-soft); font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.sub-top b { font-variant-numeric: tabular-nums; }
.sub small { font-size: .74rem; color: var(--muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.meter { block-size: 6px; border-radius: 6px; background: var(--bg-tint); overflow: hidden; }
.meter i { display: block; block-size: 100%; border-radius: inherit; background: var(--navy-soft); }
[data-theme="dark"] .meter i { background: #4A96C9; }
.meter i.low { background: var(--crimson); }
[data-theme="dark"] .meter i.low { background: var(--crimson-bright); }

/* ---------- My class ---------- */
.class-card { overflow: hidden; }
.class-facts { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-block-end: 16px; }
.class-name b { display: block; font: 700 1.7rem/1.15 var(--head); color: var(--ink); overflow-wrap: anywhere; }
.class-name span { font-size: .8rem; color: var(--muted); }
.mate-search { inline-size: min(100%, 240px); padding: 9px 12px; font: inherit; font-size: .85rem; color: var(--ink); background: var(--bg-tint); border: 1px solid var(--line-strong); border-radius: 10px; }
.mates { display: grid; gap: 10px; grid-template-columns: repeat(auto-fill, minmax(min(100%, 200px), 1fr)); max-block-size: 300px; overflow-y: auto; margin: 0; padding: 2px; list-style: none; }
.mate { display: flex; align-items: center; gap: 10px; min-inline-size: 0; padding: 9px 11px; border: 1px solid var(--line); border-radius: 12px; }
.mate[hidden] { display: none; }
.mate i { inline-size: 34px; block-size: 34px; flex: none; display: grid; place-items: center; border-radius: 50%; font-size: .74rem; font-style: normal; font-weight: 700; color: #fff; background: linear-gradient(135deg, var(--navy), var(--navy-soft)); }
.mate span { font-size: .84rem; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

/* ---------- Rail lists ---------- */
.rail .card { overflow: hidden; }
.up-row, .assign-row { display: flex; align-items: center; gap: 12px; padding: 13px 18px; border-block-end: 1px solid var(--line); text-decoration: none; color: inherit; transition: background .2s; }
.up-row:last-child, .assign-row:last-child { border-block-end: 0; }
a.assign-row:hover { background: var(--bg-tint); }
.up-row.is-now { background: linear-gradient(90deg, color-mix(in srgb, var(--flame) 12%, transparent), transparent); }
.up-row.is-done .up-when, .up-row.is-done .up-body { opacity: .55; }
.up-when { display: flex; flex-direction: column; min-inline-size: 70px; }
.up-when b { font-size: .78rem; font-weight: 700; color: var(--accent); }
.up-when span { font-size: .72rem; color: var(--muted); font-variant-numeric: tabular-nums; }
.up-body, .assign-body { flex: 1; min-inline-size: 0; }
.up-body b, .assign-body b { display: block; font-size: .88rem; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.up-body span, .assign-body span { display: block; font-size: .75rem; color: var(--muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.up-tag { padding: 3px 10px; border-radius: 999px; font-size: .7rem; font-weight: 600; background: var(--bg-tint); color: var(--muted); }
.up-tag.now { background: color-mix(in srgb, var(--flame) 20%, transparent); color: #B85A12; }
[data-theme="dark"] .up-tag.now { color: var(--brand-gold-light); }
.assign-ic { inline-size: 36px; block-size: 36px; border-radius: 10px; display: grid; place-items: center; flex: none; font-size: 16px; color: #fff; }
.assign-due { padding: 3px 9px; border-radius: 999px; font-size: .72rem; font-weight: 600; white-space: nowrap; background: var(--bg-tint); color: var(--muted); }
.assign-due.urgent { background: color-mix(in srgb, var(--crimson) 12%, transparent); color: var(--accent); }
.empty-note { padding: 28px 18px; text-align: center; font-size: .85rem; color: var(--muted); }
.dash-icon { inline-size: 1em; block-size: 1em; }

@container dash (max-width: 520px) {
  .profile { grid-template-columns: minmax(0, 1fr); justify-items: center; text-align: center; }
  .profile-info { justify-self: stretch; }
  .profile-tags { justify-content: center; }
  .facts { grid-template-columns: repeat(2, minmax(0, 1fr)); text-align: start; }
  .hero-stu .acts .btn { flex: 1; }
  .kpi { padding: 14px; }
  .kpi b { font-size: 1.7rem; }
  .kpi b.money { font-size: 1.25rem; }
  .chart-box, .chart-empty { block-size: 200px; }
}
@media (prefers-reduced-motion: reduce) { .dash * { transition: none !important; } }
</style>
@endpush

@section('content')
  @php
    $now = now('Africa/Lagos');
    $h = $now->hour;
    $first = explode(' ', trim(auth()->user()->name))[0];
    $greeting = $h < 12 ? 'Good morning' : ($h < 17 ? 'Good afternoon' : 'Good evening');

    $classInfo    = $classInfo ?? [];
    $mySubjects   = $classInfo['subjects'] ?? [];
    $classmates   = (int) ($classInfo['classmates'] ?? 0);
    $hasClass     = ! empty($classInfo['id']);
    $mates        = $classInfo['classmate_list'] ?? [];

    $profile      = $profile ?? null;
    $studentName  = $profile['name'] ?? auth()->user()->name;
    $initials     = $profile['initials'] ?? mb_strtoupper(mb_substr($first, 0, 1));
    $todayLessons = $todayLessons ?? [];
    $nextLesson   = $nextLesson ?? null;
    $resources    = $resources ?? [];

    $charts = $charts ?? [];
    $blank  = ['has' => false, 'labels' => [], 'data' => [], 'insight' => ''];
    $chartSubjects   = $charts['subjects']   ?? $blank;
    $chartTrend      = $charts['trend']      ?? $blank;
    $chartGrades     = $charts['grades']     ?? $blank;
    $chartAttendance = $charts['attendance'] ?? $blank;

    $trend    = $stats['trends'] ?? [];
    $avgTrend = $trend['avg']         ?? ['text' => $term ?? '', 'dir' => ''];
    $attTrend = $trend['attendance']  ?? ['text' => 'No records yet', 'dir' => ''];
    $asgTrend = $trend['assignments'] ?? ['text' => 'All caught up', 'dir' => 'up'];
    $subTrend = $trend['subjects']    ?? ['text' => '', 'dir' => ''];
    $resTrend = $trend['resources']   ?? ['text' => '', 'dir' => ''];
    $due      = (int) ($stats['assignments_due'] ?? 0);

    // The controller sends 0 when there are no records, so check the chart flags instead
    $avgValue = $chartSubjects['has']   ? ($stats['avg_score'] ?? 0) . '%'      : '—';
    $attValue = $chartAttendance['has'] ? ($stats['attendance_pct'] ?? 0) . '%' : '—';

    // fees_outstanding is a formatted string ("₦0", "₦25,000") or null when there is no fee data
    $feesOwed   = $stats['fees_outstanding'] ?? null;
    $feesAmount = $feesOwed === null ? null : (float) preg_replace('/[^0-9.]/', '', (string) $feesOwed);
    $feesTrend  = $feesAmount === null
        ? ['text' => 'No records', 'dir' => '']
        : ($feesAmount > 0 ? ['text' => 'Outstanding', 'dir' => 'down'] : ['text' => 'Cleared', 'dir' => 'up']);

    // Every class subject, joined to its average (all scored subjects, not only the top six)
    $subjectRows = [];
    foreach ($mySubjects as $s) {
        $subjectRows[mb_strtolower(trim($s['name']))] = ['name' => $s['name'], 'teacher' => $s['teacher'] ?? null, 'avg' => null];
    }
    foreach ($chartSubjects['labels'] as $i => $name) {
        $key = mb_strtolower(trim($name));
        $subjectRows[$key] = $subjectRows[$key] ?? ['name' => $name, 'teacher' => null, 'avg' => null];
        $subjectRows[$key]['avg'] = $chartSubjects['data'][$i] ?? null;
    }
    $subjectRows = collect($subjectRows)->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values();

    // [value, label, icon, colour, link, trend]
    $cards = [
      [$avgValue,                           'Average score',    '#i-award',     'c-royal',   url('/portal/student/results'),     $avgTrend],
      [$attValue,                           'Attendance',       '#i-check',     'c-navy',    url('/portal/student/attendance'),  $attTrend],
      [$due,                                'Assignments due',  '#i-clipboard', 'c-flame',   url('/portal/student/assignments'), $asgTrend],
      [$feesOwed ?? '—',                    'Fees outstanding', '#i-coin',      'c-crimson', url('/portal/student/fees'),        $feesTrend],
      [$stats['subjects'] ?? 0,             'My subjects',      '#dash-book',   'c-green',   '#my-subjects',                     $subTrend],
      [$stats['resources'] ?? 0,            'Video lessons',    '#dash-play',   'c-royal',   '#video-lessons',                   $resTrend],
    ];
  @endphp

  {{-- Icons used only on this page --}}
  <svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="dash-book" viewBox="0 0 24 24">
      <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 6c-2-1.5-4.500-2-8-2v14c3.500 0 6 .500 8 2 2-1.500 4.500-2 8-2V4c-3.500 0-6 .500-8 2zm0 0v14"/>
    </symbol>
    <symbol id="dash-play" viewBox="0 0 24 24">
      <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 5h18v14H3zM10 9l5 3-5 3z"/>
    </symbol>
  </svg>

  <div class="dash">

    <section class="hero-stu">
      <div class="meta">
        <span class="date-badge">{{ $now->format('l, j F Y') }}</span>
        <span class="live-clock" id="liveClock">{{ $now->format('g:i A') }}</span>
      </div>
      <div>
        <h1>{{ $greeting }}, {{ $first }}</h1>
        <p>
          @if ($hasClass)
            You are in <strong>{{ $className }}</strong>@if ($classmates > 0) with {{ $classmates }} {{ Str::plural('classmate', $classmates) }}@endif.
          @else
            You have not been assigned to a class yet.
          @endif
          @if ($due > 0)
            You have <strong>{{ $due }} {{ Str::plural('assignment', $due) }} due</strong>.
          @else
            You have no assignments due. Keep it up.
          @endif
        </p>
      </div>
      @if ($nextLesson)
        <div class="next-chip">
          <em>{{ $nextLesson['state'] === 'now' ? 'Now' : 'Next class' }}</em>
          <strong>{{ $nextLesson['subject'] }}</strong>
          <span>{{ implode(' · ', array_filter([$nextLesson['time'], $nextLesson['room'] ? 'Room: ' . $nextLesson['room'] : null, $nextLesson['teacher']])) }}</span>
        </div>
      @endif
      <div class="acts">
        <a href="{{ url('/portal/student/timetable') }}" class="btn btn-gold">View timetable</a>
        <a href="{{ url('/portal/student/assignments') }}" class="btn btn-glass">See assignments</a>
      </div>
    </section>

    <section class="card profile" aria-label="Student profile">
      <div class="photo">
        <span aria-hidden="true">{{ $initials }}</span>
        @if (!empty($profile['photo']))
          {{-- If the file is missing, the image removes itself and the initials show --}}
          <img src="{{ $profile['photo'] }}" alt="Passport photo of {{ $studentName }}" onerror="this.remove()">
        @endif
      </div>
      <div class="profile-info">
        <div class="profile-head">
          <h2>{{ $studentName }}</h2>
          <div class="profile-tags">
            @if (!empty($profile['admission_number']))<span>Admission no: {{ $profile['admission_number'] }}</span>@endif
            <span>Class: {{ $hasClass ? $className : 'Not assigned' }}</span>
            <span>{{ implode(' · ', array_filter([$term ?? null, $session ?? null])) }}</span>
          </div>
        </div>
        @if (!empty($profile['details']))
          <dl class="facts">
            @foreach ($profile['details'] as $factLabel => $factValue)
              <div><dt>{{ $factLabel }}</dt><dd>{{ $factValue }}</dd></div>
            @endforeach
          </dl>
        @elseif (!$profile)
          <p class="profile-note">Your student record has not been set up yet. Please contact the school office.</p>
        @endif
      </div>
    </section>

    <div class="kpis">
      @foreach ($cards as [$value, $label, $icon, $colour, $href, $chip])
        <a href="{{ $href }}" class="card kpi">
          <div class="top-row">
            <span class="ic {{ $colour }}"><svg class="i {{ str_starts_with($icon, '#dash-') ? 'dash-icon' : '' }}" aria-hidden="true"><use href="{{ $icon }}"/></svg></span>
            @if (!empty($chip['text']))<span class="trend {{ $chip['dir'] }}">{{ $chip['text'] }}</span>@endif
          </div>
          <div><b class="{{ str_starts_with((string) $value, '₦') ? 'money' : '' }}">{{ $value }}</b><span class="lbl">{{ $label }}</span></div>
        </a>
      @endforeach
    </div>

    <div class="layout">

      <div class="stack">
        <section class="card class-card" id="my-class">
          <div class="card-h"><h2>My class</h2></div>
          <div class="card-b">
            @if ($hasClass)
              <div class="class-facts">
                <div class="class-name">
                  <b>{{ $className }}</b>
                  <span>{{ implode(' · ', array_filter([$classInfo['level'] ?? null, $classmates . ' ' . Str::plural('classmate', $classmates)])) }}</span>
                </div>
                @if (count($mates) > 8)
                  <input type="search" id="mateSearch" class="mate-search" placeholder="Search classmates" aria-label="Search classmates" autocomplete="off">
                @endif
              </div>
              @if (count($mates))
                <ul class="mates" id="mateList" aria-label="Classmates in {{ $className }}">
                  @foreach ($mates as $mate)
                    @php
                      $initials = collect(preg_split('/\s+/u', trim($mate['name']), -1, PREG_SPLIT_NO_EMPTY))
                          ->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                    @endphp
                    <li class="mate"><i aria-hidden="true">{{ $initials }}</i><span title="{{ $mate['name'] }}">{{ $mate['name'] }}</span></li>
                  @endforeach
                </ul>
                <div class="empty-note" id="mateNone" role="status" hidden>No classmate matches your search.</div>
              @else
                <div class="empty-note">No other students have been added to this class yet.</div>
              @endif
            @else
              <div class="empty-note">You have not been assigned to a class yet.</div>
            @endif
          </div>
        </section>

        <div class="section-title">
          <h2>My performance</h2>
          <small>{{ implode(' · ', array_filter([$term ?? null, $session ?? null])) }}</small>
        </div>

        <div class="charts-wrap">
          <div class="charts">

            <section class="card chart-card span-4">
              <div class="card-h"><h2>Subject performance</h2></div>
              <div class="card-b">
                @if ($chartSubjects['has'])
                  <div class="chart-box"><canvas id="chartSubjects" role="img" aria-label="Subject performance chart"></canvas></div>
                @else
                  <div class="chart-empty">No subject scores recorded yet.</div>
                @endif
              </div>
              @if ($chartSubjects['has'] && !empty($chartSubjects['insight']))<p class="chart-insight">{{ $chartSubjects['insight'] }}</p>@endif
            </section>

            <section class="card chart-card span-2">
              <div class="card-h"><h2>Grade distribution</h2></div>
              <div class="card-b">
                @if ($chartGrades['has'])
                  <div class="chart-box"><canvas id="chartGrades" role="img" aria-label="Grade distribution chart"></canvas></div>
                @else
                  <div class="chart-empty">No grades yet.</div>
                @endif
              </div>
              @if ($chartGrades['has'] && !empty($chartGrades['insight']))<p class="chart-insight">{{ $chartGrades['insight'] }}</p>@endif
            </section>

            <section class="card chart-card span-3">
              <div class="card-h"><h2>Term progress</h2></div>
              <div class="card-b">
                @if ($chartTrend['has'])
                  <div class="chart-box"><canvas id="chartTrend" role="img" aria-label="Term progress chart"></canvas></div>
                @else
                  <div class="chart-empty">{{ $chartTrend['insight'] ?: 'Results from more terms will show your progress here.' }}</div>
                @endif
              </div>
              @if ($chartTrend['has'] && !empty($chartTrend['insight']))<p class="chart-insight">{{ $chartTrend['insight'] }}</p>@endif
            </section>

            <section class="card chart-card span-3">
              <div class="card-h"><h2>Attendance trend</h2></div>
              <div class="card-b">
                @if ($chartAttendance['has'])
                  <div class="chart-box"><canvas id="chartAttendance" role="img" aria-label="Attendance trend chart"></canvas></div>
                @else
                  <div class="chart-empty">{{ $chartAttendance['insight'] ?: 'No attendance has been recorded for you yet.' }}</div>
                @endif
              </div>
              @if ($chartAttendance['has'] && !empty($chartAttendance['insight']))<p class="chart-insight">{{ $chartAttendance['insight'] }}</p>@endif
            </section>

          </div>
        </div>

        <section class="card" id="my-subjects">
          <div class="card-h"><h2>My subjects</h2><a href="{{ url('/portal/student/results') }}" class="btn btn-ghost">Full results</a></div>
          <div class="card-b">
            @if ($subjectRows->isNotEmpty())
              <div class="subjects">
                @foreach ($subjectRows as $row)
                  @php $pct = $row['avg'] === null ? 0 : max(0, min(100, (float) $row['avg'])); @endphp
                  <div class="sub">
                    <div class="sub-top"><span title="{{ $row['name'] }}">{{ $row['name'] }}</span><b>{{ $row['avg'] ?? '—' }}</b></div>
                    <div class="meter" role="img" aria-label="{{ $row['name'] }}: {{ $row['avg'] ?? 'no score yet' }}"><i class="{{ $pct < 40 ? 'low' : '' }}" style="inline-size: {{ $pct }}%"></i></div>
                    <small>{{ $row['teacher'] ?: 'Teacher not assigned' }}</small>
                  </div>
                @endforeach
              </div>
            @else
              <div class="empty-note">No subjects have been added to your class yet.</div>
            @endif
          </div>
        </section>
      </div>

      <aside class="rail" aria-label="Schedule, assignments and lessons">

        <section class="card">
          <div class="card-h"><h2>Today's classes</h2><a href="{{ url('/portal/student/timetable') }}" class="btn btn-ghost">Full week</a></div>
          @forelse ($todayLessons as $lesson)
            @php
              [$start, $end] = array_pad(explode(' – ', $lesson['time'], 2), 2, '');
              $isNow  = $lesson['state'] === 'now';
              $isDone = $lesson['state'] === 'done';
              $isNext = ! $isNow && ! $isDone && $lesson === $nextLesson;
            @endphp
            <div class="up-row {{ $isNow ? 'is-now' : '' }} {{ $isDone ? 'is-done' : '' }}">
              <div class="up-when"><b>{{ $start ?: '—' }}</b><span>{{ $end }}</span></div>
              <div class="up-body">
                <b>{{ $lesson['subject'] }}</b>
                <span>{{ implode(' · ', array_filter([$lesson['teacher'], $lesson['room'] ? 'Room: ' . $lesson['room'] : null])) }}</span>
              </div>
              <span class="up-tag {{ $isNow || $isNext ? 'now' : '' }}">{{ $isNow ? 'Now' : ($isDone ? 'Done' : ($isNext ? 'Next' : 'Later')) }}</span>
            </div>
          @empty
            <div class="empty-note">No classes on the timetable for today.</div>
          @endforelse
        </section>

        <section class="card">
          <div class="card-h"><h2>Coming up</h2></div>
          @forelse ($upcoming ?? [] as $item)
            <div class="up-row {{ $item['is_now'] ? 'is-now' : '' }}">
              <div class="up-when"><b>{{ $item['day'] }}</b><span>{{ $item['time'] }}</span></div>
              <div class="up-body"><b>{{ $item['title'] }}</b><span>{{ $item['sub'] }}</span></div>
              <span class="up-tag {{ $item['is_now'] ? 'now' : '' }}">{{ $item['is_now'] ? 'Today' : 'Soon' }}</span>
            </div>
          @empty
            <div class="empty-note">No upcoming deadlines or exams.</div>
          @endforelse
        </section>

        <section class="card">
          <div class="card-h"><h2>Assignments</h2><a href="{{ url('/portal/student/assignments') }}" class="btn btn-ghost">View all</a></div>
          @forelse ($assignments as $assignment)
            <a href="{{ url('/portal/student/assignments') }}" class="assign-row">
              <span class="assign-ic c-flame"><svg class="i" aria-hidden="true"><use href="#i-clipboard"/></svg></span>
              <div class="assign-body"><b>{{ $assignment['title'] }}</b><span>{{ $assignment['subject'] }}, {{ $className }}</span></div>
              <span class="assign-due {{ !empty($assignment['urgent']) ? 'urgent' : '' }}">{{ $assignment['due'] }}</span>
            </a>
          @empty
            <div class="empty-note">No pending assignments. You are all caught up.</div>
          @endforelse
        </section>

        <section class="card" id="video-lessons">
          <div class="card-h"><h2>Latest video lessons</h2></div>
          @forelse ($resources as $video)
            <div class="assign-row">
              <span class="assign-ic c-royal"><svg class="i dash-icon" aria-hidden="true"><use href="#dash-play"/></svg></span>
              <div class="assign-body"><b title="{{ $video['title'] }}">{{ $video['title'] }}</b><span>{{ $video['subject'] }}</span></div>
              @if (!empty($video['duration']))<span class="assign-due">{{ $video['duration'] }}</span>@endif
            </div>
          @empty
            <div class="empty-note">No video lessons available yet.</div>
          @endforelse
        </section>

      </aside>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  /* Clock in Lagos time */
  const clock = document.getElementById('liveClock');
  const tick = () => { if (clock) clock.textContent = new Date().toLocaleTimeString('en-NG', { hour: 'numeric', minute: '2-digit', timeZone: 'Africa/Lagos' }); };
  tick(); setInterval(tick, 30000);

  /* Classmate search */
  const search = document.getElementById('mateSearch');
  if (search) search.addEventListener('input', () => {
    const q = search.value.trim().toLowerCase();
    let shown = 0;
    document.querySelectorAll('#mateList .mate').forEach(li => {
      li.hidden = !li.textContent.toLowerCase().includes(q);
      if (!li.hidden) shown++;
    });
    document.getElementById('mateNone').hidden = shown > 0;
  });

  if (typeof Chart === 'undefined') return;
  const root = document.documentElement;
  const D = { subjects: @json($chartSubjects), grades: @json($chartGrades), trend: @json($chartTrend), att: @json($chartAttendance) };
  const $ = id => document.getElementById(id);
  let charts = [];

  const palette = () => {
    const dark = root.getAttribute('data-theme') === 'dark';
    return {
      navy: dark ? '#4A96C9' : '#062F52', royal: dark ? '#4A96C9' : '#0B4170', flame: '#F28A2E',
      crimson: dark ? '#E04A55' : '#9B0F17', green: dark ? '#3FA37F' : '#1F9D70',
      grid: dark ? 'rgba(255,255,255,.08)' : 'rgba(6,47,82,.08)',
      text: dark ? '#B7C5D8' : '#667489', card: dark ? '#0C2238' : '#FFFFFF'
    };
  };

  function build() {
    charts.forEach(c => c.destroy()); charts = [];
    const p = palette();
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
    Chart.defaults.font.size = 11;
    Chart.defaults.color = p.text;
    Chart.defaults.animation = reduce ? false : { duration: 700 };

    const base  = { responsive: true, maintainAspectRatio: false };
    const tip   = { backgroundColor: '#041E36', titleColor: '#fff', bodyColor: '#E8EEF8', padding: 10, cornerRadius: 8 };
    const gridY = { beginAtZero: true, suggestedMax: 100, grid: { color: p.grid }, border: { display: false } };
    const gridX = { grid: { display: false }, border: { display: false } };
    const add = (id, cfg) => { if ($(id)) charts.push(new Chart($(id), cfg)); };
    const line = (labels, data, colour) => ({
      type: 'line',
      data: { labels, datasets: [{ data, borderColor: colour, backgroundColor: colour + '22', fill: true, tension: .35, pointRadius: 4, pointBackgroundColor: colour, borderWidth: 2 }] },
      options: { ...base, plugins: { legend: { display: false }, tooltip: tip }, scales: { y: gridY, x: gridX } }
    });

    if (D.subjects.has) add('chartSubjects', {
      type: 'bar',
      data: { labels: D.subjects.labels, datasets: [{ data: D.subjects.data, backgroundColor: p.navy, borderRadius: 6, maxBarThickness: 42 }] },
      options: { ...base, plugins: { legend: { display: false }, tooltip: tip }, scales: { y: gridY, x: gridX } }
    });

    if (D.grades.has) add('chartGrades', {
      type: 'doughnut',
      data: { labels: D.grades.labels, datasets: [{ data: D.grades.data, borderColor: p.card, borderWidth: 3,
        backgroundColor: [p.green, p.royal, p.navy, p.flame, p.crimson, '#7A0A10'] }] },
      options: { ...base, cutout: '62%', plugins: { tooltip: tip, legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 12 } } } }
    });

    if (D.trend.has) add('chartTrend', line(D.trend.labels, D.trend.data, p.royal));
    if (D.att.has)   add('chartAttendance', line(D.att.labels, D.att.data, p.flame));
  }

  build();
  // Redraw with the right colours whenever the theme changes
  new MutationObserver(build).observe(root, { attributes: true, attributeFilter: ['data-theme'] });
});
</script>
@endpush