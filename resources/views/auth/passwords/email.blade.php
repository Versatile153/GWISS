<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#061530">
  <title>Forgot Password — GWISS</title>
  <meta name="description" content="Reset your GWISS portal password.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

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
    .rp-badge{ display:grid; place-items:center; width:56px; height:56px; margin-bottom:22px; border-radius:18px; background:rgba(212,175,55,.18); }
    .rp-badge svg{ width:28px; height:28px; fill:none; stroke:var(--gold-deep); stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
    .rp-card h1{ font:700 clamp(2.1rem,4vw,2.8rem)/1.05 var(--head); letter-spacing:-.015em; }
    .rp-sub{ margin-top:10px; color:var(--muted); font-size:.97rem; }

    .rp-alert{ margin-top:22px; padding:14px 16px; border-radius:12px; font-size:.9rem; }
    .rp-alert.bad{ background:#FEF3F2; border:1px solid #FECDCA; color:var(--bad); }
    .rp-alert.ok{ display:flex; gap:12px; align-items:flex-start; background:#ECFDF3; border:1px solid #ABEFC6; color:#05603A; }
    .rp-alert.ok svg{ flex:none; width:22px; height:22px; margin-top:1px; fill:none; stroke:currentColor; stroke-width:2.2; stroke-linecap:round; stroke-linejoin:round; }
    .rp-alert.ok b{ display:block; }
    .rp-alert.ok span{ display:block; margin-top:2px; font-size:.86rem; color:#287A57; }

    .rp-form{ margin-top:26px; display:grid; gap:20px; }
    .rp-field label{ display:block; margin-bottom:8px; font:700 .72rem/1 var(--body); letter-spacing:.12em; text-transform:uppercase; }
    .rp-input{ position:relative; }
    .rp-input > svg{ position:absolute; left:16px; top:50%; transform:translateY(-50%); width:20px; height:20px; fill:none; stroke:var(--muted); stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; pointer-events:none; }
    .rp-input input{ width:100%; min-height:54px; padding:0 16px 0 48px; border-radius:14px; border:1.5px solid var(--line); background:var(--white); font:inherit; font-size:16px; color:var(--navy); transition:border-color .2s, box-shadow .2s; }
    .rp-input input::placeholder{ color:#98A2B8; }
    .rp-input input:hover{ border-color:#C3CADA; }
    .rp-input input:focus{ outline:none; border-color:var(--gold); box-shadow:0 0 0 4px rgba(212,175,55,.2); }
    .rp-input.is-bad input{ border-color:var(--bad); }
    .rp-input.is-bad input:focus{ box-shadow:0 0 0 4px rgba(180,35,24,.14); }
    .rp-err{ margin-top:6px; font-size:.84rem; color:var(--bad); }
    .rp-err[hidden]{ display:none; }

    .rp-btn{ display:flex; align-items:center; justify-content:center; gap:10px; width:100%; min-height:56px; padding:0 28px; border:0; border-radius:99px; background:var(--gold); color:var(--night); font:700 1rem var(--body); cursor:pointer; box-shadow:0 14px 30px -14px rgba(212,175,55,.9); transition:background-color .2s, transform .2s, box-shadow .2s; }
    .rp-btn:hover{ background:var(--gold-light); transform:translateY(-2px); }
    .rp-btn:disabled{ opacity:.7; cursor:not-allowed; transform:none; background:var(--gold); }
    .rp-btn svg{ width:18px; height:18px; fill:none; stroke:currentColor; stroke-width:2.2; stroke-linecap:round; stroke-linejoin:round; transition:transform .2s; }
    .rp-btn:hover:not(:disabled) svg{ transform:translateX(3px); }

    .rp-help{ margin-top:18px; font-size:.84rem; color:var(--muted); text-align:center; }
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
      <div class="rp-eyebrow">Password help</div>
      <h2>Forgot it? <em>We&rsquo;ll get you back in.</em></h2>
      <ul class="rp-tips">
        <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Use the email address linked to your GWISS account.</li>
        <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Check your spam or junk folder if the email doesn&rsquo;t arrive.</li>
        <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>The reset link only works for a limited time, so use it soon.</li>
      </ul>
    </div>

    <div class="rp-arch" aria-hidden="true">
      <svg viewBox="0 0 24 24"><rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="m3 7.5 9 6 9-6"/></svg>
    </div>
    <p class="rp-copy">&copy; {{ date('Y') }} God&rsquo;s Wisdom International Secondary School</p>
  </aside>

  {{-- FORM --}}
  <main class="rp-main">
    <div class="rp-card">
      <div class="rp-badge" aria-hidden="true">
        <svg viewBox="0 0 24 24"><circle cx="8" cy="15" r="4"/><path d="m10.8 12.2 9-9M16 7l3 3M14 9l2 2"/></svg>
      </div>
      <h1>Forgot your password?</h1>
      <p class="rp-sub">Enter your email address and we&rsquo;ll send you a link to reset your password.</p>

      @if (session('status'))
        <div class="rp-alert ok" role="status">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="m8 12.5 3 3 5-6"/></svg>
          <div>
            <b>{{ session('status') }}</b>
            <span>If you don&rsquo;t see it within a few minutes, check your spam folder.</span>
          </div>
        </div>
      @endif

      @if ($errors->any())
        <div class="rp-alert bad" role="alert">{{ $errors->first() }}</div>
      @endif

      <form class="rp-form" id="forgotForm" method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf
        <div class="rp-field">
          <label for="email">Email address</label>
          <div class="rp-input {{ $errors->has('email') ? 'is-bad' : '' }}" id="emailBox">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="m3 7.5 9 6 9-6"/></svg>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" inputmode="email" placeholder="you@example.com" aria-describedby="emailErr">
          </div>
          <p class="rp-err" id="emailErr" role="alert" @if(!$errors->has('email')) hidden @endif>{{ $errors->first('email') }}</p>
        </div>

        <button type="submit" class="rp-btn" id="submitBtn" data-cooldown="{{ session('status') ? 60 : 0 }}">
          <span id="btnLabel">{{ session('status') ? 'Resend reset link' : 'Send reset link' }}</span>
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
  var form = document.getElementById('forgotForm');
  var email = document.getElementById('email');
  var box = document.getElementById('emailBox');
  var err = document.getElementById('emailErr');
  var btn = document.getElementById('submitBtn');
  var label = document.getElementById('btnLabel');
  var idle = label.textContent;
  var timer = null;

  function showError(msg) {
    err.textContent = msg;
    err.hidden = !msg;
    box.classList.toggle('is-bad', !!msg);
  }

  /* After a link has been sent, make the user wait a minute before resending */
  function cooldown(seconds) {
    btn.disabled = true;
    (function tick() {
      if (seconds <= 0) { btn.disabled = false; label.textContent = idle; return; }
      label.textContent = 'Resend in ' + seconds + 's';
      seconds--;
      timer = setTimeout(tick, 1000);
    })();
  }
  var wait = parseInt(btn.getAttribute('data-cooldown'), 10) || 0;
  if (wait > 0) cooldown(wait);

  email.addEventListener('input', function () { if (err.textContent) showError(''); });

  form.addEventListener('submit', function (e) {
    var v = email.value.trim();
    if (!v) { e.preventDefault(); showError('Please enter your email address.'); email.focus(); return; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { e.preventDefault(); showError('Please enter a valid email address.'); email.focus(); return; }
    btn.disabled = true;
    label.textContent = 'Sending\u2026';
  });

  /* Coming back with the Back button: restore the button */
  window.addEventListener('pageshow', function (e) {
    if (e.persisted) {
      clearTimeout(timer);
      btn.disabled = false;
      label.textContent = idle;
    }
  });
})();
</script>
</body>
</html>