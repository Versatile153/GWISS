@extends('layouts.hybrid-exam')

@section('title', 'Available Exams')
@section('page_title', 'Available Exams')

{{-- ✅ Show the student's own name and class --}}
@section('page_sub',
    auth()->user()->isStudent()
        ? 'Welcome, ' . $studentName . ' — exams set for ' . ($studentClass ?? 'your class')
        : 'All published exams'
)

@section('page_actions')
  @if (auth()->user()->isStudent() && \Illuminate\Support\Facades\Route::has('hybrid.report-card'))
    <a href="{{ route('hybrid.report-card') }}" class="btn btn-gold">
      <svg class="i"><use href="#i-file"/></svg> My report card
    </a>
  @elseif (auth()->user()->isStaffOrAdmin() && \Illuminate\Support\Facades\Route::has('staff.hybrid.results.index'))
    <a href="{{ route('staff.hybrid.results.index') }}" class="btn btn-gold">
      <svg class="i"><use href="#i-file"/></svg> Student results
    </a>
  @endif
@endsection

@push('styles')
<style>
  .ex-end{display:flex;align-items:center;gap:14px}
  .ex-score{text-align:right;line-height:1.3}
  .ex-score b{display:block;font-size:1rem;color:var(--navy)}
  @media(max-width:520px){
    .ex-list .row{flex-wrap:wrap}
    .ex-list .row-title{white-space:normal}
    .ex-end{width:100%;justify-content:flex-end}
  }
</style>
@endpush

@section('content')
  <div class="panel">
    @if ($papers->isEmpty())
      <div class="empty">
        <b>No exams available</b>
        @if (auth()->user()->isStudent() && $studentClass === null)
          Your class is not set on your student profile. Please contact the administrator.
        @elseif (auth()->user()->isStudent())
          Hello <strong>{{ $studentName }}</strong>, there are no published exams for
          <strong>{{ $studentClass }}</strong> right now.
        @else
          No published exams found.
        @endif
      </div>
    @else
      <ul class="rows ex-list">
        @foreach ($papers as $paper)
          @php
            $attempt  = $myAttempts->get($paper->id);
            $finished = $attempt && $attempt->status !== 'in_progress';
            $marked   = $finished && (
                $attempt->status === 'graded'
                || $paper->questions->whereIn('type', ['theory', 'practical'])->isEmpty()
            );
            $score = $marked
                ? (int) $attempt->mcq_score + (int) $attempt->theory_score + (int) $attempt->practical_score
                : null;
          @endphp
          <li class="row">
            <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($paper->subject ?? '?', 0, 1)) }}</span>
            <div class="row-body">
              <span class="row-title">{{ $paper->title }}</span>
              <span class="row-meta">
                <span>{{ $paper->subject }}</span>
                <span>{{ $paper->class_level }}</span>
                <span>{{ $paper->duration_minutes }} min</span>
                @if ($paper->closes_at)
                  <span>Closes {{ $paper->closes_at->format('d M, H:i') }}</span>
                @endif
              </span>
            </div>
            <div class="row-end ex-end">
              @if ($finished)
                <span class="ex-score">
                  @if ($marked)
                    <b>{{ $score }} / {{ $paper->questions->sum('marks') }}</b>
                    Total score
                  @else
                    Awaiting grading
                  @endif
                </span>
                <a href="{{ route('hybrid.attempts.result', $attempt) }}"
                   class="btn btn-ghost btn-sm">View Result</a>
              @else
                <form method="POST" action="{{ route('hybrid.attempts.start', $paper) }}" class="inline-form">
                  @csrf
                  <button type="submit" class="btn btn-gold btn-sm">
                    {{ $attempt ? 'Continue' : 'Start' }}
                  </button>
                </form>
              @endif
            </div>
          </li>
        @endforeach
      </ul>
    @endif
  </div>
@endsection