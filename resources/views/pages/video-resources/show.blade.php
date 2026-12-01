@extends('layouts.app')

@section('title', $video->title . ' — GWISS Video Library')
@section('meta_description', \Illuminate\Support\Str::limit($video->description, 155))
@section('og_type', 'video.other')
@section('og_image', $video->thumbnail_url)

@push('styles')
<style>
.vd-wrap{
  --navy:#0A1F44; --navy-d:#061530; --gold:#C9A227; --gold-l:#E8C766;
  --ink:#1C1C1E; --muted:#4A5568; --line:rgba(10,31,68,.09);
  --surface:#fff; --surface-2:#F7F8FB; --radius:22px;
}
.vd-wrap *{ box-sizing:border-box; }

/* ---------- HERO ---------- */
.vd-head{
  position:relative;
  background:
    radial-gradient(1200px 400px at 85% -10%, rgba(201,162,39,.22), transparent 60%),
    linear-gradient(120deg, var(--navy-d) 0%, var(--navy) 100%);
  color:#fff;
  padding: clamp(48px,7vw,84px) 0 clamp(90px,12vw,140px);
  overflow:hidden;
}
.vd-head::after{
  content:""; position:absolute; inset:0;
  background-image:radial-gradient(rgba(255,255,255,.05) 1px, transparent 1px);
  background-size:26px 26px; opacity:.5; pointer-events:none;
}
.vd-head .container{ position:relative; z-index:1; }

.vd-breadcrumb{ display:flex; gap:10px; font-size:.78rem; color:#c7d1e2; margin-bottom:20px; flex-wrap:wrap; align-items:center; }
.vd-breadcrumb a{ color:#c7d1e2; text-decoration:none; transition:color .2s; }
.vd-breadcrumb a:hover{ color:var(--gold-l); }
.vd-breadcrumb span{ opacity:.4; }

.vd-head h1{
  color:#fff; font-size:clamp(1.7rem,3.6vw,2.8rem);
  line-height:1.18; letter-spacing:-.01em; max-width:34ch; margin:0;
  font-weight:800;
}
.vd-head .meta{ display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-top:22px; font-size:.82rem; color:#c7d1e2; }
.vd-head .meta .chip{
  padding:5px 14px; border-radius:99px; font-weight:700; letter-spacing:.02em;
  background:rgba(201,162,39,.16); border:1px solid rgba(201,162,39,.4);
  color:var(--gold-l); font-size:.74rem; text-transform:uppercase;
}
.vd-head .meta .dot{ width:4px; height:4px; border-radius:50%; background:rgba(255,255,255,.35); }
.vd-head .meta .stat{ display:inline-flex; align-items:center; gap:6px; }

/* ---------- PLAYER ---------- */
.vd-player{ margin-top: clamp(-120px,-14vw,-90px); position:relative; z-index:3; }
.vd-player .frame{
  aspect-ratio:16/9; border-radius:var(--radius); overflow:hidden;
  background:#03060F;
  box-shadow: 0 50px 90px -40px rgba(10,31,68,.55), 0 0 0 1px rgba(201,162,39,.25);
  position:relative;
}
.vd-player .frame iframe,
.vd-player .frame video{ width:100%; height:100%; border:0; display:block; }
.vd-player .frame::before{
  content:""; position:absolute; inset:0; border-radius:var(--radius);
  pointer-events:none; box-shadow: inset 0 0 0 1px rgba(255,255,255,.06);
}

/* ---------- BODY GRID ---------- */
.vd-body{
  display:grid; grid-template-columns: minmax(0,1.7fr) minmax(0,1fr);
  gap: clamp(28px,4vw,52px); margin-top: clamp(40px,6vw,68px);
}
@media (max-width:980px){ .vd-body{ grid-template-columns:1fr; } }

/* ---------- MAIN CONTENT ---------- */
.vd-content{
  background:var(--surface); border-radius:var(--radius);
  padding: clamp(26px,3.2vw,40px); border:1px solid var(--line);
  box-shadow: 0 20px 50px -40px rgba(10,31,68,.35);
}
.vd-content .eyebrow{
  display:inline-flex; align-items:center; gap:8px;
  font-size:.7rem; font-weight:800; letter-spacing:.16em; text-transform:uppercase;
  color:#8B6B12; margin-bottom:12px;
}
.vd-content .eyebrow::before{ content:""; width:22px; height:2px; background:var(--gold); border-radius:2px; }
.vd-content h2{ font-size:clamp(1.2rem,2vw,1.45rem); margin:0 0 18px; color:var(--navy); font-weight:800; letter-spacing:-.01em; }
.vd-content p{
  color:var(--muted); line-height:1.85; font-size:.98rem;
  white-space:pre-line; margin:0;
}

/* ---------- SIDEBAR ---------- */
.vd-side h3{
  font-size:1.05rem; margin:0 0 18px; color:var(--navy); font-weight:800;
  display:flex; align-items:center; gap:10px; letter-spacing:-.01em;
}
.vd-side h3::before{ content:""; width:4px; height:18px; border-radius:2px; background:var(--gold); }

.vd-rel{ display:grid; gap:14px; }
.vd-rel a{
  display:flex; gap:0; text-decoration:none; color:inherit;
  border-radius:16px; overflow:hidden;
  border:1px solid var(--line); background:var(--surface);
  transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}
.vd-rel a:hover{
  border-color:var(--gold); transform:translateY(-3px);
  box-shadow: 0 18px 34px -22px rgba(10,31,68,.35);
}
.vd-rel .thumb{
  width:132px; flex:0 0 132px; aspect-ratio:16/9;
  background:linear-gradient(135deg,#03060F,#0A1F44);
  overflow:hidden; position:relative;
}
.vd-rel .thumb img{ width:100%; height:100%; object-fit:cover; transition:transform .4s ease; }
.vd-rel a:hover .thumb img{ transform:scale(1.06); }
.vd-rel .txt{
  padding:12px 16px; display:flex; flex-direction:column; justify-content:center; gap:4px;
  min-width:0;
}
.vd-rel .txt small{
  font-size:.64rem; font-weight:800; letter-spacing:.14em; text-transform:uppercase;
  color:#8B6B12;
}
.vd-rel .txt b{
  font-size:.86rem; color:var(--navy); line-height:1.35;
  display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
}

/* ---------- CTA FOOTER SPACER ---------- */
.vd-foot{ height: clamp(60px,8vw,110px); }

@media (max-width:520px){
  .vd-rel .thumb{ width:110px; flex-basis:110px; }
  .vd-head .meta .chip{ font-size:.7rem; padding:4px 11px; }
}
</style>
@endpush

@section('content')
<div class="vd-wrap">

  {{-- ============ HERO ============ --}}
  <header class="vd-head">
    <div class="container">
      <nav class="vd-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a><span>/</span>
        <a href="{{ route('video-resources.index') }}">Video Resources</a><span>/</span>
        <span>{{ \Illuminate\Support\Str::limit($video->title, 60) }}</span>
      </nav>

      <h1>{{ $video->title }}</h1>

      <div class="meta">
        <span class="chip">{{ $video->category }}</span>
        @if($video->level)<span class="chip">{{ $video->level }}</span>@endif
        @if($video->subject)<span class="chip">{{ $video->subject }}</span>@endif
        <span class="dot"></span>
        <span class="stat">👁 {{ number_format($video->views) }} views</span>
        @if($video->published_at)
          <span class="dot"></span>
          <span class="stat">📅 {{ $video->published_at->format('M j, Y') }}</span>
        @endif
      </div>
    </div>
  </header>

  {{-- ============ PLAYER ============ --}}
  <div class="container vd-player">
    <div class="frame">
      @if($video->source_type === 'youtube')
        <iframe src="{{ $video->embed_url }}" title="{{ $video->title }}"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen loading="lazy"></iframe>
      @else
        <video controls playsinline preload="metadata" poster="{{ $video->thumbnail_url }}">
          <source src="{{ $video->stream_url }}" type="video/mp4">
          Your browser does not support embedded video.
        </video>
      @endif
    </div>
  </div>

  {{-- ============ BODY ============ --}}
  <div class="container vd-body">
    <article class="vd-content">
      <span class="eyebrow">Lesson overview</span>
      <h2>About this lesson</h2>
      <p>{{ $video->description ?: 'No description was provided for this video.' }}</p>
    </article>

    @if($related->count())
    <aside class="vd-side">
      <h3>More like this</h3>
      <div class="vd-rel">
        @foreach($related as $r)
          <a href="{{ route('video-resources.show', $r) }}">
            <div class="thumb">
              <img src="{{ $r->thumbnail_url }}" alt="{{ $r->title }}" loading="lazy" />
            </div>
            <div class="txt">
              <small>{{ $r->category }}</small>
              <b>{{ \Illuminate\Support\Str::limit($r->title, 55) }}</b>
            </div>
          </a>
        @endforeach
      </div>
    </aside>
    @endif
  </div>

  <div class="vd-foot"></div>
</div>
@endsection