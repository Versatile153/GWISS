@extends('layouts.admin')

@section('title', 'Create User')
@section('role_name', 'Admin Portal')
@section('page_title', 'Create New User')
@section('page_sub', 'Add a new student, parent, or staff member to the portal.')

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}" class="on"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.academics') }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.finance') }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  /* Form layout */
  .form-grid{ display:grid; grid-template-columns:1fr 1fr; gap:20px; }
  @media (max-width:640px){ .form-grid{ grid-template-columns:1fr; } }
  
  .form-group{ position:relative; }
  .form-group label{ display:block; font-size:.85rem; font-weight:600; color:var(--ink); margin-bottom:6px; }
  
  /* Inputs */
  .form-group input, .form-group select{ 
    width:100%; padding:12px 14px; border-radius:10px; border:1px solid var(--line); 
    background:var(--bg-tint); color:var(--ink); font-family:inherit; font-size:.95rem; 
    outline:none; transition:border-color .2s, background .2s;
    min-height:46px;
  }
  .form-group input:focus, .form-group select:focus{ 
    border-color:var(--brand-gold); background:var(--card);
    box-shadow:0 0 0 3px rgba(212,175,55,.12); 
  }
  .form-group .hint{ font-size:.75rem; color:var(--muted); margin-top:4px; }
  .form-group .error{ color:var(--brand-crimson); font-size:.8rem; margin-top:4px; }

  /* Password wrapper with text-based eye toggle */
  .pw-wrap{ position:relative; }
  .pw-wrap input{ padding-right:50px; }
  .pw-toggle{
    position:absolute; right:6px; top:50%; transform:translateY(-50%);
    width:38px; height:38px; border-radius:8px; border:0; background:transparent;
    color:var(--muted); display:flex; align-items:center; justify-content:center; 
    cursor:pointer; font-size:18px; line-height:1;
    transition:background .2s, color .2s;
    z-index: 10;
  }
  .pw-toggle:hover{ background:var(--card); color:var(--brand-gold-deep); }
  .pw-toggle:active{ transform:translateY(-50%) scale(0.95); }

  /* Password strength meter */
  .pw-meter{ display:grid; grid-template-columns:repeat(4,1fr); gap:4px; margin-top:8px; }
  .pw-meter .bar{ height:4px; border-radius:2px; background:var(--line-strong); transition:background .25s; }
  .pw-meter[data-level="1"] .bar:nth-child(1){ background:#dc2626; }
  .pw-meter[data-level="2"] .bar:nth-child(-n+2){ background:#f59e0b; }
  .pw-meter[data-level="3"] .bar:nth-child(-n+3){ background:#0ea5e9; }
  .pw-meter[data-level="4"] .bar{ background:#16a34a; }
  .pw-strength{ display:flex; justify-content:space-between; font-size:.75rem; margin-top:4px; color:var(--muted); }
  .pw-strength .label{ font-weight:700; }
  .pw-strength .label[data-level="1"]{ color:#dc2626; }
  .pw-strength .label[data-level="2"]{ color:#f59e0b; }
  .pw-strength .label[data-level="3"]{ color:#0ea5e9; }
  .pw-strength .label[data-level="4"]{ color:#16a34a; }

  /* Section headings */
  .section-heading{
    font-family:var(--head); font-size:1.2rem; color:var(--ink); 
    margin-bottom:16px; padding-bottom:12px; border-bottom:1px dashed var(--line);
    display:flex; align-items:center; gap:10px;
  }
  .section-heading svg{ color:var(--brand-gold-deep); }
</style>
@endpush

@section('content')
  <div class="card" style="max-width:860px;">
    <div class="card-b">
      <form action="{{ route('portal.admin.users.store') }}" method="POST" id="createUserForm">
        @csrf
        
        <!-- Account Information -->
        <h3 class="section-heading">
          <svg class="i" style="font-size:20px;"><use href="#i-user"/></svg>
          Account Information
        </h3>
        
        <div class="form-grid">
          <div class="form-group">
            <label>Full Name <span style="color:var(--brand-crimson);">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. John Doe">
            @error('name')<div class="error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>Email Address <span style="color:var(--brand-crimson);">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="user@example.com">
            @error('email')<div class="error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+234...">
            @error('phone')<div class="error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>Role <span style="color:var(--brand-crimson);">*</span></label>
            <select name="role_id" id="roleSelect" required>
              <option value="">— Select Role —</option>
              @foreach($roles as $role)
                <option value="{{ $role->id }}" data-role="{{ strtolower($role->name) }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                  {{ $role->label ?? ucfirst($role->name) }}
                </option>
              @endforeach
            </select>
            @error('role_id')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>

        <!-- Password Section -->
        <h3 class="section-heading" style="margin-top:32px;">
          <svg class="i" style="font-size:20px;"><use href="#i-check"/></svg>
          Security
        </h3>

        <div class="form-grid">
          <div class="form-group">
            <label>Password <span style="color:var(--brand-crimson);">*</span></label>
            <div class="pw-wrap">
              <input type="password" name="password" id="passwordInput" required placeholder="Minimum 8 characters">
              <button type="button" class="pw-toggle" data-pw-toggle="passwordInput" aria-label="Show password">👁️</button>
            </div>
            <div class="pw-meter" id="pwMeter" data-level="0">
              <span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span>
            </div>
            <div class="pw-strength">
              <span>Strength: <strong class="label" id="pwStrength" data-level="0">—</strong></span>
              <span id="pwCount">0 / 8+</span>
            </div>
            @error('password')<div class="error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>Confirm Password <span style="color:var(--brand-crimson);">*</span></label>
            <div class="pw-wrap">
              <input type="password" name="password_confirmation" id="confirmPasswordInput" required placeholder="Repeat password">
              <button type="button" class="pw-toggle" data-pw-toggle="confirmPasswordInput" aria-label="Show password">👁️</button>
            </div>
            <div class="hint" id="pwMatch" style="font-weight:600;"></div>
          </div>
        </div>

        <!-- Status -->
        <div class="form-grid" style="margin-top:20px;">
          <div class="form-group">
            <label>Account Status <span style="color:var(--brand-crimson);">*</span></label>
            <select name="status" required>
              <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active (Can log in immediately)</option>
              <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending (Awaiting approval)</option>
              <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended (Blocked)</option>
            </select>
          </div>
        </div>

        <!-- Staff-specific fields -->
        <div id="staffFields" style="display:none; margin-top:32px;">
          <h3 class="section-heading">
            <svg class="i" style="font-size:20px;"><use href="#i-clipboard"/></svg>
            Staff Details
          </h3>
          <div class="form-grid">
            <div class="form-group">
              <label>Position</label>
              <input type="text" name="position" value="{{ old('position') }}" placeholder="e.g. Teacher">
            </div>
            <div class="form-group">
              <label>Department</label>
              <select name="department">
                <option value="">— Select Department —</option>
                @foreach($departments as $dept)
                  <option value="{{ $dept }}" {{ old('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>

        <div style="margin-top:32px; padding-top:20px; border-top:1px solid var(--line); display:flex; gap:12px; flex-wrap:wrap;">
          <button type="submit" class="btn btn-gold">Create User</button>
          <a href="{{ route('portal.admin.users') }}" class="btn btn-ghost">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    /* ---------- ROLE SELECTION ---------- */
    const roleSelect = document.getElementById('roleSelect');
    const staffFields = document.getElementById('staffFields');

    function checkRole() {
      if (!roleSelect) return;
      const selectedOption = roleSelect.options[roleSelect.selectedIndex];
      const roleName = (selectedOption.dataset.role || '').toLowerCase();
      
      if (roleName === 'staff' || roleName === 'teacher' || roleName === 'admin') {
        staffFields.style.display = 'block';
      } else {
        staffFields.style.display = 'none';
      }
    }

    if (roleSelect) {
      roleSelect.addEventListener('change', checkRole);
      if (roleSelect.value) checkRole();
    }

    /* ---------- PASSWORD SHOW / HIDE (Text-based) ---------- */
    document.querySelectorAll('[data-pw-toggle]').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const id = btn.dataset.pwToggle;
        const input = document.getElementById(id);
        if (!input) return;
        
        const showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        
        // Swap emoji icon
        btn.textContent = showing ? '👁️' : '🙈';
        btn.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
      });
    });

    /* ---------- PASSWORD STRENGTH & MATCH ---------- */
    const pw = document.getElementById('passwordInput');
    const confirmPw = document.getElementById('confirmPasswordInput');
    const meter = document.getElementById('pwMeter');
    const strength = document.getElementById('pwStrength');
    const count = document.getElementById('pwCount');
    const match = document.getElementById('pwMatch');
    const form = document.getElementById('createUserForm');
    const labels = ['—','Weak','Fair','Good','Strong'];

    function evaluatePassword(value) {
      const reqs = {
        length: value.length >= 8,
        upper: /[A-Z]/.test(value),
        lower: /[a-z]/.test(value),
        number: /[0-9]/.test(value),
        special: /[^A-Za-z0-9]/.test(value),
      };
      const met = Object.values(reqs).filter(Boolean).length;
      let level = 0;
      if (value.length > 0) {
        if (!reqs.length) level = 1;
        else if (met <= 2) level = 2;
        else if (met === 3) level = 3;
        else level = 4;
      }
      return { level, met };
    }

    function updateStrength() {
      if (!pw) return;
      const val = pw.value || '';
      const { level } = evaluatePassword(val);
      if (meter) meter.dataset.level = String(level);
      if (strength) {
        strength.dataset.level = String(level);
        strength.textContent = labels[level];
      }
      if (count) {
        count.textContent = `${val.length} / 8+`;
        count.style.color = val.length >= 8 ? '#16a34a' : 'var(--muted)';
      }
      checkMatch();
    }

    function checkMatch() {
      if (!pw || !confirmPw || !match) return;
      const v = pw.value, c = confirmPw.value;
      if (!c) {
        match.textContent = '';
        match.style.color = 'var(--muted)';
        return;
      }
      if (v === c) {
        match.textContent = '✓ Passwords match';
        match.style.color = '#16a34a';
      } else {
        match.textContent = '✗ Passwords do not match';
        match.style.color = '#dc2626';
      }
    }

    if (pw) pw.addEventListener('input', updateStrength);
    if (confirmPw) confirmPw.addEventListener('input', checkMatch);
    updateStrength();

    /* ---------- SUBMIT GUARD (Strict Check) ---------- */
    if (form) {
      form.addEventListener('submit', function(e) {
        if (pw && confirmPw && pw.value !== confirmPw.value) {
          e.preventDefault(); // Stop submission
          confirmPw.focus();
          match.textContent = '✗ Passwords do not match. Please fix before continuing.';
          match.style.color = '#dc2626';
          return false;
        }
        
        // Also check length just in case
        if (pw && pw.value.length < 8) {
          e.preventDefault();
          pw.focus();
          return false;
        }
      });
    }
  });
</script>
@endpush