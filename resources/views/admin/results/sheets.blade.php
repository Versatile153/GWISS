@extends('layouts.admin')

@section('title', 'Report Cards')
@section('page_title', 'Report Cards')
@section('page_sub', 'Browse, publish and print student report cards')

@section('page_actions')
  <a href="{{ route('portal.admin.results.broadsheet', request()->only(['class_id', 'term', 'session'])) }}" class="btn btn-ghost">
    Broadsheet
  </a>
  <a href="{{ route('portal.admin.results.subjects', request()->only(['class_id', 'term', 'session'])) }}" class="btn btn-ghost">
    Manage Subjects
  </a>
  <a href="{{ route('portal.admin.results.import') }}" class="btn btn-gold">
    <svg class="i" style="width:16px;height:16px;margin-right:4px;"><use href="#i-file"/></svg> Import Results
  </a>
@endsection
@include('admin.results._flash')
@push('styles')
<style>
/* =========================================================
   FILTER BAR
   ========================================================= */
.filter-bar {
    display: grid;
    grid-template-columns: 1.4fr 1.2fr 1fr 1fr 1fr auto;
    gap: 14px;
    padding: 20px 22px;
    background: var(--bg-tint);
    border-bottom: 1px solid var(--line);
    align-items: end;
}
.filter-bar .form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}
.filter-bar label {
    font-size: .68rem;
    font-weight: 700;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: .06em;
}
.filter-bar select,
.filter-bar input {
    height: 40px;
    width: 100%;
    padding: 0 12px;
    border-radius: 10px;
    border: 1px solid var(--line);
    background: var(--card);
    font-size: .86rem;
    transition: border-color .15s, box-shadow .15s;
}
.filter-bar select:focus,
.filter-bar input:focus {
    outline: none;
    border-color: var(--brand-navy);
    box-shadow: 0 0 0 3px rgba(11, 31, 68, .08);
}
.filter-bar .btn-group { display: flex; gap: 8px; }
.filter-bar .btn { height: 40px; }

/* =========================================================
   LIST HEADER + BULK ACTIONS
   ========================================================= */
.rcards-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    padding: 18px 22px;
    border-bottom: 1px solid var(--line);
}
.rcards-head h2 {
    font-family: var(--head);
    font-size: 1.1rem;
    color: var(--ink);
    display: flex;
    align-items: center;
    gap: 10px;
}
.count-chip {
    display: inline-flex;
    align-items: center;
    padding: 2px 10px;
    border-radius: 999px;
    background: var(--bg-tint);
    border: 1px solid var(--line);
    font-size: .76rem;
    font-weight: 700;
    color: var(--muted);
}
.bulk-form { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.bulk-form .bulk-label {
    font-size: .7rem;
    font-weight: 700;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: .06em;
    margin-right: 2px;
}
.bulk-form .btn { min-height: 36px; padding: 4px 14px; font-size: .8rem; }
.btn-unpublish {
    background: #fff;
    color: #b45309;
    border: 1px solid #fcd9a8;
}
.btn-unpublish:hover { background: #fffbeb; }

/* =========================================================
   TABLE
   ========================================================= */
.rcards-table { width: 100%; border-collapse: collapse; min-width: 960px; }
.rcards-table th {
    padding: 13px 18px;
    text-align: left;
    font-size: .68rem;
    font-weight: 700;
    letter-spacing: .06em;
    color: var(--muted);
    text-transform: uppercase;
    background: var(--bg-tint);
    border-bottom: 1px solid var(--line);
    white-space: nowrap;
}
.rcards-table th.col-actions { text-align: right; }
.rcards-table td { padding: 14px 18px; vertical-align: middle; font-size: .88rem; }
.rcards-table tbody tr { border-bottom: 1px solid var(--line); transition: background .12s; }
.rcards-table tbody tr:hover { background: rgba(11, 31, 68, .025); }
.rcards-table tbody tr:last-child { border-bottom: 0; }

/* Student cell with avatar */
.student-cell { display: flex; align-items: center; gap: 12px; }
.avatar {
    width: 38px; height: 38px;
    border-radius: 50%;
    flex: none;
    display: grid; place-items: center;
    background: var(--brand-navy);
    color: #fff;
    font-size: .76rem;
    font-weight: 700;
    letter-spacing: .02em;
}
.student-meta { display: flex; flex-direction: column; min-width: 0; }
.student-meta strong { font-weight: 600; color: var(--ink); line-height: 1.25; }
.student-meta small {
    font-size: .72rem;
    color: var(--muted);
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
}

.class-tag {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 6px;
    background: var(--bg-tint);
    border: 1px solid var(--line);
    font-size: .76rem;
    font-weight: 600;
}

.pill {
    display: inline-flex;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: .72rem;
    font-weight: 700;
    white-space: nowrap;
    background: #eff6ff;
    color: #1e40af;
    border: 1px solid #bfdbfe;
}
.pill.none { background: #f3f4f6; color: #6b7280; border-color: #e5e7eb; }

/* Average chip */
.avg-chip {
    display: inline-flex;
    min-width: 58px;
    justify-content: center;
    padding: 4px 10px;
    border-radius: 8px;
    font-weight: 800;
    font-size: .84rem;
    font-variant-numeric: tabular-nums;
}
.avg-chip.good { background: #ecfdf5; color: #047857; }
.avg-chip.mid  { background: #fffbeb; color: #b45309; }
.avg-chip.low  { background: #fef2f2; color: #b91c1c; }
.avg-chip.none { background: #f3f4f6; color: #6b7280; }

/* Status badge */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: .72rem;
    font-weight: 700;
    white-space: nowrap;
}
.status-badge::before {
    content: '';
    width: 7px; height: 7px;
    border-radius: 50%;
    background: currentColor;
}
.status-badge.published { background: #ecfdf5; color: #047857; }
.status-badge.draft     { background: #fffbeb; color: #b45309; }

/* Actions */
.rcards-table .col-actions { text-align: right; white-space: nowrap; }
.row-actions { display: inline-flex; align-items: center; gap: 6px; justify-content: flex-end; }
.row-actions form { display: inline; margin: 0; }
.row-actions .btn { min-height: 34px; padding: 4px 12px; font-size: .78rem; }
.btn-publish {
    background: #fff;
    color: #047857;
    border: 1px solid #a7f3d0;
}
.btn-publish:hover { background: #ecfdf5; }

/* Empty state */
.rcards-empty { padding: 64px 20px; text-align: center; color: var(--muted); }
.rcards-empty .i { width: 48px; height: 48px; opacity: .35; margin-bottom: 12px; }
.rcards-empty h3 { font-family: var(--head); font-size: 1.2rem; color: var(--ink); margin-bottom: 4px; }
.rcards-empty .btn { margin-top: 16px; }

.rcards-pagination {
    padding: 16px;
    border-top: 1px solid var(--line);
    display: flex;
    justify-content: center;
}

/* =========================================================
   RESPONSIVE
   ========================================================= */
@media (max-width: 1100px) {
    .filter-bar { grid-template-columns: repeat(3, 1fr); }
    .filter-bar .btn-group { grid-column: 1 / -1; }
}

@media (max-width: 700px) {
    .filter-bar { grid-template-columns: 1fr 1fr; padding: 16px; gap: 12px; }
    .filter-bar .form-group:first-child { grid-column: 1 / -1; }
    .filter-bar .btn-group .btn { flex: 1; }

    .rcards-head { padding: 14px 16px; }
    .bulk-form { width: 100%; }
    .bulk-form .bulk-label { width: 100%; }
    .bulk-form .btn { flex: 1; }

    /* Table becomes stacked cards */
    .rcards-table { min-width: 0; }
    .rcards-table thead { display: none; }
    .rcards-table, .rcards-table tbody, .rcards-table tr, .rcards-table td {
        display: block;
        width: 100%;
    }
    .rcards-table tbody tr {
        border: 1px solid var(--line);
        border-radius: 14px;
        margin: 0 12px 12px;
        width: auto;
        padding: 14px;
        background: var(--card);
    }
    .rcards-table tbody tr:first-child { margin-top: 12px; }
    .rcards-table tbody tr:hover { background: var(--card); }
    .rcards-table td {
        padding: 7px 0;
        border: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        text-align: right;
    }
    .rcards-table td::before {
        content: attr(data-label);
        font-weight: 700;
        color: var(--muted);
        font-size: .7rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        text-align: left;
        flex: none;
    }
    /* Student becomes the card header */
    .rcards-table td.col-student {
        padding: 0 0 12px;
        margin-bottom: 6px;
        border-bottom: 1px solid var(--line);
        justify-content: flex-start;
        text-align: left;
    }
    .rcards-table td.col-student::before { content: none; }

    .rcards-table td.col-actions {
        padding-top: 12px;
        margin-top: 6px;
        border-top: 1px solid var(--line);
        display: block;
    }
    .rcards-table td.col-actions::before { content: none; }
    .row-actions { display: flex; flex-wrap: wrap; width: 100%; }
    .row-actions > .btn, .row-actions > form { flex: 1 1 calc(50% - 6px); }
    .row-actions .btn { width: 100%; text-align: center; justify-content: center; }
    .row-actions form .btn { width: 100%; }

    .rcards-table td.rcards-empty {
        display: block;
        text-align: center;
        padding: 40px 16px;
    }
    .rcards-table td.rcards-empty::before { content: none; }
}
</style>
@endpush

@section('content')
<div class="card">

  {{-- FILTER BAR --}}
  <form method="GET" action="{{ route('portal.admin.results.sheets') }}" class="filter-bar">
      <div class="form-group">
          <label for="f-name">Student Name</label>
          <input id="f-name" type="search" name="name" value="{{ request('name') }}" placeholder="Search name" autocomplete="off">
      </div>

      <div class="form-group">
          <label for="f-adm">Admission No.</label>
          <input id="f-adm" type="search" name="admission" value="{{ request('admission') }}" placeholder="e.g. ADM/2025/001" autocomplete="off">
      </div>

      <div class="form-group">
          <label for="f-class">Class</label>
          <select id="f-class" name="class_id">
              <option value="">All Classes</option>
              @foreach($classes as $class)
                  <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>
                      {{ $class->name }}
                  </option>
              @endforeach
          </select>
      </div>

      <div class="form-group">
          <label for="f-term">Term</label>
          <select id="f-term" name="term">
              <option value="">All Terms</option>
              <option value="First" @selected(request('term') === 'First')>First Term</option>
              <option value="Second" @selected(request('term') === 'Second')>Second Term</option>
              <option value="Third" @selected(request('term') === 'Third')>Third Term</option>
          </select>
      </div>

      <div class="form-group">
          <label for="f-session">Session</label>
          <input id="f-session" type="text" name="session" value="{{ request('session') }}" placeholder="e.g. 2025/2026">
      </div>

      <div class="btn-group">
          <button type="submit" class="btn btn-gold">Filter</button>
          @if(request()->hasAny(['name', 'admission', 'class_id', 'term', 'session']))
              <a href="{{ route('portal.admin.results.sheets') }}" class="btn btn-ghost">Clear</a>
          @endif
      </div>
  </form>

  {{-- LIST HEADER + BULK PUBLISH --}}
  <div class="rcards-head">
    <h2>
      Report Cards
      <span class="count-chip">{{ $sheets->total() }}</span>
    </h2>

    @if($sheets->total() > 0)
      <form method="POST" action="{{ route('portal.admin.results.sheets.bulk-publish') }}" class="bulk-form">
        @csrf
        @foreach(request()->only(['name', 'admission', 'class_id', 'term', 'session']) as $key => $value)
          <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach

        <span class="bulk-label">
          {{ request()->hasAny(['name', 'admission', 'class_id', 'term', 'session']) ? 'All matching results' : 'All results' }}
        </span>

        <button type="submit" name="action" value="publish" class="btn btn-gold"
                onclick="return confirm('Publish all {{ $sheets->total() }} report card(s) matching the current filters?')">
          Publish all
        </button>
        <button type="submit" name="action" value="unpublish" class="btn btn-unpublish"
                onclick="return confirm('Unpublish all {{ $sheets->total() }} report card(s) matching the current filters?')">
          Unpublish all
        </button>
      </form>
    @endif
  </div>

  {{-- TABLE --}}
  <div class="table-wrap">
    <table class="rcards-table">
      <thead>
        <tr>
          <th>Student</th>
          <th>Class</th>
          <th>Term</th>
          <th>Session</th>
          <th>Subjects</th>
          <th>Avg</th>
          <th>Status</th>
          <th class="col-actions">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($sheets as $sheet)
          @php
              $studentName = $sheet->student->name ?? '—';
              $adm         = $sheet->student?->studentRecord?->admission_number;
              $count       = $sheet->entries_count ?? 0;
              $isPublished = $sheet->status === 'published';
              $avg         = (float) $sheet->avg_score;
              $avgClass    = $count === 0 ? 'none' : ($avg >= 50 ? 'good' : ($avg >= 40 ? 'mid' : 'low'));
              $initials    = collect(explode(' ', trim($studentName)))
                                ->filter()->take(2)
                                ->map(fn ($n) => mb_strtoupper(mb_substr($n, 0, 1)))
                                ->implode('') ?: '?';
          @endphp
          <tr>
            <td class="col-student" data-label="Student">
              <div class="student-cell">
                <span class="avatar">{{ $initials }}</span>
                <span class="student-meta">
                  <strong>{{ $studentName }}</strong>
                  @if($adm)<small>{{ $adm }}</small>@endif
                </span>
              </div>
            </td>
            <td data-label="Class">
              <span class="class-tag">{{ $sheet->schoolClass->name ?? '—' }}</span>
            </td>
            <td data-label="Term">{{ $sheet->term }}</td>
            <td data-label="Session">{{ $sheet->session }}</td>
            <td data-label="Subjects">
              <span class="pill {{ $count ? '' : 'none' }}">
                {{ $count }} {{ \Illuminate\Support\Str::plural('subject', $count) }}
              </span>
            </td>
            <td data-label="Average">
              <span class="avg-chip {{ $avgClass }}">{{ number_format($avg, 2) }}</span>
            </td>
            <td data-label="Status">
              <span class="status-badge {{ $isPublished ? 'published' : 'draft' }}">
                {{ $isPublished ? 'Published' : 'Not published' }}
              </span>
            </td>
            <td class="col-actions" data-label="Actions">
              <div class="row-actions">
                <a href="{{ route('portal.admin.results.sheets.edit', $sheet) }}" class="btn btn-gold" title="Teacher/principal comments and ratings">Comments</a>
                <a href="{{ route('portal.admin.results.sheets.show', $sheet) }}" class="btn btn-ghost">View</a>
                <a href="{{ route('portal.admin.results.sheets.print', $sheet) }}" target="_blank" class="btn btn-ghost">Print</a>
                <a href="{{ route('portal.admin.results.sheets.manage', $sheet) }}" class="btn btn-ghost" title="Manage this class's subjects">Manage</a>
                <form method="POST" action="{{ route('portal.admin.results.sheets.publish', $sheet) }}">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="btn {{ $isPublished ? 'btn-unpublish' : 'btn-publish' }}">
                    {{ $isPublished ? 'Unpublish' : 'Publish' }}
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="rcards-empty">
              <svg class="i"><use href="#i-award"/></svg>
              <h3>No report cards found</h3>
              <p>Adjust your search or filters, or import results to generate report cards.</p>
              <a href="{{ route('portal.admin.results.import') }}" class="btn btn-gold">Import Results</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($sheets->hasPages())
    <div class="rcards-pagination">{{ $sheets->links() }}</div>
  @endif
</div>
@endsection