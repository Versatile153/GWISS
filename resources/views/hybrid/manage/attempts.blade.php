@extends('layouts.hybrid-exam')

@section('title', 'Grading Queue')
@section('page_title', 'Grading Queue')
@section('page_sub', 'Student submissions that need your marks.')

@section('page_actions')
  <a href="{{ route('staff.hybrid.dashboard') }}" class="btn btn-ghost">Dashboard</a>
  <a href="{{ route('staff.hybrid.papers.index') }}" class="btn btn-ghost">All papers</a>
@endsection

@push('styles')
<style>
  .filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px}
  .filter{display:inline-flex;align-items:center;gap:8px;min-height:40px;padding:8px 16px;border-radius:999px;
    border:1.5px solid var(--line-strong);background:#fff;font-weight:600;font-size:.86rem;text-decoration:none;transition:border-color .15s,background-color .15s}
  .filter:hover{border-color:var(--gold)}
  .filter[aria-current="page"]{background:var(--navy);color:#fff;border-color:var(--navy)}
  .filter .n{font-size:.74rem;font-weight:700;background:var(--parchment);color:var(--navy);border-radius:999px;padding:2px 8px}
  .filter[aria-current="page"] .n{background:rgba(255,255,255,.18);color:#fff}
</style>
@endpush

@section('content')
  @if (session('ok'))<div class="alert alert-ok" role="status">{{ session('ok') }}</div>@endif

  <nav class="filters" aria-label="Filter submissions">
    @foreach (['pending' => 'Needs grading', 'graded' => 'Graded', 'all' => 'All submitted'] as $key => $label)
      <a href="{{ route('staff.hybrid.attempts.index', ['status' => $key]) }}" class="filter"
         @if ($status === $key) aria-current="page" @endif>
        {{ $label }} <span class="n">{{ $counts[$key] }}</span>
      </a>
    @endforeach
  </nav>

  <section class="panel">
    @if ($attempts->count())
      <div class="tbl-wrap">
        <table class="tbl">
          <thead>
            <tr><th>Student</th><th>Paper</th><th>Submitted</th><th>Status</th><th></th></tr>
          </thead>
          <tbody>
            @foreach ($attempts as $a)
              <tr>
                <td>
                  <span class="t-title">{{ $a->student->name ?? 'Student' }}</span>
                </td>
                <td>
                  <span class="t-title">{{ $a->paper->title ?? 'Unknown paper' }}</span>
                  <span class="t-sub">{{ $a->paper->subject ?? '' }} {{ $a->paper->class_level ?? '' }}</span>
                </td>
                <td>
                  {{ $a->submitted_at?->format('d M Y, g:i A') ?? 'Not submitted' }}
                  <span class="t-sub" style="display:block">{{ $a->submitted_at?->diffForHumans() }}</span>
                </td>
                <td>
                  @if ($a->status === 'graded')
                    <span class="pill st-published">Graded</span>
                  @else
                    <span class="pill st-closed">Needs grading</span>
                  @endif
                </td>
                <td class="t-end">
                  <a href="{{ route('staff.hybrid.attempts.grade', $a) }}"
                     class="btn btn-sm {{ $a->status === 'graded' ? 'btn-ghost' : 'btn-crimson' }}">
                    {{ $a->status === 'graded' ? 'Review' : 'Grade' }}
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="empty">
        <b>{{ $status === 'pending' ? 'All caught up' : 'Nothing here yet' }}</b>
        {{ $status === 'pending' ? 'No submissions are waiting for marks.' : 'No submissions match this filter.' }}
      </div>
    @endif
  </section>

  <div style="margin-top:20px">{{ $attempts->links() }}</div>
@endsection