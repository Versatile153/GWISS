@extends('layouts.admin')

@section('title', $exam->title)
@section('page_title', $exam->title)
@section('page_sub', $exam->subject . ' · ' . ($exam->schoolClass->name ?? '—') . ' · by ' . ($exam->staff->name ?? '—'))

@section('page_actions')
  <a href="{{ route('portal.admin.exams.index') }}" class="btn btn-ghost">← Back</a>
  @if ($exam->status === 'pending')
    <a href="{{ route('portal.admin.exams.edit', $exam) }}" class="btn btn-ghost">Edit</a>
    <form method="POST" action="{{ route('portal.admin.exams.approve', $exam) }}">
      @csrf
      <button type="submit" class="btn btn-gold">Approve</button>
    </form>
  @endif
@endsection

@push('styles')
<style>
  .ex-meta{ display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; padding:22px; border-bottom:1px solid var(--line); }
  .ex-meta small{ display:block; font-size:.7rem; text-transform:uppercase; letter-spacing:.1em; color:var(--muted); margin-bottom:2px; }
  .ex-badge{ padding:4px 8px; border-radius:6px; font-size:.75rem; font-weight:700; }
  .ex-badge.pending{ background:#fffbeb; color:#92400e; } .ex-badge.approved{ background:#ecfdf5; color:#065f46; } .ex-badge.rejected{ background:#fef2f2; color:#991b1b; }
  .ex-q{ padding:18px 22px; border-bottom:1px solid var(--line); }
  .ex-q:last-child{ border-bottom:0; }
  .ex-q h4{ font-family:var(--body); font-size:.95rem; margin-bottom:10px; }
  .ex-opt{ display:flex; gap:10px; padding:6px 10px; border-radius:8px; font-size:.9rem; }
  .ex-opt.correct{ background:rgba(16,185,129,.12); font-weight:600; }
  .ex-opt b{ text-transform:uppercase; min-width:18px; }
  .ex-note{ padding:14px 22px; background:#fef2f2; color:#991b1b; border-bottom:1px solid var(--line); font-size:.9rem; }
</style>
@endpush

@section('content')
<div class="card" style="overflow:hidden; max-width:960px">
  @if ($exam->status === 'rejected' && $exam->admin_feedback)
    <div class="ex-note"><strong>Rejection reason:</strong> {{ $exam->admin_feedback }}</div>
  @endif

  <div class="ex-meta">
    <div><small>Status</small><span class="ex-badge {{ $exam->status }}">{{ ucfirst($exam->status) }}</span></div>
    <div><small>Duration</small>{{ $exam->duration_minutes ? $exam->duration_minutes . ' minutes' : '—' }}</div>
    <div><small>Questions</small>{{ method_exists($exam, 'questions') ? $exam->questions->count() : '—' }}</div>
    <div><small>Submitted</small>{{ $exam->created_at->format('d M Y, g:i A') }}</div>
  </div>

  @if ($exam->instructions)
    <div style="padding:18px 22px; border-bottom:1px solid var(--line)">
      <small style="display:block;font-size:.7rem;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);margin-bottom:4px">Instructions</small>
      {!! nl2br(e($exam->instructions)) !!}
    </div>
  @endif

  @if (method_exists($exam, 'questions'))
    @forelse ($exam->questions as $i => $q)
      <div class="ex-q">
        <h4>Q{{ $i + 1 }}. {{ $q->question_text }}</h4>
        @foreach (['a','b','c','d'] as $k)
          @if (!empty($q->{'option_'.$k}))
            <div class="ex-opt {{ strtolower((string) $q->correct_option) === $k ? 'correct' : '' }}"><b>{{ $k }}.</b> {{ $q->{'option_'.$k} }}</div>
          @endif
        @endforeach
      </div>
    @empty
      <div style="padding:32px; text-align:center; color:var(--muted)">No questions on this exam.</div>
    @endforelse
  @endif
</div>
@endsection