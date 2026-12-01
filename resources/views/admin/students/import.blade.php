@extends('layouts.admin')

@section('title', 'Bulk Assign Class')
@section('page_title', 'Bulk Assign via Excel')

@section('page_actions')
  <a href="{{ route('portal.admin.students') }}" class="btn btn-ghost">← Back to Students</a>
@endsection

@section('content')
<div class="card" style="padding: 24px; max-width: 600px;">
    <form action="{{ route('portal.admin.students.import.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 20px;">
            <label style="display:block; font-size:.85rem; font-weight:600; margin-bottom:8px; color:var(--ink);">1. Select Target Class</label>
            <select name="class_level" style="width:100%; padding:10px 14px; border-radius:10px; border:1px solid var(--line); background:var(--card); color:var(--ink); font-family:inherit;" required>
                <option value="">-- Select a Class --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->name }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; font-size:.85rem; font-weight:600; margin-bottom:8px; color:var(--ink);">2. Upload Excel File</label>
            <input type="file" name="excel_file" accept=".xlsx, .xls, .csv" required style="width:100%; padding:10px; border:1px dashed var(--line); border-radius:10px;">
            <p style="font-size:.75rem; color:var(--muted); margin-top:6px;">
                The Excel sheet must have a column named <b>Admission Number</b> (or <b>admission_number</b>).
            </p>
        </div>

        @error('excel_file')
            <span style="color:var(--brand-crimson); font-size:.8rem; margin-bottom:10px; display:block;">{{ $message }}</span>
        @enderror

        <button type="submit" class="btn btn-gold">Upload & Assign</button>
    </form>
</div>
@endsection