@extends('layouts.hybrid-exam')

@section('title', 'Exam Result — ' . $attempt->paper->title)
@section('page_title', 'Exam Result')
@section('page_sub', $attempt->paper->title)

@section('content')
  <div class="panel" style="margin-bottom:22px">
    <div class="panel-h">
      <h2>Summary</h2>
      <span class="tag">{{ ucfirst($attempt->status) }}</span>
    </div>
    <div style="padding:22px;display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:18px">
      <div>
        <div class="hint">MCQ Score</div>
        <div class="qcount">{{ $attempt->mcq_score ?? 0 }}<small>marks</small></div>
      </div>
      <div>
          
        <div class="hint">Time Spent</div>
        <div class="qcount">{{ gmdate('H:i:s', (int) $attempt->time_spent_seconds) }}<small>hh:mm:ss</small></div>
      </div>
      <div>
        <div class="hint">Submitted</div>
        <div class="qcount" style="font-size:1rem">
          {{ $attempt->submitted_at?->format('d M Y, H:i') ?? '—' }}
        </div>
      </div>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h">
      <h2>Audit Log</h2>
      <span class="count quiet">{{ $logs->count() }}</span>
    </div>
    @if ($logs->isEmpty())
      <div class="empty">No events recorded.</div>
    @else
      <ul class="rows">
        @foreach ($logs as $log)
          <li class="row">
            <span class="avatar" aria-hidden="true">{{ strtoupper(substr($log->event, 0, 1)) }}</span>
            <div class="row-body">
              <span class="row-title">{{ $log->event }}</span>
              <span class="row-meta">
                <span>{{ $log->created_at->format('d M Y, H:i:s') }}</span>
                @if ($log->ip_address)<span>IP: {{ $log->ip_address }}</span>@endif
              </span>
            </div>
          </li>
        @endforeach
      </ul>
    @endif
  </div>
@endsection