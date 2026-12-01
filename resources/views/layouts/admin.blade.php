<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0A1F44">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin Dashboard') · GWISS</title>
<link rel="icon" type="image/png" href="https://i.imgur.com/hVYde0j.png">
<link rel="shortcut icon" type="image/png" href="https://i.imgur.com/hVYde0j.png">
<link rel="apple-touch-icon" href="https://i.imgur.com/hVYde0j.png">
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
    // Show the full splash only once per browser session
    try{
      if (sessionStorage.getItem('gwiss_pl')) document.documentElement.classList.add('pl-seen');
      else sessionStorage.setItem('gwiss_pl','1');
    }catch(e){}
  })();
</script>
<style>
:root{
  --brand-navy:        #0A1F44;
  --brand-navy-deep:   #061530;
  --brand-navy-soft:   #102a5c;
  --brand-gold:        #C9A227;
  --brand-gold-light:  #E8C766;
  --brand-gold-deep:   #8B6B12;
  --brand-crimson:     #8B1E2D;
  --brand-cream:       #F7F1E3;
  --brand-parchment:   #F3ECDD;

  --bg:        #F4EFE3;
  --bg-tint:   #EDE6D4;
  --card:      #FFFFFF;
  --ink:       #0A1F44;
  --ink-soft:  #33405A;
  --muted:     #6B748A;
  --line:        rgba(10,31,68,.10);
  --line-strong: rgba(10,31,68,.18);
  --line-gold:   rgba(201,162,39,.30);

  --side: 280px;
  --top:  68px;
  --tab:  64px;
  --r:    18px;
  --r-sm: 12px;
  --ease:   cubic-bezier(.22,.61,.36,1);
  --spring: cubic-bezier(.34,1.56,.64,1);
  --head: 'Cormorant Garamond', Georgia, serif;
  --body: 'Inter', system-ui, sans-serif;
  --shadow-sm: 0 1px 2px rgba(10,31,68,.05), 0 2px 8px -4px rgba(10,31,68,.08);
  --shadow-md: 0 4px 12px -6px rgba(10,31,68,.12), 0 12px 32px -16px rgba(10,31,68,.18);
  --shadow-lg: 0 16px 40px -20px rgba(10,31,68,.28);
  --grad-gold: linear-gradient(135deg, var(--brand-gold-light), var(--brand-gold) 55%, var(--brand-gold-deep));
  --grad-navy: linear-gradient(180deg, var(--brand-navy-deep), var(--brand-navy) 140%);
  --sat: env(safe-area-inset-top,0px);
  --sab: env(safe-area-inset-bottom,0px);
}
[data-theme="dark"]{
  --bg:        #071228;
  --bg-tint:   #0D1B36;
  --card:      #0F1F3A;
  --ink:       #EAF0FA;
  --ink-soft:  #B8C4D9;
  --muted:     #7C8AA5;
  --line:        rgba(255,255,255,.09);
  --line-strong: rgba(255,255,255,.18);
  --brand-navy: #0D1F3F;
  --brand-navy-deep: #04101F;
}
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{background:var(--bg);color:var(--ink);font-family:var(--body);font-size:15px;line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden;
  background-image:
    radial-gradient(circle at 10% 0%, rgba(201,162,39,.07) 0, transparent 42%),
    radial-gradient(circle at 90% 100%, rgba(139,30,45,.05) 0, transparent 42%);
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

/* ───────── Preloader (full splash once per session) ───────── */
#preloader{
  position:fixed;inset:0;z-index:9999;display:grid;place-items:center;
  background:radial-gradient(circle at 50% 40%,var(--brand-navy-soft),var(--brand-navy-deep) 75%);
  transition:opacity .5s var(--ease),visibility .5s;
}
.pl-seen #preloader{display:none}
#preloader::before{
  content:''; position:absolute; inset:0;
  background-image:
    radial-gradient(circle at 20% 20%,rgba(201,162,39,.14) 0,transparent 45%),
    radial-gradient(circle at 80% 80%,rgba(139,30,45,.12) 0,transparent 45%);
  pointer-events:none;
}
#preloader.done{opacity:0;visibility:hidden}
.pl-box{position:relative;text-align:center;color:#fff;padding:24px}
.pl-mark{
  position:relative;width:clamp(130px,36vw,170px);height:clamp(130px,36vw,170px);
  margin:0 auto 28px;display:grid;place-items:center;
}
.pl-mark img{
  width:72%;position:relative;z-index:2;
  filter:drop-shadow(0 8px 24px rgba(0,0,0,.4));
  animation:plPulse 2.2s ease-in-out infinite;
}
.pl-mark::before,.pl-mark::after{content:'';position:absolute;inset:0;border-radius:50%}
.pl-mark::before{border:2px solid rgba(255,255,255,.1);border-top-color:var(--brand-gold);border-right-color:var(--brand-crimson);animation:plSpin 1.3s linear infinite}
.pl-mark::after{inset:14px;border:2px dashed rgba(255,255,255,.12);border-bottom-color:var(--brand-gold);animation:plSpin 2.4s linear infinite reverse;opacity:.7}
.pl-ring{position:absolute;inset:-8px;border-radius:50%;border:1px solid rgba(201,162,39,.22);animation:plRing 3s ease-in-out infinite}
@keyframes plRing{0%,100%{transform:scale(1);opacity:.4}50%{transform:scale(1.06);opacity:.9}}
.pl-box h2{font-family:var(--head);font-size:clamp(1.2rem,3.4vw,1.6rem);font-weight:700;margin-bottom:4px;color:#fff}
.pl-box p{font-size:.72rem;letter-spacing:.28em;text-transform:uppercase;color:var(--brand-cream);opacity:.8;margin-top:0}
.pl-bar{width:180px;height:3px;border-radius:3px;background:rgba(255,255,255,.1);margin:22px auto 0;overflow:hidden;position:relative}
.pl-bar i{position:absolute;height:100%;width:35%;background:var(--grad-gold);border-radius:3px;animation:plSlide 1.4s ease-in-out infinite;box-shadow:0 0 12px rgba(201,162,39,.6)}
.pl-tag{margin-top:16px;font-size:.68rem;letter-spacing:.2em;text-transform:uppercase;color:var(--brand-gold-light);opacity:.55}
@keyframes plSpin{to{transform:rotate(360deg)}}
@keyframes plPulse{50%{transform:scale(.94);opacity:.92}}
@keyframes plSlide{0%{transform:translateX(-120%)}100%{transform:translateX(420%)}}

.watermark{
  position:fixed;top:var(--top);right:0;bottom:0;left:var(--side);z-index:0;pointer-events:none;opacity:.055;
  background:url('https://i.imgur.com/hVYde0j.png') center / min(58vmin,560px) no-repeat;
  filter:grayscale(.4);
  transition:opacity .35s,left .32s var(--ease);
}

/* ───────── Sidebar / drawer ───────── */
.side{
  position:fixed;inset:0 auto 0 0;width:var(--side);background:var(--grad-navy);color:var(--brand-cream);
  display:flex;flex-direction:column;z-index:60;transition:transform .32s var(--ease);padding-top:var(--sat);
  box-shadow:4px 0 24px -12px rgba(0,0,0,.35);
}
.side::before{
  content:'';
  position:absolute;
  inset:0;
  background:url('https://i.imgur.com/hVYde0j.png') center / min(48vmin, 220px) no-repeat;
  opacity:.06;
  pointer-events:none;
  z-index:0;
  filter:grayscale(.3) brightness(1.6);
}
.side::after{content:'';position:absolute;inset:0;pointer-events:none;
  background-image:
    radial-gradient(circle at 100% 0%,rgba(201,162,39,.10) 0,transparent 55%),
    radial-gradient(circle at 0% 100%,rgba(139,30,45,.10) 0,transparent 55%)}
.brand{display:flex;align-items:center;gap:12px;padding:20px 18px;border-bottom:1px solid rgba(201,162,39,.22);
  text-decoration:none;color:#fff;position:relative;z-index:1}
.brand img{width:48px;height:48px;flex:none;filter:drop-shadow(0 4px 12px rgba(0,0,0,.35))}
.brand div{flex:1;min-width:0}
.brand b{display:block;font-family:var(--head);font-size:1.3rem;line-height:1.05;font-weight:700}
.brand span{font-size:.66rem;letter-spacing:.2em;text-transform:uppercase;color:var(--brand-gold-light);opacity:.9}
.close{display:none;width:40px;height:40px;border-radius:10px;border:1px solid rgba(201,162,39,.3);
  background:rgba(201,162,39,.10);color:var(--brand-gold-light);place-items:center;font-size:20px}
.nav{flex:1;overflow-y:auto;overscroll-behavior:contain;padding:8px 14px 20px;position:relative;z-index:1}
.grp{font-size:.66rem;font-weight:800;letter-spacing:.18em;text-transform:uppercase;
  color:var(--brand-gold-light);opacity:.7;padding:20px 10px 8px}
.nav a{display:flex;align-items:center;gap:12px;min-height:42px;padding:9px 12px;margin-bottom:2px;
  border-radius:11px;color:#d9dfea;text-decoration:none;font-size:.9rem;font-weight:500;
  position:relative;transition:background .2s,color .2s,transform .15s}
.nav a svg{font-size:17px;color:rgba(201,162,39,.7);transition:color .2s}
.nav a:hover{background:rgba(201,162,39,.08);color:#fff}
.nav a:hover svg{color:var(--brand-gold-light)}
.nav a.on{background:linear-gradient(90deg,rgba(201,162,39,.22),rgba(201,162,39,.05));color:#fff;box-shadow:inset 0 1px 0 rgba(201,162,39,.18)}
.nav a.on svg{color:var(--brand-gold)}
.nav a.on::before{content:'';position:absolute;left:-14px;top:9px;bottom:9px;width:4px;border-radius:0 4px 4px 0;
  background:var(--grad-gold);box-shadow:0 0 12px rgba(201,162,39,.7)}
.nav .badge{margin-left:auto;background:var(--brand-crimson);color:#fff;font-size:.68rem;font-weight:700;
  padding:2px 8px;border-radius:999px;min-width:22px;text-align:center}
.side-foot{padding:16px 20px calc(16px + var(--sab));border-top:1px solid rgba(201,162,39,.22);
  text-align:center;position:relative;z-index:1}
.side-foot em{display:block;font-family:var(--head);font-size:1rem;color:var(--brand-gold-light);
  letter-spacing:.04em;font-style:normal;font-weight:600}
.side-foot small{font-size:.68rem;color:rgba(247,241,227,.55)}
.overlay{position:fixed;inset:0;background:rgba(3,6,15,.65);backdrop-filter:blur(3px);z-index:55;
  opacity:0;pointer-events:none;transition:opacity .3s}
body.nav-open .overlay{opacity:1;pointer-events:auto}

/* ───────── Top bar ───────── */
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
.icon-btn:hover{border-color:var(--brand-gold);color:var(--brand-gold-deep)}
.icon-btn:active{transform:scale(.96)}
.burger,.top-brand,.top-title{display:none}
.top-brand img{width:36px;height:36px}
.top-title{flex:1;min-width:0;font-family:var(--head);font-size:1.3rem;font-weight:700;line-height:1.1;
  color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.search{flex:1;max-width:460px;position:relative;display:flex;align-items:center;gap:8px}
.search>svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:16px;pointer-events:none}
.search input{width:100%;height:42px;border-radius:12px;border:1px solid var(--line);background:var(--bg-tint);
  padding:0 14px 0 42px;font:inherit;font-size:.92rem;outline:0;color:var(--ink);
  transition:border-color .2s,background .2s,box-shadow .2s}
.search input:focus{border-color:var(--brand-gold);background:var(--card);box-shadow:0 0 0 4px rgba(201,162,39,.14)}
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

/* ───────── Page ───────── */
.page{padding:28px clamp(16px,3vw,36px) 40px;width:100%;max-width:1440px;flex:1;margin:0 auto;position:relative;z-index:1}
.page-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:24px}
.page-head h1{font-family:var(--head);font-size:clamp(1.8rem,4vw,2.4rem);line-height:1.1;
  color:var(--ink);letter-spacing:-.015em;font-weight:700}
.page-head p{color:var(--muted);font-size:.92rem;margin-top:6px}
.page-head>div:last-child{display:flex;gap:10px;flex-wrap:wrap}
.page-head>div:last-child:empty{display:none}
.foot{padding:20px clamp(16px,3vw,36px);border-top:1px solid var(--line);font-size:.8rem;color:var(--muted);
  display:flex;justify-content:space-between;gap:6px 14px;flex-wrap:wrap;
  background:color-mix(in srgb,var(--card) 50%,transparent)}
.alert{display:flex;gap:10px;padding:14px 16px;border-radius:12px;margin-bottom:18px;font-size:.9rem;border:1px solid}
.alert.ok{background:#ecfdf5;border-color:#a7f3d0;color:#065f46}
.alert.bad{background:#fef2f2;border-color:#fecaca;color:#991b1b}
.alert ul{margin:6px 0 0 18px}

.card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow-sm)}
.card-h{display:flex;justify-content:space-between;align-items:center;gap:10px;
  padding:18px 22px;border-bottom:1px solid var(--line)}
.card-h h2{font-family:var(--head);font-size:1.25rem;color:var(--ink);font-weight:700}
.card-b{padding:22px}
.grid{display:grid;gap:18px}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;
  min-height:44px;padding:10px 18px;border-radius:12px;font-weight:600;font-size:.9rem;
  text-decoration:none;transition:transform .15s,box-shadow .2s,background .2s;
  white-space:nowrap;border:1px solid transparent}
.btn:hover{transform:translateY(-1px)}
.btn-gold{background:var(--brand-gold);color:var(--brand-navy);box-shadow:0 10px 24px -12px rgba(201,162,39,.7)}
.btn-gold:hover{background:var(--brand-gold-light)}
.btn-crimson{background:linear-gradient(135deg,var(--brand-crimson),#6E0F22);color:#fff}
.btn-navy{background:var(--brand-navy);color:#fff}
.btn-ghost{background:var(--card);border-color:var(--line);color:var(--ink)}
.btn-ghost:hover{background:var(--bg-tint)}

/* ───────── Mobile bottom tab bar ───────── */
.tabbar{display:none}
.tab{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;
  min-height:var(--tab);padding:8px 2px 6px;border-radius:14px;
  color:rgba(247,241,227,.6);font-size:.66rem;font-weight:600;letter-spacing:.01em;
  text-decoration:none;transition:color .2s,background .2s}
.tab svg{font-size:22px;transition:transform .25s var(--spring)}
.tab:active{background:rgba(255,255,255,.06)}
.tab.on{color:var(--brand-gold-light)}
.tab.on svg{transform:translateY(-2px) scale(1.08)}
.tab.on::before{content:'';position:absolute;top:0;left:50%;width:30px;height:3px;transform:translateX(-50%);
  border-radius:0 0 4px 4px;background:var(--grad-gold);box-shadow:0 2px 10px rgba(201,162,39,.7)}
.tab .tb{position:absolute;top:6px;left:calc(50% + 6px);min-width:18px;height:18px;padding:0 5px;border-radius:99px;
  background:var(--brand-crimson);color:#fff;font-size:.62rem;font-weight:700;line-height:1;
  display:grid;place-items:center;border:2px solid #061530}

/* ───────── Responsive ───────── */
@media (max-width:1024px){
  .side{transform:translateX(-102%);width:min(86vw,320px);box-shadow:20px 0 60px -20px rgba(0,0,0,.6)}
  body.nav-open .side{transform:none}
  .close{display:grid}
  .main{margin-left:0}
  .watermark{left:0}
  .burger{display:grid}
  .chip{display:none}
}
@media (max-width:820px){
  /* app-style bottom navigation */
  .tabbar{
    display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:2px;
    position:fixed;left:0;right:0;bottom:0;z-index:50;
    padding:4px 8px calc(4px + var(--sab));
    background:linear-gradient(180deg,rgba(10,31,68,.96),rgba(6,21,48,.98));
    -webkit-backdrop-filter:blur(16px) saturate(160%);backdrop-filter:blur(16px) saturate(160%);
    border-top:1px solid rgba(201,162,39,.28);
    border-radius:20px 20px 0 0;
    box-shadow:0 -12px 32px -14px rgba(3,6,15,.55);
    transition:transform .25s var(--ease);
  }
  body.kb-open .tabbar{transform:translateY(110%)}
  .page{padding-bottom:calc(var(--tab) + 28px + var(--sab))}
  .foot{padding-bottom:calc(var(--tab) + 20px + var(--sab))}
  .watermark{bottom:var(--tab)}
}
@media (max-width:720px){
  :root{--top:60px}
  .top{gap:8px}
  .top-brand{display:block}
  .top-title{display:block}
  .sp{display:none}
  .user-btn .who,.user-btn>svg{display:none}
  .user-btn{padding:0 3px;border-radius:50%;height:42px;width:42px}
  .avatar{width:34px;height:34px}
  .search{display:none}
  .page{padding-top:16px;padding-left:14px;padding-right:14px}
  .page-head{margin-bottom:16px;align-items:stretch}
  .page-head h1{display:none}              /* title already shown in the top bar */
  .page-head p{margin-top:0}
  .page-head>div:last-child{width:100%}
  .page-head>div:last-child .btn{flex:1}
  .card{border-radius:14px}
  .card-h{padding:14px 16px}
  .card-b{padding:16px}
  .menu{position:fixed;left:12px;right:12px;top:calc(var(--top) + var(--sat) + 6px);min-width:0}
  .foot{flex-direction:column;text-align:center;align-items:center}
}
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.01ms!important;transition-duration:.01ms!important}
}
@media print{
  .side,.top,.tabbar,.overlay,.watermark,.foot,#preloader{display:none!important}
  .main{margin:0}
}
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
        ['Classes',    'i-grid',  'portal/admin/classes',    'portal/admin/classes*'],
        ['Subjects',   'i-book',  'portal/admin/subjects',   'portal/admin/subjects*'],
        ['Timetable',  'i-cal',   'portal/admin/timetable',  'portal/admin/timetable*'],
        ['Attendance', 'i-check', 'portal/admin/attendance', 'portal/admin/attendance*'],
        ['Results',    'i-award', 'portal/admin/results',    'portal/admin/results'],
    ],
    'Examinations' => [
        ['Exams',            'i-clipboard', 'portal/admin/exams',          'portal/admin/exams*'],
        ['Exam Timetable',   'i-cal',       'portal/admin/exams/timetable','portal/admin/exams/timetable*'],
        ['Exam Score Entry', 'i-edit',      'portal/admin/scores',         'portal/admin/scores*'],
        ['Exam Results',     'i-award',     'portal/admin/exam-results',   'portal/admin/exam-results*'],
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
@endphp

{{-- Preloader --}}
<div id="preloader" role="status" aria-live="polite">
  <div class="pl-box">
    <div class="pl-mark">
      <div class="pl-ring"></div>
      <img src="https://i.imgur.com/hVYde0j.png" alt="">
    </div>
    <h2>GWISS Admin</h2>
    <p>Control Center</p>
    <div class="pl-bar"><i></i></div>
    <div class="pl-tag">In God We Trust</div>
  </div>
</div>
<div class="watermark" aria-hidden="true"></div>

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
</svg>

<aside class="side" id="side" aria-label="Admin navigation">
  <div class="brand">
    <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest">
    <div><b>GWISS</b><span>Admin Console</span></div>
    <button type="button" class="close" id="closeNav" aria-label="Close menu"><svg class="i"><use href="#i-x"/></svg></button>
  </div>
  <nav class="nav" id="sideNav">
    @foreach ($nav as $group => $items)
      <div class="grp">{{ $group }}</div>
      @foreach ($items as $item)
        <a href="{{ url($item[2]) }}" class="{{ request()->is(...(array) $item[3]) ? 'on' : '' }}">
          <svg class="i"><use href="#{{ $item[1] }}"/></svg>
          {{ $item[0] }}
          @if (!empty($item[4]) && $item[4] > 0)
            <span class="badge">{{ $item[4] }}</span>
          @endif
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
    <a href="{{ url('/portal/admin') }}" class="top-brand" aria-label="Dashboard"><img src="https://i.imgur.com/hVYde0j.png" alt=""></a>
    <span class="top-title">@yield('page_title', 'Admin Dashboard')</span>

    <label class="search">
      <svg class="i"><use href="#i-search"/></svg>
      <input type="search" placeholder="Search users, students, staff, exams…" aria-label="Search">
    </label>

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
  var body = document.body, burger = $('#burger'), more = $('#tabMore');

  function setExpanded(on){
    [burger, more].forEach(function(b){ if (b) b.setAttribute('aria-expanded', on ? 'true' : 'false'); });
  }
  function openNav(){
    body.classList.add('nav-open'); setExpanded(true);
    var active = $('#sideNav a.on');
    if (active && active.scrollIntoView) setTimeout(function(){ active.scrollIntoView({block:'center'}); }, 320);
  }
  function closeNav(){ body.classList.remove('nav-open'); setExpanded(false); }
  function toggleNav(){ body.classList.contains('nav-open') ? closeNav() : openNav(); }

  burger.addEventListener('click', toggleNav);
  if (more) more.addEventListener('click', toggleNav);
  $('#closeNav').addEventListener('click', closeNav);
  $('#overlay').addEventListener('click', closeNav);
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeNav(); });

  var btn = $('#userBtn'), menu = $('#userMenu');
  function setMenu(on){ menu.classList.toggle('show', on); btn.setAttribute('aria-expanded', on); }
  btn.addEventListener('click', function(e){ e.stopPropagation(); setMenu(!menu.classList.contains('show')); });
  document.addEventListener('click', function(e){ if (!menu.contains(e.target)) setMenu(false); });

  var themeBtn = $('#themeBtn'), themeIcon = $('#themeIcon');
  function setTheme(t){
    try { localStorage.setItem('gwiss_theme', t); } catch(e){}
    var dark = t === 'dark';
    document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
    themeIcon.innerHTML = '<use href="#i-' + (dark ? 'sun' : 'moon') + '"/>';
  }
  setTheme(document.documentElement.getAttribute('data-theme'));
  themeBtn.addEventListener('click', function(){
    var cur = document.documentElement.getAttribute('data-theme');
    setTheme(cur === 'dark' ? 'light' : 'dark');
  });

  // Hide the bottom bar while the on-screen keyboard is open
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

  var pl = $('#preloader');
  if (pl) {
    var hide = function(){ pl.classList.add('done'); };
    if (document.documentElement.classList.contains('pl-seen')) hide();
    else if (document.readyState === 'complete') setTimeout(hide, 900);
    else window.addEventListener('load', function(){ setTimeout(hide, 900); });
    setTimeout(hide, 4000);
  }
})();
</script>
@stack('scripts')
</body>
</html>