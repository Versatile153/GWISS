@extends('layouts.admin')

@section('title', 'Users & Roles')
@section('role_name', 'Admin Portal')
@section('page_title', 'Users Management')
@section('page_sub', 'View, create, and manage all user accounts across the portal.')
@section('page_actions')
  <a href="{{ route('portal.admin.users.create') }}" class="btn btn-gold">
    <svg class="i" style="width:18px;height:18px;margin-right:4px;"><use href="#i-plus"/></svg> Create User
  </a>
@endsection

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}" class="{{ request()->routeIs('portal.admin.dashboard') ? 'on' : '' }}">
    <svg class="i"><use href="#i-home"/></svg> Overview
  </a>
  <a href="{{ route('portal.admin.users') }}" class="{{ request()->routeIs('portal.admin.users*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-users"/></svg> Users & Roles
  </a>
  <a href="{{ route('portal.admin.academics') }}" class="{{ request()->routeIs('portal.admin.academics*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-book"/></svg> Academics
  </a>
  <a href="{{ route('portal.admin.finance') }}" class="{{ request()->routeIs('portal.admin.finance*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-chart"/></svg> Finance
  </a>
  <a href="{{ route('portal.admin.announcements') }}" class="{{ request()->routeIs('portal.admin.announcements*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-message"/></svg> Communications
  </a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}" class="{{ request()->routeIs('portal.admin.settings*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-edit"/></svg> Settings
  </a>
@endsection

@section('content')

  <div class="card">
    <div class="card-b" style="padding:0;">
      <div class="table-wrap">
        <table style="width:100%; border-collapse:collapse; text-align:left;">
          <thead>
            <tr style="border-bottom:1px solid var(--line); background:var(--bg-tint);">
              <th style="padding:16px 22px; font-size:.8rem; color:var(--muted); text-transform:uppercase; letter-spacing:.05em;">User</th>
              <th style="padding:16px 22px; font-size:.8rem; color:var(--muted); text-transform:uppercase; letter-spacing:.05em;">Role</th>
              <th style="padding:16px 22px; font-size:.8rem; color:var(--muted); text-transform:uppercase; letter-spacing:.05em;">Status</th>
              <th style="padding:16px 22px; font-size:.8rem; color:var(--muted); text-transform:uppercase; letter-spacing:.05em;">Joined</th>
              <th style="padding:16px 22px; font-size:.8rem; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; text-align:right;">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($users as $user)
              <tr style="border-bottom:1px solid var(--line);">
                <td style="padding:16px 22px;">
                  <div style="display:flex; align-items:center; gap:12px;">
                    <div style="width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft)); color:var(--brand-gold-light); display:grid; place-items:center; font-weight:700; font-size:.8rem;">
                      {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                      <b style="display:block; font-size:.95rem; color:var(--ink);">{{ $user->name }}</b>
                      <span style="font-size:.8rem; color:var(--muted);">{{ $user->email }}</span>
                    </div>
                  </div>
                </td>
                <td style="padding:16px 22px;">
                  <span style="font-size:.8rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; padding:4px 10px; border-radius:6px; background:var(--bg-tint); color:var(--ink-soft);">
                    {{ $user->role->label ?? $user->role->name }}
                  </span>
                </td>
                <td style="padding:16px 22px;">
                  @php
                    $statusColors = [
                      'active' => 'background:#ecfdf5; color:#065f46;',
                      'pending' => 'background:#fffbeb; color:#92400e;',
                      'suspended' => 'background:#fef2f2; color:#991b1b;',
                    ];
                  @endphp
                  <span style="font-size:.8rem; font-weight:700; padding:4px 10px; border-radius:6px; {{ $statusColors[$user->status] ?? '' }}">
                    {{ ucfirst($user->status) }}
                  </span>
                </td>
                <td style="padding:16px 22px; font-size:.85rem; color:var(--muted);">
                  {{ $user->created_at->format('M d, Y') }}
                </td>
                <td style="padding:16px 22px; text-align:right;">
                  <a href="{{ route('portal.admin.users.edit', $user) }}" class="btn btn-ghost" style="min-height:32px; padding:4px 12px; font-size:.8rem;">Edit</a>
                  <form method="POST" action="{{ route('portal.admin.users.destroy', $user) }}" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-ghost" style="min-height:32px; padding:4px 12px; font-size:.8rem; color:var(--brand-crimson);">Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="empty" style="padding:40px; text-align:center; color:var(--muted);">No users found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
    @if($users->hasPages())
      <div style="padding:16px 22px; border-top:1px solid var(--line);">
        {{ $users->links() }}
      </div>
    @endif
  </div>
@endsection