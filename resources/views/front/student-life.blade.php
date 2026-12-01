@php
    /* ============================================================
       STUDENT LIFE PAGE — fetch content from `page_contents` (cached)
       Cache key: student_life_page_content
       Flush after edits: Cache::forget('student_life_page_content')
       ============================================================ */
    $content = \Illuminate\Support\Facades\Cache::rememberForever('student_life_page_content', function () {
        return \Illuminate\Support\Facades\DB::table('page_contents')
            ->where('page', 'student_life')
            ->pluck('value', 'key')
            ->toArray();
    });

    // Split a multi-line string into trimmed, non-empty lines
    $lines = function ($text) {
        return array_values(array_filter(
            array_map('trim', preg_split("/\r\n|\n|\r/", (string) $text))
        ));
    };

    // Parse "A|B|C" pipe-delimited rows into arrays
    $pipe = function ($text) use ($lines) {
        $out = [];
        foreach ($lines($text) as $line) {
            $parts = array_map('trim', explode('|', $line));
            if (count($parts) >= 3) {
                $out[] = ['a' => $parts[0], 'b' => $parts[1], 'c' => $parts[2]];
            } elseif (count($parts) === 2) {
                $out[] = ['a' => $parts[0], 'b' => $parts[1], 'c' => ''];
            } else {
                $out[] = ['a' => $parts[0], 'b' => '', 'c' => ''];
            }
        }
        return $out;
    };

    // Parse "URL|Caption" gallery rows; falls back to stock images if no URL is provided
    $gallery = function ($text) use ($lines) {
        $out = [];
        $fallbacks = [
            'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=800&q=80',
            'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=800&q=80',
            'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800&q=80',
            'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=800&q=80',
            'https://images.unsplash.com/photo-1526676037777-05a232554f77?w=800&q=80',
            'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=800&q=80',
        ];
        $i = 0;

        foreach ($lines($text) as $line) {
            $parts = array_map('trim', explode('|', $line));

            if (count($parts) >= 2 && preg_match('#^https?://#i', $parts[0])) {
                $img = $parts[0];
                $caption = $parts[1];
            } else {
                $img = $fallbacks[$i % count($fallbacks)];
                $caption = $parts[0];
            }
            $out[] = ['img' => $img, 'caption' => $caption];
            $i++;
        }
        return $out;
    };

    // Render heading with {accent}...{/accent} → <span class="accent">...</span>
    $accent = function ($text) {
        return str_replace(
            ['{accent}', '{/accent}'],
            ['<span class="accent">', '</span>'],
            e($text)
        );
    };

    // Pillar fact chips: bold the leading token when it contains a digit ("4 Houses", "24/7 Supervision")
    $fact = function ($text) {
        $text = trim((string) $text);
        if (preg_match('/^(\S*\d\S*)\s+(.+)$/u', $text, $m)) {
            return '<b>' . e($m[1]) . '</b> ' . e($m[2]);
        }
        return e($text);
    };

    // Pre-parse repeating collections
    $rhythmItems  = $pipe($content['rhythm_items']   ?? '');
    $clubItems    = $pipe($content['clubs_items']    ?? '');
    $sportItems   = $pipe($content['sports_items']   ?? '');
    $wellItems    = $pipe($content['well_items']     ?? '');
    $faithItems   = $lines($content['faith_items']   ?? '');
    $galleryItems = $gallery($content['gallery_items'] ?? '');

    // Hero photographs (override any of them from page_contents: hero_img_1, hero_img_2, hero_img_3)
    $heroImg1 = $content['hero_img_1'] ?? 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=900&q=80';
    $heroImg2 = $content['hero_img_2'] ?? 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=80';
    $heroImg3 = $content['hero_img_3'] ?? 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?auto=format&fit=crop&w=600&q=80';

    $quickFacts = [
        ['v' => $content['fact_houses_value'] ?? '4',    'l' => $content['fact_houses_label'] ?? 'Boarding Houses'],
        ['v' => $content['fact_clubs_value']  ?? '12+',  'l' => $content['fact_clubs_label']  ?? 'Clubs & Societies'],
        ['v' => $content['fact_sports_value'] ?? '6',    'l' => $content['fact_sports_label'] ?? 'Sports Teams'],
        ['v' => $content['fact_care_value']   ?? '24/7', 'l' => $content['fact_care_label']   ?? 'Pastoral Care'],
    ];
@endphp

@extends('layouts.app')

@section('title', 'Student Life — God\'s Wisdom International Secondary School')
@section('meta_description', $content['hero_lead'] ?? 'Discover life at God\'s Wisdom International Secondary School, Ozubulu — boarding houses, daily rhythm, clubs & societies, sports, faith & chapel, mentorship, and a caring community beyond the classroom.')
@section('og_title', 'Student Life — GWISS')
@section('og_description', $content['hero_lead'] ?? 'Friendships, faith, sports and service — every day at GWISS is shaped to grow the whole child.')

@push('styles')
<style>
/* ============================================================
   STUDENT LIFE — GWISS
   Identity: the arched chapel window. Arches frame the hero photographs,
   the quick facts, the pillar icons and every student portrait.
   Everything else stays quiet: hairlines, plain type, no card kit.
   ============================================================ */
.student-life-page{
  --ink:#0A1F44; --deep:#061530; --navy-soft:#102a5c;
  --gold:#C9A227; --gold-l:#E8C766; --gold-d:#7A5C0E;
  --crimson:#8B1E2D;
  --mist:#EDF1F7; --chalk:#F8F9FB; --text:#1E2430; --muted:#556073;
  --line:rgba(10,31,68,.13);
  --head:'Cormorant Garamond', Georgia, serif;
  --body:'Inter', system-ui, -apple-system, sans-serif;
  --arch:999px 999px 0 0;
  --ease:cubic-bezier(.22,.61,.36,1);
  background:var(--chalk); color:var(--text);
  font-family:var(--body); line-height:1.7;
}
.student-life-page *{ box-sizing:border-box; }
.student-life-page h1,.student-life-page h2,.student-life-page h3,
.student-life-page h4,.student-life-page h5{
  font-family:var(--head); color:var(--ink); font-weight:700;
  line-height:1.05; letter-spacing:-.02em; margin:0;
}
.student-life-page p{ margin:0; }
.student-life-page a{ color:inherit; text-decoration:none; }
.student-life-page :focus-visible{ outline:3px solid var(--gold); outline-offset:3px; border-radius:6px; }

.lf-wrap{ width:min(1240px, 92%); margin-inline:auto; position:relative; }
.lf-sec{ padding:clamp(64px, 8vw, 112px) 0; position:relative; }
.lf-sec--mist{ background:var(--mist); }
.lf-sec--deep{ background:var(--deep); color:#d5deed; }
.lf-sec--deep h2,.lf-sec--deep h3,.lf-sec--deep h4{ color:#fff; }

/* section heading block: left aligned, plain */
.lf-head{ max-width:640px; margin-bottom:clamp(36px, 5vw, 60px); }
.lf-kicker{ display:block; font-family:var(--head); font-style:italic; font-size:1.2rem; color:var(--gold-d); margin-bottom:8px; }
.lf-sec--deep .lf-kicker, .lf-hero .lf-kicker{ color:var(--gold-l); }
.lf-head h2{ font-size:clamp(2.1rem, 4.6vw, 3.5rem); margin-bottom:16px; }
.lf-lead{ color:var(--muted); font-size:1.05rem; max-width:58ch; }
.lf-sec--deep .lf-lead{ color:#b9c5db; }

/* buttons */
.student-life-page .btn{
  display:inline-flex; align-items:center; justify-content:center; gap:10px;
  padding:15px 30px; border-radius:999px; font-weight:700; font-size:.95rem; line-height:1.2;
  border:1.5px solid transparent; cursor:pointer; white-space:nowrap;
  transition:background .25s var(--ease), color .25s var(--ease), border-color .25s var(--ease), transform .25s var(--ease);
}
.student-life-page .btn-gold{ background:var(--gold-l); color:var(--deep); }
.student-life-page .btn-gold:hover{ background:#fff; transform:translateY(-2px); }
.student-life-page .btn-line{ border-color:rgba(255,255,255,.55); color:#fff; }
.student-life-page .btn-line:hover{ background:#fff; color:var(--deep); border-color:#fff; }

/* ---------- HERO ---------- */
.lf-hero{
  position:relative; overflow:hidden; color:#fff;
  background:
    radial-gradient(circle at 78% 30%, rgba(201,162,39,.20), transparent 55%),
    linear-gradient(160deg, var(--deep) 0%, var(--ink) 100%);
  padding:clamp(56px, 8vw, 110px) 0 clamp(120px, 12vw, 170px);
}
/* a faint colonnade of arches along the bottom edge */
.lf-hero::after{
  content:''; position:absolute; left:0; right:0; bottom:0; height:90px; pointer-events:none;
  background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='90' viewBox='0 0 120 90'%3E%3Cpath d='M10 90V50a50 50 0 0 1 100 0v40' fill='none' stroke='%23C9A227' stroke-opacity='.28' stroke-width='1.5'/%3E%3C/svg%3E") repeat-x bottom;
}
.lf-hero .lf-wrap{
  display:grid; grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);
  gap:clamp(32px, 5vw, 80px); align-items:center; z-index:2;
}
.lf-crumb{ display:flex; gap:10px; font-size:.85rem; color:#b9c5db; margin-bottom:26px; }
.lf-crumb a{ color:var(--gold-l); }
.lf-crumb a:hover{ color:#fff; }
.lf-status{
  display:inline-block; padding:7px 16px; border-radius:999px; margin-bottom:24px;
  border:1px solid rgba(232,199,102,.5); color:var(--gold-l); font-size:.85rem; font-weight:600;
}
.lf-hero h1{
  color:#fff; font-size:clamp(2.9rem, 6.4vw, 5.6rem); line-height:.98; letter-spacing:-.03em; max-width:12ch;
}
.lf-hero h1 .accent{ color:var(--gold-l); font-style:italic; font-weight:600; }
.lf-hero .lead{ margin-top:26px; max-width:52ch; font-size:clamp(1rem, 1.35vw, 1.15rem); color:#cdd7ea; }
.lf-hero .actions{ display:flex; gap:14px; flex-wrap:wrap; margin-top:34px; }

/* arch collage */
.hero-art{ position:relative; width:100%; max-width:540px; margin-inline:auto; aspect-ratio:1 / 1.08; }
.hero-art figure{ position:absolute; margin:0; overflow:hidden; background:var(--navy-soft); }
.hero-art img{ width:100%; height:100%; object-fit:cover; display:block; }
.art-main{
  left:22%; top:0; width:58%; height:80%; border-radius:var(--arch);
  outline:2px solid rgba(232,199,102,.65); outline-offset:9px;
}
.art-side{ left:0; bottom:3%; width:35%; height:40%; border-radius:var(--arch); }
.art-round{ right:0; bottom:9%; width:32%; aspect-ratio:1; border-radius:50%; border:4px solid var(--deep); }
.hero-art .seal{ position:absolute; left:3%; top:5%; width:26%; min-width:92px; z-index:3; filter:drop-shadow(0 8px 18px rgba(0,0,0,.4)); }

/* the one orchestrated moment: the windows open in sequence on load */
@keyframes lf-open{ from{ clip-path:inset(100% 0 0 0); } to{ clip-path:inset(0 0 0 0); } }
.art-main { animation:lf-open 1s var(--ease) .1s both; }
.art-side { animation:lf-open .9s var(--ease) .45s both; }
.art-round{ animation:lf-open .8s var(--ease) .75s both; }

/* ---------- QUICK FACTS (arched windows overlapping the hero) ---------- */
.lf-facts{ position:relative; z-index:5; margin-top:clamp(-96px, -8vw, -64px); }
.lf-facts .lf-wrap{ display:grid; grid-template-columns:repeat(4, 1fr); gap:clamp(12px, 2vw, 24px); }
.fact{
  background:#fff; border:1px solid var(--line); border-radius:var(--arch);
  padding:clamp(34px, 5vw, 56px) 12px clamp(20px, 2.4vw, 28px); text-align:center;
  box-shadow:0 18px 40px -24px rgba(6,21,48,.45);
}
.fact b{ display:block; font-family:var(--head); font-size:clamp(2.2rem, 4.6vw, 3.6rem); line-height:1; color:var(--ink); }
.fact span{ display:block; margin-top:8px; font-size:.9rem; color:var(--muted); }

/* ---------- PILLARS: a ledger, not cards ---------- */
.pillars-wrap{ display:grid; grid-template-columns:minmax(0,4fr) minmax(0,8fr); gap:clamp(32px, 6vw, 96px); }
.pillars-wrap .lf-head{ position:sticky; top:110px; align-self:start; margin-bottom:0; }
.pillars{ display:grid; grid-template-columns:1fr 1fr; column-gap:clamp(28px, 4vw, 56px); }
.pillar{
  display:grid; grid-template-columns:56px minmax(0,1fr); gap:18px;
  padding:28px 0 30px; border-top:1px solid var(--line);
}
.pillar .em{
  width:56px; height:64px; border-radius:var(--arch); background:var(--ink);
  display:grid; place-items:center; padding-top:8px; font-size:1.6rem;
}
.pillar h4{ font-size:1.5rem; margin-bottom:8px; }
.pillar p{ font-size:.95rem; color:var(--muted); margin-bottom:14px; }
.pillar .facts{ display:flex; gap:8px; flex-wrap:wrap; }
.pillar .facts span{
  font-size:.8rem; padding:4px 12px; border-radius:999px; border:1px solid var(--line); color:var(--ink); background:#fff;
}
.pillar .facts b{ color:var(--gold-d); }

/* ---------- DAILY RHYTHM: a real sequence, so a timeline ---------- */
.rhythm-wrap{ display:grid; grid-template-columns:minmax(0,5fr) minmax(0,7fr); gap:clamp(32px, 6vw, 96px); align-items:start; }
.rhythm-card{
  position:sticky; top:110px; color:#fff; text-align:center;
  background:linear-gradient(170deg, var(--ink), var(--deep));
  border-radius:var(--arch); padding:clamp(110px, 14vw, 170px) clamp(24px, 4vw, 48px) clamp(36px, 4vw, 52px);
  max-width:420px; width:100%; margin-inline:auto;
  outline:2px solid rgba(201,162,39,.55); outline-offset:8px;
}
.rhythm-card h3{ color:#fff; font-size:clamp(1.8rem, 3vw, 2.4rem); margin-bottom:10px; }
.rhythm-card p{ color:#b9c5db; font-size:.95rem; }
.timeline{ position:relative; margin:0; padding:0 0 0 34px; list-style:none; }
.timeline::before{ content:''; position:absolute; left:6px; top:8px; bottom:8px; width:2px; background:var(--line); }
.t-item{ position:relative; padding:0 0 34px; }
.t-item:last-child{ padding-bottom:0; }
.t-item::before{
  content:''; position:absolute; left:-34px; top:7px; width:14px; height:14px; border-radius:50%;
  background:var(--chalk); border:3px solid var(--gold);
}
.lf-sec--mist .t-item::before{ background:var(--mist); }
.t-time{ display:block; font-family:var(--head); font-weight:700; font-size:1.35rem; color:var(--gold-d); line-height:1.2; }
.t-item h5{ font-size:1.35rem; margin:4px 0 4px; }
.t-item p{ font-size:.95rem; color:var(--muted); max-width:52ch; }

/* ---------- CLUBS: a directory, not tiles ---------- */
.clubs{ display:grid; grid-template-columns:repeat(3, 1fr); column-gap:clamp(28px, 4vw, 56px); }
.club{ display:flex; gap:16px; align-items:flex-start; padding:22px 0; border-top:1px solid var(--line); }
.club .ic{
  flex:0 0 46px; width:46px; height:46px; border-radius:50%; background:var(--mist);
  display:grid; place-items:center; font-size:1.3rem;
}
.club h5{ font-size:1.25rem; margin-bottom:2px; }
.club p{ font-size:.9rem; color:var(--muted); }

/* ---------- SPORTS: medallions on navy ---------- */
.medals{ display:grid; grid-template-columns:repeat(auto-fit, minmax(190px, 1fr)); gap:clamp(28px, 4vw, 48px) 24px; }
.sport{ text-align:center; }
.medal{
  width:clamp(110px, 12vw, 132px); aspect-ratio:1; margin:0 auto 18px; border-radius:50%;
  display:grid; place-items:center; font-size:clamp(2.2rem, 3.4vw, 2.8rem);
  background:radial-gradient(circle at 35% 30%, var(--navy-soft), var(--deep));
  box-shadow:0 0 0 6px var(--deep), 0 0 0 8px var(--gold);
}
.sport b{ display:block; font-family:var(--head); font-size:1.4rem; color:#fff; line-height:1.2; }
.sport span.tag{ display:block; margin-top:4px; font-size:.85rem; color:var(--gold-l); }

/* ---------- FAITH ---------- */
.lf-faith{
  position:relative; color:#fff; overflow:hidden;
  background:
    linear-gradient(120deg, rgba(6,21,48,.95), rgba(10,31,68,.86)),
    url('https://images.unsplash.com/photo-1438032005730-c779502df39b?auto=format&fit=crop&w=1920&q=80') center/cover;
}
.lf-faith .lf-wrap{ display:grid; grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr); gap:clamp(36px, 6vw, 88px); align-items:center; }
.lf-faith h2{ color:#fff; font-size:clamp(2.1rem, 4.6vw, 3.5rem); margin-bottom:16px; }
.lf-faith h2 .accent{ color:var(--gold-l); font-style:italic; font-weight:600; }
.lf-faith .lf-lead{ color:#cdd7ea; margin-bottom:24px; }
.faith-list{ list-style:none; margin:0; padding:0; display:grid; gap:12px; }
.faith-list li{ display:flex; gap:12px; color:#e3e8f1; font-size:.98rem; }
.faith-list li::before{ content:'\2713'; color:var(--gold-l); font-weight:800; flex:none; }
.faith-window{
  max-width:400px; width:100%; margin-inline:auto; text-align:center;
  border-radius:var(--arch); border:2px solid rgba(232,199,102,.55);
  background:linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.02));
  padding:clamp(90px, 12vw, 130px) clamp(24px, 4vw, 40px) clamp(36px, 4vw, 48px);
  backdrop-filter:blur(4px);
}
.faith-window .cross{ font-size:2.8rem; color:var(--gold-l); line-height:1; margin-bottom:18px; }
.faith-window .verse{ font-family:var(--head); font-style:italic; font-size:clamp(1.2rem, 1.8vw, 1.45rem); line-height:1.45; color:#eef2f9; }

/* ---------- CARE: three columns divided by hairlines ---------- */
.care{ display:grid; grid-template-columns:repeat(3, 1fr); }
.care-item{ padding:6px clamp(20px, 3vw, 40px); border-left:1px solid var(--line); }
.care-item:first-child{ padding-left:0; border-left:0; }
.care-item .em{
  width:52px; height:60px; border-radius:var(--arch); background:var(--mist); border:1px solid var(--line);
  display:grid; place-items:center; padding-top:6px; font-size:1.5rem; margin-bottom:18px;
}
.care-item h4{ font-size:1.55rem; margin-bottom:10px; }
.care-item p{ font-size:.95rem; color:var(--muted); }

/* ---------- RULES: a slim strip ---------- */
.lf-rules{
  display:flex; align-items:center; justify-content:space-between; gap:clamp(20px, 3vw, 40px);
  background:var(--deep); color:#fff; border-radius:8px; border-left:6px solid var(--gold);
  padding:clamp(24px, 3.4vw, 40px) clamp(24px, 4vw, 48px);
}
.lf-rules h3{ color:#fff; font-size:clamp(1.6rem, 2.8vw, 2.2rem); margin-bottom:8px; }
.lf-rules p{ color:#b9c5db; max-width:62ch; }
.lf-rules .lf-kicker{ color:var(--gold-l); margin-bottom:4px; }

/* ---------- STUDENTS ---------- */
.stu-filters{
  display:grid; grid-template-columns:2fr 1fr 1fr auto auto; gap:12px; align-items:end;
  background:#fff; border:1px solid var(--line); border-radius:14px; padding:16px; margin-bottom:14px;
}
.stu-f{ display:flex; flex-direction:column; min-width:0; }
.stu-f label{ font-size:.82rem; font-weight:600; color:var(--ink); margin-bottom:6px; }
.stu-f input, .stu-f select{
  width:100%; height:46px; padding:0 14px; border-radius:10px; border:1px solid var(--line);
  background:var(--chalk); color:var(--text); font-family:var(--body); font-size:.95rem; outline:none;
  transition:border-color .2s, box-shadow .2s, background .2s;
}
.stu-f input:focus, .stu-f select:focus{ border-color:var(--gold); background:#fff; box-shadow:0 0 0 3px rgba(201,162,39,.2); }
.stu-check{ display:flex; align-items:center; gap:8px; height:46px; padding:0 4px; font-size:.9rem; font-weight:600; color:var(--ink); cursor:pointer; white-space:nowrap; }
.stu-check input{ width:18px; height:18px; accent-color:var(--gold-d); flex:none; }
.stu-reset{
  height:46px; padding:0 20px; border-radius:10px; cursor:pointer;
  border:1px solid var(--line); background:var(--mist); color:var(--ink); font-family:var(--body); font-weight:700; font-size:.9rem;
  transition:background .2s, border-color .2s;
}
.stu-reset:hover{ background:#fff; border-color:var(--gold); }
.stu-count{ font-size:.9rem; color:var(--muted); margin:0 0 22px; }
.stu-empty{ padding:40px 20px; text-align:center; color:var(--muted); background:#fff; border:1px dashed var(--line); border-radius:12px; margin-bottom:18px; }

.stu-carousel{ position:relative; --gap:28px; --per:3; }
.stu-track{
  display:flex; gap:var(--gap); overflow-x:auto; scroll-snap-type:x mandatory; scroll-behavior:smooth;
  -webkit-overflow-scrolling:touch; scrollbar-width:none; padding:12px 14px 18px;
}
.stu-track::-webkit-scrollbar{ display:none; }
.stu-slide{ flex:0 0 calc((100% - (var(--per) - 1) * var(--gap)) / var(--per)); scroll-snap-align:start; min-width:0; }
.stu-slide[hidden]{ display:none; }
@media (max-width:899px){ .stu-carousel{ --per:2; --gap:22px; } }
@media (max-width:599px){ .stu-carousel{ --per:1; --gap:16px; } }

.stu-card{ text-align:center; }
.stu-photo{
  position:relative; aspect-ratio:3 / 3.7; border-radius:var(--arch); overflow:hidden; background:var(--deep);
  outline:2px solid var(--gold); outline-offset:7px;
}
.stu-photo img{ position:absolute; inset:0; width:100%; height:100%; object-fit:cover; }
.stu-ph{
  position:absolute; inset:0; display:none; place-items:center; padding-top:10%;
  background:radial-gradient(circle at 50% 30%, var(--navy-soft), var(--deep));
  color:var(--gold-l); font-family:var(--head); font-weight:700; font-size:clamp(3.4rem, 8vw, 5rem);
}
.stu-photo.no-photo .stu-ph{ display:grid; }
.stu-info{ padding-top:24px; }
.stu-info h4{ font-size:clamp(1.4rem, 2vw, 1.7rem); margin-bottom:10px; overflow-wrap:anywhere; }
.stu-tags{ display:flex; gap:8px; justify-content:center; flex-wrap:wrap; }
.stu-tags span{ font-size:.82rem; font-weight:600; padding:4px 14px; border-radius:999px; background:var(--mist); color:var(--ink); }
.stu-tags span.house{ background:rgba(139,30,45,.09); color:var(--crimson); }

.stu-nav{
  position:absolute; top:38%; z-index:5; width:50px; height:50px; border-radius:50%; border:0; cursor:pointer;
  background:var(--deep); color:var(--gold-l); font-size:1.5rem; line-height:1; display:grid; place-items:center;
  box-shadow:0 8px 22px -8px rgba(6,21,48,.6);
  transition:background .2s, color .2s, opacity .2s, transform .2s;
}
.stu-nav:hover{ background:var(--gold-l); color:var(--deep); transform:scale(1.06); }
.stu-nav[disabled]{ opacity:.3; pointer-events:none; }
.stu-nav.prev{ left:-22px; }
.stu-nav.next{ right:-22px; }
@media (max-width:1320px){ .stu-nav.prev{ left:4px; } .stu-nav.next{ right:4px; } }
@media (max-width:599px){ .stu-nav{ width:42px; height:42px; } }
.stu-dots{ display:flex; justify-content:center; align-items:center; gap:8px; margin-top:10px; min-height:12px; }
.stu-dots button{ width:9px; height:9px; border-radius:99px; border:0; padding:0; cursor:pointer; background:rgba(10,31,68,.2); transition:width .3s var(--ease), background .3s; }
.stu-dots button.on{ width:28px; background:var(--gold); }
.stu-counter{ font-size:.9rem; font-weight:700; color:var(--ink); }

/* ---------- GALLERY: mosaic ---------- */
.gallery{
  display:grid; grid-template-columns:repeat(4, 1fr); grid-auto-rows:clamp(150px, 18vw, 230px);
  grid-auto-flow:dense; gap:12px;
}
.g-item{ position:relative; overflow:hidden; border-radius:6px; background:var(--deep); }
.g-item:nth-child(7n+1){ grid-column:span 2; grid-row:span 2; }
.g-item:nth-child(7n+4){ grid-row:span 2; }
.g-item:nth-child(7n+6){ grid-column:span 2; }
.g-item img{ position:absolute; inset:0; width:100%; height:100%; object-fit:cover; transition:transform .8s var(--ease); }
.g-item:hover img{ transform:scale(1.05); }
.g-item span{
  position:absolute; left:0; right:0; bottom:0; padding:34px 16px 14px; color:#fff;
  font-family:var(--head); font-size:1.15rem; font-weight:700; line-height:1.2;
  background:linear-gradient(transparent, rgba(6,21,48,.88));
}

/* ---------- CTA ---------- */
.lf-cta{
  position:relative; overflow:hidden; text-align:center; color:#fff;
  background:
    linear-gradient(120deg, rgba(6,21,48,.95), rgba(10,31,68,.88)),
    url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1920&q=80') center/cover;
}
.lf-cta::before, .lf-cta::after{
  content:''; position:absolute; bottom:0; width:clamp(160px, 22vw, 300px); aspect-ratio:1 / 1.5; pointer-events:none;
  border:2px solid rgba(201,162,39,.35); border-bottom:0; border-radius:var(--arch);
}
.lf-cta::before{ left:5%; }
.lf-cta::after{ right:5%; }
.lf-cta h2{ color:#fff; font-size:clamp(2.2rem, 5vw, 3.8rem); max-width:18ch; margin:0 auto 18px; }
.lf-cta h2 .accent{ color:var(--gold-l); font-style:italic; font-weight:600; }
.lf-cta .lf-kicker{ margin-bottom:10px; }
.lf-cta p.body{ max-width:54ch; margin:0 auto 32px; color:#cdd7ea; }
.lf-cta .actions{ display:flex; gap:14px; justify-content:center; flex-wrap:wrap; }
.lf-cta .lf-wrap{ z-index:2; }

/* ---------- RESPONSIVE ---------- */
@media (max-width:1000px){
  .lf-hero .lf-wrap{ grid-template-columns:1fr; }
  .lf-hero h1{ max-width:14ch; }
  .hero-art{ max-width:440px; }
  .pillars-wrap, .rhythm-wrap, .lf-faith .lf-wrap{ grid-template-columns:1fr; }
  .pillars-wrap .lf-head, .rhythm-card{ position:static; }
  .pillars-wrap .lf-head{ margin-bottom:clamp(8px, 2vw, 24px); }
  .rhythm-card{ margin-bottom:12px; }
  .clubs{ grid-template-columns:repeat(2, 1fr); }
  .stu-filters{ grid-template-columns:1fr 1fr; }
  .stu-f--search{ grid-column:1 / -1; }
  .gallery{ grid-template-columns:repeat(3, 1fr); }
  .gallery .g-item:nth-child(n){ grid-column:auto; grid-row:auto; }
  .gallery .g-item:nth-child(7n+1){ grid-column:span 2; grid-row:span 2; }
}
@media (max-width:760px){
  .lf-facts .lf-wrap{ grid-template-columns:repeat(2, 1fr); }
  .pillars{ grid-template-columns:1fr; }
  .care{ grid-template-columns:1fr; }
  .care-item, .care-item:first-child{ padding:28px 0; border-left:0; border-top:1px solid var(--line); }
  .care-item:first-child{ border-top:0; padding-top:0; }
  .lf-rules{ flex-direction:column; align-items:flex-start; }
}
@media (max-width:600px){
  .lf-hero .actions .btn, .lf-cta .actions .btn, .lf-rules .btn{ width:100%; }
  .clubs{ grid-template-columns:1fr; }
  .stu-filters{ grid-template-columns:1fr; padding:14px; }
  .stu-check, .stu-reset{ width:100%; }
  .stu-f input, .stu-f select{ font-size:16px; }   /* stops iOS zoom on focus */
  .gallery{ grid-template-columns:repeat(2, 1fr); grid-auto-rows:150px; }
  .gallery .g-item:nth-child(n){ grid-column:auto; grid-row:auto; }
  .gallery .g-item:nth-child(5n+1){ grid-column:span 2; }
  .lf-cta::before, .lf-cta::after{ opacity:.5; }
}
@media (prefers-reduced-motion:reduce){
  .art-main, .art-side, .art-round{ animation:none; }
  .stu-track{ scroll-behavior:auto; }
  *{ transition-duration:.01ms !important; }
}
</style>
@endpush


@section('content')
<div class="student-life-page">

  {{-- ============ HERO ============ --}}
  <section class="lf-hero">
    <div class="lf-wrap">
      <div class="hero-copy">
        <nav class="lf-crumb" aria-label="Breadcrumb">
          <a href="{{ url('/') }}">Home</a>
          <span aria-hidden="true">/</span>
          <span>Student Life</span>
        </nav>
        <span class="lf-status">{{ $content['hero_status'] ?? 'Boarding & Day Community' }}</span>
        <h1>{!! $accent($content['hero_heading'] ?? 'Life at GWISS, {accent}Beyond the Classroom.{/accent}') !!}</h1>
        <p class="lead">{{ $content['hero_lead'] ?? '' }}</p>
        <div class="actions">
          <a href="#pillars" class="btn btn-gold">{{ $content['hero_cta_primary'] ?? 'Explore boarding' }}</a>
          <a href="#gallery" class="btn btn-line">{{ $content['hero_cta_secondary'] ?? 'See life in pictures' }}</a>
        </div>
      </div>

      <div class="hero-art" aria-hidden="true">
        <figure class="art-main"><img src="{{ $heroImg1 }}" alt=""></figure>
        <figure class="art-side"><img src="{{ $heroImg2 }}" alt=""></figure>
        <figure class="art-round"><img src="{{ $heroImg3 }}" alt=""></figure>

        <svg class="seal" viewBox="0 0 140 140" role="img" aria-label="In God We Trust">
          <defs><path id="sealArc" d="M70,70 m-52,0 a52,52 0 1,1 104,0 a52,52 0 1,1 -104,0"/></defs>
          <circle cx="70" cy="70" r="68" fill="#061530" stroke="#C9A227" stroke-width="2"/>
          <circle cx="70" cy="70" r="38" fill="none" stroke="#C9A227" stroke-opacity=".5"/>
          <text font-family="Inter, sans-serif" font-size="9" font-weight="700" fill="#E8C766">
            <textPath href="#sealArc" textLength="318" lengthAdjust="spacing">GOD'S WISDOM INTERNATIONAL SECONDARY SCHOOL &#10022; IN GOD WE TRUST &#10022;</textPath>
          </text>
          <text x="70" y="82" text-anchor="middle" font-family="Cormorant Garamond, Georgia, serif" font-size="34" font-weight="700" fill="#fff">GW</text>
        </svg>
      </div>
    </div>
  </section>

  {{-- ============ QUICK FACTS ============ --}}
  <div class="lf-facts">
    <div class="lf-wrap">
      @foreach ($quickFacts as $qf)
        <div class="fact"><b>{{ $qf['v'] }}</b><span>{{ $qf['l'] }}</span></div>
      @endforeach
    </div>
  </div>

  {{-- ============ PILLARS ============ --}}
  <section class="lf-sec" id="pillars">
    <div class="lf-wrap pillars-wrap">
      <div class="lf-head">
        <span class="lf-kicker">{{ $content['pillars_eyebrow'] ?? 'Boarding life' }}</span>
        <h2>{{ $content['pillars_heading'] ?? 'Six pillars of boarding life.' }}</h2>
        <p class="lf-lead">{{ $content['pillars_lead'] ?? '' }}</p>
      </div>

      <div class="pillars">
        @for ($i = 1; $i <= 6; $i++)
          @php $title = $content["pillar_{$i}_title"] ?? ''; @endphp
          @if ($title !== '')
            <article class="pillar">
              <div class="em" aria-hidden="true">{{ $content["pillar_{$i}_emoji"] ?? '' }}</div>
              <div>
                <h4>{{ $title }}</h4>
                <p>{{ $content["pillar_{$i}_body"] ?? '' }}</p>
                <div class="facts">
                  @if (!empty($content["pillar_{$i}_fact_a"]))
                    <span>{!! $fact($content["pillar_{$i}_fact_a"]) !!}</span>
                  @endif
                  @if (!empty($content["pillar_{$i}_fact_b"]))
                    <span>{!! $fact($content["pillar_{$i}_fact_b"]) !!}</span>
                  @endif
                </div>
              </div>
            </article>
          @endif
        @endfor
      </div>
    </div>
  </section>

  {{-- ============ DAILY RHYTHM ============ --}}
  <section class="lf-sec lf-sec--mist" id="rhythm">
    <div class="lf-wrap">
      <div class="lf-head">
        <span class="lf-kicker">{{ $content['rhythm_eyebrow'] ?? 'A day at GWISS' }}</span>
        <h2>{{ $content['rhythm_heading'] ?? 'A daily rhythm that builds discipline.' }}</h2>
        <p class="lf-lead">{{ $content['rhythm_lead'] ?? '' }}</p>
      </div>

      <div class="rhythm-wrap">
        <div class="rhythm-card">
          <h3>{{ $content['rhythm_card_title'] ?? 'Typical weekday' }}</h3>
          <p>{{ $content['rhythm_card_sub'] ?? '' }}</p>
        </div>

        <ol class="timeline">
          @foreach ($rhythmItems as $item)
            <li class="t-item">
              <span class="t-time">{{ $item['a'] }}</span>
              <h5>{{ $item['b'] }}</h5>
              @if($item['c'] !== '')<p>{{ $item['c'] }}</p>@endif
            </li>
          @endforeach
        </ol>
      </div>
    </div>
  </section>

  {{-- ============ CLUBS & SOCIETIES ============ --}}
  <section class="lf-sec" id="clubs">
    <div class="lf-wrap">
      <div class="lf-head">
        <span class="lf-kicker">{{ $content['clubs_eyebrow'] ?? 'Beyond the classroom' }}</span>
        <h2>{{ $content['clubs_heading'] ?? 'Clubs & societies for every interest.' }}</h2>
        <p class="lf-lead">{{ $content['clubs_lead'] ?? '' }}</p>
      </div>

      <div class="clubs">
        @foreach ($clubItems as $club)
          <div class="club">
            <div class="ic" aria-hidden="true">{{ $club['a'] }}</div>
            <div>
              <h5>{{ $club['b'] }}</h5>
              <p>{{ $club['c'] }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ SPORTS ============ --}}
  <section class="lf-sec lf-sec--deep" id="sports">
    <div class="lf-wrap">
      <div class="lf-head">
        <span class="lf-kicker">{{ $content['sports_eyebrow'] ?? 'Play with purpose' }}</span>
        <h2>{{ $content['sports_heading'] ?? 'Sports that build body and character.' }}</h2>
        <p class="lf-lead">{{ $content['sports_lead'] ?? '' }}</p>
      </div>

      <div class="medals">
        @foreach ($sportItems as $sport)
          <div class="sport">
            <div class="medal" aria-hidden="true">{{ $sport['a'] }}</div>
            <b>{{ $sport['b'] }}</b>
            <span class="tag">{{ $sport['c'] }}</span>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ FAITH & CHAPEL ============ --}}
  <section class="lf-sec lf-faith" id="faith">
    <div class="lf-wrap">
      <div>
        <span class="lf-kicker" style="color:var(--gold-l)">{{ $content['faith_eyebrow'] ?? 'Faith & chapel' }}</span>
        <h2>{!! $accent($content['faith_heading'] ?? 'Wisdom begins with {accent}faith.{/accent}') !!}</h2>
        <p class="lf-lead">{{ $content['faith_lead'] ?? '' }}</p>
        <ul class="faith-list">
          @foreach ($faithItems as $faithItem)
            <li>{{ $faithItem }}</li>
          @endforeach
        </ul>
      </div>
      <div class="faith-window">
        <div class="cross" aria-hidden="true">&#10013;</div>
        <div class="verse">
          {{ $content['faith_verse'] ?? '' }}
          @if (!empty($content['faith_verse_ref']))
            <br><small style="font-style:normal; font-family:var(--body); font-size:.85rem; color:var(--gold-l);">{{ $content['faith_verse_ref'] }}</small>
          @endif
        </div>
      </div>
    </div>
  </section>

  {{-- ============ MENTORSHIP & WELLBEING ============ --}}
  <section class="lf-sec" id="wellbeing">
    <div class="lf-wrap">
      <div class="lf-head">
        <span class="lf-kicker">{{ $content['well_eyebrow'] ?? 'Care & mentorship' }}</span>
        <h2>{{ $content['well_heading'] ?? 'Every child known, every child supported.' }}</h2>
        <p class="lf-lead">{{ $content['well_lead'] ?? '' }}</p>
      </div>

      <div class="care">
        @foreach ($wellItems as $well)
          <div class="care-item">
            <div class="em" aria-hidden="true">{{ $well['a'] }}</div>
            <h4>{{ $well['b'] }}</h4>
            <p>{{ $well['c'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ RULES STRIP ============ --}}
  <section class="lf-sec lf-sec--mist" style="padding-block:clamp(40px, 5vw, 64px);">
    <div class="lf-wrap">
      <div class="lf-rules">
        <div>
          <span class="lf-kicker">{{ $content['rules_eyebrow'] ?? 'Our standards' }}</span>
          <h3>{{ $content['rules_heading'] ?? 'Clear rules, fair expectations.' }}</h3>
          <p>{{ $content['rules_body'] ?? '' }}</p>
        </div>
        <a href="{{ url('/school-rules') }}" class="btn btn-gold">{{ $content['rules_cta'] ?? 'Read the school rules' }}</a>
      </div>
    </div>
  </section>

  {{-- ============ OUR STUDENTS (carousel with filters) ============ --}}
  @if(isset($students) && $students->count())
  <section class="lf-sec" id="students">
    <div class="lf-wrap">
      <div class="lf-head">
        <span class="lf-kicker">{{ $content['students_eyebrow'] ?? 'Our community' }}</span>
        <h2>{{ $content['students_heading'] ?? 'Meet our students.' }}</h2>
        <p class="lf-lead">{{ $content['students_lead'] ?? 'The young people who make GWISS what it is.' }}</p>
      </div>

      <form class="stu-filters" id="stuFilters" onsubmit="return false" role="search" aria-label="Filter students">
        <div class="stu-f stu-f--search">
          <label for="stuQ">Search by name</label>
          <input id="stuQ" type="search" placeholder="Type a name" autocomplete="off">
        </div>

        <div class="stu-f">
          <label for="stuClass">Class</label>
          <select id="stuClass">
            <option value="">All classes</option>
            @foreach($classes as $c)
              <option value="{{ \Illuminate\Support\Str::lower($c) }}">{{ $c }}</option>
            @endforeach
          </select>
        </div>

        @if($houses->count())
        <div class="stu-f">
          <label for="stuHouse">House</label>
          <select id="stuHouse">
            <option value="">All houses</option>
            @foreach($houses as $h)
              <option value="{{ \Illuminate\Support\Str::lower($h) }}">{{ $h }}</option>
            @endforeach
          </select>
        </div>
        @endif

        <label class="stu-check"><input type="checkbox" id="stuPhoto"> With photo only</label>
        <button type="button" class="stu-reset" id="stuReset">Reset filters</button>
      </form>

      <p class="stu-count" id="stuCount" aria-live="polite"></p>
      <div class="stu-empty" id="stuEmpty" hidden>No students match these filters. Try a different class or clear the search.</div>

      <div class="stu-carousel" id="stuCarousel" role="region" aria-roledescription="carousel" aria-label="Our students">
        <button type="button" class="stu-nav prev" aria-label="Previous students">&#8249;</button>

        <div class="stu-track" tabindex="0">
          @foreach($students as $stu)
            @php
              $stuName  = trim($stu->first_name . ' ' . $stu->last_name);
              $stuPhoto = $stu->photo_url;
            @endphp
            <div class="stu-slide"
                 data-name="{{ \Illuminate\Support\Str::lower($stuName) }}"
                 data-class="{{ \Illuminate\Support\Str::lower(trim((string) $stu->class_level)) }}"
                 data-house="{{ \Illuminate\Support\Str::lower(trim((string) $stu->house)) }}"
                 data-photo="{{ $stuPhoto ? 1 : 0 }}">
              <article class="stu-card">
                <div class="stu-photo {{ $stuPhoto ? '' : 'no-photo' }}">
                  @if($stuPhoto)
                    <img src="{{ $stuPhoto }}" alt="{{ $stuName }}" loading="lazy"
                         onerror="this.parentNode.classList.add('no-photo'); this.remove();">
                  @endif
                  <div class="stu-ph" aria-hidden="true">{{ $stu->initials }}</div>
                </div>
                <div class="stu-info">
                  <h4>{{ $stuName }}</h4>
                  <div class="stu-tags">
                    @if($stu->class_level)<span>{{ $stu->class_level }}</span>@endif
                    @if($stu->house)<span class="house">{{ $stu->house }} House</span>@endif
                  </div>
                </div>
              </article>
            </div>
          @endforeach
        </div>

        <button type="button" class="stu-nav next" aria-label="Next students">&#8250;</button>
        <div class="stu-dots" aria-hidden="true"></div>
      </div>
    </div>
  </section>
  @endif

  {{-- ============ GALLERY ============ --}}
  <section class="lf-sec lf-sec--mist" id="gallery">
    <div class="lf-wrap">
      <div class="lf-head">
        <span class="lf-kicker">{{ $content['gallery_eyebrow'] ?? 'Life in pictures' }}</span>
        <h2>{{ $content['gallery_heading'] ?? 'Moments that make memories.' }}</h2>
        <p class="lf-lead">{{ $content['gallery_lead'] ?? '' }}</p>
      </div>

      <div class="gallery">
        @foreach ($galleryItems as $g)
          <div class="g-item">
            <img src="{{ $g['img'] }}" alt="{{ $g['caption'] }}" loading="lazy">
            <span>{{ $g['caption'] }}</span>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ CTA ============ --}}
  <section class="lf-sec lf-cta">
    <div class="lf-wrap">
      <span class="lf-kicker">{{ $content['cta_eyebrow'] ?? 'Join us' }}</span>
      <h2>{!! $accent($content['cta_heading'] ?? 'Ready for your child to be part of {accent}our story?{/accent}') !!}</h2>
      <p class="body">{{ $content['cta_body'] ?? '' }}</p>
      <div class="actions">
        <a href="{{ route('admissions') }}#apply" class="btn btn-gold">{{ $content['cta_primary'] ?? 'Apply now' }}</a>
        <a href="{{ url('/#contact') }}" class="btn btn-line">{{ $content['cta_secondary'] ?? 'Contact us' }}</a>
      </div>
    </div>
  </section>

</div>
@endsection


@push('scripts')
<script>
/* Students carousel: 3 per view on desktop, 2 on tablet, 1 on phones. Includes live filters. */
(function(){
  var root = document.getElementById('stuCarousel');
  if (!root) return;

  var track  = root.querySelector('.stu-track');
  var prev   = root.querySelector('.stu-nav.prev');
  var next   = root.querySelector('.stu-nav.next');
  var dots   = root.querySelector('.stu-dots');
  var slides = Array.prototype.slice.call(track.querySelectorAll('.stu-slide'));
  var timer  = null;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var qEl = document.getElementById('stuQ');
  var cEl = document.getElementById('stuClass');
  var hEl = document.getElementById('stuHouse');
  var pEl = document.getElementById('stuPhoto');
  var rEl = document.getElementById('stuReset');
  var countEl = document.getElementById('stuCount');
  var emptyEl = document.getElementById('stuEmpty');

  function gap(){ return parseFloat(getComputedStyle(track).columnGap) || 0; }
  function step(){ return (track.clientWidth - 28) + gap(); }
  function pages(){ return Math.max(1, Math.ceil((track.scrollWidth - 32) / step())); }
  function page(){ return Math.round(track.scrollLeft / step()); }

  function buildDots(){
    dots.innerHTML = '';
    var n = pages();
    if (n < 2) { dots.style.display = 'none'; update(); return; }
    dots.style.display = 'flex';

    if (n > 10) {
      var c = document.createElement('span');
      c.className = 'stu-counter';
      dots.appendChild(c);
    } else {
      for (var i = 0; i < n; i++){
        (function(i){
          var b = document.createElement('button');
          b.type = 'button';
          b.setAttribute('aria-label', 'Go to slide group ' + (i + 1));
          b.addEventListener('click', function(){ goTo(i); restart(); });
          dots.appendChild(b);
        })(i);
      }
    }
    update();
  }

  function update(){
    var p = page(), n = pages();
    var counter = dots.querySelector('.stu-counter');
    if (counter) counter.textContent = (p + 1) + ' / ' + n;
    else Array.prototype.forEach.call(dots.children, function(d, i){ d.classList.toggle('on', i === p); });
    prev.disabled = track.scrollLeft <= 2;
    next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
    prev.style.display = next.style.display = n > 1 ? '' : 'none';
  }

  function goTo(i){ track.scrollTo({ left: i * step(), behavior: reduce ? 'auto' : 'smooth' }); }

  prev.addEventListener('click', function(){ goTo(Math.max(0, page() - 1)); restart(); });
  next.addEventListener('click', function(){ goTo(Math.min(pages() - 1, page() + 1)); restart(); });
  track.addEventListener('scroll', function(){ window.requestAnimationFrame(update); }, { passive: true });
  track.addEventListener('keydown', function(e){
    if (e.key === 'ArrowRight') { e.preventDefault(); next.click(); }
    if (e.key === 'ArrowLeft')  { e.preventDefault(); prev.click(); }
  });

  // Gentle autoplay: pauses on hover, focus and touch; off for reduced motion
  function play(){
    if (reduce || pages() < 2) return;
    stop();
    timer = setInterval(function(){
      var p = page();
      goTo(p >= pages() - 1 ? 0 : p + 1);
    }, 5000);
  }
  function stop(){ if (timer) { clearInterval(timer); timer = null; } }
  function restart(){ stop(); play(); }

  ['mouseenter','focusin','touchstart'].forEach(function(ev){ root.addEventListener(ev, stop, { passive: true }); });
  ['mouseleave','focusout','touchend'].forEach(function(ev){ root.addEventListener(ev, play, { passive: true }); });

  /* ---------- Filters ---------- */
  function applyFilters(){
    var q = (qEl.value || '').trim().toLowerCase();
    var c = cEl ? cEl.value : '';
    var h = hEl ? hEl.value : '';
    var onlyPhoto = pEl && pEl.checked;
    var shown = 0;

    slides.forEach(function(s){
      var ok = (!q || s.dataset.name.indexOf(q) > -1)
            && (!c || s.dataset.class === c)
            && (!h || s.dataset.house === h)
            && (!onlyPhoto || s.dataset.photo === '1');
      s.hidden = !ok;
      if (ok) shown++;
    });

    countEl.textContent = 'Showing ' + shown + ' of ' + slides.length + ' students';
    emptyEl.hidden = shown !== 0;
    root.style.display = shown ? '' : 'none';

    track.scrollTo({ left: 0, behavior: 'auto' });
    buildDots();
    restart();
  }

  var ft;
  qEl.addEventListener('input', function(){ clearTimeout(ft); ft = setTimeout(applyFilters, 200); });
  [cEl, hEl, pEl].forEach(function(el){ if (el) el.addEventListener('change', applyFilters); });
  rEl.addEventListener('click', function(){
    qEl.value = '';
    if (cEl) cEl.value = '';
    if (hEl) hEl.value = '';
    if (pEl) pEl.checked = false;
    applyFilters();
  });

  var rt;
  window.addEventListener('resize', function(){ clearTimeout(rt); rt = setTimeout(buildDots, 150); });

  countEl.textContent = 'Showing ' + slides.length + ' of ' + slides.length + ' students';
  buildDots();
  play();
})();
</script>
@endpush