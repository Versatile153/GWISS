@extends('layouts.app')

@section('title', 'God\'s Wisdom International Secondary School — Where Excellence Meets Character')
@section('meta_description', 'God\'s Wisdom International Secondary School, Ozubulu. Nurturing visionary leaders of hope — equipped with academic excellence, moral rectitude and global competence. In God we trust.')

@push('styles')
<style>
/* ============================================================
   LANDING PAGE — GWISS v5
   Signature: concentric arches (a chapel window) behind the video.
   ============================================================ */
.landing{
  --navy:#0A1F44; --night:#061530; --gold:#D4AF37; --gold-light:#F0D77A; --gold-deep:#7D600F;
  --crimson:#9B2033; --mist:#F3F5F9; --white:#fff; --muted:#4D5772; --line:#DDE1EA;
  --head:'Cormorant Garamond',Georgia,serif; --body:'Inter',system-ui,-apple-system,sans-serif; --script:'Great Vibes',cursive;
  --r-s:12px; --r-l:24px;
  --gutter:clamp(20px,4vw,40px);
  --space:clamp(72px,9vw,128px);
  background:var(--white); color:var(--navy); font-family:var(--body); font-size:1rem; line-height:1.7;
  -webkit-font-smoothing:antialiased; overflow-x:clip;
}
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

/* Section heading: title left, summary right */
.lp-head{ display:grid; grid-template-columns:minmax(0,1.2fr) minmax(0,1fr); gap:24px 64px; align-items:end; margin-bottom:clamp(36px,5vw,56px); }
.lp-head p{ color:var(--muted); max-width:52ch; }
.lp-dark .lp-head p{ color:#C3CCE0; }

/* Buttons */
.lp-btn{ display:inline-flex; align-items:center; justify-content:center; gap:10px; min-height:52px; padding:12px 28px; border-radius:99px; border:1.5px solid transparent; font:600 .95rem/1.2 var(--body); text-decoration:none; cursor:pointer; transition:background-color .2s,color .2s,border-color .2s; }
.landing .lp-gold{ background:var(--gold); color:var(--night); }
.landing .lp-gold:hover{ background:var(--gold-light); }
.landing .lp-navy{ background:var(--navy); color:var(--white); }
.landing .lp-navy:hover{ background:var(--crimson); }
.landing .lp-line{ border-color:rgba(255,255,255,.4); color:var(--white); }
.landing .lp-line:hover{ background:var(--white); color:var(--navy); }
.landing .lp-link{ font-weight:600; color:var(--navy); text-decoration:underline; text-decoration-color:var(--gold); text-decoration-thickness:2px; text-underline-offset:6px; }
.landing .lp-link:hover{ color:var(--crimson); }

/* ---------- HERO ---------- */
.lp-hero{ position:relative; isolation:isolate; overflow:hidden; background:var(--night); color:var(--white); padding-top:clamp(56px,8vw,104px); }
.lp-hero h1{ font-size:clamp(3.1rem,8.6vw,7.4rem); line-height:.98; max-width:17ch; letter-spacing:-.03em; }
.lp-place{ color:var(--gold-light); font-weight:500; margin-top:22px !important; }
.lp-hero-grid{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,7fr); gap:clamp(36px,6vw,80px); align-items:center; margin-top:clamp(36px,5vw,72px); padding-bottom:clamp(48px,6vw,80px); }
.lp-lead{ font-size:1.1rem; color:#D3DAEA; max-width:48ch; }
.lp-actions{ display:flex; flex-wrap:wrap; gap:12px; margin-top:28px; }
.lp-motto{ font-family:var(--script); font-size:1.9rem; color:var(--gold-light); margin-top:24px !important; }
.lp-stage{ position:relative; }
.lp-arches{ position:absolute; z-index:-1; left:50%; bottom:50%; width:72%; aspect-ratio:1/1; transform:translateX(-50%); pointer-events:none; }
.lp-arches i{ position:absolute; bottom:0; left:50%; transform:translateX(-50%); border:1px solid rgba(212,175,55,.55); border-bottom:0; border-radius:999px 999px 0 0; animation:lp-rise 1.1s cubic-bezier(.16,1,.3,1) both; }
.lp-arches i:nth-child(1){ width:58%; height:68%; background:linear-gradient(rgba(212,175,55,.24),transparent 70%); }
.lp-arches i:nth-child(2){ width:76%; height:82%; opacity:.6; animation-delay:.12s; }
.lp-arches i:nth-child(3){ width:94%; height:96%; opacity:.3; animation-delay:.24s; }
@keyframes lp-rise{ from{ clip-path:inset(100% 0 0 0); } to{ clip-path:inset(0); } }

/* Video player */
.lp-video{ position:relative; aspect-ratio:16/9; border-radius:var(--r-l); overflow:hidden; background:var(--navy); box-shadow:0 40px 80px -36px rgba(0,0,0,.8); }
.lp-video iframe,.lp-poster{ position:absolute; inset:0; width:100%; height:100%; border:0; }
.lp-poster{ padding:0; background:none; cursor:pointer; color:var(--white); text-align:left; }
.lp-poster img{ width:100%; height:100%; object-fit:cover; }
.lp-poster::after{ content:''; position:absolute; inset:0; background:linear-gradient(transparent 45%,rgba(6,21,48,.85)); }
.lp-play{ position:absolute; z-index:1; left:20px; bottom:20px; display:flex; align-items:center; gap:14px; font:600 1rem var(--body); }
.lp-play span{ display:grid; place-items:center; width:60px; height:60px; border-radius:50%; background:var(--gold); color:var(--night); transition:transform .25s; }
.lp-poster:hover .lp-play span{ transform:scale(1.08); }
.lp-play svg{ width:24px; height:24px; margin-left:3px; }

.lp-proof{ display:grid; grid-template-columns:repeat(3,1fr); border-top:1px solid rgba(255,255,255,.14); }
.lp-proof div{ padding:22px 24px 26px 0; }
.lp-proof div + div{ padding-left:24px; border-left:1px solid rgba(255,255,255,.14); }
.lp-proof b{ display:block; font:700 1.7rem/1.2 var(--head); }
.lp-proof span{ font-size:.86rem; color:#AEB9D2; }

/* ---------- STATS ---------- */
.lp-stats{ background:var(--gold); color:var(--night); }
.lp-stats .lp-wrap{ display:grid; grid-template-columns:repeat(4,1fr); padding-block:30px; gap:20px; }
.lp-stats div{ display:flex; align-items:center; gap:14px; }
.lp-stats b{ font:700 3rem/1 var(--head); }
.lp-stats span{ font-size:.9rem; font-weight:600; line-height:1.35; }

/* ---------- ABOUT ---------- */
.lp-about{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,6fr); gap:clamp(48px,7vw,104px); align-items:center; }
.lp-photo{ position:relative; }
.lp-photo > img{ width:100%; height:auto; aspect-ratio:4/5; object-fit:cover; border-radius:999px 999px var(--r-l) var(--r-l); }
.lp-photo figcaption{ margin-top:16px; font-size:.9rem; color:var(--muted); }
.lp-photo figcaption b{ display:block; color:var(--navy); font:700 1.3rem var(--head); }
.lp-years{ position:absolute; right:-20px; bottom:112px; width:150px; padding:18px; background:var(--navy); color:var(--white); border-radius:var(--r-s); border-bottom:5px solid var(--gold); }
.lp-years b{ display:block; font:700 2.8rem/1 var(--head); color:var(--gold-light); }
.lp-years span{ font-size:.82rem; line-height:1.4; display:block; margin-top:6px; }
.lp-prose h2{ margin-bottom:28px; }
.lp-prose p{ color:var(--muted); max-width:60ch; margin-bottom:18px; }
.lp-prose .lp-sign{ font-family:var(--script); font-size:2rem; color:var(--crimson); margin-bottom:28px; }

/* ---------- COMPASS ---------- */
.lp-compass{ display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr) minmax(0,1.15fr); gap:20px; }
.lp-compass article{ background:var(--white); border-radius:var(--r-l); padding:clamp(28px,3.4vw,44px); display:flex; flex-direction:column; gap:16px; }
.lp-compass p{ color:var(--muted); }
.lp-compass .is-motto{ background:var(--navy); color:var(--white); align-items:center; text-align:center; justify-content:center; }
.lp-compass .is-motto p{ color:var(--gold-light); font:600 clamp(1.7rem,2.6vw,2.3rem)/1.3 var(--head); }
.lp-crest{ width:104px; height:104px; object-fit:contain; background:var(--white); border-radius:50%; padding:8px; }

/* ---------- VALUES ---------- */
.lp-values{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,7fr); gap:clamp(40px,7vw,96px); align-items:start; }
.lp-values-intro{ position:sticky; top:calc(var(--nav-h,80px) + 24px); }
.lp-values-intro > p{ color:var(--muted); margin-top:18px; }
.lp-value-list{ list-style:none; margin:0; padding:0; border-top:2px solid var(--navy); }
.lp-value-list li{ display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1.2fr); gap:8px 32px; align-items:baseline; padding:28px 0; border-bottom:1px solid var(--line); }
.lp-value-list p{ color:var(--muted); }
.lp-anthem{ margin-top:32px; padding:28px; border-radius:var(--r-l); background:var(--crimson); color:var(--white); }
.lp-anthem h3{ margin-bottom:10px; }
.lp-anthem p{ font:italic 500 1.25rem/1.55 var(--head); }
.lp-anthem button{ margin-top:18px; }

/* ---------- ACADEMICS ---------- */
.lp-tracks{ display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
.lp-track{ display:flex; flex-direction:column; background:var(--white); border-radius:var(--r-l); overflow:hidden; }
.lp-track img{ width:100%; aspect-ratio:3/2; object-fit:cover; }
.lp-track div{ display:flex; flex-direction:column; align-items:flex-start; gap:12px; padding:28px; flex:1; }
.lp-track p{ color:var(--muted); flex:1; }

/* ---------- ADMISSIONS ---------- */
.landing .lp-admit .lp-head p{ color:#C3CCE0; }
.lp-admit{ color:var(--white); background:linear-gradient(rgba(6,21,48,.93),rgba(6,21,48,.88)),url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1920&q=80') center/cover; }
.lp-steps{ list-style:none; margin:0 0 48px; padding:0; display:grid; grid-template-columns:repeat(5,1fr); counter-reset:step; }
.lp-steps li{ position:relative; counter-increment:step; padding-right:20px; }
.lp-steps li::before{ content:counter(step); position:relative; z-index:1; display:grid; place-items:center; width:52px; height:52px; margin-bottom:20px; border-radius:50%; background:var(--night); border:2px solid var(--gold); color:var(--gold-light); font:700 1.5rem var(--head); }
.lp-steps li:not(:last-child)::after{ content:''; position:absolute; top:25px; left:52px; right:0; height:2px; background:rgba(212,175,55,.45); }
.lp-steps b{ display:block; font-size:1.05rem; }
.lp-steps span{ font-size:.9rem; color:#B7C1D8; }

/* ---------- LIFE ---------- */
.lp-day{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,6fr); gap:24px; margin-bottom:56px; }
.lp-day-copy{ background:var(--navy); color:var(--white); border-radius:var(--r-l); padding:clamp(28px,4vw,48px); display:flex; flex-direction:column; gap:18px; justify-content:center; }
.lp-day-copy p{ color:#D3DAEA; }
.lp-tags{ list-style:none; display:flex; flex-wrap:wrap; gap:8px; margin:0; padding:0; }
.lp-tags li{ border:1px solid rgba(212,175,55,.55); color:var(--gold-light); border-radius:99px; padding:4px 14px; font-size:.85rem; }
.lp-day .lp-video{ aspect-ratio:auto; min-height:360px; box-shadow:none; }

.lp-rail-head{ display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:20px; }
.lp-arrows{ display:flex; gap:10px; }
.lp-arrow{ display:grid; place-items:center; width:48px; height:48px; border-radius:50%; border:1.5px solid var(--navy); background:var(--white); color:var(--navy); cursor:pointer; }
.lp-arrow:hover:not(:disabled){ background:var(--navy); color:var(--white); }
.lp-arrow:disabled{ opacity:.3; cursor:default; }
.lp-arrow svg,.lp-icon{ width:22px; height:22px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
.lp-rail{ display:grid; grid-auto-flow:column; grid-auto-columns:calc((100% - 48px) / 3); gap:24px; overflow-x:auto; scroll-snap-type:x mandatory; padding-bottom:14px; scrollbar-width:thin; }
.lp-pillar{ scroll-snap-align:start; display:flex; flex-direction:column; border:1px solid var(--line); border-radius:var(--r-l); overflow:hidden; }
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
.lp-week b{ background:var(--navy); color:var(--white); font:700 1.3rem var(--head); padding:12px 18px; }
.lp-week span{ padding:18px; font-size:.9rem; color:var(--muted); flex:1; }
.lp-week em{ margin:0 18px 18px; padding-top:10px; border-top:3px solid var(--gold); font-style:normal; font-weight:700; font-size:.88rem; }

/* ---------- GALLERY ---------- */
.lp-gallery{ display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); grid-auto-rows:clamp(150px,19vw,230px); grid-auto-flow:dense; gap:14px; }
.lp-shot{ position:relative; border:0; padding:0; border-radius:var(--r-s); overflow:hidden; background:var(--navy); color:var(--white); cursor:zoom-in; }
.lp-shot:nth-child(1){ grid-column:span 2; grid-row:span 2; }
.lp-shot:nth-child(2){ grid-row:span 2; }
.lp-shot:nth-child(5){ grid-column:span 2; }
.lp-shot img{ width:100%; height:100%; object-fit:cover; transition:transform .5s; }
.lp-shot:hover img{ transform:scale(1.05); }
.lp-shot span{ position:absolute; inset:auto 0 0; padding:36px 16px 12px; text-align:left; font:600 1.2rem var(--head); background:linear-gradient(transparent,rgba(6,21,48,.85)); }
.lp-box{ width:min(1000px,94vw); max-height:94vh; padding:0; border:0; border-radius:var(--r-s); background:var(--night); color:var(--white); }
.lp-box::backdrop{ background:rgba(3,8,20,.88); }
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
.lp-story{ display:flex; flex-direction:column; border:1px solid var(--line); border-radius:var(--r-l); overflow:hidden; }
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
.landing .lp-portal{ display:grid; grid-template-columns:auto 1fr auto; gap:20px; align-items:center; padding:28px; border:1px solid rgba(255,255,255,.16); border-radius:var(--r-l); text-decoration:none; color:var(--white); transition:background-color .2s,color .2s; }
.landing .lp-portal:hover{ background:var(--gold); color:var(--night); }
.lp-portal .lp-icon{ width:36px; height:36px; }
.lp-portal b{ display:block; font:700 1.6rem/1.2 var(--head); }
.lp-portal small{ font-size:.9rem; opacity:.8; }

/* ---------- CONTACT ---------- */
.lp-contact{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,6fr); gap:clamp(40px,6vw,88px); align-items:start; }
.lp-contact h2{ margin-bottom:18px; }
.lp-contact > div > p{ color:var(--muted); margin-bottom:28px; }
.lp-info{ margin:0; }
.lp-info div{ padding:18px 0; border-top:1px solid var(--line); }
.lp-info dt{ font-weight:700; }
.lp-info dd{ margin:2px 0 0; color:var(--muted); overflow-wrap:anywhere; }
.lp-form{ display:grid; grid-template-columns:1fr 1fr; gap:18px; padding:clamp(24px,4vw,44px); background:var(--white); border-radius:var(--r-l); border-top:6px solid var(--gold); }
.lp-form label{ display:block; font-weight:600; font-size:.9rem; margin-bottom:6px; }
.lp-form input,.lp-form select,.lp-form textarea{ width:100%; padding:13px 15px; border:1.5px solid var(--line); border-radius:var(--r-s); font:inherit; color:var(--navy); background:var(--white); }
.lp-form input:focus,.lp-form select:focus,.lp-form textarea:focus{ outline:none; border-color:var(--navy); box-shadow:0 0 0 4px rgba(212,175,55,.35); }
.lp-form textarea{ min-height:130px; resize:vertical; }
.lp-full{ grid-column:1/-1; }

/* ---------- RESPONSIVE ---------- */
@media (max-width:1000px){
  .lp-head,.lp-hero-grid,.lp-about,.lp-values,.lp-day,.lp-contact{ grid-template-columns:minmax(0,1fr); }
  .lp-values-intro{ position:static; }
  .lp-arches{ display:none; }
  .lp-photo{ max-width:500px; width:100%; margin-inline:auto; }
  .lp-compass{ grid-template-columns:minmax(0,1fr) minmax(0,1fr); }
  .lp-compass .is-motto{ grid-column:1/-1; }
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
@media (max-width:640px){
  .lp-actions .lp-btn{ width:100%; }
  .lp-proof{ grid-template-columns:1fr; }
  .lp-proof div,.lp-proof div + div{ padding:14px 0; border-left:0; }
  .lp-proof div + div{ border-top:1px solid rgba(255,255,255,.14); }
  .lp-stats .lp-wrap{ grid-template-columns:1fr 1fr; }
  .lp-stats div{ flex-direction:column; align-items:flex-start; gap:4px; }
  .lp-years{ right:0; }
  .lp-compass,.lp-portals,.lp-form{ grid-template-columns:1fr; }
  .lp-value-list li{ grid-template-columns:minmax(0,1fr); }
  .lp-track{ flex-direction:column; }
  .lp-track img{ width:100%; aspect-ratio:16/9; }
  .lp-day .lp-video{ min-height:0; aspect-ratio:4/3; }
  .lp-rail{ grid-auto-columns:86%; }
  .lp-gallery{ grid-template-columns:1fr 1fr; grid-auto-rows:150px; }
  .lp-shot:nth-child(2){ grid-row:span 1; }
  .lp-shot:nth-child(7){ grid-column:span 2; }
  .lp-story:not(:first-child){ display:flex; }
  .lp-story:not(:first-child) > img{ height:auto; min-height:0; aspect-ratio:16/9; }
}
@media (prefers-reduced-motion:reduce){
  .landing *{ animation:none !important; transition:none !important; scroll-behavior:auto !important; }
  .lp-track-line{ white-space:normal; }
  .lp-track-line p[aria-hidden]{ display:none; }
}
</style>
@endpush

@section('content')
@php
    $cms = fn (string $key, ...$default) => \App\Models\PageContent::get('home', $key, ...$default);
    $has = fn (string $name) => \Illuminate\Support\Facades\Route::has($name);
    $photo = fn (string $id, int $width = 800) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$width}&q=80";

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

    $values = [
        ['Excellence', 'Pursuing the highest standards in learning, innovation and personal growth.'],
        ['Integrity', 'Upholding honesty, accountability and moral courage in all endeavours.'],
        ['Discipline', 'Cultivating self-mastery, resilience and a commitment to continuous improvement.'],
        ['Leadership', 'Inspiring service, vision and responsibility in a dynamic world.'],
        ['Global Citizenship', 'Embracing diversity, cultural awareness and sustainable impact.'],
    ];

    // Optional: add an "anthem_audio" content item holding an audio file URL.
    $anthemAudio = $cms('anthem_audio', '');

    $tracks = [
        ['1497633762265-9d179a990aa6', 'Junior Secondary', 'JSS 1–3: a broad foundation across sciences, arts, languages, and character formation.', url('/#admissions'), 'Explore JSS'],
        ['1532094349884-543bc11b234d', 'Senior Secondary', 'Science, Arts and Commercial tracks with expert teachers and modern labs.', url('/#admissions'), 'Explore SSS'],
        ['1606761568499-6d2451b23c66', 'CBT & Exams', 'Online timed practice for WAEC, NECO and JAMB, with instant analytics.', url('/#portals'), 'Practise now'],
    ];

    $steps = [
        ['Apply Online', 'Complete the form'],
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

    $ticker = [
        '2026/2027 Entrance Examination registration now open. Apply online today.',
        'Digital Library launch: e-books, past questions and study guides.',
        'Inter-house Sports Competition, Term 2. Watch this space.',
        "Founders' Day Chapel Service, Sunday, 4th October.",
        'Cultural Day Showcase: save the date.',
    ];

    $news = [
        ['1541339907198-e08756dedf3f', 'Milestone', 'September 2026', 'Secondary Arm Formally Inaugurated in Grand Ceremony', 'In a service chaired by Pastor Ifeanyi Nnaji of Dunamis Gospel Centre, Abuja, and featuring an inaugural lecture by Prof. Chika N. Oguonu (UNN), GWISS formally opened its secondary wing, a milestone thirty years in the making.', 'Office of the Principal, 4 min read', url('/about') . '#story', 'Read full story'],
        ['1606761568499-6d2451b23c66', 'Admissions', 'January 2027', '2026/2027 Entrance Examination Opens for JSS 1 and Transfer Candidates', 'Online CBT registration is now open. Entrance exams will hold on scheduled Saturdays in the school ICT centre. Parents may apply from home and track their child\'s admission status in real time.', 'Admissions Office, 3 min read', '#admissions', 'Apply now'],
        ['1521587760476-6c12a4b040da', 'Academics', 'February 2027', 'Digital Library Goes Live: E-books, Past Questions & Study Guides', 'The GWISS Digital Library is now accessible to every enrolled scholar. Curated resources, including WAEC, NECO and JAMB past questions, are available from any device.', 'Library & ICT, 2 min read', '#portals', 'Access the library'],
    ];

    $portals = [
        ['Student Portal', 'Results, timetable, assignments', 'portal.student.dashboard', 'M3 9l9-5 9 5-9 5zM7 12v4c3 2 7 2 10 0v-4'],
        ['Parent Portal', 'Fees, results, communication', 'portal.parent.dashboard', 'M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM3 20c0-4 2.5-6 6-6s6 2 6 6M17 11a2.5 2.5 0 1 0 0-5M17 14c2.5 0 4 2 4 5'],
        ['Staff Portal', 'Score entry, lesson plans', 'portal.staff.dashboard', 'M5 4h13v16H7a2 2 0 0 1-2-2zM5 18a2 2 0 0 1 2-2h11M9 8h5'],
        ['Admin', 'Records, finance, analytics', 'portal.admin.dashboard', 'M4 20V10M10 20V4M16 20v-7M22 20H2'],
    ];

    $email = $cms('contact_email', 'info@gwiss.edu.ng');
    $phone = $cms('contact_phone', '+234 000 000 0000');
    $contact = [
        'Address' => $cms('contact_address', 'Behind UNIZIK Teaching Hospital Permanent Site, Ozubulu, Ekwusigo L.G.A., Anambra State, Nigeria.'),
        'Phone' => $phone,
        'Email' => $email,
        'Office hours' => $cms('contact_hours', 'Monday – Friday: 8:00 AM – 4:00 PM'),
    ];
@endphp

<div class="landing">

{{-- HERO --}}
<section class="lp-hero" id="hero">
  <div class="lp-wrap">
    <h1>Where Excellence Meets Character.</h1>
    <p class="lp-place">{{ $cms('hero_badge', 'Est. 2026 • Ozubulu, Anambra State') }}</p>

    <div class="lp-hero-grid">
      <div>
        <p class="lp-lead">{{ $cms('hero_lead') }}</p>
        <div class="lp-actions">
          <a href="#admissions" class="lp-btn lp-gold">{{ $cms('hero_cta_primary', 'Start your application') }}</a>
          <a href="#about" class="lp-btn lp-line">{{ $cms('hero_cta_secondary', 'Discover our story') }}</a>
        </div>
        <p class="lp-motto">"{{ $cms('hero_motto', 'In God We Trust') }}"</p>
      </div>

      <div class="lp-stage">
        <div class="lp-arches" aria-hidden="true"><i></i><i></i><i></i></div>
        <div class="lp-video" data-video-id="9ezbhQf4Qug">
          <button type="button" class="lp-poster" aria-label="Play the GWISS school video">
            <img src="https://i.imgur.com/4mmblIp.jpg"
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
      <div><b>{{ $value }}</b><span>{{ $label }}</span></div>
    @endforeach
  </div>
</div>

{{-- ABOUT --}}
<section class="lp-band" id="about">
  <div class="lp-wrap lp-about">
    <figure class="lp-photo">
      <img src="{{ $photo('1541339907198-e08756dedf3f', 900) }}" alt="The GWISS campus and chapel on inauguration day" loading="lazy" width="900" height="1125">
      <div class="lp-years"><b>30+</b><span>Years of primary excellence</span></div>
      <figcaption><b>Inauguration Day</b>Friday, 4th September 2026. A new chapter begins.</figcaption>
    </figure>
    <div class="lp-prose">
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
    <div class="lp-head">
      <h2>Mission, Vision & Motto</h2>
      <p>The three pillars that guide every decision, every lesson, and every life at GWISS.</p>
    </div>
    <div class="lp-compass">
      <article><h3>{{ $cms('mvv_mission_title', 'Our Mission') }}</h3><p>{{ $cms('mvv_mission_text') }}</p></article>
      <article><h3>{{ $cms('mvv_vision_title', 'Our Vision') }}</h3><p>{{ $cms('mvv_vision_text') }}</p></article>
      <article class="is-motto">
        <img class="lp-crest" src="https://i.imgur.com/hVYde0j.png" alt="GWISS school logo" loading="lazy" onerror="this.remove()">
        <h3>{{ $cms('mvv_motto_title', 'Our Motto') }}</h3>
        <p>{!! $cms('mvv_motto_text') !!}</p>
      </article>
    </div>
  </div>
</section>

{{-- VALUES --}}
<section class="lp-band" id="values">
  <div class="lp-wrap lp-values">
    <div class="lp-values-intro">
      <h2>Our Five Core Values</h2>
      <p>What we stand for, in the classroom, the boarding house and beyond.</p>
      <div class="lp-anthem">
        <h3>Our School Anthem</h3>
        <p>"On this hallowed grounds, where knowledge blooms, God's Wisdom shines dispelling glooms…"</p>
        @if ($anthemAudio)
          <button type="button" class="lp-btn lp-gold" id="lpAnthemBtn">Play anthem</button>
          <audio id="lpAnthem" src="{{ $anthemAudio }}" preload="none"></audio>
        @endif
      </div>
    </div>
    <ul class="lp-value-list">
      @foreach ($values as [$title, $text])
        <li><h3>{{ $title }}</h3><p>{{ $text }}</p></li>
      @endforeach
    </ul>
  </div>
</section>

{{-- ACADEMICS --}}
<section class="lp-band lp-mist" id="academics">
  <div class="lp-wrap">
    <div class="lp-head">
      <h2>Rigorous. Relevant. Rooted.</h2>
      <p>A curriculum that prepares students for WAEC, NECO, JAMB and for life.</p>
    </div>
    <div class="lp-tracks">
      @foreach ($tracks as [$image, $title, $text, $link, $action])
        <article class="lp-track">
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
    <div class="lp-head">
      <h2>Admissions for the 2026/2027 session</h2>
      <p>Five steps from application to enrolment. We can't wait to welcome you into the GWISS family.</p>
    </div>
    <ol class="lp-steps">
      @foreach ($steps as [$title, $text])
        <li><b>{{ $title }}</b><span>{{ $text }}</span></li>
      @endforeach
    </ol>
    <a href="#contact" class="lp-btn lp-gold">Start your application</a>
  </div>
</section>

{{-- SCHOOL LIFE --}}
<section class="lp-band" id="life">
  <div class="lp-wrap">
    <div class="lp-head">
      <h2>Moments That Shape Leaders</h2>
      <p>Boarding, sports, academics, faith and friendship in one community. Every day is a chance to grow in wisdom, character and confidence.</p>
    </div>

    <div class="lp-day">
      <div class="lp-day-copy">
        <h3>A Day in the Life of a GWISS Scholar</h3>
        <p>From the quiet morning devotion in the chapel to evening study under the library lights, our scholars move through a rhythm designed to build the whole person: mind, body and spirit. Boarding life at GWISS is structured, warm and intentional.</p>
        <p>Every scholar belongs to a house, every house has a mentor, and every mentor knows each student by name. This is not just schooling. It's family.</p>
        <ul class="lp-tags"><li>Boarding</li><li>Sports</li><li>Clubs</li><li>Faith</li><li>Friendship</li></ul>
      </div>
      <div class="lp-video" data-video-id="T8elFJbDS3o">
        <button type="button" class="lp-poster" aria-label="Play the GWISS life video">
          <img src="{{ $photo('1541339907198-e08756dedf3f', 1280) }}" alt="" loading="lazy">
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

    <div class="lp-week">
      <h3>The weekly rhythm</h3>
      <p>A predictable, purposeful structure that gives every scholar stability and room to grow.</p>
      <ol>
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
    <div class="lp-head">
      <h2>Glimpses of GWISS</h2>
      <p>Chapel, classrooms, dormitories, sports fields and celebrations. Select a photo to see it larger.</p>
    </div>
    <div class="lp-gallery">
      @foreach ($gallery as [$image, $caption])
        <button type="button" class="lp-shot" data-full="{{ $photo($image, 1600) }}" data-caption="{{ $caption }}">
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
    <div class="lp-head">
      <h2>From the GWISS Community</h2>
      <p>Announcements, milestones and moments that matter, straight from the heart of our school.</p>
    </div>
    <div class="lp-ticker" tabindex="0">
      <b>Upcoming</b>
      <div class="lp-track-line">
        <p>{{ implode('   •   ', $ticker) }}</p>
        <p aria-hidden="true">{{ implode('   •   ', $ticker) }}</p>
      </div>
    </div>
    <div class="lp-news">
      @foreach ($news as [$image, $category, $date, $title, $excerpt, $byline, $link, $action])
        <article class="lp-story">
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
    <div class="lp-head">
      <h2>One Platform. Every Role.</h2>
      <p>Secure, role-based access for the entire school community, powered by TEKTAWA LIMITED.</p>
    </div>
    <div class="lp-portals">
      @foreach ($portals as [$title, $text, $routeName, $icon])
        <a class="lp-portal" href="{{ $has($routeName) ? route($routeName) : ($has('login') ? route('login') : url('/login')) }}">
          <svg class="lp-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg>
          <span><b>{{ $title }}</b><small>{{ $text }}</small></span>
          <svg class="lp-icon" viewBox="0 0 24 24" aria-hidden="true" style="width:24px;height:24px"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      @endforeach
    </div>
  </div>
</section>

{{-- CONTACT --}}
<section class="lp-band lp-mist" id="contact">
  <div class="lp-wrap lp-contact">
    <div>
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
    <form class="lp-form" id="lpForm" data-email="{{ $email }}"
          @if ($has('contact.send')) method="POST" action="{{ route('contact.send') }}" @endif>
      @if ($has('contact.send'))
        @csrf
      @endif
      <div><label for="f-name">Full name</label><input id="f-name" name="name" type="text" autocomplete="name" required></div>
      <div><label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" required></div>
      <div><label for="f-phone">Phone (optional)</label><input id="f-phone" name="phone" type="tel" autocomplete="tel"></div>
      <div><label for="f-sub">Subject</label><select id="f-sub" name="subject"><option>Admissions Enquiry</option><option>Fees & Payments</option><option>General</option></select></div>
      <div class="lp-full"><label for="f-msg">Message</label><textarea id="f-msg" name="message" required></textarea></div>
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
    rail.scrollBy({ left: direction * (card.offsetWidth + 24), behavior: 'smooth' });
  }
  prev.addEventListener('click', function () { slide(-1); });
  next.addEventListener('click', function () { slide(1); });
  rail.addEventListener('scroll', arrows, { passive: true });
  window.addEventListener('resize', arrows);
  arrows();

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