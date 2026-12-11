@extends('layouts.app')

@section('title', 'Video Resources — GWISS')
@section('meta_description', 'Curated video lessons, WAEC/NECO/JAMB walkthroughs and chapel recordings from God\'s Wisdom International Secondary School.')

@push('styles')
<style>
/* ============================================================
   Video Resources — GWISS
   Scoped under .vr-wrap so nothing leaks into the site layout.
   ============================================================ */
.vr-wrap{
    --navy:#0A1F44; --navy-d:#061530; --navy-l:#12306B;
    --gold:#C9A227; --gold-l:#E8C766; --gold-deep:#8B6B12;
    --ink:#12151C; --muted:#5B6678; --line:rgba(10,31,68,.10);
    --bg:#F5F6F9; --surface:#fff;
    background:var(--bg); color:var(--ink);
}
.vr-wrap *, .vr-wrap *::before, .vr-wrap *::after{ box-sizing:border-box; }
.vr-wrap a{ text-decoration:none; }
.vr-wrap .ic{ width:1em; height:1em; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; flex:none; }
.vr-wrap :focus-visible{ outline:3px solid rgba(201,162,39,.65); outline-offset:3px; border-radius:10px; }

/* ---------- Hero ---------- */
.vr-hero{
    position:relative; overflow:hidden; color:#fff;
    padding:clamp(64px,8vw,104px) 0 clamp(110px,12vw,150px);
    background:
        radial-gradient(900px 420px at 88% -10%, rgba(201,162,39,.30), transparent 60%),
        radial-gradient(760px 420px at -10% 115%, rgba(60,110,200,.38), transparent 60%),
        linear-gradient(135deg, var(--navy-d), var(--navy) 58%, var(--navy-l));
}
.vr-hero::before{
    content:''; position:absolute; inset:0; pointer-events:none;
    background-image:linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px);
    background-size:56px 56px;
    -webkit-mask-image:radial-gradient(ellipse at 72% 28%, #000, transparent 68%);
            mask-image:radial-gradient(ellipse at 72% 28%, #000, transparent 68%);
}
.vr-hero .container{ position:relative; }
.vr-eyebrow{
    display:inline-flex; align-items:center; gap:10px; padding:7px 14px 7px 10px; border-radius:999px;
    background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.18);
    font-size:.72rem; font-weight:800; letter-spacing:.18em; text-transform:uppercase; color:var(--gold-l);
}
.vr-eyebrow .ic{ font-size:1rem; }
.vr-hero h1{ margin:20px 0 0; color:#fff; font-size:clamp(2.4rem,5.2vw,4.2rem); line-height:1.04; max-width:16ch; }
.vr-hero h1 em{
    font-style:italic; font-weight:500;
    background:linear-gradient(135deg, var(--gold-l), var(--gold));
    -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent;
}
.vr-hero .lede{ margin:18px 0 0; max-width:58ch; color:#D5DDEC; font-size:1.02rem; line-height:1.7; }

.vr-hsearch{
    margin-top:30px; display:flex; align-items:center; gap:8px; max-width:640px; padding:7px 7px 7px 20px;
    border-radius:999px; background:rgba(255,255,255,.10); border:1px solid rgba(255,255,255,.24);
    -webkit-backdrop-filter:blur(12px); backdrop-filter:blur(12px);
    transition:border-color .2s, box-shadow .2s, background .2s;
}
.vr-hsearch:focus-within{ border-color:var(--gold-l); background:rgba(255,255,255,.14); box-shadow:0 0 0 4px rgba(232,199,102,.2); }
.vr-hsearch .ic{ font-size:1.15rem; color:#C7D0E2; }
.vr-hsearch input{ flex:1; min-width:0; background:transparent; border:0; color:#fff; font:inherit; font-size:1rem; padding:12px 4px; }
.vr-hsearch input::placeholder{ color:#B9C4DA; }
.vr-hsearch input:focus{ outline:none; }
.vr-hsearch input::-webkit-search-cancel-button{ -webkit-appearance:none; }
.vr-hsearch button{
    border:0; cursor:pointer; padding:12px 24px; border-radius:999px; font:inherit; font-size:.9rem; font-weight:800; color:var(--navy);
    background:linear-gradient(135deg, var(--gold-l), var(--gold)); transition:transform .2s, filter .2s;
}
.vr-hsearch button:hover{ transform:translateY(-1px); filter:brightness(1.05); }

.vr-stats{ display:flex; flex-wrap:wrap; gap:14px 36px; margin-top:34px; }
.vr-stat b{ display:block; font-size:1.7rem; line-height:1; color:#fff; font-weight:800; }
.vr-stat span{ display:block; margin-top:6px; font-size:.74rem; letter-spacing:.12em; text-transform:uppercase; color:#AEBBD4; font-weight:700; }

/* ---------- Featured ---------- */
.vr-featured{ position:relative; z-index:3; margin-top:calc(-1 * clamp(70px,8vw,96px)); }
.vr-feat{
    display:grid; grid-template-columns:1.25fr 1fr; background:var(--surface); color:inherit;
    border-radius:28px; overflow:hidden; border:1px solid var(--line);
    box-shadow:0 44px 90px -40px rgba(6,21,48,.55), 0 2px 6px rgba(6,21,48,.05);
    transition:transform .4s cubic-bezier(.22,.61,.36,1), box-shadow .4s;
}
.vr-feat:hover{ transform:translateY(-4px); box-shadow:0 56px 100px -40px rgba(6,21,48,.6), 0 2px 6px rgba(6,21,48,.05); }
.vr-feat .media{ position:relative; min-height:300px; background:linear-gradient(135deg, var(--navy-d), var(--navy-l)); overflow:hidden; }
.vr-feat .media img{ position:absolute; inset:0; width:100%; height:100%; object-fit:cover; transition:transform 1s cubic-bezier(.22,.61,.36,1); }
.vr-feat:hover .media img{ transform:scale(1.05); }
.vr-feat .media::after{ content:''; position:absolute; inset:0; background:linear-gradient(180deg, rgba(6,21,48,0) 45%, rgba(6,21,48,.55)); }
.vr-feat .badge{
    position:absolute; top:18px; left:18px; z-index:2; display:inline-flex; align-items:center; gap:6px; padding:7px 12px; border-radius:999px;
    background:rgba(6,21,48,.72); -webkit-backdrop-filter:blur(8px); backdrop-filter:blur(8px);
    color:var(--gold-l); font-size:.7rem; font-weight:800; letter-spacing:.14em; text-transform:uppercase;
}
.vr-play{
    position:absolute; z-index:2; left:50%; top:50%; transform:translate(-50%,-50%);
    width:78px; height:78px; border-radius:50%; display:grid; place-items:center; font-size:1.7rem; color:var(--navy);
    background:linear-gradient(135deg, var(--gold-l), var(--gold)); box-shadow:0 0 0 10px rgba(232,199,102,.28), 0 16px 40px rgba(0,0,0,.35);
    transition:transform .3s;
}
.vr-feat:hover .vr-play{ transform:translate(-50%,-50%) scale(1.08); }
.vr-play .ic{ fill:currentColor; stroke:none; margin-left:4px; }
.vr-feat .body{ padding:clamp(26px,3.6vw,48px); display:flex; flex-direction:column; justify-content:center; gap:14px; }
.vr-feat .kicker{ font-size:.72rem; font-weight:800; letter-spacing:.16em; text-transform:uppercase; color:var(--gold-deep); }
.vr-feat h2{ margin:0; color:var(--navy); font-size:clamp(1.5rem,2.6vw,2.2rem); line-height:1.15; }
.vr-feat p{ margin:0; color:var(--muted); font-size:.98rem; line-height:1.7; }
.vr-meta-row{ display:flex; flex-wrap:wrap; gap:8px 18px; font-size:.82rem; color:var(--muted); font-weight:600; }
.vr-meta-row span{ display:inline-flex; align-items:center; gap:6px; }
.vr-cta{
    align-self:flex-start; margin-top:6px; display:inline-flex; align-items:center; gap:10px; padding:13px 22px; border-radius:999px;
    background:var(--navy); color:#fff; font-weight:800; font-size:.9rem; transition:background .2s, gap .2s;
}
.vr-feat:hover .vr-cta{ background:var(--navy-l); gap:14px; }
@media (max-width:900px){ .vr-feat{ grid-template-columns:1fr; } .vr-feat .media{ min-height:0; aspect-ratio:16/9; } }

/* ---------- Filters ---------- */
.vr-main{ padding:clamp(36px,5vw,56px) 0 clamp(70px,9vw,120px); }
.vr-bar{ display:flex; flex-direction:column; gap:16px; margin-bottom:28px; }
/* To keep the bar pinned under a sticky site header, set --vr-sticky-top (e.g. 76px) and uncomment:
.vr-bar{ position:sticky; top:var(--vr-sticky-top,76px); z-index:10; padding:12px 0; background:linear-gradient(var(--bg) 80%, transparent); } */
.vr-chips{
    display:flex; gap:8px; overflow-x:auto; padding:2px 2px 8px; margin:0 -2px; scrollbar-width:none;
    -webkit-mask-image:linear-gradient(90deg, #000 90%, transparent); mask-image:linear-gradient(90deg, #000 90%, transparent);
}
.vr-chips::-webkit-scrollbar{ display:none; }
.vr-chip{
    flex:none; display:inline-flex; align-items:center; padding:10px 18px; border-radius:999px; background:var(--surface);
    border:1.5px solid var(--line); color:var(--navy); font-size:.85rem; font-weight:700; white-space:nowrap;
    transition:border-color .2s, background .2s, color .2s, transform .2s;
}
.vr-chip:hover{ border-color:var(--gold); color:var(--gold-deep); transform:translateY(-1px); }
.vr-chip.is-active{ background:var(--navy); border-color:var(--navy); color:#fff; box-shadow:0 8px 20px -10px rgba(10,31,68,.7); }
@media (min-width:900px){ .vr-chips{ flex-wrap:wrap; overflow:visible; -webkit-mask-image:none; mask-image:none; } }

.vr-summary{ display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; color:var(--muted); font-size:.9rem; }
.vr-summary strong{ color:var(--navy); }
.vr-clear{ display:inline-flex; align-items:center; gap:6px; padding:7px 14px; border-radius:999px; background:rgba(155,14,22,.08); color:#9B0E16; font-weight:700; font-size:.82rem; }
.vr-clear:hover{ background:rgba(155,14,22,.14); }

/* ---------- Grid + cards ---------- */
.vr-grid{ display:grid; grid-template-columns:repeat(auto-fill, minmax(290px, 1fr)); gap:clamp(18px,2.4vw,28px); }
.vr-card{
    display:flex; flex-direction:column; color:inherit; background:var(--surface); border-radius:22px; overflow:hidden;
    border:1px solid var(--line); box-shadow:0 2px 6px rgba(10,31,68,.04);
    transition:transform .35s cubic-bezier(.22,.61,.36,1), box-shadow .35s, border-color .35s;
    animation:vr-rise .6s cubic-bezier(.22,.61,.36,1) both; animation-delay:calc(var(--i, 0) * 55ms);
}
.vr-card:hover{ transform:translateY(-6px); border-color:rgba(201,162,39,.45); box-shadow:0 30px 56px -26px rgba(10,31,68,.38); }
.vr-thumb{ position:relative; aspect-ratio:16/9; overflow:hidden; background:linear-gradient(135deg, var(--navy-d), var(--navy-l)); }
.vr-thumb img{ position:absolute; inset:0; width:100%; height:100%; object-fit:cover; transition:transform .9s cubic-bezier(.22,.61,.36,1); }
.vr-card:hover .vr-thumb img{ transform:scale(1.07); }
.vr-thumb::after{ content:''; position:absolute; inset:0; background:linear-gradient(180deg, rgba(6,21,48,.25), rgba(6,21,48,0) 35%, rgba(6,21,48,.5)); opacity:.85; transition:opacity .3s; }
.vr-pill{
    position:absolute; z-index:2; padding:5px 10px; border-radius:999px; font-size:.68rem; font-weight:800; letter-spacing:.06em;
    -webkit-backdrop-filter:blur(8px); backdrop-filter:blur(8px);
}
.vr-pill.cat{ top:12px; left:12px; background:rgba(255,255,255,.92); color:var(--navy); text-transform:uppercase; letter-spacing:.1em; }
.vr-pill.dur{ bottom:12px; right:12px; background:rgba(6,21,48,.78); color:#fff; display:inline-flex; align-items:center; gap:5px; }
.vr-thumb .vr-hover-play{
    position:absolute; z-index:2; inset:0; display:grid; place-items:center; opacity:0; transform:scale(.9); transition:opacity .3s, transform .3s;
}
.vr-hover-play span{
    width:58px; height:58px; border-radius:50%; display:grid; place-items:center; font-size:1.3rem; color:var(--navy);
    background:linear-gradient(135deg, var(--gold-l), var(--gold)); box-shadow:0 0 0 7px rgba(232,199,102,.3);
}
.vr-hover-play .ic{ fill:currentColor; stroke:none; margin-left:3px; }
.vr-card:hover .vr-hover-play{ opacity:1; transform:scale(1); }
@media (hover:none){ .vr-hover-play{ display:none; } }

.vr-card .body{ display:flex; flex-direction:column; gap:10px; flex:1; padding:18px 20px 20px; }
.vr-card .kicker{ font-size:.7rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; color:var(--gold-deep); }
.vr-card h3{
    margin:0; font-family:inherit; font-size:1.06rem; font-weight:700; line-height:1.38; color:var(--navy);
    display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
}
.vr-card p{
    margin:0; flex:1; font-size:.88rem; line-height:1.6; color:var(--muted);
    display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;
}
.vr-card .foot{ display:flex; align-items:center; justify-content:space-between; gap:10px; margin-top:4px; padding-top:14px; border-top:1px solid var(--line); font-size:.78rem; color:var(--muted); font-weight:600; }
.vr-card .foot span{ display:inline-flex; align-items:center; gap:6px; }
.vr-card .foot .go{ color:var(--navy); transition:transform .25s; }
.vr-card:hover .foot .go{ transform:translateX(4px); color:var(--gold-deep); }

@keyframes vr-rise{ from{ opacity:0; transform:translateY(16px); } to{ opacity:1; transform:none; } }

/* ---------- Empty + pagination ---------- */
.vr-empty{
    text-align:center; padding:clamp(48px,7vw,90px) 24px; border-radius:24px; background:var(--surface);
    border:1.5px dashed rgba(10,31,68,.2); color:var(--muted);
}
.vr-empty .ring{ width:72px; height:72px; margin:0 auto 18px; border-radius:50%; display:grid; place-items:center; font-size:1.8rem; color:var(--gold-deep); background:rgba(201,162,39,.14); }
.vr-empty h3{ margin:0 0 8px; color:var(--navy); }
.vr-empty p{ margin:0 auto; max-width:46ch; line-height:1.65; }
.vr-empty .vr-cta{ margin-top:20px; }
.vr-pagination{ margin-top:clamp(36px,5vw,60px); display:flex; justify-content:center; }

@media (prefers-reduced-motion: reduce){
    .vr-wrap *, .vr-wrap *::before, .vr-wrap *::after{ animation:none !important; transition:none !important; }
}
</style>
@endpush

@section('content')
@php
    $hasFilters   = request()->filled('q') || request()->filled('category');
    $showFeatured = $featured && ! $hasFilters && (! method_exists($videos, 'currentPage') || $videos->currentPage() === 1);
@endphp

{{-- Icon sprite --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="vr-play" viewBox="0 0 24 24"><path d="M7 4.5v15a1 1 0 001.5.86l12-7.5a1 1 0 000-1.72l-12-7.5A1 1 0 007 4.5z"/></symbol>
    <symbol id="vr-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></symbol>
    <symbol id="vr-eye" viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="vr-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    <symbol id="vr-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
    <symbol id="vr-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></symbol>
    <symbol id="vr-star" viewBox="0 0 24 24"><path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9L12 3z"/></symbol>
    <symbol id="vr-film" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 4v16M17 4v16M3 9h4M3 15h4M17 9h4M17 15h4"/></symbol>
</svg>

<div class="vr-wrap">

    {{-- HERO --}}
    <section class="vr-hero">
        <div class="container">
            <span class="vr-eyebrow"><svg class="ic"><use href="#vr-film"/></svg> Video Library</span>
            <h1>Learn. Replay. <em>Master.</em></h1>
            <p class="lede">Curated video lessons, exam walkthroughs and campus moments, reviewed and approved by our faculty. Watch anytime, on any device.</p>

            <form class="vr-hsearch" method="GET" action="{{ route('video-resources.index') }}" role="search">
                @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                <svg class="ic" aria-hidden="true"><use href="#vr-search"/></svg>
                <label for="vr-q" class="sr-only" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Search videos</label>
                <input id="vr-q" type="search" name="q" value="{{ request('q') }}" placeholder="Search by title, subject or exam…" autocomplete="off">
                <button type="submit">Search</button>
            </form>

            <div class="vr-stats">
                <div class="vr-stat"><b>{{ number_format($videos->total()) }}</b><span>{{ $hasFilters ? 'Matching videos' : 'Videos' }}</span></div>
                <div class="vr-stat"><b>{{ number_format(count($categories)) }}</b><span>Categories</span></div>
                <div class="vr-stat"><b>Free</b><span>For all students</span></div>
            </div>
        </div>
    </section>

    {{-- FEATURED --}}
    @if($showFeatured)
        <section class="container vr-featured" aria-label="Featured video">
            <a href="{{ route('video-resources.show', $featured) }}" class="vr-feat">
                <div class="media">
                    <img src="{{ $featured->thumbnail_url }}" alt="" loading="eager" onerror="this.remove()">
                    <span class="badge"><svg class="ic"><use href="#vr-star"/></svg> Featured</span>
                    <span class="vr-play" aria-hidden="true"><svg class="ic"><use href="#vr-play"/></svg></span>
                </div>
                <div class="body">
                    <span class="kicker">{{ $featured->category }}@if($featured->level) · {{ $featured->level }}@endif</span>
                    <h2>{{ $featured->title }}</h2>
                    <p>{{ \Illuminate\Support\Str::limit($featured->description, 190) }}</p>
                    <div class="vr-meta-row">
                        <span><svg class="ic"><use href="#vr-eye"/></svg> {{ number_format($featured->views) }} views</span>
                        @if($featured->duration)<span><svg class="ic"><use href="#vr-clock"/></svg> {{ $featured->duration }}</span>@endif
                    </div>
                    <span class="vr-cta">Watch now <svg class="ic"><use href="#vr-arrow"/></svg></span>
                </div>
            </a>
        </section>
    @endif

    <div class="container vr-main">

        {{-- FILTERS --}}
        <div class="vr-bar">
            <nav class="vr-chips" aria-label="Filter by category">
                <a href="{{ route('video-resources.index', array_filter(['q' => request('q')])) }}"
                   class="vr-chip {{ ! request('category') ? 'is-active' : '' }}" @if(! request('category')) aria-current="true" @endif>All</a>
                @foreach($categories as $cat)
                    <a href="{{ route('video-resources.index', array_filter(['category' => $cat, 'q' => request('q')])) }}"
                       class="vr-chip {{ request('category') === $cat ? 'is-active' : '' }}" @if(request('category') === $cat) aria-current="true" @endif>{{ $cat }}</a>
                @endforeach
            </nav>

            <div class="vr-summary" aria-live="polite">
                <span>
                    @if($videos->total() > 0)
                        Showing <strong>{{ $videos->firstItem() }}–{{ $videos->lastItem() }}</strong> of <strong>{{ number_format($videos->total()) }}</strong>
                        {{ \Illuminate\Support\Str::plural('video', $videos->total()) }}
                        @if(request('category')) in <strong>{{ request('category') }}</strong>@endif
                        @if(request('q')) for “<strong>{{ request('q') }}</strong>”@endif
                    @else
                        No videos match your filters
                    @endif
                </span>
                @if($hasFilters)
                    <a href="{{ route('video-resources.index') }}" class="vr-clear"><svg class="ic"><use href="#vr-x"/></svg> Clear filters</a>
                @endif
            </div>
        </div>

        {{-- GRID --}}
        @if($videos->count())
            <div class="vr-grid">
                @foreach($videos as $video)
                    <a href="{{ route('video-resources.show', $video) }}" class="vr-card" style="--i:{{ $loop->index }}">
                        <div class="vr-thumb">
                            <img src="{{ $video->thumbnail_url }}" alt="" loading="lazy" onerror="this.remove()">
                            <span class="vr-pill cat">{{ $video->category }}</span>
                            @if($video->duration)
                                <span class="vr-pill dur"><svg class="ic"><use href="#vr-clock"/></svg>{{ $video->duration }}</span>
                            @endif
                            <div class="vr-hover-play" aria-hidden="true"><span><svg class="ic"><use href="#vr-play"/></svg></span></div>
                        </div>
                        <div class="body">
                            @if($video->level)<span class="kicker">{{ $video->level }}</span>@endif
                            <h3>{{ $video->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($video->description, 140) }}</p>
                            <div class="foot">
                                <span><svg class="ic"><use href="#vr-eye"/></svg>{{ number_format($video->views) }}</span>
                                <span>{{ $video->published_at?->diffForHumans() }}</span>
                                <svg class="ic go" aria-hidden="true"><use href="#vr-arrow"/></svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="vr-pagination">{{ $videos->withQueryString()->links() }}</div>
        @else
            <div class="vr-empty">
                <div class="ring"><svg class="ic"><use href="#vr-film"/></svg></div>
                @if($hasFilters)
                    <h3>Nothing matched your search</h3>
                    <p>Try a different keyword or category, or clear the filters to see every approved video.</p>
                    <a href="{{ route('video-resources.index') }}" class="vr-cta">Clear filters <svg class="ic"><use href="#vr-arrow"/></svg></a>
                @else
                    <h3>No videos yet</h3>
                    <p>Approved videos will appear here. Check back soon, our faculty is always recording new lessons.</p>
                @endif
            </div>
        @endif

    </div>
</div>
@endsection