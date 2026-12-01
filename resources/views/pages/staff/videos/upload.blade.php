@extends('layouts.dashboard')
@section('title', 'Upload Video — Staff')

@push('styles')
<style>
.up-wrap{ --navy:#0A1F44; --gold:#C9A227; --gold-l:#E8C766; --muted:#4A5568; --line:rgba(10,31,68,.09); }
.up-head{ background:linear-gradient(120deg, rgba(6,21,48,.96), rgba(10,31,68,.85)); color:#fff; padding: clamp(50px,7vw,80px) 0 clamp(30px,4vw,40px); }
.up-head h1{ color:#fff; font-size:clamp(1.8rem,3.4vw,2.6rem); }
.up-head p{ color:#dde4f0; max-width:60ch; margin-top:12px; }
.up-card{ background:#fff; border-radius:22px; border:1px solid var(--line); padding: clamp(24px,3.4vw,40px); margin-top: clamp(-40px,-4vw,-24px); position:relative; z-index:3; box-shadow:0 30px 60px -30px rgba(10,31,68,.3); }
.up-tabs{ display:flex; gap:8px; flex-wrap:wrap; margin-bottom:26px; border-bottom:1px solid var(--line); padding-bottom:12px; }
.up-tab{ padding:10px 18px; border-radius:99px; font-weight:800; font-size:.88rem; background:#f6f3ea; color:var(--navy); border:1.5px solid transparent; cursor:pointer; }
.up-tab.is-active{ background:var(--navy); color:#fff; }
.up-panel{ display:none; }
.up-panel.is-active{ display:block; }
.up-field{ margin-bottom:16px; }
.up-field label{ display:block; font-size:.76rem; font-weight:800; letter-spacing:.1em; text-transform:uppercase; color:var(--navy); margin-bottom:6px; }
.up-field input[type=text], .up-field input[type=url], .up-field select, .up-field textarea, .up-field input[type=file]{
  width:100%; padding:12px 15px; border-radius:12px; border:1.5px solid #e2e5ec; background:#fbfcfe; font:inherit; font-size:.94rem; color:var(--navy);
}
.up-field textarea{ min-height:110px; resize:vertical; }
.up-field input:focus, .up-field select:focus, .up-field textarea:focus{ outline:none; border-color:var(--gold); background:#fff; box-shadow:0 0 0 3px rgba(201,162,39,.15); }
.up-row{ display:grid; grid-template-columns:1fr 1fr; gap:14px; }
@media (max-width:640px){ .up-row{ grid-template-columns:1fr; } }
.up-note{ font-size:.82rem; color:var(--muted); margin-top:6px; }
.up-submit{ display:flex; gap:12px; justify-content:flex-end; align-items:center; margin-top:24px; flex-wrap:wrap; }
.up-submit .btn{ padding:14px 28px; border-radius:99px; font-weight:800; border:none; cursor:pointer; }
.btn-gold{ background:linear-gradient(135deg,var(--gold-l),var(--gold)); color:var(--navy); }
.btn-ghost{ background:transparent; color:var(--navy); border:1.5px solid var(--line)!important; }
.up-alert{ padding:12px 18px; border-radius:12px; margin-bottom:20px; font-size:.92rem; }
.up-alert.success{ background:#e6f5ee; color:#0f5132; border:1px solid #badbcc; }
.up-alert.error{ background:#fdeaea; color:#842029; border:1px solid #f5c2c7; }
.cam-box{ position:relative; border-radius:16px; overflow:hidden; background:#03060F; aspect-ratio:16/9; margin-bottom:14px; }
.cam-box video{ width:100%; height:100%; object-fit:cover; }
.cam-controls{ display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px; }
.cam-controls button{ padding:10px 18px; border-radius:99px; font-weight:800; font-size:.86rem; border:none; cursor:pointer; }
.rec-dot{ display:inline-block; width:10px; height:10px; border-radius:50%; background:#e11d48; margin-right:8px; animation:pulse 1s infinite; }
@keyframes pulse{ 0%,100%{opacity:1;} 50%{opacity:.3;} }

/* ── YouTube helper ── */
.yt-helper{
  display:flex; align-items:center; justify-content:space-between; gap:14px;
  margin-top:4px; padding:14px 16px; border-radius:14px;
  background:linear-gradient(120deg, rgba(255,0,0,.04), rgba(10,31,68,.03));
  border:1.5px dashed rgba(10,31,68,.14);
  flex-wrap:wrap;
}
.yt-helper-text{ display:flex; flex-direction:column; gap:2px; min-width:0; }
.yt-helper-text strong{ font-size:.9rem; color:var(--navy); }
.yt-helper-text span{ font-size:.8rem; color:var(--muted); }
.yt-helper-btn{
  display:inline-flex; align-items:center; gap:10px;
  padding:11px 18px; border-radius:99px; font-weight:800; font-size:.86rem;
  background:#fff; color:var(--navy); text-decoration:none;
  border:1.5px solid rgba(255,0,0,.25);
  box-shadow:0 6px 16px -8px rgba(255,0,0,.4);
  transition:transform .15s, box-shadow .2s, border-color .2s;
  white-space:nowrap;
}
.yt-helper-btn:hover{
  transform:translateY(-1px);
  border-color:#FF0000;
  box-shadow:0 10px 22px -8px rgba(255,0,0,.5);
}
.yt-helper-btn:active{ transform:translateY(0); }
.yt-icon{ width:20px; height:20px; flex:none; }
.yt-ext{ width:14px; height:14px; color:var(--muted); flex:none; }

@media (max-width:640px){
  .yt-helper{ flex-direction:column; align-items:stretch; }
  .yt-helper-btn{ justify-content:center; }
}
</style>
@endpush

@section('content')
<div class="up-wrap">
  <header class="up-head">
    <div class="container">
      <h1>Upload a Video Resource</h1>
      <p>Submit a YouTube link, upload a video file, or record from your webcam. All submissions go through review before appearing in the public library.</p>
    </div>
  </header>

  <div class="container">
    <div class="up-card">
      @if(session('success'))
        <div class="up-alert success">{{ session('success') }}</div>
      @endif
      @if($errors->any())
        <div class="up-alert error">
          <strong>Please fix the following:</strong>
          <ul style="margin:8px 0 0 18px;">
            @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
          </ul>
        </div>
      @endif

      <form id="uploadForm" method="POST" action="{{ route('staff.videos.upload.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="source_type" id="sourceType" value="{{ old('source_type', 'youtube') }}">

        {{-- COMMON FIELDS --}}
        <div class="up-row">
          <div class="up-field">
            <label>Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" required maxlength="180" placeholder="e.g. WAEC Biology — Cell Structure">
          </div>
          <div class="up-field">
            <label>Category *</label>
            <input type="text" name="category" value="{{ old('category', 'General') }}" required maxlength="80" placeholder="WAEC Prep, Science, Chapel…">
          </div>
        </div>
        <div class="up-row">
          <div class="up-field">
            <label>Level</label>
            <select name="level">
              <option value="">— Select —</option>
              <option value="JSS" @selected(old('level')==='JSS')>JSS</option>
              <option value="SSS" @selected(old('level')==='SSS')>SSS</option>
              <option value="All" @selected(old('level')==='All')>All Levels</option>
            </select>
          </div>
          <div class="up-field">
            <label>Subject</label>
            <input type="text" name="subject" value="{{ old('subject') }}" maxlength="80" placeholder="e.g. Mathematics">
          </div>
        </div>
        <div class="up-field">
          <label>Description</label>
          <textarea name="description" maxlength="4000" placeholder="What does this video cover?">{{ old('description') }}</textarea>
        </div>

        {{-- SOURCE TABS --}}
        <div class="up-tabs" role="tablist">
          <button type="button" class="up-tab is-active" data-src="youtube">🔗 YouTube Link</button>
          <button type="button" class="up-tab" data-src="file">📁 Upload File</button>
          <button type="button" class="up-tab" data-src="webcam">🎥 Record Webcam</button>
        </div>

        {{-- YOUTUBE --}}
        <div class="up-panel is-active" data-panel="youtube">
          <div class="up-field">
            <label>YouTube URL *</label>
            <input type="url" name="youtube_url" value="{{ old('youtube_url') }}" placeholder="https://www.youtube.com/watch?v=…">
            <p class="up-note">Paste any YouTube link — youtu.be, watch?v=, embed, shorts all work.</p>
          </div>

          {{-- Direct YouTube helper link --}}
          <div class="yt-helper">
            <div class="yt-helper-text">
              <strong>Need to find a video?</strong>
              <span>Search YouTube in a new tab, copy the video URL, and paste it above.</span>
            </div>
            <a href="https://www.youtube.com/results?search_query=WAEC+lesson"
               target="_blank" rel="noopener noreferrer"
               class="yt-helper-btn">
              <svg viewBox="0 0 24 24" aria-hidden="true" class="yt-icon">
                <path fill="#FF0000" d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8z"/>
                <path fill="#fff" d="M9.6 15.6V8.4l6.2 3.6z"/>
              </svg>
              Open YouTube to find a video
              <svg viewBox="0 0 24 24" aria-hidden="true" class="yt-ext">
                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8"/>
              </svg>
            </a>
          </div>
        </div>

        {{-- FILE --}}
        <div class="up-panel" data-panel="file">
          <div class="up-field">
            <label>Video file *</label>
            <input type="file" name="video_file" accept="video/mp4,video/webm,video/quicktime,video/x-matroska">
            <p class="up-note">MP4, WEBM, MOV, MKV — up to 500&nbsp;MB.</p>
          </div>
        </div>

        {{-- WEBCAM --}}
        <div class="up-panel" data-panel="webcam">
          <div class="cam-box"><video id="camPreview" autoplay muted playsinline></video></div>
          <div class="cam-controls">
            <button type="button" id="btnStartCam">▶ Start Camera</button>
            <button type="button" id="btnStartRec" disabled>⏺ Start Recording</button>
            <button type="button" id="btnStopRec" disabled>⏹ Stop</button>
            <span id="recStatus" style="align-self:center; color:#4A5568; font-size:.85rem;"></span>
          </div>
          <video id="recPreview" controls playsinline style="display:none; width:100%; border-radius:14px; margin-bottom:12px; background:#000;"></video>
          <input type="file" name="webcam_blob" id="webcamBlob" style="display:none;">
          <p class="up-note">Recordings are uploaded only after you click “Submit for Review” below.</p>
        </div>

        {{-- THUMBNAIL --}}
        <div class="up-field" style="margin-top:18px;">
          <label>Custom thumbnail (optional)</label>
          <input type="file" name="thumbnail" accept="image/*">
          <p class="up-note">JPG or PNG. Leave empty to use the YouTube thumbnail automatically.</p>
        </div>

        <div class="up-submit">
          <a href="{{ route('video-resources.index') }}" class="btn btn-ghost">Cancel</a>
          <button type="submit" class="btn btn-gold">Submit for Review →</button>
        </div>
      </form>
    </div>
  </div>
  <div style="height: clamp(60px,8vw,100px);"></div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  const tabs   = document.querySelectorAll('.up-tab');
  const panels = document.querySelectorAll('.up-panel');
  const srcIn  = document.getElementById('sourceType');

  tabs.forEach(t => t.addEventListener('click', () => {
    tabs.forEach(x => x.classList.remove('is-active'));
    panels.forEach(p => p.classList.remove('is-active'));
    t.classList.add('is-active');
    const target = t.dataset.src;
    srcIn.value = target;
    document.querySelector(`.up-panel[data-panel="${target}"]`)?.classList.add('is-active');
  }));

  /* ---------- WEBCAM ---------- */
  let stream = null, recorder = null, chunks = [], recBlob = null;
  const camPreview = document.getElementById('camPreview');
  const recPreview = document.getElementById('recPreview');
  const btnStartCam= document.getElementById('btnStartCam');
  const btnStartRec= document.getElementById('btnStartRec');
  const btnStopRec = document.getElementById('btnStopRec');
  const recStatus  = document.getElementById('recStatus');
  const webcamBlob = document.getElementById('webcamBlob');

  btnStartCam.addEventListener('click', async () => {
    try {
      stream = await navigator.mediaDevices.getUserMedia({ video:true, audio:true });
      camPreview.srcObject = stream;
      btnStartRec.disabled = false;
      btnStartCam.disabled = true;
      recStatus.textContent = 'Camera ready.';
    } catch (e) {
      recStatus.textContent = 'Camera access denied.';
    }
  });

  btnStartRec.addEventListener('click', () => {
    if (!stream) return;
    chunks = [];
    const mime = MediaRecorder.isTypeSupported('video/webm;codecs=vp9') ? 'video/webm;codecs=vp9' : 'video/webm';
    recorder = new MediaRecorder(stream, { mimeType: mime });
    recorder.ondataavailable = e => { if (e.data.size) chunks.push(e.data); };
    recorder.onstop = () => {
      recBlob = new Blob(chunks, { type:'video/webm' });
      recPreview.src = URL.createObjectURL(recBlob);
      recPreview.style.display = 'block';
      // attach to hidden input so form submits it
      const file = new File([recBlob], `webcam-${Date.now()}.webm`, { type:'video/webm' });
      const dt = new DataTransfer();
      dt.items.add(file);
      webcamBlob.files = dt.files;
      recStatus.textContent = 'Recording ready — will be uploaded on submit.';
    };
    recorder.start();
    btnStartRec.disabled = true;
    btnStopRec.disabled  = false;
    recStatus.innerHTML = '<span class="rec-dot"></span>Recording…';
  });

  btnStopRec.addEventListener('click', () => {
    if (recorder && recorder.state === 'recording') recorder.stop();
    btnStopRec.disabled = true;
    btnStartRec.disabled = false;
    recStatus.textContent = 'Processing…';
  });

  window.addEventListener('beforeunload', () => {
    if (stream) stream.getTracks().forEach(t => t.stop());
  });

  /* ---------- YOUTUBE HELPER: dynamic search ---------- */
  const ytBtn      = document.querySelector('.yt-helper-btn');
  const subjectIn  = document.querySelector('input[name="subject"]');
  const titleIn    = document.querySelector('input[name="title"]');
  const levelSel   = document.querySelector('select[name="level"]');

  function refreshYtLink(){
    if (!ytBtn) return;
    const parts = [];
    if (levelSel?.value) parts.push(levelSel.value);
    if (subjectIn?.value?.trim()) parts.push(subjectIn.value.trim());
    if (titleIn?.value?.trim()) parts.push(titleIn.value.trim());
    parts.push('lesson');

    const q = encodeURIComponent(parts.join(' '));
    ytBtn.href = `https://www.youtube.com/results?search_query=${q}`;
  }

  [subjectIn, titleIn, levelSel].forEach(el => el?.addEventListener('input', refreshYtLink));
  levelSel?.addEventListener('change', refreshYtLink);
  refreshYtLink();
})();
</script>
@endpush