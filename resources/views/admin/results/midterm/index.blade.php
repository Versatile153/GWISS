@extends('layouts.admin')

@section('title', 'Mid-Term Results')
@section('page_title', 'All Mid-Term Results')
@section('page_sub', 'View, edit, and print mid-term assessments across all classes')

@section('content')

<style>
  .mt-wrap { display:grid; gap:18px; }

  /* ---------- Alert ---------- */
  .mt-alert {
    background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46;
    padding:12px 14px; border-radius:12px; margin-bottom:16px;
    font-size:.92rem; line-height:1.4;
  }

  /* ---------- Filters ---------- */
  .mt-filters { margin-bottom:18px; }
  .mt-filter-form {
    display:grid; gap:12px;
    grid-template-columns:repeat(2, minmax(0,1fr)) auto;
    align-items:end;
  }
  .mt-field label {
    display:block; font-size:.72rem; font-weight:700;
    text-transform:uppercase; letter-spacing:.03em;
    color:var(--muted); margin-bottom:5px;
  }
  .mt-field select {
    width:100%; height:44px; padding:0 12px; border-radius:10px;
    border:1px solid var(--line); background:#fff; font-size:.95rem;
    color:var(--ink);
  }
  .mt-field select:focus-visible,
  .mt-btn:focus-visible { outline:2px solid var(--brand-navy); outline-offset:2px; }
  .mt-filter-actions { display:flex; gap:8px; }
  .mt-filter-actions .btn {
    height:44px; display:inline-flex; align-items:center;
    justify-content:center; white-space:nowrap;
  }
  .mt-count { font-size:.82rem; color:var(--muted); margin:0 0 12px; }

  /* ---------- Student card ---------- */
  .mt-card { overflow:hidden; }
  .mt-head {
    display:flex; justify-content:space-between; align-items:center;
    gap:14px; padding:16px 20px; flex-wrap:wrap;
    border-bottom:1px solid var(--line);
  }
  .mt-id { display:flex; align-items:center; gap:12px; min-width:0; flex:1 1 240px; }
  .mt-avatar {
    width:42px; height:42px; flex:0 0 42px; border-radius:50%;
    background:var(--brand-navy); color:#fff; font-weight:700; font-size:.9rem;
    display:flex; align-items:center; justify-content:center;
  }
  .mt-name { margin:0; font-size:1.05rem; line-height:1.25; overflow-wrap:anywhere; }
  .mt-meta { font-size:.82rem; color:var(--muted); margin-top:2px; }
  .mt-meta b { color:var(--ink); font-weight:600; }
  .mt-actions { display:flex; gap:8px; flex:0 0 auto; }
  .mt-actions .btn {
    display:inline-flex; align-items:center; justify-content:center;
    min-height:40px; white-space:nowrap;
  }

  /* ---------- Table ---------- */
  .mt-table { width:100%; border-collapse:collapse; }
  .mt-table th {
    padding:11px 20px; font-size:.72rem; color:var(--muted);
    text-transform:uppercase; letter-spacing:.03em; text-align:center;
    background:var(--bg-tint); border-bottom:1px solid var(--line);
  }
  .mt-table th:first-child, .mt-table td:first-child { text-align:left; }
  .mt-table td {
    padding:12px 20px; text-align:center; border-bottom:1px solid var(--line);
    font-variant-numeric:tabular-nums;
  }
  .mt-table tbody tr:last-child td { border-bottom:0; }
  .mt-subject { font-weight:600; }
  .mt-total { font-weight:700; color:var(--brand-navy); }

  .mt-grade {
    display:inline-block; min-width:34px; padding:4px 10px;
    border-radius:99px; font-weight:700; font-size:.8rem; text-align:center;
  }
  .g-good { background:#ecfdf5; color:#065f46; }
  .g-ok   { background:#eff6ff; color:#1d4ed8; }
  .g-warn { background:#fffbeb; color:#b45309; }
  .g-bad  { background:#fef2f2; color:#991b1b; }

  /* ---------- Empty state ---------- */
  .mt-empty { text-align:center; padding:56px 20px; color:var(--muted); }
  .mt-empty p:first-child { font-weight:600; color:var(--ink); margin:0 0 6px; }
  .mt-empty p:last-child { font-size:.88rem; margin:0; }

  /* ---------- Tablet ---------- */
  @media (max-width: 820px) {
    .mt-filter-form { grid-template-columns:repeat(2, minmax(0,1fr)); }
    .mt-filter-actions { grid-column:1 / -1; }
    .mt-filter-actions .btn { flex:1; }
    .mt-table th, .mt-table td { padding:11px 14px; }
  }

  /* ---------- Phone ---------- */
  @media (max-width: 640px) {
    .mt-filter-form { grid-template-columns:1fr; }

    .mt-head { padding:14px; }
    .mt-actions { width:100%; }
    .mt-actions .btn { flex:1; }

    /* Table rows become stacked cards */
    .mt-table, .mt-table tbody, .mt-table tr, .mt-table td { display:block; width:100%; }
    .mt-table thead {
      position:absolute; width:1px; height:1px; overflow:hidden;
      clip:rect(0 0 0 0); white-space:nowrap;
    }
    .mt-table tbody tr {
      padding:12px 14px; border-bottom:1px solid var(--line);
      display:grid; grid-template-columns:1fr auto; gap:6px 12px; align-items:center;
    }
    .mt-table tbody tr:last-child { border-bottom:0; }
    .mt-table td { padding:0; border:0; text-align:left; }

    .mt-table td.c-subject { grid-column:1; grid-row:1; font-size:.98rem; }
    .mt-table td.c-grade   { grid-column:2; grid-row:1; text-align:right; }
    .mt-table td.c-tma,
    .mt-table td.c-cat,
    .mt-table td.c-total {
      grid-column:1 / -1; display:flex; justify-content:space-between;
      font-size:.88rem; color:var(--muted);
    }
    .mt-table td.c-tma::before,
    .mt-table td.c-cat::before,
    .mt-table td.c-total::before { content:attr(data-label); }
    .mt-table td.c-tma, .mt-table td.c-cat { color:var(--ink); }
    .mt-table td.c-total { color:var(--brand-navy); padding-top:6px; border-top:1px dashed var(--line); }
  }
</style>

@if(session('status'))
  <div class="mt-alert" role="status">{{ session('status') }}</div>
@endif

{{-- Filters --}}
<div class="card mt-filters">
  <div class="card-b">
    <form method="GET" action="{{ route('portal.admin.results.midterm') }}" class="mt-filter-form">

      <div class="mt-field">
        <label for="f-class">Class</label>
        <select id="f-class" name="class_level">
          <option value="">All Classes</option>
          @foreach($classes as $class)
            <option value="{{ $class->name }}" {{ $classFilter == $class->name ? 'selected' : '' }}>{{ $class->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="mt-field">
        <label for="f-subject">Subject</label>
        <select id="f-subject" name="subject_id">
          <option value="">All Subjects</option>
          @foreach($subjects as $subject)
            <option value="{{ $subject->id }}" {{ $subjectFilter == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="mt-filter-actions">
        <button type="submit" class="btn btn-navy">Filter</button>
        <a href="{{ route('portal.admin.results.midterm') }}" class="btn btn-ghost">Reset</a>
      </div>
    </form>
  </div>
</div>

@if($groupedResults->count())
  <p class="mt-count">{{ $groupedResults->count() }} {{ \Illuminate\Support\Str::plural('student', $groupedResults->count()) }}</p>
@endif

{{-- Results grouped by student --}}
<div class="mt-wrap">
  @forelse($groupedResults as $studentId => $results)
    @php
      $student     = $results->first()->student;
      $studentName = $student->name ?? 'Unknown Student';
      $classId     = $results->first()->school_class_id;
      $average     = round($results->avg('total'), 1);

      $initials = collect(preg_split('/\s+/', trim($studentName)))
        ->filter()->take(2)
        ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');
    @endphp

    <div class="card mt-card">
      <div class="mt-head">
        <div class="mt-id">
          <div class="mt-avatar" aria-hidden="true">{{ $initials ?: '?' }}</div>
          <div style="min-width:0;">
            <h2 class="mt-name">{{ $studentName }}</h2>
            <div class="mt-meta">
              ID: {{ $student->admission_number ?? $studentId }}
              &middot; {{ $results->count() }} {{ \Illuminate\Support\Str::plural('subject', $results->count()) }}
              &middot; Avg <b>{{ $average }}</b>
            </div>
          </div>
        </div>

        <div class="mt-actions">
          <a href="{{ route('portal.admin.results.midterm.edit', ['studentId' => $studentId, 'class_id' => $classId]) }}" class="btn btn-ghost">
            ✏️ Edit Scores
          </a>
          <a href="{{ route('portal.admin.results.midterm.print', ['studentId' => $studentId, 'class_id' => $classId]) }}" target="_blank" rel="noopener" class="btn btn-navy">
            🖨 Print
          </a>
        </div>
      </div>

      <div class="table-wrap">
        <table class="mt-table">
          <thead>
            <tr>
              <th scope="col">Subject</th>
              <th scope="col">TMA</th>
              <th scope="col">CAT 1</th>
              <th scope="col">Total</th>
              <th scope="col">Grade</th>
            </tr>
          </thead>
          <tbody>
            @foreach($results as $result)
              @php
                $gradeClass = match($result->grade) {
                  'A', 'B' => 'g-good',
                  'C'      => 'g-ok',
                  'D'      => 'g-warn',
                  default  => 'g-bad',
                };
              @endphp
              <tr>
                <td class="c-subject mt-subject">{{ $result->subject }}</td>
                <td class="c-tma"   data-label="TMA">{{ $result->tma }}</td>
                <td class="c-cat"   data-label="CAT 1">{{ $result->cat_1 }}</td>
                <td class="c-total mt-total" data-label="Total">{{ $result->total }}</td>
                <td class="c-grade"><span class="mt-grade {{ $gradeClass }}">{{ $result->grade }}</span></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @empty
    <div class="card">
      <div class="card-b mt-empty">
        <p>No Mid-Term results found</p>
        <p>No staff has uploaded results for these filters yet. Try resetting the filters.</p>
      </div>
    </div>
  @endforelse
</div>
@endsection