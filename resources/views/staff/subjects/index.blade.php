{{-- Save as resources/views/staff/subjects/index.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'My Subjects')
@section('page_title', 'My Subjects')
@section('page_sub', 'The classes and subjects assigned to you')

@push('styles')
<style>
.subj-stats{grid-template-columns:repeat(3,1fr);margin-bottom:18px}


.subj-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(320px,1fr));
  gap:16px;
}
.subj-card{padding:20px;display:flex;flex-direction:column;gap:14px;
  transition:transform .25s var(--ease),box-shadow .25s,border-color .25s}
.subj-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-md);border-color:var(--line-strong)}

.subj-card .top{display:flex;align-items:center;gap:12px}
.subj-card .crest{
  width:44px;height:44px;border-radius:12px;flex:none;
  background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft));
  color:var(--brand-gold-light);display:grid;place-items:center;
  font-weight:700;font-family:var(--head);
  box-shadow:0 6px 14px -6px rgba(10,31,68,.35);
}
.subj-card h3{font-family:var(--head);font-size:1.3rem;color:var(--ink);line-height:1.15;margin:0}
.subj-card .meta{font-size:.78rem;color:var(--muted);margin-top:2px}
.subj-card .level{
  margin-left:auto;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;
  padding:4px 10px;border-radius:6px;background:var(--bg-tint);color:var(--ink-soft);white-space:nowrap;
}

.subj-label{font-size:.68rem;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--muted)}
.subj-list{display:flex;flex-direction:column;gap:8px}
.subj-row{
  display:flex;align-items:center;justify-content:space-between;gap:10px;
  padding:10px 12px;border-radius:12px;background:var(--bg-tint);border:1px solid var(--line);
}
.subj-row b{font-size:.9rem;color:var(--ink);font-weight:600}
.subj-row a{
  display:inline-flex;align-items:center;gap:6px;font-size:.76rem;font-weight:600;
  color:var(--brand-navy);text-decoration:none;padding:6px 10px;border-radius:8px;
  background:var(--card);border:1px solid var(--line);white-space:nowrap;
  transition:border-color .2s,background .2s;
}
[data-theme="dark"] .subj-row a{color:var(--ink)}
.subj-row a:hover{border-color:var(--brand-gold);background:rgba(212,175,55,.1)}

.subj-card .actions{display:flex;gap:8px;margin-top:auto;padding-top:12px;border-top:1px dashed var(--line)}
.subj-card .actions .btn{flex:1;padding:8px;font-size:.78rem;min-height:36px}

@media (max-width:720px){
  .subj-stats{grid-template-columns:1fr 1fr 1fr;gap:10px}
  .subj-grid{grid-template-columns:1fr;gap:12px}
  .subj-card{padding:16px}
}
@media (max-width:420px){
  .subj-stats{grid-template-columns:1fr}
}
</style>
@endpush

@section('content')

  {{-- Summary --}}
  <div class="grid stats subj-stats">
    <div class="card stat">
      <div class="ic c-navy"><svg class="i"><use href="#i-users"/></svg></div>
      <div><b>{{ $stats['classes'] }}</b><span>Classes assigned</span></div>
    </div>
    <div class="card stat">
      <div class="ic c-gold"><svg class="i"><use href="#i-book"/></svg></div>
      <div><b>{{ $stats['subjects'] }}</b><span>Subjects taught</span></div>
    </div>
    <div class="card stat">
      <div class="ic c-crimson"><svg class="i"><use href="#i-user"/></svg></div>
      <div><b>{{ $stats['students'] }}</b><span>Students in your classes</span></div>
    </div>
  </div>

  @if($assignments->isEmpty())
    <div class="card">
      <div class="empty">
        <b>No classes or subjects assigned yet</b>
        Please contact the school admin to be assigned to a class and subject.
      </div>
    </div>
  @else
    <div class="subj-grid">
      @foreach($assignments as $class)
        <div class="card subj-card">
          <div class="top">
            <div class="crest">{{ mb_substr($class['name'], 0, 2) }}</div>
            <div>
              <h3>{{ $class['name'] }}</h3>
              <div class="meta">{{ $class['students'] }} {{ \Illuminate\Support\Str::plural('student', $class['students']) }}</div>
            </div>
            @if($class['level'])<span class="level">{{ $class['level'] }}</span>@endif
          </div>

          <div>
            <div class="subj-label" style="margin-bottom:8px">Subjects you teach</div>
            <div class="subj-list">
              @foreach($class['subjects'] as $subject)
                <div class="subj-row">
                  <b>{{ $subject }}</b>
                  <a href="{{ route('staff.scores', ['class_id' => $class['id'], 'subject' => $subject]) }}">
                    <svg class="i"><use href="#i-edit"/></svg> Enter scores
                  </a>
                </div>
              @endforeach
            </div>
          </div>

          <div class="actions">
            <a href="{{ route('staff.attendance', ['class_id' => $class['id']]) }}" class="btn btn-ghost">
              <svg class="i"><use href="#i-check"/></svg> Attendance
            </a>
            <a href="{{ route('staff.results', ['class_id' => $class['id']]) }}" class="btn btn-ghost">
              <svg class="i"><use href="#i-award"/></svg> Results
            </a>
          </div>
        </div>
      @endforeach
    </div>
  @endif
@endsection