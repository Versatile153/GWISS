@extends('layouts.app')

@section('title', 'God\'s Wisdom International Secondary School — Where Excellence Meets Character')
@section('meta_description', 'God\'s Wisdom International Secondary School, Ozubulu, Anambra State — a premier full-boarding school where academic ambition meets moral formation. Apply for 2026/2027.')
@section('og_title', 'GWISS — Where Excellence Meets Character')
@section('og_description', 'A premier full-boarding secondary school in Ozubulu, Anambra State. Academic excellence, Christian values, global competence.')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,700;1,9..144,500&display=swap" rel="stylesheet">
<style>
.home-page{
  --navy:#0B1F4B; --navy-2:#13306F; --ink:#0A1226; --gold:#E0B43A; --gold-soft:#FBF1CF; --gold-dk:#7A5B08;
  --paper:#F5F6FA; --white:#fff; --muted:#5A6479; --line:#E1E5EF; --ok:#35C77E;
  --head:'Fraunces',Georgia,serif; --body:'DM Sans',system-ui,sans-serif;
  --r-lg:28px; --r-md:16px; --r-sm:10px;
  font-family:var(--body); color:var(--ink); background:var(--paper); line-height:1.65;
  -webkit-font-smoothing:antialiased; overflow-x:clip;
}
.home-page *{box-sizing:border-box}
.home-page h1,.home-page h2,.home-page h3,.home-page h4{font-family:var(--head);font-weight:700;line-height:1.1;letter-spacing:-.02em;margin:0;text-wrap:balance}
.home-page p{margin:0}
.home-page a{color:inherit;text-decoration:none}
.home-page :focus-visible{outline:3px solid var(--gold);outline-offset:3px;border-radius:6px}
.wrap{width:min(1180px,92%);margin-inline:auto}
.sec{padding:clamp(64px,9vw,112px) 0}
.sec-head{display:flex;justify-content:space-between;align-items:end;gap:20px;flex-wrap:wrap;margin-bottom:36px}
.sec-head h2{font-size:clamp(1.9rem,4vw,2.9rem);max-width:18ch}
.sec-head p{color:var(--muted);max-width:44ch}
.link{font-weight:700;color:var(--navy);border-bottom:2px solid var(--gold);padding-bottom:2px}
.link:hover{color:var(--gold-dk)}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:0 26px;border-radius:999px;font-weight:700;font-size:.95rem;border:1.5px solid transparent;transition:background .2s,transform .2s,border-color .2s}
.btn-gold{background:var(--gold);color:var(--ink)} .btn-gold:hover{background:#ECC456;transform:translateY(-2px)}
.btn-ghost{border-color:rgba(255,255,255,.35);color:#fff} .btn-ghost:hover{border-color:var(--gold);color:var(--gold)}

/* Hero */
.hero{background:var(--navy);color:#fff;position:relative;overflow:hidden;padding:clamp(48px,7vw,88px) 0 clamp(72px,9vw,112px)}
.hero::after{content:'';position:absolute;width:700px;height:700px;left:-260px;bottom:-320px;border-radius:50%;background:radial-gradient(circle,rgba(224,180,58,.22),transparent 68%)}
.hero .wrap{display:grid;grid-template-columns:1.1fr .9fr;gap:clamp(32px,5vw,72px);align-items:center;position:relative;z-index:1}
@media(max-width:900px){.hero .wrap{grid-template-columns:1fr}}
.kicker{display:inline-flex;align-items:center;gap:10px;padding:7px 16px;border-radius:999px;border:1px solid rgba(255,255,255,.18);font-size:.9rem;color:#C9D3EA;margin-bottom:26px}
.kicker i{width:8px;height:8px;border-radius:50%;background:var(--ok)}
.hero h1{font-size:clamp(2.9rem,7.4vw,6rem);font-weight:500;line-height:.98;letter-spacing:-.035em}
.hero h1 span{display:block}
.hero h1 .gold{font-style:italic;color:var(--gold)}
.hero .sub{margin:26px 0 32px;max-width:50ch;color:#C9D3EA;font-size:1.1rem}
.hero-cta{display:flex;gap:12px;flex-wrap:wrap}
.hero-art{position:relative;padding-bottom:56px}
.hero-art img{display:block;width:100%;aspect-ratio:4/4.6;object-fit:cover;border-radius:var(--r-lg) var(--r-lg) 140px var(--r-lg)}
.glance{position:absolute;left:-28px;bottom:0;width:min(300px,86%);background:var(--white);color:var(--ink);border-radius:var(--r-md);padding:20px 22px;box-shadow:0 24px 50px -24px rgba(0,0,0,.6)}
@media(max-width:900px){.glance{left:12px}}
.glance h3{font-size:1.05rem;color:var(--navy);margin-bottom:8px}
.glance dl{margin:0}
.glance dl div{display:flex;justify-content:space-between;gap:12px;padding:7px 0;border-bottom:1px solid var(--line);font-size:.9rem}
.glance dl div:last-of-type{border:0}
.glance dt{color:var(--muted)} .glance dd{margin:0;font-weight:700;text-align:right}
.glance .live{color:#1F7A5C;display:inline-flex;align-items:center;gap:6px}
.glance .live::before{content:'';width:7px;height:7px;border-radius:50%;background:var(--ok)}
.glance .motto{margin-top:10px;padding-top:12px;border-top:1px solid var(--line);font:italic 500 1.05rem var(--head);color:var(--gold-dk)}

/* Marquee */
.marquee{background:var(--gold);color:var(--ink);overflow:hidden;white-space:nowrap;padding:18px 0}
.track{display:inline-flex;gap:48px;padding-right:48px;animation:slide 48s linear infinite}
.marquee:hover .track{animation-play-state:paused}
@keyframes slide{to{transform:translateX(-50%)}}
.track span{font:700 clamp(1.1rem,2vw,1.4rem) var(--head);display:inline-flex;align-items:center;gap:48px}
.track span::after{content:'';width:7px;height:7px;border-radius:50%;background:var(--navy)}

/* Welcome */
.welcome{display:grid;grid-template-columns:.7fr 1.3fr;gap:clamp(32px,6vw,80px);align-items:start}
@media(max-width:900px){.welcome{grid-template-columns:1fr}}
.welcome aside{position:sticky;top:96px}
@media(max-width:900px){.welcome aside{position:static}}
.welcome .label{display:inline-block;padding:5px 14px;border-radius:999px;background:var(--gold-soft);color:var(--gold-dk);font-weight:700;font-size:.86rem;margin-bottom:16px}
.welcome aside h3{font:500 1.25rem/1.45 var(--body);letter-spacing:0;color:var(--ink);max-width:26ch}
.sig{margin-top:26px;padding-top:20px;border-top:1px solid var(--line)}
.sig b{display:block;font:700 1.15rem var(--head);color:var(--navy)}
.sig span{font-size:.9rem;color:var(--muted)}
.letter .lead{font:500 clamp(1.6rem,3vw,2.3rem)/1.25 var(--head);color:var(--navy);margin-bottom:24px}
.letter p{color:var(--muted);font-size:1.05rem;margin-bottom:18px;max-width:62ch}
.pull{margin:30px 0;padding:6px 0 6px 24px;border-left:4px solid var(--gold);font:italic 500 clamp(1.25rem,2.2vw,1.6rem)/1.4 var(--head);color:var(--navy);max-width:48ch}

/* Stats */
.stats{background:var(--white);border-block:1px solid var(--line)}
.stats .wrap{display:grid;grid-template-columns:repeat(4,1fr)}
.stats div{padding:36px 20px;text-align:center;border-right:1px solid var(--line)}
.stats div:last-child{border:0}
.stats b{display:block;font:700 clamp(2.4rem,5vw,3.6rem) var(--head);color:var(--navy);line-height:1}
.stats b sup{font-size:.45em;color:var(--gold-dk)}
.stats span{font-size:.92rem;color:var(--muted)}
@media(max-width:640px){.stats .wrap{grid-template-columns:repeat(2,1fr)}.stats div:nth-child(2){border-right:0}.stats div:nth-child(-n+2){border-bottom:1px solid var(--line)}}

/* Programmes */
.progs{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
@media(max-width:900px){.progs{grid-template-columns:repeat(2,1fr)}}
@media(max-width:480px){.progs{grid-template-columns:1fr}}
.prog{position:relative;aspect-ratio:3/4;border-radius:var(--r-md);overflow:hidden;display:flex;align-items:end;background:var(--navy)}
.prog img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .7s}
.prog:hover img{transform:scale(1.06)}
.prog::after{content:'';position:absolute;inset:0;background:linear-gradient(transparent 40%,rgba(10,18,38,.92))}
.prog div{position:relative;z-index:2;padding:22px;color:#fff}
.prog h3{font-size:1.4rem;margin-bottom:4px}
.prog span{font-size:.9rem;color:#D5DDF0}

/* Difference */
.diff{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}
@media(max-width:760px){.diff{grid-template-columns:1fr}}
.diff article{background:var(--paper);border:1px solid var(--line);border-radius:var(--r-md);padding:30px;transition:border-color .2s}
.diff article:hover{border-color:var(--navy)}
.diff h3{font-size:1.45rem;color:var(--navy);margin-bottom:12px}
.diff .a{color:var(--muted)}
.diff .a strong{color:var(--ink)}

/* Testimonials */
.dark{background:var(--ink);color:#fff}
.dark .sec-head p{color:#9AA6C2}
.quotes{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
@media(max-width:900px){.quotes{grid-template-columns:1fr}}
.quote{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:var(--r-lg);padding:28px;display:flex;flex-direction:column;gap:22px}
.quote p{font:italic 500 1.15rem/1.55 var(--head);flex:1}
.quote footer{display:flex;align-items:center;gap:14px}
.av{width:48px;height:48px;border-radius:50%;background:var(--gold);color:var(--ink);display:grid;place-items:center;font:700 1rem var(--head);flex-shrink:0}
.quote b{display:block;font-size:.98rem}
.quote small{color:#9AA6C2;font-size:.86rem}

/* News */
.news{display:grid;grid-template-columns:1.3fr 1fr;gap:28px}
@media(max-width:900px){.news{grid-template-columns:1fr}}
.lead-story{background:var(--white);border:1px solid var(--line);border-radius:var(--r-lg);overflow:hidden;display:flex;flex-direction:column;transition:border-color .2s}
.lead-story:hover{border-color:var(--navy)}
.lead-story .im{aspect-ratio:16/10;overflow:hidden}
.lead-story img{width:100%;height:100%;object-fit:cover;transition:transform .7s}
.lead-story:hover img{transform:scale(1.04)}
.lead-story .tx{padding:26px 28px 30px}
.tag{display:inline-block;padding:4px 12px;border-radius:999px;background:var(--gold-soft);color:var(--gold-dk);font-size:.8rem;font-weight:700;margin-bottom:12px}
.lead-story h3{font-size:clamp(1.5rem,2.6vw,2rem);color:var(--navy);margin-bottom:12px}
.lead-story p{color:var(--muted);margin-bottom:16px}
.lead-story .date{font-size:.88rem;color:var(--muted)}
.rows{display:flex;flex-direction:column;gap:8px}
.row{display:grid;grid-template-columns:84px 1fr;gap:16px;align-items:center;padding:12px;border-radius:var(--r-md);transition:background .2s}
.row:hover{background:var(--white)}
.row img{width:84px;height:84px;border-radius:var(--r-sm);object-fit:cover}
.row small{display:block;font-size:.84rem;color:var(--gold-dk);font-weight:700}
.row h4{font:700 1rem var(--body);letter-spacing:0;color:var(--ink);margin-top:2px}

/* Gallery */
.bento{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:200px;gap:14px;grid-auto-flow:dense}
.tile{position:relative;overflow:hidden;border-radius:var(--r-md);background:var(--navy)}
.tile.w{grid-column:span 2}.tile.t{grid-row:span 2}
.tile.big{grid-column:span 2;grid-row:span 2}
.tile img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .7s}
.tile:hover img{transform:scale(1.06)}
.tile::after{content:'';position:absolute;inset:0;background:linear-gradient(transparent 55%,rgba(10,18,38,.85))}
.tile span{position:absolute;left:16px;bottom:14px;z-index:2;color:#fff;font-weight:700}
@media(max-width:760px){.bento{grid-template-columns:repeat(2,1fr)}.tile.big{grid-column:span 2;grid-row:span 1}}

/* CTA */
.cta{background:var(--navy);color:#fff;text-align:center;padding:clamp(72px,10vw,120px) 0;position:relative;overflow:hidden}
.cta::before{content:'';position:absolute;width:600px;height:600px;right:-200px;top:-260px;border-radius:50%;background:radial-gradient(circle,rgba(224,180,58,.25),transparent 68%)}
.cta .wrap{position:relative}
.cta .kicker{margin-bottom:22px}
.cta h2{font-size:clamp(2.2rem,6vw,4.4rem);font-weight:500;max-width:15ch;margin:0 auto 20px}
.cta h2 em{font-style:italic;color:var(--gold)}
.cta p{color:#C9D3EA;max-width:52ch;margin:0 auto 30px;font-size:1.08rem}
.cta .hero-cta{justify-content:center}

.home-page .rv{opacity:0;transform:translateY(16px);transition:opacity .7s,transform .7s}
.home-page .rv.in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){.home-page *{animation:none!important;transition-duration:.01ms!important}.home-page .rv{opacity:1;transform:none}}
@media print{.marquee,.cta,.hero-cta{display:none}}
</style>
@endpush

@section('content')
@php
  $pc  = fn($key, ...$default) => \App\Models\PageContent::get('home', $key, ...$default);
  $img = fn($id, $w = 900) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=80";
  $marqueeItems = explode(',', $pc('marquee_items', 'Academic Excellence,Moral Rectitude,Global Competence,In God We Trust,Full Boarding,WAEC · NECO · JAMB'));
  $pull = $pc('welcome_pullquote');
  $testiInitials = ['1' => 'MO', '2' => 'CE', '3' => 'NN'];
  $programmes = [
    ['academics', 'programmes', '1503676260728-1c00da094a0b', 'Junior secondary students', 'book1_title', 'Junior Secondary', 'book1_sub', 'JSS 1 — JSS 3'],
    ['academics', 'programmes', '1523240795612-9a054b0db644', 'Senior secondary students', 'book2_title', 'Senior Secondary', 'book2_sub', 'SSS 1 — SSS 3'],
    ['academics', 'digital',    '1531482615713-2afd69097998', 'Digital learning',          'book3_title', 'Digital Learning',  'book3_sub', 'CBT · Coding · Library'],
    ['student-life','faith',    '1507692049790-de58290a4334', 'Faith formation',           'book4_title', 'Faith Formation',   'book4_sub', 'Chapel & Devotion'],
  ];
@endphp

<div class="home-page">

  {{-- HERO --}}
  <header class="hero">
    <div class="wrap">
      <div>
        <div class="kicker"><i aria-hidden="true"></i>{{ $pc('hero_kicker', 'GWISS · Now Enrolling for 2026/2027') }}</div>
        <h1>
          <span>{{ $pc('hero_heading_1', 'Raised on') }}</span>
          <span class="gold">{{ $pc('hero_heading_2', 'Wisdom.') }}</span>
          <span>{{ $pc('hero_heading_3', 'Rooted in Truth.') }}</span>
        </h1>
        <p class="sub">{{ $pc('hero_subhead', 'A full-boarding secondary school in Ozubulu where rigorous academics meet unshakeable character. Small classes. Devoted teachers. A community that shapes the mind, heart and soul — for life.') }}</p>
        <div class="hero-cta">
          <a href="{{ route('admissions') }}#apply" class="btn btn-gold">{{ $pc('hero_cta_primary', 'Start Your Application →') }}</a>
          <a href="{{ route('about') }}" class="btn btn-ghost">{{ $pc('hero_cta_secondary', 'Discover GWISS') }}</a>
        </div>
      </div>

      <div class="hero-art">
        <img src="{{ $img('1562774053-701939374585', 1100) }}" alt="GWISS campus">
        <aside class="glance" aria-label="At a glance">
          <h3>At a glance</h3>
          <dl>
            <div><dt>Founded</dt><dd>{{ $pc('glance_founded', 'September 2026') }}</dd></div>
            <div><dt>Location</dt><dd>{{ $pc('glance_location', 'Ozubulu, Anambra') }}</dd></div>
            <div><dt>Model</dt><dd>{{ $pc('glance_model', 'Full Boarding') }}</dd></div>
            <div><dt>Ratio</dt><dd>{{ $pc('glance_ratio', '1 : 15') }}</dd></div>
            <div><dt>Status</dt><dd class="live">{{ $pc('glance_status', 'Now Enrolling') }}</dd></div>
          </dl>
          <div class="motto">{{ $pc('glance_motto', 'In God We Trust') }}</div>
        </aside>
      </div>
    </div>
  </header>

  {{-- MARQUEE --}}
  <div class="marquee" aria-hidden="true">
    <div class="track">
      @foreach(array_merge($marqueeItems, $marqueeItems) as $item)<span>{{ trim($item) }}</span>@endforeach
    </div>
  </div>

  {{-- WELCOME --}}
  <section class="sec" id="welcome">
    <div class="wrap welcome">
      <aside class="rv">
        <span class="label">{{ $pc('welcome_label', 'From the Principal') }}</span>
        <h3>{{ $pc('welcome_intro', 'A letter to families considering GWISS for the next chapter of their child\'s education.') }}</h3>
        <div class="sig">
          <b>{{ $pc('welcome_sig_name', 'The Principal') }}</b>
          <span>{{ $pc('welcome_sig_role', 'God\'s Wisdom Int\'l') }}</span>
        </div>
      </aside>
      <div class="letter rv">
        <p class="lead">{{ $pc('welcome_lead', 'Thirty years ago, we opened a primary school with a single conviction — that a child\'s mind and a child\'s character must grow together.') }}</p>
        <p>{!! $pc('welcome_p1', 'In September 2026, that conviction took its next form...') !!}</p>
        @if($pull)<div class="pull">{!! $pull !!}</div>@endif
        <p>{!! $pc('welcome_p2') !!}</p>
        <p>{{ $pc('welcome_p3') }}</p>
      </div>
    </div>
  </section>

  {{-- STATS --}}
  <section class="stats">
    <div class="wrap">
      <div class="rv"><b data-count="{{ $pc('stat1_value', '30') }}">{{ $pc('stat1_value', '30') }}<sup>{{ $pc('stat1_sup', '+') }}</sup></b><span>{{ $pc('stat1_label', 'Years of legacy') }}</span></div>
      <div class="rv"><b data-count="{{ $pc('stat2_value', '5') }}">{{ $pc('stat2_value', '5') }}</b><span>{{ $pc('stat2_label', 'Core values') }}</span></div>
      <div class="rv"><b data-count="{{ $pc('stat3_value', '15') }}">{{ $pc('stat3_value', '15') }}</b><span>{{ $pc('stat3_label', 'Max class size') }}</span></div>
      <div class="rv"><b>{{ $pc('stat4_value', '1:15') }}</b><span>{{ $pc('stat4_label', 'Teacher ratio') }}</span></div>
    </div>
  </section>

  {{-- PROGRAMMES --}}
  <section class="sec" id="programmes">
    <div class="wrap">
      <div class="sec-head rv">
        <h2>{{ $pc('programmes_heading', 'A curriculum built for two worlds.') }}</h2>
        <p>{{ $pc('programmes_sub') }}</p>
      </div>
      <div class="progs">
        @foreach($programmes as [$route, $anchor, $photo, $alt, $tKey, $tDef, $sKey, $sDef])
          <a href="{{ route($route) }}#{{ $anchor }}" class="prog rv">
            <img src="{{ $img($photo, 800) }}" alt="{{ $alt }}" loading="lazy">
            <div><h3>{{ $pc($tKey, $tDef) }}</h3><span>{{ $pc($sKey, $sDef) }}</span></div>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- DIFFERENCE --}}
  <section class="sec" style="background:var(--white)">
    <div class="wrap">
      <div class="sec-head rv">
        <h2>{{ $pc('diff_heading', 'Four reasons. One school.') }}</h2>
        <p>{{ $pc('diff_sub') }}</p>
      </div>
      <div class="diff">
        @foreach([1,2,3,4] as $n)
          <article class="rv">
            <h3>{{ $pc("diff{$n}_q") }}</h3>
            <div class="a">{!! $pc("diff{$n}_a") !!}</div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- TESTIMONIALS --}}
  <section class="sec dark">
    <div class="wrap">
      <div class="sec-head rv">
        <h2>{{ $pc('testi_heading', 'What families are saying.') }}</h2>
        <p>{{ $pc('testi_sub') }}</p>
      </div>
      <div class="quotes">
        @foreach($testiInitials as $i => $initials)
          <figure class="quote rv" style="margin:0">
            <p>{{ $pc("testi{$i}_quote") }}</p>
            <footer>
              <span class="av" aria-hidden="true">{{ $initials }}</span>
              <div><b>{{ $pc("testi{$i}_name") }}</b><small>{{ $pc("testi{$i}_role") }}</small></div>
            </footer>
          </figure>
        @endforeach
      </div>
    </div>
  </section>

  {{-- NEWS --}}
  <section class="sec" id="news">
    <div class="wrap">
      <div class="sec-head rv">
        <h2>{{ $pc('news_heading', 'From the campus.') }}</h2>
        <a href="#" class="link">{{ $pc('news_cta', 'All stories →') }}</a>
      </div>
      <div class="news rv">
        <a href="#" class="lead-story">
          <div class="im"><img src="{{ $img('1523050854058-8df90110c9f1', 1200) }}" alt="Inauguration ceremony" loading="lazy"></div>
          <div class="tx">
            <span class="tag">{{ $pc('news_lead_cat', 'Academic · Feature') }}</span>
            <h3>{{ $pc('news_lead_title', 'GWISS Secondary Arm Officially Inaugurated') }}</h3>
            <p>{{ $pc('news_lead_body') }}</p>
            <span class="date">{{ $pc('news_lead_date', '04 September 2026') }}</span>
          </div>
        </a>
        <div class="rows">
          @foreach([
            ['1546519638-68e109498ffc','18 Oct 2026','Inter-House Sports Week Kicks Off'],
            ['1507692049790-de58290a4334','02 Nov 2026','Chapel Service Marks Start of New Term'],
            ['1521587760476-6c12a4b040da','15 Nov 2026','New Digital Library Opens to Students'],
            ['1513364776144-60967b0f800f','28 Nov 2026','Cultural Day Celebrates Igbo Heritage'],
          ] as [$p, $d, $t])
            <a href="#" class="row">
              <img src="{{ $img($p, 200) }}" alt="" loading="lazy">
              <div><small>{{ $d }}</small><h4>{{ $t }}</h4></div>
            </a>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- GALLERY --}}
  <section class="sec" style="background:var(--white);padding-top:clamp(64px,9vw,104px)">
    <div class="wrap">
      <div class="sec-head rv">
        <h2>{{ $pc('gallery_heading', 'A life lived in full.') }}</h2>
        <a href="#" class="link">{{ $pc('gallery_cta', 'Full gallery →') }}</a>
      </div>
      <div class="bento rv">
        @foreach([
          ['big','1595526114035-0d45ed16cfbf','Boarding house dormitory','Boarding life'],
          ['','1546519638-68e109498ffc','Sports','Inter-house sports'],
          ['t','1507692049790-de58290a4334','Chapel','Chapel service'],
          ['','1523240795612-9a054b0db644','Clubs','Clubs & drama'],
          ['','1513364776144-60967b0f800f','Cultural day','Cultural day'],
          ['w','1497633762265-9d179a990aa6','Study','Study sessions'],
        ] as [$cls, $p, $alt, $cap])
          <a href="#" class="tile {{ $cls }}"><img src="{{ $img($p, $cls ? 1200 : 700) }}" alt="{{ $alt }}" loading="lazy"><span>{{ $cap }}</span></a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- CTA --}}
  <section class="cta">
    <div class="wrap rv">
      <div class="kicker">{{ $pc('cta_kicker', 'Begin Your Journey') }}</div>
      <h2>{{ $pc('cta_heading_1', "Your Child's") }} <em>{{ $pc('cta_heading_2', 'Next Chapter') }}</em> {{ $pc('cta_heading_3', 'Starts Here.') }}</h2>
      <p>{{ $pc('cta_body', 'Applications for the 2026/2027 session are now open...') }}</p>
      <div class="hero-cta">
        <a href="{{ route('admissions') }}#apply" class="btn btn-gold">{{ $pc('cta_btn_primary', 'Apply Now →') }}</a>
        <a href="{{ route('contact') }}" class="btn btn-ghost">{{ $pc('cta_btn_secondary', 'Book a Tour') }}</a>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
(function(){
  'use strict';
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const rv = document.querySelectorAll('.home-page .rv');
  if('IntersectionObserver' in window && !reduce){
    const io = new IntersectionObserver(es => es.forEach(e => { if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } }), {threshold:.1});
    rv.forEach(el => io.observe(el));
  } else rv.forEach(el => el.classList.add('in'));

  /* Count-up for numeric stats */
  const counters = document.querySelectorAll('[data-count]');
  if('IntersectionObserver' in window && !reduce){
    const io = new IntersectionObserver(es => es.forEach(e => {
      if(!e.isIntersecting) return;
      const el = e.target, target = parseFloat(el.dataset.count);
      io.unobserve(el);
      if(isNaN(target)) return;
      const sup = el.querySelector('sup'), tail = sup ? sup.outerHTML : '';
      const start = performance.now(), dur = 1200;
      (function tick(now){
        const p = Math.min(1, (now - start) / dur);
        el.innerHTML = Math.round(target * (1 - Math.pow(1 - p, 3))) + tail;
        if(p < 1) requestAnimationFrame(tick);
      })(start);
    }), {threshold:.6});
    counters.forEach(c => io.observe(c));
  }
})();
</script>
@endpush