<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0A1F44">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') · GWISS Staff Portal</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<script>
  (function(){
    try{
      var t = localStorage.getItem('gwiss_theme') || 'auto';
      var dark = t === 'dark' || (t === 'auto' && matchMedia('(prefers-color-scheme:dark)').matches);
      document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
    }catch(e){}
    try{if(sessionStorage.getItem('gwiss_splash'))document.documentElement.classList.add('no-splash')}catch(e){}
  })();
</script>
<link rel="icon" type="image/png" href="https://i.imgur.com/hVYde0j.png" />
<link rel="shortcut icon" type="image/png" href="https://i.imgur.com/hVYde0j.png" />
<link rel="apple-touch-icon" href="https://i.imgur.com/hVYde0j.png" />
<noscript><style>#preloader{display:none!important}</style></noscript>
<style>
/* ============================================================
   GWISS STAFF PORTAL — BRAND-ALIGNED DESIGN SYSTEM
   Crest · Navy #0A1F44 · Gold #D4AF37 · Cream #F7F1E3
   ============================================================ */
:root{
  --brand-navy:        #0A1F44;
  --brand-navy-deep:   #04122B;
  --brand-navy-soft:   #133064;
  --brand-navy-ink:    #020814;
  --brand-gold:        #D4AF37;
  --brand-gold-light:  #F0D77A;
  --brand-gold-deep:   #8B6B12;
  --brand-crimson:     #9B2033;
  --brand-crimson-deep:#6E0F22;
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
  --line-gold:   rgba(212,175,55,.30);
  --side: 286px;
  --top:  68px;
  --r:    18px;
  --r-sm: 12px;
  --ease:   cubic-bezier(.22,.61,.36,1);
  --spring: cubic-bezier(.34,1.56,.64,1);
  --head: 'Cormorant Garamond', Georgia, serif;
  --body: 'Inter', system-ui, sans-serif;
  --mono: 'JetBrains Mono', ui-monospace, monospace;
  --shadow-sm: 0 1px 2px rgba(10,31,68,.05), 0 2px 8px -4px rgba(10,31,68,.08);
  --shadow-md: 0 4px 12px -6px rgba(10,31,68,.12), 0 12px 32px -16px rgba(10,31,68,.18);
  --shadow-lg: 0 16px 40px -20px rgba(10,31,68,.28);
  --shadow-gold: 0 10px 30px -12px rgba(212,175,55,.5);
  --grad-gold: linear-gradient(135deg, #F0D77A, #D4AF37 55%, #8B6B12);
  --grad-navy: linear-gradient(180deg, #04122B 0%, #0A1F44 55%, #0E2650 100%);
  --scroll-thumb: rgba(10,31,68,.22);
  --scroll-thumb-hover: rgba(10,31,68,.42);
  --scroll-track: transparent;
  --sat: env(safe-area-inset-top,0px);
  --sab: env(safe-area-inset-bottom,0px);
  --wm-opacity: .07;
  --crest: url('https://i.imgur.com/hVYde0j.png');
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
  --line-gold:   rgba(212,175,55,.32);
  --brand-navy: #0D1F3F;
  --brand-navy-deep: #04101F;
  --brand-navy-soft: #1A3260;
  --shadow-sm: 0 1px 2px rgba(0,0,0,.3), 0 2px 8px -4px rgba(0,0,0,.4);
  --shadow-md: 0 4px 12px -6px rgba(0,0,0,.4), 0 12px 32px -16px rgba(0,0,0,.5);
  --shadow-lg: 0 16px 40px -20px rgba(0,0,0,.7);
  --scroll-thumb: rgba(255,255,255,.18);
  --scroll-thumb-hover: rgba(255,255,255,.32);
  --wm-opacity: .05;
}

*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
*{scrollbar-width:thin;scrollbar-color:var(--scroll-thumb) var(--scroll-track)}
*::-webkit-scrollbar{width:10px;height:10px}
*::-webkit-scrollbar-track{background:var(--scroll-track)}
*::-webkit-scrollbar-thumb{background:var(--scroll-thumb);border-radius:10px;border:2px solid transparent;background-clip:padding-box;transition:background .2s}
*::-webkit-scrollbar-thumb:hover{background:var(--scroll-thumb-hover);background-clip:padding-box}

body{
  background:var(--bg); color:var(--ink);
  font-family:var(--body); font-size:15px; line-height:1.6;
  -webkit-font-smoothing:antialiased; overflow-x:hidden;
  transition:background .35s, color .35s;
  background-image:
    radial-gradient(circle at 10% 0%,  rgba(212,175,55,.07) 0, transparent 42%),
    radial-gradient(circle at 90% 100%, rgba(155,32,51,.05) 0, transparent 42%);
}
[data-theme="dark"] body{
  background-image:
    radial-gradient(circle at 10% 0%,  rgba(212,175,55,.06) 0, transparent 42%),
    radial-gradient(circle at 90% 100%, rgba(59,130,246,.05) 0, transparent 42%);
}
body.nav-open, body.drawer-open{overflow:hidden}
a{color:inherit}
button{font-family:inherit;cursor:pointer;border:0;background:none;color:inherit}
img{max-width:100%;display:block}
svg.i{width:1em;height:1em;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
:focus-visible{outline:2px solid var(--brand-gold);outline-offset:3px;border-radius:8px}
.skip{position:absolute;left:-999px;top:8px;background:var(--brand-navy);color:#fff;padding:8px 14px;border-radius:8px;z-index:10000}
.skip:focus{left:8px}

#preloader{
  position:fixed;inset:0;z-index:9999;display:grid;place-items:center;
  background:radial-gradient(circle at 50% 40%,var(--brand-navy-soft),var(--brand-navy-deep) 75%);
  transition:opacity .6s var(--ease),visibility .6s;
}
#preloader::before{
  content:''; position:absolute; inset:0;
  background-image:
    radial-gradient(circle at 20% 20%,rgba(212,175,55,.14) 0,transparent 45%),
    radial-gradient(circle at 80% 80%,rgba(155,32,51,.12) 0,transparent 45%);
  pointer-events:none;
}
#preloader.done{opacity:0;visibility:hidden}
.no-splash #preloader{display:none}
.pl-box{position:relative;text-align:center;color:#fff;padding:24px}
.pl-mark{
  position:relative;width:clamp(130px,36vw,170px);height:clamp(130px,36vw,170px);
  margin:0 auto 28px;display:grid;place-items:center;
}
.pl-mark img{width:72%;position:relative;z-index:2;filter:drop-shadow(0 8px 24px rgba(0,0,0,.4));animation:plPulse 2.2s ease-in-out infinite}
.pl-mark::before,.pl-mark::after{content:'';position:absolute;inset:0;border-radius:50%}
.pl-mark::before{border:2px solid rgba(255,255,255,.1);border-top-color:var(--brand-gold);border-right-color:var(--brand-crimson);animation:plSpin 1.3s linear infinite}
.pl-mark::after{inset:14px;border:2px dashed rgba(255,255,255,.12);border-bottom-color:var(--brand-gold);animation:plSpin 2.4s linear infinite reverse;opacity:.7}
.pl-ring{position:absolute;inset:-8px;border-radius:50%;border:1px solid rgba(212,175,55,.22);animation:plRing 3s ease-in-out infinite}
@keyframes plRing{0%,100%{transform:scale(1);opacity:.4}50%{transform:scale(1.06);opacity:.9}}
.pl-box h2{font-family:var(--head);font-size:clamp(1.2rem,3.4vw,1.6rem);font-weight:700;margin-bottom:4px;color:#fff}
.pl-box p{font-size:.72rem;letter-spacing:.28em;text-transform:uppercase;color:var(--brand-cream);opacity:.8;margin-top:0}
.pl-bar{width:180px;height:3px;border-radius:3px;background:rgba(255,255,255,.1);margin:22px auto 0;overflow:hidden;position:relative}
.pl-bar i{position:absolute;height:100%;width:35%;background:var(--grad-gold);border-radius:3px;animation:plSlide 1.4s ease-in-out infinite;box-shadow:0 0 12px rgba(212,175,55,.6)}
.pl-tag{margin-top:16px;font-size:.68rem;letter-spacing:.2em;text-transform:uppercase;color:var(--brand-gold-light);opacity:.55}
@keyframes plSpin{to{transform:rotate(360deg)}}
@keyframes plPulse{50%{transform:scale(.94);opacity:.92}}
@keyframes plSlide{0%{transform:translateX(-120%)}100%{transform:translateX(420%)}}

#navbar{position:fixed;top:0;left:0;height:3px;width:0;opacity:0;z-index:9998;background:var(--grad-gold);transition:width 8s cubic-bezier(.1,.7,.2,1),opacity .3s}

.watermark{
  position:fixed;top:var(--top);right:0;bottom:0;left:var(--side);
  z-index:0;pointer-events:none;opacity:var(--wm-opacity);
  background: var(--crest) center / min(58vmin,560px) no-repeat;
  filter:grayscale(.35) contrast(.9);
  transition:opacity .35s,left .32s var(--ease);
}
.watermark::before{
  content:''; position:absolute; inset:0;
  background-image:
    linear-gradient(var(--line) 1px,transparent 1px),
    linear-gradient(90deg,var(--line) 1px,transparent 1px);
  background-size:56px 56px; opacity:.32;
  mask-image:radial-gradient(circle at 50% 40%,#000 0,transparent 70%);
  -webkit-mask-image:radial-gradient(circle at 50% 40%,#000 0,transparent 70%);
}

.side{
  position:fixed;inset:0 auto 0 0;width:var(--side);
  background:var(--grad-navy);
  color:var(--brand-cream);
  display:flex;flex-direction:column;z-index:60;
  transition:transform .32s var(--ease);padding-top:var(--sat);
  box-shadow:4px 0 24px -12px rgba(0,0,0,.35);
  overflow:hidden;
}
.side::before{
  content:'';
  position:absolute;
  left:50%; top:46%;
  width:min(78%, 320px);
  aspect-ratio:1;
  transform:translate(-50%,-50%);
  background: var(--crest) center / contain no-repeat;
  opacity: .055;
  filter:grayscale(1) brightness(1.6);
  pointer-events:none;
  z-index:0;
}
.side::after{
  content:''; position:absolute; inset:0;
  background-image:
    radial-gradient(circle at 100% 0%,   rgba(212,175,55,.12) 0, transparent 55%),
    radial-gradient(circle at 0% 100%,  rgba(155,32,51,.12) 0, transparent 55%);
  pointer-events:none;
  z-index:0;
}
.brand{
  display:flex;align-items:center;gap:12px;padding:20px 18px;
  border-bottom:1px solid rgba(212,175,55,.22);
  text-decoration:none;color:#fff;position:relative;z-index:2;
}
.brand img{
  width:48px;height:48px;flex:none;
  padding:4px;border-radius:50%;
  background: radial-gradient(circle at 30% 30%, #fff 0%, var(--brand-cream) 60%, var(--brand-parchment) 100%);
  border:2px solid var(--brand-gold);
  box-shadow:
    0 0 0 3px rgba(212,175,55,.14),
    0 6px 16px -6px rgba(0,0,0,.45);
  object-fit:contain;
}
.brand div{flex:1;min-width:0}
.brand b{display:block;font-family:var(--head);font-size:1.35rem;line-height:1.05;letter-spacing:.01em;font-weight:700;color:#fff}
.brand span{font-size:.68rem;letter-spacing:.2em;text-transform:uppercase;color:var(--brand-gold-light);opacity:.85}
.close{
  display:none;width:40px;height:40px;border-radius:10px;
  border:1px solid rgba(212,175,55,.3);
  background:rgba(212,175,55,.10);
  color:var(--brand-gold-light);
  place-items:center;font-size:20px;
  position:relative;z-index:2;
}
.close:hover{background:var(--brand-crimson);border-color:var(--brand-crimson);color:#fff}
.nav{flex:1;overflow-y:auto;overscroll-behavior:contain;padding:8px 14px 20px;position:relative;z-index:2}
.grp{
  font-size:.68rem;font-weight:800;letter-spacing:.18em;text-transform:uppercase;
  color:var(--brand-gold-light);opacity:.7;padding:20px 10px 8px;
}
.nav a{
  display:flex;align-items:center;gap:12px;min-height:44px;padding:10px 12px;margin-bottom:3px;
  border-radius:12px;color:#d9dfea;text-decoration:none;font-size:.92rem;font-weight:500;
  position:relative;transition:background .2s,color .2s,transform .15s;
}
.nav a svg{font-size:18px;color:rgba(212,175,55,.7);transition:color .2s}
.nav a:hover{background:rgba(212,175,55,.08);color:#fff}
.nav a:hover svg{color:var(--brand-gold-light)}
.nav a:active{transform:scale(.98)}
.nav a.on{
  background:linear-gradient(90deg,rgba(212,175,55,.22),rgba(212,175,55,.05));
  color:#fff;
  box-shadow:inset 0 1px 0 rgba(212,175,55,.18);
}
.nav a.on svg{color:var(--brand-gold)}
.nav a.on::before{
  content:''; position:absolute; left:-14px; top:10px; bottom:10px;
  width:4px; border-radius:0 4px 4px 0;
  background:var(--grad-gold);
  box-shadow:0 0 12px rgba(212,175,55,.7);
}
.nav .badge{
  margin-left:auto;background:var(--brand-crimson);color:#fff;
  font-size:.7rem;font-weight:700;padding:2px 8px;border-radius:999px;
  min-width:22px;text-align:center;
}
.side-foot{
  padding:16px 20px calc(16px + var(--sab));
  border-top:1px solid rgba(212,175,55,.22);
  position:relative;z-index:2;
  display:flex;align-items:center;gap:12px;
}
.side-foot .seal{
  width:34px;height:34px;flex:none;border-radius:50%;
  background: radial-gradient(circle at 30% 30%, #fff 0%, var(--brand-cream) 60%, var(--brand-parchment) 100%);
  border:2px solid var(--brand-gold);
  padding:3px;
  box-shadow:0 0 0 2px rgba(212,175,55,.12);
  object-fit:contain;
}
.side-foot .meta{min-width:0;flex:1}
.side-foot em{
  display:block;font-family:var(--head);font-size:1rem;
  color:var(--brand-gold-light);letter-spacing:.04em;font-style:normal;font-weight:600;
  line-height:1.15;
}
.side-foot small{display:block;font-size:.66rem;color:rgba(247,241,227,.55);letter-spacing:.02em;margin-top:2px}

.overlay{position:fixed;inset:0;background:rgba(3,6,15,.65);backdrop-filter:blur(3px);z-index:55;opacity:0;pointer-events:none;transition:opacity .3s}
body.nav-open .overlay{opacity:1;pointer-events:auto}

.main{margin-left:var(--side);min-width:0;min-height:100vh;min-height:100dvh;display:flex;flex-direction:column;position:relative;z-index:1}
.top{
  position:sticky;top:0;z-index:40;height:calc(var(--top) + var(--sat));
  padding:var(--sat) clamp(16px,3vw,36px) 0;display:flex;align-items:center;gap:10px;
  background:color-mix(in srgb, var(--card) 82%, transparent);
  backdrop-filter:blur(16px) saturate(180%);
  border-bottom:1px solid var(--line);
  transition:background .3s,border-color .3s;
}
.icon-btn{
  width:42px;height:42px;border-radius:12px;border:1px solid var(--line);
  background:var(--card);color:var(--ink);display:grid;place-items:center;font-size:19px;
  position:relative;transition:border-color .2s,background .2s,transform .15s;flex:none;
}
.icon-btn:hover{border-color:var(--brand-gold);color:var(--brand-gold-deep)}
.icon-btn:active{transform:scale(.96)}
.burger,.top-brand,.s-btn{display:none}
.top-brand img{width:36px;height:36px;border-radius:50%;border:1.5px solid var(--brand-gold);padding:2px;background:#fff}
.search{flex:1;max-width:440px;position:relative;display:flex;align-items:center;gap:8px}
.search>svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:16px;pointer-events:none}
.search input{
  width:100%;height:42px;border-radius:12px;border:1px solid var(--line);
  background:var(--bg-tint);padding:0 14px 0 42px;
  font:inherit;font-size:.92rem;outline:0;color:var(--ink);
  transition:border-color .2s,background .2s,box-shadow .2s;
}
.search input::placeholder{color:var(--muted)}
.search input:focus{border-color:var(--brand-gold);background:var(--card);box-shadow:0 0 0 4px rgba(212,175,55,.14)}
.search .s-close{display:none}
.search kbd{
  position:absolute;right:10px;top:50%;transform:translateY(-50%);
  font-family:var(--body);font-size:.7rem;font-weight:600;color:var(--muted);
  background:var(--card);border:1px solid var(--line);border-radius:6px;padding:3px 7px;
  pointer-events:none;
}
.sp{flex:1}
.chip{
  display:inline-flex;align-items:center;gap:8px;height:42px;padding:0 14px;
  border-radius:12px;background:var(--bg-tint);border:1px solid var(--line);
  font-size:.8rem;font-weight:600;color:var(--brand-navy);white-space:nowrap;
}
[data-theme="dark"] .chip{color:var(--ink)}
.chip svg{color:var(--brand-gold-deep)}
.dot{
  position:absolute;top:10px;right:11px;width:8px;height:8px;border-radius:50%;
  background:var(--brand-crimson);border:2px solid var(--card);
  box-shadow:0 0 0 2px rgba(155,32,51,.2);
}
.user{position:relative}
.user-btn{
  display:flex;align-items:center;gap:10px;height:46px;padding:0 10px 0 4px;
  border-radius:14px;border:1px solid var(--line);background:var(--card);color:var(--ink);
  transition:border-color .2s,box-shadow .2s;
}
.user-btn:hover{border-color:var(--line-strong);box-shadow:var(--shadow-sm)}
.avatar{
  width:38px;height:38px;border-radius:50%;
  background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft));
  color:var(--brand-gold-light);display:grid;place-items:center;
  font-weight:700;font-size:.82rem;
  border:2px solid var(--brand-gold);
  box-shadow:0 0 0 2px var(--card) inset;
}
.user-btn .who{text-align:left;line-height:1.2}
.user-btn .who b{display:block;font-size:.86rem;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--ink)}
.user-btn .who span{font-size:.72rem;color:var(--muted)}
.menu{
  position:absolute;right:0;top:calc(100% + 8px);min-width:230px;
  background:var(--card);border:1px solid var(--line);border-radius:14px;
  box-shadow:var(--shadow-lg);padding:6px;display:none;z-index:70;
  animation:menuIn .2s var(--spring);
}
@keyframes menuIn{from{opacity:0;transform:translateY(-6px) scale(.98)}to{opacity:1;transform:none}}
.menu.show{display:block}
.menu a,.menu button{
  display:flex;align-items:center;gap:10px;width:100%;min-height:44px;
  padding:10px 12px;border-radius:10px;font-size:.9rem;text-decoration:none;
  color:var(--ink);text-align:left;transition:background .15s;
}
.menu a:hover,.menu button:hover{background:var(--bg-tint)}
.menu .danger{color:var(--brand-crimson)}
.menu hr{border:0;border-top:1px solid var(--line);margin:6px 0}

.page{
  padding:28px clamp(16px,3vw,36px) 40px;width:100%;max-width:1440px;flex:1;
  margin:0 auto;position:relative;z-index:1;
}
.page-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:24px}
.page-head h1{
  font-family:var(--head);font-size:clamp(1.8rem,4vw,2.4rem);line-height:1.1;
  color:var(--brand-navy);letter-spacing:-.015em;font-weight:700;
}
[data-theme="dark"] .page-head h1{color:var(--ink)}
.page-head p{color:var(--muted);font-size:.92rem;margin-top:6px}
.page-head>div:last-child{display:flex;gap:10px;flex-wrap:wrap}
.foot{
  padding:20px clamp(16px,3vw,36px);border-top:1px solid var(--line);
  font-size:.8rem;color:var(--muted);
  display:flex;justify-content:space-between;gap:6px 14px;flex-wrap:wrap;
  background:color-mix(in srgb,var(--card) 50%,transparent);
}
.alert{display:flex;gap:10px;padding:14px 16px;border-radius:12px;margin-bottom:18px;font-size:.9rem;border:1px solid}
.alert.ok{background:#ecfdf5;border-color:#a7f3d0;color:#065f46}
.alert.bad{background:#fef2f2;border-color:#fecaca;color:#991b1b}
.alert ul{margin:6px 0 0 18px}

.card{
  background:var(--card);border:1px solid var(--line);border-radius:var(--r);
  box-shadow:var(--shadow-sm);transition:background .3s,border-color .3s;
}
.card-h{
  display:flex;justify-content:space-between;align-items:center;gap:10px;
  padding:18px 22px;border-bottom:1px solid var(--line);
}
.card-h h2{
  font-family:var(--head);font-size:1.25rem;color:var(--brand-navy);
  font-weight:700;letter-spacing:-.01em;
}
[data-theme="dark"] .card-h h2{color:var(--ink)}
.card-b{padding:22px}
.grid{display:grid;gap:18px}
.stats{grid-template-columns:repeat(4,1fr);margin-bottom:18px}
.cols-2{grid-template-columns:1.4fr 1fr}
.stat{padding:20px;display:flex;gap:14px;align-items:center;min-width:0;transition:transform .25s var(--ease),box-shadow .25s}
.stat:hover{transform:translateY(-2px);box-shadow:var(--shadow-md)}
.stat .ic{width:52px;height:52px;border-radius:14px;display:grid;place-items:center;font-size:22px;color:#fff;flex:none}
.c-navy{background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft))}
.c-crimson{background:linear-gradient(135deg,var(--brand-crimson),var(--brand-crimson-deep))}
.c-gold{background:var(--grad-gold);color:var(--brand-navy)}
.c-steel{background:linear-gradient(135deg,#2f5f94,#4a82bd)}
.stat b{display:block;font-family:var(--head);font-size:2.2rem;line-height:1;color:var(--brand-navy);font-weight:700;letter-spacing:-.02em}
[data-theme="dark"] .stat b{color:var(--ink)}
.stat span{font-size:.8rem;color:var(--muted);line-height:1.3;display:block;margin-top:4px}
.empty{text-align:center;padding:40px 24px;color:var(--muted);font-size:.9rem}
.empty b{display:block;color:var(--brand-navy);margin-bottom:6px;font-size:.95rem;font-weight:600}
[data-theme="dark"] .empty b{color:var(--ink)}
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:8px;
  min-height:44px;padding:10px 18px;border-radius:12px;font-weight:600;font-size:.9rem;
  text-decoration:none;transition:transform .15s,box-shadow .2s,background .2s;
  white-space:nowrap;border:1px solid transparent;
}
.btn:hover{transform:translateY(-1px)}
.btn:active{transform:translateY(0)}
.btn-crimson{
  background:linear-gradient(135deg,var(--brand-crimson),var(--brand-crimson-deep));
  color:#fff;box-shadow:0 10px 24px -12px rgba(155,32,51,.7);
}
.btn-crimson:hover{box-shadow:0 14px 30px -12px rgba(155,32,51,.85)}
.btn-navy{background:var(--brand-navy);color:#fff;box-shadow:0 8px 20px -10px rgba(10,31,68,.6)}
.btn-gold{background:var(--brand-gold);color:var(--brand-navy);box-shadow:0 10px 24px -12px rgba(212,175,55,.7)}
.btn-gold:hover{background:var(--brand-gold-light)}
.btn-ghost{background:var(--card);border-color:var(--line);color:var(--brand-navy)}
[data-theme="dark"] .btn-ghost{color:var(--ink)}
.btn-ghost:hover{background:var(--bg-tint)}
.btn-light{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.3);color:#fff;backdrop-filter:blur(8px)}
.btn-light:hover{background:rgba(255,255,255,.18)}

.drawer-overlay{position:fixed;inset:0;background:rgba(3,6,15,.5);backdrop-filter:blur(2px);z-index:8000;opacity:0;pointer-events:none;transition:opacity .3s}
.drawer{
  position:fixed;top:0;right:0;bottom:0;width:min(420px,100vw);
  background:var(--card);z-index:8001;box-shadow:-20px 0 60px -20px rgba(0,0,0,.4);
  transform:translateX(102%);transition:transform .35s var(--ease);
  display:flex;flex-direction:column;padding-top:var(--sat);
}
body.drawer-open .drawer-overlay{opacity:1;pointer-events:auto}
body.drawer-open .drawer{transform:none}
.drawer-h{display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid var(--line);flex:none}
.drawer-h h2{font-family:var(--head);font-size:1.3rem;font-weight:700;color:var(--ink)}
.drawer-tabs{display:flex;gap:4px;padding:12px 16px;border-bottom:1px solid var(--line);flex:none}
.drawer-tab{flex:1;padding:8px 12px;border-radius:10px;font-size:.82rem;font-weight:600;color:var(--muted);transition:background .2s,color .2s;text-align:center}
.drawer-tab.on{background:var(--bg-tint);color:var(--brand-gold-deep)}
.drawer-b{flex:1;overflow-y:auto;padding:8px}
.notif{display:flex;gap:12px;padding:12px;border-radius:12px;text-decoration:none;color:inherit;transition:background .2s}
.notif:hover{background:var(--bg-tint)}
.notif.unread{background:linear-gradient(90deg,rgba(212,175,55,.08),transparent)}
.notif-ic{width:38px;height:38px;border-radius:10px;display:grid;place-items:center;flex:none;color:#fff;font-size:17px}
.notif-body b{display:block;font-size:.86rem;font-weight:600;color:var(--ink);margin-bottom:2px}
.notif-body p{font-size:.78rem;color:var(--muted);line-height:1.4}
.notif-body small{font-size:.7rem;color:var(--muted);display:block;margin-top:4px}

.cmdk{position:fixed;inset:0;z-index:9000;display:none;place-items:flex-start;padding-top:12vh;background:rgba(3,6,15,.5);backdrop-filter:blur(6px)}
.cmdk.show{display:grid;animation:cmdkIn .2s var(--ease)}
@keyframes cmdkIn{from{opacity:0}to{opacity:1}}
.cmdk-box{
  width:min(600px,calc(100vw - 32px));background:var(--card);border-radius:16px;
  box-shadow:0 24px 60px -20px rgba(0,0,0,.4);overflow:hidden;margin:0 auto;
  animation:cmdkBoxIn .3s var(--spring);
}
@keyframes cmdkBoxIn{from{transform:translateY(-12px) scale(.97);opacity:0}to{transform:none;opacity:1}}
.cmdk-input{display:flex;align-items:center;gap:12px;padding:16px 20px;border-bottom:1px solid var(--line)}
.cmdk-input svg{font-size:18px;color:var(--muted)}
.cmdk-input input{flex:1;border:0;background:none;outline:0;font:inherit;font-size:1rem;color:var(--ink)}
.cmdk-list{max-height:400px;overflow-y:auto;padding:8px}
.cmdk-item{
  display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:10px;
  font-size:.9rem;color:var(--ink-soft);cursor:pointer;text-decoration:none;
  transition:background .15s;
}
.cmdk-item:hover,.cmdk-item.sel{background:var(--bg-tint);color:var(--ink)}
.cmdk-item svg{color:var(--brand-gold-deep)}
.cmdk-item .k{
  margin-left:auto;font-size:.7rem;color:var(--muted);
  background:var(--bg-tint);padding:2px 8px;border-radius:6px;border:1px solid var(--line);
}

.toasts{position:fixed;bottom:20px;right:20px;z-index:9500;display:flex;flex-direction:column;gap:10px;pointer-events:none}
.toast{
  pointer-events:auto;min-width:280px;max-width:400px;background:var(--card);
  border:1px solid var(--line);border-left:4px solid var(--brand-navy);
  border-radius:12px;padding:14px 16px;box-shadow:var(--shadow-lg);
  display:flex;gap:10px;align-items:flex-start;animation:toastIn .3s var(--spring);
}
.toast.success{border-left-color:var(--brand-gold)}
.toast.error{border-left-color:var(--brand-crimson)}
.toast.warn{border-left-color:var(--brand-gold-deep)}
.toast svg{font-size:18px;flex:none;margin-top:1px}
.toast.success svg{color:var(--brand-gold-deep)}
.toast.error svg{color:var(--brand-crimson)}
.toast.warn svg{color:var(--brand-gold-deep)}
.toast-body{flex:1;font-size:.86rem;color:var(--ink);line-height:1.4}
@keyframes toastIn{from{transform:translateX(120%);opacity:0}to{transform:none;opacity:1}}
.toast.out{animation:toastOut .25s var(--ease) forwards}
@keyframes toastOut{to{transform:translateX(120%);opacity:0}}

.scroll-top{
  position:fixed;right:22px;bottom:90px;z-index:44;width:44px;height:44px;border-radius:50%;
  background:var(--brand-navy);color:var(--brand-gold-light);display:grid;place-items:center;
  font-size:18px;box-shadow:0 12px 30px -10px rgba(10,31,68,.6);
  opacity:0;transform:translateY(10px) scale(.9);pointer-events:none;
  transition:opacity .25s,transform .25s;
}
.scroll-top.show{opacity:1;transform:none;pointer-events:auto}
.scroll-top:hover{background:var(--brand-gold);color:var(--brand-navy)}

.fab{
  display:none;position:fixed;right:16px;bottom:calc(82px + var(--sab));z-index:46;
  width:56px;height:56px;border-radius:50%;
  background:linear-gradient(135deg,var(--brand-crimson),var(--brand-crimson-deep));
  color:#fff;place-items:center;font-size:24px;
  box-shadow:0 12px 30px -8px rgba(155,32,51,.7);
  transition:transform .2s var(--spring);
}
.fab:hover{transform:scale(1.06)}

.theme-toggle{position:relative;overflow:hidden}
.theme-toggle .sun,.theme-toggle .moon{position:absolute;transition:transform .4s var(--ease),opacity .3s}
[data-theme="light"] .moon{transform:translateY(20px) rotate(90deg);opacity:0}
[data-theme="dark"] .sun{transform:translateY(-20px) rotate(-90deg);opacity:0}

.tabbar{display:none}

@media (max-width:1100px){.stats{grid-template-columns:repeat(2,1fr)}}

@media (max-width:1024px){
  .side{transform:translateX(-102%);width:min(86vw,320px);box-shadow:20px 0 60px -20px rgba(0,0,0,.6)}
  body.nav-open .side{transform:none}
  .close{display:grid}
  .main{margin-left:0}
  .watermark{left:0}
  .burger{display:grid}
  .cols-2{grid-template-columns:1fr}
  .chip{display:none}
  .search kbd{display:none}
}

@media (max-width:720px){
  :root{--top:62px}
  body{font-size:14.5px}
  .top{gap:8px}
  .top-brand{display:block}
  .s-btn{display:grid}
  .user-btn .who,.user-btn>svg{display:none}
  .user-btn{padding:0 3px;border-radius:50%;height:42px;width:42px}
  .avatar{width:34px;height:34px}
  .search{display:none;position:absolute;inset:var(--sat) 0 0 0;max-width:none;padding:0 14px;background:var(--card);z-index:5}
  .top.searching .search{display:flex}
  .search>svg{left:28px}
  .search .s-close{display:grid;width:42px;height:42px;flex:none;background:var(--bg-tint);border-radius:12px;color:var(--brand-navy);place-items:center;font-size:18px}
  .page{padding:18px 14px calc(128px + var(--sab))}
  .page-head{margin-bottom:18px}
  .page-head>div:last-child{width:100%}
  .page-head>div:last-child .btn{flex:1}
  .grid{gap:12px}
  .stats{gap:10px}
  .stat{padding:14px;flex-direction:column;align-items:flex-start;gap:10px}
  .stat .ic{width:42px;height:42px;font-size:19px}
  .stat b{font-size:1.8rem}
  .card-h{padding:14px 16px}
  .card-b{padding:16px}
  .foot{padding-bottom:calc(128px + var(--sab));flex-direction:column}
  .menu{position:fixed;left:12px;right:12px;top:calc(var(--top) + var(--sat) + 6px);min-width:0}

  .tabbar{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    position:fixed;left:0;right:0;bottom:0;z-index:45;
    background:color-mix(in srgb,var(--card) 96%,transparent);
    backdrop-filter:blur(18px) saturate(180%);
    border-top:1px solid var(--line);
    padding:6px 6px calc(6px + var(--sab));
    box-shadow:0 -8px 24px -16px rgba(10,31,68,.28);
  }
  .tabbar::before{
    content:'';position:absolute;top:0;left:16%;right:16%;height:2px;
    background:var(--grad-gold);opacity:.55;
    border-radius:0 0 2px 2px;
    pointer-events:none;
  }
  .tabbar a,.tabbar button{
    position:relative;
    display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;
    min-height:52px;border-radius:12px;color:var(--muted);font-size:.66rem;font-weight:600;
    text-decoration:none;transition:color .2s,background .2s;
  }
  .tabbar svg{font-size:21px}
  .tabbar .on{color:var(--brand-gold-deep);background:rgba(212,175,55,.12)}
  .tabbar .on::after{
    content:'';
    position:absolute;top:-1px;left:50%;transform:translateX(-50%);
    width:18px;height:18px;border-radius:50%;
    background:var(--crest) center / contain no-repeat;
    background-color:#fff;
    border:1.5px solid var(--brand-gold);
    box-shadow:0 2px 6px -2px rgba(0,0,0,.25);
    pointer-events:none;
  }

  .mobile-credit{
    display:flex;align-items:center;justify-content:center;gap:8px;
    position:fixed;left:0;right:0;bottom:0;z-index:44;
    height:calc(20px + var(--sab));
    padding-bottom:var(--sab);
    background:var(--brand-navy);
    color:var(--brand-cream);
    font-size:.58rem;letter-spacing:.18em;text-transform:uppercase;
    font-weight:600;
  }
  .mobile-credit::before{
    content:'';width:14px;height:14px;border-radius:50%;
    background:var(--crest) center / contain no-repeat, #fff;
    border:1px solid var(--brand-gold);
    flex:none;
  }
  .mobile-credit em{font-style:normal;opacity:.7}

  .fab{display:grid}
  .scroll-top{display:none}
  .toasts{left:12px;right:12px;bottom:calc(112px + var(--sab))}
  .toast{min-width:0;width:100%}
  .drawer{width:100vw}
  .watermark{background-size:min(80vmin,420px)}
}

@media (max-width:380px){
  .stats{grid-template-columns:1fr}
  .stat{flex-direction:row;align-items:center}
  .mobile-credit{font-size:.52rem;letter-spacing:.12em}
}

@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{
    animation-duration:.01ms!important;
    animation-iteration-count:1!important;
    transition-duration:.01ms!important;
    scroll-behavior:auto!important;
  }
}
@media print{
  .side,.top,.tabbar,.watermark,.cmdk,.overlay,#preloader,.scroll-top,.fab,.toasts,.drawer,.drawer-overlay,.mobile-credit{display:none!important}
  .main{margin:0}
  body{background:#fff;color:#000}
}

.quick-modal {
  position: fixed;
  inset: 0;
  z-index: 9200;
  display: none;
  place-items: center;
  background: rgba(3, 6, 15, 0.55);
  backdrop-filter: blur(6px);
  padding: 16px;
}
.quick-modal.show {
  display: grid;
  animation: qmIn 0.25s var(--ease);
}
@keyframes qmIn { from { opacity: 0; } to { opacity: 1; } }

.quick-modal-box {
  width: min(640px, 100%);
  background: var(--card);
  border-radius: 20px;
  box-shadow: 0 32px 80px -24px rgba(0, 0, 0, 0.5);
  overflow: hidden;
  animation: qmBoxIn 0.32s var(--spring);
  display: flex;
  flex-direction: column;
  max-height: min(90vh, 600px);
}
@keyframes qmBoxIn {
  from { transform: translateY(-18px) scale(0.97); opacity: 0; }
  to { transform: none; opacity: 1; }
}

.quick-modal-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 18px 22px;
  border-bottom: 1px solid var(--line);
  flex: none;
}
.quick-modal-head h2 {
  font-family: var(--head);
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--brand-navy);
  display: flex;
  align-items: center;
  gap: 10px;
  letter-spacing: -0.01em;
}
[data-theme="dark"] .quick-modal-head h2 { color: var(--ink); }
.quick-modal-head h2 svg { color: var(--brand-gold); font-size: 22px; }

.quick-modal-body {
  padding: 22px;
  overflow-y: auto;
  flex: 1;
}

.quick-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 14px;
}
@media (max-width: 600px) {
  .quick-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
  .quick-modal-body { padding: 16px; }
  .quick-modal-head { padding: 14px 16px; }
}
@media (max-width: 380px) {
  .quick-grid { grid-template-columns: 1fr; }
}

.quick-item {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 6px;
  padding: 16px 14px;
  border-radius: 16px;
  border: 1px solid var(--line);
  background: var(--bg-tint);
  text-decoration: none;
  color: var(--ink);
  transition: transform 0.2s var(--ease), box-shadow 0.25s, border-color 0.2s;
}
.quick-item:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
  border-color: var(--brand-gold);
  background: var(--card);
}
.quick-item:active { transform: scale(0.98); }

.quick-ic {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  display: grid;
  place-items: center;
  font-size: 20px;
  color: #fff;
  margin-bottom: 4px;
  flex: none;
}
.quick-ic.c-gold { background: var(--grad-gold); color: var(--brand-navy); }
.quick-ic.c-crimson { background: linear-gradient(135deg, var(--brand-crimson), var(--brand-crimson-deep)); }
.quick-ic.c-navy { background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft)); }
.quick-ic.c-steel { background: linear-gradient(135deg, #2f5f94, #4a82bd); }

.quick-item b {
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--brand-navy);
  line-height: 1.3;
}
[data-theme="dark"] .quick-item b { color: var(--ink); }
.quick-item small {
  font-size: 0.72rem;
  color: var(--muted);
  line-height: 1.35;
}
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

  // ✅ Helper to safely resolve hybrid route names (returns '#' if missing)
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

    // ✅ HYBRID EXAM PORTAL — STAFF (URLs corrected to /staff/hybrid/*)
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

    // ✅ NEW: Messages added to Communication
    'Communication' => [
      ['Announcements', 'i-message', 'staff/announcements', 'staff/announcements*'],
      ['Messages',      'i-message', 'messages',            'messages*', $unreadMsgs],
    ],
    'Account'       => [['My Profile', 'i-user', 'staff/profile', 'staff/profile*']],
  ];
  $tabs = [
    ['Home',       'i-home',      'staff/dashboard', 'staff/dashboard'],
    ['Classes',    'i-users',     'staff/classes',   'staff/classes*'],
    ['Attendance', 'i-check',     'staff/attendance','staff/attendance*'],
    ['Timetable',  'i-cal',       'staff/timetable', 'staff/timetable*'],
    ['Scores',     'i-edit',      'staff/scores',    'staff/scores*'],
  ];
  $logoutUrl = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');
@endphp

{{-- PRELOADER --}}
<div id="preloader" role="status" aria-live="polite">
  <div class="pl-box">
    <div class="pl-mark">
      <div class="pl-ring"></div>
      <img src="https://i.imgur.com/hVYde0j.png" alt="">
    </div>
    <h2>God's Wisdom International</h2>
    <p>Staff Portal</p>
    <div class="pl-bar"><i></i></div>
    <div class="pl-tag">In God We Trust</div>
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
  {{-- ✅ HYBRID EXAMS icon --}}
  <symbol id="i-hybrid" viewBox="0 0 24 24">
    <rect x="2" y="3" width="20" height="14" rx="2"/>
    <line x1="8" y1="21" x2="16" y2="21"/>
    <line x1="12" y1="17" x2="12" y2="21"/>
    <path d="M7 8h4"/>
    <path d="M7 12h6"/>
    <circle cx="17" cy="10" r="2"/>
  </symbol>
</svg>

<a href="#content" class="skip">Skip to content</a>

{{-- ============================================================
     SIDEBAR
     ============================================================ --}}
<aside class="side" id="side" aria-label="Staff navigation">
  <div class="brand">
    <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest">
    <div><b>GWISS</b><span>Staff Portal</span></div>
    <button type="button" class="close" id="closeNav" aria-label="Close menu"><svg class="i"><use href="#i-x"/></svg></button>
  </div>
  <nav class="nav">
    @foreach ($nav as $group => $items)
      <div class="grp">{{ $group }}</div>
      @foreach ($items as $item)
        <a href="{{ url($item[2]) }}" class="{{ request()->is($item[3]) ? 'on' : '' }}" @if(request()->is($item[3])) aria-current="page" @endif>
          <svg class="i"><use href="#{{ $item[1] }}"/></svg>
          {{ $item[0] }}
          @if (!empty($item[4]))<span class="badge">{{ $item[4] }}</span>@endif
        </a>
      @endforeach
    @endforeach
  </nav>
  <div class="side-foot">
    <img class="seal" src="https://i.imgur.com/hVYde0j.png" alt="">
    <div class="meta">
      <em>In God We Trust</em>
      <small>God's Wisdom Int'l Secondary School</small>
    </div>
  </div>
</aside>
<div class="overlay" id="overlay"></div>

<div class="main">
  <header class="top" id="top">
    <button class="icon-btn burger" id="burger" aria-label="Open menu" aria-controls="side" aria-expanded="false"><svg class="i"><use href="#i-menu"/></svg></button>
    <a href="{{ url('/staff/dashboard') }}" class="top-brand" aria-label="Dashboard"><img src="https://i.imgur.com/hVYde0j.png" alt=""></a>

    <label class="search" id="searchWrap">
      <svg class="i"><use href="#i-search"/></svg>
      <input type="search" id="searchInput" placeholder="Search students, classes, assignments…" aria-label="Search">
      <kbd>⌘K</kbd>
      <button type="button" class="s-close" id="searchClose" aria-label="Close search"><svg class="i"><use href="#i-x"/></svg></button>
    </label>

    <span class="sp"></span>

    <button type="button" class="icon-btn s-btn" id="searchBtn" aria-label="Search"><svg class="i"><use href="#i-search"/></svg></button>
    <span class="chip"><svg class="i"><use href="#i-cal"/></svg>{{ $academicSession ?? '2026/2027' }} · {{ $academicTerm ?? 'First Term' }}</span>

    <button type="button" class="icon-btn theme-toggle" id="themeBtn" aria-label="Toggle theme" title="Toggle theme (T)">
      <svg class="i sun"><use href="#i-sun"/></svg>
      <svg class="i moon"><use href="#i-moon"/></svg>
    </button>

    {{-- ✅ NEW: Messages shortcut --}}
    <a href="{{ url('/messages') }}" class="icon-btn" aria-label="Messages" title="Messages (g then i)">
      <svg class="i"><use href="#i-message"/></svg>
      @if ($unreadMsgs > 0)<span class="dot"></span>@endif
    </a>

    <button type="button" class="icon-btn" id="notifBtn" aria-label="Notifications">
      <svg class="i"><use href="#i-bell"/></svg>
      @if (($unreadCount ?? 0) > 0)<span class="dot"></span>@endif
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

        {{-- ✅ HYBRID EXAMS quick links (corrected routes) --}}
        <a href="{{ $hybridRoute('staff.hybrid.dashboard') }}" role="menuitem"><svg class="i"><use href="#i-hybrid"/></svg>Hybrid Exam Dashboard</a>
        <a href="{{ $hybridRoute('staff.hybrid.papers.create') }}" role="menuitem"><svg class="i"><use href="#i-plus"/></svg>Create Hybrid Paper</a>
        <a href="{{ $hybridRoute('staff.hybrid.attempts.index') }}" role="menuitem"><svg class="i"><use href="#i-edit"/></svg>Hybrid Grading Queue</a>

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
    <a href="{{ url('/staff/announcements') }}" class="notif unread">
      <span class="notif-ic c-gold"><svg class="i"><use href="#i-message"/></svg></span>
      <div class="notif-body"><b>Mid-term break begins Friday</b><p>School closes for mid-term break. Resumption next Wednesday.</p><small>2 hours ago</small></div>
    </a>
    <a href="{{ url('/staff/scores') }}" class="notif unread">
      <span class="notif-ic c-crimson"><svg class="i"><use href="#i-edit"/></svg></span>
      <div class="notif-body"><b>Submit CA scores</b><p>Continuous assessment scores are due next Wednesday.</p><small>Yesterday</small></div>
    </a>

    {{-- ✅ HYBRID notification (corrected route) --}}
    <a href="{{ $hybridRoute('staff.hybrid.attempts.index') }}" class="notif unread">
      <span class="notif-ic c-navy"><svg class="i"><use href="#i-hybrid"/></svg></span>
      <div class="notif-body"><b>Hybrid exams awaiting grading</b><p>You have student submissions pending review. Open the grading queue.</p><small>30 minutes ago</small></div>
    </a>

    <a href="{{ url('/staff/results/uploads') }}" class="notif unread">
      <span class="notif-ic c-gold"><svg class="i"><use href="#i-upload"/></svg></span>
      <div class="notif-body"><b>Upload term results</b><p>Use the results uploads page to import scores for your classes.</p><small>1 hour ago</small></div>
    </a>
    <a href="{{ url('/staff/results/midterm') }}" class="notif unread">
      <span class="notif-ic c-gold"><svg class="i"><use href="#i-midterm"/></svg></span>
      <div class="notif-body"><b>Mid-term results now open</b><p>Use the template to import mid-term results for your classes.</p><small>3 hours ago</small></div>
    </a>
    <a href="{{ url('/staff/exams') }}" class="notif">
      <span class="notif-ic c-steel"><svg class="i"><use href="#i-clipboard"/></svg></span>
      <div class="notif-body"><b>Exam timetable published</b><p>The first term examination timetable is now available.</p><small>2 days ago</small></div>
    </a>
    <a href="{{ url('/staff/timetable') }}" class="notif">
      <span class="notif-ic c-steel"><svg class="i"><use href="#i-cal"/></svg></span>
      <div class="notif-body"><b>Timetable updated</b><p>The term timetable has been updated. Review your periods.</p><small>3 days ago</small></div>
    </a>
    <a href="{{ url('/staff/announcements') }}" class="notif">
      <span class="notif-ic c-navy"><svg class="i"><use href="#i-info"/></svg></span>
      <div class="notif-body"><b>Staff development workshop</b><p>All staff are required to attend the workshop on Saturday.</p><small>2 days ago</small></div>
    </a>
  </div>
</aside>

{{-- ============================================================
     MOBILE BOTTOM NAV + BRANDED CREDIT STRIP
     ============================================================ --}}
<nav class="tabbar" aria-label="Quick navigation">
  @foreach ($tabs as $t)
    <a href="{{ url($t[2]) }}" class="{{ request()->is($t[3]) ? 'on' : '' }}" @if(request()->is($t[3])) aria-current="page" @endif>
      <svg class="i"><use href="#{{ $t[1] }}"/></svg>{{ $t[0] }}
    </a>
  @endforeach
  <button type="button" id="moreBtn"><svg class="i"><use href="#i-grid"/></svg>More</button>
</nav>
<div class="mobile-credit" aria-hidden="true">
  <span>GWISS</span><em>· In God We Trust ·</em>
</div>

{{-- FAB Quick Action --}}
<button type="button" class="fab" id="fab" aria-label="Quick action"><svg class="i"><use href="#i-plus"/></svg></button>
<button type="button" class="scroll-top" id="scrollTop" aria-label="Back to top"><svg class="i"><use href="#i-up"/></svg></button>

<div class="toasts" id="toasts" aria-live="polite" aria-atomic="false"></div>

{{-- Command palette --}}
<div class="cmdk" id="cmdk" role="dialog" aria-modal="true" aria-label="Command palette">
  <div class="cmdk-box">
    <div class="cmdk-input">
      <svg class="i"><use href="#i-search"/></svg>
      <input type="text" id="cmdkInput" placeholder="Jump to… (type to filter)" autocomplete="off">
      <kbd style="font-family:var(--body);font-size:.7rem;color:var(--muted);background:var(--bg-tint);padding:3px 8px;border-radius:6px;border:1px solid var(--line)">ESC</kbd>
    </div>
    <div class="cmdk-list" id="cmdkList"></div>
  </div>
</div>

{{-- ============================================================
     QUICK ACTIONS MODAL
     ============================================================ --}}
<div class="quick-modal" id="quickModal" aria-hidden="true" role="dialog" aria-labelledby="quickModalTitle">
  <div class="quick-modal-box">
    <div class="quick-modal-head">
      <h2 id="quickModalTitle"><svg class="i"><use href="#i-plus"/></svg> Quick Actions</h2>
      <button type="button" class="icon-btn" id="quickModalClose" aria-label="Close"><svg class="i"><use href="#i-x"/></svg></button>
    </div>
    <div class="quick-modal-body">
      <div class="quick-grid">
        <a href="{{ url('/staff/attendance') }}" class="quick-item">
          <span class="quick-ic c-gold"><svg class="i"><use href="#i-check"/></svg></span>
          <b>Take Attendance</b>
          <small>Mark today's register</small>
        </a>
        <a href="{{ url('/staff/scores') }}" class="quick-item">
          <span class="quick-ic c-crimson"><svg class="i"><use href="#i-edit"/></svg></span>
          <b>Enter Scores</b>
          <small>Record CA / exam marks</small>
        </a>
        <a href="{{ url('/staff/assignments') }}" class="quick-item">
          <span class="quick-ic c-navy"><svg class="i"><use href="#i-clipboard"/></svg></span>
          <b>New Assignment</b>
          <small>Create homework / task</small>
        </a>
        <a href="{{ url('/staff/lesson-plans') }}" class="quick-item">
          <span class="quick-ic c-steel"><svg class="i"><use href="#i-book"/></svg></span>
          <b>Lesson Plan</b>
          <small>Prepare a new lesson</small>
        </a>
        <a href="{{ url('/staff/timetable') }}" class="quick-item">
          <span class="quick-ic c-steel"><svg class="i"><use href="#i-cal"/></svg></span>
          <b>Upload Timetable</b>
          <small>Add or update the class schedule</small>
        </a>
        <a href="{{ url('/staff/resources') }}" class="quick-item">
          <span class="quick-ic c-gold"><svg class="i"><use href="#i-file"/></svg></span>
          <b>Upload Resource</b>
          <small>Share a document</small>
        </a>
        <a href="{{ url('/staff/announcements') }}" class="quick-item">
          <span class="quick-ic c-crimson"><svg class="i"><use href="#i-message"/></svg></span>
          <b>Announcement</b>
          <small>Post to class / staff</small>
        </a>

        {{-- ✅ NEW: Messages quick actions --}}
        <a href="{{ url('/messages/new') }}" class="quick-item">
          <span class="quick-ic c-navy"><svg class="i"><use href="#i-message"/></svg></span>
          <b>New Message</b>
          <small>Chat with staff, students or admin</small>
        </a>
        <a href="{{ url('/messages') }}" class="quick-item">
          <span class="quick-ic c-gold"><svg class="i"><use href="#i-message"/></svg></span>
          <b>Inbox</b>
          <small>Read your messages</small>
        </a>

        <a href="{{ url('/staff/videos/upload') }}" class="quick-item">
          <span class="quick-ic c-navy"><svg class="i"><use href="#i-monitor"/></svg></span>
          <b>Upload Video</b>
          <small>Add a lesson video</small>
        </a>
        <a href="{{ url('/staff/results/uploads') }}" class="quick-item">
          <span class="quick-ic c-gold"><svg class="i"><use href="#i-upload"/></svg></span>
          <b>Results Uploads</b>
          <small>Import scores for your classes</small>
        </a>
        <a href="{{ url('/staff/results/uploads/template') }}" class="quick-item">
          <span class="quick-ic c-steel"><svg class="i"><use href="#i-file"/></svg></span>
          <b>Download Template</b>
          <small>Results import template</small>
        </a>
        <a href="{{ url('/staff/results/midterm') }}" class="quick-item">
          <span class="quick-ic c-gold"><svg class="i"><use href="#i-midterm"/></svg></span>
          <b>Mid-Term Results</b>
          <small>Open mid-term dashboard</small>
        </a>
        <a href="{{ url('/staff/results/midterm/template') }}" class="quick-item">
          <span class="quick-ic c-steel"><svg class="i"><use href="#i-file"/></svg></span>
          <b>Mid-Term Template</b>
          <small>Download import template</small>
        </a>

        {{-- ✅ HYBRID quick actions (corrected routes) --}}
        <a href="{{ $hybridRoute('staff.hybrid.papers.create') }}" class="quick-item">
          <span class="quick-ic c-navy"><svg class="i"><use href="#i-hybrid"/></svg></span>
          <b>Create Hybrid Paper</b>
          <small>Blend CBT + written questions</small>
        </a>
        <a href="{{ $hybridRoute('staff.hybrid.attempts.index') }}" class="quick-item">
          <span class="quick-ic c-crimson"><svg class="i"><use href="#i-edit"/></svg></span>
          <b>Grade Submissions</b>
          <small>Review hybrid exam attempts</small>
        </a>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  function $(s, r){ return (r||document).querySelector(s); }
  function $$(s, r){ return Array.from((r||document).querySelectorAll(s)); }
  var body = document.body, burger = $('#burger'), side = $('#side');

  var toasts = $('#toasts');
  window.GWISS = window.GWISS || {};
  window.GWISS.toast = function (msg, type, ms) {
    type = type || 'info'; ms = ms || 3500;
    var iconMap = { success:'#i-check-c', error:'#i-alert', warn:'#i-alert', info:'#i-info' };
    var t = document.createElement('div');
    t.className = 'toast ' + type;
    t.innerHTML = '<svg class="i"><use href="' + (iconMap[type]||iconMap.info) + '"/></svg><div class="toast-body">' + msg + '</div>';
    toasts.appendChild(t);
    setTimeout(function(){ t.classList.add('out'); setTimeout(function(){ t.remove(); }, 300); }, ms);
  };

  var pl = $('#preloader');
  if (pl) {
    var t0 = performance.now(), hidden = false;
    var hide = function () {
      if (hidden) return; hidden = true;
      var elapsed = performance.now() - t0;
      var delay = Math.max(0, 1600 - elapsed);
      setTimeout(function () {
        pl.classList.add('done');
        try { sessionStorage.setItem('gwiss_splash', '1'); } catch (e) {}
        setTimeout(function () { pl.remove(); }, 700);
      }, delay);
    };
    if (document.readyState === 'complete') hide(); else window.addEventListener('load', hide);
    setTimeout(hide, 6000);
  }

  var bar = $('#navbar');
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href]');
    if (!a || a.target === '_blank' || e.metaKey || e.ctrlKey || a.hasAttribute('download')) return;
    var u; try { u = new URL(a.href, location.href); } catch (x) { return; }
    if (u.origin !== location.origin || (u.pathname === location.pathname && u.hash)) return;
    bar.style.opacity = 1; bar.style.width = '72%';
  });
  window.addEventListener('pageshow', function () { bar.style.opacity = 0; bar.style.width = '0'; });

  function openNav()  { body.classList.add('nav-open'); burger.setAttribute('aria-expanded', 'true'); $('#closeNav').focus(); }
  function closeNav() { body.classList.remove('nav-open'); burger.setAttribute('aria-expanded', 'false'); }
  burger.addEventListener('click', function () { body.classList.contains('nav-open') ? closeNav() : openNav(); });
  $('#moreBtn').addEventListener('click', openNav);
  $('#closeNav').addEventListener('click', function () { closeNav(); burger.focus(); });
  $('#overlay').addEventListener('click', closeNav);
  side.addEventListener('click', function (e) { if (e.target.closest('.nav a')) closeNav(); });
  var x0 = null;
  side.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
  side.addEventListener('touchend', function (e) { if (x0 !== null && e.changedTouches[0].clientX - x0 < -60) closeNav(); x0 = null; });
  window.matchMedia('(min-width:1025px)').addEventListener('change', closeNav);

  var top = $('#top');
  $('#searchBtn').addEventListener('click', function () { top.classList.add('searching'); $('#searchInput').focus(); });
  $('#searchClose').addEventListener('click', function () { top.classList.remove('searching'); });

  var btn = $('#userBtn'), menu = $('#userMenu');
  function setMenu(on) { menu.classList.toggle('show', on); btn.setAttribute('aria-expanded', on); }
  btn.addEventListener('click', function (e) { e.stopPropagation(); setMenu(!menu.classList.contains('show')); });
  document.addEventListener('click', function (e) { if (!menu.contains(e.target)) setMenu(false); });

  var themeBtn = $('#themeBtn');
  function setTheme(t) {
    try { localStorage.setItem('gwiss_theme', t); } catch (e) {}
    var dark = t === 'dark' || (t === 'auto' && matchMedia('(prefers-color-scheme:dark)').matches);
    document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', dark ? '#04101F' : '#0A1F44');
  }
  themeBtn.addEventListener('click', function () {
    var cur = document.documentElement.getAttribute('data-theme');
    var next = cur === 'dark' ? 'light' : 'dark';
    setTheme(next);
    window.GWISS.toast('Switched to ' + next + ' theme', 'success', 1800);
  });

  var drawer = $('#notifDrawer'), drawerOverlay = $('#drawerOverlay');
  function openDrawer() { body.classList.add('drawer-open'); $('#drawerClose').focus(); }
  function closeDrawer() { body.classList.remove('drawer-open'); }
  $('#notifBtn').addEventListener('click', openDrawer);
  $('#drawerClose').addEventListener('click', closeDrawer);
  drawerOverlay.addEventListener('click', closeDrawer);
  $$('.drawer-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      $$('.drawer-tab').forEach(function (t) { t.classList.remove('on'); });
      tab.classList.add('on');
      var which = tab.dataset.tab;
      $$('#notifList .notif').forEach(function (n) {
        n.style.display = (which === 'unread' && !n.classList.contains('unread')) ? 'none' : '';
      });
    });
  });

  var st = $('#scrollTop');
  window.addEventListener('scroll', function () {
    st.classList.toggle('show', window.scrollY > 400);
  }, { passive: true });
  st.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  /* ============================================================
     FAB — open Quick Actions modal
     ============================================================ */
  var quickModal = $('#quickModal');
  function openQuickModal() {
    if (!quickModal) return;
    quickModal.classList.add('show');
    quickModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    var firstItem = quickModal.querySelector('.quick-item');
    if (firstItem) firstItem.focus();
  }
  function closeQuickModal() {
    if (!quickModal) return;
    quickModal.classList.remove('show');
    quickModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  $('#fab').addEventListener('click', openQuickModal);
  $('#quickModalClose').addEventListener('click', closeQuickModal);
  quickModal.addEventListener('click', function(e) {
    if (e.target === quickModal) closeQuickModal();
  });
  $$('.quick-item', quickModal).forEach(function(item) {
    item.addEventListener('click', function() {
      closeQuickModal();
      window.GWISS.toast('Navigating to ' + item.querySelector('b').textContent + '…', 'info', 1500);
    });
  });

  var cmdk = $('#cmdk'), cmdkInput = $('#cmdkInput'), cmdkList = $('#cmdkList');

  var items = [
    { label: 'Dashboard',       icon: 'i-home',      href: '{{ url('/staff/dashboard') }}' },
    { label: 'My Classes',      icon: 'i-users',     href: '{{ url('/staff/classes') }}' },
    { label: 'Attendance',      icon: 'i-check',     href: '{{ url('/staff/attendance') }}' },
    { label: 'Lesson Plans',    icon: 'i-book',      href: '{{ url('/staff/lesson-plans') }}' },
    { label: 'Assignments',     icon: 'i-clipboard', href: '{{ url('/staff/assignments') }}' },
    { label: 'Resources',       icon: 'i-file',      href: '{{ url('/staff/resources') }}' },
    { label: 'View Timetable',  icon: 'i-cal',       href: '{{ url('/staff/timetable') }}' },
    { label: 'Upload Timetable',icon: 'i-plus',      href: '{{ url('/staff/timetable') }}#upload' },
    { label: 'Video Library',   icon: 'i-monitor',   href: '{{ url('/staff/videos') }}' },
    { label: 'Upload Video',    icon: 'i-plus',      href: '{{ url('/staff/videos/upload') }}' },
    { label: 'Score Entry',     icon: 'i-edit',      href: '{{ url('/staff/scores') }}' },
    { label: 'Exams',           icon: 'i-clipboard', href: '{{ url('/staff/exams') }}' },
    { label: 'CBT Exams',       icon: 'i-monitor',   href: '{{ url('/staff/exams') }}' },
    { label: 'Exam Score Entry',icon: 'i-edit',      href: '{{ url('/staff/scores') }}' },
    { label: 'Results',         icon: 'i-award',     href: '{{ url('/staff/results') }}' },
    { label: 'Results Uploads',         icon: 'i-upload', href: '{{ url('/staff/results/uploads') }}' },
    { label: 'Results Import Template', icon: 'i-file',   href: '{{ url('/staff/results/uploads/template') }}' },
    { label: 'Import Results',          icon: 'i-plus',   href: '{{ url('/staff/results/uploads') }}#import' },
    { label: 'Reports',         icon: 'i-chart',     href: '{{ url('/staff/reports') }}' },
    { label: 'Mid-Term Results',        icon: 'i-midterm', href: '{{ url('/staff/results/midterm') }}' },
    { label: 'Mid-Term Template',       icon: 'i-file',    href: '{{ url('/staff/results/midterm/template') }}' },
    { label: 'Import Mid-Term Results', icon: 'i-plus',    href: '{{ url('/staff/results/midterm') }}#import' },

    // ✅ HYBRID EXAMS (corrected routes with safe fallbacks)
    { label: 'Hybrid Exam Dashboard', icon: 'i-hybrid', href: '{{ $hybridRoute("staff.hybrid.dashboard") }}' },
    { label: 'All Hybrid Papers',     icon: 'i-file',   href: '{{ $hybridRoute("staff.hybrid.papers.index") }}' },
    { label: 'Create Hybrid Paper',   icon: 'i-plus',   href: '{{ $hybridRoute("staff.hybrid.papers.create") }}' },
    { label: 'Hybrid Grading Queue',  icon: 'i-edit',   href: '{{ $hybridRoute("staff.hybrid.attempts.index") }}' },

    { label: 'Announcements',   icon: 'i-message',   href: '{{ url('/staff/announcements') }}' },

    // ✅ NEW: Messages
    { label: 'Messages (Inbox)', icon: 'i-message',  href: '{{ url('/messages') }}' },
    { label: 'New Message',      icon: 'i-plus',     href: '{{ url('/messages/new') }}' },

    { label: 'My Profile',      icon: 'i-user',      href: '{{ url('/staff/profile') }}' },
  ];
  var filter = '', sel = 0;
  function renderCmdk() {
    var q = filter.toLowerCase().trim();
    var list = items.filter(function(i){ return !q || i.label.toLowerCase().includes(q); });
    cmdkList.innerHTML = list.length ? list.map(function(i, idx){
      return '<a class="cmdk-item ' + (idx === sel ? 'sel' : '') + '" href="' + i.href + '"><svg class="i"><use href="#' + i.icon + '"/></svg>' + i.label + '<span class="k">↵</span></a>';
    }).join('') : '<div style="padding:24px;text-align:center;color:var(--muted);font-size:.85rem">No matches for "' + filter + '"</div>';
  }
  function openCmdk() { cmdk.classList.add('show'); filter = ''; sel = 0; cmdkInput.value = ''; renderCmdk(); setTimeout(function(){ cmdkInput.focus(); }, 20); }
  function closeCmdk() { cmdk.classList.remove('show'); }

  var gPressed = false, gTimer = null;
  document.addEventListener('keydown', function (e) {
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); cmdk.classList.contains('show') ? closeCmdk() : openCmdk(); return; }
    if (e.key === 'Escape') { setMenu(false); closeNav(); top.classList.remove('searching'); closeDrawer(); closeCmdk(); closeQuickModal(); return; }
    if (e.key === '/' && !e.metaKey && !e.ctrlKey) {
      var t = document.activeElement.tagName;
      if (t !== 'INPUT' && t !== 'TEXTAREA') { e.preventDefault(); top.classList.add('searching'); $('#searchInput').focus(); return; }
    }

    if (e.key === 'g' && !e.metaKey && !e.ctrlKey) {
      var tagG = document.activeElement.tagName;
      if (tagG !== 'INPUT' && tagG !== 'TEXTAREA') {
        gPressed = true;
        clearTimeout(gTimer);
        gTimer = setTimeout(function () { gPressed = false; }, 800);
        return;
      }
    } else if (gPressed) {
      var map = {
        d: '{{ url('/staff/dashboard') }}',
        a: '{{ url('/staff/attendance') }}',
        s: '{{ url('/staff/scores') }}',
        c: '{{ url('/staff/classes') }}',
        r: '{{ url('/staff/resources') }}',
        e: '{{ url('/staff/exams') }}',
        x: '{{ url('/staff/scores') }}',
        b: '{{ url('/staff/exams') }}',
        v: '{{ url('/staff/videos/upload') }}',
        t: '{{ url('/staff/timetable') }}',
        m: '{{ url('/staff/results/midterm') }}',
        u: '{{ url('/staff/results/uploads') }}',
        // ✅ HYBRID: g+h → Hybrid Dashboard, g+n → Create Hybrid Paper
        h: '{{ $hybridRoute("staff.hybrid.dashboard") }}',
        n: '{{ $hybridRoute("staff.hybrid.papers.create") }}',
        // ✅ MESSAGES: g+i → Inbox, g+w → New Message
        i: '{{ url('/messages') }}',
        w: '{{ url('/messages/new') }}',
      };
      if (map[e.key]) { e.preventDefault(); window.location.href = map[e.key]; }
      gPressed = false;
      return;
    }

    if (e.key === 't' && !e.metaKey && !e.ctrlKey && !gPressed) {
      var t2 = document.activeElement.tagName;
      if (t2 !== 'INPUT' && t2 !== 'TEXTAREA' && !cmdk.classList.contains('show')) { themeBtn.click(); }
    }

    if (cmdk.classList.contains('show')) {
      if (e.key === 'ArrowDown') { e.preventDefault(); sel = Math.min(sel + 1, $$('.cmdk-item').length - 1); renderCmdk(); }
      if (e.key === 'ArrowUp') { e.preventDefault(); sel = Math.max(sel - 1, 0); renderCmdk(); }
      if (e.key === 'Enter') { var a = $$('.cmdk-item')[sel]; if (a) { closeCmdk(); window.location.href = a.href; } }
    }
  });
  cmdkInput.addEventListener('input', function () { filter = cmdkInput.value; sel = 0; renderCmdk(); });
  cmdk.addEventListener('click', function (e) { if (e.target === cmdk) closeCmdk(); });

  function startClock(el) {
    function tick() {
      var d = new Date();
      var h = d.getHours(), m = d.getMinutes(), s = d.getSeconds();
      var ap = h >= 12 ? 'PM' : 'AM';
      h = h % 12 || 12;
      el.textContent = h + ':' + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0') + ' ' + ap;
    }
    tick(); setInterval(tick, 1000);
  }
  $$('.live-clock').forEach(startClock);

  @if (session('status'))
    window.GWISS.toast(@json(session('status')), 'success');
  @endif
  @if (session('success'))
    window.GWISS.toast(@json(session('success')), 'success');
  @endif
})();
</script>

@stack('scripts')
</body>
</html>