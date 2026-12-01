@extends('layouts.admin')

@section('title', 'Grade Boundaries')
@section('page_title', 'Grade Boundaries')
@section('page_sub', 'Define the score ranges for A, B, C, etc.')

@section('content')
<div class="grid" style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
    
    {{-- Add New Grade Form --}}
    <div class="card">
        <div class="card-h"><h2>Add New Grade</h2></div>
        <div class="card-b">
            <form method="POST" action="{{ route('portal.admin.exams.grades.store') }}">
                @csrf
                <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:4px;">Grade Letter</label>
                <input type="text" name="grade" placeholder="e.g. A" required style="width:100%; padding:10px; border:1px solid var(--line); border-radius:8px; margin-bottom:12px;">

                <div style="display:flex; gap:10px; margin-bottom:12px;">
                    <div style="flex:1;">
                        <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:4px;">Min Score</label>
                        <input type="number" name="min_score" placeholder="75" required style="width:100%; padding:10px; border:1px solid var(--line); border-radius:8px;">
                    </div>
                    <div style="flex:1;">
                        <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:4px;">Max Score</label>
                        <input type="number" name="max_score" placeholder="100" required style="width:100%; padding:10px; border:1px solid var(--line); border-radius:8px;">
                    </div>
                </div>

                <label style="display:block; font-weight:600; font-size:.85rem; margin-bottom:4px;">Remark</label>
                <input type="text" name="remark" placeholder="e.g. Excellent" required style="width:100%; padding:10px; border:1px solid var(--line); border-radius:8px; margin-bottom:16px;">

                <button type="submit" class="btn btn-gold" style="width:100%;">Add Grade</button>
            </form>
        </div>
    </div>

    {{-- Existing Grades List --}}
    <div class="card">
        <div class="card-h"><h2>Current Grading Scale</h2></div>
        <div class="card-b" style="padding:0;">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:var(--bg-tint); text-align:left;">
                        <th style="padding:12px 18px; font-size:.75rem; color:var(--muted);">Grade</th>
                        <th style="padding:12px 18px; font-size:.75rem; color:var(--muted);">Range</th>
                        <th style="padding:12px 18px; font-size:.75rem; color:var(--muted);">Remark</th>
                        <th style="padding:12px 18px; font-size:.75rem; color:var(--muted); text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($grades as $grade)
                    <tr style="border-bottom:1px solid var(--line);">
                        <td style="padding:12px 18px; font-weight:700; font-size:1.1rem; color:var(--brand-navy);">{{ $grade->grade }}</td>
                        <td style="padding:12px 18px;">{{ $grade->min_score }} – {{ $grade->max_score }}</td>
                        <td style="padding:12px 18px;">{{ $grade->remark }}</td>
                        <td style="padding:12px 18px; text-align:right;">
                            <form method="POST" action="{{ route('portal.admin.exams.grades.destroy', $grade) }}" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this grade?')" style="background:none; border:none; color:var(--brand-crimson); cursor:pointer; font-weight:600; font-size:.8rem;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection