@extends('layouts.app')

@section('title', $title . ' — God\'s Wisdom International Secondary School')
@section('meta_description', 'There was a problem signing in to the GWISS portal.')

@push('styles')
<style>
/* ============================================================
   AUTH ERROR PAGE — GWISS (navy · crimson · silver)
   ============================================================ */
.error-page{
  --navy:#0A1F44; --navy-deep:#061530; --navy-soft:#14306b;
  --crimson:#9B2335; --crimson-deep:#7A1827;
  --silver:#C4CAD4; --silver-light:#E6E9EE; --mist:#F4F6F9;
  --ink:#111827; --slate:#4B5563;
  --line:rgba(10,31,68,.10);
  --font-head:'Cormorant Garamond', Georgia, serif;
  --font-body:'Inter', system-ui, -apple-system, sans-serif;
  --ease:cubic-bezier(.22,.61,.36,1);

  position:relative; min-height:80vh; display:flex; align-items:center; justify-content:center;
  padding:clamp(40px, 8vw, 96px) 16px;
  background:
    radial-gradient(ellipse at 15% 0%, rgba(155,35,53,.35), transparent 50%),
    radial-gradient(ellipse at 90% 100%, rgba(196,202,212,.14), transparent 55%),
    linear-gradient(160deg, var(--navy-deep) 0%, var(--navy) 100%);
  font-family:var(--font-body); line-height:1.65; color:var(--ink);
  overflow:hidden; isolation:isolate;
}
/* faint silver grid */
.error-page::before{
  content:''; position:absolute; inset:0; z-index:0; pointer-events:none; opacity:.5;
  background-image:
    linear-gradient(rgba(196,202,212,.06) 1px, transparent 1px),
    linear-gradient(90deg, rgba(196,202,212,.06) 1px, transparent 1px);
  background-size:56px 56px;
  mask-image:radial-gradient(ellipse at center, #000 30%, transparent 75%);
  -webkit-mask-image:radial-gradient(ellipse at center, #000 30%, transparent 75%);
}
.error-page .wm-word{
  position:absolute; bottom:-6%; left:-2%; z-index:0; pointer-events:none; user-select:none;
  font-family:var(--font-head); font-weight:700; line-height:.8; white-space:nowrap;
  font-size:clamp(6rem, 24vw, 22rem); color:#fff; opacity:.04;
}
.error-page .container{ width:min(880px, 100%); position:relative; z-index:2; }

/* ---------- Card: emblem panel + message panel ---------- */
.error-card{
  display:grid; grid-template-columns:1fr;
  background:#fff; border-radius:20px; overflow:hidden;
  box-shadow:0 40px 90px -30px rgba(0,0,0,.6), 0 0 0 1px rgba(255,255,255,.06);
  animation:errRise .6s var(--ease) both;
}
@keyframes errRise{ from{opacity:0; transform:translateY(18px);} to{opacity:1; transform:none;} }
@media (min-width:760px){ .error-card{ grid-template-columns:300px 1fr; } }

/* Left: brand panel */
.error-brand{
  position:relative; padding:32px 28px;
  background:linear-gradient(170deg, var(--navy-soft) 0%, var(--navy) 60%, var(--navy-deep) 100%);
  color:#fff; display:flex; flex-direction:row; align-items:center; gap:16px;
}
.error-brand::after{ /* crimson edge */
  content:''; position:absolute; left:0; right:0; bottom:0; height:4px; background:var(--crimson);
}
@media (min-width:760px){
  .error-brand{ flex-direction:column; justify-content:center; text-align:center; gap:20px; padding:44px 28px; }
  .error-brand::after{ left:auto; top:0; right:0; bottom:0; width:4px; height:auto; }
}
.error-emblem{
  width:64px; height:64px; flex:none; display:grid; place-items:center; border-radius:50%;
  background:rgba(255,255,255,.06); border:1px solid rgba(196,202,212,.35);
}
@media (min-width:760px){ .error-emblem{ width:104px; height:104px; } }
.error-emblem svg{ width:55%; height:55%; }
.error-school{
  font-family:var(--font-head); font-size:1.15rem; font-weight:700; line-height:1.25; color:#fff; margin:0;
}
@media (min-width:760px){ .error-school{ font-size:1.35rem; } }
.error-motto{
  margin:4px 0 0; font-family:var(--font-head); font-style:italic; font-size:.95rem; color:var(--silver);
}

/* Right: content */
.error-main{ padding:clamp(28px, 5vw, 48px) clamp(22px, 4.5vw, 48px) clamp(22px, 3vw, 32px); }
.error-status{
  display:inline-flex; align-items:center; gap:10px; margin:0 0 14px;
  font-size:.86rem; font-weight:600; color:var(--crimson);
}
.error-status svg{ width:20px; height:20px; flex:none; }
.error-main h1{
  font-family:var(--font-head); color:var(--navy);
  font-size:clamp(1.9rem, 4.2vw, 2.7rem); line-height:1.1; font-weight:700; letter-spacing:-.015em;
  margin:0 0 12px; overflow-wrap:break-word;
}
.error-main .message{
  color:var(--slate); font-size:1rem; margin:0 0 28px; max-width:46ch; overflow-wrap:break-word;
}

/* Actions */
.error-actions{ display:flex; flex-direction:column; gap:12px; }
@media (min-width:520px){ .error-actions{ flex-direction:row; } }
.error-page .btn{
  display:inline-flex; align-items:center; justify-content:center;
  padding:13px 24px; min-height:48px; border-radius:10px;
  font-weight:600; font-size:.95rem; text-decoration:none; white-space:nowrap;
  transition:background .25s var(--ease), color .25s var(--ease), border-color .25s var(--ease);
}
.error-page .btn-primary{ background:var(--navy); color:#fff; border:1.5px solid var(--navy); }
.error-page .btn-primary:hover{ background:var(--crimson); border-color:var(--crimson); }
.error-page .btn-ghost{ background:transparent; color:var(--navy); border:1.5px solid var(--silver); }
.error-page .btn-ghost:hover{ border-color:var(--navy); background:var(--mist); }
.error-page .btn:focus-visible{ outline:3px solid rgba(155,35,53,.45); outline-offset:3px; }

/* Technical details */
.error-debug{
  margin:0 0 24px; border:1px solid var(--line); border-radius:12px; overflow:hidden; background:var(--mist);
}
.error-debug > summary{
  cursor:pointer; list-style:none; padding:11px 16px;
  font-size:.84rem; font-weight:600; color:var(--slate);
  display:flex; align-items:center; justify-content:space-between; gap:10px;
}
.error-debug > summary::-webkit-details-marker{ display:none; }
.error-debug > summary::after{
  content:''; width:8px; height:8px; margin-right:4px; flex:none;
  border-right:2px solid currentColor; border-bottom:2px solid currentColor;
  transform:rotate(45deg); transition:transform .2s var(--ease);
}
.error-debug[open] > summary::after{ transform:rotate(-135deg); }
.error-debug > summary:hover{ background:var(--silver-light); }
.error-debug > summary:focus-visible{ outline:3px solid rgba(155,35,53,.45); outline-offset:-3px; }
.error-debug pre{
  margin:0; padding:14px 16px 16px; background:var(--navy-deep); color:var(--silver);
  font-family:ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size:.76rem; line-height:1.6; white-space:pre-wrap; word-break:break-word;
  overflow:auto; max-height:240px;
}
.error-debug pre .k{ color:#8FB4FF; font-weight:700; }
.error-debug pre .v{ color:#fff; }
.error-debug pre .p{ color:#9AD8A3; }

/* Help strip */
.error-help{
  grid-column:1 / -1; display:flex; flex-wrap:wrap; align-items:center; gap:6px 18px;
  padding:16px clamp(22px, 4.5vw, 48px); background:var(--mist); border-top:1px solid var(--line);
  font-size:.88rem; color:var(--slate);
}
.error-help b{ font-weight:600; color:var(--navy); margin-right:auto; }
.error-help a{ color:var(--navy); font-weight:600; text-decoration:underline; text-decoration-color:var(--silver); text-underline-offset:3px; }
.error-help a:hover{ color:var(--crimson); text-decoration-color:var(--crimson); }

.error-back{ text-align:center; margin:22px 0 0; font-size:.88rem; }
.error-back a{ color:var(--silver); text-decoration:none; font-weight:500; }
.error-back a:hover{ color:#fff; text-decoration:underline; text-underline-offset:3px; }

@media (prefers-reduced-motion: reduce){
  .error-card{ animation:none; }
  .error-page .btn, .error-debug > summary::after{ transition:none; }
}
</style>
@endpush

@section('content')
<div class="error-page">
  <span class="wm-word" aria-hidden="true">GWISS</span>

  <div class="container">
    <div class="error-card" role="alert" aria-live="assertive">

      {{-- Brand panel --}}
      <div class="error-brand">
        <div class="error-emblem" aria-hidden="true">
          {{-- Flame torch placeholder. Swap for the real logo: <img src="{{ asset('images/logo.png') }}" alt=""> --}}
          <svg viewBox="0 0 48 48" fill="none">
            <path d="M24 3c1 6-5 9-5 15 0 3 1.6 5.2 3.6 6.4-.4-2.6.8-4.6 2.4-6.4 1.2 3 4.4 5 4.4 9a9 9 0 0 1-18 0c0-6 4-8.6 6-12.4C19 14 21.4 8.6 24 3Z" fill="#9B2335"/>
            <path d="M24 22c.6 2.6-2.4 4-2.4 7a2.4 2.4 0 0 0 4.8 0c0-1.2-.6-2-1-2.8-.6-1.2-.8-2.4-1.4-4.2Z" fill="#E6E9EE"/>
            <path d="M16 36h16l-2 4H18l-2-4Z" fill="#C4CAD4"/>
            <rect x="21" y="40" width="6" height="5" rx="1" fill="#C4CAD4"/>
          </svg>
        </div>
        <div>
          <p class="error-school">God's Wisdom International Secondary School</p>
          <p class="error-motto">In God We Trust</p>
        </div>
      </div>

      {{-- Message --}}
      <div class="error-main">
        <p class="error-status">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="4" y="10" width="16" height="11" rx="2"/>
            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
          </svg>
          Sign-in problem
        </p>

        <h1>{{ $title }}</h1>
        <p class="message">{{ $message }}</p>

        @if (!empty($debug))
          <details class="error-debug">
            <summary>Technical details</summary>
            <pre><span class="k">Exception:</span> <span class="v">{{ $debug['class'] }}</span>
<span class="k">Message:  </span> <span class="v">{{ $debug['message'] }}</span>
<span class="k">Location: </span> <span class="p">{{ $debug['file'] }}</span></pre>
          </details>
        @endif

        <div class="error-actions">
          <a href="{{ route('portal') }}#login" class="btn btn-primary">Back to log in</a>
          <a href="{{ route('register') }}#apply" class="btn btn-ghost">Create an account</a>
        </div>
      </div>

      <div class="error-help">
        <b>Still can't sign in?</b>
        <a href="tel:+2340000000000">+234 000 000 0000</a>
        <a href="mailto:support@gwiss.edu.ng">support@gwiss.edu.ng</a>
      </div>
    </div>

    <p class="error-back"><a href="{{ url('/') }}">Return to the GWISS website</a></p>
  </div>
</div>
@endsection