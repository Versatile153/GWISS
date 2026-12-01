@extends('layouts.dashboard')
@section('title', 'My Videos — Staff')

@push('styles')
<style>
.vl-wrap{ --navy:#0A1F44; --gold:#C9A227; --gold-l:#E8C766; --muted:#4A5568; --line:rgba(10,31,68,.09); }
.vl-head{ background:linear-gradient(120deg, rgba(6,21,48,.96), rgba(10,31,68,.85)); color:#fff; padding: clamp(48px,6vw,76px) 0 clamp(30px,4vw,40px); }
.vl-head h1{ color:#fff; font-size:clamp(1.8rem,3.4vw,2.6rem); }
.vl-head p{ color:#dde4f0; max-width:60ch; margin-top:12px; }
.vl-body{ margin-top: clamp(-40px,-4vw,-24px); position:relative; z-index:3; }
.vl-stats{ display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:20px; }
@media (max-width:900px){ .vl-stats{ grid-template-columns:repeat(2,1fr); } }
@media (max-width:480px){ .vl-stats{ grid-template-columns:1fr; } }
.vl-stat{ background:#fff; border:1px solid var(--line); border-radius:16px; padding:16px 18px; box-shadow:0 18px 40px -28px rgba(10,31,68,.3); display:flex; align-items:center; gap:14px; transition:transform .2s, box-shadow .2s; text-decoration:none; color:inherit; }
.vl-stat:hover{ transform:translateY(-2px); box-shadow:0 24px 48px -28px rgba(10,31,68,.4); }
.vl-stat.is-active{ border-color:var(--gold); box-shadow:0 0 0 3px rgba(201,162,39,.15); }
.vl-stat .ic{ width:44px; height:44px; border-radius:12px; display:grid; place-items:center; font-size:20px; flex:none; }
.vl-stat b{ display:block; font-family:Georgia,serif; font-size:1.6rem; line-height:1; color:var(--navy); }
.vl-stat span{ font-size:.78rem; color:var(--muted); display:block; margin-top:4px; }
.c-navy{ background:linear-gradient(135deg,#0A1F44,#133064); color:#fff; }
.c-gold{ background:linear-gradient(135deg,#E8C766,#C9A227); color:var(--navy); }
.c-green{ background:linear-gradient(135deg,#10b981,#047857); color:#fff; }
.c-red{ background:linear-gradient(135deg,#ef4444,#b91c1c); color:#fff; }
.vl-toolbar{ display:flex; gap:12px; flex-wrap:wrap; align-items:center; margin-bottom:20px; background:#fff; border:1px solid var(--line); border-radius:16px; padding:14px 16px; box-shadow:0 12px 30px -22px rgba(10,31,68,.3); }
.vl-toolbar .search{ flex:1; min-width:200px; position:relative; }
.vl-toolbar .search input{ width:100%; padding:11px 14px 11px 38px; border-radius:10px; border:1.5px solid #e2e5ec; background:#fbfcfe; font:inherit; font-size:.9rem; }
.vl-toolbar .search input:focus{ outline:none; border-color:var(--gold); background:#fff; }
.vl-toolbar .search svg{ position:absolute; left:12px; top:50%; transform:translateY(-50%); width:16px; height:16px; color:var(--muted); }
.vl-filter{ display:flex; gap:6px; flex-wrap:wrap; }
.vl-filter a{ padding:9px 16px; border-radius:99px; font-size:.82rem; font-weight:700; text-decoration:none; color:var(--navy); background:#f6f3ea; border:1.5px solid transparent; }
.vl-filter a.is-active{ background:var(--navy); color:#fff; }
.vl-toolbar .btn-upload{ padding:11px 20px; border-radius:99px; font-weight:800; font-size:.86rem; background:linear-gradient(135deg,var(--gold-l),var(--gold)); color:var(--navy); text-decoration:none; box-shadow:0 8px 18px -10px rgba(201,162,39,.6); }
.vl-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:18px; }
@media (max-width:1000px){ .vl-grid{ grid-template-columns:repeat(2,1fr); } }
@media (max-width:640px){ .vl-grid{ grid-template-columns:1fr; } }
.vl-card{ background:#fff; border:1px solid var(--line); border-radius:16px; overflow:hidden; display:flex; flex-direction:column; box-shadow:0 12px 30px -22px rgba(10,31,68,.3); transition:transform .2s, box-shadow .25s; }
.vl-card:hover{ transform:translateY(-3px); box-shadow:0 24px 50px -28px rgba(10,31,68,.4); }
.vl-thumb{ position:relative; aspect-ratio:16/9; background:#0a1428; overflow:hidden; }
.vl-thumb img{ width:100%; height:100%; object-fit:cover; display:block; }
.vl-thumb .play{ position:absolute; inset:0; display:grid; place-items:center; background:linear-gradient(180deg,transparent 40%,rgba(3,6,15,.7)); color:#fff; pointer-events:none; }
.vl-thumb .play svg{ width:54px; height:54px; filter:drop-shadow(0 4px 10px rgba(0,0,0,.5)); }
.vl-badge{ position:absolute; top:10px; left:10px; padding:5px 12px; border-radius:99px; font-size:.68rem; font-weight:800; letter-spacing:.06em; text-transform:uppercase; color:#fff; z-index:2; }
.vl-badge.pending{ background:#C9A227; }
.vl-badge.approved{ background:#059669; }
.vl-badge.rejected{ background:#dc2626; }
.vl-src{ position:absolute; top:10px; right:10px; padding:5px 10px; border-radius:99px; font-size:.66rem; font-weight:800; background:rgba(3,6,15,.65); color:#fff; backdrop-filter:blur(6px); z-index:2; }
.vl-card-body{ padding:14px 16px 16px; display:flex; flex-direction:column; gap:6px; flex:1; }
.vl-card-body h3{ font-size:1rem; font-weight:700; color:var(--navy); line-height:1.3; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.vl-meta{ font-size:.78rem; color:var(--muted); display:flex; gap:6px; flex-wrap:wrap; }
.vl-meta span{ padding:2px 8px; background:#f6f3ea; border-radius:6px; }
.vl-actions{ margin-top:auto; display:flex; gap:6px; padding-top:12px; border-top:1px solid var(--line); }
.vl-actions .btn{ flex:1; padding:9px 12px; border-radius:10px; font-size:.82rem; font-weight:700; text-align:center; text-decoration:none; border:none; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:5px; }
.vl-actions .btn-edit{ background:#f6f3ea; color:#8B6B12; }
.vl-actions .btn-del{ background:#fdeaea; color:#b91c1c; }
.vl-locked{ font-size:.74rem; color:var(--muted); margin-top:auto; padding-top:12px; border-top:1px solid var(--line); display:flex; align-items:center; gap:6px; }
.vl-empty{ text-align:center; padding:60px 20px; background:#fff; border:1px dashed var(--line); border-radius:16px; }
.vl-empty h3{ color:var(--navy); margin-bottom:8px; }
.vl-empty p{ color:var(--muted); margin-bottom:18px; }
.vl-empty .btn-upload{ display:inline-block; padding:13px 26px; border-radius:99px; font-weight:800; background:linear-gradient(135deg,var(--gold-l),var(--gold)); color:var(--navy); text-decoration:none; }
.vl-alert{ padding:12px 18px; border-radius:12px; margin-bottom:18px; font-size:.92rem; }
.vl-alert.success{ background:#e6f5ee; color:#0f5132; border:1px solid #badbcc; }
.vl-alert.error{ background:#fdeaea; color:#842029; border:1px solid #f5c2c7; }
.vl-pag{ margin-top:24px; }
.vl-pag .pagination{ display:flex; gap:4px; list-style:none; padding:0; margin:0; flex-wrap:wrap; justify-content:center; }
.vl-pag .pagination li a, .vl-pag .pagination li span{ display:inline-flex; align-items:center; justify-content:center; min-width:38px; height:38px; padding:0 10px; border-radius:10px; background:#fff; border:1px solid var(--line); text-decoration:none; color:var(--navy); font-weight:600; font-size:.86rem; }
.vl-pag .pagination li.active span{ background:var(--navy); color:#fff; border-color:var(--navy); }
</style>
@endpush

@section('content')
<div class="vl-wrap">
  <header class="vl-head">
    <div class="container">
      <h1>My Video Library</h1>
      <p>Track the videos you've submitted. You can edit or delete a video while it's still awaiting approval.</p>
    </div>
  </header>

  <div class="container vl-body">
    @if(session('success'))
      <div class="vl-alert success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="vl-alert error">{{ $errors->first() }}</div>
    @endif

    <div class="vl-stats">
      <a href="{{ route('staff.videos.index') }}" class="vl-stat {{ !request('status') ? 'is-active' : '' }}">
        <div class="ic c-navy">🎬</div>
        <div><b>{{ $counts['all'] }}</b><span>Total Videos</span></div>
      </a>
      <a href="{{ route('staff.videos.index', ['status' => 'pending']) }}" class="vl-stat {{ request('status') === 'pending' ? 'is-active' : '' }}">
        <div class="ic c-gold">⏳</div>
        <div><b>{{ $counts['pending'] }}</b><span>Pending Review</span></div>
      </a>
      <a href="{{ route('staff.videos.index', ['status' => 'approved']) }}" class="vl-stat {{ request('status') === 'approved' ? 'is-active' : '' }}">
        <div class="ic c-green">✅</div>
        <div><b>{{ $counts['approved'] }}</b><span>Approved</span></div>
      </a>
      <a href="{{ route('staff.videos.index', ['status' => 'rejected']) }}" class="vl-stat {{ request('status') === 'rejected' ? 'is-active' : '' }}">
        <div class="ic c-red">✕</div>
        <div><b>{{ $counts['rejected'] }}</b><span>Rejected</span></div>
      </a>
    </div>

    <div class="vl-toolbar">
      <form method="GET" action="{{ route('staff.videos.index') }}" class="search">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search by title, subject, category…">
      </form>
      <div class="vl-filter">
        <a href="{{ route('staff.videos.index') }}" class="{{ !request('status') ? 'is-active' : '' }}">All</a>
        <a href="{{ route('staff.videos.index', ['status' => 'pending']) }}" class="{{ request('status') === 'pending' ? 'is-active' : '' }}">Pending</a>
        <a href="{{ route('staff.videos.index', ['status' => 'approved']) }}" class="{{ request('status') === 'approved' ? 'is-active' : '' }}">Approved</a>
        <a href="{{ route('staff.videos.index', ['status' => 'rejected']) }}" class="{{ request('status') === 'rejected' ? 'is-active' : '' }}">Rejected</a>
      </div>
      <a href="{{ route('staff.videos.upload') }}" class="btn-upload">+ Upload Video</a>
    </div>

    @if($videos->isEmpty())
      <div class="vl-empty">
        <h3>No videos yet</h3>
        <p>{{ request('status') || request('q') ? 'No videos match your filter.' : 'Upload your first video resource to get started.' }}</p>
        <a href="{{ route('staff.videos.upload') }}" class="btn-upload">+ Upload your first video</a>
      </div>
    @else
      <div class="vl-grid">
        @foreach($videos as $video)
          <div class="vl-card">
            <div class="vl-thumb">
              <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" loading="lazy" onerror="this.style.display='none'">
              <span class="vl-badge {{ $video->status }}">{{ ucfirst($video->status) }}</span>
              <span class="vl-src">{{ strtoupper($video->source_type) }}</span>
              <div class="play"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></div>
            </div>
            <div class="vl-card-body">
              <h3>{{ $video->title }}</h3>
              <div class="vl-meta">
                @if($video->subject)<span>{{ $video->subject }}</span>@endif
                @if($video->level)<span>{{ $video->level }}</span>@endif
                <span>{{ $video->created_at->diffForHumans() }}</span>
              </div>

              @if($video->status === 'pending')
                <div class="vl-actions">
                  <a href="{{ route('staff.videos.edit', $video) }}" class="btn btn-edit">✏️ Edit</a>
                  <form method="POST" action="{{ route('staff.videos.destroy', $video) }}" style="flex:1;"
                        onsubmit="return confirm('Delete this video permanently? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-del" style="width:100%;">🗑 Delete</button>
                  </form>
                </div>
              @elseif($video->status === 'rejected')
                <div class="vl-locked">
                  <span>✕</span>
                  <span style="flex:1;">Rejected{{ $video->rejection_reason ? ' — ' . \Illuminate\Support\Str::limit($video->rejection_reason, 60) : '' }}</span>
                </div>
              @else
                <div class="vl-locked"><span>🔒</span><span>Approved — locked from editing</span></div>
              @endif
            </div>
          </div>
        @endforeach
      </div>

      <div class="vl-pag">{{ $videos->links() }}</div>
    @endif
  </div>

  <div style="height: clamp(60px,8vw,100px);"></div>
</div>
@endsection