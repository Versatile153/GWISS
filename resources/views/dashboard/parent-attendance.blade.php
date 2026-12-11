@extends('layouts.parent')

@section('title', 'Attendance')

@section('content')
<div class="page-head">
    <h1>Attendance</h1>
    <p>{{ $child->name }}</p>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-h"><h2>Overview</h2></div>
    <div class="card-b">
        @if($summary['pct'] === null)
            <p>No attendance records yet.</p>
        @else
            <p><strong>{{ $summary['pct'] }}%</strong> attendance
               ({{ $summary['present'] }} present, {{ $summary['late'] }} late,
               {{ $summary['absent'] }} absent of {{ $summary['total'] }} days).</p>
        @endif
    </div>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-h"><h2>Last 12 weeks</h2></div>
    <div class="card-b">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="text-align:left;border-bottom:1px solid var(--line);">
                    <th style="padding:8px 6px;">Week of</th>
                    <th style="padding:8px 6px;">Present</th>
                    <th style="padding:8px 6px;">Late</th>
                    <th style="padding:8px 6px;">Absent</th>
                    <th style="padding:8px 6px;">%</th>
                </tr>
            </thead>
            <tbody>
                @foreach($weeks as $w)
                    <tr style="border-bottom:1px solid var(--line);">
                        <td style="padding:8px 6px;">{{ $w['label'] }}</td>
                        <td style="padding:8px 6px;">{{ $w['present'] }}</td>
                        <td style="padding:8px 6px;">{{ $w['late'] }}</td>
                        <td style="padding:8px 6px;">{{ $w['absent'] }}</td>
                        <td style="padding:8px 6px;">{{ $w['pct'] !== null ? $w['pct'] . '%' : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-h"><h2>Recent absences</h2></div>
    <div class="card-b">
        @forelse($absences as $a)
            <p>{{ $a['date'] }}@if($a['reason']) — {{ $a['reason'] }}@endif</p>
        @empty
            <p>No recorded absences. 🎉</p>
        @endforelse
    </div>
</div>
@endsection