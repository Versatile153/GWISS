@extends('layouts.student')

@section('title', 'Assignments')
@section('page_title', 'My Assignments')
@section('page_sub', 'Track your pending and completed assignments')

@section('content')
<div class="card">
    <div class="table-wrap">
        <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
            <thead>
                <tr style="background: var(--bg-tint); border-bottom: 1px solid var(--line);">
                    <th style="padding: 14px 20px; text-align: left; font-size: .75rem; color: var(--muted); text-transform: uppercase;">Title</th>
                    <th style="padding: 14px 20px; text-align: left; font-size: .75rem; color: var(--muted); text-transform: uppercase;">Subject</th>
                    <th style="padding: 14px 20px; text-align: left; font-size: .75rem; color: var(--muted); text-transform: uppercase;">Due Date</th>
                    <th style="padding: 14px 20px; text-align: right; font-size: .75rem; color: var(--muted); text-transform: uppercase;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $assignment)
                    @php $isPast = \Carbon\Carbon::parse($assignment->due_date)->isPast(); @endphp
                    <tr style="border-bottom: 1px solid var(--line);">
                        <td style="padding: 14px 20px; font-weight: 600;">{{ $assignment->title }}</td>
                        <td style="padding: 14px 20px;">{{ $assignment->subject ?? 'General' }}</td>
                        <td style="padding: 14px 20px; color: {{ $isPast ? 'var(--brand-crimson)' : 'var(--ink)' }}; font-weight: {{ $isPast ? '700' : '500' }};">
                            {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') }}
                        </td>
                        <td style="padding: 14px 20px; text-align: right;">
                            @if($isPast)
                                <span style="padding: 4px 10px; border-radius: 6px; background: #fef2f2; color: #991b1b; font-size: .75rem; font-weight: 700;">Overdue</span>
                            @else
                                <span style="padding: 4px 10px; border-radius: 6px; background: #ecfdf5; color: #065f46; font-size: .75rem; font-weight: 700;">Pending</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 40px 20px; text-align: center; color: var(--muted);">
                            <svg class="i" style="width: 40px; height: 40px; opacity: .4; margin-bottom: 12px;"><use href="#i-clipboard"/></svg>
                            <p>No assignments found for {{ $className }} yet.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection