<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#062E4E">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin Dashboard') · GWISS</title>
<link rel="icon" type="image/png" href="https://i.imgur.com/hVYde0j.png">
<link rel="shortcut icon" type="image/png" href="https://i.imgur.com/hVYde0j.png">
<link rel="apple-touch-icon" href="https://i.imgur.com/hVYde0j.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
<script>
  (function(){
    try{
      var t = localStorage.getItem('gwiss_theme') || 'auto';
      var dark = t === 'dark' || (t === 'auto' && matchMedia('(prefers-color-scheme:dark)').matches);
      document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
    }catch(e){}
    try{
      if (sessionStorage.getItem('gwiss_pl')) document.documentElement.classList.add('pl-seen');
      else sessionStorage.setItem('gwiss_pl','1');
    }catch(e){}
    try{
      if (localStorage.getItem('gwiss_side') === 'hidden') document.documentElement.classList.add('side-hidden');
    }catch(e){}
  })();
</script>
<style>
:root{
  /* Brand tokens (kept: child views use these) */
  /* Logo palette: deep navy, crimson, silver, ember flame */
  --brand-navy:#062E4E; --brand-navy-deep:#041F36; --brand-navy-soft:#0D4570;
  --brand-silver:#B4B9C2; --ember:#F47B20;
  --accent:#9A0E18; --accent-2:#C8323C; --accent-deep:#7A0A12; --accent-soft:#FBE9EB;
  --brand-gold:#E0B43A; --brand-gold-light:#F0CF6E; --brand-gold-deep:#7A5B08;
  --brand-crimson:#9A0E18; --brand-cream:#F7F1E3; --brand-parchment:#F3ECDD;

  /* Surfaces */
  --bg:#F3F6FA; --bg-tint:#E8EEF5; --card:#FFFFFF;
  --ink:#0A1226; --ink-soft:#33405A; --muted:#667189;
  --line:#E1E5EF; --line-strong:#CBD2E2; --line-gold:rgba(224,180,58,.35);
  --gold-soft:#FBF1CF; --ok:#1F7A5C;

  --side:264px; --top:64px; --tab:62px;
  --r:16px; --r-sm:10px;
  --ease:cubic-bezier(.22,.61,.36,1); --spring:cubic-bezier(.34,1.56,.64,1);
  --head:'Fraunces',Georgia,serif; --body:'DM Sans',system-ui,sans-serif;
  --shadow-sm:0 1px 2px rgba(10,31,68,.05),0 2px 8px -4px rgba(10,31,68,.08);
  --shadow-md:0 4px 12px -6px rgba(10,31,68,.12),0 12px 32px -16px rgba(10,31,68,.18);
  --shadow-lg:0 16px 40px -20px rgba(10,31,68,.28);
  --grad-gold:linear-gradient(135deg,var(--accent-2),var(--accent) 55%,var(--accent-deep));
  --sat:env(safe-area-inset-top,0px); --sab:env(safe-area-inset-bottom,0px);
}
[data-theme="dark"]{
  --bg:#070F20; --bg-tint:#0E1A33; --card:#0F1D38;
  --ink:#EAF0FA; --ink-soft:#B8C4D9; --muted:#8190AB;
  --line:rgba(255,255,255,.09); --line-strong:rgba(255,255,255,.18);
   --ok:#4CC79A;
  --brand-navy:#08233D; --brand-navy-deep:#031624; --accent:#E0525C; --accent-2:#F07780; --accent-deep:#F4A0A6; --accent-soft:rgba(224,82,92,.16);
}
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{background:var(--bg);color:var(--ink);font-family:var(--body);font-size:15px;line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden;transition:background .3s,color .3s}
body.nav-open{overflow:hidden}
a{color:inherit}
button{font-family:inherit;cursor:pointer;border:0;background:none;color:inherit}
img{max-width:100%;display:block}
svg.i{width:1em;height:1em;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
:focus-visible{outline:2px solid var(--accent-2);outline-offset:3px;border-radius:8px}
*{scrollbar-width:thin;scrollbar-color:var(--line-strong) transparent}
*::-webkit-scrollbar{width:10px;height:10px}
*::-webkit-scrollbar-thumb{background:var(--line-strong);border-radius:10px;border:2px solid transparent;background-clip:padding-box}

/* Preloader */
#preloader{position:fixed;inset:0;z-index:9999;display:grid;place-items:center;background:var(--brand-navy);transition:opacity .45s var(--ease),visibility .45s}
.pl-seen #preloader{display:none}
#preloader.done{opacity:0;visibility:hidden}
.pl-box{text-align:center;color:#fff;padding:24px}
.pl-box img{width:104px;margin:0 auto 20px;animation:plPulse 2s ease-in-out infinite}
.pl-box h2{font-family:var(--head);font-size:1.5rem;font-weight:700}
.pl-box p{font-size:.9rem;color:#9AA6C2;margin-top:2px}
.pl-bar{width:160px;height:3px;border-radius:3px;background:rgba(255,255,255,.12);margin:22px auto 0;overflow:hidden;position:relative}
.pl-bar i{position:absolute;height:100%;width:35%;background:var(--brand-silver);border-radius:3px;animation:plSlide 1.3s ease-in-out infinite}
@keyframes plPulse{50%{transform:scale(.94);opacity:.9}}
@keyframes plSlide{0%{transform:translateX(-120%)}100%{transform:translateX(420%)}}

/* Crest watermark (page + sidebar) */
.watermark{position:fixed;top:var(--top);right:0;bottom:0;left:var(--side);z-index:0;pointer-events:none;opacity:.055;background:url('https://i.imgur.com/hVYde0j.png') center / min(58vmin,560px) no-repeat;transition:left .3s var(--ease),opacity .3s}
.side-hidden .watermark{left:0}
[data-theme="dark"] .watermark{opacity:.07}
.side::before{content:'';position:absolute;inset:0;background:url('https://i.imgur.com/hVYde0j.png') center 72% / 190px no-repeat;opacity:.06;pointer-events:none;z-index:0}
.side>*{position:relative;z-index:1}
.main{position:relative;z-index:1}

/* Sidebar */
.side{position:fixed;inset:0 auto 0 0;width:var(--side);background:var(--card);border-right:1px solid var(--line);display:flex;flex-direction:column;z-index:60;transition:transform .3s var(--ease);padding-top:var(--sat)}
.brand{display:flex;align-items:center;gap:12px;padding:18px 18px 14px;text-decoration:none;color:var(--ink)}
.brand img{width:42px;height:42px;flex:none}
.brand div{flex:1;min-width:0}
.brand b{display:block;font-family:var(--head);font-size:1.3rem;line-height:1.05;font-weight:700}
.brand span{font-size:.82rem;color:var(--muted)}
.close{display:none;width:40px;height:40px;border-radius:10px;border:1px solid var(--line);place-items:center;font-size:18px}
.nav{flex:1;overflow-y:auto;overscroll-behavior:contain;padding:6px 12px 16px}
.grp-wrap{margin-top:4px}
.grp{list-style:none;display:flex;align-items:center;justify-content:space-between;padding:10px 10px 6px;font-size:.78rem;font-weight:700;color:var(--muted);cursor:pointer;border-radius:8px;user-select:none}
.grp::-webkit-details-marker{display:none}
.grp:hover{color:var(--ink)}
.grp svg{font-size:14px;transition:transform .2s}
.grp-wrap[open] .grp svg{transform:rotate(180deg)}
.nav a{display:flex;align-items:center;gap:12px;min-height:40px;padding:8px 12px;margin-bottom:2px;border-radius:10px;color:var(--ink-soft);text-decoration:none;font-size:.92rem;font-weight:500;transition:background .15s,color .15s}
.nav a svg{font-size:18px;color:var(--muted);transition:color .15s}
.nav a:hover{background:var(--bg-tint);color:var(--ink)}
.nav a.on{background:var(--accent-soft);color:var(--ink);font-weight:700}
.nav a.on svg{color:var(--accent-deep)}
[data-theme="dark"] .nav a.on svg{color:#fff}
.nav .badge{margin-left:auto;background:var(--brand-crimson);color:#fff;font-size:.72rem;font-weight:700;padding:1px 8px;border-radius:999px;min-width:22px;text-align:center}
.side-foot{padding:14px 20px calc(14px + var(--sab));border-top:1px solid var(--line)}
.side-foot em{display:block;font:600 .95rem var(--head);font-style:italic;color:var(--accent-deep)}
[data-theme="dark"] .side-foot em{color:var(--brand-silver)}
.side-foot small{font-size:.76rem;color:var(--muted)}
.overlay{position:fixed;inset:0;background:rgba(3,6,15,.55);backdrop-filter:blur(3px);z-index:55;opacity:0;pointer-events:none;transition:opacity .3s}
body.nav-open .overlay{opacity:1;pointer-events:auto}

/* Top bar */
.main{margin-left:var(--side);min-width:0;min-height:100vh;min-height:100dvh;display:flex;flex-direction:column;transition:margin .3s var(--ease)}
.side-hidden .main{margin-left:0}
.side-hidden .side{transform:translateX(-102%)}
.top{position:sticky;top:0;z-index:40;height:calc(var(--top) + var(--sat));padding:var(--sat) clamp(16px,3vw,32px) 0;display:flex;align-items:center;gap:10px;background:color-mix(in srgb,var(--bg) 85%,transparent);backdrop-filter:blur(14px) saturate(160%);border-bottom:1px solid var(--line)}
.icon-btn{width:42px;height:42px;border-radius:12px;border:1px solid var(--line);background:var(--card);color:var(--ink);display:grid;place-items:center;font-size:19px;position:relative;transition:border-color .2s,transform .15s;flex:none}
.icon-btn:hover{border-color:var(--brand-navy)}
.icon-btn:active{transform:scale(.96)}
.top-brand,.top-title{display:none}
.top-brand img{width:34px;height:34px}
.top-title{flex:1;min-width:0;font:700 1.2rem var(--head);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.search{width:min(440px,100%);position:relative}
.search>svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:16px;pointer-events:none}
.search input{width:100%;height:42px;border-radius:999px;border:1px solid var(--line);background:var(--card);padding:0 56px 0 42px;font:inherit;font-size:.92rem;color:var(--ink);outline:0;transition:border-color .2s,box-shadow .2s}
.search input:focus{border-color:var(--brand-navy);box-shadow:0 0 0 4px rgba(11,31,75,.1)}
.search kbd{position:absolute;right:12px;top:50%;transform:translateY(-50%);font:600 .72rem var(--body);color:var(--muted);border:1px solid var(--line);border-radius:6px;padding:1px 6px}
.qj{position:absolute;left:0;right:0;top:calc(100% + 8px);background:var(--card);border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow-lg);padding:6px;display:none;z-index:80;max-height:60vh;overflow-y:auto}
.qj.show{display:block}
.qj a{display:flex;justify-content:space-between;gap:12px;align-items:center;padding:10px 12px;border-radius:10px;text-decoration:none;font-size:.92rem}
.qj a small{color:var(--muted)}
.qj a.sel,.qj a:hover{background:var(--accent-soft)}
.qj .none{padding:14px;color:var(--muted);font-size:.9rem}
.sp{flex:1}
.chip{display:inline-flex;align-items:center;gap:8px;height:42px;padding:0 16px;border-radius:999px;background:var(--card);border:1px solid var(--line);font-size:.85rem;font-weight:600;white-space:nowrap}
.chip svg{color:var(--accent-deep)}
.dot{position:absolute;top:9px;right:10px;width:9px;height:9px;border-radius:50%;background:var(--brand-crimson);border:2px solid var(--card)}
.user{position:relative}
.user-btn{display:flex;align-items:center;gap:10px;height:46px;padding:0 12px 0 4px;border-radius:999px;border:1px solid var(--line);background:var(--card);transition:border-color .2s}
.user-btn:hover{border-color:var(--line-strong)}
.avatar{width:36px;height:36px;border-radius:50%;background:var(--brand-navy);color:#fff;box-shadow:0 0 0 2px var(--card),0 0 0 4px var(--accent);display:grid;place-items:center;font-weight:700;font-size:.82rem}
.user-btn .who{text-align:left;line-height:1.2}
.user-btn .who b{display:block;font-size:.88rem;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.user-btn .who span{font-size:.78rem;color:var(--muted)}
.menu{position:absolute;right:0;top:calc(100% + 8px);min-width:230px;background:var(--card);border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow-lg);padding:6px;display:none;z-index:70;animation:menuIn .18s var(--ease)}
@keyframes menuIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}
.menu.show{display:block}
.menu a,.menu button{display:flex;align-items:center;gap:10px;width:100%;min-height:44px;padding:10px 12px;border-radius:10px;font-size:.92rem;text-decoration:none;color:var(--ink);text-align:left}
.menu a:hover,.menu button:hover{background:var(--bg-tint)}
.menu .danger{color:var(--brand-crimson)}
.menu hr{border:0;border-top:1px solid var(--line);margin:6px 0}

/* Page (class names kept for child views) */
.page{padding:28px clamp(16px,3vw,32px) 40px;width:100%;max-width:1440px;flex:1;margin:0 auto}
.page-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:24px}
.page-head h1{font:700 clamp(1.8rem,3.6vw,2.4rem)/1.1 var(--head);letter-spacing:-.02em}
.page-head p{color:var(--muted);margin-top:6px}
.page-head>div:last-child{display:flex;gap:10px;flex-wrap:wrap}
.page-head>div:last-child:empty{display:none}
.foot{padding:18px clamp(16px,3vw,32px);border-top:1px solid var(--line);font-size:.84rem;color:var(--muted);display:flex;justify-content:space-between;gap:6px 14px;flex-wrap:wrap}
.alert{display:flex;gap:10px;padding:14px 16px;border-radius:12px;margin-bottom:18px;font-size:.92rem;border:1px solid}
.alert.ok{background:#ECFDF5;border-color:#A7F3D0;color:#065F46}
.alert.bad{background:#FEF2F2;border-color:#FECACA;color:#991B1B}
[data-theme="dark"] .alert.ok{background:rgba(76,199,154,.12);border-color:rgba(76,199,154,.35);color:#8FE3C3}
[data-theme="dark"] .alert.bad{background:rgba(239,100,100,.12);border-color:rgba(239,100,100,.35);color:#FFB4B4}
.alert ul{margin:6px 0 0 18px}
.card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow-sm)}
.card-h{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:18px 22px;border-bottom:1px solid var(--line)}
.card-h h2{font:700 1.2rem var(--head)}
.card-b{padding:22px}
.grid{display:grid;gap:18px}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:10px 20px;border-radius:999px;font-weight:700;font-size:.92rem;text-decoration:none;transition:transform .15s,background .2s,border-color .2s;white-space:nowrap;border:1px solid transparent}
.btn:hover{transform:translateY(-1px)}
.btn-gold{background:var(--accent);color:#fff}
.btn-gold:hover{background:var(--accent-2);color:#fff}
.btn-crimson{background:var(--brand-crimson);color:#fff}
.btn-navy{background:var(--brand-navy);color:#fff}
[data-theme="dark"] .btn-navy{background:var(--brand-navy-soft)}
.btn-ghost{background:var(--card);border-color:var(--line);color:var(--ink)}
.btn-ghost:hover{border-color:var(--brand-navy)}

/* Mobile tab bar */
.tabbar{display:none}
.tab{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;min-height:var(--tab);padding:8px 2px 6px;border-radius:16px;color:var(--muted);font-size:.72rem;font-weight:600;text-decoration:none;transition:color .2s,background .2s}
.tab svg{font-size:22px}
.tab.on{color:var(--ink);background:var(--accent-soft)}
.tab .tb{position:absolute;top:6px;left:calc(50% + 6px);min-width:18px;height:18px;padding:0 5px;border-radius:99px;background:var(--brand-crimson);color:#fff;font-size:.66rem;font-weight:700;line-height:1;display:grid;place-items:center;border:2px solid var(--card)}

@media (max-width:1024px){
  .watermark{left:0}
  .side{transform:translateX(-102%);width:min(86vw,320px);box-shadow:20px 0 60px -20px rgba(0,0,0,.5)}
  body.nav-open .side{transform:none}
  .close{display:grid}
  .main{margin-left:0}
  .side-hidden .main{margin-left:0}
  .side-hidden .side{transform:translateX(-102%)}
  .side-hidden body.nav-open .side,.side-hidden.nav-open .side{transform:none}
  .chip{display:none}
}
@media (max-width:820px){
  .watermark{bottom:var(--tab)}
  .tabbar{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:2px;position:fixed;left:10px;right:10px;bottom:calc(10px + var(--sab));z-index:50;padding:5px;background:var(--card);border:1px solid var(--line);border-radius:22px;box-shadow:var(--shadow-lg);transition:transform .25s var(--ease)}
  body.kb-open .tabbar{transform:translateY(160%)}
  .page{padding-bottom:calc(var(--tab) + 40px + var(--sab))}
  .foot{padding-bottom:calc(var(--tab) + 30px + var(--sab))}
}
@media (max-width:720px){
  :root{--top:58px}
  .top-brand,.top-title{display:block}
  .sp,.search{display:none}
  .user-btn .who,.user-btn>svg{display:none}
  .user-btn{padding:0 3px;width:42px;height:42px}
  .avatar{width:34px;height:34px}
  .page{padding-top:16px;padding-left:14px;padding-right:14px}
  .page-head{margin-bottom:16px;align-items:stretch}
  .page-head h1{display:none}
  .page-head p{margin-top:0}
  .page-head>div:last-child{width:100%}
  .page-head>div:last-child .btn{flex:1}
  .card{border-radius:14px}
  .card-h{padding:14px 16px}
  .card-b{padding:16px}
  .menu{position:fixed;left:12px;right:12px;top:calc(var(--top) + var(--sat) + 6px);min-width:0}
  .foot{flex-direction:column;text-align:center;align-items:center}
}
/* Breadcrumbs + nav progress */
.crumbs{display:flex;align-items:center;gap:6px;font-size:.84rem;color:var(--muted);margin-bottom:8px}
.crumbs a{text-decoration:none}.crumbs a:hover{color:var(--accent)}
.crumbs svg{font-size:12px;transform:rotate(-90deg)}
#navProgress{position:fixed;top:0;left:0;height:3px;width:0;background:linear-gradient(90deg,var(--accent),var(--ember));z-index:10000;transition:width .4s var(--ease),opacity .3s;opacity:0}
.alert{position:relative;align-items:flex-start}
.alert .x{margin-left:auto;font-size:18px;line-height:1;padding:2px 6px;border-radius:6px;opacity:.6}
.alert .x:hover{opacity:1}
.alert.out{opacity:0;transform:translateY(-6px);transition:opacity .3s,transform .3s}

/* Opt-in utilities for page views */
.stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px;margin-bottom:20px}
.stat{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:20px 22px;box-shadow:var(--shadow-sm)}
.stat small{display:block;color:var(--muted);font-size:.86rem;margin-bottom:6px}
.stat b{display:block;font:700 2rem/1.1 var(--head);color:var(--ink)}
.stat em{font-style:normal;font-size:.84rem;color:var(--muted)}
.pill{display:inline-flex;align-items:center;gap:6px;padding:3px 12px;border-radius:999px;font-size:.8rem;font-weight:700;background:var(--bg-tint);color:var(--ink-soft)}
.pill.ok{background:rgba(31,122,92,.14);color:var(--ok)}
.pill.warn{background:rgba(244,123,32,.16);color:#B35309}
.pill.bad{background:var(--accent-soft);color:var(--accent-deep)}
.tbl{width:100%;border-collapse:collapse;font-size:.92rem}
.tbl th{text-align:left;padding:12px 16px;font-size:.82rem;font-weight:700;color:var(--muted);background:var(--bg-tint);border-bottom:1px solid var(--line);white-space:nowrap}
.tbl td{padding:13px 16px;border-bottom:1px solid var(--line);vertical-align:middle}
.tbl tbody tr:hover td{background:color-mix(in srgb,var(--bg-tint) 60%,transparent)}
.empty{text-align:center;padding:48px 20px;color:var(--muted)}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;transition-duration:.01ms!important}}
@media print{.side,.top,.tabbar,.overlay,.foot,#preloader{display:none!important}.main{margin:0}}
</style>
@stack('styles')
</head>
<body>

@php
  $user = auth()->user();
  $initials = collect(explode(' ', trim($user->name ?? 'Admin')))->filter()->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->take(2)->implode('');

  $pendingAdmissionsCount = \App\Models\Application::whereIn('status', ['submitted', 'under_review'])->count();

  /*
   | Unread messages for the NEW conversation-based messaging system.
   | Counts every message in the user's conversations that is unread for them.
   | Any error just shows no badge.
   */
  $unreadMessagesCount = 0;
  try {
      $unreadMessagesCount = (int) \App\Models\Conversation::forUser($user->id)
          ->withCount(['messages as unread_count' => fn ($q) => $q->unreadFor($user->id)])
          ->get()
          ->sum('unread_count');
  } catch (\Throwable $e) { $unreadMessagesCount = 0; }

  $unreadContactCount = 0;
  try {
      $unreadContactCount = \App\Models\ContactMessage::unread()->count();
  } catch (\Throwable $e) { $unreadContactCount = 0; }

  $unreadNotificationsCount = 0;
  try {
      $unreadNotificationsCount = $user->unreadNotifications()->count();
  } catch (\Throwable $e) { $unreadNotificationsCount = 0; }

  $pendingVideoCount = 0;
  try {
      $pendingVideoCount = \App\Models\VideoResource::where('status', 'pending')->count();
  } catch (\Throwable $e) { $pendingVideoCount = 0; }

  /*
   | Hybrid exams: submitted attempts waiting for a grader.
   | ADJUST the model class / status value below if yours differ.
   | Any error (missing class, missing column) just shows no badge.
   */
  $pendingHybridGrading = 0;
  try {
      $hybridAttemptModel = collect([
          \App\Models\HybridAttempt::class,
          \App\Models\HybridExamAttempt::class,
      ])->first(fn ($c) => class_exists($c));

      if ($hybridAttemptModel) {
          $pendingHybridGrading = $hybridAttemptModel::whereNotNull('submitted_at')
              ->where('status', 'submitted')
              ->count();
      }
  } catch (\Throwable $e) { $pendingHybridGrading = 0; }

  // Relative path for a named route (keeps the nav tied to the exact route names)
  $rp = fn (string $name, string $fallback) => \Illuminate\Support\Facades\Route::has($name)
      ? ltrim(route($name, [], false), '/')
      : $fallback;

  $academicSession = \App\Models\Setting::get('current_session', '2026/2027');
  $academicTerm    = \App\Models\Setting::get('current_term', 'First Term');

 // Item format: [label, icon, path, active pattern(s), optional badge]
 $nav = [
    'Overview' => [
        ['Dashboard', 'i-home', 'portal/admin', 'portal/admin'],
    ],
    'People' => [
        ['Users',       'i-users',     'portal/admin/users',       'portal/admin/users*'],
        ['Students',    'i-user',      'portal/admin/students',    'portal/admin/students*'],
        ['Staff',       'i-badge',     'portal/admin/staff',       'portal/admin/staff*'],
        ['Parents',     'i-user',      'portal/admin/parents',     'portal/admin/parents*'],
        ['Admissions',  'i-clipboard', 'portal/admin/admissions',  'portal/admin/admissions*', $pendingAdmissionsCount],
    ],
    'Academics' => [
        ['Classes',           'i-grid',  'portal/admin/classes',            'portal/admin/classes*'],
        ['Subjects',          'i-book',  'portal/admin/subjects',           'portal/admin/subjects*'],
        ['Timetable',         'i-cal',   'portal/admin/timetable',          'portal/admin/timetable*'],
        ['Attendance',        'i-check', 'portal/admin/attendance',         'portal/admin/attendance*'],
        ['Results',           'i-award', 'portal/admin/results',            'portal/admin/results'],
       ['Promotions', 'i-up', route('portal.admin.promotions.index'), 'promotions'],
['Promotion History', 'i-file', route('portal.admin.promotions.history'), 'promotions/history'],
    ],
    'Examinations' => [
        ['Exams',            'i-clipboard', 'portal/admin/exams',          'portal/admin/exams*'],

        ['Exam Score Entry', 'i-edit',      'portal/admin/scores',         'portal/admin/scores*'],

        ['Grade Boundaries', 'i-settings',  'portal/admin/exams/grades',   'portal/admin/exams/grades*'],
    ],
    'Hybrid Exams' => [
        ['Hybrid Dashboard', 'i-hybrid',    $rp('staff.hybrid.dashboard',      'staff/hybrid'),          'staff/hybrid'],
        ['Exam Papers',      'i-clipboard', $rp('staff.hybrid.papers.index',   'staff/hybrid/papers'),   ['staff/hybrid/papers', 'staff/hybrid/papers/*/edit']],
        ['New Paper',        'i-plus',      $rp('staff.hybrid.papers.create',  'staff/hybrid/papers/create'), 'staff/hybrid/papers/create'],
        ['Grading Queue',    'i-edit',      $rp('staff.hybrid.attempts.index', 'staff/hybrid/attempts'), 'staff/hybrid/attempts*', $pendingHybridGrading],
    ],
    'Results Management' => [
        ['Result Columns', 'i-settings', 'portal/admin/results/columns', 'portal/admin/results/columns*'],
        ['Import Results', 'i-file',     'portal/admin/results/import',  'portal/admin/results/import*'],
        ['Report Cards',   'i-award',    'portal/admin/results/sheets',  'portal/admin/results/sheets*'],
        ['Result Cards',   'i-card',     'portal/admin/results/cards',   'portal/admin/results/cards*'],
        ['Mid-Term Results', 'i-edit',   'portal/admin/results/midterm', 'portal/admin/results/midterm*'],
    ],
    'Finance' => [
        ['Overview', 'i-chart', 'portal/admin/finance',  'portal/admin/finance'],
        ['Fees',     'i-coin',  'portal/admin/fees',     'portal/admin/fees*'],
        ['Payments', 'i-card',  'portal/admin/payments', 'portal/admin/payments*'],
        ['Invoices', 'i-file',  'portal/admin/invoices', 'portal/admin/invoices*'],
    ],
    'Media' => [
        ['Video Approvals', 'i-film', 'portal/admin/videos', 'portal/admin/videos*', $pendingVideoCount],
    ],
    'Communication' => [
        ['Announcements',    'i-message', 'portal/admin/announcements',     'portal/admin/announcements*'],
        // NEW messaging system (routes: messages.index / create / show / reply)
        ['Messages',         'i-inbox',   $rp('messages.index', 'messages'), 'messages*', $unreadMessagesCount],
        ['Contact Messages', 'i-mail',    'portal/admin/contact-messages',  'portal/admin/contact-messages*', $unreadContactCount],
        ['Notifications',    'i-bell',    'portal/admin/notifications',     'portal/admin/notifications*', $unreadNotificationsCount],
    ],
    'System' => [
        ['Settings',             'i-settings', 'portal/admin/settings',         'portal/admin/settings'],
        ['Front-End Content',    'i-file',     'portal/admin/settings/content', 'portal/admin/settings/content*'],
        ['Roles & Permissions',  'i-shield',   'portal/admin/settings/roles',   'portal/admin/settings/roles*'],
        ['Academic Year',        'i-cal',      'portal/admin/settings/academic','portal/admin/settings/academic*'],
        ['System Health',        'i-pulse',    'portal/admin/settings/system',  'portal/admin/settings/system*'],
    ],
];

  // Bottom tab bar (phones): label, icon, url, active pattern, badge
  $tabs = [
      ['Home',     'i-home',  'portal/admin',                   'portal/admin',                   0],
      ['Students', 'i-user',  'portal/admin/students',          'portal/admin/students*',         0],
      ['Results',  'i-award', 'portal/admin/results/sheets',    'portal/admin/results*',          0],
      ['Messages', 'i-inbox', $rp('messages.index', 'messages'), 'messages*',                     $unreadMessagesCount],
  ];

  $logoutUrl = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');

  // Breadcrumb: group > page, taken from the active nav item
  $crumbGroup = null; $crumbPage = null;
  foreach ($nav as $g => $its) {
      foreach ($its as $it) {
          if (request()->is(...(array) $it[3])) { $crumbGroup = $g; $crumbPage = $it[0]; break 2; }
      }
  }
@endphp

{{-- Preloader --}}
<div id="preloader" role="status" aria-live="polite">
  <div class="pl-box">
    <img src="https://i.imgur.com/hVYde0j.png" alt="">
    <h2>GWISS Admin</h2>
    <p>Loading your console</p>
    <div class="pl-bar"><i></i></div>
  </div>
</div>

<div class="watermark" aria-hidden="true"></div>
<div id="navProgress" aria-hidden="true"></div>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-home" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
  <symbol id="i-badge" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="12" cy="10" r="2.5"/><line x1="8" y1="17" x2="16" y2="17"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></symbol>
  <symbol id="i-book" viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></symbol>
  <symbol id="i-clipboard" viewBox="0 0 24 24"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/></symbol>
  <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
  <symbol id="i-award" viewBox="0 0 24 24"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></symbol>
  <symbol id="i-chart" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></symbol>
  <symbol id="i-message" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22 6 12 13 2 6"/></symbol>
  <symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></symbol>
  <symbol id="i-x" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></symbol>
  <symbol id="i-down" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></symbol>
  <symbol id="i-cal" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></symbol>
  <symbol id="i-out" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
  <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></symbol>
  <symbol id="i-coin" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9 10h4a2 2 0 1 1 0 4H9"/></symbol>
  <symbol id="i-card" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></symbol>
  <symbol id="i-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></symbol>
  <symbol id="i-inbox" viewBox="0 0 24 24"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></symbol>
  <symbol id="i-settings" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></symbol>
  <symbol id="i-pulse" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></symbol>
  <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><line x1="12" y1="2" x2="12" y2="4"/><line x1="12" y1="20" x2="12" y2="22"/><line x1="4.93" y1="4.93" x2="6.34" y2="6.34"/><line x1="17.66" y1="17.66" x2="19.07" y2="19.07"/><line x1="2" y1="12" x2="4" y2="12"/><line x1="20" y1="12" x2="22" y2="12"/><line x1="4.93" y1="19.07" x2="6.34" y2="17.66"/><line x1="17.66" y1="6.34" x2="19.07" y2="4.93"/></symbol>
  <symbol id="i-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></symbol>
  <symbol id="i-film" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="7" y1="4" x2="7" y2="20"/><line x1="17" y1="4" x2="17" y2="20"/><line x1="2" y1="12" x2="22" y2="12"/><line x1="2" y1="8" x2="7" y2="8"/><line x1="2" y1="16" x2="7" y2="16"/><line x1="17" y1="8" x2="22" y2="8"/><line x1="17" y1="16" x2="22" y2="16"/></symbol>
  <symbol id="i-upload" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></symbol>
  {{-- Hybrid exam icons --}}
  <symbol id="i-hybrid" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4M7 9h4M7 12h7"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></symbol>
  {{-- Arrow used by the Send buttons on the messaging pages --}}
  <symbol id="i-arrow" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></symbol>
  {{-- Promotions icon --}}
  <symbol id="i-up" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><polyline points="16 12 12 8 8 12"/><line x1="12" y1="16" x2="12" y2="8"/></symbol>
</svg>

<aside class="side" id="side" aria-label="Admin navigation">
  <div class="brand">
    <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest">
    <div><b>GWISS</b><span>Admin console</span></div>
    <button type="button" class="close" id="closeNav" aria-label="Close menu"><svg class="i"><use href="#i-x"/></svg></button>
  </div>
  <nav class="nav" id="sideNav">
    @foreach ($nav as $group => $items)
      @php
        $groupActive = collect($items)->contains(fn ($it) => request()->is(...(array) $it[3]));
        $single = count($items) === 1;
      @endphp
      <details class="grp-wrap" @if ($groupActive || $single) open @endif>
        <summary class="grp" data-group="{{ $group }}">{{ $group }}<svg class="i"><use href="#i-down"/></svg></summary>
        @foreach ($items as $item)
          <a href="{{ url($item[2]) }}" data-group="{{ $group }}" class="{{ request()->is(...(array) $item[3]) ? 'on' : '' }}" @if (request()->is(...(array) $item[3])) aria-current="page" @endif>
            <svg class="i"><use href="#{{ $item[1] }}"/></svg>
            {{ $item[0] }}
            @if (!empty($item[4]) && $item[4] > 0)
              <span class="badge">{{ $item[4] }}</span>
            @endif
          </a>
        @endforeach
      </details>
    @endforeach
  </nav>
  <div class="side-foot"><em>In God We Trust</em><small>God's Wisdom International Secondary School</small></div>
</aside>
<div class="overlay" id="overlay"></div>

<div class="main">
  <header class="top">
    <button class="icon-btn" id="burger" aria-label="Toggle menu" aria-controls="side" aria-expanded="true"><svg class="i"><use href="#i-menu"/></svg></button>
    <a href="{{ url('/portal/admin') }}" class="top-brand" aria-label="Dashboard"><img src="https://i.imgur.com/hVYde0j.png" alt=""></a>
    <span class="top-title">@yield('page_title', 'Admin Dashboard')</span>

    <div class="search" role="search">
      <svg class="i"><use href="#i-search"/></svg>
      <input type="search" id="quickJump" placeholder="Jump to a page" aria-label="Jump to a page" autocomplete="off">
      <kbd aria-hidden="true">Ctrl K</kbd>
      <div class="qj" id="qj" role="listbox"></div>
    </div>

    <span class="sp"></span>

    <span class="chip"><svg class="i"><use href="#i-cal"/></svg>{{ $academicSession }} · {{ $academicTerm }}</span>

    <button type="button" class="icon-btn" id="themeBtn" aria-label="Toggle theme">
      <svg class="i" id="themeIcon"><use href="#i-moon"/></svg>
    </button>

    {{-- Messages shortcut in the top bar --}}
    <a href="{{ url($rp('messages.index', 'messages')) }}" class="icon-btn" aria-label="Messages">
      <svg class="i"><use href="#i-inbox"/></svg>
      @if ($unreadMessagesCount > 0)<span class="dot"></span>@endif
    </a>

    <a href="{{ url('/portal/admin/notifications') }}" class="icon-btn" aria-label="Notifications">
      <svg class="i"><use href="#i-bell"/></svg>
      @if ($unreadNotificationsCount > 0)<span class="dot"></span>@endif
    </a>

    <div class="user">
      <button class="user-btn" id="userBtn" aria-haspopup="true" aria-expanded="false">
        <span class="avatar">{{ $initials }}</span>
        <span class="who"><b>{{ $user->name }}</b><span>Administrator</span></span>
        <svg class="i"><use href="#i-down"/></svg>
      </button>
      <div class="menu" id="userMenu" role="menu">
        <a href="{{ url($rp('messages.index', 'messages')) }}" role="menuitem"><svg class="i"><use href="#i-inbox"/></svg>Messages</a>
        <a href="{{ url('/portal/admin/settings') }}" role="menuitem"><svg class="i"><use href="#i-settings"/></svg>Settings</a>
        <a href="{{ url('/') }}" target="_blank" rel="noopener" role="menuitem"><svg class="i"><use href="#i-home"/></svg>View public site</a>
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
          @if ($crumbGroup)<nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/portal/admin') }}">Admin</a><svg class="i"><use href="#i-down"/></svg><span>{{ $crumbGroup }}</span>@if ($crumbPage !== $crumbGroup)<svg class="i"><use href="#i-down"/></svg><span>{{ $crumbPage }}</span>@endif</nav>@endif
          <h1>@yield('page_title', 'Admin Dashboard')</h1>
          @hasSection('page_sub')<p>@yield('page_sub')</p>@endif
        </div>
        <div>@yield('page_actions')</div>
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="foot">
    <span>© {{ date('Y') }} God's Wisdom International Secondary School · Admin</span>
    <span>Powered by TEKTAWA Limited</span>
  </footer>
</div>

{{-- Mobile bottom navigation --}}
<nav class="tabbar" aria-label="Quick navigation">
  @foreach ($tabs as $t)
    @php $isOn = request()->is($t[3]); @endphp
    <a href="{{ url($t[2]) }}" class="tab {{ $isOn ? 'on' : '' }}" @if($isOn) aria-current="page" @endif>
      <svg class="i"><use href="#{{ $t[1] }}"/></svg>
      <span>{{ $t[0] }}</span>
      @if (!empty($t[4]) && $t[4] > 0)
        <span class="tb">{{ $t[4] > 99 ? '99+' : $t[4] }}</span>
      @endif
    </a>
  @endforeach
  <button type="button" class="tab" id="tabMore" aria-label="More menu" aria-controls="side" aria-expanded="false">
    <svg class="i"><use href="#i-grid"/></svg>
    <span>More</span>
    @if ($pendingHybridGrading + $unreadContactCount > 0)
      <span class="tb">{{ ($pendingHybridGrading + $unreadContactCount) > 99 ? '99+' : ($pendingHybridGrading + $unreadContactCount) }}</span>
    @endif
  </button>
</nav>

<script>
(function(){
  function $(s,r){ return (r||document).querySelector(s); }
  var root = document.documentElement, body = document.body;
  var burger = $('#burger'), more = $('#tabMore');
  var mobile = function(){ return matchMedia('(max-width:1024px)').matches; };

  function setExpanded(on){
    if (burger) burger.setAttribute('aria-expanded', on ? 'true' : 'false');
    if (more) more.setAttribute('aria-expanded', on ? 'true' : 'false');
  }
  function openDrawer(){
    body.classList.add('nav-open'); setExpanded(true);
    var active = $('#sideNav a.on');
    if (active && active.scrollIntoView) setTimeout(function(){ active.scrollIntoView({block:'center'}); }, 320);
  }
  function closeDrawer(){ body.classList.remove('nav-open'); setExpanded(false); }

  // Phones/tablets: slide-in drawer. Desktop: show/hide the sidebar (remembered).
  function toggleNav(){
    if (mobile()) { body.classList.contains('nav-open') ? closeDrawer() : openDrawer(); return; }
    var hidden = root.classList.toggle('side-hidden');
    setExpanded(!hidden);
    try { localStorage.setItem('gwiss_side', hidden ? 'hidden' : 'shown'); } catch(e){}
  }
  if (!mobile()) setExpanded(!root.classList.contains('side-hidden'));
  else setExpanded(false);

  burger.addEventListener('click', toggleNav);
  if (more) more.addEventListener('click', toggleNav);
  $('#closeNav').addEventListener('click', closeDrawer);
  $('#overlay').addEventListener('click', closeDrawer);

  // On small screens the sidebar is always a drawer, even if "hidden" was saved on desktop
  if (mobile()) root.classList.remove('side-hidden');

  /* User menu */
  var btn = $('#userBtn'), menu = $('#userMenu');
  function setMenu(on){ menu.classList.toggle('show', on); btn.setAttribute('aria-expanded', on); }
  btn.addEventListener('click', function(e){ e.stopPropagation(); setMenu(!menu.classList.contains('show')); });
  document.addEventListener('click', function(e){ if (!menu.contains(e.target)) setMenu(false); });

  /* Theme */
  var themeBtn = $('#themeBtn'), themeIcon = $('#themeIcon');
  function setTheme(t){
    try { localStorage.setItem('gwiss_theme', t); } catch(e){}
    var dark = t === 'dark';
    root.setAttribute('data-theme', dark ? 'dark' : 'light');
    themeIcon.innerHTML = '<use href="#i-' + (dark ? 'sun' : 'moon') + '"/>';
  }
  themeIcon.innerHTML = '<use href="#i-' + (root.getAttribute('data-theme') === 'dark' ? 'sun' : 'moon') + '"/>';
  themeBtn.addEventListener('click', function(){
    setTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
  });

  /* Quick jump: filters the sidebar links. Ctrl/Cmd+K to focus, arrows + Enter to go. */
  var qi = $('#quickJump'), qj = $('#qj'), links = [], sel = -1;
  document.querySelectorAll('#sideNav a').forEach(function(a){
    var badge = a.querySelector('.badge');
    links.push({ label: a.textContent.replace(badge ? badge.textContent : '', '').trim(), group: a.dataset.group, href: a.href });
  });
  function render(){
    var q = qi.value.trim().toLowerCase();
    if (!q) { qj.classList.remove('show'); return; }
    var hits = links.filter(function(l){ return (l.label + ' ' + l.group).toLowerCase().indexOf(q) > -1; }).slice(0, 8);
    sel = hits.length ? 0 : -1;
    qj.innerHTML = hits.length
      ? hits.map(function(h, i){ return '<a href="' + h.href + '" class="' + (i === 0 ? 'sel' : '') + '"><span>' + h.label.replace(/</g,'&lt;') + '</span><small>' + h.group + '</small></a>'; }).join('')
      : '<div class="none">No matching pages</div>';
    qj.classList.add('show');
  }
  qi.addEventListener('input', render);
  qi.addEventListener('keydown', function(e){
    var items = qj.querySelectorAll('a');
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
      e.preventDefault();
      if (!items.length) return;
      sel = (sel + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
      items.forEach(function(a, i){ a.classList.toggle('sel', i === sel); });
    } else if (e.key === 'Enter' && items[sel]) {
      e.preventDefault(); location.href = items[sel].href;
    } else if (e.key === 'Escape') { qj.classList.remove('show'); qi.blur(); }
  });
  document.addEventListener('click', function(e){ if (!qj.contains(e.target) && e.target !== qi) qj.classList.remove('show'); });
  document.addEventListener('keydown', function(e){
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); qi.focus(); qi.select(); }
    else if (e.key === 'Escape') closeDrawer();
  });

  /* Hide the bottom bar while the on-screen keyboard is open */
  var typing = 'INPUT,SELECT,TEXTAREA';
  document.addEventListener('focusin', function(e){
    if (typing.indexOf(e.target.tagName) > -1 && !/^(checkbox|radio|button|submit)$/.test(e.target.type || '')) body.classList.add('kb-open');
  });
  document.addEventListener('focusout', function(){
    setTimeout(function(){
      var a = document.activeElement;
      if (!a || typing.indexOf(a.tagName) === -1) body.classList.remove('kb-open');
    }, 120);
  });

  /* Alerts: dismiss button, success fades out */
  document.querySelectorAll('.alert').forEach(function(al){
    var x = document.createElement('button');
    x.type = 'button'; x.className = 'x'; x.setAttribute('aria-label', 'Dismiss'); x.innerHTML = '&times;';
    function gone(){ al.classList.add('out'); setTimeout(function(){ al.remove(); }, 300); }
    x.addEventListener('click', gone); al.appendChild(x);
    if (al.classList.contains('ok')) setTimeout(gone, 7000);
  });

  /* Thin progress bar while navigating */
  var bar = $('#navProgress');
  document.addEventListener('click', function(e){
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || a.target === '_blank' || e.ctrlKey || e.metaKey || e.shiftKey) return;
    var u = a.getAttribute('href');
    if (!u || u.charAt(0) === '#' || /^(mailto|tel|javascript)/.test(u)) return;
    bar.style.opacity = 1; bar.style.width = '70%';
  });
  window.addEventListener('pageshow', function(){ bar.style.opacity = 0; bar.style.width = 0; });

  /* Preloader */
  var pl = $('#preloader');
  if (pl) {
    var hide = function(){ pl.classList.add('done'); };
    if (root.classList.contains('pl-seen')) hide();
    else if (document.readyState === 'complete') setTimeout(hide, 700);
    else window.addEventListener('load', function(){ setTimeout(hide, 700); });
    setTimeout(hide, 4000);
  }
})();
</script>
@stack('scripts')
</body>
</html>