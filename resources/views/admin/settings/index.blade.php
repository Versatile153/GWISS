@extends('layouts.admin')

@section('title', 'General Settings')
@section('role_name', 'Admin Portal')
@section('page_title', 'System Settings')
@section('page_sub', 'Manage school-wide configurations, academic sessions, and user roles.')

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}" class="{{ request()->routeIs('portal.admin.dashboard') ? 'on' : '' }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}" class="{{ request()->routeIs('portal.admin.users*') ? 'on' : '' }}"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.academics') }}" class="{{ request()->routeIs('portal.admin.academics*') ? 'on' : '' }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.finance') }}" class="{{ request()->routeIs('portal.admin.finance*') ? 'on' : '' }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}" class="{{ request()->routeIs('portal.admin.announcements*') ? 'on' : '' }}"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}" class="{{ request()->routeIs('portal.admin.settings*') ? 'on' : '' }}"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  .settings-grid{ display: grid; grid-template-columns: 240px 1fr; gap: 24px; align-items: flex-start;}
  @media (max-width: 900px){ .settings-grid{ grid-template-columns: 1fr; } }
  
  .settings-nav{ background: var(--card); border: 1px solid var(--line); border-radius: var(--r); overflow: hidden; }
  .settings-nav a{ display: flex; align-items: center; gap: 12px; padding: 14px 20px; color: var(--ink-soft); font-size: .9rem; font-weight: 600; border-left: 3px solid transparent; transition: all .2s; }
  .settings-nav a:hover{ background: var(--bg-tint); color: var(--brand-gold-deep); }
  .settings-nav a.on{ background: var(--bg-tint); color: var(--brand-navy); border-left-color: var(--brand-gold); }
  [data-theme="dark"] .settings-nav a.on{ color: var(--brand-gold-light); }

  .settings-content{ background: var(--card); border: 1px solid var(--line); border-radius: var(--r); padding: 30px; }
  .settings-content h2{ font-family: var(--head); font-size: 1.5rem; color: var(--ink); margin-bottom: 24px; border-bottom: 1px solid var(--line); padding-bottom: 16px; }
  
  .form-row{ margin-bottom: 20px; }
  .form-row label{ display: block; font-size: .85rem; font-weight: 600; color: var(--ink); margin-bottom: 8px; }
  .form-row input[type="text"], .form-row input[type="email"], .form-row select{
    width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid var(--line); 
    background: var(--bg-tint); color: var(--ink); font-family: inherit; font-size: .95rem;
    outline: none; transition: border-color .2s;
  }
  .form-row input:focus, .form-row select:focus{ border-color: var(--brand-gold); }
  .form-row .hint{ font-size: .75rem; color: var(--muted); margin-top: 6px; }
  
  .toggle-row{ display: flex; justify-content: space-between; align-items: center; padding: 16px 0; border-bottom: 1px dashed var(--line); }
  .toggle-row:last-child{ border-bottom: 0; }
  .toggle-row b{ display: block; font-size: .95rem; color: var(--ink); }
  .toggle-row span{ font-size: .8rem; color: var(--muted); }
  
  .switch{ position: relative; display: inline-block; width: 46px; height: 26px; flex: none; }
  .switch input{ opacity: 0; width: 0; height: 0; }
  .slider{ position: absolute; cursor: pointer; inset: 0; background-color: var(--line-strong); transition: .3s; border-radius: 26px; }
  .slider:before{ position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: #fff; transition: .3s; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,.2); }
  .switch input:checked + .slider{ background-color: var(--brand-gold); }
  .switch input:checked + .slider:before{ transform: translateX(20px); }
</style>
@endpush

@section('content')
  <div class="settings-grid">
    
    <!-- Settings Navigation -->
    <aside class="settings-nav">
      <a href="{{ route('portal.admin.settings') }}" class="on">General</a>
      <a href="{{ route('portal.admin.settings.academic') }}">Academic Session</a>
      <a href="{{ route('portal.admin.settings.roles') }}">Roles & Permissions</a>
      <a href="#">Email & SMS</a>
      <a href="#">Payment Gateways</a>
      <a href="{{ route('portal.admin.settings.system') }}">Backup & Restore</a>
    </aside>

    <!-- Settings Form -->
    <div class="settings-content">
      <h2>General Settings</h2>
      
      <form action="{{ route('portal.admin.settings.update') }}" method="POST">
        @csrf
        
        <div class="form-row">
          <label>School Name</label>
          <input type="text" name="school_name" value="{{ \App\Models\Setting::get('school_name', 'God\'s Wisdom International Secondary School') }}">
        </div>

        <div class="form-row">
          <label>School Email</label>
          <input type="email" name="school_email" value="{{ \App\Models\Setting::get('school_email', 'info@gwiss.edu.ng') }}">
        </div>
        
        <div class="form-row">
          <label>Contact Phone</label>
          <input type="text" name="contact_phone" value="{{ \App\Models\Setting::get('contact_phone', '+234 000 000 0000') }}">
        </div>

        <div class="form-row">
          <label>Physical Address</label>
          <input type="text" name="physical_address" value="{{ \App\Models\Setting::get('physical_address', 'Behind UNIZIK Teaching Hospital, Ozubulu, Anambra') }}">
        </div>

        <h2 style="margin-top: 40px;">System Preferences</h2>
        
        <div class="toggle-row">
          <div>
            <b>Maintenance Mode</b>
            <span>Take the portal offline for scheduled maintenance.</span>
          </div>
          <label class="switch">
            <input type="checkbox" name="maintenance_mode" value="1" {{ \App\Models\Setting::get('maintenance_mode') === '1' ? 'checked' : '' }}>
            <span class="slider"></span>
          </label>
        </div>

        <div class="toggle-row">
          <div>
            <b>Allow Public Registration</b>
            <span>Let students, parents, and staff create accounts.</span>
          </div>
          <label class="switch">
            <input type="checkbox" name="public_registration" value="1" {{ \App\Models\Setting::get('public_registration', '1') === '1' ? 'checked' : '' }}>
            <span class="slider"></span>
          </label>
        </div>

        <div class="toggle-row">
          <div>
            <b>Email Notifications</b>
            <span>Send welcome and login alerts to users.</span>
          </div>
          <label class="switch">
            <input type="checkbox" name="email_notifications" value="1" {{ \App\Models\Setting::get('email_notifications', '1') === '1' ? 'checked' : '' }}>
            <span class="slider"></span>
          </label>
        </div>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--line); display: flex; gap: 12px;">
          <button type="submit" class="btn btn-gold">Save Changes</button>
        </div>

      </form>
    </div>
  </div>
@endsection