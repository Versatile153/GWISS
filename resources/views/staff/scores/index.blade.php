@extends('layouts.dashboard')

@section('title', 'Score Entry')
@section('page_title', 'Score Entry')
@section('page_sub', 'Enter CA and Exam scores')

@section('content')
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-b">
            <form method="GET" action="{{ route('staff.scores') }}" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                <div>
                    <label style="display: block; font-size: .8rem; font-weight: 600; margin-bottom: 4px;">Class</label>
                    <select name="class_id" class="search input" style="min-width: 200px; height: 42px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: .8rem; font-weight: 600; margin-bottom: 4px;">Subject</label>
                    <select name="subject" required class="search input" style="min-width: 220px; height: 42px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                        <option value="">Select Subject...</option>
                        @foreach($availableSubjects as $subj)
                            <option value="{{ $subj }}" {{ $subject == $subj ? 'selected' : '' }}>{{ $subj }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-navy" style="height: 42px;">Load Students</button>
            </form>
        </div>
    </div>

    @if(count($students) > 0)
        @if($subject)
            <form method="POST" action="{{ route('staff.scores.store') }}">
                @csrf
                <input type="hidden" name="class_id" value="{{ $selectedClass }}">
                <input type="hidden" name="subject" value="{{ $subject }}">
                
                <div class="card">
                    <div class="card-h">
                        <h2>{{ $subject }} — {{ $classes->firstWhere('id', $selectedClass)->name ?? '' }}</h2>
                    </div>
                    <div class="table-wrap">
                        <table class="data-table" style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: var(--bg-tint); border-bottom: 1px solid var(--line);">
                                    <th style="padding: 14px 20px; text-align: left;">Student Name</th>
                                    <th style="padding: 14px 20px; text-align: left; width: 120px;">CA 1 (20)</th>
                                    <th style="padding: 14px 20px; text-align: left; width: 120px;">CA 2 (20)</th>
                                    <th style="padding: 14px 20px; text-align: left; width: 120px;">Exam (60)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                    @php $s = $scores[$student->id] ?? null; @endphp
                                    <tr style="border-bottom: 1px solid var(--line);">
                                        <td style="padding: 14px 20px; font-weight: 600;">{{ $student->name }}</td>
                                        <td style="padding: 8px 20px;">
                                            <input type="number" name="scores[{{ $student->id }}][ca1]" value="{{ $s['ca1'] ?? 0 }}" max="20" min="0" class="search input" style="width: 100%; height: 38px; padding: 0 10px; border-radius: 6px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                                        </td>
                                        <td style="padding: 8px 20px;">
                                            <input type="number" name="scores[{{ $student->id }}][ca2]" value="{{ $s['ca2'] ?? 0 }}" max="20" min="0" class="search input" style="width: 100%; height: 38px; padding: 0 10px; border-radius: 6px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                                        </td>
                                        <td style="padding: 8px 20px;">
                                            <input type="number" name="scores[{{ $student->id }}][exam]" value="{{ $s['exam'] ?? 0 }}" max="60" min="0" class="search input" style="width: 100%; height: 38px; padding: 0 10px; border-radius: 6px; border: 1px solid var(--line); background: var(--bg); color: var(--ink);">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div style="padding: 20px; border-top: 1px solid var(--line); text-align: right;">
                        <button type="submit" class="btn btn-gold">Save Scores</button>
                    </div>
                </div>
            </form>
        @else
            <div class="card">
                <div class="card-b" style="text-align: center; padding: 60px 20px; color: var(--muted);">
                    <svg class="i" style="width: 48px; height: 48px; opacity: .4; margin-bottom: 12px;"><use href="#i-edit"/></svg>
                    <p>Please select a subject from the dropdown above to load the students.</p>
                </div>
            </div>
        @endif
    @else
        <div class="card">
            <div class="card-b" style="text-align: center; color: var(--muted); padding: 60px 20px;">
                <p>No students found in this class. Assign students to this class first.</p>
            </div>
        </div>
    @endif
@endsection