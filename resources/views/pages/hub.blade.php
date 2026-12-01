@extends('layouts.app')

@section('title', 'Gallery, news and resources — God\'s Wisdom International Secondary School')
@section('meta_description', 'Photo gallery, news, events calendar, FAQ, fees and careers at GWISS, all in one place.')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,500;9..144,700&display=swap" rel="stylesheet">
<style>
.hub{
  --navy:#0B1F4B; --navy-2:#13306F; --ink:#0A1226; --gold:#E0B43A; --gold-soft:#FBF1CF; --gold-dk:#7A5B08;
  --paper:#F5F6FA; --white:#fff; --muted:#5A6479; --line:#E1E5EF; --ok:#1F7A5C;
  --head:'Fraunces',Georgia,serif; --body:'DM Sans',system-ui,sans-serif;
  --r-lg:28px; --r-md:16px; --r-sm:10px;
  font-family:var(--body); color:var(--ink); background:var(--paper); line-height:1.65;
  -webkit-font-smoothing:antialiased; overflow-x:clip;
}
.hub *{box-sizing:border-box}
.hub h1,.hub h2,.hub h3,.hub h4{font-family:var(--head);font-weight:700;line-height:1.1;letter-spacing:-.02em;margin:0;text-wrap:balance}
.hub p{margin:0}
.hub a{color:inherit;text-decoration:none}
.hub :focus-visible{outline:3px solid var(--gold);outline-offset:3px;border-radius:6px}
.wrap{width:min(1180px,92%);margin-inline:auto}
.sec{padding:clamp(64px,9vw,112px) 0;scroll-margin-top:72px}
.sec-head{display:flex;justify-content:space-between;align-items:end;gap:20px;flex-wrap:wrap;margin-bottom:36px}
.sec-head h2{font-size:clamp(1.9rem,4vw,2.9rem);max-width:18ch}
.sec-head p{color:var(--muted);max-width:46ch;margin-top:10px}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:0 22px;border-radius:999px;font-weight:700;font-size:.92rem;border:1.5px solid transparent;cursor:pointer;transition:background .2s,transform .2s,border-color .2s}
.btn-gold{background:var(--gold);color:var(--ink)} .btn-gold:hover{background:#ECC456;transform:translateY(-2px)}
.btn-navy{background:var(--navy);color:#fff} .btn-navy:hover{background:var(--navy-2)}
.btn-line{border-color:var(--line);background:var(--white);color:var(--navy)} .btn-line:hover{border-color:var(--navy)}
.btn-ghost{border-color:rgba(255,255,255,.3);color:#fff} .btn-ghost:hover{border-color:var(--gold);color:var(--gold)}
.chips{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:24px}
.chip{padding:8px 16px;border-radius:999px;border:1px solid var(--line);background:var(--white);font:500 .88rem var(--body);color:var(--muted);cursor:pointer;transition:all .2s}
.chip:hover{border-color:var(--navy);color:var(--navy)}
.chip.on{background:var(--navy);border-color:var(--navy);color:#fff}

/* Hero */
.hero{background:var(--navy);color:#fff;padding:clamp(56px,8vw,104px) 0 clamp(64px,9vw,112px);position:relative;overflow:hidden}
.hero::after{content:'';position:absolute;width:620px;height:620px;right:-180px;top:-240px;border-radius:50%;background:radial-gradient(circle,rgba(224,180,58,.28),transparent 68%)}
.hero .wrap{display:grid;grid-template-columns:1.05fr 1fr;gap:clamp(32px,5vw,72px);align-items:center;position:relative;z-index:1}
.hero h1{font-size:clamp(2.6rem,6vw,4.8rem);font-weight:500}
.hero h1 em{font-style:italic;color:var(--gold)}
.hero p{margin:22px 0 30px;max-width:46ch;color:#C9D3EA;font-size:1.08rem}
.hero-cta{display:flex;gap:12px;flex-wrap:wrap}
.mosaic{display:grid;grid-template-columns:1.2fr 1fr;grid-template-rows:200px 200px;gap:14px}
.mosaic img{width:100%;height:100%;object-fit:cover;display:block}
.mosaic figure{margin:0;overflow:hidden;background:var(--navy-2)}
.mosaic figure:nth-child(1){grid-row:span 2;border-radius:var(--r-lg) var(--r-lg) 120px var(--r-lg)}
.mosaic figure:nth-child(2){border-radius:var(--r-lg) var(--r-lg) var(--r-sm) var(--r-sm)}
.mosaic figure:nth-child(3){border-radius:var(--r-sm) var(--r-sm) var(--r-lg) var(--r-lg)}
@media(max-width:860px){.hero .wrap{grid-template-columns:1fr}.mosaic{grid-template-rows:150px 150px}}

/* Sub-nav */
.subnav{position:sticky;top:0;z-index:40;background:rgba(245,246,250,.9);backdrop-filter:blur(14px);border-bottom:1px solid var(--line)}
.subnav .wrap{display:flex;gap:6px;overflow-x:auto;padding:10px 0;scrollbar-width:none}
.subnav .wrap::-webkit-scrollbar{display:none}
.subnav a{padding:9px 16px;border-radius:999px;font-weight:500;font-size:.9rem;color:var(--muted);white-space:nowrap;transition:all .2s}
.subnav a:hover{color:var(--navy);background:var(--white)}
.subnav a.on{background:var(--navy);color:#fff}

/* Gallery bento */
.bento{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:210px;gap:14px;grid-auto-flow:dense}
.tile{position:relative;overflow:hidden;border-radius:var(--r-md);background:var(--navy)}
.tile.w{grid-column:span 2}.tile.t{grid-row:span 2}
.tile img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .7s}
.tile:hover img{transform:scale(1.06)}
.tile::after{content:'';position:absolute;inset:0;background:linear-gradient(transparent 50%,rgba(10,18,38,.85))}
.tile span{position:absolute;left:16px;bottom:14px;z-index:2;color:#fff;font-weight:700;font-size:.95rem}
.tile small{display:block;font-weight:400;opacity:.8;font-size:.78rem}
@media(max-width:900px){.bento{grid-template-columns:repeat(2,1fr)}}
@media(max-width:520px){.bento{grid-template-columns:1fr;grid-auto-rows:220px}.tile.w{grid-column:auto}}

/* News + Events dark band */
.dark{background:var(--ink);color:#fff}
.dark .sec-head p{color:#9AA6C2}
.dark .chip{background:transparent;border-color:rgba(255,255,255,.15);color:#B5C0DA}
.dark .chip.on{background:var(--gold);border-color:var(--gold);color:var(--ink)}
.dark .btn-line{background:transparent;border-color:rgba(255,255,255,.25);color:#fff}
.news{display:grid;grid-template-columns:1.25fr 1fr;gap:32px}
@media(max-width:900px){.news{grid-template-columns:1fr}}
.lead{position:relative;border-radius:var(--r-lg);overflow:hidden;min-height:480px;display:flex;align-items:end;background:var(--navy)}
.lead img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .8s}
.lead:hover img{transform:scale(1.04)}
.lead::after{content:'';position:absolute;inset:0;background:linear-gradient(transparent 25%,rgba(10,18,38,.95))}
.lead div{position:relative;z-index:2;padding:32px}
.lead h3{font-size:clamp(1.5rem,2.6vw,2.1rem);font-weight:500;margin:10px 0}
.lead p{color:#C9D3EA;font-size:.95rem}
.tag{display:inline-block;padding:4px 12px;border-radius:999px;background:var(--gold);color:var(--ink);font-size:.76rem;font-weight:700}
.date{font-size:.82rem;color:#9AA6C2}
.rows{display:flex;flex-direction:column;gap:6px}
.row{display:grid;grid-template-columns:88px 1fr;gap:16px;padding:12px;border-radius:var(--r-md);transition:background .2s}
.row:hover{background:rgba(255,255,255,.06)}
.row img{width:88px;height:88px;border-radius:var(--r-sm);object-fit:cover}
.row h4{font-family:var(--body);font-size:1rem;font-weight:700;letter-spacing:0;margin:4px 0}
.row .tag{background:transparent;color:var(--gold);padding:0;font-size:.8rem}

/* Events */
.events{display:grid;grid-template-columns:330px 1fr;gap:32px;align-items:start;margin-top:72px}
@media(max-width:900px){.events{grid-template-columns:1fr}}
.cal{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:var(--r-lg);padding:22px;position:sticky;top:84px}
.cal-h{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
.cal-h b{font-family:var(--head);font-size:1.25rem}
.cal-h button{width:34px;height:34px;border-radius:50%;border:1px solid rgba(255,255,255,.18);background:none;color:#fff;cursor:pointer;font-size:1.1rem}
.cal-h button:hover{background:var(--gold);color:var(--ink)}
.cal-g{display:grid;grid-template-columns:repeat(7,1fr);gap:3px;text-align:center}
.cal-g i{font-style:normal;font-size:.72rem;color:#9AA6C2;padding:6px 0}
.cal-g b{font-weight:400;font-size:.85rem;aspect-ratio:1;display:grid;place-items:center;border-radius:50%;position:relative}
.cal-g b.dim{color:#4B5775}
.cal-g b.ev::after{content:'';position:absolute;bottom:3px;width:4px;height:4px;border-radius:50%;background:var(--gold)}
.cal-g b.today{background:var(--gold);color:var(--ink);font-weight:700}.cal-g b.today.ev::after{background:var(--ink)}
.evlist{display:flex;flex-direction:column;gap:12px}
.ev{display:grid;grid-template-columns:76px 1fr auto;gap:20px;align-items:center;padding:20px;border-radius:var(--r-md);background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);transition:border-color .2s,background .2s}
.ev:hover{border-color:var(--gold);background:rgba(224,180,58,.07)}
.ev.past{opacity:.5}
.ev-d{text-align:center;background:var(--gold-soft);color:var(--ink);border-radius:var(--r-sm);padding:10px 0;line-height:1}
.ev-d b{display:block;font:700 1.7rem var(--head)}.ev-d span{font-size:.78rem;font-weight:700;color:var(--gold-dk)}
.ev h4{font-family:var(--body);font-size:1.05rem;letter-spacing:0;margin-bottom:4px}
.ev p{color:#9AA6C2;font-size:.88rem}
.ev small{color:var(--gold);font-size:.82rem;display:block;margin-top:6px}
.ev .go{font-weight:700;font-size:.88rem;color:var(--gold)}
@media(max-width:560px){.ev{grid-template-columns:64px 1fr}.ev .go{display:none}}

/* FAQ */
.faq{display:grid;grid-template-columns:1fr 1.6fr;gap:56px;align-items:start}
@media(max-width:900px){.faq{grid-template-columns:1fr;gap:32px}}
.faq-side{position:sticky;top:90px}
.faq-side h2{font-size:clamp(1.9rem,3.6vw,2.7rem);margin-bottom:14px}
.faq-side>p{color:var(--muted);margin-bottom:24px}
.help{background:var(--gold-soft);border-radius:var(--r-md);padding:22px}
.help b{font-family:var(--head);font-size:1.15rem;display:block;margin-bottom:4px}
.help p{font-size:.9rem;color:var(--gold-dk);margin-bottom:14px}
.search{width:100%;min-height:50px;padding:0 18px;border-radius:999px;border:1.5px solid var(--line);background:var(--white);font:inherit;margin-bottom:22px}
.search:focus{outline:none;border-color:var(--navy);box-shadow:0 0 0 4px rgba(11,31,75,.1)}
.fg{margin-bottom:28px}
.fg h3{font-size:1.1rem;color:var(--navy);margin-bottom:12px}
details.q{background:var(--white);border:1px solid var(--line);border-radius:var(--r-md);margin-bottom:8px;transition:border-color .2s}
details.q[open]{border-color:var(--navy)}
details.q summary{list-style:none;cursor:pointer;padding:16px 20px;font-weight:700;display:flex;justify-content:space-between;gap:16px;align-items:center}
details.q summary::-webkit-details-marker{display:none}
details.q summary::after{content:'+';font-size:1.4rem;line-height:1;color:var(--gold-dk);transition:transform .25s}
details.q[open] summary::after{transform:rotate(45deg)}
details.q div{padding:0 20px 18px;color:var(--muted)}
.none{display:none;text-align:center;padding:32px;color:var(--muted)}

/* Fees */
.fees{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
@media(max-width:900px){.fees{grid-template-columns:repeat(2,1fr)}}
@media(max-width:560px){.fees{grid-template-columns:1fr}}
.fee{background:var(--white);border:1px solid var(--line);border-radius:var(--r-md);padding:24px;transition:border-color .2s}
.fee:hover{border-color:var(--navy)}
.fee h3{font-size:1.2rem;color:var(--navy)}
.fee .tot{font:700 1.9rem var(--head);margin:8px 0 2px}
.fee .per{font-size:.82rem;color:var(--muted);margin-bottom:16px}
.bar{display:flex;height:8px;border-radius:99px;overflow:hidden;gap:2px;margin-bottom:14px}
.bar i{display:block}.s1{background:var(--navy)}.s2{background:var(--gold)}.s3{background:#8CA0D0}
.fee dl{margin:0;display:grid;gap:6px;font-size:.88rem}
.fee dl div{display:flex;justify-content:space-between;gap:8px}
.fee dt{display:flex;align-items:center;gap:8px;color:var(--muted)}
.fee dt::before{content:'';width:9px;height:9px;border-radius:50%;background:var(--c)}
.fee dd{margin:0;font-weight:700}
.note{margin-top:20px;padding:20px 24px;background:var(--gold-soft);border-radius:var(--r-md);color:var(--gold-dk);font-size:.92rem}
.pay{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:16px}
@media(max-width:760px){.pay{grid-template-columns:1fr}}
.pay div{padding:22px;border-radius:var(--r-md);background:var(--navy);color:#fff}
.pay b{font-family:var(--head);font-size:1.1rem;display:block;margin-bottom:6px;color:var(--gold)}
.pay p{font-size:.88rem;color:#C9D3EA}

/* Careers */
.jobs{border-top:1px solid var(--line)}
.job{display:grid;grid-template-columns:1.6fr 2fr auto;gap:24px;align-items:center;padding:24px 8px;border-bottom:1px solid var(--line);transition:background .2s,padding .25s}
.job:hover{background:var(--white);padding-inline:20px}
.job h3{font-size:1.25rem;color:var(--navy)}
.job .dept{font-size:.82rem;color:var(--gold-dk);font-weight:700;margin-bottom:4px}
.job p{color:var(--muted);font-size:.92rem}
.job .when{font-size:.84rem;text-align:right;color:var(--muted);white-space:nowrap}
.job .when b{display:block;color:var(--ink)}
@media(max-width:820px){.job{grid-template-columns:1fr;gap:8px}.job .when{text-align:left}}

/* Resources */
.tiles{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}
@media(max-width:760px){.tiles{grid-template-columns:1fr}}
.tiles .t{background:var(--white);border:1px solid var(--line);border-radius:var(--r-md);padding:28px}
.tiles h3{font-size:1.3rem;margin-bottom:8px}
.tiles p{color:var(--muted);font-size:.92rem;margin-bottom:18px}
.tiles .acts{display:flex;gap:8px;flex-wrap:wrap}
.tiles .t.err{background:transparent;border-style:dashed}
.tiles .code{font:700 2.6rem var(--head);color:var(--gold-dk);line-height:1;margin-bottom:10px}
.tiles .acts .btn{min-height:42px;padding:0 18px}

/* CTA */
.cta{background:var(--navy);color:#fff;text-align:center;padding:clamp(64px,9vw,104px) 0}
.cta h2{font-size:clamp(2rem,4.5vw,3.3rem);max-width:16ch;margin:0 auto 16px;font-weight:500}
.cta p{color:#C9D3EA;max-width:46ch;margin:0 auto 28px}
.cta .hero-cta{justify-content:center}

.hub .rv{opacity:0;transform:translateY(16px);transition:opacity .7s,transform .7s}
.hub .rv.in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){.hub *{transition-duration:.01ms!important}.hub .rv{opacity:1;transform:none}}
@media print{.subnav,.hero,.cta{display:none}}
</style>
@endpush

@section('content')
@php
  $img = fn($id,$w=900) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=80";
  $gallery = [
    ['campus','Campus and chapel','The grounds','1562774053-701939374585','w'],
    ['chapel','Morning devotion','Chapel','1507692049790-de58290a4334','t'],
    ['sports','Inter-house sports','Sports field','1546519638-68e109498ffc',''],
    ['classrooms','Junior secondary','Classroom','1503676260728-1c00da094a0b',''],
    ['events','Inauguration 2026','Events','1523050854058-8df90110c9f1',''],
    ['events','Clubs and drama','Clubs','1523240795612-9a054b0db644','w'],
    ['culture','Cultural day','Culture','1513364776144-60967b0f800f',''],
    ['classrooms','Study sessions','Library','1521587760476-6c12a4b040da',''],
  ];
  $news = [
    ['Admissions','2026/2027 entrance exam registration now open','15 January 2027','1606761568499-6d2451b23c66'],
    ['Academics','Digital library goes live with thousands of curated resources','02 February 2027','1521587760476-6c12a4b040da'],
    ['Sports','Inter-house sports week opens with record participation','18 October 2026','1546519638-68e109498ffc'],
    ['Faith','Founders\' Day chapel service marks the new academic term','02 November 2026','1507692049790-de58290a4334'],
    ['Culture','Cultural day showcases Igbo heritage and global citizenship','28 November 2026','1513364776144-60967b0f800f'],
  ];
  $events = [
    ['2026-11-15','15','Nov','2026/2027 entrance examination','Computer-based test for JSS 1 candidates. Registration closes 10 November.','ICT Centre, 9:00 AM','Register'],
    ['2026-11-18','18','Nov','Inter-house sports championship','Four houses, one trophy. Termly athletics and team competitions.','Sports field, 8:00 AM','Details'],
    ['2026-11-28','28','Nov','Cultural day showcase','Igbo heritage through dance, drama, food and traditional attire.','Main auditorium, 10:00 AM','RSVP'],
    ['2026-12-04','04','Dec','Christmas carol service','An evening of carols and scripture with the GWISS choir and chaplaincy.','Chapel, 5:00 PM','Details'],
  ];
  $faqs = [
    'Admissions' => [
      ['When is the application deadline?','Applications for the 2026/2027 session stay open until 30 November 2026. Late applications are considered if space is available.'],
      ['What are the entrance requirements?','Applicants must have completed Primary 6 and submit a birth certificate, primary school results, a passport photograph and a completed application form.'],
      ['Do you offer scholarships?','Yes. GWISS awards merit scholarships to top entrance exam candidates and need-based bursaries to qualifying families. Contact the bursary for details.'],
    ],
    'Boarding and fees' => [
      ['Is boarding compulsory?','Yes. GWISS is a full-boarding school. Scholars live on campus during term, with a supervised return-home weekend once a month.'],
      ['What do fees cover?','Tuition, boarding, meals, textbooks, uniforms, medical care and co-curricular activities. Optional personal expenses are not included.'],
      ['Can I pay in instalments?','Yes. Fees can be paid in up to three instalments per term. The first is due at enrolment, and a small service fee applies.'],
    ],
    'Faith and character' => [
      ['Is GWISS a Christian school?','Yes. The school is built on Christian values, with daily devotions, weekly chapel and mentorship for every scholar.'],
      ['Do you accept students of other faiths?','Yes. Students from all backgrounds are welcome. Every scholar joins chapel and character formation, and personal faith is respected.'],
    ],
  ];
  $fees = [['JSS 1',180,220,60],['JSS 2',180,220,50],['JSS 3',200,220,55],['SSS 1',220,220,65],['SSS 2',220,220,55],['SSS 3',240,220,60]];
  $jobs = [
    ['Academics · Full-time','Mathematics teacher (JSS / SSS)','Lead rigorous, character-forming maths teaching from JSS 1 to SSS 3, including WAEC, NECO and JAMB preparation.','January 2027','15 Dec 2026'],
    ['Academics · Full-time','English and literature teacher','Teach English Language and Literature, shaping confident writers, careful readers and articulate speakers.','January 2027','15 Dec 2026'],
    ['Boarding · Full-time','House parent (male)','Live in as mentor and guardian for a boys\' boarding house, providing pastoral care and structure.','Immediate','Rolling'],
    ['Chaplaincy · Full-time','Assistant chaplain','Support the chaplain with daily devotions, weekly chapel and one-on-one student mentorship.','January 2027','20 Dec 2026'],
    ['Admin · Full-time','Bursar / finance officer','Manage fee collection, financial reporting, payroll and compliance with Anambra State education regulations.','February 2027','10 Jan 2027'],
    ['ICT · Full-time','Digital learning coordinator','Lead the CBT programme, the digital library and teacher training in educational technology.','January 2027','15 Dec 2026'],
  ];
  $fmt = fn($n) => '₦'.number_format($n*1000);
@endphp

<div class="hub">

  {{-- HERO --}}
  <header class="hero">
    <div class="wrap">
      <div>
        <h1>Life at GWISS, <em>up close.</em></h1>
        <p>Photos, news, upcoming events, fees, open roles and answers to common questions. Everything about the school, in one place.</p>
        <div class="hero-cta">
          <a href="{{ route('admissions') }}" class="btn btn-gold">Start your application</a>
          <a href="#fees" class="btn btn-ghost">See fees</a>
        </div>
      </div>
      <div class="mosaic" aria-hidden="true">
        <figure><img src="{{ $img('1562774053-701939374585',900) }}" alt=""></figure>
        <figure><img src="{{ $img('1507692049790-de58290a4334',600) }}" alt=""></figure>
        <figure><img src="{{ $img('1503676260728-1c00da094a0b',600) }}" alt=""></figure>
      </div>
    </div>
  </header>

  <nav class="subnav" aria-label="Page sections">
    <div class="wrap">
      @foreach(['gallery'=>'Gallery','news'=>'News','events'=>'Events','faq'=>'FAQ','fees'=>'Fees','careers'=>'Careers','resources'=>'Resources'] as $id=>$label)
        <a href="#{{ $id }}" class="nav-link">{{ $label }}</a>
      @endforeach
    </div>
  </nav>

  {{-- GALLERY --}}
  <section class="sec" id="gallery">
    <div class="wrap">
      <div class="sec-head rv">
        <div><h2>Glimpses of GWISS</h2><p>Chapel, classrooms, sports fields and celebrations from the everyday life of our community.</p></div>
        <a href="#" class="btn btn-line">Browse the full archive</a>
      </div>
      <div class="chips rv" role="group" aria-label="Filter gallery">
        <button class="chip on" data-filter="all">All</button>
        @foreach(['campus'=>'Campus','chapel'=>'Chapel','sports'=>'Sports','classrooms'=>'Classrooms','events'=>'Events','culture'=>'Culture'] as $k=>$v)
          <button class="chip" data-filter="{{ $k }}">{{ $v }}</button>
        @endforeach
      </div>
      <div class="bento rv">
        @foreach($gallery as [$cat,$cap,$tag,$id,$size])
          <a href="#" class="tile {{ $size }}" data-cat="{{ $cat }}">
            <img src="{{ $img($id, $size ? 1200 : 800) }}" alt="{{ $cap }}" loading="lazy">
            <span>{{ $cap }}<small>{{ $tag }}</small></span>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- NEWS + EVENTS --}}
  <section class="sec dark" id="news">
    <div class="wrap">
      <div class="sec-head rv">
        <div><h2>News from the campus</h2><p>Milestones, announcements and stories from our school community.</p></div>
        <a href="#" class="btn btn-line">All stories</a>
      </div>
      <div class="chips rv" id="news-chips">
        <button class="chip on">All</button>
        @foreach(['Academics','Admissions','Faith','Sports','Culture'] as $c)<button class="chip">{{ $c }}</button>@endforeach
      </div>
      <div class="news rv">
        <a href="#" class="lead">
          <img src="{{ $img('1523050854058-8df90110c9f1',1200) }}" alt="Inauguration ceremony" loading="lazy">
          <div>
            <span class="tag">Featured</span>
            <h3>GWISS secondary arm officially inaugurated in grand ceremony</h3>
            <p>Chaired by Pastor Ifeanyi Nnaji of Dunamis Gospel Centre, Abuja, with an inaugural lecture by Prof. Chika N. Oguonu (UNN), GWISS formally opened its secondary wing, a milestone thirty years in the making.</p>
            <p class="date" style="margin-top:12px">04 September 2026</p>
          </div>
        </a>
        <div class="rows">
          @foreach($news as [$cat,$title,$date,$id])
            <a href="#" class="row" data-cat="{{ $cat }}">
              <img src="{{ $img($id,200) }}" alt="" loading="lazy">
              <div><span class="tag">{{ $cat }}</span><h4>{{ $title }}</h4><span class="date">{{ $date }}</span></div>
            </a>
          @endforeach
        </div>
      </div>

      <div class="events" id="events">
        <aside class="cal rv" aria-label="Events calendar">
          <div class="cal-h">
            <b id="cal-title"></b>
            <span><button id="cal-prev" aria-label="Previous month">‹</button> <button id="cal-next" aria-label="Next month">›</button></span>
          </div>
          <div class="cal-g" id="cal-grid"></div>
        </aside>
        <div>
          <div class="sec-head rv" style="margin-bottom:20px">
            <div><h2 style="font-size:clamp(1.7rem,3vw,2.3rem)">What's happening next</h2></div>
            <a href="#" class="btn btn-line">Full calendar</a>
          </div>
          <div class="evlist rv">
            @foreach($events as [$iso,$d,$m,$title,$desc,$meta,$cta])
              <a href="#" class="ev" data-date="{{ $iso }}">
                <div class="ev-d"><b>{{ $d }}</b><span>{{ $m }}</span></div>
                <div><h4>{{ $title }}</h4><p>{{ $desc }}</p><small>{{ $meta }}</small></div>
                <span class="go">{{ $cta }}</span>
              </a>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- FAQ --}}
  <section class="sec" id="faq">
    <div class="wrap faq">
      <div class="faq-side rv">
        <h2>Questions, answered</h2>
        <p>What parents and prospective scholars ask us most. Can't find your answer? Send us a message.</p>
        <div class="help">
          <b>Still need help?</b>
          <p>Our admissions team replies within 24 hours on weekdays.</p>
          <a href="{{ url('/contact') }}" class="btn btn-navy">Contact admissions</a>
        </div>
      </div>
      <div class="rv">
        <input type="search" id="faq-search" class="search" placeholder="Search questions" aria-label="Search FAQ">
        @foreach($faqs as $group=>$items)
          <div class="fg">
            <h3>{{ $group }}</h3>
            @foreach($items as $i=>[$q,$a])
              <details class="q" @if($loop->parent->first && $i===0) open @endif>
                <summary>{{ $q }}</summary><div>{{ $a }}</div>
              </details>
            @endforeach
          </div>
        @endforeach
        <div class="none" id="faq-empty">No matching questions. Try another word, or <a href="{{ url('/contact') }}" style="text-decoration:underline">contact us directly</a>.</div>
      </div>
    </div>
  </section>

  {{-- FEES --}}
  <section class="sec" id="fees" style="background:var(--white)">
    <div class="wrap">
      <div class="sec-head rv">
        <div><h2>Clear fees, no hidden extras</h2><p>2026/2027 fees per term. Tuition, boarding and materials are bundled together.</p></div>
        <a href="#" class="btn btn-line">Download PDF</a>
      </div>
      <div class="fees rv">
        @foreach($fees as [$cls,$t,$b,$m])
          @php $sum = $t+$b+$m; @endphp
          <article class="fee">
            <h3>{{ $cls }}</h3>
            <div class="tot">{{ $fmt($sum) }}</div>
            <div class="per">per term</div>
            <div class="bar" role="img" aria-label="Fee breakdown">
              <i class="s1" style="width:{{ round($t/$sum*100) }}%"></i>
              <i class="s2" style="width:{{ round($b/$sum*100) }}%"></i>
              <i class="s3" style="width:{{ round($m/$sum*100) }}%"></i>
            </div>
            <dl>
              <div style="--c:var(--navy)"><dt>Tuition</dt><dd>{{ $fmt($t) }}</dd></div>
              <div style="--c:var(--gold)"><dt>Boarding</dt><dd>{{ $fmt($b) }}</dd></div>
              <div style="--c:#8CA0D0"><dt>Materials</dt><dd>{{ $fmt($m) }}</dd></div>
            </dl>
          </article>
        @endforeach
      </div>
      <p class="note rv"><strong>Good to know:</strong> fees include tuition, boarding, meals, textbooks, uniforms, medical care and co-curricular activities. New scholars pay a one-time development levy of ₦50,000. Instalment plans are available on request.</p>
      <div class="pay rv">
        <div><b>Bank transfer</b><p>Pay into the school's official account. Receipt issued within 24 hours.</p></div>
        <div><b>Online portal</b><p>Pay in the Parent Portal by card, USSD or bank. Instant confirmation.</p></div>
        <div><b>Instalments</b><p>Up to three payments per term. The first is due at enrolment.</p></div>
      </div>
    </div>
  </section>

  {{-- CAREERS --}}
  <section class="sec" id="careers">
    <div class="wrap">
      <div class="sec-head rv">
        <div><h2>Join the GWISS family</h2><p>We hire teachers, mentors and staff who believe a child's mind and character should grow together.</p></div>
        <a href="{{ url('/contact') }}" class="btn btn-gold">Submit your CV</a>
      </div>
      <div class="jobs rv">
        @foreach($jobs as [$dept,$title,$desc,$start,$by])
          <a href="#" class="job">
            <div><div class="dept">{{ $dept }}</div><h3>{{ $title }}</h3></div>
            <p>{{ $desc }}</p>
            <div class="when"><b>Apply by {{ $by }}</b>Starts {{ $start }}</div>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- RESOURCES --}}
  <section class="sec" id="resources" style="padding-top:0">
    <div class="wrap">
      <div class="sec-head rv"><div><h2>Quick access</h2><p>Portals, legal pages and help for when something goes wrong.</p></div></div>
      <div class="tiles rv">
        <div class="t">
          <h3>School portals</h3>
          <p>Secure access for students, parents, staff and administrators: results, fees, timetable and messages.</p>
          <div class="acts"><a href="#" class="btn btn-navy">Student</a><a href="#" class="btn btn-line">Parent</a><a href="#" class="btn btn-line">Staff</a></div>
        </div>
        <div class="t">
          <h3>Privacy and legal</h3>
          <p>How we handle your data, our terms of service and our cookie policy, in plain language.</p>
          <div class="acts"><a href="#" class="btn btn-line">Privacy policy</a><a href="#" class="btn btn-line">Terms</a><a href="#" class="btn btn-line">Cookies</a></div>
        </div>
        <div class="t err">
          <div class="code">404</div><h3>Page not found</h3>
          <p>This page doesn't exist or has moved. Head back home and try again.</p>
          <div class="acts"><a href="{{ url('/') }}" class="btn btn-navy">Back to home</a></div>
        </div>
        <div class="t err">
          <div class="code">500</div><h3>Server error</h3>
          <p>Something went wrong on our side and we've been notified. Try again in a moment.</p>
          <div class="acts"><a href="{{ url('/') }}" class="btn btn-line">Try again</a><a href="{{ url('/contact') }}" class="btn btn-line">Report a problem</a></div>
        </div>
      </div>
    </div>
  </section>

  {{-- CTA --}}
  <section class="cta">
    <div class="wrap rv">
      <h2>Ready to visit the campus?</h2>
      <p>We'd love to show you around. Book a campus tour or start your application today.</p>
      <div class="hero-cta">
        <a href="{{ route('admissions') }}" class="btn btn-gold">Start your application</a>
        <a href="{{ route('contact') }}" class="btn btn-ghost">Book a tour</a>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
(function(){
  'use strict';
  const $=(s,c=document)=>c.querySelector(s), $$=(s,c=document)=>[...c.querySelectorAll(s)];

  /* Reveal */
  if('IntersectionObserver' in window){
    const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}}),{threshold:.08});
    $$('.hub .rv').forEach(el=>io.observe(el));
  } else $$('.hub .rv').forEach(el=>el.classList.add('in'));

  /* Sub-nav scroll spy + smooth scroll */
  const links=$$('.subnav .nav-link');
  links.forEach(a=>a.addEventListener('click',e=>{
    const t=$(a.getAttribute('href'));
    if(t){e.preventDefault();window.scrollTo({top:t.getBoundingClientRect().top+scrollY-64,behavior:'smooth'})}
  }));
  if('IntersectionObserver' in window){
    const spy=new IntersectionObserver(es=>es.forEach(e=>{
      if(e.isIntersecting) links.forEach(a=>a.classList.toggle('on',a.getAttribute('href')==='#'+e.target.id));
    }),{rootMargin:'-30% 0px -60% 0px'});
    $$('.hub section[id]').forEach(s=>spy.observe(s));
  }

  /* Gallery filter */
  const gchips=$$('#gallery .chip'), tiles=$$('#gallery .tile');
  gchips.forEach(c=>c.addEventListener('click',()=>{
    gchips.forEach(x=>x.classList.toggle('on',x===c));
    tiles.forEach(t=>t.style.display=(c.dataset.filter==='all'||t.dataset.cat===c.dataset.filter)?'':'none');
  }));

  /* News filter */
  const nchips=$$('#news-chips .chip'), rows=$$('#news .row');
  nchips.forEach(c=>c.addEventListener('click',()=>{
    nchips.forEach(x=>x.classList.toggle('on',x===c));
    const f=c.textContent.trim();
    rows.forEach(r=>r.style.display=(f==='All'||r.dataset.cat===f)?'':'none');
  }));

  /* Events: calendar built from the event cards */
  const evDates=$$('.ev[data-date]').map(e=>e.dataset.date);
  const today=new Date(); today.setHours(0,0,0,0);
  $$('.ev[data-date]').forEach(e=>{ if(new Date(e.dataset.date+'T00:00:00')<today) e.classList.add('past'); });
  let view=new Date(today.getFullYear(),today.getMonth(),1);
  const grid=$('#cal-grid'), title=$('#cal-title');
  function iso(y,m,d){return y+'-'+String(m+1).padStart(2,'0')+'-'+String(d).padStart(2,'0')}
  function draw(){
    const y=view.getFullYear(), m=view.getMonth();
    title.textContent=view.toLocaleDateString('en-GB',{month:'long',year:'numeric'});
    let h=['Su','Mo','Tu','We','Th','Fr','Sa'].map(d=>'<i>'+d+'</i>').join('');
    const first=new Date(y,m,1).getDay(), days=new Date(y,m+1,0).getDate(), prev=new Date(y,m,0).getDate();
    for(let i=first;i>0;i--) h+='<b class="dim">'+(prev-i+1)+'</b>';
    for(let d=1;d<=days;d++){
      const k=iso(y,m,d), cls=[];
      if(evDates.includes(k)) cls.push('ev');
      if(new Date(y,m,d).getTime()===today.getTime()) cls.push('today');
      h+='<b class="'+cls.join(' ')+'">'+d+'</b>';
    }
    grid.innerHTML=h;
  }
  $('#cal-prev').addEventListener('click',()=>{view.setMonth(view.getMonth()-1);draw()});
  $('#cal-next').addEventListener('click',()=>{view.setMonth(view.getMonth()+1);draw()});
  draw();

  /* FAQ search */
  const fs=$('#faq-search'), qs=$$('details.q'), fe=$('#faq-empty');
  fs&&fs.addEventListener('input',()=>{
    const q=fs.value.toLowerCase().trim(); let n=0;
    qs.forEach(d=>{const ok=!q||d.textContent.toLowerCase().includes(q); d.style.display=ok?'':'none'; if(ok)n++; if(q&&ok)d.open=true});
    $$('.fg').forEach(g=>g.style.display=$$('details.q',g).some(d=>d.style.display!=='none')?'':'none');
    fe.style.display=n?'none':'block';
  });
})();
</script>
@endpush