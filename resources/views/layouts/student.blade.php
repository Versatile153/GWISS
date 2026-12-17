<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#062F52">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') | GWISS Student</title>
<link rel="icon" href="https://i.imgur.com/hVYde0j.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>
  (function(){
    var d = document.documentElement;
    try{
      var t = localStorage.getItem('gwiss_theme') || 'auto';
      var dark = t === 'dark' || (t === 'auto' && matchMedia('(prefers-color-scheme:dark)').matches);
      d.setAttribute('data-theme', dark ? 'dark' : 'light');
      if (!sessionStorage.getItem('gwiss_splash')) { d.setAttribute('data-splash', ''); sessionStorage.setItem('gwiss_splash', '1'); }
    }catch(e){}
  })();
</script>
<style>
/* Layers: page styles pushed from child views are unlayered, so they always win over these. */
@layer reset, tokens, shell, components;

/* ============================== TOKENS ============================== */
@layer tokens {
  :root {
    /* Crest palette */
    --navy: #062F52; --navy-deep: #041E36; --navy-soft: #0B4170;
    --crimson: #9B0F17; --crimson-deep: #7A0A10; --crimson-bright: #E04A55;
    --silver: #B9BEC8; --flame: #F28A2E; --flame-hot: #D92B2B;
    --grad-flame: linear-gradient(180deg, var(--flame), var(--flame-hot));

    /* Legacy names so existing student pages keep working */
    --brand-navy: var(--navy); --brand-navy-deep: var(--navy-deep); --brand-navy-soft: var(--navy-soft);
    --brand-crimson: var(--crimson); --brand-royal: var(--navy-soft); --brand-royal-light: #3B7DB5;
    --brand-gold: var(--flame); --brand-gold-light: #F8B26A; --brand-gold-deep: #B85A12;
    --brand-cream: #F4F6FA; --brand-parchment: #E9EDF4;
    --grad-gold: var(--grad-flame);

    --bg: #F3F5F9; --bg-tint: #E9EDF4; --card: #fff;
    --ink: var(--navy); --ink-soft: #33445C; --muted: #667489;
    --accent: var(--crimson);
    --line: rgb(6 47 82 / .10); --line-strong: rgb(6 47 82 / .20);

    --side: 264px; --top: 64px; --tabs: 62px; --r: 16px; --r-sm: 12px;
    --ease: cubic-bezier(.22,.61,.36,1); --spring: cubic-bezier(.34,1.56,.64,1);
    --head: 'Cormorant Garamond', Georgia, serif; --body: 'Inter', system-ui, sans-serif;
    --shadow-sm: 0 1px 2px rgb(6 47 82 / .05), 0 2px 8px -4px rgb(6 47 82 / .08);
    --shadow-md: 0 4px 12px -6px rgb(6 47 82 / .12), 0 12px 32px -16px rgb(6 47 82 / .18);
    --shadow-lg: 0 16px 40px -20px rgb(6 47 82 / .3);
    --sat: env(safe-area-inset-top, 0px); --sab: env(safe-area-inset-bottom, 0px);
    color-scheme: light;
  }
  [data-theme="dark"] {
    --bg: #04121F; --bg-tint: #0A1D31; --card: #0C2238;
    --ink: #EAF1F9; --ink-soft: #B7C5D8; --muted: #8497AF;
    --accent: var(--crimson-bright);
    --line: rgb(255 255 255 / .09); --line-strong: rgb(255 255 255 / .18);
    --brand-navy: #0B2A47; --brand-navy-deep: #031019;
    --brand-cream: #EAF1F9; --brand-parchment: #12304D;
    color-scheme: dark;
  }
}

/* ============================== RESET ============================== */
@layer reset {
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
  html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; }
  body { background: var(--bg); color: var(--ink); font: 15px/1.6 var(--body); -webkit-font-smoothing: antialiased; overflow-x: clip; transition: background .3s, color .3s; }
  body.nav-open { overflow: hidden; }
  a { color: inherit; }
  button { font: inherit; cursor: pointer; border: 0; background: none; color: inherit; }
  img { max-inline-size: 100%; display: block; }
  svg.i { inline-size: 1em; block-size: 1em; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex: none; }
  :focus-visible { outline: 2px solid var(--flame); outline-offset: 3px; border-radius: 8px; }
  * { scrollbar-width: thin; scrollbar-color: var(--line-strong) transparent; }
}

/* ============================== SHELL ============================== */
@layer shell {
  .skip { position: absolute; inset-inline-start: 12px; inset-block-start: -60px; z-index: 100; padding: 10px 16px; border-radius: 10px; background: var(--crimson); color: #fff; font-weight: 600; text-decoration: none; }
  .skip:focus { inset-block-start: 12px; }

  /* Splash: first visit of a session only */
  #preloader { display: none; position: fixed; inset: 0; z-index: 9999; place-items: center; background: radial-gradient(circle at 50% 40%, var(--navy-soft), var(--navy-deep) 75%); transition: opacity .4s var(--ease), visibility .4s; }
  [data-splash] #preloader { display: grid; }
  #preloader.done { opacity: 0; visibility: hidden; }
  .pl-box { text-align: center; color: #fff; padding: 24px; }
  .pl-box img { inline-size: 96px; margin: 0 auto 16px; animation: plPulse 1.8s ease-in-out infinite; }
  .pl-box h2 { font-family: var(--head); font-size: 1.35rem; font-weight: 700; }
  .pl-box p { font-size: .8rem; color: var(--silver); }
  .pl-bar { inline-size: 150px; block-size: 3px; border-radius: 3px; background: rgb(255 255 255 / .12); margin: 18px auto 0; overflow: hidden; position: relative; }
  .pl-bar i { position: absolute; inset-block: 0; inline-size: 35%; background: var(--grad-flame); border-radius: 3px; animation: plSlide 1.2s ease-in-out infinite; }
  @keyframes plPulse { 50% { transform: scale(.95); opacity: .9; } }
  @keyframes plSlide { from { transform: translateX(-120%); } to { transform: translateX(420%); } }

  /* App grid: sidebar column + content column */
  .app { display: grid; grid-template-columns: var(--side) minmax(0, 1fr); min-block-size: 100dvh; }

  .side { position: sticky; inset-block-start: 0; block-size: 100dvh; display: flex; flex-direction: column; padding-block-start: var(--sat); background: var(--navy-deep); color: #D9E2EE; z-index: 60; border-inline-end: 1px solid rgb(255 255 255 / .06); transition: transform .3s var(--ease); }
  .brand { display: flex; align-items: center; gap: 12px; padding: 18px; text-decoration: none; color: #fff; border-block-end: 1px solid rgb(255 255 255 / .08); }
  .brand img { inline-size: 46px; block-size: 46px; flex: none; }
  .brand div { flex: 1; min-inline-size: 0; }
  .brand b { display: block; font-family: var(--head); font-size: 1.3rem; line-height: 1.05; font-weight: 700; }
  .brand span { font-size: .75rem; color: var(--silver); }
  .close { display: none; inline-size: 40px; block-size: 40px; place-items: center; border-radius: 10px; border: 1px solid rgb(255 255 255 / .18); font-size: 20px; color: #fff; }
  .nav { flex: 1; overflow-y: auto; overscroll-behavior: contain; padding: 6px 12px 20px; }
  .grp { font-size: .75rem; font-weight: 600; color: var(--silver); opacity: .8; padding: 18px 10px 6px; }
  .nav a { position: relative; display: flex; align-items: center; gap: 12px; min-block-size: 42px; padding: 9px 12px; margin-block-end: 2px; border-radius: 10px; color: #D9E2EE; text-decoration: none; font-size: .9rem; font-weight: 500; transition: background .2s, color .2s; }
  .nav a svg { font-size: 17px; color: var(--silver); transition: color .2s; }
  .nav a:hover { background: rgb(255 255 255 / .07); color: #fff; }
  .nav a[aria-current="page"] { background: rgb(255 255 255 / .1); color: #fff; }
  .nav a[aria-current="page"] svg { color: var(--flame); }
  /* The one signature accent: the crest's flame, as the active marker */
  .nav a[aria-current="page"]::before { content: ''; position: absolute; inset-inline-start: -12px; inset-block: 9px; inline-size: 4px; border-radius: 0 4px 4px 0; background: var(--grad-flame); }
  .badge { margin-inline-start: auto; min-inline-size: 22px; padding: 2px 8px; border-radius: 999px; background: var(--crimson-bright); color: #fff; font-size: .7rem; font-weight: 700; text-align: center; }
  .badge.info { background: var(--navy-soft); }
  .side-foot { padding: 14px 20px calc(14px + var(--sab)); border-block-start: 1px solid rgb(255 255 255 / .08); text-align: center; }
  .side-foot em { display: block; font: 600 1rem var(--head); font-style: normal; color: #fff; }
  .side-foot small { font-size: .7rem; color: var(--silver); opacity: .7; }
  .overlay { position: fixed; inset: 0; z-index: 55; background: rgb(3 8 18 / .65); backdrop-filter: blur(3px); opacity: 0; pointer-events: none; transition: opacity .3s; }
  body.nav-open .overlay { opacity: 1; pointer-events: auto; }

  .main { display: flex; flex-direction: column; min-inline-size: 0; min-block-size: 100dvh; }
  .top { position: sticky; inset-block-start: 0; z-index: 40; block-size: calc(var(--top) + var(--sat)); padding: var(--sat) clamp(16px, 3vw, 36px) 0; display: flex; align-items: center; gap: 10px; background: color-mix(in srgb, var(--card) 85%, transparent); backdrop-filter: blur(16px) saturate(160%); border-block-end: 1px solid var(--line); }
  .icon-btn { position: relative; inline-size: 42px; block-size: 42px; display: grid; place-items: center; flex: none; border-radius: 12px; border: 1px solid var(--line); background: var(--card); color: var(--ink); font-size: 19px; transition: border-color .2s, color .2s; }
  .icon-btn:hover { border-color: var(--accent); color: var(--accent); }
  .icon-btn .n { position: absolute; inset-block-start: -5px; inset-inline-end: -5px; min-inline-size: 18px; block-size: 18px; padding: 0 5px; border-radius: 999px; background: var(--crimson); color: #fff; font-size: .65rem; font-weight: 700; line-height: 18px; text-align: center; border: 2px solid var(--card); box-sizing: content-box; }
  .burger, .top-brand { display: none; }
  .top-brand img { inline-size: 36px; block-size: 36px; }
  .search { position: relative; flex: 1; max-inline-size: 440px; display: flex; align-items: center; }
  .search > svg { position: absolute; inset-inline-start: 14px; color: var(--muted); font-size: 16px; pointer-events: none; }
  .search input { inline-size: 100%; block-size: 42px; padding: 0 44px 0 42px; border-radius: 12px; border: 1px solid var(--line); background: var(--bg-tint); color: var(--ink); font: inherit; font-size: .92rem; outline: 0; transition: border-color .2s, background .2s, box-shadow .2s; }
  .search input:focus { border-color: var(--accent); background: var(--card); box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent) 16%, transparent); }
  .search kbd { position: absolute; inset-inline-end: 10px; padding: 1px 7px; border-radius: 6px; border: 1px solid var(--line-strong); font: 600 .72rem var(--body); color: var(--muted); pointer-events: none; }
  .sp { flex: 1; }
  .chip { display: inline-flex; align-items: center; gap: 8px; block-size: 42px; padding: 0 14px; border-radius: 12px; border: 1px solid var(--line); background: var(--bg-tint); font-size: .8rem; font-weight: 600; white-space: nowrap; }
  .chip svg { color: var(--accent); }
  .chip small { font-weight: 500; font-size: inherit; color: var(--muted); padding-inline-start: 8px; border-inline-start: 1px solid var(--line-strong); }

  .user { position: relative; }
  .user-btn { display: flex; align-items: center; gap: 10px; block-size: 46px; padding: 0 10px 0 4px; border-radius: 14px; border: 1px solid var(--line); background: var(--card); transition: border-color .2s, box-shadow .2s; }
  .user-btn:hover { border-color: var(--line-strong); box-shadow: var(--shadow-sm); }
  .avatar { inline-size: 38px; block-size: 38px; display: grid; place-items: center; border-radius: 50%; background: var(--navy); color: #fff; font-weight: 700; font-size: .82rem; border: 2px solid var(--crimson); }
  .user-btn .who { text-align: start; line-height: 1.2; }
  .user-btn .who b { display: block; max-inline-size: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: .86rem; }
  .user-btn .who span { font-size: .74rem; color: var(--muted); }
  .menu { display: none; position: absolute; inset-inline-end: 0; inset-block-start: calc(100% + 8px); min-inline-size: 230px; padding: 6px; border-radius: 14px; border: 1px solid var(--line); background: var(--card); box-shadow: var(--shadow-lg); z-index: 70; }
  .menu.show { display: block; animation: menuIn .2s var(--spring); }
  @keyframes menuIn { from { opacity: 0; transform: translateY(-6px) scale(.98); } }
  .menu a, .menu button { display: flex; align-items: center; gap: 10px; inline-size: 100%; min-block-size: 44px; padding: 10px 12px; border-radius: 10px; font-size: .9rem; text-decoration: none; text-align: start; }
  .menu a:hover, .menu button:hover { background: var(--bg-tint); }
  .menu .danger { color: var(--accent); }
  .menu hr { border: 0; border-block-start: 1px solid var(--line); margin: 6px 0; }

  .page { flex: 1; inline-size: 100%; max-inline-size: 1440px; margin-inline: auto; padding: 28px clamp(16px, 3vw, 36px) 40px; }
  .page-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px; margin-block-end: 24px; }
  .page-head h1 { font: 700 clamp(1.8rem, 4vw, 2.4rem)/1.1 var(--head); letter-spacing: -.015em; text-wrap: balance; }
  .page-head p { margin-block-start: 6px; color: var(--muted); font-size: .92rem; }
  .page-head > div:last-child { display: flex; flex-wrap: wrap; gap: 10px; }
  .foot { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 6px 14px; padding: 20px clamp(16px, 3vw, 36px); border-block-start: 1px solid var(--line); font-size: .8rem; color: var(--muted); }

  /* Mobile bottom tab bar */
  .tabbar { display: none; }
  @media (max-width: 1024px) {
    .app { grid-template-columns: minmax(0, 1fr); }
    .side { position: fixed; inset-block: 0; inset-inline-start: 0; inline-size: min(86vw, 320px); transform: translateX(-102%); box-shadow: 20px 0 60px -20px rgb(0 0 0 / .6); }
    body.nav-open .side { transform: none; }
    .close, .burger { display: grid; }
    .chip { display: none; }
  }
  @media (max-width: 720px) {
    .top-brand { display: block; }
    .search, .user-btn .who, .user-btn > svg { display: none; }
    .user-btn { inline-size: 42px; block-size: 42px; padding: 0 3px; border-radius: 50%; }
    .avatar { inline-size: 34px; block-size: 34px; }
    .page { padding: 18px 14px calc(var(--tabs) + var(--sab) + 24px); }
    .menu { position: fixed; inset-inline: 12px; inset-block-start: calc(var(--top) + var(--sat) + 6px); min-inline-size: 0; }
    .tabbar { position: fixed; inset-inline: 0; inset-block-end: 0; z-index: 45; display: grid; grid-template-columns: repeat(5, 1fr); padding-block-end: var(--sab); background: color-mix(in srgb, var(--card) 92%, transparent); backdrop-filter: blur(16px); border-block-start: 1px solid var(--line); }
    .tabbar a, .tabbar button { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; block-size: var(--tabs); font-size: .68rem; font-weight: 500; color: var(--muted); text-decoration: none; }
    .tabbar svg { font-size: 20px; }
    .tabbar [aria-current="page"] { color: var(--accent); font-weight: 600; }
    .tabbar [aria-current="page"]::before { content: ''; position: absolute; inset-block-start: 0; inline-size: 28px; block-size: 3px; border-radius: 0 0 3px 3px; background: var(--grad-flame); }
    .tabbar .n { position: absolute; inset-block-start: 8px; inset-inline-start: calc(50% + 6px); min-inline-size: 16px; padding: 0 4px; border-radius: 999px; background: var(--crimson); color: #fff; font-size: .62rem; font-weight: 700; line-height: 16px; text-align: center; }
  }
}

/* ============================== COMPONENTS ============================== */
@layer components {
  .alert { display: flex; gap: 10px; padding: 14px 16px; margin-block-end: 18px; border-radius: 12px; font-size: .9rem; border: 1px solid; }
  .alert.ok  { color: #0F6B4B; background: color-mix(in srgb, #1F9D70 12%, var(--card)); border-color: color-mix(in srgb, #1F9D70 35%, transparent); }
  .alert.bad { color: var(--accent); background: color-mix(in srgb, var(--crimson) 10%, var(--card)); border-color: color-mix(in srgb, var(--crimson) 35%, transparent); }
  [data-theme="dark"] .alert.ok { color: #5FD3A5; }

  .card { background: var(--card); border: 1px solid var(--line); border-radius: var(--r); box-shadow: var(--shadow-sm); }
  .card-h { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 16px 22px; border-block-end: 1px solid var(--line); }
  .card-h h2 { font: 700 1.25rem var(--head); }
  .card-b { padding: 22px; }
  .grid { display: grid; gap: 18px; }
  .empty { text-align: center; padding: 40px 24px; color: var(--muted); font-size: .9rem; }
  .empty b { display: block; margin-block-end: 6px; color: var(--ink); font-size: .95rem; font-weight: 600; }

  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-block-size: 44px; padding: 10px 18px; border-radius: 12px; border: 1px solid transparent; font-weight: 600; font-size: .9rem; text-decoration: none; white-space: nowrap; transition: transform .15s, box-shadow .2s, background .2s; }
  .btn:hover { transform: translateY(-1px); }
  .btn-crimson { background: var(--crimson); color: #fff; box-shadow: 0 10px 24px -12px rgb(155 15 23 / .7); }
  .btn-crimson:hover { background: var(--crimson-deep); }
  .btn-navy, .btn-royal { background: var(--navy); color: #fff; }
  .btn-royal { background: linear-gradient(135deg, var(--navy-soft), #3B7DB5); }
  .btn-gold { background: var(--flame); color: var(--navy-deep); box-shadow: 0 10px 24px -12px rgb(242 138 46 / .7); }
  .btn-gold:hover { background: var(--brand-gold-light); }
  .btn-ghost, .btn-light { background: var(--card); border-color: var(--line); color: var(--ink); }
  .btn-ghost:hover, .btn-light:hover { background: var(--bg-tint); }

  @media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; scroll-behavior: auto !important; }
  }
}
</style>
@stack('styles')
</head>
<body>

@php
  $user = auth()->user();
  $student = $user->student ?? null;
  $initials = collect(explode(' ', trim($user->name ?? 'Student')))
    ->filter()->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->take(2)->implode('');
  $className = $student->class_level ?? 'Student';

  $hasSetting = class_exists(\App\Models\Setting::class);
  $academicSession = $hasSetting ? \App\Models\Setting::get('current_session', '2026/2027') : '2026/2027';
  $academicTerm    = $hasSetting ? \App\Models\Setting::get('current_term', 'First Term') : 'First Term';

  // Hybrid exams: published papers this student has not started yet
  try {
      $started = $user->hybridAttempts()->pluck('hybrid_exam_paper_id');
      $hybridOpenCount = \App\Models\HybridExamPaper::where('status', 'published')->whereNotIn('id', $started)->count();
  } catch (\Throwable $e) { $hybridOpenCount = 0; }

  // Set by View::composer in AppServiceProvider
  $unreadMsgs         = (int) ($unreadMessages ?? 0);
  $unreadNotes        = (int) ($unreadCount ?? 0);
  $pendingAssignments = (int) ($pendingAssignments ?? 0);   // was hard-coded to 2

  $fmt = fn (int $n) => $n > 99 ? '99+' : $n;
  $rp  = fn (string $name, string $fallback) => \Illuminate\Support\Facades\Route::has($name)
      ? ltrim(route($name, [], false), '/') : $fallback;

  // [label, icon, path, active pattern(s), badge]
  $nav = [
    'Overview' => [
      ['Dashboard', 'i-home', 'portal/student', 'portal/student'],
    ],
    'Academics' => [
      ['My Results',   'i-award',     'portal/student/results',      'portal/student/results*'],
      ['CBT Exams',    'i-clipboard', 'portal/student/exams',        'portal/student/exams*'],
      ['Hybrid Exams', 'i-hybrid',    $rp('hybrid.exams.index', 'hybrid/exams'), ['hybrid/exams*', 'hybrid/attempt*'], $hybridOpenCount],
     
      ['Timetable',    'i-cal',       'portal/student/timetable',    'portal/student/timetable*'],
      ['Assignments',  'i-clipboard', 'portal/student/assignments',  'portal/student/assignments*', $pendingAssignments],
      ['Attendance',   'i-check',     'portal/student/attendance',   'portal/student/attendance*'],
    ],
    'Learning' => [
      ['Library',       'i-book', 'portal/student/resources', 'portal/student/resources*'],
      ['Video Library', 'i-play', 'video-resources',          'video-resources*'],
    ],
    'Finance' => [
      ['School Fees',   'i-coin',    'portal/student/fees',          'portal/student/fees*'],
      ['Fee Structure', 'i-receipt', 'portal/student/fee-structure', 'portal/student/fee-structure*'],
    ],
    'Campus life' => [
      ['Tuckshop', 'i-bag', 'portal/student/tuckshop', 'portal/student/tuckshop*'],
    ],
    'Communication' => [
      ['Messages', 'i-message', 'messages', 'messages*', $unreadMsgs],
    ],
    'Account' => [
      ['Notifications', 'i-bell', 'portal/student/notifications', 'portal/student/notifications*'],
      ['My Profile',    'i-user', 'portal/student/profile',       'portal/student/profile*'],
    ],
  ];

  // Mobile bottom bar: the four places students go most
  $tabs = [
    ['Home',        'i-home',      'portal/student',             'portal/student'],
    ['Results',     'i-award',     'portal/student/results',     'portal/student/results*'],
    ['Assignments', 'i-clipboard', 'portal/student/assignments', 'portal/student/assignments*', $pendingAssignments],
    ['Messages',    'i-message',   'messages',                   'messages*', $unreadMsgs],
  ];
  $logoutUrl = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');
@endphp

<div id="preloader" role="status" aria-live="polite">
  <div class="pl-box">
    <img src="https://i.imgur.com/hVYde0j.png" alt="">
    <h2>GWISS Student</h2>
    <p>Learning portal</p>
    <div class="pl-bar"><i></i></div>
  </div>
</div>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-home" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></symbol>
  <symbol id="i-book" viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></symbol>
  <symbol id="i-play" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="3"/><polygon points="10 9 16 12 10 15 10 9"/></symbol>
  <symbol id="i-clipboard" viewBox="0 0 24 24"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/></symbol>
  <symbol id="i-award" viewBox="0 0 24 24"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></symbol>
  <symbol id="i-cal" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></symbol>
  <symbol id="i-coin" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9 10h4a2 2 0 1 1 0 4H9"/></symbol>
  <symbol id="i-receipt" viewBox="0 0 24 24"><path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M9 8h6M9 12h6"/></symbol>
  <symbol id="i-bag" viewBox="0 0 24 24"><path d="M5 8h14l-1 13H6z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/></symbol>
  <symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></symbol>
  <symbol id="i-x" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></symbol>
  <symbol id="i-down" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></symbol>
  <symbol id="i-out" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
  <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><line x1="12" y1="2" x2="12" y2="4"/><line x1="12" y1="20" x2="12" y2="22"/><line x1="4.93" y1="4.93" x2="6.34" y2="6.34"/><line x1="17.66" y1="17.66" x2="19.07" y2="19.07"/><line x1="2" y1="12" x2="4" y2="12"/><line x1="20" y1="12" x2="22" y2="12"/><line x1="4.93" y1="19.07" x2="6.34" y2="17.66"/><line x1="17.66" y1="6.34" x2="19.07" y2="4.93"/></symbol>
  <symbol id="i-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></symbol>
  <symbol id="i-message" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></symbol>
  <symbol id="i-hybrid" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4M7 9h4M7 12h7"/></symbol>
</svg>

<a href="#content" class="skip">Skip to content</a>

<div class="app">

  <aside class="side" id="side" aria-label="Student navigation">
    <div class="brand">
      <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest">
      <div><b>GWISS</b><span>Student portal</span></div>
      <button type="button" class="close" id="closeNav" aria-label="Close menu"><svg class="i"><use href="#i-x"/></svg></button>
    </div>
    <nav class="nav" aria-label="Main">
      @foreach ($nav as $group => $items)
        <div class="grp">{{ $group }}</div>
        @foreach ($items as $item)
          @php $on = request()->is(...(array) $item[3]); @endphp
          <a href="{{ url($item[2]) }}" @if ($on) aria-current="page" @endif>
            <svg class="i"><use href="#{{ $item[1] }}"/></svg>
            {{ $item[0] }}
            @if (!empty($item[4]))<span class="badge {{ $item[1] === 'i-message' ? '' : 'info' }}">{{ $fmt($item[4]) }}</span>@endif
          </a>
        @endforeach
      @endforeach
    </nav>
    <div class="side-foot"><em>In God We Trust</em><small>God's Wisdom International Secondary School</small></div>
  </aside>
  <div class="overlay" id="overlay"></div>

  <div class="main">
    <header class="top">
      <button type="button" class="icon-btn burger" id="burger" aria-label="Open menu" aria-controls="side" aria-expanded="false"><svg class="i"><use href="#i-menu"/></svg></button>
      <a href="{{ url('/portal/student') }}" class="top-brand" aria-label="Dashboard"><img src="https://i.imgur.com/hVYde0j.png" alt=""></a>

      <label class="search">
        <svg class="i"><use href="#i-search"/></svg>
        <input type="search" id="q" placeholder="Search results, exams, assignments, resources" aria-label="Search">
        <kbd aria-hidden="true">/</kbd>
      </label>

      <span class="sp"></span>

      <span class="chip"><svg class="i"><use href="#i-cal"/></svg>{{ $academicSession }}<small>{{ $academicTerm }}</small></span>

      <button type="button" class="icon-btn" id="themeBtn" aria-label="Toggle theme"><svg class="i" id="themeIcon"><use href="#i-moon"/></svg></button>

      <a href="{{ url('/messages') }}" class="icon-btn" aria-label="Messages{{ $unreadMsgs ? ', '.$unreadMsgs.' unread' : '' }}">
        <svg class="i"><use href="#i-message"/></svg>
        @if ($unreadMsgs > 0)<span class="n">{{ $fmt($unreadMsgs) }}</span>@endif
      </a>
      <a href="{{ url('/portal/student/notifications') }}" class="icon-btn" aria-label="Notifications{{ $unreadNotes ? ', '.$unreadNotes.' unread' : '' }}">
        <svg class="i"><use href="#i-bell"/></svg>
        @if ($unreadNotes > 0)<span class="n">{{ $fmt($unreadNotes) }}</span>@endif
      </a>

      <div class="user">
        <button type="button" class="user-btn" id="userBtn" aria-haspopup="true" aria-expanded="false" aria-controls="userMenu">
          <span class="avatar">{{ $initials }}</span>
          <span class="who"><b>{{ $user->name }}</b><span>{{ $className }}</span></span>
          <svg class="i"><use href="#i-down"/></svg>
        </button>
        <div class="menu" id="userMenu" role="menu">
          <a href="{{ url('/portal/student/profile') }}" role="menuitem"><svg class="i"><use href="#i-user"/></svg>My Profile</a>
          <a href="{{ url('/messages') }}" role="menuitem"><svg class="i"><use href="#i-message"/></svg>Messages</a>
          <a href="{{ url('/portal/student/notifications') }}" role="menuitem"><svg class="i"><use href="#i-bell"/></svg>Notifications</a>
          <hr>
          <form method="POST" action="{{ $logoutUrl }}">
            @csrf
            <button type="submit" class="danger" role="menuitem"><svg class="i"><use href="#i-out"/></svg>Log out</button>
          </form>
        </div>
      </div>
    </header>

    <main class="page" id="content" tabindex="-1">
      @if (session('status'))<div class="alert ok" role="status">{{ session('status') }}</div>@endif
      @if ($errors->any())
        <div class="alert bad" role="alert"><div><strong>Please fix:</strong>
          <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>
      @endif

      @unless (View::hasSection('hide_head'))
        <div class="page-head">
          <div>
            <h1>@yield('page_title', 'Dashboard')</h1>
            @hasSection('page_sub')<p>@yield('page_sub')</p>@endif
          </div>
          <div>@yield('page_actions')</div>
        </div>
      @endunless

      @yield('content')
    </main>

    <footer class="foot">
      <span>© {{ date('Y') }} God's Wisdom International Secondary School</span>
      <span>Powered by TEKTAWA Limited</span>
    </footer>
  </div>
</div>

<nav class="tabbar" aria-label="Quick links">
  @foreach ($tabs as $t)
    <a href="{{ url($t[2]) }}" @if (request()->is(...(array) $t[3])) aria-current="page" @endif>
      <svg class="i"><use href="#{{ $t[1] }}"/></svg>{{ $t[0] }}
      @if (!empty($t[4]))<span class="n">{{ $fmt($t[4]) }}</span>@endif
    </a>
  @endforeach
  <button type="button" id="tabMenu" aria-controls="side" aria-expanded="false"><svg class="i"><use href="#i-menu"/></svg>Menu</button>
</nav>

<script>
(function(){
  const $ = (s, r = document) => r.querySelector(s);
  const body = document.body, side = $('#side'), mq = matchMedia('(max-width:1024px)');
  const openers = [$('#burger'), $('#tabMenu')];

  /* ---------- Off-canvas nav (inert while hidden, Esc to close) ---------- */
  const syncSide = () => { side.inert = mq.matches && !body.classList.contains('nav-open'); };
  function setNav(on) {
    body.classList.toggle('nav-open', on);
    openers.forEach(b => b.setAttribute('aria-expanded', on));
    syncSide();
    if (on) $('#closeNav').focus(); else if (mq.matches) openers[0].focus();
  }
  openers.forEach(b => b.addEventListener('click', () => setNav(!body.classList.contains('nav-open'))));
  $('#closeNav').addEventListener('click', () => setNav(false));
  $('#overlay').addEventListener('click', () => setNav(false));
  mq.addEventListener('change', () => { body.classList.remove('nav-open'); syncSide(); });
  syncSide();

  /* ---------- User menu ---------- */
  const btn = $('#userBtn'), menu = $('#userMenu');
  const setMenu = on => { menu.classList.toggle('show', on); btn.setAttribute('aria-expanded', on); };
  btn.addEventListener('click', e => { e.stopPropagation(); setMenu(!menu.classList.contains('show')); });
  document.addEventListener('click', e => { if (!menu.contains(e.target)) setMenu(false); });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { setMenu(false); if (body.classList.contains('nav-open')) setNav(false); }
    if (e.key === '/' && !/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName) && !document.activeElement.isContentEditable) {
      e.preventDefault(); $('#q').focus();
    }
  });

  /* ---------- Theme (only saved when the student chooses; 'auto' stays auto until then) ---------- */
  const root = document.documentElement, icon = $('#themeIcon');
  const paint = () => {
    const dark = root.getAttribute('data-theme') === 'dark';
    icon.innerHTML = '<use href="#i-' + (dark ? 'sun' : 'moon') + '"/>';
    $('meta[name="theme-color"]').setAttribute('content', dark ? '#031019' : '#062F52');
  };
  $('#themeBtn').addEventListener('click', () => {
    const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('gwiss_theme', next); } catch (e) {}
    paint();
  });
  paint();

  /* ---------- Splash ---------- */
  const pl = $('#preloader'), hide = () => pl.classList.add('done');
  if (root.hasAttribute('data-splash')) {
    document.readyState === 'complete' ? hide() : addEventListener('load', hide);
    setTimeout(hide, 4000);
  }
})();
</script>
@stack('scripts')
</body>
</html>