{{-- resources/views/staff/classes/index.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'My Classes')
@section('page_title', 'My Classes')
@section('page_sub', 'Classes assigned to you')

@push('styles')
<style>
.classes-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));
  gap:16px;
}
.class-card{
  padding:20px;
  display:flex;
  flex-direction:column;
  gap:12px;
  transition:transform .25s var(--ease), box-shadow .25s, border-color .25s;
}
.class-card:hover{
  transform:translateY(-3px);
  box-shadow:var(--shadow-md);
  border-color:var(--line-strong);
}
.class-card .top{
  display:flex;align-items:center;justify-content:space-between;gap:10px;
}
.class-card .badge-crest{
  width:44px;height:44px;border-radius:12px;flex:none;
  background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft));
  color:var(--brand-gold-light);
  display:grid;place-items:center;
  font-weight:700;font-size:1rem;font-family:var(--head);
  box-shadow:0 6px 14px -6px rgba(10,31,68,.35);
}
.class-card .pill-level{
  font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;
  padding:4px 10px;border-radius:6px;background:var(--bg-tint);color:var(--ink-soft);
  white-space:nowrap;
}
.class-card h3{
  font-family:var(--head);font-size:1.3rem;color:var(--ink);margin:0;line-height:1.15;
}
.class-card .subject{
  font-size:.82rem;color:var(--muted);margin-top:2px;
}
.class-card .subject strong{color:var(--ink-soft);font-weight:600;}
.class-card .actions{
  display:flex;gap:8px;margin-top:auto;padding-top:12px;
  border-top:1px dashed var(--line);
}
.class-card .actions .btn{
  flex:1;padding:8px;font-size:.78rem;min-height:36px;gap:6px;
}

/* Empty state — no classes assigned */
.classes-empty{
  text-align:center;
  padding:60px 24px;
  color:var(--muted);
  max-width:520px;
  margin:0 auto;
}
.classes-empty .empty-icon{
  width:72px;height:72px;
  margin:0 auto 18px;
  border-radius:50%;
  display:grid;place-items:center;
  background:linear-gradient(135deg, rgba(10,31,68,.06), rgba(10,31,68,.02));
  border:1px dashed var(--line-strong);
  color:var(--brand-navy);
}
.classes-empty .empty-icon svg{ width:32px;height:32px;opacity:.75; }
.classes-empty h3{
  font-family:var(--head);
  color:var(--ink);
  margin-bottom:8px;
  font-size:1.45rem;
  line-height:1.2;
}
.classes-empty p{
  font-size:.92rem;
  line-height:1.6;
  color:var(--muted);
  margin-bottom:6px;
}
.classes-empty .hint{
  display:inline-flex;
  align-items:center;
  gap:8px;
  margin-top:16px;
  padding:10px 16px;
  border-radius:10px;
  background:var(--bg-tint);
  border:1px solid var(--line);
  font-size:.82rem;
  color:var(--ink-soft);
  font-weight:500;
}
.classes-empty .hint svg{
  width:16px;height:16px;
  color:var(--brand-gold-deep);
  opacity:1;
}

@media (max-width:720px){
  .classes-grid{grid-template-columns:repeat(auto-fill, minmax(240px, 1fr));gap:12px;}
  .class-card{padding:16px;}
  .class-card h3{font-size:1.15rem;}
  .class-card .actions .btn{font-size:.74rem;padding:7px;}
}
@media (max-width:480px){
  .classes-grid{grid-template-columns:1fr;gap:12px;}
  .class-card h3{font-size:1.2rem;}
  .class-card .actions{flex-direction:row;}
  .class-card .actions .btn{font-size:.78rem;min-height:40px;}
  .classes-empty{padding:44px 16px;}
  .classes-empty .empty-icon{width:60px;height:60px;margin-bottom:14px;}
  .classes-empty .empty-icon svg{width:28px;height:28px;}
  .classes-empty h3{font-size:1.25rem;}
  .classes-empty .hint{font-size:.78rem;padding:9px 14px;}
}
</style>
@endpush

@section('content')
  @if($classes->isEmpty())
    <div class="card">
      <div class="classes-empty">
        <div class="empty-icon">
          <svg class="i"><use href="#i-users"/></svg>
        </div>
        <h3>No classes assigned yet</h3>
        <p>You haven't been assigned to any class, so there's nothing to show here right now.</p>
        <p>Please contact the school administrator to have your classes assigned to you.</p>
        <div class="hint">
          <svg class="i"><use href="#i-info"/></svg>
          Once the admin assigns you a class, it will appear here automatically.
        </div>
      </div>
    </div>
  @else
    <div class="classes-grid">
      @foreach($classes as $class)
        <div class="card class-card">
          <div class="top">
            <div class="badge-crest">{{ substr($class->name, 0, 2) }}</div>
            <span class="pill-level">{{ $class->level }}</span>
          </div>
          <div>
            <h3>{{ $class->name }}</h3>
            <p class="subject">Subjects: <strong>{{ $class->subjects->pluck('name')->join(', ') ?: 'N/A' }}</strong></p>
          </div>
          <div class="actions">
            <a href="{{ route('staff.attendance', ['class_id' => $class->id]) }}" class="btn btn-ghost">
              <svg class="i"><use href="#i-check"/></svg> Attendance
            </a>
            <a href="{{ route('staff.scores', ['class_id' => $class->id]) }}" class="btn btn-ghost">
              <svg class="i"><use href="#i-edit"/></svg> Scores
            </a>
          </div>
        </div>
      @endforeach
    </div>
  @endif
@endsection