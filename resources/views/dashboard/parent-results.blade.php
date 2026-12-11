@extends('layouts.parent')

@section('title', 'Results')

@section('content')
<div class="page-head">
    <h1>Results</h1>
    <p>{{ $child->name }} &middot; {{ $className }}</p>
</div>

<form method="GET" action="{{ route('portal.parent.results') }}" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
    @if(request('child'))<input type="hidden" name="child" value="{{ request('child') }}">@endif
    <select name="session" class="chip" onchange="this.form.submit()">
        @foreach($sessions as $s)
            <option value="{{ $s }}" @selected($s === $session)>{{ $s }}</option>
        @endforeach
    </select>
    <select name="term" class="chip" onchange="this.form.submit()">
        @foreach($terms as $t)
            <option value="{{ $t }}" @selected($t === $term)>{{ $t }}</option>
        @endforeach
    </select>
</form>

@if(!$hasScores)
    <div class="card"><div class="card-b">No results recorded for this term yet.</div></div>
@else
    <div class="card" style="margin-bottom:20px;">
        <div class="card-h"><h2>Summary</h2></div>
        <div class="card-b">
            <p><strong>Overall average:</strong> {{ $overall }}% ({{ $overallG['letter'] }} — {{ $overallG['remark'] }})</p>
        </div>
    </div>

    <div class="card">
        <div class="card-h"><h2>Subjects</h2></div>
        <div class="card-b">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="text-align:left;border-bottom:1px solid var(--line);">
                        <th style="padding:10px 6px;">Subject</th>
                        <th style="padding:10px 6px;">Score</th>
                        <th style="padding:10px 6px;">Grade</th>
                        <th style="padding:10px 6px;">Remark</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $s)
                        <tr style="border-bottom:1px solid var(--line);">
                            <td style="padding:10px 6px;">{{ $s['name'] }}</td>
                            <td style="padding:10px 6px;">{{ $s['score'] }}%</td>
                            <td style="padding:10px 6px;"><strong>{{ $s['grade'] }}</strong></td>
                            <td style="padding:10px 6px;">{{ $s['remark'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($sheet)
        <div class="card" style="margin-top:20px;">
            <div class="card-h"><h2>Remarks</h2></div>
            <div class="card-b">
                @if($sheet->teacher_remark)
                    <p><strong>Teacher:</strong> {{ $sheet->teacher_remark }}</p>
                @endif
                @if($sheet->principal_remark)
                    <p style="margin-top:8px;"><strong>Principal:</strong> {{ $sheet->principal_remark }}</p>
                @endif
            </div>
        </div>
    @endif
@endif
@endsection