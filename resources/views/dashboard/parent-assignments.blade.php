@extends('layouts.parent')

@section('title', 'Assignments')

@section('content')
<div class="page-head">
    <h1>Assignments</h1>
    <p>{{ $child->name }}</p>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-h"><h2>Upcoming</h2></div>
    <div class="card-b">
        @forelse($upcoming as $a)
            <div style="padding:12px 0;border-bottom:1px solid var(--line);">
                <strong>{{ $a->title }}</strong>
                <div style="color:var(--muted);font-size:.85rem;">
                    Due {{ \Carbon\Carbon::parse($a->due_date)->format('D, j M Y') }}
                    @if($a->days_left <= 2)
                        &middot; <span style="color:var(--brand-crimson);">due soon</span>
                    @endif
                </div>
                @if($a->description)
                    <p style="margin-top:6px;">{{ $a->description }}</p>
                @endif
            </div>
        @empty
            <p>No upcoming assignments.</p>
        @endforelse
    </div>
</div>

<div class="card">
    <div class="card-h"><h2>Past</h2></div>
    <div class="card-b">
        @forelse($past as $a)
            <div style="padding:10px 0;border-bottom:1px solid var(--line);">
                <strong>{{ $a->title }}</strong>
                <div style="color:var(--muted);font-size:.85rem;">
                    Due {{ \Carbon\Carbon::parse($a->due_date)->format('D, j M Y') }}
                </div>
            </div>
        @empty
            <p>No past assignments.</p>
        @endforelse
    </div>
</div>
@endsection