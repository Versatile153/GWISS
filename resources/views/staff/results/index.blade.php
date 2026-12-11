@extends('layouts.dashboard')

@section('title', 'Results')
@section('page_title', 'Results')
@section('page_sub', 'View imported result sheets for your assigned classes')

@section('content')

@if(session('status'))
  <div class="alert ok" style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:14px 16px; border-radius:12px; margin-bottom:18px;">
    {{ session('status') }}
  </div>
@endif

{{-- Filters --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-b">
    <form method="GET" action="{{ route('staff.results') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:12px; align-items:end;">

      {{-- Class --}}
      <div>
        <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">Class</label>
        <select name="class_id" style="width:100%; height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line); background:var(--bg); color:var(--ink);">
          @forelse($classes as $class)
            <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
          @empty
            <option value="">No classes assigned</option>
          @endforelse
        </select>
      </div>

      {{-- Search --}}
      <div style="grid-column:span 2;">
        <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">Search student</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="Enter student name..."
               style="width:100%; height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line); background:var(--bg); color:var(--ink);">
      </div>

      {{-- Term --}}
      <div>
        <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">Term</label>
        <select name="term" style="width:100%; height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line); background:var(--bg); color:var(--ink);">
          @foreach(['First', 'Second', 'Third'] as $t)
            <option value="{{ $t }}" {{ $term === $t ? 'selected' : '' }}>{{ $t }} Term</option>
          @endforeach
        </select>
      </div>

      {{-- Session --}}
      <div>
        <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">Session</label>
        <input type="text" name="session" value="{{ $session }}" placeholder="2025/2026"
               style="width:100%; height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line); background:var(--bg); color:var(--ink);">
      </div>

      <div style="display:flex; gap:8px;">
        <button type="submit" class="btn btn-navy" style="height:42px; flex:1;">Filter</button>
        <a href="{{ route('staff.results', ['class_id' => $selectedClass]) }}" class="btn btn-ghost" style="height:42px;">Reset</a>
      </div>

    </form>
  </div>
</div>

{{-- Results table --}}
<div class="card">
  <div class="card-h">
    <h2>
      Results
      @if($paginator && $paginator->total() > 0)
        <span style="font-size:.8rem; font-weight:500; color:var(--muted);"> — {{ $paginator->total() }} students</span>
      @endif
    </h2>
    @if($search)
      <span style="font-size:.75rem; color:var(--muted);">
        Search: "<strong>{{ $search }}</strong>"
      </span>
    @endif
  </div>

  @if($sheets->isNotEmpty())
    <div class="table-wrap">
      <table style="width:100%; border-collapse:collapse; min-width:800px;">
        <thead>
          <tr style="background:var(--bg-tint); border-bottom:1px solid var(--line);">
            <th style="padding:14px 20px; text-align:left; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Student</th>
            <th style="padding:14px 20px; text-align:left; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Subjects Recorded</th>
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
              <td style="padding:14px 20px; font-weight:600; vertical-align:top;">
                {{ $name }}
                @unless ($student)
                  <div style="font-size:.72rem; font-weight:500; color:#b91c1c;">Student record missing</div>
                @endunless
              </td>
              <td style="padding:14px 20px;">
                <div style="display:flex; flex-wrap:wrap; gap:6px;">
                  @forelse($sheet->entries as $entry)
                    <span style="background:#e2e8f0; padding:4px 10px; border-radius:99px; font-size:.75rem; font-weight:600; color:var(--navy);">
                      {{ $entry->subject }} ({{ $entry->total }})
                    </span>
                  @empty
                    <span style="color:var(--muted); font-size:.85rem;">No subjects found</span>
                  @endforelse
                </div>
              </td>
              <td style="padding:14px 20px; text-align:right; vertical-align:top; white-space:nowrap;">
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

    {{-- Pagination --}}
    @if($paginator && $paginator->hasPages())
      <div style="padding:16px 20px; border-top:1px solid var(--line); display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
        <span style="font-size:.8rem; color:var(--muted);">
          Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }} students
        </span>
        <div>
          {{ $paginator->links() }}
        </div>
      </div>
    @endif

  @else
    <div class="card-b" style="text-align:center; padding:60px 20px; color:var(--muted);">
      <svg class="i" style="width:48px; height:48px; opacity:.35; margin-bottom:12px;"><use href="#i-award"/></svg>
      @if($classes->isEmpty())
        <p style="font-weight:600; color:var(--ink); margin-bottom:6px;">You have no classes assigned</p>
        <p style="font-size:.85rem;">Contact the administrator to assign you to a class.</p>
      @elseif($search)
        <p style="font-weight:600; color:var(--ink); margin-bottom:6px;">No results match your search</p>
        <p style="font-size:.85rem; margin-bottom:16px;">Try clearing your search.</p>
        <a href="{{ route('staff.results', ['class_id' => $selectedClass]) }}" class="btn btn-ghost">Clear Search</a>
      @else
        <p style="font-weight:600; color:var(--ink); margin-bottom:6px;">No results yet</p>
        <p style="font-size:.85rem;">Import results via Excel or enter scores manually to see them here.</p>
      @endif
    </div>
  @endif
</div>
@endsection