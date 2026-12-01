@extends('layouts.hybrid-exam')

@section('title', $paper->title . ' — Exam')
@section('body-class', 'exam-mode')
@section('attempt-id', $attempt->id)
@section('remaining', $remaining)

@section('content')
  {{-- ================= TOP BAR ================= --}}
  <header class="ex-top">
    <div>
      <h1>{{ $paper->title }}</h1>
      <div style="font-size:.78rem;opacity:.75;margin-top:2px">
        {{ $paper->subject }} · {{ $paper->class_level }} · {{ ucfirst($paper->term) }} Term · {{ $paper->session }}
      </div>
    </div>
    <div style="display:flex;align-items:center;gap:12px">
      <span class="ex-saved" id="saveState">All changes saved</span>
      <div class="timer" id="timer">--:--:--</div>
    </div>
  </header>

  {{-- ================= BODY ================= --}}
  <div class="ex-body">
    {{-- LEFT: question grid --}}
    <aside class="ex-nav">
      <h4>Questions</h4>
      <div class="grid" id="qGrid">
        @foreach ($paper->questions as $i => $q)
          @php
            $saved    = $answers[$q->id] ?? null;
            $answered = $saved && (
                $saved->selected_option_id !== null ||
                filled($saved->theory_answer) ||
                filled($saved->practical_file_path)
            );
            $flagged  = (bool) ($saved->is_flagged ?? false);
          @endphp
          <button type="button"
                  class="qbtn {{ $answered ? 'answered' : '' }} {{ $i === 0 ? 'current' : '' }} {{ $flagged ? 'flagged' : '' }}"
                  data-index="{{ $i }}"
                  data-qid="{{ $q->id }}"
                  title="Question {{ $i + 1 }} ({{ $q->marks }} mark{{ $q->marks > 1 ? 's' : '' }})">
            {{ $i + 1 }}
          </button>
        @endforeach
      </div>

      <div style="border-top:1px solid var(--line);padding-top:14px;margin-top:8px">
        <h4>Legend</h4>
        <div style="display:flex;flex-direction:column;gap:8px;font-size:.78rem;color:var(--fg-muted)">
          <div style="display:flex;align-items:center;gap:8px">
            <span style="display:inline-block;width:14px;height:14px;border-radius:4px;background:var(--navy)"></span>
            Answered
          </div>
          <div style="display:flex;align-items:center;gap:8px">
            <span style="display:inline-block;width:14px;height:14px;border-radius:4px;background:#fff;border:1px solid var(--line)"></span>
            Unanswered
          </div>
          <div style="display:flex;align-items:center;gap:8px">
            <span style="display:inline-block;width:14px;height:14px;border-radius:4px;background:#fff;border:1px solid var(--gold);box-shadow:0 0 0 2px rgba(212,175,55,.3)"></span>
            Current
          </div>
        </div>
      </div>

      <button type="button"
              id="submitBtn"
              class="ex-btn ex-btn-gold"
              style="width:100%;margin-top:20px">
        Submit Exam
      </button>
    </aside>

    {{-- RIGHT: question card --}}
    <main class="ex-main">
      <div class="ex-progress"><div id="progressBar" style="width:0%"></div></div>

      <div class="ex-meta">
        <span class="ex-badge" id="qCounter">Question 1 of {{ $paper->questions->count() }}</span>
        <span class="ex-badge" id="qType">MCQ</span>
        <span class="ex-badge" id="qMarks">{{ $paper->questions->first()->marks ?? 0 }} marks</span>
      </div>

      <div id="questionHost">
        @foreach ($paper->questions as $i => $q)
          @php $saved = $answers[$q->id] ?? null; @endphp
          <section class="ex-card question-block"
                   data-index="{{ $i }}"
                   data-qid="{{ $q->id }}"
                   data-type="{{ $q->type }}"
                   data-marks="{{ $q->marks }}"
                   style="{{ $i === 0 ? '' : 'display:none' }}">

            <p class="ex-q">{{ $q->prompt }}</p>

            {{-- MCQ --}}
            @if ($q->type === 'mcq')
              <div class="options">
                @foreach ($q->options as $opt)
                  @php
                    $picked = $saved && (int) $saved->selected_option_id === (int) $opt->id;
                  @endphp
                  <label class="ex-opt {{ $picked ? 'picked' : '' }}">
                    <input type="radio"
                           name="q_{{ $q->id }}"
                           value="{{ $opt->id }}"
                           data-qid="{{ $q->id }}"
                           {{ $picked ? 'checked' : '' }}>
                    <span><b>{{ $opt->label }}.</b> {{ $opt->option_text }}</span>
                  </label>
                @endforeach
              </div>

            {{-- Theory --}}
            @elseif ($q->type === 'theory')
              <textarea class="ex-textarea"
                        data-qid="{{ $q->id }}"
                        placeholder="Type your answer here…">{{ $saved->theory_answer ?? '' }}</textarea>

            {{-- Practical --}}
            @elseif ($q->type === 'practical')
              <p style="color:var(--fg-muted);font-size:.88rem;margin:0 0 12px">
                Upload your practical work (image or PDF). Accepted extension:
                <b>{{ $q->practical_accept ?? 'any' }}</b>
              </p>
              <input type="file"
                     data-qid="{{ $q->id }}"
                     accept="image/*,application/pdf"
                     style="display:block;margin-bottom:12px">
              <p class="file-current"
                 data-qid="{{ $q->id }}"
                 style="font-size:.82rem;color:var(--fg-muted){{ filled($saved->practical_file_path ?? null) ? '' : ';display:none' }}">
                Current file: <b>{{ $saved?->practical_file_path ? basename($saved->practical_file_path) : '' }}</b>
              </p>
            @endif

            {{-- Navigate --}}
            <div class="ex-toolbar">
              <div style="display:flex;gap:8px">
                <button type="button" class="ex-btn ex-btn-ghost prevBtn" {{ $i === 0 ? 'disabled' : '' }}>
                  ← Previous
                </button>
                <button type="button"
                        class="ex-btn {{ ($saved->is_flagged ?? false) ? 'ex-btn-flag' : '' }} flagBtn"
                        data-qid="{{ $q->id }}"
                        data-flagged="{{ ($saved->is_flagged ?? false) ? '1' : '0' }}">
                  {{ ($saved->is_flagged ?? false) ? 'Flagged' : 'Flag' }}
                </button>
              </div>
              @if ($i < $paper->questions->count() - 1)
                <button type="button" class="ex-btn ex-btn-navy nextBtn">
                  Next →
                </button>
              @endif
            </div>
          </section>
        @endforeach
      </div>

      {{-- Hidden fallback submit form --}}
      <form id="submitForm" method="POST" action="{{ route('hybrid.attempts.submit', $attempt) }}" style="display:none">
        @csrf
      </form>
    </main>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  // ---------- state ----------
  var state = {
    attemptId: window.HYBRID.attemptId,
    csrf:      window.HYBRID.csrf,
    remaining: Number(window.HYBRID.remaining || 0),
    current:   0,
    total:     {{ $paper->questions->count() }},
    saveTimer: null,
    submitting: false
  };

  var $  = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.from((r || document).querySelectorAll(s)); };

  var blocks     = $$('.question-block');
  var qbtns      = $$('.qbtn');
  var timerEl    = $('#timer');
  var saveState  = $('#saveState');
  var progress   = $('#progressBar');
  var qCounter   = $('#qCounter');
  var qType      = $('#qType');
  var qMarks     = $('#qMarks');
  var submitBtn  = $('#submitBtn');
  var submitForm = $('#submitForm');

  // ---------- timer ----------
  function fmt(sec) {
    if (sec < 0) sec = 0;
    var h = Math.floor(sec / 3600);
    var m = Math.floor((sec % 3600) / 60);
    var s = sec % 60;
    return String(h).padStart(2, '0') + ':' +
           String(m).padStart(2, '0') + ':' +
           String(s).padStart(2, '0');
  }
  function tickTimer() {
    state.remaining--;
    if (state.remaining <= 60) timerEl.classList.add('warn');
    timerEl.textContent = fmt(state.remaining);
    if (state.remaining <= 0) {
      clearInterval(window._tick);
      if (!state.submitting) {
        state.submitting = true;
        alert('Time is up. Your exam will be submitted now.');
        doSubmit();
      }
    }
  }
  timerEl.textContent = fmt(state.remaining);
  if (state.remaining <= 60) timerEl.classList.add('warn');
  window._tick = setInterval(tickTimer, 1000);

  // ---------- navigation ----------
  function showIndex(idx) {
    if (idx < 0 || idx >= blocks.length) return;
    state.current = idx;
    blocks.forEach(function (b, i) { b.style.display = i === idx ? '' : 'none'; });
    qbtns.forEach(function (b, i) { b.classList.toggle('current', i === idx); });

    var block = blocks[idx];
    qCounter.textContent = 'Question ' + (idx + 1) + ' of ' + state.total;
    qType.textContent    = (block.dataset.type || '').toUpperCase();
    qMarks.textContent   = block.dataset.marks + ' mark' + (Number(block.dataset.marks) > 1 ? 's' : '');
    updateProgress();
  }

  qbtns.forEach(function (btn) {
    btn.addEventListener('click', function () { showIndex(Number(btn.dataset.index)); });
  });
  $$('.nextBtn').forEach(function (b) {
    b.addEventListener('click', function () { showIndex(state.current + 1); });
  });
  $$('.prevBtn').forEach(function (b) {
    b.addEventListener('click', function () { showIndex(state.current - 1); });
  });

  // ---------- progress ----------
  function isAnswered(block) {
    var type = block.dataset.type;
    if (type === 'mcq') {
      return !!block.querySelector('input[type="radio"]:checked');
    }
    if (type === 'theory') {
      var ta = block.querySelector('textarea');
      return ta && ta.value.trim().length > 0;
    }
    if (type === 'practical') {
      var file = block.querySelector('input[type="file"]');
      var hasFile = file && file.files.length > 0;
      var cur = block.querySelector('.file-current');
      var hasCurrent = cur && cur.style.display !== 'none' && cur.querySelector('b') && cur.querySelector('b').textContent.length > 0;
      return hasFile || hasCurrent;
    }
    return false;
  }
  function updateProgress() {
    var answered = blocks.filter(isAnswered).length;
    progress.style.width = (answered / Math.max(1, state.total)) * 100 + '%';
  }
  function markAnswered(block) {
    var idx = Number(block.dataset.index);
    var btn = qbtns[idx];
    if (!btn) return;
    btn.classList.toggle('answered', isAnswered(block));
  }

  // ---------- autosave ----------
  function setSaving(txt) { saveState.textContent = txt; }

  function saveAnswer(qid, payload) {
    setSaving('Saving…');
    var url = '{{ route("hybrid.attempts.save", $attempt) }}';
    var body = Object.assign({ _token: state.csrf, question_id: qid }, payload);

    fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': state.csrf,
        'Accept': 'application/json'
      },
      body: JSON.stringify(body)
    })
      .then(function (r) { if (!r.ok) throw new Error('save failed'); return r.json().catch(function () { return {}; }); })
      .then(function () {
        setSaving('Saved ✓');
        setTimeout(function () { setSaving('All changes saved'); }, 1200);
      })
      .catch(function (e) {
        setSaving('⚠ Save failed — retry');
        console.error(e);
      });
  }

  function debouncedSave(qid, payload) {
    clearTimeout(state.saveTimer);
    state.saveTimer = setTimeout(function () { saveAnswer(qid, payload); }, 700);
  }

  // ---------- MCQ ----------
  $$('input[type="radio"][data-qid]').forEach(function (input) {
    input.addEventListener('change', function () {
      var block = input.closest('.question-block');
      block.querySelectorAll('.ex-opt').forEach(function (l) { l.classList.remove('picked'); });
      input.closest('.ex-opt').classList.add('picked');
      markAnswered(block);
      updateProgress();
      saveAnswer(input.dataset.qid, { selected_option_id: Number(input.value) });
    });
  });

  // ---------- Theory ----------
  $$('textarea[data-qid]').forEach(function (ta) {
    ta.addEventListener('input', function () {
      var block = ta.closest('.question-block');
      markAnswered(block);
      updateProgress();
      debouncedSave(ta.dataset.qid, { theory_answer: ta.value });
    });
  });

  // ---------- Practical (file upload) ----------
  $$('input[type="file"][data-qid]').forEach(function (fileInput) {
    fileInput.addEventListener('change', function () {
      if (!fileInput.files.length) return;
      var block = fileInput.closest('.question-block');
      var qid   = fileInput.dataset.qid;
      var fd    = new FormData();
      fd.append('_token', state.csrf);
      fd.append('question_id', qid);
      fd.append('file', fileInput.files[0]);

      setSaving('Uploading…');
      fetch('{{ route("hybrid.attempts.upload", $attempt) }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': state.csrf, 'Accept': 'application/json' },
        body: fd
      })
        .then(function (r) { if (!r.ok) throw new Error('upload failed'); return r.json().catch(function () { return {}; }); })
        .then(function (data) {
          setSaving('Uploaded ✓');
          var cur = block.querySelector('.file-current');
          if (cur) {
            cur.querySelector('b').textContent = data.filename || '';
            cur.style.display = '';
          }
          markAnswered(block);
          updateProgress();
          setTimeout(function () { setSaving('All changes saved'); }, 1200);
        })
        .catch(function (e) { setSaving('⚠ Upload failed'); console.error(e); });
    });
  });

  // ---------- Flag ----------
  $$('.flagBtn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var on = btn.dataset.flagged === '1';
      on = !on;
      btn.dataset.flagged = on ? '1' : '0';
      btn.classList.toggle('ex-btn-flag', on);
      btn.textContent = on ? 'Flagged' : 'Flag';

      var block = btn.closest('.question-block');
      var idx   = Number(block.dataset.index);
      if (qbtns[idx]) qbtns[idx].classList.toggle('flagged', on);

      saveAnswer(btn.dataset.qid, { is_flagged: on });
    });
  });

  // ---------- Submit ----------
  function doSubmit() {
    fetch(submitForm.action, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': state.csrf,
        'Accept': 'application/json'
      },
      body: new FormData(submitForm)
    })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (data && data.redirect) {
          window.location.href = data.redirect;
        } else {
          window.location.reload();
        }
      })
      .catch(function () {
        // Fallback: normal form post
        submitForm.submit();
      });
  }

  submitBtn.addEventListener('click', function () {
    var answered = blocks.filter(isAnswered).length;
    var msg = 'You have answered ' + answered + ' of ' + state.total +
              ' questions.\n\nSubmit your exam now? This cannot be undone.';
    if (!confirm(msg)) return;
    state.submitting = true;
    doSubmit();
  });

  // ---------- Heartbeat ----------
  setInterval(function () {
    fetch('{{ route("hybrid.attempts.log", $attempt) }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': state.csrf,
        'Accept': 'application/json'
      },
      body: JSON.stringify({ event: 'heartbeat' })
    }).catch(function () {});
  }, 30000);

  // ---------- warn on unload ----------
  window.addEventListener('beforeunload', function (e) {
    if (state.submitting) return;
    e.preventDefault();
    e.returnValue = '';
  });

  // ---------- init ----------
  showIndex(0);
})();
</script>
@endpush