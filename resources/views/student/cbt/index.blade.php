@extends('layouts.student')
@section('title', 'CBT Portal')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1>Available CBT Exams</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
        @foreach($exams as $exam)
        <div class="card" style="padding: 20px;">
            <span class="badge" style="background: var(--navy); color: white; padding: 4px 8px; border-radius: 4px;">{{ $exam->exam_type }}</span>
            <h3 style="margin: 10px 0 5px;">{{ $exam->title }}</h3>
            <p style="color: gray;">Subject: {{ $exam->subject }} | {{ $exam->questions_count }} Questions</p>
            
            @if(isset($attempts[$exam->id]))
                <p style="color: green; font-weight: bold;">Score: {{ $attempts[$exam->id]->score }} / {{ $attempts[$exam->id]->total_questions }}</p>
                <a href="{{ route('portal.student.exams.start', $exam) }}" class="btn btn-outline" style="width: 100%; margin-top: 10px;">Retake Exam</a>
            @else
                <a href="{{ route('portal.student.exams.start', $exam) }}" class="btn btn-gold" style="width: 100%; margin-top: 10px;">Start Exam</a>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endsection