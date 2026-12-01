<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Exam')</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* ───────── Tokens ───────── */
    :root{
      --navy:#0A1F44; --navy-deep:#061530; --navy-soft:#16305f;
      --gold:#D4AF37; --gold-light:#F0D77A; --gold-deep:#8B6B12;
      --crimson:#9B1C2E; --crimson-deep:#7a1422;
      --green:#2F7D5B; --slate:#6B7690;
      --paper:#FBF8F1; --surface:#FFFFFF; --parchment:#F3ECDD;
      --fg:#0A1F44; --fg-muted:#55607a; --muted:#55607a;
      --line:rgba(10,31,68,.10); --line-strong:rgba(10,31,68,.18);
      --font-head:'Cormorant Garamond',Georgia,serif;
      --font-body:'Inter',system-ui,-apple-system,'Segoe UI',sans-serif;
      --r-sm:8px; --r-md:12px; --r-lg:18px;
      --shadow-lift:0 18px 40px -22px rgba(10,31,68,.35);
    }

    /* ───────── Base ───────── */
    *{box-sizing:border-box}
    html{-webkit-text-size-adjust:100%}
    body{margin:0;font-family:var(--font-body);background:var(--paper);color:var(--fg);line-height:1.5;-webkit-font-smoothing:antialiased}
    a{color:inherit}
    :focus-visible{outline:3px solid var(--gold);outline-offset:2px;border-radius:6px}
    .i{width:18px;height:18px;flex:none;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
    .sr-only{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}

    /* ───────── Buttons (shared) ───────── */
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:10px 20px;
      border-radius:999px;border:1.5px solid transparent;font:600 .88rem/1 var(--font-body);text-decoration:none;cursor:pointer;
      transition:background-color .18s,border-color .18s,color .18s}
    .btn-gold{background:var(--gold);color:var(--navy)}
    .btn-gold:hover{background:var(--gold-light)}
    .btn-navy{background:var(--navy);color:#fff}
    .btn-navy:hover{background:var(--navy-soft)}
    .btn-crimson{background:var(--crimson);color:#fff}
    .btn-crimson:hover{background:var(--crimson-deep)}
    .btn-ghost{background:transparent;color:var(--navy);border-color:var(--line-strong)}
    .btn-ghost:hover{border-color:var(--gold);background:#fff}
    .btn-sm{min-height:36px;padding:6px 14px;font-size:.8rem}

    /* ───────── Page shell (staff pages) ───────── */
    .hx-head{background:var(--navy);color:#fff;border-bottom:3px solid var(--gold)}
    .hx-head-in{max-width:1180px;margin:0 auto;padding:30px clamp(16px,3vw,32px);display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap}
    .hx-head h1{font-family:var(--font-head);font-size:clamp(1.8rem,3.4vw,2.5rem);line-height:1.1;font-weight:700;margin:0;letter-spacing:-.005em}
    .hx-head p{margin:8px 0 0;color:rgba(255,255,255,.72);font-size:.95rem;max-width:56ch}
    .hx-actions{display:flex;gap:10px;flex-wrap:wrap}
    .hx-head .btn-ghost{color:#fff;border-color:rgba(255,255,255,.32)}
    .hx-head .btn-ghost:hover{background:rgba(255,255,255,.1);border-color:var(--gold-light)}
    .hx-main{width:100%;max-width:1180px;margin:0 auto;padding:28px clamp(16px,3vw,32px) 56px}

    /* ───────── Panels & lists (staff pages) ───────── */
    .panel{background:var(--surface);border:1px solid var(--line);border-radius:var(--r-lg);overflow:hidden}
    .panel-h{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:18px 22px;border-bottom:1px solid var(--line)}
    .panel-h h2{margin:0;font-family:var(--font-head);font-size:1.4rem;font-weight:700;display:flex;align-items:center;gap:10px}
    .count{font:700 .74rem/1 var(--font-body);background:var(--crimson);color:#fff;border-radius:999px;padding:5px 9px}
    .count.quiet{background:var(--parchment);color:var(--navy)}
    .rows{list-style:none;margin:0;padding:0}
    .row{display:flex;align-items:center;gap:14px;padding:15px 22px;border-bottom:1px solid var(--line);text-decoration:none;color:inherit;transition:background-color .15s}
    .row:last-child{border-bottom:none}
    .row:hover{background:#fdfbf4}
    .row-body{flex:1;min-width:0}
    .row-title{display:block;font-weight:600;font-size:.94rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .row-meta{display:flex;flex-wrap:wrap;gap:2px 14px;margin-top:3px;font-size:.8rem;color:var(--muted)}
    .row-end{font-size:.8rem;color:var(--muted);white-space:nowrap}
    .avatar{width:38px;height:38px;border-radius:50%;background:var(--parchment);color:var(--gold-deep);display:grid;place-items:center;font:700 1.05rem/1 var(--font-head);flex:none}
    .qcount{font:700 1.15rem/1 var(--font-head);color:var(--navy);text-align:right}
    .qcount small{display:block;font:500 .68rem/1.3 var(--font-body);color:var(--muted)}

    .pill{display:inline-flex;align-items:center;gap:6px;font-weight:600}
    .pill::before{content:'';width:7px;height:7px;border-radius:50%;background:var(--slate)}
    .pill.st-draft::before{background:var(--slate)}
    .pill.st-published::before{background:var(--green)}
    .pill.st-closed::before{background:var(--crimson)}

    .empty{padding:40px 22px;text-align:center;color:var(--muted);font-size:.9rem}
    .empty b{display:block;font:700 1.25rem/1.2 var(--font-head);color:var(--navy);margin-bottom:6px}
    .empty .btn{margin-top:16px}

    /* ───────── Forms, alerts, tables (staff pages) ───────── */
    .field{margin-bottom:16px}
    .field label,.label{display:block;font-size:.84rem;font-weight:600;margin-bottom:6px}
    .hint{font-size:.78rem;color:var(--muted);margin-top:5px}
    .input,.select,.textarea{width:100%;padding:11px 14px;border:1.5px solid var(--line-strong);border-radius:var(--r-md);font:inherit;font-size:.94rem;background:#fff;color:var(--navy);transition:border-color .15s,box-shadow .15s}
    .textarea{line-height:1.6;resize:vertical}
    .input:focus,.select:focus,.textarea:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 4px rgba(212,175,55,.2)}
    .input.is-invalid,.select.is-invalid,.textarea.is-invalid{border-color:var(--crimson)}
    .field-err{color:var(--crimson);font-size:.8rem;margin-top:5px}
    .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    @media(max-width:560px){.grid-2{grid-template-columns:1fr}}
    .alert{padding:13px 18px;border-radius:var(--r-md);margin-bottom:20px;font-size:.9rem;border:1px solid}
    .alert-ok{background:#eaf5ef;color:#1d5c43;border-color:#bfe0cf}
    .alert-err{background:#fbeceb;color:#7a1422;border-color:#efc3c3}
    .alert-err ul{margin:6px 0 0;padding-left:18px}
    .tbl-wrap{overflow-x:auto}
    .tbl{width:100%;border-collapse:collapse;font-size:.9rem}
    .tbl th{text-align:left;padding:13px 20px;background:var(--parchment);font-size:.8rem;font-weight:700;color:var(--gold-deep);white-space:nowrap}
    .tbl td{padding:15px 20px;border-top:1px solid var(--line);vertical-align:middle}
    .tbl .t-title{font-weight:600;display:block}
    .tbl .t-sub{font-size:.8rem;color:var(--muted)}
    .tbl .t-end{text-align:right;white-space:nowrap}
    .tag{display:inline-block;background:var(--parchment);color:var(--navy);padding:3px 9px;border-radius:6px;font-size:.74rem;font-weight:700}
    .btn:disabled{opacity:.45;cursor:not-allowed}
    .btn-block{width:100%}
    .inline-form{display:inline}

    /* ───────── Exam shell (student CBT) ───────── */
    .ex-shell{min-height:100vh;display:flex;flex-direction:column}
    .ex-top{position:sticky;top:0;z-index:20;background:var(--navy);color:#fff;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;border-bottom:3px solid var(--gold)}
    .ex-top h1{font-family:var(--font-head);font-size:1.25rem;margin:0;font-weight:700}
    .ex-top .timer{font-family:var(--font-head);font-size:1.6rem;font-weight:700;font-variant-numeric:tabular-nums;color:var(--gold-light);
      background:rgba(212,175,55,.14);padding:6px 18px;border-radius:999px;border:1px solid rgba(212,175,55,.4)}
    .ex-top .timer.warn{color:#ffc9c9;border-color:#e06a6a;background:rgba(201,74,74,.2)}
    .ex-body{flex:1;display:grid;grid-template-columns:268px 1fr;min-height:0}
    @media(max-width:900px){.ex-body{grid-template-columns:1fr}.ex-nav{order:2;border-right:none;border-top:1px solid var(--line);max-height:200px}}
    .ex-nav{background:var(--surface);border-right:1px solid var(--line);padding:18px;overflow-y:auto}
    .ex-nav h4{margin:0 0 12px;font-size:.78rem;font-weight:700;letter-spacing:.04em;color:var(--gold-deep)}
    .ex-nav .grid{display:grid;grid-template-columns:repeat(5,1fr);gap:6px;margin-bottom:18px}
    .ex-nav .qbtn{aspect-ratio:1;border:1px solid var(--line-strong);background:#fff;border-radius:var(--r-sm);font:700 .82rem var(--font-body);
      color:var(--navy);cursor:pointer;position:relative;transition:border-color .15s,background-color .15s}
    .ex-nav .qbtn:hover{border-color:var(--gold)}
    .ex-nav .qbtn.answered{background:var(--navy);color:#fff;border-color:var(--navy)}
    .ex-nav .qbtn.current{border-color:var(--gold);box-shadow:0 0 0 3px rgba(212,175,55,.35)}
    .ex-nav .qbtn.flagged::after{content:'';position:absolute;top:4px;right:4px;width:7px;height:7px;border-radius:50%;background:var(--gold)}
    .ex-main{padding:28px clamp(16px,3vw,40px);overflow-y:auto}
    .ex-card{background:var(--surface);border-radius:var(--r-lg);border:1px solid var(--line);padding:clamp(20px,3vw,34px);box-shadow:var(--shadow-lift);max-width:860px}
    .ex-q{font-size:1.25rem;line-height:1.7;color:var(--navy);margin:0 0 24px;font-family:var(--font-head);font-weight:600}
    .ex-opt{display:flex;gap:12px;align-items:flex-start;padding:14px 16px;border:1.5px solid var(--line);border-radius:var(--r-md);margin-bottom:10px;cursor:pointer;transition:border-color .15s,background-color .15s}
    .ex-opt:hover{border-color:var(--gold);background:#fdfbf4}
    .ex-opt input{margin-top:4px;accent-color:var(--navy)}
    .ex-opt.picked,.ex-opt:has(input:checked){border-color:var(--gold);background:#fdfbf4;box-shadow:inset 3px 0 0 var(--gold)}
    .ex-opt:focus-within{outline:3px solid var(--gold);outline-offset:2px}
    .ex-textarea{width:100%;min-height:240px;padding:16px;border:1.5px solid var(--line-strong);border-radius:var(--r-md);font:inherit;font-size:1rem;line-height:1.75;resize:vertical;background:#fff;color:var(--navy)}
    .ex-textarea:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 4px rgba(212,175,55,.2)}
    .ex-toolbar{display:flex;gap:10px;flex-wrap:wrap;justify-content:space-between;align-items:center;margin-top:26px;padding-top:20px;border-top:1px solid var(--line)}
    .ex-btn{display:inline-flex;align-items:center;justify-content:center;padding:11px 22px;border-radius:999px;font:700 .88rem var(--font-body);border:1.5px solid transparent;cursor:pointer;min-height:44px;text-decoration:none;transition:background-color .15s,border-color .15s}
    .ex-btn-gold{background:var(--gold);color:var(--navy)} .ex-btn-gold:hover{background:var(--gold-light)}
    .ex-btn-navy{background:var(--navy);color:#fff} .ex-btn-navy:hover{background:var(--navy-soft)}
    .ex-btn-ghost{background:#fff;color:var(--navy);border-color:var(--line-strong)} .ex-btn-ghost:hover{border-color:var(--gold)}
    .ex-btn-flag{background:#fff8e1;color:var(--gold-deep);border-color:var(--gold)}
    .ex-progress{height:6px;background:rgba(10,31,68,.08);border-radius:99px;overflow:hidden;margin-bottom:18px}
    .ex-progress>div{height:100%;background:linear-gradient(90deg,var(--gold-light),var(--gold));transition:width .4s}
    .ex-saved{font-size:.78rem;color:var(--fg-muted)}
    .ex-meta{display:flex;gap:14px;flex-wrap:wrap;font-size:.82rem;color:var(--fg-muted);margin-bottom:18px}
    .ex-badge{background:var(--parchment);color:var(--navy);padding:4px 11px;border-radius:999px;font-weight:700;font-size:.74rem}
    .ex-warn{background:#fff4e5;color:#7a5a0e;border:1px solid var(--gold-light);padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:.88rem;display:none}
    .ex-warn.show{display:block}

    /* ───────── Prevent double-scroll on CBT page ───────── */
    body.exam-mode{overflow:hidden}
    body.exam-mode .ex-shell{height:100vh}
    body.exam-mode .ex-body{height:calc(100vh - 74px)} /* 74px ≈ topbar height */

    @media (prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}}
    @media print{.hx-head,.ex-top,.ex-nav,.ex-toolbar{display:none}}
  </style>
  @stack('styles')
</head>
<body class="@yield('body-class')">

{{-- Icon sprite (used by staff pages via <svg class="i"><use href="#i-name"/></svg>) --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="i-file" viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></symbol>
  <symbol id="i-hybrid" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4M7 9h4M7 12h7"/></symbol>
  <symbol id="i-edit" viewBox="0 0 24 24"><path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16z"/><path d="M13.5 6.5l4 4"/></symbol>
  <symbol id="i-check-c" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12.5 2.8 2.8L16 9.5"/></symbol>
  <symbol id="i-x" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6M15 9l-6 6"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
  <symbol id="i-pen" viewBox="0 0 24 24"><path d="M4 20l1-4L16 5a2.1 2.1 0 0 1 3 3L8 19z"/></symbol>
</svg>

<div class="ex-shell">
  {{-- If page_title is set (staff pages), wrap in the header/panel layout.
       The CBT take view MUST NOT define page_title so it gets the full-height shell. --}}
  @hasSection('page_title')
    <header class="hx-head">
      <div class="hx-head-in">
        <div>
          <h1>@yield('page_title')</h1>
          @hasSection('page_sub')<p>@yield('page_sub')</p>@endif
        </div>
        @hasSection('page_actions')<div class="hx-actions">@yield('page_actions')</div>@endif
      </div>
    </header>
    <main class="hx-main">@yield('content')</main>
  @else
    @yield('content')
  @endif
</div>

<script>
window.HYBRID = {
  csrf:      document.querySelector('meta[name="csrf-token"]').content,
  attemptId: {{ (int) trim($__env->yieldContent('attempt-id', 0)) }},
  remaining: {{ (int) trim($__env->yieldContent('remaining', 0)) }},
};
</script>
@stack('scripts')
</body>
</html>