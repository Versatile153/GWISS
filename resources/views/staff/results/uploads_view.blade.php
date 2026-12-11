@extends('layouts.dashboard')

@section('title', 'Uploaded Results')
@section('page_title', 'Uploaded Results')
@section('page_sub', 'View and edit full result sheets')

@section('content')

@if(session('status'))
  <div style="padding:14px; border-radius:10px; background:#ecfdf5; color:#065f46; margin-bottom:20px;">
    {{ session('status') }}
  </div>
@endif

{{-- Filters --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-b">
    <form method="GET" action="{{ route('staff.results.uploads.view') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:12px; align-items:end;">

      {{-- Class --}}
      <div>
        <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">Class</label>
        <select name="class_id" style="width:100%; height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line);">
          @foreach($classes as $class)
            <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
          @endforeach
        </select>
      </div>

      {{-- Search --}}
      <div>
        <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">Search Student</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="Enter student name..."
               style="width:100%; height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line);">
      </div>

      {{-- Term --}}
      <div>
        <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">Term</label>
        <select name="term" style="width:100%; height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line);">
          @foreach(['First', 'Second', 'Third'] as $t)
            <option value="{{ $t }}" {{ $term === $t ? 'selected' : '' }}>{{ $t }} Term</option>
          @endforeach
        </select>
      </div>

      {{-- Session --}}
      <div>
        <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">Session</label>
        <input type="text" name="session" value="{{ $session }}" placeholder="2025/2026"
               style="width:100%; height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line);">
      </div>

      <div style="display:flex; gap:8px;">
        <button type="submit" class="btn btn-navy" style="height:42px; flex:1;">Filter</button>
        <a href="{{ route('staff.results.uploads.view', ['class_id' => $selectedClass]) }}" class="btn btn-ghost" style="height:42px;">Reset</a>
      </div>
    </form>
  </div>
</div>

{{-- Results Table --}}
<div class="card">
  <div class="card-h">
    {{-- SAFE: works with both Collection and Paginator --}}
    <h2>Students ({{ method_exists($sheets, 'total') ? $sheets->total() : $sheets->count() }})</h2>
  </div>

  @if($sheets->isNotEmpty())
    <div class="table-wrap">
      <table style="width:100%; border-collapse:collapse;">
        <thead>
          <tr style="background:var(--bg-tint); border-bottom:1px solid var(--line);">
            <th style="padding:14px 20px; text-align:left; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Student Name</th>
            <th style="padding:14px 20px; text-align:center; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Subjects Recorded</th>
            <th style="padding:14px 20px; text-align:right; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($sheets as $sheet)
            @php
              $student = $sheet->student;
              $name = 'Unknown student (ID ' . $sheet->student_id . ')';

              if ($student) {
                  $name = $student->name
                      ?? optional($student->user ?? null)->name
                      ?? $name;
              }
            @endphp
            <tr style="border-bottom:1px solid var(--line);">
              <td style="padding:14px 20px; font-weight:600;">
                {{ $name }}
                @unless ($student)
                  <div style="font-size:.72rem; font-weight:500; color:#b91c1c;">Student record missing</div>
                @endunless
              </td>
              <td style="padding:14px 20px; text-align:center;">
                <span style="background:#e2e8f0; padding:4px 10px; border-radius:99px; font-size:.8rem; font-weight:700;">
                  {{ $sheet->entries->count() }} Subjects
                </span>
              </td>
              <td style="padding:14px 20px; text-align:right; white-space:nowrap;">
                <a href="{{ route('staff.results.student.edit', ['studentId' => $sheet->student_id, 'class_id' => $selectedClass, 'term' => $term, 'session' => $session]) }}"
                   class="btn btn-gold" style="padding:8px 16px; font-size:.8rem;">
                  View / Edit All Scores
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- SAFE pagination: only render if $sheets actually supports pagination --}}
    @if(method_exists($sheets, 'hasPages') && $sheets->hasPages())
      <div style="padding:16px 20px; border-top:1px solid var(--line);">
        {{ $sheets->links() }}
      </div>
    @endif
  @else
    <div style="text-align:center; padding:60px 20px; color:var(--muted);">
      <p>No results found. Try changing the filters.</p>
    </div>
  @endif
</div>
@endsection