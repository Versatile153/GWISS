@extends('layouts.app')

@section('title', 'Our Staff — God\'s Wisdom International Secondary School')
@section('meta_description', 'Meet the dedicated team behind GWISS — leadership, teaching faculty and support staff at God\'s Wisdom International Secondary School, Ozubulu, Anambra State.')
@section('og_title', 'Our Staff — GWISS')
@section('og_description', 'Experienced educators, mentors and support staff committed to academic excellence and moral formation at GWISS.')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ============================================================
   STAFF PAGE — GWISS
   Navy + gold, arch ("doorway") motif shared with the About page.
   Everything is scoped under .staff-page and prefixed sp-.
   Optional: set --sp-sticky-top on .staff-page to the height of
   your fixed site header so the filter bar sits below it.
   ============================================================ */
.staff-page{
  --navy:#0A1F44; --night:#061530; --navy-2:#13306F;
  --gold:#D4AF37; --gold-light:#F0D77A; --gold-deep:#7D600F;
  --mist:#F3F5F9; --white:#fff; --muted:#4D5772; --line:#DDE1EA;
  --head:'Cormorant Garamond',Georgia,serif;
  --body:'Inter',system-ui,-apple-system,'Segoe UI',sans-serif;
  --gutter:clamp(20px,4vw,40px);
  --space:clamp(64px,9vw,112px);
  background:var(--white); color:var(--navy);
  font:400 1rem/1.65 var(--body);
  -webkit-font-smoothing:antialiased; overflow-x:clip;
}
html:has(.staff-page){ scroll-behavior:smooth; }
html:has(.staff-page dialog[open]){ overflow:hidden; }

.staff-page *,.staff-page *::before,.staff-page *::after{ box-sizing:border-box; }
.staff-page :is(h1,h2,h3,p,dl,dd,ul,figure,blockquote){ margin:0; padding:0; }
.staff-page :is(h1,h2,h3){ font-family:var(--head); font-weight:700; line-height:1.05; letter-spacing:-.015em; text-wrap:balance; }
.staff-page p{ text-wrap:pretty; }
.staff-page a{ color:inherit; text-decoration:none; }
.staff-page img{ display:block; max-width:100%; }
.staff-page [hidden]{ display:none !important; }
.staff-page :focus-visible{ outline:3px solid var(--navy); outline-offset:3px; border-radius:8px; }
.staff-page :is(.sp-hero,.sp-cta) :focus-visible{ outline-color:var(--gold-light); }
.sp-wrap{ width:min(1200px, 100% - 2 * var(--gutter)); margin-inline:auto; }
.sp-sr{ position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0 0 0 0); white-space:nowrap; }

/* Shared building blocks: initials sit behind photos, so a broken image falls back gracefully */
.sp-art-fill{ position:relative; display:grid; place-items:center; overflow:hidden; background:linear-gradient(160deg,var(--navy-2),var(--navy)); color:var(--gold-light); font-family:var(--head); font-weight:700; }
.sp-art-fill > img{ position:absolute; inset:0; width:100%; height:100%; object-fit:cover; object-position:center top; }

/* ---------- Buttons ---------- */
.sp-btn{ display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:48px; padding:10px 26px; border:1.5px solid transparent; border-radius:99px; font:600 .95rem/1.2 var(--body); cursor:pointer; transition:background-color .2s,color .2s,border-color .2s; }
.staff-page .sp-gold{ background:var(--gold); color:var(--night); }
.staff-page .sp-gold:hover{ background:var(--gold-light); }
.staff-page .sp-ghost{ border-color:rgba(255,255,255,.4); color:var(--white); }
.staff-page .sp-ghost:hover{ background:var(--white); color:var(--navy); }
.staff-page .sp-outline{ border-color:var(--line); color:var(--navy); background:var(--white); }
.staff-page .sp-outline:hover:not(:disabled){ border-color:var(--navy); }
.sp-actions{ display:flex; flex-wrap:wrap; gap:12px; margin-top:32px; }

/* ---------- Hero ---------- */
.sp-hero{
  position:relative; overflow:hidden; color:var(--white); padding-top:clamp(40px,6vw,80px);
  background:
    radial-gradient(760px 480px at 88% 12%, color-mix(in srgb,var(--gold) 22%,transparent), transparent 65%),
    radial-gradient(700px 460px at -8% 100%, color-mix(in srgb,#9B2033 26%,transparent), transparent 65%),
    var(--night);
}
.sp-hero-grid{ display:grid; grid-template-columns:minmax(0,1.1fr) minmax(0,1fr); gap:clamp(32px,6vw,80px); align-items:end; }
.sp-hero-copy{ align-self:center; padding-bottom:clamp(40px,5vw,72px); }
.sp-crumb{ display:flex; gap:10px; margin-bottom:28px; font-size:.86rem; color:#AEB9D2; }
.staff-page .sp-crumb a{ color:var(--gold-light); }
.staff-page .sp-crumb a:hover{ text-decoration:underline; }
.sp-hero h1{ font-size:clamp(2.6rem,5.4vw,4.6rem); line-height:1; max-width:14ch; }
.sp-lead{ margin-top:22px; max-width:50ch; font-size:1.1rem; color:#D3DAEA; }

.sp-facts{ display:flex; flex-wrap:wrap; gap:20px 0; margin-top:clamp(28px,4vw,44px); padding-top:24px; border-top:1px solid rgba(255,255,255,.16); }
.sp-facts > div{ display:flex; flex-direction:column; gap:6px; padding-right:clamp(20px,3vw,40px); margin-right:clamp(20px,3vw,40px); border-right:1px solid rgba(255,255,255,.16); }
.sp-facts > div:last-child{ border-right:0; margin-right:0; padding-right:0; }
.sp-facts dt{ order:2; font-size:.82rem; color:#AEB9D2; }
.sp-facts dd{ font:700 2.4rem/1 var(--head); color:var(--gold-light); }

/* Hero stage (right-hand side): concentric arches, three doorways, two floating notes */
.sp-stage{ position:relative; width:100%; max-width:540px; margin-inline:auto; aspect-ratio:1 / 1.12; }
.sp-arc{ position:absolute; left:50%; bottom:0; translate:-50% 0; border:1px solid; border-bottom:0; border-radius:999px 999px 0 0; pointer-events:none; }
.sp-arc.a{ width:100%; height:100%; border-color:color-mix(in srgb,var(--gold) 28%,transparent); overflow:hidden;
  background:
    radial-gradient(circle at 50% 100%, color-mix(in srgb,var(--gold) 16%,transparent), transparent 62%),
    radial-gradient(rgba(255,255,255,.1) 1px, transparent 1.4px) 0 0 / 22px 22px; }
.sp-arc.b{ width:84%; height:88%; border-color:color-mix(in srgb,var(--gold) 42%,transparent); }
.sp-arc.c{ width:68%; height:76%; border-color:color-mix(in srgb,var(--gold) 60%,transparent); }

.sp-doors{ position:absolute; inset:auto 7% 0 7%; display:grid; grid-template-columns:repeat(3,1fr); align-items:end; gap:clamp(8px,1.6vw,14px); }
.sp-door{ position:relative; padding:7px 7px 0; border:1px solid color-mix(in srgb,var(--gold) 70%,transparent); border-bottom:0; border-radius:999px 999px 0 0; background:color-mix(in srgb,var(--night) 70%,transparent); animation:sp-rise .9s cubic-bezier(.2,.7,.2,1) both; }
.sp-door:nth-child(1){ aspect-ratio:3/4.1; animation-delay:.05s; }
.sp-door:nth-child(2){ aspect-ratio:3/5;   animation-delay:.18s; }
.sp-door:nth-child(3){ aspect-ratio:3/4.5; animation-delay:.31s; }
.sp-door .sp-art-fill{ width:100%; height:100%; border-radius:999px 999px 0 0; font-size:2.4rem; }
.sp-door-cap{ position:absolute; inset:auto 7px 0 7px; padding:44px 8px 12px; text-align:center; background:linear-gradient(to top,rgba(6,21,48,.92),transparent); line-height:1.2; }
.sp-door-cap b{ display:block; font:700 1.02rem/1.15 var(--head); color:var(--white); }
.sp-door-cap small{ display:block; margin-top:2px; font-size:.7rem; color:var(--gold-light); }
.sp-door-ph svg{ width:34%; color:color-mix(in srgb,var(--gold-light) 80%,transparent); }

.sp-note{ position:absolute; z-index:2; display:flex; align-items:center; gap:12px; padding:12px 16px; border-radius:18px; background:var(--white); color:var(--navy); box-shadow:0 24px 44px -22px rgba(0,0,0,.65); animation:sp-fade .8s .6s ease both; }
.sp-note small{ display:block; font-size:.74rem; color:var(--muted); }
.sp-note b{ display:block; font:700 1.05rem/1.2 var(--body); }
.sp-note svg{ flex:none; width:22px; height:22px; color:var(--gold-deep); }
.sp-note.pin{ top:12%; left:2%; }
.sp-note.team{ top:33%; right:0; animation-delay:.75s; transition:translate .2s; }
.staff-page a.sp-note.team:hover{ translate:0 -3px; }
.sp-stack{ display:flex; }
.sp-stack > span{ display:grid; place-items:center; width:32px; height:32px; margin-left:-9px; border:2px solid var(--white); border-radius:50%; overflow:hidden; position:relative; background:var(--navy-2); color:var(--gold-light); font:700 .72rem var(--body); }
.sp-stack > span:first-child{ margin-left:0; }
.sp-stack img{ position:absolute; inset:0; width:100%; height:100%; object-fit:cover; object-position:center top; }
@keyframes sp-rise{ from{ opacity:0; transform:translateY(40px); } }
@keyframes sp-fade{ from{ opacity:0; transform:translateY(12px); } }

/* ---------- Proprietress ---------- */
.sp-prop{ padding-block:var(--space); }
.sp-prop-grid{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,7fr); gap:clamp(32px,6vw,88px); align-items:start; }
.sp-portrait{ position:sticky; top:calc(var(--sp-sticky-top,0px) + 24px); padding:10px; border:1px solid color-mix(in srgb,var(--gold) 65%,transparent); border-radius:999px 999px 24px 24px; }
.sp-portrait img{ width:100%; aspect-ratio:4/5; object-fit:cover; object-position:center top; border-radius:999px 999px 16px 16px; background:var(--mist); }
.sp-prop h2{ font-size:clamp(2.1rem,4.2vw,3.2rem); }
.sp-prop-title{ margin-top:10px; font-weight:600; color:var(--gold-deep); }
.sp-prop-text > p + p{ margin-top:16px; }
.sp-prop-text > p:not(.sp-prop-title){ max-width:62ch; color:var(--muted); }
.sp-prop blockquote{ max-width:30ch; margin-top:32px; padding-left:22px; border-left:3px solid var(--gold); font:italic 600 clamp(1.4rem,2.4vw,1.8rem)/1.3 var(--head); }
.sp-tags{ display:flex; flex-wrap:wrap; gap:8px; margin:28px 0 0; padding:0; list-style:none; }
.sp-tags li{ padding:6px 14px; border:1px solid var(--line); border-radius:99px; background:var(--mist); font-size:.85rem; color:var(--muted); }

/* ---------- Section heading ---------- */
.sp-head{ display:flex; flex-wrap:wrap; align-items:end; justify-content:space-between; gap:16px 48px; margin-bottom:clamp(28px,4vw,44px); }
.sp-head h2{ font-size:clamp(2.1rem,4.2vw,3.2rem); }
.sp-head p{ max-width:52ch; margin-top:12px; color:var(--muted); }

/* ---------- Leadership ---------- */
.sp-lead-sec{ padding-block:var(--space); background:var(--mist); }
.sp-leaders{ display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,230px),1fr)); gap:clamp(20px,3vw,36px); list-style:none; margin:0; padding:0; }
.sp-leader{ display:block; width:100%; padding:0; border:0; background:none; font:inherit; color:inherit; text-align:center; cursor:pointer; }
.sp-leader .sp-frame{ display:block; padding:8px; border:1px solid color-mix(in srgb,var(--gold) 60%,transparent); border-radius:999px 999px 22px 22px; background:var(--white); transition:border-color .2s, box-shadow .2s; }
.sp-leader .sp-art-fill{ aspect-ratio:4/5; border-radius:999px 999px 14px 14px; font-size:3.4rem; }
.sp-leader img{ transition:transform .5s ease; }
.sp-leader:hover .sp-frame{ border-color:var(--gold); box-shadow:0 24px 40px -28px rgba(10,31,68,.55); }
.sp-leader:hover img{ transform:scale(1.04); }
.sp-leader strong{ display:block; margin-top:18px; font:700 1.55rem/1.1 var(--head); }
.sp-leader small{ display:block; margin-top:6px; font-size:.9rem; font-weight:600; color:var(--gold-deep); }

/* ---------- Directory ---------- */
.sp-dir{ padding-block:var(--space); scroll-margin-top:var(--sp-sticky-top,0px); }
.sp-count{ font-size:.92rem; color:var(--muted); white-space:nowrap; }
.sp-count b{ font-size:1.1rem; color:var(--navy); }

.sp-tools{ position:sticky; top:var(--sp-sticky-top,12px); z-index:5; display:flex; flex-wrap:wrap; align-items:center; gap:12px 20px; margin-bottom:28px; padding:12px; background:color-mix(in srgb,var(--white) 88%,transparent); backdrop-filter:blur(12px); -webkit-backdrop-filter:blur(12px); border:1px solid var(--line); border-radius:22px; box-shadow:0 14px 30px -22px rgba(10,31,68,.45); }
.sp-search{ position:relative; flex:1 1 260px; max-width:380px; }
.sp-search svg{ position:absolute; left:16px; top:50%; translate:0 -50%; width:18px; height:18px; color:var(--muted); pointer-events:none; }
.sp-search input{ width:100%; min-height:46px; padding:0 44px; border:1.5px solid var(--line); border-radius:99px; background:var(--mist); font:inherit; color:var(--navy); transition:border-color .2s, background-color .2s; }
.sp-search input::-webkit-search-cancel-button{ display:none; }
.sp-search input:focus{ outline:none; background:var(--white); border-color:var(--navy); box-shadow:0 0 0 4px color-mix(in srgb,var(--navy) 12%,transparent); }
.sp-search kbd{ position:absolute; right:14px; top:50%; translate:0 -50%; padding:1px 8px; border:1px solid var(--line); border-radius:6px; background:var(--white); font:600 .75rem var(--body); color:var(--muted); pointer-events:none; }
.sp-search:focus-within kbd,.sp-search:has(input:not(:placeholder-shown)) kbd{ display:none; }
.sp-chips{ display:flex; flex:1 1 300px; gap:8px; overflow-x:auto; scrollbar-width:none; padding-block:2px; }
.sp-chips::-webkit-scrollbar{ display:none; }
.sp-chip{ flex:none; display:inline-flex; align-items:center; gap:8px; padding:8px 16px; border:1px solid var(--line); border-radius:99px; background:var(--white); font:600 .86rem var(--body); color:var(--muted); cursor:pointer; transition:background-color .2s,color .2s,border-color .2s; }
.sp-chip i{ font-style:normal; font-weight:500; opacity:.7; }
.sp-chip:hover{ border-color:var(--navy); color:var(--navy); }
.sp-chip[aria-pressed="true"]{ background:var(--navy); border-color:var(--navy); color:var(--white); }

.sp-roster{ display:grid; grid-template-columns:repeat(auto-fill,minmax(min(100%,320px),1fr)); gap:16px; list-style:none; margin:0; padding:0; }
.sp-person{ display:flex; align-items:center; gap:18px; width:100%; height:100%; padding:14px 18px 14px 14px; border:1px solid var(--line); border-radius:20px; background:var(--white); font:inherit; color:inherit; text-align:left; cursor:pointer; transition:border-color .2s, box-shadow .2s; }
.sp-person:hover{ border-color:var(--gold); box-shadow:0 18px 32px -26px rgba(10,31,68,.6); }
.sp-avatar{ flex:none; width:76px; aspect-ratio:4/5; border-radius:999px 999px 10px 10px; font-size:1.6rem; }
.sp-info{ display:block; min-width:0; }
.sp-info strong{ display:block; font:700 1.3rem/1.15 var(--head); overflow-wrap:anywhere; }
.sp-info small{ display:block; margin-top:3px; font-size:.88rem; font-weight:600; color:var(--gold-deep); }
.sp-info em{ display:inline-block; margin-top:8px; padding:2px 10px; border-radius:99px; background:color-mix(in srgb,var(--gold) 18%,transparent); font-style:normal; font-size:.78rem; font-weight:600; color:var(--gold-deep); }
.sp-go{ flex:none; width:18px; height:18px; margin-left:auto; color:var(--muted); transition:translate .2s, color .2s; }
.sp-person:hover .sp-go{ translate:3px 0; color:var(--gold-deep); }

.sp-empty{ display:none; padding:56px 20px; text-align:center; border:1.5px dashed var(--line); border-radius:24px; color:var(--muted); }
.sp-empty.show{ display:block; }
.sp-empty h3{ margin-bottom:6px; font-size:1.7rem; color:var(--navy); }
.sp-empty .sp-btn{ margin-top:18px; }

/* ---------- Profile dialog ---------- */
.sp-dialog{ width:min(780px, 100% - 24px); max-height:min(90dvh,780px); margin:auto; padding:0; border:0; border-radius:28px; background:var(--white); color:var(--navy); overflow:auto; box-shadow:0 40px 80px -30px rgba(0,0,0,.6);
  opacity:0; translate:0 18px; transition:opacity .25s ease, translate .25s ease, overlay .25s allow-discrete, display .25s allow-discrete; }
.sp-dialog[open]{ opacity:1; translate:0 0; }
@starting-style{ .sp-dialog[open]{ opacity:0; translate:0 18px; } }
.sp-dialog::backdrop{ background:rgba(6,21,48,0); backdrop-filter:blur(0); transition:background-color .25s, backdrop-filter .25s, overlay .25s allow-discrete, display .25s allow-discrete; }
.sp-dialog[open]::backdrop{ background:rgba(6,21,48,.62); backdrop-filter:blur(4px); }
@starting-style{ .sp-dialog[open]::backdrop{ background:rgba(6,21,48,0); backdrop-filter:blur(0); } }
.sp-dlg{ position:relative; display:grid; grid-template-columns:minmax(0,240px) minmax(0,1fr); }
.sp-dlg-photo{ display:grid; place-items:start center; padding:36px 24px; background:var(--mist); }
.sp-dlg-photo .sp-art-fill{ width:100%; aspect-ratio:4/5; border-radius:999px 999px 14px 14px; font-size:3.6rem; }
.sp-dlg-body{ display:flex; flex-direction:column; padding:36px clamp(24px,4vw,40px) 24px; }
.sp-dlg-body h2{ padding-right:40px; font-size:clamp(1.9rem,4vw,2.5rem); }
.sp-dlg-role{ margin-top:8px; font-weight:600; color:var(--gold-deep); }
.sp-dlg-meta{ display:flex; flex-wrap:wrap; gap:8px; margin-top:14px; }
.sp-dlg-meta span{ padding:3px 12px; border:1px solid var(--line); border-radius:99px; background:var(--mist); font-size:.82rem; color:var(--muted); }
.sp-dlg-bio{ max-width:56ch; margin-top:20px; color:var(--muted); }
.sp-dlg-actions{ display:flex; flex-wrap:wrap; gap:10px; margin-top:28px; }
.sp-dlg-actions .sp-btn{ min-height:44px; padding-inline:20px; font-size:.9rem; }
.sp-dlg-actions svg{ width:17px; height:17px; }
.sp-dlg-nav{ display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:auto; padding-top:20px; border-top:1px solid var(--line); font-size:.85rem; color:var(--muted); }
.sp-dlg-actions + .sp-dlg-nav{ margin-top:32px; }
.sp-dlg-nav div{ display:flex; gap:8px; }
.sp-round{ display:grid; place-items:center; width:42px; height:42px; border:1px solid var(--line); border-radius:50%; background:var(--white); color:var(--navy); cursor:pointer; transition:background-color .2s,color .2s,border-color .2s; }
.sp-round:hover{ background:var(--navy); border-color:var(--navy); color:var(--white); }
.sp-round svg{ width:18px; height:18px; }
.sp-close{ position:absolute; top:14px; right:14px; }

/* ---------- CTA ---------- */
.sp-cta{ padding-block:var(--space); color:var(--white); text-align:center;
  background:linear-gradient(rgba(6,21,48,.93),rgba(6,21,48,.86)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1920&q=80') center/cover, var(--night); }
.sp-cta h2{ max-width:16ch; margin-inline:auto; font-size:clamp(2.2rem,4.6vw,3.6rem); }
.sp-cta p{ max-width:54ch; margin:18px auto 0; color:#D3DAEA; }
.sp-cta .sp-actions{ justify-content:center; }

/* ---------- Responsive ---------- */
@media (min-width:1180px){
  .sp-note.pin{ left:-5%; }
  .sp-note.team{ right:-4%; }
}
@media (max-width:900px){
  .sp-hero-grid,.sp-prop-grid{ grid-template-columns:minmax(0,1fr); }
  .sp-stage{ max-width:440px; }
  .sp-hero-copy{ padding-bottom:0; }
  .sp-portrait{ position:static; max-width:380px; width:100%; margin-inline:auto; }
}
@media (max-width:640px){
  .sp-actions .sp-btn{ width:100%; }
  .sp-facts{ display:grid; grid-template-columns:1fr 1fr; }
  .sp-facts > div{ margin:0; padding:0; border:0; }
  .sp-note{ padding:9px 12px; }
  .sp-note.pin{ left:0; top:10%; }
  .sp-note.team{ right:0; top:30%; }
  .sp-tools{ top:0; border-radius:0 0 20px 20px; }
  .sp-search{ max-width:none; }
  .sp-chips{ -webkit-mask-image:linear-gradient(90deg,#000 calc(100% - 28px),transparent); mask-image:linear-gradient(90deg,#000 calc(100% - 28px),transparent); }
  .sp-dlg{ grid-template-columns:minmax(0,1fr); }
  .sp-dlg-photo{ padding:28px 24px 8px; }
  .sp-dlg-photo .sp-art-fill{ width:min(180px,50%); }
  .sp-dlg-body{ padding-top:24px; }
}
@media (prefers-reduced-motion:reduce){
  html:has(.staff-page){ scroll-behavior:auto; }
  .staff-page *,.sp-dialog,.sp-dialog::backdrop{ animation:none !important; transition:none !important; }
}
@media print{
  .sp-cta,.sp-actions,.sp-tools,.sp-dialog,.sp-stage{ display:none !important; }
  .sp-portrait{ position:static; }
}
</style>
@endpush

@section('content')
@php
    // ---- Helpers (view-local) ------------------------------------------
    $leaderTitles = ['principal', 'vice principal', 'head of school', 'dean', 'bursar'];

    $initialsOf = function ($m) {
        $f = $m->first_name ?: ($m->user->name ?? '');
        $l = $m->last_name ?: '';
        return strtoupper(mb_substr($f, 0, 1) . mb_substr($l, 0, 1)) ?: '?';
    };

    $shortName = fn ($m) => trim(($m->first_name ?: ($m->user->name ?? 'Staff')) . ' ' . ($m->last_name ?: ''));

    $payloadOf = function ($m) use ($initialsOf) {
        $phone = $m->user->phone ?? null;
        return [
            'name'     => $m->full_name ?: ($m->user->name ?? 'Staff Member'),
            'role'     => $m->position ?: 'Staff Member',
            'dept'     => $m->department ?: 'General',
            'qual'     => $m->qualification ?: '',
            'bio'      => $m->bio ?: 'A dedicated member of the GWISS team, committed to helping every student reach their full potential.',
            'photo'    => $m->profile_photo_url ?: '',
            'initials' => $initialsOf($m),
            'email'    => $m->user->email ?? '',
            'tel'      => $phone ? preg_replace('/[^\d+]/', '', $phone) : '',
        ];
    };

    // ---- Split the people --------------------------------------------------
    $isLeader = fn ($m) => in_array(strtolower($m->position ?? ''), $leaderTitles, true);
    $leaders  = $staff->filter($isLeader)->values();
    $team     = $staff->reject($isLeader)->values();

    $teamDepartments = $team->map(fn ($m) => $m->department ?: 'General')->unique()->sort()->values();
    $teamCounts      = $team->countBy(fn ($m) => strtolower($m->department ?: 'General'));

    // Hero stage: up to three people, those with photos first
    $doorPeople = $staff->sortByDesc(fn ($m) => $m->profile_photo_url ? 1 : 0)->take(3)->values();
    $stackPeople = $staff->take(4);

    // Structured data for search engines (names and job titles only — no contact details)
    $ld = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'itemListElement' => $staff->values()->map(fn ($m, $i) => [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'item' => [
                '@type' => 'Person',
                'name' => $m->full_name ?: ($m->user->name ?? 'Staff Member'),
                'jobTitle' => $m->position ?: 'Staff Member',
                'worksFor' => ['@type' => 'School', 'name' => "God's Wisdom International Secondary School"],
            ],
        ])->all(),
    ];
@endphp

<div class="staff-page" id="staff">

  {{-- HERO --}}
  <header class="sp-hero">
    <div class="sp-wrap sp-hero-grid">
      <div class="sp-hero-copy">
        <nav class="sp-crumb" aria-label="Breadcrumb">
          <a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Our staff</span>
        </nav>
        <h1>The people who teach, lead and look after your child</h1>
        <p class="sp-lead">At GWISS, teaching is a calling. Meet the leadership and staff who help every student grow academically, morally and personally.</p>

        <div class="sp-actions">
          <a href="#team" class="sp-btn sp-gold">Browse the team</a>
          <a href="{{ route('contact') }}" class="sp-btn sp-ghost">Contact the school</a>
        </div>

        <dl class="sp-facts">
          <div><dd>{{ $totals['total'] }}</dd><dt>{{ Str::plural('Administrator', $totals['total']) }}</dt></div>
          <div><dd>{{ $totals['departments'] }}</dd><dt>{{ Str::plural('Department', $totals['departments']) }}</dt></div>
          @if($totals['leadership'])
            <div><dd>{{ $totals['leadership'] }}</dd><dt>In school leadership</dt></div>
          @endif
          <div><dd>1:15</dd><dt>Teacher to student ratio</dt></div>
        </dl>
      </div>

      {{-- Right-hand stage: always rendered, adapts to however many photos exist --}}
      <div class="sp-stage">
        <span class="sp-arc a" aria-hidden="true"></span>
        <span class="sp-arc b" aria-hidden="true"></span>
        <span class="sp-arc c" aria-hidden="true"></span>

        <div class="sp-doors" aria-hidden="true">
          @for($i = 0; $i < 3; $i++)
            @php $m = $doorPeople[$i] ?? null; @endphp
            <div class="sp-door">
              <span class="sp-art-fill">
                @if($m)
                  {{ $initialsOf($m) }}
                  @if($m->profile_photo_url)
                    <img src="{{ $m->profile_photo_url }}" alt="" width="300" height="400" decoding="async" onerror="this.remove()" @if($i === 0) fetchpriority="high" @endif>
                  @endif
                @else
                  <span class="sp-door-ph"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></span>
                @endif
              </span>
              @if($m)
                <span class="sp-door-cap"><b>{{ $shortName($m) }}</b><small>{{ $m->position ?: 'Staff Member' }}</small></span>
              @endif
            </div>
          @endfor
        </div>

        <div class="sp-note pin">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
          <div><b>Ozubulu</b><small>Anambra State</small></div>
        </div>

        @if($stackPeople->isNotEmpty())
          <a href="#team" class="sp-note team" aria-label="Meet the {{ $totals['total'] }} {{ Str::plural('administrator', $totals['total']) }}">
            <span class="sp-stack" aria-hidden="true">
              @foreach($stackPeople as $m)
                <span>{{ $initialsOf($m) }}@if($m->profile_photo_url)<img src="{{ $m->profile_photo_url }}" alt="" width="32" height="32" onerror="this.remove()">@endif</span>
              @endforeach
            </span>
            <div><b>Meet the team</b><small>{{ $totals['total'] }} {{ Str::plural('administrator', $totals['total']) }}</small></div>
          </a>
        @endif
      </div>
    </div>
  </header>

  {{-- PROPRIETRESS --}}
  <section class="sp-prop" id="proprietress" aria-labelledby="propHeading">
    <div class="sp-wrap sp-prop-grid">
      <figure class="sp-portrait">
        <img src="https://i.imgur.com/sK3VIDt.jpeg" alt="Deaconess Dr. Amaka J. Chukwuka, Proprietress" width="640" height="800" loading="lazy" decoding="async">
      </figure>
      <div class="sp-prop-text">
        <h2 id="propHeading">Deaconess Dr. Amaka J. Chukwuka</h2>
        <p class="sp-prop-title">Founding Proprietress &middot; Ph.D. English and Literary Studies (UNN)</p>
        <p>Dr. Chukwuka is an administrator and educationist with over thirty years of work experience. Her life reflects faith, integrity, hard work, selfless service and a commitment to excellence.</p>
        <p>Together with her husband, Deacon Ifeanyi Chukwuka, she established God's Wisdom International Schools in Nnewi, Obosi and Ozubulu, Anambra State, offering education from crèche, nursery and primary to secondary level.</p>
        <p>She studied Education and English at the University of Port Harcourt, where she also completed a Master's in English Studies in 2014, and earned her Ph.D. from the University of Nigeria, Nsukka, in 2025.</p>
        <blockquote>&ldquo;A thing is either well done or not done at all.&rdquo;</blockquote>
        <ul class="sp-tags" aria-label="Memberships">
          <li>Association of Public Administration Researchers (ASPAR)</li>
          <li>Pragmatic Association of Nigeria (PrAN)</li>
          <li>Teachers Registration Council of Nigeria (TRCN)</li>
        </ul>
      </div>
    </div>
  </section>

  {{-- LEADERSHIP --}}
  @if($leaders->isNotEmpty())
    <section class="sp-lead-sec" id="leadership" aria-labelledby="leadHeading">
      <div class="sp-wrap">
        <div class="sp-head">
          <div>
            <h2 id="leadHeading">School leadership</h2>
            <p>The people who set the direction of the school. Select a portrait to read more or get in touch.</p>
          </div>
        </div>
        <ul class="sp-leaders">
          @foreach($leaders as $m)
            @php $p = $payloadOf($m); @endphp
            <li>
              <button type="button" class="sp-leader" data-profile="{{ json_encode($p, JSON_UNESCAPED_UNICODE) }}" aria-haspopup="dialog" aria-label="View profile of {{ $p['name'] }}, {{ $p['role'] }}">
                <span class="sp-frame"><span class="sp-art-fill">{{ $p['initials'] }}@if($p['photo'])<img src="{{ $p['photo'] }}" alt="" width="320" height="400" loading="lazy" decoding="async" onerror="this.remove()">@endif</span></span>
                <strong>{{ $p['name'] }}</strong>
                <small>{{ $p['role'] }}</small>
              </button>
            </li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif

  {{-- DIRECTORY --}}
  <section class="sp-dir" id="team" aria-labelledby="teamHeading">
    <div class="sp-wrap">
      <div class="sp-head">
        <div>
          <h2 id="teamHeading">Administration team</h2>
          <p>Find a member of staff by name, role or department.</p>
        </div>
        <span class="sp-count" role="status" aria-live="polite"><b id="visibleCount">{{ $team->count() }}</b> of {{ $team->count() }} shown</span>
      </div>

      <div class="sp-tools">
        <label class="sp-search">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <span class="sp-sr">Search staff</span>
          <input type="search" id="staffSearch" placeholder="Search by name, role or subject" autocomplete="off">
          <kbd aria-hidden="true">/</kbd>
        </label>
        <div class="sp-chips" id="deptChips" role="group" aria-label="Filter by department">
          <button type="button" class="sp-chip" data-dept="" aria-pressed="true">All <i>{{ $team->count() }}</i></button>
          @foreach($teamDepartments as $dept)
            <button type="button" class="sp-chip" data-dept="{{ strtolower($dept) }}" aria-pressed="false">{{ $dept }} <i>{{ $teamCounts[strtolower($dept)] ?? 0 }}</i></button>
          @endforeach
        </div>
      </div>

      @if($team->isEmpty() && $leaders->isEmpty())
        <div class="sp-empty show">
          <h3>No staff profiles yet</h3>
          <p>Profiles will appear here as soon as they are added.</p>
        </div>
      @else
        <ul class="sp-roster" id="roster">
          @foreach($team as $m)
            @php
              $p = $payloadOf($m);
              $search = strtolower($p['name'].' '.$p['role'].' '.$p['dept'].' '.$p['qual']);
            @endphp
            <li data-search="{{ $search }}" data-department="{{ strtolower($p['dept']) }}">
              <button type="button" class="sp-person" data-profile="{{ json_encode($p, JSON_UNESCAPED_UNICODE) }}" aria-haspopup="dialog">
                <span class="sp-art-fill sp-avatar">{{ $p['initials'] }}@if($p['photo'])<img src="{{ $p['photo'] }}" alt="" width="76" height="95" loading="lazy" decoding="async" onerror="this.remove()">@endif</span>
                <span class="sp-info">
                  <strong>{{ $p['name'] }}</strong>
                  <small>{{ $p['role'] }}</small>
                  <em>{{ $p['dept'] }}</em>
                </span>
                <svg class="sp-go" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
              </button>
            </li>
          @endforeach
        </ul>

        <div class="sp-empty" id="noResults">
          <h3>No staff match your search</h3>
          <p>Try a different name, role or department.</p>
          <button type="button" class="sp-btn sp-outline" id="resetFilters">Clear filters</button>
        </div>
      @endif
    </div>
  </section>

  {{-- CTA --}}
  <section class="sp-cta">
    <div class="sp-wrap">
      <h2>Come and meet us at GWISS</h2>
      <p>The best way to understand our community is to visit. Book a campus tour, or ask us about our staff, curriculum or boarding programme.</p>
      <div class="sp-actions">
        <a href="{{ route('contact') }}" class="sp-btn sp-gold">Book a campus tour</a>
        <a href="{{ route('admissions') }}#apply" class="sp-btn sp-ghost">Apply for admission</a>
      </div>
    </div>
  </section>

  {{-- PROFILE DIALOG (native <dialog>: focus trap, Esc to close, focus restore) --}}
  <dialog class="sp-dialog" id="profileDialog" aria-labelledby="dlgName">
    <div class="sp-dlg">
      <div class="sp-dlg-photo"><div class="sp-art-fill" id="dlgPhoto"></div></div>
      <div class="sp-dlg-body">
        <h2 id="dlgName"></h2>
        <p class="sp-dlg-role" id="dlgRole"></p>
        <div class="sp-dlg-meta"><span id="dlgDept"></span><span id="dlgQual" hidden></span></div>
        <p class="sp-dlg-bio" id="dlgBio"></p>
        <div class="sp-dlg-actions">
          <a class="sp-btn sp-gold" id="dlgEmail" href="#" hidden>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>Send an email
          </a>
          <a class="sp-btn sp-outline" id="dlgTel" href="#" hidden>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>Call
          </a>
        </div>
        <div class="sp-dlg-nav" id="dlgNav">
          <span id="dlgCount" aria-live="polite"></span>
          <div>
            <button type="button" class="sp-round" id="dlgPrev" aria-label="Previous person"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg></button>
            <button type="button" class="sp-round" id="dlgNext" aria-label="Next person"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button>
          </div>
        </div>
      </div>
      <button type="button" class="sp-round sp-close" id="dlgClose" aria-label="Close profile">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
  </dialog>
</div>

<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

@push('scripts')
<script>
(function () {
  'use strict';
  const root = document.getElementById('staff');
  if (!root) return;
  const $ = (id) => document.getElementById(id);

  /* ---------- Profile dialog with previous / next ---------- */
  const dlg = $('profileDialog');
  const f = {
    name: $('dlgName'), role: $('dlgRole'), dept: $('dlgDept'), qual: $('dlgQual'),
    bio: $('dlgBio'), photo: $('dlgPhoto'), email: $('dlgEmail'), tel: $('dlgTel'),
    nav: $('dlgNav'), count: $('dlgCount')
  };
  let group = [], idx = 0;

  function fill(p) {
    f.name.textContent = p.name;
    f.role.textContent = p.role;
    f.dept.textContent = p.dept;
    f.qual.textContent = p.qual; f.qual.hidden = !p.qual;
    f.bio.textContent  = p.bio;

    f.photo.textContent = p.initials;
    if (p.photo) {
      const img = new Image();
      img.alt = p.name; img.decoding = 'async';
      img.onerror = () => img.remove();
      img.src = p.photo;
      f.photo.appendChild(img);
    }
    f.email.hidden = !p.email; if (p.email) f.email.href = 'mailto:' + p.email;
    f.tel.hidden   = !p.tel;   if (p.tel)   f.tel.href   = 'tel:' + p.tel;
  }

  function go(i) {
    idx = (i + group.length) % group.length;
    fill(JSON.parse(group[idx].dataset.profile));
    f.count.textContent = (idx + 1) + ' of ' + group.length;
    dlg.scrollTop = 0;
  }

  root.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-profile]');
    if (!trigger) return;
    // Navigate within the list the person was opened from (leaders, or the currently visible roster)
    group = [...trigger.closest('ul').querySelectorAll('[data-profile]')].filter((b) => !b.closest('li').hidden);
    idx = group.indexOf(trigger);
    try { go(idx); } catch (err) { return; }
    f.nav.hidden = group.length < 2;
    dlg.showModal();
  });

  $('dlgPrev').addEventListener('click', () => go(idx - 1));
  $('dlgNext').addEventListener('click', () => go(idx + 1));
  $('dlgClose').addEventListener('click', () => dlg.close());
  dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); }); // backdrop click
  dlg.addEventListener('keydown', (e) => {
    if (group.length < 2) return;
    if (e.key === 'ArrowRight') { e.preventDefault(); go(idx + 1); }
    if (e.key === 'ArrowLeft')  { e.preventDefault(); go(idx - 1); }
  });
  dlg.addEventListener('close', () => { if (group[idx]) group[idx].focus({ preventScroll: true }); });

  /* ---------- Search + department filter (synced to the URL) ---------- */
  const roster = $('roster');
  if (!roster) return;

  const items  = [...roster.children];
  const search = $('staffSearch');
  const chips  = [...document.querySelectorAll('#deptChips .sp-chip')];
  const none   = $('noResults');
  const count  = $('visibleCount');
  const reset  = $('resetFilters');
  let dept = '';

  function apply(updateUrl) {
    const q = search.value.toLowerCase().trim();
    let n = 0;
    items.forEach((li) => {
      const ok = (!q || li.dataset.search.includes(q)) && (!dept || li.dataset.department === dept);
      li.hidden = !ok;
      if (ok) n++;
    });
    count.textContent = n;
    none.classList.toggle('show', n === 0);
    roster.hidden = n === 0;
    chips.forEach((c) => c.setAttribute('aria-pressed', String(c.dataset.dept === dept)));

    if (updateUrl) {
      const url = new URL(location.href);
      q    ? url.searchParams.set('q', search.value.trim()) : url.searchParams.delete('q');
      dept ? url.searchParams.set('dept', dept)             : url.searchParams.delete('dept');
      history.replaceState(null, '', url);
    }
  }

  search.addEventListener('input', () => apply(true));
  chips.forEach((c) => c.addEventListener('click', () => { dept = c.dataset.dept; apply(true); }));
  reset.addEventListener('click', () => { search.value = ''; dept = ''; apply(true); search.focus(); });

  // "/" jumps to search
  document.addEventListener('keydown', (e) => {
    if (e.key !== '/' || e.metaKey || e.ctrlKey || e.altKey) return;
    if (e.target.matches('input,textarea,select,[contenteditable]') || dlg.open) return;
    e.preventDefault();
    search.focus();
  });

  // Restore state from ?q= and ?dept=
  const params = new URLSearchParams(location.search);
  search.value = params.get('q') || '';
  const wanted = (params.get('dept') || '').toLowerCase();
  dept = chips.some((c) => c.dataset.dept === wanted) ? wanted : '';
  apply(false);
})();
</script>
@endpush