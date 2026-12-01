{{-- resources/views/student/timetable.blade.php --}}
@extends('layouts.student')

@section('title', 'Timetable')
@section('page_title', 'Class Timetable')
@section('page_sub', $className . ' · ' . $term . ' · ' . $session)

@push('styles')
<style>
  .tt-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
  .tt-table{border-collapse:separate;border-spacing:0;min-width:780px;width:100%}
  .tt-table th,.tt-table td{padding:12px 14px;border-bottom:1px solid var(--line);vertical-align:top}
  .tt-table thead th{
    background:var(--bg-tint);font-size:.72rem;color:var(--muted);
    text-transform:uppercase;letter-spacing:.06em;font-weight:700;text-align:left;
    position:sticky;top:0;z-index:2;
  }
  .tt-table tbody td:first-child{
    background:var(--bg-tint);font-weight:700;font-size:.8rem;color:var(--brand-navy);
    white-space:nowrap;
  }
  .slot{
    display:block;padding:10px 12px;border-radius:10px;font-size:.82rem;
    background:linear-gradient(135deg,rgba(44,110,155,.10),rgba(44,110,155,.04));
    border-left:3px solid var(--brand-royal);
  }
  .slot b{display:block;color:var(--ink);font-weight:600;margin-bottom:2px}
  .slot span{display:block;color:var(--muted);font-size:.72rem}
  .slot .room{margin-top:4px;color:var(--brand-royal);font-weight:600;font-size:.7rem}
  .free{color:var(--muted);font-size:.78rem;font-style:italic}

  .today-strip{
    display:flex;gap:12px;overflow-x:auto;padding:4px 2px 10px;margin-bottom:18px;
  }
  .today-card{
    flex:none;min-width:180px;padding:12px 14px;border-radius:12px;
    background:#fff;border:1px solid var(--line);border-left:4px solid var(--brand-gold);
  }
  .today-card b{display:block;color:var(--ink);font-size:.86rem}
  .today-card span{font-size:.72rem;color:var(--muted)}
  .today-card .time{color:var(--brand-gold-deep);font-weight:700;font-size:.72rem;margin-bottom:4px;display:block}

  .empty{
    text-align:center;padding:60px 20px;color:var(--muted);
    background:#fff;border:1px dashed var(--line);border-radius:14px;
  }
  .empty b{display:block;color:var(--ink);margin-bottom:6px;font-family:var(--head);font-size:1.1rem}
</style>
@endpush

@section('content')
  @if($todaySlots->isNotEmpty())
    <h2 style="font-family:var(--head);font-size:.85rem;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;margin:0 0 10px">Today · {{ $today }}</h2>
    <div class="today-strip">
      @foreach($todaySlots as $s)
        <div class="today-card">
          <span class="time">{{ substr($s->start_time,0,5) }}–{{ substr($s->end_time,0,5) }}</span>
          <b>{{ $s->subject->name ?? 'Free Period' }}</b>
          <span>{{ $s->staff->name ?? '—' }}@if($s->room) · {{ $s->room }}@endif</span>
        </div>
      @endforeach
    </div>
  @endif

  @if(empty($times))
    <div class="empty">
      <b>No timetable yet</b>
      Your class timetable hasn't been published for {{ $term }} {{ $session }}.
    </div>
  @else
    <div class="card">
      <div class="card-h">
        <h2>Weekly Schedule</h2>
        <span style="font-size:.78rem;color:var(--muted)">{{ $term }} · {{ $session }}</span>
      </div>
      <div class="tt-wrap">
        <table class="tt-table">
          <thead>
            <tr>
              <th style="width:130px">Time</th>
              @foreach($days as $day)
                <th>{{ $day }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach($times as $time)
              <tr>
                <td>{{ $time }}</td>
                @foreach($days as $day)
                  @php $slot = $grid[$day][$time] ?? null; @endphp
                  <td>
                    @if($slot)
                      <div class="slot">
                        <b>{{ $slot->subject->name ?? 'Free Period' }}</b>
                        <span>{{ $slot->staff->name ?? '—' }}</span>
                        @if($slot->room)<div class="room">🏠 {{ $slot->room }}</div>@endif
                      </div>
                    @else
                      <span class="free">—</span>
                    @endif
                  </td>
                @endforeach
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif
@endsection