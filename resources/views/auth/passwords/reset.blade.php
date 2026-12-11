<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#061530">
  <title>Reset Password — GWISS</title>
  <meta name="description" content="Set a new password for your GWISS portal account.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --navy:#0A1F44; --night:#061530; --gold:#D4AF37; --gold-light:#F0D77A; --gold-deep:#7D600F;
      --crimson:#9B2033; --mist:#F3F5F9; --white:#fff; --muted:#4D5772; --line:#DDE1EA;
      --bad:#B42318; --ok:#1F7A5C;
      --head:'Cormorant Garamond',Georgia,serif; --body:'Inter',system-ui,-apple-system,sans-serif;
    }
    *,*::before,*::after{ box-sizing:border-box; }
    html{ -webkit-text-size-adjust:100%; }
    body{ margin:0; min-height:100vh; min-height:100dvh; font:400 1rem/1.6 var(--body); color:var(--navy); background:var(--mist); -webkit-font-smoothing:antialiased; }
    h1,h2,p,ul{ margin:0; }
    a{ color:inherit; }
    :focus-visible{ outline:3px solid var(--gold); outline-offset:3px; border-radius:6px; }

    .rp{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,6fr); min-height:100vh; min-height:100dvh; }

    /* ---------- LEFT PANEL ---------- */
    .rp-side{ position:relative; overflow:hidden; color:var(--white); padding:clamp(32px,5vw,64px); display:flex; flex-direction:column; justify-content:space-between; gap:40px;
      background:
        radial-gradient(700px 480px at 100% 0%, rgba(212,175,55,.22), transparent 62%),
        radial-gradient(640px 480px at 0% 100%, rgba(155,32,51,.3), transparent 62%),
        var(--night); }
    .rp-side::before{ content:''; position:absolute; inset:0; pointer-events:none;
      background-image:radial-gradient(rgba(255,255,255,.08) 1px, transparent 1px); background-size:26px 26px;
      -webkit-mask-image:linear-gradient(to bottom,#000,transparent 85%); mask-image:linear-gradient(to bottom,#000,transparent 85%); }
    .rp-side > *{ position:relative; }
    .rp-brand{ display:flex; align-items:center; gap:14px; text-decoration:none; }
    .rp-mark{ display:grid; place-items:center; width:48px; height:48px; border-radius:50%; background:var(--gold); color:var(--night); font:700 1.25rem var(--head); letter-spacing:.02em; }
    .rp-brand b{ display:block; font:700 1.2rem/1.2 var(--head); }
    .rp-brand span{ display:block; font-size:.78rem; color:#B8C3DC; }

    .rp-eyebrow{ display:flex; align-items:center; gap:12px; margin-bottom:16px; font:700 .74rem/1 var(--body); letter-spacing:.18em; text-transform:uppercase; color:var(--gold-light); }
    .rp-eyebrow::before{ content:''; width:32px; height:2px; background:var(--gold); }
    .rp-side h2{ font:700 clamp(2.4rem,4.2vw,3.6rem)/1.02 var(--head); letter-spacing:-.015em; max-width:12ch; }
    .rp-side h2 em{ font-style:italic; color:var(--gold-light); }
    .rp-tips{ list-style:none; padding:0; margin-top:28px; display:grid; gap:14px; max-width:40ch; }
    .rp-tips li{ display:flex; gap:12px; align-items:flex-start; font-size:.93rem; color:#D3DAEA; }
    .rp-tips svg{ flex:none; width:20px; height:20px; margin-top:2px; fill:none; stroke:var(--gold-light); stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }

    .rp-arch{ position:absolute !important; right:-36px; bottom:-2px; width:min(300px,62%); aspect-ratio:4/5; border:1px solid rgba(212,175,55,.5); border-bottom:0; border-radius:999px 999px 0 0; display:grid; place-items:center; pointer-events:none; opacity:.9; }
    .rp-arch::before{ content:''; position:absolute; inset:16px 16px 0; border:1px solid rgba(212,175,55,.28); border-bottom:0; border-radius:999px 999px 0 0; }
    .rp-arch svg{ width:64px; height:64px; fill:none; stroke:var(--gold-light); stroke-width:1.4; stroke-linecap:round; stroke-linejoin:round; }
    .rp-copy{ font-size:.82rem; color:#8E9BBA; }

    /* ---------- FORM SIDE ---------- */
    .rp-main{ display:grid; place-items:center; padding:clamp(24px,5vw,64px) clamp(16px,4vw,48px); }
    .rp-card{ width:min(460px,100%); }
    .rp-card h1{ font:700 clamp(2.1rem,4vw,2.8rem)/1.05 var(--head); letter-spacing:-.015em; }
    .rp-sub{ margin-top:10px; color:var(--muted); font-size:.97rem; }

    .rp-alert{ margin-top:22px; padding:14px 16px; border-radius:12px; background:#FEF3F2; border:1px solid #FECDCA; color:var(--bad); font-size:.9rem; }
    .rp-alert strong{ display:block; margin-bottom:4px; }
    .rp-alert ul{ padding-left:18px; }

    .rp-form{ margin-top:26px; display:grid; gap:20px; }
    .rp-field label{ display:block; margin-bottom:8px; font:700 .72rem/1 var(--body); letter-spacing:.12em; text-transform:uppercase; }
    .rp-input{ position:relative; }
    .rp-input input{ width:100%; min-height:54px; padding:0 52px 0 16px; border-radius:14px; border:1.5px solid var(--line); background:var(--white); font:inherit; font-size:16px; color:var(--navy); transition:border-color .2s, box-shadow .2s; }
    .rp-input input[type=email]{ padding-right:16px; }
    .rp-input input::placeholder{ color:#98A2B8; }
    .rp-input input:hover{ border-color:#C3CADA; }
    .rp-input input:focus{ outline:none; border-color:var(--gold); box-shadow:0 0 0 4px rgba(212,175,55,.2); }
    .rp-input.is-bad input{ border-color:var(--bad); }
    .rp-input.is-bad input:focus{ box-shadow:0 0 0 4px rgba(180,35,24,.14); }
    .rp-eye{ position:absolute; right:6px; top:50%; transform:translateY(-50%); width:42px; height:42px; display:grid; place-items:center; border:0; border-radius:10px; background:transparent; color:var(--muted); cursor:pointer; transition:background-color .2s,color .2s; }
    .rp-eye:hover{ background:var(--mist); color:var(--navy); }
    .rp-eye svg{ width:21px; height:21px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
    .rp-eye .off{ display:none; }
    .rp-eye[aria-pressed=true] .on{ display:none; }
    .rp-eye[aria-pressed=true] .off{ display:block; }
    .rp-err{ margin-top:6px; font-size:.84rem; color:var(--bad); }
    .rp-caps{ display:none; margin-top:6px; font-size:.82rem; font-weight:600; color:var(--gold-deep); }
    .rp-caps.show{ display:block; }

    .rp-meter{ margin-top:12px; }
    .rp-bars{ display:grid; grid-template-columns:repeat(4,1fr); gap:6px; }
    .rp-bars i{ height:5px; border-radius:99px; background:var(--line); transition:background-color .25s; }
    .rp-meter[data-level="1"] .rp-bars i:nth-child(-n+1){ background:var(--bad); }
    .rp-meter[data-level="2"] .rp-bars i:nth-child(-n+2){ background:#E08A1E; }
    .rp-meter[data-level="3"] .rp-bars i:nth-child(-n+3){ background:var(--gold); }
    .rp-meter[data-level="4"] .rp-bars i:nth-child(-n+4){ background:var(--ok); }
    .rp-meter p{ margin-top:8px; font-size:.82rem; color:var(--muted); min-height:1.3em; }
    .rp-meter p b{ color:var(--navy); }

    .rp-match{ display:none; align-items:center; gap:8px; margin-top:8px; font-size:.84rem; font-weight:600; }
    .rp-match.show{ display:flex; }
    .rp-match svg{ width:16px; height:16px; fill:none; stroke:currentColor; stroke-width:2.4; stroke-linecap:round; stroke-linejoin:round; }
    .rp-match.ok{ color:var(--ok); }
    .rp-match.no{ color:var(--bad); }

    .rp-btn{ display:flex; align-items:center; justify-content:center; gap:10px; width:100%; min-height:56px; padding:0 28px; border:0; border-radius:99px; background:var(--gold); color:var(--night); font:700 1rem var(--body); cursor:pointer; box-shadow:0 14px 30px -14px rgba(212,175,55,.9); transition:background-color .2s, transform .2s, box-shadow .2s; }
    .rp-btn:hover{ background:var(--gold-light); transform:translateY(-2px); }
    .rp-btn:disabled{ opacity:.7; cursor:progress; transform:none; }
    .rp-btn svg{ width:18px; height:18px; fill:none; stroke:currentColor; stroke-width:2.2; stroke-linecap:round; stroke-linejoin:round; transition:transform .2s; }
    .rp-btn:hover svg{ transform:translateX(3px); }

    .rp-foot{ margin-top:26px; padding-top:22px; border-top:1px solid var(--line); text-align:center; font-size:.9rem; color:var(--muted); }
    .rp-foot a{ display:inline-flex; align-items:center; gap:8px; font-weight:700; color:var(--navy); text-decoration:none; }
    .rp-foot a:hover{ color:var(--gold-deep); }
    .rp-foot svg{ width:16px; height:16px; fill:none; stroke:currentColor; stroke-width:2.2; stroke-linecap:round; stroke-linejoin:round; }

    /* ---------- RESPONSIVE ---------- */
    @media (max-width:900px){
      .rp{ grid-template-columns:minmax(0,1fr); }
      .rp-side{ padding:20px clamp(16px,4vw,32px); gap:0; }
      .rp-side .rp-pitch,.rp-side .rp-arch,.rp-side .rp-copy{ display:none; }
      .rp-main{ align-items:start; padding-top:32px; }
    }
    @media (prefers-reduced-motion:reduce){ *{ transition:none !important; } }
  </style>
</head>
<body>
<div class="rp">

  {{-- LEFT PANEL --}}
  <aside class="rp-side">
    <a class="rp-brand" href="{{ url('/') }}" aria-label="God's Wisdom International Secondary School, home">
      <span class="rp-mark" aria-hidden="true">GW</span>
      <span><b>God&rsquo;s Wisdom International</b><span>Secondary School &middot; Ozubulu</span></span>
    </a>

    <div class="rp-pitch">
      <div class="rp-eyebrow">Account security</div>
      <h2>Choose a password <em>only you</em> know.</h2>
      <ul class="rp-tips">
        <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Use at least 8 characters. Longer is stronger.</li>
        <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Mix capital and small letters, numbers and symbols.</li>
        <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Don&rsquo;t reuse a password from another website or app.</li>
      </ul>
    </div>

    <div class="rp-arch" aria-hidden="true">
      <svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14.5v3"/></svg>
    </div>
    <p class="rp-copy">&copy; {{ date('Y') }} God&rsquo;s Wisdom International Secondary School</p>
  </aside>

  {{-- FORM --}}
  <main class="rp-main">
    <div class="rp-card">
      <h1>Set a new password</h1>
      <p class="rp-sub">Enter your email and choose a new password for your GWISS portal account.</p>

      @if ($errors->any())
        <div class="rp-alert" role="alert">
          <strong>We couldn&rsquo;t reset your password</strong>
          <ul>
            @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
      @endif

      <form class="rp-form" id="resetForm" method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="rp-field">
          <label for="email">Email address</label>
          <div class="rp-input {{ $errors->has('email') ? 'is-bad' : '' }}">
            <input type="email" id="email" name="email" value="{{ old('email', $email ?? '') }}" required autocomplete="email" inputmode="email" placeholder="you@example.com">
          </div>
          @error('email')<p class="rp-err">{{ $message }}</p>@enderror
        </div>

        <div class="rp-field">
          <label for="password">New password</label>
          <div class="rp-input {{ $errors->has('password') ? 'is-bad' : '' }}">
            <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters" aria-describedby="strengthText">
            <button type="button" class="rp-eye" data-toggle="password" aria-label="Show password" aria-pressed="false">
              <svg class="on" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg class="off" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.9 17.9A10.1 10.1 0 0 1 12 19C5.6 19 2 12 2 12a18.5 18.5 0 0 1 4.1-5.1M9.9 5.2A9.7 9.7 0 0 1 12 5c6.4 0 10 7 10 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
            </button>
          </div>
          <div class="rp-caps" id="capsNote">Caps Lock is on</div>
          @error('password')<p class="rp-err">{{ $message }}</p>@enderror
          <div class="rp-meter" id="meter" data-level="0">
            <div class="rp-bars" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
            <p id="strengthText" aria-live="polite">Password strength will show here.</p>
          </div>
        </div>

        <div class="rp-field">
          <label for="password_confirmation">Confirm new password</label>
          <div class="rp-input" id="confirmBox">
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Type it again" aria-describedby="matchText">
            <button type="button" class="rp-eye" data-toggle="password_confirmation" aria-label="Show password" aria-pressed="false">
              <svg class="on" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg class="off" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.9 17.9A10.1 10.1 0 0 1 12 19C5.6 19 2 12 2 12a18.5 18.5 0 0 1 4.1-5.1M9.9 5.2A9.7 9.7 0 0 1 12 5c6.4 0 10 7 10 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
            </button>
          </div>
          <div class="rp-match" id="matchNote" role="status" aria-live="polite">
            <svg class="ico-ok" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            <span id="matchText"></span>
          </div>
        </div>

        <button type="submit" class="rp-btn" id="submitBtn">
          <span id="btnLabel">Reset password</span>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>
      </form>

      <p class="rp-foot">
        <a href="{{ route('portal') }}">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
          Back to login
        </a>
      </p>
    </div>
  </main>
</div>

<script>
(function () {
  'use strict';
  var form = document.getElementById('resetForm');
  var pw = document.getElementById('password');
  var cf = document.getElementById('password_confirmation');
  var meter = document.getElementById('meter');
  var strengthText = document.getElementById('strengthText');
  var caps = document.getElementById('capsNote');
  var matchNote = document.getElementById('matchNote');
  var matchText = document.getElementById('matchText');
  var confirmBox = document.getElementById('confirmBox');
  var btn = document.getElementById('submitBtn');
  var label = document.getElementById('btnLabel');
  var labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
  var hints = [
    'Password strength will show here.',
    'Add more characters, numbers and symbols.',
    'Getting there. Try a longer password.',
    'Good. A few more characters make it stronger.',
    'Great, that is a strong password.'
  ];

  /* Show / hide password */
  document.querySelectorAll('[data-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var input = document.getElementById(b.getAttribute('data-toggle'));
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      b.setAttribute('aria-pressed', show ? 'true' : 'false');
      b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      input.focus();
    });
  });

  /* Strength meter (a guide only; the server still applies its own rules) */
  function score(v) {
    if (!v) return 0;
    var s = 0;
    if (v.length >= 8) s++;
    if (v.length >= 12) s++;
    if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
    if (/\d/.test(v)) s++;
    if (/[^A-Za-z0-9]/.test(v)) s++;
    if (v.length < 8) s = Math.min(s, 1);
    return Math.max(1, Math.min(4, s));
  }
  function updateMeter() {
    var lvl = score(pw.value);
    meter.setAttribute('data-level', lvl);
    strengthText.innerHTML = lvl ? '<b>' + labels[lvl] + '.</b> ' + hints[lvl] : hints[0];
  }

  /* Confirm match */
  function updateMatch() {
    var a = pw.value, b = cf.value;
    if (!b) { matchNote.className = 'rp-match'; confirmBox.classList.remove('is-bad'); return; }
    var ok = a === b;
    matchNote.className = 'rp-match show ' + (ok ? 'ok' : 'no');
    matchText.textContent = ok ? 'Passwords match' : 'Passwords do not match yet';
    confirmBox.classList.toggle('is-bad', !ok);
  }

  /* Caps Lock warning */
  function capsCheck(e) {
    if (e.getModifierState) caps.classList.toggle('show', e.getModifierState('CapsLock'));
  }
  pw.addEventListener('keyup', capsCheck);
  pw.addEventListener('keydown', capsCheck);
  pw.addEventListener('blur', function () { caps.classList.remove('show'); });

  pw.addEventListener('input', function () { updateMeter(); updateMatch(); });
  cf.addEventListener('input', updateMatch);

  /* Submit: block obvious mistakes, prevent double submits */
  form.addEventListener('submit', function (e) {
    if (pw.value !== cf.value) {
      e.preventDefault();
      updateMatch();
      cf.focus();
      return;
    }
    btn.disabled = true;
    label.textContent = 'Resetting\u2026';
  });
  window.addEventListener('pageshow', function (e) {
    if (e.persisted) { btn.disabled = false; label.textContent = 'Reset password'; }
  });

  updateMeter();
})();
</script>
</body>
</html>