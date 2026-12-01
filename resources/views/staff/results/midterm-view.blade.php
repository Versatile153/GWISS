@extends('layouts.dashboard')

@section('title', 'View Mid-Term Results')
@section('page_title', 'Uploaded Mid-Term Results')
@section('page_sub', 'View and print the Mid-Term scores you have uploaded')

@section('content')

{{-- Top Action --}}
<div class="card" style="margin-bottom: 20px;">
    <div class="card-b" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="font-size: 1.1rem; color: var(--brand-navy); margin: 0;">Viewing Uploaded Records</h3>
            <p style="font-size: 0.85rem; color: var(--muted); margin: 4px 0 0;">Session: {{ $session }} &middot; Term: {{ $term }}</p>
        </div>
        <a href="{{ route('staff.results.midterm') }}" class="btn btn-gold">
            + Upload New Results
        </a>
    </div>
</div>

{{-- Filters --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-b">
    <form method="GET" action="{{ route('staff.results.midterm.view') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:12px; align-items:end;">
      
      <div>
        <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">Class</label>
        <select name="class_level" style="width:100%; height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line);">
          <option value="">All Classes</option>
          @foreach($classes as $class)
            <option value="{{ $class->name }}" {{ $classFilter == $class->name ? 'selected' : '' }}>{{ $class->name }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">Subject</label>
        <select name="subject_id" style="width:100%; height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line);">
          <option value="">All Subjects</option>
          @foreach($subjects as $subject)
            <option value="{{ $subject->id }}" {{ $subjectFilter == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
          @endforeach
        </select>
      </div>

      <div style="display:flex; gap:8px;">
        <button type="submit" class="btn btn-navy" style="height:42px; flex:1;">Filter</button>
        <a href="{{ route('staff.results.midterm.view') }}" class="btn btn-ghost" style="height:42px;">Reset</a>
      </div>
    </form>
  </div>
</div>

{{-- Results Grouped By Student --}}
<div style="display: grid; gap: 20px;">
  @forelse($groupedResults as $studentId => $results)
    @php
      $student = $results->first()->student;
      $studentName = $student->name ?? 'Unknown Student';
      $classId = $results->first()->school_class_id;
    @endphp
    
    <div class="card">
      <div class="card-h" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
          <h2 style="margin: 0;">{{ $studentName }}</h2>
          <span style="font-size: 0.85rem; color: var(--muted);">ID: {{ $student->admission_number ?? $studentId }}</span>
        </div>
        <a href="{{ route('staff.results.midterm.print', ['studentId' => $studentId, 'class_id' => $classId]) }}" target="_blank" class="btn btn-navy">
          🖨 Print Report
        </a>
      </div>
      
      <div class="table-wrap">
        <table style="width:100%; border-collapse:collapse;">
          <thead>
            <tr style="background:var(--bg-tint); border-bottom:1px solid var(--line);">
              <th style="padding:12px 20px; text-align:left; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Subject</th>
              <th style="padding:12px 20px; text-align:center; font-size:.72rem; color:var(--muted); text-transform:uppercase;">TMA</th>
              <th style="padding:12px 20px; text-align:center; font-size:.72rem; color:var(--muted); text-transform:uppercase;">CAT 1</th>
              <th style="padding:12px 20px; text-align:center; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Total</th>
              <th style="padding:12px 20px; text-align:center; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Grade</th>
            </tr>
          </thead>
          <tbody>
            @foreach($results as $result)
              <tr style="border-bottom:1px solid var(--line);">
                <td style="padding:12px 20px; font-weight:600;">{{ $result->subject }}</td>
                <td style="padding:12px 20px; text-align:center;">{{ $result->tma }}</td>
                <td style="padding:12px 20px; text-align:center;">{{ $result->cat_1 }}</td>
                <td style="padding:12px 20px; text-align:center; font-weight:700; color:var(--brand-navy);">{{ $result->total }}</td>
                <td style="padding:12px 20px; text-align:center;">
                  <span style="padding:4px 10px; border-radius:99px; font-weight:700; font-size:.8rem; 
                    @if($result->grade == 'A' || $result->grade == 'B') background:#ecfdf5; color:#065f46;
                    @elseif($result->grade == 'C') background:#eff6ff; color:#1d4ed8;
                    @elseif($result->grade == 'D') background:#fffbeb; color:#b45309;
                    @else background:#fef2f2; color:#991b1b; @endif">
                    {{ $result->grade }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @empty
    <div class="card">
      <div class="card-b" style="text-align:center; padding:60px 20px; color:var(--muted);">
        <svg class="i" style="width:48px; height:48px; opacity:.35; margin-bottom:12px;"><use href="#i-award"/></svg>
        <p style="font-weight:600; color:var(--ink); margin-bottom:6px;">No Mid-Term results found</p>
        <p style="font-size:.85rem;">Use the filters above to search, or upload a new template.</p>
      </div>
    </div>
  @endforelse
</div>
@endsection