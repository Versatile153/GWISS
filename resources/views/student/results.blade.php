@extends('layouts.student')

@section('title', 'My Results')
@section('page_title', 'My Results')
@section('page_sub', 'View your academic performance across terms')

@section('content')
<div class="card" style="margin-bottom: 20px;">
    <div class="card-h"><h2>Termly Report Sheets</h2></div>

    @if($sheets->isEmpty())
        <div class="card-b" style="text-align: center; color: var(--muted); padding: 48px 24px;">
            <svg class="i" style="width: 44px; height: 44px; opacity: .4; margin-bottom: 14px;"><use href="#i-award"/></svg>
            <p style="margin: 0 0 4px; font-weight: 600; color: var(--ink);">No report cards yet</p>
            <p style="margin: 0; font-size: .85rem;">Official report cards haven't been published for you yet. Check back after your teachers submit scores.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--bg-tint); border-bottom: 1px solid var(--line);">
                        <th style="padding: 14px 20px; text-align: left;">Term</th>
                        <th style="padding: 14px 20px; text-align: left;">Session</th>
                        <th style="padding: 14px 20px; text-align: left;">Total Marks</th>
                        <th style="padding: 14px 20px; text-align: left;">Average</th>
                        <th style="padding: 14px 20px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sheets as $sheet)
                        @php
                            $avg = (float) $sheet->avg_score;
                            $pillClass = $avg >= 75 ? 'excellent' : ($avg >= 50 ? 'good' : 'needs-work');
                        @endphp
                        <tr style="border-bottom: 1px solid var(--line); transition: background .15s;"
                            onmouseover="this.style.background='var(--bg-tint)'"
                            onmouseout="this.style.background='transparent'">
                            <td style="padding: 16px 20px; font-weight: 600;">{{ $sheet->term }}</td>
                            <td style="padding: 16px 20px; color: var(--muted);">{{ $sheet->session }}</td>
                            <td style="padding: 16px 20px;">
                                {{ number_format($sheet->total_marks, 2) }}
                                <span style="color: var(--muted); font-size: .8rem;">/ {{ number_format($sheet->total_obtainable, 2) }}</span>
                            </td>
                            <td style="padding: 16px 20px;">
                                <span class="score-pill score-pill-{{ $pillClass }}">
                                    {{ number_format($avg, 2) }}%
                                </span>
                            </td>
                            <td style="padding: 16px 20px; text-align: right;">
                                {{-- ✅ Pointing to the public scratch card result checker --}}
                                <a href="{{ route('results.check.form') }}"
                                   class="btn btn-royal"
                                   style="padding: 8px 14px; font-size: .8rem; min-height: 34px; display: inline-flex; align-items: center; gap: 6px;">
                                    <svg class="i" style="width: 14px; height: 14px;"><use href="#i-print"/></svg>
                                    Print (Requires PIN)
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@if($rawScores->isNotEmpty())
    <div class="card">
        <div class="card-h"><h2>Subject Breakdown (Live Scores)</h2></div>
        <div class="card-b">
            @foreach($rawScores as $term => $scores)
                <div style="margin-bottom: 20px;">
                    <h3 style="font-size: .95rem; margin: 0 0 10px; color: var(--brand-navy); font-weight: 600; text-transform: uppercase; letter-spacing: .04em;">
                        {{ $term }}
                        <span style="font-size: .75rem; font-weight: 400; color: var(--muted); text-transform: none; letter-spacing: 0;">&middot; {{ $scores->count() }} {{ Str::plural('subject', $scores->count()) }}</span>
                    </h3>

                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 12px;">
                        @foreach($scores as $score)
                            <div style="background: var(--bg-tint); padding: 14px; border-radius: 10px; border: 1px solid var(--line);">
                                <div style="display: flex; justify-content: space-between; align-items: baseline; gap: 8px;">
                                    <b style="font-size: .85rem; color: var(--ink); line-height: 1.3;">{{ $score->subject }}</b>
                                    <span style="font-size: .95rem; font-weight: 700; color: var(--brand-royal);">
                                        {{ rtrim(rtrim(number_format((float) $score->total, 2), '0'), '.') }}
                                    </span>
                                </div>
                                <div style="margin-top: 8px; height: 4px; background: var(--line); border-radius: 2px; overflow: hidden;">
                                    <div style="height: 100%; width: {{ max(0, min(100, (float) $score->total)) }}%; background: var(--brand-royal); border-radius: 2px;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<style>
    .score-pill {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .02em;
    }
    .score-pill-excellent  { background: #e6f6ec; color: #1b7a3d; }
    .score-pill-good       { background: #fff5e0; color: #a66a00; }
    .score-pill-needs-work { background: #fde8e8; color: #b42318; }
</style>
@endsection