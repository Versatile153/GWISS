@extends('layouts.admin')

@section('title', 'Messages')
@section('role_name', 'Admin Portal')
@section('page_title', 'Messages')
@section('page_sub', 'View and reply to direct messages from parents and staff.')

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
  .settings-grid{ display: grid; grid-template-columns: 240px 1fr; gap: 24px; align-items: flex-start;}
  @media (max-width: 900px){ .settings-grid{ grid-template-columns: 1fr; } }
  .settings-nav{ background: var(--card); border: 1px solid var(--line); border-radius: var(--r); overflow: hidden; }
  .settings-nav a{ display: flex; align-items: center; gap: 12px; padding: 14px 20px; color: var(--ink-soft); font-size: .9rem; font-weight: 600; border-left: 3px solid transparent; transition: all .2s; }
  .settings-nav a:hover{ background: var(--bg-tint); color: var(--brand-gold-deep); }
  .settings-nav a.on{ background: var(--bg-tint); color: var(--brand-navy); border-left-color: var(--brand-gold); }
  .settings-content{ background: var(--card); border: 1px solid var(--line); border-radius: var(--r); padding: 30px; }
  .empty-state{ text-align: center; padding: 60px 20px; }
  .empty-state svg{ width: 64px; height: 64px; color: var(--line-strong); margin-bottom: 16px; }
  .empty-state h3{ font-family: var(--head); font-size: 1.3rem; color: var(--ink); margin-bottom: 6px; }
  .empty-state p{ font-size: .9rem; color: var(--muted); }
</style>
@endpush

@section('content')
  <div class="settings-grid">
    <aside class="settings-nav">
      <a href="{{ route('portal.admin.announcements') }}">Announcements</a>
      <a href="{{ route('portal.admin.messages') }}" class="on">Messages</a>
      <a href="{{ route('portal.admin.notifications') }}">Notifications</a>
    </aside>

    <div class="settings-content">
      <div class="empty-state">
        <svg class="i" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <h3>Inbox is empty</h3>
        <p>Direct messages from parents, students, and staff will appear here.</p>
      </div>
    </div>
  </div>
@endsection