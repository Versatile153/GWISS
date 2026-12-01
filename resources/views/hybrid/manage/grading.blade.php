@extends('layouts.app')
@section('title','Grade Attempt · GWISS')
@section('content')
<div class="landing"><div class="container" style="padding:60px 0;max-width:960px">
  <p style="margin:0 0 16px"><a href="{{ route('staff.hybrid.attempts.index') }}">&larr; Back to grading queue</a></p>

  <h1 style="font-size:2rem;color:var(--navy);margin:0 0 4px">Grading: {{ $attempt->paper->title }}</h1>
  <p style="color:var(--fg-muted);margin:0 0 28px">{{ $attempt->user?->student?->full_name ?: ($attempt->user?->name ?? 'Student #'.$attempt->user_id) }} · MCQ auto-score: <b>{{ $attempt->mcq_score }}</b></p>

  @if(session('ok'))<div role="status" style="background:#e8f5e9;color:#1F6B54;padding:12px 16px;border-radius:10px;margin-bottom:20px">{{ session('ok') }}</div>@endif

  @if($errors->any())
    <div role="alert" style="background:#fbeceb;color:#7a1422;padding:12px 16px;border-radius:10px;margin-bottom:20px">
      Fix the following:
      <ul style="margin:6px 0 0;padding-left:18px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('staff.hybrid.attempts.grade.save', $attempt) }}">
    @csrf
    @php $answers = $attempt->answers->keyBy('hybrid_exam_question_id'); @endphp

    @forelse($attempt->paper->questions->whereIn('type',['theory','practical']) as $q)
      @php $a = $answers->get($q->id); @endphp
      <div style="background:#fff;border:1px solid var(--line);border-radius:14px;padding:22px;margin-bottom:14px">
        <div style="font-weight:700;color:var(--navy);margin-bottom:8px">{{ strtoupper($q->type) }} · {{ $q->marks }} marks</div>
        <p style="margin:0 0 12px;color:var(--navy);white-space:pre-line">{{ $q->prompt }}</p>

        @if($q->type === 'theory')
          <div style="background:#fdfbf4;padding:14px;border-radius:10px;border:1px solid var(--line);margin-bottom:12px;white-space:pre-wrap;font-size:.92rem;line-height:1.7">{{ $a?->theory_answer ?: '— no answer —' }}</div>
        @elseif($a?->practical_file_path)
          <div style="margin-bottom:12px">
            <a href="{{ \Illuminate\Support\Facades\Storage::url($a->practical_file_path) }}" target="_blank" rel="noopener" class="btn btn-outline" style="font-size:.8rem;padding:8px 14px;min-height:34px">📎 View Uploaded File</a>
          </div>
        @else
          <p style="margin:0 0 12px;color:var(--fg-muted)">— no file uploaded —</p>
        @endif

        <div style="display:flex;flex-wrap:wrap;gap:12px">
          <div style="width:140px">
            <label for="marks{{ $q->id }}" style="display:block;font-size:.72rem;font-weight:700;margin-bottom:4px">Marks Awarded</label>
            <input id="marks{{ $q->id }}" type="number" name="marks[{{ $q->id }}]" step="1" min="0" max="{{ $q->marks }}" required
              value="{{ old('marks.'.$q->id, is_null($a?->awarded_marks) ? '' : (int) $a->awarded_marks) }}" placeholder="0–{{ $q->marks }}"
              style="width:100%;padding:8px 10px;border:1.5px solid #e2e5ec;border-radius:8px">
          </div>
          <div style="flex:1;min-width:200px">
            <label for="note{{ $q->id }}" style="display:block;font-size:.72rem;font-weight:700;margin-bottom:4px">Note (optional)</label>
            <input id="note{{ $q->id }}" type="text" name="notes[{{ $q->id }}]" maxlength="1000"
              value="{{ old('notes.'.$q->id, $a?->grader_note) }}"
              style="width:100%;padding:8px 10px;border:1.5px solid #e2e5ec;border-radius:8px">
          </div>
        </div>
      </div>
    @empty
      <p style="color:var(--fg-muted)">This paper has no theory or practical questions. Save to finalise the MCQ score.</p>
    @endforelse

    <button type="submit" class="btn btn-gold" style="width:100%;margin-top:8px">Save Grades &amp; Finalise</button>
  </form>
</div></div>
@endsection