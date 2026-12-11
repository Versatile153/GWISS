<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Get Your Portal Account — GWISS</title>
  <meta name="description" content="GWISS portal accounts are created by the school administration. Find out which details to send for a student, parent or staff account, and how to contact the school.">
  <link rel="icon" href="https://i.imgur.com/hVYde0j.png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">

  <style>
    :root{
      /* Brand, sampled from the GWISS crest */
      --navy:#06304F;
      --navy-deep:#041F36;
      --crimson:#9B0D15;
      --crimson-deep:#7A0709;
      --flame:#F28C28;

      --ink:#14212E;
      --muted:#5B6877;
      --line:#DCE1E8;
      --field:#F7F9FB;
      --paper:#FFFFFF;
      --ok:#157347;

      --font-head:'Source Serif 4', Georgia, serif;
      --font-body:'Figtree', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }
    *,*::before,*::after{ box-sizing:border-box; }
    html{ -webkit-text-size-adjust:100%; }
    body{ margin:0; font-family:var(--font-body); color:var(--ink); background:var(--paper); line-height:1.55; -webkit-font-smoothing:antialiased; }
    a{ color:var(--crimson); }
    h1,h2,h3,p,ul,ol,dl,dd{ margin:0; padding:0; }
    ul,ol{ list-style:none; }
    :focus-visible{ outline:3px solid rgba(155,13,21,.4); outline-offset:3px; border-radius:6px; }
    [hidden]{ display:none !important; }

    /* ================= LAYOUT ================= */
    .shell{ min-height:100vh; min-height:100dvh; display:grid; grid-template-columns:minmax(320px,5fr) 7fr; }

    /* ---------- Brand panel (left) ---------- */
    .brand{
      position:sticky; top:0; height:100vh; height:100dvh;
      display:flex; flex-direction:column; justify-content:space-between; gap:32px;
      padding:clamp(32px,5vw,64px);
      color:#fff; overflow:hidden;
      background:radial-gradient(120% 80% at 0% 0%, #0B4570 0%, transparent 60%), var(--navy);
    }
    .brand::after{ content:''; position:absolute; top:0; right:0; bottom:0; width:8px; background:linear-gradient(180deg,var(--crimson),var(--crimson-deep)); }
    .brand .ghost{ position:absolute; right:-22%; bottom:-14%; width:78%; max-width:520px; opacity:.06; filter:grayscale(1) brightness(2); pointer-events:none; }
    .brand-top{ position:relative; z-index:1; display:flex; align-items:center; gap:14px; }
    .brand-top img{ width:64px; height:64px; object-fit:contain; }
    .brand-top span{ font-weight:600; font-size:.95rem; line-height:1.3; color:#E7EBF0; }

    .brand-main{ position:relative; z-index:1; max-width:30rem; }
    .brand-main h1{ margin-bottom:16px; font-family:var(--font-head); font-weight:700; font-size:clamp(2rem,3.4vw,2.9rem); line-height:1.1; letter-spacing:-.01em; text-wrap:balance; }
    .brand-main > p{ max-width:40ch; color:#C9D3DE; }

    .steps{ position:relative; margin-top:36px; display:grid; gap:26px; counter-reset:step; }
    .steps::before{ content:''; position:absolute; left:17px; top:18px; bottom:18px; width:2px; background:rgba(255,255,255,.18); }
    .steps li{ position:relative; display:grid; grid-template-columns:36px 1fr; gap:16px; counter-increment:step; }
    .steps li::before{
      content:counter(step); display:grid; place-items:center; width:36px; height:36px; border-radius:50%;
      background:var(--navy-deep); border:2px solid var(--flame); color:#fff; font:700 .95rem var(--font-body);
    }
    .steps b{ display:block; font-size:1.02rem; }
    .steps span{ display:block; margin-top:2px; font-size:.93rem; color:#C9D3DE; }

    .brand-foot{ position:relative; z-index:1; display:flex; align-items:center; gap:12px; font-family:var(--font-head); font-weight:600; font-size:1.05rem; }
    .brand-foot::before{ content:''; width:36px; height:3px; border-radius:2px; background:var(--flame); }

    /* ---------- Content panel (right) ---------- */
    .panel{ display:flex; justify-content:center; padding:clamp(24px,5vw,72px) clamp(18px,4vw,56px); }
    .panel-inner{ width:100%; max-width:580px; }

    .mobile-brand{ display:none; }

    .panel h2{ margin-bottom:10px; font-family:var(--font-head); font-weight:700; color:var(--navy); font-size:clamp(1.8rem,3vw,2.3rem); line-height:1.12; letter-spacing:-.01em; text-wrap:balance; }
    .panel .lead{ max-width:54ch; margin-bottom:22px; color:var(--muted); }

    .notice{
      display:flex; gap:12px; align-items:flex-start; margin-bottom:28px; padding:14px 16px;
      border:1px solid #CFE3D8; border-left:4px solid var(--ok); border-radius:12px; background:#F1F9F4; color:#124B31; font-size:.93rem;
    }
    .notice svg{ flex:none; width:20px; height:20px; margin-top:2px; }

    /* ---------- Role tabs ---------- */
    .roles{ display:grid; grid-template-columns:repeat(3,1fr); gap:4px; margin-bottom:26px; padding:4px; border-radius:14px; background:#EEF2F6; }
    .role{
      display:flex; align-items:center; justify-content:center; gap:8px; min-height:48px; padding:10px 8px;
      border:0; border-radius:10px; background:transparent; color:var(--muted); cursor:pointer;
      font:600 .95rem var(--font-body); transition:background-color .2s,color .2s,box-shadow .2s;
    }
    .role svg{ width:18px; height:18px; flex:none; }
    .role:hover{ color:var(--navy); }
    .role[aria-selected="true"]{ background:var(--navy); color:#fff; box-shadow:0 6px 16px -8px rgba(6,48,79,.7); }

    /* ---------- Role panel ---------- */
    .role-panel + .role-panel{ margin-top:36px; }       /* only matters with JS off, when all show */
    .role-panel h3{ margin-bottom:6px; font-family:var(--font-head); font-weight:700; font-size:1.25rem; color:var(--navy); }
    .role-panel .sub{ margin-bottom:18px; color:var(--muted); font-size:.95rem; }
    .role-panel.is-animating{ animation:swap .28s ease-out; }
    @keyframes swap{ from{ opacity:0; transform:translateY(6px); } to{ opacity:1; transform:none; } }

    .checklist{ display:grid; gap:10px; margin-bottom:26px; }
    .checklist li{
      display:flex; align-items:center; gap:12px; padding:12px 14px;
      border:1px solid var(--line); border-radius:12px; background:var(--field); font-weight:500;
    }
    .checklist li::before{
      content:''; flex:none; width:22px; height:22px; border-radius:50%;
      background:var(--ok) url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='5 12.5 10 17.5 19 7.5'/%3e%3c/svg%3e") center/13px no-repeat;
    }
    .checklist li small{ margin-left:auto; padding-left:10px; font-size:.78rem; font-weight:600; color:var(--muted); white-space:nowrap; }
    .checklist li.opt::before{ background-color:#B7C0CC; }

    /* ---------- Message template ---------- */
    .tpl{ margin-bottom:28px; border:1px solid var(--line); border-radius:14px; overflow:hidden; }
    .tpl-head{ display:flex; align-items:center; justify-content:space-between; gap:12px; padding:10px 10px 10px 16px; background:#EEF2F6; }
    .tpl-head b{ font-size:.9rem; color:var(--navy); }
    .tpl-copy{
      display:inline-flex; align-items:center; gap:8px; min-height:40px; padding:8px 16px;
      border:1.5px solid var(--navy); border-radius:99px; background:var(--paper); color:var(--navy); cursor:pointer;
      font:700 .85rem var(--font-body); transition:background-color .2s,color .2s;
    }
    .tpl-copy:hover{ background:var(--navy); color:#fff; }
    .tpl-copy svg{ width:16px; height:16px; }
    .tpl-body{ margin:0; padding:16px; white-space:pre-wrap; font:500 .92rem/1.6 var(--font-body); color:var(--ink); background:var(--paper); }
    .tpl-status{ min-height:1.3em; padding:0 16px 12px; font-size:.82rem; font-weight:600; color:var(--ok); background:var(--paper); }

    /* ---------- Actions ---------- */
    .actions{ display:grid; gap:12px; }
    .btn{
      display:flex; align-items:center; justify-content:center; gap:10px; min-height:54px; padding:12px 20px;
      border:1.5px solid transparent; border-radius:12px; text-decoration:none; cursor:pointer;
      font:700 1.02rem var(--font-body); transition:transform .15s, box-shadow .15s, background-color .15s, border-color .15s;
    }
    .btn svg{ width:20px; height:20px; }
    .btn-primary{ background:linear-gradient(180deg,var(--crimson),var(--crimson-deep)); color:#fff; box-shadow:0 14px 28px -14px rgba(155,13,21,.8); }
    .btn-primary:hover{ transform:translateY(-1px); box-shadow:0 18px 32px -14px rgba(155,13,21,.9); }
    .btn-line{ border-color:var(--line); background:var(--paper); color:var(--navy); }
    .btn-line:hover{ border-color:var(--navy); }

    .fine{ margin-top:26px; padding-top:20px; border-top:1px solid var(--line); color:var(--muted); font-size:.9rem; }
    .fine strong{ color:var(--ink); }

    /* ================= RESPONSIVE ================= */
    @media (min-width:521px){ .actions{ grid-template-columns:1.4fr 1fr; } }
    @media (max-width:900px){
      .shell{ grid-template-columns:1fr; }
      .brand{ display:none; }
      .mobile-brand{
        display:flex; align-items:center; gap:12px;
        margin:-24px calc(-1 * clamp(18px,4vw,56px)) 26px;
        padding:calc(16px + env(safe-area-inset-top,0px)) clamp(18px,4vw,56px) 16px;
        background:var(--navy); color:#fff; border-bottom:4px solid var(--crimson);
      }
      .mobile-brand img{ width:48px; height:48px; object-fit:contain; }
      .mobile-brand strong{ display:block; font-family:var(--font-head); font-size:1rem; line-height:1.2; }
      .mobile-brand small{ color:#C9D3DE; font-size:.78rem; }
      .panel{ padding-top:24px; }

      /* the three steps move into the page on small screens */
      .steps-inline{ display:grid; }
    }
    @media (max-width:520px){
      .role{ flex-direction:column; gap:4px; font-size:.82rem; min-height:58px; }
      .checklist li{ flex-wrap:wrap; }
      .checklist li small{ margin-left:34px; padding-left:0; }
    }
    @media (min-width:901px){ .steps-inline{ display:none; } }
    @media (prefers-reduced-motion:reduce){ *{ animation:none !important; transition-duration:.01ms !important; } }

    /* Compact "how it works" shown on small screens (the left panel is hidden there) */
    .steps-inline{ gap:10px; margin-bottom:28px; counter-reset:s; }
    .steps-inline li{ display:flex; gap:12px; align-items:flex-start; padding:12px 14px; border:1px solid var(--line); border-radius:12px; counter-increment:s; font-size:.92rem; }
    .steps-inline li::before{ content:counter(s); flex:none; display:grid; place-items:center; width:26px; height:26px; border-radius:50%; background:var(--navy); color:#fff; font:700 .8rem var(--font-body); }
    .steps-inline b{ display:block; color:var(--navy); }
    .steps-inline span{ color:var(--muted); }
  </style>
</head>
<body>

<div class="shell">

  {{-- ============ LEFT: HOW IT WORKS (desktop) ============ --}}
  <aside class="brand">
    <img class="ghost" src="https://i.imgur.com/hVYde0j.png" alt="">

    <div class="brand-top">
      <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest">
      <span>God’s Wisdom International<br>Secondary School</span>
    </div>

    <div class="brand-main">
      <h1>The school sets up your account for you.</h1>
      <p>You don’t need to register yourself. The administration creates every student, parent and staff account.</p>

      <ol class="steps" aria-label="How it works">
        <li><div><b>Contact the school</b><span>Send your details through the contact page, or visit the school office.</span></div></li>
        <li><div><b>We create your account</b><span>The administration checks your details and sets up your portal access.</span></div></li>
        <li><div><b>Check your email</b><span>Your login details are sent to the email address you gave us.</span></div></li>
      </ol>
    </div>

    <div class="brand-foot">In God We Trust</div>
  </aside>

  {{-- ============ RIGHT: WHAT TO SEND ============ --}}
  <main class="panel">
    <div class="panel-inner">

      <div class="mobile-brand">
        <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest">
        <div>
          <strong>God’s Wisdom International Secondary School</strong>
          <small>In God We Trust</small>
        </div>
      </div>

      <h2>Get your portal account</h2>
      <p class="lead">Tell the school who you are and how to reach you. We’ll create your account and email your login details.</p>

      <div class="notice" role="note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
        <span><strong>No sign-up needed.</strong> Student, parent and staff accounts are all created by the school administration.</span>
      </div>

      {{-- Same three steps for small screens --}}
      <ol class="steps-inline" aria-label="How it works">
        <li><div><b>Contact the school</b><span>Send your details through the contact page.</span></div></li>
        <li><div><b>We create your account</b><span>The administration sets up your portal access.</span></div></li>
        <li><div><b>Check your email</b><span>Your login details arrive at the address you gave us.</span></div></li>
      </ol>

      {{-- Role tabs --}}
      <div class="roles" role="tablist" aria-label="Who is the account for?">
        <button type="button" class="role" role="tab" id="tab-student" aria-controls="panel-student" data-role-tab="student" aria-selected="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2.5 9 2.5 12 0v-5"/></svg>
          Student
        </button>
        <button type="button" class="role" role="tab" id="tab-parent" aria-controls="panel-parent" data-role-tab="parent" aria-selected="false" tabindex="-1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="7" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><circle cx="17.5" cy="9.5" r="2.5"/><path d="M17.5 14c2.4 0 4 1.7 4 4.5"/></svg>
          Parent
        </button>
        <button type="button" class="role" role="tab" id="tab-staff" aria-controls="panel-staff" data-role-tab="staff" aria-selected="false" tabindex="-1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2V5z"/><path d="M4 19a2 2 0 0 0 2 2h13"/><path d="M9 8h6"/></svg>
          Staff
        </button>
      </div>

      {{-- ===== Student ===== --}}
      <section class="role-panel" id="panel-student" role="tabpanel" aria-labelledby="tab-student" data-role-panel="student"
               data-intro="Hello, please create a GWISS Portal account for a student. The details are below.">
        <h3>For a student</h3>
        <p class="sub">A parent or guardian can send these on the student’s behalf.</p>
        <ul class="checklist">
          <li data-field="Student's full name">Student’s full name</li>
          <li data-field="Date of birth">Date of birth</li>
          <li data-field="Gender">Gender</li>
          <li data-field="Class (JSS 1–SSS 3)">Class <small>JSS 1 to SSS 3</small></li>
          <li data-field="Parent/guardian name">Parent or guardian’s name</li>
          <li data-field="Parent/guardian phone number">Parent or guardian’s phone number</li>
          <li data-field="Email address for login details">Email address for the login details</li>
        </ul>
      </section>

      {{-- ===== Parent ===== --}}
      <section class="role-panel" id="panel-parent" role="tabpanel" aria-labelledby="tab-parent" data-role-panel="parent" hidden
               data-intro="Hello, please create a GWISS Portal account for a parent. The details are below.">
        <h3>For a parent or guardian</h3>
        <p class="sub">Your account lets you follow your child’s progress once it is linked to their record.</p>
        <ul class="checklist">
          <li data-field="My full name">Your full name</li>
          <li data-field="Phone number">Your phone number</li>
          <li data-field="Email address for login details">Email address for the login details</li>
          <li data-field="Relationship to the student (father, mother, guardian)">Relationship to the student <small>Father, mother, guardian</small></li>
          <li data-field="Child's full name">Your child’s full name</li>
          <li data-field="Child's class">Your child’s class</li>
          <li class="opt" data-field="Admission number (if known)">Admission number <small>If you have it</small></li>
        </ul>
      </section>

      {{-- ===== Staff ===== --}}
      <section class="role-panel" id="panel-staff" role="tabpanel" aria-labelledby="tab-staff" data-role-panel="staff" hidden
               data-intro="Hello, please create a GWISS Portal account for a member of staff. The details are below.">
        <h3>For a member of staff</h3>
        <p class="sub">The administration will give you the access that matches your role.</p>
        <ul class="checklist">
          <li data-field="Full name">Full name</li>
          <li data-field="Phone number">Phone number</li>
          <li data-field="Email address for login details">Email address for the login details</li>
          <li data-field="Position / role">Position or role</li>
          <li data-field="Department">Department</li>
          <li class="opt" data-field="Staff number (if issued)">Staff number <small>If issued</small></li>
        </ul>
      </section>

      {{-- Ready-to-paste message (needs JS; hidden otherwise) --}}
      <div class="tpl" id="tpl" hidden>
        <div class="tpl-head">
          <b>Message you can paste into the contact form</b>
          <button type="button" class="tpl-copy" id="tplCopy">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
            <span>Copy message</span>
          </button>
        </div>
        <pre class="tpl-body" id="tplBody"></pre>
        <div class="tpl-status" id="tplStatus" role="status" aria-live="polite"></div>
      </div>

      <div class="actions">
        <a class="btn btn-primary" href="{{ route('contact') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
          Contact the school
        </a>
        <a class="btn btn-line" href="/students/portal#login">I already have login details</a>
      </div>

      <p class="fine"><strong>Keep your password private.</strong> The school will never ask you for it. If you received login details but they don’t work, contact the school and we’ll reset them.</p>
    </div>
  </main>
</div>

<script>
(function () {
  'use strict';

  const tabs   = [...document.querySelectorAll('[data-role-tab]')];
  const panels = [...document.querySelectorAll('[data-role-panel]')];
  const tpl    = document.getElementById('tpl');
  const body   = document.getElementById('tplBody');
  const status = document.getElementById('tplStatus');
  const copyBtn = document.getElementById('tplCopy');
  const valid  = tabs.map((t) => t.dataset.roleTab);

  function buildMessage(panel) {
    const lines = [...panel.querySelectorAll('[data-field]')].map((li) => li.dataset.field + ': ');
    return panel.dataset.intro + '\n\n' + lines.join('\n') + '\n\nThank you.';
  }

  function setRole(role, focus) {
    if (!valid.includes(role)) role = 'student';
    tabs.forEach((t) => {
      const on = t.dataset.roleTab === role;
      t.setAttribute('aria-selected', String(on));
      t.tabIndex = on ? 0 : -1;
      if (on && focus) t.focus();
    });
    panels.forEach((p) => {
      const on = p.dataset.rolePanel === role;
      p.hidden = !on;
      if (on) {
        p.classList.remove('is-animating'); void p.offsetWidth; p.classList.add('is-animating');
        body.textContent = buildMessage(p);
      }
    });
    status.textContent = '';
    tpl.hidden = false;
    history.replaceState(null, '', '#' + role);
  }

  tabs.forEach((t, i) => {
    t.addEventListener('click', () => setRole(t.dataset.roleTab));
    t.addEventListener('keydown', (e) => {   // arrow-key navigation for tabs
      let n = null;
      if (e.key === 'ArrowRight') n = (i + 1) % tabs.length;
      if (e.key === 'ArrowLeft')  n = (i - 1 + tabs.length) % tabs.length;
      if (n !== null) { e.preventDefault(); setRole(tabs[n].dataset.roleTab, true); }
    });
  });

  copyBtn.addEventListener('click', async () => {
    const text = body.textContent;
    try {
      await navigator.clipboard.writeText(text);
    } catch (err) {
      const ta = document.createElement('textarea');
      ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
      document.body.appendChild(ta); ta.select();
      try { document.execCommand('copy'); } catch (e2) { /* ignore */ }
      ta.remove();
    }
    status.textContent = 'Copied. Paste it into the message box on the contact page, then fill in your details.';
  });

  // Deep link: /register#parent or ?role=parent
  const fromUrl = (location.hash.replace('#', '') || new URLSearchParams(location.search).get('role') || '').toLowerCase();
  setRole(valid.includes(fromUrl) ? fromUrl : 'student');
})();
</script>
</body>
</html>