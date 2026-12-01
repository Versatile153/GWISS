@extends('layouts.student')

@section('title', 'Exam Result')
@section('page_title', 'Exam Result')
@section('page_sub', $exam->title)


@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div class="card" style="text-align: center; padding: 40px 20px; margin-bottom: 24px;">
        <h2 style="font-family: var(--head); font-size: 2rem; color: var(--ink); margin-bottom: 8px;">Exam Completed</h2>
        <p style="color: var(--muted); margin-bottom: 24px;">You have successfully submitted your answers.</p>
        
        <div style="display: inline-block; padding: 24px 40px; border-radius: 20px; background: var(--bg-tint); border: 2px solid var(--brand-gold);">
            <div style="font-size: 3rem; font-family: var(--head); color: var(--brand-navy); font-weight: 700; line-height: 1;">
                {{ $attempt->score }}<span style="font-size: 1.5rem; color: var(--muted);">/{{ $attempt->total_questions }}</span>
            </div>
            <div style="font-size: .8rem; text-transform: uppercase; letter-spacing: .1em; font-weight: 700; color: var(--brand-gold-deep); margin-top: 8px;">Final Score</div>
        </div>
    </div>

    <div class="card">
        <div class="card-h"><h2>Review Answers</h2></div>
        <div style="padding: 20px;">
            @foreach($attempt->answers as $index => $ans)
                <div style="padding: 16px; border-bottom: 1px solid var(--line);">
                    <div style="font-weight: 600; color: var(--ink); margin-bottom: 8px;">{{ $index + 1 }}. {{ $ans->question->question_text }}</div>
                    
                    <div style="display: flex; gap: 20px; font-size: .85rem;">
                        <div style="color: {{ $ans->selected_option === $ans->question->correct_option ? '#065f46' : '#991b1b' }};">
                            Your Answer: <b>{{ $ans->selected_option ?? 'Not Answered' }}</b>
                            @if($ans->selected_option === $ans->question->correct_option)
                                ✅
                            @else
                                ❌
                            @endif
                        </div>
                        <div style="color: #065f46;">
                            Correct Answer: <b>{{ $ans->question->correct_option }}</b>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection