@extends('layouts.admin')

@section('title', 'Backup & Restore')
@section('role_name', 'Admin Portal')
@section('page_title', 'System Maintenance')
@section('page_sub', 'Manage database backups, cache, and system diagnostics.')

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.students') }}"><svg class="i"><use href="#i-users"/></svg> Students</a>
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
  .settings-nav a.danger{ color: var(--brand-crimson); }
  .settings-nav a.danger.on{ border-left-color: var(--brand-crimson); color: var(--brand-crimson); }
  
  .settings-content{ background: var(--card); border: 1px solid var(--line); border-radius: var(--r); padding: 30px; }
  .settings-content h2{ font-family: var(--head); font-size: 1.5rem; color: var(--ink); margin-bottom: 24px; border-bottom: 1px solid var(--line); padding-bottom: 16px; }
  
  .action-box{ background: var(--bg-tint); border: 1px solid var(--line); border-radius: 12px; padding: 20px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
  .action-box h3{ font-size: 1rem; font-weight: 600; color: var(--ink); margin-bottom: 4px; }
  .action-box p{ font-size: .85rem; color: var(--muted); max-width: 500px; }
  
  .sys-info-grid{ display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
  .sys-info-item{ background: var(--bg-tint); border-radius: 10px; padding: 16px; border: 1px solid var(--line); }
  .sys-info-item span{ display: block; font-size: .7rem; text-transform: uppercase; color: var(--muted); font-weight: 700; letter-spacing: .05em; margin-bottom: 4px; }
  .sys-info-item b{ display: block; font-size: 1.1rem; color: var(--ink); font-family: var(--head); }
  
  .alert-box{ padding: 14px 16px; border-radius: 10px; font-size: .9rem; margin-bottom: 20px; display: flex; gap: 10px; align-items: flex-start; }
  .alert-box.ok{ background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
  .alert-box.err{ background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
</style>
@endpush

@section('content')
  <div class="settings-grid">
    
    <!-- Sidebar Nav -->
    <aside class="settings-nav">
      <a href="{{ route('portal.admin.settings') }}">General</a>
      <a href="{{ route('portal.admin.settings.academic') }}">Academic Session</a>
      <a href="{{ route('portal.admin.settings.roles') }}">Roles & Permissions</a>
      <a href="#">Email & SMS</a>
      <a href="#">Payment Gateways</a>
      <a href="{{ route('portal.admin.settings.system') }}" class="on">Backup & Restore</a>
    </aside>

    <!-- Content -->
    <div class="settings-content">
      <h2>System Maintenance</h2>

      {{-- Feedback alerts --}}
      @if(session('status'))
        <div class="alert-box ok">✅ {{ session('status') }}</div>
      @endif
      @if($errors->any())
        <div class="alert-box err">⚠️ {{ $errors->first() }}</div>
      @endif

      <!-- System Diagnostics -->
      <h3 style="font-family:var(--head); font-size:1.1rem; color:var(--ink); margin-bottom:12px;">System Diagnostics</h3>
      <div class="sys-info-grid">
        <div class="sys-info-item">
          <span>Laravel Version</span>
          <b>{{ app()->version() }}</b>
        </div>
        <div class="sys-info-item">
          <span>PHP Version</span>
          <b>{{ phpversion() }}</b>
        </div>
        <div class="sys-info-item">
          <span>Environment</span>
          <b style="text-transform:capitalize;">{{ app()->environment() }}</b>
        </div>
        <div class="sys-info-item">
          <span>Database</span>
          <b>{{ env('DB_DATABASE', 'Unknown') }}</b>
        </div>
      </div>

      <!-- System Actions -->
      <h3 style="font-family:var(--head); font-size:1.1rem; color:var(--ink); margin-top:32px; margin-bottom:12px;">System Actions</h3>
      
      <!-- Clear Cache -->
      <div class="action-box">
        <div>
          <h3>Clear Application Cache</h3>
          <p>Clears routes, views, config, and application cache. Useful after updating code or settings.</p>
        </div>
        <form action="{{ route('portal.admin.settings.clear-cache') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-ghost">
            <svg class="i" style="width:16px;height:16px;margin-right:4px;"><use href="#i-check"/></svg> Clear Cache
          </button>
        </form>
      </div>

      <!-- Backup Database -->
      <div class="action-box">
        <div>
          <h3>Backup Database</h3>
          <p>Download a full SQL dump of your database as a <code>.sql</code> file. Store this securely.</p>
        </div>
        <a href="{{ route('portal.admin.settings.backup') }}" class="btn btn-gold">
          <svg class="i" style="width:16px;height:16px;margin-right:4px;"><use href="#i-arrow"/></svg> Download Backup
        </a>
      </div>

      <!-- Maintenance Mode -->
      <div class="action-box">
        <div>
          <h3>Maintenance Mode</h3>
          <p>
            @if(app()->isDownForMaintenance())
              <strong style="color:#991b1b;">Currently OFFLINE.</strong> Visitors see a maintenance page. You can bypass via <code>/gwiss-admin-access</code>.
            @else
              <strong style="color:#065f46;">Currently LIVE.</strong> Enabling this will take the portal offline for scheduled maintenance.
            @endif
          </p>
        </div>
        <form action="{{ route('portal.admin.settings.maintenance') }}" method="POST">
          @csrf
          <button type="submit" class="btn {{ app()->isDownForMaintenance() ? 'btn-gold' : 'btn-ghost' }}">
            <svg class="i" style="width:16px;height:16px;margin-right:4px;"><use href="#i-edit"/></svg>
            {{ app()->isDownForMaintenance() ? 'Bring Site Online' : 'Enable Maintenance' }}
          </button>
        </form>
      </div>

      <!-- Danger Zone -->
      <h3 style="font-family:var(--head); font-size:1.1rem; color:var(--brand-crimson); margin-top:32px; margin-bottom:12px;">Danger Zone</h3>
      <div class="action-box" style="border-color:#fecaca; background:#fef2f2;">
        <div>
          <h3 style="color:#991b1b;">View Laravel Logs</h3>
          <p>Inspect the latest error logs from <code>storage/logs/laravel.log</code>.</p>
        </div>
        <a href="#" class="btn btn-ghost" onclick="alert('Log viewer coming soon.'); return false;" style="color:var(--brand-crimson);">View Logs</a>
      </div>

    </div>
  </div>
@endsection