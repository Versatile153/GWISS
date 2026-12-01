@extends('layouts.admin')
@section('title', 'Roles & Permissions')
@section('role_name', 'Admin Portal')
@section('page_title', 'Roles & Permissions')
@section('page_sub', 'View the system roles and their associated permissions.')

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.academics') }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.finance') }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}" class="on"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  .settings-grid{ display: grid; grid-template-columns: 240px 1fr; gap: 24px; align-items: flex-start;}
  @media (max-width: 900px){ .settings-grid{ grid-template-columns: 1fr; } }
  .settings-nav{ background: var(--card); border: 1px solid var(--line); border-radius: var(--r); overflow: hidden; }
  .settings-nav a{ display: flex; align-items: center; gap: 12px; padding: 14px 20px; color: var(--ink-soft); font-size: .9rem; font-weight: 600; border-left: 3px solid transparent; transition: all .2s; }
  .settings-nav a:hover{ background: var(--bg-tint); color: var(--brand-gold-deep); }
  .settings-nav a.on{ background: var(--bg-tint); color: var(--brand-navy); border-left-color: var(--brand-gold); }
  .settings-content{ background: var(--card); border: 1px solid var(--line); border-radius: var(--r); padding: 30px; }
  .settings-content h2{ font-family: var(--head); font-size: 1.5rem; color: var(--ink); margin-bottom: 24px; border-bottom: 1px solid var(--line); padding-bottom: 16px; }
  
  .role-card{ background: var(--bg-tint); border: 1px solid var(--line); border-radius: 12px; padding: 20px; margin-bottom: 16px; }
  .role-card h3{ font-family: var(--head); font-size: 1.2rem; color: var(--ink); margin-bottom: 6px; }
  .role-card p{ font-size: .85rem; color: var(--muted); margin-bottom: 12px; }
  .perm-tag{ display: inline-block; font-size: .75rem; font-weight: 600; padding: 4px 10px; border-radius: 6px; background: var(--card); border: 1px solid var(--line); color: var(--brand-gold-deep); margin: 2px; }
</style>
@endpush

@section('content')
  <div class="settings-grid">
    <aside class="settings-nav">
      <a href="{{ route('portal.admin.settings') }}">General</a>
      <a href="{{ route('portal.admin.settings.academic') }}">Academic Session</a>
      <a href="{{ route('portal.admin.settings.roles') }}" class="on">Roles & Permissions</a>
      <a href="#">Email & SMS</a>
      <a href="#">Payment Gateways</a>
      <a href="{{ route('portal.admin.settings.system') }}">Backup & Restore</a>
    </aside>

    <div class="settings-content">
      <h2>Roles & Permissions</h2>
      
      @foreach($roles as $role)
        <div class="role-card">
          <h3>{{ $role->label ?? ucfirst($role->name) }}</h3>
          <p>{{ $role->description ?? 'No description provided.' }}</p>
          <div>
            @forelse($role->permissions as $perm)
              <span class="perm-tag">{{ $perm->label ?? $perm->name }}</span>
            @empty
              <span style="font-size:.8rem; color:var(--muted);">No specific permissions assigned.</span>
            @endforelse
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endsection