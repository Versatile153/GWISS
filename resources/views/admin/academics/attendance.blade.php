@extends('layouts.admin')

@section('title', 'Attendance')
@section('page_title', 'Attendance Overview')
@section('page_sub', 'Daily attendance across all classes')

@section('content')
<div class="card" style="margin-bottom:20px;">
  <div class="card-b">
    <form method="GET" action="{{ route('portal.admin.attendance') }}" style="display:flex; gap:12px; align-items:end; flex-wrap:wrap;">
      <div>
        <label style="font-size:.72rem; font-weight:700; display:block; margin-bottom:4px; text-transform:uppercase; color:var(--muted);">Date</label>
        <input type="date" name="date" value="{{ $date }}" style="height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line); background:var(--bg); color:var(--ink);">
      </div>
      <button type="submit" class="btn btn-navy" style="height:42px;">View</button>
    </form>
  </div>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(140px, 1fr)); gap:12px; margin-bottom:20px;">
  <div class="card" style="padding:16px; text-align:center;">
    <p style="font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:700;">Present</p>
    <b style="font-family:var(--head); font-size:1.8rem; color:#065f46; display:block;">{{ $summary['present'] }}</b>
  </div>
  <div class="card" style="padding:16px; text-align:center;">
    <p style="font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:700;">Absent</p>
    <b style="font-family:var(--head); font-size:1.8rem; color:var(--brand-crimson); display:block;">{{ $summary['absent'] }}</b>
  </div>
  <div class="card" style="padding:16px; text-align:center;">
    <p style="font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:700;">Late</p>
    <b style="font-family:var(--head); font-size:1.8rem; color:var(--brand-gold-deep); display:block;">{{ $summary['late'] }}</b>
  </div>
  <div class="card" style="padding:16px; text-align:center;">
    <p style="font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:700;">Excused</p>
    <b style="font-family:var(--head); font-size:1.8rem; color:var(--brand-navy); display:block;">{{ $summary['excused'] }}</b>
  </div>
</div>

<div class="card">
  <div class="card-h"><h2>Records for {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</h2></div>
  <div class="table-wrap">
    <table style="width:100%; border-collapse:collapse; min-width:600px;">
      <thead>
        <tr style="background:var(--bg-tint); border-bottom:1px solid var(--line);">
          <th style="padding:12px 20px; text-align:left; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Student</th>
          <th style="padding:12px 20px; text-align:left; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Class</th>
          <th style="padding:12px 20px; text-align:left; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse($records as $rec)
          <tr style="border-bottom:1px solid var(--line);">
            <td style="padding:12px 20px;">{{ $rec->student->name ?? '—' }}</td>
            <td style="padding:12px 20px;">{{ $rec->schoolClass->name ?? '—' }}</td>
            <td style="padding:12px 20px;">
              <span style="padding:3px 10px; border-radius:6px; font-size:.78rem; font-weight:700; 
                @if($rec->status === 'present') background:#ecfdf5; color:#065f46;
                @elseif($rec->status === 'absent') background:#fef2f2; color:#991b1b;
                @elseif($rec->status === 'late') background:#fffbeb; color:#92400e;
                @else background:var(--bg-tint); color:var(--ink-soft);
                @endif">
                {{ ucfirst($rec->status) }}
              </span>
            </td>
          </tr>
        @empty
          <tr><td colspan="3" style="padding:40px; text-align:center; color:var(--muted);">No attendance records for this date.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($records->hasPages())
    <div style="padding:16px; border-top:1px solid var(--line); display:flex; justify-content:center;">{{ $records->links() }}</div>
  @endif
</div>
@endsection