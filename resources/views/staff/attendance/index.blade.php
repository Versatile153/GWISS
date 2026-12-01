@extends('layouts.dashboard')

@section('title', 'Attendance')
@section('page_title', 'Take Attendance')
@section('page_sub', 'Mark the register for your classes')

@section('content')
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-b">
            <form method="GET" action="{{ route('staff.attendance') }}" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                <div>
                    <label style="display: block; font-size: .8rem; font-weight: 600; margin-bottom: 4px;">Class</label>
                    <select name="class_id" class="search input" style="min-width: 200px; height: 42px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line);">
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: .8rem; font-weight: 600; margin-bottom: 4px;">Date</label>
                    <input type="date" name="date" value="{{ $date }}" class="search input" style="height: 42px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--line);">
                </div>
                <button type="submit" class="btn btn-navy">Load Students</button>
            </form>
        </div>
    </div>

    @if(count($students) > 0)
        <form method="POST" action="{{ route('staff.attendance.store') }}">
            @csrf
            <input type="hidden" name="class_id" value="{{ $selectedClass }}">
            <input type="hidden" name="date" value="{{ $date }}">
            
            <div class="card">
                <div class="table-wrap">
                    <table class="data-table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: var(--bg-tint); border-bottom: 1px solid var(--line);">
                                <th style="padding: 14px 20px; text-align: left;">Student Name</th>
                                <th style="padding: 14px 20px; text-align: left;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                <tr style="border-bottom: 1px solid var(--line);">
                                    <td style="padding: 14px 20px;">{{ $student->name }}</td>
                                    <td style="padding: 14px 20px;">
                                        <div style="display: flex; gap: 16px;">
                                            @php $currentStatus = $existingAttendance[$student->id] ?? 'present'; @endphp
                                            <label style="display: flex; align-items: center; gap: 6px; font-size: .9rem; cursor: pointer;">
                                                <input type="radio" name="attendance[{{ $student->id }}]" value="present" {{ $currentStatus == 'present' ? 'checked' : '' }}> Present
                                            </label>
                                            <label style="display: flex; align-items: center; gap: 6px; font-size: .9rem; cursor: pointer;">
                                                <input type="radio" name="attendance[{{ $student->id }}]" value="absent" {{ $currentStatus == 'absent' ? 'checked' : '' }}> Absent
                                            </label>
                                            <label style="display: flex; align-items: center; gap: 6px; font-size: .9rem; cursor: pointer;">
                                                <input type="radio" name="attendance[{{ $student->id }}]" value="late" {{ $currentStatus == 'late' ? 'checked' : '' }}> Late
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="padding: 20px; border-top: 1px solid var(--line); text-align: right;">
                    <button type="submit" class="btn btn-gold">Save Attendance</button>
                </div>
            </div>
        </form>
    @else
        <div class="card">
            <div class="card-b" style="text-align: center; color: var(--muted);">
                <p>No students found for this class.</p>
            </div>
        </div>
    @endif
@endsection