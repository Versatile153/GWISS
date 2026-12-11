@extends('layouts.app')

@section('title', 'God\'s Wisdom International Secondary School — Where Excellence Meets Character')
@section('meta_description', 'God\'s Wisdom International Secondary School, Ozubulu. Nurturing visionary leaders of hope — equipped with academic excellence, moral rectitude and global competence. In God we trust.')

@push('styles')
<style>
/* ============================================================
   LANDING PAGE — GWISS v7 (brand: navy #06304F, crimson #9B0E16, flame #F58A2E, silver #B9BEC6)
   --gold / --gold-light / --gold-deep now hold the brand FLAME orange tones.
   Signature: concentric arches (a chapel window) behind the video.
   New: GLIDE values, scroll reveal, count-up stats, section dots,
   progress bar, announcement bar, mobile CTA, FAQ, JSON-LD.
   ============================================================ */
.landing{
  --navy:#06304F; --night:#041F36; --silver:#B9BEC6; --gold:#F58A2E; --gold-light:#FFB36B; --gold-deep:#B45309;
  --crimson:#9B0E16; --mist:#F2F4F7; --white:#fff; --muted:#4D5772; --line:#DDE1EA;
  --head:'Cormorant Garamond',Georgia,serif; --body:'Inter',system-ui,-apple-system,sans-serif; --script:'Great Vibes',cursive;
  --r-s:12px; --r-l:24px;
  --gutter:clamp(20px,4vw,40px);
  --space:clamp(72px,9vw,128px);
  --ease:cubic-bezier(.22,.61,.36,1);
  background:var(--white); color:var(--navy); font-family:var(--body); font-size:1rem; line-height:1.7;
  -webkit-font-smoothing:antialiased; overflow-x:clip;
}
@media (prefers-reduced-motion:no-preference){ html{ scroll-behavior:smooth; } }
.landing *,.landing *::before,.landing *::after{ box-sizing:border-box; }
.landing h1,.landing h2,.landing h3,.landing h4,.landing p,.landing figure{ margin:0; }
.landing h1,.landing h2,.landing h3{ font-family:var(--head); font-weight:700; line-height:1.08; letter-spacing:-.015em; text-wrap:balance; }
.landing h2{ font-size:clamp(2.4rem,4.6vw,3.8rem); }
.landing h3{ font-size:1.6rem; }
.landing img{ display:block; max-width:100%; }
.landing a{ color:inherit; }
.landing :focus-visible{ outline:3px solid var(--gold); outline-offset:3px; }
.landing section[id]{ scroll-margin-top:var(--nav-h,80px); }

.lp-wrap{ width:min(1200px, 100% - 2 * var(--gutter)); margin-inline:auto; }
.lp-band{ padding-block:var(--space); }
.lp-mist{ background:var(--mist); }
.lp-dark{ background:var(--night); color:var(--white); }
.lp-gradtxt{ font-style:italic; font-weight:600; background:linear-gradient(120deg,var(--gold-light),var(--gold) 55%,#FFD9B0); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; }

/* Section heading: title left, summary right */
.lp-head{ display:grid; grid-template-columns:minmax(0,1.2fr) minmax(0,1fr); gap:24px 64px; align-items:end; margin-bottom:clamp(36px,5vw,56px); }
.lp-head p{ color:var(--muted); max-width:52ch; }
.lp-dark .lp-head p{ color:#C9CDD4; }

/* Buttons */
.lp-btn{ display:inline-flex; align-items:center; justify-content:center; gap:10px; min-height:52px; padding:12px 28px; border-radius:99px; border:1.5px solid transparent; font:600 .95rem/1.2 var(--body); text-decoration:none; cursor:pointer; transition:background-color .2s,color .2s,border-color .2s,transform .2s; }
.lp-btn:hover{ transform:translateY(-2px); }
.lp-btn svg{ width:18px; height:18px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; flex:none; }
.landing .lp-gold{ background:var(--gold); color:var(--night); }
.landing .lp-gold:hover{ background:var(--gold-light); }
.landing .lp-navy{ background:var(--navy); color:var(--white); }
.landing .lp-navy:hover{ background:var(--crimson); }
.landing .lp-line{ border-color:rgba(255,255,255,.4); color:var(--white); }
.landing .lp-line:hover{ background:var(--white); color:var(--navy); }
.landing .lp-link{ font-weight:600; color:var(--navy); text-decoration:underline; text-decoration-color:var(--gold); text-decoration-thickness:2px; text-underline-offset:6px; }
.landing .lp-link:hover{ color:var(--crimson); }

/* ---------- Scroll reveal (only when JS is on) ---------- */
.landing.js [data-reveal]{ opacity:0; transform:translateY(28px); transition:opacity .8s var(--ease), transform .8s var(--ease); transition-delay:var(--d,0ms); }
.landing.js [data-reveal].is-in{ opacity:1; transform:none; }

/* ---------- Page chrome ---------- */
.lp-progress{ position:fixed; inset:0 0 auto 0; height:3px; z-index:70; background:linear-gradient(90deg,var(--gold),var(--crimson)); transform:scaleX(0); transform-origin:0 50%; }

.lp-announce{ position:relative; background:var(--navy); color:#fff; font-size:.9rem; border-bottom:2px solid var(--gold); }
.lp-announce[hidden]{ display:none; }
.lp-announce .lp-wrap{ display:flex; align-items:center; gap:14px; padding-block:9px; padding-right:48px; }
.lp-announce-tag{ flex:none; display:inline-flex; align-items:center; gap:8px; padding:4px 12px; border-radius:99px; background:var(--gold); color:var(--night); font-size:.72rem; font-weight:800; letter-spacing:.14em; text-transform:uppercase; }
.lp-announce-tag i{ width:7px; height:7px; border-radius:50%; background:var(--night); animation:lp-blink 1.6s ease-in-out infinite; }
@keyframes lp-blink{ 50%{ opacity:.25; } }

/* Same structure as the news ticker: each <p> scrolls by its own width, so the loop is seamless */
.lp-announce-run{ position:relative; flex:1 1 0; min-width:0; display:flex; overflow:hidden; white-space:nowrap; }
.lp-announce-run::before,.lp-announce-run::after{ content:''; position:absolute; top:0; bottom:0; width:36px; z-index:1; pointer-events:none; }
.lp-announce-run::before{ left:0; background:linear-gradient(90deg,var(--navy),rgba(6,48,79,0)); }
.lp-announce-run::after{ right:0; background:linear-gradient(270deg,var(--navy),rgba(6,48,79,0)); }
.lp-announce-run p{ flex:none; display:flex; animation:lp-announce 50s linear infinite; }
.lp-announce-run:hover p,.lp-announce.is-paused .lp-announce-run p{ animation-play-state:paused; }
@keyframes lp-announce{ to{ transform:translateX(-100%); } }
.landing .lp-announce-item{ display:inline-flex; align-items:center; color:#fff; font-weight:500; text-decoration:none; }
.landing .lp-announce-item:hover{ color:var(--gold-light); text-decoration:underline; text-underline-offset:4px; }
.lp-announce-item::after{ content:'✦'; margin:0 28px; font-size:.75rem; color:var(--gold); }

.lp-announce-pause{ flex:none; display:grid; place-items:center; width:30px; height:30px; border:1px solid rgba(255,255,255,.35); border-radius:50%; background:transparent; color:#fff; cursor:pointer; transition:background-color .2s; }
.lp-announce-pause:hover{ background:rgba(255,255,255,.16); }
.lp-announce-pause svg{ width:12px; height:12px; fill:currentColor; }
.lp-announce-pause .i-play{ display:none; }
.lp-announce.is-paused .lp-announce-pause .i-play{ display:block; }
.lp-announce.is-paused .lp-announce-pause .i-pause{ display:none; }
.landing .lp-announce-cta{ flex:none; padding:5px 16px; border-radius:99px; background:var(--gold); color:var(--night); font-size:.85rem; font-weight:700; text-decoration:none; transition:background-color .2s; }
.landing .lp-announce-cta:hover{ background:var(--gold-light); }
.lp-announce-close{ position:absolute; right:max(var(--gutter),8px); top:50%; transform:translateY(-50%); width:32px; height:32px; border:0; border-radius:50%; background:transparent; color:#fff; font-size:1.4rem; line-height:1; cursor:pointer; }
.lp-announce-close:hover{ background:rgba(255,255,255,.16); }

.lp-dots{ position:fixed; right:18px; top:50%; transform:translateY(-50%); z-index:40; display:none; flex-direction:column; gap:12px; }
@media (min-width:1300px){ .lp-dots{ display:flex; } }
.lp-dots a{ position:relative; display:block; width:12px; height:12px; border-radius:50%; background:#fff; border:2px solid var(--navy); transition:transform .25s, background-color .25s, border-color .25s; }
.lp-dots a span{ position:absolute; right:24px; top:50%; transform:translate(6px,-50%); padding:4px 10px; border-radius:99px; background:var(--navy); color:#fff; font-size:.75rem; font-weight:600; white-space:nowrap; opacity:0; pointer-events:none; transition:opacity .2s, transform .2s; }
.lp-dots a:hover span,.lp-dots a:focus-visible span{ opacity:1; transform:translate(0,-50%); }
.lp-dots a[aria-current="true"]{ background:var(--gold); border-color:var(--gold); transform:scale(1.3); }

.lp-cta-bar{ position:fixed; left:12px; right:12px; bottom:12px; z-index:45; display:none; align-items:center; justify-content:space-between; gap:12px; padding:9px 9px 9px 20px; border-radius:99px; background:rgba(4,31,54,.94); -webkit-backdrop-filter:blur(10px); backdrop-filter:blur(10px); color:#fff; font-size:.9rem; font-weight:600; box-shadow:0 18px 40px -12px rgba(0,0,0,.6); transform:translateY(150%); transition:transform .35s var(--ease); }
.lp-cta-bar.show{ transform:none; }
.lp-cta-bar .lp-btn{ min-height:42px; padding:8px 20px; }
.lp-top{ position:fixed; right:18px; bottom:18px; z-index:44; display:grid; place-items:center; width:48px; height:48px; border:0; border-radius:50%; background:var(--navy); color:#fff; cursor:pointer; opacity:0; pointer-events:none; transform:translateY(12px); transition:opacity .3s, transform .3s, background-color .2s; box-shadow:0 12px 28px -10px rgba(4,31,54,.7); }
.lp-top.show{ opacity:1; pointer-events:auto; transform:none; }
.lp-top:hover{ background:var(--crimson); }
.lp-top svg{ width:20px; height:20px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }

/* ---------- HERO ---------- */
.lp-hero{ position:relative; isolation:isolate; overflow:hidden; background:var(--night); color:var(--white); padding-top:clamp(56px,8vw,104px); }
.lp-aurora{ position:absolute; inset:0; z-index:-3; overflow:hidden; pointer-events:none; }
.lp-aurora::before,.lp-aurora::after{ content:''; position:absolute; width:60vmax; height:60vmax; border-radius:50%; filter:blur(90px); opacity:.55; }
.lp-aurora::before{ top:-30vmax; right:-15vmax; background:radial-gradient(circle,rgba(245,138,46,.5),transparent 65%); animation:lp-drift 18s ease-in-out infinite alternate; }
.lp-aurora::after{ bottom:-38vmax; left:-20vmax; background:radial-gradient(circle,rgba(24,92,150,.55),transparent 65%); animation:lp-drift 22s ease-in-out infinite alternate-reverse; }
@keyframes lp-drift{ to{ transform:translate(6vmax,4vmax) scale(1.12); } }
.lp-gridbg{ position:absolute; inset:0; z-index:-2; pointer-events:none; background-image:linear-gradient(rgba(255,255,255,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.05) 1px,transparent 1px); background-size:56px 56px; -webkit-mask-image:radial-gradient(ellipse at 70% 30%,#000,transparent 70%); mask-image:radial-gradient(ellipse at 70% 30%,#000,transparent 70%); }
.lp-spot{ position:absolute; inset:0; z-index:-1; pointer-events:none; opacity:0; transition:opacity .4s; background:radial-gradient(520px circle at var(--mx,50%) var(--my,40%),rgba(255,179,107,.16),transparent 60%); }
.lp-hero:hover .lp-spot{ opacity:1; }
.lp-hero h1{ font-size:clamp(3.1rem,8.6vw,7.4rem); line-height:.98; max-width:17ch; letter-spacing:-.03em; }
.lp-place{ color:var(--gold-light); font-weight:500; margin-top:22px !important; }
.lp-hero-grid{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,7fr); gap:clamp(36px,6vw,80px); align-items:center; margin-top:clamp(36px,5vw,72px); padding-bottom:clamp(48px,6vw,80px); }
.lp-lead{ font-size:1.1rem; color:#D9DCE1; max-width:48ch; }
.lp-actions{ display:flex; flex-wrap:wrap; gap:12px; margin-top:28px; }
.lp-motto{ font-family:var(--script); font-size:1.9rem; color:var(--gold-light); margin-top:24px !important; }
.lp-stage{ position:relative; }
.lp-arches{ position:absolute; z-index:-1; left:50%; bottom:50%; width:72%; aspect-ratio:1/1; transform:translateX(-50%); pointer-events:none; }
.lp-arches i{ position:absolute; bottom:0; left:50%; transform:translateX(-50%); border:1px solid rgba(245,138,46,.55); border-bottom:0; border-radius:999px 999px 0 0; animation:lp-rise 1.1s cubic-bezier(.16,1,.3,1) both; }
.lp-arches i:nth-child(1){ width:58%; height:68%; background:linear-gradient(rgba(245,138,46,.24),transparent 70%); }
.lp-arches i:nth-child(2){ width:76%; height:82%; opacity:.6; animation-delay:.12s; }
.lp-arches i:nth-child(3){ width:94%; height:96%; opacity:.3; animation-delay:.24s; }
@keyframes lp-rise{ from{ clip-path:inset(100% 0 0 0); } to{ clip-path:inset(0); } }

.lp-chip{ position:absolute; z-index:3; display:inline-flex; align-items:center; gap:9px; padding:9px 16px; border-radius:99px; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.28); -webkit-backdrop-filter:blur(12px); backdrop-filter:blur(12px); color:#fff; font-size:.82rem; font-weight:600; animation:lp-float 6s ease-in-out infinite; }
.lp-chip.a{ top:-18px; left:-10px; }
.lp-chip.b{ bottom:-18px; right:-10px; animation-delay:-3s; }
.lp-chip i{ width:8px; height:8px; border-radius:50%; background:#4ADE80; animation:lp-pulse 2s infinite; }
@keyframes lp-float{ 50%{ transform:translateY(-8px); } }
@keyframes lp-pulse{ 0%{ box-shadow:0 0 0 0 rgba(74,222,128,.6); } 70%,100%{ box-shadow:0 0 0 10px rgba(74,222,128,0); } }

/* Video player */
.lp-video{ position:relative; aspect-ratio:16/9; border-radius:var(--r-l); overflow:hidden; background:var(--navy); box-shadow:0 40px 80px -36px rgba(0,0,0,.8); }
.lp-video iframe,.lp-poster{ position:absolute; inset:0; width:100%; height:100%; border:0; }
.lp-poster{ padding:0; background:none; cursor:pointer; color:var(--white); text-align:left; }
.lp-poster img{ width:100%; height:100%; object-fit:cover; transition:transform .8s var(--ease); }
.lp-poster:hover img{ transform:scale(1.04); }
.lp-poster::after{ content:''; position:absolute; inset:0; background:linear-gradient(transparent 45%,rgba(4,31,54,.85)); }
.lp-play{ position:absolute; z-index:1; left:20px; bottom:20px; display:flex; align-items:center; gap:14px; font:600 1rem var(--body); }
.lp-play span{ display:grid; place-items:center; width:60px; height:60px; border-radius:50%; background:var(--gold); color:var(--night); box-shadow:0 0 0 8px rgba(245,138,46,.28); transition:transform .25s; }
.lp-poster:hover .lp-play span{ transform:scale(1.1); }
.lp-play svg{ width:24px; height:24px; margin-left:3px; }

.lp-proof{ display:grid; grid-template-columns:repeat(3,1fr); border-top:1px solid rgba(185,190,198,.28); }
.lp-proof div{ padding:22px 24px 26px 0; }
.lp-proof div + div{ padding-left:24px; border-left:1px solid rgba(255,255,255,.14); }
.lp-proof b{ display:block; font:700 1.7rem/1.2 var(--head); }
.lp-proof span{ font-size:.86rem; color:#B9BEC6; }

/* ---------- STATS + MARQUEE ---------- */
.lp-stats{ background:var(--gold); color:var(--night); }
.lp-stats .lp-wrap{ display:grid; grid-template-columns:repeat(4,1fr); padding-block:30px; gap:20px; }
.lp-stats div{ display:flex; align-items:center; gap:14px; }
.lp-stats b{ font:700 3rem/1 var(--head); font-variant-numeric:tabular-nums; }
.lp-stats span{ font-size:.9rem; font-weight:600; line-height:1.35; }

.lp-marquee{ background:var(--night); color:var(--gold-light); overflow:hidden; }
.lp-marquee-track{ display:flex; width:max-content; animation:lp-marq 38s linear infinite; }
.lp-marquee:hover .lp-marquee-track{ animation-play-state:paused; }
.lp-marquee ul{ display:flex; gap:44px; margin:0; padding:20px 22px; list-style:none; font:600 1.35rem var(--head); }
.lp-marquee li{ display:flex; align-items:center; gap:44px; white-space:nowrap; }
.lp-marquee li::after{ content:'✦'; font-size:.8rem; color:var(--gold); }
@keyframes lp-marq{ to{ transform:translateX(-50%); } }

/* ---------- ABOUT ---------- */
.lp-about{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,6fr); gap:clamp(48px,7vw,104px); align-items:center; }
.lp-photo{ position:relative; }
.lp-photo > img{ width:100%; height:auto; aspect-ratio:4/5; object-fit:cover; border-radius:999px 999px var(--r-l) var(--r-l); }
.lp-photo figcaption{ margin-top:16px; font-size:.9rem; color:var(--muted); }
.lp-photo figcaption b{ display:block; color:var(--navy); font:700 1.3rem var(--head); }
.lp-years{ position:absolute; right:-20px; bottom:112px; width:150px; padding:18px; background:var(--navy); color:var(--white); border-radius:var(--r-s); border-bottom:5px solid var(--gold); box-shadow:0 24px 40px -20px rgba(4,31,54,.6); }
.lp-years b{ display:block; font:700 2.8rem/1 var(--head); color:var(--gold-light); }
.lp-years span{ font-size:.82rem; line-height:1.4; display:block; margin-top:6px; }
.lp-prose h2{ margin-bottom:28px; }
.lp-prose p{ color:var(--muted); max-width:60ch; margin-bottom:18px; }
.lp-prose .lp-sign{ font-family:var(--script); font-size:2rem; color:var(--crimson); margin-bottom:28px; }

/* ---------- COMPASS ---------- */
.lp-compass{ display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr) minmax(0,1.15fr); gap:20px; }
.lp-compass article{ background:var(--white); border-radius:var(--r-l); padding:clamp(28px,3.4vw,44px); display:flex; flex-direction:column; gap:16px; transition:transform .35s var(--ease), box-shadow .35s; }
.lp-compass p{ color:var(--muted); }
.lp-compass .is-motto{ background:var(--navy); color:var(--white); align-items:center; text-align:center; justify-content:center; }
.lp-compass .is-motto p{ color:var(--gold-light); font:600 clamp(1.7rem,2.6vw,2.3rem)/1.3 var(--head); }
.lp-crest{ width:136px; height:136px; object-fit:contain; filter:drop-shadow(0 14px 24px rgba(0,0,0,.45)); }

/* ---------- GLIDE VALUES ---------- */
.lp-glide-sec{ background:radial-gradient(900px 520px at 90% 0,rgba(245,138,46,.16),transparent 60%), radial-gradient(700px 480px at 0 100%,rgba(24,92,150,.22),transparent 60%), var(--night); color:var(--white); }
.lp-glide-head{ text-align:center; max-width:760px; margin:0 auto clamp(36px,5vw,64px); }
.lp-glide-head h2 em{ font-style:normal; letter-spacing:.1em; background:linear-gradient(120deg,var(--gold-light),var(--gold)); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; }
.lp-glide-head p{ margin-top:16px; color:#C9CDD4; }
.lp-glide{ display:flex; gap:14px; height:460px; }
.lp-gl{ flex:1 1 0; min-width:0; display:flex; flex-direction:column; border-radius:var(--r-l); border:1px solid rgba(255,255,255,.14); background:rgba(255,255,255,.04); overflow:hidden; transition:flex-grow .6s var(--ease), background-color .4s, border-color .4s; }
.lp-gl.is-open{ flex-grow:4; border-color:rgba(245,138,46,.65); background:linear-gradient(165deg,rgba(245,138,46,.24),rgba(255,255,255,.05) 62%); }
.lp-gl-btn{ flex:1; display:flex; flex-direction:column; justify-content:space-between; gap:16px; width:100%; padding:24px; border:0; background:none; color:inherit; font:inherit; text-align:left; cursor:pointer; }
.lp-gl-letter{ font:700 clamp(3.6rem,6.4vw,6rem)/.85 var(--head); color:var(--gold-light); }
.lp-gl-title{ font:700 1.55rem/1.15 var(--head); }
@media (min-width:1001px){ .lp-gl:not(.is-open) .lp-gl-title{ writing-mode:vertical-rl; transform:rotate(180deg); align-self:flex-start; } }
.lp-gl-body{ max-height:0; opacity:0; overflow:hidden; padding:0 24px; color:#D9DCE1; transition:max-height .5s var(--ease), opacity .4s .1s, padding .4s; }
.lp-gl.is-open .lp-gl-body{ max-height:260px; opacity:1; padding-bottom:28px; }
.lp-gl-body p{ font-size:1.05rem; max-width:44ch; }
.lp-anthem{ display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:20px 32px; margin-top:28px; padding:28px clamp(24px,3vw,40px); border-radius:var(--r-l); background:var(--crimson); color:var(--white); }
.lp-anthem h3{ margin-bottom:10px; }
.lp-anthem p{ font:italic 500 1.3rem/1.55 var(--head); max-width:60ch; }

/* ---------- ACADEMICS ---------- */
.lp-curr{ display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px; }
.lp-curr article{ position:relative; overflow:hidden; display:flex; flex-direction:column; gap:10px; padding:clamp(26px,3.2vw,40px); border-radius:var(--r-l); background:var(--navy); color:var(--white); }
.lp-curr article:nth-child(2){ background:var(--crimson); }
.lp-curr article::after{ content:''; position:absolute; right:-60px; top:-60px; width:200px; height:200px; border-radius:50%; background:radial-gradient(circle,rgba(255,179,107,.28),transparent 70%); }
.lp-curr small{ font-weight:700; font-size:.76rem; letter-spacing:.16em; text-transform:uppercase; color:var(--gold-light); }
.lp-curr p{ color:#DADDE2; max-width:46ch; }
.lp-tracks{ display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
.lp-track{ display:flex; flex-direction:column; background:var(--white); border-radius:var(--r-l); overflow:hidden; transition:transform .35s var(--ease), box-shadow .35s; }
.lp-track img{ width:100%; aspect-ratio:3/2; object-fit:cover; }
.lp-track div{ display:flex; flex-direction:column; align-items:flex-start; gap:12px; padding:28px; flex:1; }
.lp-track p{ color:var(--muted); flex:1; }

/* ---------- ADMISSIONS ---------- */
.landing .lp-admit .lp-head p{ color:#C9CDD4; }
.lp-admit{ color:var(--white); background:linear-gradient(rgba(4,31,54,.93),rgba(4,31,54,.88)),url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1920&q=80') center/cover; }
.lp-steps{ list-style:none; margin:0 0 48px; padding:0; display:grid; grid-template-columns:repeat(5,1fr); counter-reset:step; }
.lp-steps li{ position:relative; counter-increment:step; padding-right:20px; }
.lp-steps li::before{ content:counter(step); position:relative; z-index:1; display:grid; place-items:center; width:52px; height:52px; margin-bottom:20px; border-radius:50%; background:var(--night); border:2px solid var(--gold); color:var(--gold-light); font:700 1.5rem var(--head); }
.lp-steps li:not(:last-child)::after{ content:''; position:absolute; top:25px; left:52px; right:0; height:2px; background:linear-gradient(90deg,rgba(245,138,46,.7),rgba(245,138,46,.2)); }
.lp-steps b{ display:block; font-size:1.05rem; }
.lp-steps span{ font-size:.9rem; color:#B9BEC6; }
.lp-admit-actions{ display:flex; flex-wrap:wrap; gap:12px; }
.lp-admit-note{ margin-top:20px; font-size:.92rem; color:#B9BEC6; max-width:62ch; }
.landing .lp-admit-note a{ color:var(--gold-light); font-weight:600; text-decoration:underline; text-underline-offset:4px; }
.landing .lp-admit-note a:hover{ color:#fff; }

/* ---------- LIFE ---------- */
.lp-day{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,6fr); gap:24px; margin-bottom:56px; }
.lp-day-copy{ background:var(--navy); color:var(--white); border-radius:var(--r-l); padding:clamp(28px,4vw,48px); display:flex; flex-direction:column; gap:18px; justify-content:center; }
.lp-day-copy p{ color:#D9DCE1; }
.lp-tags{ list-style:none; display:flex; flex-wrap:wrap; gap:8px; margin:0; padding:0; }
.lp-tags li{ border:1px solid rgba(245,138,46,.55); color:var(--gold-light); border-radius:99px; padding:4px 14px; font-size:.85rem; }
.lp-day .lp-video{ aspect-ratio:auto; min-height:360px; box-shadow:none; }

.lp-rail-head{ display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:20px; }
.lp-arrows{ display:flex; gap:10px; }
.lp-arrow{ display:grid; place-items:center; width:48px; height:48px; border-radius:50%; border:1.5px solid var(--navy); background:var(--white); color:var(--navy); cursor:pointer; transition:background-color .2s,color .2s; }
.lp-arrow:hover:not(:disabled){ background:var(--navy); color:var(--white); }
.lp-arrow:disabled{ opacity:.3; cursor:default; }
.lp-arrow svg,.lp-icon{ width:22px; height:22px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
.lp-rail{ display:grid; grid-auto-flow:column; grid-auto-columns:calc((100% - 48px) / 3); gap:24px; overflow-x:auto; scroll-snap-type:x mandatory; padding-bottom:14px; scrollbar-width:thin; }
.lp-pillar{ scroll-snap-align:start; display:flex; flex-direction:column; border:1px solid var(--line); border-radius:var(--r-l); overflow:hidden; transition:transform .35s var(--ease), box-shadow .35s; }
.lp-pillar img{ width:100%; aspect-ratio:16/10; object-fit:cover; }
.lp-pillar div{ display:flex; flex-direction:column; gap:12px; padding:24px; flex:1; }
.lp-pillar p{ color:var(--muted); font-size:.95rem; flex:1; }
.lp-pillar dl{ display:flex; flex-wrap:wrap; gap:8px 28px; margin:0; padding-top:14px; border-top:1px solid var(--line); font-size:.85rem; }
.lp-pillar dt{ color:var(--muted); }
.lp-pillar dd{ margin:0; font-weight:700; }

.lp-week{ margin-top:64px; }
.lp-week > p{ color:var(--muted); margin:8px 0 24px; }
.lp-week ol{ list-style:none; margin:0; padding:0; display:grid; grid-template-columns:repeat(5,1fr); border:1px solid var(--line); border-radius:var(--r-l); overflow:hidden; }
.lp-week li{ display:flex; flex-direction:column; border-left:1px solid var(--line); }
.lp-week li:first-child{ border-left:0; }
.lp-week b{ display:flex; justify-content:space-between; align-items:center; background:var(--navy); color:var(--white); font:700 1.3rem var(--head); padding:12px 18px; }
.lp-week li.is-today b{ background:var(--crimson); }
.lp-week li.is-today b::after{ content:'Today'; font:700 .68rem var(--body); letter-spacing:.12em; text-transform:uppercase; background:var(--gold); color:var(--night); border-radius:99px; padding:3px 10px; }
.lp-week li.is-today{ background:rgba(245,138,46,.1); }
.lp-week span{ padding:18px; font-size:.9rem; color:var(--muted); flex:1; }
.lp-week em{ margin:0 18px 18px; padding-top:10px; border-top:3px solid var(--gold); font-style:normal; font-weight:700; font-size:.88rem; }

/* ---------- GALLERY ---------- */
.lp-gallery{ display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); grid-auto-rows:clamp(150px,19vw,230px); grid-auto-flow:dense; gap:14px; }
.lp-shot{ position:relative; border:0; padding:0; border-radius:var(--r-s); overflow:hidden; background:var(--navy); color:var(--white); cursor:zoom-in; }
.lp-shot:nth-child(1){ grid-column:span 2; grid-row:span 2; }
.lp-shot:nth-child(2){ grid-row:span 2; }
.lp-shot:nth-child(5){ grid-column:span 2; }
.lp-shot img{ width:100%; height:100%; object-fit:cover; transition:transform .6s var(--ease); }
.lp-shot:hover img{ transform:scale(1.07); }
.lp-shot span{ position:absolute; inset:auto 0 0; padding:36px 16px 12px; text-align:left; font:600 1.2rem var(--head); background:linear-gradient(transparent,rgba(4,31,54,.88)); }
.lp-box{ width:min(1000px,94vw); max-height:94vh; padding:0; border:0; border-radius:var(--r-s); background:var(--night); color:var(--white); }
.lp-box::backdrop{ background:rgba(2,14,26,.88); }
.lp-box img{ width:100%; max-height:74vh; object-fit:contain; }
.lp-box-bar{ display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding:14px 18px; }

/* ---------- NEWS ---------- */
.lp-ticker{ display:flex; align-items:center; gap:18px; border-block:1px solid var(--line); padding:14px 0; margin-bottom:40px; }
.lp-ticker > b{ flex:none; background:var(--crimson); color:var(--white); border-radius:99px; padding:4px 14px; font-size:.82rem; }
.lp-track-line{ display:flex; overflow:hidden; white-space:nowrap; }
.lp-track-line p{ flex:none; padding-right:48px; animation:lp-ticker 50s linear infinite; }
.lp-ticker:hover p,.lp-ticker:focus-within p{ animation-play-state:paused; }
@keyframes lp-ticker{ to{ transform:translateX(-100%); } }
.lp-news{ display:grid; grid-template-columns:minmax(0,7fr) minmax(0,5fr); grid-template-rows:auto auto; gap:24px; }
.lp-story{ display:flex; flex-direction:column; border:1px solid var(--line); border-radius:var(--r-l); overflow:hidden; transition:transform .35s var(--ease), box-shadow .35s; }
.lp-story:first-child{ grid-row:span 2; }
.lp-story > img{ width:100%; aspect-ratio:16/9; object-fit:cover; }
.lp-story-body{ display:flex; flex-direction:column; align-items:flex-start; gap:12px; padding:26px; flex:1; }
.lp-story:first-child h3{ font-size:clamp(1.8rem,3vw,2.5rem); }
.lp-story p{ color:var(--muted); font-size:.95rem; }
.lp-meta{ display:flex; flex-wrap:wrap; align-items:center; gap:12px; font-size:.84rem; color:var(--muted); }
.lp-meta b{ color:var(--crimson); }
.lp-by{ font-size:.84rem; color:var(--muted); margin-top:auto; }
.lp-story:not(:first-child){ display:grid; grid-template-columns:38% 1fr; }
.lp-story:not(:first-child) > img{ height:100%; aspect-ratio:auto; min-height:100%; }
.lp-story:not(:first-child) .lp-story-body{ padding:22px; gap:8px; }
.lp-story:not(:first-child) .lp-excerpt{ display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }

/* ---------- PORTALS ---------- */
.lp-portals{ display:grid; grid-template-columns:repeat(2,1fr); gap:16px; }
.landing .lp-portal{ display:grid; grid-template-columns:auto 1fr auto; gap:20px; align-items:center; padding:28px; border:1px solid rgba(255,255,255,.16); border-radius:var(--r-l); background:rgba(255,255,255,.03); text-decoration:none; color:var(--white); transition:background-color .2s,color .2s,transform .3s var(--ease); }
.landing .lp-portal:hover{ background:var(--gold); color:var(--night); transform:translateY(-4px); }
.lp-portal .lp-icon{ width:36px; height:36px; }
.lp-portal b{ display:block; font:700 1.6rem/1.2 var(--head); }
.lp-portal small{ font-size:.9rem; opacity:.8; }

/* ---------- FAQ ---------- */
.lp-faq{ display:grid; gap:12px; max-width:880px; margin-inline:auto; }
.lp-faq details{ border:1px solid var(--line); border-radius:var(--r-s); background:var(--white); transition:border-color .2s, box-shadow .2s; }
.lp-faq details[open]{ border-color:var(--gold); box-shadow:0 18px 34px -24px rgba(6,48,79,.5); }
.lp-faq summary{ display:flex; justify-content:space-between; align-items:center; gap:16px; padding:20px 24px; font-weight:600; cursor:pointer; list-style:none; }
.lp-faq summary::-webkit-details-marker{ display:none; }
.lp-faq summary::after{ content:'+'; flex:none; font:400 1.9rem/1 var(--head); color:var(--gold-deep); transition:transform .3s; }
.lp-faq details[open] summary::after{ transform:rotate(45deg); }
.lp-faq details p{ padding:0 24px 22px; color:var(--muted); max-width:70ch; }
.lp-faq details p a{ color:var(--crimson); font-weight:600; text-decoration:underline; text-underline-offset:3px; }

/* ---------- CONTACT ---------- */
.lp-contact{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,6fr); gap:clamp(40px,6vw,88px); align-items:start; }
.lp-contact h2{ margin-bottom:18px; }
.lp-contact > div > p{ color:var(--muted); margin-bottom:28px; }
.lp-info{ margin:0; }
.lp-info div{ padding:18px 0; border-top:1px solid var(--line); }
.lp-info dt{ font-weight:700; }
.lp-info dd{ margin:2px 0 0; color:var(--muted); overflow-wrap:anywhere; }
.lp-form{ display:grid; grid-template-columns:1fr 1fr; gap:18px; padding:clamp(24px,4vw,44px); background:var(--white); border-radius:var(--r-l); border-top:6px solid var(--gold); box-shadow:0 30px 60px -36px rgba(6,48,79,.35); }
.lp-form label{ display:block; font-weight:600; font-size:.9rem; margin-bottom:6px; }
.lp-form input,.lp-form select,.lp-form textarea{ width:100%; padding:13px 15px; border:1.5px solid var(--line); border-radius:var(--r-s); font:inherit; color:var(--navy); background:var(--white); }
.lp-form input:focus,.lp-form select:focus,.lp-form textarea:focus{ outline:none; border-color:var(--navy); box-shadow:0 0 0 4px rgba(245,138,46,.35); }
.lp-form textarea{ min-height:130px; resize:vertical; }
.lp-form [role="status"]{ margin-top:12px; font-size:.9rem; color:var(--muted); }
.lp-alert{ padding:12px 16px; border-radius:var(--r-s); background:#FBEFF0; color:#7F0A12; font-size:.9rem; }
.lp-full{ grid-column:1/-1; }

/* ---------- Hover lift (mouse only) ---------- */
@media (hover:hover){
  .lp-compass article:hover,.lp-track:hover,.lp-pillar:hover,.lp-story:hover{ transform:translateY(-6px); box-shadow:0 30px 56px -28px rgba(6,48,79,.4); }
}

/* ---------- RESPONSIVE ---------- */
@media (max-width:1000px){
  .lp-head,.lp-hero-grid,.lp-about,.lp-day,.lp-contact{ grid-template-columns:minmax(0,1fr); }
  .lp-arches{ display:none; }
  .lp-photo{ max-width:500px; width:100%; margin-inline:auto; }
  .lp-compass{ grid-template-columns:minmax(0,1fr) minmax(0,1fr); }
  .lp-compass .is-motto{ grid-column:1/-1; }
  .lp-glide{ flex-direction:column; height:auto; gap:10px; }
  .lp-gl{ flex:none; }
  .lp-gl-btn{ flex-direction:row; align-items:center; justify-content:flex-start; gap:20px; padding:16px 20px; }
  .lp-gl-letter{ font-size:3.2rem; min-width:2.4rem; }
  .lp-gl-body{ padding:0 20px 0 calc(20px + 2.4rem + 20px); }
  .lp-gl.is-open .lp-gl-body{ padding-bottom:22px; }
  .lp-curr{ grid-template-columns:1fr; }
  .lp-tracks{ grid-template-columns:1fr; }
  .lp-track{ flex-direction:row; }
  .lp-track img{ width:38%; aspect-ratio:auto; }
  .lp-rail{ grid-auto-columns:calc((100% - 24px) / 2); }
  .lp-steps{ grid-template-columns:1fr; }
  .lp-steps li{ display:grid; grid-template-columns:52px 1fr; column-gap:18px; padding:0 0 28px; }
  .lp-steps li::before{ grid-row:span 2; margin:0; }
  .lp-steps li:not(:last-child)::after{ top:52px; bottom:0; left:25px; right:auto; width:2px; height:auto; }
  .lp-week ol{ grid-template-columns:1fr; }
  .lp-week li{ border-left:0; }
  .lp-news{ grid-template-columns:minmax(0,1fr); }
  .lp-story:first-child{ grid-row:auto; }
}
@media (max-width:700px){
  .lp-cta-bar{ display:flex; }
  .lp-top{ bottom:84px; }
}
@media (max-width:640px){
  .lp-actions .lp-btn,.lp-admit-actions .lp-btn{ width:100%; }
  .lp-chip.a{ left:8px; } .lp-chip.b{ right:8px; }
  .lp-proof{ grid-template-columns:1fr; }
  .lp-proof div,.lp-proof div + div{ padding:14px 0; border-left:0; }
  .lp-proof div + div{ border-top:1px solid rgba(255,255,255,.14); }
  .lp-stats .lp-wrap{ grid-template-columns:1fr 1fr; }
  .lp-stats div{ flex-direction:column; align-items:flex-start; gap:4px; }
  .lp-years{ right:0; }
  .lp-compass,.lp-portals,.lp-form{ grid-template-columns:1fr; }
  .lp-track{ flex-direction:column; }
  .lp-track img{ width:100%; aspect-ratio:16/9; }
  .lp-day .lp-video{ min-height:0; aspect-ratio:4/3; }
  .lp-rail{ grid-auto-columns:86%; }
  .lp-gallery{ grid-template-columns:1fr 1fr; grid-auto-rows:150px; }
  .lp-shot:nth-child(2){ grid-row:span 1; }
  .lp-shot:nth-child(7){ grid-column:span 2; }
  .lp-story:not(:first-child){ display:flex; }
  .lp-story:not(:first-child) > img{ height:auto; min-height:0; aspect-ratio:16/9; }
  .lp-announce-tag{ display:none; }
  .lp-announce-cta{ padding:5px 12px; }
}
@media (prefers-reduced-motion:reduce){
  .landing *{ animation:none !important; transition:none !important; scroll-behavior:auto !important; }
  .landing.js [data-reveal]{ opacity:1; transform:none; }
  .lp-track-line{ white-space:normal; }
  .lp-track-line p[aria-hidden]{ display:none; }
  .lp-marquee-track{ flex-wrap:wrap; width:auto; }
  .lp-marquee ul[aria-hidden]{ display:none; }
  .lp-announce-run{ white-space:normal; }
  .lp-announce-run p{ flex-wrap:wrap; }
  .lp-announce-run p[aria-hidden]{ display:none; }
  .lp-announce-run::before,.lp-announce-run::after,.lp-announce-pause{ display:none; }
}
</style>
@endpush

@section('content')
@php
    $cms = fn (string $key, ...$default) => \App\Models\PageContent::get('home', $key, ...$default);
    $has = fn (string $name) => \Illuminate\Support\Facades\Route::has($name);
    $photo = fn (string $id, int $width = 800) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$width}&q=80";

    // Academic session, worked out from today's date (a new session starts in September, so
    // December 2026 gives 2026/2027 and March 2027 still gives 2026/2027).
    // To override it, add an "admission_session" content item, e.g. 2027/2028.
    $sessionStart = now()->month >= 9 ? now()->year : now()->year - 1;
    $session      = $cms('admission_session', $sessionStart . '/' . ($sessionStart + 1));

    // Admissions page and the offline admission form (Word).
    // The file lives at public/file/GWISS Admission Forms..docx. Or add an "admission_form_url" content item.
    $admissionsUrl = url('/admissions');
    $formUrl       = $cms('admission_form_url', asset('file/' . rawurlencode('GWISS Admission Forms..docx')));

    $proof = [
        ['JSS 1–SS 3', 'Full secondary cycle'],
        ['Boarding', 'Structured and caring'],
        ['CBT', 'WAEC, NECO and JAMB'],
    ];

    $stats = [
        [$cms('stat1_value', '30'),   $cms('stat1_label', 'Years of Legacy')],
        [$cms('stat2_value', '100'),  $cms('stat2_label', '% Faith-Driven')],
        [$cms('stat3_value', '5'),    $cms('stat3_label', 'Core Values')],
        [$cms('stat4_value', '2026'), $cms('stat4_label', 'Secondary Inaugurated')],
    ];

    $exams = ['WAEC', 'NECO', 'JAMB', 'IGCSE', 'CBT Practice', 'Boarding', 'Faith & Character', 'Global Citizenship'];

    // The five core values, arranged to spell GLIDE
    $glide = [
        ['G', 'Global Citizenship', 'Embracing diversity, cultural awareness and sustainable impact.'],
        ['L', 'Leadership', 'Inspiring service, vision and responsibility in a dynamic world.'],
        ['I', 'Integrity', 'Upholding honesty, accountability and moral courage in all endeavours.'],
        ['D', 'Discipline', 'Cultivating self-mastery, resilience and a commitment to continuous improvement.'],
        ['E', 'Excellence', 'Pursuing the highest standards in learning, innovation and personal growth.'],
    ];

    // Optional: add an "anthem_audio" content item holding an audio file URL.
    $anthemAudio = $cms('anthem_audio', '');

    $curricula = [
        ['Nigerian curriculum', 'Rooted in our national curriculum', 'A full JSS 1 to SS 3 programme that prepares scholars for WAEC, NECO and JAMB.'],
        ['British curriculum', 'Internationally recognised (IGCSE)', 'An IGCSE pathway that builds global competence alongside our Nigerian programme.'],
    ];

    $tracks = [
        ['1497633762265-9d179a990aa6', 'Junior Secondary', 'JSS 1–3: a broad foundation across sciences, arts, languages, and character formation.', url('/#admissions'), 'Explore JSS'],
        ['1532094349884-543bc11b234d', 'Senior Secondary', 'Science, Arts and Commercial tracks with expert teachers and modern labs.', url('/#admissions'), 'Explore SSS'],
        ['1606761568499-6d2451b23c66', 'CBT & Exams', 'Online timed practice for WAEC, NECO and JAMB, with instant analytics.', url('/#portals'), 'Practise now'],
    ];

    // Admission procedure (the same five steps are shown on the admissions page)
    $steps = [
        ['Apply Online', 'Online form or download'],
        ['Entrance Exam', 'Scheduled CBT'],
        ['Interview', 'Student and parent'],
        ['Offer', 'Admission letter'],
        ['Enrol', 'Pay fees and resume'],
    ];

    $pillars = [
        ['1595526114035-0d45ed16cfbf', 'Boarding House Life', 'Spacious dormitories, resident house parents and a structured daily routine that builds independence, discipline and lifelong friendships.', ['Curfew' => '9:00 PM', 'Houses' => '4']],
        ['1546519638-68e109498ffc', 'Sports & Athletics', 'Football, basketball, athletics, table tennis and inter-house competitions that build teamwork, resilience and school pride.', ['Teams' => '6', 'Season' => 'Termly']],
        ['1523240795612-9a054b0db644', 'Clubs & Societies', 'Debate, drama, JETS, press club, choir and cultural societies, where scholars discover and sharpen their gifts.', ['Clubs' => '12+', 'Meets' => 'Weekly']],
        ['1507692049790-de58290a4334', 'Faith & Chapel', 'Morning devotions, weekly chapel, Bible study and mentorship. Faith is the foundation of everything we do.', ['Devotion' => 'Daily', 'Chapel' => 'Sundays']],
        ['1497633762265-9d179a990aa6', 'Study & Mentorship', 'Supervised evening study, peer tutoring and one-on-one mentorship ensure no scholar is left behind, academically or personally.', ['Study' => '6–8 PM', 'Mentors' => 'Assigned']],
        ['1513364776144-60967b0f800f', 'Arts & Culture', 'Music, visual arts, drama and cultural day celebrations that honour our Nigerian heritage while embracing global citizenship.', ['Cultural Day' => 'Termly', 'Choir' => 'Active']],
    ];

    $week = [
        ['Monday', 'Morning devotion, classes and evening study', 'House meeting'],
        ['Tuesday', 'Classes, clubs and societies, evening study', 'Club day'],
        ['Wednesday', 'Classes, mid-week chapel and evening study', 'Chapel'],
        ['Thursday', 'Classes, sports and athletics, evening study', 'Sports'],
        ['Friday', 'Classes, cultural hour, house chores and movie night', 'Community'],
    ];

    $gallery = [
        ['1562774053-701939374585', 'Campus & Chapel'],
        ['1532094349884-543bc11b234d', 'Science Lab'],
        ['1595526114035-0d45ed16cfbf', 'Boarding Life'],
        ['1546519638-68e109498ffc', 'Sports Day'],
        ['1521587760476-6c12a4b040da', 'Library'],
        ['1523050854058-8df90110c9f1', 'Inauguration 2026'],
        ['1513364776144-60967b0f800f', 'Cultural Day'],
    ];

    // Announcements: [text, where it links to]
    $ticker = [
        ["{$session} Entrance Examination registration now open. Apply online or download the form.", '#admissions'],
        ['Digital Library launch: e-books, past questions and study guides.', '#portals'],
        ['Inter-house Sports Competition, Term 2. Watch this space.', '#life'],
        ["Founders' Day Chapel Service, Sunday, 4th October.", '#news'],
        ['Cultural Day Showcase: save the date.', '#gallery'],
    ];
    $tickerText = array_column($ticker, 0);

    $news = [
        ['1541339907198-e08756dedf3f', 'Milestone', 'September 2026', 'Secondary Arm Formally Inaugurated in Grand Ceremony', 'In a service chaired by Pastor Ifeanyi Nnaji of Dunamis Gospel Centre, Abuja, and featuring an inaugural lecture by Prof. Chika N. Oguonu (UNN), GWISS formally opened its secondary wing, a milestone thirty years in the making.', 'Office of the Principal, 4 min read', url('/about') . '#story', 'Read full story'],
        ['1606761568499-6d2451b23c66', 'Admissions', 'January 2027', "{$session} Entrance Examination Opens for JSS 1 and Transfer Candidates", 'Online CBT registration is now open. Entrance exams will hold on scheduled Saturdays in the school ICT centre. Parents may apply from home and track their child\'s admission status in real time.', 'Admissions Office, 3 min read', $admissionsUrl, 'Apply now'],
        ['1521587760476-6c12a4b040da', 'Academics', 'February 2027', 'Digital Library Goes Live: E-books, Past Questions & Study Guides', 'The GWISS Digital Library is now accessible to every enrolled scholar. Curated resources, including WAEC, NECO and JAMB past questions, are available from any device.', 'Library & ICT, 2 min read', '#portals', 'Access the library'],
    ];

    $portals = [
        ['Student Portal', 'Results, timetable, assignments', 'portal.student.dashboard', 'M3 9l9-5 9 5-9 5zM7 12v4c3 2 7 2 10 0v-4'],
        ['Parent Portal', 'Fees, results, communication', 'portal.parent.dashboard', 'M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM3 20c0-4 2.5-6 6-6s6 2 6 6M17 11a2.5 2.5 0 1 0 0-5M17 14c2.5 0 4 2 4 5'],
        ['Staff Portal', 'Score entry, lesson plans', 'portal.staff.dashboard', 'M5 4h13v16H7a2 2 0 0 1-2-2zM5 18a2 2 0 0 1 2-2h11M9 8h5'],
        ['Admin', 'Records, finance, analytics', 'portal.admin.dashboard', 'M4 20V10M10 20V4M16 20v-7M22 20H2'],
    ];

    // FAQ answers may contain a link, so they are stored as HTML-safe strings and plain text for the JSON-LD
    $faqs = [
        ['Which classes can my child apply for?', "The {$session} entrance examination is open for JSS 1 and transfer candidates."],
        ['How does the entrance examination work?', 'Registration is online. The computer-based test holds on scheduled Saturdays in the school ICT centre, followed by an interview with the student and parent.'],
        ['Can I apply from home and track the result?', 'Yes. Parents can apply online from home and follow their child\'s admission status in real time.'],
        ['Can I fill the application form offline?', 'Yes. Download the admission form from the Admissions section, fill it in on your device or print it and bring it to the school admissions office with the required documents. You can also email a scanned copy.'],
        ['Is boarding available?', 'Yes. Boarding is structured and caring, with resident house parents, a daily routine and supervised evening study.'],
        ['Which examinations do you prepare scholars for?', 'WAEC, NECO and JAMB under our Nigerian curriculum, plus an IGCSE pathway, with online CBT practice and instant analytics.'],
    ];

    $sections = [
        ['hero', 'Top'], ['about', 'About'], ['values', 'Values'], ['academics', 'Academics'], ['admissions', 'Admissions'],
        ['life', 'School life'], ['gallery', 'Gallery'], ['news', 'News'], ['portals', 'Portals'], ['faq', 'FAQ'], ['contact', 'Contact'],
    ];

    $email = $cms('contact_email', 'info@gwiss.edu.ng');
    $phone = $cms('contact_phone', '+234 000 000 0000');
    $contact = [
        'Address' => $cms('contact_address', 'Behind UNIZIK Teaching Hospital Permanent Site, Ozubulu, Ekwusigo L.G.A., Anambra State, Nigeria.'),
        'Phone' => $phone,
        'Email' => $email,
        'Office hours' => $cms('contact_hours', 'Monday – Friday: 8:00 AM – 4:00 PM'),
    ];

    // Structured data for search engines
    $schoolLd = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'School',
        'name' => "God's Wisdom International Secondary School",
        'url' => url('/'),
        'slogan' => $cms('hero_motto', 'In God We Trust'),
        'email' => $email,
        'telephone' => str_contains($phone, '000 0000') ? null : $phone,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $contact['Address'],
            'addressLocality' => 'Ozubulu',
            'addressRegion' => 'Anambra State',
            'addressCountry' => 'NG',
        ],
    ]);
    $faqLd = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
        ], $faqs),
    ];
    $ldFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;
    $downloadIcon = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M4 20h16"/></svg>';
@endphp

<div class="landing">
<script>document.currentScript.parentElement.classList.add('js');</script>

<script type="application/ld+json">{!! json_encode($schoolLd, $ldFlags) !!}</script>
<script type="application/ld+json">{!! json_encode($faqLd, $ldFlags) !!}</script>

{{-- Page chrome --}}
<div class="lp-progress" id="lpProgress" aria-hidden="true"></div>

<nav class="lp-dots" id="lpDots" aria-label="Page sections">
  @foreach ($sections as [$id, $label])
    <a href="#{{ $id }}" data-target="{{ $id }}"><span>{{ $label }}</span></a>
  @endforeach
</nav>

<div class="lp-cta-bar" id="lpCta">
  <span>Admissions open · {{ $session }}</span>
  <a href="#admissions" class="lp-btn lp-gold">Apply now</a>
</div>

<button type="button" class="lp-top" id="lpTop" aria-label="Back to top">
  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 15 7-7 7 7"/></svg>
</button>

{{-- Announcement: every update scrolls across the bar and links to its section --}}
<div class="lp-announce" id="lpAnnounce" role="region" aria-label="Announcements" hidden>
  <div class="lp-wrap">
    <span class="lp-announce-tag"><i aria-hidden="true"></i> Latest</span>
    <div class="lp-announce-run">
      <p>@foreach ($ticker as [$text, $href])<a class="lp-announce-item" href="{{ $href }}">{{ $text }}</a>@endforeach</p>
      <p aria-hidden="true">@foreach ($ticker as [$text, $href])<a class="lp-announce-item" href="{{ $href }}" tabindex="-1">{{ $text }}</a>@endforeach</p>
    </div>
    <button type="button" class="lp-announce-pause" id="lpAnnouncePause" aria-label="Pause announcements" aria-pressed="false">
      <svg class="i-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4h4v16H6zM14 4h4v16h-4z"/></svg>
      <svg class="i-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5v15a1 1 0 001.5.86l12-7.5a1 1 0 000-1.72l-12-7.5A1 1 0 007 4.5z"/></svg>
    </button>
    <a href="#admissions" class="lp-announce-cta">Apply now</a>
  </div>
  <button type="button" class="lp-announce-close" id="lpAnnounceClose" aria-label="Dismiss announcement">&times;</button>
</div>

{{-- HERO --}}
<section class="lp-hero" id="hero">
  <div class="lp-aurora" aria-hidden="true"></div>
  <div class="lp-gridbg" aria-hidden="true"></div>
  <div class="lp-spot" aria-hidden="true"></div>

  <div class="lp-wrap">
    <h1 data-reveal>...Where Excellence Meets <span class="lp-gradtxt">Character</span></h1>
    <p class="lp-place" data-reveal>{{ $cms('hero_badge', 'Est. 2026 • Ozubulu, Anambra State') }}</p>

    <div class="lp-hero-grid">
      <div data-reveal>
        <p class="lp-lead">{{ $cms('hero_lead') }}</p>
        <div class="lp-actions">
          <a href="{{ $admissionsUrl }}" class="lp-btn lp-gold">{{ $cms('hero_cta_primary', 'Start your application') }}</a>
          <a href="#about" class="lp-btn lp-line">{{ $cms('hero_cta_secondary', 'Discover our story') }}</a>
        </div>
        <p class="lp-motto">"{{ $cms('hero_motto', 'In God We Trust') }}"</p>
      </div>

      <div class="lp-stage" data-reveal>
        <div class="lp-arches" aria-hidden="true"><i></i><i></i><i></i></div>
        <span class="lp-chip a"><i aria-hidden="true"></i> Admissions open · {{ $session }}</span>
        <span class="lp-chip b">WAEC · NECO · JAMB · IGCSE</span>
        <div class="lp-video" data-video-id="9ezbhQf4Qug">
          <button type="button" class="lp-poster" aria-label="Play the GWISS school video">
            <img src="https://i.imgur.com/xI5tTGe.jpeg"
                 onerror="this.onerror=null;this.src='{{ $photo('1523050854058-8df90110c9f1', 1280) }}'"
                 alt="" fetchpriority="high" width="1280" height="720">
            <span class="lp-play"><span><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></span> Watch our story</span>
          </button>
        </div>
      </div>
    </div>

    <div class="lp-proof" aria-label="School highlights">
      @foreach ($proof as [$title, $text])
        <div><b>{{ $title }}</b><span>{{ $text }}</span></div>
      @endforeach
    </div>
  </div>
</section>

{{-- STATS --}}
<div class="lp-stats">
  <div class="lp-wrap">
    @foreach ($stats as [$value, $label])
      @php $countable = ctype_digit((string) $value) && (int) $value < 1000; @endphp
      <div><b @if ($countable) data-count="{{ (int) $value }}" @endif>{{ $value }}</b><span>{{ $label }}</span></div>
    @endforeach
  </div>
</div>

{{-- MARQUEE --}}
<div class="lp-marquee" aria-label="What we offer">
  <div class="lp-marquee-track">
    <ul>@foreach ($exams as $item)<li>{{ $item }}</li>@endforeach</ul>
    <ul aria-hidden="true">@foreach ($exams as $item)<li>{{ $item }}</li>@endforeach</ul>
  </div>
</div>

{{-- ABOUT --}}
<section class="lp-band" id="about">
  <div class="lp-wrap lp-about">
    <figure class="lp-photo" data-reveal>
      <img src="https://i.imgur.com/aD7IcMw.jpeg" alt="The GWISS campus and chapel on inauguration day" loading="lazy" width="900" height="1125">
      <div class="lp-years"><b>30+</b><span>Years of primary excellence</span></div>
      <figcaption><b>Inauguration Day</b>Friday, 4th September 2026. A new chapter begins.</figcaption>
    </figure>
    <div class="lp-prose" data-reveal>
      <h2>{{ $cms('about_title', 'A Divine Mandate, Fulfilled.') }}</h2>
      <p>{{ $cms('about_paragraph_1') }}</p>
      <p>{{ $cms('about_paragraph_2') }}</p>
      <p class="lp-sign">{{ $cms('about_signature', '— The GWISS Family') }}</p>
      <a href="{{ url('/about') }}" class="lp-btn lp-navy">Read our full history</a>
    </div>
  </div>
</section>

{{-- MISSION, VISION, MOTTO --}}
<section class="lp-band lp-mist" id="mvv">
  <div class="lp-wrap">
    <div class="lp-head" data-reveal>
      <h2>Mission, Vision & Motto</h2>
      <p>The three pillars that guide every decision, every lesson, and every life at GWISS.</p>
    </div>
    <div class="lp-compass">
      <article data-reveal><h3>{{ $cms('mvv_mission_title', 'Our Mission') }}</h3><p>{{ $cms('mvv_mission_text') }}</p></article>
      <article data-reveal><h3>{{ $cms('mvv_vision_title', 'Our Vision') }}</h3><p>{{ $cms('mvv_vision_text') }}</p></article>
      <article class="is-motto" data-reveal>
        <img class="lp-crest" src="{{ asset('images/gwiss-logo.png') }}" alt="GWISS school logo" loading="lazy" width="136" height="136" onerror="this.remove()">
        <h3>{{ $cms('mvv_motto_title', 'Our Motto') }}</h3>
        <p>{!! $cms('mvv_motto_text') !!}</p>
      </article>
    </div>
  </div>
</section>

{{-- CORE VALUES: G L I D E --}}
<section class="lp-band lp-glide-sec" id="values">
  <div class="lp-wrap">
    <div class="lp-glide-head" data-reveal>
      <h2>Five values. One word: <em>GLIDE</em></h2>
      <p>Global Citizenship, Leadership, Integrity, Discipline and Excellence. Together they lift every GWISS scholar above the ordinary, in the classroom, the boarding house and beyond.</p>
    </div>

    <div class="lp-glide" id="lpGlide" data-reveal>
      @foreach ($glide as $i => [$letter, $title, $text])
        <article class="lp-gl {{ $i === 0 ? 'is-open' : '' }}">
          <button type="button" class="lp-gl-btn" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="gl-{{ $i }}">
            <span class="lp-gl-letter" aria-hidden="true">{{ $letter }}</span>
            <span class="lp-gl-title">{{ $title }}</span>
          </button>
          <div class="lp-gl-body" id="gl-{{ $i }}" role="region" aria-label="{{ $title }}">
            <p>{{ $text }}</p>
          </div>
        </article>
      @endforeach
    </div>

    <div class="lp-anthem" data-reveal>
      <div>
        <h3>Our School Anthem</h3>
        <p>"On this hallowed grounds, where knowledge blooms, God's Wisdom shines dispelling glooms…"</p>
      </div>
      @if ($anthemAudio)
        <button type="button" class="lp-btn lp-gold" id="lpAnthemBtn">Play anthem</button>
        <audio id="lpAnthem" src="{{ $anthemAudio }}" preload="none"></audio>
      @endif
    </div>
  </div>
</section>

{{-- ACADEMICS --}}
<section class="lp-band lp-mist" id="academics">
  <div class="lp-wrap">
    <div class="lp-head" data-reveal>
      <h2>Rigorous. Relevant. Rooted.</h2>
      <p>Two curricula, one community. A programme that prepares students for WAEC, NECO, JAMB, IGCSE and for life.</p>
    </div>

    <div class="lp-curr">
      @foreach ($curricula as [$kicker, $title, $text])
        <article data-reveal><small>{{ $kicker }}</small><h3>{{ $title }}</h3><p>{{ $text }}</p></article>
      @endforeach
    </div>

    <div class="lp-tracks">
      @foreach ($tracks as [$image, $title, $text, $link, $action])
        <article class="lp-track" data-reveal>
          <img src="{{ $photo($image) }}" alt="" loading="lazy">
          <div><h3>{{ $title }}</h3><p>{{ $text }}</p><a href="{{ $link }}" class="lp-link">{{ $action }}</a></div>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- ADMISSIONS --}}
<section class="lp-band lp-admit" id="admissions">
  <div class="lp-wrap">
    <div class="lp-head" data-reveal>
      <h2>Admissions for the {{ $session }} session</h2>
      <p>Five steps from application to enrolment. We can't wait to welcome you into the GWISS family.</p>
    </div>
    <ol class="lp-steps">
      @foreach ($steps as [$title, $text])
        <li data-reveal><b>{{ $title }}</b><span>{{ $text }}</span></li>
      @endforeach
    </ol>
    <div class="lp-admit-actions" data-reveal>
      <a href="{{ $admissionsUrl }}" class="lp-btn lp-gold">Start your application</a>
      <a href="{{ $formUrl }}" class="lp-btn lp-line" download>{!! $downloadIcon !!} Download admission form</a>
    </div>
    <p class="lp-admit-note" data-reveal>
      Prefer paper? Download the form, fill it in and bring it to the school admissions office. See the full
      <a href="{{ $admissionsUrl }}#requirements">requirements</a>, <a href="{{ $admissionsUrl }}#fees">fees</a> and
      <a href="{{ $admissionsUrl }}#offline">offline application guide</a>.
    </p>
  </div>
</section>

{{-- SCHOOL LIFE --}}
<section class="lp-band" id="life">
  <div class="lp-wrap">
    <div class="lp-head" data-reveal>
      <h2>Moments That Shape Leaders</h2>
      <p>Boarding, sports, academics, faith and friendship in one community. Every day is a chance to grow in wisdom, character and confidence.</p>
    </div>

    <div class="lp-day">
      <div class="lp-day-copy" data-reveal>
        <h3>A Day in the Life of a GWISS Scholar</h3>
        <p>From the quiet morning devotion in the chapel to evening study under the library lights, our scholars move through a rhythm designed to build the whole person: mind, body and spirit. Boarding life at GWISS is structured, warm and intentional.</p>
        <p>Every scholar belongs to a house, every house has a mentor, and every mentor knows each student by name. This is not just schooling. It's family.</p>
        <ul class="lp-tags"><li>Boarding</li><li>Sports</li><li>Clubs</li><li>Faith</li><li>Friendship</li></ul>
      </div>
      <div class="lp-video" data-video-id="T8elFJbDS3o" data-reveal>
        <button type="button" class="lp-poster" aria-label="Play the GWISS life video">
          <img src="https://i.imgur.com/7yqHKZI.jpeg" alt="" loading="lazy">
          <span class="lp-play"><span><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></span> Life at God's Wisdom</span>
        </button>
      </div>
    </div>

    <div class="lp-rail-head">
      <h3>Beyond the classroom</h3>
      <div class="lp-arrows">
        <button type="button" class="lp-arrow" id="lpPrev" aria-label="Show previous activities"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg></button>
        <button type="button" class="lp-arrow" id="lpNext" aria-label="Show more activities"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button>
      </div>
    </div>
    <div class="lp-rail" id="lpRail" tabindex="0" role="region" aria-label="School activities">
      @foreach ($pillars as [$image, $title, $text, $facts])
        <article class="lp-pillar">
          <img src="{{ $photo($image) }}" alt="" loading="lazy">
          <div>
            <h3>{{ $title }}</h3>
            <p>{{ $text }}</p>
            <dl>
              @foreach ($facts as $term => $detail)
                <span><dt>{{ $term }}</dt><dd>{{ $detail }}</dd></span>
              @endforeach
            </dl>
          </div>
        </article>
      @endforeach
    </div>

    <div class="lp-week" data-reveal>
      <h3>The weekly rhythm</h3>
      <p>A predictable, purposeful structure that gives every scholar stability and room to grow.</p>
      <ol id="lpWeek">
        @foreach ($week as [$day, $activities, $focus])
          <li><b>{{ $day }}</b><span>{{ $activities }}</span><em>{{ $focus }}</em></li>
        @endforeach
      </ol>
    </div>
  </div>
</section>

{{-- GALLERY --}}
<section class="lp-band lp-mist" id="gallery">
  <div class="lp-wrap">
    <div class="lp-head" data-reveal>
      <h2>Glimpses of GWISS</h2>
      <p>Chapel, classrooms, dormitories, sports fields and celebrations. Select a photo to see it larger.</p>
    </div>
    <div class="lp-gallery">
      @foreach ($gallery as [$image, $caption])
        <button type="button" class="lp-shot" data-reveal data-full="{{ $photo($image, 1600) }}" data-caption="{{ $caption }}">
          <img src="{{ $photo($image, 900) }}" alt="" loading="lazy"><span>{{ $caption }}</span>
        </button>
      @endforeach
    </div>
  </div>

  <dialog class="lp-box" id="lpBox" aria-label="Photo viewer">
    <img id="lpBoxImg" src="data:," alt="">
    <div class="lp-box-bar">
      <b id="lpBoxCap" aria-live="polite"></b>
      <div class="lp-arrows">
        <button type="button" class="lp-btn lp-line" data-step="-1">Previous</button>
        <button type="button" class="lp-btn lp-line" data-step="1">Next</button>
        <button type="button" class="lp-btn lp-gold" id="lpBoxClose">Close</button>
      </div>
    </div>
  </dialog>
</section>

{{-- NEWS --}}
<section class="lp-band" id="news">
  <div class="lp-wrap">
    <div class="lp-head" data-reveal>
      <h2>From the GWISS Community</h2>
      <p>Announcements, milestones and moments that matter, straight from the heart of our school.</p>
    </div>
    <div class="lp-ticker" tabindex="0">
      <b>Upcoming</b>
      <div class="lp-track-line">
        <p>{{ implode('   •   ', $tickerText) }}</p>
        <p aria-hidden="true">{{ implode('   •   ', $tickerText) }}</p>
      </div>
    </div>
    <div class="lp-news">
      @foreach ($news as [$image, $category, $date, $title, $excerpt, $byline, $link, $action])
        <article class="lp-story" data-reveal>
          <img src="{{ $photo($image, 1000) }}" alt="" loading="lazy">
          <div class="lp-story-body">
            <div class="lp-meta"><b>{{ $category }}</b><span>{{ $date }}</span></div>
            <h3>{{ $title }}</h3>
            <p class="lp-excerpt">{{ $excerpt }}</p>
            <span class="lp-by">{{ $byline }}</span>
            <a href="{{ $link }}" class="lp-link">{{ $action }}</a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- PORTALS --}}
<section class="lp-band lp-dark" id="portals">
  <div class="lp-wrap">
    <div class="lp-head" data-reveal>
      <h2>One Platform. Every Role.</h2>
      <p>Secure, role-based access for the entire school community, powered by TEKTAWA LIMITED.</p>
    </div>
    <div class="lp-portals">
      @foreach ($portals as [$title, $text, $routeName, $icon])
        <a class="lp-portal" data-reveal href="{{ $has($routeName) ? route($routeName) : ($has('login') ? route('login') : url('/login')) }}">
          <svg class="lp-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg>
          <span><b>{{ $title }}</b><small>{{ $text }}</small></span>
          <svg class="lp-icon" viewBox="0 0 24 24" aria-hidden="true" style="width:24px;height:24px"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      @endforeach
    </div>
  </div>
</section>

{{-- FAQ --}}
<section class="lp-band" id="faq">
  <div class="lp-wrap">
    <div class="lp-head" data-reveal>
      <h2>Questions Parents Ask</h2>
      <p>Quick answers about admissions, boarding and exams. Can't find yours? Send us a message below.</p>
    </div>
    <div class="lp-faq">
      @foreach ($faqs as [$question, $answer])
        <details data-reveal>
          <summary>{{ $question }}</summary>
          <p>{{ $answer }}@if (str_contains($question, 'offline')) <a href="{{ $formUrl }}" download>Download the form</a>.@endif</p>
        </details>
      @endforeach
    </div>
  </div>
</section>

{{-- CONTACT --}}
<section class="lp-band lp-mist" id="contact">
  <div class="lp-wrap lp-contact">
    <div data-reveal>
      <h2>We'd Love to Hear From You</h2>
      <p>Whether you're a parent, a prospective scholar or a partner, our doors are open.</p>
      <dl class="lp-info">
        @foreach ($contact as $term => $detail)
          <div>
            <dt>{{ $term }}</dt>
            <dd>
              @if ($term === 'Phone')
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $detail) }}">{{ $detail }}</a>
              @elseif ($term === 'Email')
                <a href="mailto:{{ $detail }}">{{ $detail }}</a>
              @else
                {{ $detail }}
              @endif
            </dd>
          </div>
        @endforeach
      </dl>
    </div>

    {{-- Posts to the "contact.send" route if you have one; otherwise opens the visitor's email app. --}}
    <form class="lp-form" id="lpForm" data-reveal data-email="{{ $email }}"
          @if ($has('contact.send')) method="POST" action="{{ route('contact.send') }}" @endif>
      @if ($has('contact.send'))
        @csrf
      @endif
      @if ($errors->any())
        <div class="lp-full lp-alert" role="alert">{{ $errors->first() }}</div>
      @endif
      <div><label for="f-name">Full name</label><input id="f-name" name="name" type="text" autocomplete="name" value="{{ old('name') }}" required></div>
      <div><label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required></div>
      <div><label for="f-phone">Phone (optional)</label><input id="f-phone" name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}"></div>
      <div><label for="f-sub">Subject</label><select id="f-sub" name="subject"><option>Admissions Enquiry</option><option>Fees & Payments</option><option>General</option></select></div>
      <div class="lp-full"><label for="f-msg">Message</label><textarea id="f-msg" name="message" required>{{ old('message') }}</textarea></div>
      <div class="lp-full">
        <button class="lp-btn lp-navy" type="submit" style="width:100%">Send message</button>
        <p id="lpFormNote" role="status">{{ session('ok') }}</p>
      </div>
    </form>
  </div>
</section>

</div>

<script>
(function () {
  var root = document.querySelector('.landing');
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasIO = 'IntersectionObserver' in window;

  /* Announcement bar (hidden for the rest of the visit once dismissed) */
  var announce = document.getElementById('lpAnnounce');
  try { if (!sessionStorage.getItem('gwissAnnounce')) announce.hidden = false; } catch (e) { announce.hidden = false; }
  document.getElementById('lpAnnounceClose').addEventListener('click', function () {
    announce.hidden = true;
    try { sessionStorage.setItem('gwissAnnounce', '1'); } catch (e) {}
  });
  var pauseButton = document.getElementById('lpAnnouncePause');
  pauseButton.addEventListener('click', function () {
    var paused = announce.classList.toggle('is-paused');
    pauseButton.setAttribute('aria-pressed', paused ? 'true' : 'false');
    pauseButton.setAttribute('aria-label', paused ? 'Resume announcements' : 'Pause announcements');
  });

  /* Scroll reveal, with a small stagger between siblings */
  var reveals = [].slice.call(root.querySelectorAll('[data-reveal]'));
  var seen = new Map();
  reveals.forEach(function (el) {
    var n = seen.get(el.parentElement) || 0;
    el.style.setProperty('--d', Math.min(n, 5) * 80 + 'ms');
    seen.set(el.parentElement, n + 1);
  });
  if (hasIO && !reduced) {
    var revealIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { entry.target.classList.add('is-in'); revealIO.unobserve(entry.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    reveals.forEach(function (el) { revealIO.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* Count-up numbers */
  var counters = [].slice.call(root.querySelectorAll('[data-count]'));
  function runCounter(el) {
    var target = Number(el.dataset.count), start = null, duration = 1400;
    function tick(ts) {
      if (start === null) start = ts;
      var p = Math.min((ts - start) / duration, 1);
      el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }
  if (hasIO && !reduced) {
    var countIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { runCounter(entry.target); countIO.unobserve(entry.target); }
      });
    }, { threshold: 0.6 });
    counters.forEach(function (el) { el.textContent = '0'; countIO.observe(el); });
  }

  /* Hero spotlight follows the pointer */
  var hero = document.getElementById('hero');
  if (!reduced && window.matchMedia('(hover: hover)').matches) {
    hero.addEventListener('pointermove', function (event) {
      var rect = hero.getBoundingClientRect();
      hero.style.setProperty('--mx', (event.clientX - rect.left) + 'px');
      hero.style.setProperty('--my', (event.clientY - rect.top) + 'px');
    });
  }

  /* Progress bar, back to top and mobile CTA */
  var progress = document.getElementById('lpProgress');
  var topButton = document.getElementById('lpTop');
  var cta = document.getElementById('lpCta');
  var ctaBlocked = false, ticking = false;
  function onScroll() {
    var max = document.documentElement.scrollHeight - window.innerHeight;
    progress.style.transform = 'scaleX(' + (max > 0 ? Math.min(window.scrollY / max, 1) : 0) + ')';
    topButton.classList.toggle('show', window.scrollY > 900);
    cta.classList.toggle('show', window.scrollY > hero.offsetHeight * 0.8 && !ctaBlocked);
    ticking = false;
  }
  window.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
  }, { passive: true });
  window.addEventListener('resize', onScroll);
  topButton.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' }); });
  onScroll();

  /* Hide the mobile CTA while the admissions or contact sections are on screen */
  if (hasIO) {
    var blockers = {};
    var ctaIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) { blockers[entry.target.id] = entry.isIntersecting; });
      ctaBlocked = Object.keys(blockers).some(function (key) { return blockers[key]; });
      onScroll();
    });
    ['admissions', 'contact'].forEach(function (id) { var el = document.getElementById(id); if (el) ctaIO.observe(el); });
  }

  /* Section dots (scroll spy) */
  var dotLinks = [].slice.call(document.querySelectorAll('#lpDots a'));
  if (hasIO) {
    var spyIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        dotLinks.forEach(function (link) {
          if (link.dataset.target === entry.target.id) link.setAttribute('aria-current', 'true');
          else link.removeAttribute('aria-current');
        });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    dotLinks.forEach(function (link) { var el = document.getElementById(link.dataset.target); if (el) spyIO.observe(el); });
  }

  /* Videos: the YouTube player loads only after a click */
  root.querySelectorAll('.lp-video').forEach(function (box) {
    var poster = box.querySelector('.lp-poster');
    poster.addEventListener('click', function () {
      var frame = document.createElement('iframe');
      frame.src = 'https://www.youtube-nocookie.com/embed/' + box.dataset.videoId + '?autoplay=1&rel=0&playsinline=1';
      frame.title = "God's Wisdom International Secondary School video";
      frame.allow = 'autoplay; encrypted-media; picture-in-picture; web-share';
      frame.allowFullscreen = true;
      box.replaceChild(frame, poster);
    });
  });

  /* GLIDE values: click, tap or hover to open one panel at a time */
  var panels = [].slice.call(root.querySelectorAll('.lp-gl'));
  function openPanel(panel) {
    panels.forEach(function (item) {
      var open = item === panel;
      item.classList.toggle('is-open', open);
      item.querySelector('.lp-gl-btn').setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  var hoverable = window.matchMedia('(hover: hover) and (min-width: 1001px)');
  panels.forEach(function (panel) {
    panel.querySelector('.lp-gl-btn').addEventListener('click', function () { openPanel(panel); });
    panel.addEventListener('mouseenter', function () { if (hoverable.matches) openPanel(panel); });
  });

  /* Anthem (only present when an audio file has been set) */
  var anthem = document.getElementById('lpAnthem');
  if (anthem) {
    var anthemButton = document.getElementById('lpAnthemBtn');
    anthemButton.addEventListener('click', function () { anthem.paused ? anthem.play() : anthem.pause(); });
    anthem.addEventListener('play', function () { anthemButton.textContent = 'Pause anthem'; });
    anthem.addEventListener('pause', function () { anthemButton.textContent = 'Play anthem'; });
  }

  /* Activities slider */
  var rail = document.getElementById('lpRail');
  var prev = document.getElementById('lpPrev');
  var next = document.getElementById('lpNext');
  function arrows() {
    prev.disabled = rail.scrollLeft <= 2;
    next.disabled = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 2;
  }
  function slide(direction) {
    var card = rail.firstElementChild;
    rail.scrollBy({ left: direction * (card.offsetWidth + 24), behavior: reduced ? 'auto' : 'smooth' });
  }
  prev.addEventListener('click', function () { slide(-1); });
  next.addEventListener('click', function () { slide(1); });
  rail.addEventListener('scroll', arrows, { passive: true });
  window.addEventListener('resize', arrows);
  arrows();

  /* Highlight today in the weekly rhythm (Monday to Friday) */
  var today = new Date().getDay();
  var weekItems = document.querySelectorAll('#lpWeek li');
  if (today >= 1 && today <= 5 && weekItems[today - 1]) weekItems[today - 1].classList.add('is-today');

  /* Photo viewer */
  var box = document.getElementById('lpBox');
  var shots = root.querySelectorAll('.lp-shot');
  var current = 0;
  function showShot(index) {
    current = (index + shots.length) % shots.length;
    var shot = shots[current];
    var image = document.getElementById('lpBoxImg');
    image.src = shot.dataset.full;
    image.alt = shot.dataset.caption;
    document.getElementById('lpBoxCap').textContent = shot.dataset.caption;
  }
  shots.forEach(function (shot, index) {
    shot.addEventListener('click', function () { showShot(index); box.showModal(); });
  });
  box.querySelectorAll('[data-step]').forEach(function (button) {
    button.addEventListener('click', function () { showShot(current + Number(button.dataset.step)); });
  });
  document.getElementById('lpBoxClose').addEventListener('click', function () { box.close(); });
  box.addEventListener('click', function (event) { if (event.target === box) box.close(); });
  box.addEventListener('keydown', function (event) {
    if (event.key === 'ArrowRight') showShot(current + 1);
    if (event.key === 'ArrowLeft') showShot(current - 1);
  });

  /* Contact form without a server route: prepare an email instead */
  var form = document.getElementById('lpForm');
  form.addEventListener('submit', function (event) {
    if (form.hasAttribute('action')) return;
    event.preventDefault();
    var data = new FormData(form);
    var body = data.get('message') + '\n\nName: ' + data.get('name') + '\nEmail: ' + data.get('email') + '\nPhone: ' + (data.get('phone') || '-');
    window.location.href = 'mailto:' + form.dataset.email + '?subject=' + encodeURIComponent(data.get('subject')) + '&body=' + encodeURIComponent(body);
    document.getElementById('lpFormNote').textContent = 'Your message is not sent yet. Send it from the email app that opens, or write to ' + form.dataset.email + '.';
  });
})();
</script>
@endsection