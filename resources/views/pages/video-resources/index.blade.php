@extends('layouts.app')

@section('title', 'Video Resources — GWISS')
@section('meta_description', 'Curated video lessons, WAEC/NECO/JAMB walkthroughs and chapel recordings from God\'s Wisdom International Secondary School.')

@push('styles')
<style>
.vr-wrap{ --navy:#0A1F44; --gold:#C9A227; --gold-l:#E8C766; --ink:#1C1C1E; --muted:#4A5568; --line:rgba(10,31,68,.09); }
.vr-hero{ background:linear-gradient(120deg, rgba(6,21,48,.96), rgba(10,31,68,.85)), url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1920&q=80') center/cover; color:#fff; padding: clamp(70px,9vw,110px) 0 clamp(50px,7vw,80px); position:relative; overflow:hidden; }
.vr-hero::after{ content:'VIDEO'; position:absolute; right:-30px; bottom:-50px; font-family:'Cormorant Garamond',serif; font-size:clamp(8rem,22vw,20rem); font-weight:800; color:#fff; opacity:.05; line-height:1; }
.vr-hero .eyebrow{ display:inline-flex; align-items:center; gap:10px; font-size:.74rem; font-weight:800; letter-spacing:.22em; text-transform:uppercase; color:var(--gold-l); margin-bottom:16px; }
.vr-hero .eyebrow::before{ content:''; width:28px; height:2px; background:var(--gold); }
.vr-hero h1{ color:#fff; font-size:clamp(2.2rem,4.6vw,3.8rem); max-width:20ch; line-height:1.05; }
.vr-hero h1 em{ font-style:italic; font-weight:500; background:linear-gradient(135deg,var(--gold-l),var(--gold)); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; }
.vr-hero p{ margin-top:18px; max-width:60ch; color:#dde4f0; }

.vr-featured{ margin-top: -40px; position:relative; z-index:3; }
.vr-featured-card{ display:grid; grid-template-columns: 1.1fr .9fr; gap:0; background:#fff; border-radius:24px; overflow:hidden; box-shadow:0 40px 80px -30px rgba(10,31,68,.35); border:1px solid var(--line); }
.vr-featured-card .media{ position:relative; aspect-ratio:16/9; background:#03060F; }
.vr-featured-card .media img{ width:100%; height:100%; object-fit:cover; }
.vr-featured-card .media .play-badge{ position:absolute; inset:0; display:grid; place-items:center; }
.vr-featured-card .media .play-badge span{ width:72px; height:72px; border-radius:50%; background:rgba(212,175,55,.95); color:var(--navy); display:grid; place-items:center; font-size:1.6rem; box-shadow:0 0 0 8px rgba(212,175,55,.25); }
.vr-featured-card .body{ padding: clamp(24px,3.4vw,40px); display:flex; flex-direction:column; justify-content:center; gap:12px; }
.vr-featured-card .body .cat{ align-self:flex-start; padding:6px 12px; border-radius:99px; background:rgba(201,162,39,.14); color:#8B6B12; font-size:.7rem; font-weight:800; letter-spacing:.14em; text-transform:uppercase; }
.vr-featured-card .body h2{ font-size:clamp(1.4rem,2.4vw,2rem); color:var(--navy); }
.vr-featured-card .body p{ color:var(--muted); font-size:.95rem; line-height:1.65; }
@media (max-width:900px){ .vr-featured-card{ grid-template-columns:1fr; } }

.vr-toolbar{ display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; margin: clamp(40px,6vw,64px) 0 28px; }
.vr-filters{ display:flex; flex-wrap:wrap; gap:8px; }
.vr-chip{ padding:9px 16px; border-radius:99px; border:1.5px solid var(--line); background:#fff; font-size:.84rem; font-weight:700; color:var(--navy); text-decoration:none; transition:.25s; }
.vr-chip:hover{ border-color:var(--gold); color:var(--gold-deep); }
.vr-chip.is-active{ background:var(--navy); color:#fff; border-color:var(--navy); }
.vr-search{ display:flex; gap:8px; flex:1; max-width:420px; min-width:240px; }
.vr-search input{ flex:1; padding:11px 16px; border-radius:99px; border:1.5px solid var(--line); background:#fff; font:inherit; font-size:.9rem; }
.vr-search input:focus{ outline:none; border-color:var(--gold); box-shadow:0 0 0 3px rgba(201,162,39,.15); }
.vr-search button{ padding:11px 20px; border-radius:99px; background:var(--gold); color:var(--navy); font-weight:800; font-size:.86rem; border:none; cursor:pointer; }

.vr-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap: clamp(16px,2.4vw,26px); }
@media (max-width:1024px){ .vr-grid{ grid-template-columns:repeat(2,1fr); } }
@media (max-width:640px){ .vr-grid{ grid-template-columns:1fr; } }
.vr-card{ background:#fff; border-radius:20px; overflow:hidden; border:1px solid var(--line); box-shadow:0 4px 14px -4px rgba(10,31,68,.08); transition: transform .35s cubic-bezier(.22,.61,.36,1), box-shadow .35s; display:flex; flex-direction:column; text-decoration:none; color:inherit; }
.vr-card:hover{ transform:translateY(-6px); box-shadow:0 24px 48px -18px rgba(10,31,68,.25); }
.vr-card .thumb{ aspect-ratio:16/9; position:relative; background:#03060F; overflow:hidden; }
.vr-card .thumb img{ width:100%; height:100%; object-fit:cover; transition:transform .9s cubic-bezier(.22,.61,.36,1); }
.vr-card:hover .thumb img{ transform:scale(1.06); }
.vr-card .thumb .dur{ position:absolute; bottom:10px; right:10px; padding:3px 9px; border-radius:6px; background:rgba(0,0,0,.78); color:#fff; font-size:.72rem; font-weight:700; }
.vr-card .thumb .play-ic{ position:absolute; inset:0; display:grid; place-items:center; opacity:0; transition:.3s; background:linear-gradient(180deg,transparent,rgba(6,21,48,.55)); }
.vr-card:hover .thumb .play-ic{ opacity:1; }
.vr-card .thumb .play-ic span{ width:56px; height:56px; border-radius:50%; background:rgba(212,175,55,.95); color:var(--navy); display:grid; place-items:center; font-size:1.3rem; box-shadow:0 0 0 6px rgba(212,175,55,.25); }
.vr-card .body{ padding:18px 20px 22px; display:flex; flex-direction:column; gap:10px; flex:1; }
.vr-card .meta{ display:flex; gap:10px; align-items:center; font-size:.7rem; font-weight:800; letter-spacing:.1em; text-transform:uppercase; color:#8B6B12; }
.vr-card .meta .dotsep{ width:3px; height:3px; border-radius:50%; background:var(--gold); }
.vr-card h3{ font-size:1.08rem; line-height:1.35; color:var(--navy); }
.vr-card p{ font-size:.86rem; color:var(--muted); flex:1; line-height:1.6; }
.vr-card .foot{ display:flex; justify-content:space-between; align-items:center; font-size:.76rem; color:var(--muted); padding-top:12px; border-top:1px solid var(--line); }

.vr-empty{ text-align:center; padding: clamp(40px,6vw,80px) 20px; border:2px dashed var(--line); border-radius:20px; color:var(--muted); }
.vr-empty h3{ color:var(--navy); margin-bottom:8px; }

.vr-pagination{ margin-top: clamp(36px,5vw,56px); display:flex; justify-content:center; }
</style>
@endpush

@section('content')
<div class="vr-wrap">

  {{-- HERO --}}
  <section class="vr-hero">
    <div class="container">
      <span class="eyebrow">Video Library</span>
      <h1>Learn. Replay. <em>Master.</em></h1>
      <p>Curated video lessons, exam walkthroughs and campus moments — reviewed and approved by our faculty. Watch anytime, on any device.</p>
    </div>
  </section>

  {{-- FEATURED VIDEO --}}
  @if($featured)
  <section class="container vr-featured">
    <a href="{{ route('video-resources.show', $featured) }}" class="vr-featured-card">
      <div class="media">
        <img src="{{ $featured->thumbnail_url }}" alt="{{ $featured->title }}" loading="lazy" />
        <div class="play-badge"><span>▶</span></div>
      </div>
      <div class="body">
        <span class="cat">⭐ Featured · {{ $featured->category }}</span>
        <h2>{{ $featured->title }}</h2>
        <p>{{ \Illuminate\Support\Str::limit($featured->description, 180) }}</p>
        <div style="display:flex; gap:14px; font-size:.8rem; color:var(--muted); margin-top:6px;">
          <span>👁 {{ number_format($featured->views) }} views</span>
          @if($featured->duration)<span>⏱ {{ $featured->duration }}</span>@endif
        </div>
      </div>
    </a>
  </section>
  @endif

  <div class="container" style="padding-top: clamp(30px,5vw,50px); padding-bottom: clamp(70px,9vw,120px);">

    {{-- TOOLBAR --}}
    <div class="vr-toolbar">
      <div class="vr-filters">
        <a href="{{ route('video-resources.index') }}" class="vr-chip {{ !request('category') ? 'is-active' : '' }}">All</a>
        @foreach($categories as $cat)
          <a href="{{ route('video-resources.index', ['category' => $cat]) }}"
             class="vr-chip {{ request('category') === $cat ? 'is-active' : '' }}">{{ $cat }}</a>
        @endforeach
      </div>
      <form class="vr-search" method="GET" action="{{ route('video-resources.index') }}">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search videos, subjects…" />
        <button type="submit">Search</button>
      </form>
    </div>

    {{-- GRID --}}
    @if($videos->count())
      <div class="vr-grid">
        @foreach($videos as $video)
          <a href="{{ route('video-resources.show', $video) }}" class="vr-card">
            <div class="thumb">
              <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" loading="lazy" />
              @if($video->duration)<span class="dur">{{ $video->duration }}</span>@endif
              <div class="play-ic"><span>▶</span></div>
            </div>
            <div class="body">
              <div class="meta">
                <span>{{ $video->category }}</span>
                @if($video->level)<span class="dotsep"></span><span>{{ $video->level }}</span>@endif
              </div>
              <h3>{{ $video->title }}</h3>
              <p>{{ \Illuminate\Support\Str::limit($video->description, 110) }}</p>
              <div class="foot">
                <span>👁 {{ number_format($video->views) }}</span>
                <span>{{ $video->published_at?->diffForHumans() }}</span>
              </div>
            </div>
          </a>
        @endforeach
      </div>

      <div class="vr-pagination">{{ $videos->links() }}</div>
    @else
      <div class="vr-empty">
        <h3>No videos yet</h3>
        <p>Approved videos will appear here. Check back soon — our faculty is always recording new lessons.</p>
      </div>
    @endif

  </div>
</div>
@endsection