@extends('layouts.dashboard')

@section('title', 'Edit Student Results')
@section('page_title', 'Edit Full Result Sheet')
@section('page_sub', 'Update all subject scores for this student at once')

@section('content')

@php
  $student = $sheet->student;
  $studentName = $student->name ?? (method_exists($student, 'user') ? $student->user->name : 'Student');
@endphp

<form method="POST" action="{{ route('staff.results.student.update', $sheet->student_id) }}">
  @csrf
  @method('PUT')
  
  <input type="hidden" name="class_id" value="{{ $sheet->school_class_id }}">
  <input type="hidden" name="term" value="{{ $sheet->term }}">
  <input type="hidden" name="session" value="{{ $sheet->session }}">

  <div class="card" style="max-width:1000px;">
    <div class="card-h" style="display:flex; justify-content:space-between; align-items:center;">
      <div>
        <h2 style="margin:0;">{{ $studentName }}</h2>
        <p style="margin:4px 0 0; font-size:.85rem; color:var(--muted);">
          {{ $sheet->term }} Term &middot; {{ $sheet->session }} &middot; {{ $sheet->schoolClass->name }}
        </p>
      </div>
      <div>
        <a href="{{ route('staff.results.uploads.view', ['class_id' => $sheet->school_class_id, 'term' => $sheet->term, 'session' => $sheet->session]) }}" class="btn btn-ghost">Cancel</a>
        <button type="submit" class="btn btn-gold" style="margin-left:10px;">Save All Scores</button>
      </div>
    </div>

    <div class="card-b">
      @if($entries->isEmpty())
        <p style="text-align:center; color:var(--muted); padding:20px;">No subjects found for this student.</p>
      @else
        <div style="display:flex; flex-direction:column; gap:20px;">
          @foreach($entries as $subject => $entry)
            <div style="border:1px solid var(--line); border-radius:12px; padding:16px; background:#f8fafc;">
              <h3 style="margin:0 0 12px; font-size:1rem; color:var(--brand-navy); font-weight:700;">{{ $subject }}</h3>
              
              <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(120px, 1fr)); gap:12px;">
                @foreach($columns as $col)
                  <div>
                    <label style="display:block; font-size:.75rem; font-weight:700; color:var(--muted); margin-bottom:4px;">
                      {{ $col->label }}
                    </label>
                    <input type="number" 
                           step="0.01" 
                           min="0"
                           name="scores[{{ $subject }}][{{ $col->key }}]"
                           value="{{ old('scores.'.$subject.'.'.$col->key, $entry->scores[$col->key] ?? '') }}"
                           style="width:100%; height:40px; padding:0 12px; border-radius:8px; border:1px solid var(--line); background:#fff;">
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
</form>

@endsection