@extends('layouts.admin')

@section('title', 'Edit User')
@section('role_name', 'Admin Portal')
@section('page_title', 'Edit User: ' . $user->name)
@section('page_sub', 'Update account details and status.')

@push('styles')
<style>
  .eu { max-width: 800px; width: 100%; }
  .eu * { box-sizing: border-box; }

  /* ---------- Account summary ---------- */
  .eu-sum { display: flex; align-items: center; gap: 14px; padding: 18px 22px; border-bottom: 1px solid var(--line); min-width: 0; }
  .eu-avatar {
    width: 52px; height: 52px; flex: 0 0 52px; border-radius: 50%;
    display: grid; place-items: center; font-weight: 700; font-size: 1rem;
    background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft));
    color: var(--brand-gold-light); border: 2px solid var(--brand-gold);
  }
  .eu-who { min-width: 0; flex: 1; }
  .eu-who b { display: block; font-size: 1rem; line-height: 1.3; overflow-wrap: anywhere; }
  .eu-who span { display: block; font-size: .82rem; color: var(--muted); overflow-wrap: anywhere; }
  .eu-badge { flex: none; padding: 4px 12px; border-radius: 99px; font-size: .74rem; font-weight: 700; text-transform: capitalize; border: 1px solid transparent; }
  .eu-badge.active    { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
  .eu-badge.pending   { background: #fffbeb; color: #b45309; border-color: #fde68a; }
  .eu-badge.suspended { background: #fef2f2; color: #991b1b; border-color: #fecaca; }

  /* ---------- Form ---------- */
  .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
  .form-group { min-width: 0; }
  .form-group label { display: block; font-size: .85rem; font-weight: 600; color: var(--ink); margin-bottom: 6px; }
  .form-group input, .form-group select {
    width: 100%; height: 46px; padding: 0 14px; border-radius: 10px;
    border: 1px solid var(--line); background: var(--bg-tint); color: var(--ink);
    font-family: inherit; font-size: .95rem; outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
  }
  .form-group select { cursor: pointer; }
  .form-group input:focus, .form-group select:focus {
    border-color: var(--brand-gold); background: var(--card); box-shadow: 0 0 0 3px rgba(201,162,39,.15);
  }
  .form-group.has-error input, .form-group.has-error select { border-color: var(--brand-crimson); }
  .field-error { color: var(--brand-crimson); font-size: .8rem; margin-top: 5px; }

  .eu-actions { margin-top: 28px; padding-top: 20px; border-top: 1px solid var(--line); display: flex; gap: 12px; flex-wrap: wrap; }

  /* ---------- Tablet / phone ---------- */
  @media (max-width: 640px) {
    .eu-sum { padding: 14px 16px; flex-wrap: wrap; }
    .eu-badge { margin-left: 66px; }                 /* sits under the name, aligned past the avatar */
    .form-grid { grid-template-columns: 1fr; gap: 16px; }
    /* 16px stops iOS from zooming when a field is focused */
    .form-group input, .form-group select { font-size: 16px; height: 48px; }
    .eu-actions { margin-top: 22px; padding-top: 16px; flex-direction: column-reverse; }
    .eu-actions .btn { width: 100%; }
  }
</style>
@endpush

@section('content')
  @php
    $initials = collect(preg_split('/\s+/', trim($user->name ?? '')))
      ->filter()->take(2)
      ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
      ->implode('');
  @endphp

  <div class="card eu">
    <div class="eu-sum">
      <div class="eu-avatar" aria-hidden="true">{{ $initials ?: '?' }}</div>
      <div class="eu-who">
        <b>{{ $user->name }}</b>
        <span>{{ $user->email }}</span>
      </div>
      @if($user->status)
        <span class="eu-badge {{ $user->status }}">{{ $user->status }}</span>
      @endif
    </div>

    <div class="card-b">
      <form action="{{ route('portal.admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
          <div class="form-group @error('name') has-error @enderror">
            <label for="eu-name">Full Name</label>
            <input id="eu-name" type="text" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
            @error('name')<div class="field-error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group @error('email') has-error @enderror">
            <label for="eu-email">Email Address</label>
            <input id="eu-email" type="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" inputmode="email" required>
            @error('email')<div class="field-error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group @error('phone') has-error @enderror">
            <label for="eu-phone">Phone Number</label>
            <input id="eu-phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel" inputmode="tel">
            @error('phone')<div class="field-error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group @error('role_id') has-error @enderror">
            <label for="eu-role">Role</label>
            <select id="eu-role" name="role_id" required>
              @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>{{ $role->label ?? $role->name }}</option>
              @endforeach
            </select>
            @error('role_id')<div class="field-error">{{ $message }}</div>@enderror
          </div>

          <div class="form-group @error('status') has-error @enderror">
            <label for="eu-status">Status</label>
            <select id="eu-status" name="status" required>
              <option value="active"    {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
              <option value="pending"   {{ old('status', $user->status) === 'pending' ? 'selected' : '' }}>Pending</option>
              <option value="suspended" {{ old('status', $user->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            @error('status')<div class="field-error">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="eu-actions">
          <button type="submit" class="btn btn-gold">Save Changes</button>
          <a href="{{ route('portal.admin.users') }}" class="btn btn-ghost">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection