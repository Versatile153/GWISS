@extends('layouts.admin')

@section('title', 'Comments, Ratings & Signatures')
@section('page_title', 'Comments, Ratings & Signatures')
@section('page_sub', ($sheet->student->name ?? 'Student') . ' · ' . ($sheet->schoolClass->name ?? '—') . ' · ' . $sheet->term . ', ' . $sheet->session)

@section('page_actions')
  <a href="{{ route('portal.admin.results.sheets') }}" class="btn btn-ghost">Back to list</a>
  <a href="{{ route('portal.admin.results.sheets.show', $sheet) }}" class="btn btn-ghost">View</a>
  <a href="{{ route('portal.admin.results.sheets.print', $sheet) }}" target="_blank" class="btn btn-ghost">Print</a>
@endsection

@push('styles')
<style>
/* Base: nothing on this page may be wider than its parent */
.card, .card form, .student-strip, .tabs, .tab-panel, .save-bar, .rate-row, .field { box-sizing:border-box; min-width:0; max-width:100%; }
.card { overflow-x:hidden; overflow-x:clip; /* clip keeps the sticky Save bar working */ }

/* Student strip */
.student-strip { display:flex; align-items:center; gap:14px; flex-wrap:wrap; padding:18px 22px; border-bottom:1px solid var(--line); }
.student-strip .avatar { width:44px; height:44px; border-radius:50%; background:var(--brand-navy); color:#fff; display:grid; place-items:center; font-weight:700; font-size:.9rem; flex:none; }
.student-strip .who { display:flex; flex-direction:column; min-width:0; }
.student-strip .who strong { color:var(--ink); font-size:1rem; line-height:1.25; overflow-wrap:anywhere; }
.student-strip .who small { color:var(--muted); font-size:.76rem; }
.student-strip .badges { margin-left:auto; display:flex; gap:8px; flex-wrap:wrap; min-width:0; }
.chip { display:inline-flex; align-items:center; gap:6px; padding:4px 10px; border-radius:999px; font-size:.72rem; font-weight:700; background:var(--bg-tint); border:1px solid var(--line); color:var(--muted); overflow-wrap:anywhere; }
.chip.published { background:#ecfdf5; border-color:#a7f3d0; color:#047857; }
.chip.draft { background:#fffbeb; border-color:#fde68a; color:#b45309; }

/* Tabs */
.tabs { display:flex; gap:4px; flex-wrap:wrap; padding:12px 22px 0; border-bottom:1px solid var(--line); background:var(--bg-tint); }
.tab-btn { border:0; background:transparent; padding:10px 16px; font-weight:600; font-size:.85rem; color:var(--muted); cursor:pointer; border-bottom:3px solid transparent; margin-bottom:-1px; white-space:nowrap; }
.tab-btn:hover { color:var(--ink); }
.tab-btn.active { color:var(--brand-navy); border-bottom-color:var(--brand-navy); }
.tab-btn .dot { display:inline-block; width:7px; height:7px; border-radius:50%; background:#10b981; margin-left:6px; vertical-align:middle; }
.tab-panel { display:none; padding:22px; }
.tab-panel.active { display:block; }

/* Comment fields */
.field label { display:block; font-size:.72rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:6px; }
.field textarea { display:block; width:100%; max-width:100%; box-sizing:border-box; min-height:110px; padding:12px 14px; border:1px solid var(--line); border-radius:10px; background:var(--card); font:inherit; font-size:.9rem; resize:vertical; }
.field textarea:focus { outline:none; border-color:var(--brand-navy); box-shadow:0 0 0 3px rgba(11,31,68,.08); }
.field small { display:block; margin-top:5px; color:var(--muted); font-size:.75rem; }
.field + .field { margin-top:20px; }

/* Ratings */
.scale-note { font-size:.78rem; color:var(--muted); margin-bottom:10px; padding:10px 14px; background:var(--bg-tint); border-radius:8px; line-height:1.6; overflow-wrap:anywhere; }
.scale-note b { color:var(--ink); }
.rate-row { display:flex; align-items:center; gap:14px; padding:10px 4px; border-bottom:1px solid var(--line); }
.rate-row:last-child { border-bottom:0; }
.rate-name { flex:1; min-width:0; font-weight:600; font-size:.9rem; color:var(--ink); overflow-wrap:anywhere; }
.seg { display:inline-flex; gap:6px; max-width:100%; }
.seg-opt { position:relative; display:block; cursor:pointer; min-width:0; }
.seg-opt input { position:absolute; inset:0; width:100%; height:100%; margin:0; opacity:0; cursor:pointer; }
.seg-opt span { display:grid; place-items:center; min-width:42px; height:38px; border:1px solid var(--line); border-radius:10px; background:var(--card); font-weight:700; font-size:.85rem; color:var(--muted); transition:background .12s, border-color .12s, color .12s; }
.seg-opt:hover span { border-color:var(--brand-navy); color:var(--brand-navy); }
.seg-opt input:checked + span { background:var(--brand-navy); border-color:var(--brand-navy); color:#fff; }
.seg-opt input:focus-visible + span { outline:2px solid var(--brand-navy); outline-offset:2px; }
.rate-row .clear { background:none; border:0; color:var(--muted); font-size:.74rem; cursor:pointer; text-decoration:underline; padding:8px 4px; min-width:44px; }
.rate-row .clear:hover { color:var(--ink); }

/* Signatures */
.sig-block { padding:16px; border:1px solid var(--line); border-radius:12px; background:var(--card); }
.sig-block + .sig-block { margin-top:16px; }
.sig-block > label.sig-title { display:block; font-size:.72rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:4px; }
.sig-block .sig-scope { display:block; font-size:.75rem; color:var(--muted); margin-bottom:12px; }
.sig-preview { display:inline-block; max-width:100%; padding:10px 18px; margin-bottom:8px; border:1px dashed var(--line); border-radius:10px; background:#fff; }
.sig-preview img { display:block; max-height:64px; max-width:100%; object-fit:contain; }
.sig-empty { display:block; margin-bottom:10px; font-size:.8rem; color:var(--muted); }
.sig-remove { display:flex; align-items:center; gap:8px; margin:0 0 12px; font-size:.82rem; font-weight:500; color:var(--ink); cursor:pointer; }
.sig-remove input { width:16px; height:16px; margin:0; }
.sig-block input[type=file] { display:block; width:100%; max-width:100%; font-size:.85rem; }
.sig-file-hint { display:block; margin-top:6px; font-size:.74rem; color:var(--muted); }

/* Save bar and errors */
.save-bar { display:flex; gap:14px; align-items:flex-end; flex-wrap:wrap; padding:16px 22px; border-top:1px solid var(--line); background:var(--bg-tint); }
.save-bar .field { min-width:200px; }
.save-bar select { display:block; box-sizing:border-box; height:40px; width:100%; max-width:100%; padding:0 12px; border-radius:10px; border:1px solid var(--line); background:var(--card); }
.form-errors { margin:20px 22px 0; padding:12px 16px; border-radius:10px; background:#fef2f2; color:#991b1b; font-size:.85rem; overflow-wrap:anywhere; }
.form-errors ul { margin:6px 0 0 18px; }

/* Tablet */
@media (max-width:900px){
  .student-strip, .tab-panel, .save-bar, .tabs { padding-left:18px; padding-right:18px; }
  .form-errors { margin-left:18px; margin-right:18px; }
}

/* Phone */
@media (max-width:700px){
  html, body { overflow-x:hidden; overflow-x:clip; }
  .card { width:100%; }
  .student-strip { padding:14px 16px; gap:12px; }
  .student-strip .badges { margin-left:0; width:100%; }
  .tabs { width:100%; flex-wrap:nowrap; overflow-x:auto; overscroll-behavior-x:contain; -webkit-overflow-scrolling:touch; padding:10px 12px 0; scrollbar-width:none; }
  .tabs::-webkit-scrollbar { display:none; }
  .tab-btn { flex:none; padding:10px 14px; font-size:.82rem; }
  .tab-panel { padding:16px; }
  .form-errors { margin:14px 16px 0; }
  /* 16px inputs stop iOS from zooming when focused */
  .field textarea, .save-bar select { font-size:16px; }
  .field textarea { min-height:130px; }
  .rate-row { flex-wrap:wrap; gap:6px 8px; padding:12px 0; }
  .rate-name { order:1; flex:1 1 0; }
  .rate-row .clear { order:2; }
  .seg { order:3; width:100%; gap:8px; }
  .seg-opt { flex:1 1 0; }
  .seg-opt span { min-width:0; height:46px; font-size:.95rem; }
  .sig-block { padding:14px; }
  .sig-block input[type=file] { font-size:16px; }
  .save-bar { display:grid; grid-template-columns:1fr 1fr; gap:10px; position:sticky; bottom:0; z-index:5; padding:12px 16px calc(12px + env(safe-area-inset-bottom, 0px)); box-shadow:0 -6px 16px -10px rgba(11,31,68,.25); }
  .save-bar .field { grid-column:1 / -1; min-width:0; }
  .save-bar .btn { width:100%; min-height:44px; text-align:center; justify-content:center; box-sizing:border-box; }
}

/* Small phones */
@media (max-width:380px){
  .tab-panel { padding:12px; }
  .tab-btn { padding:9px 11px; font-size:.78rem; }
  .seg { gap:6px; }
}
</style>
@endpush

@section('content')
@php
    $studentName = $sheet->student->name ?? '—';
    $adm         = $sheet->student?->studentRecord?->admission_number;
    $initials    = collect(explode(' ', trim($studentName)))->filter()->take(2)
                    ->map(fn ($n) => mb_strtoupper(mb_substr($n, 0, 1)))->implode('') ?: '?';
    $isPublished = $sheet->status === 'published';

    // Passed in by ResultSheetController@edit (null when nothing has been uploaded yet)
    $teacherSignature   = $teacherSignature   ?? null;
    $principalSignature = $principalSignature ?? null;

    $scaleLabels = [5 => 'Excellent', 4 => 'Very Good', 3 => 'Good', 2 => 'Fair', 1 => 'Poor'];

    // Re-open the tab that has a validation error (so it isn't hidden)
    $activeTab = 'comments';
    foreach ($traits as $group => $list) {
        if ($errors->has($group) || collect($errors->keys())->contains(fn ($k) => str_starts_with($k, $group . '.'))) {
            $activeTab = $group;
            break;
        }
    }
    if ($errors->has('teacher_comment') || $errors->has('principal_comment')) {
        $activeTab = 'comments';
    }
    if ($errors->has('teacher_signature') || $errors->has('principal_signature')) {
        $activeTab = 'signatures';
    }
@endphp

@include('admin.results._flash')

<div class="card">

  {{-- Student strip --}}
  <div class="student-strip">
    <span class="avatar">{{ $initials }}</span>
    <span class="who">
      <strong>{{ $studentName }}</strong>
      <small>{{ $adm ?: 'No admission number' }}</small>
    </span>
    <span class="badges">
      <span class="chip">{{ $sheet->schoolClass->name ?? '—' }}</span>
      <span class="chip">{{ $sheet->term }} · {{ $sheet->session }}</span>
      <span class="chip {{ $isPublished ? 'published' : 'draft' }}">{{ $isPublished ? 'Published' : 'Not published' }}</span>
    </span>
  </div>

  <form method="POST" action="{{ route('portal.admin.results.sheets.update', $sheet) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @if($errors->any())
      <div class="form-errors">
        Please fix the following:
        <ul>
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Tabs --}}
    <div class="tabs" role="tablist">
      <button type="button" role="tab" class="tab-btn {{ $activeTab === 'comments' ? 'active' : '' }}"
              data-tab="comments" aria-selected="{{ $activeTab === 'comments' ? 'true' : 'false' }}">Comments</button>

      @foreach($traits as $group => $list)
        <button type="button" role="tab" class="tab-btn {{ $activeTab === $group ? 'active' : '' }}"
                data-tab="{{ $group }}" aria-selected="{{ $activeTab === $group ? 'true' : 'false' }}">
          {{ ucfirst($group) }}
          @if(!empty($sheet->{$group}))
            <span class="dot" title="Ratings entered"></span>
          @endif
        </button>
      @endforeach

      <button type="button" role="tab" class="tab-btn {{ $activeTab === 'signatures' ? 'active' : '' }}"
              data-tab="signatures" aria-selected="{{ $activeTab === 'signatures' ? 'true' : 'false' }}">
        Signatures
        @if($teacherSignature || $principalSignature)
          <span class="dot" title="Signature uploaded"></span>
        @endif
      </button>
    </div>

    {{-- COMMENTS --}}
    <div class="tab-panel {{ $activeTab === 'comments' ? 'active' : '' }}" id="tab-comments" role="tabpanel">
      <div class="field">
        <label for="teacher_comment">Class Teacher's Comment</label>
        <textarea id="teacher_comment" name="teacher_comment" maxlength="500"
                  placeholder="Leave blank to use the automatic comment based on the student's average">{{ old('teacher_comment', $sheet->teacher_comment) }}</textarea>
        <small>Leave blank to use the automatic comment. Max 500 characters.</small>
      </div>

      <div class="field">
        <label for="principal_comment">Principal's Comment</label>
        <textarea id="principal_comment" name="principal_comment" maxlength="500"
                  placeholder="Leave blank to use the automatic comment based on the student's average">{{ old('principal_comment', $sheet->principal_comment) }}</textarea>
        <small>Leave blank to use the automatic comment. Max 500 characters.</small>
      </div>
    </div>

    {{-- RATINGS --}}
    @foreach($traits as $group => $list)
      <div class="tab-panel {{ $activeTab === $group ? 'active' : '' }}" id="tab-{{ $group }}" role="tabpanel">
        <p class="scale-note">
          @foreach($scaleLabels as $n => $label)
            <b>{{ $n }}</b> {{ $label }}
            @if(! $loop->last)
              ·
            @endif
          @endforeach
        </p>

        @foreach($list as $trait)
          @php
              $current = old("{$group}.{$trait}", data_get($sheet->{$group}, $trait));
          @endphp
          <div class="rate-row">
            <span class="rate-name">{{ $trait }}</span>

            <div class="seg" role="radiogroup" aria-label="{{ $trait }}">
              @foreach($scaleLabels as $n => $label)
                <label class="seg-opt" title="{{ $n }} – {{ $label }}">
                  <input type="radio" name="{{ $group }}[{{ $trait }}]" value="{{ $n }}"
                         @checked((string) $current === (string) $n)>
                  <span>{{ $n }}</span>
                </label>
              @endforeach
            </div>

            <button type="button" class="clear" data-clear>clear</button>
          </div>
        @endforeach
      </div>
    @endforeach

    {{-- SIGNATURES --}}
    <div class="tab-panel {{ $activeTab === 'signatures' ? 'active' : '' }}" id="tab-signatures" role="tabpanel">
      <p class="scale-note">
        Use a PNG with a transparent background if you can (JPG or WebP also work, max 1 MB).
        The class teacher signature is saved for <b>the whole class</b>; the principal signature is saved for <b>the whole school</b>.
        Leave a signature empty to keep a blank line for signing by hand.
      </p>

      {{-- Class teacher --}}
      <div class="sig-block">
        <label class="sig-title" for="teacher_signature">Class Teacher's Signature</label>
        <span class="sig-scope">Applies to every student in {{ $sheet->schoolClass->name ?? 'this class' }}</span>

        @if($teacherSignature)
          <div class="sig-preview"><img src="{{ $teacherSignature }}" alt="Class teacher signature"></div>
          <label class="sig-remove">
            <input type="checkbox" name="remove_teacher_signature" value="1"> Remove this signature
          </label>
        @else
          <span class="sig-empty">No signature uploaded yet.</span>
        @endif

        <input type="file" id="teacher_signature" name="teacher_signature" accept="image/png,image/jpeg,image/webp">
        <span class="sig-file-hint">{{ $teacherSignature ? 'Choose a new file to replace the current one.' : 'Choose an image file.' }}</span>
      </div>

      {{-- Principal --}}
      <div class="sig-block">
        <label class="sig-title" for="principal_signature">Principal's Signature</label>
        <span class="sig-scope">Applies to every report card in the school</span>

        @if($principalSignature)
          <div class="sig-preview"><img src="{{ $principalSignature }}" alt="Principal signature"></div>
          <label class="sig-remove">
            <input type="checkbox" name="remove_principal_signature" value="1"> Remove this signature
          </label>
        @else
          <span class="sig-empty">No signature uploaded yet.</span>
        @endif

        <input type="file" id="principal_signature" name="principal_signature" accept="image/png,image/jpeg,image/webp">
        <span class="sig-file-hint">{{ $principalSignature ? 'Choose a new file to replace the current one.' : 'Choose an image file.' }}</span>
      </div>
    </div>

    {{-- Save bar --}}
    <div class="save-bar">
      <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="not_published" @selected(old('status', $sheet->status) !== 'published')>Not published</option>
          <option value="published" @selected(old('status', $sheet->status) === 'published')>Published</option>
        </select>
      </div>
      <button type="submit" class="btn btn-gold">Save changes</button>
      <a href="{{ route('portal.admin.results.sheets') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>

<script>
(function () {
  var tabs   = document.querySelectorAll('.tab-btn');
  var panels = document.querySelectorAll('.tab-panel');

  function show(btn) {
    tabs.forEach(function (b) { b.classList.remove('active'); b.setAttribute('aria-selected', 'false'); });
    panels.forEach(function (p) { p.classList.remove('active'); });
    btn.classList.add('active');
    btn.setAttribute('aria-selected', 'true');
    document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
    // keep the active tab visible when the tab bar scrolls sideways on phones
    btn.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' });
  }

  tabs.forEach(function (btn) {
    btn.addEventListener('click', function () { show(btn); });
  });

  document.querySelectorAll('[data-clear]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      btn.closest('.rate-row').querySelectorAll('input[type=radio]').forEach(function (r) { r.checked = false; });
    });
  });

  // Warn before uploading a signature that is too large (server limit is 1 MB)
  document.querySelectorAll('input[type=file]').forEach(function (input) {
    input.addEventListener('change', function () {
      var f = input.files && input.files[0];
      if (f && f.size > 1024 * 1024) {
        alert('That file is larger than 1 MB. Please choose a smaller image.');
        input.value = '';
      }
    });
  });
})();
</script>
@endsection