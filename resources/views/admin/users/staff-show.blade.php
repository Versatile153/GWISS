@extends('layouts.admin')

@section('title', 'Staff Profile')
@section('role_name', 'Admin Portal')
@section('page_title', $user->staff->full_name ?? $user->name)
@section('page_sub', $user->staff->position ?? 'Staff Profile')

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
  .staff-hero{ display:grid; grid-template-columns: 220px 1fr; gap:28px; align-items:start; padding: 28px; }
  @media (max-width: 720px){ .staff-hero{ grid-template-columns: 1fr; } }

  .staff-photo{
    width:100%; aspect-ratio:1; border-radius:18px; overflow:hidden;
    background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft));
    display:grid; place-items:center;
    font-family: var(--font-head, serif); font-size: 4rem; font-weight: 800;
    color: var(--brand-gold-light);
    box-shadow: 0 20px 40px -20px rgba(10,31,68,.4);
    border: 3px solid #fff; position:relative;
  }
  .staff-photo img{ width:100%; height:100%; object-fit:cover; }

  .staff-meta h2{ font-family: var(--font-head, serif); font-size: 1.8rem; color: var(--ink); margin: 0 0 6px; }
  .staff-meta .role-line{
    font-size:.9rem; color: var(--brand-gold-deep, #8B6B12);
    font-weight: 700; letter-spacing:.06em; text-transform: uppercase; margin-bottom: 18px;
  }

  .meta-grid{ display:grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
  @media (max-width: 560px){ .meta-grid{ grid-template-columns: 1fr; } }
  .meta-grid .meta{ display:flex; flex-direction:column; gap: 3px; }
  .meta-grid .meta .k{ font-size:.68rem; text-transform: uppercase; letter-spacing:.08em; color: var(--muted); font-weight: 700; }
  .meta-grid .meta .v{ font-size:.92rem; color: var(--ink); font-weight: 600; }

  .bio-block{
    background: var(--bg-tint); border-radius: 12px; padding: 18px 20px;
    margin-top: 24px; font-size:.92rem; color: var(--ink-soft); line-height: 1.7;
    border-left: 3px solid var(--brand-gold);
  }

  .gallery-grid{ display:grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 14px; }
  .gallery-grid a{
    display:block; aspect-ratio: 1; border-radius: 12px; overflow:hidden;
    background: var(--bg-tint); border: 1px solid var(--line);
    transition: transform .2s, box-shadow .2s;
  }
  .gallery-grid a:hover{ transform: translateY(-3px); box-shadow: 0 10px 24px -10px rgba(10,31,68,.25); }
  .gallery-grid img{ width:100%; height:100%; object-fit:cover; display:block; }

  .section-title{ font-size:1rem; font-weight:700; color: var(--ink); margin: 0 0 4px; padding-bottom:10px; border-bottom:1px solid var(--line); }
  .section-sub{ font-size:.82rem; color: var(--ink-soft); margin: 6px 0 20px; }

  .status-pill{ display:inline-flex; align-items:center; gap:6px; padding: 4px 12px; border-radius:999px; font-size:.72rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase; }
  .status-pill.active{ background: rgba(31,107,84,.12); color: var(--emerald, #1F6B54); }
  .status-pill.pending{ background: rgba(212,175,55,.15); color: var(--brand-gold-deep, #8B6B12); }
  .status-pill.suspended{ background: rgba(155,32,51,.12); color: var(--brand-crimson); }
  .status-pill .dot{ width:6px; height:6px; border-radius:50%; background: currentColor; }
</style>
@endpush

@section('content')
  @php
    $staff = $user->staff;

    $photoUrl = ($staff && $staff->profile_photo)
        ? asset('storage/' . ltrim($staff->profile_photo, '/'))
        : null;

    $gallery = [];
    if ($staff) {
      foreach (['image_1','image_2','image_3'] as $f) {
        if (! empty($staff->{$f})) {
          $gallery[] = asset('storage/' . ltrim($staff->{$f}, '/'));
        }
      }
    }
  @endphp

  {{-- Back link --}}
  <div style="margin-bottom: 18px;">
    <a href="{{ route('portal.admin.users') }}" class="btn-icon" style="display:inline-flex;">
      ← Back to Users
    </a>
  </div>

  {{-- Hero card --}}
  <div class="card" style="margin-bottom: 24px;">
    <div class="staff-hero">
      <div class="staff-photo">
        @if($photoUrl)
          <img src="{{ $photoUrl }}" alt="{{ $staff->full_name }}">
        @else
          {{ strtoupper(substr($staff->first_name ?? $user->name, 0, 1)) }}
        @endif
      </div>

      <div class="staff-meta">
        <h2>{{ $staff->full_name ?? $user->name }}</h2>
        <div class="role-line">{{ $staff->position ?? 'Staff' }}{{ $staff->department ? ' · ' . $staff->department : '' }}</div>

        <div class="meta-grid">
          <div class="meta"><span class="k">Staff Number</span><span class="v">{{ $staff->staff_number ?? '—' }}</span></div>
          <div class="meta"><span class="k">Email</span><span class="v">{{ $user->email }}</span></div>
          <div class="meta"><span class="k">Phone</span><span class="v">{{ $user->phone ?? $staff->emergency_contact_phone ?? '—' }}</span></div>
          <div class="meta"><span class="k">Gender</span><span class="v">{{ ucfirst($staff->gender ?? '—') }}</span></div>
          <div class="meta"><span class="k">Date of Birth</span><span class="v">{{ optional($staff->date_of_birth)->format('M d, Y') ?? '—' }}</span></div>
          <div class="meta"><span class="k">Date Hired</span><span class="v">{{ optional($staff->hired_at)->format('M d, Y') ?? '—' }}</span></div>
          <div class="meta"><span class="k">Qualification</span><span class="v">{{ $staff->qualification ?? '—' }}</span></div>
          <div class="meta"><span class="k">Status</span><span class="v" style="text-transform:capitalize;">{{ $user->status }}</span></div>
          <div class="meta"><span class="k">Emergency Contact</span><span class="v">{{ $staff->emergency_contact_name ?? '—' }}</span></div>
          <div class="meta"><span class="k">Emergency Phone</span><span class="v">{{ $staff->emergency_contact_phone ?? '—' }}</span></div>
          <div class="meta"><span class="k">Address</span><span class="v">{{ $staff->address ?? '—' }}</span></div>
          <div class="meta"><span class="k">Role</span><span class="v">{{ ucfirst($user->role->label ?? $user->role->name ?? 'Staff') }}</span></div>
        </div>

        @if($staff && $staff->bio)
          <div class="bio-block">{{ $staff->bio }}</div>
        @endif

        <div style="display:flex; gap:10px; margin-top:22px; flex-wrap:wrap;">
          <a href="{{ route('portal.admin.users.edit', $user) }}" class="btn btn-gold">Edit Profile</a>
          <a href="{{ route('portal.admin.users') }}" class="btn btn-ghost">All Users</a>
        </div>
      </div>
    </div>
  </div>

  {{-- Gallery --}}
  @if(count($gallery))
    <div class="card" style="margin-bottom: 24px;">
      <div class="card-b">
        <div class="section-title">Photo Gallery</div>
        <p class="section-sub">Additional images attached to this staff profile.</p>

        <div class="gallery-grid">
          @foreach($gallery as $i => $img)
            <a href="{{ $img }}" target="_blank" rel="noopener" title="View image {{ $i + 1 }}">
              <img src="{{ $img }}" alt="Gallery image {{ $i + 1 }}">
            </a>
          @endforeach
        </div>
      </div>
    </div>
  @endif

  {{-- Account details --}}
  <div class="card" style="margin-bottom: 24px;">
    <div class="card-b">
      <div class="section-title">Account Details</div>
      <p class="section-sub">System-level information about this user account.</p>

      <div class="meta-grid">
        <div class="meta"><span class="k">User ID</span><span class="v">#{{ $user->id }}</span></div>
        <div class="meta">
          <span class="k">Account Status</span>
          <span class="v">
            <span class="status-pill {{ $user->status }}">
              <span class="dot"></span>{{ ucfirst($user->status) }}
            </span>
          </span>
        </div>
        <div class="meta"><span class="k">Created</span><span class="v">{{ optional($user->created_at)->format('M d, Y · H:i') ?? '—' }}</span></div>
        <div class="meta"><span class="k">Last Updated</span><span class="v">{{ optional($user->updated_at)->format('M d, Y · H:i') ?? '—' }}</span></div>
        <div class="meta"><span class="k">Email Verified</span><span class="v">{{ $user->email_verified_at ? $user->email_verified_at->format('M d, Y') : 'Not verified' }}</span></div>
      </div>
    </div>
  </div>

  {{-- Danger zone --}}
  <div class="card" style="border:1px solid rgba(155,32,51,.25);">
    <div class="card-b">
      <div class="section-title" style="color:var(--brand-crimson); border-bottom-color:rgba(155,32,51,.2);">
        Danger Zone
      </div>
      <p class="section-sub">Deleting this user is permanent and removes all associated staff records and images.</p>

      <form action="{{ route('portal.admin.users.destroy', $user) }}" method="POST"
            onsubmit="return confirm('Are you sure you want to delete this user? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:var(--brand-crimson); color:#fff;">
          Delete User
        </button>
      </form>
    </div>
  </div>
@endsection