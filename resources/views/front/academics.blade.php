@php
    /* ============================================================
       ACADEMICS PAGE: content comes from `page_contents` (cached)
       Cache key: academics_page_content
       Flush after edits: Cache::forget('academics_page_content')

       Every piece of copy below has a built-in default, so the page
       works before any row exists. To change a default, add a row to
       page_contents (page = 'academics', key = the key named in the
       $c('key', ...) call) and flush the cache.

       Multi-line keys (ladder_*, exam_rows, igcse_groups ...) use one
       line per row; columns are separated with a pipe character "|".
       ============================================================ */
    $content = \Illuminate\Support\Facades\Cache::rememberForever('academics_page_content', function () {
        return \Illuminate\Support\Facades\DB::table('page_contents')
            ->where('page', 'academics')
            ->pluck('value', 'key')
            ->toArray();
    });

    // Single value with default
    $c = fn ($k, $d = '') => (isset($content[$k]) && trim((string) $content[$k]) !== '') ? $content[$k] : $d;

    // Newline-delimited text to a trimmed array
    $lines = fn ($t) => array_values(array_filter(array_map('trim', preg_split("/\r\n|\n|\r/", (string) $t))));

    // List with default
    $listOf = fn ($k, array $d) => (isset($content[$k]) && trim((string) $content[$k]) !== '') ? $lines($content[$k]) : $d;

    // Pipe-separated rows with default, padded to $n columns
    $rows = fn ($k, array $d, int $n) => array_map(
        fn ($l) => array_pad(array_map('trim', explode('|', $l)), $n, ''),
        $listOf($k, $d)
    );

    // "Label: a, b, c" lines to [label, items]
    $groupsOf = fn ($k, array $d) => array_map(function ($l) {
        $p = explode(':', $l, 2);
        return count($p) === 2 ? [trim($p[0]), trim($p[1])] : ['', trim($l)];
    }, $listOf($k, $d));

    // Year-by-year ladder: ng level | ng note | ng exit | uk level | uk note | uk exit
    $ladderJunior = $rows('ladder_junior', [
        'JSS 1|Foundation year across English, Mathematics, science and social studies.||Year 7|Key Stage 3 begins with a broad programme across the sciences, humanities and languages.|',
        'JSS 2|Core skills deepen and students begin to see where their strengths lie.||Year 8|Key Stage 3 continues with more independent study and practical work.|',
        'JSS 3|Preparation for the Basic Education Certificate Examination and for senior subject choices.|BECE|Year 9|Key Stage 3 closes and students choose their IGCSE subjects.|',
    ], 6);

    $ladderSenior = $rows('ladder_senior', [
        'SS 1|Students choose Science, Arts or Commercial and begin their WAEC and NECO syllabuses.||Year 10|IGCSE courses begin in the chosen subjects.|',
        'SS 2|Senior syllabuses continue, with regular mock testing.||Year 11|Students complete their IGCSE courses and sit the examinations.|IGCSE',
        'SS 3|Final preparation for the national examinations and for university entry.|WAEC, NECO and JAMB|Year 12|University preparation and application support.|',
    ], 6);

    // Stage detail lists
    $ngJuniorSubjects = $listOf('jss_subjects_list', [
        'English Studies', 'Mathematics', 'Basic Science and Technology', 'Social Studies and Civic Education',
        'Business Studies', 'Computer Studies', 'Nigerian Language', 'Religious Studies',
        'Cultural and Creative Arts', 'Physical and Health Education',
    ]);
    $ukJuniorSubjects = $listOf('uk_junior_subjects_list', [
        'English', 'Mathematics', 'Science (Biology, Chemistry, Physics)', 'Computing', 'Geography', 'History',
        'A modern foreign language', 'Art and Design', 'Physical Education',
    ]);

    $ngStreams = [
        [$c('stream_sci_title', 'Science'),    $c('stream_sci_intro', 'For medicine, engineering and the sciences.'),
            $listOf('stream_sci_list', ['Mathematics', 'Physics', 'Chemistry', 'Biology', 'Further Mathematics', 'Agricultural Science'])],
        [$c('stream_arts_title', 'Arts'),      $c('stream_arts_intro', 'For law, languages, history and the humanities.'),
            $listOf('stream_arts_list', ['Literature in English', 'Government', 'History', 'Religious Studies', 'Nigerian Language'])],
        [$c('stream_com_title', 'Commercial'), $c('stream_com_intro', 'For business, accounting and economics.'),
            $listOf('stream_com_list', ['Accounting', 'Commerce', 'Economics', 'Business Studies', 'Government'])],
    ];

    $igcseGroups = $groupsOf('igcse_groups', [
        'Sciences: Biology, Chemistry, Physics, Co-ordinated Science',
        'Mathematics: Mathematics, Additional Mathematics',
        'Languages: English First Language, English Literature, French',
        'Humanities: History, Geography, Economics',
        'Business and technology: Business Studies, Accounting, Computer Science, ICT',
        'Creative and physical: Art and Design, Physical Education',
    ]);

    // Examinations: exam | curriculum | taken in | what it opens
    $examRows = $rows('exam_rows', [
        'BECE|Nigerian|JSS 3|Entry into senior secondary school.',
        'IGCSE|British|Year 11|An international qualification for further study at home and abroad.',
        'WAEC (WASSCE)|Nigerian|SS 3|The senior school certificate used for Nigerian university admission.',
        'NECO (SSCE)|Nigerian|SS 3|A second national senior school certificate.',
        'JAMB (UTME)|Nigerian|SS 3|University entrance screening, taken on computer.',
    ], 4);

    // Departments
    $depts = [
        [$c('dept_1_title', 'Sciences'),                 $c('dept_1_sub', 'Biology, Chemistry, Physics')],
        [$c('dept_2_title', 'Mathematics'),              $c('dept_2_sub', 'Mathematics and Further Mathematics')],
        [$c('dept_3_title', 'Languages and Literature'), $c('dept_3_sub', 'English, Nigerian languages, French')],
        [$c('dept_4_title', 'Humanities'),               $c('dept_4_sub', 'History, Geography, Government')],
        [$c('dept_5_title', 'Business and Economics'),   $c('dept_5_sub', 'Accounting, Commerce, Economics')],
        [$c('dept_6_title', 'Computing and ICT'),        $c('dept_6_sub', 'Computer Studies, Computer Science')],
        [$c('dept_7_title', 'Physical Education'),       $c('dept_7_sub', 'Sports, fitness and wellbeing')],
        [$c('dept_8_title', 'Creative Arts'),            $c('dept_8_sub', 'Art, Music, Drama')],
    ];

    // Frequently asked questions
    $faqs = [
        [$c('faq_1_q', 'Which curriculum will my child follow?'),
         $c('faq_1_a', 'Our programme is built on the Nigerian national curriculum and the British curriculum together. Admissions will explain the pathway that suits your child and answer any questions about subjects.')],
        [$c('faq_2_q', 'When do IGCSE courses begin?'),
         $c('faq_2_a', 'IGCSE courses begin in Year 10, which is SS 1, and students sit the examinations at the end of Year 11, which is SS 2.')],
        [$c('faq_3_q', 'Which national examinations do students prepare for?'),
         $c('faq_3_a', 'Students prepare for the BECE in JSS 3, and for WAEC, NECO and JAMB in SS 3, alongside the IGCSE.')],
        [$c('faq_4_q', 'How is a new student placed?'),
         $c('faq_4_a', 'New students sit a placement assessment so we can place them in the right year and pathway.')],
        [$c('faq_5_q', 'How do I find fees and term dates?'),
         $c('faq_5_a', 'Term dates are on this page. For fees and the admissions timetable, contact the admissions office.')],
    ];
@endphp

@extends('layouts.app')

@section('title', 'Academics | God\'s Wisdom International Secondary School')
@section('meta_description', $c('hero_lead_v2', 'Nigerian and British curricula taught side by side at GWISS Ozubulu: junior and senior secondary, IGCSE, WAEC, NECO and JAMB preparation, CBT practice and a digital library.'))
@section('og_title', 'Academics at GWISS | ' . $c('hero_heading_v2', 'Nigerian and British curricula, taught side by side'))
@section('og_description', $c('hero_lead_v2', 'Junior and senior secondary on the Nigerian and British curricula, with IGCSE, WAEC, NECO and JAMB preparation.'))

@push('styles')
<style>
/* ============================================================
   ACADEMICS PAGE (scoped to .acad)
   Colour coding used throughout:
   emerald = Nigerian curriculum, crimson = British curriculum.
   ============================================================ */
.acad{
  --navy:#0A1F44; --navy-deep:#061530; --navy-soft:#14305f;
  --gold:#C9A227; --gold-light:#E8C766; --gold-deep:#8B6B12;
  --ng:#1F5F4A; --ng-soft:#E6F1EC; --ng-line:#b9d6c9;
  --uk:#8B1E2D; --uk-soft:#F7E8EA; --uk-line:#e4bcc2;
  --ink:#0F1B33; --slate:#4B5568; --muted:#6B748A;
  --paper:#FFFFFF; --wash:#F4F6FA; --line:rgba(10,31,68,.12);
  --head:'Cormorant Garamond', Georgia, serif;
  --body:'Inter', system-ui, -apple-system, sans-serif;
  --ease:cubic-bezier(.22,.61,.36,1);
  font-family:var(--body); color:var(--ink); background:var(--paper); line-height:1.65;
}
.acad *,.acad *::before,.acad *::after{ box-sizing:border-box; }
.acad h1,.acad h2,.acad h3,.acad h4{ font-family:var(--head); color:var(--navy); line-height:1.1; font-weight:700; letter-spacing:-.01em; margin:0; }
.acad p{ margin:0; }
.acad ul,.acad dl,.acad dd{ margin:0; padding:0; }
.acad ul{ list-style:none; }
.acad a{ color:inherit; text-decoration:none; }
.acad :focus-visible{ outline:3px solid var(--gold); outline-offset:3px; border-radius:6px; }

.acad .ac-wrap{ width:min(1200px, 92%); margin-inline:auto; }
.acad .ac-section{ padding:clamp(64px, 8vw, 112px) 0; }
.acad .ac-section.is-wash{ background:var(--wash); }

/* Section heads: title left, lead right */
.acad .ac-head{ display:grid; grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr); gap:clamp(20px,4vw,56px); align-items:end; margin-bottom:clamp(32px,5vw,56px); }
.acad .ac-head h2{ font-size:clamp(2rem, 4vw, 3.2rem); max-width:18ch; }
.acad .ac-head p{ color:var(--slate); font-size:1.02rem; max-width:52ch; }
@media (max-width:860px){ .acad .ac-head{ grid-template-columns:1fr; align-items:start; } }

/* Buttons */
.acad .ac-btn{
  display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:48px;
  padding:12px 26px; border-radius:999px; font-weight:700; font-size:.94rem; border:1.5px solid transparent;
  transition:background .25s var(--ease), color .25s var(--ease), border-color .25s var(--ease), transform .25s var(--ease);
}
.acad .ac-btn:hover{ transform:translateY(-1px); }
.acad .ac-btn.gold{ background:var(--gold); color:var(--navy-deep); }
.acad .ac-btn.gold:hover{ background:var(--gold-light); }
.acad .ac-btn.outline{ border-color:rgba(255,255,255,.5); color:#fff; }
.acad .ac-btn.outline:hover{ background:#fff; color:var(--navy); border-color:#fff; }
.acad .ac-btn.navy{ background:var(--navy); color:#fff; }
.acad .ac-btn.navy:hover{ background:var(--navy-soft); }

/* ---------- HERO ---------- */
.acad .ac-hero{
  position:relative; color:#fff; overflow:hidden;
  padding:clamp(88px, 11vw, 140px) 0 clamp(64px, 8vw, 104px);
  background:
    radial-gradient(900px 480px at 88% 0%, rgba(201,162,39,.18), transparent 60%),
    linear-gradient(160deg, var(--navy-deep) 0%, var(--navy) 55%, var(--navy-soft) 100%);
}
.acad .ac-hero-grid{ display:grid; grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr); gap:clamp(32px,5vw,72px); align-items:center; }
@media (max-width:960px){ .acad .ac-hero-grid{ grid-template-columns:1fr; } }
.acad .ac-crumb{ display:flex; gap:10px; font-size:.84rem; color:#b8c4dc; margin-bottom:26px; }
.acad .ac-crumb a{ color:var(--gold-light); }
.acad .ac-crumb a:hover{ color:#fff; }
.acad .ac-hero h1{ color:#fff; font-size:clamp(2.6rem, 5.6vw, 4.8rem); max-width:15ch; }
.acad .ac-hero .lead{ margin-top:24px; max-width:56ch; font-size:clamp(1.02rem,1.4vw,1.18rem); color:#d6deee; }
.acad .ac-hero .actions{ display:flex; flex-wrap:wrap; gap:14px; margin-top:34px; }

/* Hero lanes: the page's one memorable moment, drawn once on load */
.acad .ac-lanes{
  background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.16);
  border-radius:28px; padding:clamp(22px,3vw,34px); backdrop-filter:blur(6px);
}
.acad .ac-lanes h2{ color:#fff; font-size:1.15rem; font-family:var(--body); font-weight:600; letter-spacing:0; margin-bottom:22px; color:#c9d4ea; }
.acad .ac-lane + .ac-lane{ margin-top:26px; }
.acad .ac-lane-top{ display:flex; justify-content:space-between; align-items:baseline; gap:12px; margin-bottom:10px; }
.acad .ac-lane-top b{ font-family:var(--head); font-size:1.45rem; color:#fff; font-weight:700; }
.acad .ac-lane-top span{ font-size:.84rem; color:#b8c4dc; }
.acad .ac-track{ display:grid; grid-template-columns:1fr 1fr; gap:6px; }
.acad .ac-track i{ display:block; height:12px; border-radius:6px; background:rgba(255,255,255,.12); position:relative; overflow:hidden; }
.acad .ac-track i::after{
  content:''; position:absolute; inset:0; border-radius:inherit; transform-origin:left; transform:scaleX(0);
  animation:acDraw 1.1s var(--ease) forwards; animation-delay:var(--d,.2s);
}
.acad .ac-lane.ng .ac-track i::after{ background:#3fae88; }
.acad .ac-lane.uk .ac-track i::after{ background:#e0586b; }
.acad .ac-track-legend{ display:grid; grid-template-columns:1fr 1fr; gap:6px; margin-top:6px; font-size:.78rem; color:#9fb0cf; }
.acad .ac-lane-exit{ margin-top:10px; font-size:.9rem; color:#e6ecf8; }
@keyframes acDraw{ to{ transform:scaleX(1); } }
@media (prefers-reduced-motion:reduce){
  .acad .ac-track i::after{ animation:none; transform:scaleX(1); }
  .acad *{ transition-duration:.01ms !important; }
}

/* ---------- INTRO: two curricula, one school ---------- */
.acad .ac-intro{ display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); gap:clamp(28px,5vw,72px); align-items:start; }
@media (max-width:860px){ .acad .ac-intro{ grid-template-columns:1fr; } }
.acad .ac-intro h2{ font-size:clamp(2rem,4vw,3.1rem); max-width:16ch; }
.acad .ac-intro .prose{ display:grid; gap:18px; color:var(--slate); font-size:1.04rem; max-width:60ch; }
.acad .ac-points{ margin-top:34px; border-top:1px solid var(--line); }
.acad .ac-points li{ display:grid; grid-template-columns:150px 1fr; gap:18px; padding:18px 0; border-bottom:1px solid var(--line); }
.acad .ac-points b{ font-family:var(--head); font-size:1.2rem; color:var(--navy); }
.acad .ac-points span{ color:var(--slate); font-size:.97rem; }
@media (max-width:520px){ .acad .ac-points li{ grid-template-columns:1fr; gap:4px; } }

/* ---------- THE LADDER ---------- */
.acad .ac-legend{ display:flex; flex-wrap:wrap; gap:18px; margin-bottom:28px; font-size:.9rem; color:var(--slate); }
.acad .ac-legend span{ display:inline-flex; align-items:center; gap:8px; }
.acad .ac-legend i{ width:14px; height:14px; border-radius:4px; display:inline-block; }
.acad .ac-legend .ng i{ background:var(--ng); }
.acad .ac-legend .uk i{ background:var(--uk); }

.acad .ac-stage{ margin-bottom:34px; }
.acad .ac-stage:last-child{ margin-bottom:0; }
.acad .ac-stage-title{
  display:flex; align-items:center; gap:16px; margin-bottom:18px;
  font-family:var(--head); font-size:1.7rem; color:var(--navy); font-weight:700;
}
.acad .ac-stage-title::after{ content:''; flex:1; height:1px; background:var(--line); }

.acad .ac-rung{ display:grid; grid-template-columns:minmax(0,1fr) 86px minmax(0,1fr); }
.acad .ac-rung + .ac-rung{ margin-top:14px; }
.acad .ac-side{ border-radius:16px; padding:20px 24px; position:relative; }
.acad .ac-side.ng{ background:var(--ng-soft); border:1px solid var(--ng-line); }
.acad .ac-side.uk{ background:var(--uk-soft); border:1px solid var(--uk-line); }
.acad .ac-side .lvl{ font-family:var(--head); font-size:1.7rem; font-weight:700; line-height:1; }
.acad .ac-side.ng .lvl{ color:var(--ng); }
.acad .ac-side.uk .lvl{ color:var(--uk); }
.acad .ac-side p{ margin-top:8px; font-size:.94rem; color:var(--slate); }
.acad .ac-exit{
  display:inline-block; margin-top:12px; padding:5px 12px; border-radius:999px;
  font-size:.8rem; font-weight:700; color:#fff;
}
.acad .ac-side.ng .ac-exit{ background:var(--ng); }
.acad .ac-side.uk .ac-exit{ background:var(--uk); }
.acad .ac-rung.is-exam .ac-side.ng,.acad .ac-rung.is-exam .ac-side.uk{ box-shadow:0 10px 28px -16px rgba(10,31,68,.4); }

/* Spine between the two lanes */
.acad .ac-spine{ position:relative; display:flex; justify-content:center; }
.acad .ac-spine::before{ content:''; position:absolute; top:-14px; bottom:-14px; width:2px; background:var(--line); }
.acad .ac-rung:first-child .ac-spine::before{ top:50%; }
.acad .ac-rung:last-child .ac-spine::before{ bottom:50%; }
.acad .ac-spine b{
  position:relative; align-self:center; width:44px; height:44px; border-radius:50%;
  display:grid; place-items:center; background:var(--navy); color:var(--gold-light);
  font-size:.8rem; font-weight:700; border:3px solid #fff; box-shadow:0 0 0 1px var(--line);
}
.acad .ac-rung.is-exam .ac-spine b{ background:var(--gold); color:var(--navy-deep); }

@media (max-width:760px){
  .acad .ac-rung{ grid-template-columns:1fr; gap:8px; padding-left:26px; position:relative; }
  .acad .ac-rung::before{ content:''; position:absolute; left:8px; top:0; bottom:-14px; width:2px; background:var(--line); }
  .acad .ac-rung:last-child::before{ bottom:0; }
  .acad .ac-spine{ display:none; }
}

/* ---------- STAGES (junior / senior tabs, no JavaScript) ---------- */
.acad .ac-tabs > input{ position:absolute; opacity:0; pointer-events:none; }
.acad .ac-tablist{
  display:inline-flex; gap:4px; padding:5px; margin-bottom:32px;
  background:var(--paper); border:1px solid var(--line); border-radius:999px;
}
.acad .ac-tablist label{
  padding:11px 28px; border-radius:999px; cursor:pointer; font-weight:700; font-size:.95rem; color:var(--slate);
  transition:background .25s var(--ease), color .25s var(--ease);
}
.acad .ac-tablist label:hover{ color:var(--navy); }
#ac-t-junior:checked ~ .ac-tablist label[for="ac-t-junior"],
#ac-t-senior:checked ~ .ac-tablist label[for="ac-t-senior"]{ background:var(--navy); color:#fff; }
#ac-t-junior:focus-visible ~ .ac-tablist label[for="ac-t-junior"],
#ac-t-senior:focus-visible ~ .ac-tablist label[for="ac-t-senior"]{ outline:3px solid var(--gold); outline-offset:3px; }
.acad .ac-panel{ display:none; }
#ac-t-junior:checked ~ .ac-panel-junior,
#ac-t-senior:checked ~ .ac-panel-senior{ display:block; }

.acad .ac-cols{ display:grid; grid-template-columns:1fr 1fr; gap:clamp(18px,2.4vw,28px); }
@media (max-width:900px){ .acad .ac-cols{ grid-template-columns:1fr; } }
.acad .ac-col{ background:var(--paper); border:1px solid var(--line); border-radius:24px; overflow:hidden; display:flex; flex-direction:column; }
.acad .ac-col-head{ padding:clamp(22px,3vw,32px); color:#fff; }
.acad .ac-col.ng .ac-col-head{ background:var(--ng); }
.acad .ac-col.uk .ac-col-head{ background:var(--uk); }
.acad .ac-col-head h3{ color:#fff; font-size:clamp(1.5rem,2.4vw,1.9rem); }
.acad .ac-col-head p{ margin-top:8px; color:rgba(255,255,255,.88); font-size:.97rem; max-width:44ch; }
.acad .ac-col-body{ padding:clamp(22px,3vw,32px); flex:1; }
.acad .ac-col-body h4{ font-family:var(--body); font-size:.95rem; font-weight:700; color:var(--navy); margin-bottom:12px; letter-spacing:0; }
.acad .ac-subjects{ display:flex; flex-wrap:wrap; gap:8px; margin-bottom:6px; }
.acad .ac-subjects li{ padding:7px 14px; border-radius:999px; font-size:.9rem; background:var(--wash); color:var(--ink); border:1px solid var(--line); }
.acad .ac-col.ng .ac-subjects li{ background:var(--ng-soft); border-color:var(--ng-line); }
.acad .ac-col.uk .ac-subjects li{ background:var(--uk-soft); border-color:var(--uk-line); }

/* Definition rows (streams / subject groups) */
.acad .ac-dl > div{ display:grid; grid-template-columns:150px 1fr; gap:14px; padding:14px 0; border-top:1px solid var(--line); }
.acad .ac-dl > div:first-child{ border-top:0; padding-top:0; }
.acad .ac-dl dt{ font-family:var(--head); font-size:1.2rem; font-weight:700; color:var(--navy); }
.acad .ac-dl dt small{ display:block; font-family:var(--body); font-weight:400; font-size:.82rem; color:var(--muted); margin-top:2px; }
.acad .ac-dl dd{ font-size:.94rem; color:var(--slate); }
@media (max-width:520px){ .acad .ac-dl > div{ grid-template-columns:1fr; gap:4px; } }

.acad .ac-meta{ border-top:1px solid var(--line); padding:18px clamp(22px,3vw,32px); display:grid; gap:8px; background:var(--wash); }
.acad .ac-meta div{ display:grid; grid-template-columns:110px 1fr; gap:12px; font-size:.9rem; }
.acad .ac-meta dt{ font-weight:700; color:var(--navy); }
.acad .ac-meta dd{ color:var(--slate); }

/* ---------- EXAMS TABLE ---------- */
.acad .ac-table{ width:100%; border-collapse:collapse; background:var(--paper); border:1px solid var(--line); border-radius:20px; overflow:hidden; }
.acad .ac-table th{ text-align:left; font-size:.85rem; font-weight:700; color:#fff; background:var(--navy); padding:16px 22px; }
.acad .ac-table td{ padding:18px 22px; border-top:1px solid var(--line); font-size:.96rem; color:var(--slate); vertical-align:top; }
.acad .ac-table td:first-child{ font-family:var(--head); font-size:1.3rem; font-weight:700; color:var(--navy); white-space:nowrap; }
.acad .ac-pill{ display:inline-block; padding:4px 12px; border-radius:999px; font-size:.82rem; font-weight:700; }
.acad .ac-pill.ng{ background:var(--ng-soft); color:var(--ng); border:1px solid var(--ng-line); }
.acad .ac-pill.uk{ background:var(--uk-soft); color:var(--uk); border:1px solid var(--uk-line); }
@media (max-width:760px){
  .acad .ac-table thead{ position:absolute; left:-9999px; }
  .acad .ac-table,.acad .ac-table tbody,.acad .ac-table tr,.acad .ac-table td{ display:block; width:100%; }
  .acad .ac-table tr{ border-top:1px solid var(--line); padding:14px 0; }
  .acad .ac-table tr:first-child{ border-top:0; }
  .acad .ac-table td{ border:0; padding:6px 20px; }
  .acad .ac-table td::before{ content:attr(data-label); display:block; font-size:.78rem; font-weight:700; color:var(--muted); }
  .acad .ac-table td:first-child::before{ display:none; }
}

/* ---------- LEARNING TOOLS ---------- */
.acad .ac-tools{ display:grid; grid-template-columns:1fr 1fr; gap:clamp(18px,2.4vw,28px); }
@media (max-width:900px){ .acad .ac-tools{ grid-template-columns:1fr; } }
.acad .ac-tool{
  background:linear-gradient(150deg, var(--navy-deep), var(--navy)); color:#fff; border-radius:28px;
  padding:clamp(28px,4vw,48px); display:flex; flex-direction:column; justify-content:space-between; gap:26px;
}
.acad .ac-tool h3{ color:#fff; font-size:clamp(1.6rem,2.6vw,2.1rem); margin-bottom:12px; }
.acad .ac-tool p{ color:#d0dbef; max-width:46ch; }
.acad .ac-tool ul{ margin-top:22px; display:grid; gap:12px; }
.acad .ac-tool li{ position:relative; padding-left:26px; color:#dde5f3; font-size:.96rem; }
.acad .ac-tool li::before{ content:''; position:absolute; left:0; top:.55em; width:12px; height:2px; background:var(--gold); border-radius:2px; }
.acad .ac-tool .ac-btn{ align-self:flex-start; }

/* ---------- DEPARTMENTS ---------- */
.acad .ac-depts{ display:grid; grid-template-columns:repeat(4,1fr); gap:clamp(22px,3vw,40px) clamp(18px,2.4vw,32px); }
@media (max-width:960px){ .acad .ac-depts{ grid-template-columns:repeat(2,1fr); } }
@media (max-width:480px){ .acad .ac-depts{ grid-template-columns:1fr; } }
.acad .ac-dept{ border-top:3px solid var(--gold); padding-top:16px; }
.acad .ac-dept h3{ font-size:1.35rem; margin-bottom:6px; }
.acad .ac-dept p{ font-size:.92rem; color:var(--slate); }

/* ---------- CALENDAR ---------- */
.acad .ac-terms{ display:grid; grid-template-columns:repeat(3,1fr); gap:clamp(18px,2.4vw,28px); position:relative; }
@media (max-width:900px){ .acad .ac-terms{ grid-template-columns:1fr; } }
.acad .ac-term{ position:relative; padding-top:34px; }
.acad .ac-term::before{ content:''; position:absolute; top:13px; left:0; right:calc(-1 * clamp(18px,2.4vw,28px)); height:2px; background:var(--line); }
.acad .ac-term:last-child::before{ right:0; }
.acad .ac-term .n{
  position:absolute; top:0; left:0; width:28px; height:28px; border-radius:50%; background:var(--navy); color:var(--gold-light);
  display:grid; place-items:center; font-size:.82rem; font-weight:700;
}
@media (max-width:900px){
  .acad .ac-term{ padding:0 0 0 46px; }
  .acad .ac-term::before{ top:0; bottom:-24px; left:13px; right:auto; width:2px; height:auto; }
  .acad .ac-term:last-child::before{ display:none; }
}
.acad .ac-term h3{ font-size:1.5rem; margin-bottom:4px; }
.acad .ac-term .when{ font-size:.9rem; font-weight:700; color:var(--gold-deep); margin-bottom:10px; }
.acad .ac-term > p{ color:var(--slate); font-size:.96rem; margin-bottom:12px; }
.acad .ac-term li{ padding:9px 0; border-top:1px solid var(--line); font-size:.9rem; color:var(--slate); }
.acad .ac-term li b{ color:var(--navy); }

/* ---------- FAQ ---------- */
.acad .ac-faq{ max-width:860px; border-top:1px solid var(--line); }
.acad .ac-faq details{ border-bottom:1px solid var(--line); }
.acad .ac-faq summary{
  list-style:none; cursor:pointer; padding:22px 4px; display:flex; justify-content:space-between; align-items:center; gap:20px;
  font-family:var(--head); font-size:1.35rem; font-weight:700; color:var(--navy);
}
.acad .ac-faq summary::-webkit-details-marker{ display:none; }
.acad .ac-faq summary::after{
  content:'+'; flex:none; width:34px; height:34px; border-radius:50%; display:grid; place-items:center;
  border:1.5px solid var(--navy); font-family:var(--body); font-size:1.2rem; line-height:1; color:var(--navy);
  transition:transform .3s var(--ease), background .3s var(--ease), color .3s var(--ease);
}
.acad .ac-faq details[open] summary::after{ transform:rotate(45deg); background:var(--navy); color:#fff; }
.acad .ac-faq details p{ padding:0 4px 24px; max-width:68ch; color:var(--slate); }

/* ---------- CTA ---------- */
.acad .ac-cta{ background:linear-gradient(150deg, var(--navy-deep), var(--navy)); color:#fff; }
.acad .ac-cta-grid{ display:grid; grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr); gap:clamp(24px,4vw,56px); align-items:center; }
@media (max-width:860px){ .acad .ac-cta-grid{ grid-template-columns:1fr; } }
.acad .ac-cta h2{ color:#fff; font-size:clamp(2rem,4vw,3.1rem); max-width:18ch; }
.acad .ac-cta p{ margin-top:16px; color:#cfd9ed; max-width:52ch; }
.acad .ac-cta .actions{ display:flex; flex-wrap:wrap; gap:14px; }
@media (min-width:861px){ .acad .ac-cta .actions{ justify-content:flex-end; } }
</style>
@endpush


@section('content')
<div class="acad">

  {{-- ================= HERO ================= --}}
  <header class="ac-hero">
    <div class="ac-wrap ac-hero-grid">
      <div>
        <nav class="ac-crumb" aria-label="Breadcrumb">
          <a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>Academics</span>
        </nav>
        <h1>{{ $c('hero_heading_v2', 'Nigerian and British curricula, taught side by side') }}</h1>
        <p class="lead">{{ $c('hero_lead_v2', 'At GWISS, junior and senior students learn on the Nigerian national curriculum and the British curriculum together, and are prepared for the BECE, IGCSE, WAEC, NECO and JAMB examinations.') }}</p>
        <div class="actions">
          <a href="{{ url('/#admissions') }}" class="ac-btn gold">{{ $c('hero_cta_primary_v2', 'Apply for admission') }}</a>
          <a href="#pathway" class="ac-btn outline">{{ $c('hero_cta_secondary_v2', 'See the year-by-year pathway') }}</a>
        </div>
      </div>

      <aside class="ac-lanes" aria-label="The two curriculum lanes at a glance">
        <h2>Two lanes, six years</h2>

        <div class="ac-lane ng">
          <div class="ac-lane-top"><b>Nigerian curriculum</b><span>JSS 1 to SS 3</span></div>
          <div class="ac-track" aria-hidden="true"><i style="--d:.2s"></i><i style="--d:.7s"></i></div>
          <div class="ac-track-legend" aria-hidden="true"><span>Junior</span><span>Senior</span></div>
          <p class="ac-lane-exit">BECE in JSS 3. WAEC, NECO and JAMB in SS 3.</p>
        </div>

        <div class="ac-lane uk">
          <div class="ac-lane-top"><b>British curriculum</b><span>Year 7 to Year 12</span></div>
          <div class="ac-track" aria-hidden="true"><i style="--d:.4s"></i><i style="--d:.9s"></i></div>
          <div class="ac-track-legend" aria-hidden="true"><span>Key Stage 3</span><span>IGCSE and beyond</span></div>
          <p class="ac-lane-exit">IGCSE examinations at the end of Year 11.</p>
        </div>
      </aside>
    </div>
  </header>

  {{-- ================= INTRO ================= --}}
  <section class="ac-section" id="approach">
    <div class="ac-wrap ac-intro">
      <div>
        <h2>{{ $c('intro_heading_v2', 'One school, two recognised routes') }}</h2>
        <ul class="ac-points">
          <li><b>{{ $c('intro_point_1_title', 'Nigerian curriculum') }}</b><span>{{ $c('intro_point_1_text', 'The national programme from JSS 1 to SS 3, leading to the BECE, WAEC, NECO and JAMB.') }}</span></li>
          <li><b>{{ $c('intro_point_2_title', 'British curriculum') }}</b><span>{{ $c('intro_point_2_text', 'Key Stage 3 in Years 7 to 9, then IGCSE courses in Years 10 and 11.') }}</span></li>
          <li><b>{{ $c('intro_point_3_title', 'Placement') }}</b><span>{{ $c('intro_point_3_text', 'Each Nigerian level sits alongside a British year, so students move through the school in one cohort.') }}</span></li>
        </ul>
      </div>
      <div class="prose">
        <p>{{ $c('intro_body_1', 'Families choose an international school for choices later on: a place at a Nigerian university, a place abroad, or both. Our programme keeps those routes open by teaching the Nigerian and British curricula together instead of making students pick one at the door.') }}</p>
        <p>{{ $c('intro_body_2', 'Students stay with their year group throughout. The table below shows how each Nigerian level lines up with a British year, and where each external examination falls.') }}</p>
        <p>{{ $c('intro_body_3', 'Small classes, regular assessment and a school library and computer lab built into the week support both curricula.') }}</p>
      </div>
    </div>
  </section>

  {{-- ================= THE LADDER ================= --}}
  <section class="ac-section is-wash" id="pathway">
    <div class="ac-wrap">
      <div class="ac-head">
        <h2>{{ $c('pathway_heading', 'How the two curricula line up, year by year') }}</h2>
        <p>{{ $c('pathway_lead', 'Read across to see a student\'s Nigerian level and British year side by side. Gold markers show where external examinations fall.') }}</p>
      </div>

      <div class="ac-legend" aria-hidden="true">
        <span class="ng"><i></i>Nigerian curriculum</span>
        <span class="uk"><i></i>British curriculum</span>
      </div>

      @foreach ([['Junior school', $ladderJunior], ['Senior school', $ladderSenior]] as [$stageName, $stageRows])
        <div class="ac-stage">
          <h3 class="ac-stage-title">{{ $stageName }}</h3>
          @foreach ($stageRows as [$ngLvl, $ngNote, $ngExit, $ukLvl, $ukNote, $ukExit])
            @php $isExam = $ngExit !== '' || $ukExit !== ''; @endphp
            <div class="ac-rung {{ $isExam ? 'is-exam' : '' }}">
              <div class="ac-side ng">
                <div class="lvl">{{ $ngLvl }}</div>
                <p>{{ $ngNote }}</p>
                @if ($ngExit !== '')<span class="ac-exit">{{ $ngExit }}</span>@endif
              </div>
              <div class="ac-spine" aria-hidden="true"><b>{{ $isExam ? '★' : '=' }}</b></div>
              <div class="ac-side uk">
                <div class="lvl">{{ $ukLvl }}</div>
                <p>{{ $ukNote }}</p>
                @if ($ukExit !== '')<span class="ac-exit">{{ $ukExit }}</span>@endif
              </div>
            </div>
          @endforeach
        </div>
      @endforeach
    </div>
  </section>

  {{-- ================= STAGES: JUNIOR / SENIOR ================= --}}
  <section class="ac-section" id="stages">
    <div class="ac-wrap">
      <div class="ac-head">
        <h2>{{ $c('stages_heading', 'What students study at each stage') }}</h2>
        <p>{{ $c('stages_lead', 'Choose a stage to compare the Nigerian and British programmes: subjects, assessment and the certificate each one leads to.') }}</p>
      </div>

      <div class="ac-tabs">
        <input type="radio" name="ac-stage" id="ac-t-junior" checked>
        <input type="radio" name="ac-stage" id="ac-t-senior">

        <div class="ac-tablist" role="presentation">
          <label for="ac-t-junior">Junior school</label>
          <label for="ac-t-senior">Senior school</label>
        </div>

        {{-- JUNIOR --}}
        <div class="ac-panel ac-panel-junior">
          <div class="ac-cols">
            <article class="ac-col ng">
              <div class="ac-col-head">
                <h3>{{ $c('jss_title', 'Junior secondary, JSS 1 to JSS 3') }}</h3>
                <p>{{ $c('jss_intro', 'The Nigerian national programme for the first three years of secondary school.') }}</p>
              </div>
              <div class="ac-col-body">
                <h4>{{ $c('jss_subjects_heading', 'Core subjects') }}</h4>
                <ul class="ac-subjects">
                  @foreach ($ngJuniorSubjects as $s)<li>{{ $s }}</li>@endforeach
                </ul>
              </div>
              <dl class="ac-meta">
                <div><dt>Duration</dt><dd>{{ $c('jss_meta_duration', '3 years') }}</dd></div>
                <div><dt>Assessment</dt><dd>{{ $c('jss_meta_assessment', 'Continuous assessment and end-of-term examinations') }}</dd></div>
                <div><dt>Certificate</dt><dd>{{ $c('jss_meta_certificate', 'BECE') }}</dd></div>
              </dl>
            </article>

            <article class="ac-col uk">
              <div class="ac-col-head">
                <h3>{{ $c('uk_junior_title', 'Key Stage 3, Year 7 to Year 9') }}</h3>
                <p>{{ $c('uk_junior_intro', 'The British programme for the same three years, with a broad base before IGCSE choices.') }}</p>
              </div>
              <div class="ac-col-body">
                <h4>{{ $c('uk_junior_subjects_heading', 'Core subjects') }}</h4>
                <ul class="ac-subjects">
                  @foreach ($ukJuniorSubjects as $s)<li>{{ $s }}</li>@endforeach
                </ul>
              </div>
              <dl class="ac-meta">
                <div><dt>Duration</dt><dd>{{ $c('uk_junior_meta_duration', '3 years') }}</dd></div>
                <div><dt>Assessment</dt><dd>{{ $c('uk_junior_meta_assessment', 'Termly assessments and end-of-year tests') }}</dd></div>
                <div><dt>Outcome</dt><dd>{{ $c('uk_junior_meta_outcome', 'Progression into IGCSE courses') }}</dd></div>
              </dl>
            </article>
          </div>
        </div>

        {{-- SENIOR --}}
        <div class="ac-panel ac-panel-senior">
          <div class="ac-cols">
            <article class="ac-col ng">
              <div class="ac-col-head">
                <h3>{{ $c('sss_title', 'Senior secondary, SS 1 to SS 3') }}</h3>
                <p>{{ $c('sss_intro', 'Students choose a stream and prepare for the national examinations and university entry.') }}</p>
              </div>
              <div class="ac-col-body">
                <h4>{{ $c('sss_subjects_heading', 'Choose a stream') }}</h4>
                <dl class="ac-dl">
                  @foreach ($ngStreams as [$sTitle, $sIntro, $sItems])
                    <div>
                      <dt>{{ $sTitle }}<small>{{ $sIntro }}</small></dt>
                      <dd>{{ implode(', ', $sItems) }}</dd>
                    </div>
                  @endforeach
                </dl>
              </div>
              <dl class="ac-meta">
                <div><dt>Duration</dt><dd>{{ $c('sss_meta_duration', '3 years') }}</dd></div>
                <div><dt>Assessment</dt><dd>{{ $c('sss_meta_assessment', 'Continuous assessment, mock examinations and external examinations') }}</dd></div>
                <div><dt>Certificates</dt><dd>{{ $c('sss_meta_exams', 'WAEC and NECO; JAMB for university entry') }}</dd></div>
              </dl>
            </article>

            <article class="ac-col uk">
              <div class="ac-col-head">
                <h3>{{ $c('igcse_title', 'IGCSE, Year 10 and Year 11') }}</h3>
                <p>{{ $c('igcse_intro', 'Two-year IGCSE courses in a mix of subjects, followed by Year 12 university preparation.') }}</p>
              </div>
              <div class="ac-col-body">
                <h4>{{ $c('igcse_subjects_heading', 'Subject areas') }}</h4>
                <dl class="ac-dl">
                  @foreach ($igcseGroups as [$gName, $gItems])
                    <div>
                      <dt>{{ $gName }}</dt>
                      <dd>{{ $gItems }}</dd>
                    </div>
                  @endforeach
                </dl>
              </div>
              <dl class="ac-meta">
                <div><dt>Duration</dt><dd>{{ $c('igcse_meta_duration', '2 years of IGCSE courses, then Year 12') }}</dd></div>
                <div><dt>Assessment</dt><dd>{{ $c('igcse_meta_assessment', 'Coursework where the syllabus requires it, and external IGCSE examinations') }}</dd></div>
                <div><dt>Certificate</dt><dd>{{ $c('igcse_meta_certificate', 'IGCSE') }}</dd></div>
              </dl>
            </article>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= EXAMINATIONS ================= --}}
  <section class="ac-section is-wash" id="exams">
    <div class="ac-wrap">
      <div class="ac-head">
        <h2>{{ $c('exams_heading_v2', 'Five external examinations, one preparation plan') }}</h2>
        <p>{{ $c('exams_intro_v2', 'Mock examinations and computer-based practice run through the year, so students meet each external paper already familiar with its format.') }}</p>
      </div>

      <table class="ac-table">
        <thead>
          <tr><th scope="col">Examination</th><th scope="col">Curriculum</th><th scope="col">Taken in</th><th scope="col">What it opens</th></tr>
        </thead>
        <tbody>
          @foreach ($examRows as [$exName, $exCurr, $exWhen, $exOpens])
            <tr>
              <td>{{ $exName }}</td>
              <td data-label="Curriculum">
                <span class="ac-pill {{ strtolower($exCurr) === 'british' ? 'uk' : 'ng' }}">{{ $exCurr }}</span>
              </td>
              <td data-label="Taken in">{{ $exWhen }}</td>
              <td data-label="What it opens">{{ $exOpens }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  {{-- ================= LEARNING TOOLS ================= --}}
  <section class="ac-section" id="learning">
    <div class="ac-wrap">
      <div class="ac-head">
        <h2>{{ $c('digital_heading', 'Tools that support both curricula') }}</h2>
        <p>{{ $c('digital_lead', 'Practice tests and a digital library are available to every student, whichever pathway they follow.') }}</p>
      </div>

      <div class="ac-tools">
        <article class="ac-tool">
          <div>
            <h3>{{ $c('cbt_title', 'Computer-based testing') }}</h3>
            <p>{{ $c('cbt_intro', 'Students practise on screen so JAMB and other computer-based papers feel familiar on the day.') }}</p>
            <ul>
              @foreach ($listOf('cbt_features', ['Timed practice tests by subject', 'Instant marking and score breakdowns', 'Past-question banks for national examinations']) as $f)
                <li>{{ $f }}</li>
              @endforeach
            </ul>
          </div>
          <a href="{{ url('/#portals') }}" class="ac-btn gold">{{ $c('cbt_cta', 'Open the CBT portal') }}</a>
        </article>

        <article class="ac-tool">
          <div>
            <h3>{{ $c('library_title', 'Digital library') }}</h3>
            <p>{{ $c('library_intro', 'Textbooks, revision notes and reference material for the Nigerian and British syllabuses, available on any device.') }}</p>
            <ul>
              @foreach ($listOf('library_features', ['Revision notes for each stage', 'Reference books and past papers', 'Access from school and from home']) as $f)
                <li>{{ $f }}</li>
              @endforeach
            </ul>
          </div>
          <a href="{{ url('/#portals') }}" class="ac-btn gold">{{ $c('library_cta', 'Open the digital library') }}</a>
        </article>
      </div>
    </div>
  </section>

  {{-- ================= DEPARTMENTS ================= --}}
  <section class="ac-section is-wash" id="departments">
    <div class="ac-wrap">
      <div class="ac-head">
        <h2>{{ $c('departments_heading', 'Teaching departments') }}</h2>
        <p>{{ $c('departments_lead', 'Teachers in each department plan across both curricula, so a topic is taught once and tied to both syllabuses.') }}</p>
      </div>
      <div class="ac-depts">
        @foreach ($depts as [$dTitle, $dSub])
          <div class="ac-dept">
            <h3>{{ $dTitle }}</h3>
            <p>{{ $dSub }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= CALENDAR ================= --}}
  <section class="ac-section" id="calendar">
    <div class="ac-wrap">
      <div class="ac-head">
        <h2>{{ $c('calendar_heading', 'The school year: three terms') }}</h2>
        <p>{{ $c('calendar_lead', 'Both curricula follow the same three-term year, with assessments and examinations planned into each term.') }}</p>
      </div>
      <div class="ac-terms">
        @php
          $termDefaults = [
              1 => ['First term',  'Students settle into the year, take baseline assessments and begin new courses.'],
              2 => ['Second term', 'Courses move forward, with mid-term tests and progress reports for parents.'],
              3 => ['Third term',  'End-of-year examinations, and external examinations for final-year groups.'],
          ];
        @endphp
        @for ($i = 1; $i <= 3; $i++)
          <div class="ac-term">
            <span class="n" aria-hidden="true">{{ $i }}</span>
            <h3>{{ $c("term_{$i}_title", $termDefaults[$i][0]) }}</h3>
            @if ($c("term_{$i}_dates") !== '')<div class="when">{{ $c("term_{$i}_dates") }}</div>@endif
            <p>{{ $c("term_{$i}_intro", $termDefaults[$i][1]) }}</p>
            @php $details = $lines($content["term_{$i}_details"] ?? ''); @endphp
            @if (count($details))
              <ul>
                @foreach ($details as $line)
                  @php $parts = explode(':', $line, 2); @endphp
                  <li>
                    @if (count($parts) === 2)<b>{{ trim($parts[0]) }}:</b> {{ trim($parts[1]) }}@else{{ $line }}@endif
                  </li>
                @endforeach
              </ul>
            @endif
          </div>
        @endfor
      </div>
    </div>
  </section>

  {{-- ================= FAQ ================= --}}
  <section class="ac-section is-wash" id="faq">
    <div class="ac-wrap">
      <div class="ac-head">
        <h2>{{ $c('faq_heading', 'Questions parents ask') }}</h2>
        <p>{{ $c('faq_lead', 'Short answers about how the two curricula work. Admissions can go into more detail.') }}</p>
      </div>
      <div class="ac-faq">
        @foreach ($faqs as [$q, $a])
          <details>
            <summary>{{ $q }}</summary>
            <p>{{ $a }}</p>
          </details>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= CTA ================= --}}
  <section class="ac-section ac-cta">
    <div class="ac-wrap ac-cta-grid">
      <div>
        <h2>{{ $c('cta_heading_v2', 'Find the right pathway for your child') }}</h2>
        <p>{{ $c('cta_body_v2', 'Tell us your child\'s year and goals. Admissions will explain how the Nigerian and British programmes apply and what happens next.') }}</p>
      </div>
      <div class="actions">
        <a href="{{ url('/#admissions') }}" class="ac-btn gold">{{ $c('cta_primary_v2', 'Apply now') }}</a>
        <a href="{{ url('/gwiss/about') }}" class="ac-btn outline">{{ $c('cta_secondary_v2', 'About GWISS') }}</a>
      </div>
    </div>
  </section>

</div>
@endsection