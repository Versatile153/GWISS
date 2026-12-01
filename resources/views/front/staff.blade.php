@extends('layouts.app')

@section('title', 'Our Staff — God\'s Wisdom International Secondary School')
@section('meta_description', 'Meet the dedicated team behind GWISS — leadership, teaching faculty and support staff at God\'s Wisdom International Secondary School, Ozubulu, Anambra State.')
@section('og_title', 'Our Staff — GWISS')
@section('og_description', 'Experienced educators, mentors and support staff committed to academic excellence and moral formation at GWISS.')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,500;9..144,700&display=swap" rel="stylesheet">
<style>
.staff-page{
  --navy:#0B1F4B; --navy-2:#13306F; --ink:#0A1226; --gold:#E0B43A; --gold-soft:#FBF1CF; --gold-dk:#7A5B08;
  --paper:#F5F6FA; --white:#fff; --muted:#5A6479; --line:#E1E5EF; --ok:#1F7A5C;
  --head:'Fraunces',Georgia,serif; --body:'DM Sans',system-ui,sans-serif;
  --r-lg:28px; --r-md:16px; --r-sm:10px;
  font-family:var(--body); color:var(--ink); background:var(--paper); line-height:1.65;
  -webkit-font-smoothing:antialiased; overflow-x:clip;
}
.staff-page *{box-sizing:border-box}
.staff-page h1,.staff-page h2,.staff-page h3{font-family:var(--head);font-weight:700;line-height:1.1;letter-spacing:-.02em;margin:0;text-wrap:balance}
.staff-page p{margin:0}
.staff-page a{color:inherit;text-decoration:none}
.staff-page :focus-visible{outline:3px solid var(--gold);outline-offset:3px;border-radius:6px}
.wrap{width:min(1180px,92%);margin-inline:auto}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:0 24px;border-radius:999px;font-weight:700;font-size:.92rem;border:1.5px solid transparent;cursor:pointer;transition:background .2s,transform .2s,border-color .2s}
.btn-gold{background:var(--gold);color:var(--ink)} .btn-gold:hover{background:#ECC456;transform:translateY(-2px)}
.btn-ghost{border-color:rgba(255,255,255,.35);color:#fff} .btn-ghost:hover{border-color:var(--gold);color:var(--gold)}

/* Hero */
.hero{background:var(--navy);color:#fff;padding:clamp(56px,8vw,100px) 0 clamp(112px,12vw,150px);position:relative;overflow:hidden}
.hero::after{content:'';position:absolute;width:620px;height:620px;right:-180px;top:-240px;border-radius:50%;background:radial-gradient(circle,rgba(224,180,58,.28),transparent 68%)}
.hero .wrap{position:relative;z-index:1}
.crumb{display:flex;gap:8px;font-size:.86rem;color:#9AA6C2;margin-bottom:28px}
.crumb a{color:var(--gold)} .crumb a:hover{text-decoration:underline}
.hero h1{font-size:clamp(2.5rem,6vw,4.7rem);font-weight:500;max-width:15ch}
.hero h1 em{font-style:italic;color:var(--gold)}
.hero p{margin:22px 0 30px;max-width:52ch;color:#C9D3EA;font-size:1.08rem}
.hero-cta{display:flex;gap:12px;flex-wrap:wrap}

/* Stats overlap */
.stats{position:relative;z-index:3;margin-top:-64px}
.stats .wrap{display:grid;grid-template-columns:repeat(4,1fr);background:var(--white);border:1px solid var(--line);border-radius:var(--r-lg);box-shadow:0 24px 50px -28px rgba(11,31,75,.35);overflow:hidden}
.stats div{padding:26px 20px;text-align:center;border-right:1px solid var(--line)}
.stats div:last-child{border:0}
.stats b{display:block;font:700 clamp(1.9rem,4vw,2.7rem) var(--head);color:var(--navy);line-height:1}
.stats span{font-size:.88rem;color:var(--muted)}
@media(max-width:640px){.stats .wrap{grid-template-columns:repeat(2,1fr)}.stats div:nth-child(2){border-right:0}.stats div:nth-child(-n+2){border-bottom:1px solid var(--line)}}

/* Directory */
.dir{padding:clamp(64px,9vw,104px) 0}
.dir-head{display:flex;justify-content:space-between;align-items:end;gap:20px;flex-wrap:wrap;margin-bottom:32px}
.dir-head h2{font-size:clamp(1.9rem,4vw,2.9rem);max-width:18ch}
.dir-head p{color:var(--muted);max-width:46ch;margin-top:10px}
.tools{display:flex;gap:14px;flex-wrap:wrap;align-items:center;margin-bottom:28px}
.search{flex:1 1 280px;max-width:420px;position:relative}
.search svg{position:absolute;left:18px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--muted);pointer-events:none}
.search input{width:100%;min-height:48px;padding:0 18px 0 46px;border-radius:999px;border:1.5px solid var(--line);background:var(--white);font:inherit}
.search input:focus{outline:none;border-color:var(--navy);box-shadow:0 0 0 4px rgba(11,31,75,.1)}
.chips{display:flex;gap:8px;flex-wrap:wrap;flex:1}
.chip{padding:9px 16px;border-radius:999px;border:1px solid var(--line);background:var(--white);font:500 .88rem var(--body);color:var(--muted);cursor:pointer;transition:all .2s}
.chip:hover{border-color:var(--navy);color:var(--navy)}
.chip.on{background:var(--navy);border-color:var(--navy);color:#fff}
.count{font-size:.9rem;color:var(--muted);white-space:nowrap}
.count b{color:var(--ink)}

/* Carousel (scroll-snap) */
.car{position:relative}
.rail{display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding:6px 2px 10px;scroll-behavior:smooth}
.rail::-webkit-scrollbar{display:none}
.slide{flex:0 0 calc((100% - 40px)/3);scroll-snap-align:start;min-width:0}
@media(max-width:1024px){.slide{flex-basis:calc((100% - 20px)/2)}}
@media(max-width:640px){.slide{flex-basis:86%}}
.car-foot{display:flex;align-items:center;gap:20px;margin-top:22px}
.prog{flex:1;height:4px;border-radius:99px;background:var(--line);overflow:hidden}
.prog i{display:block;height:100%;width:30%;background:var(--navy);border-radius:99px;transition:margin .15s}
.arrows{display:flex;gap:8px}
.arrows button{width:48px;height:48px;border-radius:50%;border:1.5px solid var(--line);background:var(--white);color:var(--navy);cursor:pointer;display:grid;place-items:center;transition:all .2s}
.arrows button:hover:not(:disabled){background:var(--navy);color:#fff;border-color:var(--navy)}
.arrows button:disabled{opacity:.35;cursor:not-allowed}
.arrows svg{width:20px;height:20px}

/* Card */
.card{height:100%;background:var(--white);border:1px solid var(--line);border-radius:var(--r-lg);overflow:hidden;display:flex;flex-direction:column;transition:border-color .2s,box-shadow .2s}
.card:hover{border-color:var(--navy);box-shadow:0 20px 40px -26px rgba(11,31,75,.4)}
.photo{position:relative;aspect-ratio:4/4.4;background:linear-gradient(135deg,var(--navy),var(--navy-2));display:grid;place-items:center;overflow:hidden}
.photo img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .6s}
.card:hover .photo img{transform:scale(1.04)}
.initials{font:700 3.6rem var(--head);color:var(--gold)}
.live{position:absolute;top:14px;left:14px;z-index:2;display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:999px;background:rgba(255,255,255,.92);color:var(--ok);font-size:.78rem;font-weight:700}
.live::before{content:'';width:7px;height:7px;border-radius:50%;background:var(--ok)}
.body{padding:22px;display:flex;flex-direction:column;flex:1}
.role{font-size:.86rem;font-weight:700;color:var(--gold-dk);margin-bottom:4px}
.body h3{font-size:1.35rem;color:var(--navy);margin-bottom:10px}
.dept{align-self:flex-start;padding:3px 12px;border-radius:999px;background:var(--gold-soft);color:var(--gold-dk);font-size:.8rem;font-weight:500;margin-bottom:12px}
.qual{display:flex;gap:8px;align-items:center;font-size:.86rem;color:var(--muted);margin-bottom:10px}
.qual svg{width:15px;height:15px;flex-shrink:0;color:var(--gold-dk)}
.bio{font-size:.9rem;color:var(--muted);display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:18px}
.contact{display:flex;align-items:center;gap:8px;margin-top:auto;padding-top:16px;border-top:1px solid var(--line)}
.contact a{width:40px;height:40px;border-radius:50%;border:1px solid var(--line);display:grid;place-items:center;color:var(--navy);transition:all .2s}
.contact a:hover{background:var(--navy);color:#fff;border-color:var(--navy)}
.contact svg{width:17px;height:17px}
.contact small{margin-left:auto;font-size:.8rem;color:var(--muted)}
.empty,.none{width:100%;text-align:center;padding:64px 20px;color:var(--muted)}
.empty h3{color:var(--navy);margin-bottom:6px}
.none{display:none}.none.show{display:block}

/* CTA */
.cta{background:var(--navy);color:#fff;text-align:center;padding:clamp(64px,9vw,104px) 0}
.cta h2{font-size:clamp(2rem,4.5vw,3.3rem);max-width:16ch;margin:0 auto 16px;font-weight:500}
.cta h2 em{font-style:italic;color:var(--gold)}
.cta p{color:#C9D3EA;max-width:52ch;margin:0 auto 28px}
.cta .hero-cta{justify-content:center}

.staff-page .rv{opacity:0;transform:translateY(16px);transition:opacity .7s,transform .7s}
.staff-page .rv.in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){.staff-page *{transition-duration:.01ms!important;scroll-behavior:auto!important}.staff-page .rv{opacity:1;transform:none}}
</style>
@endpush

@section('content')
<div class="staff-page" id="staff">

  <header class="hero">
    <div class="wrap">
      <nav class="crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span>/</span><span>Our staff</span></nav>
      <h1>Dedicated educators, <em>committed mentors.</em></h1>
      <p>At GWISS, teaching is a calling. Meet the leadership, faculty and support staff who help your child grow academically, morally and personally.</p>
      <div class="hero-cta">
        <a href="#directory" class="btn btn-gold">Meet the team</a>
        <a href="{{ route('contact') }}" class="btn btn-ghost">Get in touch</a>
      </div>
    </div>
  </header>

  <div class="stats">
    <div class="wrap">
      <div><b>{{ $totals['total'] }}</b><span>Staff members</span></div>
      <div><b>{{ $totals['departments'] }}</b><span>Departments</span></div>
      <div><b>{{ $totals['leadership'] }}</b><span>Leadership</span></div>
      <div><b>1:15</b><span>Teacher to student ratio</span></div>
    </div>
  </div>

  <section class="dir" id="directory" style="scroll-margin-top:24px">
    <div class="wrap">
      <div class="dir-head rv">
        <div>
          <h2>The people behind GWISS</h2>
          <p>From leadership to the classroom to the teams that keep the school running, every member of staff plays a part in your child's journey.</p>
        </div>
        <span class="count"><b id="visibleCount">{{ $totals['total'] }}</b> of {{ $totals['total'] }} {{ Str::plural('staff member', $totals['total']) }}</span>
      </div>

      <div class="tools rv">
        <label class="search">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <input type="search" id="staffSearch" placeholder="Search by name, role or subject" aria-label="Search staff">
        </label>
        <div class="chips" id="deptChips" role="group" aria-label="Filter by department">
          <button type="button" class="chip on" data-dept="">All</button>
          @foreach($departments as $dept)
            <button type="button" class="chip" data-dept="{{ strtolower($dept) }}">{{ $dept }}</button>
          @endforeach
        </div>
      </div>

      <div class="car rv" id="staffCarousel">
        <div class="rail" id="rail" tabindex="0" aria-label="Staff members">
          @forelse($staff as $member)
            @php
              $fullName   = $member->full_name ?: ($member->user->name ?? 'Staff Member');
              $position   = $member->position ?: 'Staff Member';
              $department = $member->department ?: 'General';
              $photoUrl   = $member->profile_photo_url;
              $firstName  = $member->first_name ?: ($member->user->name ?? '');
              $lastName   = $member->last_name ?: '';
              $initials   = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1)) ?: '?';
              $bio        = $member->bio ?: 'A dedicated member of the GWISS team, committed to helping every student reach their full potential.';
              $status     = $member->user->status ?? 'active';
              $email      = $member->user->email ?? null;
              $phone      = $member->user->phone ?? $member->emergency_contact_phone ?? null;
              $searchText = strtolower($fullName.' '.$position.' '.$department.' '.($member->qualification ?? '').' '.($email ?? ''));
            @endphp
            <div class="slide" data-search="{{ $searchText }}" data-department="{{ strtolower($department) }}">
              <article class="card">
                <div class="photo">
                  @if($photoUrl)
                    <img src="{{ $photoUrl }}" alt="{{ $fullName }}" loading="lazy">
                  @else
                    <span class="initials" aria-hidden="true">{{ $initials }}</span>
                  @endif
                  @if($status === 'active')<span class="live">Active</span>@endif
                </div>
                <div class="body">
                  <div class="role">{{ $position }}</div>
                  <h3>{{ $fullName }}</h3>
                  <span class="dept">{{ $department }}</span>
                  @if(!empty($member->qualification))
                    <div class="qual">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                      <span>{{ $member->qualification }}</span>
                    </div>
                  @endif
                  <p class="bio">{{ $bio }}</p>
                  <div class="contact">
                    @if($email)
                      <a href="mailto:{{ $email }}" aria-label="Email {{ $fullName }}" title="{{ $email }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                      </a>
                    @endif
                    @if($phone)
                      <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" aria-label="Call {{ $fullName }}" title="{{ $phone }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                      </a>
                    @endif
                    @if($member->staff_number)<small>{{ $member->staff_number }}</small>@endif
                  </div>
                </div>
              </article>
            </div>
          @empty
            <div class="empty">
              <h3>No staff members yet</h3>
              <p>Staff profiles will appear here once they are added.</p>
            </div>
          @endforelse
        </div>

        <div class="none" id="noResults">No staff match your search. Try a different name or department.</div>

        @if($staff->count() > 3)
          <div class="car-foot" id="carFoot">
            <div class="prog" aria-hidden="true"><i id="progBar"></i></div>
            <div class="arrows">
              <button type="button" id="carouselPrev" aria-label="Previous staff"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg></button>
              <button type="button" id="carouselNext" aria-label="Next staff"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></button>
            </div>
          </div>
        @endif
      </div>
    </div>
  </section>

  <section class="cta">
    <div class="wrap rv">
      <h2>Come and see <em>GWISS in person.</em></h2>
      <p>The best way to understand our community is to visit. Book a campus tour, or ask us anything about our staff, curriculum or boarding programme.</p>
      <div class="hero-cta">
        <a href="{{ route('contact') }}" class="btn btn-gold">Book a tour</a>
        <a href="{{ route('admissions') }}#apply" class="btn btn-ghost">Apply for admission</a>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
(function(){
  'use strict';
  const rail=document.getElementById('rail');
  if(!rail) return;
  const slides=[...rail.querySelectorAll('.slide')];
  const prev=document.getElementById('carouselPrev'), next=document.getElementById('carouselNext');
  const foot=document.getElementById('carFoot'), bar=document.getElementById('progBar');
  const search=document.getElementById('staffSearch'), chips=[...document.querySelectorAll('#deptChips .chip')];
  const none=document.getElementById('noResults'), count=document.getElementById('visibleCount');
  let dept='';

  function step(){ const s=slides.find(x=>x.style.display!=='none'); return s ? s.getBoundingClientRect().width+20 : 0; }
  function sync(){
    const max=rail.scrollWidth-rail.clientWidth;
    const scrollable=max>4;
    if(foot) foot.style.display=scrollable?'':'none';
    if(prev) prev.disabled=rail.scrollLeft<=4;
    if(next) next.disabled=rail.scrollLeft>=max-4;
    if(bar && scrollable){
      const w=rail.clientWidth/rail.scrollWidth*100;
      bar.style.width=w+'%';
      bar.style.marginLeft=(rail.scrollLeft/max)*(100-w)+'%';
    }
  }
  prev&&prev.addEventListener('click',()=>rail.scrollBy({left:-step()}));
  next&&next.addEventListener('click',()=>rail.scrollBy({left:step()}));
  rail.addEventListener('scroll',()=>requestAnimationFrame(sync),{passive:true});
  rail.addEventListener('keydown',e=>{
    if(e.key==='ArrowRight'){e.preventDefault();rail.scrollBy({left:step()})}
    if(e.key==='ArrowLeft'){e.preventDefault();rail.scrollBy({left:-step()})}
  });
  window.addEventListener('resize',sync);

  function filter(){
    const q=(search&&search.value||'').toLowerCase().trim(); let n=0;
    slides.forEach(s=>{
      const ok=(!q||(s.dataset.search||'').includes(q))&&(!dept||s.dataset.department===dept);
      s.style.display=ok?'':'none'; if(ok)n++;
    });
    if(count) count.textContent=n;
    if(none) none.classList.toggle('show',n===0&&slides.length>0);
    rail.scrollTo({left:0,behavior:'auto'}); sync();
  }
  search&&search.addEventListener('input',filter);
  chips.forEach(c=>c.addEventListener('click',()=>{
    chips.forEach(x=>x.classList.toggle('on',x===c)); dept=c.dataset.dept; filter();
  }));

  const rv=document.querySelectorAll('.staff-page .rv');
  if('IntersectionObserver' in window){
    const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}}),{threshold:.08});
    rv.forEach(el=>io.observe(el));
  } else rv.forEach(el=>el.classList.add('in'));

  sync(); window.addEventListener('load',sync);
})();
</script>
@endpush