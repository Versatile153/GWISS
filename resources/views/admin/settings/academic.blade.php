@extends('layouts.admin')
@section('title', 'Academic Session')
@section('role_name', 'Admin Portal')
@section('page_title', 'Academic Session')
@section('page_sub', 'Manage the current school session, term, and calendar dates.')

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
  .form-row{ margin-bottom: 20px; }
  .form-row label{ display: block; font-size: .85rem; font-weight: 600; color: var(--ink); margin-bottom: 8px; }
  .form-row input, .form-row select{ width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid var(--line); background: var(--bg-tint); color: var(--ink); font-family: inherit; font-size: .95rem; outline: none; }
  .form-row input:focus, .form-row select:focus{ border-color: var(--brand-gold); }
</style>
@endpush

@section('content')
  <div class="settings-grid">
    <aside class="settings-nav">
      <a href="{{ route('portal.admin.settings') }}">General</a>
      <a href="{{ route('portal.admin.settings.academic') }}" class="on">Academic Session</a>
      <a href="{{ route('portal.admin.settings.roles') }}">Roles & Permissions</a>
      <a href="#">Email & SMS</a>
      <a href="#">Payment Gateways</a>
      <a href="{{ route('portal.admin.settings.system') }}">Backup & Restore</a>
    </aside>

    <div class="settings-content">
      <h2>Academic Session Settings</h2>
      
      <form action="{{ route('portal.admin.settings.academic.update') }}" method="POST">
        @csrf
        
        <div class="form-row">
          <label>Current Session</label>
          <input type="text" name="current_session" value="{{ \App\Models\Setting::get('current_session', '2026/2027') }}">
        </div>

        <div class="form-row">
          <label>Current Term</label>
          <select name="current_term">
            <option value="First Term" {{ \App\Models\Setting::get('current_term') === 'First Term' ? 'selected' : '' }}>First Term</option>
            <option value="Second Term" {{ \App\Models\Setting::get('current_term') === 'Second Term' ? 'selected' : '' }}>Second Term</option>
            <option value="Third Term" {{ \App\Models\Setting::get('current_term') === 'Third Term' ? 'selected' : '' }}>Third Term</option>
          </select>
        </div>
        
        <div class="form-row">
          <label>Term Start Date</label>
          <input type="date" name="term_start" value="{{ \App\Models\Setting::get('term_start', date('Y-m-d')) }}">
        </div>

        <div class="form-row">
          <label>Term End Date</label>
          <input type="date" name="term_end" value="{{ \App\Models\Setting::get('term_end', date('Y-m-d')) }}">
        </div>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--line);">
          <button type="submit" class="btn btn-gold">Save Academic Settings</button>
        </div>
      </form>
    </div>
  </div>
@endsection