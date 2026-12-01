@extends('layouts.admin')

@section('title', 'System Notifications')
@section('role_name', 'Admin Portal')
@section('page_title', 'System Notifications')
@section('page_sub', 'Recent activity and alerts across the portal.')

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.students') }}"><svg class="i"><use href="#i-users"/></svg> Students</a>
  <a href="{{ route('portal.admin.academics') }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.finance') }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}" class="on"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  /* Layout Grid */
  .settings-grid { display: grid; grid-template-columns: 240px 1fr; gap: 24px; align-items: flex-start; }
  @media (max-width: 900px) { .settings-grid { grid-template-columns: 1fr; } }

  /* Sidebar Nav */
  .settings-nav { background: var(--card); border: 1px solid var(--line); border-radius: var(--r); overflow: hidden; display: flex; flex-direction: column; }
  .settings-nav a { display: flex; align-items: center; gap: 12px; padding: 14px 20px; color: var(--ink-soft); font-size: .9rem; font-weight: 600; border-left: 3px solid transparent; transition: all .2s; text-decoration: none; }
  .settings-nav a:hover { background: var(--bg-tint); color: var(--brand-gold-deep); }
  .settings-nav a.on { background: var(--bg-tint); color: var(--brand-navy); border-left-color: var(--brand-gold); }

  @media (max-width: 900px) {
    .settings-nav { flex-direction: row; overflow-x: auto; border-radius: 10px; padding: 4px; }
    .settings-nav a { padding: 10px 16px; border-left: 0; border-bottom: 3px solid transparent; white-space: nowrap; border-radius: 6px; }
    .settings-nav a.on { border-bottom-color: var(--brand-gold); background: var(--card); }
  }

  /* Content Area */
  .settings-content { background: var(--card); border: 1px solid var(--line); border-radius: var(--r); padding: clamp(16px, 3vw, 30px); }

  /* Notification Items */
  .notif-list { display: flex; flex-direction: column; }
  .notif-item { 
    display: flex; gap: 16px; padding: 20px 0; border-bottom: 1px solid var(--line); 
    align-items: flex-start; transition: background 0.2s; flex-wrap: wrap;
  }
  .notif-item:hover { background: rgba(248, 250, 252, 0.6); margin: 0 -20px; padding-left: 20px; padding-right: 20px; border-radius: 8px; }
  .notif-item:last-child { border-bottom: 0; }

  /* Colored Icons */
  .notif-icon { 
    width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; flex-shrink: 0; 
    box-shadow: 0 4px 12px -4px rgba(0,0,0,0.1);
  }
  .notif-icon svg { width: 20px; height: 20px; }
  
  .bg-navy { background: linear-gradient(135deg, #0A1F44, #102a5c); color: #fff; }
  .bg-gold { background: linear-gradient(135deg, #E8C766, #C9A227); color: #0A1F44; }
  .bg-crimson { background: linear-gradient(135deg, #8B1E2D, #6E0F22); color: #fff; }

  /* Text Content */
  .notif-body { flex: 1 1 200px; min-width: 0; }
  .notif-body b { display: block; font-size: 0.95rem; color: var(--ink); margin-bottom: 4px; font-weight: 600; }
  .notif-body p { font-size: 0.85rem; color: var(--muted); margin: 0; line-height: 1.4; }
  
  /* Time Badge */
  .notif-time { 
    font-size: 0.75rem; color: var(--muted); font-weight: 600; white-space: nowrap; 
    margin-left: auto; padding: 4px 10px; border-radius: 99px; background: var(--bg-tint); margin-top: 4px;
  }

  /* Empty State */
  .empty-state { text-align: center; padding: 60px 20px; }
  .empty-state svg { width: 64px; height: 64px; color: var(--line-strong); margin-bottom: 16px; opacity: 0.5; }
  .empty-state h3 { font-family: var(--head); font-size: 1.3rem; color: var(--ink); margin-bottom: 6px; }
  .empty-state p { font-size: .9rem; color: var(--muted); }

  /* Mobile Adjustments */
  @media (max-width: 600px) {
    .notif-item { flex-direction: column; gap: 10px; }
    .notif-time { margin-left: 0; align-self: flex-start; }
    .notif-item:hover { margin: 0; padding-left: 0; padding-right: 0; background: transparent; }
  }
</style>
@endpush

@section('content')
  <div class="settings-grid">
    <!-- Sidebar Navigation -->
    <aside class="settings-nav">
      <a href="{{ route('portal.admin.announcements') }}">Announcements</a>
      <a href="{{ route('portal.admin.messages') }}">Messages</a>
      <a href="{{ route('portal.admin.notifications') }}" class="on">Notifications</a>
    </aside>

    <!-- Content Panel -->
    <div class="settings-content">
      @if($notifications->isNotEmpty())
        <div class="notif-list">
          @foreach($notifications as $notif)
            <div class="notif-item">
              <!-- Icon -->
              <div class="notif-icon {{ $notif['color'] }}">
                <svg class="i"><use href="#{{ $notif['icon'] }}"/></svg>
              </div>
              
              <!-- Message -->
              <div class="notif-body">
                <b>{{ $notif['title'] }}</b>
                <p>{{ $notif['desc'] }}</p>
              </div>
              
              <!-- Timestamp -->
              <div class="notif-time">
                {{ $notif['time']->diffForHumans() }}
              </div>
            </div>
          @endforeach
        </div>
      @else
        <!-- Empty State -->
        <div class="empty-state">
          <svg class="i" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
          </svg>
          <h3>All caught up!</h3>
          <p>There are no new system notifications at this time.</p>
        </div>
      @endif
    </div>
  </div>
@endsection