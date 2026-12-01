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
.about-page{
  --navy:#0A1F44; --night:#061530; --gold:#D4AF37; --gold-light:#F0D77A; --gold-deep:#7D600F;
  --crimson:#9B2033; --mist:#F3F5F9; --white:#fff; --muted:#4D5772; --line:#DDE1EA;
  --head:'Cormorant Garamond',Georgia,serif; --body:'Inter',system-ui,-apple-system,sans-serif; --script:'Great Vibes',cursive;
  --r-s:12px; --r-l:24px; --space:clamp(72px,9vw,120px); --gutter:clamp(20px,4vw,40px);
  --ap-top:0px;
  background:var(--white); color:var(--navy); font:400 1rem/1.75 var(--body);
  -webkit-font-smoothing:antialiased; overflow-x:clip;
}
.about-page *,.about-page *::before,.about-page *::after{ box-sizing:border-box; }
.about-page h1,.about-page h2,.about-page h3,.about-page p,.about-page figure,.about-page blockquote{ margin:0; }
.about-page h1,.about-page h2,.about-page h3{ font-family:var(--head); font-weight:700; line-height:1.1; letter-spacing:-.015em; text-wrap:balance; color:inherit; }
.about-page h2{ font-size:clamp(2.3rem,4.4vw,3.6rem); }
.about-page h3{ font-size:1.6rem; }
.about-page p,.about-page li,.about-page dd,.about-page a{ overflow-wrap:break-word; }
.about-page img{ display:block; max-width:100%; }
.about-page a{ color:inherit; }
.about-page mark{ background:linear-gradient(transparent 62%,rgba(212,175,55,.38) 62%); color:var(--navy); font-weight:600; }
.about-page :focus-visible{ outline:3px solid var(--gold); outline-offset:3px; }
.about-page section[id]{ scroll-margin-top:calc(var(--ap-top) + 64px); }

.ap-wrap{ width:min(1200px, 100% - 2 * var(--gutter)); margin-inline:auto; }
.ap-band{ padding-block:var(--space); }
.ap-mist{ background:var(--mist); }
.ap-head{ display:grid; grid-template-columns:minmax(0,1.2fr) minmax(0,1fr); gap:20px 64px; align-items:end; margin-bottom:clamp(36px,5vw,56px); }
.ap-head p{ color:var(--muted); max-width:52ch; }

.ap-btn{ display:inline-flex; align-items:center; justify-content:center; min-height:52px; padding:12px 28px; border-radius:99px; border:1.5px solid transparent; font:600 .95rem/1.2 var(--body); text-decoration:none; transition:background-color .2s,color .2s; }
.about-page .ap-gold{ background:var(--gold); color:var(--night); }
.about-page .ap-gold:hover{ background:var(--gold-light); }
.about-page .ap-line{ border-color:rgba(255,255,255,.45); color:var(--white); }
.about-page .ap-line:hover{ background:var(--white); color:var(--navy); }
.ap-actions{ display:flex; flex-wrap:wrap; gap:12px; margin-top:32px; }

/* ---------- HERO ---------- */
.ap-hero{ background:var(--night); color:var(--white); padding-top:clamp(48px,7vw,96px); overflow:hidden; }
.ap-hero-grid{ display:grid; grid-template-columns:minmax(0,7fr) minmax(0,5fr); gap:clamp(32px,6vw,80px); align-items:end; }
.ap-hero-copy{ padding-bottom:clamp(48px,6vw,88px); align-self:center; }
.ap-crumb{ display:flex; gap:10px; font-size:.86rem; color:#AEB9D2; margin-bottom:24px; }
.about-page .ap-crumb a{ color:var(--gold-light); }
.ap-hero h1{ font-size:clamp(2.7rem,6.2vw,5.4rem); line-height:1; max-width:16ch; }
.ap-lead{ margin-top:24px !important; max-width:56ch; font-size:1.1rem; color:#D3DAEA; }
.ap-motto{ margin-top:18px !important; font-family:var(--script); font-size:1.9rem; color:var(--gold-light); }
.ap-arch{ position:relative; padding:16px 16px 0; border:1px solid rgba(212,175,55,.5); border-bottom:0; border-radius:999px 999px 0 0; }
.ap-arch img{ width:100%; aspect-ratio:4/5; object-fit:cover; border-radius:999px 999px 0 0; background:var(--navy); }

/* ---------- NUMBERS ---------- */
.ap-numbers{ background:var(--gold); color:var(--night); }
.ap-numbers .ap-wrap{ display:grid; grid-template-columns:repeat(4,1fr); gap:20px; padding-block:28px; }
.ap-numbers div div{ display:flex; align-items:center; gap:14px; }
.ap-numbers b{ font:700 3rem/1 var(--head); }
.ap-numbers span{ font-size:.9rem; font-weight:600; line-height:1.35; }

/* ---------- PAGE MENU ---------- */
.ap-menu{ position:sticky; top:var(--ap-top); z-index:20; background:var(--white); border-bottom:1px solid var(--line); }
.ap-menu .ap-wrap{ display:flex; gap:6px; overflow-x:auto; padding-block:10px; scrollbar-width:none; }
.about-page .ap-menu a{ flex:none; padding:7px 16px; border-radius:99px; text-decoration:none; font-size:.9rem; font-weight:600; color:var(--muted); }
.about-page .ap-menu a:hover{ background:var(--mist); color:var(--navy); }
.about-page .ap-menu a[aria-current]{ background:var(--navy); color:var(--white); }

/* ---------- WELCOME ---------- */
.ap-welcome{ display:grid; grid-template-columns:minmax(0,7fr) minmax(0,5fr); gap:clamp(40px,6vw,88px); align-items:start; }
.ap-prose p{ color:var(--muted); margin-top:20px; max-width:64ch; }
.ap-quote{ margin-top:32px !important; padding-top:24px; border-top:3px solid var(--gold); font:600 1.45rem/1.5 var(--head); }
.ap-quote cite{ display:block; margin-top:12px; font:600 .88rem var(--body); color:var(--muted); }
.ap-features{ list-style:none; margin:0; padding:8px 32px; background:var(--mist); border-radius:var(--r-l); }
.ap-features li{ display:grid; grid-template-columns:auto minmax(0,1fr); gap:18px; padding:24px 0; }
.ap-features li + li{ border-top:1px solid var(--line); }
.ap-icon{ width:30px; height:30px; fill:none; stroke:var(--gold-deep); stroke-width:1.7; stroke-linecap:round; stroke-linejoin:round; }
.ap-features b{ display:block; font:700 1.3rem/1.3 var(--head); }
.ap-features span{ display:block; color:var(--muted); font-size:.93rem; }

/* ---------- PROPRIETRESS ---------- */
.ap-founder{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,7fr); gap:clamp(40px,6vw,88px); align-items:start; }
.ap-portrait{ position:sticky; top:calc(var(--ap-top) + 80px); }
.ap-frame{ position:relative; height:clamp(280px,100vh - 360px,560px); overflow:hidden; display:grid; place-items:center; border-radius:999px 999px 0 0; background:var(--navy); color:var(--gold-light); font:700 5rem var(--head); }
.ap-frame img{ position:absolute; inset:0; width:100%; height:100%; object-fit:cover; object-position:center top; }
.ap-nameplate{ background:var(--navy); color:var(--white); padding:24px 28px; border-top:5px solid var(--gold); border-radius:0 0 var(--r-l) var(--r-l); }
.ap-nameplate b{ display:block; font:700 1.65rem/1.25 var(--head); }
.ap-nameplate span{ display:block; margin-top:6px; font-size:.9rem; color:#C3CCE0; line-height:1.55; }
.ap-nameplate strong{ display:block; margin-top:12px; color:var(--gold-light); font-weight:600; }
.ap-bio h2{ margin-bottom:24px; }
.ap-bio > p{ color:var(--muted); margin-top:18px; max-width:66ch; }
.ap-maxim{ margin:36px 0 !important; padding:32px clamp(24px,4vw,40px); background:var(--crimson); color:var(--white); border-radius:var(--r-l); }
.ap-maxim p{ font:600 clamp(1.7rem,3vw,2.4rem)/1.3 var(--head); }
.ap-maxim cite{ display:block; margin-top:14px; font-style:normal; font-size:.9rem; color:#F6D9DD; }
.ap-bio h3{ margin:48px 0 20px; }
.ap-timeline{ list-style:none; margin:0 0 8px; padding:0; }
.ap-timeline li{ display:grid; grid-template-columns:72px minmax(0,1fr); gap:32px; }
.ap-timeline time{ font:700 1.5rem/1.3 var(--head); color:var(--gold-deep); }
.ap-timeline div{ position:relative; padding:0 0 28px 28px; border-left:2px solid var(--line); }
.ap-timeline div::before{ content:''; position:absolute; left:-8px; top:7px; width:14px; height:14px; border-radius:50%; background:var(--white); border:3px solid var(--gold); }
.ap-timeline li:last-child div{ padding-bottom:0; border-color:transparent; }
.ap-timeline b{ display:block; line-height:1.5; }
.ap-timeline span{ display:block; color:var(--muted); font-size:.93rem; }
.ap-campuses{ display:flex; flex-wrap:wrap; gap:10px; list-style:none; margin:20px 0 0; padding:0; }
.ap-campuses li{ padding:8px 22px; border:1.5px solid var(--navy); border-radius:99px; font-weight:600; }
.ap-facts{ margin:48px 0 0; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
.ap-facts div{ padding:24px; background:var(--white); border-radius:var(--r-s); }
.ap-facts dt{ font:700 1.3rem var(--head); margin-bottom:6px; }
.ap-facts dd{ margin:0; color:var(--muted); font-size:.93rem; }

/* ---------- PILLARS ---------- */
.ap-pillars{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1px; background:var(--line); border:1px solid var(--line); border-radius:var(--r-l); overflow:hidden; }
.ap-pillars article{ background:var(--white); padding:clamp(28px,4vw,48px); display:flex; flex-direction:column; gap:14px; }
.ap-pillars .ap-icon{ width:40px; height:40px; }
.ap-pillars p{ color:var(--muted); }

/* ---------- MISSION, VISION, MOTTO ---------- */
.ap-compass{ display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:20px; }
.ap-compass article{ display:flex; flex-direction:column; gap:16px; padding:clamp(28px,3.4vw,40px); background:var(--white); border-radius:var(--r-l); }
.ap-compass p{ color:var(--muted); }
.ap-compass small{ margin-top:auto; padding-top:16px; border-top:1px solid var(--line); font-size:.86rem; font-style:italic; color:var(--muted); }
.ap-compass article:last-child{ background:var(--navy); color:var(--white); }
.ap-compass article:last-child p{ color:#D3DAEA; }
.ap-compass article:last-child strong{ color:var(--gold-light); }
.ap-compass article:last-child small{ color:#C3CCE0; border-color:rgba(255,255,255,.2); }

/* ---------- VALUES: G.L.I.D.E ---------- */
.ap-values{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,7fr); gap:clamp(40px,7vw,96px); align-items:start; }
.ap-values-intro{ position:sticky; top:calc(var(--ap-top) + 88px); }
.ap-values-intro p{ color:var(--muted); margin-top:18px; max-width:46ch; }
.ap-word{ display:flex; gap:clamp(6px,1.4vw,14px); margin-top:32px !important; font:700 clamp(3.6rem,8vw,6.4rem)/1 var(--head); color:var(--navy); }
.ap-word span{ padding-bottom:6px; border-bottom:5px solid var(--gold); }
.ap-glide{ list-style:none; margin:0; padding:0; border-top:2px solid var(--navy); }
.ap-glide li{ display:grid; grid-template-columns:clamp(56px,7vw,76px) minmax(0,1fr); gap:6px 24px; align-items:start; padding:28px 0; border-bottom:1px solid var(--line); }
.ap-glide .ap-letter{ font:700 clamp(3rem,5.4vw,4.2rem)/.9 var(--head); color:var(--gold-deep); }
.ap-glide p{ color:var(--muted); margin-top:8px; max-width:56ch; }

/* ---------- ANTHEM & PLEDGE ---------- */
.ap-dark{ background:var(--night); color:var(--white); }
.ap-anthem{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:clamp(36px,6vw,88px); align-items:start; }
.ap-anthem h2{ margin-bottom:28px; }
.ap-verse{ font:italic 500 1.25rem/1.8 var(--head); color:#DDE4F0; }
.ap-chorus{ margin:24px 0; padding:24px 28px; border-left:4px solid var(--gold); background:rgba(255,255,255,.06); border-radius:0 var(--r-s) var(--r-s) 0; }
.ap-chorus b{ display:block; color:var(--gold-light); font-size:.88rem; margin-bottom:6px; }
.ap-chorus p{ font:600 1.25rem/1.75 var(--head); }
.ap-pledge{ padding:clamp(28px,4vw,44px); background:var(--white); color:var(--navy); border-radius:var(--r-l); }
.ap-pledge b{ display:inline-block; margin-bottom:14px; padding:3px 14px; border-radius:99px; background:var(--gold); font-size:.84rem; }
.ap-pledge p{ font:italic 500 1.35rem/1.7 var(--head); }
.ap-slogan{ margin-top:36px; }
.ap-slogan p{ font-family:var(--script); font-size:2rem; line-height:1.5; color:var(--gold-light); margin-top:8px; }

/* ---------- COMMITMENT ---------- */
.ap-commit{ max-width:900px; margin-inline:auto; text-align:center; }
.ap-commit p{ font:600 clamp(1.5rem,2.8vw,2.2rem)/1.5 var(--head); }
.ap-commit cite{ display:inline-block; margin-top:24px; padding-top:14px; border-top:3px solid var(--gold); font-style:normal; font-weight:600; color:var(--muted); }

/* ---------- CTA ---------- */
.ap-cta{ color:var(--white); text-align:center; background:linear-gradient(rgba(6,21,48,.93),rgba(6,21,48,.88)),url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1920&q=80') center/cover; }
.ap-cta h2{ max-width:20ch; margin-inline:auto; }
.ap-cta p{ max-width:56ch; margin:18px auto 0; color:#D3DAEA; }
.ap-cta .ap-actions{ justify-content:center; }

/* ---------- RESPONSIVE ---------- */
@media (max-width:1000px){
  .ap-head,.ap-hero-grid,.ap-welcome,.ap-founder,.ap-values,.ap-anthem,.ap-compass{ grid-template-columns:minmax(0,1fr); }
  .ap-arch{ max-width:420px; width:100%; margin-inline:auto; }
  .ap-hero-copy{ padding-bottom:0; }
  .ap-portrait{ position:static; max-width:460px; width:100%; margin-inline:auto; }
  .ap-frame{ height:auto; aspect-ratio:4/5; }
  .ap-values-intro{ position:static; }
}
@media (max-width:640px){
  .ap-actions .ap-btn{ width:100%; }
  .ap-numbers .ap-wrap{ grid-template-columns:1fr 1fr; }
  .ap-numbers div div{ flex-direction:column; align-items:flex-start; gap:4px; }
  .ap-pillars,.ap-facts{ grid-template-columns:minmax(0,1fr); }
  .ap-glide li{ grid-template-columns:52px minmax(0,1fr); gap:6px 16px; }
  .ap-timeline li{ grid-template-columns:52px minmax(0,1fr); gap:18px; }
  .ap-timeline div{ padding-left:20px; }
  .ap-features{ padding-inline:22px; }
}
@media (prefers-reduced-motion:reduce){ .about-page *{ transition:none !important; scroll-behavior:auto !important; } }
@media print{
  .ap-menu,.ap-cta,.ap-actions{ display:none !important; }
  .ap-portrait,.ap-values-intro{ position:static; }
}
</style>
@endpush

@section('content')
@php
    /* Proprietress profile. Any "proprietress_*" content item overrides the default. */
    $founderName  = $c('proprietress_name', 'Deaconess Amaka J. Chukwuka');
    $founderPhoto = $c('proprietress_photo', 'https://i.imgur.com/MojxB41.jpeg');

    $education = [
        ['1977', 'First School Leaving Certificate', 'Inyaba Central School, Umudim-Nnewi'],
        ['1982', 'West African School Certificate (WASC)', "Girls' High School, now Maria Regina Model Secondary School, Nnewi"],
        ['1985', "Teachers' Grade Two Certificate (TC II)", "Holy Rosary Teachers' Training College, Enugu"],
        ['1992', 'National Certificate in Education (NCE)', "National Teachers' Institute, Kaduna, Obanikoro, Maryland-Lagos Study Centre"],
        ['2014', "Master's degree in English Studies", 'University of Port Harcourt, Rivers State, where she also earned her B.Ed. in Education Foundation in English Language'],
        ['2025', 'Ph.D. in English and Literary Studies', 'University of Nigeria, Nsukka (UNN)'],
    ];

    $profileFacts = [
        'Professional memberships' => 'Association of Public Administration Researchers (ASPAR), Pragmatic Association of Nigeria (PrAN), and the Teachers Registration Council of Nigeria (TRCN).',
        'Experience and travel' => 'Over thirty years of work experience, with travels to many nations including the United States of America, Canada, India and Ghana.',
        'Interests' => 'Reading, research, nurturing children, and attending seminars and conferences.',
        'Faith and family' => 'A committed woman of God and a deaconess in her Christian denomination. She is happily married to Deacon Ifeanyi Chukwuka, and they are blessed with children: Kosisochukwu, Chimdiebube and Jiderechukwu.',
    ];

    $icons = [
        'home'  => 'M3 11l9-7 9 7M5 10v10h14V10M10 20v-6h4v6',
        'globe' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18',
        'cross' => 'M12 3v18M6 8h12',
        'group' => 'M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM3 20c0-4 2.500-6 6-6s6 2 6 6M17 11a2.500 2.500 0 1 0 0-5M17 14c2.500 0 4 2 4 5',
        'mind'  => 'M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.500c1 1 1 1.500 1 2.500h6c0-1 0-1.500 1-2.500A6 6 0 0 0 12 3z',
        'scale' => 'M12 4v16M7 20h10M5 7h14M5 7l-3 7h6zM19 7l-3 7h6z',
        'heart' => 'M12 20s-8-4.500-8-11a4.500 4.500 0 0 1 8-2.800A4.500 4.500 0 0 1 20 9c0 6.500-8 11-8 11z',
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
    <div class="ap-wrap">
      @foreach ($menu as $target => $label)
        <a href="#{{ $target }}">{{ $label }}</a>
      @endforeach
    </div>
  </nav>

  {{-- WELCOME --}}
  <section class="ap-band" id="welcome">
    <div class="ap-wrap ap-welcome">
      <div class="ap-prose">
        <h2>{{ $c('welcome_heading', 'An Intellectual Hub, Rooted in Character.') }}</h2>
        <p>{!! $hl($c('welcome_body_1'), ['academic ambition meets profound moral formation', 'Eziora Enugwu, Ozubulu, Ekwusigo L.G.A., Anambra State']) !!}</p>
        <p>{{ $c('welcome_body_2') }}</p>
        <p>{!! $hl($c('welcome_body_3'), ['compete on the world stage']) !!}</p>
        @if ($c('welcome_quote'))
          <blockquote class="ap-quote">{{ $c('welcome_quote') }}<cite>{{ $c('welcome_quote_cite') }}</cite></blockquote>
        @endif
      </div>
      <ul class="ap-features">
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
      <figure class="ap-portrait">
        <div class="ap-frame">
          <span aria-hidden="true">AC</span>
          <img src="{{ $founderPhoto }}" alt="{{ $founderName }}, Proprietress of God's Wisdom Schools" loading="lazy" referrerpolicy="no-referrer" onerror="this.remove()">
        </div>
        <figcaption class="ap-nameplate">
          <b>{{ $founderName }}</b>
          <span>Ph.D. English and Literary Studies, UNN</span>
          <span>Member, Association of Public Administration Researchers (ASPAR)</span>
          <strong>Founding Proprietress, God's Wisdom Schools</strong>
        </figcaption>
      </figure>

      <div class="ap-bio">
        <h2>Meet Our Proprietress</h2>
        <p>Dr. Amaka Chukwuka is an administrator par excellence whose remarkable contributions to humanity have left indelible footprints in the sands of time. Her life exemplifies faith, integrity, hard work, selfless service and an unwavering commitment to excellence.</p>
        <p>From an early age, she cultivated admirable values and attitudes that have continued to shape her personal, professional and leadership pursuits.</p>

        <blockquote class="ap-maxim">
          <p>“A thing is either well done or not done at all.”</p>
          <cite>Her personal maxim, a reflection of uncompromising standards, meticulousness and dedication to excellence</cite>
        </blockquote>

        <p>Born on 27th November 1962 into the family of the late Chief John Egwuatu of Inyaba, Umudim-Nnewi, in Nnewi North Local Government Area of Anambra State, she inherited the family's cherished values of honesty, diligence and industry, which have remained defining features of her life.</p>

        <h3>Her educational journey</h3>
        <ol class="ap-timeline">
          @foreach ($education as [$year, $award, $school])
            <li><time datetime="{{ $year }}">{{ $year }}</time><div><b>{{ $award }}</b><span>{{ $school }}</span></div></li>
          @endforeach
        </ol>
        <p>With her doctorate from the University of Nigeria, Dr. Chukwuka is a super grade Lioness.</p>

        <h3>Founding God's Wisdom Schools</h3>
        <p>Drawing on a wealth of professional experience gained in various parts of Nigeria, Dr. Chukwuka, in partnership with her beloved husband, established and pioneered God's Wisdom International Schools in Anambra State:</p>
        <ul class="ap-campuses"><li>Nnewi</li><li>Obosi</li><li>Ozubulu</li></ul>
        <p>Through these institutions they provide a complete educational pathway from crèche, nursery and primary education to secondary level. As founding and substantive Proprietress, Dr. Chukwuka has distinguished herself through her contributions to educational excellence and human development, nurturing and shaping the lives of numerous children in their fields of endeavour.</p>
        <p>Her life and accomplishments reflect a devotion to education, Christian values, purposeful leadership and selfless service to humanity.</p>

        <dl class="ap-facts">
          @foreach ($profileFacts as $term => $detail)
            <div><dt>{{ $term }}</dt><dd>{{ $detail }}</dd></div>
          @endforeach
        </dl>
      </div>
    </div>
  </section>

  {{-- PILLARS --}}
  <section class="ap-band" id="pillars">
    <div class="ap-wrap">
      <div class="ap-head">
        <h2>{{ $c('pillars_heading', 'The Four Pillars of GWISS') }}</h2>
        <p>{{ $c('pillars_lead') }}</p>
      </div>
      <div class="ap-pillars">
        @foreach ($pillars as [$icon, $titleKey, $textKey])
          <article>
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
      <div class="ap-head">
        <h2>{{ $c('mvv_heading', 'Mission, Vision & Motto') }}</h2>
        <p>{{ $c('mvv_lead') }}</p>
      </div>
      <div class="ap-compass">
        @foreach ($compass as [$titleKey, $textKey, $verseKey])
          <article>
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
      <div class="ap-values-intro">
        <h2>{{ $c('glide_heading', 'Five core values, one word') }}</h2>
        <p class="ap-word" aria-label="GLIDE">
          @foreach ($glide as [$letter])
            <span aria-hidden="true">{{ $letter }}</span>
          @endforeach
        </p>
        <p>{{ $c('glide_lead', 'Our five core values spell GLIDE, so every student can carry them in a single word and move through school and life with purpose.') }}</p>
      </div>

      <ol class="ap-glide">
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
      <div>
        <h2>{{ $c('anthem_heading', 'School Anthem') }}</h2>
        <p class="ap-verse">{!! nl2br(e($c('anthem_verse_1'))) !!}</p>
        <div class="ap-chorus"><b>Chorus</b><p>{!! nl2br(e($c('anthem_chorus'))) !!}</p></div>
        <p class="ap-verse">{!! nl2br(e($c('anthem_verse_2'))) !!}</p>
      </div>
      <div>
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
      <blockquote class="ap-wrap ap-commit">
        <p>{{ $c('commitment_quote') }}</p>
        <cite>{{ $c('commitment_cite') }}</cite>
      </blockquote>
    </section>
  @endif

  {{-- CTA --}}
  <section class="ap-band ap-cta">
    <div class="ap-wrap">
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

  /* Highlight the current section in the page menu */
  var links = page.querySelectorAll('.ap-menu a');
  var queued = false;
  function mark() {
    queued = false;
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
  window.addEventListener('scroll', function () {
    if (!queued) { queued = true; requestAnimationFrame(mark); }
  }, { passive: true });
  mark();
})();
</script>
@endpush