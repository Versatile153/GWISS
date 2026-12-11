@extends('layouts.parent')

@section('title', 'Parent Dashboard')

@push('styles')
<style>
/* ============================================================
   PARENT DASHBOARD
   ============================================================ */
.overlay{position:fixed;inset:0;background:rgba(4,16,31,.55);opacity:0;pointer-events:none;transition:opacity .25s;z-index:55}
body.nav-open .overlay{opacity:1;pointer-events:auto}

.pd{--good:#15803d;--ok:var(--brand-royal);--warn:#b45309;--bad:var(--brand-crimson);--good-bg:rgba(21,128,61,.12);--ok-bg:rgba(44,110,155,.13);--warn-bg:rgba(180,83,9,.13);--bad-bg:rgba(139,30,45,.12)}
[data-theme="dark"] .pd{--good:#4ade80;--warn:#fbbf24;--bad:#f87171;--ok:#6cb4e4;--good-bg:rgba(74,222,128,.14);--warn-bg:rgba(251,191,36,.14);--bad-bg:rgba(248,113,113,.14);--ok-bg:rgba(108,180,228,.15)}

.pd-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:22px}
.pd-head h1{font-family:var(--head);font-size:clamp(1.8rem,4vw,2.5rem);font-weight:700;line-height:1.1}
.pd-head p{color:var(--muted);font-size:.92rem;margin-top:6px}
.pd-filters{display:flex;gap:8px;flex-wrap:wrap}
.pd-sel{min-height:42px;padding:0 34px 0 12px;border-radius:12px;border:1px solid var(--line-strong);background:var(--card) url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236B748A' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'/%3e%3c/svg%3e") no-repeat right 11px center/15px;color:var(--ink);font:600 .85rem var(--body);appearance:none;-webkit-appearance:none;cursor:pointer}
.pd-sel:focus-visible{outline:3px solid rgba(44,110,155,.35);outline-offset:2px}

.pd-grid{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:18px;margin-bottom:18px}
.s12{grid-column:span 12}.s7{grid-column:span 7}.s6{grid-column:span 6}.s5{grid-column:span 5}.s4{grid-column:span 4}

.pd-card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow-sm);min-width:0}
.pd-card>header{display:flex;justify-content:space-between;align-items:baseline;gap:10px;padding:18px 22px 0}
.pd-card>header h2{font-family:var(--head);font-size:1.3rem;font-weight:700}
.pd-card>header small{color:var(--muted);font-size:.78rem}
.pd-body{padding:16px 22px 22px}

/* ---------- Hero ---------- */
.pd-hero{border:0;color:#fff;background:
  radial-gradient(90% 120% at 100% 0%,rgba(139,30,45,.55) 0,transparent 55%),
  linear-gradient(135deg,var(--brand-navy-deep),var(--brand-navy) 70%,var(--brand-navy-soft));
  border-radius:var(--r);box-shadow:var(--shadow-md);padding:clamp(20px,3vw,32px);
  display:grid;grid-template-columns:minmax(0,1.2fr) auto minmax(0,1.3fr);gap:clamp(18px,3vw,40px);align-items:center}
.pd-who{display:flex;gap:16px;align-items:center;min-width:0}
.pd-av{width:64px;height:64px;border-radius:50%;flex:none;display:grid;place-items:center;font:700 1.5rem var(--head);color:var(--brand-gold-light);border:2px solid var(--brand-gold);background:rgba(255,255,255,.06);overflow:hidden}
.pd-av img{width:100%;height:100%;object-fit:cover}
.pd-who h2{font-family:var(--head);font-size:clamp(1.4rem,2.6vw,1.9rem);line-height:1.1;color:#fff;overflow-wrap:anywhere}
.pd-who p{color:#c6d0e2;font-size:.88rem;margin-top:4px}
.pd-ring{position:relative;width:150px;height:150px}
.pd-ring svg{width:100%;height:100%;transform:rotate(-90deg)}
.pd-ring .trk{stroke:rgba(255,255,255,.14)}
.pd-ring .val{stroke:var(--brand-gold-light);stroke-linecap:round;transition:stroke-dasharray .8s var(--ease)}
.pd-ring .mid{position:absolute;inset:0;display:grid;place-content:center;text-align:center}
.pd-ring .mid b{font:700 2.3rem/1 var(--head)}
.pd-ring .mid span{font-size:.72rem;color:#c6d0e2;margin-top:4px}
.pd-facts{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.pd-fact{padding:12px;border-radius:14px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1)}
.pd-fact b{display:block;font:700 1.45rem/1.1 var(--head);color:#fff}
.pd-fact span{display:block;font-size:.74rem;color:#c6d0e2;margin-top:4px;line-height:1.3}
.pd-fact.up b{color:#86efac}.pd-fact.down b{color:#fca5a5}

/* ---------- Profile / contacts ---------- */
.pd-kv{list-style:none;display:grid;gap:10px}
.pd-kv li{display:flex;justify-content:space-between;gap:14px;padding:10px 0;border-bottom:1px dashed var(--line);font-size:.88rem}
.pd-kv li:last-child{border-bottom:0}
.pd-kv li span{color:var(--muted);font-weight:600;flex:none}
.pd-kv li b{color:var(--ink);text-align:right;font-weight:700;overflow-wrap:anywhere}
.pd-remarks{display:grid;gap:10px;margin-top:16px}
.pd-remarks blockquote{margin:0;padding:14px 16px;border-left:3px solid var(--brand-royal);border-radius:0 12px 12px 0;background:var(--bg-tint);font-size:.88rem;color:var(--ink-soft);line-height:1.6}
.pd-remarks b{display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin-bottom:4px}

/* ---------- Insights ---------- */
.pd-ins{list-style:none;display:grid;gap:10px;margin-top:4px}
.pd-ins li{display:flex;gap:12px;align-items:flex-start;padding:12px 14px;border-radius:12px;font-size:.9rem;line-height:1.45;background:var(--bg-tint);border-left:4px solid var(--c)}
.pd-ins li svg{margin-top:2px;font-size:18px;color:var(--c)}
.pd-ins .good{--c:var(--good)}.pd-ins .warn{--c:var(--warn)}.pd-ins .bad{--c:var(--bad)}.pd-ins .info{--c:var(--ok)}

/* ---------- Subjects ---------- */
.pd-subs{list-style:none;display:grid;gap:16px}
.pd-sub-top{display:flex;align-items:center;gap:10px;margin-bottom:6px}
.pd-sub-top b{flex:1;font-size:.93rem;font-weight:600;min-width:0;overflow-wrap:anywhere}
.pd-sub-top strong{font:700 1.15rem var(--head);min-width:2.6ch;text-align:right}
.pd-pill{display:inline-grid;place-items:center;min-width:26px;height:24px;padding:0 7px;border-radius:7px;font-size:.75rem;font-weight:800}
.good{--tc:var(--good);--tb:var(--good-bg)}.ok{--tc:var(--ok);--tb:var(--ok-bg)}.warn{--tc:var(--warn);--tb:var(--warn-bg)}.bad{--tc:var(--bad);--tb:var(--bad-bg)}
.pd-pill{color:var(--tc);background:var(--tb)}
.pd-track{position:relative;height:10px;border-radius:6px;background:var(--bg-tint)}
.pd-fill{position:absolute;inset:0 auto 0 0;border-radius:6px;background:var(--tc);transition:width .7s var(--ease)}
.pd-tick{position:absolute;top:-4px;bottom:-4px;width:3px;margin-left:-1.5px;border-radius:2px;background:var(--ink);opacity:.75;text-decoration:none}
.pd-sub-meta{display:flex;gap:14px;flex-wrap:wrap;margin-top:6px;font-size:.78rem;color:var(--muted)}
.pd-sub-meta .up{color:var(--good);font-weight:600}.pd-sub-meta .down{color:var(--bad);font-weight:600}
.pd-legend{display:flex;gap:16px;flex-wrap:wrap;margin-top:18px;padding-top:14px;border-top:1px dashed var(--line);font-size:.78rem;color:var(--muted)}
.pd-legend i{display:inline-block;vertical-align:middle;margin-right:6px}
.pd-legend .bar{width:18px;height:8px;border-radius:4px;background:var(--ok)}
.pd-legend .tk{width:3px;height:14px;border-radius:2px;background:var(--ink);opacity:.75}

/* ---------- Distribution + lists ---------- */
.pd-dist{display:flex;height:14px;border-radius:8px;overflow:hidden;gap:2px;background:var(--bg-tint)}
.pd-dist i{display:block;min-width:0}
.pd-dist-leg{display:grid;grid-template-columns:repeat(6,1fr);gap:6px;margin-top:12px;text-align:center}
.pd-dist-leg div{padding:8px 0;border-radius:10px;background:var(--tb);color:var(--tc)}
.pd-dist-leg b{display:block;font:700 1.2rem/1 var(--head)}
.pd-dist-leg span{font-size:.7rem;font-weight:700}
.pd-two{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:20px}
.pd-two h3{font-size:.8rem;font-weight:700;color:var(--muted);margin-bottom:8px}
.pd-two ul{list-style:none;display:grid;gap:6px}
.pd-two li{display:flex;justify-content:space-between;gap:8px;font-size:.86rem;padding:8px 10px;border-radius:10px;background:var(--bg-tint)}
.pd-two li strong{color:var(--tc)}
.pd-none{font-size:.84rem;color:var(--muted)}

/* ---------- Trend chart ---------- */
.pd-svg{width:100%;height:auto;display:block;overflow:visible}
.pd-svg text{font-family:var(--body);fill:var(--muted);font-size:10px}
.pd-svg .grid{stroke:var(--line);stroke-width:1}
.pd-svg .pass{stroke:var(--bad);stroke-width:1;stroke-dasharray:4 4;opacity:.55}
.pd-svg .line{fill:none;stroke:var(--brand-royal);stroke-width:2.5;stroke-linejoin:round;stroke-linecap:round}
.pd-svg .dot{fill:var(--card);stroke:var(--brand-royal);stroke-width:2.5}
.pd-svg .val{fill:var(--ink);font-weight:700;font-size:11px}
.pd-movers{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px}
.pd-mv{display:inline-flex;gap:6px;align-items:center;padding:5px 10px;border-radius:999px;font-size:.78rem;font-weight:600;color:var(--tc);background:var(--tb)}

/* ---------- Attendance ---------- */
.pd-att-top{display:flex;align-items:baseline;gap:12px;flex-wrap:wrap}
.pd-att-top b{font:700 2.6rem/1 var(--head)}
.pd-att-top span{font-size:.85rem;color:var(--muted)}
.pd-weeks{display:flex;align-items:flex-end;gap:8px;height:96px;margin-top:16px;padding-bottom:1px;border-bottom:1px solid var(--line)}
.pd-wk{flex:1;display:flex;flex-direction:column;justify-content:flex-end;height:100%}
.pd-wk i{display:block;border-radius:6px 6px 2px 2px;background:var(--tc);min-height:4px}
.pd-wk.none i{background:transparent;border:1.5px dashed var(--line-strong);height:10px !important}
.pd-wk-lab{display:flex;justify-content:space-between;font-size:.7rem;color:var(--muted);margin-top:6px}
.pd-seg{display:flex;height:10px;border-radius:6px;overflow:hidden;gap:2px;margin-top:18px;background:var(--bg-tint)}
.pd-seg i{display:block}
.pd-seg-leg{display:flex;gap:14px;flex-wrap:wrap;margin-top:10px;font-size:.78rem;color:var(--muted)}
.pd-seg-leg i{display:inline-block;width:9px;height:9px;border-radius:3px;margin-right:6px}
.pd-chips{display:flex;gap:6px;flex-wrap:wrap;margin-top:12px}
.pd-chip{padding:4px 10px;border-radius:999px;font-size:.76rem;font-weight:600;background:var(--bad-bg);color:var(--bad)}

/* ---------- Assignments ---------- */
.pd-asg{list-style:none}
.pd-asg li{display:flex;align-items:center;gap:14px;padding:14px 22px;border-top:1px solid var(--line)}
.pd-asg li:first-child{border-top:0}
.pd-date{flex:none;width:48px;text-align:center;padding:6px 0;border-radius:12px;background:var(--bg-tint)}
.pd-date b{display:block;font:700 1.25rem/1 var(--head)}
.pd-date span{font-size:.66rem;font-weight:700;color:var(--muted)}
.pd-asg h3{font-size:.93rem;font-weight:600;line-height:1.3}
.pd-asg p{font-size:.78rem;color:var(--muted)}
.pd-asg .grow{flex:1;min-width:0}
.pd-due{flex:none;padding:4px 10px;border-radius:999px;font-size:.74rem;font-weight:700;color:var(--tc);background:var(--tb)}
.pd-due.neutral{--tc:var(--muted);--tb:var(--bg-tint)}

/* ---------- Fees + actions ---------- */
.pd-fees{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.pd-fees b{display:block;font:700 2.1rem/1 var(--head)}
.pd-fees span{font-size:.8rem;color:var(--muted)}
.pd-actions{display:grid;gap:8px;margin-top:4px}
.pd-act{display:flex;align-items:center;gap:12px;min-height:48px;padding:10px 14px;border-radius:12px;background:var(--bg-tint);font-weight:600;font-size:.9rem;transition:background .15s,transform .15s}
.pd-act:hover{background:var(--ok-bg)}
.pd-act svg{font-size:19px;color:var(--brand-royal)}
.pd-act em{margin-left:auto;font-style:normal;color:var(--muted)}
.pd-empty{text-align:center;padding:36px 20px;color:var(--muted)}
.pd-empty b{display:block;font:700 1.2rem var(--head);color:var(--ink);margin-bottom:4px}

@media (max-width:1180px){
  .pd-hero{grid-template-columns:1fr auto}
  .pd-facts{grid-column:1/-1}
  .s7,.s5,.s6,.s4{grid-column:span 12}
}
@media (max-width:720px){
  .pd-hero{grid-template-columns:1fr;justify-items:start}
  .pd-ring{justify-self:center}
  .pd-two{grid-template-columns:1fr}
  .pd-card>header{padding:16px 16px 0}
  .pd-body{padding:14px 16px 18px}
  .pd-asg li{padding:12px 16px}
  .pd-head{align-items:flex-start}
  .pd-filters{width:100%}.pd-sel{flex:1}
}
@media (prefers-reduced-motion:reduce){.pd *{transition:none !important}}
</style>
@endpush

@section('content')
@php
  $first       = explode(' ', trim($parent->name))[0];
  $childFirst  = explode(' ', trim($child->name))[0];
  $initial     = mb_strtoupper(mb_substr($child->name, 0, 1));
  $photo       = $studentRecord->photo_url ?? null;

  $tone = fn ($g) => match ($g) { 'A', 'B' => 'good', 'C' => 'ok', 'D', 'E' => 'warn', default => 'bad' };
  $num  = fn ($v) => rtrim(rtrim(number_format((float) $v, 1), '0'), '.');
  $ord  = fn ($n) => $n . (in_array($n % 100, [11, 12, 13]) ? 'th' : ([1 => 'st', 2 => 'nd', 3 => 'rd'][$n % 10] ?? 'th'));
  $C    = 2 * M_PI * 54;
  $hr   = (int) now()->format('G');
  $hello = $hr < 12 ? 'Good morning' : ($hr < 17 ? 'Good afternoon' : 'Good evening');
  $gColors = ['A' => 'good', 'B' => 'good', 'C' => 'ok', 'D' => 'warn', 'E' => 'warn', 'F' => 'bad'];
@endphp

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="p-trend" viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></symbol>
  <symbol id="p-book" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></symbol>
  <symbol id="p-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></symbol>
  <symbol id="p-star" viewBox="0 0 24 24"><polygon points="12 2 15.1 8.3 22 9.3 17 14.1 18.2 21 12 17.8 5.8 21 7 14.1 2 9.3 8.9 8.3 12 2"/></symbol>
  <symbol id="p-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></symbol>
  <symbol id="p-go" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></symbol>
</svg>

<div class="pd">

  {{-- ============ HEADER + FILTERS ============ --}}
  <div class="pd-head">
    <div>
      <h1>{{ $hello }}, {{ $first }}</h1>
      <p>A summary of how {{ $childFirst }} is doing{{ $term ? ' this ' . strtolower($term) : '' }}.</p>
    </div>

    <form method="GET" class="pd-filters" aria-label="Dashboard filters">
      @if($students->count() > 1)
        <select name="child" class="pd-sel" aria-label="Child" onchange="this.form.submit()">
          @foreach($students as $s)
            <option value="{{ $s->id }}" @selected($s->id === $studentRecord->id)>
              {{ $s->user->name ?? $s->full_name }}
            </option>
          @endforeach
        </select>
      @endif
      @if($sessions->isNotEmpty())
        <select name="session" class="pd-sel" aria-label="Session" onchange="this.form.submit()">
          @foreach($sessions as $s)
            <option value="{{ $s }}" @selected($s === $session)>{{ $s }}</option>
          @endforeach
        </select>
      @endif
      @if($terms->isNotEmpty())
        <select name="term" class="pd-sel" aria-label="Term" onchange="this.form.submit()">
          @foreach($terms as $t)
            <option value="{{ $t }}" @selected($t === $term)>{{ $t }}</option>
          @endforeach
        </select>
      @endif
      <noscript><button class="btn btn-ghost">Apply</button></noscript>
    </form>
  </div>

  {{-- ============ HERO ============ --}}
  <section class="pd-hero" style="margin-bottom:18px">
    <div class="pd-who">
      <div class="pd-av" aria-hidden="true">
        @if($photo)
          <img src="{{ $photo }}" alt="">
        @else
          {{ $initial }}
        @endif
      </div>
      <div>
        <h2>{{ $child->name }}</h2>
        <p>{{ $className }}@if($term) · {{ $term }}, {{ $session }}@endif</p>
      </div>
    </div>

    <div class="pd-ring" role="img" aria-label="Average score {{ $summary['average'] !== null ? $num($summary['average']) . ' percent' : 'not available' }}">
      <svg viewBox="0 0 120 120">
        <circle class="trk" cx="60" cy="60" r="54" fill="none" stroke-width="9"/>
        <circle class="val" cx="60" cy="60" r="54" fill="none" stroke-width="9"
                stroke-dasharray="{{ $summary['average'] !== null ? round($C * min(100, $summary['average']) / 100, 1) : 0 }} {{ round($C, 1) }}"/>
      </svg>
      <div class="mid">
        <b>{{ $summary['average'] !== null ? $num($summary['average']) : '—' }}</b>
        <span>{{ $summary['grade'] ? 'Grade ' . $summary['grade'] . ' · ' . $summary['remark'] : 'No results yet' }}</span>
      </div>
    </div>

    <div class="pd-facts">
      <div class="pd-fact">
        <b>{{ $summary['position'] ? $ord($summary['position']) : '—' }}</b>
        <span>{{ $summary['class_size'] ? 'position of ' . $summary['class_size'] . ' in class' : 'class position' }}</span>
      </div>
      <div class="pd-fact {{ $summary['diff'] === null ? '' : ($summary['diff'] >= 0 ? 'up' : 'down') }}">
        <b>{{ $summary['diff'] !== null ? ($summary['diff'] >= 0 ? '+' : '−') . $num(abs($summary['diff'])) : '—' }}</b>
        <span>vs class average{{ $summary['class_avg'] !== null ? ' (' . $num($summary['class_avg']) . ')' : '' }}</span>
      </div>
      <div class="pd-fact">
        <b>{{ $attendance['pct'] !== null ? $attendance['pct'] . '%' : '—' }}</b>
        <span>attendance</span>
      </div>
    </div>
  </section>

  {{-- ============ STUDENT PROFILE + CONTACT ============ --}}
  <div class="pd-grid">
    <section class="pd-card s6">
      <header>
        <h2>Student profile</h2>
        <small>{{ $studentRecord->admission_number ?: '—' }}</small>
      </header>
      <div class="pd-body">
        @if($profileRows->isEmpty())
          <p class="pd-none">No profile details on file yet.</p>
        @else
          <ul class="pd-kv">
            @foreach($profileRows as $label => $value)
              <li><span>{{ $label }}</span><b>{{ $value }}</b></li>
            @endforeach
          </ul>
        @endif
      </div>
    </section>

    <section class="pd-card s6">
      <header>
        <h2>Guardian &amp; contact</h2>
        <small>On file</small>
      </header>
      <div class="pd-body">
        @if($contactRows->isEmpty())
          <p class="pd-none">No contact details on file yet.</p>
        @else
          <ul class="pd-kv">
            @foreach($contactRows as $label => $value)
              <li>
                <span>{{ $label }}</span>
                <b>
                  @if($label === 'Email' && filter_var($value, FILTER_VALIDATE_EMAIL))
                    <a href="mailto:{{ $value }}">{{ $value }}</a>
                  @elseif($label === 'Phone')
                    <a href="tel:{{ preg_replace('/\s+/', '', $value) }}">{{ $value }}</a>
                  @else
                    {{ $value }}
                  @endif
                </b>
              </li>
            @endforeach
          </ul>
        @endif

        @if(filled($studentRecord->medical_notes))
          <div class="pd-medical" style="margin-top:14px;padding:10px 12px;border-radius:12px;background:var(--bad-bg);border-left:4px solid var(--bad)">
            <strong style="font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--bad)">Medical notes</strong>
            <p style="margin-top:4px;font-size:.88rem;color:var(--ink)">{{ $studentRecord->medical_notes }}</p>
          </div>
        @endif
      </div>
    </section>
  </div>

  {{-- ============ REMARKS ============ --}}
  @if($sheet && (filled($sheet->teacher_comment) || filled($sheet->principal_comment)))
    <div class="pd-grid">
      <section class="pd-card s12">
        <header>
          <h2>Remarks — {{ $term }}</h2>
          <small>{{ $session }}</small>
        </header>
        <div class="pd-body">
          <div class="pd-remarks">
            @if(filled($sheet->teacher_comment))
              <blockquote>
                <b>Class teacher</b>
                {{ $sheet->teacher_comment }}
              </blockquote>
            @endif
            @if(filled($sheet->principal_comment))
              <blockquote>
                <b>Principal</b>
                {{ $sheet->principal_comment }}
              </blockquote>
            @endif
          </div>

          @if($nextTerm)
            <p style="margin-top:14px;font-size:.86rem;color:var(--muted)">
              Next term begins <strong style="color:var(--ink)">{{ $nextTerm }}</strong>.
            </p>
          @endif
        </div>
      </section>
    </div>
  @endif

  @if(!$hasScores)
    <div class="pd-card" style="margin-bottom:18px">
      <div class="pd-empty">
        <b>No results published yet</b>
        Scores for {{ $childFirst }} will appear here as soon as the school publishes them.
      </div>
    </div>
  @endif

  {{-- ============ INSIGHTS + SUBJECTS ============ --}}
  @if($hasScores)
  <div class="pd-grid">
    <section class="pd-card s5">
      <header><h2>What stands out</h2><small>Auto-generated</small></header>
      <div class="pd-body">
        <ul class="pd-ins">
          @forelse($insights as $in)
            <li class="{{ $in['tone'] }}">
              <svg class="i"><use href="#{{ ['good' => 'p-star', 'warn' => 'p-alert', 'bad' => 'p-alert', 'info' => 'p-info'][$in['tone']] }}"/></svg>
              <span>{{ $in['text'] }}</span>
            </li>
          @empty
            <li class="info"><svg class="i"><use href="#p-info"/></svg><span>Nothing unusual this term.</span></li>
          @endforelse
        </ul>

        <div class="pd-two">
          <div>
            <h3>Strongest subjects</h3>
            @if($strengths->isEmpty())
              <p class="pd-none">None at 60% or above yet.</p>
            @else
              <ul>@foreach($strengths as $s)<li class="{{ $tone($s['grade']) }}"><span>{{ $s['name'] }}</span><strong>{{ $num($s['score']) }}</strong></li>@endforeach</ul>
            @endif
          </div>
          <div>
            <h3>Needs attention</h3>
            @if($focus->isEmpty())
              <p class="pd-none">Every subject is at 60% or above.</p>
            @else
              <ul>@foreach($focus as $s)<li class="{{ $tone($s['grade']) }}"><span>{{ $s['name'] }}</span><strong>{{ $num($s['score']) }}</strong></li>@endforeach</ul>
            @endif
          </div>
        </div>
      </div>
    </section>

    <section class="pd-card s7">
      <header><h2>Subject performance</h2><small>{{ $summary['subjects'] }} {{ \Illuminate\Support\Str::plural('subject', $summary['subjects']) }}</small></header>
      <div class="pd-body">
        <ul class="pd-subs">
          @foreach($subjects as $s)
            @php $t = $tone($s['grade']); @endphp
            <li class="{{ $t }}">
              <div class="pd-sub-top">
                <b>{{ $s['name'] }}</b>
                <span class="pd-pill">{{ $s['grade'] }}</span>
                <strong>{{ $num($s['score']) }}</strong>
              </div>
              <div class="pd-track" role="img" aria-label="{{ $s['name'] }} {{ $num($s['score']) }} percent">
                <i class="pd-fill" style="width:{{ min(100, $s['score']) }}%"></i>
                @if($s['class_avg'] !== null)<u class="pd-tick" style="left:{{ min(100, $s['class_avg']) }}%" title="Class average {{ $num($s['class_avg']) }}"></u>@endif
              </div>
              <div class="pd-sub-meta">
                <span>{{ $s['remark'] }}</span>
                @if($s['diff'] !== null)
                  <span class="{{ $s['diff'] >= 0 ? 'up' : 'down' }}">{{ $s['diff'] >= 0 ? '+' : '−' }}{{ $num(abs($s['diff'])) }} vs class</span>
                @endif
                @if($s['change'] !== null && $s['change'] != 0)
                  <span class="{{ $s['change'] > 0 ? 'up' : 'down' }}">{{ $s['change'] > 0 ? '↑' : '↓' }} {{ $num(abs($s['change'])) }} since last term</span>
                @endif
              </div>
            </li>
          @endforeach
        </ul>
        <div class="pd-legend">
          <span><i class="bar"></i>{{ $childFirst }}'s score</span>
          @if($summary['class_avg'] !== null)<span><i class="tk"></i>Class average</span>@endif
        </div>
      </div>
    </section>
  </div>

  {{-- ============ GRADES + TREND ============ --}}
  <div class="pd-grid">
    <section class="pd-card s5">
      <header><h2>Grade spread</h2><small>Subjects per grade</small></header>
      <div class="pd-body">
        <div class="pd-dist" role="img" aria-label="Grade distribution">
          @foreach($distribution as $letter => $count)
            @if($count)<i class="{{ $gColors[$letter] }}" style="flex:{{ $count }};background:var(--tc)" title="Grade {{ $letter }}: {{ $count }}"></i>@endif
          @endforeach
        </div>
        <div class="pd-dist-leg">
          @foreach($distribution as $letter => $count)
            <div class="{{ $gColors[$letter] }}"><b>{{ $count }}</b><span>{{ $letter }}</span></div>
          @endforeach
        </div>
        <p class="pd-none" style="margin-top:14px">A is 70 and above, B 60–69, C 50–59, D 45–49, E 40–44, F below 40.</p>
      </div>
    </section>

    <section class="pd-card s7">
      <header><h2>Progress across terms</h2><small>{{ $session }}</small></header>
      <div class="pd-body">
        @php
          $n = $trend->count(); $W = 360; $H = 176; $pl = 30; $pr = 22; $pt = 24; $pb = 30;
          $pw = $W - $pl - $pr; $ph = $H - $pt - $pb;
          $pts = $trend->values()->map(function ($t, $i) use ($n, $pl, $pw, $pt, $ph) {
            return [
              'x' => round($n > 1 ? $pl + $pw * $i / ($n - 1) : $pl + $pw / 2, 1),
              'y' => round($pt + $ph * (1 - min(100, $t['avg']) / 100), 1),
              'avg' => $t['avg'], 'term' => str_replace(' Term', '', $t['term']),
            ];
          });
          $line = $pts->map(fn ($p, $i) => ($i ? 'L' : 'M') . $p['x'] . ' ' . $p['y'])->implode(' ');
          $base = $pt + $ph;
          $area = $n > 1 ? $line . ' L' . $pts->last()['x'] . ' ' . $base . ' L' . $pts->first()['x'] . ' ' . $base . ' Z' : '';
        @endphp
        <svg class="pd-svg" viewBox="0 0 {{ $W }} {{ $H }}" role="img" aria-label="Average score per term">
          <defs><linearGradient id="trendFill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2C6E9B" stop-opacity=".28"/><stop offset="1" stop-color="#2C6E9B" stop-opacity="0"/></linearGradient></defs>
          @foreach([0, 50, 100] as $g)
            @php $gy = $pt + $ph * (1 - $g / 100); @endphp
            <line class="{{ $g === 50 ? 'pass' : 'grid' }}" x1="{{ $pl }}" x2="{{ $W - $pr }}" y1="{{ $gy }}" y2="{{ $gy }}"/>
            <text x="{{ $pl - 6 }}" y="{{ $gy + 3 }}" text-anchor="end">{{ $g }}</text>
          @endforeach
          @if($area)<path d="{{ $area }}" fill="url(#trendFill)"/>@endif
          @if($n > 1)<path class="line" d="{{ $line }}"/>@endif
          @foreach($pts as $p)
            <circle class="dot" cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="5"/>
            <text class="val" x="{{ $p['x'] }}" y="{{ $p['y'] - 11 }}" text-anchor="middle">{{ $num($p['avg']) }}</text>
            <text x="{{ $p['x'] }}" y="{{ $H - 9 }}" text-anchor="middle">{{ $p['term'] }}</text>
          @endforeach
        </svg>

        @if($movers['up']->isNotEmpty() || $movers['down']->isNotEmpty())
          <div class="pd-movers">
            @foreach($movers['up'] as $m)<span class="pd-mv good">↑ {{ $m['name'] }} +{{ $num($m['change']) }}</span>@endforeach
            @foreach($movers['down'] as $m)<span class="pd-mv bad">↓ {{ $m['name'] }} −{{ $num(abs($m['change'])) }}</span>@endforeach
          </div>
        @elseif($n < 2)
          <p class="pd-none" style="margin-top:12px">Trends appear once a second term’s results are published.</p>
        @endif
      </div>
    </section>
  </div>
  @endif

  {{-- ============ ATTENDANCE + ASSIGNMENTS ============ --}}
  <div class="pd-grid">
    <section class="pd-card s5">
      <header><h2>Attendance</h2><small>Last 8 weeks</small></header>
      <div class="pd-body">
        @php $ap = $attendance['pct']; $at = $ap === null ? 'ok' : ($ap >= 90 ? 'good' : ($ap >= 75 ? 'warn' : 'bad')); @endphp
        <div class="pd-att-top">
          <b>{{ $ap !== null ? $ap . '%' : '—' }}</b>
          <span>
            @if($attendance['delta'] !== null && $attendance['delta'] != 0)
              {{ $attendance['delta'] > 0 ? '↑' : '↓' }} {{ abs($attendance['delta']) }} pts vs the 4 weeks before
            @else
              {{ $attendance['total'] }} school {{ \Illuminate\Support\Str::plural('day', $attendance['total']) }} recorded
            @endif
          </span>
        </div>

        <div class="pd-weeks" role="img" aria-label="Weekly attendance for the last 8 weeks">
          @foreach($attendance['weeks'] as $w)
            @php $wt = $w['pct'] === null ? 'ok' : ($w['pct'] >= 90 ? 'good' : ($w['pct'] >= 75 ? 'warn' : 'bad')); @endphp
            <div class="pd-wk {{ $wt }} {{ $w['pct'] === null ? 'none' : '' }}" title="Week of {{ $w['label'] }}: {{ $w['pct'] !== null ? $w['pct'] . '%' : 'no records' }}">
              <i style="height:{{ $w['pct'] ?? 0 }}%"></i>
            </div>
          @endforeach
        </div>
        <div class="pd-wk-lab">
          <span>{{ optional($attendance['weeks']->first())['label'] ?? '' }}</span>
          <span>This week</span>
        </div>

        @if($attendance['total'])
          @php $segs = [['present', 'Present', 'var(--good)'], ['late', 'Late', 'var(--warn)'], ['absent', 'Absent', 'var(--bad)'], ['other', 'Excused / other', 'var(--muted)']]; @endphp
          <div class="pd-seg">
            @foreach($segs as [$k, $lbl, $col])
              @if($attendance[$k])<i style="flex:{{ $attendance[$k] }};background:{{ $col }}" title="{{ $lbl }}: {{ $attendance[$k] }}"></i>@endif
            @endforeach
          </div>
          <div class="pd-seg-leg">
            @foreach($segs as [$k, $lbl, $col])
              @if($attendance[$k])<span><i style="background:{{ $col }}"></i>{{ $lbl }} {{ $attendance[$k] }}</span>@endif
            @endforeach
          </div>
        @endif

        @if($attendance['absences']->isNotEmpty())
          <div class="pd-chips" aria-label="Recent absences">
            @foreach($attendance['absences'] as $d)<span class="pd-chip">Absent {{ $d }}</span>@endforeach
          </div>
        @endif
      </div>
    </section>

    <section class="pd-card s7">
      <header><h2>Upcoming assignments</h2><small>{{ $className }}</small></header>
      <div class="pd-body" style="padding:10px 0 6px">
        @if($assignments->isEmpty())
          <div class="pd-empty"><b>All clear</b>No assignments are due right now.</div>
        @else
          <ul class="pd-asg">
            @foreach($assignments as $a)
              @php
                $due = \Carbon\Carbon::parse($a->due_date);
                $dl = $a->days_left;
                $dt = $dl <= 0 ? 'bad' : ($dl <= 2 ? 'warn' : 'neutral');
                $subj = is_string($a->subject ?? null) ? $a->subject : null;
              @endphp
              <li>
                <div class="pd-date"><b>{{ $due->format('j') }}</b><span>{{ strtoupper($due->format('M')) }}</span></div>
                <div class="grow">
                  <h3>{{ $a->title ?? 'Assignment' }}</h3>
                  <p>{{ $subj ? $subj . ' · ' : '' }}Due {{ $due->format('l') }}</p>
                </div>
                <span class="pd-due {{ $dt }}">{{ $dl <= 0 ? 'Due today' : ($dl === 1 ? 'Tomorrow' : 'In ' . $dl . ' days') }}</span>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </section>
  </div>

  {{-- ============ FEES + SHORTCUTS ============ --}}
  <div class="pd-grid">
    <section class="pd-card s5">
      <header><h2>School fees</h2></header>
      <div class="pd-body">
        <div class="pd-fees">
          <div>
            <b>{{ $fees['currency'] }}{{ number_format($fees['outstanding']) }}</b>
            <span>{{ $fees['outstanding'] > 0 ? 'outstanding balance' : 'Nothing outstanding' }}</span>
          </div>
          <a href="{{ url('portal/parent/fees') }}" class="btn btn-gold">{{ $fees['outstanding'] > 0 ? 'Pay fees' : 'View fees' }}</a>
        </div>
      </div>
    </section>

    <section class="pd-card s7">
      <header><h2>Go to</h2></header>
      <div class="pd-body">
        <div class="pd-actions" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr))">
          <a class="pd-act" href="{{ url('portal/parent/results') }}"><svg class="i"><use href="#i-award"/></svg>Full results<em>→</em></a>
          <a class="pd-act" href="{{ url('portal/parent/attendance') }}"><svg class="i"><use href="#i-check"/></svg>Attendance log<em>→</em></a>
          <a class="pd-act" href="{{ url('portal/parent/assignments') }}"><svg class="i"><use href="#i-clipboard"/></svg>All assignments<em>→</em></a>
        </div>
      </div>
    </section>
  </div>

</div>
@endsection