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
<div class="card">
  <div class="card-h"><h2>{{ $score->subject }} — {{ $score->term }} · {{ $score->session }}</h2></div>
  <div class="card-b">
    <dl style="display:grid;grid-template-columns:180px 1fr;gap:12px 20px;font-size:.92rem;">
      <dt style="color:var(--muted);font-weight:600;">Student</dt>
      <dd>{{ $score->student?->name ?? '—' }}</dd>

      <dt style="color:var(--muted);font-weight:600;">Email</dt>
      <dd>{{ $score->student?->email ?? '—' }}</dd>

      <dt style="color:var(--muted);font-weight:600;">Class</dt>
      <dd>{{ $score->student?->studentRecord?->class_level ?? '—' }}</dd>

      <dt style="color:var(--muted);font-weight:600;">Subject</dt>
      <dd>{{ $score->subject }}</dd>

      <dt style="color:var(--muted);font-weight:600;">Total</dt>
      <dd><b>{{ number_format((float) $score->total, 2) }}</b></dd>
    </dl>

    <div style="margin-top:24px;">
      <a href="{{ route('portal.admin.scores') }}" class="btn btn-ghost">← Back to scores</a>
    </div>
  </div>
</div>
@endsection