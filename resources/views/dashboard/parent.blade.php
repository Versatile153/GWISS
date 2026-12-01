@extends('layouts.parent')

@section('title', 'Dashboard')
@section('hide_head', '1')

@push('styles')
<style>
/* Reuse the exact same CSS from the student dashboard for the hero and KPIs */
.hero-parent{
  position:relative;overflow:hidden;border-radius:22px;
  padding:clamp(24px,4.5vw,42px);color:#fff;margin-bottom:20px;
  background:
    linear-gradient(125deg,rgba(3,6,15,.90),rgba(10,31,68,.80) 55%,rgba(44,110,155,.60)),
    radial-gradient(circle at 82% 18%,rgba(201,162,39,.35),transparent 55%),
    var(--brand-navy);
}
.hero-parent::before{content:'';position:absolute;right:-80px;top:50%;width:min(60%,440px);aspect-ratio:1;
  transform:translateY(-50%);background:url('https://i.imgur.com/hVYde0j.png') center/contain no-repeat;
  opacity:.14;filter:blur(.5px)}
.hero-parent::after{content:'';position:absolute;left:0;right:0;bottom:0;height:4px;
  background:linear-gradient(90deg,var(--brand-royal),var(--brand-gold))}
.hero-parent>*{position:relative;z-index:1}
.hero-parent h1{font-family:var(--head);font-size:clamp(1.8rem,4.6vw,2.8rem);line-height:1.08;
  margin:0 0 8px;color:#fff;font-weight:700;letter-spacing:-.02em}
.hero-parent p{color:rgba(247,241,227,.85);max-width:55ch;font-size:.95rem;line-height:1.55}

.kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px}
.kpi{padding:20px;display:flex;flex-direction:column;gap:12px;position:relative;overflow:hidden}
.kpi .top-row{display:flex;align-items:center;justify-content:space-between}
.kpi .ic{width:44px;height:44px;border-radius:13px;display:grid;place-items:center;font-size:20px;color:#fff}
.kpi b{font-family:var(--head);font-size:2.2rem;line-height:1;color:var(--ink);font-weight:700;display:block}
.kpi span{font-size:.82rem;color:var(--muted);font-weight:500;margin-top:2px;display:block}
.c-navy{background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft))}
.c-royal{background:linear-gradient(135deg,var(--brand-royal),var(--brand-royal-light))}
.c-gold{background:linear-gradient(135deg,var(--brand-gold),var(--brand-gold-deep))}
.c-crimson{background:linear-gradient(135deg,var(--brand-crimson),#6E0F22)}

.panel-grid{display:grid;grid-template-columns:1.5fr 1fr;gap:18px;margin-bottom:18px}
@media (max-width:1100px){.panel-grid{grid-template-columns:1fr}}

/* Assignments */
.assign{display:flex;flex-direction:column;gap:0}
.assign-row{display:flex;gap:12px;padding:14px 20px;border-bottom:1px solid var(--line);align-items:flex-start}
.assign-row:last-child{border-bottom:0}
.assign-ic{width:36px;height:36px;border-radius:10px;display:grid;place-items:center;flex:none;font-size:16px;color:#fff}
.assign-body{flex:1;min-width:0}
.assign-body b{display:block;font-size:.88rem;color:var(--ink);font-weight:600;margin-bottom:2px}
.assign-body span{font-size:.76rem;color:var(--muted)}
.assign-due{font-size:.72rem;color:var(--brand-crimson);font-weight:700;white-space:nowrap}

.subjects{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.sub{padding:14px;border-radius:12px;background:var(--bg-tint);border:1px solid var(--line);text-align:center}
.sub b{display:block;font-family:var(--head);font-size:1.5rem;color:var(--brand-royal);line-height:1}
.sub span{font-size:.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;display:block;margin-top:4px}
</style>
@endpush

@section('content')
  @php
    $now = now('Africa/Lagos');
    $h = $now->hour;
    $greeting = $h < 12 ? 'Good morning' : ($h < 17 ? 'Good afternoon' : 'Good evening');
    $first = explode(' ', trim($parent->name))[0];
  @endphp

  <section class="hero-parent">
    <h1>{{ $greeting }}, {{ $first }}</h1>
    <p>Welcome to the Parent Portal. Here is an overview of <strong>{{ $child->name }}</strong>'s progress in <strong>{{ $className }}</strong>.</p>
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
      <a href="{{ url('/portal/parent/results') }}" class="btn btn-gold">View Results</a>
      <a href="{{ url('/portal/parent/attendance') }}" class="btn btn-ghost" style="background:rgba(255,255,255,.12);color:#fff;border-color:rgba(255,255,255,.3)">Attendance Record</a>
    </div>
  </section>

  {{-- KPIs --}}
  <div class="kpis">
    <div class="card kpi">
      <div class="top-row">
        <div class="ic c-royal"><svg class="i"><use href="#i-award"/></svg></div>
      </div>
      <div><b>{{ $stats['avg_score'] }}%</b><span>Average Score</span></div>
    </div>
    <div class="card kpi">
      <div class="top-row">
        <div class="ic c-navy"><svg class="i"><use href="#i-check"/></svg></div>
      </div>
      <div><b>{{ $stats['attendance_pct'] }}%</b><span>Attendance Rate</span></div>
    </div>
    <div class="card kpi">
      <div class="top-row">
        <div class="ic c-gold"><svg class="i"><use href="#i-clipboard"/></svg></div>
      </div>
      <div><b>{{ $stats['assignments_due'] }}</b><span>Assignments Due</span></div>
    </div>
    <div class="card kpi">
      <div class="top-row">
        <div class="ic c-crimson"><svg class="i"><use href="#i-coin"/></svg></div>
      </div>
      <div><b>{{ $stats['fees_outstanding'] }}</b><span>Fees Outstanding</span></div>
    </div>
  </div>

  <div class="panel-grid">
    {{-- Subject Averages --}}
    <section class="card">
      <div class="card-h">
        <h2>Subject Averages</h2>
        <a href="{{ url('/portal/parent/results') }}" class="btn btn-ghost">Full results</a>
      </div>
      <div class="card-b">
        <div class="subjects">
          @forelse($subjectAverages as $subject => $avg)
            <div class="sub"><b>{{ $avg }}</b><span>{{ $subject }}</span></div>
          @empty
            <div style="grid-column: 1 / -1; text-align:center; color:var(--muted);">No scores recorded yet.</div>
          @endforelse
        </div>
      </div>
    </section>

    {{-- Assignments --}}
    <section class="card">
      <div class="card-h">
        <h2>Upcoming Assignments</h2>
        <a href="{{ url('/portal/parent/assignments') }}" class="btn btn-ghost">View all</a>
      </div>
      <div class="assign">
        @forelse($assignments as $assignment)
          <div class="assign-row">
            <span class="assign-ic c-gold"><svg class="i"><use href="#i-clipboard"/></svg></span>
            <div class="assign-body">
              <b>{{ $assignment->title }}</b>
              <span>{{ $assignment->subject ?? 'Assignment' }}</span>
            </div>
            <span class="assign-due">Due {{ \Carbon\Carbon::parse($assignment->due_date)->format('D') }}</span>
          </div>
        @empty
          <div style="padding:30px; text-align:center; color:var(--muted);">
            <p>No pending assignments.</p>
          </div>
        @endforelse
      </div>
    </section>
  </div>
@endsection