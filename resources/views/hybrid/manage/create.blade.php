@extends('layouts.hybrid-exam')

@section('title', 'Create Exam Paper')
@section('page_title', 'Create Exam Paper')

@section('content')
  <form method="POST" action="{{ route('staff.hybrid.papers.store') }}" class="panel">
    @csrf
    <div style="padding:22px">

      @if ($errors->any())
        <div class="alert alert-err">
          <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <div class="field">
        <label for="title">Title</label>
        <input class="input" id="title" name="title" value="{{ old('title') }}" required>
      </div>

      <div class="grid-2">
        <div class="field">
          <label for="subject">Subject</label>
          <input class="input" id="subject" name="subject" value="{{ old('subject') }}" required>
        </div>

        {{-- Class dropdown, sourced from school_classes --}}
        <div class="field">
          <label for="class_level">Class</label>
          <select class="select" id="class_level" name="class_level" required>
            <option value="">— Select class —</option>
            @foreach ($classes as $name)
              <option value="{{ $name }}" {{ old('class_level') === $name ? 'selected' : '' }}>
                {{ $name }}
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="grid-2">
        <div class="field">
          <label for="term">Term</label>
          <select class="select" id="term" name="term" required>
            <option value="first"  {{ old('term')==='first'  ? 'selected':'' }}>First Term</option>
            <option value="second" {{ old('term')==='second' ? 'selected':'' }}>Second Term</option>
            <option value="third"  {{ old('term')==='third'  ? 'selected':'' }}>Third Term</option>
          </select>
        </div>
        <div class="field">
          <label for="session">Session</label>
          <input class="input" id="session" name="session" value="{{ old('session', '2025/2026') }}" required>
        </div>
      </div>

      <div class="field">
        <label for="duration_minutes">Duration (minutes)</label>
        <input class="input" type="number" id="duration_minutes" name="duration_minutes"
               value="{{ old('duration_minutes', 60) }}" min="5" max="300" required>
      </div>

      <div style="display:flex;gap:22px;margin-bottom:18px">
        <label style="display:flex;gap:8px;align-items:center">
          <input type="checkbox" name="has_mcq" value="1" {{ old('has_mcq', true) ? 'checked' : '' }}> Has MCQ
        </label>
        <label style="display:flex;gap:8px;align-items:center">
          <input type="checkbox" name="has_theory" value="1" {{ old('has_theory') ? 'checked' : '' }}> Has Theory
        </label>
        <label style="display:flex;gap:8px;align-items:center">
          <input type="checkbox" name="has_practical" value="1" {{ old('has_practical') ? 'checked' : '' }}> Has Practical
        </label>
      </div>

      <button class="btn btn-gold">Create Paper</button>
    </div>
  </form>
@endsection