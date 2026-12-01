<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0A1F44">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') · GWISS Student</title>
<link rel="icon" href="https://i.imgur.com/hVYde0j.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>
  (function(){
    try{
      var t = localStorage.getItem('gwiss_theme') || 'auto';
      var dark = t === 'dark' || (t === 'auto' && matchMedia('(prefers-color-scheme:dark)').matches);
      document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
    }catch(e){}
  })();
</script>
<style>
:root{
  --brand-navy:#0A1F44; --brand-navy-deep:#061530; --brand-navy-soft:#102a5c;
  --brand-gold:#C9A227; --brand-gold-light:#E8C766; --brand-gold-deep:#8B6B12;
  --brand-crimson:#8B1E2D; --brand-royal:#2C6E9B; --brand-royal-light:#4A96C9;
  --brand-cream:#F7F1E3; --brand-parchment:#F3ECDD;

  --bg:#F4EFE3; --bg-tint:#EDE6D4; --card:#FFFFFF;
  --ink:#0A1F44; --ink-soft:#33405A; --muted:#6B748A;
  --line:rgba(10,31,68,.10); --line-strong:rgba(10,31,68,.18);
  --side:264px; --top:66px; --r:18px; --r-sm:12px;
  --ease:cubic-bezier(.22,.61,.36,1); --spring:cubic-bezier(.34,1.56,.64,1);
  --head:'Cormorant Garamond',Georgia,serif;
  --body:'Inter',system-ui,sans-serif;
  --shadow-sm:0 1px 2px rgba(10,31,68,.05),0 2px 8px -4px rgba(10,31,68,.08);
  --shadow-md:0 4px 12px -6px rgba(10,31,68,.12),0 12px 32px -16px rgba(10,31,68,.18);
  --shadow-lg:0 16px 40px -20px rgba(10,31,68,.28);
  --grad-gold:linear-gradient(135deg,var(--brand-gold-light),var(--brand-gold) 55%,var(--brand-gold-deep));
  --grad-navy:linear-gradient(180deg,var(--brand-navy-deep),var(--brand-navy) 140%);
  --sat:env(safe-area-inset-top,0px); --sab:env(safe-area-inset-bottom,0px);
}
[data-theme="dark"]{
  --bg:#071228; --bg-tint:#0D1B36; --card:#0F1F3A;
  --ink:#EAF0FA; --ink-soft:#B8C4D9; --muted:#7C8AA5;
  --line:rgba(255,255,255,.09); --line-strong:rgba(255,255,255,.18);
  --brand-navy:#0D1F3F; --brand-navy-deep:#04101F;
}
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{
  background:var(--bg);color:var(--ink);font-family:var(--body);font-size:15px;line-height:1.6;
  -webkit-font-smoothing:antialiased;overflow-x:hidden;
  background-image:
    radial-gradient(circle at 10% 0%,rgba(44,110,155,.06) 0,transparent 42%),
    radial-gradient(circle at 90% 100%,rgba(201,162,39,.06) 0,transparent 42%);
  transition:background .35s,color .35s;
}
body.nav-open{overflow:hidden}
a{color:inherit}
button{font-family:inherit;cursor:pointer;border:0;background:none;color:inherit}
img{max-width:100%;display:block}
svg.i{width:1em;height:1em;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
:focus-visible{outline:2px solid var(--brand-gold);outline-offset:3px;border-radius:8px}

*{scrollbar-width:thin;scrollbar-color:rgba(10,31,68,.22) transparent}
*::-webkit-scrollbar{width:10px;height:10px}
*::-webkit-scrollbar-thumb{background:rgba(10,31,68,.22);border-radius:10px;border:2px solid transparent;background-clip:padding-box}
*::-webkit-scrollbar-thumb:hover{background:rgba(10,31,68,.42);background-clip:padding-box}

/* Preloader */
#preloader{position:fixed;inset:0;z-index:9999;display:grid;place-items:center;
  background:radial-gradient(circle at 50% 40%,var(--brand-navy-soft),var(--brand-navy-deep) 75%);
  transition:opacity .6s var(--ease),visibility .6s}
#preloader.done{opacity:0;visibility:hidden}
.pl-box{text-align:center;color:#fff;padding:24px}
.pl-mark{position:relative;width:130px;height:130px;margin:0 auto 22px;display:grid;place-items:center}
.pl-mark img{width:72%;animation:plPulse 2s ease-in-out infinite}
.pl-mark::before{content:'';position:absolute;inset:0;border-radius:50%;border:2px solid rgba(255,255,255,.1);border-top-color:var(--brand-royal);border-right-color:var(--brand-gold);animation:plSpin 1.3s linear infinite}
.pl-box h2{font-family:var(--head);font-size:1.35rem;font-weight:700;margin-bottom:4px}
.pl-box p{font-size:.72rem;letter-spacing:.28em;text-transform:uppercase;color:var(--brand-cream);opacity:.8}
.pl-bar{width:170px;height:3px;border-radius:3px;background:rgba(255,255,255,.1);margin:20px auto 0;overflow:hidden;position:relative}
.pl-bar i{position:absolute;height:100%;width:35%;background:var(--grad-gold);border-radius:3px;animation:plSlide 1.4s ease-in-out infinite}
@keyframes plSpin{to{transform:rotate(360deg)}}
@keyframes plPulse{50%{transform:scale(.94);opacity:.92}}
@keyframes plSlide{0%{transform:translateX(-120%)}100%{transform:translateX(420%)}}

/* Watermark */
.watermark{position:fixed;top:var(--top);right:0;bottom:0;left:var(--side);z-index:0;pointer-events:none;opacity:.045;
  background:url('https://i.imgur.com/hVYde0j.png') center / min(58vmin,560px) no-repeat;
  filter:grayscale(.4)}

/* Sidebar */
.side{position:fixed;inset:0 auto 0 0;width:var(--side);background:var(--grad-navy);color:var(--brand-cream);
  display:flex;flex-direction:column;z-index:60;transition:transform .32s var(--ease);padding-top:var(--sat);
  box-shadow:4px 0 24px -12px rgba(0,0,0,.35)}
.side::after{content:'';position:absolute;inset:0;pointer-events:none;
  background-image:
    radial-gradient(circle at 100% 0%,rgba(44,110,155,.14) 0,transparent 55%),
    radial-gradient(circle at 0% 100%,rgba(201,162,39,.10) 0,transparent 55%)}
.brand{display:flex;align-items:center;gap:12px;padding:20px 18px;border-bottom:1px solid rgba(201,162,39,.22);
  text-decoration:none;color:#fff;position:relative;z-index:1}
.brand img{width:46px;height:46px;flex:none}
.brand div{flex:1;min-width:0}
.brand b{display:block;font-family:var(--head);font-size:1.25rem;line-height:1.05;font-weight:700}
.brand span{font-size:.64rem;letter-spacing:.2em;text-transform:uppercase;color:var(--brand-gold-light);opacity:.9}
.close{display:none;width:40px;height:40px;border-radius:10px;border:1px solid rgba(201,162,39,.3);
  background:rgba(201,162,39,.10);color:var(--brand-gold-light);place-items:center;font-size:20px}
.nav{flex:1;overflow-y:auto;overscroll-behavior:contain;padding:8px 14px 20px;position:relative;z-index:1}
.grp{font-size:.66rem;font-weight:800;letter-spacing:.18em;text-transform:uppercase;
  color:var(--brand-gold-light);opacity:.7;padding:20px 10px 8px}
.nav a{display:flex;align-items:center;gap:12px;min-height:42px;padding:9px 12px;margin-bottom:2px;
  border-radius:11px;color:#d9dfea;text-decoration:none;font-size:.9rem;font-weight:500;
  position:relative;transition:background .2s,color .2s,transform .15s}
.nav a svg{font-size:17px;color:rgba(74,150,201,.85);transition:color .2s}
.nav a:hover{background:rgba(44,110,155,.16);color:#fff}
.nav a:hover svg{color:var(--brand-gold-light)}
.nav a.on{background:linear-gradient(90deg,rgba(44,110,155,.32),rgba(44,110,155,.06));color:#fff;
  box-shadow:inset 0 1px 0 rgba(44,110,155,.25)}
.nav a.on svg{color:var(--brand-gold)}
.nav a.on::before{content:'';position:absolute;left:-14px;top:9px;bottom:9px;width:4px;border-radius:0 4px 4px 0;
  background:linear-gradient(180deg,var(--brand-royal-light),var(--brand-gold));box-shadow:0 0 12px rgba(74,150,201,.6)}
.nav .badge{margin-left:auto;background:var(--brand-crimson);color:#fff;font-size:.68rem;font-weight:700;
  padding:2px 8px;border-radius:999px;min-width:22px;text-align:center}
.nav .badge.info{background:var(--brand-royal)}
.side-foot{padding:16px 20px calc(16px + var(--sab));border-top:1px solid rgba(201,162,39,.22);
  text-align:center;position:relative;z-index:1}
.side-foot em{display:block;font-family:var(--head);font-size:1rem;color:var(--brand-gold-light);
  letter-spacing:.04em;font-style:normal;font-weight:600}
.side-foot small{font-size:.66rem;color:rgba(247,241,227,.55)}
.overlay{position:fixed;inset:0;background:rgba(3,6,15,.65);backdrop-filter:blur(3px);z-index:55;
  opacity:0;pointer-events:none;transition:opacity .3s}
body.nav-open .overlay{opacity:1;pointer-events:auto}

/* Main */
.main{margin-left:var(--side);min-width:0;min-height:100vh;min-height:100dvh;
  display:flex;flex-direction:column;position:relative;z-index:1}
.top{position:sticky;top:0;z-index:40;height:calc(var(--top) + var(--sat));
  padding:var(--sat) clamp(16px,3vw,36px) 0;display:flex;align-items:center;gap:10px;
  background:color-mix(in srgb,var(--card) 82%,transparent);
  backdrop-filter:blur(16px) saturate(180%);
  border-bottom:1px solid var(--line)}
.icon-btn{width:42px;height:42px;border-radius:12px;border:1px solid var(--line);background:var(--card);
  color:var(--ink);display:grid;place-items:center;font-size:19px;position:relative;
  transition:border-color .2s,background .2s,transform .15s;flex:none}
.icon-btn:hover{border-color:var(--brand-royal);color:var(--brand-royal)}
.icon-btn:active{transform:scale(.96)}
.burger,.top-brand{display:none}
.top-brand img{width:36px;height:36px}
.search{flex:1;max-width:440px;position:relative;display:flex;align-items:center;gap:8px}
.search>svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:16px;pointer-events:none}
.search input{width:100%;height:42px;border-radius:12px;border:1px solid var(--line);background:var(--bg-tint);
  padding:0 14px 0 42px;font:inherit;font-size:.92rem;outline:0;color:var(--ink);
  transition:border-color .2s,background .2s,box-shadow .2s}
.search input:focus{border-color:var(--brand-royal);background:var(--card);box-shadow:0 0 0 4px rgba(44,110,155,.14)}
.sp{flex:1}
.chip{display:inline-flex;align-items:center;gap:8px;height:42px;padding:0 14px;border-radius:12px;
  background:var(--bg-tint);border:1px solid var(--line);font-size:.8rem;font-weight:600;color:var(--ink);white-space:nowrap}
.chip svg{color:var(--brand-gold-deep)}
.dot{position:absolute;top:10px;right:11px;width:8px;height:8px;border-radius:50%;
  background:var(--brand-crimson);border:2px solid var(--card);box-shadow:0 0 0 2px rgba(139,30,45,.2)}
.user{position:relative}
.user-btn{display:flex;align-items:center;gap:10px;height:46px;padding:0 10px 0 4px;
  border-radius:14px;border:1px solid var(--line);background:var(--card);color:var(--ink);
  transition:border-color .2s,box-shadow .2s}
.user-btn:hover{border-color:var(--line-strong);box-shadow:var(--shadow-sm)}
.avatar{width:38px;height:38px;border-radius:50%;
  background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft));
  color:var(--brand-gold-light);display:grid;place-items:center;font-weight:700;font-size:.82rem;
  border:2px solid var(--brand-gold);box-shadow:0 0 0 2px var(--card) inset}
.user-btn .who{text-align:left;line-height:1.2}
.user-btn .who b{display:block;font-size:.86rem;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.user-btn .who span{font-size:.72rem;color:var(--muted)}
.menu{position:absolute;right:0;top:calc(100% + 8px);min-width:230px;background:var(--card);
  border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow-lg);padding:6px;
  display:none;z-index:70;animation:menuIn .2s var(--spring)}
@keyframes menuIn{from{opacity:0;transform:translateY(-6px) scale(.98)}to{opacity:1;transform:none}}
.menu.show{display:block}
.menu a,.menu button{display:flex;align-items:center;gap:10px;width:100%;min-height:44px;
  padding:10px 12px;border-radius:10px;font-size:.9rem;text-decoration:none;color:var(--ink);text-align:left}
.menu a:hover,.menu button:hover{background:var(--bg-tint)}
.menu .danger{color:var(--brand-crimson)}
.menu hr{border:0;border-top:1px solid var(--line);margin:6px 0}

/* Page */
.page{padding:28px clamp(16px,3vw,36px) 40px;width:100%;max-width:1440px;flex:1;margin:0 auto;position:relative;z-index:1}
.page-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:24px}
.page-head h1{font-family:var(--head);font-size:clamp(1.8rem,4vw,2.4rem);line-height:1.1;
  color:var(--ink);letter-spacing:-.015em;font-weight:700}
.page-head p{color:var(--muted);font-size:.92rem;margin-top:6px}
.page-head>div:last-child{display:flex;gap:10px;flex-wrap:wrap}
.foot{padding:20px clamp(16px,3vw,36px);border-top:1px solid var(--line);font-size:.8rem;color:var(--muted);
  display:flex;justify-content:space-between;gap:6px 14px;flex-wrap:wrap;
  background:color-mix(in srgb,var(--card) 50%,transparent)}
.alert{display:flex;gap:10px;padding:14px 16px;border-radius:12px;margin-bottom:18px;font-size:.9rem;border:1px solid}
.alert.ok{background:#ecfdf5;border-color:#a7f3d0;color:#065f46}
.alert.bad{background:#fef2f2;border-color:#fecaca;color:#991b1b}

/* Cards */
.card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow-sm)}
.card-h{display:flex;justify-content:space-between;align-items:center;gap:10px;
  padding:18px 22px;border-bottom:1px solid var(--line)}
.card-h h2{font-family:var(--head);font-size:1.25rem;color:var(--ink);font-weight:700}
.card-b{padding:22px}
.grid{display:grid;gap:18px}
.empty{text-align:center;padding:40px 24px;color:var(--muted);font-size:.9rem}
.empty b{display:block;color:var(--ink);margin-bottom:6px;font-size:.95rem;font-weight:600}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;
  min-height:44px;padding:10px 18px;border-radius:12px;font-weight:600;font-size:.9rem;
  text-decoration:none;transition:transform .15s,box-shadow .2s,background .2s;
  white-space:nowrap;border:1px solid transparent}
.btn:hover{transform:translateY(-1px)}
.btn-royal{background:linear-gradient(135deg,var(--brand-royal),var(--brand-royal-light));color:#fff;
  box-shadow:0 10px 24px -12px rgba(44,110,155,.65)}
.btn-gold{background:var(--brand-gold);color:var(--brand-navy);box-shadow:0 10px 24px -12px rgba(201,162,39,.7)}
.btn-gold:hover{background:var(--brand-gold-light)}
.btn-ghost{background:var(--card);border-color:var(--line);color:var(--ink)}
.btn-ghost:hover{background:var(--bg-tint)}
.btn-navy{background:var(--brand-navy);color:#fff}

@media (max-width:1024px){
  .side{transform:translateX(-102%);width:min(86vw,320px);box-shadow:20px 0 60px -20px rgba(0,0,0,.6)}
  body.nav-open .side{transform:none}
  .close{display:grid}
  .main{margin-left:0}
  .watermark{left:0}
  .burger{display:grid}
  .chip{display:none}
}
@media (max-width:720px){
  :root{--top:62px}
  .top{gap:8px}
  .top-brand{display:block}
  .user-btn .who,.user-btn>svg{display:none}
  .user-btn{padding:0 3px;border-radius:50%;height:42px;width:42px}
  .avatar{width:34px;height:34px}
  .search{display:none}
  .page{padding:18px 14px calc(88px + var(--sab))}
  .menu{position:fixed;left:12px;right:12px;top:calc(var(--top) + var(--sat) + 6px);min-width:0}
}
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.01ms!important;transition-duration:.01ms!important}
}
</style>
@stack('styles')
</head>
<body>

@php
  $user = auth()->user();
  $student = $user->student ?? null;
  $initials = collect(explode(' ', trim($user->name ?? 'Student')))
    ->filter()
    ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
    ->take(2)
    ->implode('');
  $className = $student->class_level ?? 'Student';

  // Safe fetch for session/term if the Setting model exists
  $academicSession = class_exists(\App\Models\Setting::class) ? \App\Models\Setting::get('current_session', '2026/2027') : '2026/2027';
  $academicTerm = class_exists(\App\Models\Setting::class) ? \App\Models\Setting::get('current_term', 'First Term') : 'First Term';

  // Hybrid exams: published papers this student has not started yet
  $hybridOpenCount = 0;
  try {
      $started = $user->hybridAttempts()->pluck('hybrid_exam_paper_id');
      $hybridOpenCount = \App\Models\HybridExamPaper::where('status', 'published')
          ->whereNotIn('id', $started)
          ->count();
  } catch (\Throwable $e) { $hybridOpenCount = 0; }

  // Unread messages (set by the View::composer in AppServiceProvider)
  $unreadMsgs = (int) ($unreadMessages ?? 0);

  // Relative path for a named route, so the link follows the route name
  $rp = fn (string $name, string $fallback) => \Illuminate\Support\Facades\Route::has($name)
      ? ltrim(route($name, [], false), '/')
      : $fallback;

  // Item format: [label, icon, path, active pattern(s), optional badge]
  $nav = [
    'Overview' => [
      ['Dashboard', 'i-home', 'portal/student', 'portal/student'],
    ],
    'Academics' => [
      ['My Results',     'i-award',     'portal/student/results',       'portal/student/results*'],
      ['CBT Exams',      'i-clipboard', 'portal/student/exams',         'portal/student/exams*'],
      ['Hybrid Exams',   'i-hybrid',    $rp('hybrid.exams.index', 'hybrid/exams'), ['hybrid/exams*', 'hybrid/attempt*'], $hybridOpenCount],
      ['Exam Results',   'i-award',     'portal/student/exam-results',  'portal/student/exam-results*'],
      ['Timetable',      'i-cal',       'portal/student/timetable',     'portal/student/timetable*'],
      ['Assignments',    'i-clipboard', 'portal/student/assignments',   'portal/student/assignments*', 2],
      ['Attendance',     'i-check',     'portal/student/attendance',    'portal/student/attendance*'],
    ],
    'Learning' => [
      ['Library',        'i-book',      'portal/student/resources',     'portal/student/resources*'],
      // NEW: Video Library (public routes: /video-resources and /video-resources/{video})
      ['Video Library',  'i-play',      'video-resources',              'video-resources*'],
    ],
    'Finance' => [
      ['School Fees',  'i-coin',    'portal/student/fees',        'portal/student/fees*'],
    ],
    // NEW: Communication group with Messages
    'Communication' => [
      ['Messages', 'i-message', 'messages', 'messages*', $unreadMsgs],
    ],
    'Account' => [
      ['Notifications', 'i-bell',   'portal/student/notifications', 'portal/student/notifications*'],
      ['My Profile',    'i-user',   'portal/student/profile',       'portal/student/profile*'],
    ],
  ];
  $logoutUrl = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');
@endphp

<div id="preloader" role="status" aria-live="polite">
  <div class="pl-box">
    <div class="pl-mark"><img src="https://i.imgur.com/hVYde0j.png" alt=""></div>
    <h2>GWISS Student</h2>
    <p>Learning Portal</p>
    <div class="pl-bar"><i></i></div>
  </div>
</div>
<div class="watermark" aria-hidden="true"></div>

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
  {{-- NEW: Messages icon --}}
  <symbol id="i-message" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></symbol>
  {{-- Hybrid exams icon --}}
  <symbol id="i-hybrid" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4M7 9h4M7 12h7"/></symbol>
</svg>

<a href="#content" class="skip" style="position:absolute;left:-999px">Skip to content</a>

<aside class="side" id="side" aria-label="Student navigation">
  <div class="brand">
    <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest">
    <div><b>GWISS</b><span>Student Portal</span></div>
    <button type="button" class="close" id="closeNav" aria-label="Close menu"><svg class="i"><use href="#i-x"/></svg></button>
  </div>
  <nav class="nav">
    @foreach ($nav as $group => $items)
      <div class="grp">{{ $group }}</div>
      @foreach ($items as $item)
        <a href="{{ url($item[2]) }}" class="{{ request()->is(...(array) $item[3]) ? 'on' : '' }}">
          <svg class="i"><use href="#{{ $item[1] }}"/></svg>
          {{ $item[0] }}
          @if (!empty($item[4]))<span class="badge {{ $item[1] === 'i-message' ? '' : 'info' }}">{{ $item[4] }}</span>@endif
        </a>
      @endforeach
    @endforeach
  </nav>
  <div class="side-foot"><em>In God We Trust</em><small>God's Wisdom International Secondary School</small></div>
</aside>
<div class="overlay" id="overlay"></div>

<div class="main">
  <header class="top">
    <button class="icon-btn burger" id="burger" aria-label="Open menu" aria-controls="side" aria-expanded="false"><svg class="i"><use href="#i-menu"/></svg></button>
    <a href="{{ url('/portal/student') }}" class="top-brand" aria-label="Dashboard"><img src="https://i.imgur.com/hVYde0j.png" alt=""></a>

    <label class="search">
      <svg class="i"><use href="#i-search"/></svg>
      <input type="search" placeholder="Search results, exams, assignments, resources…" aria-label="Search">
    </label>

    <span class="sp"></span>

    <span class="chip"><svg class="i"><use href="#i-cal"/></svg>{{ $academicSession }} · {{ $academicTerm }}</span>

    <button type="button" class="icon-btn" id="themeBtn" aria-label="Toggle theme">
      <svg class="i" id="themeIcon"><use href="#i-moon"/></svg>
    </button>

    {{-- NEW: Messages shortcut --}}
    <a href="{{ url('/messages') }}" class="icon-btn" aria-label="Messages">
      <svg class="i"><use href="#i-message"/></svg>
      @if ($unreadMsgs > 0)<span class="dot"></span>@endif
    </a>

    <a href="{{ url('/portal/student/notifications') }}" class="icon-btn" aria-label="Notifications">
      <svg class="i"><use href="#i-bell"/></svg>
      @if (($unreadCount ?? 0) > 0)<span class="dot"></span>@endif
    </a>

    <div class="user">
      <button class="user-btn" id="userBtn" aria-haspopup="true" aria-expanded="false">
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

  <main class="page" id="content">
    @if (session('status'))<div class="alert ok">{{ session('status') }}</div>@endif
    @if ($errors->any())
      <div class="alert bad"><div><strong>Please fix:</strong>
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>
    @endif

    @hasSection('hide_head')
    @else
      <div class="page-head">
        <div>
          <h1>@yield('page_title', 'Dashboard')</h1>
          @hasSection('page_sub')<p>@yield('page_sub')</p>@endif
        </div>
        <div>@yield('page_actions')</div>
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="foot">
    <span>© {{ date('Y') }} God's Wisdom International Secondary School · Student</span>
    <span>Powered by TEKTAWA Limited</span>
  </footer>
</div>

<script>
(function(){
  function $(s,r){ return (r||document).querySelector(s); }
  var body = document.body, burger = $('#burger');
  function openNav(){ body.classList.add('nav-open'); burger.setAttribute('aria-expanded','true'); }
  function closeNav(){ body.classList.remove('nav-open'); burger.setAttribute('aria-expanded','false'); }
  burger.addEventListener('click', () => body.classList.contains('nav-open') ? closeNav() : openNav());
  $('#closeNav').addEventListener('click', closeNav);
  $('#overlay').addEventListener('click', closeNav);

  var btn = $('#userBtn'), menu = $('#userMenu');
  function setMenu(on){ menu.classList.toggle('show', on); btn.setAttribute('aria-expanded', on); }
  btn.addEventListener('click', e => { e.stopPropagation(); setMenu(!menu.classList.contains('show')); });
  document.addEventListener('click', e => { if (!menu.contains(e.target)) setMenu(false); });

  var themeBtn = $('#themeBtn'), themeIcon = $('#themeIcon');
  function setTheme(t){
    try { localStorage.setItem('gwiss_theme', t); } catch(e){}
    var dark = t === 'dark';
    document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
    themeIcon.innerHTML = '<use href="#i-' + (dark ? 'sun' : 'moon') + '"/>';
  }
  setTheme(document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light');
  themeBtn.addEventListener('click', () => {
    setTheme(document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
  });

  var pl = $('#preloader');
  if (pl) {
    var hide = () => pl.classList.add('done');
    if (document.readyState === 'complete') setTimeout(hide, 1200);
    else window.addEventListener('load', () => setTimeout(hide, 1200));
    setTimeout(hide, 5000);
  }
})();
</script>
@stack('scripts')
</body>
</html>