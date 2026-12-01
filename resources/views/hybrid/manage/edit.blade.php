@extends('layouts.hybrid-exam')

@section('title', 'Edit Paper')
@section('page_title', $paper->title)
@section('page_sub', $paper->subject.' for '.$paper->class_level.'. '.$paper->questions->count().' '.\Illuminate\Support\Str::plural('question', $paper->questions->count()).', '.$paper->totalMarks().' marks.')

@push('styles')
<style>
  .eb-actions{display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;background:var(--surface);border:1px solid var(--line);border-radius:var(--r-md);padding:14px 18px;margin-bottom:20px}
  .eb-actions-btns{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
  .eb-actions form{margin:0}
  .eb-actions button:disabled{opacity:.5;cursor:not-allowed}
  .eb-layout{display:grid;grid-template-columns:minmax(0,1fr) 380px;gap:24px;align-items:start}
  .eb-side{display:flex;flex-direction:column;gap:18px}
  .eb-add,.eb-import{padding:22px;overflow:visible}
  .eb-add h2,.eb-import h2{font:700 1.4rem/1.2 var(--font-head);margin:0 0 16px}
  .eb-import details{margin-top:14px;font-size:.84rem;color:var(--muted)}
  .eb-import summary{cursor:pointer;font-weight:600;color:var(--navy)}
  .eb-import dl{margin:10px 0 0;display:grid;grid-template-columns:auto 1fr;gap:6px 12px}
  .eb-import dt{font-weight:600;color:var(--navy)}
  .eb-import dd{margin:0}
  .err-list{max-height:220px;overflow-y:auto;margin:8px 0 0;padding-left:18px}
  .q-card{background:var(--surface);border:1px solid var(--line);border-radius:var(--r-md);padding:18px 20px;margin-bottom:10px}
  .q-head{display:flex;align-items:center;gap:10px;margin-bottom:8px}
  .q-no{font:700 1.2rem/1 var(--font-head)}
  .q-prompt{margin:0;line-height:1.65;white-space:pre-line}
  .q-opts{list-style:none;margin:12px 0 0;padding:0;display:grid;gap:6px;font-size:.88rem;color:var(--muted)}
  .q-opts li{padding:7px 12px;border-radius:var(--r-sm);border:1px solid var(--line)}
  .q-opts li.ok{background:#eaf5ef;border-color:#bfe0cf;color:#1d5c43;font-weight:600}
  .opt-row{display:flex;gap:10px;align-items:center;margin-bottom:8px}
  .opt-row input[type=radio]{accent-color:var(--navy);width:18px;height:18px;flex:none}
  @media(max-width:980px){.eb-layout{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
  @if (session('ok'))<div class="alert alert-ok" role="status">{{ session('ok') }}</div>@endif

  @if ($errors->any())
    <div class="alert alert-err" role="alert">
      Fix the following:
      <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      @if (session('import_errors'))
        <ul class="err-list">@foreach (session('import_errors') as $e)<li>{{ $e }}</li>@endforeach</ul>
      @endif
    </div>
  @endif

  {{-- Paper actions --}}
  <div class="eb-actions">
    <div>
      <span class="tag">{{ ucfirst($paper->status) }}</span>
      @if ($paper->status === 'draft' && $paper->questions->isEmpty())
        <span class="hint">Add at least one question to enable publishing.</span>
      @endif
    </div>

    <div class="eb-actions-btns">
      <a href="{{ route('staff.hybrid.papers.index') }}" class="btn btn-ghost">All papers</a>

      @if ($paper->questions->isNotEmpty() && \Illuminate\Support\Facades\Route::has('staff.hybrid.papers.preview'))
        <form method="POST" action="{{ route('staff.hybrid.papers.preview', $paper) }}">
          @csrf
          <button type="submit" class="btn btn-ghost">Preview as student</button>
        </form>
      @endif

      @if ($paper->status === 'draft')
        <form method="POST" action="{{ route('staff.hybrid.papers.publish', $paper) }}">
          @csrf
          <button type="submit" class="btn btn-gold" @disabled($paper->questions->isEmpty())>Publish exam</button>
        </form>
      @elseif ($paper->status === 'published')
        <form method="POST" action="{{ route('staff.hybrid.papers.close', $paper) }}"
              onsubmit="return confirm('Close this exam? Students will no longer be able to start it.')">
          @csrf
          <button type="submit" class="btn btn-ghost">Close exam</button>
        </form>
      @endif
    </div>
  </div>

  {{-- Admin only: who set this paper and grades it --}}
  @if (isset($teachers) && $teachers->isNotEmpty() && \Illuminate\Support\Facades\Route::has('staff.hybrid.papers.assign'))
    <form method="POST" action="{{ route('staff.hybrid.papers.assign', $paper) }}" class="eb-actions">
      @csrf
      <label for="teacherId" class="label" style="margin:0">Assigned staff (can grade this paper)</label>
      <div class="eb-actions-btns">
        <select id="teacherId" name="teacher_id" required class="select" style="width:auto;min-width:240px;max-width:100%">
          <option value="">Choose staff</option>
          @foreach ($teachers as $teacher)
            <option value="{{ $teacher->id }}" @selected((int) $paper->created_by === (int) $teacher->id)>{{ $teacher->name }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-navy">Assign</button>
      </div>
    </form>
  @endif

  <div class="eb-layout">

    {{-- Questions --}}
    <section aria-label="Questions">
      @forelse ($paper->questions as $q)
        <article class="q-card">
          <div class="q-head">
            <span class="q-no">Question {{ $loop->iteration }}</span>
            <span class="tag">{{ $q->type === 'mcq' ? 'Multiple choice' : ($q->type === 'theory' ? 'Theory' : 'Practical') }}</span>
            <span class="tag">{{ $q->marks }} {{ \Illuminate\Support\Str::plural('mark', $q->marks) }}</span>
          </div>
          <p class="q-prompt">{{ $q->prompt }}</p>
          @if ($q->type === 'mcq')
            <ul class="q-opts">
              @foreach ($q->options as $o)
                <li @class(['ok' => $o->is_correct])>{{ $o->label }}. {{ $o->option_text }} @if ($o->is_correct) (correct answer) @endif</li>
              @endforeach
            </ul>
          @endif
        </article>
      @empty
        <div class="panel"><div class="empty">
          <b>No questions yet</b>
          Use the form to add your first question. You need at least one before you can publish.
        </div></div>
      @endforelse
    </section>

    <div class="eb-side">

      {{-- Add question --}}
      <form method="POST" action="{{ route('staff.hybrid.papers.questions', $paper) }}" class="panel eb-add">
        @csrf
        <h2>Add question</h2>

        <div class="grid-2" style="grid-template-columns:2fr 1fr;gap:12px">
          <div class="field">
            <label for="qType">Type</label>
            <select name="type" id="qType" required class="select">
              <option value="mcq" @selected(old('type', 'mcq') === 'mcq')>Multiple choice</option>
              <option value="theory" @selected(old('type') === 'theory')>Theory / essay</option>
              <option value="practical" @selected(old('type') === 'practical')>Practical (file upload)</option>
            </select>
          </div>
          <div class="field">
            <label for="qMarks">Marks</label>
            <input id="qMarks" type="number" name="marks" value="{{ old('marks', 1) }}" min="1" required class="input">
          </div>
        </div>

        <div class="field">
          <label for="qPrompt">Question</label>
          <textarea id="qPrompt" name="prompt" required rows="4" class="textarea @error('prompt') is-invalid @enderror">{{ old('prompt') }}</textarea>
        </div>

        <div id="mcqFields">
          <span class="label">Options. Select the correct one.</span>
          @for ($i = 0; $i < 4; $i++)
            <div class="opt-row">
              <input type="radio" name="correct_index" value="{{ $i }}" aria-label="Mark option {{ chr(65 + $i) }} as correct" @checked((int) old('correct_index', 0) === $i)>
              <input type="text" name="options[{{ $i }}][text]" value="{{ old("options.$i.text") }}" placeholder="Option {{ chr(65 + $i) }}" class="input" style="padding:9px 12px">
            </div>
          @endfor
        </div>

        <div id="practicalFields" class="field" style="display:none">
          <label for="qAccept">Accepted file types</label>
          <input id="qAccept" type="text" name="practical_accept" value="{{ old('practical_accept', 'pdf,jpg,png') }}" placeholder="pdf,jpg,png" class="input">
          <div class="hint">Separate types with commas.</div>
        </div>

        <button type="submit" class="btn btn-navy btn-block" style="margin-top:8px"><svg class="i"><use href="#i-plus"/></svg> Add question</button>
      </form>

      {{-- Import from Excel --}}
      <section class="panel eb-import" aria-labelledby="import-h">
        <h2 id="import-h">Import from Excel</h2>

        @if ($paper->status === 'draft')
          <form method="POST" action="{{ route('staff.hybrid.papers.import', $paper) }}" enctype="multipart/form-data">
            @csrf
            <p class="hint" style="margin:0 0 14px">Add many questions at once. One sheet can hold multiple choice, theory and practical questions together.</p>

            <div class="field">
              <label for="importFile">Excel or CSV file</label>
              <input id="importFile" type="file" name="import_file" accept=".xlsx,.xls,.csv" required class="input @error('import_file') is-invalid @enderror">
              <div class="hint">.xlsx, .xls or .csv. Up to 500 questions and 5 MB.</div>
            </div>

            <button type="submit" class="btn btn-gold btn-block"><svg class="i"><use href="#i-file"/></svg> Upload questions</button>
            <a href="{{ route('staff.hybrid.papers.template') }}" class="btn btn-ghost btn-block" style="margin-top:8px">Download template</a>
          </form>

          <details>
            <summary>How to fill the sheet</summary>
            <dl>
              <dt>type</dt><dd>mcq, theory or practical</dd>
              <dt>question</dt><dd>The question text</dd>
              <dt>marks</dt><dd>Whole number. Blank means 1</dd>
              <dt>option_a to option_e</dt><dd>MCQ only. At least two</dd>
              <dt>correct</dt><dd>MCQ only. Letter A to E</dd>
              <dt>accepted_files</dt><dd>Practical only, e.g. pdf,jpg,png</dd>
            </dl>
          </details>
        @else
          <p class="hint" style="margin:0">Importing is only available while the paper is a draft.</p>
        @endif
      </section>

    </div>{{-- /.eb-side --}}

  </div>
@endsection

@push('scripts')
<script>
(function () {
  var type = document.getElementById('qType');
  function sync() {
    document.getElementById('mcqFields').style.display = type.value === 'mcq' ? 'block' : 'none';
    document.getElementById('practicalFields').style.display = type.value === 'practical' ? 'block' : 'none';
  }
  type.addEventListener('change', sync);
  sync();
})();
</script>
@endpush