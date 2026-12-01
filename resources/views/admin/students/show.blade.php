@extends('layouts.admin')

@section('title', 'Student Profile')
@section('role_name', 'Admin Portal')
@section('page_title', $student->first_name . ' ' . $student->last_name)
@section('page_sub', 'Student Profile and Academic Record')

@section('page_actions')
  <a href="{{ route('portal.admin.students') }}" class="btn btn-ghost">
    <svg class="i" style="width:18px;height:18px;margin-right:4px;"><use href="#i-arrow"/></svg> Back to Directory
  </a>
@endsection

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.students') }}" class="on"><svg class="i"><use href="#i-users"/></svg> Students</a>
  <a href="{{ route('portal.admin.academics') }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.finance') }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  .profile-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 24px; align-items: flex-start; }
  @media (max-width: 900px) { .profile-grid { grid-template-columns: 1fr; } }
  
  .profile-card { background: var(--card); border: 1px solid var(--line); border-radius: var(--r); overflow: hidden; text-align: center; }
  .profile-header { background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft)); padding: 40px 20px 30px; color: #fff; }
  .profile-avatar { width: 90px; height: 90px; border-radius: 50%; background: var(--grad-gold); color: var(--brand-navy); display: grid; place-items: center; font-size: 2rem; font-family: var(--head); font-weight: 800; margin: 0 auto 16px; border: 4px solid var(--card); box-shadow: 0 4px 12px rgba(0,0,0,.2); }
  .profile-header h2 { font-family: var(--head); font-size: 1.5rem; margin-bottom: 4px; color: #fff; }
  .profile-header p { font-size: .85rem; color: var(--brand-gold-light); font-weight: 600; letter-spacing: .05em; text-transform: uppercase; }
  
  .profile-details { padding: 24px; text-align: left; }
  .detail-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed var(--line); }
  .detail-row:last-child { border-bottom: 0; }
  .detail-row span { color: var(--muted); font-size: .85rem; }
  .detail-row strong { color: var(--ink); font-size: .9rem; }

  .info-card { background: var(--card); border: 1px solid var(--line); border-radius: var(--r); padding: 24px; margin-bottom: 24px; }
  .info-card h3 { font-family: var(--head); font-size: 1.2rem; color: var(--ink); margin-bottom: 20px; border-bottom: 1px solid var(--line); padding-bottom: 12px; }
  
  .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  @media (max-width: 600px) { .info-grid { grid-template-columns: 1fr; } }
  
  /* Status badge */
  .badge { display:inline-flex; align-items:center; padding:4px 10px; border-radius:6px; font-size:.75rem; font-weight:700; }
  .badge-active { background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; }
  .badge-pending { background:#fffbeb; color:#92400e; border:1px solid #fde68a; }
  .badge-suspended { background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }
  .badge-none { background:#f3f4f6; color:#4b5563; border:1px solid #d1d5db; }
</style>
@endpush

@section('content')
  <div class="profile-grid">
    
    <!-- Left Column: Profile Card -->
    <div class="profile-card">
      <div class="profile-header">
        <div class="profile-avatar">{{ strtoupper(substr($student->first_name, 0, 1)) }}</div>
        <h2>{{ $student->first_name }} {{ $student->last_name }}</h2>
        <p>{{ $student->class_level }}</p>
      </div>
      <div class="profile-details">
        <div class="detail-row">
          <span>Admission No.</span>
          <strong>{{ $student->admission_number }}</strong>
        </div>
        <div class="detail-row">
          <span>Gender</span>
          <strong>{{ ucfirst($student->gender) }}</strong>
        </div>
        <div class="detail-row">
          <span>Date of Birth</span>
          <strong>{{ \Carbon\Carbon::parse($student->date_of_birth)->format('M d, Y') }}</strong>
        </div>
        <div class="detail-row">
          <span>Status</span>
          @php
            $status = $student->user?->status;
            $badgeClass = match($status) {
              'active'    => 'badge-active',
              'pending'   => 'badge-pending',
              'suspended' => 'badge-suspended',
              default     => 'badge-none',
            };
          @endphp
          <span class="badge {{ $badgeClass }}">{{ ucfirst($status ?? 'No User Account') }}</span>
        </div>
      </div>
    </div>

    <!-- Right Column: Account & Guardian Info -->
    <div>
      
      <!-- Alert if user account is missing -->
      @if(!$student->user)
        <div class="info-card" style="border-color:#fecaca; background:#fef2f2;">
          <h3 style="color:#991b1b; border-bottom-color:#fecaca;">⚠️ User Account Missing</h3>
          <p style="font-size:.9rem; color:#7f1d1d;">
            This student has a profile record but <strong>no linked user account</strong> in the system. This might mean the account was deleted or never fully created.
          </p>
          <a href="{{ route('portal.admin.users.create') }}" class="btn btn-gold" style="margin-top:12px;">Create User Account</a>
        </div>
      @endif

      <div class="info-card">
        <h3>Contact & Account Information</h3>
        <div class="info-grid">
          <div>
            <span style="font-size:.75rem; color:var(--muted); text-transform:uppercase; font-weight:700;">Email Address</span>
            <div style="font-size:.95rem; color:var(--ink); margin-top:4px;">{{ $student->user?->email ?? 'N/A' }}</div>
          </div>
          <div>
            <span style="font-size:.75rem; color:var(--muted); text-transform:uppercase; font-weight:700;">Phone Number</span>
            <div style="font-size:.95rem; color:var(--ink); margin-top:4px;">{{ $student->user?->phone ?? 'N/A' }}</div>
          </div>
          <div>
            <span style="font-size:.75rem; color:var(--muted); text-transform:uppercase; font-weight:700;">Account Created</span>
            <div style="font-size:.95rem; color:var(--ink); margin-top:4px;">
              {{ $student->user?->created_at?->format('M d, Y') ?? 'N/A' }}
            </div>
          </div>
          <div>
            <span style="font-size:.75rem; color:var(--muted); text-transform:uppercase; font-weight:700;">Last Login</span>
            <div style="font-size:.95rem; color:var(--ink); margin-top:4px;">
              {{ $student->user?->last_login_at ? $student->user->last_login_at->diffForHumans() : 'Never logged in' }}
            </div>
          </div>
        </div>
      </div>

      <div class="info-card">
        <h3>Guardian Information</h3>
        <div class="info-grid">
          <div>
            <span style="font-size:.75rem; color:var(--muted); text-transform:uppercase; font-weight:700;">Guardian Name</span>
            <div style="font-size:.95rem; color:var(--ink); margin-top:4px;">{{ $student->guardian_name }}</div>
          </div>
          <div>
            <span style="font-size:.75rem; color:var(--muted); text-transform:uppercase; font-weight:700;">Guardian Phone</span>
            <div style="font-size:.95rem; color:var(--ink); margin-top:4px;">{{ $student->guardian_phone }}</div>
          </div>
        </div>
      </div>
      
      <div class="info-card">
        <h3>Actions</h3>
        <div style="display:flex; gap:12px; flex-wrap:wrap;">
          @if($student->user)
            <a href="{{ route('portal.admin.users.edit', $student->user_id) }}" class="btn btn-gold">Edit Account</a>
          @else
            <a href="{{ route('portal.admin.users.create') }}" class="btn btn-gold">Create Account</a>
          @endif
          <a href="#" class="btn btn-ghost" onclick="alert('Results module not yet built.'); return false;">View Results</a>
          <a href="#" class="btn btn-ghost" onclick="alert('Fees module not yet built.'); return false;">View Fees</a>
        </div>
      </div>
    </div>

  </div>
@endsection
