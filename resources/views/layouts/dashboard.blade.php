<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#062E4E">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') · GWISS Staff Portal</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="icon" type="image/png" href="https://i.imgur.com/hVYde0j.png">
<link rel="shortcut icon" type="image/png" href="https://i.imgur.com/hVYde0j.png">
<link rel="apple-touch-icon" href="https://i.imgur.com/hVYde0j.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<script>
  (function(){
    try{
      var t = localStorage.getItem('gwiss_theme') || 'auto';
      var dark = t === 'dark' || (t === 'auto' && matchMedia('(prefers-color-scheme:dark)').matches);
      document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
    }catch(e){}
    try{ if(sessionStorage.getItem('gwiss_splash')) document.documentElement.classList.add('no-splash'); }catch(e){}
    try{ if(localStorage.getItem('gwiss_side')==='hidden') document.documentElement.classList.add('side-hidden'); }catch(e){}
  })();
</script>
<noscript><style>#preloader{display:none!important}</style></noscript>
<style>
:root{
  /* Logo palette: deep navy, crimson, silver, ember flame */
  --brand-navy:#062E4E; --brand-navy-deep:#041F36; --brand-navy-soft:#0D4570; --brand-navy-ink:#020814;
  --brand-silver:#B4B9C2; --ember:#F47B20;
  --accent:#9A0E18; --accent-2:#C8323C; --accent-deep:#7A0A12; --accent-soft:#FBE9EB;
  /* Legacy tokens kept for existing page views */
  --brand-gold:#D4AF37; --brand-gold-light:#F0D77A; --brand-gold-deep:#8B6B12;
  --brand-crimson:#9A0E18; --brand-crimson-deep:#6E0A12; --brand-cream:#F7F1E3; --brand-parchment:#F3ECDD;
  --gold-soft:#FBF1CF; --line-gold:rgba(212,175,55,.30);
  --grad-gold:linear-gradient(135deg,var(--accent-2),var(--accent) 55%,var(--accent-deep));

  --bg:#F3F6FA; --bg-tint:#E8EEF5; --card:#FFFFFF;
  --ink:#0A1226; --ink-soft:#33405A; --muted:#667189;
  --line:#E1E5EF; --line-strong:#CBD2E2; --ok:#1F7A5C;

  --side:268px; --top:64px; --tab:62px; --r:16px; --r-sm:10px;
  --ease:cubic-bezier(.22,.61,.36,1); --spring:cubic-bezier(.34,1.56,.64,1);
  --head:'Fraunces',Georgia,serif; --body:'DM Sans',system-ui,sans-serif; --mono:'JetBrains Mono',ui-monospace,monospace;
  --shadow-sm:0 1px 2px rgba(10,31,68,.05),0 2px 8px -4px rgba(10,31,68,.08);
  --shadow-md:0 4px 12px -6px rgba(10,31,68,.12),0 12px 32px -16px rgba(10,31,68,.18);
  --shadow-lg:0 16px 40px -20px rgba(10,31,68,.28);
  --sat:env(safe-area-inset-top,0px); --sab:env(safe-area-inset-bottom,0px);
  --wm-opacity:.055; --crest:url('https://i.imgur.com/hVYde0j.png');
}
[data-theme="dark"]{
  --bg:#070F20; --bg-tint:#0E1A33; --card:#0F1D38;
  --ink:#EAF0FA; --ink-soft:#B8C4D9; --muted:#8190AB;
  --line:rgba(255,255,255,.09); --line-strong:rgba(255,255,255,.18); --ok:#4CC79A;
  --brand-navy:#08233D; --brand-navy-deep:#031624; --brand-navy-soft:#12426B;
  --accent:#E0525C; --accent-2:#F07780; --accent-deep:#F4A0A6; --accent-soft:rgba(224,82,92,.16);
  --shadow-sm:0 1px 2px rgba(0,0,0,.3),0 2px 8px -4px rgba(0,0,0,.4);
  --shadow-md:0 4px 12px -6px rgba(0,0,0,.4),0 12px 32px -16px rgba(0,0,0,.5);
  --shadow-lg:0 16px 40px -20px rgba(0,0,0,.7);
  --wm-opacity:.07;
}
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
*{scrollbar-width:thin;scrollbar-color:var(--line-strong) transparent}
*::-webkit-scrollbar{width:10px;height:10px}
*::-webkit-scrollbar-thumb{background:var(--line-strong);border-radius:10px;border:2px solid transparent;background-clip:padding-box}
body{background:var(--bg);color:var(--ink);font-family:var(--body);font-size:15px;line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden;transition:background .3s,color .3s}
body.nav-open,body.drawer-open{overflow:hidden}
a{color:inherit}
button{font-family:inherit;cursor:pointer;border:0;background:none;color:inherit}
img{max-width:100%;display:block}
svg.i{width:1em;height:1em;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
:focus-visible{outline:2px solid var(--accent-2);outline-offset:3px;border-radius:8px}
.skip{position:absolute;left:-999px;top:8px;background:var(--brand-navy);color:#fff;padding:8px 14px;border-radius:8px;z-index:10000}
.skip:focus{left:8px}

/* Splash + page progress */
#preloader{position:fixed;inset:0;z-index:9999;display:grid;place-items:center;background:var(--brand-navy);transition:opacity .5s var(--ease),visibility .5s}
#preloader.done{opacity:0;visibility:hidden}
.no-splash #preloader{display:none}
.pl-box{text-align:center;color:#fff;padding:24px}
.pl-box img{width:104px;margin:0 auto 20px;animation:plPulse 2s ease-in-out infinite}
.pl-box h2{font-family:var(--head);font-size:1.4rem;font-weight:700}
.pl-box p{font-size:.9rem;color:#9AA6C2;margin-top:2px}
.pl-bar{width:160px;height:3px;border-radius:3px;background:rgba(255,255,255,.12);margin:22px auto 0;overflow:hidden;position:relative}
.pl-bar i{position:absolute;height:100%;width:35%;background:var(--brand-silver);border-radius:3px;animation:plSlide 1.3s ease-in-out infinite}
@keyframes plPulse{50%{transform:scale(.94);opacity:.9}}
@keyframes plSlide{0%{transform:translateX(-120%)}100%{transform:translateX(420%)}}
#navbar{position:fixed;top:0;left:0;height:3px;width:0;opacity:0;z-index:9998;background:linear-gradient(90deg,var(--accent),var(--ember));transition:width 8s cubic-bezier(.1,.7,.2,1),opacity .3s}

/* Crest watermark (page + sidebar) */
.watermark{position:fixed;top:var(--top);right:0;bottom:0;left:var(--side);z-index:0;pointer-events:none;opacity:var(--wm-opacity);background:var(--crest) center / min(58vmin,560px) no-repeat;transition:left .3s var(--ease),opacity .3s}
.side-hidden .watermark{left:0}

/* Sidebar */
.side{position:fixed;inset:0 auto 0 0;width:var(--side);background:var(--card);border-right:1px solid var(--line);display:flex;flex-direction:column;z-index:60;transition:transform .3s var(--ease);padding-top:var(--sat);overflow:hidden}
.side::before{content:'';position:absolute;inset:0;background:var(--crest) center 72% / 190px no-repeat;opacity:.06;pointer-events:none}
.side>*{position:relative;z-index:1}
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
.nav a.on svg{color:var(--accent)}
[data-theme="dark"] .nav a.on svg{color:#fff}
.nav .badge{margin-left:auto;background:var(--accent);color:#fff;font-size:.72rem;font-weight:700;padding:1px 8px;border-radius:999px;min-width:22px;text-align:center}
.side-foot{padding:14px 20px calc(14px + var(--sab));border-top:1px solid var(--line)}
.side-foot em{display:block;font:italic 600 .95rem var(--head);color:var(--accent-deep)}
[data-theme="dark"] .side-foot em{color:var(--brand-silver)}
.side-foot small{font-size:.76rem;color:var(--muted)}
.overlay{position:fixed;inset:0;background:rgba(3,6,15,.55);backdrop-filter:blur(3px);z-index:55;opacity:0;pointer-events:none;transition:opacity .3s}
body.nav-open .overlay{opacity:1;pointer-events:auto}

/* Top bar */
.main{margin-left:var(--side);min-width:0;min-height:100vh;min-height:100dvh;display:flex;flex-direction:column;position:relative;z-index:1;transition:margin .3s var(--ease)}
.side-hidden .main{margin-left:0}
.side-hidden .side{transform:translateX(-102%)}
.top{position:sticky;top:0;z-index:40;height:calc(var(--top) + var(--sat));padding:var(--sat) clamp(16px,3vw,32px) 0;display:flex;align-items:center;gap:10px;background:color-mix(in srgb,var(--bg) 85%,transparent);backdrop-filter:blur(14px) saturate(160%);border-bottom:1px solid var(--line)}
.icon-btn{width:42px;height:42px;border-radius:12px;border:1px solid var(--line);background:var(--card);color:var(--ink);display:grid;place-items:center;font-size:19px;position:relative;transition:border-color .2s,transform .15s;flex:none}
.icon-btn:hover{border-color:var(--brand-navy)}
.icon-btn:active{transform:scale(.96)}
.top-brand,.s-btn{display:none}
.top-brand img{width:34px;height:34px}
.search{width:min(440px,100%);position:relative}
.search>svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:16px;pointer-events:none}
.search input{width:100%;height:42px;border-radius:999px;border:1px solid var(--line);background:var(--card);padding:0 70px 0 42px;font:inherit;font-size:.92rem;color:var(--ink);outline:0;cursor:pointer}
.search input::placeholder{color:var(--muted)}
.search input:hover{border-color:var(--brand-navy)}
.search kbd{position:absolute;right:12px;top:50%;transform:translateY(-50%);font:600 .72rem var(--body);color:var(--muted);border:1px solid var(--line);border-radius:6px;padding:1px 6px;pointer-events:none}
.sp{flex:1}
.term-chip{display:inline-flex;align-items:center;gap:8px;height:42px;padding:0 16px;border-radius:999px;background:var(--card);border:1px solid var(--line);font-size:.85rem;font-weight:600;white-space:nowrap}
.term-chip svg{color:var(--accent)}
.dot{position:absolute;top:9px;right:10px;width:9px;height:9px;border-radius:50%;background:var(--accent);border:2px solid var(--card)}
.theme-toggle{overflow:hidden}
.theme-toggle .sun,.theme-toggle .moon{position:absolute;transition:transform .4s var(--ease),opacity .3s}
[data-theme="light"] .moon{transform:translateY(20px) rotate(90deg);opacity:0}
[data-theme="dark"] .sun{transform:translateY(-20px) rotate(-90deg);opacity:0}
.user{position:relative}
.user-btn{display:flex;align-items:center;gap:10px;height:46px;padding:0 12px 0 4px;border-radius:999px;border:1px solid var(--line);background:var(--card);transition:border-color .2s}
.user-btn:hover{border-color:var(--line-strong)}
.avatar{width:36px;height:36px;border-radius:50%;background:var(--brand-navy);color:#fff;box-shadow:0 0 0 2px var(--card),0 0 0 4px var(--accent);display:grid;place-items:center;font-weight:700;font-size:.82rem}
.user-btn .who{text-align:left;line-height:1.2}
.user-btn .who b{display:block;font-size:.88rem;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.user-btn .who span{font-size:.78rem;color:var(--muted)}
.menu{position:absolute;right:0;top:calc(100% + 8px);min-width:250px;max-height:calc(100vh - var(--top) - 24px);overflow-y:auto;background:var(--card);border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow-lg);padding:6px;display:none;z-index:70;animation:menuIn .18s var(--ease)}
@keyframes menuIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}
.menu.show{display:block}
.menu a,.menu button{display:flex;align-items:center;gap:10px;width:100%;min-height:42px;padding:9px 12px;border-radius:10px;font-size:.9rem;text-decoration:none;color:var(--ink);text-align:left}
.menu a:hover,.menu button:hover{background:var(--bg-tint)}
.menu .danger{color:var(--accent)}
.menu hr{border:0;border-top:1px solid var(--line);margin:6px 0}

/* Page (class names kept for child views) */
.page{padding:28px clamp(16px,3vw,32px) 40px;width:100%;max-width:1440px;flex:1;margin:0 auto;position:relative;z-index:1}
.page-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:24px}
.page-head h1{font:700 clamp(1.8rem,3.6vw,2.4rem)/1.1 var(--head);letter-spacing:-.02em}
.page-head p{color:var(--muted);margin-top:6px}
.page-head>div:last-child{display:flex;gap:10px;flex-wrap:wrap}
.page-head>div:last-child:empty{display:none}
.crumbs{display:flex;align-items:center;gap:6px;font-size:.84rem;color:var(--muted);margin-bottom:8px}
.crumbs a{text-decoration:none}.crumbs a:hover{color:var(--accent)}
.crumbs svg{font-size:12px;transform:rotate(-90deg)}
.foot{padding:18px clamp(16px,3vw,32px);border-top:1px solid var(--line);font-size:.84rem;color:var(--muted);display:flex;justify-content:space-between;gap:6px 14px;flex-wrap:wrap}
.alert{display:flex;gap:10px;padding:14px 16px;border-radius:12px;margin-bottom:18px;font-size:.92rem;border:1px solid;align-items:flex-start}
.alert.ok{background:#ECFDF5;border-color:#A7F3D0;color:#065F46}
.alert.bad{background:#FEF2F2;border-color:#FECACA;color:#991B1B}
[data-theme="dark"] .alert.ok{background:rgba(76,199,154,.12);border-color:rgba(76,199,154,.35);color:#8FE3C3}
[data-theme="dark"] .alert.bad{background:rgba(239,100,100,.12);border-color:rgba(239,100,100,.35);color:#FFB4B4}
.alert ul{margin:6px 0 0 18px}
.alert .x{margin-left:auto;font-size:18px;line-height:1;padding:2px 6px;border-radius:6px;opacity:.6}
.alert .x:hover{opacity:1}
.alert.out{opacity:0;transform:translateY(-6px);transition:opacity .3s,transform .3s}
.card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow-sm)}
.card-h{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:18px 22px;border-bottom:1px solid var(--line)}
.card-h h2{font:700 1.2rem var(--head)}
.card-b{padding:22px}
.grid{display:grid;gap:18px}
.stats{grid-template-columns:repeat(4,1fr);margin-bottom:18px}
.cols-2{grid-template-columns:1.4fr 1fr}
.stat{padding:20px;display:flex;gap:14px;align-items:center;min-width:0;transition:transform .2s,box-shadow .2s}
.stat:hover{transform:translateY(-2px);box-shadow:var(--shadow-md)}
.stat .ic{width:52px;height:52px;border-radius:14px;display:grid;place-items:center;font-size:22px;color:#fff;flex:none}
.stat b{display:block;font:700 2.2rem/1 var(--head);letter-spacing:-.02em}
.stat span{font-size:.86rem;color:var(--muted);line-height:1.3;display:block;margin-top:4px}
.c-navy{background:linear-gradient(135deg,#062E4E,#0D4570)}
.c-crimson{background:linear-gradient(135deg,#9A0E18,#C8323C)}
.c-gold{background:linear-gradient(135deg,#E8640F,#F47B20);color:#fff}
.c-steel{background:linear-gradient(135deg,#2F6FA8,#4F8FC7)}
.empty{text-align:center;padding:40px 24px;color:var(--muted);font-size:.92rem}
.empty b{display:block;color:var(--ink);margin-bottom:6px;font-weight:700}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:10px 20px;border-radius:999px;font-weight:700;font-size:.92rem;text-decoration:none;transition:transform .15s,background .2s,border-color .2s;white-space:nowrap;border:1px solid transparent}
.btn:hover{transform:translateY(-1px)}
.btn-crimson,.btn-gold{background:var(--accent);color:#fff}
.btn-crimson:hover,.btn-gold:hover{background:var(--accent-2);color:#fff}
.btn-navy{background:var(--brand-navy);color:#fff}
[data-theme="dark"] .btn-navy{background:var(--brand-navy-soft)}
.btn-ghost{background:var(--card);border-color:var(--line);color:var(--ink)}
.btn-ghost:hover{border-color:var(--brand-navy)}
.btn-light{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.3);color:#fff;backdrop-filter:blur(8px)}
.btn-light:hover{background:rgba(255,255,255,.2)}
.pill{display:inline-flex;align-items:center;gap:6px;padding:3px 12px;border-radius:999px;font-size:.8rem;font-weight:700;background:var(--bg-tint);color:var(--ink-soft)}
.pill.ok{background:rgba(31,122,92,.14);color:var(--ok)}
.pill.warn{background:rgba(244,123,32,.16);color:#B35309}
.pill.bad{background:var(--accent-soft);color:var(--accent-deep)}
.tbl{width:100%;border-collapse:collapse;font-size:.92rem}
.tbl th{text-align:left;padding:12px 16px;font-size:.82rem;font-weight:700;color:var(--muted);background:var(--bg-tint);border-bottom:1px solid var(--line);white-space:nowrap}
.tbl td{padding:13px 16px;border-bottom:1px solid var(--line);vertical-align:middle}

/* Notification drawer */
.drawer-overlay{position:fixed;inset:0;background:rgba(3,6,15,.5);backdrop-filter:blur(2px);z-index:8000;opacity:0;pointer-events:none;transition:opacity .3s}
.drawer{position:fixed;top:0;right:0;bottom:0;width:min(420px,100vw);background:var(--card);z-index:8001;box-shadow:-20px 0 60px -20px rgba(0,0,0,.4);transform:translateX(102%);transition:transform .35s var(--ease);display:flex;flex-direction:column;padding-top:var(--sat)}
body.drawer-open .drawer-overlay{opacity:1;pointer-events:auto}
body.drawer-open .drawer{transform:none}
.drawer-h{display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid var(--line);flex:none}
.drawer-h h2{font:700 1.3rem var(--head)}
.drawer-tabs{display:flex;gap:6px;padding:12px 16px;border-bottom:1px solid var(--line);flex:none}
.drawer-tab{flex:1;padding:8px 12px;border-radius:999px;font-size:.86rem;font-weight:700;color:var(--muted);text-align:center;transition:background .2s,color .2s}
.drawer-tab.on{background:var(--accent-soft);color:var(--ink)}
.drawer-b{flex:1;overflow-y:auto;padding:8px}
.notif{display:flex;gap:12px;padding:12px;border-radius:12px;text-decoration:none;color:inherit;transition:background .2s}
.notif:hover{background:var(--bg-tint)}
.notif.unread{background:var(--accent-soft)}
.notif-ic{width:38px;height:38px;border-radius:10px;display:grid;place-items:center;flex:none;color:#fff;font-size:17px}
.notif-body b{display:block;font-size:.92rem;margin-bottom:2px}
.notif-body p{font-size:.84rem;color:var(--muted);line-height:1.4}
.notif-body small{font-size:.76rem;color:var(--muted);display:block;margin-top:4px}

/* Command palette */
.cmdk{position:fixed;inset:0;z-index:9000;display:none;place-items:flex-start;padding-top:12vh;background:rgba(3,6,15,.5);backdrop-filter:blur(6px)}
.cmdk.show{display:grid;animation:fade .2s var(--ease)}
@keyframes fade{from{opacity:0}to{opacity:1}}
.cmdk-box{width:min(600px,calc(100vw - 32px));background:var(--card);border-radius:18px;box-shadow:0 24px 60px -20px rgba(0,0,0,.4);overflow:hidden;margin:0 auto;animation:pop .28s var(--spring)}
@keyframes pop{from{transform:translateY(-12px) scale(.97);opacity:0}to{transform:none;opacity:1}}
.cmdk-input{display:flex;align-items:center;gap:12px;padding:16px 20px;border-bottom:1px solid var(--line)}
.cmdk-input svg{font-size:18px;color:var(--muted)}
.cmdk-input input{flex:1;border:0;background:none;outline:0;font:inherit;font-size:1rem;color:var(--ink)}
.cmdk-input kbd{font:600 .72rem var(--body);color:var(--muted);border:1px solid var(--line);border-radius:6px;padding:2px 8px}
.cmdk-list{max-height:400px;overflow-y:auto;padding:8px}
.cmdk-item{display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:10px;font-size:.92rem;color:var(--ink-soft);text-decoration:none}
.cmdk-item:hover,.cmdk-item.sel{background:var(--accent-soft);color:var(--ink)}
.cmdk-item svg{color:var(--accent)}
[data-theme="dark"] .cmdk-item svg{color:var(--accent-2)}
.cmdk-item .k{margin-left:auto;font-size:.72rem;color:var(--muted)}
.cmdk-none{padding:24px;text-align:center;color:var(--muted);font-size:.9rem}

/* Toasts, scroll-top, FAB */
.toasts{position:fixed;bottom:20px;right:20px;z-index:9500;display:flex;flex-direction:column;gap:10px;pointer-events:none}
.toast{pointer-events:auto;min-width:280px;max-width:400px;background:var(--card);border:1px solid var(--line);border-left:4px solid var(--brand-navy);border-radius:12px;padding:14px 16px;box-shadow:var(--shadow-lg);display:flex;gap:10px;align-items:flex-start;animation:toastIn .3s var(--spring)}
.toast.success{border-left-color:var(--ok)}.toast.error{border-left-color:var(--accent)}.toast.warn{border-left-color:var(--ember)}
.toast svg{font-size:18px;flex:none;margin-top:1px}
.toast.success svg{color:var(--ok)}.toast.error svg{color:var(--accent)}.toast.warn svg{color:var(--ember)}
.toast-body{flex:1;font-size:.9rem;line-height:1.4}
@keyframes toastIn{from{transform:translateX(120%);opacity:0}to{transform:none;opacity:1}}
.toast.out{animation:toastOut .25s var(--ease) forwards}
@keyframes toastOut{to{transform:translateX(120%);opacity:0}}
.scroll-top{position:fixed;right:22px;bottom:30px;z-index:44;width:44px;height:44px;border-radius:50%;background:var(--brand-navy);color:#fff;display:grid;place-items:center;font-size:18px;box-shadow:var(--shadow-lg);opacity:0;transform:translateY(10px) scale(.9);pointer-events:none;transition:opacity .25s,transform .25s}
.scroll-top.show{opacity:1;transform:none;pointer-events:auto}
.scroll-top:hover{background:var(--accent)}
.fab{display:none;position:fixed;right:16px;bottom:calc(var(--tab) + 28px + var(--sab));z-index:46;width:56px;height:56px;border-radius:50%;background:var(--accent);color:#fff;place-items:center;font-size:24px;box-shadow:0 12px 30px -8px rgba(154,14,24,.6);transition:transform .2s var(--spring)}
.fab:hover{transform:scale(1.06)}

/* Quick actions modal */
.quick-modal{position:fixed;inset:0;z-index:9200;display:none;place-items:center;background:rgba(3,6,15,.55);backdrop-filter:blur(6px);padding:16px}
.quick-modal.show{display:grid;animation:fade .25s var(--ease)}
.quick-modal-box{width:min(680px,100%);background:var(--card);border-radius:22px;box-shadow:0 32px 80px -24px rgba(0,0,0,.5);overflow:hidden;animation:pop .3s var(--spring);display:flex;flex-direction:column;max-height:min(90vh,640px)}
.quick-modal-head{display:flex;align-items:center;justify-content:space-between;padding:18px 22px;border-bottom:1px solid var(--line);flex:none}
.quick-modal-head h2{font:700 1.35rem var(--head);display:flex;align-items:center;gap:10px}
.quick-modal-head h2 svg{color:var(--accent)}
.quick-modal-body{padding:22px;overflow-y:auto;flex:1}
.quick-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.quick-item{display:flex;flex-direction:column;align-items:flex-start;gap:6px;padding:16px 14px;border-radius:16px;border:1px solid transparent;background:var(--bg-tint);text-decoration:none;color:var(--ink);transition:transform .2s,border-color .2s,background .2s}
.quick-item:hover{transform:translateY(-2px);border-color:var(--accent);background:var(--card)}
.quick-ic{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;font-size:20px;color:#fff;margin-bottom:4px}
.quick-item b{font-size:.92rem;line-height:1.3}
.quick-item small{font-size:.8rem;color:var(--muted);line-height:1.35}
@media(max-width:600px){.quick-grid{grid-template-columns:repeat(2,1fr);gap:10px}.quick-modal-body{padding:16px}.quick-modal-head{padding:14px 16px}}
@media(max-width:380px){.quick-grid{grid-template-columns:1fr}}

.tabbar{display:none}
.tab{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;min-height:var(--tab);padding:8px 2px 6px;border-radius:16px;color:var(--muted);font-size:.72rem;font-weight:600;text-decoration:none;transition:color .2s,background .2s}
.tab svg{font-size:22px}
.tab.on{color:var(--ink);background:var(--accent-soft)}

@media (max-width:1100px){.stats{grid-template-columns:repeat(2,1fr)}}
@media (max-width:1024px){
  .watermark{left:0}
  .side{transform:translateX(-102%);width:min(86vw,320px);box-shadow:20px 0 60px -20px rgba(0,0,0,.5)}
  body.nav-open .side{transform:none}
  .close{display:grid}
  .main,.side-hidden .main{margin-left:0}
  .side-hidden .side{transform:translateX(-102%)}
  body.nav-open.side-hidden .side{transform:none}
  .cols-2{grid-template-columns:1fr}
  .term-chip,.search kbd{display:none}
}
@media (max-width:820px){
  .watermark{bottom:var(--tab)}
  .tabbar{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:2px;position:fixed;left:10px;right:10px;bottom:calc(10px + var(--sab));z-index:50;padding:5px;background:var(--card);border:1px solid var(--line);border-radius:22px;box-shadow:var(--shadow-lg)}
  .fab{display:grid}
  .scroll-top{display:none}
  .page{padding-bottom:calc(var(--tab) + 40px + var(--sab))}
  .foot{padding-bottom:calc(var(--tab) + 30px + var(--sab))}
  .toasts{left:12px;right:12px;bottom:calc(var(--tab) + 28px + var(--sab))}
  .toast{min-width:0;width:100%}
}
@media (max-width:720px){
  :root{--top:58px}
  .top-brand,.s-btn{display:grid}
  .top-brand{display:block}
  .search{display:none}
  .user-btn .who,.user-btn>svg{display:none}
  .user-btn{padding:0 3px;width:42px;height:42px}
  .avatar{width:34px;height:34px}
  .page{padding-top:16px;padding-left:14px;padding-right:14px}
  .page-head{margin-bottom:16px;align-items:stretch}
  .page-head>div:last-child{width:100%}
  .page-head>div:last-child .btn{flex:1}
  .grid{gap:12px}.stats{gap:10px}
  .stat{padding:14px;flex-direction:column;align-items:flex-start;gap:10px}
  .stat .ic{width:42px;height:42px;font-size:19px}
  .stat b{font-size:1.8rem}
  .card{border-radius:14px}
  .card-h{padding:14px 16px}.card-b{padding:16px}
  .menu{position:fixed;left:12px;right:12px;top:calc(var(--top) + var(--sat) + 6px);min-width:0}
  .foot{flex-direction:column;text-align:center;align-items:center}
  .drawer{width:100vw}
}
.main>*,.page>*{min-width:0;max-width:100%}
.page{min-width:0}
@media (max-width:520px){
  .top{gap:6px;padding-left:10px;padding-right:10px}
  .top-brand,.top .msg-btn{display:none}
  .icon-btn{width:40px;height:40px}
  .page{padding-left:12px;padding-right:12px}
  .btn{white-space:normal;text-align:center}
  .card-h{flex-wrap:wrap}
}
@media (max-width:380px){.stats{grid-template-columns:1fr}.stat{flex-direction:row;align-items:center}}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important}}
@media print{.side,.top,.tabbar,.watermark,.cmdk,.overlay,#preloader,.scroll-top,.fab,.toasts,.drawer,.drawer-overlay,.quick-modal{display:none!important}.main{margin:0}body{background:#fff;color:#000}}
</style>
@stack('styles')
</head>
<body>

@php
  $user = auth()->user();
  $initials = collect(explode(' ', trim($user->name ?? 'Staff')))->filter()->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->take(2)->implode('');
  $roleLabel = optional($user->staff ?? null)->position ?: 'Staff';

  // Unread messages (set by the View::composer in AppServiceProvider)
  $unreadMsgs = (int) ($unreadMessages ?? 0);

  // Safely resolve hybrid route names (returns '#' if missing)
  $hybridRoute = function ($name, $fallback = '#') {
      return \Illuminate\Support\Facades\Route::has($name) ? route($name) : $fallback;
  };

  $nav = [
    'Overview'      => [['Dashboard', 'i-home', 'staff/dashboard', 'staff/dashboard']],
    'Teaching'      => [
      ['My Classes',   'i-users',     'staff/classes',      'staff/classes*'],
      ['My Subjects',  'i-book',      'staff/subjects',     'staff/subjects*'],
      ['Attendance',   'i-check',     'staff/attendance',   'staff/attendance*'],
      ['Lesson Plans', 'i-book',      'staff/lesson-plans', 'staff/lesson-plans*'],
      ['Assignments',  'i-clipboard', 'staff/assignments',  'staff/assignments*'],
      ['Resources',    'i-file',      'staff/resources',    'staff/resources*'],
    ],
    'Timetable'     => [
      ['View Timetable',   'i-cal',  'staff/timetable',      'staff/timetable'],
      ['Upload Timetable', 'i-plus', 'staff/timetable#upload', 'staff/timetable/*'],
    ],
    'Media'         => [
      ['Video Library', 'i-monitor', 'staff/videos',        'staff/videos'],
      ['Upload Video',  'i-plus',    'staff/videos/upload', 'staff/videos/upload*'],
    ],
    'Assessment'    => [
      ['Score Entry',         'i-edit',      'staff/scores',        'staff/scores*'],
      ['Exams',               'i-clipboard', 'staff/exams',         'staff/exams*'],
      ['CBT Exams',           'i-monitor',   'staff/exams',         'staff/exams*'],
      ['Exam Score Entry',    'i-edit',      'staff/scores',        'staff/exam-scores*'],
      ['Results',             'i-award',     'staff/results',       'staff/results*'],
      ['Results Uploads',     'i-file',      'staff/results/uploads', 'staff/results/uploads*'],
      ['Performance Reports', 'i-chart',     'staff/reports',       'staff/reports*'],
      ['Uploaded Results',    'i-file',      'staff/results/uploads/view', 'staff/results/uploads/view*'],
    ],
    // HYBRID EXAM PORTAL — STAFF (URLs: /staff/hybrid/*)
    'Hybrid Exams' => [
      ['Hybrid Dashboard', 'i-hybrid', 'staff/hybrid',              'staff/hybrid'],
      ['All Papers',       'i-file',   'staff/hybrid/papers',       'staff/hybrid/papers*'],
      ['Create Paper',     'i-plus',   'staff/hybrid/papers/create','staff/hybrid/papers/create'],
      ['Grading Queue',    'i-edit',   'staff/hybrid/attempts',     'staff/hybrid/attempts*'],
    ],
    'Mid-Term Results' => [
      ['Mid-Term Dashboard', 'i-midterm',  'staff/results/midterm',          'staff/results/midterm'],
      ['Download Template',  'i-file',     'staff/results/midterm/template', 'staff/results/midterm/template'],
    ],
    'Communication' => [
      ['Announcements', 'i-message', 'staff/announcements', 'staff/announcements*'],
      ['Messages',      'i-message', 'messages',            'messages*', $unreadMsgs],
    ],
    'Account'       => [['My Profile', 'i-user', 'staff/profile', 'staff/profile*']],
  ];
  $tabs = [
    ['Home',       'i-home',  'staff/dashboard', 'staff/dashboard'],
    ['Classes',    'i-users', 'staff/classes',   'staff/classes*'],
    ['Attendance', 'i-check', 'staff/attendance','staff/attendance*'],
    ['Timetable',  'i-cal',   'staff/timetable', 'staff/timetable*'],
    ['Scores',     'i-edit',  'staff/scores',    'staff/scores*'],
  ];
  $logoutUrl = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');

  // Breadcrumb from the active nav item
  $crumbGroup = null; $crumbPage = null;
  foreach ($nav as $g => $its) { foreach ($its as $it) { if (request()->is($it[3])) { $crumbGroup = $g; $crumbPage = $it[0]; break 2; } } }

  // Real notifications (database channel). Any error just shows the empty state.
  $notifs = collect();
  try { $notifs = $user->notifications()->latest()->take(15)->get(); } catch (\Throwable $e) { $notifs = collect(); }
  $unreadDot = max((int) ($unreadCount ?? 0), $notifs->whereNull('read_at')->count());

  // Quick actions: [title, hint, icon, colour, url]
  $quick = [
    ['Take Attendance',   "Mark today's register",            'i-check',     'c-gold',    url('/staff/attendance')],
    ['Enter Scores',      'Record CA / exam marks',           'i-edit',      'c-crimson', url('/staff/scores')],
    ['New Assignment',    'Create homework / task',           'i-clipboard', 'c-navy',    url('/staff/assignments')],
    ['Lesson Plan',       'Prepare a new lesson',             'i-book',      'c-steel',   url('/staff/lesson-plans')],
    ['Upload Timetable',  'Add or update the class schedule', 'i-cal',       'c-steel',   url('/staff/timetable')],
    ['Upload Resource',   'Share a document',                 'i-file',      'c-gold',    url('/staff/resources')],
    ['Announcement',      'Post to class / staff',            'i-message',   'c-crimson', url('/staff/announcements')],
    ['New Message',       'Chat with staff, students or admin','i-message',  'c-navy',    url('/messages/new')],
    ['Inbox',             'Read your messages',               'i-message',   'c-gold',    url('/messages')],
    ['Upload Video',      'Add a lesson video',               'i-monitor',   'c-navy',    url('/staff/videos/upload')],
    ['Results Uploads',   'Import scores for your classes',   'i-upload',    'c-gold',    url('/staff/results/uploads')],
    ['Download Template', 'Results import template',          'i-file',      'c-steel',   url('/staff/results/uploads/template')],
    ['Mid-Term Results',  'Open mid-term dashboard',          'i-midterm',   'c-gold',    url('/staff/results/midterm')],
    ['Mid-Term Template', 'Download import template',        'i-file',      'c-steel',   url('/staff/results/midterm/template')],
    ['Create Hybrid Paper','Blend CBT + written questions',   'i-hybrid',    'c-navy',    $hybridRoute('staff.hybrid.papers.create')],
    ['Grade Submissions', 'Review hybrid exam attempts',      'i-edit',      'c-crimson', $hybridRoute('staff.hybrid.attempts.index')],
  ];

  // Command palette entries: [label, icon, href]
  $cmd = [
    ['Dashboard','i-home',url('/staff/dashboard')], ['My Classes','i-users',url('/staff/classes')],
    ['Attendance','i-check',url('/staff/attendance')], ['Lesson Plans','i-book',url('/staff/lesson-plans')],
    ['Assignments','i-clipboard',url('/staff/assignments')], ['Resources','i-file',url('/staff/resources')],
    ['View Timetable','i-cal',url('/staff/timetable')], ['Upload Timetable','i-plus',url('/staff/timetable').'#upload'],
    ['Video Library','i-monitor',url('/staff/videos')], ['Upload Video','i-plus',url('/staff/videos/upload')],
    ['Score Entry','i-edit',url('/staff/scores')], ['Exams','i-clipboard',url('/staff/exams')],
    ['CBT Exams','i-monitor',url('/staff/exams')], ['Exam Score Entry','i-edit',url('/staff/scores')],
    ['Results','i-award',url('/staff/results')], ['Results Uploads','i-upload',url('/staff/results/uploads')],
    ['Results Import Template','i-file',url('/staff/results/uploads/template')], ['Import Results','i-plus',url('/staff/results/uploads').'#import'],
    ['Reports','i-chart',url('/staff/reports')], ['Mid-Term Results','i-midterm',url('/staff/results/midterm')],
    ['Mid-Term Template','i-file',url('/staff/results/midterm/template')], ['Import Mid-Term Results','i-plus',url('/staff/results/midterm').'#import'],
    ['Hybrid Exam Dashboard','i-hybrid',$hybridRoute('staff.hybrid.dashboard')], ['All Hybrid Papers','i-file',$hybridRoute('staff.hybrid.papers.index')],
    ['Create Hybrid Paper','i-plus',$hybridRoute('staff.hybrid.papers.create')], ['Hybrid Grading Queue','i-edit',$hybridRoute('staff.hybrid.attempts.index')],
    ['Announcements','i-message',url('/staff/announcements')], ['Messages (Inbox)','i-message',url('/messages')],
    ['New Message','i-plus',url('/messages/new')], ['My Profile','i-user',url('/staff/profile')],
  ];

  // "g then <key>" shortcuts
  $goMap = [
    'd'=>url('/staff/dashboard'), 'a'=>url('/staff/attendance'), 's'=>url('/staff/scores'), 'c'=>url('/staff/classes'),
    'r'=>url('/staff/resources'), 'e'=>url('/staff/exams'), 'x'=>url('/staff/scores'), 'b'=>url('/staff/exams'),
    'v'=>url('/staff/videos/upload'), 't'=>url('/staff/timetable'), 'm'=>url('/staff/results/midterm'), 'u'=>url('/staff/results/uploads'),
    'h'=>$hybridRoute('staff.hybrid.dashboard'), 'n'=>$hybridRoute('staff.hybrid.papers.create'),
    'i'=>url('/messages'), 'w'=>url('/messages/new'),
  ];
@endphp

{{-- PRELOADER --}}
<div id="preloader" role="status" aria-live="polite">
  <div class="pl-box">
    <img src="https://i.imgur.com/hVYde0j.png" alt="">
    <h2>God's Wisdom International</h2>
    <p>Staff Portal</p>
    <div class="pl-bar"><i></i></div>
  </div>
</div>
<div id="navbar" aria-hidden="true"></div>
<div class="watermark" aria-hidden="true"></div>

{{-- Icon sprite --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-home" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></symbol>
  <symbol id="i-book" viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></symbol>
  <symbol id="i-clipboard" viewBox="0 0 24 24"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/></symbol>
  <symbol id="i-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></symbol>
  <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
  <symbol id="i-award" viewBox="0 0 24 24"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></symbol>
  <symbol id="i-chart" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></symbol>
  <symbol id="i-message" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
  <symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></symbol>
  <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></symbol>
  <symbol id="i-x" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></symbol>
  <symbol id="i-down" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></symbol>
  <symbol id="i-up" viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></symbol>
  <symbol id="i-cal" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></symbol>
  <symbol id="i-out" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></symbol>
  <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><line x1="12" y1="2" x2="12" y2="4"/><line x1="12" y1="20" x2="12" y2="22"/><line x1="4.93" y1="4.93" x2="6.34" y2="6.34"/><line x1="17.66" y1="17.66" x2="19.07" y2="19.07"/><line x1="2" y1="12" x2="4" y2="12"/><line x1="20" y1="12" x2="22" y2="12"/><line x1="4.93" y1="19.07" x2="6.34" y2="17.66"/><line x1="17.66" y1="6.34" x2="19.07" y2="4.93"/></symbol>
  <symbol id="i-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></symbol>
  <symbol id="i-monitor" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></symbol>
  <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></symbol>
  <symbol id="i-alert" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></symbol>
  <symbol id="i-check-c" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="8 12 12 16 16 8"/></symbol>
  <symbol id="i-midterm" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/><line x1="9" y1="15" x2="12" y2="15"/><line x1="9" y1="18" x2="15" y2="18"/></symbol>
  <symbol id="i-upload" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></symbol>
  <symbol id="i-hybrid" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/><path d="M7 8h4"/><path d="M7 12h6"/><circle cx="17" cy="10" r="2"/></symbol>
</svg>

<a href="#content" class="skip">Skip to content</a>

{{-- SIDEBAR --}}
<aside class="side" id="side" aria-label="Staff navigation">
  <div class="brand">
    <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest">
    <div><b>GWISS</b><span>Staff portal</span></div>
    <button type="button" class="close" id="closeNav" aria-label="Close menu"><svg class="i"><use href="#i-x"/></svg></button>
  </div>
  <nav class="nav">
    @foreach ($nav as $group => $items)
      @php $groupActive = collect($items)->contains(fn ($it) => request()->is($it[3])); @endphp
      <details class="grp-wrap" @if ($groupActive || count($items) === 1) open @endif>
        <summary class="grp">{{ $group }}<svg class="i"><use href="#i-down"/></svg></summary>
        @foreach ($items as $item)
          <a href="{{ url($item[2]) }}" class="{{ request()->is($item[3]) ? 'on' : '' }}" @if(request()->is($item[3])) aria-current="page" @endif>
            <svg class="i"><use href="#{{ $item[1] }}"/></svg>
            {{ $item[0] }}
            @if (!empty($item[4]))<span class="badge">{{ $item[4] }}</span>@endif
          </a>
        @endforeach
      </details>
    @endforeach
  </nav>
  <div class="side-foot"><em>In God We Trust</em><small>God's Wisdom Int'l Secondary School</small></div>
</aside>
<div class="overlay" id="overlay"></div>

<div class="main">
  <header class="top" id="top">
    <button class="icon-btn" id="burger" aria-label="Toggle menu" aria-controls="side" aria-expanded="true"><svg class="i"><use href="#i-menu"/></svg></button>
    <a href="{{ url('/staff/dashboard') }}" class="top-brand" aria-label="Dashboard"><img src="https://i.imgur.com/hVYde0j.png" alt=""></a>

    {{-- Opens the command palette (jump to any page) --}}
    <label class="search">
      <svg class="i"><use href="#i-search"/></svg>
      <input type="search" id="searchInput" placeholder="Jump to a page" aria-label="Jump to a page" readonly>
      <kbd aria-hidden="true">Ctrl K</kbd>
    </label>

    <span class="sp"></span>

    <button type="button" class="icon-btn s-btn" id="searchBtn" aria-label="Jump to a page"><svg class="i"><use href="#i-search"/></svg></button>
    <span class="term-chip"><svg class="i"><use href="#i-cal"/></svg>{{ $academicSession ?? '2026/2027' }} · {{ $academicTerm ?? 'First Term' }}</span>

    <button type="button" class="icon-btn theme-toggle" id="themeBtn" aria-label="Toggle theme" title="Toggle theme (T)">
      <svg class="i sun"><use href="#i-sun"/></svg>
      <svg class="i moon"><use href="#i-moon"/></svg>
    </button>

    <a href="{{ url('/messages') }}" class="icon-btn msg-btn" aria-label="Messages" title="Messages (g then i)">
      <svg class="i"><use href="#i-message"/></svg>
      @if ($unreadMsgs > 0)<span class="dot"></span>@endif
    </a>

    <button type="button" class="icon-btn" id="notifBtn" aria-label="Notifications">
      <svg class="i"><use href="#i-bell"/></svg>
      @if ($unreadDot > 0)<span class="dot"></span>@endif
    </button>

    <div class="user">
      <button class="user-btn" id="userBtn" aria-haspopup="true" aria-expanded="false">
        <span class="avatar">{{ $initials }}</span>
        <span class="who"><b>{{ $user->name }}</b><span>{{ $roleLabel }}</span></span>
        <svg class="i"><use href="#i-down"/></svg>
      </button>
      <div class="menu" id="userMenu" role="menu">
        <a href="{{ url('/staff/profile') }}" role="menuitem"><svg class="i"><use href="#i-user"/></svg>My Profile</a>
        <a href="{{ url('/messages') }}" role="menuitem"><svg class="i"><use href="#i-message"/></svg>Messages</a>
        <a href="{{ url('/staff/videos/upload') }}" role="menuitem"><svg class="i"><use href="#i-plus"/></svg>Upload Video</a>
        <a href="{{ url('/staff/timetable') }}" role="menuitem"><svg class="i"><use href="#i-cal"/></svg>Upload Timetable</a>
        <a href="{{ url('/staff/results/uploads') }}" role="menuitem"><svg class="i"><use href="#i-upload"/></svg>Results Uploads</a>
        <a href="{{ url('/staff/results/midterm') }}" role="menuitem"><svg class="i"><use href="#i-midterm"/></svg>Mid-Term Results</a>
        <a href="{{ url('/staff/results/midterm/template') }}" role="menuitem"><svg class="i"><use href="#i-file"/></svg>Download Mid-Term Template</a>
        <a href="{{ $hybridRoute('staff.hybrid.dashboard') }}" role="menuitem"><svg class="i"><use href="#i-hybrid"/></svg>Hybrid Exam Dashboard</a>
        <a href="{{ $hybridRoute('staff.hybrid.papers.create') }}" role="menuitem"><svg class="i"><use href="#i-plus"/></svg>Create Hybrid Paper</a>
        <a href="{{ $hybridRoute('staff.hybrid.attempts.index') }}" role="menuitem"><svg class="i"><use href="#i-edit"/></svg>Hybrid Grading Queue</a>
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
    @if (session('status'))<div class="alert ok" role="status">{{ session('status') }}</div>@endif
    @if (session('success'))<div class="alert ok" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())
      <div class="alert bad" role="alert"><div><strong>Please fix the following:</strong>
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>
    @endif

    @hasSection('hide_head')
    @else
      <div class="page-head">
        <div>
          @if ($crumbGroup)<nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/staff/dashboard') }}">Staff</a><svg class="i"><use href="#i-down"/></svg><span>{{ $crumbGroup }}</span>@if ($crumbPage !== $crumbGroup)<svg class="i"><use href="#i-down"/></svg><span>{{ $crumbPage }}</span>@endif</nav>@endif
          <h1>@yield('page_title', 'Dashboard')</h1>
          @hasSection('page_sub')<p>@yield('page_sub')</p>@endif
        </div>
        <div>@yield('page_actions')</div>
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="foot">
    <span>© {{ date('Y') }} God's Wisdom International Secondary School</span>
    <span>Powered by TEKTAWA Limited</span>
  </footer>
</div>

{{-- Notification drawer --}}
<div class="drawer-overlay" id="drawerOverlay"></div>
<aside class="drawer" id="notifDrawer" aria-label="Notifications">
  <div class="drawer-h">
    <h2>Notifications</h2>
    <button type="button" class="icon-btn" id="drawerClose" aria-label="Close"><svg class="i"><use href="#i-x"/></svg></button>
  </div>
  <div class="drawer-tabs">
    <button class="drawer-tab on" data-tab="all">All</button>
    <button class="drawer-tab" data-tab="unread">Unread</button>
  </div>
  <div class="drawer-b" id="notifList">
    @forelse ($notifs as $n)
      @php
        $d = (array) ($n->data ?? []);
        $nTitle = $d['title'] ?? ($d['subject'] ?? ($d['message'] ?? 'Notification'));
        $nBody  = $d['body'] ?? ($d['message'] ?? ($d['description'] ?? ''));
        $nUrl   = $d['url'] ?? ($d['link'] ?? '#');
      @endphp
      <a href="{{ $nUrl }}" class="notif {{ $n->read_at ? '' : 'unread' }}">
        <span class="notif-ic c-navy"><svg class="i"><use href="#i-bell"/></svg></span>
        <div class="notif-body"><b>{{ $nTitle }}</b>@if ($nBody && $nBody !== $nTitle)<p>{{ \Illuminate\Support\Str::limit($nBody, 110) }}</p>@endif<small>{{ $n->created_at->diffForHumans() }}</small></div>
      </a>
    @empty
      <div class="empty"><b>You're all caught up</b>New notifications will appear here.</div>
    @endforelse
  </div>
</aside>

{{-- Mobile bottom navigation --}}
<nav class="tabbar" aria-label="Quick navigation">
  @foreach ($tabs as $t)
    <a href="{{ url($t[2]) }}" class="tab {{ request()->is($t[3]) ? 'on' : '' }}" @if(request()->is($t[3])) aria-current="page" @endif>
      <svg class="i"><use href="#{{ $t[1] }}"/></svg><span>{{ $t[0] }}</span>
    </a>
  @endforeach
  <button type="button" class="tab" id="moreBtn" aria-label="More menu"><svg class="i"><use href="#i-grid"/></svg><span>More</span></button>
</nav>

<button type="button" class="fab" id="fab" aria-label="Quick actions"><svg class="i"><use href="#i-plus"/></svg></button>
<button type="button" class="scroll-top" id="scrollTop" aria-label="Back to top"><svg class="i"><use href="#i-up"/></svg></button>
<div class="toasts" id="toasts" aria-live="polite" aria-atomic="false"></div>

{{-- Command palette --}}
<div class="cmdk" id="cmdk" role="dialog" aria-modal="true" aria-label="Jump to a page">
  <div class="cmdk-box">
    <div class="cmdk-input">
      <svg class="i"><use href="#i-search"/></svg>
      <input type="text" id="cmdkInput" placeholder="Jump to… (type to filter)" autocomplete="off">
      <kbd>ESC</kbd>
    </div>
    <div class="cmdk-list" id="cmdkList"></div>
  </div>
</div>

{{-- Quick actions modal --}}
<div class="quick-modal" id="quickModal" aria-hidden="true" role="dialog" aria-labelledby="quickModalTitle">
  <div class="quick-modal-box">
    <div class="quick-modal-head">
      <h2 id="quickModalTitle"><svg class="i"><use href="#i-plus"/></svg> Quick actions</h2>
      <button type="button" class="icon-btn" id="quickModalClose" aria-label="Close"><svg class="i"><use href="#i-x"/></svg></button>
    </div>
    <div class="quick-modal-body">
      <div class="quick-grid">
        @foreach ($quick as [$qt, $qs, $qi, $qc, $qu])
          <a href="{{ $qu }}" class="quick-item">
            <span class="quick-ic {{ $qc }}"><svg class="i"><use href="#{{ $qi }}"/></svg></span>
            <b>{{ $qt }}</b>
            <small>{{ $qs }}</small>
          </a>
        @endforeach
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  function $(s, r){ return (r||document).querySelector(s); }
  function $$(s, r){ return Array.from((r||document).querySelectorAll(s)); }
  var root = document.documentElement, body = document.body, side = $('#side'), burger = $('#burger');
  var mobile = function(){ return matchMedia('(max-width:1024px)').matches; };

  /* Toasts (public API: window.GWISS.toast) */
  var toasts = $('#toasts');
  window.GWISS = window.GWISS || {};
  window.GWISS.toast = function (msg, type, ms) {
    type = type || 'info'; ms = ms || 3500;
    var iconMap = { success:'#i-check-c', error:'#i-alert', warn:'#i-alert', info:'#i-info' };
    var t = document.createElement('div');
    t.className = 'toast ' + type;
    var ic = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    ic.setAttribute('class', 'i'); ic.innerHTML = '<use href="' + (iconMap[type] || iconMap.info) + '"/>';
    var tb = document.createElement('div'); tb.className = 'toast-body'; tb.textContent = msg;
    t.appendChild(ic); t.appendChild(tb); toasts.appendChild(t);
    setTimeout(function(){ t.classList.add('out'); setTimeout(function(){ t.remove(); }, 300); }, ms);
  };

  /* Splash, once per session */
  var pl = $('#preloader');
  if (pl) {
    var t0 = performance.now(), hidden = false;
    var hide = function () {
      if (hidden) return; hidden = true;
      setTimeout(function () {
        pl.classList.add('done');
        try { sessionStorage.setItem('gwiss_splash', '1'); } catch (e) {}
        setTimeout(function () { pl.remove(); }, 600);
      }, Math.max(0, 1200 - (performance.now() - t0)));
    };
    if (document.readyState === 'complete') hide(); else window.addEventListener('load', hide);
    setTimeout(hide, 6000);
  }

  /* Page progress bar */
  var bar = $('#navbar');
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href]');
    if (!a || a.target === '_blank' || e.metaKey || e.ctrlKey || a.hasAttribute('download')) return;
    var u; try { u = new URL(a.href, location.href); } catch (x) { return; }
    if (u.origin !== location.origin || (u.pathname === location.pathname && u.hash)) return;
    bar.style.opacity = 1; bar.style.width = '72%';
  });
  window.addEventListener('pageshow', function () { bar.style.opacity = 0; bar.style.width = '0'; });

  /* Sidebar: drawer on phones/tablets, show/hide (remembered) on desktop */
  function setExpanded(on){ burger.setAttribute('aria-expanded', on ? 'true' : 'false'); }
  function openNav(){ body.classList.add('nav-open'); setExpanded(true); }
  function closeNav(){ body.classList.remove('nav-open'); if (mobile()) setExpanded(false); }
  function toggleNav(){
    if (mobile()) { body.classList.contains('nav-open') ? closeNav() : openNav(); return; }
    var hid = root.classList.toggle('side-hidden'); setExpanded(!hid);
    try { localStorage.setItem('gwiss_side', hid ? 'hidden' : 'shown'); } catch (e) {}
  }
  if (mobile()) { root.classList.remove('side-hidden'); setExpanded(false); } else setExpanded(!root.classList.contains('side-hidden'));
  burger.addEventListener('click', toggleNav);
  $('#moreBtn').addEventListener('click', openNav);
  $('#closeNav').addEventListener('click', closeNav);
  $('#overlay').addEventListener('click', closeNav);
  side.addEventListener('click', function (e) { if (e.target.closest('.nav a') && mobile()) closeNav(); });
  var x0 = null;
  side.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
  side.addEventListener('touchend', function (e) { if (x0 !== null && e.changedTouches[0].clientX - x0 < -60) closeNav(); x0 = null; });

  /* User menu */
  var btn = $('#userBtn'), menu = $('#userMenu');
  function setMenu(on){ menu.classList.toggle('show', on); btn.setAttribute('aria-expanded', on); }
  btn.addEventListener('click', function (e) { e.stopPropagation(); setMenu(!menu.classList.contains('show')); });
  document.addEventListener('click', function (e) { if (!menu.contains(e.target)) setMenu(false); });

  /* Theme */
  var themeBtn = $('#themeBtn');
  function setTheme(t) {
    try { localStorage.setItem('gwiss_theme', t); } catch (e) {}
    var dark = t === 'dark' || (t === 'auto' && matchMedia('(prefers-color-scheme:dark)').matches);
    root.setAttribute('data-theme', dark ? 'dark' : 'light');
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', dark ? '#031624' : '#062E4E');
  }
  themeBtn.addEventListener('click', function () {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    setTheme(next); window.GWISS.toast('Switched to ' + next + ' theme', 'success', 1800);
  });

  /* Notifications drawer */
  function openDrawer(){ body.classList.add('drawer-open'); $('#drawerClose').focus(); }
  function closeDrawer(){ body.classList.remove('drawer-open'); }
  $('#notifBtn').addEventListener('click', openDrawer);
  $('#drawerClose').addEventListener('click', closeDrawer);
  $('#drawerOverlay').addEventListener('click', closeDrawer);
  $$('.drawer-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      $$('.drawer-tab').forEach(function (t) { t.classList.toggle('on', t === tab); });
      $$('#notifList .notif').forEach(function (n) {
        n.style.display = (tab.dataset.tab === 'unread' && !n.classList.contains('unread')) ? 'none' : '';
      });
    });
  });

  /* Scroll to top */
  var st = $('#scrollTop');
  window.addEventListener('scroll', function () { st.classList.toggle('show', window.scrollY > 400); }, { passive: true });
  st.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  /* Quick actions modal */
  var qm = $('#quickModal');
  function openQuick(){ qm.classList.add('show'); qm.setAttribute('aria-hidden', 'false'); body.style.overflow = 'hidden'; var f = qm.querySelector('.quick-item'); if (f) f.focus(); }
  function closeQuick(){ qm.classList.remove('show'); qm.setAttribute('aria-hidden', 'true'); body.style.overflow = ''; }
  $('#fab').addEventListener('click', openQuick);
  $('#quickModalClose').addEventListener('click', closeQuick);
  qm.addEventListener('click', function (e) { if (e.target === qm) closeQuick(); });

  /* Command palette */
  var cmdk = $('#cmdk'), cmdkInput = $('#cmdkInput'), cmdkList = $('#cmdkList');
  var items = @json($cmd);
  var filter = '', sel = 0;
  function esc(s){ return String(s).replace(/[&<>"]/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]; }); }
  function renderCmdk() {
    var q = filter.toLowerCase().trim();
    var list = items.filter(function (i) { return !q || i[0].toLowerCase().indexOf(q) > -1; });
    cmdkList.innerHTML = list.length ? list.map(function (i, idx) {
      return '<a class="cmdk-item ' + (idx === sel ? 'sel' : '') + '" href="' + esc(i[2]) + '"><svg class="i"><use href="#' + i[1] + '"/></svg>' + esc(i[0]) + '<span class="k">Enter</span></a>';
    }).join('') : '<div class="cmdk-none">No matches for "' + esc(filter) + '"</div>';
    var s = $('.cmdk-item.sel', cmdkList); if (s && s.scrollIntoView) s.scrollIntoView({ block: 'nearest' });
  }
  function openCmdk(){ cmdk.classList.add('show'); filter = ''; sel = 0; cmdkInput.value = ''; renderCmdk(); setTimeout(function(){ cmdkInput.focus(); }, 20); }
  function closeCmdk(){ cmdk.classList.remove('show'); }
  $('#searchInput').addEventListener('click', openCmdk);
  $('#searchInput').addEventListener('focus', openCmdk);
  $('#searchBtn').addEventListener('click', openCmdk);
  cmdkInput.addEventListener('input', function () { filter = cmdkInput.value; sel = 0; renderCmdk(); });
  cmdk.addEventListener('click', function (e) { if (e.target === cmdk) closeCmdk(); });

  /* Keyboard: Ctrl/Cmd+K, "/", "t", and g-then-key shortcuts */
  var goMap = @json($goMap);
  var gPressed = false, gTimer = null;
  function typing(){ var t = document.activeElement.tagName; return t === 'INPUT' || t === 'TEXTAREA' || t === 'SELECT' || document.activeElement.isContentEditable; }
  document.addEventListener('keydown', function (e) {
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); cmdk.classList.contains('show') ? closeCmdk() : openCmdk(); return; }
    if (e.key === 'Escape') { setMenu(false); closeNav(); closeDrawer(); closeCmdk(); closeQuick(); return; }
    if (cmdk.classList.contains('show')) {
      var n = $$('.cmdk-item').length;
      if (e.key === 'ArrowDown') { e.preventDefault(); sel = Math.min(sel + 1, n - 1); renderCmdk(); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); sel = Math.max(sel - 1, 0); renderCmdk(); }
      else if (e.key === 'Enter') { var a = $$('.cmdk-item')[sel]; if (a) { closeCmdk(); window.location.href = a.href; } }
      return;
    }
    if (typing() || e.metaKey || e.ctrlKey || e.altKey) return;
    if (e.key === '/') { e.preventDefault(); openCmdk(); return; }
    if (gPressed) {
      if (goMap[e.key]) { e.preventDefault(); window.location.href = goMap[e.key]; }
      gPressed = false; return;
    }
    if (e.key === 'g') { gPressed = true; clearTimeout(gTimer); gTimer = setTimeout(function(){ gPressed = false; }, 800); return; }
    if (e.key === 't') themeBtn.click();
  });

  /* Alerts: dismiss button */
  $$('.alert').forEach(function (al) {
    var x = document.createElement('button');
    x.type = 'button'; x.className = 'x'; x.setAttribute('aria-label', 'Dismiss'); x.innerHTML = '&times;';
    x.addEventListener('click', function(){ al.classList.add('out'); setTimeout(function(){ al.remove(); }, 300); });
    al.appendChild(x);
  });

  /* Live clock: any element with class .live-clock */
  $$('.live-clock').forEach(function (el) {
    (function tick() {
      var d = new Date(), h = d.getHours(), ap = h >= 12 ? 'PM' : 'AM';
      el.textContent = (h % 12 || 12) + ':' + String(d.getMinutes()).padStart(2, '0') + ':' + String(d.getSeconds()).padStart(2, '0') + ' ' + ap;
      setTimeout(tick, 1000);
    })();
  });

  /* Hide the bottom bar while the on-screen keyboard is open */
  var typingTags = 'INPUT,SELECT,TEXTAREA';
  document.addEventListener('focusin', function (e) {
    if (typingTags.indexOf(e.target.tagName) > -1 && e.target.id !== 'searchInput' && !/^(checkbox|radio|button|submit)$/.test(e.target.type || '')) body.classList.add('kb-open');
  });
  document.addEventListener('focusout', function () {
    setTimeout(function () { var a = document.activeElement; if (!a || typingTags.indexOf(a.tagName) === -1) body.classList.remove('kb-open'); }, 120);
  });

  @if (session('status'))
    window.GWISS.toast(@json(session('status')), 'success');
  @endif
  @if (session('success'))
    window.GWISS.toast(@json(session('success')), 'success');
  @endif
})();
</script>
<style>body.kb-open .tabbar,body.kb-open .fab{transform:translateY(180%)}</style>

@stack('scripts')
</body>
</html>