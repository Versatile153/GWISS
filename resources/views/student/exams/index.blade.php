@extends('layouts.student')

@section('title', 'CBT Exams')
@section('page_title', 'Computer-Based Tests')
@section('page_sub', 'Take available exams for your class')

@section('content')
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px;">
    @forelse($exams as $exam)
        @php $attempt = $attempts[$exam->id] ?? null; @endphp
        <div class="card" style="padding: 20px; display: flex; flex-direction: column;">
            <h3 style="font-family: var(--head); font-size: 1.25rem; color: var(--ink); margin-bottom: 4px;">{{ $exam->title }}</h3>
            <p style="font-size: .8rem; color: var(--brand-royal); font-weight: 600; margin-bottom: 16px;">{{ $exam->subject }} · {{ $exam->total_marks }} Questions</p>
            
            <div style="font-size: .8rem; color: var(--muted); margin-bottom: 16px;">
                <svg class="i"><use href="#i-clock"/></svg> {{ $exam->duration_minutes }} Minutes
            </div>

            <div style="margin-top: auto;">
                @if($attempt)
                    <a href="{{ route('student.exams.result', $exam) }}" class="btn btn-ghost" style="width: 100%;">View Result ({{ $attempt->score }}/{{ $attempt->total_questions }})</a>
                @else
                    <a href="{{ route('student.exams.start', $exam) }}" class="btn btn-gold" style="width: 100%;">Start Exam</a>
                @endif
            </div>
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1;">
            <div class="card-b" style="text-align: center; padding: 60px 20px; color: var(--muted);">
                <svg class="i" style="width: 48px; height: 48px; opacity: .35; margin-bottom: 12px;"><use href="#i-award"/></svg>
                <h3 style="font-family: var(--head); font-size: 1.2rem; color: var(--ink); margin-bottom: 4px;">No Exams Available</h3>
                <p>There are currently no active CBT exams for your class.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection