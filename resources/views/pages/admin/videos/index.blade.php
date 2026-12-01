@extends('layouts.admin')
@section('title', 'Video Approvals — Admin')

@push('styles')
<style>
.ad-wrap{ --navy:#0A1F44; --gold:#C9A227; --muted:#4A5568; --line:rgba(10,31,68,.09); min-width:0; }
.ad-wrap *{ box-sizing:border-box; }

/* ── Header ── */
.ad-head{ background:linear-gradient(120deg, rgba(6,21,48,.96), rgba(10,31,68,.85)); color:#fff; padding: clamp(28px,5vw,64px) 0 clamp(24px,3vw,36px); }
.ad-head h1{ color:#fff; font-size:clamp(1.5rem,3vw,2.4rem); }
.ad-tabs{ display:flex; gap:8px; margin-top:18px; flex-wrap:wrap; }
.ad-tab{ padding:8px 16px; border-radius:99px; font-weight:800; font-size:.82rem; background:rgba(255,255,255,.1); color:#fff; border:1px solid rgba(255,255,255,.18); text-decoration:none; white-space:nowrap; }
.ad-tab.is-active{ background:var(--gold); color:var(--navy); border-color:var(--gold); }
@media (max-width:560px){
  /* tabs become a single swipeable row instead of wrapping */
  .ad-tabs{ flex-wrap:nowrap; overflow-x:auto; -webkit-overflow-scrolling:touch; scrollbar-width:none; padding-bottom:4px; }
  .ad-tabs::-webkit-scrollbar{ display:none; }
}

/* ── List ── */
.ad-body{ padding: clamp(20px,4vw,50px) 0; }
.ad-list{ display:grid; gap:14px; }
.ad-item{ display:grid; grid-template-columns:minmax(160px,220px) minmax(0,1fr); gap:18px; background:#fff; border-radius:16px; border:1px solid var(--line); padding:14px; align-items:center; min-width:0; }
.ad-item > div{ min-width:0; }
@media (max-width:720px){ .ad-item{ grid-template-columns:1fr; gap:12px; } }

.ad-item .thumb{ position:relative; aspect-ratio:16/9; background:#03060F; border-radius:12px; overflow:hidden; cursor:pointer; }
.ad-item .thumb:focus-visible{ outline:3px solid var(--gold); outline-offset:2px; }
.ad-item .thumb img{ width:100%; height:100%; object-fit:cover; transition:transform .3s; display:block; }
.ad-item .thumb:hover img{ transform:scale(1.05); }
.ad-item .thumb .play-overlay{ position:absolute; inset:0; display:grid; place-items:center; background:linear-gradient(180deg,transparent 40%,rgba(3,6,15,.7)); color:#fff; pointer-events:none; }
.ad-item .thumb .play-overlay svg{ width:48px; height:48px; filter:drop-shadow(0 4px 10px rgba(0,0,0,.6)); }

.ad-item h3{ font-size:1.05rem; color:var(--navy); margin-bottom:4px; overflow-wrap:anywhere; }
.ad-item .meta{ font-size:.78rem; color:var(--muted); overflow-wrap:anywhere; }
.ad-item .badge{ display:inline-block; padding:3px 10px; border-radius:99px; font-size:.7rem; font-weight:800; letter-spacing:.08em; text-transform:uppercase; margin-top:8px; }
.badge.pending{ background:#fff3cd; color:#856404; }
.badge.approved{ background:#d1e7dd; color:#0f5132; }
.badge.rejected{ background:#f8d7da; color:#842029; }

.ad-actions{ display:flex; gap:8px; flex-wrap:wrap; margin-top:10px; align-items:center; }
.ad-actions form{ display:inline; margin:0; }
.btn-sm2{ padding:8px 16px; border-radius:8px; font-weight:800; font-size:.8rem; cursor:pointer; border:1px solid transparent; display:inline-flex; align-items:center; justify-content:center; gap:6px; min-height:38px; }
.btn-ok{ background:#1f9d55; color:#fff; }
.btn-no{ background:#dc3545; color:#fff; }
.btn-undo{ background:#fff8e1; color:#8a6d00; border-color:#f0d98a; }
.btn-undo:hover{ background:#ffefb3; }
.btn-del{ background:transparent; color:#842029; border-color:#f5c2c7; }
.btn-preview{ background:var(--navy); color:#fff; }
.btn-preview:hover{ background:#0d2650; }
.btn-ext{ background:#fff; color:var(--navy); border:1px solid var(--line); text-decoration:none; }
.btn-ext:hover{ background:#f6f3ea; }
@media (max-width:560px){
  /* 2-up buttons on phones, easy to tap */
  .ad-actions{ display:grid; grid-template-columns:1fr 1fr; }
  .ad-actions form{ display:block; }
  .ad-actions .btn-sm2, .ad-actions form .btn-sm2{ width:100%; }
}

.vr-empty{ text-align:center; padding:60px 20px; background:#fff; border:1px dashed var(--line); border-radius:16px; }
.vr-empty h3{ color:var(--navy); margin-bottom:8px; }
.vr-empty p{ color:var(--muted); }

/* ── Preview modal ──
   Moved to <body> by JS and given a top z-index so the admin sidebar
   can never paint over the video. */
.pv-modal{
  position:fixed; inset:0; z-index:2147483000;
  display:none; align-items:center; justify-content:center;
  padding:max(16px, env(safe-area-inset-top)) max(16px, env(safe-area-inset-right)) max(16px, env(safe-area-inset-bottom)) max(16px, env(safe-area-inset-left));
  background:rgba(3,6,15,.88); -webkit-backdrop-filter:blur(6px); backdrop-filter:blur(6px);
  overflow-y:auto; overscroll-behavior:contain;
}
.pv-modal.show{ display:flex; animation:pvIn .25s ease; }
@keyframes pvIn{ from{opacity:0} to{opacity:1} }
.pv-box{
  /* width shrinks so the 16:9 video + header + footer always fit the screen height */
  width:min(960px, 100%, calc((100vh - 170px) * 16 / 9));
  width:min(960px, 100%, calc((100dvh - 170px) * 16 / 9));
  min-width:min(100%, 320px);
  margin:auto;
  background:#0a1428; border-radius:18px; overflow:hidden;
  box-shadow:0 32px 80px -20px rgba(0,0,0,.7);
  animation:pvBoxIn .3s ease; display:flex; flex-direction:column;
}
@keyframes pvBoxIn{ from{transform:translateY(-12px) scale(.97);opacity:0} to{transform:none;opacity:1} }
.pv-head{ display:flex; align-items:center; justify-content:space-between; gap:14px; padding:12px 16px; border-bottom:1px solid rgba(255,255,255,.08); color:#fff; flex:none; }
.pv-head > div{ min-width:0; }
.pv-head h3{ font-size:1rem; font-weight:700; margin:0; line-height:1.3; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; color:#fff; }
.pv-head small{ display:block; font-size:.74rem; color:rgba(255,255,255,.6); margin-top:2px; font-weight:400; }
.pv-close{ width:38px; height:38px; border-radius:10px; background:rgba(255,255,255,.08); color:#fff; display:grid; place-items:center; cursor:pointer; border:0; flex:none; }
.pv-close:hover{ background:rgba(255,255,255,.18); }
.pv-close:focus-visible{ outline:3px solid var(--gold); outline-offset:2px; }
.pv-body{ aspect-ratio:16/9; background:#000; width:100%; position:relative; flex:none; }
.pv-body iframe, .pv-body video{ position:absolute; inset:0; width:100%; height:100%; display:block; border:0; background:#000; }
.pv-foot{ padding:10px 16px; display:flex; justify-content:space-between; align-items:center; gap:12px; color:rgba(255,255,255,.7); font-size:.8rem; flex:none; flex-wrap:wrap; }
.pv-foot a{ color:var(--gold); text-decoration:none; font-weight:700; }
.pv-foot a:hover{ text-decoration:underline; }
@media (max-width:640px){
  .pv-modal{ padding:10px; align-items:center; }
  .pv-box{ border-radius:14px; width:100%; min-width:0; }
  .pv-head{ padding:10px 12px; }
  .pv-head h3{ font-size:.9rem; }
  .pv-foot{ padding:8px 12px; }
}
/* phones held sideways: keep the video fully visible */
@media (max-height:480px) and (orientation:landscape){
  .pv-box{ width:min(100%, calc((100vh - 110px) * 16 / 9)); width:min(100%, calc((100dvh - 110px) * 16 / 9)); }
  .pv-head{ padding:6px 12px; }
  .pv-foot{ padding:6px 12px; }
}
</style>
@endpush

@section('content')
<div class="ad-wrap">
  <header class="ad-head">
    <div class="container">
      <h1>Video Approvals</h1>
      <div class="ad-tabs">
        <a href="?status=all"      class="ad-tab {{ $status==='all'?'is-active':'' }}">All ({{ $counts['all'] ?? 0 }})</a>
        <a href="?status=pending"  class="ad-tab {{ $status==='pending'?'is-active':'' }}">Pending ({{ $counts['pending'] ?? 0 }})</a>
        <a href="?status=approved" class="ad-tab {{ $status==='approved'?'is-active':'' }}">Approved ({{ $counts['approved'] ?? 0 }})</a>
        <a href="?status=rejected" class="ad-tab {{ $status==='rejected'?'is-active':'' }}">Rejected ({{ $counts['rejected'] ?? 0 }})</a>
      </div>
    </div>
  </header>

  <div class="container ad-body">
    @if(session('success'))<div class="up-alert success" style="margin-bottom:16px; padding:12px 18px; border-radius:10px; background:#e6f5ee; color:#0f5132;">{{ session('success') }}</div>@endif
    @if(session('status'))<div class="up-alert success" style="margin-bottom:16px; padding:12px 18px; border-radius:10px; background:#e6f5ee; color:#0f5132;">{{ session('status') }}</div>@endif

    <div class="ad-list">
      @forelse($videos as $video)
        <div class="ad-item">
          {{-- Clickable thumbnail opens the preview modal --}}
          <div class="thumb"
               role="button"
               tabindex="0"
               aria-label="Preview {{ $video->title }}"
               onclick="openPreview({{ $video->id }})"
               onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openPreview({{ $video->id }});}">
            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" loading="lazy"
                 onerror="this.style.display='none'">
            <div class="play-overlay">
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
            </div>
          </div>

          <div>
            <h3>{{ $video->title }}</h3>
            <div class="meta">
              {{ $video->category }} · {{ $video->source_type }}
              @if($video->uploader) · by {{ $video->uploader->name }}@endif
              · {{ $video->created_at->diffForHumans() }}
            </div>
            <span class="badge {{ $video->status }}">{{ $video->status }}</span>
            @if($video->status === 'rejected' && $video->rejection_reason)
              <p class="meta" style="color:#842029; margin-top:6px;">Reason: {{ $video->rejection_reason }}</p>
            @endif

            <div class="ad-actions">
              <button type="button" class="btn-sm2 btn-preview" onclick="openPreview({{ $video->id }})">
                ▶ Preview
              </button>

              @if($video->source_type === 'youtube' && $video->youtube_url)
                <a href="{{ $video->youtube_url }}" target="_blank" rel="noopener noreferrer"
                   class="btn-sm2 btn-ext">↗ Watch on YouTube</a>
              @endif

              @if($video->status !== 'approved')
                <form method="POST" action="{{ route('portal.admin.videos.approve', $video) }}">
                  @csrf @method('PATCH')
                  <button class="btn-sm2 btn-ok">✓ Approve</button>
                </form>
              @else
                <form method="POST" action="{{ route('portal.admin.videos.unapprove', $video) }}"
                      onsubmit="return confirm('Unapprove this video? It will go back to Pending.');">
                  @csrf @method('PATCH')
                  <button class="btn-sm2 btn-undo">↺ Unapprove</button>
                </form>
              @endif
              @if($video->status !== 'rejected')
                <form method="POST" action="{{ route('portal.admin.videos.reject', $video) }}"
                      onsubmit="const r=prompt('Reason for rejection:'); if(!r) return false; this.reason.value=r;">
                  @csrf @method('PATCH')
                  <input type="hidden" name="reason">
                  <button class="btn-sm2 btn-no">✕ Reject</button>
                </form>
              @endif
              <form method="POST" action="{{ route('portal.admin.videos.destroy', $video) }}"
                    onsubmit="return confirm('Delete permanently?');">
                @csrf @method('DELETE')
                <button class="btn-sm2 btn-del">🗑 Delete</button>
              </form>
            </div>
          </div>
        </div>

        {{-- Hidden data store for the preview modal (tag-safe JSON) --}}
        <script type="application/json" id="video-data-{{ $video->id }}">
          {!! json_encode([
            'id'          => $video->id,
            'title'       => $video->title,
            'source_type' => $video->source_type,
            'embed_url'   => $video->embed_url,
            'stream_url'  => $video->stream_url,
            'youtube_url' => $video->youtube_url,
            'uploader'    => $video->uploader->name ?? null,
          ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
      @empty
        <div class="vr-empty"><h3>Nothing here</h3><p>No videos match this status yet.</p></div>
      @endforelse
    </div>

    <div style="margin-top:24px; overflow-x:auto;">{{ $videos->links() }}</div>
  </div>
</div>

{{-- Preview Modal (JS moves this to <body> so the sidebar can't cover it) --}}
<div class="pv-modal" id="pvModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="pvTitle">
  <div class="pv-box">
    <div class="pv-head">
      <div>
        <h3 id="pvTitle">Preview</h3>
        <small id="pvMeta"></small>
      </div>
      <button type="button" class="pv-close" onclick="closePreview()" aria-label="Close preview">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>
    <div class="pv-body" id="pvBody"></div>
    <div class="pv-foot">
      <span id="pvSource"></span>
      <a id="pvExternal" href="#" target="_blank" rel="noopener noreferrer" style="display:none;">Open in new tab ↗</a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  var modal    = document.getElementById('pvModal');
  var pvTitle  = document.getElementById('pvTitle');
  var pvMeta   = document.getElementById('pvMeta');
  var pvBody   = document.getElementById('pvBody');
  var pvSource = document.getElementById('pvSource');
  var pvExt    = document.getElementById('pvExternal');
  var closeBtn = modal.querySelector('.pv-close');
  var lastFocused = null;

  // Escape the admin layout's stacking context / sidebar: attach modal to <body>
  document.body.appendChild(modal);

  function openPreview(id){
    var dataEl = document.getElementById('video-data-' + id);
    if (!dataEl) return;

    var data;
    try { data = JSON.parse(dataEl.textContent); } catch(e){ return; }

    pvBody.innerHTML = '';

    if (data.source_type === 'youtube' && data.embed_url) {
      var iframe = document.createElement('iframe');
      iframe.src = data.embed_url + (data.embed_url.indexOf('?') > -1 ? '&' : '?') + 'autoplay=1';
      iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
      iframe.allowFullscreen = true;
      iframe.title = data.title || 'Video preview';
      iframe.referrerPolicy = 'strict-origin-when-cross-origin';
      pvBody.appendChild(iframe);
      pvSource.textContent = 'YouTube';
      pvExt.href = data.youtube_url || data.embed_url;
      pvExt.textContent = 'Watch on YouTube ↗';
      pvExt.style.display = 'inline';
    } else if (data.stream_url) {
      var vid = document.createElement('video');
      vid.src = data.stream_url;
      vid.controls = true;
      vid.autoplay = true;
      vid.playsInline = true;
      vid.preload = 'metadata';
      pvBody.appendChild(vid);
      pvSource.textContent = data.source_type === 'webcam' ? 'Webcam recording' : 'Uploaded file';
      pvExt.href = data.stream_url;
      pvExt.textContent = 'Open in new tab ↗';
      pvExt.style.display = 'inline';
    } else {
      pvBody.innerHTML = '<div style="position:absolute;inset:0;display:grid;place-items:center;color:#fff;font-size:.9rem;">No playable source available.</div>';
      pvSource.textContent = '';
      pvExt.style.display = 'none';
    }

    pvTitle.textContent = data.title || 'Preview';
    pvMeta.textContent  = (data.uploader ? 'by ' + data.uploader + ' · ' : '') + data.source_type;

    lastFocused = document.activeElement;
    modal.classList.add('show');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    closeBtn.focus();
  }

  function closePreview(){
    modal.classList.remove('show');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    pvBody.innerHTML = ''; // stops playback
    if (lastFocused && typeof lastFocused.focus === 'function') {
      try { lastFocused.focus(); } catch(e){}
    }
  }

  modal.addEventListener('click', function(e){
    if (e.target === modal) closePreview();
  });

  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape' && modal.classList.contains('show')) closePreview();
  });

  window.openPreview  = openPreview;
  window.closePreview = closePreview;
})();
</script>
@endpush