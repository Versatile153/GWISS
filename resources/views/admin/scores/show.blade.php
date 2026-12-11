@extends('layouts.admin')

@section('title', 'Score Detail')
@section('role_name', 'Admin Portal')
@section('page_title', 'Score Detail')
@section('page_sub', 'Raw score entry')

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.results') }}" class="on"><svg class="i"><use href="#i-award"/></svg> Results</a>
@endsection

@section('content')
@php
  // scores.student_id is a students.id, so use the student profile.
  $profile = $score->studentProfile;
  $fmt     = fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.') ?: '0';
@endphp
<div class="card">
  <div class="card-h"><h2>{{ $score->subject }}, {{ $score->term }}, {{ $score->session }}</h2></div>
  <div class="card-b">
    <dl style="display:grid;grid-template-columns:180px 1fr;gap:12px 20px;font-size:.92rem;">
      <dt style="color:var(--muted);font-weight:600;">Student</dt>
      <dd>{{ $profile?->full_name ?: 'Unknown student' }}</dd>

      <dt style="color:var(--muted);font-weight:600;">Admission number</dt>
      <dd>{{ $profile?->admission_number ?: '—' }}</dd>

      <dt style="color:var(--muted);font-weight:600;">Email</dt>
      <dd>{{ $profile?->user?->email ?? '—' }}</dd>

      <dt style="color:var(--muted);font-weight:600;">Class</dt>
      <dd>{{ $score->schoolClass?->name ?? $profile?->class_level ?? '—' }}</dd>

      <dt style="color:var(--muted);font-weight:600;">Subject</dt>
      <dd>{{ $score->subject }}</dd>

      <dt style="color:var(--muted);font-weight:600;">CA 1</dt>
      <dd>{{ $fmt($score->ca1) }}</dd>

      <dt style="color:var(--muted);font-weight:600;">CA 2</dt>
      <dd>{{ $fmt($score->ca2) }}</dd>

      <dt style="color:var(--muted);font-weight:600;">Exam</dt>
      <dd>{{ $fmt($score->exam) }}</dd>

      <dt style="color:var(--muted);font-weight:600;">Total</dt>
      <dd><b>{{ number_format((float) $score->total, 2) }}</b></dd>
    </dl>

    <div style="margin-top:24px;">
      <a href="{{ route('portal.admin.scores') }}" class="btn btn-ghost">Back to scores</a>
    </div>
  </div>
</div>
@endsection