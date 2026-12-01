@extends('layouts.student')

@section('title', 'My Attendance')
@section('page_title', 'Attendance Record')
@section('page_sub', 'Track your daily attendance')

@section('content')
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px;">
    <div class="card" style="padding: 20px; text-align: center;">
        <p style="font-size: .75rem; color: var(--muted); text-transform: uppercase; font-weight: 700;">Total Days</p>
        <b style="font-family: var(--head); font-size: 2.2rem; color: var(--brand-navy);">{{ $total }}</b>
    </div>
    <div class="card" style="padding: 20px; text-align: center;">
        <p style="font-size: .75rem; color: var(--muted); text-transform: uppercase; font-weight: 700;">Present</p>
        <b style="font-family: var(--head); font-size: 2.2rem; color: #065f46;">{{ $present }}</b>
    </div>
    <div class="card" style="padding: 20px; text-align: center;">
        <p style="font-size: .75rem; color: var(--muted); text-transform: uppercase; font-weight: 700;">Attendance Rate</p>
        <b style="font-family: var(--head); font-size: 2.2rem; color: var(--brand-royal);">{{ $pct }}%</b>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table style="width: 100%; border-collapse: collapse; min-width: 500px;">
            <thead>
                <tr style="background: var(--bg-tint); border-bottom: 1px solid var(--line);">
                    <th style="padding: 14px 20px; text-align: left; font-size: .75rem; color: var(--muted); text-transform: uppercase;">Date</th>
                    <th style="padding: 14px 20px; text-align: left; font-size: .75rem; color: var(--muted); text-transform: uppercase;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $record)
                    <tr style="border-bottom: 1px solid var(--line);">
                        <td style="padding: 14px 20px; font-weight: 600;">{{ \Carbon\Carbon::parse($record->date)->format('l, M d, Y') }}</td>
                        <td style="padding: 14px 20px;">
                            <span style="padding: 4px 10px; border-radius: 6px; font-size: .75rem; font-weight: 700;
                                @if($record->status === 'present') background: #ecfdf5; color: #065f46;
                                @elseif($record->status === 'absent') background: #fef2f2; color: #991b1b;
                                @elseif($record->status === 'late') background: #fffbeb; color: #92400e;
                                @else background: var(--bg-tint); color: var(--muted); @endif">
                                {{ ucfirst($record->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="padding: 40px 20px; text-align: center; color: var(--muted);">No attendance records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())
        <div style="padding: 16px 20px; border-top: 1px solid var(--line);">
            {{ $records->links() }}
        </div>
    @endif
</div>
@endsection