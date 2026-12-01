@extends('layouts.dashboard')
@section('title', 'Edit Video — Staff')

@push('styles')
<style>
.ed-wrap{ --navy:#0A1F44; --gold:#C9A227; --gold-l:#E8C766; --muted:#4A5568; --line:rgba(10,31,68,.09); }
.ed-head{ background:linear-gradient(120deg, rgba(6,21,48,.96), rgba(10,31,68,.85)); color:#fff; padding: clamp(50px,7vw,80px) 0 clamp(30px,4vw,40px); }
.ed-head h1{ color:#fff; font-size:clamp(1.8rem,3.4vw,2.6rem); }
.ed-head p{ color:#dde4f0; max-width:60ch; margin-top:12px; }
.ed-card{ background:#fff; border-radius:22px; border:1px solid var(--line); padding: clamp(24px,3.4vw,40px); margin-top: clamp(-40px,-4vw,-24px); position:relative; z-index:3; box-shadow:0 30px 60px -30px rgba(10,31,68,.3); }
.ed-row{ display:grid; grid-template-columns:1fr 1fr; gap:14px; }
@media (max-width:640px){ .ed-row{ grid-template-columns:1fr; } }
.ed-field{ margin-bottom:16px; }
.ed-field label{ display:block; font-size:.76rem; font-weight:800; letter-spacing:.1em; text-transform:uppercase; color:var(--navy); margin-bottom:6px; }
.ed-field input[type=text], .ed-field select, .ed-field textarea{ width:100%; padding:12px 15px; border-radius:12px; border:1.5px solid #e2e5ec; background:#fbfcfe; font:inherit; font-size:.94rem; color:var(--navy); }
.ed-field textarea{ min-height:110px; resize:vertical; }
.ed-field input:focus, .ed-field select:focus, .ed-field textarea:focus{ outline:none; border-color:var(--gold); background:#fff; box-shadow:0 0 0 3px rgba(201,162,39,.15); }
.ed-note{ font-size:.82rem; color:var(--muted); margin-top:6px; }
.ed-source{ display:flex; gap:14px; align-items:center; padding:14px 16px; border-radius:12px; background:#f6f3ea; border:1px dashed var(--line); margin-bottom:16px; }
.ed-source .ic{ font-size:1.4rem; }
.ed-source b{ color:var(--navy); }
.ed-source small{ color:var(--muted); display:block; }
.ed-preview{ margin-top:8px; border-radius:12px; overflow:hidden; border:1px solid var(--line); max-width:280px; }
.ed-preview img{ width:100%; display:block; }
.ed-actions{ display:flex; gap:12px; justify-content:flex-end; align-items:center; margin-top:24px; flex-wrap:wrap; }
.ed-actions .btn{ padding:14px 28px; border-radius:99px; font-weight:800; border:none; cursor:pointer; text-decoration:none; }
.btn-gold{ background:linear-gradient(135deg,var(--gold-l),var(--gold)); color:var(--navy); }
.btn-ghost{ background:transparent; color:var(--navy); border:1.5px solid var(--line)!important; }
.ed-alert{ padding:12px 18px; border-radius:12px; margin-bottom:20px; font-size:.92rem; }
.ed-alert.error{ background:#fdeaea; color:#842029; border:1px solid #f5c2c7; }
</style>
@endpush

@section('content')
<div class="ed-wrap">
  <header class="ed-head">
    <div class="container">
      <h1>Edit Video</h1>
      <p>You can edit this video while it's still pending approval. Once approved, it's locked.</p>
    </div>
  </header>

  <div class="container">
    <div class="ed-card">
      @if($errors->any())
        <div class="ed-alert error"><strong>Please fix:</strong><ul style="margin:8px 0 0 18px;">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
      @endif

      <div class="ed-source">
        <div class="ic">
          @if($video->source_type === 'youtube') 🔗
          @elseif($video->source_type === 'webcam') 🎥
          @else 📁
          @endif
        </div>
        <div style="flex:1;">
          <b>{{ ucfirst($video->source_type) }} source</b>
          <small>
            @if($video->source_type === 'youtube')
              {{ $video->youtube_url }}
            @else
              {{ basename($video->file_path ?? '') }}
            @endif
          </small>
        </div>
      </div>

      <form method="POST" action="{{ route('staff.videos.update', $video) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="ed-row">
          <div class="ed-field"><label>Title *</label><input type="text" name="title" value="{{ old('title', $video->title) }}" required maxlength="180"></div>
          <div class="ed-field"><label>Category *</label><input type="text" name="category" value="{{ old('category', $video->category) }}" required maxlength="80"></div>
        </div>

        <div class="ed-row">
          <div class="ed-field">
            <label>Level</label>
            <select name="level">
              <option value="">— Select —</option>
              <option value="JSS" @selected(old('level', $video->level)==='JSS')>JSS</option>
              <option value="SSS" @selected(old('level', $video->level)==='SSS')>SSS</option>
              <option value="All" @selected(old('level', $video->level)==='All')>All Levels</option>
            </select>
          </div>
          <div class="ed-field"><label>Subject</label><input type="text" name="subject" value="{{ old('subject', $video->subject) }}" maxlength="80"></div>
        </div>

        <div class="ed-field"><label>Description</label><textarea name="description" maxlength="4000">{{ old('description', $video->description) }}</textarea></div>

        <div class="ed-field">
          <label>Thumbnail</label>
          <input type="file" name="thumbnail" accept="image/*">
          <p class="ed-note">Leave empty to keep the current thumbnail.</p>
          <div class="ed-preview"><img src="{{ $video->thumbnail_url }}" alt="Current thumbnail" onerror="this.parentElement.style.display='none'"></div>
        </div>

        <div class="ed-actions">
          <a href="{{ route('staff.videos.index') }}" class="btn btn-ghost">Cancel</a>
          <button type="submit" class="btn btn-gold">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
  <div style="height: clamp(60px,8vw,100px);"></div>
</div>
@endsection