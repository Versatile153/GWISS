@extends('layouts.student')

@section('title', 'Taking Exam')
@section('hide_head', '1') {{-- Hide standard header to focus on exam --}}

@push('styles')
<style>
.exam-container { max-width: 800px; margin: 0 auto; padding: 20px; }
.q-box { background: var(--card); border: 1px solid var(--line); border-radius: 16px; padding: 30px; margin-bottom: 20px; box-shadow: var(--shadow-sm); }
.q-title { font-family: var(--head); font-size: 1.4rem; color: var(--ink); margin-bottom: 20px; line-height: 1.4; }
.option { display: block; padding: 16px; border: 2px solid var(--line); border-radius: 12px; margin-bottom: 12px; cursor: pointer; transition: all 0.2s; font-weight: 500; }
.option:hover { border-color: var(--brand-royal); background: var(--bg-tint); }
.option input[type="radio"] { margin-right: 12px; transform: scale(1.3); }
.timer { position: sticky; top: 20px; background: var(--brand-crimson); color: white; padding: 12px 20px; border-radius: 12px; font-weight: 700; text-align: center; font-size: 1.2rem; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(139,30,45,.3); z-index: 10; }
</style>
@endpush

@section('content')
<div class="exam-container">
    <div class="timer" id="timer">Time Remaining: {{ $exam->duration_minutes }}:00</div>

    <form method="POST" action="{{ route('student.exams.submit', $exam) }}" id="examForm">
        @csrf
        @foreach($exam->questions as $index => $q)
            <div class="q-box">
                <div class="q-title"><span style="color: var(--brand-royal);">Q{{ $index + 1 }}.</span> {{ $q->question_text }}</div>
                
                <label class="option">
                    <input type="radio" name="q_{{ $q->id }}" value="A"> A) {{ $q->option_a }}
                </label>
                <label class="option">
                    <input type="radio" name="q_{{ $q->id }}" value="B"> B) {{ $q->option_b }}
                </label>
                <label class="option">
                    <input type="radio" name="q_{{ $q->id }}" value="C"> C) {{ $q->option_c }}
                </label>
                <label class="option">
                    <input type="radio" name="q_{{ $q->id }}" value="D"> D) {{ $q->option_d }}
                </label>
            </div>
        @endforeach

        <div style="text-align: center; margin-top: 30px; margin-bottom: 50px;">
            <button type="submit" class="btn btn-gold" style="font-size: 1.1rem; padding: 16px 40px;" onclick="return confirm('Are you sure you want to submit? You cannot change your answers after submission.');">Submit Exam</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Timer Logic
    let timeInSeconds = {{ $exam->duration_minutes * 60 }};
    const timerEl = document.getElementById('timer');
    
    const interval = setInterval(() => {
        if (timeInSeconds <= 0) {
            clearInterval(interval);
            alert("Time is up! Your exam will be submitted automatically.");
            document.getElementById('examForm').submit();
            return;
        }
        
        timeInSeconds--;
        let m = Math.floor(timeInSeconds / 60);
        let s = timeInSeconds % 60;
        timerEl.textContent = `Time Remaining: ${m}:${s.toString().padStart(2, '0')}`;
        
        if (timeInSeconds < 60) {
            timerEl.style.background = '#991b1b'; // Turn darker red in last minute
        }
    }, 1000);
</script>
@endpush