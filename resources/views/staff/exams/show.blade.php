@extends('layouts.dashboard')

@section('title', 'Manage Exam')
@section('page_title', $exam->title)
@section('page_sub', $exam->subject . ' · ' . $exam->schoolClass->name)

@section('content')
<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
    
    <div>
        {{-- Upload Form --}}
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-h"><h2>Upload Questions</h2></div>
            <div class="card-b">
                <div style="margin-bottom: 12px;">
                    <a href="{{ route('staff.exams.template') }}" class="btn btn-ghost" style="width: 100%;">⬇ Download Excel Template</a>
                </div>
                <form method="POST" action="{{ route('staff.exams.import', $exam) }}" enctype="multipart/form-data" style="display: grid; gap: 12px;">
                    @csrf
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required style="width: 100%; padding: 10px; border-radius: 10px; border: 1px dashed var(--line-strong); background: var(--bg);">
                    <button type="submit" class="btn btn-navy">⬆ Upload Questions</button>
                </form>
            </div>
        </div>

        {{-- Submit for Approval --}}
        @if($exam->status === 'draft' && $exam->questions->count() > 0)
            <div class="card" style="background: #ecfdf5; border-color: #a7f3d0;">
                <div class="card-b" style="text-align: center;">
                    <h3 style="color: #065f46; font-family: var(--head); font-size: 1.2rem; margin-bottom: 8px;">Ready to submit?</h3>
                    <p style="color: #065f46; font-size: .85rem; margin-bottom: 16px;">Once submitted, you cannot edit the questions until the admin reviews it.</p>
                    <form method="POST" action="{{ route('staff.exams.submit', $exam) }}">
                        @csrf
                        <button type="submit" class="btn btn-gold" style="width: 100%;">Submit for Admin Approval</button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    {{-- Questions List --}}
    <div class="card">
        <div class="card-h"><h2>Questions ({{ $exam->total_marks }})</h2></div>
        <div class="table-wrap">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--bg-tint); border-bottom: 1px solid var(--line);">
                        <th style="padding: 14px 20px; text-align: left; width: 50px;">#</th>
                        <th style="padding: 14px 20px; text-align: left;">Question</th>
                        <th style="padding: 14px 20px; text-align: center; width: 100px;">Answer</th>
                        <th style="padding: 14px 20px; text-align: right; width: 80px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exam->questions as $index => $q)
                        <tr style="border-bottom: 1px solid var(--line);">
                            <td style="padding: 14px 20px; font-weight: 700;">{{ $index + 1 }}</td>
                            <td style="padding: 14px 20px;">
                                <b>{{ $q->question_text }}</b>
                                <div style="font-size: .75rem; color: var(--muted); margin-top: 4px;">
                                    A) {{ $q->option_a }} &nbsp; B) {{ $q->option_b }} &nbsp; C) {{ $q->option_c }} &nbsp; D) {{ $q->option_d }}
                                </div>
                            </td>
                            <td style="padding: 14px 20px; text-align: center;">
                                <span style="padding: 4px 8px; border-radius: 6px; background: var(--brand-navy); color: #fff; font-weight: 700;">{{ $q->correct_option }}</span>
                            </td>
                            <td style="padding: 14px 20px; text-align: right;">
                                @if($exam->status === 'draft')
                                    <form method="POST" action="{{ route('staff.exams.questions.destroy', [$exam, $q]) }}" style="display: inline-block;" onsubmit="return confirm('Delete this question?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" style="padding: 4px 8px; font-size: .75rem; background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; border-radius: 6px; cursor: pointer;">Delete</button>
                                    </form>
                                @else
                                    <span style="font-size: .75rem; color: var(--muted);">Locked</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="padding: 40px; text-align: center; color: var(--muted);">No questions uploaded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection