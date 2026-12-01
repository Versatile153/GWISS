@extends('layouts.admin')

@section('title', 'Edit User')
@section('role_name', 'Admin Portal')
@section('page_title', 'Edit User: ' . $user->name)
@section('page_sub', 'Update account details, role, and staff profile.')

@push('styles')
<style>
  .eu-form { max-width: 900px; width: 100%; }
  .eu-form * { box-sizing: border-box; }
  .eu-card { margin-bottom: 24px; }

  /* ---------- Grids ---------- */
  .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
  .form-grid--3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .form-grid + .form-grid, .form-grid + .form-group { margin-top: 20px; }

  /* ---------- Fields ---------- */
  .form-group { display: flex; flex-direction: column; min-width: 0; }
  .form-group label { display: block; font-size: .85rem; font-weight: 600; color: var(--ink); margin-bottom: 6px; }
  .form-group input,
  .form-group select,
  .form-group textarea {
    width: 100%; min-height: 46px; padding: 12px 14px; border-radius: 10px; border: 1px solid var(--line);
    background: var(--bg-tint); color: var(--ink); font-family: inherit; font-size: .95rem;
    outline: none; transition: border-color .2s, box-shadow .2s, background .2s;
  }
  .form-group input:focus,
  .form-group select:focus,
  .form-group textarea:focus { border-color: var(--brand-gold); background: var(--card); box-shadow: 0 0 0 3px rgba(212,175,55,.15); }
  .form-group input[readonly] { opacity: .7; cursor: not-allowed; }
  .form-group textarea { resize: vertical; min-height: 110px; }
  .form-group .help { font-size: .76rem; color: var(--ink-soft); margin-top: 4px; }
  .form-group .error { color: var(--brand-crimson); font-size: .8rem; margin-top: 4px; }

  .section-title {
    font-size: 1rem; font-weight: 700; color: var(--ink);
    margin: 0 0 4px; padding-bottom: 10px; border-bottom: 1px solid var(--line);
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
  }
  .section-title .badge {
    font-size: .68rem; padding: 3px 10px; border-radius: 999px;
    background: var(--brand-gold-soft, rgba(212,175,55,.15)); color: var(--brand-gold-deep, #8B6B12);
    font-weight: 700; letter-spacing: .06em;
  }
  .section-title.is-spaced { margin-top: 36px; }
  .section-sub { font-size: .82rem; color: var(--ink-soft); margin: 6px 0 22px; }

  /* ---------- Image tiles ---------- */
  .img-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px; }
  .img-card { display: flex; flex-direction: column; gap: 8px; min-width: 0; }

  .img-tile {
    position: relative; border: 2px dashed var(--line); border-radius: 14px;
    overflow: hidden; background: var(--bg-tint); aspect-ratio: 1;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: border-color .2s, background .2s;
  }
  .img-tile:hover { border-color: var(--brand-gold); background: var(--card); }
  .img-tile.dragover { border-color: var(--brand-gold); background: rgba(212,175,55,.08); }
  .img-tile.solid { border-style: solid; border-color: var(--line); }

  .img-tile img { width: 100%; height: 100%; object-fit: cover; display: block; position: absolute; inset: 0; transition: transform .3s, opacity .2s; }
  .img-tile:hover img { transform: scale(1.04); }

  .img-tile .placeholder { display: flex; flex-direction: column; align-items: center; gap: 6px; color: var(--ink-soft); font-size: .78rem; text-align: center; padding: 14px; }
  .img-tile .placeholder svg { width: 28px; height: 28px; opacity: .5; }

  .img-tile .empty-overlay {
    position: absolute; inset: 0; background: rgba(10,31,68,.78); color: #fff;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 6px; font-size: .76rem; font-weight: 600; opacity: 0; transition: opacity .2s; pointer-events: none;
  }
  .img-tile.solid:hover .empty-overlay { opacity: 1; }
  .img-tile .empty-overlay svg { width: 22px; height: 22px; }

  .img-tile .remove-toggle {
    position: absolute; top: 8px; right: 8px; z-index: 3;
    width: 30px; height: 30px; border-radius: 50%;
    background: rgba(0,0,0,.65); color: #fff; border: 0; cursor: pointer;
    display: grid; place-items: center; font-size: 18px; line-height: 1;
    transition: background .2s, transform .15s;
  }
  .img-tile .remove-toggle:hover { background: var(--brand-crimson); transform: scale(1.1); }

  .img-tile.marked-remove { border-style: dashed; border-color: var(--brand-crimson); background: rgba(155,32,51,.05); }
  .img-tile.marked-remove img { opacity: .2; filter: grayscale(1); }
  .img-tile.marked-remove::after {
    content: 'Will be removed'; position: absolute; inset: auto 0 0 0;
    background: var(--brand-crimson); color: #fff; font-size: .66rem; font-weight: 800; letter-spacing: .06em;
    text-align: center; padding: 5px; z-index: 3; pointer-events: none;
  }
  .img-tile.marked-remove .empty-overlay { display: none; }

  .img-tile.new-file { border-style: solid; border-color: var(--emerald, #1F6B54); background: rgba(31,107,84,.06); }
  .img-tile .new-badge {
    position: absolute; top: 8px; left: 8px; z-index: 3;
    background: var(--emerald, #1F6B54); color: #fff; font-size: .64rem; font-weight: 800; letter-spacing: .06em;
    padding: 3px 8px; border-radius: 999px;
  }

  .img-card .img-label { font-size: .82rem; font-weight: 600; color: var(--ink); margin: 0; display: flex; align-items: center; justify-content: space-between; gap: 6px; }
  .img-card .img-label small { font-weight: 500; color: var(--ink-soft); font-size: .72rem; }
  .img-card .img-hint { font-size: .72rem; color: var(--ink-soft); margin: 0; overflow-wrap: anywhere; }
  .img-card .img-hint.ok { color: var(--emerald, #1F6B54); font-weight: 600; }
  .img-card .img-hint.warn { color: var(--brand-crimson); font-weight: 600; }
  .img-card .error { color: var(--brand-crimson); font-size: .8rem; }

  /* ---------- Actions ---------- */
  .eu-actions { padding-top: 20px; border-top: 1px solid var(--line); display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
  .eu-actions .eu-profile-link { margin-left: auto; }

  /* ---------- Tablet ---------- */
  @media (max-width: 900px) {
    .form-grid--3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }

  /* ---------- Phone ---------- */
  @media (max-width: 640px) {
    .form-grid, .form-grid--3 { grid-template-columns: 1fr; gap: 16px; }
    .form-grid + .form-grid, .form-grid + .form-group { margin-top: 16px; }
    .eu-card { margin-bottom: 16px; }

    /* 16px stops iOS from zooming on focus */
    .form-group input, .form-group select, .form-group textarea { font-size: 16px; min-height: 48px; }

    .section-sub { margin-bottom: 18px; }
    .section-title.is-spaced { margin-top: 28px; }

    /* two tiles per row */
    .img-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .img-tile .remove-toggle { width: 34px; height: 34px; font-size: 20px; }
    .img-tile .empty-overlay { display: none; }   /* no hover on touch */

    /* sticky save bar, sitting above the bottom tab bar */
    .eu-actions {
      position: sticky; bottom: calc(var(--tab, 64px) + var(--sab, 0px) + 8px); z-index: 20;
      margin-top: 8px; padding: 10px; gap: 8px;
      background: color-mix(in srgb, var(--card) 94%, transparent);
      -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
      border: 1px solid var(--line); border-radius: 14px; box-shadow: var(--shadow-md);
    }
    .eu-actions .btn { flex: 1 1 0; min-width: 0; padding-left: 10px; padding-right: 10px; }
    .eu-actions .eu-profile-link { margin-left: 0; flex: 1 1 100%; order: 3; }
  }
</style>
@endpush

@section('content')
  @php $isStaff = $user->role && $user->role->name === 'staff'; @endphp

  <form action="{{ route('portal.admin.users.update', $user) }}" method="POST" enctype="multipart/form-data" class="eu-form">
    @csrf
    @method('PUT')

    {{-- ===================== ACCOUNT ===================== --}}
    <div class="card eu-card">
      <div class="card-b">
        <div class="section-title">
          Account Information
          <span class="badge">Required</span>
        </div>
        <p class="section-sub">Core login credentials and role assignment.</p>

        <div class="form-grid">
          <div class="form-group">
            <label for="f_name">Full Name</label>
            <input id="f_name" type="text" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
            @error('name')<div class="error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label for="f_email">Email Address</label>
            <input id="f_email" type="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" inputmode="email" required>
            @error('email')<div class="error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label for="f_phone">Phone Number</label>
            <input id="f_phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel" inputmode="tel">
            @error('phone')<div class="error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label for="f_role">Role</label>
            <select id="f_role" name="role_id" required>
              @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                  {{ $role->label ?? $role->name }}
                </option>
              @endforeach
            </select>
            @error('role_id')<div class="error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label for="f_status">Status</label>
            <select id="f_status" name="status" required>
              <option value="active"    {{ old('status', $user->status) === 'active'    ? 'selected' : '' }}>Active</option>
              <option value="pending"   {{ old('status', $user->status) === 'pending'   ? 'selected' : '' }}>Pending</option>
              <option value="suspended" {{ old('status', $user->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            @error('status')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>
    </div>

    {{-- ===================== STAFF PROFILE ===================== --}}
    @if($isStaff)
      @php $staff = $user->staff; @endphp

      <div class="card eu-card">
        <div class="card-b">
          <div class="section-title">
            Staff Profile
            <span class="badge">Staff Only</span>
          </div>
          <p class="section-sub">All the professional and personal details used across the staff portal and public staff pages.</p>

          {{-- Names --}}
          <div class="form-grid form-grid--3">
            <div class="form-group">
              <label for="f_first_name">First Name</label>
              <input id="f_first_name" type="text" name="first_name" value="{{ old('first_name', $staff->first_name ?? '') }}" autocomplete="given-name">
              @error('first_name')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label for="f_last_name">Last Name</label>
              <input id="f_last_name" type="text" name="last_name" value="{{ old('last_name', $staff->last_name ?? '') }}" autocomplete="family-name">
              @error('last_name')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label for="f_other_name">Other Name</label>
              <input id="f_other_name" type="text" name="other_name" value="{{ old('other_name', $staff->other_name ?? '') }}">
              @error('other_name')<div class="error">{{ $message }}</div>@enderror
            </div>
          </div>

          {{-- Staff number + gender --}}
          <div class="form-grid">
            <div class="form-group">
              <label for="f_staff_number">Staff Number</label>
              <input id="f_staff_number" type="text" value="{{ $staff->staff_number ?? '—' }}" readonly>
              <span class="help">Auto-generated, cannot be edited.</span>
            </div>
            <div class="form-group">
              <label for="f_gender">Gender</label>
              <select id="f_gender" name="gender">
                <option value="">— Select —</option>
                <option value="male"   {{ old('gender', $staff->gender ?? '') === 'male'   ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender', $staff->gender ?? '') === 'female' ? 'selected' : '' }}>Female</option>
                <option value="other"  {{ old('gender', $staff->gender ?? '') === 'other'  ? 'selected' : '' }}>Other</option>
              </select>
              @error('gender')<div class="error">{{ $message }}</div>@enderror
            </div>
          </div>

          {{-- Dates --}}
          <div class="form-grid">
            <div class="form-group">
              <label for="f_dob">Date of Birth</label>
              <input id="f_dob" type="date" name="date_of_birth"
                     value="{{ old('date_of_birth', optional($staff->date_of_birth ?? null)->format('Y-m-d')) }}">
              @error('date_of_birth')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label for="f_hired">Date Hired</label>
              <input id="f_hired" type="date" name="hired_at"
                     value="{{ old('hired_at', optional($staff->hired_at ?? null)->format('Y-m-d')) }}">
              @error('hired_at')<div class="error">{{ $message }}</div>@enderror
            </div>
          </div>

          {{-- Professional --}}
          <div class="form-grid">
            <div class="form-group">
              <label for="f_position">Position</label>
              <input id="f_position" type="text" name="position" value="{{ old('position', $staff->position ?? '') }}">
              @error('position')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label for="f_department">Department</label>
              <input id="f_department" type="text" name="department" value="{{ old('department', $staff->department ?? '') }}">
              @error('department')<div class="error">{{ $message }}</div>@enderror
            </div>
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label for="f_qualification">Qualification</label>
              <input id="f_qualification" type="text" name="qualification" value="{{ old('qualification', $staff->qualification ?? '') }}" placeholder="e.g. B.Sc. Ed, M.Ed">
              @error('qualification')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label for="f_address">Address</label>
              <input id="f_address" type="text" name="address" value="{{ old('address', $staff->address ?? '') }}" autocomplete="street-address">
              @error('address')<div class="error">{{ $message }}</div>@enderror
            </div>
          </div>

          {{-- Emergency --}}
          <div class="form-grid">
            <div class="form-group">
              <label for="f_ec_name">Emergency Contact Name</label>
              <input id="f_ec_name" type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $staff->emergency_contact_name ?? '') }}">
              @error('emergency_contact_name')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label for="f_ec_phone">Emergency Contact Phone</label>
              <input id="f_ec_phone" type="tel" inputmode="tel" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $staff->emergency_contact_phone ?? '') }}">
              @error('emergency_contact_phone')<div class="error">{{ $message }}</div>@enderror
            </div>
          </div>

          {{-- Bio --}}
          <div class="form-group">
            <label for="f_bio">Short Bio</label>
            <textarea id="f_bio" name="bio" rows="4">{{ old('bio', $staff->bio ?? '') }}</textarea>
            @error('bio')<div class="error">{{ $message }}</div>@enderror
          </div>

          {{-- ===================== PHOTOS ===================== --}}
          <div class="section-title is-spaced">Photos &amp; Gallery</div>
          <p class="section-sub">
            Tap or click any tile to upload a new image. Press <strong>×</strong> on an existing image to mark it for removal.
            New uploads replace the old file automatically on save.
          </p>

          @php
            $photoFields = [
              'profile_photo' => ['label' => 'Profile Photo',   'hint' => 'Main portrait shown on staff lists & profile.'],
              'image_1'       => ['label' => 'Gallery Image 1', 'hint' => 'First gallery image.'],
              'image_2'       => ['label' => 'Gallery Image 2', 'hint' => 'Second gallery image.'],
              'image_3'       => ['label' => 'Gallery Image 3', 'hint' => 'Third gallery image.'],
            ];
          @endphp

          <div class="img-grid">
            @foreach($photoFields as $field => $meta)
              @php
                $existing = $staff->{$field} ?? null;
                $url      = $existing ? asset('storage/' . ltrim($existing, '/')) : null;
                $removed  = (bool) old('remove_' . $field, false);
              @endphp

              <div class="img-card" data-img-card="{{ $field }}">
                <div class="img-label">
                  <span>{{ $meta['label'] }}</span>
                  @if($existing)
                    <small>existing</small>
                  @endif
                </div>

                <div class="img-tile {{ $url ? 'solid' : '' }} {{ $removed ? 'marked-remove' : '' }}"
                     data-tile="{{ $field }}">

                  <img src="{{ $url ?? '' }}"
                       alt="{{ $meta['label'] }} preview"
                       id="preview_{{ $field }}"
                       style="{{ $url ? '' : 'display:none;' }}">

                  @if(! $url)
                    <div class="placeholder">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="9" cy="9" r="2"/>
                        <path d="m21 15-5-5L5 21"/>
                      </svg>
                      No image<br><small>Tap to upload</small>
                    </div>
                  @endif

                  <div class="empty-overlay">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                      <polyline points="17 8 12 3 7 8"/>
                      <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    <span>Replace image</span>
                  </div>

                  <span class="new-badge" style="display:none;">NEW</span>

                  <input type="file"
                         name="{{ $field }}"
                         accept="image/png,image/jpeg,image/webp"
                         aria-label="Upload {{ $meta['label'] }}"
                         data-file-input="{{ $field }}"
                         style="position:absolute; inset:0; width:100%; height:100%; min-height:0; padding:0; border:0; opacity:0; cursor:pointer; z-index:2;">

                  @if($existing)
                    <button type="button" class="remove-toggle"
                            title="Mark for removal"
                            aria-label="Mark {{ $meta['label'] }} for removal"
                            data-remove-btn="{{ $field }}">×</button>
                    <input type="hidden" name="remove_{{ $field }}"
                           value="{{ $removed ? '1' : '0' }}"
                           id="remove_{{ $field }}">
                  @endif
                </div>

                <p class="img-hint" id="hint_{{ $field }}">
                  {{ $removed ? 'Marked for removal on save.' : ($existing ? 'Current image. Tap to replace.' : 'No image uploaded.') }}
                </p>

                @error($field)<div class="error">{{ $message }}</div>@enderror
              </div>
            @endforeach
          </div>

        </div>
      </div>
    @endif

    {{-- ===================== ACTIONS ===================== --}}
    <div class="eu-actions">
      <button type="submit" class="btn btn-gold">Save Changes</button>
      <a href="{{ route('portal.admin.users') }}" class="btn btn-ghost">Cancel</a>
      @if($isStaff)
        <a href="{{ route('portal.admin.users.staff.show', $user) }}" class="btn btn-ghost eu-profile-link">
          View Public Profile →
        </a>
      @endif
    </div>
  </form>

  <script>
  (function(){
    var MAX_BYTES = 4 * 1024 * 1024; // 4 MB

    function fmt(bytes){
      if (bytes < 1024) return bytes + ' B';
      if (bytes < 1024*1024) return (bytes/1024).toFixed(0) + ' KB';
      return (bytes/(1024*1024)).toFixed(1) + ' MB';
    }

    function updateHint(field, msg, cls){
      var hint = document.getElementById('hint_' + field);
      if (!hint) return;
      hint.textContent = msg;
      hint.className = 'img-hint' + (cls ? ' ' + cls : '');
    }

    // Live preview when a file is chosen
    document.querySelectorAll('[data-file-input]').forEach(function(input){
      input.addEventListener('change', function(){
        var field = input.getAttribute('data-file-input');
        var tile  = input.closest('.img-tile');
        var img   = document.getElementById('preview_' + field);
        var badge = tile.querySelector('.new-badge');
        var file  = input.files && input.files[0];

        if (!file) return;

        if (file.size > MAX_BYTES) {
          alert(file.name + ' is ' + fmt(file.size) + ' — max allowed is 4 MB.');
          input.value = '';
          return;
        }

        var hidden = document.getElementById('remove_' + field);
        if (hidden) hidden.value = '0';
        tile.classList.remove('marked-remove');
        tile.classList.add('solid', 'new-file');
        if (badge) badge.style.display = '';

        if (img) {
          img.src = URL.createObjectURL(file);
          img.style.display = 'block';
        }

        var ph = tile.querySelector('.placeholder');
        if (ph) ph.remove();

        updateHint(field, '✓ ' + file.name + ' (' + fmt(file.size) + ')', 'ok');
      });
    });

    // Remove toggle
    document.querySelectorAll('[data-remove-btn]').forEach(function(btn){
      btn.addEventListener('click', function(e){
        e.preventDefault();
        e.stopPropagation();
        var field = btn.getAttribute('data-remove-btn');
        var tile  = btn.closest('.img-tile');
        var hidden = document.getElementById('remove_' + field);
        if (!hidden) return;

        var isRemoved = hidden.value === '1';
        hidden.value = isRemoved ? '0' : '1';
        tile.classList.toggle('marked-remove', !isRemoved);
        btn.title = isRemoved ? 'Mark for removal' : 'Undo removal';

        if (isRemoved) {
          var fileInput = tile.querySelector('[data-file-input]');
          if (fileInput) fileInput.value = '';
          var badge = tile.querySelector('.new-badge');
          if (badge) badge.style.display = 'none';
          tile.classList.remove('new-file');
        }

        updateHint(
          field,
          isRemoved ? 'Current image. Tap to replace.' : 'Marked for removal on save.',
          isRemoved ? '' : 'warn'
        );
      });
    });

    // Drag & drop (desktop)
    document.querySelectorAll('.img-tile').forEach(function(tile){
      var input = tile.querySelector('[data-file-input]');
      if (!input) return;

      ['dragenter','dragover'].forEach(function(ev){
        tile.addEventListener(ev, function(e){
          e.preventDefault();
          e.stopPropagation();
          tile.classList.add('dragover');
        });
      });
      ['dragleave','drop'].forEach(function(ev){
        tile.addEventListener(ev, function(e){
          e.preventDefault();
          e.stopPropagation();
          tile.classList.remove('dragover');
        });
      });
      tile.addEventListener('drop', function(e){
        if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
          input.files = e.dataTransfer.files;
          input.dispatchEvent(new Event('change', { bubbles: true }));
        }
      });
    });
  })();
  </script>
@endsection