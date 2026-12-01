@extends('layouts.app')

@section('title', 'Application Received — God\'s Wisdom International Secondary School')
@section('meta_description', 'Your application to GWISS has been received. Save your reference number to track progress.')
@section('robots', 'noindex,nofollow')

@push('styles')
<style>
/* ============================================================
   APPLICATION SUCCESS PAGE — "The Seal"
   ============================================================ */
.success-page{
  --navy:#0A1F44; --navy-deep:#061530; --navy-soft:#102a5c;
  --gold:#C9A227; --gold-light:#E8C766; --gold-deep:#8B6B12;
  --crimson:#8B1E2D; --emerald:#1F5F4A;
  --ivory:#FBF8F1; --paper:#FDFBF6; --parchment:#F3ECDD;
  --charcoal:#1C1C1E; --slate:#4A5568;
  --line: rgba(10,31,68,.09);
  --line-strong: rgba(10,31,68,.16);
  --line-gold: rgba(201,162,39,.32);

  --font-head:'Cormorant Garamond', Georgia, serif;
  --font-body:'Inter', system-ui, -apple-system, sans-serif;
  --font-mono:'JetBrains Mono', ui-monospace, monospace;
  --font-script:'Great Vibes', cursive;

  --shadow-sm: 0 2px 8px -2px rgba(10,31,68,.08);
  --shadow-md: 0 12px 32px -12px rgba(10,31,68,.18);
  --shadow-lg: 0 24px 60px -20px rgba(10,31,68,.30);
  --shadow-xl: 0 40px 80px -30px rgba(10,31,68,.45);
  --grad-gold: linear-gradient(135deg, #E8C766 0%, #C9A227 100%);
  --ease: cubic-bezier(.22,.61,.36,1);
  --ease-expo: cubic-bezier(.16,1,.3,1);

  background:
    radial-gradient(ellipse at 20% 10%, rgba(201,162,39,.06), transparent 55%),
    radial-gradient(ellipse at 80% 90%, rgba(31,95,74,.05), transparent 55%),
    var(--paper);
  color: var(--charcoal);
  font-family: var(--font-body); line-height: 1.7;
  -webkit-font-smoothing: antialiased;
  position: relative;
  overflow-x: hidden;
  min-height: 100vh;
}
.success-page::before{
  content: ''; position: fixed; inset: 0; pointer-events: none; z-index: 0;
  background-image:
    radial-gradient(rgba(10,31,68,.014) 1px, transparent 1px),
    radial-gradient(rgba(201,162,39,.018) 1px, transparent 1px);
  background-size: 32px 32px, 32px 32px;
  background-position: 0 0, 16px 16px;
  opacity: .85;
}
.success-page h1,.success-page h2,.success-page h3,.success-page h4{
  font-family: var(--font-head); color: var(--navy);
  line-height: 1.1; font-weight: 700; letter-spacing: -.015em;
  text-wrap: balance;
}
.success-page .container{
  width: min(1080px, 92%); margin-inline: auto;
  position: relative; z-index: 2;
}

/* ---------- TOP BAR ---------- */
.succ-topbar{
  padding: 20px 0;
  border-bottom: 1px solid var(--line);
  display: flex; justify-content: space-between; align-items: center;
  gap: 16px; flex-wrap: wrap;
}
.succ-topbar .crumb{
  font-family: var(--font-mono); font-size: .7rem;
  letter-spacing: .12em; text-transform: uppercase;
  color: var(--slate);
  display: flex; gap: 8px; align-items: center; flex-wrap: wrap;
}
.succ-topbar .crumb a{ color: var(--gold-deep); text-decoration: none; font-weight: 600; }
.succ-topbar .crumb a:hover{ color: var(--navy); }
.succ-topbar .crumb .sep{ opacity: .4; }
.succ-topbar .status-pill{
  display: inline-flex; align-items: center; gap: 8px;
  padding: 6px 14px; border-radius: 999px;
  background: rgba(31,95,74,.1);
  border: 1px solid rgba(31,95,74,.28);
  color: var(--emerald);
  font-family: var(--font-mono); font-size: .62rem;
  letter-spacing: .16em; text-transform: uppercase;
  font-weight: 700;
}
.succ-topbar .status-pill .dot{
  width: 6px; height: 6px; border-radius: 50%;
  background: var(--emerald);
  box-shadow: 0 0 0 3px rgba(31,95,74,.2);
  animation: succPulse 2s ease-in-out infinite;
}
@keyframes succPulse{
  0%,100%{ box-shadow: 0 0 0 3px rgba(31,95,74,.2); }
  50%{ box-shadow: 0 0 0 7px rgba(31,95,74,.03); }
}

/* ---------- HERO ---------- */
.succ-hero{
  padding: clamp(48px, 8vw, 96px) 0 clamp(32px, 5vw, 56px);
  text-align: center;
  position: relative;
}

/* The seal */
.succ-seal-wrap{
  position: relative;
  display: inline-block;
  margin-bottom: 32px;
}
.succ-seal{
  width: 120px; height: 120px;
  border-radius: 50%;
  background: var(--grad-gold);
  display: grid; place-items: center;
  font-size: 3rem; font-weight: 800; color: var(--navy);
  position: relative;
  box-shadow:
    0 0 0 10px rgba(201,162,39,.15),
    0 0 0 20px rgba(201,162,39,.06),
    0 24px 48px -16px rgba(201,162,39,.55);
  animation: sealPop .9s var(--ease-expo);
  z-index: 2;
}
@keyframes sealPop{
  0%{ transform: scale(.3) rotate(-20deg); opacity: 0; }
  60%{ transform: scale(1.12) rotate(4deg); }
  100%{ transform: scale(1) rotate(0); opacity: 1; }
}
/* Orbiting ring */
.succ-seal-wrap::before{
  content: ''; position: absolute;
  top: 50%; left: 50%;
  width: 160px; height: 160px;
  transform: translate(-50%, -50%);
  border: 1.5px dashed rgba(201,162,39,.4);
  border-radius: 50%;
  animation: orbitSpin 30s linear infinite;
  z-index: 1;
}
.succ-seal-wrap::after{
  content: ''; position: absolute;
  top: 50%; left: 50%;
  width: 200px; height: 200px;
  transform: translate(-50%, -50%);
  border: 1px solid rgba(201,162,39,.16);
  border-radius: 50%;
  z-index: 0;
}
@keyframes orbitSpin{
  to{ transform: translate(-50%, -50%) rotate(360deg); }
}

.succ-kicker{
  font-family: var(--font-mono); font-size: .68rem;
  letter-spacing: .26em; text-transform: uppercase;
  color: var(--emerald);
  display: inline-flex; align-items: center; gap: 10px;
  margin-bottom: 18px;
  font-weight: 700;
}
.succ-kicker::before, .succ-kicker::after{
  content: ''; width: 24px; height: 1px; background: var(--emerald);
}
.succ-hero h1{
  font-size: clamp(2rem, 5vw, 3.6rem);
  line-height: 1.02; letter-spacing: -.03em;
  margin: 0 0 18px;
  max-width: 20ch; margin-inline: auto;
}
.succ-hero h1 .accent{
  font-family: var(--font-script); font-style: italic;
  font-weight: 400;
  background: var(--grad-gold);
  -webkit-background-clip: text; background-clip: text;
  -webkit-text-fill-color: transparent;
}
.succ-hero .succ-lead{
  max-width: 56ch; margin: 0 auto;
  color: var(--slate); font-size: clamp(.96rem, 1.3vw, 1.06rem);
  line-height: 1.7;
}
.succ-hero .succ-lead b{ color: var(--navy); font-weight: 700; }

/* ---------- REFERENCE CARD ---------- */
.succ-ref-card{
  max-width: 560px; margin: 0 auto 48px;
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 16px;
  padding: 28px 32px;
  box-shadow: var(--shadow-lg);
  position: relative;
  overflow: hidden;
  text-align: center;
}
.succ-ref-card::before{
  content: ''; position: absolute;
  top: 0; left: 0; right: 0; height: 4px;
  background: var(--grad-gold);
}
.succ-ref-label{
  font-family: var(--font-mono); font-size: .64rem;
  letter-spacing: .22em; text-transform: uppercase;
  color: var(--slate); font-weight: 700;
  margin-bottom: 10px;
}
.succ-ref-value{
  font-family: var(--font-mono); font-size: clamp(1.4rem, 3vw, 1.9rem);
  font-weight: 800; color: var(--navy);
  letter-spacing: .04em;
  padding: 12px 0;
  margin-bottom: 12px;
  border-top: 1px dashed var(--line);
  border-bottom: 1px dashed var(--line);
  word-break: break-all;
}
.succ-ref-copy{
  display: inline-flex; align-items: center; gap: 8px;
  padding: 10px 22px;
  background: var(--parchment);
  border: 1.5px solid var(--line-strong);
  border-radius: 999px;
  font-family: var(--font-mono); font-size: .72rem;
  letter-spacing: .1em; text-transform: uppercase;
  color: var(--navy); font-weight: 700;
  cursor: pointer;
  transition: all .25s var(--ease);
}
.succ-ref-copy:hover{
  background: var(--gold);
  border-color: var(--gold);
  transform: translateY(-1px);
  box-shadow: 0 6px 16px -6px rgba(201,162,39,.5);
}
.succ-ref-copy.copied{
  background: var(--emerald);
  border-color: var(--emerald);
  color: #fff;
}

/* ---------- NEXT STEPS ---------- */
.succ-steps{
  max-width: 760px; margin: 0 auto 48px;
  text-align: left;
}
.succ-steps h2{
  font-size: clamp(1.4rem, 3vw, 2rem);
  text-align: center; margin-bottom: 28px;
}
.succ-steps-grid{
  display: grid; grid-template-columns: 1fr; gap: 14px;
}
@media (min-width: 640px){
  .succ-steps-grid{ grid-template-columns: 1fr 1fr; }
}
.succ-step{
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 14px;
  padding: 20px 22px;
  display: flex; gap: 16px;
  align-items: flex-start;
  position: relative;
  transition: transform .25s var(--ease), box-shadow .25s var(--ease);
}
.succ-step:hover{
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
}
.succ-step .ss-num{
  width: 32px; height: 32px; border-radius: 50%;
  background: var(--navy); color: var(--gold-light);
  display: grid; place-items: center;
  font-family: var(--font-mono); font-size: .78rem;
  font-weight: 700;
  flex-shrink: 0;
}
.succ-step .ss-body{
  flex: 1; min-width: 0;
}
.succ-step .ss-body b{
  display: block; font-family: var(--font-head);
  font-size: 1rem; color: var(--navy);
  margin-bottom: 4px;
}
.succ-step .ss-body p{
  font-size: .86rem; color: var(--slate);
  line-height: 1.55; margin: 0;
}
.succ-step .ss-body p b{
  display: inline; color: var(--navy);
  font-family: var(--font-body);
  font-size: inherit;
}

/* ---------- ALERT NOTE ---------- */
.succ-note{
  max-width: 640px; margin: 0 auto 40px;
  padding: 16px 20px;
  background: rgba(201,162,39,.06);
  border-left: 3px solid var(--gold);
  border-radius: 10px;
  font-size: .88rem; color: var(--slate);
  line-height: 1.65;
  display: flex; gap: 12px; align-items: flex-start;
}
.succ-note .sn-icon{
  flex-shrink: 0; font-size: 1.1rem;
  margin-top: 1px;
}
.succ-note b{ color: var(--navy); }
.succ-note a{ color: var(--gold-deep); font-weight: 700; }

/* ---------- ACTIONS ---------- */
.succ-actions{
  display: flex; gap: 12px; justify-content: center;
  flex-wrap: wrap; margin-bottom: 56px;
}
.succ-btn{
  display: inline-flex; align-items: center; justify-content: center;
  gap: 10px; padding: 15px 30px;
  border-radius: 999px;
  font-family: var(--font-body); font-weight: 700;
  font-size: .94rem; letter-spacing: .02em;
  text-decoration: none; min-height: 50px;
  border: none; cursor: pointer;
  transition: all .3s var(--ease);
  white-space: nowrap;
}
.succ-btn-primary{
  background: var(--grad-gold); color: var(--navy);
  box-shadow: 0 12px 32px -12px rgba(201,162,39,.55);
}
.succ-btn-primary:hover{
  transform: translateY(-2px);
  box-shadow: 0 18px 40px -14px rgba(201,162,39,.7);
}
.succ-btn-secondary{
  background: transparent; color: var(--navy);
  border: 1.5px solid var(--line-strong);
}
.succ-btn-secondary:hover{
  border-color: var(--navy);
  background: rgba(10,31,68,.04);
}
.succ-btn svg{ transition: transform .3s; }
.succ-btn-primary:hover svg{ transform: translateX(3px); }

/* ---------- TIMELINE STRIP ---------- */
.succ-timeline{
  max-width: 760px; margin: 0 auto;
  padding: 28px 32px;
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 16px;
  position: relative;
  overflow: hidden;
}
.succ-timeline::before{
  content: ''; position: absolute;
  left: 40px; right: 40px; top: 74px;
  height: 2px;
  background: linear-gradient(90deg, var(--emerald), var(--gold), var(--line-strong));
  opacity: .35;
}
.succ-timeline h3{
  font-size: .82rem; font-family: var(--font-mono);
  letter-spacing: .2em; text-transform: uppercase;
  color: var(--gold-deep); font-weight: 700;
  margin: 0 0 22px;
  text-align: center;
}
.succ-timeline-track{
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
  position: relative;
  text-align: center;
}
@media (max-width: 640px){
  .succ-timeline-track{
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
  }
  .succ-timeline::before{ display: none; }
}
.st-tl-item{
  position: relative;
  z-index: 1;
}
.st-tl-item .tl-dot{
  width: 32px; height: 32px;
  border-radius: 50%;
  margin: 0 auto 10px;
  background: #fff;
  border: 2px solid var(--line-strong);
  display: grid; place-items: center;
  font-family: var(--font-mono); font-size: .68rem;
  color: var(--slate); font-weight: 700;
  position: relative;
}
.st-tl-item.done .tl-dot{
  background: var(--emerald); border-color: var(--emerald); color: #fff;
}
.st-tl-item.done .tl-dot::before{
  content: '✓'; font-size: .9rem;
}
.st-tl-item.done .tl-dot span{ display: none; }
.st-tl-item.active .tl-dot{
  background: var(--grad-gold); border-color: var(--gold);
  color: var(--navy);
  box-shadow: 0 0 0 5px rgba(201,162,39,.16);
}
.st-tl-item .tl-label{
  font-size: .72rem;
  color: var(--slate);
  font-weight: 600;
  line-height: 1.35;
}
.st-tl-item.done .tl-label,
.st-tl-item.active .tl-label{ color: var(--navy); }

/* ---------- FOOTER ---------- */
.succ-footer{
  border-top: 1px solid var(--line);
  padding: 24px 0;
  text-align: center;
  font-family: var(--font-mono); font-size: .68rem;
  letter-spacing: .12em; text-transform: uppercase;
  color: var(--slate);
}
.succ-footer .script{
  font-family: var(--font-script);
  font-size: 1.1rem; letter-spacing: 0;
  text-transform: none; color: var(--gold-deep);
  display: block; margin-bottom: 6px;
}

/* ---------- REVEAL ---------- */
.succ-reveal{
  opacity: 0; transform: translateY(20px);
  animation: succFadeUp .9s var(--ease-expo) forwards;
}
@keyframes succFadeUp{
  to{ opacity: 1; transform: none; }
}
.succ-reveal.d1{ animation-delay: .1s; }
.succ-reveal.d2{ animation-delay: .25s; }
.succ-reveal.d3{ animation-delay: .4s; }
.succ-reveal.d4{ animation-delay: .55s; }
.succ-reveal.d5{ animation-delay: .7s; }

/* ---------- REDUCED MOTION ---------- */
@media (prefers-reduced-motion: reduce){
  .success-page *, .success-page *::before, .success-page *::after{
    animation-duration: .01ms !important;
    transition-duration: .01ms !important;
  }
  .succ-reveal{ opacity: 1; transform: none; }
}

/* ---------- PRINT ---------- */
@media print{
  .succ-topbar, .succ-actions, .succ-footer,
  .succ-seal-wrap::before, .succ-seal-wrap::after{ display: none !important; }
  .success-page{ background: #fff; }
  .succ-ref-card, .succ-step, .succ-timeline{ box-shadow: none !important; border: 1px solid #ddd !important; }
}
</style>
@endpush

@section('content')
<div class="success-page">
  <div class="container">

    {{-- TOP BAR --}}
    <div class="succ-topbar">
      <nav class="crumb" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a>
        <span class="sep">/</span>
        <a href="{{ route('admissions') }}">Admissions</a>
        <span class="sep">/</span>
        <span>Application Received</span>
      </nav>
      <div class="status-pill">
        <span class="dot" aria-hidden="true"></span>
        Submitted successfully
      </div>
    </div>

    {{-- HERO --}}
    <section class="succ-hero">
      <div class="succ-seal-wrap">
        <div class="succ-seal" aria-hidden="true">✓</div>
      </div>
      <div class="succ-kicker succ-reveal">Application · Received</div>
      <h1 class="succ-reveal d1">
        Thank you, <span class="accent">{{ $application->parent_first_name }}.</span>
      </h1>
      <p class="succ-lead succ-reveal d2">
        Your application on behalf of <b>{{ $application->student_full_name }}</b> has been received and recorded. Our admissions team will be in touch within 48 hours.
      </p>
    </section>

    {{-- REFERENCE CARD --}}
    <div class="succ-ref-card succ-reveal d2">
      <div class="succ-ref-label">Your Reference Number</div>
      <div class="succ-ref-value" id="referenceValue">{{ $application->reference }}</div>
      <button type="button"
              class="succ-ref-copy"
              data-copy="{{ $application->reference }}"
              aria-label="Copy reference number">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
          <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
        </svg>
        <span data-copy-label>Copy Reference</span>
      </button>
    </div>

    {{-- NEXT STEPS --}}
    <section class="succ-steps succ-reveal d3">
      <h2>What happens next?</h2>
      <div class="succ-steps-grid">

        <div class="succ-step">
          <div class="ss-num">1</div>
          <div class="ss-body">
            <b>Check your inbox</b>
            <p>We've sent a confirmation email to <b>{{ $application->parent_email }}</b>. If you don't see it within 5 minutes, check your spam folder.</p>
          </div>
        </div>

        <div class="succ-step">
          <div class="ss-num">2</div>
          <div class="ss-body">
            <b>Wait for our call</b>
            <p>Within 48 hours, an admissions officer will contact you on <b>{{ $application->parent_phone }}</b> to confirm details.</p>
          </div>
        </div>

        <div class="succ-step">
          <div class="ss-num">3</div>
          <div class="ss-body">
            <b>Entrance exam</b>
            <p>We'll schedule your child's exam within 5 working days. The exam is held at our ICT Centre on scheduled Saturdays.</p>
          </div>
        </div>

        <div class="succ-step">
          <div class="ss-num">4</div>
          <div class="ss-body">
            <b>Decision &amp; offer</b>
            <p>Results are sent within 5 working days of the exam. Successful candidates receive a formal offer of admission by email.</p>
          </div>
        </div>

      </div>
    </section>

    {{-- TIMELINE STRIP --}}
    <section class="succ-timeline succ-reveal d4">
      <h3>Your Application Journey</h3>
      <div class="succ-timeline-track">
        <div class="st-tl-item done">
          <div class="tl-dot"><span>1</span></div>
          <div class="tl-label">Application<br>Submitted</div>
        </div>
        <div class="st-tl-item active">
          <div class="tl-dot"><span>2</span></div>
          <div class="tl-label">Under<br>Review</div>
        </div>
        <div class="st-tl-item">
          <div class="tl-dot"><span>3</span></div>
          <div class="tl-label">Entrance<br>Exam</div>
        </div>
        <div class="st-tl-item">
          <div class="tl-dot"><span>4</span></div>
          <div class="tl-label">Decision<br>&amp; Enrolment</div>
        </div>
      </div>
    </section>

    {{-- NOTE --}}
    <div class="succ-note succ-reveal d4">
      <span class="sn-icon" aria-hidden="true">💡</span>
      <div>
        <b>Save your reference number</b> — {{ $application->reference }}. You'll need it to check your application status, to pay the ₦5,000 application fee, and for all correspondence with the school. <a href="mailto:{{ config('mail.from.address', 'info@gwiss.edu.ng') }}?subject=Application%20Enquiry%20-%20{{ $application->reference }}">Email us</a> if you have any questions.
      </div>
    </div>

    {{-- ACTIONS --}}
    <div class="succ-actions succ-reveal d5">
      <a href="{{ url('/') }}" class="succ-btn succ-btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M3 12L12 3l9 9"/>
          <path d="M5 10v10h14V10"/>
        </svg>
        Back to Home
      </a>
      <a href="{{ route('contact') }}" class="succ-btn succ-btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        Contact Admissions
      </a>
      <button type="button" class="succ-btn succ-btn-secondary" onclick="window.print()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M6 9V2h12v7"/>
          <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
          <rect x="6" y="14" width="12" height="8"/>
        </svg>
        Print Receipt
      </button>
    </div>

    {{-- FOOTER --}}
    <footer class="succ-footer">
      <span class="script">In God We Trust</span>
      God's Wisdom International Secondary School · Ozubulu, Anambra State
    </footer>

  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  'use strict';

  /* Copy-to-clipboard for the reference number */
  document.querySelectorAll('[data-copy]').forEach(btn => {
    btn.addEventListener('click', () => {
      const text = btn.getAttribute('data-copy');
      const labelEl = btn.querySelector('[data-copy-label]');
      const originalText = labelEl ? labelEl.textContent : '';

      const onSuccess = () => {
        btn.classList.add('copied');
        if (labelEl) labelEl.textContent = 'Copied ✓';
        setTimeout(() => {
          btn.classList.remove('copied');
          if (labelEl) labelEl.textContent = originalText;
        }, 2000);
      };

      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(onSuccess).catch(fallback);
      } else {
        fallback();
      }

      function fallback(){
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); onSuccess(); }
        catch(e){ /* ignore */ }
        document.body.removeChild(ta);
      }
    });
  });
})();
</script>
@endpush