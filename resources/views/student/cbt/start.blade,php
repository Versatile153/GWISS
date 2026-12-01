@extends('layouts.dashboard')

@section('title', 'Taking Exam: ' . $exam->title)
@section('hide_head', true)

@push('styles')
<style>
  /* =========================================================
     CBT EXAM TAKING SCREEN — fixed layout, no page scroll
     ========================================================= */
  html, body { height: 100%; }
  body { overflow: hidden; }

  .exam-shell {
    position: fixed;
    inset: var(--top, 66px) 0 0 var(--side, 264px);
    display: grid;
    grid-template-rows: auto 1fr auto;
    background:
      radial-gradient(circle at 0% 0%, rgba(44,110,155,.06) 0, transparent 45%),
      radial-gradient(circle at 100% 100%, rgba(201,162,39,.06) 0, transparent 45%),
      var(--bg, #F4EFE3);
    z-index: 5;
    transition: left .32s var(--ease, ease);
  }
  @media (max-width: 1024px) {
    .exam-shell { left: 0; }
  }

  /* Decorative border frame around the whole exam shell */
  .exam-shell::before {
    content: '';
    position: absolute;
    inset: 10px;
    border: 1.5px solid var(--line-strong, rgba(10,31,68,.18));
    border-radius: 20px;
    pointer-events: none;
    z-index: 0;
  }
  .exam-shell::after {
    content: '';
    position: absolute;
    inset: 16px;
    border: 1px dashed rgba(201,162,39,.28);
    border-radius: 16px;
    pointer-events: none;
    z-index: 0;
  }
  /* Corner ornaments */
  .corner {
    position: absolute;
    width: 22px; height: 22px;
    border: 2px solid var(--brand-gold, #C9A227);
    pointer-events: none;
    z-index: 1;
    opacity: .85;
  }
  .corner.tl { top: 10px;  left: 10px;  border-right: 0; border-bottom: 0; border-radius: 20px 0 0 0; }
  .corner.tr { top: 10px;  right: 10px; border-left: 0;  border-bottom: 0; border-radius: 0 20px 0 0; }
  .corner.bl { bottom: 10px; left: 10px; border-right: 0; border-top: 0;    border-radius: 0 0 0 20px; }
  .corner.br { bottom: 10px; right: 10px; border-left: 0;  border-top: 0;    border-radius: 0 0 20px 0; }

  /* ---------- Header bar ---------- */
  .exam-head {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 28px 16px;
    background: linear-gradient(180deg, rgba(255,255,255,.92), rgba(255,255,255,.72));
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--line, rgba(10,31,68,.10));
  }
  [data-theme="dark"] .exam-head {
    background: linear-gradient(180deg, rgba(15,31,58,.94), rgba(15,31,58,.72));
  }
  .exam-head .badge-live {
    display: inline-flex; align-items: center; gap: 8px;
    height: 30px; padding: 0 12px;
    border-radius: 999px;
    background: rgba(139,30,45,.10);
    color: var(--brand-crimson, #8B1E2D);
    font-size: .72rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase;
    border: 1px solid rgba(139,30,45,.25);
  }
  .badge-live .pulse {
    width: 8px; height: 8px; border-radius: 50%;
    background: var(--brand-crimson, #8B1E2D);
    box-shadow: 0 0 0 0 rgba(139,30,45,.6);
    animation: pulse 1.8s ease-out infinite;
  }
  @keyframes pulse {
    0%   { box-shadow: 0 0 0 0 rgba(139,30,45,.6); }
    70%  { box-shadow: 0 0 0 10px rgba(139,30,45,0); }
    100% { box-shadow: 0 0 0 0 rgba(139,30,45,0); }
  }
  .exam-head h1 {
    font-family: var(--head, 'Cormorant Garamond', serif);
    font-size: clamp(1.15rem, 2.2vw, 1.55rem);
    line-height: 1.15;
    margin: 0;
    color: var(--ink, #0A1F44);
    letter-spacing: -.01em;
    max-width: 60vw;
    overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
  }
  .exam-head .sub {
    font-size: .78rem; color: var(--muted, #6B748A);
    display: flex; gap: 10px; flex-wrap: wrap;
  }
  .exam-head .sub span {
    display: inline-flex; align-items: center; gap: 5px;
  }
  .exam-head .spacer { flex: 1; }

  .timer-box {
    display: flex; align-items: center; gap: 10px;
    padding: 8px 16px 8px 12px;
    border-radius: 14px;
    background: var(--brand-navy, #0A1F44);
    color: #fff;
    border: 2px solid var(--brand-gold, #C9A227);
    box-shadow: 0 8px 22px -10px rgba(10,31,68,.5);
    transition: background .3s, border-color .3s;
  }
  .timer-box.warn { background: var(--brand-gold, #C9A227); border-color: #fff; color: var(--brand-navy, #0A1F44); }
  .timer-box.danger {
    background: var(--brand-crimson, #8B1E2D);
    border-color: #fff;
    animation: pulse 1.2s ease-in-out infinite;
  }
  .timer-box svg { width: 20px; height: 20px; }
  .timer-box .t {
    font-family: 'JetBrains Mono', ui-monospace, monospace;
    font-size: 1.35rem; font-weight: 700;
    letter-spacing: .02em;
    line-height: 1;
  }
  .timer-box .lbl {
    font-size: .62rem; text-transform: uppercase; letter-spacing: .12em;
    opacity: .85; line-height: 1;
    margin-top: 4px;
  }

  /* ---------- Body: 2-column grid (navigator + question) ---------- */
  .exam-body {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: 260px 1fr;
    min-height: 0; /* allow inner scroll */
    padding: 20px 28px 0;
    gap: 20px;
  }
  @media (max-width: 900px) {
    .exam-body { grid-template-columns: 1fr; padding: 14px 14px 0; }
    .navigator { display: none; }
  }

  /* ---------- Navigator (side) ---------- */
  .navigator {
    display: flex; flex-direction: column;
    gap: 14px;
    padding: 18px;
    border-radius: 18px;
    background: var(--card, #fff);
    border: 1px solid var(--line, rgba(10,31,68,.10));
    box-shadow: 0 4px 12px -6px rgba(10,31,68,.12), 0 12px 32px -16px rgba(10,31,68,.18);
    min-height: 0;
  }
  .nav-title {
    display: flex; justify-content: space-between; align-items: baseline;
    font-size: .72rem; text-transform: uppercase; letter-spacing: .12em;
    color: var(--muted, #6B748A); font-weight: 800;
  }
  .nav-progress {
    font-size: .78rem; color: var(--ink, #0A1F44); font-weight: 700;
    font-family: 'JetBrains Mono', monospace;
  }
  .progress-rail {
    height: 6px; border-radius: 999px; overflow: hidden;
    background: var(--bg-tint, #EDE6D4);
  }
  .progress-fill {
    height: 100%; width: 0%;
    background: linear-gradient(90deg, var(--brand-royal, #2C6E9B), var(--brand-gold, #C9A227));
    transition: width .3s ease;
  }
  .nav-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 6px;
    overflow-y: auto;
    padding: 4px 2px 4px 0;
    min-height: 0;
  }
  .nav-grid button {
    position: relative;
    aspect-ratio: 1 / 1;
    border-radius: 10px;
    border: 1.5px solid var(--line, rgba(10,31,68,.10));
    background: var(--bg-tint, #EDE6D4);
    color: var(--ink, #0A1F44);
    font-weight: 700;
    font-size: .82rem;
    font-family: 'JetBrains Mono', monospace;
    transition: transform .15s, border-color .2s, background .2s, color .2s;
    cursor: pointer;
  }
  .nav-grid button:hover { transform: translateY(-1px); border-color: var(--brand-gold, #C9A227); }
  .nav-grid button.answered {
    background: linear-gradient(135deg, var(--brand-royal, #2C6E9B), var(--brand-royal-light, #4A96C9));
    color: #fff;
    border-color: transparent;
  }
  .nav-grid button.active {
    outline: 3px solid var(--brand-gold, #C9A227);
    outline-offset: 2px;
  }
  .nav-grid button.flagged::after {
    content: '';
    position: absolute; top: -3px; right: -3px;
    width: 10px; height: 10px; border-radius: 50%;
    background: var(--brand-crimson, #8B1E2D);
    border: 2px solid var(--card, #fff);
  }
  .nav-legend {
    display: flex; flex-direction: column; gap: 8px;
    padding-top: 12px; border-top: 1px dashed var(--line-strong, rgba(10,31,68,.18));
    font-size: .72rem; color: var(--muted, #6B748A);
  }
  .nav-legend .row { display: flex; align-items: center; gap: 8px; }
  .nav-legend .sw {
    width: 14px; height: 14px; border-radius: 4px; border: 1.5px solid var(--line, rgba(10,31,68,.10));
  }
  .nav-legend .sw.answered { background: var(--brand-royal, #2C6E9B); border-color: transparent; }
  .nav-legend .sw.current  { background: var(--bg-tint, #EDE6D4); outline: 3px solid var(--brand-gold, #C9A227); outline-offset: 1px; }
  .nav-legend .sw.flagged  { background: var(--bg-tint, #EDE6D4); position: relative; }
  .nav-legend .sw.flagged::after {
    content:''; position:absolute; top:-3px; right:-3px; width:8px; height:8px; border-radius:50%;
    background: var(--brand-crimson, #8B1E2D);
  }

  /* ---------- Question card ---------- */
  .q-area {
    position: relative;
    min-height: 0;
    display: flex;
    flex-direction: column;
  }
  .q-card {
    flex: 1;
    min-height: 0;
    overflow: hidden;
    background: var(--card, #fff);
    border: 1px solid var(--line, rgba(10,31,68,.10));
    border-radius: 18px 18px 0 0;
    box-shadow: 0 4px 12px -6px rgba(10,31,68,.12);
    display: flex; flex-direction: column;
  }
  .q-head {
    display: flex; align-items: center; gap: 12px;
    padding: 14px 22px;
    border-bottom: 1px solid var(--line, rgba(10,31,68,.10));
    background: linear-gradient(180deg, rgba(201,162,39,.06), transparent);
  }
  .q-num {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 46px; height: 38px; padding: 0 10px;
    border-radius: 10px;
    background: var(--brand-navy, #0A1F44);
    color: var(--brand-gold-light, #E8C766);
    font-family: 'JetBrains Mono', monospace;
    font-weight: 700; font-size: .95rem;
    letter-spacing: .02em;
  }
  .q-meta { flex: 1; min-width: 0; }
  .q-meta .subj { font-size: .72rem; color: var(--muted, #6B748A); text-transform: uppercase; letter-spacing: .12em; font-weight: 800; }
  .q-meta .marks { font-size: .74rem; color: var(--brand-gold-deep, #8B6B12); font-weight: 700; margin-left: 8px; }
  .flag-btn {
    display: inline-flex; align-items: center; gap: 6px;
    height: 34px; padding: 0 12px; border-radius: 10px;
    border: 1.5px solid var(--line, rgba(10,31,68,.10));
    background: var(--bg-tint, #EDE6D4); color: var(--muted, #6B748A);
    font-size: .76rem; font-weight: 700;
    transition: all .2s;
  }
  .flag-btn:hover { border-color: var(--brand-crimson, #8B1E2D); color: var(--brand-crimson, #8B1E2D); }
  .flag-btn.on {
    background: var(--brand-crimson, #8B1E2D);
    border-color: var(--brand-crimson, #8B1E2D);
    color: #fff;
  }
  .flag-btn.on:hover { background: var(--brand-crimson, #8B1E2D); color: #fff; }

  .q-scroll {
    flex: 1; min-height: 0; overflow-y: auto;
    padding: 26px 26px 20px;
    scroll-behavior: smooth;
  }
  .q-text {
    font-size: 1.06rem; font-weight: 600; line-height: 1.55;
    color: var(--ink, #0A1F44);
    margin: 0 0 22px;
    white-space: pre-wrap;
  }
  .q-text::before {
    content: 'Question';
    display: block;
    font-family: var(--body, system-ui);
    font-size: .68rem; letter-spacing: .14em; text-transform: uppercase;
    color: var(--brand-gold-deep, #8B6B12);
    font-weight: 800;
    margin-bottom: 8px;
  }

  .options { display: grid; gap: 10px; }
  .opt {
    position: relative;
    display: flex; align-items: flex-start; gap: 14px;
    padding: 14px 16px;
    border-radius: 12px;
    border: 1.5px solid var(--line, rgba(10,31,68,.10));
    background: var(--bg-tint, #EDE6D4);
    cursor: pointer;
    transition: border-color .2s, background .2s, transform .15s;
  }
  .opt:hover { border-color: var(--brand-royal, #2C6E9B); transform: translateY(-1px); }
  .opt input {
    position: absolute; opacity: 0; pointer-events: none;
  }
  .opt .letter {
    flex: none;
    width: 32px; height: 32px;
    border-radius: 8px;
    display: grid; place-items: center;
    background: var(--card, #fff);
    border: 1.5px solid var(--line-strong, rgba(10,31,68,.18));
    font-family: 'JetBrains Mono', monospace;
    font-weight: 800; font-size: .9rem;
    color: var(--ink, #0A1F44);
    transition: all .2s;
  }
  .opt .text { flex: 1; padding-top: 4px; font-size: .96rem; line-height: 1.45; color: var(--ink, #0A1F44); }
  .opt input:checked ~ .letter {
    background: var(--brand-royal, #2C6E9B);
    border-color: var(--brand-royal, #2C6E9B);
    color: #fff;
  }
  .opt:has(input:checked) {
    border-color: var(--brand-royal, #2C6E9B);
    background: linear-gradient(135deg, rgba(44,110,155,.10), rgba(74,150,201,.06));
    box-shadow: 0 8px 20px -12px rgba(44,110,155,.45);
  }
  .opt:focus-within {
    outline: 2px solid var(--brand-gold, #C9A227);
    outline-offset: 2px;
  }

  /* ---------- Sticky footer (prev / counter / next / submit) ---------- */
  .q-foot {
    flex: none;
    display: flex; align-items: center; gap: 10px;
    padding: 14px 22px;
    border-top: 1px solid var(--line, rgba(10,31,68,.10));
    background: var(--card, #fff);
    border-radius: 0 0 18px 18px;
    box-shadow: 0 -4px 12px -8px rgba(10,31,68,.12);
  }
  .q-foot .counter {
    flex: 1;
    font-family: 'JetBrains Mono', monospace;
    font-size: .82rem; color: var(--muted, #6B748A);
    text-align: center;
  }
  .q-foot .counter b { color: var(--ink, #0A1F44); }
  .btn-nav {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    height: 42px; padding: 0 18px; border-radius: 12px;
    font-weight: 700; font-size: .86rem;
    border: 1.5px solid var(--line, rgba(10,31,68,.10));
    background: var(--bg-tint, #EDE6D4); color: var(--ink, #0A1F44);
    transition: all .2s;
    cursor: pointer;
  }
  .btn-nav:hover:not(:disabled) { border-color: var(--brand-royal, #2C6E9B); color: var(--brand-royal, #2C6E9B); }
  .btn-nav:disabled { opacity: .4; cursor: not-allowed; }
  .btn-nav.primary {
    background: var(--brand-navy, #0A1F44);
    color: var(--brand-gold-light, #E8C766);
    border-color: var(--brand-navy, #0A1F44);
  }
  .btn-nav.primary:hover:not(:disabled) { background: var(--brand-navy-soft, #102a5c); color: var(--brand-gold-light, #E8C766); }
  .btn-submit {
    height: 42px; padding: 0 20px; border-radius: 12px;
    background: linear-gradient(135deg, var(--brand-gold, #C9A227), var(--brand-gold-light, #E8C766));
    color: var(--brand-navy, #0A1F44);
    font-weight: 800; font-size: .86rem;
    border: 1.5px solid var(--brand-gold-deep, #8B6B12);
    box-shadow: 0 10px 24px -12px rgba(201,162,39,.8);
    transition: transform .15s, box-shadow .2s;
    cursor: pointer;
  }
  .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 14px 30px -12px rgba(201,162,39,.95); }

  /* ---------- Mobile-only nav strip ---------- */
  @media (max-width: 900px) {
    .exam-head { padding: 12px 14px; gap: 10px; flex-wrap: wrap; }
    .exam-head h1 { max-width: 100%; font-size: 1.05rem; }
    .exam-head .sub { display: none; }
    .timer-box { padding: 6px 12px; }
    .timer-box .t { font-size: 1.05rem; }
    .q-scroll { padding: 18px 16px 14px; }
    .q-foot { padding: 10px 12px; gap: 6px; }
    .q-foot .counter { font-size: .72rem; }
    .btn-nav { padding: 0 12px; font-size: .78rem; }
    .btn-submit { padding: 0 14px; font-size: .78rem; }
  }

  /* Submit confirmation modal */
  .modal-backdrop {
    position: fixed; inset: 0; z-index: 200;
    background: rgba(3,6,15,.55); backdrop-filter: blur(4px);
    display: none; place-items: center;
  }
  .modal-backdrop.show { display: grid; animation: fadeIn .2s ease; }
  @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
  .modal-card {
    width: min(440px, calc(100vw - 32px));
    background: var(--card, #fff);
    border-radius: 18px;
    padding: 26px;
    box-shadow: 0 24px 60px -20px rgba(0,0,0,.45);
    border: 2px solid var(--brand-gold, #C9A227);
  }
  .modal-card h3 {
    font-family: var(--head, serif);
    font-size: 1.35rem; margin: 0 0 8px; color: var(--ink, #0A1F44);
  }
  .modal-card p { font-size: .9rem; color: var(--muted, #6B748A); margin: 0 0 8px; }
  .modal-card .warn-list {
    display: flex; flex-wrap: wrap; gap: 6px;
    margin: 10px 0 18px;
  }
  .modal-card .warn-list span {
    padding: 3px 10px; border-radius: 999px;
    background: rgba(139,30,45,.10);
    color: var(--brand-crimson, #8B1E2D);
    font-size: .74rem; font-weight: 700;
    font-family: 'JetBrains Mono', monospace;
  }
  .modal-actions { display: flex; gap: 10px; justify-content: flex-end; }
  .modal-actions .btn-nav { height: 40px; }
  .modal-actions .btn-submit { height: 40px; }

  /* Toast on auto-submit */
  .auto-toast {
    position: fixed; left: 50%; bottom: 30px; transform: translateX(-50%) translateY(20px);
    background: var(--brand-navy, #0A1F44); color: #fff;
    padding: 12px 20px; border-radius: 12px;
    font-size: .86rem; font-weight: 600;
    box-shadow: 0 16px 40px -20px rgba(0,0,0,.5);
    opacity: 0; transition: opacity .3s, transform .3s;
    z-index: 300;
    pointer-events: none;
  }
  .auto-toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

  /* Safety: ensure hidden slides truly hide */
  .q-slide[hidden] { display: none !important; }
</style>
@endpush

@section('content')
<div class="exam-shell" id="examShell">
  <span class="corner tl"></span><span class="corner tr"></span>
  <span class="corner bl"></span><span class="corner br"></span>

  {{-- ================= HEADER ================= --}}
  <header class="exam-head">
    <span class="badge-live"><span class="pulse"></span> Live Exam</span>
    <div style="min-width:0;">
      <h1 title="{{ $exam->title }}">{{ $exam->title }}</h1>
      <div class="sub">
        <span><svg class="i" width="12" height="12"><use href="#i-book"/></svg>{{ $exam->subject ?? $exam->exam_type }}</span>
        <span><svg class="i" width="12" height="12"><use href="#i-clipboard"/></svg>{{ $exam->questions->count() }} questions</span>
        <span><svg class="i" width="12" height="12"><use href="#i-clock"/></svg>{{ $exam->duration_minutes }} minutes</span>
      </div>
    </div>
    <span class="spacer"></span>
    <div class="timer-box" id="timerBox" aria-live="polite">
      <svg class="i"><use href="#i-clock"/></svg>
      <div>
        <div class="t" id="timerText">--:--</div>
        <div class="lbl">Time left</div>
      </div>
    </div>
  </header>

  {{-- ================= BODY ================= --}}
  <div class="exam-body">

    {{-- NAVIGATOR --}}
    <aside class="navigator" aria-label="Question navigator">
      <div class="nav-title">
        <span>Questions</span>
        <span class="nav-progress"><span id="answeredCount">0</span>/{{ $exam->questions->count() }}</span>
      </div>
      <div class="progress-rail"><div class="progress-fill" id="progressFill"></div></div>
      <div class="nav-grid" id="navGrid">
        @foreach($exam->questions as $i => $q)
          <button type="button" data-qid="{{ $q->id }}" data-idx="{{ $i }}" aria-label="Question {{ $i + 1 }}">{{ $i + 1 }}</button>
        @endforeach
      </div>
      <div class="nav-legend">
        <div class="row"><span class="sw answered"></span> Answered</div>
        <div class="row"><span class="sw current"></span> Current</div>
        <div class="row"><span class="sw flagged"></span> Flagged for review</div>
      </div>
    </aside>

    {{-- QUESTION AREA --}}
    <form id="examForm" method="POST" action="{{ route('portal.student.exams.submit', $exam) }}" class="q-area" autocomplete="off">
      @csrf

      <div class="q-card">
        {{-- Question header --}}
        <div class="q-head">
          <span class="q-num" id="qNum">Q1</span>
          <div class="q-meta">
            <div class="subj">{{ $exam->subject ?? $exam->exam_type }}</div>
            <span class="marks" id="qMarks"></span>
          </div>
          <button type="button" class="flag-btn" id="flagBtn" aria-pressed="false">
            <svg class="i" width="14" height="14"><use href="#i-bell"/></svg>
            <span>Flag for review</span>
          </button>
        </div>

        {{-- Scrollable question body --}}
        <div class="q-scroll" id="qScroll">
          @foreach($exam->questions as $i => $q)
            <div class="q-slide" data-qid="{{ $q->id }}" data-idx="{{ $i }}" @if($i > 0) hidden @endif>
              <p class="q-text">{{ $q->question }}</p>

              <div class="options">
                @foreach(['A' => $q->option_a, 'B' => $q->option_b, 'C' => $q->option_c, 'D' => $q->option_d] as $letter => $text)
                  <label class="opt">
                    <input type="radio"
                           name="answers[{{ $q->id }}]"
                           value="{{ $letter }}"
                           data-qid="{{ $q->id }}"
                           aria-label="Option {{ $letter }} for question {{ $i + 1 }}"
                           @checked(old('answers.'.$q->id) === $letter)>
                    <span class="letter">{{ $letter }}</span>
                    <span class="text">{{ $text }}</span>
                  </label>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>

        {{-- Footer: prev / counter / next / submit --}}
        <div class="q-foot">
          <button type="button" class="btn-nav" id="prevBtn">
            <svg class="i" width="14" height="14" style="transform:rotate(180deg)"><use href="#i-arrow"/></svg> Prev
          </button>
          <div class="counter">Question <b id="curNum">1</b> of {{ $exam->questions->count() }}</div>
          <button type="button" class="btn-nav primary" id="nextBtn">
            Next <svg class="i" width="14" height="14"><use href="#i-arrow"/></svg>
          </button>
          <button type="button" class="btn-submit" id="submitBtn">Submit</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Confirmation modal --}}
<div class="modal-backdrop" id="confirmModal" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
  <div class="modal-card">
    <h3 id="confirmTitle">Submit exam?</h3>
    <p id="confirmSummary">You have answered <b>0</b> of <b>{{ $exam->questions->count() }}</b> questions.</p>
    <div id="unansweredWrap" hidden>
      <p style="margin-bottom:4px;">Unanswered questions:</p>
      <div class="warn-list" id="unansweredList"></div>
    </div>
    <p style="margin-top:10px;">You cannot change your answers after submission.</p>
    <div class="modal-actions">
      <button type="button" class="btn-nav" id="cancelSubmit">Keep working</button>
      <button type="button" class="btn-submit" id="confirmSubmit">Yes, submit</button>
    </div>
  </div>
</div>

<div class="auto-toast" id="autoToast">⏱ Time is up — submitting your answers…</div>

<script>
(function () {
  'use strict';

  // ---------- Data from server ----------
  const TOTAL_SECONDS = {{ (int) ($remainingSeconds ?? ($exam->duration_minutes * 60)) }};
  const TOTAL_Q       = {{ $exam->questions->count() }};
  const QIDS          = @json($exam->questions->pluck('id')->values());
  const QMARKS        = @json($exam->questions->pluck('marks', 'id'));

  // ---------- State ----------
  let currentIdx = 0;
  let submitted  = false;
  const flagged  = new Set();
  const answered = () => {
    const set = new Set();
    document.querySelectorAll('input[type="radio"]:checked').forEach(i => set.add(Number(i.dataset.qid)));
    return set;
  };

  // ---------- DOM ----------
  const timerText   = document.getElementById('timerText');
  const timerBox    = document.getElementById('timerBox');
  const navGrid     = document.getElementById('navGrid');
  const slides      = Array.from(document.querySelectorAll('.q-slide'));
  const qNum        = document.getElementById('qNum');
  const qMarks      = document.getElementById('qMarks');
  const curNum      = document.getElementById('curNum');
  const prevBtn     = document.getElementById('prevBtn');
  const nextBtn     = document.getElementById('nextBtn');
  const submitBtn   = document.getElementById('submitBtn');
  const flagBtn     = document.getElementById('flagBtn');
  const answeredEl  = document.getElementById('answeredCount');
  const progressEl  = document.getElementById('progressFill');
  const form        = document.getElementById('examForm');
  const modal       = document.getElementById('confirmModal');
  const confirmSum  = document.getElementById('confirmSummary');
  const unansWrap   = document.getElementById('unansweredWrap');
  const unansList   = document.getElementById('unansweredList');
  const autoToast   = document.getElementById('autoToast');
  const qScroll     = document.getElementById('qScroll');

  // ---------- Timer ----------
  let remaining = TOTAL_SECONDS;
  function fmt(s) {
    const m = Math.floor(s / 60);
    const sec = s % 60;
    return String(m).padStart(2, '0') + ':' + String(sec).padStart(2, '0');
  }
  function paintTimer() {
    timerText.textContent = fmt(Math.max(0, remaining));
    timerBox.classList.toggle('warn',   remaining <= 300 && remaining > 60);
    timerBox.classList.toggle('danger', remaining <= 60);
  }
  paintTimer();

  const tick = setInterval(() => {
    if (submitted) { clearInterval(tick); return; }
    remaining--;
    paintTimer();
    if (remaining <= 0) {
      clearInterval(tick);
      autoToast.classList.add('show');
      submitted = true;
      setTimeout(() => form.submit(), 900);
    }
  }, 1000);

  // ---------- Navigation ----------
  function goTo(idx) {
    if (idx < 0 || idx >= TOTAL_Q) return;
    currentIdx = idx;
    slides.forEach((s, i) => { s.hidden = i !== idx; });
    qNum.textContent   = 'Q' + (idx + 1);
    curNum.textContent = idx + 1;

    const rawMarks = Number(QMARKS[QIDS[idx]] ?? 1);
    qMarks.textContent = rawMarks + ' mark' + (rawMarks === 1 ? '' : 's');

    if (qScroll) qScroll.scrollTop = 0;

    navGrid.querySelectorAll('button').forEach(b => {
      b.classList.toggle('active', Number(b.dataset.idx) === idx);
    });

    const isFlagged = flagged.has(QIDS[idx]);
    flagBtn.classList.toggle('on', isFlagged);
    flagBtn.setAttribute('aria-pressed', String(isFlagged));
    flagBtn.querySelector('span').textContent = isFlagged ? 'Flagged' : 'Flag for review';

    prevBtn.disabled = idx === 0;
    nextBtn.disabled = idx === TOTAL_Q - 1;
  }

  // ---------- Answered / progress painting ----------
  function paintProgress() {
    const done = answered();
    navGrid.querySelectorAll('button').forEach(b => {
      const qid = Number(b.dataset.qid);
      b.classList.toggle('answered', done.has(qid));
      b.classList.toggle('flagged', flagged.has(qid));
    });
    answeredEl.textContent = done.size;
    progressEl.style.width = TOTAL_Q ? (done.size / TOTAL_Q * 100) + '%' : '0%';
  }

  // ---------- Flag toggle ----------
  flagBtn.addEventListener('click', () => {
    const qid = QIDS[currentIdx];
    if (flagged.has(qid)) flagged.delete(qid);
    else flagged.add(qid);
    paintProgress();
    goTo(currentIdx);
  });

  // ---------- Nav grid clicks ----------
  navGrid.addEventListener('click', (e) => {
    const btn = e.target.closest('button[data-idx]');
    if (!btn) return;
    goTo(Number(btn.dataset.idx));
  });

  // ---------- Prev / Next ----------
  prevBtn.addEventListener('click', () => goTo(currentIdx - 1));
  nextBtn.addEventListener('click', () => goTo(currentIdx + 1));

  // ---------- Answer change tracking ----------
  form.addEventListener('change', (e) => {
    if (e.target.matches('input[type="radio"]')) paintProgress();
  });

  // ---------- Keyboard shortcuts ----------
  document.addEventListener('keydown', (e) => {
    if (e.target.matches('input[type="text"], input[type="number"], textarea, select')) return;
    if (modal.classList.contains('show')) return;

    if (e.key === 'ArrowLeft')  { e.preventDefault(); goTo(currentIdx - 1); }
    if (e.key === 'ArrowRight') { e.preventDefault(); goTo(currentIdx + 1); }
    if (e.key === 'f' || e.key === 'F') { e.preventDefault(); flagBtn.click(); }

    const letterMap = { '1': 'A', '2': 'B', '3': 'C', '4': 'D',
                        'a': 'A', 'b': 'B', 'c': 'C', 'd': 'D',
                        'A': 'A', 'B': 'B', 'C': 'C', 'D': 'D' };
    const letter = letterMap[e.key];
    if (letter) {
      const qid = QIDS[currentIdx];
      const radio = form.querySelector(`input[name="answers[${qid}]"][value="${letter}"]`);
      if (radio) { radio.checked = true; paintProgress(); }
    }
  });

  // ---------- Submit modal ----------
  function openModal() {
    const done = answered();
    confirmSum.innerHTML = `You have answered <b>${done.size}</b> of <b>${TOTAL_Q}</b> questions.`;

    const unansweredIdx = [];
    QIDS.forEach((qid, i) => { if (!done.has(qid)) unansweredIdx.push(i + 1); });

    if (unansweredIdx.length) {
      unansWrap.hidden = false;
      unansList.innerHTML = unansweredIdx.map(n => `<span>Q${n}</span>`).join('');
    } else {
      unansWrap.hidden = true;
      unansList.innerHTML = '';
    }
    modal.classList.add('show');
  }
  function closeModal() { modal.classList.remove('show'); }

  submitBtn.addEventListener('click', openModal);
  document.getElementById('cancelSubmit').addEventListener('click', closeModal);
  document.getElementById('confirmSubmit').addEventListener('click', () => {
    submitted = true;
    clearInterval(tick);
    form.submit();
  });
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('show')) closeModal();
  });

  // ---------- Warn on accidental close ----------
  window.addEventListener('beforeunload', (e) => {
    if (!submitted && remaining > 0) {
      e.preventDefault();
      e.returnValue = '';
    }
  });
  form.addEventListener('submit', () => { submitted = true; });

  // ---------- Init ----------
  paintProgress();
  goTo(0);
})();
</script>
@endsection