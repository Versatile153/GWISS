@extends('layouts.dashboard')

@section('title', 'CBT Exams')
@section('page_title', 'CBT Exams')
@section('page_sub', 'Create and manage computer-based tests. JAMB exams require exactly four subjects.')

@section('content')
<div class="card" style="max-width:960px;margin:0 auto;">

    <div class="card-h"><h2>Create New CBT Exam</h2></div>
    <div class="card-b">
        <form action="{{ route('staff.exams.store') }}" method="POST" id="examForm">
            @csrf

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-bottom:15px;">
                <div>
                    <label for="title" style="display:block;font-size:.82rem;font-weight:600;color:var(--muted);margin-bottom:6px;">Exam Title</label>
                    <input type="text" id="title" name="title" required placeholder="e.g., JAMB 2026 Mock"
                           value="{{ old('title') }}"
                           style="width:100%;height:44px;border:1px solid var(--line);border-radius:12px;padding:0 14px;font:inherit;background:var(--bg-tint);color:var(--ink);">
                    @error('title')<small style="color:var(--brand-crimson)">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label for="exam_type" style="display:block;font-size:.82rem;font-weight:600;color:var(--muted);margin-bottom:6px;">Exam Type</label>
                    <select id="exam_type" name="exam_type" required
                            style="width:100%;height:44px;border:1px solid var(--line);border-radius:12px;padding:0 14px;font:inherit;background:var(--bg-tint);color:var(--ink);">
                        <option value="JAMB"     @selected(old('exam_type') === 'JAMB')>JAMB CBT (4 subjects)</option>
                        <option value="WAEC"     @selected(old('exam_type') === 'WAEC')>WAEC CBT (1 subject)</option>
                        <option value="BECE"     @selected(old('exam_type') === 'BECE')>BECE CBT (1 subject)</option>
                        <option value="Practice" @selected(old('exam_type') === 'Practice')>Subject Practice (1 subject)</option>
                    </select>
                    @error('exam_type')<small style="color:var(--brand-crimson)">{{ $message }}</small>@enderror
                </div>
            </div>

            @error('subjects')<div style="color:var(--brand-crimson);font-size:.85rem;margin-bottom:10px;">{{ $message }}</div>@enderror

            <div id="subjectRows" style="display:grid;grid-template-columns:1fr 140px 44px;gap:10px;align-items:end;margin-bottom:10px;"></div>

            <div style="margin-bottom:16px;">
                <button type="button" id="addSubjectBtn" class="btn btn-ghost" style="min-height:38px;padding:6px 14px;font-size:.85rem;">+ Add Subject</button>
            </div>

            <button type="submit" class="btn btn-gold">Create Exam</button>
        </form>
    </div>

    <div class="card-h"><h2>My CBT Exams</h2></div>
    <div class="card-b">
        @if($exams->isEmpty())
            <div class="empty"><b>No CBT exams yet</b>Create your first exam above to get started.</div>
        @else
            <div class="table-wrap">
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr style="text-align:left;font-size:.78rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);">
                            <th style="padding:10px 8px;border-bottom:1px solid var(--line);">Title</th>
                            <th style="padding:10px 8px;border-bottom:1px solid var(--line);">Type</th>
                            <th style="padding:10px 8px;border-bottom:1px solid var(--line);">Subjects</th>
                            <th style="padding:10px 8px;border-bottom:1px solid var(--line);">Status</th>
                            <th style="padding:10px 8px;border-bottom:1px solid var(--line);"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($exams as $exam)
                            @php $siblings = $exam->siblingsCollection ?? collect([$exam]); @endphp
                            <tr>
                                <td style="padding:12px 8px;border-bottom:1px solid var(--line);">{{ $exam->title }}</td>
                                <td style="padding:12px 8px;border-bottom:1px solid var(--line);">{{ $exam->exam_type }}</td>
                                <td style="padding:12px 8px;border-bottom:1px solid var(--line);">
                                    {{ $siblings->count() }}
                                    <span style="color:var(--muted);font-size:.8rem;">({{ $siblings->pluck('subject')->implode(', ') }})</span>
                                </td>
                                <td style="padding:12px 8px;border-bottom:1px solid var(--line);">
                                    @php
                                        $c = match($exam->status) {
                                            'approved' => 'var(--brand-gold-deep)',
                                            'pending'  => 'var(--brand-navy)',
                                            'rejected' => 'var(--brand-crimson)',
                                            default    => 'var(--muted)',
                                        };
                                    @endphp
                                    <span style="font-size:.72rem;font-weight:700;padding:3px 10px;border-radius:999px;border:1px solid currentColor;color:{{ $c }};">{{ ucfirst($exam->status) }}</span>
                                </td>
                                <td style="padding:12px 8px;border-bottom:1px solid var(--line);text-align:right;">
                                    <a href="{{ route('staff.exams.show', $exam) }}" class="btn btn-ghost" style="min-height:36px;padding:6px 12px;font-size:.82rem;">Manage</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
(function () {
    var rowsWrap = document.getElementById('subjectRows');
    var typeSelect = document.getElementById('exam_type');
    var addBtn = document.getElementById('addSubjectBtn');
    var MAX_FOR = { JAMB: 4, WAEC: 1, BECE: 1, Practice: 1 };

    function currentMax() { return MAX_FOR[typeSelect.value] || 1; }

    function makeRow() {
        var row = document.createElement('div');
        row.className = 'subject-row';
        row.style.display = 'contents';
        row.innerHTML =
            '<input type="text" required placeholder="Subject (e.g., Mathematics)"' +
                ' style="width:100%;height:44px;border:1px solid var(--line);border-radius:12px;padding:0 14px;font:inherit;background:var(--bg-tint);color:var(--ink);">' +
            '<input type="number" required min="5" max="300" value="60"' +
                ' style="width:100%;height:44px;border:1px solid var(--line);border-radius:12px;padding:0 14px;font:inherit;background:var(--bg-tint);color:var(--ink);">' +
            '<button type="button" class="remove-row" aria-label="Remove subject"' +
                ' style="min-height:44px;width:44px;font-size:18px;color:var(--brand-crimson);border:1px solid var(--line);border-radius:12px;background:var(--card);">&times;</button>';
        return row;
    }

    function reindex() {
        rowsWrap.querySelectorAll('.subject-row').forEach(function (row, i) {
            var inputs = row.querySelectorAll('input');
            inputs[0].name = 'subjects[' + i + '][subject]';
            inputs[1].name = 'subjects[' + i + '][duration_minutes]';
        });
    }

    function addRow() {
        if (rowsWrap.querySelectorAll('.subject-row').length >= currentMax()) return;
        rowsWrap.appendChild(makeRow());
        reindex(); syncAdd();
    }

    function syncAdd() {
        var n = rowsWrap.querySelectorAll('.subject-row').length;
        addBtn.disabled = n >= currentMax();
        addBtn.style.opacity = addBtn.disabled ? '.5' : '1';
        addBtn.textContent = '+ Add Subject (' + n + '/' + currentMax() + ')';
    }

    function resetRows() {
        rowsWrap.innerHTML = '';
        for (var i = 0; i < currentMax(); i++) addRow();
    }

    rowsWrap.addEventListener('click', function (e) {
        if (!e.target.classList.contains('remove-row')) return;
        if (rowsWrap.querySelectorAll('.subject-row').length <= 1) return;
        e.target.closest('.subject-row').remove();
        reindex(); syncAdd();
    });

    addBtn.addEventListener('click', addRow);
    typeSelect.addEventListener('change', resetRows);
    resetRows();
})();
</script>
@endpush
@endsection