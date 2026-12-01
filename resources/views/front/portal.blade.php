@php
    /* Everything that changes with the selected role lives here. */
    $roles = [
        'student' => [
            'tab'   => 'Student',
            'title' => 'Student login',
            'sub'   => 'Use your admission number and password to sign in.',
            'label' => 'Admission number or email',
            'ph'    => 'e.g. GWISS/2026/0123',
            'panel' => 'With a student account',
            'about' => 'Everything a GWISS scholar needs to stay on top of studies.',
            'can'   => ['View results and report cards', 'Check your class timetable', 'Open assignments and resources', 'See fee status and receipts'],
        ],
        'parent' => [
            'tab'   => 'Parent',
            'title' => 'Parent or guardian login',
            'sub'   => 'Use the email linked to your child\'s enrolment.',
            'label' => 'Email address',
            'ph'    => 'you@example.com',
            'panel' => 'With a parent account',
            'about' => 'Stay close to your child\'s progress, from anywhere.',
            'can'   => ['Track academic performance', 'Monitor attendance', 'Pay school fees online', 'Message teachers and staff'],
        ],
        'staff' => [
            'tab'   => 'Staff',
            'title' => 'Staff or teacher login',
            'sub'   => 'Use your staff email and password to open the staff portal.',
            'label' => 'Email address',
            'ph'    => 'staff.name@gwiss.edu.ng',
            'panel' => 'With a staff account',
            'about' => 'Tools for teaching, grading and staying in step with the school.',
            'can'   => ['Enter scores and grades', 'Mark attendance', 'Upload lesson resources', 'Communicate with parents'],
        ],
        'admin' => [
            'tab'   => 'Admin',
            'title' => 'Administrator login',
            'sub'   => 'Admin access needs higher permissions. Ask the ICT office to set you up.',
            'label' => 'Email address',
            'ph'    => 'admin@gwiss.edu.ng',
            'panel' => 'With an administrator account',
            'about' => 'Full oversight of the school\'s operations from one dashboard.',
            'can'   => ['Manage users and roles', 'Oversee admissions and fees', 'Publish news and announcements', 'Generate school-wide reports'],
        ],
    ];

    // Keep the chosen role after a failed sign-in, and honour links like ?role=parent#login
    $role = old('role', request()->query('role', 'student'));
    if (! is_string($role) || ! isset($roles[$role])) {
        $role = 'student';
    }
    $active = $roles[$role];

    $to = fn (string $name, string $fallback) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : url($fallback);
@endphp

@extends('layouts.app')

@section('title', 'Portal — God\'s Wisdom International Secondary School')
@section('meta_description', 'Secure login portal for GWISS students, parents, staff and administrators. Access results, fees, timetable, attendance and school communications in one place.')
@section('og_title', 'GWISS Portal — Student, Parent, Staff & Admin Login')
@section('og_description', 'One secure portal for the entire GWISS community. Sign in to access results, fees, timetable, attendance and more.')

@push('styles')
<style>
/* ============================================================
   PORTAL PAGE — GWISS. The sign-in card is the school doorway:
   the same arch motif as the landing and About pages.
   ============================================================ */
.portal-page{
  --navy:#0A1F44; --night:#061530; --gold:#D4AF37; --gold-light:#F0D77A; --gold-deep:#7D600F;
  --crimson:#9B2033; --mist:#F3F5F9; --white:#fff; --muted:#4D5772; --line:#DDE1EA;
  --head:'Cormorant Garamond',Georgia,serif; --body:'Inter',system-ui,-apple-system,sans-serif; --script:'Great Vibes',cursive;
  --r-s:12px; --r-l:24px; --gutter:clamp(20px,4vw,40px);
  --pt-top:0px; --pt-overlap:0px;
  background:var(--white); color:var(--navy); font:400 1rem/1.7 var(--body);
  -webkit-font-smoothing:antialiased; overflow-x:clip;
}
.portal-page *,.portal-page *::before,.portal-page *::after{ box-sizing:border-box; }
.portal-page [hidden]{ display:none !important; }
.portal-page h1,.portal-page h2,.portal-page h3,.portal-page p{ margin:0; }
.portal-page h1,.portal-page h2,.portal-page h3{ font-family:var(--head); font-weight:700; line-height:1.12; letter-spacing:-.015em; text-wrap:balance; color:inherit; }
.portal-page p,.portal-page li,.portal-page a{ overflow-wrap:break-word; }
.portal-page img{ display:block; max-width:100%; }
.portal-page a{ color:inherit; }
.portal-page button,.portal-page input{ font-family:inherit; }
.portal-page button{ cursor:pointer; }
.portal-page :focus-visible{ outline:3px solid var(--gold); outline-offset:3px; }
.pt-wrap{ width:min(1180px, 100% - 2 * var(--gutter)); margin-inline:auto; }

/* ---------- HERO + SIGN IN ---------- */
.pt-hero{ background:var(--night); color:var(--white); overflow:hidden; padding-block:calc(clamp(28px,2.6vw,48px) + var(--pt-overlap)) clamp(56px,6vw,88px); }
.pt-grid{
  display:grid; grid-template-columns:minmax(0,1fr) minmax(0,480px);
  grid-template-areas:"intro login" "roles login"; grid-template-rows:auto 1fr;
  column-gap:clamp(48px,7vw,112px); row-gap:40px; align-items:start;
}
.pt-intro{ grid-area:intro; padding-top:clamp(0px,3vw,48px); }
.pt-crumb{ display:flex; gap:10px; font-size:.86rem; color:#AEB9D2; margin-bottom:22px; }
.portal-page .pt-crumb a{ color:var(--gold-light); }
.pt-intro h1{ font-size:clamp(2.8rem,5.6vw,5rem); line-height:1; max-width:11ch; }
.pt-intro > p{ margin-top:22px; max-width:50ch; font-size:1.08rem; color:#D3DAEA; }

.pt-roles{ grid-area:roles; border-top:1px solid rgba(212,175,55,.4); padding-top:32px; }
.pt-role{ animation:pt-in .35s ease; }
@keyframes pt-in{ from{ opacity:0; transform:translateY(8px); } }
.pt-role h2{ font-size:2rem; color:var(--gold-light); }
.pt-role p{ margin-top:8px; color:#C3CCE0; }
.pt-role ul{ list-style:none; margin:22px 0 0; padding:0; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px 24px; }
.pt-role li{ position:relative; padding-left:26px; font-size:.95rem; line-height:1.5; }
.pt-role li::before{ content:''; position:absolute; left:5px; top:4px; width:6px; height:11px; border:solid var(--gold); border-width:0 2px 2px 0; transform:rotate(45deg); }
.pt-motto{ margin-top:36px !important; font-family:var(--script); font-size:1.9rem; color:var(--gold-light); }

/* The doorway card */
.pt-door{ grid-area:login; position:relative; padding-top:24px; scroll-margin-top:calc(var(--pt-top) + 16px); }
.pt-door::before,.pt-door::after{ content:''; position:absolute; pointer-events:none; border:1px solid rgba(212,175,55,.55); border-bottom:0; border-radius:50% 50% 0 0 / 136px 136px 0 0; }
.pt-door::before{ inset:12px -14px 40px; }
.pt-door::after{ inset:0 -28px 40px; border-color:rgba(212,175,55,.25); }
.pt-door::before,.pt-door::after{ -webkit-mask-image:linear-gradient(#000 55%,transparent); mask-image:linear-gradient(#000 55%,transparent); }
.pt-card{ position:relative; z-index:1; background:var(--white); color:var(--navy); padding:18px clamp(20px,4vw,40px) 24px; border-radius:50% 50% var(--r-l) var(--r-l) / 108px 108px var(--r-l) var(--r-l); box-shadow:0 40px 80px -32px rgba(0,0,0,.6); }
.pt-logo{ width:64px; height:64px; margin:0 auto 14px; object-fit:contain; }

.pt-tabs{ display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:4px; padding:5px; margin-bottom:16px; background:var(--mist); border-radius:99px; }
.pt-tabs button{ min-height:44px; padding:8px 4px; border:0; border-radius:99px; background:transparent; color:var(--muted); font-size:.88rem; font-weight:600; transition:background-color .2s,color .2s; }
.pt-tabs button:hover{ color:var(--navy); background:var(--white); }
.pt-tabs button[aria-selected="true"]{ background:var(--navy); color:var(--white); }

.pt-card h2{ font-size:1.9rem; text-align:center; }
.pt-sub{ margin:4px auto 16px !important; max-width:48ch; text-align:center; font-size:.9rem; line-height:1.5; color:var(--muted); }
.pt-alert{ margin-bottom:20px; padding:12px 16px; border:1px solid; border-radius:var(--r-s); font-size:.9rem; line-height:1.55; }
.pt-alert ul{ margin:6px 0 0; padding-left:18px; }
.pt-alert.success{ background:#ECFDF5; border-color:#A7F3D0; color:#065F46; }
.pt-alert.error{ background:#FEF2F2; border-color:#FECACA; color:#991B1B; }

.pt-field{ margin-bottom:14px; }
.pt-field label{ display:block; margin-bottom:4px; font-size:.9rem; font-weight:600; }
.pt-input{ position:relative; }
.portal-page .pt-input input{ display:block; width:100%; min-height:52px; margin:0; padding:12px 16px; border:1.5px solid #C9CFDC; border-radius:var(--r-s); background:var(--white); color:var(--navy); font-size:16px; /* stops iOS zoom */ transition:border-color .2s,box-shadow .2s; }
.portal-page .pt-input input::placeholder{ color:#7C86A0; opacity:1; }
.portal-page .pt-input input:focus{ outline:none; border-color:var(--navy); box-shadow:0 0 0 4px rgba(212,175,55,.4); }
.portal-page .pt-input input[aria-invalid="true"]{ border-color:#B91C1C; }
.portal-page .pt-input.has-eye input{ padding-right:60px; }
.pt-eye{ position:absolute; right:5px; top:50%; transform:translateY(-50%); display:grid; place-items:center; width:44px; height:42px; padding:0; border:0; border-radius:8px; background:transparent; color:var(--muted); }
.pt-eye:hover{ background:var(--mist); color:var(--navy); }
.pt-eye svg{ width:22px; height:22px; }
.pt-eye .off,.pt-eye[aria-pressed="true"] .on{ display:none; }
.pt-eye[aria-pressed="true"] .off{ display:block; }
.pt-caps{ margin-top:6px !important; font-size:.84rem; font-weight:600; color:var(--crimson); }

.pt-options{ display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:4px 16px; margin-bottom:10px; font-size:.9rem; }
.pt-options label{ display:inline-flex; align-items:center; gap:9px; min-height:44px; margin:0; cursor:pointer; color:var(--muted); }
.pt-options input{ width:18px; height:18px; margin:0; accent-color:var(--navy); }
.portal-page .pt-options a{ display:inline-flex; align-items:center; min-height:44px; font-weight:600; text-underline-offset:4px; }

.pt-btn{ display:inline-flex; align-items:center; justify-content:center; min-height:52px; padding:12px 28px; border:1.5px solid transparent; border-radius:99px; font:600 .95rem/1.2 var(--body); text-decoration:none; transition:background-color .2s,color .2s; }
.portal-page .pt-gold{ background:var(--gold); color:var(--night); }
.portal-page .pt-gold:hover{ background:var(--gold-light); }
.portal-page .pt-line{ border-color:rgba(255,255,255,.5); color:var(--white); }
.portal-page .pt-line:hover{ background:var(--white); color:var(--navy); }
.pt-submit{ width:100%; }
.pt-submit:disabled{ opacity:.65; cursor:progress; }
.pt-foot{ margin-top:14px !important; text-align:center; font-size:.9rem; color:var(--muted); }
.portal-page .pt-foot a{ color:var(--navy); font-weight:600; text-underline-offset:4px; }
.pt-foot-help{ margin-top:4px !important; }

/* ---------- HELP ---------- */
.pt-help{ padding-block:clamp(64px,8vw,104px); scroll-margin-top:var(--pt-top); }
.pt-help-head{ display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); gap:16px 64px; align-items:end; margin-bottom:44px; }
.pt-help-head h2{ font-size:clamp(2.2rem,4vw,3.3rem); }
.pt-help-head p{ color:var(--muted); max-width:54ch; }
.pt-help-grid{ display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); border-top:2px solid var(--navy); }
.pt-help-grid article{ display:flex; flex-direction:column; align-items:flex-start; gap:12px; padding:32px 32px 32px 0; border-bottom:1px solid var(--line); }
.pt-help-grid article + article{ padding-left:32px; border-left:1px solid var(--line); }
.pt-help-grid svg{ width:34px; height:34px; fill:none; stroke:var(--gold-deep); stroke-width:1.7; stroke-linecap:round; stroke-linejoin:round; }
.pt-help-grid h3{ font-size:1.55rem; }
.pt-help-grid p{ color:var(--muted); font-size:.95rem; }
.portal-page .pt-help-grid a{ margin-top:auto; padding-top:6px; font-weight:600; text-decoration:underline; text-decoration-color:var(--gold); text-decoration-thickness:2px; text-underline-offset:6px; }

/* ---------- ADMISSIONS ---------- */
.pt-join{ background:var(--crimson); color:var(--white); padding-block:clamp(48px,6vw,80px); }
.pt-join .pt-wrap{ display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:28px 56px; }
.pt-join h2{ font-size:clamp(2rem,3.6vw,3rem); }
.pt-join p{ margin-top:12px; max-width:52ch; color:#F8DDE1; }
.pt-actions{ display:flex; flex-wrap:wrap; gap:12px; }

/* ---------- RESPONSIVE ---------- */
@media (max-width:1000px){
  .pt-grid{ grid-template-columns:minmax(0,1fr); grid-template-areas:"intro" "login" "roles"; grid-template-rows:auto; row-gap:32px; }
  .pt-intro{ padding-top:0; text-align:center; }
  .pt-crumb{ justify-content:center; }
  .pt-intro h1,.pt-intro > p{ margin-inline:auto; }
  .pt-intro h1{ max-width:none; }
  .pt-intro > p{ margin-top:16px; }
  .pt-door,.pt-roles{ width:100%; max-width:520px; margin-inline:auto; }
  .pt-door{ padding-top:0; }
  .pt-door::before,.pt-door::after{ display:none; }
  .pt-help-head,.pt-help-grid{ grid-template-columns:minmax(0,1fr); }
  .pt-help-grid article,.pt-help-grid article + article{ padding:28px 0; border-left:0; }
}
@media (max-width:480px){
  .pt-card{ padding-inline:18px; border-radius:50% 50% var(--r-l) var(--r-l) / 90px 90px var(--r-l) var(--r-l); }
  .pt-tabs button{ font-size:.82rem; }
  .pt-hero{ padding-top:calc(24px + var(--pt-overlap)); }
  .pt-grid{ row-gap:24px; }
  .pt-intro h1{ font-size:2.35rem; }
  .pt-crumb{ margin-bottom:12px; }
  .pt-intro > p{ display:none; }
  .pt-card h2{ font-size:1.65rem; }
  .pt-role ul{ grid-template-columns:minmax(0,1fr); }
  .pt-actions,.pt-actions .pt-btn{ width:100%; }
}
@media (prefers-reduced-motion:reduce){
  .portal-page *{ animation:none !important; transition:none !important; }
}
</style>
@endpush

@section('content')
<div class="portal-page" id="portalPage">

  {{-- ============ HERO + SIGN IN ============ --}}
  <section class="pt-hero">
    <div class="pt-wrap pt-grid">

      <div class="pt-intro">
        <nav class="pt-crumb" aria-label="Breadcrumb">
          <a href="{{ url('/') }}">Home</a>
          <span aria-hidden="true">/</span>
          <span aria-current="page">Portal</span>
        </nav>
        <h1>One Portal, Every Role.</h1>
        <p>Students, parents, staff and administrators sign in here for results, fees, timetables, attendance and school messages.</p>
      </div>

      <div class="pt-door" id="login">
        <div class="pt-card">
          <img class="pt-logo" src="https://i.imgur.com/hVYde0j.png" alt="God's Wisdom International Secondary School logo" width="64" height="64" referrerpolicy="no-referrer" onerror="this.hidden=true">

          <div class="pt-tabs" role="tablist" aria-label="Choose your role">
            @foreach($roles as $key => $item)
              <button type="button" role="tab" id="tab-{{ $key }}" data-tab="{{ $key }}" aria-controls="loginPanel"
                      aria-selected="{{ $key === $role ? 'true' : 'false' }}" tabindex="{{ $key === $role ? '0' : '-1' }}">{{ $item['tab'] }}</button>
            @endforeach
          </div>

          <div id="loginPanel" role="tabpanel" aria-labelledby="tab-{{ $role }}">
            <h2 id="loginTitle">{{ $active['title'] }}</h2>
            <p class="pt-sub" id="loginSub">{{ $active['sub'] }}</p>

            @if(session('status'))
              <div class="pt-alert success" role="status">{{ session('status') }}</div>
            @endif

            @if($errors->any())
              <div class="pt-alert error" role="alert">
                <strong>Sign-in did not work:</strong>
                <ul>
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form method="POST" action="{{ $to('login.attempt', '/login') }}" id="loginForm" novalidate>
              @csrf
              <input type="hidden" name="role" id="roleInput" value="{{ $role }}">

              <div class="pt-field">
                <label for="loginId" id="loginIdLabel">{{ $active['label'] }}</label>
                <div class="pt-input">
                  <input type="text" id="loginId" name="email" value="{{ old('email') }}" required
                         autocomplete="username" autocapitalize="none" spellcheck="false"
                         placeholder="{{ $active['ph'] }}" @if($errors->has('email')) aria-invalid="true" @endif>
                </div>
              </div>

              <div class="pt-field">
                <label for="loginPw">Password</label>
                <div class="pt-input has-eye">
                  <input type="password" id="loginPw" name="password" required autocomplete="current-password"
                         placeholder="Enter your password" @if($errors->has('password')) aria-invalid="true" @endif>
                  <button type="button" class="pt-eye" id="pwToggle" aria-label="Show password" aria-pressed="false">
                    <svg class="on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.600-7 10-7 10 7 10 7-3.600 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg class="off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M2 12s3.600-7 10-7 10 7 10 7-3.600 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path d="M4 4l16 16"/></svg>
                  </button>
                </div>
                <p class="pt-caps" id="capsNote" role="status" hidden>Caps Lock is on.</p>
              </div>

              <div class="pt-options">
                <label>
                  <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                  <span>Remember me</span>
                </label>
                <a href="{{ $to('password.request', '/password/reset') }}">Forgot password?</a>
              </div>

              <button type="submit" class="pt-btn pt-gold pt-submit" id="loginSubmit">Sign in</button>

              <p class="pt-foot">No account yet? <a href="{{ $to('register', '/register') }}#apply">Create one</a></p>
              <p class="pt-foot pt-foot-help"><a href="#help">Need help signing in?</a></p>
            </form>
          </div>
        </div>
      </div>

      <div class="pt-roles" id="roles">
        @foreach($roles as $key => $item)
          <div class="pt-role" data-panel="{{ $key }}" @if($key !== $role) hidden @endif>
            <h2>{{ $item['panel'] }}</h2>
            <p>{{ $item['about'] }}</p>
            <ul>
              @foreach($item['can'] as $line)
                <li>{{ $line }}</li>
              @endforeach
            </ul>
          </div>
        @endforeach
        <p class="pt-motto">In God We Trust</p>
      </div>

    </div>
  </section>

  {{-- ============ HELP ============ --}}
  <section class="pt-help" id="help">
    <div class="pt-wrap">
      <div class="pt-help-head">
        <h2>We're here to help.</h2>
        <p>If you can't find your login details or need a password reset, reach us through any of these.</p>
      </div>

      <div class="pt-help-grid">
        <article>
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="15" r="4.500"/><path d="M11.200 11.800L20 3M16 7l3 3M13.500 9.500l2 2"/></svg>
          <h3>Forgot your password?</h3>
          <p>Ask for a reset link and follow the instructions sent to your email.</p>
          <a href="{{ $to('password.request', '/password/reset') }}">Reset password</a>
        </article>
        <article>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h4l2 5-2.500 1.500a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg>
          <h3>Call the ICT office</h3>
          <p>Speak to our ICT team during school hours. They can verify your account and reset your details.</p>
          <a href="tel:+2340000000000">+234 000 000 0000</a>
        </article>
        <article>
          <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
          <h3>Email support</h3>
          <p>Include your full name and admission number or staff ID so we can help you faster.</p>
          <a href="mailto:support@gwiss.edu.ng">support@gwiss.edu.ng</a>
        </article>
      </div>
    </div>
  </section>

  {{-- ============ ADMISSIONS ============ --}}
  <section class="pt-join">
    <div class="pt-wrap">
      <div>
        <h2>Not part of GWISS yet?</h2>
        <p>Apply for admission. You'll get portal access as soon as your enrolment is confirmed.</p>
      </div>
      <div class="pt-actions">
        <a href="{{ $to('admissions', '/admissions') }}#apply" class="pt-btn pt-gold">Apply for admission</a>
        <a href="{{ $to('contact', '/contact') }}" class="pt-btn pt-line">Contact us</a>
      </div>
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script>
(function () {
  'use strict';

  var page = document.getElementById('portalPage');
  if (!page) return;

  var roles   = @json($roles);
  var tabs    = Array.prototype.slice.call(page.querySelectorAll('.pt-tabs [role="tab"]'));
  var panels  = page.querySelectorAll('[data-panel]');
  var byId    = function (id) { return document.getElementById(id); };

  /* Role tabs: update the form and the "what you can do" list */
  function setRole(role) {
    if (!roles[role]) return;
    tabs.forEach(function (tab) {
      var on = tab.dataset.tab === role;
      tab.setAttribute('aria-selected', String(on));
      tab.setAttribute('tabindex', on ? '0' : '-1');
    });
    panels.forEach(function (panel) { panel.hidden = panel.dataset.panel !== role; });
    byId('loginTitle').textContent   = roles[role].title;
    byId('loginSub').textContent     = roles[role].sub;
    byId('loginIdLabel').textContent = roles[role].label;
    byId('loginId').placeholder      = roles[role].ph;
    byId('roleInput').value          = role;
    byId('loginPanel').setAttribute('aria-labelledby', 'tab-' + role);
  }

  tabs.forEach(function (tab, i) {
    tab.addEventListener('click', function () { setRole(tab.dataset.tab); });
    tab.addEventListener('keydown', function (e) {
      var step = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
      if (!step) return;
      e.preventDefault();
      var next = tabs[(i + step + tabs.length) % tabs.length];
      next.focus();
      setRole(next.dataset.tab);
    });
  });

  /* Password: show or hide, and warn about Caps Lock */
  var password = byId('loginPw');
  var toggle = byId('pwToggle');
  toggle.addEventListener('click', function () {
    var show = password.type === 'password';
    password.type = show ? 'text' : 'password';
    toggle.setAttribute('aria-pressed', String(show));
    toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });
  ['keydown', 'keyup'].forEach(function (type) {
    password.addEventListener(type, function (e) {
      if (e.getModifierState) byId('capsNote').hidden = !e.getModifierState('CapsLock');
    });
  });
  password.addEventListener('blur', function () { byId('capsNote').hidden = true; });

  /* Stop double submission */
  var submit = byId('loginSubmit');
  byId('loginForm').addEventListener('submit', function () {
    submit.disabled = true;
    submit.textContent = 'Signing in…';
  });
  window.addEventListener('pageshow', function () {
    submit.disabled = false;
    submit.textContent = 'Sign in';
  });

  /* Make room if the site header floats over the page */
  function offset() {
    var header = document.querySelector('body header, body > nav');
    var position = header && !page.contains(header) ? getComputedStyle(header).position : '';
    var overlap = position === 'fixed'
      ? Math.max(0, header.offsetHeight - (page.getBoundingClientRect().top + window.scrollY))
      : 0;
    page.style.setProperty('--pt-overlap', overlap + 'px');
    page.style.setProperty('--pt-top', (/fixed|sticky/.test(position) ? header.offsetHeight : 0) + 'px');
  }
  window.addEventListener('resize', offset);
  offset();
})();
</script>
@endpush