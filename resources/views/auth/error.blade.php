@extends('layouts.app')

@section('title', $title . ' — God\'s Wisdom International Secondary School')
@section('meta_description', 'There was a problem signing in to the GWISS portal.')

@push('styles')
<style>
/* ============================================================
   AUTH ERROR PAGE — GWISS
   ============================================================ */
.error-page{
  --navy:#0A1F44; --navy-deep:#061530; --navy-soft:#102a5c;
  --gold:#C9A227; --gold-light:#E8C766; --gold-deep:#8B6B12;
  --crimson:#8B1E2D;
  --ivory:#FBF8F1; --parchment:#F3ECDD; --charcoal:#1C1C1E; --slate:#4A5568;
  --line: rgba(10,31,68,.08);
  --font-head:'Cormorant Garamond', Georgia, serif;
  --font-body:'Inter', system-ui, -apple-system, sans-serif;
  --shadow-sm: 0 2px 8px -2px rgba(10,31,68,.08);
  --shadow-xl: 0 40px 80px -30px rgba(10,31,68,.45);
  --grad-gold: linear-gradient(135deg, #E8C766 0%, #C9A227 100%);
  --ease: cubic-bezier(.22,.61,.36,1);
  position:relative; min-height: 80vh; display:flex; align-items:center; justify-content:center;
  padding: clamp(56px, 10vw, 120px) 0;
  background:
    linear-gradient(115deg, rgba(6,21,48,.95) 0%, rgba(10,31,68,.86) 55%, rgba(10,31,68,.70) 100%),
    radial-gradient(circle at 82% 18%, rgba(201,162,39,.28), transparent 55%),
    url('https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
  font-family: var(--font-body); line-height:1.7; color:var(--charcoal);
  overflow:hidden; isolation:isolate;
}
.error-page::before{
  content:''; position:absolute; inset:0; pointer-events:none; z-index:0;
  background-image: radial-gradient(rgba(201,162,39,.14) 1px, transparent 1px);
  background-size: 40px 40px; opacity:.6;
}
.error-page .wm-word{
  position:absolute; top:-2%; right:-3%; z-index:0; pointer-events:none; user-select:none;
  font-family:var(--font-head); font-weight:800; line-height:.85; white-space:nowrap;
  font-size: clamp(5rem, 20vw, 18rem); color:#fff; opacity:.06;
}
.error-page .container{ width:min(560px, 92%); margin-inline:auto; position:relative; z-index:2; }

/* Card */
.error-card{
  background:#fff; border-radius: 24px; overflow:hidden;
  border:1px solid var(--line); box-shadow: var(--shadow-xl);
  text-align:center;
  animation: errRise .7s var(--ease) both;
}
@keyframes errRise{ from{ opacity:0; transform: translateY(24px);} to{ opacity:1; transform:none; } }
.error-card::before{
  content:''; display:block; height:5px; background: var(--grad-gold);
}
.error-card .body{ padding: clamp(28px, 5vw, 48px) clamp(20px, 4vw, 44px) clamp(24px, 4vw, 36px); }

.error-badge{
  display:inline-flex; align-items:center; gap:10px; padding:7px 14px; border-radius:999px;
  background: rgba(139,30,45,.08); border:1px solid rgba(139,30,45,.25);
  color: var(--crimson); font-size:.7rem; font-weight:800; letter-spacing:.16em; text-transform:uppercase;
  margin-bottom:20px;
}
.error-badge .dot{
  width:8px; height:8px; border-radius:50%; background: var(--crimson);
  box-shadow:0 0 0 4px rgba(139,30,45,.2);
}

.error-icon{
  width:76px; height:76px; margin:0 auto 18px; border-radius:22px;
  display:grid; place-items:center; font-size:2rem;
  background:
    radial-gradient(circle at 30% 30%, rgba(201,162,39,.2), transparent 60%),
    linear-gradient(135deg, var(--navy) 0%, var(--navy-soft) 100%);
  color: var(--gold-light);
  box-shadow: 0 14px 30px -14px rgba(10,31,68,.5);
}

.error-card h1{
  font-family: var(--font-head); color: var(--navy);
  font-size: clamp(1.7rem, 4vw, 2.4rem); line-height:1.15; font-weight:700; letter-spacing:-.015em;
  margin: 0 0 12px; overflow-wrap:break-word;
}
.error-card h1 .accent{ color: var(--gold); font-style: italic; }
.error-card .message{
  color: var(--slate); font-size: clamp(.92rem, 1.4vw, 1.02rem);
  margin: 0 auto 26px; max-width: 44ch; overflow-wrap:break-word;
}

/* Technical detail disclosure */
.error-debug{
  text-align:left;
  margin: 0 0 24px;
  border: 1px solid rgba(139,30,45,.22);
  background: rgba(139,30,45,.04);
  border-radius: 14px;
  overflow: hidden;
}
.error-debug > summary{
  cursor: pointer;
  list-style: none;
  padding: 12px 16px;
  font-size: .78rem;
  font-weight: 800;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: var(--crimson);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}
.error-debug > summary::-webkit-details-marker{ display:none; }
.error-debug > summary::after{
  content: '+'; font-size: 1.1rem; line-height: 1; font-weight: 700;
}
.error-debug[open] > summary::after{ content: '−'; }
.error-debug > summary:hover{ background: rgba(139,30,45,.06); }
.error-debug pre{
  margin: 0;
  padding: 14px 16px 18px;
  background: var(--navy-deep);
  color: var(--gold-light);
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: .74rem;
  line-height: 1.55;
  white-space: pre-wrap;
  word-break: break-word;
  overflow: auto;
  max-height: 260px;
}
.error-debug pre .k{ color:#9ecbff; font-weight:700; }
.error-debug pre .v{ color:#fff; }
.error-debug pre .p{ color:#8fd694; }

.error-actions{ display:flex; flex-direction:column; gap:12px; }
@media (min-width: 520px){ .error-actions{ flex-direction:row; } .error-actions .btn{ flex:1 1 0; } }
.error-page .btn{
  display:inline-flex; align-items:center; justify-content:center; gap:10px;
  padding:14px 22px; border-radius:999px; font-weight:700; font-size:.92rem; min-height:48px;
  text-decoration:none; white-space:nowrap;
  transition: transform .35s var(--ease), box-shadow .35s var(--ease), background .35s var(--ease), color .35s var(--ease);
}
.error-page .btn-gold{ background: var(--grad-gold); color: var(--navy); box-shadow: 0 12px 32px -12px rgba(201,162,39,.55); }
.error-page .btn-gold:hover{ transform:translateY(-2px); box-shadow: 0 18px 40px -12px rgba(201,162,39,.8); }
.error-page .btn-outline{ background:transparent; color: var(--navy); border:1.5px solid var(--navy); }
.error-page .btn-outline:hover{ background: var(--navy); color:#fff; transform:translateY(-2px); }
.error-page .btn:focus-visible{ outline:3px solid rgba(201,162,39,.5); outline-offset:3px; }

/* Help strip */
.error-help{
  background: var(--parchment); border-top:1px solid var(--line);
  padding: 18px clamp(20px, 4vw, 44px);
  font-size:.84rem; color: var(--slate);
}
.error-help b{
  display:block; font-family: var(--font-head); color: var(--navy);
  font-size:1rem; margin-bottom:4px;
}
.error-help a{ color: var(--gold-deep); font-weight:700; text-decoration:none; }
.error-help a:hover{ color: var(--navy); }
.error-help .sep{ opacity:.4; margin: 0 6px; }

.error-back{
  text-align:center; margin-top:20px; font-size:.84rem;
}
.error-back a{ color: var(--gold-light); text-decoration:none; font-weight:600; }
.error-back a:hover{ color:#fff; }

@media (prefers-reduced-motion: reduce){
  .error-card{ animation:none; }
  .error-page .btn{ transition:none; }
}
</style>
@endpush

@section('content')
<div class="error-page">
  <span class="wm-word" aria-hidden="true">GWISS</span>

  <div class="container">
    <div class="error-card" role="alert" aria-live="assertive">
      <div class="body">
        <div class="error-badge"><span class="dot"></span> Portal Notice</div>
        <div class="error-icon" aria-hidden="true">🔐</div>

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
          <a href="{{ route('portal') }}#login" class="btn btn-gold">Log In Again →</a>
          <a href="{{ route('register') }}#apply" class="btn btn-outline">Create an Account</a>
        </div>
      </div>

      <div class="error-help">
        <b>Still stuck?</b>
        <a href="tel:+2340000000000">+234 000 000 0000</a>
        <span class="sep">|</span>
        <a href="mailto:support@gwiss.edu.ng">support@gwiss.edu.ng</a>
      </div>
    </div>

    <p class="error-back"><a href="{{ url('/') }}">← Back to the GWISS website</a></p>
  </div>
</div>
@endsection