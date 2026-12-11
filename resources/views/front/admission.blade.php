@php
    /* ============================================================
       ADMISSIONS PAGE — content comes from `page_contents` (cached)
       Cache key: admissions_page_content
       Flush after edits: Cache::forget('admissions_page_content')
       ============================================================ */
    $content = \Illuminate\Support\Facades\Cache::rememberForever('admissions_page_content', function () {
        return \Illuminate\Support\Facades\DB::table('page_contents')
            ->where('page', 'admissions')
            ->pluck('value', 'key')
            ->toArray();
    });

    $lines = function ($text) {
        return array_values(array_filter(
            array_map('trim', preg_split("/\r\n|\n|\r/", (string) $text))
        ));
    };

    // Replace tokens like {name}, {email} inside a success string
    $tokens = function ($text) {
        $name  = session('application_name')  ?: 'your child';
        $email = session('application_email') ?: 'your email';
        return str_replace(['{name}', '{email}'], [$name, $email], $text);
    };

    // Academic session, worked out from today's date (new session starts in September)
    $sessionStart = now()->month >= 9 ? now()->year : now()->year - 1;
    $session      = $sessionStart . '/' . ($sessionStart + 1);

    // Offline application form (Word). The file lives at public/file/GWISS Admission Forms..docx
    // or add a `download_form_url` item to the admissions page content to point elsewhere.
    $formUrl = $content['download_form_url'] ?? asset('file/' . rawurlencode('GWISS Admission Forms..docx'));

    // Admission procedure — same five steps as the welcome page (used when the CMS has no text for a step)
    $defaultSteps = [
        ['Apply Online', 'Complete the online application form below, or download the admission form, fill it in and bring it to the school.'],
        ['Entrance Exam', 'Sit the scheduled computer-based entrance examination in the school ICT centre.'],
        ['Interview', 'Meet the admissions team for a short interview with the student and parent.'],
        ['Offer', 'Successful candidates receive an admission letter.'],
        ['Enrol', 'Pay the fees and resume with your documents to join the GWISS family.'],
    ];

    // Offline submission details (editable from the CMS)
    $offlineAddress = $content['offline_address'] ?? 'Admissions Office, behind UNIZIK Teaching Hospital Permanent Site, Ozubulu, Ekwusigo L.G.A., Anambra State.';
    $offlineEmail   = $content['offline_email'] ?? 'info@gwiss.edu.ng';
    $offlineHours   = $content['offline_hours'] ?? 'Monday – Friday: 8:00 AM – 4:00 PM';
@endphp

@extends('layouts.app')

@section('title', 'Admissions — God\'s Wisdom International Secondary School')
@section('meta_description', $content['hero_lead'] ?? 'Apply for admission to God\'s Wisdom International Secondary School, Ozubulu.')
@section('og_title', 'Admissions Open — GWISS ' . $session . ' Session')
@section('og_description', 'Join a community where academic excellence and moral character walk hand in hand. Apply online or download the form today.')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Figtree:wght@400;500;600;700&display=swap');

/* ============================================================
   ADMISSIONS — GWISS brand: navy, crimson, silver, flame
   ============================================================ */
.admissions-page{
  --navy:#06304F; --navy-900:#041F36; --navy-700:#0B4270;
  --crimson:#9B0E16; --crimson-700:#7F0A12; --crimson-50:#FBEFF0;
  --flame:#F58A2E; --silver:#B9BEC6;
  --ink:#14212E; --muted:#5A6676; --paper:#F5F6F9; --line:#DCE1E8;
  --display:'Fraunces', Georgia, serif;
  --body:'Figtree', system-ui, -apple-system, sans-serif;
  background:#fff; color:var(--ink); font-family:var(--body); line-height:1.65; overflow-x:hidden;
}
.admissions-page *{ box-sizing:border-box; }
.admissions-page h1,.admissions-page h2,.admissions-page h3,.admissions-page h4{
  font-family:var(--display); color:var(--navy); line-height:1.15; font-weight:600; letter-spacing:-.01em; margin:0;
  overflow-wrap:break-word;
}
.admissions-page p{ margin:0; overflow-wrap:break-word; }
.admissions-page a{ text-decoration:none; }
.admissions-page :focus-visible{ outline:3px solid var(--flame); outline-offset:2px; }
.admissions-page .container{ width:min(1180px, 92%); margin-inline:auto; }
.admissions-page .section{ padding:clamp(56px,8vw,104px) 0; }
.admissions-page .section--paper{ background:var(--paper); }
.admissions-page .label{ display:block; color:var(--crimson); font-weight:700; font-size:.92rem; margin-bottom:10px; }
.admissions-page .sec-title{ font-size:clamp(1.8rem,3.6vw,2.8rem); }
.admissions-page .sec-lead{ margin-top:14px; color:var(--muted); font-size:1.02rem; max-width:52ch; }

/* ---------- Buttons ---------- */
.admissions-page .btn{
  display:inline-flex; align-items:center; justify-content:center; gap:8px;
  min-height:48px; padding:12px 26px; border-radius:999px; border:2px solid transparent;
  font:700 .95rem var(--body); cursor:pointer; white-space:nowrap;
  transition:transform .2s, background .2s, color .2s, border-color .2s, box-shadow .2s;
}
.admissions-page .btn:active{ transform:translateY(1px); }
.admissions-page .btn svg{ width:18px; height:18px; stroke:currentColor; fill:none; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; flex:none; }
.admissions-page .btn-flame{ background:var(--flame); color:var(--navy-900); }
.admissions-page .btn-flame:hover{ background:#ffa04f; box-shadow:0 10px 24px -10px rgba(245,138,46,.8); }
.admissions-page .btn-ghost{ color:#fff; border-color:rgba(255,255,255,.5); }
.admissions-page .btn-ghost:hover{ background:#fff; color:var(--navy); border-color:#fff; }
.admissions-page .btn-navy{ background:var(--navy); color:#fff; }
.admissions-page .btn-navy:hover{ background:var(--navy-700); }
.admissions-page .btn-crimson{ background:var(--crimson); color:#fff; }
.admissions-page .btn-crimson:hover{ background:var(--crimson-700); }
.admissions-page .btn-white{ background:#fff; color:var(--crimson); }
.admissions-page .btn-white:hover{ background:var(--paper); }
.admissions-page .btn-outline{ color:var(--navy); border-color:var(--line); background:#fff; }
.admissions-page .btn-outline:hover{ border-color:var(--navy); }

/* ---------- Hero ---------- */
.hero{ position:relative; background:var(--navy); color:#fff; overflow:hidden;
  padding:clamp(48px,8vw,104px) 0 clamp(96px,12vw,152px); }
.hero::before{ content:''; position:absolute; right:-170px; top:-170px; width:520px; height:520px;
  border-radius:50%; border:22px solid rgba(155,14,22,.7); pointer-events:none; }
.hero::after{ content:''; position:absolute; left:-120px; bottom:-220px; width:420px; height:420px;
  border-radius:50%; border:1px solid rgba(185,190,198,.25); pointer-events:none; }
.hero-grid{ position:relative; z-index:2; display:grid; gap:40px; align-items:center; }
@media (min-width:900px){ .hero-grid{ grid-template-columns:1.3fr .7fr; gap:56px; } }
.crumb{ display:flex; gap:8px; flex-wrap:wrap; font-size:.86rem; color:var(--silver); margin-bottom:22px; }
.crumb a{ color:#fff; }
.crumb a:hover{ text-decoration:underline; }
.status{ display:inline-flex; align-items:center; gap:10px; padding:7px 16px; border-radius:999px;
  background:rgba(255,255,255,.1); font-size:.88rem; font-weight:600; margin-bottom:22px; }
.status .dot{ width:9px; height:9px; border-radius:50%; background:var(--flame); box-shadow:0 0 0 4px rgba(245,138,46,.25); }
.hero h1{ color:#fff; font-size:clamp(2.3rem,5.4vw,4.2rem); max-width:15ch; }
.hero .lead{ margin-top:20px; max-width:56ch; color:#D3DBE5; font-size:clamp(1rem,1.4vw,1.16rem); }
.hero-actions{ display:flex; gap:12px; flex-wrap:wrap; margin-top:30px; }
.hero-badge{ display:none; }
@media (min-width:900px){ .hero-badge{ display:block; } }
.hero-badge img{ display:block; width:min(340px,100%); margin-inline:auto;
  filter:drop-shadow(0 24px 40px rgba(0,0,0,.4)); animation:settle .9s cubic-bezier(.2,.7,.2,1) both; }
@keyframes settle{ from{ opacity:0; transform:scale(.94) rotate(-3deg); } to{ opacity:1; transform:none; } }

/* ---------- Quick facts ---------- */
.facts{ position:relative; z-index:3; margin-top:-64px; }
.facts-card{ display:grid; grid-template-columns:repeat(2,1fr); background:#fff; border-radius:20px;
  box-shadow:0 24px 60px -24px rgba(4,31,54,.35); overflow:hidden; border:1px solid var(--line); }
@media (min-width:760px){ .facts-card{ grid-template-columns:repeat(4,1fr); } }
.fact{ padding:clamp(20px,3vw,32px) 20px; text-align:center; border-top:1px solid var(--line); border-left:1px solid var(--line); }
.fact:nth-child(-n+2){ border-top:0; }
.fact:nth-child(odd){ border-left:0; }
@media (min-width:760px){ .fact{ border-top:0 !important; border-left:1px solid var(--line) !important; } .fact:first-child{ border-left:0 !important; } }
.fact b{ display:block; font-family:var(--display); font-size:clamp(1.8rem,3.6vw,2.7rem); color:var(--crimson); line-height:1.1; }
.fact span{ display:block; margin-top:6px; font-size:.9rem; color:var(--muted); }

/* ---------- Split layout ---------- */
.split{ display:grid; gap:40px; }
@media (min-width:960px){
  .split{ grid-template-columns:5fr 7fr; gap:80px; }
  .split .sticky{ position:sticky; top:110px; align-self:start; }
}

/* ---------- Process timeline ---------- */
.timeline{ list-style:none; margin:0; padding:0; position:relative; }
.timeline::before{ content:''; position:absolute; left:23px; top:10px; bottom:10px; width:2px; background:var(--line); }
.tl-item{ position:relative; padding:0 0 30px 72px; }
.tl-item:last-child{ padding-bottom:0; }
.tl-num{ position:absolute; left:0; top:0; width:48px; height:48px; border-radius:50%;
  background:var(--navy); color:#fff; font:600 1.15rem var(--display);
  display:grid; place-items:center; box-shadow:0 0 0 7px #fff; }
.tl-item:first-child .tl-num{ background:var(--crimson); }
.tl-item h4{ font-size:1.25rem; padding-top:10px; }
.tl-item p{ margin-top:6px; color:var(--muted); }
.tl-item .tl-link{ display:inline-block; margin-top:8px; color:var(--crimson); font-weight:700; font-size:.94rem; text-decoration:underline; text-decoration-color:var(--flame); text-decoration-thickness:2px; text-underline-offset:4px; }
.tl-item .tl-link:hover{ color:var(--crimson-700); }

/* ---------- Requirements ---------- */
.req-card{ background:#fff; border:1px solid var(--line); border-radius:24px; overflow:hidden;
  display:grid; box-shadow:0 20px 50px -30px rgba(4,31,54,.3); }
@media (min-width:860px){ .req-card{ grid-template-columns:1fr 1fr; } .req-col + .req-col{ border-left:1px solid var(--line); } }
.req-col{ padding:clamp(26px,4vw,48px); }
.req-col + .req-col{ border-top:1px solid var(--line); background:var(--crimson-50); }
@media (min-width:860px){ .req-col + .req-col{ border-top:0; } }
.req-col h3{ font-size:1.5rem; }
.req-col .sub{ margin:8px 0 22px; color:var(--muted); font-size:.95rem; }
.ticks{ list-style:none; margin:0; padding:0; display:grid; gap:14px; }
.ticks li{ position:relative; padding-left:34px; line-height:1.5; }
.ticks li::before{ content:'✓'; position:absolute; left:0; top:1px; width:22px; height:22px; border-radius:50%;
  background:var(--navy); color:#fff; font-size:.76rem; font-weight:700; display:grid; place-items:center; }
.req-col + .req-col .ticks li::before{ background:var(--crimson); }

/* ---------- Why GWISS ---------- */
.why-head{ display:grid; gap:18px 64px; align-items:end; margin-bottom:clamp(28px,5vw,52px); }
@media (min-width:900px){ .why-head{ grid-template-columns:1.1fr 1fr; } }
.why-head .sec-lead{ margin-top:0; }
.why-grid{ display:grid; gap:18px; }
@media (min-width:640px){ .why-grid{ grid-template-columns:repeat(2,1fr); } }
@media (min-width:980px){ .why-grid{ grid-template-columns:repeat(3,1fr); } }
.why-card{ position:relative; display:flex; flex-direction:column; gap:12px; padding:clamp(24px,3vw,34px); background:#fff;
  border:1px solid var(--line); border-radius:22px; overflow:hidden; transition:transform .3s, box-shadow .3s, border-color .3s; }
.why-card::after{ content:''; position:absolute; right:-40px; top:-40px; width:130px; height:130px; border-radius:50%;
  background:radial-gradient(circle,rgba(245,138,46,.18),transparent 70%); transition:transform .4s; }
@media (hover:hover){ .why-card:hover{ transform:translateY(-6px); border-color:var(--navy); box-shadow:0 28px 50px -28px rgba(4,31,54,.45); } .why-card:hover::after{ transform:scale(1.4); } }
.why-ico{ width:52px; height:52px; border-radius:16px; background:var(--navy); color:var(--flame); display:grid; place-items:center; }
.why-ico svg{ width:26px; height:26px; stroke:currentColor; fill:none; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
.why-card:nth-child(3n+2) .why-ico{ background:var(--crimson); color:#fff; }
.why-card h3{ font-size:1.3rem; }
.why-card p{ color:var(--muted); font-size:.96rem; }
.why-help{ display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:18px 32px; margin-top:clamp(24px,4vw,40px);
  padding:clamp(22px,3vw,32px) clamp(24px,3.4vw,40px); border-radius:22px; background:var(--navy); color:#D3DBE5; position:relative; overflow:hidden; }
.why-help::before{ content:''; position:absolute; right:-60px; bottom:-90px; width:240px; height:240px; border-radius:50%; border:16px solid rgba(155,14,22,.6); }
.why-help > *{ position:relative; }
.why-help h3{ color:#fff; font-size:1.4rem; }
.why-help p{ margin-top:6px; max-width:56ch; color:#C2CCD8; }
.why-help .btn-row{ display:flex; gap:12px; flex-wrap:wrap; }

/* ---------- Entrance exam ---------- */
.exam{ background:var(--navy-900); color:#fff; }
.exam .label{ color:var(--flame); }
.exam h2{ color:#fff; font-size:clamp(1.8rem,3.6vw,2.8rem); }
.exam .intro{ margin-top:16px; color:#B9C5D3; max-width:48ch; }
.exam-grid{ display:grid; gap:0; border:1px solid rgba(255,255,255,.14); border-radius:20px; overflow:hidden; }
@media (min-width:640px){ .exam-grid{ grid-template-columns:1fr 1fr; } }
.exam-item{ padding:28px; border-top:1px solid rgba(255,255,255,.14); }
.exam-item:first-child{ border-top:0; }
@media (min-width:640px){
  .exam-item{ border-top:0; }
  .exam-item:nth-child(n+3){ border-top:1px solid rgba(255,255,255,.14); }
  .exam-item:nth-child(even){ border-left:1px solid rgba(255,255,255,.14); }
}
.exam-item svg{ width:28px; height:28px; stroke:var(--flame); fill:none; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
.exam-item b{ display:block; margin:14px 0 6px; font:600 1.15rem var(--display); color:#fff; }
.exam-item span{ color:#B9C5D3; font-size:.94rem; line-height:1.55; }

/* ---------- FAQ ---------- */
.faq{ display:grid; gap:12px; }
.faq-item{ background:#fff; border:1px solid var(--line); border-radius:16px; transition:border-color .25s, box-shadow .25s; }
.faq-item.open{ border-color:var(--navy); box-shadow:0 14px 32px -22px rgba(4,31,54,.5); }
.faq-q{ width:100%; display:flex; align-items:center; justify-content:space-between; gap:16px; text-align:left;
  padding:18px 22px; min-height:60px; background:transparent; border:0; cursor:pointer;
  font:600 1.08rem var(--display); color:var(--navy); }
.faq-q .plus{ position:relative; flex:0 0 30px; width:30px; height:30px; border-radius:50%; background:var(--paper); transition:background .25s, color .25s; color:var(--navy); }
.faq-q .plus::before,.faq-q .plus::after{ content:''; position:absolute; top:50%; left:50%; background:currentColor; border-radius:2px; transform:translate(-50%,-50%); transition:opacity .25s; }
.faq-q .plus::before{ width:12px; height:2px; }
.faq-q .plus::after{ width:2px; height:12px; }
.faq-item.open .plus{ background:var(--crimson); color:#fff; }
.faq-item.open .plus::after{ opacity:0; }
.faq-a{ overflow:hidden; max-height:0; transition:max-height .35s ease; }
.faq-a-inner{ padding:0 22px 22px; color:var(--muted); }

/* ---------- Offline application (download form) ---------- */
.offline-card{ display:grid; gap:0; background:#fff; border:1px solid var(--line); border-radius:24px; overflow:hidden;
  box-shadow:0 20px 50px -30px rgba(4,31,54,.3); }
@media (min-width:900px){ .offline-card{ grid-template-columns:5fr 7fr; } }
.offline-intro{ padding:clamp(28px,4vw,48px); background:var(--navy); color:#D3DBE5; display:flex; flex-direction:column; gap:16px; justify-content:center; }
.offline-intro .label{ color:var(--flame); margin-bottom:0; }
.offline-intro h2{ color:#fff; font-size:clamp(1.6rem,3vw,2.3rem); }
.offline-intro p{ color:#C2CCD8; }
.offline-file{ display:flex; align-items:center; gap:14px; padding:14px 16px; margin-top:6px; border:1px solid rgba(255,255,255,.2); border-radius:14px; background:rgba(255,255,255,.06); }
.offline-file .of-icon{ flex:0 0 44px; width:44px; height:44px; border-radius:10px; background:var(--crimson); color:#fff; display:grid; place-items:center; font:700 .8rem var(--body); letter-spacing:.04em; }
.offline-file b{ display:block; color:#fff; font-size:.98rem; }
.offline-file span{ font-size:.82rem; color:#AEBBCB; }
.offline-intro .btn{ align-self:flex-start; margin-top:6px; }
.offline-steps{ padding:clamp(28px,4vw,48px); }
.offline-steps h3{ font-size:1.35rem; margin-bottom:20px; }
.offline-steps ol{ list-style:none; counter-reset:of; margin:0; padding:0; display:grid; gap:16px; }
.offline-steps li{ counter-increment:of; position:relative; padding-left:48px; color:var(--muted); }
.offline-steps li::before{ content:counter(of); position:absolute; left:0; top:0; width:34px; height:34px; border-radius:50%; background:var(--navy); color:#fff; font:600 1rem var(--display); display:grid; place-items:center; }
.offline-steps li b{ display:block; color:var(--navy); }
.offline-where{ display:grid; gap:0; margin-top:26px; border:1px solid var(--line); border-radius:14px; overflow:hidden; }
.offline-where div{ padding:12px 16px; border-top:1px solid var(--line); font-size:.92rem; }
.offline-where div:first-child{ border-top:0; }
.offline-where dt{ font-weight:700; color:var(--navy); }
.offline-where dd{ margin:2px 0 0; color:var(--muted); overflow-wrap:anywhere; }
.offline-where a{ color:var(--crimson); font-weight:600; }

/* Compact download banner above the online form */
.apply-offline{ position:relative; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px 24px;
  margin-bottom:24px; padding:18px 22px; border-radius:16px; background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.2); color:#D3DBE5; }
.apply-offline b{ display:block; color:#fff; font-size:1.02rem; }
.apply-offline span{ font-size:.92rem; }

/* ============================================================
   APPLICATION
   ============================================================ */
.apply-wrap{ background:var(--navy); position:relative; overflow:hidden; }
.apply-wrap::before{ content:''; position:absolute; left:-180px; top:-180px; width:460px; height:460px; border-radius:50%;
  border:20px solid rgba(155,14,22,.55); pointer-events:none; }
.apply-head{ position:relative; max-width:680px; margin-bottom:clamp(28px,5vw,48px); }
.apply-head .label{ color:var(--flame); }
.apply-head h2{ color:#fff; font-size:clamp(1.8rem,3.8vw,3rem); }
.apply-head p{ margin-top:14px; color:#C2CCD8; }

.apply-layout{ position:relative; display:grid; gap:28px; align-items:start; }
@media (min-width:980px){ .apply-layout{ grid-template-columns:1fr 360px; gap:32px; } }

.apply-errors{ position:relative; margin-bottom:24px; padding:16px 20px; border-radius:14px;
  background:#fff; border-left:5px solid var(--crimson); color:var(--crimson-700); font-size:.95rem; }
.apply-errors b{ display:block; margin-bottom:6px; }
.apply-errors ul{ margin:0 0 0 18px; padding:0; }

/* Progress rail */
.step-rail{ display:flex; gap:8px; margin-bottom:18px; }
.step-rail .step{ flex:1; min-width:0; padding-top:12px; border-top:4px solid rgba(255,255,255,.22);
  color:#9FB0C3; font-size:.84rem; font-weight:600; transition:border-color .3s, color .3s; }
.step-rail .step-dot{ display:none; }
.step-rail .step-label{ white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.step-rail .step.completed{ border-color:var(--flame); color:#fff; }
.step-rail .step.active{ border-color:#fff; color:#fff; }
.step-rail .step.completed .step-label::before{ content:'✓ '; color:var(--flame); }
@media (max-width:640px){ .step-rail .step-label{ font-size:.72rem; } }

.apply-card{ background:#fff; border-radius:24px; padding:clamp(24px,4vw,48px); box-shadow:0 40px 80px -40px rgba(0,0,0,.6); }
.form-step{ display:none; }
.form-step.active{ display:block; animation:stepIn .4s ease; }
@keyframes stepIn{ from{ opacity:0; transform:translateX(14px); } to{ opacity:1; transform:none; } }
.step-head{ margin-bottom:26px; padding-bottom:20px; border-bottom:1px solid var(--line); }
.step-head .step-num{ color:var(--crimson); font-weight:700; font-size:.9rem; margin-bottom:6px; }
.step-head h3{ font-size:clamp(1.4rem,2.6vw,1.9rem); }
.step-head p{ margin-top:8px; color:var(--muted); max-width:54ch; }

.field-row{ display:grid; gap:0 18px; }
@media (min-width:600px){ .field-row.two{ grid-template-columns:1fr 1fr; } }
.field{ display:flex; flex-direction:column; gap:7px; min-width:0; margin-bottom:18px; }
.field > label, .field > .flabel{ display:flex; justify-content:space-between; gap:8px; font-size:.92rem; font-weight:600; color:var(--navy); }
.field .req{ color:var(--crimson); }
.field .opt{ color:var(--muted); font-weight:500; font-size:.82rem; }
.field input:not([type=file]), .field select, .field textarea{
  width:100%; min-height:50px; padding:12px 16px; border:1.5px solid var(--line); border-radius:12px;
  background:#fff; color:var(--ink); font:500 16px var(--body); transition:border-color .2s, box-shadow .2s; }
.field textarea{ resize:vertical; min-height:100px; }
.field input:focus, .field select:focus, .field textarea:focus{ outline:none; border-color:var(--navy); box-shadow:0 0 0 4px rgba(6,48,79,.14); }
.field-invalid input, .field-invalid select, .field-invalid textarea{ border-color:var(--crimson) !important; background:var(--crimson-50) !important; }
.field-invalid > .doc-row{ border-color:var(--crimson); background:var(--crimson-50); }

.radio-group{ display:grid; gap:10px; }
@media (min-width:600px){ .radio-group.three{ grid-template-columns:repeat(3,1fr); } }
.radio-card{ position:relative; display:flex; align-items:center; gap:12px; padding:14px 16px; min-height:54px;
  border:1.5px solid var(--line); border-radius:12px; cursor:pointer; background:#fff; transition:border-color .2s, background .2s; }
.radio-card:hover{ border-color:var(--navy); }
.radio-card input{ position:absolute; opacity:0; pointer-events:none; }
.radio-card .rc-mark{ flex:0 0 20px; width:20px; height:20px; border-radius:50%; border:2px solid var(--silver); background:#fff; transition:all .2s; }
.radio-card input:checked ~ .rc-mark{ border-color:var(--navy); background:radial-gradient(circle, var(--navy) 0 5px, #fff 6px); }
.radio-card:has(input:checked){ border-color:var(--navy); background:#F0F5FA; }
.radio-card:has(input:focus-visible){ outline:3px solid var(--flame); outline-offset:2px; }
.radio-card .rc-body b{ font-size:.96rem; color:var(--navy); }

/* Document rows */
.doc-row{ display:flex; align-items:center; gap:14px; padding:12px 14px; border:1.5px dashed var(--silver); border-radius:12px; cursor:pointer; background:#fff; transition:border-color .2s, background .2s; }
.doc-row:hover{ border-color:var(--navy); background:#F7FAFD; }
.doc-row:has(input:focus-visible){ outline:3px solid var(--flame); outline-offset:2px; }
.doc-row .du-icon{ flex:0 0 40px; width:40px; height:40px; border-radius:10px; background:var(--paper); display:grid; place-items:center; }
.doc-row .du-icon svg{ width:20px; height:20px; stroke:var(--navy); fill:none; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
.doc-row .du-text{ flex:1; min-width:0; display:flex; flex-direction:column; }
.doc-row .du-name{ font-size:.95rem; font-weight:600; color:var(--navy); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.doc-row .du-hint{ font-size:.8rem; color:var(--muted); }
.doc-row .du-pick{ flex:0 0 auto; padding:7px 16px; border-radius:999px; background:var(--navy); color:#fff; font-size:.85rem; font-weight:700; }
.doc-row input{ display:none; }

.info-note{ display:flex; gap:12px; padding:14px 16px; margin-bottom:18px; background:#F0F5FA; border-radius:12px; font-size:.92rem; color:var(--muted); }
.info-note b{ color:var(--navy); }
.info-note a{ color:var(--crimson); font-weight:700; text-decoration:underline; text-underline-offset:3px; }
.declaration{ padding:22px; margin-bottom:18px; background:var(--paper); border-radius:16px; }
.declaration h4{ font-size:1.15rem; margin-bottom:10px; }
.declaration p{ color:var(--muted); font-size:.94rem; margin-bottom:14px; }
.checkbox-row{ display:flex; gap:12px; align-items:flex-start; padding:14px 16px; background:#fff; border:1.5px solid var(--line); border-radius:12px; cursor:pointer; }
.checkbox-row:hover{ border-color:var(--navy); }
.checkbox-row input{ margin-top:3px; width:20px; height:20px; accent-color:var(--navy); flex:0 0 auto; }
.checkbox-row span{ font-size:.95rem; }

.form-nav{ display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-top:26px; padding-top:22px; border-top:1px solid var(--line); }
.form-nav .nav-info{ color:var(--muted); font-size:.88rem; order:3; width:100%; text-align:center; }
@media (min-width:640px){ .form-nav .nav-info{ order:2; width:auto; } }
.nav-btn{ display:inline-flex; align-items:center; justify-content:center; min-height:50px; padding:12px 28px; border-radius:999px; border:2px solid transparent; font:700 .95rem var(--body); cursor:pointer; transition:background .2s, border-color .2s; }
.nav-btn-primary{ background:var(--navy); color:#fff; }
.nav-btn-primary:hover{ background:var(--navy-700); }
.nav-btn-submit{ background:var(--crimson); color:#fff; }
.nav-btn-submit:hover{ background:var(--crimson-700); }
.nav-btn-secondary{ background:#fff; color:var(--navy); border-color:var(--line); }
.nav-btn-secondary:hover{ border-color:var(--navy); }

/* Summary sidebar */
.receipt{ background:#fff; border-radius:24px; overflow:hidden; box-shadow:0 40px 80px -40px rgba(0,0,0,.6); }
@media (min-width:980px){ .receipt{ position:sticky; top:100px; } }
.receipt-head{ display:flex; align-items:center; justify-content:space-between; gap:14px; padding:22px 24px; background:var(--crimson); color:#fff; }
.receipt-head h3{ color:#fff; font-size:1.25rem; }
.receipt-head p{ margin-top:3px; font-size:.82rem; color:#F6D5D8; }
.receipt-head .rh-seal{ flex:0 0 44px; width:44px; height:44px; border-radius:50%; background:#fff; color:var(--crimson); font:700 .95rem var(--display); display:grid; place-items:center; }
.receipt-body{ padding:8px 24px 24px; }
.receipt-ref{ display:flex; justify-content:space-between; align-items:center; gap:10px; margin:16px 0 4px; padding:10px 14px; background:var(--paper); border-radius:10px; font-size:.84rem; }
.receipt-ref .rr-label{ color:var(--muted); }
.receipt-ref .rr-value{ font-family:ui-monospace, Menlo, monospace; font-weight:700; color:var(--navy); }
.receipt-section{ padding:14px 0; border-bottom:1px solid var(--line); }
.receipt-section .rs-label{ font-size:.82rem; color:var(--muted); margin-bottom:2px; }
.receipt-section .rs-value{ font-weight:600; color:var(--navy); word-break:break-word; }
.receipt-section .rs-value.empty{ color:var(--silver); font-weight:500; }
.receipt-total{ display:flex; justify-content:space-between; align-items:baseline; margin-top:18px; }
.receipt-total .rt-label{ font-weight:600; color:var(--navy); }
.receipt-total .rt-value{ font:600 1.6rem var(--display); color:var(--crimson); }
.receipt-foot{ margin-top:14px; font-size:.84rem; color:var(--muted); }

/* Success */
.apply-success{ position:relative; max-width:720px; margin:0 auto; padding:clamp(36px,6vw,64px) clamp(24px,5vw,56px); background:#fff; border-radius:28px; text-align:center; box-shadow:0 40px 80px -40px rgba(0,0,0,.6); }
.as-seal{ width:84px; height:84px; margin:0 auto 22px; border-radius:50%; background:var(--navy); color:#fff; display:grid; place-items:center; font-size:2.2rem; box-shadow:0 0 0 8px #E5EDF4; animation:settle .7s cubic-bezier(.2,.7,.2,1) both; }
.apply-success h2{ font-size:clamp(1.8rem,4vw,2.6rem); margin-bottom:14px; }
.as-lead{ max-width:50ch; margin:0 auto 28px; color:var(--muted); font-size:1.04rem; }
.as-lead b{ color:var(--navy); }
.as-ref{ display:inline-flex; flex-direction:column; align-items:center; gap:6px; padding:16px 32px; margin-bottom:28px; background:var(--paper); border:1px solid var(--line); border-radius:16px; }
.as-ref-label{ font-size:.88rem; color:var(--muted); }
.as-ref-value{ font:700 1.5rem ui-monospace, Menlo, monospace; color:var(--navy); letter-spacing:.04em; }
.as-ref-copy{ margin-top:4px; padding:6px 16px; border-radius:999px; border:1.5px solid var(--line); background:#fff; color:var(--navy); font:600 .85rem var(--body); cursor:pointer; }
.as-ref-copy:hover{ border-color:var(--navy); }
.as-next{ text-align:left; max-width:54ch; margin:0 auto 30px; padding:24px; background:var(--paper); border-radius:18px; }
.as-next h3{ font-size:1.25rem; margin-bottom:16px; }
.as-next ol{ list-style:none; counter-reset:an; margin:0; padding:0; display:grid; gap:14px; }
.as-next li{ counter-increment:an; position:relative; padding-left:40px; color:var(--muted); }
.as-next li::before{ content:counter(an); position:absolute; left:0; top:0; width:28px; height:28px; border-radius:50%; background:var(--navy); color:#fff; font-weight:700; font-size:.85rem; display:grid; place-items:center; }
.as-next li b{ color:var(--navy); }
.as-actions{ display:flex; gap:12px; justify-content:center; flex-wrap:wrap; margin-bottom:22px; }
.as-note{ padding-top:20px; border-top:1px solid var(--line); font-size:.9rem; color:var(--muted); }
.as-note a{ color:var(--crimson); font-weight:700; }

/* ---------- Closing CTA ---------- */
.cta{ background:var(--crimson); color:#fff; text-align:center; }
.cta .label{ color:#FFD9B3; }
.cta h2{ color:#fff; font-size:clamp(1.8rem,4vw,3rem); max-width:20ch; margin:0 auto; }
.cta p{ max-width:52ch; margin:16px auto 28px; color:#F6D5D8; }
.cta .btn-row{ display:flex; gap:12px; justify-content:center; flex-wrap:wrap; }

/* ============================================================
   DESIGN REFINEMENTS
   ============================================================ */
.admissions-page{ scroll-behavior:smooth; }
.admissions-page section[id]{ scroll-margin-top:calc(var(--nav-h,0px) + 64px); }
.admissions-page .label{ display:inline-flex; align-items:center; gap:10px; text-transform:uppercase; letter-spacing:.14em; font-size:.78rem; }
.admissions-page .label::before{ content:''; width:28px; height:2px; background:currentColor; border-radius:2px; }
.admissions-page .cta .label{ justify-content:center; }

/* Reveal on scroll (only when JS is on) */
.admissions-page.js [data-reveal]{ opacity:0; transform:translateY(22px); transition:opacity .7s cubic-bezier(.22,.61,.36,1), transform .7s cubic-bezier(.22,.61,.36,1); transition-delay:var(--d,0ms); }
.admissions-page.js [data-reveal].is-in{ opacity:1; transform:none; }

/* Hero */
.hero{ background:
  radial-gradient(700px 420px at 85% 10%, rgba(245,138,46,.22), transparent 60%),
  radial-gradient(600px 400px at 0% 100%, rgba(24,92,150,.45), transparent 60%), var(--navy); }
.hero-bg-grid{ position:absolute; inset:0; z-index:1; pointer-events:none; opacity:.7;
  background-image:linear-gradient(rgba(255,255,255,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.05) 1px,transparent 1px);
  background-size:56px 56px; -webkit-mask-image:radial-gradient(ellipse at 70% 30%,#000,transparent 70%); mask-image:radial-gradient(ellipse at 70% 30%,#000,transparent 70%); }
.hero h1{ max-width:14ch; letter-spacing:-.025em; }
.hero-card{ position:relative; padding:clamp(22px,3vw,30px); border-radius:26px; background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.22);
  -webkit-backdrop-filter:blur(14px); backdrop-filter:blur(14px); box-shadow:0 40px 80px -40px rgba(0,0,0,.7); animation:settle .9s cubic-bezier(.2,.7,.2,1) both; }
.hero-card-top{ display:flex; align-items:center; gap:14px; padding-bottom:18px; margin-bottom:6px; border-bottom:1px solid rgba(255,255,255,.18); }
.hero-card-top img{ width:56px; height:56px; object-fit:contain; flex:none; filter:drop-shadow(0 8px 14px rgba(0,0,0,.4)); }
.hero-card-top b{ display:block; font:600 1.15rem var(--display); color:#fff; line-height:1.2; }
.hero-card-top span{ font-size:.84rem; color:#C2CCD8; }
.hero-card dl{ margin:0; }
.hero-card dl div{ display:flex; justify-content:space-between; gap:16px; padding:12px 0; border-bottom:1px solid rgba(255,255,255,.12); font-size:.92rem; }
.hero-card dt{ color:#B9C5D3; }
.hero-card dd{ margin:0; font-weight:700; color:#fff; text-align:right; }
.hero-card .btn{ width:100%; margin-top:18px; }

/* In-page navigation */
.subnav{ position:sticky; top:var(--nav-h,0px); z-index:30; margin-top:28px; }
.subnav-inner{ display:flex; gap:6px; overflow-x:auto; scrollbar-width:none; padding:8px; border-radius:999px; background:rgba(255,255,255,.92);
  -webkit-backdrop-filter:blur(12px); backdrop-filter:blur(12px); border:1px solid var(--line); box-shadow:0 14px 34px -22px rgba(4,31,54,.5); }
.subnav-inner::-webkit-scrollbar{ display:none; }
.subnav a{ flex:none; padding:9px 18px; border-radius:999px; font-weight:600; font-size:.9rem; color:var(--navy); transition:background .2s, color .2s; }
.subnav a:hover{ background:var(--paper); }
.subnav a[aria-current="true"]{ background:var(--navy); color:#fff; }
.subnav a.is-apply{ margin-left:auto; background:var(--crimson); color:#fff; }
.subnav a.is-apply:hover{ background:var(--crimson-700); }

/* Facts */
.fact b{ background:linear-gradient(120deg,var(--crimson),#C4262E); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; }

/* Process: card timeline */
.timeline::before{ display:none; }
.tl-item{ padding:22px 26px 22px 88px; margin-bottom:14px; background:#fff; border:1px solid var(--line); border-radius:20px; transition:transform .3s, box-shadow .3s, border-color .3s; }
.tl-item:last-child{ padding-bottom:22px; margin-bottom:0; }
@media (hover:hover){ .tl-item:hover{ transform:translateX(6px); border-color:var(--navy); box-shadow:0 22px 44px -28px rgba(4,31,54,.45); } }
.tl-num{ left:22px; top:22px; box-shadow:0 0 0 5px #EEF2F7; }
.tl-item:first-child .tl-num{ box-shadow:0 0 0 5px var(--crimson-50); }
.tl-item h4{ padding-top:2px; }
.timeline{ counter-reset:none; }

/* Requirements */
.req-card{ border-radius:28px; }
.req-col h3{ position:relative; padding-bottom:14px; }
.req-col h3::after{ content:''; position:absolute; left:0; bottom:0; width:44px; height:3px; border-radius:3px; background:var(--flame); }

/* Exam cards */
.exam{ position:relative; overflow:hidden; }
.exam::before{ content:''; position:absolute; right:-160px; top:-160px; width:420px; height:420px; border-radius:50%; border:18px solid rgba(155,14,22,.45); pointer-events:none; }
.exam .container{ position:relative; }
.exam-item{ transition:background .3s; }
@media (hover:hover){ .exam-item:hover{ background:rgba(255,255,255,.05); } }

/* Application */
.apply-card{ position:relative; overflow:hidden; }
.apply-card::before{ content:''; position:absolute; left:0; right:0; top:0; height:6px; background:linear-gradient(90deg,var(--crimson),var(--flame)); }
.step-rail .step{ display:flex; flex-direction:column; align-items:flex-start; }
.step-rail .step-dot{ display:grid; place-items:center; width:28px; height:28px; margin-bottom:8px; border-radius:50%; background:rgba(255,255,255,.14); color:#fff; font-size:.8rem; font-weight:700; transition:background .3s, color .3s; }
.step-rail .step.active .step-dot{ background:#fff; color:var(--navy); }
.step-rail .step.completed .step-dot{ background:var(--flame); color:var(--navy-900); }
.step-rail .step.completed .step-label::before{ content:''; }
.step-rail .step-label{ max-width:100%; }
.receipt-head{ background:linear-gradient(135deg,var(--crimson),#B5121C); }

/* Mobile apply bar */
.apply-bar{ position:fixed; left:12px; right:12px; bottom:12px; z-index:45; display:none; align-items:center; justify-content:space-between; gap:12px;
  padding:9px 9px 9px 20px; border-radius:999px; background:rgba(4,31,54,.95); -webkit-backdrop-filter:blur(10px); backdrop-filter:blur(10px);
  color:#fff; font-weight:600; font-size:.9rem; box-shadow:0 18px 40px -12px rgba(0,0,0,.6); transform:translateY(150%); transition:transform .35s; }
.apply-bar.show{ transform:none; }
.apply-bar .btn{ min-height:42px; padding:8px 20px; }
@media (max-width:700px){ .apply-bar{ display:flex; } .subnav{ margin-top:20px; } }

@media (prefers-reduced-motion: reduce){
  .admissions-page *, .admissions-page *::before, .admissions-page *::after{ animation:none !important; transition:none !important; }
  .admissions-page.js [data-reveal]{ opacity:1; transform:none; }
}
@media print{
  .hero, .facts, .subnav, .apply-bar, .exam, .cta, .step-rail, .apply-offline{ display:none !important; }
  .apply-wrap{ background:#fff; }
  .apply-card, .receipt{ box-shadow:none !important; border:1px solid #ccc !important; }
}
</style>
@endpush


@section('content')
@php
  $whyDefaults = [
    ['Boarding that feels like home', 'Resident house parents, a steady daily routine and supervised evening study build independence and lifelong friendships.', 'M3 11l9-8 9 8M5 10v10h14V10M10 20v-6h4v6'],
    ['Faith at the centre', 'Morning devotion, weekly chapel and Bible study shape character alongside academics.', 'M12 3v18M7 8h10'],
    ['Two curricula, one community', 'A Nigerian programme for WAEC, NECO and JAMB, with an IGCSE pathway for global competence.', 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z M4 19.5V21h16'],
    ['CBT-ready from day one', 'Timed online practice and instant analytics prepare every scholar for computer-based exams.', 'M3 5h18v12H3zM8 21h8M12 17v4'],
    ['Mentors who know your child', 'Every scholar belongs to a house, and every house has a mentor who knows each student by name.', 'M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM3 20c0-4 2.5-6 6-6s6 2 6 6M17 11a2.5 2.5 0 1 0 0-5M17 14c2.5 0 4 2 4 5'],
    ['Values that last: GLIDE', 'Global citizenship, Leadership, Integrity, Discipline and Excellence guide every lesson and every day.', 'M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z'],
  ];
  $examIcons = [
    '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z"/><path d="M4 19.5V21h16"/>',
    '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
    '<path d="M3 20h18M6 20v-6M11 20V6M16 20v-9"/>',
  ];
  $downloadIcon = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M4 20h16"/></svg>';
@endphp
<div class="admissions-page">
<script>document.currentScript.parentElement.classList.add('js');</script>

  {{-- ============ HERO ============ --}}
  <section class="hero">
    <div class="hero-bg-grid" aria-hidden="true"></div>
    <div class="container hero-grid">
      <div>
        <nav class="crumb" aria-label="Breadcrumb">
          <a href="{{ url('/') }}">Home</a><span>/</span><span>Admissions</span>
        </nav>
        <p class="status"><span class="dot"></span>{{ $content['hero_status'] ?? ($session . ' applications now open') }}</p>
        <h1>{{ $content['hero_heading'] ?? 'Begin Your Journey at GWISS.' }}</h1>
        <p class="lead">{{ $content['hero_lead'] ?? '' }}</p>
        <div class="hero-actions">
          <a href="#apply" class="btn btn-flame">{{ $content['hero_cta_primary'] ?? 'Start application' }}</a>
          <a href="{{ $formUrl }}" class="btn btn-ghost" download>{!! $downloadIcon !!} {{ $content['hero_cta_download'] ?? 'Download form (Word)' }}</a>
          <a href="#requirements" class="btn btn-ghost">{{ $content['hero_cta_secondary'] ?? 'See requirements' }}</a>
        </div>
      </div>
      <aside class="hero-card" aria-label="Admission at a glance">
        <div class="hero-card-top">
          <img src="{{ asset('images/gwiss-logo.png') }}" alt="" onerror="this.remove()">
          <div><b>Admission at a glance</b><span>{{ $session }} session</span></div>
        </div>
        <dl>
          <div><dt>Classes open</dt><dd>{{ $content['glance_classes'] ?? 'JSS 1 – SSS 1' }}</dd></div>
          <div><dt>Entrance exam</dt><dd>{{ $content['glance_exam'] ?? 'CBT, scheduled Saturdays' }}</dd></div>
          <div><dt>Boarding</dt><dd>{{ $content['glance_boarding'] ?? 'Day, full or weekly' }}</dd></div>
          <div><dt>Apply</dt><dd>{{ $content['glance_apply'] ?? 'Online or on paper' }}</dd></div>
        </dl>
        <a href="#apply" class="btn btn-flame">Start application</a>
      </aside>
    </div>
  </section>

  {{-- ============ QUICK FACTS ============ --}}
  <section class="facts" aria-label="Quick facts">
    <div class="container">
      <div class="facts-card">
        <div class="fact"><b>{{ $content['fact_session_value'] ?? $sessionStart }}</b><span>{{ $content['fact_session_label'] ?? 'Session opens' }}</span></div>
        <div class="fact"><b>{{ $content['fact_steps_value'] ?? '5' }}</b><span>{{ $content['fact_steps_label'] ?? 'Simple steps' }}</span></div>
        <div class="fact"><b>{{ $content['fact_response_value'] ?? '48h' }}</b><span>{{ $content['fact_response_label'] ?? 'Response time' }}</span></div>
        <div class="fact"><b>{{ $content['fact_online_value'] ?? '100' }}</b><span>{{ $content['fact_online_label'] ?? '% online process' }}</span></div>
      </div>
    </div>
  </section>

  {{-- ============ IN-PAGE NAV ============ --}}
  <nav class="subnav" aria-label="On this page">
    <div class="container">
      <div class="subnav-inner" id="subnav">
        <a href="#process" data-target="process">Process</a>
        <a href="#requirements" data-target="requirements">Requirements</a>
        <a href="#why" data-target="why">Why GWISS</a>
        <a href="#exam" data-target="exam">Entrance exam</a>
        <a href="#faq" data-target="faq">FAQ</a>
        <a href="#offline" data-target="offline">Offline form</a>
        <a href="#apply" data-target="apply" class="is-apply">Apply</a>
      </div>
    </div>
  </nav>

  {{-- ============ PROCESS ============ --}}
  <section class="section" id="process">
    <div class="container split">
      <div class="sticky">
        <span class="label">{{ $content['process_eyebrow'] ?? 'How it works' }}</span>
        <h2 class="sec-title">{{ $content['process_heading'] ?? 'Five steps to enrolment.' }}</h2>
        <p class="sec-lead">{{ $content['process_lead'] ?? 'Five steps from application to enrolment. We can\'t wait to welcome you into the GWISS family.' }}</p>
        <a href="#apply" class="btn btn-navy" style="margin-top:28px;">Start application</a>
      </div>
      <ol class="timeline">
        @for($i = 1; $i <= 5; $i++)
          @php
            $stepTitle = ($content["process_step_{$i}_title"] ?? '') ?: $defaultSteps[$i - 1][0];
            $stepBody  = ($content["process_step_{$i}_body"] ?? '') ?: $defaultSteps[$i - 1][1];
          @endphp
          <li class="tl-item" data-reveal>
            <span class="tl-num">{{ $i }}</span>
            <h4>{{ $stepTitle }}</h4>
            <p>{{ $stepBody }}</p>
            @if($i === 1)
              <a href="{{ $formUrl }}" class="tl-link" download>Prefer offline? Download the form</a>
            @endif
          </li>
        @endfor
      </ol>
    </div>
  </section>

  {{-- ============ REQUIREMENTS ============ --}}
  <section class="section section--paper" id="requirements">
    <div class="container">
      <div style="max-width:640px; margin-bottom:clamp(28px,5vw,48px);">
        <span class="label">{{ $content['req_eyebrow'] ?? "What you'll need" }}</span>
        <h2 class="sec-title">{{ $content['req_heading'] ?? 'Requirements and eligibility.' }}</h2>
        <p class="sec-lead">{{ $content['req_lead'] ?? '' }}</p>
      </div>
      <div class="req-card">
        <div class="req-col">
          <h3>{{ $content['req_eligibility_title'] ?? 'Eligibility criteria' }}</h3>
          <p class="sub">{{ $content['req_eligibility_sub'] ?? '' }}</p>
          <ul class="ticks">
            @foreach($lines($content['req_eligibility_list'] ?? '') as $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>
        </div>
        <div class="req-col">
          <h3>{{ $content['req_docs_title'] ?? 'Required documents' }}</h3>
          <p class="sub">{{ $content['req_docs_sub'] ?? '' }}</p>
          <ul class="ticks">
            @foreach($lines($content['req_docs_list'] ?? '') as $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  </section>

  {{-- ============ WHY GWISS (replaces the fees section) ============ --}}
  <section class="section" id="why">
    <div class="container">
      <div class="why-head" data-reveal>
        <div>
          <span class="label">{{ $content['why_eyebrow'] ?? 'Why GWISS' }}</span>
          <h2 class="sec-title">{{ $content['why_heading'] ?? 'Where excellence meets character.' }}</h2>
        </div>
        <p class="sec-lead">{{ $content['why_lead'] ?? 'Six reasons families trust God\'s Wisdom International Secondary School with their children\'s future.' }}</p>
      </div>

      <div class="why-grid">
        @foreach($whyDefaults as $n => [$wTitle, $wBody, $wIcon])
          @php $i = $n + 1; @endphp
          <article class="why-card" data-reveal>
            <span class="why-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $wIcon }}"/></svg></span>
            <h3>{{ ($content["why_{$i}_title"] ?? '') ?: $wTitle }}</h3>
            <p>{{ ($content["why_{$i}_body"] ?? '') ?: $wBody }}</p>
          </article>
        @endforeach
      </div>

      <div class="why-help" data-reveal>
        <div>
          <h3>{{ $content['why_help_heading'] ?? 'Questions about school fees?' }}</h3>
          <p>{{ $content['why_help_body'] ?? 'Our admissions team will share the current fee schedule for day, full boarding and weekly boarding, and help you choose what suits your family.' }}</p>
        </div>
        <div class="btn-row">
          <a href="{{ url('/contact') }}" class="btn btn-flame">Ask admissions</a>
          <a href="{{ $formUrl }}" class="btn btn-ghost" download>{!! $downloadIcon !!} Download form</a>
        </div>
      </div>
    </div>
  </section>

  {{-- ============ ENTRANCE EXAM ============ --}}
  <section class="section exam" id="exam">
    <div class="container split">
      <div class="sticky">
        <span class="label">{{ $content['exam_eyebrow'] ?? 'Entrance examination' }}</span>
        <h2>{{ $content['exam_heading'] ?? 'What to expect on exam day.' }}</h2>
        <p class="intro">{{ $content['exam_intro'] ?? '' }}</p>
      </div>
      <div class="exam-grid">
        @foreach([1,2,3,4] as $i)
          <div class="exam-item">
            <svg viewBox="0 0 24 24" aria-hidden="true">{!! $examIcons[$i-1] !!}</svg>
            <b>{{ $content["exam_card_{$i}_title"] ?? '' }}</b>
            <span>{{ $content["exam_card_{$i}_body"] ?? '' }}</span>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ FAQ ============ --}}
  <section class="section section--paper" id="faq">
    <div class="container split">
      <div class="sticky">
        <span class="label">{{ $content['faq_eyebrow'] ?? 'Frequently asked' }}</span>
        <h2 class="sec-title">{{ $content['faq_heading'] ?? 'Answers to common questions.' }}</h2>
        <p class="sec-lead">{{ $content['faq_lead'] ?? '' }}</p>
      </div>
      <div class="faq">
        @for($i = 1; $i <= 5; $i++)
          @php $q = $content["faq_{$i}_q"] ?? null; $a = $content["faq_{$i}_a"] ?? null; @endphp
          @if($q)
            <div class="faq-item">
              <button class="faq-q" type="button" aria-expanded="false">
                <span>{{ $q }}</span>
                <span class="plus" aria-hidden="true"></span>
              </button>
              <div class="faq-a"><div class="faq-a-inner">{{ $a }}</div></div>
            </div>
          @endif
        @endfor
      </div>
    </div>
  </section>

  {{-- ============ OFFLINE APPLICATION (DOWNLOAD FORM) ============ --}}
  <section class="section" id="offline">
    <div class="container">
      <div class="offline-card">
        <div class="offline-intro">
          <span class="label">{{ $content['offline_eyebrow'] ?? 'Offline application' }}</span>
          <h2>{{ $content['offline_heading'] ?? 'No internet? Apply on paper.' }}</h2>
          <p>{{ $content['offline_lead'] ?? 'Download the admission form, fill it in at your convenience and bring it to the school with the required documents.' }}</p>
          <div class="offline-file">
            <span class="of-icon" aria-hidden="true">DOC</span>
            <span>
              <b>{{ $content['offline_file_name'] ?? 'GWISS Admission Form' }}</b>
              <span>{{ $session }} session · Word document (.docx)</span>
            </span>
          </div>
          <a href="{{ $formUrl }}" class="btn btn-flame" download>{!! $downloadIcon !!} {{ $content['offline_cta'] ?? 'Download admission form' }}</a>
        </div>

        <div class="offline-steps">
          <h3>{{ $content['offline_steps_heading'] ?? 'How to apply offline' }}</h3>
          <ol>
            <li><b>Download the form</b>Save the Word file to your phone or computer. It opens in Microsoft Word, Google Docs or WPS Office.</li>
            <li><b>Fill it in</b>Type your answers into the file, or print it on A4 and write in block letters with black or blue ink. Complete every section and sign the declaration.</li>
            <li><b>Attach your documents</b>Add the documents listed under requirements, such as a birth certificate or age declaration, passport photographs, and the last report card.</li>
            <li><b>Submit it</b>Bring the printed form to the school admissions office, or email the completed file (or a scan) to us.</li>
          </ol>

          <dl class="offline-where">
            <div><dt>Admissions office</dt><dd>{{ $offlineAddress }}</dd></div>
            <div><dt>Email the completed form</dt><dd><a href="mailto:{{ $offlineEmail }}">{{ $offlineEmail }}</a></dd></div>
            <div><dt>Office hours</dt><dd>{{ $offlineHours }}</dd></div>
          </dl>
        </div>
      </div>
    </div>
  </section>

  {{-- ============ APPLICATION ============ --}}
  <section class="section apply-wrap" id="apply">
    <div class="container">
      <div class="apply-head">
        <span class="label">{{ $content['apply_eyebrow'] ?? 'Begin your application' }}</span>
        <h2>{{ $content['apply_heading'] ?? 'Apply online. It takes about 10 minutes.' }}</h2>
        <p>{{ $content['apply_lead'] ?? '' }}</p>
      </div>

      @if(session('application_success'))
        {{-- ============ SUCCESS STATE ============ --}}
        @php
          $ref = session('application_ref', '—');
          $leadText = $tokens($content['success_lead'] ?? '');
          $nextLines = array_map($tokens, $lines($content['success_next_list'] ?? ''));
        @endphp
        <div class="apply-success">
          <div class="as-seal">✓</div>
          <h2>{{ $content['success_heading'] ?? 'Application received.' }}</h2>
          <p class="as-lead">{{ $leadText }}</p>

          <div class="as-ref">
            <span class="as-ref-label">{{ $content['success_ref_label'] ?? 'Your reference number' }}</span>
            <span class="as-ref-value" id="refValue">{{ $ref }}</span>
            <button type="button" class="as-ref-copy" id="copyRef">{{ $content['success_ref_copy'] ?? 'Copy' }}</button>
          </div>

          <div class="as-next">
            <h3>{{ $content['success_next_heading'] ?? 'What happens next?' }}</h3>
            <ol>
              @foreach($nextLines as $line)
                <li>{!! nl2br(e($line)) !!}</li>
              @endforeach
            </ol>
          </div>

          <div class="as-actions">
            <a href="{{ url('/') }}" class="btn btn-navy">{{ $content['success_cta_primary'] ?? 'Back to home' }}</a>
            <a href="{{ url('/contact') }}" class="btn btn-outline">{{ $content['success_cta_secondary'] ?? 'Contact admissions' }}</a>
          </div>
          <p class="as-note">{{ $content['success_note'] ?? '' }}</p>
        </div>

      @else
        {{-- ============ MULTI-STEP FORM ============ --}}
        <div class="apply-offline">
          <div>
            <b>Prefer to fill the form offline?</b>
            <span>Download the form, fill it in on your device or by hand, and bring it to the school.</span>
          </div>
          <a href="{{ $formUrl }}" class="btn btn-flame" download>{!! $downloadIcon !!} Download form (Word)</a>
        </div>

        @if($errors->any())
          <div class="apply-errors" role="alert">
            <b>Please correct the following:</b>
            <ul>
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ url('/admissions/apply') }}" enctype="multipart/form-data" id="applyForm" novalidate>
          @csrf

          <div class="apply-layout">
            <div>
              {{-- Progress --}}
              <div class="step-rail" id="stepRail" aria-label="Application progress">
                @for($i = 1; $i <= 5; $i++)
                  <div class="step {{ $i === 1 ? 'active' : '' }}" data-step="{{ $i }}">
                    <div class="step-dot"><span>{{ $i }}</span></div>
                    <div class="step-label">{{ $content["step_label_{$i}"] ?? "Step {$i}" }}</div>
                  </div>
                @endfor
              </div>

              <div class="apply-card">

                {{-- STEP 1: Guardian --}}
                <div class="form-step active" data-step="1">
                  <div class="step-head">
                    <div class="step-num">Step 1 of 5</div>
                    <h3>Parent or guardian details</h3>
                    <p>Tell us about the parent or guardian applying on behalf of the scholar.</p>
                  </div>

                  <div class="field-row two">
                    <div class="field">
                      <label>Full name <span class="req">*</span></label>
                      <input type="text" name="guardian_name" value="{{ old('guardian_name') }}" required maxlength="120" autocomplete="name">
                    </div>
                    <div class="field">
                      <label>Relationship to scholar <span class="req">*</span></label>
                      <select name="guardian_relationship" required>
                        <option value="">Select…</option>
                        @foreach(['Mother','Father','Guardian','Other'] as $rel)
                          <option value="{{ $rel }}" @selected(old('guardian_relationship') === $rel)>{{ $rel }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="field-row two">
                    <div class="field">
                      <label>Email address <span class="req">*</span></label>
                      <input type="email" name="guardian_email" value="{{ old('guardian_email') }}" required maxlength="150" autocomplete="email">
                    </div>
                    <div class="field">
                      <label>Phone number <span class="req">*</span></label>
                      <input type="tel" name="guardian_phone" value="{{ old('guardian_phone') }}" required maxlength="30" autocomplete="tel">
                    </div>
                  </div>

                  <div class="field">
                    <label>Residential address <span class="req">*</span></label>
                    <input type="text" name="guardian_address" value="{{ old('guardian_address') }}" required maxlength="200" autocomplete="street-address">
                  </div>

                  <div class="info-note">
                    <span>📄</span>
                    <span><b>Prefer paper?</b> <a href="{{ $formUrl }}" download>Download the form</a>, fill it in and bring it to the school.</span>
                  </div>

                  <div class="form-nav">
                    <span></span>
                    <span class="nav-info">Step 1 of 5</span>
                    <button type="button" class="nav-btn nav-btn-primary" data-next>Continue</button>
                  </div>
                </div>

                {{-- STEP 2: Scholar --}}
                <div class="form-step" data-step="2">
                  <div class="step-head">
                    <div class="step-num">Step 2 of 5</div>
                    <h3>About the scholar</h3>
                    <p>Details about the child applying for admission.</p>
                  </div>

                  <div class="field-row two">
                    <div class="field">
                      <label>First name <span class="req">*</span></label>
                      <input type="text" name="student_first_name" value="{{ old('student_first_name') }}" required maxlength="80">
                    </div>
                    <div class="field">
                      <label>Last name <span class="req">*</span></label>
                      <input type="text" name="student_last_name" value="{{ old('student_last_name') }}" required maxlength="80">
                    </div>
                  </div>

                  <div class="field-row two">
                    <div class="field">
                      <label>Date of birth <span class="req">*</span></label>
                      <input type="date" name="student_dob" value="{{ old('student_dob') }}" required max="{{ now()->subYears(9)->toDateString() }}">
                    </div>
                    <div class="field">
                      <label>Gender <span class="req">*</span></label>
                      <select name="student_gender" required>
                        <option value="">Select…</option>
                        @foreach(['Male','Female'] as $g)
                          <option value="{{ $g }}" @selected(old('student_gender') === $g)>{{ $g }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="field">
                    <label>Class applying for <span class="req">*</span></label>
                    <select name="student_class" required>
                      <option value="">Select…</option>
                      @foreach(['JSS 1','JSS 2','JSS 3','SSS 1'] as $cls)
                        <option value="{{ $cls }}" @selected(old('student_class') === $cls)>{{ $cls }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="field">
                    <span class="flabel">Preferred mode <span class="req">*</span></span>
                    <div class="radio-group three">
                      @foreach(['Day' => 'Day student','Full Boarding' => 'Full boarding','Weekly Boarding' => 'Weekly boarding'] as $val => $label)
                        <label class="radio-card">
                          <input type="radio" name="student_mode" value="{{ $val }}" @checked(old('student_mode') === $val) required>
                          <span class="rc-mark"></span>
                          <span class="rc-body"><b>{{ $label }}</b></span>
                        </label>
                      @endforeach
                    </div>
                  </div>

                  <div class="form-nav">
                    <button type="button" class="nav-btn nav-btn-secondary" data-prev>Back</button>
                    <span class="nav-info">Step 2 of 5</span>
                    <button type="button" class="nav-btn nav-btn-primary" data-next>Continue</button>
                  </div>
                </div>

                {{-- STEP 3: Academic --}}
                <div class="form-step" data-step="3">
                  <div class="step-head">
                    <div class="step-num">Step 3 of 5</div>
                    <h3>Academic history</h3>
                    <p>Help us understand the scholar's previous school and performance.</p>
                  </div>

                  <div class="field">
                    <label>Previous school <span class="req">*</span></label>
                    <input type="text" name="previous_school" value="{{ old('previous_school') }}" required maxlength="150">
                  </div>

                  <div class="field-row two">
                    <div class="field">
                      <label>Last class completed <span class="req">*</span></label>
                      <input type="text" name="last_class" value="{{ old('last_class') }}" required maxlength="60">
                    </div>
                    <div class="field">
                      <label>Year of completion <span class="req">*</span></label>
                      <input type="number" name="completion_year" value="{{ old('completion_year') }}" min="2000" max="{{ now()->year }}" required>
                    </div>
                  </div>

                  <div class="field">
                    <label>Notable achievements <span class="opt">Optional</span></label>
                    <textarea name="achievements" rows="3" maxlength="1000">{{ old('achievements') }}</textarea>
                  </div>

                  <div class="info-note">
                    <span>ℹ️</span>
                    <span><b>Note:</b> All candidates sit the GWISS entrance exam, whatever their previous records.</span>
                  </div>

                  <div class="form-nav">
                    <button type="button" class="nav-btn nav-btn-secondary" data-prev>Back</button>
                    <span class="nav-info">Step 3 of 5</span>
                    <button type="button" class="nav-btn nav-btn-primary" data-next>Continue</button>
                  </div>
                </div>

                {{-- STEP 4: Documents --}}
                <div class="form-step" data-step="4">
                  <div class="step-head">
                    <div class="step-num">Step 4 of 5</div>
                    <h3>Supporting documents</h3>
                    <p>Upload the required documents. PDF, JPG or PNG, up to 5MB each.</p>
                  </div>

                  @foreach([
                    'doc_birth_cert'  => ['Birth certificate or age declaration', true],
                    'doc_passport'    => ['Recent passport photograph', true],
                    'doc_result'      => ['Primary 6 result or last report card', true],
                    'doc_transfer'    => ['Transfer certificate', false],
                    'doc_guardian_id' => ['Parent or guardian valid ID', true],
                  ] as $field => [$label, $required])
                    <div class="field">
                      <span class="flabel">
                        {{ $label }}
                        @if($required)<span class="req">*</span>@else<span class="opt">Optional</span>@endif
                      </span>
                      <label class="doc-row">
                        <span class="du-icon">
                          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.5l-8.5 8.5a5 5 0 0 1-7-7L14 5.5a3.5 3.5 0 0 1 5 5L10.5 19a2 2 0 0 1-3-3L15 8.5"/></svg>
                        </span>
                        <span class="du-text">
                          <b class="du-name" data-name-for="{{ $field }}">No file chosen</b>
                          <span class="du-hint">PDF, JPG or PNG · max 5MB</span>
                        </span>
                        <span class="du-pick">Choose file</span>
                        <input type="file" name="{{ $field }}" accept=".pdf,.jpg,.jpeg,.png" data-file-input="{{ $field }}" @if($required) required @endif>
                      </label>
                    </div>
                  @endforeach

                  <div class="info-note">
                    <span>🔒</span>
                    <span><b>Privacy:</b> Your documents are encrypted and used only for admissions review.</span>
                  </div>

                  <div class="form-nav">
                    <button type="button" class="nav-btn nav-btn-secondary" data-prev>Back</button>
                    <span class="nav-info">Step 4 of 5</span>
                    <button type="button" class="nav-btn nav-btn-primary" data-next>Continue</button>
                  </div>
                </div>

                {{-- STEP 5: Confirm --}}
                <div class="form-step" data-step="5">
                  <div class="step-head">
                    <div class="step-num">Step 5 of 5</div>
                    <h3>Review and submit</h3>
                    <p>Check the summary, then accept the declaration to submit.</p>
                  </div>

                  <div class="declaration">
                    <h4>Declaration</h4>
                    <p>I confirm that the information provided in this application is accurate and complete to the best of my knowledge. I understand that any false statement may result in the withdrawal of an offer of admission.</p>
                    <label class="checkbox-row">
                      <input type="checkbox" name="declaration" value="1" required @checked(old('declaration'))>
                      <span>I agree to the declaration above and consent to GWISS processing my application.</span>
                    </label>
                  </div>

                  <div class="form-nav">
                    <button type="button" class="nav-btn nav-btn-secondary" data-prev>Back</button>
                    <span class="nav-info">Step 5 of 5</span>
                    <button type="submit" class="nav-btn nav-btn-submit">Submit application</button>
                  </div>
                </div>

              </div>
            </div>

            {{-- Summary --}}
            <aside class="receipt" aria-label="Application summary">
              <div class="receipt-head">
                <div>
                  <h3>{{ $content['receipt_title'] ?? 'Application summary' }}</h3>
                  <p>{{ $content['receipt_subtitle'] ?? 'Updates as you type' }}</p>
                </div>
                <div class="rh-seal">GW</div>
              </div>

              <div class="receipt-body">
                <div class="receipt-ref">
                  <span class="rr-label">{{ $content['receipt_ref_label'] ?? 'Draft reference' }}</span>
                  <span class="rr-value" id="draftRef">GW-{{ strtoupper(bin2hex(random_bytes(3))) }}</span>
                </div>

                <div class="receipt-section">
                  <div class="rs-label">Guardian</div>
                  <div class="rs-value empty" data-summary="guardian_name">Not provided yet</div>
                </div>
                <div class="receipt-section">
                  <div class="rs-label">Scholar</div>
                  <div class="rs-value empty" data-summary="student_name">Not provided yet</div>
                </div>
                <div class="receipt-section">
                  <div class="rs-label">Class</div>
                  <div class="rs-value empty" data-summary="student_class">Not selected</div>
                </div>
                <div class="receipt-section">
                  <div class="rs-label">Mode</div>
                  <div class="rs-value empty" data-summary="student_mode">Not selected</div>
                </div>

                <div class="receipt-total">
                  <span class="rt-label">{{ $content['receipt_fee_label'] ?? 'Application fee' }}</span>
                  <span class="rt-value">{{ $content['receipt_fee_value'] ?? '₦5,000' }}</span>
                </div>

                @if(!empty($content['receipt_foot']))
                  <p class="receipt-foot">{{ $content['receipt_foot'] }}</p>
                @endif
              </div>
            </aside>
          </div>
        </form>
      @endif
    </div>
  </section>

  {{-- ============ FINAL CTA ============ --}}
  <section class="section cta" id="contact">
    <div class="container">
      <span class="label">{{ $content['cta_eyebrow'] ?? 'Need help?' }}</span>
      <h2>{{ $content['cta_heading'] ?? 'Have questions about admissions?' }}</h2>
      <p>{{ $content['cta_body'] ?? '' }}</p>
      <div class="btn-row">
        <a href="{{ url('/contact') }}" class="btn btn-white">{{ $content['cta_primary'] ?? 'Contact admissions' }}</a>
        <a href="{{ url('/academics') }}" class="btn btn-ghost">{{ $content['cta_secondary'] ?? 'Explore academics' }}</a>
      </div>
    </div>
  </section>

<div class="apply-bar" id="applyBar">
  <span>Admissions open · {{ $session }}</span>
  <a href="#apply" class="btn btn-flame">Apply now</a>
</div>

</div>
@endsection

@push('scripts')
<script>
(function () {
  'use strict';

  var root = document.querySelector('.admissions-page');
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasIO = 'IntersectionObserver' in window;

  /* ---------------- Reveal on scroll ---------------- */
  var reveals = Array.prototype.slice.call(root.querySelectorAll('[data-reveal]'));
  var seen = new Map();
  reveals.forEach(function (el) {
    var n = seen.get(el.parentElement) || 0;
    el.style.setProperty('--d', Math.min(n, 5) * 70 + 'ms');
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

  /* ---------------- In-page nav highlight ---------------- */
  var navLinks = Array.prototype.slice.call(document.querySelectorAll('#subnav a'));
  if (hasIO) {
    var spyIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        navLinks.forEach(function (link) {
          if (link.dataset.target === entry.target.id) {
            link.setAttribute('aria-current', 'true');
            var bar = link.parentElement;
            if (bar.scrollWidth > bar.clientWidth) bar.scrollTo({ left: link.offsetLeft - 16, behavior: 'smooth' });
          } else { link.removeAttribute('aria-current'); }
        });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    navLinks.forEach(function (link) { var el = document.getElementById(link.dataset.target); if (el) spyIO.observe(el); });
  }

  /* ---------------- Mobile apply bar ---------------- */
  var applyBar = document.getElementById('applyBar');
  var applySection = document.getElementById('apply');
  var heroEl = document.querySelector('.hero');
  var applyVisible = false;
  function toggleBar() {
    if (!applyBar || !heroEl) return;
    applyBar.classList.toggle('show', window.scrollY > heroEl.offsetHeight && !applyVisible);
  }
  if (applyBar && hasIO && applySection) {
    new IntersectionObserver(function (entries) {
      applyVisible = entries[0].isIntersecting; toggleBar();
    }).observe(applySection);
  }
  window.addEventListener('scroll', toggleBar, { passive: true });
  toggleBar();

  /* ---------------- FAQ accordion ---------------- */
  document.querySelectorAll('.faq-q').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.faq-item');
      var panel = item.querySelector('.faq-a');
      var isOpen = item.classList.contains('open');

      document.querySelectorAll('.faq-item.open').forEach(function (openItem) {
        openItem.classList.remove('open');
        openItem.querySelector('.faq-q').setAttribute('aria-expanded', 'false');
        openItem.querySelector('.faq-a').style.maxHeight = null;
      });

      if (!isOpen) {
        item.classList.add('open');
        btn.setAttribute('aria-expanded', 'true');
        panel.style.maxHeight = panel.scrollHeight + 'px';
      }
    });
  });

  /* ---------------- Copy reference ---------------- */
  var copyBtn = document.getElementById('copyRef');
  if (copyBtn) {
    var copyLabel = @json($content['success_ref_copy'] ?? 'Copy');
    copyBtn.addEventListener('click', function () {
      var val = document.getElementById('refValue').textContent.trim();
      if (navigator.clipboard) {
        navigator.clipboard.writeText(val).then(function () {
          copyBtn.textContent = 'Copied ✓';
          setTimeout(function () { copyBtn.textContent = copyLabel; }, 1800);
        });
      }
    });
  }

  /* ---------------- Multi-step form ---------------- */
  var form = document.getElementById('applyForm');
  if (!form) return;

  var steps = Array.prototype.slice.call(form.querySelectorAll('.form-step'));
  var railSteps = Array.prototype.slice.call(document.querySelectorAll('#stepRail .step'));
  var current = 1;
  var total = steps.length;

  function showStep(n) {
    current = Math.max(1, Math.min(total, n));
    steps.forEach(function (s) {
      s.classList.toggle('active', Number(s.dataset.step) === current);
    });
    railSteps.forEach(function (r) {
      var idx = Number(r.dataset.step);
      r.classList.toggle('active', idx === current);
      r.classList.toggle('completed', idx < current);
    });
    var card = form.querySelector('.apply-card');
    if (card) {
      var y = card.getBoundingClientRect().top + window.scrollY - 90;
      window.scrollTo({ top: y, behavior: 'smooth' });
    }
    updateSummary();
  }

  function validateStep(stepEl) {
    var ok = true;
    var fields = stepEl.querySelectorAll('input[required], select[required], textarea[required]');
    fields.forEach(function (f) {
      var wrap = f.closest('.field');
      var valid = true;
      if (f.type === 'radio') {
        valid = !!stepEl.querySelector('input[name="' + f.name + '"]:checked');
      } else if (f.type === 'checkbox') {
        valid = f.checked;
      } else if (f.type === 'file') {
        valid = f.files && f.files.length > 0;
      } else {
        valid = f.value.trim() !== '';
        if (valid && f.type === 'email') valid = /.+@.+\..+/.test(f.value);
      }
      if (wrap) wrap.classList.toggle('field-invalid', !valid);
      if (!valid) ok = false;
    });
    return ok;
  }

  form.querySelectorAll('[data-next]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var stepEl = btn.closest('.form-step');
      if (!validateStep(stepEl)) {
        var firstBad = stepEl.querySelector('.field-invalid input, .field-invalid select, .field-invalid textarea');
        if (firstBad && firstBad.type !== 'file') firstBad.focus();
        return;
      }
      showStep(current + 1);
    });
  });

  form.querySelectorAll('[data-prev]').forEach(function (btn) {
    btn.addEventListener('click', function () { showStep(current - 1); });
  });

  /* ---------------- Live summary ---------------- */
  function updateSummary() {
    var g = form.querySelector('[name="guardian_name"]');
    var fn = form.querySelector('[name="student_first_name"]');
    var ln = form.querySelector('[name="student_last_name"]');
    var cls = form.querySelector('[name="student_class"]');
    var mode = form.querySelector('[name="student_mode"]:checked');

    setSummary('guardian_name', g && g.value.trim() ? g.value.trim() : null);
    var fullName = [fn && fn.value.trim(), ln && ln.value.trim()].filter(Boolean).join(' ');
    setSummary('student_name', fullName || null);
    setSummary('student_class', cls && cls.value ? cls.value : null);
    setSummary('student_mode', mode ? mode.value : null);
  }

  function setSummary(key, value) {
    var el = document.querySelector('[data-summary="' + key + '"]');
    if (!el) return;
    if (value) {
      el.textContent = value;
      el.classList.remove('empty');
    } else {
      el.textContent = (key === 'student_class' || key === 'student_mode') ? 'Not selected' : 'Not provided yet';
      el.classList.add('empty');
    }
  }

  form.addEventListener('input', updateSummary);
  form.addEventListener('change', updateSummary);

  /* ---------------- File input labels ---------------- */
  form.querySelectorAll('[data-file-input]').forEach(function (input) {
    input.addEventListener('change', function () {
      var key = input.getAttribute('data-file-input');
      var label = form.querySelector('[data-name-for="' + key + '"]');
      if (!label) return;
      label.textContent = (input.files && input.files.length) ? input.files[0].name : 'No file chosen';
      var wrap = input.closest('.field');
      if (wrap && input.files && input.files.length) wrap.classList.remove('field-invalid');
    });
  });

  /* ---------------- Jump to first error step ---------------- */
  @if($errors->any())
    var firstInvalid = form.querySelector('.field-invalid');
    if (firstInvalid) {
      var stepEl = firstInvalid.closest('.form-step');
      if (stepEl) showStep(Number(stepEl.dataset.step));
    }
  @endif

  updateSummary();
})();
</script>
@endpush