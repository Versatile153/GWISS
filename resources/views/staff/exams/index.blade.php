@extends('layouts.dashboard')

@section('title', 'CBT Exams')
@section('page_title', 'CBT Exams')
@section('page_sub', 'Create and manage Computer-Based Tests')

@section('content')
<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
    
    <div class="card" style="align-self: start;">
        <div class="card-h"><h2>Create New Exam</h2></div>
        <div class="card-b">
            <form method="POST" action="{{ route('staff.exams.store') }}" style="display: grid; gap: 12px;">
                @csrf
                <div>
                    <label style="font-size: .75rem; font-weight: 700; display:block; margin-bottom:4px;">Exam Title</label>
                    <input type="text" name="title" required placeholder="e.g. Mid-Term Test" style="width: 100%; height: 42px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--bg);">
                </div>
                <div>
                    <label style="font-size: .75rem; font-weight: 700; display:block; margin-bottom:4px;">Subject</label>
                    <input type="text" name="subject" required placeholder="e.g. Mathematics" style="width: 100%; height: 42px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--bg);">
                </div>
                <div>
                    <label style="font-size: .75rem; font-weight: 700; display:block; margin-bottom:4px;">Class</label>
                    <select name="school_class_id" required style="width: 100%; height: 42px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--bg);">
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size: .75rem; font-weight: 700; display:block; margin-bottom:4px;">Duration (Minutes)</label>
                    <input type="number" name="duration_minutes" value="60" required style="width: 100%; height: 42px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--bg);">
                </div>
                <button type="submit" class="btn btn-gold" style="margin-top: 8px;">Create Exam</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-h"><h2>My Exams</h2></div>
        <div class="table-wrap">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--bg-tint); border-bottom: 1px solid var(--line);">
                        <th style="padding: 14px 20px; text-align: left; font-size: .75rem; text-transform: uppercase;">Title</th>
                        <th style="padding: 14px 20px; text-align: left; font-size: .75rem; text-transform: uppercase;">Class</th>
                        <th style="padding: 14px 20px; text-align: left; font-size: .75rem; text-transform: uppercase;">Status</th>
                        <th style="padding: 14px 20px; text-align: right; font-size: .75rem; text-transform: uppercase;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $exam)
                        <tr style="border-bottom: 1px solid var(--line);">
                            <td style="padding: 14px 20px;">
                                <b>{{ $exam->title }}</b><br>
                                <span style="font-size: .75rem; color: var(--muted);">{{ $exam->subject }} · {{ $exam->total_marks }} Questions</span>
                            </td>
                            <td style="padding: 14px 20px;">{{ $exam->schoolClass->name }}</td>
                            <td style="padding: 14px 20px;">
                                @if($exam->status === 'draft')
                                    <span style="padding: 4px 8px; border-radius: 6px; background: var(--bg-tint); color: var(--muted); font-size: .75rem; font-weight: 700;">Draft</span>
                                @elseif($exam->status === 'pending')
                                    <span style="padding: 4px 8px; border-radius: 6px; background: #fffbeb; color: #92400e; font-size: .75rem; font-weight: 700;">Pending Approval</span>
                                @elseif($exam->status === 'approved')
                                    <span style="padding: 4px 8px; border-radius: 6px; background: #ecfdf5; color: #065f46; font-size: .75rem; font-weight: 700;">Approved</span>
                                @else
                                    <span style="padding: 4px 8px; border-radius: 6px; background: #fef2f2; color: #991b1b; font-size: .75rem; font-weight: 700;">Rejected</span>
                                @endif
                            </td>
                            <td style="padding: 14px 20px; text-align: right;">
                                <a href="{{ route('staff.exams.show', $exam) }}" class="btn btn-ghost" style="padding: 6px 12px; font-size: .75rem; min-height: 32px;">Manage</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="padding: 40px; text-align: center; color: var(--muted);">No exams created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection