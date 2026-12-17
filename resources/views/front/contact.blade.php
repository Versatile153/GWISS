@php
    /* ============================================================
       CONTACT PAGE: edit every contact detail in this one block.
       ============================================================ */
    $phoneMain = '+234 803 538 5297';        // shown on the page
    $phoneAlt  = '+234 703 185 8850';        // second line
    $whatsapp  = '2348035385297';            // digits only, with country code, no plus sign
    $emailMain = 'info@godswisdominternationalschools.com';

    $addressLines = [
        'Behind UNIZIK Teaching Hospital Permanent Site',
        'Eziora Enugwu, Ozubulu',
        'Anambra State, Nigeria',
    ];

    // Office hours: weekday (ISO 1 = Monday ... 7 = Sunday) => [opens, closes, note]
    // Times use the 24-hour clock in Lagos time.
    $hours = [
        1 => [8, 16, ''], 2 => [8, 16, ''], 3 => [8, 16, ''], 4 => [8, 16, ''], 5 => [8, 16, ''],
        6 => [9, 13, 'by appointment'],
    ];

    // Departments: key must match the values your controller validates
    $departments = [
        'admissions' => ['label' => 'Admissions',    'email' => 'admissions@gwiss.edu.ng', 'phone' => $phoneMain,
                         'about' => 'Applications, entrance exams, enrolment and school tours.'],
        'fees'       => ['label' => 'Fees and bursary', 'email' => 'bursary@gwiss.edu.ng',  'phone' => $phoneMain,
                         'about' => 'Fee schedules, payment plans, receipts and refunds.'],
        'academics'  => ['label' => 'Academics',     'email' => 'academics@gwiss.edu.ng',  'phone' => $phoneMain,
                         'about' => 'Curriculum, timetables, examinations and report cards.'],
        'boarding'   => ['label' => 'Boarding',      'email' => 'boarding@gwiss.edu.ng',   'phone' => $phoneMain,
                         'about' => 'House parents, dormitory routines and student welfare.'],
        'general'    => ['label' => 'Something else', 'email' => $emailMain,                'phone' => $phoneMain,
                         'about' => 'Anything that does not fit the other topics.'],
    ];

    $digits = fn ($s) => preg_replace('/[^0-9+]/', '', $s);
    $selectedDept = array_key_exists(old('department'), $departments) ? old('department') : 'admissions';

    // Is the office open right now? (Lagos time)
    $now   = now('Africa/Lagos');
    $dow   = $now->dayOfWeekIso;
    $clock = $now->hour + $now->minute / 60;
    $fmt   = fn ($h) => \Carbon\Carbon::createFromTime((int) $h, 0)->format('g:i a');

    $isOpen = false; $statusText = '';
    if (isset($hours[$dow]) && $clock >= $hours[$dow][0] && $clock < $hours[$dow][1]) {
        $isOpen = true;
        $statusText = 'Office open until ' . $fmt($hours[$dow][1]) . ($hours[$dow][2] ? ' (' . $hours[$dow][2] . ')' : '');
    } else {
        // find the next opening day
        $dayNames = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday'];
        $next = null;
        for ($i = 0; $i <= 7 && $next === null; $i++) {
            $d = (($dow - 1 + $i) % 7) + 1;
            if (! isset($hours[$d])) continue;
            if ($i === 0 && $clock >= $hours[$d][0]) continue; // already past today's opening
            $next = [$d, $i];
        }
        if ($next) {
            [$nd, $ni] = $next;
            $when = $ni === 0 ? 'today' : ($ni === 1 ? 'tomorrow' : $dayNames[$nd]);
            $statusText = 'Office closed, opens ' . $when . ' at ' . $fmt($hours[$nd][0]);
        } else {
            $statusText = 'Office closed';
        }
    }

    $mapQuery   = urlencode('UNIZIK Teaching Hospital Permanent Site, Ozubulu, Anambra State, Nigeria');
    $mapEmbed   = 'https://www.google.com/maps?q=' . $mapQuery . '&output=embed';
    $mapLink    = 'https://www.google.com/maps/search/?api=1&query=' . $mapQuery;

    $formAction = \Illuminate\Support\Facades\Route::has('contact.submit') ? route('contact.submit') : url('/contact');
    $applyUrl   = \Illuminate\Support\Facades\Route::has('admissions') ? route('admissions') . '#apply' : url('/#admissions');
    $portalUrl  = \Illuminate\Support\Facades\Route::has('portal') ? route('portal') : url('/#portals');
@endphp

@extends('layouts.app')

@section('title', 'Contact Us | God\'s Wisdom International Secondary School')
@section('meta_description', 'Contact God\'s Wisdom International Secondary School, Ozubulu: choose a topic, reach the right office by phone, email or WhatsApp, and find the campus behind UNIZIK Teaching Hospital.')
@section('og_title', 'Contact GWISS | Reach the right office')
@section('og_description', 'Admissions, fees, academics and boarding: pick a topic, see who answers and write to them directly. Campus behind UNIZIK Teaching Hospital, Ozubulu, Anambra State.')

@push('styles')
<style>
/* ============================================================
   CONTACT PAGE (scoped to .ct)
   ============================================================ */
.ct{
  --navy:#0A1F44; --navy-deep:#061530; --navy-soft:#14305f;
  --gold:#C9A227; --gold-light:#E8C766; --gold-deep:#8B6B12;
  --crimson:#8B1E2D; --go:#3fae88;
  --ink:#0F1B33; --slate:#4B5568; --muted:#6B748A;
  --paper:#FFFFFF; --wash:#F4F6FA; --line:rgba(10,31,68,.12);
  --head:'Cormorant Garamond', Georgia, serif;
  --body:'Inter', system-ui, -apple-system, sans-serif;
  --ease:cubic-bezier(.22,.61,.36,1);
  font-family:var(--body); color:var(--ink); background:var(--paper); line-height:1.65;
}
.ct *,.ct *::before,.ct *::after{ box-sizing:border-box; }
.ct h1,.ct h2,.ct h3,.ct h4{ font-family:var(--head); color:var(--navy); line-height:1.1; font-weight:700; letter-spacing:-.01em; margin:0; overflow-wrap:break-word; }
.ct p,.ct ul,.ct dl,.ct dd,.ct address{ margin:0; padding:0; }
.ct ul{ list-style:none; }
.ct address{ font-style:normal; }
.ct a{ color:inherit; text-decoration:none; overflow-wrap:anywhere; }
.ct :focus-visible{ outline:3px solid var(--gold); outline-offset:3px; border-radius:6px; }
.ct .wrap{ width:min(1200px, 92%); margin-inline:auto; }
.ct .section{ padding:clamp(60px, 8vw, 108px) 0; }
.ct .section.is-wash{ background:var(--wash); }
.ct .ico{ width:1.15em; height:1.15em; stroke:currentColor; fill:none; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; flex:none; }

.ct .head{ display:grid; grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr); gap:clamp(18px,4vw,56px); align-items:end; margin-bottom:clamp(28px,5vw,48px); }
.ct .head h2{ font-size:clamp(1.9rem, 3.8vw, 3rem); max-width:18ch; }
.ct .head p{ color:var(--slate); max-width:52ch; }
@media (max-width:860px){ .ct .head{ grid-template-columns:1fr; align-items:start; } }

.ct .btn{
  display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:48px; padding:12px 26px;
  border-radius:999px; font-weight:700; font-size:.94rem; border:1.5px solid transparent; cursor:pointer; font-family:inherit;
  transition:background .25s var(--ease), color .25s var(--ease), border-color .25s var(--ease), transform .25s var(--ease);
}
.ct .btn:hover{ transform:translateY(-1px); }
.ct .btn.gold{ background:var(--gold); color:var(--navy-deep); }
.ct .btn.gold:hover{ background:var(--gold-light); }
.ct .btn.outline{ border-color:rgba(255,255,255,.5); color:#fff; }
.ct .btn.outline:hover{ background:#fff; color:var(--navy); border-color:#fff; }
.ct .btn.navy{ background:var(--navy); color:#fff; }
.ct .btn.navy:hover{ background:var(--navy-soft); }

/* ---------- HERO ---------- */
.ct .hero{
  color:#fff; padding:clamp(84px,10vw,132px) 0 clamp(56px,7vw,88px);
  background:
    radial-gradient(900px 480px at 90% 0%, rgba(201,162,39,.18), transparent 60%),
    linear-gradient(160deg, var(--navy-deep) 0%, var(--navy) 55%, var(--navy-soft) 100%);
}
.ct .hero-grid{ display:grid; grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr); gap:clamp(32px,5vw,72px); align-items:center; }
@media (max-width:960px){ .ct .hero-grid{ grid-template-columns:1fr; } }
.ct .crumb{ display:flex; gap:10px; font-size:.84rem; color:#b8c4dc; margin-bottom:24px; }
.ct .crumb a{ color:var(--gold-light); }
.ct .crumb a:hover{ color:#fff; }
.ct .hero h1{ color:#fff; font-size:clamp(2.5rem,5.4vw,4.6rem); max-width:14ch; }
.ct .hero .lead{ margin-top:22px; max-width:52ch; font-size:clamp(1.02rem,1.4vw,1.16rem); color:#d6deee; }
.ct .status{ display:inline-flex; align-items:center; gap:10px; margin-top:26px; padding:9px 16px; border-radius:999px; background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.18); font-size:.9rem; color:#e8eefa; }
.ct .status i{ width:10px; height:10px; border-radius:50%; background:var(--gold); flex:none; }
.ct .status.is-open i{ background:var(--go); box-shadow:0 0 0 0 rgba(63,174,136,.6); animation:ctPulse 2.2s infinite; }
@keyframes ctPulse{ 0%{ box-shadow:0 0 0 0 rgba(63,174,136,.55); } 70%{ box-shadow:0 0 0 10px rgba(63,174,136,0); } 100%{ box-shadow:0 0 0 0 rgba(63,174,136,0); } }
.ct .hero .actions{ display:flex; flex-wrap:wrap; gap:14px; margin-top:28px; }

/* Direct lines: the hero's typographic centrepiece */
.ct .lines{ border-top:1px solid rgba(255,255,255,.2); }
.ct .line{
  display:grid; grid-template-columns:44px 1fr; gap:4px 16px; align-items:center;
  padding:22px 4px; border-bottom:1px solid rgba(255,255,255,.2); transition:background .25s var(--ease);
}
.ct .line:hover{ background:rgba(255,255,255,.05); }
.ct .line .ico{ width:26px; height:26px; color:var(--gold-light); grid-row:1 / span 2; justify-self:center; }
.ct .line small{ font-size:.86rem; color:#b8c4dc; }
.ct .line b{ font-family:var(--head); font-size:clamp(1.4rem,2.6vw,1.9rem); color:#fff; font-weight:700; line-height:1.15; }

/* ---------- ROUTING: topic chips + form + live panel (no JavaScript) ---------- */
.ct .rt > input{ position:absolute; opacity:0; pointer-events:none; }
.ct .topics-label{ font-weight:700; color:var(--navy); margin-bottom:12px; }
.ct .topics{ display:flex; flex-wrap:wrap; gap:10px; margin-bottom:30px; }
.ct .topics label{
  padding:11px 22px; border-radius:999px; background:var(--paper); border:1.5px solid var(--line);
  font-weight:600; font-size:.95rem; color:var(--slate); cursor:pointer;
  transition:background .25s var(--ease), color .25s var(--ease), border-color .25s var(--ease);
}
.ct .topics label:hover{ border-color:var(--navy); color:var(--navy); }
@foreach ($departments as $key => $d)
#rt-{{ $key }}:checked ~ .topics label[for="rt-{{ $key }}"]{ background:var(--navy); color:#fff; border-color:var(--navy); }
#rt-{{ $key }}:focus-visible ~ .topics label[for="rt-{{ $key }}"]{ outline:3px solid var(--gold); outline-offset:3px; }
#rt-{{ $key }}:checked ~ .rt-grid .panel-{{ $key }}{ display:block; }
@endforeach

.ct .rt-grid{ display:grid; grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr); gap:clamp(22px,3vw,40px); align-items:start; }
@media (max-width:920px){ .ct .rt-grid{ grid-template-columns:1fr; } }

.ct .form-card{ background:var(--paper); border:1px solid var(--line); border-radius:28px; padding:clamp(22px,3.6vw,44px); }
.ct .form-card h3{ font-size:clamp(1.5rem,2.4vw,2rem); margin-bottom:6px; }
.ct .form-card .sub{ color:var(--slate); font-size:.95rem; margin-bottom:24px; }
.ct .banner{ display:flex; gap:12px; padding:14px 16px; border-radius:14px; margin-bottom:22px; font-size:.92rem; }
.ct .banner.ok{ background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; }
.ct .banner.bad{ background:#fef2f2; border:1px solid #fecaca; color:#991b1b; }
.ct .banner ul{ margin:6px 0 0 18px; list-style:disc; }

.ct .grid{ display:grid; grid-template-columns:1fr; gap:18px; }
@media (min-width:640px){ .ct .grid{ grid-template-columns:1fr 1fr; } .ct .grid .full{ grid-column:1 / -1; } }
.ct .field{ display:flex; flex-direction:column; gap:7px; min-width:0; }
.ct .field label{ font-size:.9rem; font-weight:600; color:var(--navy); }
.ct .field label .opt{ font-weight:400; color:var(--muted); }
.ct .field input,.ct .field textarea{
  width:100%; min-height:48px; padding:12px 14px; border-radius:12px; border:1.5px solid #d9deea; background:#fbfcfe;
  font-family:inherit; font-size:16px; color:var(--ink);
  transition:border-color .2s, box-shadow .2s, background .2s;
}
.ct .field textarea{ min-height:150px; resize:vertical; }
.ct .field input:focus,.ct .field textarea:focus{ outline:none; border-color:var(--gold); background:#fff; box-shadow:0 0 0 4px rgba(201,162,39,.16); }
.ct .field [aria-invalid="true"]{ border-color:var(--crimson); background:#fff7f8; }
.ct .field .err{ font-size:.85rem; color:var(--crimson); }
.ct .field .hint{ font-size:.82rem; color:var(--muted); }
.ct .form-foot{ display:flex; flex-direction:column; gap:14px; margin-top:26px; padding-top:22px; border-top:1px solid var(--line); }
@media (min-width:640px){ .ct .form-foot{ flex-direction:row; align-items:center; justify-content:space-between; } }
.ct .form-foot p{ font-size:.86rem; color:var(--slate); max-width:42ch; }

/* Live panel: shows who answers the chosen topic */
.ct .panel{ display:none; }
.ct .panel-card{
  background:linear-gradient(155deg, var(--navy-deep), var(--navy)); color:#fff; border-radius:28px; padding:clamp(24px,3.4vw,40px);
}
.ct .panel-card h3{ color:#fff; font-size:clamp(1.5rem,2.4vw,2rem); }
.ct .panel-card .about{ margin-top:10px; color:#cfd9ed; font-size:.97rem; }
.ct .panel-card dl{ margin-top:24px; }
.ct .panel-card dl > div{ display:grid; grid-template-columns:90px 1fr; gap:12px; padding:14px 0; border-top:1px solid rgba(255,255,255,.16); }
.ct .panel-card dt{ font-size:.86rem; color:#a9b8d6; }
.ct .panel-card dd{ font-size:1rem; color:#fff; }
.ct .panel-card dd a:hover{ color:var(--gold-light); }
.ct .panel-note{ margin-top:18px; font-size:.88rem; color:#a9b8d6; }
.ct .panel-wa{ margin-top:22px; }

/* ---------- VISIT ---------- */
.ct .visit{ display:grid; grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr); gap:clamp(22px,3vw,40px); align-items:stretch; }
@media (max-width:920px){ .ct .visit{ grid-template-columns:1fr; } }
.ct .map{ border-radius:28px; overflow:hidden; border:1px solid var(--line); min-height:360px; background:var(--wash); }
.ct .map iframe{ display:block; width:100%; height:100%; min-height:360px; border:0; }
.ct .visit-info h3{ font-size:1.6rem; margin-bottom:12px; }
.ct .visit-info address{ color:var(--slate); font-size:1.02rem; }
.ct .hours{ margin-top:26px; border-top:1px solid var(--line); }
.ct .hours div{ display:flex; justify-content:space-between; gap:16px; padding:13px 0; border-bottom:1px solid var(--line); font-size:.96rem; }
.ct .hours dt{ color:var(--navy); font-weight:600; }
.ct .hours dd{ color:var(--slate); text-align:right; }
.ct .hours .today dt,.ct .hours .today dd{ color:var(--gold-deep); font-weight:700; }
.ct .visit-info .btn{ margin-top:26px; }
.ct .visit-note{ margin-top:16px; color:var(--slate); font-size:.92rem; }

/* ---------- FAQ ---------- */
.ct .faq{ max-width:860px; border-top:1px solid var(--line); }
.ct .faq details{ border-bottom:1px solid var(--line); }
.ct .faq summary{
  list-style:none; cursor:pointer; padding:22px 4px; display:flex; justify-content:space-between; align-items:center; gap:20px;
  font-family:var(--head); font-size:1.35rem; font-weight:700; color:var(--navy);
}
.ct .faq summary::-webkit-details-marker{ display:none; }
.ct .faq summary::after{
  content:'+'; flex:none; width:34px; height:34px; border-radius:50%; display:grid; place-items:center;
  border:1.5px solid var(--navy); font-family:var(--body); font-size:1.2rem; line-height:1; color:var(--navy);
  transition:transform .3s var(--ease), background .3s var(--ease), color .3s var(--ease);
}
.ct .faq details[open] summary::after{ transform:rotate(45deg); background:var(--navy); color:#fff; }
.ct .faq details p{ padding:0 4px 24px; max-width:68ch; color:var(--slate); }
.ct .faq details p a{ color:var(--gold-deep); font-weight:700; text-decoration:underline; }

/* ---------- CTA ---------- */
.ct .cta{ background:linear-gradient(150deg, var(--navy-deep), var(--navy)); color:#fff; }
.ct .cta-grid{ display:grid; grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr); gap:clamp(24px,4vw,56px); align-items:center; }
@media (max-width:860px){ .ct .cta-grid{ grid-template-columns:1fr; } }
.ct .cta h2{ color:#fff; font-size:clamp(2rem,4vw,3.1rem); max-width:18ch; }
.ct .cta p{ margin-top:16px; color:#cfd9ed; max-width:52ch; }
.ct .cta .actions{ display:flex; flex-wrap:wrap; gap:14px; }
@media (min-width:861px){ .ct .cta .actions{ justify-content:flex-end; } }

@media (prefers-reduced-motion:reduce){
  .ct *,.ct *::before,.ct *::after{ animation:none !important; transition-duration:.01ms !important; }
}
@media print{
  .ct .hero .actions,.ct .map,.ct .cta,.ct .topics{ display:none !important; }
  .ct .hero,.ct .panel-card{ background:#fff !important; color:#000 !important; }
  .ct .hero h1,.ct .line b,.ct .panel-card h3,.ct .panel-card dd{ color:#000 !important; }
}
</style>
@endpush


@section('content')

{{-- Icon sprite --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="ct-phone" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></symbol>
  <symbol id="ct-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22 6 12 13 2 6"/></symbol>
  <symbol id="ct-chat" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></symbol>
</svg>

<div class="ct" id="contact">

  {{-- ================= HERO ================= --}}
  <header class="hero">
    <div class="wrap hero-grid">
      <div>
        <nav class="crumb" aria-label="Breadcrumb">
          <a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>Contact</span>
        </nav>
        <h1>Talk to the right person at GWISS</h1>
        <p class="lead">Pick the topic, see who answers, and write to them directly. For anything urgent, call or message us on WhatsApp.</p>
        <div class="status {{ $isOpen ? 'is-open' : '' }}" role="status"><i aria-hidden="true"></i><span>{{ $statusText }}</span></div>
        <div class="actions">
          <a href="#write" class="btn gold">Write to us</a>
          <a href="#visit" class="btn outline">Plan a visit</a>
        </div>
      </div>

      <div class="lines">
        <a class="line" href="tel:{{ $digits($phoneMain) }}">
          <svg class="ico"><use href="#ct-phone"/></svg>
          <small>Call the office</small>
          <b>{{ $phoneMain }}</b>
        </a>
        <a class="line" href="tel:{{ $digits($phoneAlt) }}">
          <svg class="ico"><use href="#ct-phone"/></svg>
          <small>Second line</small>
          <b>{{ $phoneAlt }}</b>
        </a>
        <a class="line" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer">
          <svg class="ico"><use href="#ct-chat"/></svg>
          <small>Message on WhatsApp</small>
          <b>{{ $phoneMain }}</b>
        </a>
        <a class="line" href="mailto:{{ $emailMain }}">
          <svg class="ico"><use href="#ct-mail"/></svg>
          <small>Email the school</small>
          <b>{{ $emailMain }}</b>
        </a>
      </div>
    </div>
  </header>

  {{-- ================= WRITE TO US ================= --}}
  <section class="section" id="write">
    <div class="wrap">
      <div class="head">
        <h2>Tell us what it is about</h2>
        <p>Choose a topic and the contact details on the right change to the office that handles it. Your message is marked for that office.</p>
      </div>

      <div class="rt">
        {{-- Topic radios live outside the form but submit with it (form attribute) --}}
        @foreach ($departments as $key => $d)
          <input type="radio" name="department" id="rt-{{ $key }}" value="{{ $key }}" form="contact-form" {{ $selectedDept === $key ? 'checked' : '' }}>
        @endforeach

        <p class="topics-label" id="topics-label">What is your enquiry about?</p>
        <div class="topics" role="presentation" aria-labelledby="topics-label">
          @foreach ($departments as $key => $d)
            <label for="rt-{{ $key }}">{{ $d['label'] }}</label>
          @endforeach
        </div>

        <div class="rt-grid">
          {{-- FORM --}}
          <div class="form-card">
            <h3>Send a message</h3>
            <p class="sub">We reply within 24 working hours. Fields marked as required must be filled in.</p>

            @if (session('contact_success'))
              <div class="banner ok" role="status"><div>{{ session('contact_success') }}</div></div>
            @endif

            @if ($errors->any())
              <div class="banner bad" role="alert">
                <div>
                  <strong>Please fix the following:</strong>
                  <ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                </div>
              </div>
            @endif

            <form id="contact-form" method="POST" action="{{ $formAction }}" novalidate>
              @csrf
              <div class="grid">
                <div class="field">
                  <label for="name">Full name</label>
                  <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name"
                         placeholder="For example, Mrs. Ngozi Okafor" @error('name') aria-invalid="true" aria-describedby="name-err" @enderror>
                  @error('name')<span class="err" id="name-err">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                  <label for="email">Email address</label>
                  <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email"
                         placeholder="you@example.com" @error('email') aria-invalid="true" aria-describedby="email-err" @enderror>
                  @error('email')<span class="err" id="email-err">{{ $message }}</span>@enderror
                </div>

                <div class="field full">
                  <label for="phone">Phone number <span class="opt">(optional)</span></label>
                  <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel"
                         placeholder="+234 800 000 0000" @error('phone') aria-invalid="true" aria-describedby="phone-err" @enderror>
                  @error('phone')<span class="err" id="phone-err">{{ $message }}</span>@enderror
                </div>

                <div class="field full">
                  <label for="subject">Subject</label>
                  <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required autocomplete="off"
                         placeholder="A short summary of your enquiry" @error('subject') aria-invalid="true" aria-describedby="subject-err" @enderror>
                  @error('subject')<span class="err" id="subject-err">{{ $message }}</span>@enderror
                </div>

                <div class="field full">
                  <label for="message">Your message</label>
                  <textarea id="message" name="message" required placeholder="Tell us a bit more"
                            @error('message') aria-invalid="true" aria-describedby="message-err" @enderror>{{ old('message') }}</textarea>
                  @error('message')<span class="err" id="message-err">{{ $message }}</span>@else<span class="hint">Please do not share bank details or other sensitive personal information here.</span>@enderror
                </div>
              </div>

              <div class="form-foot">
                <p>By sending this message you agree to be contacted by GWISS about your enquiry.</p>
                <button type="submit" class="btn gold">Send message</button>
              </div>
            </form>
          </div>

          {{-- LIVE PANEL --}}
          <aside aria-live="polite">
            @foreach ($departments as $key => $d)
              <div class="panel panel-{{ $key }}">
                <div class="panel-card">
                  <h3>{{ $d['label'] }}</h3>
                  <p class="about">{{ $d['about'] }}</p>
                  <dl>
                    <div><dt>Email</dt><dd><a href="mailto:{{ $d['email'] }}">{{ $d['email'] }}</a></dd></div>
                    <div><dt>Phone</dt><dd><a href="tel:{{ $digits($d['phone']) }}">{{ $d['phone'] }}</a><br><a href="tel:{{ $digits($phoneAlt) }}">{{ $phoneAlt }}</a></dd></div>
                    <div><dt>Replies</dt><dd>Within 24 working hours</dd></div>
                  </dl>
                  <p class="panel-note">Prefer a quicker answer? WhatsApp is usually fastest during office hours.</p>
                  <a class="btn gold panel-wa" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer">Open WhatsApp</a>
                </div>
              </div>
            @endforeach
          </aside>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= VISIT ================= --}}
  <section class="section is-wash" id="visit">
    <div class="wrap">
      <div class="head">
        <h2>Visit the campus</h2>
        <p>Drop in during office hours for a tour. Call ahead or email admissions so we can schedule your visit.</p>
      </div>

      <div class="visit">
        <div class="map">
          <iframe src="{{ $mapEmbed }}" title="GWISS campus location" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>

        <div class="visit-info">
          <h3>Find us</h3>
          <address>
            @foreach ($addressLines as $l){{ $l }}@if (! $loop->last)<br>@endif @endforeach
          </address>

          <dl class="hours">
            <div class="{{ $dow >= 1 && $dow <= 5 ? 'today' : '' }}"><dt>Monday to Friday</dt><dd>{{ $fmt($hours[1][0]) }} to {{ $fmt($hours[1][1]) }}</dd></div>
            <div class="{{ $dow === 6 ? 'today' : '' }}"><dt>Saturday</dt><dd>{{ $fmt($hours[6][0]) }} to {{ $fmt($hours[6][1]) }}, {{ $hours[6][2] }}</dd></div>
            <div class="{{ $dow === 7 ? 'today' : '' }}"><dt>Sunday</dt><dd>Closed</dd></div>
          </dl>

          <a class="btn navy" href="{{ $mapLink }}" target="_blank" rel="noopener noreferrer">Get directions</a>
          <p class="visit-note">All times are Nigerian time (WAT).</p>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= FAQ ================= --}}
  <section class="section" id="faq">
    <div class="wrap">
      <div class="head">
        <h2>Questions we hear often</h2>
        <p>If yours is not here, send us a message and we will help.</p>
      </div>

      <div class="faq">
        <details>
          <summary>How quickly do you respond to enquiries?</summary>
          <p>Most emails receive a reply within 24 working hours. WhatsApp messages usually get a faster response during office hours.</p>
        </details>
        <details>
          <summary>Can I visit the campus before applying?</summary>
          <p>Yes, we encourage it. Campus tours run Monday to Friday between 9:00 am and 3:00 pm. Please call ahead or email the admissions office so we can schedule your visit.</p>
        </details>
        <details>
          <summary>Where exactly is the school located?</summary>
          <p>GWISS is behind the UNIZIK Teaching Hospital Permanent Site, Eziora Enugwu, Ozubulu, Anambra State. Use the map above for directions, or contact us for step-by-step guidance.</p>
        </details>
        <details>
          <summary>How do I apply for admission?</summary>
          <p>Applications are submitted online through our <a href="{{ $applyUrl }}">admissions page</a>. You can also email the admissions office for a PDF form. Once you submit, our team will contact you within 48 hours with next steps.</p>
        </details>
        <details>
          <summary>Who do I contact about school fees?</summary>
          <p>The bursary office handles all fee enquiries. Choose "Fees and bursary" in the form above, or email <a href="mailto:{{ $departments['fees']['email'] }}">{{ $departments['fees']['email'] }}</a>.</p>
        </details>
      </div>
    </div>
  </section>

  {{-- ================= CTA ================= --}}
  <section class="section cta">
    <div class="wrap cta-grid">
      <div>
        <h2>Ready to take the next step?</h2>
        <p>Apply online, or visit the campus for a personal tour.</p>
      </div>
      <div class="actions">
        <a href="{{ $applyUrl }}" class="btn gold">Apply now</a>
        <a href="{{ $portalUrl }}" class="btn outline">Sign in to the portal</a>
      </div>
    </div>
  </section>

</div>
@endsection


@push('scripts')
{{-- SweetAlert2 for flash popups. Remove this line if layouts/app.blade.php already loads it. --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script>
(function () {
  if (typeof Swal === 'undefined') return;

  var base = { confirmButtonColor: '#0A1F44', iconColor: '#C9A227', customClass: { popup: 'gwiss-swal' } };

  @if (session('success'))
    Swal.fire(Object.assign({}, base, { icon: 'success', title: 'Message sent', text: @json(session('success')), confirmButtonText: 'Great' }));
  @endif

  @if (session('error'))
    Swal.fire(Object.assign({}, base, { icon: 'error', title: 'Something went wrong', text: @json(session('error')) }));
  @endif
})();
</script>
@endpush