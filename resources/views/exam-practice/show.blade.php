{{-- Full-screen CBT practice page. It does not use layouts.app. --}}
@php
    // Change this line if you want a different name on the header and watermark
    $school = config('app.name') && config('app.name') !== 'Laravel' ? config('app.name') : 'School CBT Centre';

    $title     = $exam->title ?? $exam->subject ?? 'Practice Exam';
    $minutes   = (int) $exam->duration_minutes;
    $storeKey  = 'cbt-practice-' . ($exam->group_code ?: $exam->id);
    $userName  = auth()->user()->name ?? '';
    $candidate = $result ? ($result['candidate'] ?: 'Guest Candidate') : ($userName ?: 'Guest Candidate');

    $questionCount = 0;
    foreach ($papers as $paper) {
        $questionCount += count($paper['questions']);
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title }} | CBT Practice</title>
<style>
    :root { --green: #0b6b3a; --green-dark: #07492a; --green-soft: #e7f4ec; --gold: #e0a800; --ink: #17202a; --muted: #5f6b76; --line: #d5dce1; }
    * { box-sizing: border-box; }
    [hidden] { display: none !important; }
    body { margin: 0; background: #eef1f3; color: var(--ink); font-family: Arial, Helvetica, sans-serif; line-height: 1.5; }
    button, input { font-family: inherit; }

    /* Watermark: sits above the page but never blocks clicks */
    .watermark { position: fixed; top: -50%; left: -50%; width: 200%; height: 200%; z-index: 30; display: flex; flex-wrap: wrap; align-content: center; justify-content: center; gap: 70px 60px; transform: rotate(-28deg); pointer-events: none; user-select: none; opacity: .07; }
    .watermark span { font-size: 20px; font-weight: bold; text-transform: uppercase; white-space: nowrap; color: var(--green-dark); }

    /* Header */
    .top { position: sticky; top: 0; z-index: 20; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px 20px; padding: 10px 18px; background: var(--green); color: #fff; border-bottom: 4px solid var(--gold); }
    .brand { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .crest { width: 42px; height: 42px; flex: none; border-radius: 50%; display: grid; place-items: center; background: #fff; color: var(--green); font-weight: bold; font-size: 13px; border: 2px solid var(--gold); }
    .brand b { display: block; font-size: 16px; text-transform: uppercase; }
    .brand small { display: block; font-size: 12px; opacity: .85; }
    .who { display: flex; align-items: center; gap: 16px; }
    .who div { font-size: 12px; text-align: right; }
    .who div b { display: block; font-size: 14px; }
    .who .timer { min-width: 108px; padding: 6px 12px; border-radius: 6px; background: #fff; color: var(--green-dark); font: bold 22px "Courier New", monospace; text-align: center; }
    .who .timer.low { background: #c62828; color: #fff; }

    .wrap { max-width: 1180px; margin: 0 auto; padding: 16px; }
    .card { background: #fff; border: 1px solid var(--line); border-radius: 6px; }

    .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 0 18px; border: 1px solid #aeb8c0; border-radius: 5px; background: #fff; color: var(--ink); font-size: 14px; font-weight: bold; text-decoration: none; cursor: pointer; }
    .btn:disabled { opacity: .45; cursor: default; }
    .btn-green { background: var(--green); border-color: var(--green); color: #fff; }
    .btn-red { background: #b71c1c; border-color: #b71c1c; color: #fff; }
    .btn-flag.on { background: #ffe8b0; border-color: var(--gold); }

    /* Start screen and result slip */
    .sheet { max-width: 760px; margin: 0 auto 16px; padding: 24px; }
    .sheet h1 { margin: 0 0 4px; font-size: 22px; text-align: center; text-transform: uppercase; }
    .sheet .sub { margin: 0 0 18px; text-align: center; color: var(--muted); font-size: 14px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 18px; font-size: 14px; }
    th, td { padding: 9px 12px; border: 1px solid var(--line); text-align: left; }
    th { background: var(--green-soft); }
    .field label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: bold; }
    .field input { width: 100%; height: 44px; padding: 0 12px; border: 1px solid #aeb8c0; border-radius: 5px; font-size: 15px; }
    .rules { padding-left: 20px; font-size: 14px; }
    .actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin-top: 18px; }
    kbd { padding: 1px 6px; border: 1px solid #aeb8c0; border-radius: 4px; background: #f4f6f7; font-size: 12px; }

    /* Subject tabs */
    .tabs { display: flex; flex-wrap: wrap; gap: 4px; }
    .tab { padding: 10px 18px; border: 1px solid var(--line); border-bottom: 0; border-radius: 6px 6px 0 0; background: #dde3e7; color: var(--ink); font-size: 14px; font-weight: bold; cursor: pointer; }
    .tab.on { background: var(--green); border-color: var(--green); color: #fff; }

    /* Exam screen */
    .grid { display: grid; grid-template-columns: minmax(0, 1fr) 300px; gap: 16px; align-items: start; }
    .q { display: none; }
    .q.on { display: block; }
    .qhead { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; padding: 12px 18px; background: var(--green-soft); border-bottom: 1px solid var(--line); font-size: 14px; font-weight: bold; color: var(--green-dark); }
    .qbody { padding: 20px 18px; min-height: 340px; }
    .qtext { margin: 0 0 18px; font-size: 17px; white-space: pre-line; overflow-wrap: anywhere; }
    .opt { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; padding: 12px 14px; border: 1px solid var(--line); border-radius: 6px; cursor: pointer; overflow-wrap: anywhere; }
    .opt:hover { border-color: var(--green); }
    .opt.chosen { background: var(--green-soft); border-color: var(--green); box-shadow: inset 4px 0 0 var(--green); }
    .opt input { width: 18px; height: 18px; flex: none; margin: 0; accent-color: var(--green); }
    .opt b { flex: none; }
    .opt span { flex: 1; min-width: 0; }
    .navrow { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; padding: 14px 18px; border-top: 1px solid var(--line); background: #f8f9fa; }
    .navrow div { display: flex; flex-wrap: wrap; gap: 10px; }

    .side { padding: 14px; }
    .side h2 { margin: 0 0 4px; font-size: 15px; }
    .side p { margin: 0 0 12px; font-size: 13px; color: var(--muted); }
    .palette { display: grid; grid-template-columns: repeat(auto-fill, minmax(40px, 1fr)); gap: 6px; max-height: 340px; overflow: auto; padding: 2px; }
    .num { height: 38px; border: 1px solid #aeb8c0; border-radius: 4px; background: #fff; color: var(--ink); font-size: 13px; font-weight: bold; cursor: pointer; }
    .num.done { background: var(--green); border-color: var(--green); color: #fff; }
    .num.flag { background: var(--gold); border-color: var(--gold); color: #17202a; }
    .num.now { outline: 3px solid #1565c0; outline-offset: -1px; }
    .legend { display: flex; flex-wrap: wrap; gap: 12px; margin: 14px 0; font-size: 12px; }
    .legend i { display: inline-block; width: 13px; height: 13px; margin-right: 5px; vertical-align: -2px; border: 1px solid #aeb8c0; border-radius: 3px; }
    .side .btn { width: 100%; }

    /* Calculator */
    .calc { position: fixed; right: 16px; bottom: 16px; z-index: 40; width: 260px; padding: 12px; background: #263238; border-radius: 10px; box-shadow: 0 12px 32px rgba(0,0,0,.4); }
    .calc-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; color: #fff; font-size: 13px; font-weight: bold; }
    .calc-head button { background: none; border: 0; color: #fff; font-size: 22px; line-height: 1; cursor: pointer; }
    .calc output { display: block; margin-bottom: 8px; padding: 10px; border-radius: 5px; background: #e8f5e9; font: bold 22px "Courier New", monospace; text-align: right; overflow: hidden; }
    .keys { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; }
    .keys button { height: 40px; border: 0; border-radius: 5px; background: #eceff1; font-size: 17px; font-weight: bold; cursor: pointer; }
    .keys button.op { background: var(--gold); }
    .keys button.wide { grid-column: span 2; }

    /* Corrections */
    .review { max-width: 760px; margin: 0 auto 14px; }
    .review .opt { cursor: default; }
    .opt.right { background: #e8f5e9; border-color: #2e7d32; }
    .opt.wrong { background: #ffebee; border-color: #c62828; }
    .opt em { flex: none; font-size: 12px; font-style: normal; font-weight: bold; }
    .score { margin: 0 0 16px; text-align: center; font-size: 40px; font-weight: bold; color: var(--green); }
    .missing { color: #b71c1c; }

    @media (max-width: 860px) {
        .grid { grid-template-columns: minmax(0, 1fr); }
        .qbody { min-height: 0; }
        .who { width: 100%; justify-content: space-between; }
        .who div { text-align: left; }
        .top { padding: 8px 12px; }
        .brand small { display: none; }
        .crest { width: 34px; height: 34px; font-size: 11px; }
        .wrap { padding: 10px; }
        .sheet { padding: 18px 14px; }
    }

    @media print {
        .top { position: static; }
        .actions, .top .timer { display: none !important; }
        body { background: #fff; }
        .top, th, .opt, .watermark { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .review { break-inside: avoid; }
    }
</style>
</head>
<body>

<div class="watermark" aria-hidden="true">
    @for($w = 0; $w < 80; $w++)
        <span data-mark>{{ $school }} · Practice · {{ $candidate }}</span>
    @endfor
</div>

<header class="top">
    <div class="brand">
        <div class="crest">CBT</div>
        <div>
            <b>{{ $school }}</b>
            <small>Computer Based Test · Practice Mode</small>
        </div>
    </div>
    <div class="who">
        <div>Candidate<b id="candidateName">{{ $candidate }}</b></div>
        @if(! $result && $questionCount)
            <div class="timer" id="timer" role="timer" aria-label="Time remaining">--:--</div>
        @endif
    </div>
</header>

<div class="wrap">

@if($questionCount === 0)
    {{-- ================= NOTHING TO SHOW ================= --}}
    <div class="card sheet">
        <h1>No questions found</h1>
        <p class="sub">There are no rows in <b>cbt_questions</b> with <b>cbt_exam_id</b> equal to: {{ $examIds->implode(', ') }}</p>
        <div class="actions"><a class="btn btn-green" href="{{ route('exam-practice.index') }}">Back to exams</a></div>
    </div>

@elseif($result)
    {{-- ================= RESULT SLIP ================= --}}
    <div class="card sheet">
        <h1>Practice Result Slip</h1>
        <p class="sub">{{ $title }} · {{ now()->timezone('Africa/Lagos')->format('d M Y, h:i A') }}</p>

        @if($result['total'] > 0)
            <p class="score">{{ $result['correct'] }} / {{ $result['total'] }} ({{ round($result['correct'] / $result['total'] * 100) }}%)</p>
            <table>
                <thead><tr><th>Subject</th><th>Correct</th><th>Questions marked</th></tr></thead>
                <tbody>
                    @foreach($result['rows'] as $row)
                        <tr><td>{{ $row['name'] }}</td><td>{{ $row['correct'] }}</td><td>{{ $row['total'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="sub missing">No correct answers could be read, so this attempt was not marked.</p>
        @endif

        @if($result['unmarked'] > 0)
            <p class="sub">{{ $result['unmarked'] }} question(s) had no readable correct answer and were not counted.</p>
        @endif

        <div class="actions">
            <button type="button" class="btn" onclick="window.print()">Print</button>
            <a class="btn btn-green" href="{{ route('exam-practice.show', $exam) }}">Try again</a>
            <a class="btn" href="{{ route('exam-practice.index') }}">All exams</a>
        </div>
    </div>

    @foreach($papers as $paper)
        @foreach($paper['questions'] as $question)
            @php
                $mine  = $result['answers'][$question['id']] ?? null;
                $right = $question['correct'];
            @endphp
            <div class="card review">
                <div class="qhead">
                    <span>{{ $paper['name'] }} · Question {{ $loop->iteration }}</span>
                    <span>{{ $mine ? '' : 'Not answered' }}</span>
                </div>
                <div class="qbody" style="min-height:0;">
                    <p class="qtext">{{ $question['text'] ?? 'Question text not found.' }}</p>
                    @foreach($question['options'] as $letter => $text)
                        <div class="opt {{ $letter === $right ? 'right' : ($letter === $mine && $right ? 'wrong' : '') }}">
                            <b>{{ $letter }}.</b>
                            <span>{{ $text }}</span>
                            @if($letter === $mine && $letter === $right)
                                <em>Your answer: correct</em>
                            @elseif($letter === $right)
                                <em>Correct answer</em>
                            @elseif($letter === $mine)
                                <em>Your answer</em>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @endforeach

@else
    {{-- ================= INSTRUCTIONS ================= --}}
    <div class="card sheet" id="start" hidden>
        <h1>{{ $title }}</h1>
        <p class="sub">{{ $exam->exam_type }} practice test</p>

        <table>
            <thead><tr><th>Subject</th><th>Questions</th></tr></thead>
            <tbody>
                @foreach($papers as $paper)
                    <tr><td>{{ $paper['name'] }}</td><td>{{ count($paper['questions']) }}</td></tr>
                @endforeach
                <tr><th>Total · {{ $minutes > 0 ? $minutes . ' minutes' : 'No time limit' }}</th><th>{{ $questionCount }}</th></tr>
            </tbody>
        </table>

        <div class="field">
            <label for="nameInput">Candidate name</label>
            <input type="text" id="nameInput" maxlength="80" value="{{ $userName }}" placeholder="Type your full name" autocomplete="name">
        </div>

        <ul class="rules">
            <li>The timer begins when you press <b>Start Exam</b>. Answers are submitted automatically when time ends.</li>
            <li>Use the subject tabs and question numbers to move around.</li>
            <li>Keyboard: <kbd>A</kbd> <kbd>B</kbd> <kbd>C</kbd> <kbd>D</kbd> to answer, <kbd>N</kbd> next, <kbd>P</kbd> previous, <kbd>R</kbd> mark for review, <kbd>S</kbd> submit.</li>
        </ul>

        <div class="actions">
            <a class="btn" href="{{ route('exam-practice.index') }}">Back to exams</a>
            <button type="button" class="btn" id="restart" hidden>Start again</button>
            <button type="button" class="btn btn-green" id="begin">Start Exam</button>
        </div>
    </div>

    {{-- ================= EXAM SCREEN ================= --}}
    <form method="POST" action="{{ route('exam-practice.submit', $exam) }}" id="exam">
        @csrf
        <input type="hidden" name="candidate" id="candidateField">

        <div class="tabs" id="tabs">
            @foreach($papers as $paper)
                <button type="button" class="tab" data-tab="{{ $loop->index }}">{{ $paper['name'] }}</button>
            @endforeach
        </div>

        <div class="grid">
            <main class="card">
                @foreach($papers as $s => $paper)
                    @foreach($paper['questions'] as $question)
                        <article class="q" data-subject="{{ $s }}" data-id="{{ $question['id'] }}" data-number="{{ $loop->iteration }}">
                            <div class="qhead">
                                <span>{{ $paper['name'] }}</span>
                                <span>Question {{ $loop->iteration }} of {{ count($paper['questions']) }}</span>
                            </div>
                            <div class="qbody">
                                <p class="qtext">{{ $question['text'] ?? 'Question text not found. Check the column names in cbt_questions.' }}</p>

                                @foreach($question['options'] as $letter => $text)
                                    <label class="opt">
                                        <input type="radio" name="answers[{{ $question['id'] }}]" value="{{ $letter }}">
                                        <b>{{ $letter }}.</b>
                                        <span>{{ $text }}</span>
                                    </label>
                                @endforeach

                                @if(empty($question['options']))
                                    <p class="missing">No options found for this question.</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                @endforeach

                <div class="navrow">
                    <div>
                        <button type="button" class="btn" id="prev">&larr; Previous</button>
                        <button type="button" class="btn btn-green" id="next">Next &rarr;</button>
                    </div>
                    <div>
                        <button type="button" class="btn btn-flag" id="flag">Mark for review</button>
                        <button type="button" class="btn" id="calcOpen">Calculator</button>
                    </div>
                </div>
            </main>

            <aside class="card side">
                <h2>Question numbers</h2>
                <p><span id="answered">0</span> of {{ $questionCount }} answered</p>
                <div class="palette" id="palette"></div>
                <div class="legend">
                    <span><i style="background:var(--green)"></i>Answered</span>
                    <span><i style="background:var(--gold)"></i>For review</span>
                    <span><i style="background:#fff"></i>Not answered</span>
                </div>
                <button type="submit" class="btn btn-red">Submit Exam</button>
            </aside>
        </div>
    </form>

    <div class="calc" id="calc" hidden>
        <div class="calc-head"><span>Calculator</span><button type="button" id="calcClose" aria-label="Close calculator">&times;</button></div>
        <output id="screen">0</output>
        <div class="keys" id="keys">
            <button type="button" class="op wide" data-k="C">C</button>
            <button type="button" class="op" data-k="back">&#9003;</button>
            <button type="button" class="op" data-k="/">&divide;</button>
            <button type="button" data-k="7">7</button><button type="button" data-k="8">8</button><button type="button" data-k="9">9</button>
            <button type="button" class="op" data-k="*">&times;</button>
            <button type="button" data-k="4">4</button><button type="button" data-k="5">5</button><button type="button" data-k="6">6</button>
            <button type="button" class="op" data-k="-">&minus;</button>
            <button type="button" data-k="1">1</button><button type="button" data-k="2">2</button><button type="button" data-k="3">3</button>
            <button type="button" class="op" data-k="+">+</button>
            <button type="button" data-k="root">&radic;</button><button type="button" data-k="0">0</button><button type="button" data-k=".">.</button>
            <button type="button" class="op" data-k="=">=</button>
        </div>
    </div>
@endif

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script>
(() => {
    const storeKey = @json($storeKey);
    const minutes = @json($minutes);
    const school = @json($school);

    // Saved progress survives an accidental refresh
    const read = () => { try { return JSON.parse(localStorage.getItem(storeKey)); } catch (e) { return null; } };
    const write = () => { try { localStorage.setItem(storeKey, JSON.stringify(state)); } catch (e) {} };
    const clear = () => { try { localStorage.removeItem(storeKey); } catch (e) {} };

    const form = document.getElementById('exam');

    if (!form) {
        if (document.querySelector('.score, .review')) clear(); // result page: attempt finished
        return;
    }

    const $ = id => document.getElementById(id);
    const cards = Array.from(form.querySelectorAll('.q'));
    const tabs = Array.from(form.querySelectorAll('[data-tab]'));
    const palette = $('palette');

    let state = read();
    let timer = null;
    let running = false;
    let sending = false;

    const numbers = cards.map((card, i) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'num';
        b.textContent = card.dataset.number;
        b.addEventListener('click', () => go(i));
        palette.appendChild(b);
        return b;
    });

    function setName(name) {
        const shown = name || 'Guest Candidate';
        $('candidateName').textContent = shown;
        $('candidateField').value = name;
        document.querySelectorAll('[data-mark]').forEach(m => { m.textContent = school + ' · Practice · ' + shown; });
    }

    function render() {
        const current = cards[state.current];
        const subject = current.dataset.subject;

        cards.forEach((card, i) => {
            const id = card.dataset.id;
            card.classList.toggle('on', i === state.current);
            card.querySelectorAll('.opt').forEach(o => o.classList.toggle('chosen', o.querySelector('input').checked));

            const b = numbers[i];
            const done = !!card.querySelector('input:checked');
            const flagged = state.flags.includes(id);
            b.hidden = card.dataset.subject !== subject;
            b.classList.toggle('done', done);
            b.classList.toggle('flag', flagged);
            b.classList.toggle('now', i === state.current);
            b.setAttribute('aria-label', 'Question ' + card.dataset.number + (done ? ', answered' : ', not answered') + (flagged ? ', marked for review' : ''));
        });

        tabs.forEach(t => t.classList.toggle('on', t.dataset.tab === subject));
        $('answered').textContent = form.querySelectorAll('input[type="radio"]:checked').length;

        const flagged = state.flags.includes(current.dataset.id);
        $('flag').classList.toggle('on', flagged);
        $('flag').textContent = flagged ? 'Unmark review' : 'Mark for review';
        $('prev').disabled = state.current === 0;
        $('next').disabled = state.current === cards.length - 1;
    }

    function go(i) {
        state.current = Math.min(Math.max(i, 0), cards.length - 1);
        write();
        render();
    }

    function send() {
        if (sending) return;
        sending = true;
        clearInterval(timer);
        HTMLFormElement.prototype.submit.call(form);
    }

    function tick() {
        const left = Math.max(0, Math.ceil((state.end - Date.now()) / 1000));
        const h = Math.floor(left / 3600);
        const m = String(Math.floor((left % 3600) / 60)).padStart(2, '0');
        const s = String(left % 60).padStart(2, '0');
        $('timer').textContent = (h ? h + ':' : '') + m + ':' + s;
        $('timer').classList.toggle('low', left <= 300);

        if (left === 0) {
            if (window.Swal) Swal.fire({ title: 'Time is up', text: 'Submitting your answers…', allowOutsideClick: false, showConfirmButton: false });
            send();
        }
    }

    function begin() {
        running = true;
        $('start').hidden = true;
        form.hidden = false;
        setName(state.name);
        form.querySelectorAll('.q').forEach(card => {
            card.querySelectorAll('input').forEach(r => { r.checked = state.answers[card.dataset.id] === r.value; });
        });
        go(state.current || 0);

        if (state.end) {
            tick();
            if (!sending) timer = setInterval(tick, 1000);
        } else {
            $('timer').textContent = 'No limit';
        }
    }

    function fresh() {
        return {
            end: minutes > 0 ? Date.now() + minutes * 60000 : null,
            answers: {}, flags: [], current: 0,
            name: $('nameInput').value.trim()
        };
    }

    /* ---------- start screen ---------- */
    form.hidden = true;
    $('start').hidden = false;

    if (state && state.answers && Array.isArray(state.flags)) {
        $('begin').textContent = 'Resume Exam';
        $('restart').hidden = false;
        $('nameInput').value = state.name || '';
        setName(state.name);
    } else {
        state = null;
        if (minutes > 0) $('timer').textContent = (minutes >= 60 ? Math.floor(minutes / 60) + ':' : '') + String(minutes % 60).padStart(2, '0') + ':00';
    }

    $('nameInput').addEventListener('input', () => setName($('nameInput').value.trim()));

    $('begin').addEventListener('click', () => {
        if (!state) state = fresh();
        else state.name = $('nameInput').value.trim();
        write();
        begin();
    });

    $('restart').addEventListener('click', () => {
        state = fresh();
        write();
        begin();
    });

    /* ---------- answering and moving ---------- */
    form.addEventListener('change', (e) => {
        if (e.target.type !== 'radio') return;
        state.answers[e.target.closest('.q').dataset.id] = e.target.value;
        write();
        render();
    });

    tabs.forEach(t => t.addEventListener('click', () => go(cards.findIndex(c => c.dataset.subject === t.dataset.tab))));
    $('prev').addEventListener('click', () => go(state.current - 1));
    $('next').addEventListener('click', () => go(state.current + 1));
    $('flag').addEventListener('click', () => {
        const id = cards[state.current].dataset.id;
        state.flags = state.flags.includes(id) ? state.flags.filter(f => f !== id) : state.flags.concat(id);
        write();
        render();
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const missing = cards.length - form.querySelectorAll('input[type="radio"]:checked').length;
        let text = missing ? 'You have not answered ' + missing + ' question(s).' : 'You have answered every question.';
        if (state.flags.length) text += ' ' + state.flags.length + ' marked for review.';

        if (!window.Swal) {
            if (window.confirm('Submit your exam? ' + text)) send();
            return;
        }

        Swal.fire({
            title: 'Submit your exam?',
            text: text,
            icon: missing ? 'warning' : 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, submit',
            cancelButtonText: 'Keep working',
            confirmButtonColor: '#0b6b3a',
            reverseButtons: true
        }).then(r => { if (r.isConfirmed) send(); });
    });

    document.addEventListener('keydown', (e) => {
        if (!running || e.ctrlKey || e.metaKey || e.altKey) return;
        if (window.Swal && Swal.isVisible && Swal.isVisible()) return;

        const key = e.key.toUpperCase();
        const radio = cards[state.current].querySelector('input[value="' + (/^[A-E]$/.test(key) ? key : '') + '"]');

        if (radio) {
            radio.checked = true;
            radio.dispatchEvent(new Event('change', { bubbles: true }));
        } else if (key === 'N') $('next').click();
        else if (key === 'P') $('prev').click();
        else if (key === 'R') $('flag').click();
        else if (key === 'S') form.requestSubmit();
        else return;

        e.preventDefault();
    });

    /* ---------- calculator ---------- */
    let value = '0', stored = null, operator = null, replace = true;

    const tidy = n => Number.isFinite(n) ? String(Number(n.toPrecision(12))) : 'Error';
    function solve() {
        const a = stored, b = Number(value);
        value = tidy(operator === '+' ? a + b : operator === '-' ? a - b : operator === '*' ? a * b : a / b);
        operator = null;
    }

    function press(k) {
        if (k === 'C') { value = '0'; stored = null; operator = null; replace = true; }
        else if (/^[0-9.]$/.test(k)) {
            if (replace || value === 'Error') { value = k === '.' ? '0.' : k; replace = false; }
            else if (!(k === '.' && value.includes('.')) && value.length < 14) value = value === '0' && k !== '.' ? k : value + k;
        } else if (value === 'Error') return;
        else if (k === 'back') { value = value.length > 1 && !replace ? value.slice(0, -1) : '0'; if (value === '0') replace = true; }
        else if (k === 'root') { value = tidy(Math.sqrt(Number(value))); replace = true; }
        else if (k === '=') { if (operator) solve(); replace = true; }
        else {
            if (operator && !replace) solve();
            stored = Number(value);
            operator = k;
            replace = true;
        }
        $('screen').textContent = value;
    }

    $('keys').addEventListener('click', (e) => {
        const button = e.target.closest('[data-k]');
        if (button) press(button.dataset.k);
    });
    $('calcOpen').addEventListener('click', () => { $('calc').hidden = !$('calc').hidden; });
    $('calcClose').addEventListener('click', () => { $('calc').hidden = true; });

    // Returning with the Back button: reload for a clean page
    window.addEventListener('pageshow', (e) => { if (e.persisted) window.location.reload(); });
})();
</script>
</body>
</html>