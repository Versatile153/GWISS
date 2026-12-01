@extends('layouts.admin')

@section('title', 'Edit Student')
@section('role_name', 'Admin Portal')
@section('page_title', 'Edit Student')
@section('page_sub', 'Update bio data, class and guardian details for ' . $student->first_name . ' ' . $student->last_name)

@section('page_actions')
  <a href="{{ route('portal.admin.students') }}" class="btn btn-ghost">← Back to Students</a>
@endsection

@push('styles')
<style>
  .es-form { max-width: 900px; width: 100%; }
  .es-form * { box-sizing: border-box; }
  .es-card { margin-bottom: 24px; }

  /* ---------- Summary ---------- */
  .es-sum { display: flex; align-items: center; gap: 16px; padding: 18px 22px; border-bottom: 1px solid var(--line); min-width: 0; }
  .es-avatar {
    width: 64px; height: 64px; flex: 0 0 64px; border-radius: 50%; overflow: hidden; position: relative;
    display: grid; place-items: center; font-weight: 700; font-size: 1.1rem;
    background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft));
    color: var(--brand-gold-light); border: 2px solid var(--brand-gold);
  }
  .es-avatar img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
  .es-who { min-width: 0; flex: 1; }
  .es-who b { display: block; font-size: 1.05rem; line-height: 1.3; overflow-wrap: anywhere; }
  .es-who span { display: block; font-size: .82rem; color: var(--muted); overflow-wrap: anywhere; }

  /* ---------- Sections ---------- */
  .section-title { font-size: 1rem; font-weight: 700; color: var(--ink); margin: 0 0 4px; padding-bottom: 10px; border-bottom: 1px solid var(--line); }
  .section-sub { font-size: .82rem; color: var(--ink-soft); margin: 6px 0 20px; }

  .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
  .form-grid--3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .form-grid + .form-grid, .form-grid + .form-group, .form-group + .form-grid { margin-top: 20px; }

  .form-group { display: flex; flex-direction: column; min-width: 0; }
  .form-group label { font-size: .85rem; font-weight: 600; color: var(--ink); margin-bottom: 6px; }
  .form-group input, .form-group select, .form-group textarea {
    width: 100%; min-height: 46px; padding: 12px 14px; border-radius: 10px; border: 1px solid var(--line);
    background: var(--bg-tint); color: var(--ink); font-family: inherit; font-size: .95rem; outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
  }
  .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    border-color: var(--brand-gold); background: var(--card); box-shadow: 0 0 0 3px rgba(201,162,39,.15);
  }
  .form-group.has-error input, .form-group.has-error select, .form-group.has-error textarea { border-color: var(--brand-crimson); }
  .form-group textarea { resize: vertical; min-height: 110px; }
  .form-group .help { font-size: .76rem; color: var(--ink-soft); margin-top: 4px; }
  .form-group .error { color: var(--brand-crimson); font-size: .8rem; margin-top: 4px; }

  /* ---------- Photo ---------- */
  .es-photo { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
  .es-photo-prev {
    width: 96px; height: 96px; flex: 0 0 96px; border-radius: 16px; overflow: hidden; position: relative;
    background: var(--bg-tint); border: 2px dashed var(--line); display: grid; place-items: center;
    color: var(--muted); font-size: .72rem; text-align: center;
  }
  .es-photo-prev.has-img { border-style: solid; }
  .es-photo-prev img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
  .es-photo-prev.is-removed img { opacity: .15; filter: grayscale(1); }
  .es-photo-ctl { display: flex; flex-direction: column; gap: 10px; min-width: 0; flex: 1 1 220px; }
  .es-photo-ctl input[type=file] { min-height: 0; padding: 10px; font-size: .85rem; }
  .es-check { display: flex; align-items: center; gap: 8px; font-size: .85rem; font-weight: 500; color: var(--ink); cursor: pointer; }
  .es-check input { width: 18px; height: 18px; min-height: 0; padding: 0; accent-color: var(--brand-crimson); flex: none; }
  .es-hint { font-size: .76rem; color: var(--ink-soft); margin: 0; overflow-wrap: anywhere; }

  /* ---------- Actions ---------- */
  .es-actions { padding-top: 20px; border-top: 1px solid var(--line); display: flex; gap: 12px; flex-wrap: wrap; }

  @media (max-width: 900px) {
    .form-grid--3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 640px) {
    .es-card { margin-bottom: 16px; }
    .es-sum { padding: 14px 16px; }
    .form-grid, .form-grid--3 { grid-template-columns: 1fr; gap: 16px; }
    .form-grid + .form-grid, .form-grid + .form-group, .form-group + .form-grid { margin-top: 16px; }
    /* 16px stops iOS from zooming on focus */
    .form-group input, .form-group select, .form-group textarea { font-size: 16px; min-height: 48px; }
    .es-photo-ctl input[type=file] { font-size: 14px; }

    /* sticky save bar above the bottom tab bar */
    .es-actions {
      position: sticky; bottom: calc(var(--tab, 64px) + var(--sab, 0px) + 8px); z-index: 20;
      margin-top: 8px; padding: 10px; gap: 8px;
      background: color-mix(in srgb, var(--card) 94%, transparent);
      -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
      border: 1px solid var(--line); border-radius: 14px; box-shadow: var(--shadow-md);
    }
    .es-actions .btn { flex: 1 1 0; min-width: 0; padding-left: 10px; padding-right: 10px; }
  }
</style>
@endpush

@section('content')
  @php
    $photoUrl = $student->photo ? asset('storage/' . ltrim($student->photo, '/')) : null;
    $initials = collect([$student->first_name, $student->last_name])
        ->filter()->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

    $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    $genotypes   = ['AA', 'AS', 'SS', 'AC', 'SC'];

    $curBlood = old('blood_group', $student->blood_group);
    $curGeno  = old('genotype', $student->genotype);
    $curBoard = old('boarding_status', $student->boarding_status);
    $curClass = old('class_level', $student->class_level);
    $curGender = old('gender', $student->gender);
  @endphp

  <form action="{{ route('portal.admin.students.update', $student) }}" method="POST" enctype="multipart/form-data" class="es-form">
    @csrf
    @method('PUT')

    {{-- ===================== PERSONAL ===================== --}}
    <div class="card es-card">
      <div class="es-sum">
        <div class="es-avatar" aria-hidden="true">
          @if($photoUrl)<img src="{{ $photoUrl }}" alt="">@else{{ $initials ?: '?' }}@endif
        </div>
        <div class="es-who">
          <b>{{ $student->full_name }}</b>
          <span>{{ $student->admission_number ? 'Admission No: ' . $student->admission_number : 'No admission number yet' }}
            @if($student->class_level) &middot; {{ $student->class_level }} @endif</span>
        </div>
      </div>

      <div class="card-b">
        <div class="section-title">Personal Information</div>
        <p class="section-sub">Names, date of birth and admission number.</p>

        <div class="form-grid form-grid--3">
          <div class="form-group @error('first_name') has-error @enderror">
            <label for="s_first">First Name</label>
            <input id="s_first" type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}" autocomplete="off" required>
            @error('first_name')<div class="error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group @error('last_name') has-error @enderror">
            <label for="s_last">Last Name</label>
            <input id="s_last" type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}" autocomplete="off" required>
            @error('last_name')<div class="error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group @error('other_name') has-error @enderror">
            <label for="s_other">Other Name</label>
            <input id="s_other" type="text" name="other_name" value="{{ old('other_name', $student->other_name) }}" autocomplete="off">
            @error('other_name')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="form-grid">
          <div class="form-group @error('admission_number') has-error @enderror">
            <label for="s_adm">Admission Number</label>
            <input id="s_adm" type="text" name="admission_number" value="{{ old('admission_number', $student->admission_number) }}" autocomplete="off">
            @error('admission_number')<div class="error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group @error('gender') has-error @enderror">
            <label for="s_gender">Gender</label>
            <select id="s_gender" name="gender">
              <option value="">— Select —</option>
              <option value="male"   {{ $curGender === 'male'   ? 'selected' : '' }}>Male</option>
              <option value="female" {{ $curGender === 'female' ? 'selected' : '' }}>Female</option>
            </select>
            @error('gender')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="form-grid">
          <div class="form-group @error('date_of_birth') has-error @enderror">
            <label for="s_dob">Date of Birth</label>
            <input id="s_dob" type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d')) }}">
            @error('date_of_birth')<div class="error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group @error('address') has-error @enderror">
            <label for="s_address">Home Address</label>
            <input id="s_address" type="text" name="address" value="{{ old('address', $student->address) }}" autocomplete="off">
            @error('address')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>

        {{-- Photo --}}
        <div class="section-title" style="margin-top:30px;">Passport Photo</div>
        <p class="section-sub">JPG, PNG or WebP, up to 4 MB.</p>

        <div class="es-photo">
          <div class="es-photo-prev {{ $photoUrl ? 'has-img' : '' }}" id="photoPrev">
            @if($photoUrl)<img src="{{ $photoUrl }}" alt="Current photo" id="photoImg">@else<span id="photoEmpty">No photo</span>@endif
          </div>
          <div class="es-photo-ctl">
            <div class="form-group @error('photo') has-error @enderror">
              <label for="s_photo" style="margin-bottom:4px;">Upload new photo</label>
              <input id="s_photo" type="file" name="photo" accept="image/png,image/jpeg,image/webp">
              @error('photo')<div class="error">{{ $message }}</div>@enderror
            </div>
            @if($photoUrl)
              <label class="es-check">
                <input type="checkbox" name="remove_photo" value="1" id="removePhoto" {{ old('remove_photo') ? 'checked' : '' }}>
                Remove current photo
              </label>
            @endif
            <p class="es-hint" id="photoHint"></p>
          </div>
        </div>
      </div>
    </div>

    {{-- ===================== ACADEMIC ===================== --}}
    <div class="card es-card">
      <div class="card-b">
        <div class="section-title">Academic Information</div>
        <p class="section-sub">Class placement, house and school history.</p>

        <div class="form-grid">
          <div class="form-group @error('class_level') has-error @enderror">
            <label for="s_class">Class</label>
            <select id="s_class" name="class_level" required>
              <option value="">— Select a Class —</option>
              @foreach($classes as $class)
                <option value="{{ $class->name }}" {{ $curClass == $class->name ? 'selected' : '' }}>{{ $class->name }}</option>
              @endforeach
              @if($curClass && ! $classes->contains('name', $curClass))
                <option value="{{ $curClass }}" selected>{{ $curClass }}</option>
              @endif
            </select>
            @error('class_level')<div class="error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group @error('stream') has-error @enderror">
            <label for="s_stream">Stream / Arm</label>
            <input id="s_stream" type="text" name="stream" value="{{ old('stream', $student->stream) }}" placeholder="e.g. Science, Arts, A">
            @error('stream')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="form-grid">
          <div class="form-group @error('house') has-error @enderror">
            <label for="s_house">House</label>
            <input id="s_house" type="text" name="house" value="{{ old('house', $student->house) }}">
            @error('house')<div class="error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group @error('boarding_status') has-error @enderror">
            <label for="s_board">Boarding Status</label>
            <input id="s_board" type="text" name="boarding_status" value="{{ $curBoard }}" list="boardingList" placeholder="Day or Boarding">
            <datalist id="boardingList">
              <option value="Day"></option>
              <option value="Boarding"></option>
            </datalist>
            @error('boarding_status')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="form-grid">
          <div class="form-group @error('previous_school') has-error @enderror">
            <label for="s_prev">Previous School</label>
            <input id="s_prev" type="text" name="previous_school" value="{{ old('previous_school', $student->previous_school) }}">
            @error('previous_school')<div class="error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group @error('enrolled_at') has-error @enderror">
            <label for="s_enrolled">Date Enrolled</label>
            <input id="s_enrolled" type="date" name="enrolled_at" value="{{ old('enrolled_at', optional($student->enrolled_at)->format('Y-m-d')) }}">
            @error('enrolled_at')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>
    </div>

    {{-- ===================== GUARDIAN ===================== --}}
    <div class="card es-card">
      <div class="card-b">
        <div class="section-title">Guardian</div>
        <p class="section-sub">Who the school should contact about this student.</p>

        <div class="form-grid">
          <div class="form-group @error('guardian_name') has-error @enderror">
            <label for="s_gname">Guardian Name</label>
            <input id="s_gname" type="text" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}" autocomplete="off">
            @error('guardian_name')<div class="error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group @error('guardian_phone') has-error @enderror">
            <label for="s_gphone">Guardian Phone</label>
            <input id="s_gphone" type="tel" inputmode="tel" name="guardian_phone" value="{{ old('guardian_phone', $student->guardian_phone) }}" autocomplete="off">
            @error('guardian_phone')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="form-grid" style="grid-template-columns:1fr;">
          <div class="form-group @error('guardian_email') has-error @enderror">
            <label for="s_gemail">Guardian Email</label>
            <input id="s_gemail" type="email" inputmode="email" name="guardian_email" value="{{ old('guardian_email', $student->guardian_email) }}" autocomplete="off">
            @error('guardian_email')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>
    </div>

    {{-- ===================== MEDICAL ===================== --}}
    <div class="card es-card">
      <div class="card-b">
        <div class="section-title">Medical Information</div>
        <p class="section-sub">Used by the school clinic in emergencies.</p>

        <div class="form-grid">
          <div class="form-group @error('blood_group') has-error @enderror">
            <label for="s_blood">Blood Group</label>
            <select id="s_blood" name="blood_group">
              <option value="">— Select —</option>
              @foreach($bloodGroups as $bg)
                <option value="{{ $bg }}" {{ $curBlood === $bg ? 'selected' : '' }}>{{ $bg }}</option>
              @endforeach
              @if($curBlood && ! in_array($curBlood, $bloodGroups, true))
                <option value="{{ $curBlood }}" selected>{{ $curBlood }}</option>
              @endif
            </select>
            @error('blood_group')<div class="error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group @error('genotype') has-error @enderror">
            <label for="s_geno">Genotype</label>
            <select id="s_geno" name="genotype">
              <option value="">— Select —</option>
              @foreach($genotypes as $g)
                <option value="{{ $g }}" {{ $curGeno === $g ? 'selected' : '' }}>{{ $g }}</option>
              @endforeach
              @if($curGeno && ! in_array($curGeno, $genotypes, true))
                <option value="{{ $curGeno }}" selected>{{ $curGeno }}</option>
              @endif
            </select>
            @error('genotype')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="form-group @error('medical_notes') has-error @enderror">
          <label for="s_notes">Medical Notes</label>
          <textarea id="s_notes" name="medical_notes" rows="4" placeholder="Allergies, conditions, medication...">{{ old('medical_notes', $student->medical_notes) }}</textarea>
          @error('medical_notes')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>

    {{-- ===================== ACTIONS ===================== --}}
    <div class="es-actions">
      <button type="submit" class="btn btn-gold">Save Changes</button>
      <a href="{{ route('portal.admin.students') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>

  <script>
  (function(){
    var MAX = 4 * 1024 * 1024;
    var input  = document.getElementById('s_photo');
    var prev   = document.getElementById('photoPrev');
    var hint   = document.getElementById('photoHint');
    var remove = document.getElementById('removePhoto');

    function setImg(src){
      var img = document.getElementById('photoImg');
      if (!img) {
        img = document.createElement('img');
        img.id = 'photoImg';
        img.alt = 'Photo preview';
        prev.appendChild(img);
      }
      img.src = src;
      var empty = document.getElementById('photoEmpty');
      if (empty) empty.remove();
      prev.classList.add('has-img');
    }

    if (input) input.addEventListener('change', function(){
      var f = input.files && input.files[0];
      if (!f) return;
      if (f.size > MAX) {
        alert(f.name + ' is larger than 4 MB. Please choose a smaller image.');
        input.value = '';
        return;
      }
      setImg(URL.createObjectURL(f));
      prev.classList.remove('is-removed');
      if (remove) remove.checked = false;
      hint.textContent = 'New photo selected: ' + f.name;
    });

    if (remove) {
      function sync(){
        prev.classList.toggle('is-removed', remove.checked);
        if (remove.checked) { if (input) input.value = ''; hint.textContent = 'Photo will be removed when you save.'; }
        else if (!input.files.length) hint.textContent = '';
      }
      remove.addEventListener('change', sync);
      sync();
    }
  })();
  </script>
@endsection