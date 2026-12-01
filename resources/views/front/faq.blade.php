@extends('layouts.app')

@section('title', 'FAQ | God\'s Wisdom International Secondary School')
@section('meta_description', 'Answers to the most common questions about GWISS: admissions, fees, boarding, academics, IGCSE and Nigerian curriculum, uniform, visiting days and more. God\'s Wisdom International Secondary School, Ozubulu.')
@section('og_title', 'Frequently Asked Questions | GWISS')
@section('og_description', 'Everything parents and students ask about admissions, fees, boarding, academics and daily life at GWISS.')

@push('styles')
<style>
/* ============================================================
   FAQ PAGE (scoped to .fq)
   Search first, then an editorial index: topic on the left,
   its questions on the right.
   ============================================================ */
.fq{
  --navy:#0A1F44; --navy-deep:#061530; --navy-soft:#14305f;
  --gold:#C9A227; --gold-light:#E8C766; --gold-deep:#7D600F;
  --ink:#0F1B33; --slate:#4B5568; --muted:#6B748A;
  --paper:#FFFFFF; --wash:#F4F6FA; --line:rgba(10,31,68,.12);
  --head:'Cormorant Garamond', Georgia, serif;
  --body:'Inter', system-ui, -apple-system, sans-serif;
  --ease:cubic-bezier(.22,.61,.36,1);
  --fq-top:0px;
  font-family:var(--body); color:var(--ink); background:var(--paper); line-height:1.7;
  overflow-x:clip;
}
.fq *,.fq *::before,.fq *::after{ box-sizing:border-box; }
.fq h1,.fq h2,.fq h3{ font-family:var(--head); color:var(--navy); line-height:1.1; font-weight:700; letter-spacing:-.01em; margin:0; overflow-wrap:break-word; }
.fq p,.fq ul,.fq ol{ margin:0; padding:0; }
.fq ul{ list-style:none; }
.fq a{ color:inherit; text-decoration:none; overflow-wrap:anywhere; }
.fq mark{ background:linear-gradient(transparent 55%, rgba(201,162,39,.45) 55%); color:inherit; }
.fq :focus-visible{ outline:3px solid var(--gold); outline-offset:3px; border-radius:6px; }
.fq .wrap{ width:min(1200px, 92%); margin-inline:auto; }
.fq [hidden]{ display:none !important; }
.fq .sr{ position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0 0 0 0); white-space:nowrap; }

.fq .btn{
  display:inline-flex; align-items:center; justify-content:center; min-height:48px; padding:12px 26px;
  border-radius:999px; font-weight:700; font-size:.94rem; border:1.5px solid transparent;
  transition:background .25s var(--ease), color .25s var(--ease), border-color .25s var(--ease), transform .25s var(--ease);
}
.fq .btn:hover{ transform:translateY(-1px); }
.fq .btn.gold{ background:var(--gold); color:var(--navy-deep); }
.fq .btn.gold:hover{ background:var(--gold-light); }
.fq .btn.outline{ border-color:rgba(255,255,255,.5); color:#fff; }
.fq .btn.outline:hover{ background:#fff; color:var(--navy); border-color:#fff; }

/* ---------- HERO + SEARCH ---------- */
.fq .hero{
  color:#fff; padding:clamp(84px,10vw,128px) 0 clamp(52px,6vw,80px);
  background:
    radial-gradient(900px 480px at 90% 0%, rgba(201,162,39,.18), transparent 60%),
    linear-gradient(160deg, var(--navy-deep) 0%, var(--navy) 55%, var(--navy-soft) 100%);
}
.fq .crumb{ display:flex; gap:10px; font-size:.84rem; color:#b8c4dc; margin-bottom:24px; }
.fq .crumb a{ color:var(--gold-light); }
.fq .crumb a:hover{ color:#fff; }
.fq .hero h1{ color:#fff; font-size:clamp(2.6rem,5.6vw,4.8rem); max-width:16ch; }
.fq .hero .lead{ margin-top:22px; max-width:56ch; font-size:clamp(1.02rem,1.4vw,1.16rem); color:#d6deee; }

.fq .finder{ margin-top:34px; max-width:680px; }
.fq .finder-box{ position:relative; }
.fq .finder-box svg{ position:absolute; left:20px; top:50%; transform:translateY(-50%); width:22px; height:22px; stroke:var(--gold-deep); fill:none; stroke-width:2; stroke-linecap:round; pointer-events:none; }
.fq .finder input{
  width:100%; min-height:64px; padding:16px 22px 16px 56px; border-radius:999px; border:2px solid transparent;
  background:#fff; color:var(--ink); font-family:inherit; font-size:17px;
  box-shadow:0 18px 40px -20px rgba(0,0,0,.5); transition:border-color .2s, box-shadow .2s;
}
.fq .finder input::placeholder{ color:#7b8499; }
.fq .finder input:focus{ outline:none; border-color:var(--gold); box-shadow:0 18px 40px -20px rgba(0,0,0,.5), 0 0 0 5px rgba(201,162,39,.25); }
.fq .quick{ display:flex; flex-wrap:wrap; align-items:center; gap:8px; margin-top:16px; font-size:.9rem; color:#b8c4dc; }
.fq .quick button{
  font:inherit; font-size:.9rem; color:#fff; background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.22);
  padding:6px 14px; border-radius:999px; cursor:pointer; transition:background .2s, color .2s;
}
.fq .quick button:hover{ background:#fff; color:var(--navy); }

/* ---------- TOPIC BAR ---------- */
.fq .topics{ position:sticky; top:var(--fq-top); z-index:20; background:var(--paper); border-bottom:1px solid var(--line); }
.fq .topics .wrap{ display:flex; align-items:center; gap:6px; overflow-x:auto; padding-block:10px; scrollbar-width:none; }
.fq .topics .wrap::-webkit-scrollbar{ display:none; }
.fq .topics a{
  flex:none; display:inline-flex; align-items:center; gap:8px; padding:8px 16px; border-radius:999px;
  font-size:.92rem; font-weight:600; color:var(--slate); transition:background .2s, color .2s;
}
.fq .topics a:hover{ background:var(--wash); color:var(--navy); }
.fq .topics a[aria-current]{ background:var(--navy); color:#fff; }
.fq .topics a small{ font-size:.78rem; font-weight:700; opacity:.7; }
.fq .topics a.is-empty{ opacity:.4; }

/* ---------- RESULT LINE ---------- */
.fq .status-line{ padding:22px 0 0; font-size:.92rem; color:var(--slate); min-height:48px; }
.fq .status-line b{ color:var(--navy); }

/* ---------- CATEGORY: topic left, questions right ---------- */
.fq .cat{
  display:grid; grid-template-columns:minmax(0,4fr) minmax(0,8fr); gap:clamp(22px,5vw,72px);
  padding-block:clamp(40px,5.5vw,72px); border-top:1px solid var(--line); scroll-margin-top:calc(var(--fq-top) + 64px);
}
.fq .cat:first-of-type{ border-top:0; }
.fq .cat-head{ position:sticky; top:calc(var(--fq-top) + 88px); align-self:start; }
.fq .cat-head h2{ font-size:clamp(2rem,3.6vw,2.8rem); }
.fq .cat-head p{ margin-top:12px; color:var(--slate); font-size:.98rem; max-width:34ch; }
.fq .cat-head .n{ margin-top:14px; font-size:.88rem; font-weight:600; color:var(--gold-deep); }
@media (max-width:860px){
  .fq .cat{ grid-template-columns:1fr; }
  .fq .cat-head{ position:static; }
}

/* ---------- QUESTIONS (native details) ---------- */
.fq .qa{ border-top:1px solid var(--line); }
.fq details{ border-bottom:1px solid var(--line); }
.fq summary{
  list-style:none; cursor:pointer; display:flex; justify-content:space-between; align-items:flex-start; gap:20px;
  padding:22px 4px; font-family:var(--head); font-size:clamp(1.25rem,2vw,1.5rem); font-weight:700; line-height:1.25; color:var(--navy);
  transition:color .2s;
}
.fq summary::-webkit-details-marker{ display:none; }
.fq summary:hover{ color:var(--gold-deep); }
.fq summary::after{
  content:'+'; flex:none; width:34px; height:34px; margin-top:-2px; border-radius:50%; display:grid; place-items:center;
  border:1.5px solid var(--navy); font-family:var(--body); font-size:1.25rem; line-height:1; color:var(--navy);
  transition:transform .3s var(--ease), background .3s var(--ease), color .3s var(--ease);
}
.fq details[open] summary::after{ transform:rotate(45deg); background:var(--navy); color:#fff; }
.fq .answer{ padding:0 4px 26px; max-width:68ch; color:var(--slate); font-size:1rem; }
.fq .answer a{ color:var(--gold-deep); font-weight:700; text-decoration:underline; text-underline-offset:3px; }
.fq .answer a:hover{ color:var(--navy); }
.fq .answer b{ color:var(--navy); }
.fq .answer ul{ list-style:disc; padding-left:20px; margin-top:8px; }

/* ---------- EMPTY ---------- */
.fq .empty{ display:none; padding:clamp(48px,8vw,96px) 0; text-align:center; }
.fq .empty.is-on{ display:block; }
.fq .empty h2{ font-size:clamp(1.8rem,3vw,2.4rem); }
.fq .empty p{ margin:14px auto 24px; max-width:44ch; color:var(--slate); }
.fq .empty .btn{ background:var(--navy); color:#fff; }
.fq .empty .btn:hover{ background:var(--navy-soft); }

/* ---------- CTA ---------- */
.fq .cta{ background:linear-gradient(150deg, var(--navy-deep), var(--navy)); color:#fff; padding:clamp(60px,8vw,104px) 0; }
.fq .cta-grid{ display:grid; grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr); gap:clamp(24px,4vw,56px); align-items:center; }
@media (max-width:860px){ .fq .cta-grid{ grid-template-columns:1fr; } }
.fq .cta h2{ color:#fff; font-size:clamp(2rem,4vw,3.1rem); max-width:18ch; }
.fq .cta p{ margin-top:16px; color:#cfd9ed; max-width:52ch; }
.fq .cta .actions{ display:flex; flex-wrap:wrap; gap:14px; }
@media (min-width:861px){ .fq .cta .actions{ justify-content:flex-end; } }

@media (prefers-reduced-motion:reduce){ .fq *,.fq *::before,.fq *::after{ transition-duration:.01ms !important; scroll-behavior:auto !important; } }
@media print{
  .fq .hero .finder,.fq .quick,.fq .topics,.fq .status-line,.fq .cta{ display:none !important; }
  .fq .hero{ background:#fff !important; color:#000 !important; padding:0 0 16px; }
  .fq .hero h1{ color:#000 !important; }
  .fq .cat-head{ position:static; }
  .fq details{ break-inside:avoid; }
}
</style>
@endpush


@section('content')
@php
  /* ============================================================
     Details you may want to change in one place
     ============================================================ */
  $session = '2026/2027';                 // admissions session mentioned in the first answer
  $phone   = '+234 000 000 0000';         // placeholder
  $email   = 'info@gwiss.edu.ng';
  $phoneHref = preg_replace('/[^0-9+]/', '', $phone);

  $popular = ['fees', 'uniform', 'visiting day', 'IGCSE', 'WAEC'];

  $categories = [
    'admissions' => [
      'label' => 'Admissions',
      'about' => 'Applying, documents, entrance exams and transfers.',
      'questions' => [
        ['q' => "When does the {$session} admission process open?",
         'a' => 'Applications are currently open for the ' . $session . ' academic session. Entrance exams are held on scheduled Saturdays at the school ICT centre. We encourage families to apply early, as spaces fill quickly. See the <a href="' . route('admissions') . '#process">admissions page</a> for the full timeline.'],
        ['q' => 'What classes can my child apply for?',
         'a' => 'GWISS admits students into <b>JSS 1</b> (via Common Entrance / Primary 6 completion), <b>JSS 2 and JSS 3</b> (transfer candidates with valid school records), and <b>SSS 1</b> (after JSS 3 / BECE). We do not currently admit mid-year transfers except in exceptional circumstances. Please contact the Admissions Office to discuss.'],
        ['q' => 'What documents do I need to apply?',
         'a' => 'You will need: (1) birth certificate or age declaration, (2) recent passport photograph on white background, (3) Primary 6 result or last term report card, (4) transfer certificate (for transfer candidates), (5) parent/guardian valid ID, and (6) proof of address (utility bill or similar). All documents can be uploaded with your online application.'],
        ['q' => 'How long does the admission process take?',
         'a' => 'From submission to offer letter is typically <b>2 to 3 weeks</b>. You will receive an acknowledgment within 48 hours, then our team will schedule your child\'s entrance exam. Results are sent within 5 working days of the exam, and successful candidates receive an offer letter shortly after.'],
        ['q' => 'Can my child transfer from another secondary school?',
         'a' => 'Yes. Transfer candidates are welcome at JSS 2 and JSS 3, subject to space availability and academic fit. Mid-year transfers are accepted on a case-by-case basis. Please contact the Admissions Office with your child\'s current school records to discuss.'],
        ['q' => 'Is there an entrance exam?',
         'a' => 'Yes. All applicants sit the GWISS entrance exam, which assesses foundational competencies in English, Mathematics, General Knowledge and Verbal Reasoning. The exam is approximately 90 minutes and can be taken as CBT (computer-based) or written, as scheduled. It is designed to place candidates correctly, not to trip them up.'],
      ],
    ],
    'fees' => [
      'label' => 'Fees and payment',
      'about' => 'What fees cover, payment plans and support.',
      'questions' => [
        ['q' => 'How much are the school fees?',
         'a' => 'Fees vary by category (Day Student, Full Boarding, Weekly Boarding). The full fee schedule is published on our <a href="' . route('admissions') . '#fees">admissions page</a>, and the Bursar\'s office can provide a detailed breakdown on request. All fees are quoted per term.'],
        ['q' => 'What is included in the fees?',
         'a' => 'Fees include tuition, textbooks and materials, meals (and boarding for boarding students), access to the digital library, sports and clubs. Uniform, transport and one-time registration are charged separately. There are no hidden fees.'],
        ['q' => 'Are there payment plans available?',
         'a' => 'Yes. Annual payment attracts a discount. Termly payment is standard. Please contact the Bursar\'s office to discuss a plan that works for your family.'],
        ['q' => 'What happens if fees are not paid on time?',
         'a' => 'School fees must be paid on or before resumption. Per our school rules, <b>students without evidence of payment at resumption will not be allowed into the school</b>. Please reach out to the Bursar early if you anticipate any difficulty.'],
        ['q' => 'Are there scholarships or bursaries?',
         'a' => 'Merit-based and need-based support is available on a limited basis. Please contact the Admissions Office to discuss your situation. Every family\'s circumstances are considered individually and confidentially.'],
        ['q' => 'Do you offer sibling discounts?',
         'a' => 'Yes. Sibling discounts are available for families enrolling two or more children. Please mention this when applying and the Bursar\'s office will apply the discount to your fee schedule.'],
      ],
    ],
    'academics' => [
      'label' => 'Academics',
      'about' => 'The Nigerian and British curricula, streams and examinations.',
      'questions' => [
        ['q' => 'What curriculum does GWISS follow?',
         'a' => 'GWISS is an international school and teaches the <b>Nigerian national curriculum and the British curriculum together</b>. Students are prepared for the BECE, WAEC, NECO and JAMB, and for the IGCSE. Junior Secondary (JSS 1 to 3) and Senior Secondary (SSS 1 to 3) follow the Nigerian structure, with the British programme running alongside it. The <a href="' . route('academics') . '#pathway">Academics page</a> shows how each Nigerian level lines up with a British year.'],
        ['q' => 'Does GWISS offer the IGCSE?',
         'a' => 'Yes. Alongside the Nigerian curriculum, GWISS teaches the British curriculum, with the IGCSE as the senior-years qualification. Ask the Admissions Office which IGCSE subjects are available in the year your child is joining.'],
        ['q' => 'What streams are available in SSS?',
         'a' => 'On the Nigerian pathway we offer three streams: <b>Science</b> (Physics, Chemistry, Biology, Further Maths, etc.), <b>Arts / Humanities</b> (Literature, Government, History, CRS, etc.), and <b>Commercial</b> (Financial Accounting, Commerce, Business Studies, etc.). Students choose their stream at the end of JSS 3, with guidance from our academic team.'],
        ['q' => 'How do you prepare students for WAEC, NECO, JAMB and IGCSE?',
         'a' => 'Our teachers are experienced subject specialists. Preparation for the national examinations starts from JSS 3 with structured revision, mock exams and past-question practice. In the senior years, students attend intensive prep sessions and CBT practice runs in our ICT centre, and IGCSE subjects are prepared with their own practice papers. See the <a href="' . route('academics') . '">Academics page</a> for details.'],
        ['q' => 'What is the class size?',
         'a' => 'We keep small class sizes (typically 15 to 20 students per class) so every learner is seen, heard and challenged individually. Our teacher ratio is approximately 1:15.'],
        ['q' => 'Do you offer computer-based testing (CBT)?',
         'a' => 'Yes. Our ICT centre is fully equipped for CBT, and students train on the same interface used by JAMB. This builds familiarity and confidence well before exam day.'],
        ['q' => 'How are results communicated to parents?',
         'a' => 'Report cards are issued at the end of each term and are available via the <a href="' . route('portal') . '">Parent Portal</a>. Parents can also meet class teachers during Parents\' Evenings, held each term.'],
      ],
    ],
    'boarding' => [
      'label' => 'Boarding life',
      'about' => 'Rooms, routines, visits and wellbeing.',
      'questions' => [
        ['q' => 'Is GWISS a full boarding school?',
         'a' => 'Yes. GWISS is a full boarding school. Our facilities are designed as a \'home away from home\' with resident house parents, structured study, nutritious meals and 24/7 pastoral care. Day and weekly boarding options are available for families who prefer them.'],
        ['q' => 'How many students share a room?',
         'a' => 'Dormitory sizes vary by year group, but rooms are designed to give every student personal space, a study area and secure storage. Room assignments are made by House Fathers/Mothers, and any room changes must be approved by dormitory supervisors.'],
        ['q' => 'What should my child bring to school?',
         'a' => 'Only items on the <b>Boarders Requirements</b> list are permitted. The school provides hostel uniforms, bed, bed sheets and pillow cases. Please do not bring provisions, electronics or mobile phones, as these will be confiscated. The full list is available from the Admissions Office.'],
        ['q' => 'How does pocket money work?',
         'a' => 'Students do not handle cash at school. Instead, a <b>Tuck Shop Account</b> is opened for each student, domiciled in the school account, with a minimum funding of ₦10,000. Purchases are made at the school tuck shop using a purchase card (voucher).'],
        ['q' => 'When can we visit our child?',
         'a' => 'Visiting Day is held <b>once a term on the second Saturday of the month, between 12:00 noon and 4:00 pm</b>. Parents may bring food and drinks. Outside of Visiting Day, parents may only visit on approved open days. Please contact the House Father/Mother to arrange any special visit.'],
        ['q' => 'Can we call our child?',
         'a' => 'Students do not have mobile phones. All communication between parents and students passes through the House Fathers/Mothers, who will arrange a scheduled call for you. This is to protect study time and prevent distraction.'],
        ['q' => 'What is the daily routine like?',
         'a' => 'A typical weekday runs: 5:30am rise and refresh, 6:30am morning devotion, 7:15am breakfast, 8:00am to 2:00pm lessons, 2:00pm lunch and rest, 4:00pm sports, clubs and chores, 6:00pm dinner, 7:00pm supervised prep, then evening devotion and lights out. You can see the full rhythm on the <a href="' . route('student-life') . '#rhythm">Student Life page</a>.'],
        ['q' => 'What if my child is unwell?',
         'a' => 'Students must report any illness to the school nurse immediately. Self-medication is not allowed. All health matters are referred to the school clinic or an approved hospital in town. Parents are asked to fill a health form listing any peculiar ailments and prescribed drugs at the start of each session.'],
      ],
    ],
    'daily' => [
      'label' => 'Daily life',
      'about' => 'The school day, meals, clubs, chapel and discipline.',
      'questions' => [
        ['q' => 'What time does the school day start and end?',
         'a' => 'Lessons run from <b>8:00am to 2:00pm</b>, with a short break for snacks and fresh air. For boarding students, the day begins at 5:30am (rise and devotion) and ends with supervised prep from 7:00pm, followed by lights out.'],
        ['q' => 'What meals are served?',
         'a' => 'Three nutritious meals per day (breakfast, lunch and dinner) prepared fresh in our kitchen. Special dietary needs should be communicated to the school administration in advance. Meals are eaten together in the dining hall with a prayer before and after.'],
        ['q' => 'What sports and clubs are available?',
         'a' => 'We offer football, basketball, athletics, volleyball, table tennis and badminton. Clubs include Debate, Press Club, Science & JETS, ICT & Coding, Choir, Drama, Art, Chess, Entrepreneurship, Environmental Club, Red Cross and Bible Fellowship. Full details are on the <a href="' . route('student-life') . '#clubs">Student Life page</a>.'],
        ['q' => 'Is there a chapel service?',
         'a' => 'Yes. Daily morning devotion is held before breakfast, and a weekly chapel service is held for the whole school. Every student must have a copy of the Holy Bible (KJV) and the Ancient & Modern hymn book.'],
        ['q' => 'What is the discipline policy?',
         'a' => 'GWISS is built on mutual respect, order and accountability. Acts of indiscipline such as cultism, sexual immorality, alcohol or smoking attract <b>summary expulsion</b>. Less serious infractions are handled by the Disciplinary Committee. Full rules are published in the <a href="' . route('legal', ['tab' => 'policies']) . '">School Rules & Policies</a>.'],
      ],
    ],
    'uniform' => [
      'label' => 'Uniform and kit',
      'about' => 'Where to buy uniforms, the kit list and appearance rules.',
      'questions' => [
        ['q' => 'Where can I buy the school uniform?',
         'a' => 'Uniforms are available from the school\'s approved supplier. Full details, including photos and sizing charts, are provided in your admission pack. Please contact the Admissions Office if you need help finding the right items.'],
        ['q' => 'What items are on the school kit list?',
         'a' => 'The kit list includes: school uniform (daily and sports), hostel wear, bed sheets (the school provides the bed and pillows), personal toiletries, a copy of the Holy Bible (KJV), the Ancient & Modern hymn book, and a small amount of pocket money for the Tuck Shop Account. The full list is sent with the admission letter.'],
        ['q' => 'Are there rules about hair and jewellery?',
         'a' => 'Yes. Hair must be cut neatly. Perming, weaving or long hair is not allowed (though SS3 girls may plait their hair). No jewellery of any kind is allowed in school: no earrings, necklaces, rings or bracelets.'],
        ['q' => 'What about the hostel uniform?',
         'a' => 'Students arrive in their dormitory wear on resumption. The school provides hostel uniforms. Casual clothing is <b>not</b> permitted in the hostel, only the prescribed wear.'],
      ],
    ],
    'general' => [
      'label' => 'General',
      'about' => 'Location, visits, contact, faith and careers.',
      'questions' => [
        ['q' => 'Where is GWISS located?',
         'a' => 'GWISS is located <b>behind the UNIZIK Teaching Hospital Permanent Site, Eziora Enugwu, Ozubulu, Ekwusigo L.G.A., Anambra State</b>. Use the map on our <a href="' . route('contact') . '">Contact page</a> for directions, or call ahead and we\'ll guide you in.'],
        ['q' => 'Can I visit the campus before applying?',
         'a' => 'Absolutely, and we encourage it. Campus tours are available Monday to Friday between 9:00am and 3:00pm. Please call ahead or email the admissions office so we can schedule your visit.'],
        ['q' => 'How do I contact the school?',
         'a' => 'Call <a href="tel:' . $phoneHref . '">' . e($phone) . '</a>, email <a href="mailto:' . $email . '">' . e($email) . '</a>, or message us on WhatsApp. Full contact details, office hours and department emails are on the <a href="' . route('contact') . '">Contact page</a>.'],
        ['q' => 'Is GWISS a Christian school?',
         'a' => 'Yes. GWISS is rooted in Christian values. Our motto is \'In God We Trust.\' Daily devotions, weekly chapel and Bible study are part of school life. Students of all backgrounds are welcome, and we ask every student to participate respectfully in all school activities.'],
        ['q' => 'Who are the school\'s leaders?',
         'a' => 'Meet our Principal, Vice Principals, Bursar, Deans and Heads of Department on the <a href="' . route('staff') . '#leadership">Staff page</a>. Each leader brings decades of combined experience in Nigerian and international education.'],
        ['q' => 'How do I apply to work at GWISS?',
         'a' => 'We are always looking for passionate, qualified educators and support staff. Send your CV and cover letter to <a href="mailto:careers@gwiss.edu.ng">careers@gwiss.edu.ng</a>, and see the Careers section on the <a href="' . route('staff') . '#careers">Staff page</a> for benefits and current openings.'],
      ],
    ],
  ];

  $totalQuestions = collect($categories)->sum(fn ($cat) => count($cat['questions']));
@endphp

<div class="fq" id="faq">

  {{-- ================= HERO + SEARCH ================= --}}
  <header class="hero">
    <div class="wrap">
      <nav class="crumb" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>FAQ</span>
      </nav>
      <h1>Questions parents ask, answered</h1>
      <p class="lead">Admissions, fees, boarding, academics and daily life at GWISS. Search for a word, or choose a topic below.</p>

      <form class="finder" role="search" onsubmit="return false">
        <label class="sr" for="faqSearch">Search the FAQ</label>
        <div class="finder-box">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.5" y2="16.5"/></svg>
          <input type="search" id="faqSearch" placeholder="Try &quot;fees&quot;, &quot;IGCSE&quot; or &quot;visiting day&quot;" autocomplete="off">
        </div>
        <div class="quick">
          <span>Popular:</span>
          @foreach ($popular as $term)
            <button type="button" data-q="{{ $term }}">{{ $term }}</button>
          @endforeach
        </div>
      </form>
    </div>
  </header>

  {{-- ================= TOPIC BAR ================= --}}
  <nav class="topics" aria-label="FAQ topics">
    <div class="wrap">
      @foreach ($categories as $key => $cat)
        <a href="#cat-{{ $key }}" data-topic="{{ $key }}">{{ $cat['label'] }} <small>{{ count($cat['questions']) }}</small></a>
      @endforeach
    </div>
  </nav>

  {{-- ================= QUESTIONS ================= --}}
  <div class="wrap">
    <p class="status-line" id="faqStatus" role="status" aria-live="polite">{{ $totalQuestions }} questions across {{ count($categories) }} topics.</p>

    @foreach ($categories as $key => $cat)
      <section class="cat" id="cat-{{ $key }}" data-cat="{{ $key }}" aria-labelledby="h-{{ $key }}">
        <div class="cat-head">
          <h2 id="h-{{ $key }}">{{ $cat['label'] }}</h2>
          <p>{{ $cat['about'] }}</p>
          <p class="n"><span data-shown>{{ count($cat['questions']) }}</span> of {{ count($cat['questions']) }} shown</p>
        </div>

        <div class="qa">
          @foreach ($cat['questions'] as $item)
            <details data-text="{{ strtolower(strip_tags($item['q'] . ' ' . $item['a'])) }}">
              <summary><span class="q-text" data-original="{{ $item['q'] }}">{{ $item['q'] }}</span></summary>
              <div class="answer">{!! $item['a'] !!}</div>
            </details>
          @endforeach
        </div>
      </section>
    @endforeach

    <div class="empty" id="faqEmpty">
      <h2>No matching questions</h2>
      <p>Try a different word, or ask us directly. We usually reply within 24 working hours.</p>
      <a href="{{ route('contact') }}" class="btn">Contact the school</a>
    </div>
  </div>

  {{-- ================= CTA ================= --}}
  <section class="cta">
    <div class="wrap cta-grid">
      <div>
        <h2>Did not find your answer?</h2>
        <p>Our admissions office is one message away. Call, email, WhatsApp or use the contact form.</p>
      </div>
      <div class="actions">
        <a href="{{ route('contact') }}" class="btn gold">Contact us</a>
        <a href="{{ route('admissions') }}#apply" class="btn outline">Apply now</a>
      </div>
    </div>
  </section>

</div>
@endsection


@push('scripts')
<script>
(function () {
  'use strict';
  var page = document.getElementById('faq');
  if (!page) return;

  var search = document.getElementById('faqSearch');
  var status = document.getElementById('faqStatus');
  var empty  = document.getElementById('faqEmpty');
  var cats   = page.querySelectorAll('.cat');
  var chips  = page.querySelectorAll('.topics a');
  var total  = page.querySelectorAll('details').length;

  /* Keep the topic bar below the site header if that header stays on screen */
  function offset() {
    var header = document.querySelector('body header, body > nav');
    var stays = header && !page.contains(header) && /fixed|sticky/.test(getComputedStyle(header).position);
    page.style.setProperty('--fq-top', (stays ? header.offsetHeight : 0) + 'px');
  }
  window.addEventListener('resize', offset);
  offset();

  /* Put a highlight around the matched text in a question */
  function highlight(el, q) {
    var text = el.getAttribute('data-original');
    var i = q ? text.toLowerCase().indexOf(q) : -1;
    el.textContent = '';
    if (i < 0) { el.textContent = text; return; }
    el.appendChild(document.createTextNode(text.slice(0, i)));
    var m = document.createElement('mark');
    m.textContent = text.slice(i, i + q.length);
    el.appendChild(m);
    el.appendChild(document.createTextNode(text.slice(i + q.length)));
  }

  function filter() {
    var q = (search.value || '').trim().toLowerCase();
    var shown = 0, firstMatches = [];

    cats.forEach(function (cat) {
      var n = 0;
      cat.querySelectorAll('details').forEach(function (d) {
        var ok = !q || d.getAttribute('data-text').indexOf(q) > -1;
        d.hidden = !ok;
        highlight(d.querySelector('.q-text'), q);
        if (ok) { n++; shown++; if (q) firstMatches.push(d); }
      });
      cat.hidden = n === 0;
      cat.querySelector('[data-shown]').textContent = n;
      var chip = page.querySelector('.topics a[data-topic="' + cat.getAttribute('data-cat') + '"]');
      if (chip) { chip.querySelector('small').textContent = n; chip.classList.toggle('is-empty', n === 0); }
    });

    /* With a short list of matches, open them so the answer is already visible */
    page.querySelectorAll('details').forEach(function (d) { if (q) d.open = false; });
    if (q && firstMatches.length <= 3) firstMatches.forEach(function (d) { d.open = true; });

    empty.classList.toggle('is-on', shown === 0);
    status.innerHTML = q
      ? (shown === 0 ? 'No questions match <b>' + q.replace(/</g, '&lt;') + '</b>.' : '<b>' + shown + '</b> of ' + total + ' questions match <b>' + q.replace(/</g, '&lt;') + '</b>.')
      : total + ' questions across ' + cats.length + ' topics.';
  }

  search.addEventListener('input', filter);

  page.querySelectorAll('.quick button').forEach(function (b) {
    b.addEventListener('click', function () {
      search.value = b.getAttribute('data-q');
      filter();
      search.focus();
      var first = page.querySelector('.cat:not([hidden])');
      if (first) first.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  /* Highlight the current topic while scrolling */
  var queued = false;
  function spy() {
    queued = false;
    var line = window.innerHeight * 0.35, current = null;
    cats.forEach(function (cat) {
      if (!cat.hidden && cat.getBoundingClientRect().top <= line) current = cat.getAttribute('data-cat');
    });
    chips.forEach(function (c) {
      c.getAttribute('data-topic') === current ? c.setAttribute('aria-current', 'true') : c.removeAttribute('aria-current');
    });
  }
  window.addEventListener('scroll', function () {
    if (!queued) { queued = true; requestAnimationFrame(spy); }
  }, { passive: true });
  spy();

  /* Deep link: /faq?cat=fees */
  var wanted = new URLSearchParams(window.location.search).get('cat');
  if (wanted) {
    var target = document.getElementById('cat-' + wanted);
    if (target) setTimeout(function () { target.scrollIntoView({ block: 'start' }); }, 50);
  }

  /* Open every answer when printing */
  var reopen = [];
  window.addEventListener('beforeprint', function () {
    reopen = [];
    page.querySelectorAll('details').forEach(function (d) { if (!d.open) { reopen.push(d); d.open = true; } });
  });
  window.addEventListener('afterprint', function () {
    reopen.forEach(function (d) { d.open = false; });
  });
})();
</script>
@endpush