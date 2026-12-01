@extends('layouts.admin')

@section('title', 'Edit · ' . $exam->title)
@section('page_title', 'Edit Exam')
@section('page_sub', 'Submitted by ' . ($exam->staff->name ?? '—') . ' · changes apply before approval')

@section('page_actions')
  <a href="{{ route('portal.admin.exams.show', $exam) }}" class="btn btn-ghost">← Cancel</a>
@endsection

@push('styles')
<style>
  .ex-form{ max-width:960px; display:grid; gap:18px; }
  .ex-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:16px; }
  .ex-field label{ display:block; font-size:.78rem; font-weight:700; margin-bottom:6px; color:var(--ink-soft); }
  .ex-field input,.ex-field select,.ex-field textarea{ width:100%; padding:11px 14px; border:1px solid var(--line); border-radius:12px; background:var(--card); color:var(--ink); font:inherit; }
  .ex-field textarea{ min-height:90px; resize:vertical; }
  .ex-field input:focus,.ex-field select:focus,.ex-field textarea:focus{ outline:0; border-color:var(--brand-gold); box-shadow:0 0 0 4px rgba(201,162,39,.14); }
  .ex-qcard{ border:1px solid var(--line); border-radius:14px; padding:18px; background:var(--bg-tint); display:grid; gap:12px; }
  .ex-qcard h4{ font-family:var(--body); font-size:.85rem; color:var(--muted); text-transform:uppercase; letter-spacing:.08em; }
  .ex-bar{ position:sticky; bottom:0; display:flex; gap:10px; flex-wrap:wrap; padding:14px 0 calc(14px + var(--sab)); background:linear-gradient(transparent, var(--bg) 40%); }
</style>
@endpush

@section('content')
<form method="POST" action="{{ route('portal.admin.exams.update', $exam) }}" class="ex-form">
  @csrf @method('PUT')

  <div class="card"><div class="card-b" style="display:grid; gap:16px">
    <div class="ex-grid">
      <div class="ex-field">
        <label for="title">Exam title</label>
        <input id="title" name="title" value="{{ old('title', $exam->title) }}" required maxlength="180">
      </div>
      <div class="ex-field">
        <label for="subject">Subject</label>
        <input id="subject" name="subject" value="{{ old('subject', $exam->subject) }}" required maxlength="120">
      </div>
      <div class="ex-field">
        <label for="{{ $classKey }}">Class</label>
        <select id="{{ $classKey }}" name="{{ $classKey }}" required>
          @foreach ($classes as $c)
            <option value="{{ $c->getKey() }}" @selected((string) old($classKey, $exam->{$classKey}) === (string) $c->getKey())>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="ex-field">
        <label for="duration_minutes">Duration (minutes)</label>
        <input id="duration_minutes" type="number" min="1" max="600" name="duration_minutes" value="{{ old('duration_minutes', $exam->duration_minutes) }}">
      </div>
    </div>
    <div class="ex-field">
      <label for="instructions">Instructions</label>
      <textarea id="instructions" name="instructions" maxlength="3000">{{ old('instructions', $exam->instructions) }}</textarea>
    </div>
  </div></div>

  @if (method_exists($exam, 'questions'))
    @foreach ($exam->questions as $i => $q)
      <div class="ex-qcard">
        <h4>Question {{ $i + 1 }}</h4>
        <div class="ex-field">
          <label>Question</label>
          <textarea name="questions[{{ $q->id }}][question_text]" required>{{ old("questions.{$q->id}.question_text", $q->question_text) }}</textarea>
        </div>
        <div class="ex-grid">
          @foreach (['a','b','c','d'] as $k)
            <div class="ex-field">
              <label>Option {{ strtoupper($k) }}</label>
              <input name="questions[{{ $q->id }}][option_{{ $k }}]" value="{{ old("questions.{$q->id}.option_{$k}", $q->{'option_'.$k}) }}">
            </div>
          @endforeach
        </div>
        <div class="ex-grid">
          <div class="ex-field">
            <label>Correct answer</label>
            <select name="questions[{{ $q->id }}][correct_option]">
              <option value="">—</option>
              @foreach (['a','b','c','d'] as $k)
                <option value="{{ $k }}" @selected(strtolower((string) old("questions.{$q->id}.correct_option", $q->correct_option)) === $k)>{{ strtoupper($k) }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
    @endforeach
  @endif

  <div class="ex-bar">
    <button type="submit" class="btn btn-navy">Save changes</button>
    <button type="submit" name="approve" value="1" class="btn btn-gold">Save &amp; Approve</button>
    <a href="{{ route('portal.admin.exams.show', $exam) }}" class="btn btn-ghost">Cancel</a>
  </div>
</form>
@endsection