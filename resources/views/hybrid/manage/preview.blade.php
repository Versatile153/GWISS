@extends('layouts.hybrid-exam')

{{-- Do NOT define page_title here: the layout then uses the full-height exam shell. --}}
@section('title', 'Preview: '.$paper->title)
@section('body-class', 'exam-mode')

@push('styles')
<style>
  body.exam-mode .ex-body{height:auto;flex:1;min-height:0}
  .pv-end{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
  .pv-exit{color:#fff;background:transparent;border-color:rgba(255,255,255,.35)}
  .pv-exit:hover{border-color:var(--gold-light)}
  .pv-prompt{white-space:pre-line}
  .pv-file{width:100%;padding:16px;border:1.5px dashed var(--line-strong);border-radius:var(--r-md)}
  .ex-btn:disabled{opacity:.45;cursor:not-allowed}
  [hidden]{display:none!important}
  @media(max-width:900px){body.exam-mode .ex-body{grid-template-rows:minmax(0,1fr) auto}}
</style>
@endpush

@section('content')
  <header class="ex-top">
    <div>
      <h1>{{ $paper->title }}</h1>
      <small>{{ $paper->subject }} for {{ $paper->class_level }}. Preview mode.</small>
    </div>
    <div class="pv-end">
      <span class="timer" id="pvTimer" role="timer" data-seconds="{{ (int) $paper->duration_minutes * 60 }}">--:--</span>
      <a href="{{ route('staff.hybrid.papers.edit', $paper) }}" class="ex-btn pv-exit">Exit preview</a>
    </div>
  </header>

  <div class="ex-body">
    <nav class="ex-nav" aria-label="Question navigator">
      <h4>Questions</h4>
      <div class="grid">
        @foreach ($questions as $i => $q)
          <button type="button" class="qbtn" data-go="{{ $i }}" aria-label="Go to question {{ $i + 1 }}">{{ $i + 1 }}</button>
        @endforeach
      </div>
    </nav>

    <main class="ex-main" id="pvMain">
      <div class="ex-warn show">This is how students see the exam. Your answers are not saved or submitted.</div>
      <div class="ex-warn" id="pvDone" role="status"></div>

      <div class="ex-card">
        <div class="ex-progress"><div id="pvBar" style="width:0"></div></div>

        @foreach ($questions as $i => $q)
          <section class="pv-q" data-q="{{ $i }}" @if ($i > 0) hidden @endif>
            <div class="ex-meta">
              <span class="ex-badge">Question {{ $i + 1 }} of {{ count($questions) }}</span>
              <span class="ex-badge">{{ $q->marks }} {{ \Illuminate\Support\Str::plural('mark', $q->marks) }}</span>
            </div>

            <p class="ex-q pv-prompt" id="pvPrompt{{ $i }}">{{ $q->prompt }}</p>

            @if ($q->type === 'mcq')
              <div role="radiogroup" aria-labelledby="pvPrompt{{ $i }}">
                @foreach ($q->options as $o)
                  <label class="ex-opt">
                    <input type="radio" name="pv_{{ $i }}" value="{{ $o->label }}">
                    <span><b>{{ $o->label }}.</b> {{ $o->option_text }}</span>
                  </label>
                @endforeach
              </div>
            @elseif ($q->type === 'theory')
              <textarea class="ex-textarea" aria-labelledby="pvPrompt{{ $i }}" placeholder="Type your answer here"></textarea>
            @else
              <input type="file" class="pv-file" aria-labelledby="pvPrompt{{ $i }}" accept=".{{ str_replace(',', ',.', $q->practical_accept ?: 'pdf,jpg,png') }}">
              <p class="ex-saved">Accepted file types: {{ $q->practical_accept ?: 'pdf,jpg,png' }}</p>
            @endif
          </section>
        @endforeach

        <div class="ex-toolbar">
          <button type="button" class="ex-btn ex-btn-ghost" id="pvPrev">Previous</button>
          <button type="button" class="ex-btn ex-btn-flag" id="pvFlag">Flag question</button>
          <button type="button" class="ex-btn ex-btn-navy" id="pvNext">Next</button>
          <button type="button" class="ex-btn ex-btn-gold" id="pvSubmit">Submit exam</button>
        </div>
      </div>
    </main>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  var questions = document.querySelectorAll('.pv-q');
  var buttons = document.querySelectorAll('.qbtn');
  var prev = document.getElementById('pvPrev');
  var next = document.getElementById('pvNext');
  var flag = document.getElementById('pvFlag');
  var done = document.getElementById('pvDone');
  var main = document.getElementById('pvMain');
  var current = 0;

  function show(i) {
    current = i;
    questions.forEach(function (q, n) { q.hidden = n !== i; });
    buttons.forEach(function (b, n) { b.classList.toggle('current', n === i); });
    prev.disabled = i === 0;
    next.disabled = i === questions.length - 1;
    flag.textContent = buttons[i].classList.contains('flagged') ? 'Remove flag' : 'Flag question';
  }

  function isAnswered(q) {
    if (q.querySelector('input[type=radio]:checked')) return true;
    var text = q.querySelector('textarea');
    if (text) return text.value.trim() !== '';
    var file = q.querySelector('input[type=file]');
    return !!(file && file.files.length);
  }

  function refresh() {
    var count = 0;
    questions.forEach(function (q, n) {
      var answered = isAnswered(q);
      buttons[n].classList.toggle('answered', answered);
      if (answered) count++;
    });
    document.getElementById('pvBar').style.width = (count / questions.length * 100) + '%';
    return count;
  }

  function notify(message) {
    done.textContent = message;
    done.classList.add('show');
    main.scrollTop = 0;
  }

  buttons.forEach(function (b) {
    b.addEventListener('click', function () { show(Number(b.dataset.go)); });
  });
  prev.addEventListener('click', function () { show(current - 1); });
  next.addEventListener('click', function () { show(current + 1); });
  flag.addEventListener('click', function () {
    buttons[current].classList.toggle('flagged');
    show(current);
  });
  main.addEventListener('input', refresh);
  main.addEventListener('change', refresh);
  document.getElementById('pvSubmit').addEventListener('click', function () {
    notify('Preview complete: ' + refresh() + ' of ' + questions.length + ' answered. Nothing was submitted.');
  });

  var timer = document.getElementById('pvTimer');
  var end = Date.now() + Number(timer.dataset.seconds) * 1000;
  var clock;
  function tick() {
    var left = Math.max(0, Math.round((end - Date.now()) / 1000));
    var s = left % 60;
    timer.textContent = Math.floor(left / 60) + ':' + (s < 10 ? '0' : '') + s;
    timer.classList.toggle('warn', left <= 300);
    if (left === 0) {
      clearInterval(clock);
      notify('Time is up. A real exam would end now. Nothing was submitted.');
    }
  }
  clock = setInterval(tick, 1000);
  tick();

  show(0);
  refresh();
})();
</script>
@endpush