@extends('layouts.dashboard')

@section('title', 'Performance Reports')
@section('page_title', 'Performance Reports')
@section('page_sub', 'Analyze student performance across your classes')

@section('content')
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-b">
            <form method="GET" action="{{ route('staff.reports') }}" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                <div>
                    <label style="display: block; font-size: .8rem; font-weight: 600; margin-bottom: 4px;">Class</label>
                    <select name="class_id" style="min-width: 200px; height: 42px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-navy">Generate Report</button>
            </form>
        </div>
    </div>

    @if(!empty($reports))
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
            <div class="card" style="padding: 20px; text-align: center;">
                <p style="font-size: .8rem; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 8px;">Total Students Graded</p>
                <b style="font-family: var(--head); font-size: 2.2rem; color: var(--brand-navy);">{{ $reports['total_students'] }}</b>
            </div>
            <div class="card" style="padding: 20px; text-align: center;">
                <p style="font-size: .8rem; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 8px;">Class Average</p>
                <b style="font-family: var(--head); font-size: 2.2rem; color: var(--brand-gold-deep);">{{ $reports['class_average'] }}</b>
            </div>
            <div class="card" style="padding: 20px; text-align: center;">
                <p style="font-size: .8rem; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 8px;">Highest Score</p>
                <b style="font-family: var(--head); font-size: 2.2rem; color: #065f46;">{{ $reports['highest_score'] }}</b>
            </div>
            <div class="card" style="padding: 20px; text-align: center;">
                <p style="font-size: .8rem; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 8px;">Lowest Score</p>
                <b style="font-family: var(--head); font-size: 2.2rem; color: var(--brand-crimson);">{{ $reports['lowest_score'] }}</b>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-b" style="text-align: center; padding: 60px 20px; color: var(--muted);">
                <p>No data available for reporting yet.</p>
            </div>
        </div>
    @endif
@endsection