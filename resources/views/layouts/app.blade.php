<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
<meta name="theme-color" content="#0A1F44" />
<!-- PWA Manifest -->
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#0a1f44">
<link rel="apple-touch-icon" href="/images/icon-192x192.png">

{{-- ============================================================
     PRIMARY META
     ============================================================ --}}
<title>@yield('title', 'God\'s Wisdom International Secondary School — Where Excellence Meets Character')</title>
<meta name="description" content="@yield('meta_description', 'God\'s Wisdom International Secondary School, Ozubulu. Nurturing visionary leaders of hope — equipped with academic excellence, moral rectitude and global competence. In God we trust.')" />
<meta name="author" content="God's Wisdom International Secondary School" />
<meta name="keywords" content="GWISS, God's Wisdom International Secondary School, Ozubulu, Anambra, secondary school Nigeria, boarding school Anambra, WAEC NECO JAMB prep, Christian secondary school, Ekwusigo LGA" />
<meta name="robots" content="index, follow" />

{{-- ============================================================
     FAVICON — Imgur hosted image
     ============================================================ --}}
<link rel="icon" type="image/png" href="https://i.imgur.com/hVYde0j.png" />
<link rel="shortcut icon" type="image/png" href="https://i.imgur.com/hVYde0j.png" />
<link rel="apple-touch-icon" href="https://i.imgur.com/hVYde0j.png" />

{{-- ============================================================
     OPEN GRAPH
     ============================================================ --}}
<meta property="og:type" content="@yield('og_type', 'website')" />
<meta property="og:site_name" content="God's Wisdom International Secondary School" />
<meta property="og:title" content="@yield('og_title', 'God\'s Wisdom International Secondary School — Where Excellence Meets Character')" />
<meta property="og:description" content="@yield('og_description', 'Nurturing visionary leaders of hope — equipped with academic excellence, moral rectitude and global competence. Rooted in faith. Ready for the world.')" />
<meta property="og:url" content="{{ url()->current() }}" />
<meta property="og:image" content="@yield('og_image', 'https://i.imgur.com/hVYde0j.png')" />
<meta property="og:image:secure_url" content="@yield('og_image', 'https://i.imgur.com/hVYde0j.png')" />
<meta property="og:image:alt" content="God's Wisdom International Secondary School — Where Excellence Meets Character" />
<meta property="og:locale" content="en_NG" />

{{-- ============================================================
     TWITTER / X CARDS
     ============================================================ --}}
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:site" content="@gwiss_ng" />
<meta name="twitter:creator" content="@gwiss_ng" />
<meta name="twitter:title" content="@yield('og_title', 'God\'s Wisdom International Secondary School — Where Excellence Meets Character')" />
<meta name="twitter:description" content="@yield('og_description', 'Nurturing visionary leaders of hope — equipped with academic excellence, moral rectitude and global competence.')" />
<meta name="twitter:image" content="@yield('og_image', 'https://i.imgur.com/hVYde0j.png')" />
<meta name="twitter:image:alt" content="God's Wisdom International Secondary School" />
<meta name="twitter:url" content="{{ url()->current() }}" />

{{-- ============================================================
     FONTS
     ============================================================ --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Great+Vibes&display=swap" rel="stylesheet">

{{-- ============================================================
     SCHEMA.ORG — JSON-LD
     ============================================================ --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "EducationalOrganization",
  "name": "God's Wisdom International Secondary School",
  "alternateName": "GWISS",
  "url": "{{ url('/') }}",
  "logo": "https://i.imgur.com/hVYde0j.png",
  "image": "https://i.imgur.com/hVYde0j.png",
  "description": "A premier full-boarding secondary school in Ozubulu, Anambra State — where academic ambition meets profound moral formation.",
  "slogan": "Where Excellence Meets Character",
  "motto": "In God We Trust",
  "foundingDate": "2026-09-04",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Behind UNIZIK Teaching Hospital Permanent Site, Eziora Enugwu",
    "addressLocality": "Ozubulu",
    "addressRegion": "Anambra State",
    "addressCountry": "NG"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+234-703 185 8850",
    "email": "info@godswisdominternationalschools.com",
    "contactType": "Admissions",
    "areaServed": "NG",
    "availableLanguage": ["English", "Igbo"]
  },
  "sameAs": [
    "https://www.facebook.com/gwiss",
    "https://www.instagram.com/gwiss",
    "https://twitter.com/gwiss_ng",
    "https://www.youtube.com/@gwiss"
  ]
}
</script>

{{-- ============================================================
     PWA SERVICE WORKER & INSTALL LOGIC
     ============================================================ --}}
<script>
  // 1. Register the Service Worker
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
      navigator.serviceWorker.register('/sw.js').then(function(registration) {
        console.log('ServiceWorker registration successful with scope: ', registration.scope);
      }, function(err) {
        console.log('ServiceWorker registration failed: ', err);
      });
    });
  }

  // 2. Catch the Install Prompt
  let deferredPrompt;
  
  window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    
    const installBtnDesktop = document.getElementById('installAppBtn');
    const installBtnMobile = document.getElementById('installAppBtnMobile');
    
    if (installBtnDesktop) installBtnDesktop.style.display = 'inline-flex'; 
    if (installBtnMobile) installBtnMobile.style.display = 'flex';

    const handleInstallClick = () => {
      if (installBtnDesktop) installBtnDesktop.style.display = 'none';
      if (installBtnMobile) installBtnMobile.style.display = 'none';
      
      if (deferredPrompt) {
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((choiceResult) => {
          if (choiceResult.outcome === 'accepted') {
            console.log('User accepted the install prompt');
          } else {
            console.log('User dismissed the install prompt');
          }
          deferredPrompt = null;
        });
      }
    };

    if (installBtnDesktop) installBtnDesktop.addEventListener('click', handleInstallClick);
    if (installBtnMobile) installBtnMobile.addEventListener('click', handleInstallClick);
  });

  window.addEventListener('appinstalled', (evt) => {
    console.log('App was successfully installed');
    const installBtnDesktop = document.getElementById('installAppBtn');
    const installBtnMobile = document.getElementById('installAppBtnMobile');
    if (installBtnDesktop) installBtnDesktop.style.display = 'none';
    if (installBtnMobile) installBtnMobile.style.display = 'none';
  });
</script>

<style>
/* ============================================================
   GWSS DESIGN SYSTEM — GLOBAL LAYOUT
   ============================================================ */
:root{
  --navy:#0A1F44;
  --navy-deep:#061530;
  --navy-soft:#102a5c;
  --gold:#C9A227;
  --gold-light:#E8C766;
  --gold-deep:#8B6B12;
  --crimson:#8B1E2D;
  --ivory:#FBF8F1;
  --parchment:#F3ECDD;
  --charcoal:#1C1C1E;
  --slate:#4A5568;
  --line: rgba(10,31,68,.08);

  --bg: var(--ivory);
  --bg-alt: var(--parchment);
  --fg: var(--charcoal);
  --fg-muted: var(--slate);
  --head: var(--navy);

  --grad-navy-gold: linear-gradient(135deg, #0A1F44 0%, #1a3a6b 50%, #C9A227 100%);
  --grad-gold: linear-gradient(135deg, #E8C766 0%, #C9A227 100%);

  --font-head:'Cormorant Garamond', Georgia, serif;
  --font-body:'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
  --font-script:'Great Vibes', cursive;

  --r-sm:10px; --r-md:16px; --r-lg:24px; --r-xl:32px;
  --shadow-xs: 0 1px 2px rgba(10,31,68,.06);
  --shadow-sm: 0 2px 8px -2px rgba(10,31,68,.08);
  --shadow-md: 0 12px 32px -12px rgba(10,31,68,.18);
  --shadow-lg: 0 24px 60px -20px rgba(10,31,68,.30);
  --shadow-xl: 0 40px 80px -30px rgba(10,31,68,.45);
  --shadow-gold: 0 12px 32px -12px rgba(201,162,39,.55);

  --ease: cubic-bezier(.22,.61,.36,1);
  --ease-out: cubic-bezier(.16,1,.3,1);
  --dur:.35s;

  --nav-h:78px;
  --top-h:40px;
  --maxw:1240px;

  --sb-track:#0A1F44;
  --sb-thumb:#C9A227;
}

/* ================= RESET ================= */
*,*::before,*::after{ box-sizing:border-box; margin:0; padding:0; }
html{ scroll-behavior:smooth; -webkit-text-size-adjust:100%; }
body{
  font-family:var(--font-body); background:var(--bg); color:var(--fg);
  line-height:1.7; font-size:16px; overflow-x:hidden;
  -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale;
}
body.no-scroll{ overflow:hidden; }
img{ max-width:100%; display:block; }
button{ font:inherit; cursor:pointer; border:0; background:none; color:inherit; }
a{ color:inherit; text-decoration:none; transition:color var(--dur) var(--ease); }
h1,h2,h3,h4,h5{ font-family:var(--font-head); color:var(--head); line-height:1.12; font-weight:700; letter-spacing:-.015em; }
:focus-visible{ outline:3px solid var(--gold); outline-offset:3px; border-radius:6px; }
section{ scroll-margin-top: calc(var(--nav-h) + 16px); }

.skip{
  position:fixed; top:-100px; left:16px; z-index:10000;
  background:var(--gold); color:var(--navy); padding:12px 20px;
  border-radius:10px; font-weight:700; transition: top .3s var(--ease);
}
.skip:focus{ top:16px; }

::-webkit-scrollbar{ width:12px; height:12px; }
::-webkit-scrollbar-track{ background:var(--sb-track); }
::-webkit-scrollbar-thumb{ background:linear-gradient(180deg, var(--sb-thumb), var(--gold-deep)); border-radius:20px; border:2px solid var(--sb-track); }
::-webkit-scrollbar-thumb:hover{ background:var(--gold-light); }
html{ scrollbar-color: var(--sb-thumb) var(--sb-track); scrollbar-width: thin; }

/* ================= UTILITIES ================= */
.container{ width:min(var(--maxw), 92%); margin-inline:auto; position:relative; z-index:2; }
.section{ padding: clamp(72px, 9vw, 120px) 0; position:relative; overflow:hidden; isolation:isolate; }
.section--alt{ background: var(--bg-alt); }

/* ================= BUTTONS ================= */
.btn{
  display:inline-flex; align-items:center; justify-content:center; gap:10px;
  padding:14px 28px; border-radius:999px; font-weight:700; font-size:.92rem;
  letter-spacing:.01em; white-space:nowrap;
  transition: transform var(--dur) var(--ease), box-shadow var(--dur) var(--ease), background var(--dur) var(--ease), color var(--dur) var(--ease);
  position:relative; overflow:hidden; isolation:isolate;
}
.btn::after{
  content:''; position:absolute; inset:0; z-index:-1;
  background:linear-gradient(120deg, transparent 30%, rgba(255,255,255,.35) 50%, transparent 70%);
  transform:translateX(-120%); transition: transform .8s var(--ease);
}
.btn:hover::after{ transform:translateX(120%); }
.btn-gold{ background:var(--grad-gold); color:var(--navy); box-shadow: var(--shadow-gold); }
.btn-gold:hover{ transform:translateY(-2px); box-shadow: 0 18px 40px -12px rgba(201,162,39,.8); }
.btn-navy{ background:var(--navy); color:#fff; }
.btn-navy:hover{ background:var(--navy-deep); transform:translateY(-2px); box-shadow: var(--shadow-md); }
.btn-ghost{ background:transparent; color:#fff; border:1.5px solid rgba(255,255,255,.55); }
.btn-ghost:hover{ background:#fff; color:var(--navy); border-color:#fff; }
.btn-outline{ background:transparent; color:var(--navy); border:1.5px solid var(--navy); }
.btn-outline:hover{ background:var(--navy); color:#fff; }
.btn-sm{ padding:10px 18px; font-size:.84rem; }

/* ================= PRELOADER ================= */
#preloader{
  position:fixed; inset:0; z-index:10000;
  background: radial-gradient(circle at 50% 40%, var(--navy-soft) 0%, var(--navy-deep) 100%);
  display:grid; place-items:center; transition: opacity .7s var(--ease), visibility .7s;
}
#preloader.is-done{ opacity:0; visibility:hidden; pointer-events:none; }
.pre-inner{ display:flex; flex-direction:column; align-items:center; gap:26px; }
.pre-crest{ width:128px; height:128px; border-radius:50%; background:var(--grad-gold); color:var(--navy); display:grid; place-items:center; font-family:var(--font-head); font-weight:800; font-size:2.4rem; box-shadow: 0 0 0 8px rgba(201,162,39,.12), 0 0 80px rgba(201,162,39,.45); animation: crestPulse 2.4s var(--ease) infinite; }
@keyframes crestPulse{ 0%,100%{ transform:scale(1); } 50%{ transform:scale(1.05); } }
.pre-text{ font-family:var(--font-script); font-size:2rem; color:var(--gold-light); letter-spacing:.04em; }
.pre-bar{ width:240px; height:3px; background:rgba(255,255,255,.12); border-radius:99px; overflow:hidden; }
.pre-bar span{ display:block; height:100%; width:0; background:var(--grad-gold); animation: preBar 1.8s var(--ease) forwards; }
@keyframes preBar{ to{ width:100%; } }

/* ================= SCROLL PROGRESS BAR (replaces the mouse trailer) ================= */
.scroll-progress{
  position:fixed; top:0; left:0; right:0; height:3px; z-index:9998;
  background:transparent; pointer-events:none;
}
.scroll-progress span{
  display:block; height:100%; width:100%;
  background:var(--grad-gold);
  box-shadow:0 0 10px rgba(201,162,39,.6);
  transform-origin:0 50%;
  transform:scaleX(0);
  will-change:transform;
}

/* ================= CLICK / TAP RIPPLE (works on desktop + mobile) ================= */
.tap-ripple{
  position:fixed; z-index:9997; pointer-events:none;
  width:14px; height:14px; border-radius:50%;
  border:2px solid var(--gold);
  background:rgba(201,162,39,.18);
  transform:translate(-50%,-50%) scale(.4);
  opacity:.9;
  animation:tapRipple .6s var(--ease-out) forwards;
}
@keyframes tapRipple{
  to{ transform:translate(-50%,-50%) scale(4.5); opacity:0; }
}

/* ================= TOP BAR ================= */
.topbar{ background:var(--navy-deep); color:#c7d1e2; font-size:.82rem; height:var(--top-h); display:flex; align-items:center; position:relative; z-index:50; }
.topbar .container{ display:flex; justify-content:space-between; align-items:center; gap:20px; }
.top-left,.top-right{ display:flex; align-items:center; gap:24px; }
.topbar a{ color:#c7d1e2; display:inline-flex; align-items:center; gap:8px; }
.topbar a:hover{ color:var(--gold-light); }
.topbar svg{ width:14px; height:14px; flex:0 0 auto; }
.top-socials{ display:flex; gap:10px; }
.top-socials a{ width:28px; height:28px; justify-content:center; border-radius:50%; background:rgba(255,255,255,.06); }
.top-socials a:hover{ background:var(--gold); color:var(--navy); }
.top-portal-link{ color:var(--gold-light) !important; font-weight:700; }
@media (max-width:900px){ .topbar{ display:none; } }

/* ================= HEADER ================= */
.header{
  position:sticky; top:0; z-index:100; height:var(--nav-h);
  background:rgba(251,248,241,.85);
  backdrop-filter: saturate(180%) blur(16px);
  -webkit-backdrop-filter: saturate(180%) blur(16px);
  border-bottom:1px solid var(--line);
  transition: transform .4s var(--ease), background .3s var(--ease), box-shadow .3s var(--ease);
}
.header.is-hidden{ transform:translateY(-100%); }
.header.is-scrolled{ box-shadow: 0 12px 32px -20px rgba(10,31,68,.4); background:rgba(251,248,241,.96); }
.header .container{ display:flex; align-items:center; justify-content:space-between; height:100%; gap:24px; }

.brand{ display:flex; align-items:center; gap:12px; flex-shrink:0; }
.brand-crest{
  width:50px; height:50px; border-radius:14px;
  background:var(--navy); color:var(--gold-light);
  display:grid; place-items:center;
  font-family:var(--font-head); font-weight:800; font-size:1rem;
  box-shadow: inset 0 0 0 2px var(--gold), var(--shadow-sm);
  transition: transform .4s var(--ease);
  overflow:hidden;
}
.brand-crest img{
  width:100%; height:100%; object-fit:contain; display:block;
}
.brand:hover .brand-crest{ transform: rotate(-6deg) scale(1.04); }
.brand-text b{ display:block; font-family:var(--font-head); font-size:1.05rem; color:var(--navy); line-height:1.1; }
.brand-text span{ display:block; font-size:.66rem; letter-spacing:.22em; color:var(--gold); font-weight:800; text-transform:uppercase; margin-top:2px; }

.nav-desk{ display:flex; align-items:center; gap:4px; list-style:none; }
.nav-desk > li{ position:relative; }
.nav-desk > li > a,
.nav-desk > li > button{ display:inline-flex; align-items:center; gap:6px; padding:10px 16px; border-radius:10px; font-weight:600; font-size:.92rem; color:var(--navy); transition: background var(--dur) var(--ease), color var(--dur) var(--ease); }
.nav-desk > li > a:hover,
.nav-desk > li > button:hover,
.nav-desk > li > button[aria-expanded="true"]{ background:rgba(201,162,39,.12); }
.nav-desk > li > a.is-active,
.nav-desk > li > button.is-active{ color:var(--gold-deep); background:rgba(201,162,39,.10); }

.caret{ width:8px; height:8px; border-right:2px solid currentColor; border-bottom:2px solid currentColor; transform:rotate(45deg) translateY(-1px); transition: transform .3s var(--ease); }
.nav-desk > li > button[aria-expanded="true"] .caret{ transform:rotate(-135deg) translateY(-1px); }

.dropdown{ position:absolute; top:calc(100% + 12px); left:0; min-width:260px; background:#fff; border-radius:var(--r-md); padding:8px; list-style:none; border:1px solid var(--line); box-shadow: var(--shadow-lg); opacity:0; visibility:hidden; transform: translateY(10px); transition: opacity .25s var(--ease), transform .25s var(--ease), visibility .25s; z-index:20; }
.has-drop:hover .dropdown,
.has-drop:focus-within .dropdown,
.dropdown.is-open{ opacity:1; visibility:visible; transform: translateY(0); }
.dropdown a{ display:flex; align-items:center; gap:10px; padding:11px 14px; border-radius:10px; font-size:.9rem; color:var(--charcoal); }
.dropdown a:hover{ background:var(--parchment); color:var(--navy); padding-left:18px; }
.dropdown a::before{ content:''; width:5px; height:5px; border-radius:50%; background:var(--gold); opacity:0; transition:.2s; }
.dropdown a:hover::before{ opacity:1; }

.nav-cta{ display:flex; align-items:center; gap:12px; }
@media (max-width:1100px){ .nav-desk, .nav-cta .btn{ display:none; } }

/* ================= HAMBURGER ================= */
.burger{
  display:none; width:48px; height:48px; border-radius:12px;
  background:var(--navy); color:var(--gold-light);
  place-items:center; position:relative;
  transition: background var(--dur) var(--ease), transform .2s;
  box-shadow: var(--shadow-sm);
}
.burger:hover{ background:var(--navy-deep); }
.burger:active{ transform:scale(.96); }
.burger-lines{ position:relative; width:22px; height:16px; display:block; }
.burger-lines span{ position:absolute; left:0; right:0; height:2px; border-radius:2px; background:var(--gold-light); transition: transform .35s var(--ease), top .35s var(--ease), opacity .25s var(--ease), width .35s var(--ease); }
.burger-lines span:nth-child(1){ top:0; }
.burger-lines span:nth-child(2){ top:7px; width:70%; }
.burger-lines span:nth-child(3){ top:14px; }
.burger[aria-expanded="true"] .burger-lines span:nth-child(1){ top:7px; transform:rotate(45deg); }
.burger[aria-expanded="true"] .burger-lines span:nth-child(2){ opacity:0; transform:translateX(10px); }
.burger[aria-expanded="true"] .burger-lines span:nth-child(3){ top:7px; transform:rotate(-45deg); }
@media (max-width:1100px){ .burger{ display:grid; } }

/* ================= DRAWER ================= */
.drawer{
  position:fixed; inset:0; z-index:999;
  background:var(--navy); color:#fff;
  transform: translateX(100%);
  transition: transform .55s var(--ease-out), visibility .55s;
  display:flex; flex-direction:column;
  overflow-y:auto; overscroll-behavior: contain;
  visibility: hidden;
}
.drawer.is-open{ transform:translateX(0); visibility: visible; }
.drawer::before{ content:''; position:absolute; inset:0; pointer-events:none; background: radial-gradient(circle at 100% 0%, rgba(201,162,39,.18), transparent 45%), radial-gradient(circle at 0% 100%, rgba(139,30,45,.12), transparent 40%); }
.drawer-head{ display:flex; align-items:center; justify-content:space-between; padding:20px 6%; border-bottom:1px solid rgba(255,255,255,.08); position:relative; z-index:2; flex-shrink:0; }
.drawer-head .brand-crest{ box-shadow: inset 0 0 0 2px var(--gold), 0 0 30px rgba(201,162,39,.4); }
.drawer-head .brand-text b{ color:#fff; }
.drawer-head .brand-text span{ color:var(--gold-light); }
.drawer-close{ width:48px; height:48px; border-radius:12px; display:grid; place-items:center; background:rgba(255,255,255,.06); color:var(--gold-light); font-size:1.4rem; transition: background var(--dur) var(--ease), transform .2s; }
.drawer-close:hover{ background:rgba(255,255,255,.14); }
.drawer-close:active{ transform:scale(.94); }
.drawer-nav{ flex:1; padding:24px 6% 40px; position:relative; z-index:2; display:flex; flex-direction:column; gap:4px; list-style:none; }
.drawer-nav > li > a,
.drawer-nav .acc-btn{ display:flex; align-items:center; justify-content:space-between; width:100%; padding:18px 8px; border-bottom:1px solid rgba(255,255,255,.08); font-family:var(--font-head); font-size:1.5rem; font-weight:700; color:#fff; text-align:left; transition: color .25s, padding .25s; }
.drawer-nav > li > a:hover,
.drawer-nav .acc-btn:hover{ color:var(--gold-light); padding-left:16px; }
.acc-btn .plus{ width:22px; height:22px; position:relative; flex:0 0 auto; border-radius:50%; border:1.5px solid var(--gold-light); }
.acc-btn .plus::before,
.acc-btn .plus::after{ content:''; position:absolute; top:50%; left:50%; background:var(--gold-light); border-radius:2px; transform:translate(-50%,-50%); transition: transform .3s var(--ease), opacity .3s; }
.acc-btn .plus::before{ width:10px; height:2px; }
.acc-btn .plus::after{ width:2px; height:10px; }
.acc-btn[aria-expanded="true"] .plus::after{ transform:translate(-50%,-50%) rotate(90deg); opacity:0; }
.acc-panel{ overflow:hidden; max-height:0; transition: max-height .45s var(--ease); }
.acc-panel ul{ list-style:none; padding: 6px 0 14px 16px; }
.acc-panel a{ display:block; padding:12px 8px 12px 18px; font-size:.98rem; color:#c7d1e2; border-left:2px solid rgba(201,162,39,.3); margin-left:4px; transition: color .2s, border-color .2s, padding .2s; }
.acc-panel a:hover{ color:var(--gold-light); border-color:var(--gold); padding-left:22px; }
.drawer-foot{ padding: 24px 6% max(24px, env(safe-area-inset-bottom)); border-top:1px solid rgba(255,255,255,.08); position:relative; z-index:2; display:flex; flex-direction:column; gap:14px; flex-shrink:0; }
.drawer-foot .btn{ width:100%; }
.drawer-contact{ display:flex; justify-content:center; gap:20px; font-size:.82rem; color:#c7d1e2; flex-wrap:wrap; }
.drawer-contact a{ color:#c7d1e2; }
.drawer-contact a:hover{ color:var(--gold-light); }
.drawer-nav > li{ opacity:0; transform: translateX(30px); transition: opacity .5s var(--ease), transform .5s var(--ease); }
.drawer.is-open .drawer-nav > li{ opacity:1; transform:none; }
.drawer.is-open .drawer-nav > li:nth-child(1){ transition-delay:.10s; }
.drawer.is-open .drawer-nav > li:nth-child(2){ transition-delay:.14s; }
.drawer.is-open .drawer-nav > li:nth-child(3){ transition-delay:.18s; }
.drawer.is-open .drawer-nav > li:nth-child(4){ transition-delay:.22s; }
.drawer.is-open .drawer-nav > li:nth-child(5){ transition-delay:.26s; }
.drawer.is-open .drawer-nav > li:nth-child(6){ transition-delay:.30s; }
.drawer.is-open .drawer-nav > li:nth-child(7){ transition-delay:.34s; }
.drawer.is-open .drawer-nav > li:nth-child(8){ transition-delay:.38s; }

/* ================= FABS ================= */
.fab{ position:fixed; right: max(20px, env(safe-area-inset-right)); z-index:90; width:52px; height:52px; border-radius:50%; display:grid; place-items:center; color:#fff; font-size:1.15rem; box-shadow: var(--shadow-lg); transition: transform .25s var(--ease), opacity .25s var(--ease); }
.fab:hover{ transform: translateY(-4px) scale(1.06); }
#backTop{ bottom:88px; background: var(--grad-gold); color:var(--navy); opacity:0; pointer-events:none; }
#backTop.show{ opacity:1; pointer-events:auto; }
#wa{ bottom:24px; background:#25D366; }

/* ================= MOBILE FLOATING INSTALL BUTTON ================= */
.mobile-install-btn {
  position: fixed;
  bottom: 85px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 950;
  background: var(--grad-gold);
  color: var(--navy);
  padding: 10px 24px;
  border-radius: 50px;
  font-weight: 800;
  font-size: 0.9rem;
  border: 2px solid var(--navy);
  box-shadow: 0 4px 15px rgba(201,162,39,0.6);
  cursor: pointer;
  align-items: center;
  gap: 8px;
  transition: transform 0.2s, box-shadow 0.2s;
}
.mobile-install-btn:active {
  transform: translateX(-50%) scale(0.95);
}
@media (min-width: 901px) {
  .mobile-install-btn {
    display: none !important;
  }
}

/* ================= APP-STYLE QUICK ACTION DOCK (FOOTER) ================= */
.quick-dock{
  position:fixed;
  left:0; right:0; bottom:0;
  z-index:900;
  background: rgba(6,21,48,.94);
  backdrop-filter: saturate(180%) blur(20px);
  -webkit-backdrop-filter: saturate(180%) blur(20px);
  border-top:1px solid rgba(201,162,39,.25);
  padding: 8px 10px max(8px, env(safe-area-inset-bottom));
  display: flex;
  justify-content: space-around;
  align-items: center;
  gap: 2px;
  box-shadow: 0 -12px 32px -16px rgba(0,0,0,.6);
  transition: transform .4s var(--ease);
}
.quick-dock.hide{
  transform: translateY(110%);
}
.qd-item{
  flex:1 1 0;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  gap:3px;
  padding:6px 2px 4px;
  border-radius:12px;
  color:#9fabc2;
  font-size:.6rem;
  font-weight:600;
  letter-spacing:.03em;
  text-transform:uppercase;
  text-decoration:none;
  transition: background .25s var(--ease), color .25s var(--ease), transform .2s var(--ease);
  -webkit-tap-highlight-color: transparent;
  position:relative;
}
.qd-item .qd-icon{
  width:36px; height:36px;
  display:grid; place-items:center;
  border-radius:50%;
  background: rgba(255,255,255,.06);
  font-size:1.1rem;
  transition: background .25s var(--ease), transform .2s var(--ease);
}
.qd-item:hover,
.qd-item:active{
  color: var(--gold-light);
  background: rgba(201,162,39,.10);
}
.qd-item:hover .qd-icon,
.qd-item:active .qd-icon{
  background: rgba(201,162,39,.20);
  transform: scale(1.06);
}
.qd-item.is-active{
  color: var(--gold-light);
}
.qd-item.is-active .qd-icon{
  background: var(--grad-gold);
  color: var(--navy);
  box-shadow: 0 4px 14px -4px rgba(201,162,39,.7);
}
.qd-badge{
  position:absolute;
  top:2px; right:calc(50% - 22px);
  min-width:16px; height:16px;
  padding:0 4px;
  border-radius:99px;
  background: var(--crimson);
  color:#fff;
  font-size:.55rem;
  font-weight:800;
  display:grid; place-items:center;
  line-height:1;
  box-shadow: 0 2px 8px -2px rgba(139,30,45,.8);
}
@media (min-width: 1101px){
  .quick-dock{ display:none; }
}
@media (max-width: 900px){
  body{ padding-bottom: 78px; }
  .footer{ padding-bottom: 90px; }
}
@media (max-width: 380px){
  .qd-item{ font-size:.55rem; }
  .qd-item .qd-icon{ width:32px; height:32px; font-size:1rem; }
}

/* ================= REVEAL ================= */
.reveal{ transition: opacity .8s var(--ease), transform .8s var(--ease); }
.reveal.reveal--hidden{ opacity:0; transform: translateY(28px); }
.reveal.in{ opacity:1; transform:none; }

/* ================= FOOTER ================= */
.footer{
  background: var(--navy-deep); color:#9fabc2;
  padding: clamp(56px,7vw,80px) 0 0;
  position:relative; overflow:hidden;
}
.footer::before{
  content:'GWSS'; position:absolute; top:30px; left:-30px;
  font-family:var(--font-head); font-weight:800;
  font-size: clamp(6rem,16vw,13rem);
  color:#fff; opacity:.04; pointer-events:none; white-space:nowrap;
}

.footer-grid{
  display:grid;
  grid-template-columns: 1.4fr 1.4fr 1fr;
  gap: clamp(28px,4vw,44px);
  position:relative; z-index:2;
  align-items: flex-start;
}

@media (max-width: 900px){
  .footer-grid{
    grid-template-columns: 1fr;
    grid-template-areas:
      "brand"
      "nav"
      "contact";
  }
  .footer-brand{ grid-area: brand; }
  .footer-nav-2col{ grid-area: nav; }
  .footer-contact{ grid-area: contact; }
}

.footer-nav-2col{
  display:grid;
  grid-template-columns: 1fr 1fr;
  gap: clamp(18px,3vw,32px);
  align-items: flex-start;
}
@media (max-width: 380px){
  .footer-nav-2col{ gap: 14px; }
}

.footer-nav-col h4,
.footer-contact h4,
.footer h4{
  color:#fff; font-size:1rem; margin-bottom:16px;
  font-family: var(--font-head);
  letter-spacing:.01em;
}

.footer ul{
  list-style:none; display:grid; gap:10px;
}
.footer a{
  color:#9fabc2; font-size:.9rem;
  transition: color var(--dur) var(--ease), padding-left var(--dur) var(--ease);
  display: inline-block;
}
.footer a:hover{
  color:var(--gold-light);
  padding-left: 4px;
}
.footer .brand-text b{ color:#fff; }
.footer .brand-text span{ color:var(--gold-light); }

.footer-contact ul li{
  font-size:.9rem; line-height:1.5;
  overflow-wrap: break-word;
}

.footer-social{
  display:flex; gap:8px; margin-top:18px; flex-wrap:wrap;
}
.footer-social a{
  width:36px; height:36px; border-radius:50%;
  display:grid; place-items:center;
  background: rgba(255,255,255,.05);
  border:1px solid rgba(255,255,255,.08);
  color:#c7d1e2; font-size:.82rem; font-weight:700;
  transition: background var(--dur) var(--ease), color var(--dur) var(--ease), transform var(--dur) var(--ease);
}
.footer-social a:hover{
  background: var(--gold); color: var(--navy);
  transform: translateY(-2px);
  padding-left: 0;
}

.footer-bottom{
  margin-top: clamp(36px,5vw,56px);
  border-top:1px solid rgba(255,255,255,.08);
  padding: 22px 0 max(22px, env(safe-area-inset-bottom));
  display:flex; justify-content:space-between; align-items:center;
  flex-wrap:wrap; gap:14px; font-size:.82rem;
  position:relative; z-index:2;
}
.footer-bottom .credit b{ color:var(--gold-light); }

.footer-legal{
  display:flex; gap:10px; flex-wrap:wrap; align-items:center;
}
.footer-legal a{
  color:#9fabc2; font-size:.82rem;
}
.footer-legal a:hover{ color:var(--gold-light); padding-left:0; }
.footer-legal .sep{ opacity:.3; }

@media (max-width: 640px){
  .footer-bottom{
    flex-direction: column; align-items:flex-start; gap:10px;
  }
  .footer-bottom .credit{ font-size:.78rem; }
}

@media (prefers-reduced-motion: reduce){
  *,*::before,*::after{ animation-duration:.01ms !important; animation-iteration-count:1 !important; transition-duration:.01ms !important; scroll-behavior:auto !important; }
  .reveal.reveal--hidden{ opacity:1; transform:none; }
  .tap-ripple{ display:none; }
}
</style>

{{-- ✅ Page-specific styles go here --}}
@stack('styles')
</head>
<body>

<a href="#main" class="skip">Skip to content</a>

<!-- 📥 MOBILE FLOATING INSTALL BUTTON -->
<button id="installAppBtnMobile" class="mobile-install-btn" style="display: none;">
  📥 Install App
</button>

{{-- PRELOADER --}}
<div id="preloader" aria-hidden="true">
  <div class="pre-inner">
    <div class="pre-crest">
      <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest" style="width:80%;height:80%;object-fit:contain;">
    </div>
    <div class="pre-text">In God We Trust…</div>
    <div class="pre-bar"><span></span></div>
  </div>
</div>

{{-- SCROLL PROGRESS BAR (replaces the old cursor) --}}
<div class="scroll-progress" aria-hidden="true"><span id="scrollProgress"></span></div>

{{-- TOP BAR --}}
<div class="topbar">
  <div class="container">
    <div class="top-left">
      <a href="tel:+234703 185 8850"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .57 3.6 1 1 0 0 1-.25 1z"/></svg>+234 703 185 8850</a>
      <a href="mailto:info@godswisdominternationalschools.com"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"/></svg>info@godswisdominternationalschools.com</a>
      <span>Behind UNIZIK Teaching Hospital, Ozubulu</span>
    </div>
    <div class="top-right">
      <button id="installAppBtn" style="display: none; background: var(--gold); color: var(--navy); padding: 4px 12px; border-radius: 6px; font-weight: 800; font-size: 0.75rem; border: none; cursor: pointer; margin-right: 10px; text-transform: uppercase; letter-spacing: 0.05em; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
        📥 Install App
      </button>

      @auth
        <a href="{{ route('dashboard') }}" class="top-portal-link">My Dashboard →</a>
      @else
        <a href="{{ route('portal') }}" class="top-portal-link">Portal Login →</a>
      @endauth
      <div class="top-socials">
        <a href="https://www.facebook.com/gwiss" target="_blank" rel="noopener" aria-label="Facebook">f</a>
        <a href="https://www.instagram.com/gwiss" target="_blank" rel="noopener" aria-label="Instagram">◎</a>
        <a href="https://twitter.com/gwiss_ng" target="_blank" rel="noopener" aria-label="X">✕</a>
        <a href="https://www.youtube.com/@gwiss" target="_blank" rel="noopener" aria-label="YouTube">▶</a>
      </div>
    </div>
  </div>
</div>

{{-- HEADER --}}
<header class="header" id="header">
  <div class="container">
    <a href="{{ url('/') }}" class="brand" aria-label="GWISS home">
      <div class="brand-crest">
        <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest" />
      </div>
      <div class="brand-text"><b>God's Wisdom Int'l</b><span>Secondary School</span></div>
    </a>
    <nav aria-label="Primary">
      <ul class="nav-desk" id="navDesk">
        <li><a href="{{ url('/gwiss/home') }}" class="{{ request()->is('/') ? 'is-active' : '' }}">Home</a></li>

        <li class="has-drop">
          <button aria-haspopup="true" aria-expanded="false" class="{{ request()->routeIs('about') ? 'is-active' : '' }}">About <span class="caret"></span></button>
          <ul class="dropdown">
            <li><a href="{{ url('/about') }}#story">Our History</a></li>
            <li><a href="{{ url('/about') }}#mvv">Mission &amp; Vision</a></li>
            <li><a href="{{ url('/about') }}#values">Core Values</a></li>
            <li><a href="{{ url('/about') }}#leadership">Leadership</a></li>
            <li><a href="{{ route('staff') }}">Our Staff</a></li>
            <li><a href="{{ route('resources') }}">GWISS Hub</a></li>
          </ul>
        </li>

        <li class="has-drop">
          <button aria-haspopup="true" aria-expanded="false" class="{{ request()->routeIs('academics') || request()->routeIs('exam-practice*') || request()->routeIs('video-resources*') ? 'is-active' : '' }}">Academics <span class="caret"></span></button>
          <ul class="dropdown">
            <li><a href="{{ route('academics') }}">Overview</a></li>
            <li><a href="{{ route('academics') }}#programmes">Programmes (JSS / SSS)</a></li>
            <li><a href="{{ route('academics') }}#streams">Streams</a></li>
            <li><a href="{{ route('academics') }}#exams">Exams (WAEC / NECO / JAMB)</a></li>
            <li><a href="{{ route('academics') }}#digital">CBT &amp; Digital Library</a></li>
            <li><a href="{{ route('academics') }}#departments">Departments</a></li>
            <li><a href="{{ route('academics') }}#calendar">Academic Calendar</a></li>
            {{-- ✅ Resources folded in here --}}
            <li><a href="{{ route('exam-practice.index') }}">📝 Exam Practice Center</a></li>
            <li><a href="{{ route('video-resources.index') }}">🎬 Video Resources</a></li>
          </ul>
        </li>

        <li class="has-drop">
          <button aria-haspopup="true" aria-expanded="false" class="{{ request()->routeIs('admissions') ? 'is-active' : '' }}">Admissions <span class="caret"></span></button>
          <ul class="dropdown">
            <li><a href="{{ route('admissions') }}">Overview</a></li>
            <li><a href="{{ route('admissions') }}#process">How to Apply</a></li>
            <li><a href="{{ route('admissions') }}#requirements">Requirements</a></li>
            <li><a href="{{ route('admissions') }}#fees">School Fees</a></li>
            <li><a href="{{ route('admissions') }}#exam">Entrance Exam</a></li>
            <li><a href="{{ route('admissions') }}#faq">FAQ</a></li>
            <li><a href="{{ route('admissions') }}#apply">Apply Now</a></li>
          </ul>
        </li>

        <li class="has-drop">
          <button aria-haspopup="true" aria-expanded="false" class="{{ request()->routeIs('student-life') ? 'is-active' : '' }}">Student Life <span class="caret"></span></button>
          <ul class="dropdown">
            <li><a href="{{ route('student-life') }}">Overview</a></li>
            <li><a href="{{ route('student-life') }}#pillars">Boarding &amp; Houses</a></li>
            <li><a href="{{ route('student-life') }}#rhythm">Daily Rhythm</a></li>
            <li><a href="{{ route('student-life') }}#clubs">Clubs &amp; Societies</a></li>
            <li><a href="{{ route('student-life') }}#sports">Sports</a></li>
            <li><a href="{{ route('student-life') }}#faith">Faith &amp; Chapel</a></li>
            <li><a href="{{ route('student-life') }}#gallery">Gallery</a></li>
          </ul>
        </li>

        <li class="has-drop">
          <button aria-haspopup="true" aria-expanded="false" class="{{ request()->routeIs('portal') ? 'is-active' : '' }}">Portal <span class="caret"></span></button>
          <ul class="dropdown">
              <li><a href="/register">New Account</a></li>
            <li><a href="{{ route('portal') }}#login">Student Login</a></li>
            <li><a href="{{ route('portal') }}#login">Parent Login</a></li>
            <li><a href="{{ route('portal') }}#login">Staff Login</a></li>
            <li><a href="{{ route('portal') }}#login">Admin Login</a></li>
            <li><a href="{{ route('portal') }}#help">Need Help?</a></li>
          </ul>
        </li>

        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a></li>
      </ul>
    </nav>

    <div class="nav-cta">
      @auth
        <a href="{{ route('dashboard') }}" class="btn btn-gold">My Dashboard →</a>
      @else
        <a href="{{ route('portal') }}" class="btn btn-outline btn-sm">Portal</a>
        <a href="{{ route('admissions') }}#apply" class="btn btn-gold">Apply Now →</a>
      @endauth
    </div>

    <button class="burger" id="burger" aria-label="Open menu" aria-controls="drawer" aria-expanded="false">
      <span class="burger-lines"><span></span><span></span><span></span></span>
    </button>
  </div>
</header>

{{-- DRAWER — Harmonized 1:1 with desktop nav --}}
<aside class="drawer" id="drawer" aria-hidden="true" aria-label="Mobile navigation">
  <div class="drawer-head">
    <a href="{{ url('/') }}" class="brand" aria-label="GWISS home">
      <div class="brand-crest">
        <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest" />
      </div>
      <div class="brand-text"><b>God's Wisdom Int'l</b><span>Secondary School</span></div>
    </a>
    <button class="drawer-close" id="drawerClose" aria-label="Close menu">✕</button>
  </div>

  <ul class="drawer-nav">
    <li><a href="{{ url('/gwiss/home') }}">Home</a></li>

    <li>
      <button class="acc-btn" aria-expanded="false">About <span class="plus"></span></button>
      <div class="acc-panel"><ul>
        <li><a href="{{ url('/about') }}#story">Our History</a></li>
        <li><a href="{{ url('/about') }}#mvv">Mission &amp; Vision</a></li>
        <li><a href="{{ url('/about') }}#values">Core Values</a></li>
        <li><a href="{{ url('/about') }}#leadership">Leadership</a></li>
        <li><a href="{{ route('staff') }}">Our Staff</a></li>
        <li><a href="{{ route('resources') }}">GWISS Hub</a></li>
      </ul></div>
    </li>

    <li>
      <button class="acc-btn" aria-expanded="false">Academics <span class="plus"></span></button>
      <div class="acc-panel"><ul>
        <li><a href="{{ route('academics') }}">Overview</a></li>
        <li><a href="{{ route('academics') }}#programmes">Programmes (JSS / SSS)</a></li>
        <li><a href="{{ route('academics') }}#streams">Streams</a></li>
        <li><a href="{{ route('academics') }}#exams">Exams (WAEC / NECO / JAMB)</a></li>
        <li><a href="{{ route('academics') }}#digital">CBT &amp; Digital Library</a></li>
        <li><a href="{{ route('academics') }}#departments">Departments</a></li>
        <li><a href="{{ route('academics') }}#calendar">Academic Calendar</a></li>
        {{-- ✅ Resources folded in here --}}
        <li><a href="{{ route('exam-practice.index') }}">📝 Exam Practice Center</a></li>
        <li><a href="{{ route('video-resources.index') }}">🎬 Video Resources</a></li>
      </ul></div>
    </li>

    <li>
      <button class="acc-btn" aria-expanded="false">Admissions <span class="plus"></span></button>
      <div class="acc-panel"><ul>
        <li><a href="{{ route('admissions') }}">Overview</a></li>
        <li><a href="{{ route('admissions') }}#process">How to Apply</a></li>
        <li><a href="{{ route('admissions') }}#requirements">Requirements</a></li>
        <li><a href="{{ route('admissions') }}#fees">School Fees</a></li>
        <li><a href="{{ route('admissions') }}#exam">Entrance Exam</a></li>
        <li><a href="{{ route('admissions') }}#faq">FAQ</a></li>
        <li><a href="{{ route('admissions') }}#apply">Apply Now</a></li>
      </ul></div>
    </li>

    <li>
      <button class="acc-btn" aria-expanded="false">Student Life <span class="plus"></span></button>
      <div class="acc-panel"><ul>
        <li><a href="{{ route('student-life') }}">Overview</a></li>
        <li><a href="{{ route('student-life') }}#pillars">Boarding &amp; Houses</a></li>
        <li><a href="{{ route('student-life') }}#rhythm">Daily Rhythm</a></li>
        <li><a href="{{ route('student-life') }}#clubs">Clubs &amp; Societies</a></li>
        <li><a href="{{ route('student-life') }}#sports">Sports</a></li>
        <li><a href="{{ route('student-life') }}#faith">Faith &amp; Chapel</a></li>
        <li><a href="{{ route('student-life') }}#gallery">Gallery</a></li>
      </ul></div>
    </li>

    <li>
      <button class="acc-btn" aria-expanded="false">Portal <span class="plus"></span></button>
      <div class="acc-panel"><ul>
          <li><a href="/register">New Account</a></li>
        <li><a href="{{ route('portal') }}#login">Student Login</a></li>
        <li><a href="{{ route('portal') }}#login">Parent Login</a></li>
        <li><a href="{{ route('portal') }}#login">Staff Login</a></li>
        <li><a href="{{ route('portal') }}#login">Admin Login</a></li>
        <li><a href="{{ route('portal') }}#help">Need Help?</a></li>
      </ul></div>
    </li>

    <li><a href="{{ route('contact') }}">Contact</a></li>
  </ul>

  <div class="drawer-foot">
    @auth
      <a href="{{ route('dashboard') }}" class="btn btn-gold">My Dashboard →</a>
    @else
      <a href="{{ route('admissions') }}#apply" class="btn btn-gold">Apply Now →</a>
      <a href="{{ route('portal') }}" class="btn btn-ghost" style="border-color: rgba(201,162,39,.5); color: var(--gold-light);">Sign In to Portal →</a>
    @endauth
    <div class="drawer-contact">
      <a href="tel:+ 234703 185 8850">📞 Call</a>
      <a href="mailto:info@godswisdominternationalschools.com">✉️ Email</a>
    </div>
  </div>
</aside>

{{-- PAGE CONTENT --}}
<main id="main">
  @yield('content')
</main>

{{-- FOOTER --}}
<footer class="footer">
  <div class="container">
    <div class="footer-grid">

      <div class="footer-brand">
        <a href="{{ url('/') }}" class="brand" style="margin-bottom:18px">
          <div class="brand-crest">
            <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest" />
          </div>
          <div class="brand-text"><b>God's Wisdom Int'l</b><span>Secondary School</span></div>
        </a>
        <p style="font-size:.9rem;">Nurturing visionary leaders of hope — academically excellent, morally upright, globally competent.</p>
        <p style="font-family:var(--font-script); font-size:1.4rem; color:var(--gold-light); margin-top:12px;">In God We Trust</p>
      </div>

      <div class="footer-nav-2col">
        <div class="footer-nav-col">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="{{ url('/about') }}">About Us</a></li>
            <li><a href="{{ route('academics') }}">Academics</a></li>
            <li><a href="{{ route('admissions') }}">Admissions</a></li>
            <li><a href="{{ route('student-life') }}">Student Life</a></li>
            <li><a href="{{ route('exam-practice.index') }}">Exam Practice</a></li>
            <li><a href="{{ route('video-resources.index') }}">Video Resources</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
            <li><a href="{{ route('staff') }}">Our Staff</a></li>
            <li><a href="{{ route('resources') }}">GWISS Hub</a></li>
            <li><a href="{{ route('faq') }}">FAQ</a></li>
          </ul>
        </div>

        <div class="footer-nav-col">
          <h4>Portals</h4>
          <ul>
            <li><a href="{{ route('portal') }}#login">Student</a></li>
            <li><a href="{{ route('portal') }}#login">Parent</a></li>
            <li><a href="{{ route('portal') }}#login">Staff</a></li>
            <li><a href="{{ route('portal') }}#login">Admin</a></li>
            <li><a href="{{ route('portal') }}#help">Support</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-contact">
        <h4>Contact</h4>
        <ul>
          <li>Behind UNIZIK Teaching Hospital, Ozubulu, Anambra</li>
          <li><a href="tel:+234703 185 8850">+234  703 185 8850</a></li>
          <li><a href="mailto:info@godswisdominternationalschools.com">info@godswisdominternationalschools.com</a></li>
        </ul>
        <div class="footer-social">
          <a href="https://www.facebook.com/gwiss" target="_blank" rel="noopener" aria-label="Facebook">f</a>
          <a href="https://www.instagram.com/gwiss" target="_blank" rel="noopener" aria-label="Instagram">◎</a>
          <a href="https://twitter.com/gwiss_ng" target="_blank" rel="noopener" aria-label="X">✕</a>
          <a href="https://www.youtube.com/@gwiss" target="_blank" rel="noopener" aria-label="YouTube">▶</a>
        </div>
      </div>

    </div>

    <div class="footer-bottom">
      <span>© 2026 God's Wisdom International Secondary School. All rights reserved.</span>
      <div class="footer-legal">
        <a href="{{ route('legal', ['tab' => 'privacy']) }}">Privacy</a>
        <span class="sep">·</span>
        <a href="{{ route('legal', ['tab' => 'terms']) }}">Terms</a>
        <span class="sep">·</span>
        <a href="{{ route('legal', ['tab' => 'cookies']) }}">Cookies</a>
        <span class="sep">·</span>
        <a href="{{ route('legal', ['tab' => 'policies']) }}">Policies</a>
      </div>
      <span class="credit">Powered by <b>TEKTAWA LIMITED</b></span>
    </div>
  </div>
</footer>

{{-- FABS --}}
<button class="fab" id="backTop" aria-label="Back to top">↑</button>
<a class="fab" id="wa" href="https://wa.me/234703 185 8850" target="_blank" rel="noopener" aria-label="WhatsApp">💬</a>

{{-- ============================================================
     APP-STYLE QUICK ACTION DOCK (Footer)
     ============================================================ --}}
<nav class="quick-dock" id="quickDock" aria-label="Quick actions">
  <a href="{{ url('/gwiss/home') }}" class="qd-item {{ request()->is('gwiss/home') || request()->is('/') ? 'is-active' : '' }}">
    <span class="qd-icon">🏠</span>
    <span>Home</span>
  </a>
  <a href="{{ route('exam-practice.index') }}" class="qd-item {{ request()->routeIs('exam-practice*') ? 'is-active' : '' }}">
    <span class="qd-icon">📝</span>
    <span>Practice</span>
  </a>
  <a href="{{ route('video-resources.index') }}" class="qd-item {{ request()->routeIs('video-resources*') ? 'is-active' : '' }}">
    <span class="qd-icon">🎬</span>
    <span>Videos</span>
  </a>
  <a href="{{ route('portal') }}" class="qd-item">
    <span class="qd-icon">🔐</span>
    <span>Portal</span>
  </a>
  <a href="{{ route('contact') }}" class="qd-item">
    <span class="qd-icon">📞</span>
    <span>Contact</span>
  </a>
</nav>

<script>
/* ============================================================
   GWISS GLOBAL BEHAVIOUR — fully guarded, works on every page
   ============================================================ */
(function(){
  'use strict';

  /* ---------- PRELOADER ---------- */
  const preloader = document.getElementById('preloader');
  if(preloader){
    const hide = () => preloader.classList.add('is-done');
    window.addEventListener('load', () => setTimeout(hide, 1200));
    setTimeout(hide, 4000);
  }

  /* ---------- SCROLL PROGRESS BAR ---------- */
  (function(){
    const bar = document.getElementById('scrollProgress');
    if(!bar) return;
    let ticking = false;
    function update(){
      const doc = document.documentElement;
      const max = doc.scrollHeight - window.innerHeight;
      const pct = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
      bar.style.transform = 'scaleX(' + pct + ')';
      ticking = false;
    }
    window.addEventListener('scroll', () => {
      if(!ticking){ requestAnimationFrame(update); ticking = true; }
    }, { passive:true });
    window.addEventListener('resize', update, { passive:true });
    update();
  })();

  /* ---------- CLICK / TAP RIPPLE ---------- */
  (function(){
    if(window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.addEventListener('pointerdown', (e) => {
      if(e.button !== undefined && e.button > 0) return;
      const r = document.createElement('span');
      r.className = 'tap-ripple';
      r.style.left = e.clientX + 'px';
      r.style.top  = e.clientY + 'px';
      document.body.appendChild(r);
      r.addEventListener('animationend', () => r.remove());
      setTimeout(() => r.remove(), 900);
    }, { passive:true });
  })();

  /* ---------- HEADER HIDE/SHOW + BACK-TO-TOP + QUICK DOCK HIDE ---------- */
  const header = document.getElementById('header');
  const backTop = document.getElementById('backTop');
  const quickDock = document.getElementById('quickDock');
  if(header || backTop || quickDock){
    let last = 0;
    window.addEventListener('scroll', () => {
      const y = window.scrollY;
      if(header){
        header.classList.toggle('is-scrolled', y > 20);
        if(y > 200 && y > last){ header.classList.add('is-hidden'); }
        else { header.classList.remove('is-hidden'); }
      }
      if(backTop){ backTop.classList.toggle('show', y > 600); }
      if(quickDock){
        if(y > last && y > 300){ quickDock.classList.add('hide'); }
        else { quickDock.classList.remove('hide'); }
      }
      last = y;
    }, { passive:true });
  }
  if(backTop){
    backTop.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ---------- DESKTOP DROPDOWNS ---------- */
  const dropItems = document.querySelectorAll('.nav-desk .has-drop');
  dropItems.forEach(li => {
    const btn = li.querySelector('button');
    const dd  = li.querySelector('.dropdown');
    if(!btn || !dd) return;
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const open = btn.getAttribute('aria-expanded') === 'true';
      dropItems.forEach(o => {
        if(o !== li){
          const b = o.querySelector('button');
          const d = o.querySelector('.dropdown');
          if(b) b.setAttribute('aria-expanded','false');
          if(d) d.classList.remove('is-open');
        }
      });
      btn.setAttribute('aria-expanded', String(!open));
      dd.classList.toggle('is-open', !open);
    });
    li.addEventListener('keydown', (e) => {
      if(e.key === 'Escape'){
        btn.setAttribute('aria-expanded','false');
        dd.classList.remove('is-open');
        btn.focus();
      }
    });
    li.addEventListener('focusout', (e) => {
      if(!li.contains(e.relatedTarget)){
        btn.setAttribute('aria-expanded','false');
        dd.classList.remove('is-open');
      }
    });
  });
  document.addEventListener('click', () => {
    dropItems.forEach(o => {
      const b = o.querySelector('button');
      const d = o.querySelector('.dropdown');
      if(b) b.setAttribute('aria-expanded','false');
      if(d) d.classList.remove('is-open');
    });
  });

  /* ---------- HAMBURGER + DRAWER ---------- */
  const burger = document.getElementById('burger');
  const drawer = document.getElementById('drawer');
  const drawerClose = document.getElementById('drawerClose');

  if(burger && drawer){
    let lastFocused = null;

    function openDrawer(){
      lastFocused = document.activeElement;
      drawer.classList.add('is-open');
      drawer.setAttribute('aria-hidden','false');
      burger.setAttribute('aria-expanded','true');
      burger.setAttribute('aria-label','Close menu');
      document.body.classList.add('no-scroll');
      if(drawerClose) setTimeout(() => drawerClose.focus(), 350);
    }
    function closeDrawer(){
      drawer.classList.remove('is-open');
      drawer.setAttribute('aria-hidden','true');
      burger.setAttribute('aria-expanded','false');
      burger.setAttribute('aria-label','Open menu');
      document.body.classList.remove('no-scroll');
      if(lastFocused) lastFocused.focus();
    }

    burger.addEventListener('click', (e) => {
      e.preventDefault();
      drawer.classList.contains('is-open') ? closeDrawer() : openDrawer();
    });
    if(drawerClose) drawerClose.addEventListener('click', (e) => { e.preventDefault(); closeDrawer(); });

    drawer.querySelectorAll('a[href]').forEach(a => {
      a.addEventListener('click', closeDrawer);
    });

    document.addEventListener('keydown', (e) => {
      if(e.key === 'Escape' && drawer.classList.contains('is-open')) closeDrawer();
    });

    drawer.addEventListener('keydown', (e) => {
      if(e.key !== 'Tab') return;
      const focusables = drawer.querySelectorAll('a[href], button, input, [tabindex]:not([tabindex="-1"])');
      if(!focusables.length) return;
      const first = focusables[0], last = focusables[focusables.length - 1];
      if(e.shiftKey && document.activeElement === first){ e.preventDefault(); last.focus(); }
      else if(!e.shiftKey && document.activeElement === last){ e.preventDefault(); first.focus(); }
    });

    drawer.querySelectorAll('.acc-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const expanded = btn.getAttribute('aria-expanded') === 'true';
        drawer.querySelectorAll('.acc-btn').forEach(b => {
          if(b !== btn){
            b.setAttribute('aria-expanded','false');
            const p = b.nextElementSibling;
            if(p) p.style.maxHeight = null;
          }
        });
        btn.setAttribute('aria-expanded', String(!expanded));
        const panel = btn.nextElementSibling;
        if(panel) panel.style.maxHeight = expanded ? null : (panel.scrollHeight + 'px');
      });
    });

    window.addEventListener('resize', () => {
      drawer.querySelectorAll('.acc-btn[aria-expanded="true"]').forEach(btn => {
        const panel = btn.nextElementSibling;
        if(panel) panel.style.maxHeight = panel.scrollHeight + 'px';
      });
    });
  }

  /* ---------- SCROLL SPY ---------- */
  (function(){
    const links = document.querySelectorAll('.nav-desk a[href^="#"]');
    if(!links.length) return;
    const sections = [...links].map(a => {
      const href = a.getAttribute('href');
      return href && href.length > 1 ? document.querySelector(href) : null;
    }).filter(Boolean);
    if(!sections.length) return;
    const io = new IntersectionObserver((entries) => {
      entries.forEach(en => {
        if(en.isIntersecting){
          links.forEach(l => l.classList.toggle('is-active', l.getAttribute('href') === '#' + en.target.id));
        }
      });
    }, { rootMargin:'-45% 0px -50% 0px' });
    sections.forEach(s => io.observe(s));
  })();

  /* ---------- REVEAL ---------- */
  (function(){
    if(!('IntersectionObserver' in window)) return;
    const els = document.querySelectorAll('.reveal');
    if(!els.length) return;
    els.forEach(el => el.classList.add('reveal--hidden'));
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if(e.isIntersecting){
          e.target.classList.add('in');
          e.target.classList.remove('reveal--hidden');
          io.unobserve(e.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
    els.forEach(el => io.observe(el));
    setTimeout(() => {
      els.forEach(el => {
        const r = el.getBoundingClientRect();
        if(r.top < window.innerHeight && el.classList.contains('reveal--hidden')){
          el.classList.add('in'); el.classList.remove('reveal--hidden');
        }
      });
    }, 3000);
  })();

  /* ---------- STAT COUNTERS ---------- */
  (function(){
    const counters = document.querySelectorAll('[data-count]');
    if(!counters.length || !('IntersectionObserver' in window)) return;
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if(!e.isIntersecting) return;
        const el = e.target, target = +el.dataset.count;
        const start = +el.textContent || 0;
        if(start === target){ io.unobserve(el); return; }
        let n = 0; const step = Math.max(1, target / 80);
        const t = setInterval(() => {
          n += step;
          if(n >= target){ el.textContent = target; clearInterval(t); }
          else { el.textContent = Math.floor(n); }
        }, 20);
        io.unobserve(el);
      });
    }, { threshold: 0.5 });
    counters.forEach(c => io.observe(c));
  })();

})();
</script>

{{-- ✅ Page-specific scripts go here --}}
@stack('scripts')
</body>
</html>