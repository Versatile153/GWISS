@extends('layouts.dashboard')

@section('title', 'Mid-Term Results')
@section('page_title', 'Mid-Term Results Import')
@section('page_sub', 'Download the template, fill in scores, and upload.')

@section('content')

<div class="card" style="margin-bottom: 20px;">
    <div class="card-b" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="font-size: 1.1rem; color: var(--brand-navy); margin: 0;">Mid-Term Management</h3>
            <p style="font-size: 0.85rem; color: var(--muted); margin: 4px 0 0;">Upload new scores or view existing records.</p>
        </div>
        <a href="{{ route('staff.results.midterm.view') }}" class="btn btn-navy">
            View Uploaded Results
        </a>
    </div>
</div>

<div class="card">
  <div class="card-h"><h2>Upload Mid-Term Results</h2></div>
  <div class="card-b">
    
    @if(session('status'))
        <div class="alert ok" style="margin-bottom: 20px; background:#ecfdf5; color:#065f46; padding:10px; border-radius:8px;">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="alert bad" style="margin-bottom: 20px; background:#fef2f2; color:#991b1b; padding:10px; border-radius:8px;">{{ $errors->first() }}</div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
      
      {{-- Step 1: Download --}}
      <div style="background: var(--bg-tint); padding: 20px; border-radius: 12px; border: 1px solid var(--line);">
        <h3 style="font-size: 1.1rem; color: var(--brand-navy); margin-bottom: 10px;">1. Download Template</h3>
        <p style="font-size: 0.85rem; color: var(--muted); margin-bottom: 15px;">Select your class and subject to download the Excel template.</p>
        
        <form method="GET" action="{{ route('staff.results.midterm.template') }}">
            <select name="class_level" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--line); margin-bottom: 10px;">
                <option value="">-- Select Class --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->name }}">{{ $class->name }}</option>
                @endforeach
            </select>

            <select name="subject_id" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--line); margin-bottom: 15px;">
                <option value="">-- Select Subject --</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-gold" style="width: 100%;">Download Excel</button>
        </form>
      </div>

      {{-- Step 2: Upload --}}
      <div style="background: var(--bg-tint); padding: 20px; border-radius: 12px; border: 1px solid var(--line);">
        <h3 style="font-size: 1.1rem; color: var(--brand-navy); margin-bottom: 10px;">2. Upload Filled Template</h3>
        <p style="font-size: 0.85rem; color: var(--muted); margin-bottom: 15px;">Upload the Excel file once you have filled in the scores.</p>
        
        <form method="POST" action="{{ route('staff.results.midterm.import') }}" enctype="multipart/form-data">
            @csrf
            <select name="class_level" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--line); margin-bottom: 10px;">
                <option value="">-- Select Class --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->name }}">{{ $class->name }}</option>
                @endforeach
            </select>

            <select name="subject_id" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--line); margin-bottom: 10px;">
                <option value="">-- Select Subject --</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>

            <input type="file" name="excel_file" required accept=".xlsx, .xls, .csv" style="width: 100%; padding: 8px; border: 1px solid var(--line); border-radius: 8px; margin-bottom: 15px; background: #fff;">
            <button type="submit" class="btn btn-navy" style="width: 100%;">Upload Results</button>
        </form>
      </div>

    </div>

  </div>
</div>
@endsection