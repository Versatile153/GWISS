@extends('layouts.admin')

@section('title', 'Scores')
@section('role_name', 'Admin Portal')
@section('page_title', 'Scores')
@section('page_sub', 'Audit raw score entries across all classes, terms, and subjects.')

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.students') }}"><svg class="i"><use href="#i-users"/></svg> Students</a>
  <a href="{{ route('portal.admin.academics') }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.results') }}" class="on"><svg class="i"><use href="#i-award"/></svg> Results</a>
  <a href="{{ route('portal.admin.finance') }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  .sc { display: flex; flex-direction: column; gap: 16px; }
  .panel { background: var(--card); border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 2px 8px rgba(10,31,68,.04); }

  /* Stats */
  .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); }
  .stat { padding: 16px 18px; min-width: 0; }
  .stat + .stat { border-left: 1px solid var(--line); }
  .stat b { display: block; font-family: var(--head); font-size: 1.4rem; line-height: 1.1; color: var(--ink); }
  .stat span { display: block; font-size: .75rem; color: var(--muted); font-weight: 600; }

  /* Filter bar */
  .toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; padding: 14px 18px; border-bottom: 1px solid var(--line); }
  .toolbar select {
    height: 40px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--line);
    background: var(--card); color: var(--ink); font-family: inherit; font-size: .85rem;
    outline: none; cursor: pointer;
  }
  .toolbar select:focus { border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(212,175,55,.15); }
  .toolbar .btn-sm { height: 38px; padding: 0 14px; font-size: .82rem; }

  /* Table */
  .data-table { width: 100%; border-collapse: collapse; text-align: left; }
  .data-table th { padding: 12px 18px; background: var(--bg-tint); font-size: .72rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; white-space: nowrap; }
  .data-table td { padding: 12px 18px; border-top: 1px solid var(--line); font-size: .85rem; color: var(--ink); vertical-align: middle; }
  .data-table tbody tr:hover { background: var(--bg-tint); }
  .main-line { display: block; font-weight: 600; }
  .sub-line { display: block; margin-top: 2px; font-size: .76rem; color: var(--muted); }
  .mono { font-family: monospace; }
  .score-chip { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 6px; font-weight: 700; font-size: .8rem; }
  .score-a { background: #ecfdf5; color: #065f46; }
  .score-b { background: #eff6ff; color: #1d4ed8; }
  .score-c { background: #fffbeb; color: #92400e; }
  .score-d { background: #fff7ed; color: #9a3412; }
  .score-f { background: #fef2f2; color: #991b1b; }

  .empty { padding: 48px 20px; text-align: center; color: var(--muted); font-size: .9rem; }
  .empty h3 { margin: 0 0 4px; font-family: var(--head); font-size: 1.15rem; color: var(--ink); }

  .pager { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 14px 18px; border-top: 1px solid var(--line); font-size: .82rem; color: var(--muted); }
  .pager div { display: flex; align-items: center; gap: 10px; }
  .pager .off { opacity: .45; pointer-events: none; }

  @media (max-width: 900px) {
    .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .stat:nth-child(3) { border-left: 0; }
    .stat:nth-child(n+3) { border-top: 1px solid var(--line); }
    .data-table, .data-table tbody, .data-table td { display: block; }
    .data-table thead { display: none; }
    .data-table tbody tr { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; padding: 16px; border-top: 1px solid var(--line); }
    .data-table td { padding: 0; border: 0; }
    .data-table td.c-name { grid-column: 1 / -1; }
    .data-table td[data-label]::before { content: attr(data-label); display: block; margin-bottom: 4px; font-size: .66rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); }
  }
</style>
@endpush

@section('content')

  <div class="sc">

    {{-- Stats --}}
    <div class="panel stats">
      <div class="stat"><b>{{ number_format($stats['total']) }}</b><span>Score entries</span></div>
      <div class="stat"><b>{{ number_format($stats['students']) }}</b><span>Students with scores</span></div>
      <div class="stat"><b>{{ number_format($stats['subjects']) }}</b><span>Subjects</span></div>
      <div class="stat"><b>{{ number_format($stats['avg'], 1) }}%</b><span>School average</span></div>
    </div>

    {{-- Table --}}
    <div class="panel">
      <form method="GET" action="{{ route('portal.admin.scores') }}" class="toolbar">
        <select name="class" onchange="this.form.submit()" aria-label="Class">
          <option value="">All classes</option>
          @foreach($classes as $c)
            <option value="{{ $c->id }}" @selected($class == $c->id)>{{ $c->name }}</option>
          @endforeach
        </select>

        <select name="term" onchange="this.form.submit()" aria-label="Term">
          <option value="">All terms</option>
          @foreach($terms as $t)
            <option value="{{ $t }}" @selected($term === $t)>{{ $t }}</option>
          @endforeach
        </select>

        <select name="session" onchange="this.form.submit()" aria-label="Session">
          <option value="">All sessions</option>
          @foreach($sessions as $s)
            <option value="{{ $s }}" @selected($session === $s)>{{ $s }}</option>
          @endforeach
        </select>

        <select name="subject" onchange="this.form.submit()" aria-label="Subject">
          <option value="">All subjects</option>
          @foreach($subjects as $sub)
            <option value="{{ $sub }}" @selected($subject === $sub)>{{ $sub }}</option>
          @endforeach
        </select>

        @if($class || $term || $session || $subject)
          <a href="{{ route('portal.admin.scores') }}" class="btn btn-ghost btn-sm">Clear filters</a>
        @endif
      </form>

      <table class="data-table">
        <thead>
          <tr>
            <th>Student</th>
            <th>Class</th>
            <th>Subject</th>
            <th>Term / Session</th>
            <th>Score</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($scores as $score)
            @php
              $total   = (float) ($score->total ?? 0);
              $tone    = $total >= 75 ? 'a' : ($total >= 60 ? 'b' : ($total >= 50 ? 'c' : ($total >= 40 ? 'd' : 'f')));
              // scores.student_id is a students.id, so use the student profile.
              $profile = $score->studentProfile;
              $cls     = $score->schoolClass?->name ?? $profile?->class_level ?? '—';
            @endphp
            <tr>
              <td class="c-name">
                <span class="main-line">{{ $profile?->full_name ?: 'Unknown student' }}</span>
                <span class="sub-line">{{ $profile?->admission_number ?: ($profile?->user?->email ?? '') }}</span>
              </td>
              <td data-label="Class"><span class="mono">{{ $cls }}</span></td>
              <td data-label="Subject">{{ $score->subject }}</td>
              <td data-label="Term / Session">{{ $score->term }}, {{ $score->session }}</td>
              <td data-label="Score">
                <span class="score-chip score-{{ $tone }}">{{ rtrim(rtrim(number_format($total, 2), '0'), '.') }}</span>
              </td>
              <td style="text-align:right;">
                <a href="{{ route('portal.admin.scores.show', $score) }}" class="btn btn-ghost btn-sm">View</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="empty">
                <h3>No scores found</h3>
                No score entries match the selected filters.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>

      @if($scores->hasPages())
        <nav class="pager" aria-label="Pagination">
          <span>Showing {{ $scores->firstItem() }} to {{ $scores->lastItem() }} of {{ $scores->total() }}</span>
          <div>
            <a class="btn btn-ghost btn-sm {{ $scores->onFirstPage() ? 'off' : '' }}" href="{{ $scores->previousPageUrl() ?? '#' }}">Previous</a>
            <span>Page {{ $scores->currentPage() }} of {{ $scores->lastPage() }}</span>
            <a class="btn btn-ghost btn-sm {{ $scores->hasMorePages() ? '' : 'off' }}" href="{{ $scores->nextPageUrl() ?? '#' }}">Next</a>
          </div>
        </nav>
      @endif
    </div>

  </div>

@endsection