@extends('layouts.admin')

@section('title', 'Import Results')
@section('page_title', 'Import Results from Excel')
@section('page_sub', 'Download the pre-filled template for a class, enter scores, and upload it back')

@section('content')
<div class="card" style="max-width:820px;">
  <div class="card-b" style="padding:30px;">

    {{-- Flash Messages --}}
    @if(session('status'))
      <div style="padding:14px; border-radius:10px; background:#ecfdf5; color:#065f46; margin-bottom:20px;">
        {{ session('status') }}
      </div>
    @endif
    @if(session('import_errors') && count(session('import_errors')))
      <div style="padding:14px; border-radius:10px; background:#fef2f2; color:#991b1b; margin-bottom:20px;">
        <strong>Skipped:</strong>
        <ul style="margin:6px 0 0 18px;">
          @foreach(session('import_errors') as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    @if($errors->any())
      <div style="padding:14px; border-radius:10px; background:#fef2f2; color:#991b1b; margin-bottom:20px;">
        {{ $errors->first() }}
      </div>
    @endif

    {{-- ============================================================
         STEP 1: Download Template
         ============================================================ --}}
    <h3 style="font-size:1rem; font-weight:800; margin:0 0 12px;">Step 1 — Download the template</h3>

    <div id="templateGenerator" style="display:grid; gap:16px; margin-bottom:24px;">
      <div>
        <label style="font-size:.75rem; font-weight:700; display:block; margin-bottom:4px;">Class</label>
        <select id="dlClass" required style="width:100%; height:42px; padding:0 12px; border-radius:8px; border:1px solid var(--line);">
          <option value="">— Select class —</option>
          @foreach(\App\Models\SchoolClass::orderBy('name')->get() as $class)
            <option value="{{ $class->id }}">{{ $class->name }}</option>
          @endforeach
        </select>
      </div>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div>
          <label style="font-size:.75rem; font-weight:700; display:block; margin-bottom:4px;">Term</label>
          <select id="dlTerm" required style="width:100%; height:42px; padding:0 12px; border-radius:8px; border:1px solid var(--line);">
            <option value="First">First Term</option>
            <option value="Second">Second Term</option>
            <option value="Third">Third Term</option>
          </select>
        </div>
        <div>
          <label style="font-size:.75rem; font-weight:700; display:block; margin-bottom:4px;">Session</label>
          <input type="text" id="dlSession" value="2025/2026" required
                 style="width:100%; height:42px; padding:0 12px; border-radius:8px; border:1px solid var(--line);">
        </div>
      </div>

      <button type="button" id="downloadBtn" class="btn btn-gold" style="justify-self:start;">
        ⬇ Download Template
      </button>
      <p style="margin:0; color:var(--muted); font-size:.8rem;">
        The template will contain a single sheet with all students in the selected class.
        Enter the scores for a specific subject and upload the file in Step 2.
      </p>
    </div>

    <hr style="border:0; border-top:1px solid var(--line); margin:24px 0;">

    {{-- ============================================================
         STEP 2: Upload Results
         ============================================================ --}}
    <h3 style="font-size:1rem; font-weight:800; margin:0 0 12px;">Step 2 — Upload the filled template</h3>

    <form method="POST" action="{{ route('portal.admin.results.import.store') }}" enctype="multipart/form-data" style="display:grid; gap:16px;">
      @csrf

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div>
          <label style="font-size:.75rem; font-weight:700; display:block; margin-bottom:4px;">Class</label>
          <select name="class_id" required style="width:100%; height:42px; padding:0 12px; border-radius:8px; border:1px solid var(--line);">
            <option value="">— Select class —</option>
            @foreach(\App\Models\SchoolClass::orderBy('name')->get() as $class)
              <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>{{ $class->name }}</option>
            @endforeach
          </select>
        </div>
        
        <div>
          <label style="font-size:.75rem; font-weight:700; display:block; margin-bottom:4px;">Subject</label>
          <select name="subject_id" required style="width:100%; height:42px; padding:0 12px; border-radius:8px; border:1px solid var(--line);">
            <option value="">— Select subject —</option>
            @foreach(\App\Models\Subject::orderBy('name')->get() as $subject)
              <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->name }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div>
          <label style="font-size:.75rem; font-weight:700; display:block; margin-bottom:4px;">Term</label>
          <select name="term" required style="width:100%; height:42px; padding:0 12px; border-radius:8px; border:1px solid var(--line);">
            <option value="">— Select term —</option>
            @foreach($terms as $term)
              <option value="{{ $term }}" @selected(old('term') === $term)>{{ $term }} Term</option>
            @endforeach
          </select>
        </div>
        <div>
          <label style="font-size:.75rem; font-weight:700; display:block; margin-bottom:4px;">Session</label>
          <input type="text" name="session" value="{{ old('session', '2025/2026') }}" required
                 placeholder="2025/2026"
                 style="width:100%; height:42px; padding:0 12px; border-radius:8px; border:1px solid var(--line);">
        </div>
      </div>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div>
          <label style="font-size:.75rem; font-weight:700; display:block; margin-bottom:4px;">Excel File</label>
          <input type="file" name="file" accept=".xlsx,.xls" required
                 style="width:100%; padding:10px; border-radius:8px; border:1px dashed var(--line);">
        </div>

        {{-- Added Next Term Date Here --}}
        <div>
          <label style="font-size:.75rem; font-weight:700; display:block; margin-bottom:4px;">Next Term Begins (Optional)</label>
          <input type="date" name="next_term_date" value="{{ old('next_term_date') }}"
                 style="width:100%; height:42px; padding:0 12px; border-radius:8px; border:1px solid var(--line);">
          <p style="font-size: 0.75rem; color: var(--muted); margin-top: 4px;">If selected, applied to all students.</p>
        </div>
      </div>

      <button type="submit" class="btn btn-gold" style="justify-self:start;">Import</button>
    </form>
  </div>
</div>

<script>
  document.getElementById('downloadBtn').addEventListener('click', function () {
    const classId = document.getElementById('dlClass').value;
    const term    = document.getElementById('dlTerm').value;
    const session = document.getElementById('dlSession').value.trim();

    if (!classId) {
      alert('Please select a class before downloading the template.');
      return;
    }
    if (!session) {
      alert('Please enter a session (e.g. 2025/2026).');
      return;
    }


    const params = new URLSearchParams({
      class_id: classId,
      term:     term,
      session:  session,
    });

    const base = '{{ route('portal.admin.results.template') }}';
    window.location.href = base + '?' + params.toString();
  });
</script>
@endsection