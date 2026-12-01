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
  .form-grid{ display:grid; grid-template-columns:1fr 1fr; gap:20px; }
  @media (max-width:640px){ .form-grid{ grid-template-columns:1fr; } }
  .form-group label{ display:block; font-size:.85rem; font-weight:600; color:var(--ink); margin-bottom:6px; }
  .form-group input, .form-group select{ width:100%; padding:12px 14px; border-radius:10px; border:1px solid var(--line); background:var(--bg-tint); color:var(--ink); font-family:inherit; font-size:.95rem; outline:none; }
  .form-group input:focus, .form-group select:focus{ border-color:var(--brand-gold); }
  .form-group .hint{ font-size:.75rem; color:var(--muted); margin-top:4px; }
</style>
@endpush

@section('content')
  <div class="card" style="max-width:800px;">
    <div class="card-b">
      <form action="{{ route('portal.admin.users.store') }}" method="POST">
        @csrf
        
        <h3 style="font-family:var(--head); font-size:1.3rem; margin-bottom:20px; color:var(--ink);">Account Information</h3>
        
        <div class="form-grid">
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. John Doe">
            @error('name')<div style="color:var(--brand-crimson); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="user@example.com">
            @error('email')<div style="color:var(--brand-crimson); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+234...">
          </div>

          <div class="form-group">
            <label>Role</label>
            <select name="role_id" id="roleSelect" required>
              <option value="">— Select Role —</option>
              @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->label ?? $role->name }}</option>
              @endforeach
            </select>
            @error('role_id')<div style="color:var(--brand-crimson); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Minimum 8 characters">
            @error('password')<div style="color:var(--brand-crimson); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required placeholder="Repeat password">
          </div>

          <div class="form-group">
            <label>Status</label>
            <select name="status" required>
              <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
              <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending Approval</option>
              <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
          </div>
        </div>

        <!-- Staff-specific fields -->
        <div id="staffFields" style="display:none; margin-top:24px; padding-top:24px; border-top:1px dashed var(--line);">
          <h3 style="font-family:var(--head); font-size:1.2rem; margin-bottom:16px; color:var(--ink);">Staff Details</h3>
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

        <div style="margin-top:30px; padding-top:20px; border-top:1px solid var(--line); display:flex; gap:12px;">
          <button type="submit" class="btn btn-gold">Create User</button>
          <a href="{{ route('portal.admin.users') }}" class="btn btn-ghost">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.getElementById('roleSelect').addEventListener('change', function() {
    const staffFields = document.getElementById('staffFields');
    const selectedText = this.options[this.selectedIndex].text.toLowerCase();
    if (selectedText.includes('staff') || selectedText.includes('teacher') || selectedText.includes('admin')) {
      staffFields.style.display = 'block';
    } else {
      staffFields.style.display = 'none';
    }
  });
</script>
@endpush