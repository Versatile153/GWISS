@extends('layouts.student')

@section('title', 'My Profile')

@push('styles')
<style>
  .prof-hero{
    border-radius:18px;padding:24px 26px;margin-bottom:18px;color:#fff;
    background:linear-gradient(125deg,var(--brand-navy),var(--brand-royal));
    display:flex;align-items:center;gap:18px;flex-wrap:wrap;
  }
  .prof-avatar{
    width:82px;height:82px;border-radius:50%;flex:none;overflow:hidden;
    border:3px solid rgba(201,162,39,.55);background:rgba(255,255,255,.08);
    display:grid;place-items:center;color:#fff;font-family:var(--head);font-size:1.6rem;
  }
  .prof-avatar img{width:100%;height:100%;object-fit:cover;object-position:center top}
  .prof-hero h1{margin:0 0 4px;font-family:var(--head);font-size:clamp(1.4rem,2.8vw,1.9rem)}
  .prof-hero p{margin:0;color:rgba(247,241,227,.85);font-size:.9rem}
  .prof-hero .meta{display:flex;gap:16px;flex-wrap:wrap;margin-top:8px;font-size:.78rem;color:rgba(247,241,227,.7)}

  .card-b{padding:20px}
  .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
  .form-grid .full{grid-column:1 / -1}
  @media (max-width:800px){.form-grid{grid-template-columns:1fr}}

  .field{display:flex;flex-direction:column;gap:6px}
  .field label{font-size:.78rem;font-weight:600;color:var(--ink);letter-spacing:.02em}
  .field label .req{color:var(--brand-crimson);margin-left:2px}
  .field input,.field select,.field textarea{
    width:100%;padding:11px 13px;border-radius:10px;border:1px solid var(--line);
    background:#fff;color:var(--ink);font-size:.9rem;font-family:inherit;
    transition:border-color .15s,box-shadow .15s;
  }
  .field input:focus,.field select:focus,.field textarea:focus{
    outline:none;border-color:var(--brand-royal);
    box-shadow:0 0 0 3px rgba(44,110,155,.12);
  }
  .field textarea{min-height:90px;resize:vertical}
  .field .hint{font-size:.72rem;color:var(--muted)}
  .field .err{font-size:.75rem;color:var(--brand-crimson)}
  .field input[readonly]{background:var(--bg-tint);color:var(--muted);cursor:not-allowed}

  .form-section{margin-bottom:28px}
  .form-section h2{
    font-family:var(--head);font-size:1rem;color:var(--brand-navy);
    margin:0 0 14px;padding-bottom:8px;border-bottom:1px solid var(--line);
    display:flex;align-items:center;gap:8px;
  }
  .form-section h2 svg{width:18px;height:18px;color:var(--brand-royal)}

  .form-actions{
    display:flex;justify-content:flex-end;gap:10px;
    padding-top:14px;border-top:1px solid var(--line);margin-top:8px;
  }
  .alert-success{
    padding:14px 16px;border-radius:10px;margin-bottom:16px;
    background:rgba(44,110,155,.10);border:1px solid rgba(44,110,155,.28);
    color:var(--brand-royal);font-size:.88rem;
  }
  .photo-row{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
  .photo-row .preview{
    width:64px;height:64px;border-radius:50%;overflow:hidden;flex:none;
    background:var(--bg-tint);display:grid;place-items:center;color:var(--muted);border:1px solid var(--line);
  }
  .photo-row .preview img{width:100%;height:100%;object-fit:cover;object-position:center top}
</style>
@endpush

@section('content')
  @php
    // Same accessors the dashboard uses (App\Models\Student)
    $initials = $student->initials;
    $photoUrl = $student->photo_url;
  @endphp

  <section class="prof-hero">
    <div class="prof-avatar">
      @if($photoUrl)
        <img src="{{ $photoUrl }}" alt="{{ $student->full_name }}" data-initials="{{ $initials }}" onerror="this.replaceWith(this.dataset.initials)">
      @else
        {{ $initials }}
      @endif
    </div>
    <div>
      <h1>{{ $student->full_name }}</h1>
      <p>{{ $user->email }}</p>
      <div class="meta">
        <span>🎓 {{ $student->admission_number ?? '—' }}</span>
        <span>🏫 {{ $student->class_level ?? '—' }}{{ $student->stream ? ' · ' . $student->stream : '' }}</span>
        <span>🏠 {{ $student->house ?? '—' }}</span>
      </div>
    </div>
  </section>

  @if(session('status'))
    <div class="alert-success">✓ {{ session('status') }}</div>
  @endif

  @if($errors->any())
    <div class="alert-success" style="background:rgba(139,30,45,.08);border-color:rgba(139,30,45,.25);color:var(--brand-crimson)">
      Please correct the {{ $errors->count() }} highlighted field{{ $errors->count() > 1 ? 's' : '' }}.
    </div>
  @endif

  <form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Personal details --}}
    <section class="card form-section">
      <div class="card-b">
        <h2>
          <svg class="i"><use href="#i-user"/></svg> Personal Details
        </h2>
        <div class="form-grid">
          <div class="field">
            <label>First name <span class="req">*</span></label>
            <input type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}" required>
            @error('first_name')<span class="err">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label>Last name <span class="req">*</span></label>
            <input type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}" required>
            @error('last_name')<span class="err">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label>Other name</label>
            <input type="text" name="other_name" value="{{ old('other_name', $student->other_name) }}">
            @error('other_name')<span class="err">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label>Date of birth</label>
            <input type="date" name="date_of_birth"
                   value="{{ old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d')) }}">
            @error('date_of_birth')<span class="err">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label>Gender</label>
            <select name="gender">
              <option value="">— Select —</option>
              @foreach(['male'=>'Male','female'=>'Female','other'=>'Other'] as $v => $lbl)
                <option value="{{ $v }}" @selected(old('gender', $student->gender) === $v)>{{ $lbl }}</option>
              @endforeach
            </select>
            @error('gender')<span class="err">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label>Admission number <span class="hint">(admin only)</span></label>
            <input type="text" value="{{ $student->admission_number }}" readonly>
          </div>

          <div class="field full">
            <label>Profile photo</label>
            <div class="photo-row">
              <div class="preview">
                @if($photoUrl)
                  <img src="{{ $photoUrl }}" alt="Current photo" data-initials="{{ $initials }}" onerror="this.replaceWith(this.dataset.initials)">
                @else
                  {{ $initials }}
                @endif
              </div>
              <input type="file" name="photo" accept="image/*">
            </div>
            <span class="hint">JPG, PNG or WEBP · max 2 MB. Leave blank to keep your current photo.</span>
            @error('photo')<span class="err">{{ $message }}</span>@enderror
          </div>
        </div>
      </div>
    </section>

    {{-- School info (read-only) --}}
    <section class="card form-section">
      <div class="card-b">
        <h2>
          <svg class="i"><use href="#i-school"/></svg> School Information
          <span style="font-weight:400;font-size:.72rem;color:var(--muted);margin-left:auto">Contact the school office to change these</span>
        </h2>
        <div class="form-grid">
          <div class="field">
            <label>Class</label>
            <input type="text" value="{{ $student->class_level ?? '—' }}" readonly>
          </div>
          <div class="field">
            <label>Stream</label>
            <input type="text" value="{{ $student->stream ?? '—' }}" readonly>
          </div>
          <div class="field">
            <label>House</label>
            <input type="text" value="{{ $student->house ?? '—' }}" readonly>
          </div>
          <div class="field">
            <label>Boarding status</label>
            <input type="text" value="{{ ucfirst($student->boarding_status ?? '—') }}" readonly>
          </div>
          <div class="field">
            <label>Enrolled</label>
            <input type="text" value="{{ optional($student->enrolled_at)->format('D j M, Y') ?? '—' }}" readonly>
          </div>
          <div class="field">
            <label>Previous school</label>
            <input type="text" value="{{ $student->previous_school ?? '—' }}" readonly>
          </div>
        </div>
      </div>
    </section>

    {{-- Guardian --}}
    <section class="card form-section">
      <div class="card-b">
        <h2>
          <svg class="i"><use href="#i-user"/></svg> Parent / Guardian
        </h2>
        <div class="form-grid">
          <div class="field">
            <label>Guardian name</label>
            <input type="text" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}">
            @error('guardian_name')<span class="err">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label>Guardian phone</label>
            <input type="tel" name="guardian_phone" value="{{ old('guardian_phone', $student->guardian_phone) }}">
            @error('guardian_phone')<span class="err">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label>Guardian email</label>
            <input type="email" name="guardian_email" value="{{ old('guardian_email', $student->guardian_email) }}">
            @error('guardian_email')<span class="err">{{ $message }}</span>@enderror
          </div>
          <div class="field full">
            <label>Home address</label>
            <textarea name="address">{{ old('address', $student->address) }}</textarea>
            @error('address')<span class="err">{{ $message }}</span>@enderror
          </div>
        </div>
      </div>
    </section>

    {{-- Health --}}
    <section class="card form-section">
      <div class="card-b">
        <h2>
          <svg class="i"><use href="#i-award"/></svg> Health
        </h2>
        <div class="form-grid">
          <div class="field">
            <label>Blood group</label>
            <select name="blood_group">
              <option value="">— Unknown —</option>
              @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-','Unknown'] as $bg)
                <option value="{{ $bg }}" @selected(old('blood_group', $student->blood_group) === $bg)>{{ $bg }}</option>
              @endforeach
            </select>
            @error('blood_group')<span class="err">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label>Genotype</label>
            <select name="genotype">
              <option value="">— Unknown —</option>
              @foreach(['AA','AS','SS','AC','SC','Unknown'] as $g)
                <option value="{{ $g }}" @selected(old('genotype', $student->genotype) === $g)>{{ $g }}</option>
              @endforeach
            </select>
            @error('genotype')<span class="err">{{ $message }}</span>@enderror
          </div>
          <div class="field full">
            <label>Medical notes</label>
            <textarea name="medical_notes" placeholder="Allergies, conditions, medication the school should know about…">{{ old('medical_notes', $student->medical_notes) }}</textarea>
            @error('medical_notes')<span class="err">{{ $message }}</span>@enderror
          </div>
        </div>
      </div>
    </section>

    <div class="form-actions">
      <a href="{{ url('/portal/student/dashboard') }}" class="btn btn-ghost">Cancel</a>
      <button type="submit" class="btn btn-gold">Save Changes</button>
    </div>
  </form>
@endsection

@push('scripts')
<script>
(function(){
  // live preview for photo upload
  var input = document.querySelector('input[name="photo"]');
  var preview = document.querySelector('.photo-row .preview');
  if (!input || !preview) return;
  input.addEventListener('change', function(){
    var f = this.files && this.files[0];
    if (!f) return;
    var img = document.createElement('img');
    img.src = URL.createObjectURL(f);
    img.onload = function(){ URL.revokeObjectURL(img.src); };
    preview.innerHTML = '';
    preview.appendChild(img);
  });
})();
</script>
@endpush