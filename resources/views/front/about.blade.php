@php
    /* ============================================================
       ABOUT PAGE — fetch all content from `page_contents` (cached)
       Cache key: about_page_content
       Flush after edits: Cache::forget('about_page_content')
       ============================================================ */
    $content = \Illuminate\Support\Facades\Cache::rememberForever('about_page_content', function () {
        return \Illuminate\Support\Facades\DB::table('page_contents')
            ->where('page', 'about')
            ->pluck('value', 'key')
            ->toArray();
    });

    $c = fn (string $key, string $default = '') => $content[$key] ?? $default;

    // Escape the text, then highlight any of the phrases found in it.
    $hl = function (string $text, array $phrases) {
        $html = e($text);
        foreach ($phrases as $phrase) {
            $html = str_replace(e($phrase), '<mark>' . e($phrase) . '</mark>', $html);
        }
        return $html;
    };
@endphp

@extends('layouts.app')

@section('title', 'About Us — God\'s Wisdom International Secondary School')
@section('meta_description', $content['hero_lead'] ?? 'Welcome to God\'s Wisdom International Secondary School, Ozubulu — a premier institution where academic ambition meets profound moral formation.')

@push('styles')
<style>
/* ============================================================
   ABOUT PAGE — GWISS. Same arch motif as the landing page.
   ============================================================ */
html:has(.about-page){ scroll-behavior:smooth; }
.about-page{
  --navy:#0A1F44; --night:#061530; --gold:#D4AF37; --gold-light:#F0D77A; --gold-deep:#7D600F;
  --crimson:#9B2033; --mist:#F3F5F9; --white:#fff; --muted:#4D5772; --line:#DDE1EA;
  --head:'Cormorant Garamond',Georgia,serif; --body:'Inter',system-ui,-apple-system,sans-serif; --script:'Great Vibes',cursive;
  --r-s:12px; --r-l:24px; --space:clamp(72px,9vw,120px); --gutter:clamp(20px,4vw,40px);
  --shadow:0 28px 60px -28px rgba(10,31,68,.4); --shadow-s:0 12px 30px -18px rgba(10,31,68,.32);
  --ap-top:0px;
  background:var(--white); color:var(--navy); font:400 1rem/1.75 var(--body);
  -webkit-font-smoothing:antialiased; overflow-x:clip;
}
.about-page *,.about-page *::before,.about-page *::after{ box-sizing:border-box; }
.about-page h1,.about-page h2,.about-page h3,.about-page p,.about-page figure,.about-page blockquote{ margin:0; }
.about-page h1,.about-page h2,.about-page h3{ font-family:var(--head); font-weight:700; line-height:1.08; letter-spacing:-.015em; text-wrap:balance; color:inherit; }
.about-page h2{ font-size:clamp(2.3rem,4.4vw,3.6rem); }
.about-page h3{ font-size:1.6rem; }
.about-page p,.about-page li,.about-page dd,.about-page a{ overflow-wrap:break-word; }
.about-page img{ display:block; max-width:100%; }
.about-page a{ color:inherit; }
.about-page mark{ background:linear-gradient(transparent 62%,rgba(212,175,55,.42) 62%); color:var(--navy); font-weight:600; }
.about-page :focus-visible{ outline:3px solid var(--gold); outline-offset:3px; }
.about-page section[id]{ scroll-margin-top:calc(var(--ap-top) + 64px); }

.ap-wrap{ width:min(1200px, 100% - 2 * var(--gutter)); margin-inline:auto; }
.ap-band{ padding-block:var(--space); }
.ap-mist{ background:linear-gradient(180deg,var(--mist),#EBEFF6); }
.ap-head{ display:grid; grid-template-columns:minmax(0,1.2fr) minmax(0,1fr); gap:20px 64px; align-items:end; margin-bottom:clamp(36px,5vw,56px); }
.ap-head p{ color:var(--muted); max-width:52ch; }

/* small label above section headings */
.ap-eyebrow{ display:flex; align-items:center; gap:12px; margin-bottom:16px; font:700 .76rem/1 var(--body); letter-spacing:.18em; text-transform:uppercase; color:var(--gold-deep); }
.ap-eyebrow::before{ content:''; width:32px; height:2px; background:var(--gold); }
.ap-hero .ap-eyebrow,.ap-dark .ap-eyebrow,.ap-cta .ap-eyebrow{ color:var(--gold-light); }

.ap-btn{ display:inline-flex; align-items:center; justify-content:center; min-height:52px; padding:12px 28px; border-radius:99px; border:1.5px solid transparent; font:600 .95rem/1.2 var(--body); text-decoration:none; transition:background-color .2s,color .2s,transform .2s,box-shadow .2s; }
.ap-btn:hover{ transform:translateY(-2px); }
.about-page .ap-gold{ background:var(--gold); color:var(--night); box-shadow:0 12px 28px -12px rgba(212,175,55,.8); }
.about-page .ap-gold:hover{ background:var(--gold-light); }
.about-page .ap-line{ border-color:rgba(255,255,255,.45); color:var(--white); }
.about-page .ap-line:hover{ background:var(--white); color:var(--navy); }
.ap-actions{ display:flex; flex-wrap:wrap; gap:12px; margin-top:32px; }

/* ---------- scroll reveal (only active when the script adds .ap-js) ---------- */
.ap-js [data-reveal]{ opacity:0; transform:translateY(28px); transition:opacity .8s ease, transform .8s cubic-bezier(.2,.7,.2,1); transition-delay:var(--d,0s); }
.ap-js [data-reveal].ap-in{ opacity:1; transform:none; }

/* ---------- HERO ---------- */
.ap-hero{ position:relative; background:
    radial-gradient(900px 520px at 88% 8%, rgba(212,175,55,.2), transparent 62%),
    radial-gradient(760px 520px at -5% 105%, rgba(155,32,51,.28), transparent 62%),
    var(--night);
  color:var(--white); padding-top:clamp(48px,7vw,96px); overflow:hidden; }
.ap-hero::before{ content:''; position:absolute; inset:0; pointer-events:none;
  background-image:radial-gradient(rgba(255,255,255,.08) 1px, transparent 1px); background-size:26px 26px;
  -webkit-mask-image:linear-gradient(to bottom,#000,transparent 80%); mask-image:linear-gradient(to bottom,#000,transparent 80%); }
.ap-hero-grid{ position:relative; display:grid; grid-template-columns:minmax(0,7fr) minmax(0,5fr); gap:clamp(32px,6vw,80px); align-items:end; }
.ap-hero-copy{ padding-bottom:clamp(48px,6vw,88px); align-self:center; }
.ap-crumb{ display:flex; gap:10px; font-size:.86rem; color:#AEB9D2; margin-bottom:28px; }
.about-page .ap-crumb a{ color:var(--gold-light); }
.ap-hero h1{ font-size:clamp(2.7rem,6.2vw,5.4rem); line-height:1; max-width:16ch; }
.ap-lead{ margin-top:24px !important; max-width:56ch; font-size:1.12rem; color:#D3DAEA; }
.ap-motto{ margin-top:18px !important; font-family:var(--script); font-size:2rem; color:var(--gold-light); }
.ap-arch{ position:relative; padding:14px 14px 0; border:1px solid rgba(212,175,55,.55); border-bottom:0; border-radius:999px 999px 0 0;
  box-shadow:0 0 0 12px rgba(212,175,55,.06), 0 50px 90px -40px rgba(0,0,0,.75); }
.ap-arch img{ width:100%; aspect-ratio:4/5; object-fit:cover; border-radius:999px 999px 0 0; background:var(--navy); }
.ap-badge{ position:absolute; left:-26px; bottom:44px; z-index:2; display:flex; align-items:center; gap:12px; padding:12px 20px 12px 14px; background:var(--white); color:var(--navy); border-radius:16px; box-shadow:var(--shadow); line-height:1.3; }
.ap-badge .ap-icon{ width:26px; height:26px; flex:none; }
.ap-badge b{ display:block; font:700 1.15rem/1.15 var(--head); }
.ap-badge span{ display:block; font-size:.78rem; color:var(--muted); }

/* ---------- NUMBERS ---------- */
.ap-numbers{ background:linear-gradient(100deg,var(--gold),#E6C660); color:var(--night); }
.ap-numbers .ap-wrap{ display:grid; grid-template-columns:repeat(4,1fr); }
.ap-numbers .ap-wrap > div{ padding:30px 24px; border-left:1px solid rgba(6,21,48,.18); }
.ap-numbers .ap-wrap > div:first-child{ border-left:0; padding-left:0; }
.ap-numbers div div{ display:flex; align-items:center; gap:14px; }
.ap-numbers b{ font:700 3.2rem/1 var(--head); }
.ap-numbers span{ font-size:.9rem; font-weight:600; line-height:1.35; }

/* ---------- PAGE MENU ---------- */
.ap-menu{ position:sticky; top:var(--ap-top); z-index:20; background:rgba(255,255,255,.92); -webkit-backdrop-filter:saturate(1.4) blur(10px); backdrop-filter:saturate(1.4) blur(10px); border-bottom:1px solid var(--line); }
.ap-menu .ap-wrap{ display:flex; gap:6px; overflow-x:auto; padding-block:10px; scrollbar-width:none; }
.about-page .ap-menu a{ flex:none; padding:7px 16px; border-radius:99px; text-decoration:none; font-size:.9rem; font-weight:600; color:var(--muted); transition:background-color .2s,color .2s; }
.about-page .ap-menu a:hover{ background:var(--mist); color:var(--navy); }
.about-page .ap-menu a[aria-current]{ background:var(--navy); color:var(--white); box-shadow:0 6px 16px -8px rgba(10,31,68,.7); }
.ap-progress{ position:absolute; left:0; right:0; bottom:-1px; height:3px; pointer-events:none; }
.ap-progress i{ display:block; height:100%; width:0; background:linear-gradient(90deg,var(--gold),var(--crimson)); }

/* ---------- WELCOME ---------- */
.ap-welcome{ display:grid; grid-template-columns:minmax(0,7fr) minmax(0,5fr); gap:clamp(40px,6vw,88px); align-items:start; }
.ap-prose p{ color:var(--muted); margin-top:20px; max-width:64ch; }
.ap-prose h2 + p{ font-size:1.2rem; line-height:1.7; color:var(--navy); }
.ap-quote{ position:relative; margin-top:36px !important; padding:28px 0 0 0; border-top:3px solid var(--gold); font:600 1.5rem/1.5 var(--head); }
.ap-quote::before{ content:'\201C'; position:absolute; top:-6px; right:0; font:700 6rem/1 var(--head); color:rgba(212,175,55,.35); }
.ap-quote cite{ display:block; margin-top:12px; font:600 .88rem var(--body); color:var(--muted); }
.ap-features{ list-style:none; margin:0; padding:8px 32px; background:var(--white); border:1px solid var(--line); border-radius:var(--r-l); box-shadow:var(--shadow); }
.ap-features li{ display:grid; grid-template-columns:auto minmax(0,1fr); gap:18px; padding:24px 0; align-items:start; }
.ap-features li + li{ border-top:1px solid var(--line); }
.ap-icon{ width:30px; height:30px; fill:none; stroke:var(--gold-deep); stroke-width:1.7; stroke-linecap:round; stroke-linejoin:round; }
.ap-features .ap-icon{ box-sizing:content-box; padding:12px; background:rgba(212,175,55,.16); border-radius:14px; }
.ap-features b{ display:block; font:700 1.3rem/1.3 var(--head); }
.ap-features span{ display:block; color:var(--muted); font-size:.93rem; }

/* ---------- PROPRIETRESS ---------- */
.ap-founder{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,7fr); gap:clamp(40px,6vw,88px); align-items:start; }
.ap-portrait{ position:sticky; top:calc(var(--ap-top) + 80px); filter:drop-shadow(0 30px 40px rgba(10,31,68,.22)); }
.ap-frame{ position:relative; height:clamp(280px,100vh - 360px,560px); overflow:hidden; display:grid; place-items:center; border-radius:999px 999px 0 0; background:var(--navy); color:var(--gold-light); font:700 5rem var(--head); }
.ap-frame img{ position:absolute; inset:0; width:100%; height:100%; object-fit:cover; object-position:center top; }
.ap-frame::after{ content:''; position:absolute; inset:14px 14px 0; border:1.5px solid rgba(240,215,122,.75); border-bottom:0; border-radius:999px 999px 0 0; pointer-events:none; }
.ap-nameplate{ background:linear-gradient(160deg,var(--navy),var(--night)); color:var(--white); padding:26px 28px; border-top:5px solid var(--gold); border-radius:0 0 var(--r-l) var(--r-l); }
.ap-nameplate b{ display:block; font:700 1.7rem/1.25 var(--head); }
.ap-nameplate span{ display:block; margin-top:6px; font-size:.9rem; color:#C3CCE0; line-height:1.55; }
.ap-nameplate strong{ display:block; margin-top:14px; padding-top:14px; border-top:1px solid rgba(255,255,255,.18); color:var(--gold-light); font-weight:600; }
.ap-bio h2{ margin-bottom:24px; }
.ap-bio > p{ color:var(--muted); margin-top:18px; max-width:66ch; }
.ap-bio h2 + p{ font-size:1.18rem; line-height:1.7; color:var(--navy); }
.ap-maxim{ position:relative; overflow:hidden; margin:40px 0 !important; padding:36px clamp(24px,4vw,44px); background:linear-gradient(135deg,var(--crimson),#6E1424); color:var(--white); border-radius:var(--r-l); box-shadow:var(--shadow); }
.ap-maxim::before{ content:'\201C'; position:absolute; top:-34px; right:22px; font:700 13rem/1 var(--head); color:rgba(255,255,255,.1); pointer-events:none; }
.ap-maxim p{ position:relative; font:600 clamp(1.7rem,3vw,2.4rem)/1.3 var(--head); }
.ap-maxim cite{ position:relative; display:block; margin-top:16px; font-style:normal; font-size:.9rem; color:#F6D9DD; }
.ap-bio h3{ margin:52px 0 20px; display:flex; align-items:center; gap:16px; }
.ap-bio h3::after{ content:''; flex:1; height:1px; background:var(--line); }
.ap-timeline{ list-style:none; margin:0 0 8px; padding:0; }
.ap-timeline li{ display:grid; grid-template-columns:72px minmax(0,1fr); gap:32px; }
.ap-timeline time{ font:700 1.5rem/1.3 var(--head); color:var(--gold-deep); }
.ap-timeline div{ position:relative; padding:0 0 30px 28px; border-left:2px solid var(--line); }
.ap-timeline div::before{ content:''; position:absolute; left:-8px; top:7px; width:14px; height:14px; border-radius:50%; background:var(--white); border:3px solid var(--gold); transition:background-color .2s, transform .2s; }
.ap-timeline li:hover div::before{ background:var(--gold); transform:scale(1.25); }
.ap-timeline li:last-child div{ padding-bottom:0; border-color:transparent; }
.ap-timeline b{ display:block; line-height:1.5; }
.ap-timeline span{ display:block; color:var(--muted); font-size:.93rem; }
.ap-campuses{ display:flex; flex-wrap:wrap; gap:10px; list-style:none; margin:20px 0 0; padding:0; }
.ap-campuses li{ display:inline-flex; align-items:center; gap:10px; padding:8px 22px; border:1.5px solid var(--navy); border-radius:99px; font-weight:600; background:var(--white); }
.ap-campuses li::before{ content:''; width:8px; height:8px; border-radius:50%; background:var(--gold); }
.ap-facts{ margin:52px 0 0; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
.ap-facts div{ padding:26px; background:var(--white); border:1px solid var(--line); border-radius:var(--r-s); box-shadow:var(--shadow-s); transition:transform .25s, box-shadow .25s, border-color .25s; }
.ap-facts div:hover{ transform:translateY(-4px); box-shadow:var(--shadow); border-color:var(--gold); }
.ap-facts dt{ display:flex; align-items:center; gap:12px; font:700 1.3rem var(--head); margin-bottom:10px; }
.ap-facts dt .ap-icon{ flex:none; width:26px; height:26px; }
.ap-facts dd{ margin:0; color:var(--muted); font-size:.93rem; }

/* ---------- PILLARS ---------- */
.ap-pillars{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px; }
.ap-pillars article{ position:relative; overflow:hidden; background:var(--white); padding:clamp(28px,4vw,48px); display:flex; flex-direction:column; gap:14px; border:1px solid var(--line); border-radius:var(--r-l); transition:transform .25s, box-shadow .25s, border-color .25s; }
.ap-pillars article:hover{ transform:translateY(-5px); box-shadow:var(--shadow); border-color:var(--gold); }
.ap-pillars .ap-icon{ box-sizing:content-box; width:30px; height:30px; padding:14px; border-radius:18px; background:var(--navy); stroke:var(--gold-light); align-self:flex-start; }
.ap-num{ position:absolute; top:14px; right:26px; font:700 5rem/1 var(--head); color:rgba(10,31,68,.07); pointer-events:none; }
.ap-pillars p{ color:var(--muted); }

/* ---------- MISSION, VISION, MOTTO ---------- */
.ap-compass{ display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:20px; }
.ap-compass article{ position:relative; overflow:hidden; display:flex; flex-direction:column; gap:16px; padding:clamp(32px,3.4vw,44px) clamp(28px,3.4vw,40px) clamp(28px,3.4vw,40px); background:var(--white); border:1px solid var(--line); border-radius:var(--r-l); box-shadow:var(--shadow-s); }
.ap-compass article::before{ content:''; position:absolute; inset:0 0 auto 0; height:5px; background:linear-gradient(90deg,var(--gold),var(--gold-light)); }
.ap-compass .ap-icon{ width:34px; height:34px; }
.ap-compass p{ color:var(--muted); }
.ap-compass small{ margin-top:auto; padding-top:16px; border-top:1px solid var(--line); font-size:.86rem; font-style:italic; color:var(--muted); }
.ap-compass article:last-child{ background:linear-gradient(160deg,var(--navy),var(--night)); color:var(--white); border-color:transparent; }
.ap-compass article:last-child .ap-icon{ stroke:var(--gold-light); }
.ap-compass article:last-child p{ color:#D3DAEA; }
.ap-compass article:last-child strong{ color:var(--gold-light); }
.ap-compass article:last-child small{ color:#C3CCE0; border-color:rgba(255,255,255,.2); }

/* ---------- VALUES: G.L.I.D.E ---------- */
.ap-values{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,7fr); gap:clamp(40px,7vw,96px); align-items:start; }
.ap-values-intro{ position:sticky; top:calc(var(--ap-top) + 88px); }
.ap-values-intro p{ color:var(--muted); margin-top:18px; max-width:46ch; }
.ap-word{ display:flex; gap:clamp(6px,1.4vw,14px); margin-top:32px !important; font:700 clamp(3.6rem,8vw,6.4rem)/1 var(--head); color:var(--navy) !important; }
.ap-word span{ padding-bottom:6px; border-bottom:5px solid var(--gold); }
.ap-glide{ list-style:none; margin:0; padding:0; border-top:2px solid var(--navy); }
.ap-glide li{ display:grid; grid-template-columns:clamp(56px,7vw,76px) minmax(0,1fr); gap:6px 24px; align-items:start; padding:28px 12px; border-bottom:1px solid var(--line); border-radius:0 var(--r-s) var(--r-s) 0; transition:background-color .25s, padding-left .25s; }
.ap-glide li:hover{ background:linear-gradient(90deg,rgba(212,175,55,.14),transparent); padding-left:22px; }
.ap-glide .ap-letter{ font:700 clamp(3rem,5.4vw,4.2rem)/.9 var(--head); color:var(--gold-deep); transition:color .25s; }
.ap-glide li:hover .ap-letter{ color:var(--crimson); }
.ap-glide p{ color:var(--muted); margin-top:8px; max-width:56ch; }

/* ---------- ANTHEM & PLEDGE ---------- */
.ap-dark{ position:relative; background:
    radial-gradient(700px 420px at 100% 0%, rgba(212,175,55,.14), transparent 62%),
    radial-gradient(640px 420px at 0% 100%, rgba(155,32,51,.22), transparent 62%),
    var(--night);
  color:var(--white); }
.ap-anthem{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:clamp(36px,6vw,88px); align-items:start; }
.ap-anthem h2{ margin-bottom:28px; }
.ap-verse{ padding-left:22px; border-left:1px solid rgba(255,255,255,.18); font:italic 500 1.25rem/1.8 var(--head); color:#DDE4F0; }
.ap-chorus{ margin:24px 0; padding:24px 28px; border-left:4px solid var(--gold); background:rgba(255,255,255,.07); border-radius:0 var(--r-s) var(--r-s) 0; }
.ap-chorus b{ display:block; color:var(--gold-light); font-size:.8rem; letter-spacing:.16em; text-transform:uppercase; margin-bottom:8px; }
.ap-chorus p{ font:600 1.25rem/1.75 var(--head); }
.ap-pledge{ position:relative; overflow:hidden; padding:clamp(28px,4vw,44px); background:var(--white); color:var(--navy); border-radius:var(--r-l); border-top:6px solid var(--gold); box-shadow:0 40px 70px -36px rgba(0,0,0,.7); }
.ap-pledge b{ display:inline-block; margin-bottom:14px; padding:3px 14px; border-radius:99px; background:var(--gold); font-size:.84rem; }
.ap-pledge p{ font:italic 500 1.35rem/1.7 var(--head); }
.ap-slogan{ margin-top:36px; }
.ap-slogan p{ font-family:var(--script); font-size:2.1rem; line-height:1.5; color:var(--gold-light); margin-top:8px; }

/* ---------- COMMITMENT ---------- */
.ap-commit{ max-width:900px; margin-inline:auto; text-align:center; }
.ap-commit::before{ content:'\201C'; display:block; font:700 7rem/.7 var(--head); color:var(--gold); }
.ap-commit p{ font:600 clamp(1.5rem,2.8vw,2.2rem)/1.5 var(--head); }
.ap-commit cite{ display:inline-block; margin-top:24px; padding-top:14px; border-top:3px solid var(--gold); font-style:normal; font-weight:600; color:var(--muted); }

/* ---------- CTA ---------- */
.ap-cta{ color:var(--white); text-align:center; background:linear-gradient(rgba(6,21,48,.93),rgba(6,21,48,.86)),url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1920&q=80') center/cover; }
.ap-cta h2{ max-width:20ch; margin-inline:auto; }
.ap-cta p{ max-width:56ch; margin:18px auto 0; color:#D3DAEA; }
.ap-cta .ap-actions{ justify-content:center; }
.ap-cta .ap-eyebrow{ justify-content:center; }
.ap-cta .ap-eyebrow::after{ content:''; width:32px; height:2px; background:var(--gold); }

/* ---------- RESPONSIVE ---------- */
@media (max-width:1000px){
  .ap-head,.ap-hero-grid,.ap-welcome,.ap-founder,.ap-values,.ap-anthem,.ap-compass{ grid-template-columns:minmax(0,1fr); }
  .ap-arch{ max-width:420px; width:100%; margin-inline:auto; }
  .ap-badge{ left:10px; }
  .ap-hero-copy{ padding-bottom:0; }
  .ap-portrait{ position:static; max-width:460px; width:100%; margin-inline:auto; }
  .ap-frame{ height:auto; aspect-ratio:4/5; }
  .ap-values-intro{ position:static; }
}
@media (max-width:640px){
  .ap-actions .ap-btn{ width:100%; }
  .ap-numbers .ap-wrap{ grid-template-columns:1fr 1fr; }
  .ap-numbers .ap-wrap > div{ padding:22px 16px; }
  .ap-numbers .ap-wrap > div:nth-child(odd){ border-left:0; padding-left:0; }
  .ap-numbers .ap-wrap > div:nth-child(n+3){ border-top:1px solid rgba(6,21,48,.18); }
  .ap-numbers div div{ flex-direction:column; align-items:flex-start; gap:4px; }
  .ap-pillars,.ap-facts{ grid-template-columns:minmax(0,1fr); }
  .ap-glide li{ grid-template-columns:52px minmax(0,1fr); gap:6px 16px; }
  .ap-timeline li{ grid-template-columns:52px minmax(0,1fr); gap:18px; }
  .ap-timeline div{ padding-left:20px; }
  .ap-features{ padding-inline:22px; }
}
@media (prefers-reduced-motion:reduce){
  .about-page *{ transition:none !important; scroll-behavior:auto !important; }
  .ap-js [data-reveal]{ opacity:1; transform:none; }
  html:has(.about-page){ scroll-behavior:auto; }
}
@media print{
  .ap-menu,.ap-cta,.ap-actions{ display:none !important; }
  .ap-portrait,.ap-values-intro{ position:static; }
  .ap-js [data-reveal]{ opacity:1 !important; transform:none !important; }
}
</style>
@endpush

@section('content')
@php
    /* ------------------------------------------------------------
       PROPRIETRESS PROFILE — from "An abridged Profile: Dr. Amaka J. Chukwuka".
       Any "proprietress_*" content item in page_contents overrides the default.
       ------------------------------------------------------------ */
    $founderName  = $c('proprietress_name', 'Dr. Amaka J. Chukwuka');
    $founderPhoto = $c('proprietress_photo', 'https://i.imgur.com/MojxB41.jpeg');

    $education = [
        ['1977', 'First School Leaving Certificate', 'Inyaba Central School, Umudim-Nnewi'],
        ['1982', 'West African School Certificate (WASC)', "Girls' High School, now Maria Regina Model Secondary School, Nnewi"],
        ['1985', "Teachers' Grade Two Certificate (TC II)", "Holy Rosary Teachers' Training College, Enugu"],
        ['1992', 'National Certificate in Education (NCE)', "National Teachers' Institute (NTI), Kaduna, through the Obanikoro, Maryland-Lagos Study Centre"],
        ['2014', "Master's degree in English Studies", 'University of Port Harcourt, Rivers State, where she had earlier obtained her B.Ed. in Education Foundation in English Language (EDF/English)'],
        ['2025', 'Ph.D. in English and Literary Studies', 'University of Nigeria, Nsukka (UNN)'],
    ];

    $profileFacts = [
        'Professional memberships' => 'Member of the Pragmatic Association of Nigeria (PrAN) and the Association of Public Administration Researchers (ASPAR), and a registered member of the Teachers Registration Council of Nigeria (TRCN).',
        'Experience and travel' => 'Over thirty years of work experience gained in various parts of Nigeria, with travels to many nations including the United States of America, Canada, India and Ghana.',
        'Interests' => 'Reading, research, nurturing children, and attending seminars and conferences, both locally and internationally.',
        'Faith and family' => 'A committed woman of God and a deaconess in her Christian denomination, who engages herself in God\'s work. A jewel of a mother, she is happily married to Deacon Ifeanyi Chukwuka, and they are blessed with children: Kosisochukwu, Chimdiebube and Jiderechukwu.',
    ];

    $icons = [
        'home'  => 'M3 11l9-7 9 7M5 10v10h14V10M10 20v-6h4v6',
        'globe' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18',
        'cross' => 'M12 3v18M6 8h12',
        'group' => 'M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM3 20c0-4 2.500-6 6-6s6 2 6 6M17 11a2.500 2.500 0 1 0 0-5M17 14c2.500 0 4 2 4 5',
        'mind'  => 'M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.500c1 1 1 1.500 1 2.500h6c0-1 0-1.500 1-2.500A6 6 0 0 0 12 3z',
        'scale' => 'M12 4v16M7 20h10M5 7h14M5 7l-3 7h6zM19 7l-3 7h6z',
        'heart' => 'M12 20s-8-4.500-8-11a4.500 4.500 0 0 1 8-2.800A4.500 4.500 0 0 1 20 9c0 6.500-8 11-8 11z',
        'pin'   => 'M12 21s-6-5.500-6-10a6 6 0 1 1 12 0c0 4.500-6 10-6 10zM12 13.500a2.500 2.500 0 1 0 0-5 2.500 2.500 0 0 0 0 5z',
    ];

    $features = [
        ['home',  'pill_boarding_title',  'pill_boarding_text'],
        ['globe', 'pill_global_title',    'pill_global_text'],
        ['cross', 'pill_christian_title', 'pill_christian_text'],
        ['group', 'pill_class_title',     'pill_class_text'],
    ];

    $pillars = [
        ['home',  'pillar_1_title', 'pillar_1_body'],
        ['mind',  'pillar_2_title', 'pillar_2_body'],
        ['scale', 'pillar_3_title', 'pillar_3_body'],
        ['heart', 'pillar_4_title', 'pillar_4_body'],
    ];

    $compass = [
        ['mission_title', 'mission_body', 'mission_verse'],
        ['vision_title',  'vision_body',  'vision_verse'],
        ['motto_title',   'motto_body',   'motto_verse'],
    ];

    $numbers = [
        [$c('stat_years', '30'), 'Years of Legacy'],
        [$c('stat_values', '5'), 'Core Values'],
        [$c('stat_faith', '100'), '% Faith-Driven'],
        [$c('stat_inaugurated', '2026'), 'Secondary Inaugurated'],
    ];

    $menu = [
        'welcome' => 'Welcome',
        'proprietress' => 'Our Proprietress',
        'pillars' => 'Pillars',
        'mvv' => 'Mission & Vision',
        'values' => 'Values',
        'anthem' => 'Anthem & Pledge',
    ];

    /* ------------------------------------------------------------
       CORE VALUES, in G.L.I.D.E order.
       The text for each value is taken from the existing content items
       value_1_title / value_1_body ... value_5_title / value_5_body.
       Each stored value is matched by the first letter of its title,
       so the order in the database does not matter. If a value is
       missing there, the default below is used.
       ------------------------------------------------------------ */
    $glideDefaults = [
        'G' => ['Global Citizenship', 'Students learn to see themselves as part of a wider world, to respect other cultures and to take responsibility for the world we share.'],
        'L' => ['Leadership',         'Every student is trained to take initiative, serve others and lead by example, at school and beyond.'],
        'I' => ['Integrity',          'We value honesty and doing the right thing, especially when no one is watching.'],
        'D' => ['Discipline',         'Order, punctuality and self-control give students the habits they need to learn well and to succeed.'],
        'E' => ['Excellence',         'We hold students to high standards and help them give their best in everything they do.'],
    ];

    $storedValues = [];
    foreach (range(1, 5) as $i) {
        $storedTitle = trim($c("value_{$i}_title"));
        if ($storedTitle !== '') {
            $storedValues[mb_strtoupper(mb_substr($storedTitle, 0, 1))] = [$storedTitle, trim($c("value_{$i}_body"))];
        }
    }

    $glide = [];
    foreach ($glideDefaults as $letter => [$defaultTitle, $defaultBody]) {
        $glide[] = [
            $letter,
            $storedValues[$letter][0] ?? $defaultTitle,
            ($storedValues[$letter][1] ?? '') !== '' ? $storedValues[$letter][1] : $defaultBody,
        ];
    }
@endphp

<div class="about-page" id="aboutPage">

  {{-- HERO --}}
  <section class="ap-hero">
    <div class="ap-wrap ap-hero-grid">
      <div class="ap-hero-copy">
        <nav class="ap-crumb" aria-label="Breadcrumb">
          <a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">About Us</span>
        </nav>
        <div class="ap-eyebrow">God&rsquo;s Wisdom International Secondary School</div>
        <h1>{{ $c('hero_heading', 'Where Academic Ambition Meets Moral Formation.') }}</h1>
        <p class="ap-lead">{{ $c('hero_lead') }}</p>
        <p class="ap-motto">{{ $c('hero_motto', 'In God We Trust') }}</p>
        <div class="ap-actions">
          <a href="{{ route('admissions') }}#apply" class="ap-btn ap-gold">{{ $c('hero_cta_primary', 'Apply for admission') }}</a>
          <a href="#proprietress" class="ap-btn ap-line">Meet our Proprietress</a>
          <a href="#welcome" class="ap-btn ap-line">{{ $c('hero_cta_secondary', 'Discover our story') }}</a>
        </div>
      </div>
      <div class="ap-arch">
        <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=900&q=80" alt="" width="900" height="1125" style="height:auto">
        <div class="ap-badge"><svg class="ap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icons['pin'] }}"/></svg><div><b>Ozubulu</b><span>Anambra State</span></div></div>
      </div>
    </div>
  </section>

  {{-- NUMBERS --}}
  <div class="ap-numbers">
    <div class="ap-wrap">
      @foreach ($numbers as [$value, $label])
        <div><div><b>{{ $value }}</b><span>{{ $label }}</span></div></div>
      @endforeach
    </div>
  </div>

  {{-- PAGE MENU --}}
  <nav class="ap-menu" aria-label="On this page">
    <div class="ap-progress" aria-hidden="true"><i id="apProg"></i></div>
    <div class="ap-wrap">
      @foreach ($menu as $target => $label)
        <a href="#{{ $target }}">{{ $label }}</a>
      @endforeach
    </div>
  </nav>

  {{-- WELCOME --}}
  <section class="ap-band" id="welcome">
    <div class="ap-wrap ap-welcome">
      <div class="ap-prose" data-reveal>
        <div class="ap-eyebrow">Welcome</div>
        <h2>{{ $c('welcome_heading', 'An Intellectual Hub, Rooted in Character.') }}</h2>
        <p>{!! $hl($c('welcome_body_1'), ['academic ambition meets profound moral formation', 'Eziora Enugwu, Ozubulu, Ekwusigo L.G.A., Anambra State']) !!}</p>
        <p>{{ $c('welcome_body_2') }}</p>
        <p>{!! $hl($c('welcome_body_3'), ['compete on the world stage']) !!}</p>
        @if ($c('welcome_quote'))
          <blockquote class="ap-quote">{{ $c('welcome_quote') }}<cite>{{ $c('welcome_quote_cite') }}</cite></blockquote>
        @endif
      </div>
      <ul class="ap-features" data-reveal style="--d:.12s">
        @foreach ($features as [$icon, $titleKey, $textKey])
          <li>
            <svg class="ap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icons[$icon] }}"/></svg>
            <div><b>{{ $c($titleKey) }}</b><span>{{ $c($textKey) }}</span></div>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- PROPRIETRESS --}}
  <section class="ap-band ap-mist" id="proprietress">
    <div class="ap-wrap ap-founder">
      <figure class="ap-portrait" data-reveal>
        <div class="ap-frame">
          <span aria-hidden="true">AC</span>
          <img src="{{ $founderPhoto }}" alt="{{ $founderName }}, Proprietress of God's Wisdom Schools" loading="lazy" referrerpolicy="no-referrer" onerror="this.remove()">
        </div>
        <figcaption class="ap-nameplate">
          <b>{{ $founderName }}</b>
          <span>Ph.D. English and Literary Studies, University of Nigeria, Nsukka</span>
          <span>Deaconess &middot; Registered member, Teachers Registration Council of Nigeria (TRCN)</span>
          <strong>Founding and Substantive Proprietress, God's Wisdom Schools</strong>
        </figcaption>
      </figure>

      <div class="ap-bio" data-reveal style="--d:.1s">
        <div class="ap-eyebrow">Our Founder</div>
        <h2>Meet Our Proprietress</h2>
        <p>Dr. Amaka Chukwuka is an administrator par excellence whose remarkable contributions to humanity have left indelible footprints in the sands of time. Her life exemplifies faith, integrity, hard work, selfless service and an unwavering commitment to excellence.</p>
        <p>From an early age, she cultivated admirable values and attitudes that have continued to shape her personal, professional and leadership pursuits.</p>

        <blockquote class="ap-maxim">
          <p>“A thing is either well done or not done at all.”</p>
          <cite>Her signature maxim, a reflection of her uncompromising standards, meticulousness and unwavering dedication to excellence in every undertaking</cite>
        </blockquote>

        <p>Born on 27th November 1962 into the family of the late Chief John Egwuatu of Inyaba, Umudim-Nnewi, in Nnewi North Local Government Area of Anambra State, Nigeria, she inherited the family’s cherished values of honesty, diligence and industry, which have remained defining features of her life’s endeavour.</p>

        <h3>Her educational journey</h3>
        <p>Following her outstanding academic performance in primary school, she secured admission into the prestigious Girls’ High School, Nnewi. From there, her pursuit of learning and professional advancement continued step by step.</p>
        <ol class="ap-timeline">
          @foreach ($education as [$year, $award, $school])
            <li><time datetime="{{ $year }}">{{ $year }}</time><div><b>{{ $award }}</b><span>{{ $school }}</span></div></li>
          @endforeach
        </ol>
        <p>Being destined for greatness, she proceeded to the University of Nigeria, Nsukka, for her doctorate. Dr. Amaka Chukwuka is, indeed, a super grade Lioness.</p>

        <h3>Founding God's Wisdom Schools</h3>
        <p>Following her wealth of professional experience acquired from various parts of Nigeria, Dr. Amaka, in partnership with her beloved husband, established and pioneered God’s Wisdom International Schools in Anambra State:</p>
        <ul class="ap-campuses"><li>Nnewi</li><li>Obosi</li><li>Ozubulu</li></ul>
        <p>Through these educational institutions, they have continued to nurture and shape young minds, providing a comprehensive educational pathway from crèche, nursery and primary education to the secondary level. As the founding and substantive Proprietress of God’s Wisdom Schools, Dr. Amaka has distinguished herself through her contributions to educational excellence and human development. For over three decades, she has devoted herself to nurturing, mentoring and shaping the lives of countless children, many of whom are now excelling in their respective fields of endeavour.</p>
        <p>Her life and accomplishments reflect a life devoted to education, Christian values, purposeful leadership and selfless service to humanity.</p>

        <dl class="ap-facts">
          @foreach ($profileFacts as $term => $detail)
            <div><dt><svg class="ap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icons[['group','globe','mind','cross'][$loop->index] ?? 'heart'] }}"/></svg>{{ $term }}</dt><dd>{{ $detail }}</dd></div>
          @endforeach
        </dl>
      </div>
    </div>
  </section>

  {{-- PILLARS --}}
  <section class="ap-band" id="pillars">
    <div class="ap-wrap">
      <div class="ap-head" data-reveal>
        <div><div class="ap-eyebrow">What we stand on</div><h2>{{ $c('pillars_heading', 'The Four Pillars of GWISS') }}</h2></div>
        <p>{{ $c('pillars_lead') }}</p>
      </div>
      <div class="ap-pillars" data-reveal>
        @foreach ($pillars as [$icon, $titleKey, $textKey])
          <article>
            <span class="ap-num" aria-hidden="true">0{{ $loop->iteration }}</span>
            <svg class="ap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icons[$icon] }}"/></svg>
            <h3>{{ $c($titleKey) }}</h3>
            <p>{{ $c($textKey) }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- MISSION, VISION, MOTTO --}}
  <section class="ap-band ap-mist" id="mvv">
    <div class="ap-wrap">
      <div class="ap-head" data-reveal>
        <div><div class="ap-eyebrow">Our purpose</div><h2>{{ $c('mvv_heading', 'Mission, Vision & Motto') }}</h2></div>
        <p>{{ $c('mvv_lead') }}</p>
      </div>
      <div class="ap-compass" data-reveal>
        @foreach ($compass as [$titleKey, $textKey, $verseKey])
          <article>
            <svg class="ap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icons[['mind','globe','cross'][$loop->index] ?? 'mind'] }}"/></svg>
            <h3>{{ $c($titleKey) }}</h3>
            <p>{!! str_replace(e('"In God We Trust"'), '<strong>' . e('"In God We Trust"') . '</strong>', e($c($textKey))) !!}</p>
            @if ($c($verseKey))
              <small>{{ $c($verseKey) }}</small>
            @endif
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- VALUES: G.L.I.D.E --}}
  <section class="ap-band" id="values">
    <div class="ap-wrap ap-values">
      <div class="ap-values-intro" data-reveal>
        <div class="ap-eyebrow">Our values</div>
        <h2>{{ $c('glide_heading', 'Five core values, one word') }}</h2>
        <p class="ap-word" aria-label="GLIDE">
          @foreach ($glide as [$letter])
            <span aria-hidden="true">{{ $letter }}</span>
          @endforeach
        </p>
        <p>{{ $c('glide_lead', 'Our five core values spell GLIDE, so every student can carry them in a single word and move through school and life with purpose.') }}</p>
      </div>

      <ol class="ap-glide" data-reveal style="--d:.1s">
        @foreach ($glide as [$letter, $valueTitle, $valueBody])
          <li>
            <span class="ap-letter" aria-hidden="true">{{ $letter }}</span>
            <div>
              <h3>{{ $valueTitle }}</h3>
              <p>{{ $valueBody }}</p>
            </div>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- ANTHEM & PLEDGE --}}
  <section class="ap-band ap-dark" id="anthem">
    <div class="ap-wrap ap-anthem">
      <div data-reveal>
        <div class="ap-eyebrow">Our song</div>
        <h2>{{ $c('anthem_heading', 'School Anthem') }}</h2>
        <p class="ap-verse">{!! nl2br(e($c('anthem_verse_1'))) !!}</p>
        <div class="ap-chorus"><b>Chorus</b><p>{!! nl2br(e($c('anthem_chorus'))) !!}</p></div>
        <p class="ap-verse">{!! nl2br(e($c('anthem_verse_2'))) !!}</p>
      </div>
      <div data-reveal style="--d:.12s">
        <div class="ap-eyebrow">Our promise</div>
        <h2>{{ $c('pledge_heading', 'School Pledge') }}</h2>
        <div class="ap-pledge"><b>{{ $c('pledge_label', 'I Pledge') }}</b><p>{{ $c('pledge_body') }}</p></div>
        <div class="ap-slogan">
          <h3>{{ $c('slogan_heading', 'Our Slogan') }}</h3>
          <p>{{ $c('slogan_body') }}</p>
        </div>
      </div>
    </div>
  </section>

  {{-- COMMITMENT --}}
  @if ($c('commitment_quote'))
    <section class="ap-band" id="commitment">
      <blockquote class="ap-wrap ap-commit" data-reveal>
        <p>{{ $c('commitment_quote') }}</p>
        <cite>{{ $c('commitment_cite') }}</cite>
      </blockquote>
    </section>
  @endif

  {{-- CTA --}}
  <section class="ap-band ap-cta">
    <div class="ap-wrap" data-reveal>
      <div class="ap-eyebrow">Join us</div>
      <h2>{{ $c('cta_heading', 'Ready to Become Part of the GWISS Family?') }}</h2>
      <p>{{ $c('cta_body') }}</p>
      <div class="ap-actions">
        <a href="{{ route('admissions') }}#apply" class="ap-btn ap-gold">{{ $c('cta_primary', 'Apply now') }}</a>
        <a href="{{ route('contact') }}" class="ap-btn ap-line">{{ $c('cta_secondary', 'Contact us') }}</a>
      </div>
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script>
(function () {
  var page = document.getElementById('aboutPage');
  if (!page) return;

  /* Keep the page menu below the site header if that header stays on screen */
  function offset() {
    var header = document.querySelector('body header, body > nav');
    var stays = header && !page.contains(header) && /fixed|sticky/.test(getComputedStyle(header).position);
    page.style.setProperty('--ap-top', (stays ? header.offsetHeight : 0) + 'px');
  }
  window.addEventListener('resize', offset);
  offset();

  var links = page.querySelectorAll('.ap-menu a');
  var bar = document.getElementById('apProg');
  var queued = false;

  /* Highlight the current section in the page menu */
  function mark() {
    var line = window.innerHeight * 0.4;
    var current = null;
    links.forEach(function (link) {
      var section = page.querySelector(link.getAttribute('href'));
      if (section && section.getBoundingClientRect().top <= line) current = link;
    });
    links.forEach(function (link) {
      link === current ? link.setAttribute('aria-current', 'true') : link.removeAttribute('aria-current');
    });
  }

  /* Reading progress bar under the page menu */
  function progress() {
    if (!bar) return;
    var r = page.getBoundingClientRect();
    var total = r.height - window.innerHeight;
    var p = total > 0 ? Math.min(1, Math.max(0, -r.top / total)) : 0;
    bar.style.width = (p * 100) + '%';
  }

  function tick() { queued = false; mark(); progress(); }
  window.addEventListener('scroll', function () {
    if (!queued) { queued = true; requestAnimationFrame(tick); }
  }, { passive: true });
  window.addEventListener('resize', progress);
  tick();

  /* Fade-and-rise reveal as sections scroll into view */
  var items = page.querySelectorAll('[data-reveal]');
  var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if ('IntersectionObserver' in window && !calm && items.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('ap-in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    page.classList.add('ap-js');
    items.forEach(function (el) { io.observe(el); });
  }
})();
</script>
@endpush