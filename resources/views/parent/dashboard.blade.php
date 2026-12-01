@extends('layouts.parent')

@section('title', 'Parent Dashboard')
@section('role_name', 'Parent Portal')
@section('page_title', 'Welcome back, ' . explode(' ', trim($user->name))[0])
@section('page_sub', 'Here is the latest update on your child\'s academic progress.')

@section('sidebar_links')
  <a href="{{ route('portal.parent.dashboard') }}" class="{{ request()->routeIs('portal.parent.dashboard') ? 'on' : '' }}">
    <svg class="i"><use href="#i-home"/></svg> Overview
  </a>
  <a href="#" class="{{ request()->is('portal/parent/children*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-users"/></svg> My Children
  </a>
  <a href="#" class="{{ request()->is('portal/parent/fees*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-chart"/></svg> Fees & Payments
  </a>
  <a href="#" class="{{ request()->is('portal/parent/results*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-award"/></svg> Results
  </a>
  <a href="#" class="{{ request()->is('portal/parent/attendance*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-check"/></svg> Attendance
  </a>
  <a href="#" class="{{ request()->is('portal/parent/messages*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-message"/></svg> Messages
  </a>
@endsection

@section('content')

  <!-- Stats Row -->
  <div class="grid stats">
    <div class="card stat">
      <div class="ic c-navy"><svg class="i" style="width:24px;height:24px"><use href="#i-users"/></svg></div>
      <div>
        <b>{{ $stats['children'] }}</b>
        <span>Registered Child</span>
      </div>
    </div>
    
    <div class="card stat">
      <div class="ic c-crimson"><svg class="i" style="width:24px;height:24px"><use href="#i-chart"/></svg></div>
      <div>
        <b>{{ $stats['fees_outstanding'] }}</b>
        <span>Outstanding Fees</span>
      </div>
    </div>

    <div class="card stat">
      <div class="ic c-steel"><svg class="i" style="width:24px;height:24px"><use href="#i-check"/></svg></div>
      <div>
        <b>{{ $stats['avg_attendance'] }}%</b>
        <span>Avg. Attendance</span>
      </div>
    </div>

    <div class="card stat">
      <div class="ic c-gold"><svg class="i" style="width:24px;height:24px"><use href="#i-award"/></svg></div>
      <div>
        <b>{{ $stats['recent_results'] }}</b>
        <span>Recent Results</span>
      </div>
    </div>
  </div>

  <!-- Main Grid -->
  <div class="grid cols-2">
    
    <!-- Left Column -->
    <div>
      <!-- Child Profile -->
      <div class="card" style="margin-bottom:18px;">
        <div class="card-h">
          <h2>Child's Profile</h2>
          <a href="#" class="btn btn-ghost" style="min-height:32px;padding:4px 12px;font-size:.8rem;">View Full Profile</a>
        </div>
        <div class="card-b">
          @if($parent)
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;padding-bottom:20px;border-bottom:1px dashed var(--line);">
              <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft));color:var(--brand-gold-light);display:grid;place-items:center;font-size:1.4rem;font-weight:700;font-family:var(--head);">
                {{ strtoupper(substr($parent->first_name, 0, 1)) }}
              </div>
              <div>
                <h3 style="font-family:var(--head);font-size:1.2rem;color:var(--ink);margin-bottom:2px;">{{ $parent->first_name }} {{ $parent->last_name }}</h3>
                <p style="font-size:.85rem;color:var(--muted);">Parent / Guardian</p>
              </div>
            </div>
            <ul style="list-style:none;padding:0;margin:0;">
              <li style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px dashed var(--line);">
                <span style="color:var(--muted);font-size:.9rem;">Relationship</span>
                <strong style="color:var(--ink);font-size:.9rem;">{{ ucfirst($parent->relationship) }}</strong>
              </li>
              <li style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px dashed var(--line);">
                <span style="color:var(--muted);font-size:.9rem;">Phone Number</span>
                <strong style="color:var(--ink);font-size:.9rem;">{{ $parent->phone ?? 'Not provided' }}</strong>
              </li>
              <li style="display:flex;justify-content:space-between;padding:12px 0;">
                <span style="color:var(--muted);font-size:.9rem;">Email Address</span>
                <strong style="color:var(--ink);font-size:.9rem;">{{ $user->email }}</strong>
              </li>
            </ul>
          @else
            <div class="empty">
              <b>Profile Incomplete</b>
              <p>Please contact the ICT office to complete your parent profile setup.</p>
            </div>
          @endif
        </div>
      </div>

      <!-- Academic Activity -->
      <div class="card">
        <div class="card-h">
          <h2>Recent Academic Activity</h2>
          <a href="#" class="btn btn-ghost" style="min-height:32px;padding:4px 12px;font-size:.8rem;">View All</a>
        </div>
        <div class="card-b" style="padding:0;">
          <ul style="list-style:none;padding:0;margin:0;">
            <li style="display:flex;justify-content:space-between;align-items:center;padding:16px 22px;border-bottom:1px solid var(--line);">
              <div style="display:flex;align-items:center;gap:14px;">
                <div style="width:40px;height:40px;border-radius:10px;background:rgba(212,175,55,.15);color:var(--brand-gold-deep);display:grid;place-items:center;"><svg class="i"><use href="#i-book"/></svg></div>
                <div>
                  <b style="display:block;font-size:.95rem;color:var(--ink);">Mathematics — Mid-Term Test</b>
                  <span style="font-size:.8rem;color:var(--muted);">Submitted 2 days ago</span>
                </div>
              </div>
              <strong style="color:#16a34a;font-size:1.1rem;font-family:var(--head);">85% (A)</strong>
            </li>
            <li style="display:flex;justify-content:space-between;align-items:center;padding:16px 22px;border-bottom:1px solid var(--line);">
              <div style="display:flex;align-items:center;gap:14px;">
                <div style="width:40px;height:40px;border-radius:10px;background:rgba(212,175,55,.15);color:var(--brand-gold-deep);display:grid;place-items:center;"><svg class="i"><use href="#i-clipboard"/></svg></div>
                <div>
                  <b style="display:block;font-size:.95rem;color:var(--ink);">Basic Science — Assignment</b>
                  <span style="font-size:.8rem;color:var(--muted);">Submitted 3 days ago</span>
                </div>
              </div>
              <span class="chip" style="background:#ecfdf5;color:#065f46;border-color:#a7f3d0;height:28px;">Submitted</span>
            </li>
            <li style="display:flex;justify-content:space-between;align-items:center;padding:16px 22px;">
              <div style="display:flex;align-items:center;gap:14px;">
                <div style="width:40px;height:40px;border-radius:10px;background:rgba(212,175,55,.15);color:var(--brand-gold-deep);display:grid;place-items:center;"><svg class="i"><use href="#i-book"/></svg></div>
                <div>
                  <b style="display:block;font-size:.95rem;color:var(--ink);">English — Reading Assessment</b>
                  <span style="font-size:.8rem;color:var(--muted);">Due in 2 days</span>
                </div>
              </div>
              <span class="chip" style="background:#fffbeb;color:#92400e;border-color:#fde68a;height:28px;">Pending</span>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Right Column -->
    <div>
      <!-- Quick Actions -->
      <div class="card" style="margin-bottom:18px;">
        <div class="card-h"><h2>Quick Actions</h2></div>
        <div class="card-b" style="padding:16px;">
          <a href="#" class="btn btn-ghost" style="width:100%;justify-content:flex-start;margin-bottom:10px;padding:14px;">
            <svg class="i"><use href="#i-chart"/></svg> Pay School Fees
          </a>
          <a href="#" class="btn btn-ghost" style="width:100%;justify-content:flex-start;margin-bottom:10px;padding:14px;">
            <svg class="i"><use href="#i-award"/></svg> View Report Card
          </a>
          <a href="#" class="btn btn-ghost" style="width:100%;justify-content:flex-start;margin-bottom:10px;padding:14px;">
            <svg class="i"><use href="#i-message"/></svg> Message a Teacher
          </a>
          <a href="#" class="btn btn-ghost" style="width:100%;justify-content:flex-start;padding:14px;">
            <svg class="i"><use href="#i-check"/></svg> Check Attendance
          </a>
        </div>
      </div>

      <!-- Announcement -->
      <div class="card" style="background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft));color:#fff;border:0;">
        <div class="card-b">
          <svg class="i" style="font-size:24px;color:var(--brand-gold-light);margin-bottom:12px;"><use href="#i-message"/></svg>
          <h3 style="font-family:var(--head);font-size:1.2rem;margin-bottom:6px;color:#fff;">Mid-Term Break</h3>
          <p style="font-size:.85rem;color:#d9dfea;margin-bottom:16px;">School closes for mid-term break on Friday. Resumption is next Wednesday.</p>
          <a href="#" class="btn btn-light" style="width:100%;">Read Notice</a>
        </div>
      </div>
    </div>

  </div>
@endsection