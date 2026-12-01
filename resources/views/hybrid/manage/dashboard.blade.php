@extends('layouts.hybrid-exam')

@section('title', 'Hybrid Exam Dashboard')
@section('page_title', 'Hybrid Exam Dashboard')
@section('page_sub', 'Your CBT and written papers, and the scripts waiting for your marks.')

@section('page_actions')
  <a href="{{ route('staff.hybrid.papers.create') }}" class="btn btn-gold">
    <svg class="i"><use href="#i-plus"/></svg> Create paper
  </a>
  <a href="{{ route('staff.hybrid.papers.index') }}" class="btn btn-ghost">
    <svg class="i"><use href="#i-file"/></svg> All papers
  </a>
  @if (\Illuminate\Support\Facades\Route::has('staff.hybrid.results.index'))
    <a href="{{ route('staff.hybrid.results.index') }}" class="btn btn-ghost">
      <svg class="i"><use href="#i-check-c"/></svg> Results
    </a>
  @endif
@endsection

@push('styles')
<style>
  /* Dashboard-only styles */
  .hx-stats{background:var(--surface);border:1px solid var(--line);border-radius:var(--r-lg);overflow:hidden;margin-bottom:22px}
  .hx-stats-grid{display:grid;grid-template-columns:repeat(4,1fr)}
  .hx-stat{padding:22px 24px;border-right:1px solid var(--line);display:flex;flex-direction:column;gap:4px}
  .hx-stat:last-child{border-right:none}
  .hx-stat b{font:700 2.8rem/1 var(--font-head);color:var(--navy);font-variant-numeric:tabular-nums}
  .hx-stat span{font-size:.88rem;font-weight:600}
  .hx-stat small{font-size:.78rem;color:var(--muted)}
  .hx-stat.is-total b{color:var(--gold-deep)}

  .hx-comp{padding:16px 24px 18px;border-top:1px solid var(--line);background:#fdfbf4}
  .hx-comp-bar{display:flex;height:10px;border-radius:99px;overflow:hidden;background:rgba(10,31,68,.08);gap:2px}
  .hx-comp-bar i{display:block;height:100%;transform-origin:left;animation:hx-grow .9s cubic-bezier(.2,.7,.2,1) both}
  .hx-comp-bar .s-draft{background:var(--slate)}
  .hx-comp-bar .s-published{background:var(--green);animation-delay:.1s}
  .hx-comp-bar .s-closed{background:var(--crimson);animation-delay:.2s}
  .hx-comp-key{display:flex;gap:6px 22px;flex-wrap:wrap;margin-top:10px;font-size:.78rem;color:var(--muted)}
  .hx-comp-key span{display:inline-flex;align-items:center;gap:7px}
  .hx-comp-key span::before{content:'';width:9px;height:9px;border-radius:3px;background:var(--slate)}
  .hx-comp-key .k-published::before{background:var(--green)}
  .hx-comp-key .k-closed::before{background:var(--crimson)}
  @keyframes hx-grow{from{transform:scaleX(0)}to{transform:scaleX(1)}}

  .hx-cols{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:22px;align-items:start}
  .hx-queue{border-color:rgba(155,28,46,.28)}
  .hx-queue .panel-h{background:linear-gradient(90deg,rgba(155,28,46,.06),transparent 70%)}

  @media(max-width:900px){
    .hx-stats-grid{grid-template-columns:repeat(2,1fr)}
    .hx-stat:nth-child(2){border-right:none}
    .hx-stat:nth-child(-n+2){border-bottom:1px solid var(--line)}
    .hx-cols{grid-template-columns:1fr}
  }
  @media(max-width:520px){
    .row{padding:14px 16px}.panel-h{padding:16px}
    .hx-stat{padding:18px 16px}.hx-stat b{font-size:2.3rem}
    .row .btn{padding:6px 12px}
  }
</style>
@endpush

@section('content')
  @php
    $total = max((int) ($stats['total'] ?? 0), 0);
    $share = fn ($n) => $total ? round(($n / $total) * 100) : 0;
  @endphp

  {{-- Overview --}}
  <section class="hx-stats" aria-label="Paper overview">
    <div class="hx-stats-grid">
      <div class="hx-stat is-total">
        <b>{{ $stats['total'] }}</b>
        <span>Total papers</span>
        <small>Across all classes</small>
      </div>
      <div class="hx-stat">
        <b>{{ $stats['draft'] }}</b>
        <span>Drafts</span>
        <small>{{ $share($stats['draft']) }}% still being written</small>
      </div>
      <div class="hx-stat">
        <b>{{ $stats['published'] }}</b>
        <span>Published</span>
        <small>{{ $share($stats['published']) }}% open to students</small>
      </div>
      <div class="hx-stat">
        <b>{{ $stats['closed'] }}</b>
        <span>Closed</span>
        <small>{{ $share($stats['closed']) }}% finished</small>
      </div>
    </div>

    @if ($total > 0)
      <div class="hx-comp">
        <div class="hx-comp-bar" role="img"
             aria-label="{{ $stats['draft'] }} drafts, {{ $stats['published'] }} published, {{ $stats['closed'] }} closed">
          @if ($stats['draft'])<i class="s-draft" style="flex:{{ $stats['draft'] }}"></i>@endif
          @if ($stats['published'])<i class="s-published" style="flex:{{ $stats['published'] }}"></i>@endif
          @if ($stats['closed'])<i class="s-closed" style="flex:{{ $stats['closed'] }}"></i>@endif
        </div>
        <div class="hx-comp-key" aria-hidden="true">
          <span class="k-draft">Draft</span>
          <span class="k-published">Published</span>
          <span class="k-closed">Closed</span>
        </div>
      </div>
    @endif
  </section>

  <div class="hx-cols">

    {{-- Grading queue: the main job on this page --}}
    <section class="panel hx-queue" aria-labelledby="queue-h">
      <div class="panel-h">
        <h2 id="queue-h">
          Awaiting grading
          @if (count($pendingGrading))
            <span class="count">{{ count($pendingGrading) }}</span>
          @endif
        </h2>
        <a href="{{ route('staff.hybrid.attempts.index') }}" class="btn btn-ghost btn-sm">Open queue</a>
      </div>

      @forelse ($pendingGrading as $attempt)
        @if ($loop->first)<ul class="rows">@endif
          <li>
            <a href="{{ route('staff.hybrid.attempts.grade', $attempt) }}" class="row">
              <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($attempt->display_name ?? 'S', 0, 1)) }}</span>
              <span class="row-body">
                <span class="row-title">{{ $attempt->display_name ?? 'Student' }}</span>
                <span class="row-meta">
                  <span>{{ $attempt->paper->title ?? 'Unknown paper' }}</span>
                  <span>{{ $attempt->submitted_at?->diffForHumans() ?? 'Not submitted' }}</span>
                </span>
              </span>
              <span class="btn btn-crimson btn-sm">Grade</span>
            </a>
          </li>
        @if ($loop->last)</ul>@endif
      @empty
        <div class="empty">
          <b>All caught up</b>
          No submissions are waiting for marks.
        </div>
      @endforelse
    </section>

    {{-- Recent papers --}}
    <section class="panel" aria-labelledby="papers-h">
      <div class="panel-h">
        <h2 id="papers-h">Recent papers</h2>
        <a href="{{ route('staff.hybrid.papers.index') }}" class="btn btn-ghost btn-sm">View all</a>
      </div>

      @forelse ($recentPapers as $paper)
        @if ($loop->first)<ul class="rows">@endif
          <li>
            <a href="{{ route('staff.hybrid.papers.edit', $paper) }}" class="row">
              <span class="row-body">
                <span class="row-title">{{ $paper->title }}</span>
                <span class="row-meta">
                  <span>{{ $paper->subject }}</span>
                  <span>{{ $paper->class_level }}</span>
                  <span class="pill st-{{ $paper->status }}">{{ ucfirst($paper->status) }}</span>
                </span>
              </span>
              <span class="qcount">{{ $paper->questions_count }}<small>{{ \Illuminate\Support\Str::plural('question', $paper->questions_count) }}</small></span>
            </a>
          </li>
        @if ($loop->last)</ul>@endif
      @empty
        <div class="empty">
          <b>No papers yet</b>
          Build a paper with CBT questions, written questions, or both.
          <div><a href="{{ route('staff.hybrid.papers.create') }}" class="btn btn-navy btn-sm"><svg class="i"><use href="#i-plus"/></svg> Create your first paper</a></div>
        </div>
      @endforelse
    </section>

  </div>
@endsection