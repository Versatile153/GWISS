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

<style>
/* ===== USERS PAGE — RESPONSIVE DESIGN ===== */
.users-toolbar{
  display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
  gap: 14px; padding: 18px 22px; border-bottom: 1px solid var(--line); background: var(--bg-tint);
}
.users-toolbar .search-box{ flex: 1 1 260px; max-width: 380px; position: relative; display: flex; align-items: center; }
.users-toolbar .search-box svg{
  position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
  width: 16px; height: 16px; color: var(--muted); pointer-events: none; z-index: 1;
}
.users-toolbar .search-box input{
  width: 100%; padding: 10px 14px 10px 40px; border-radius: 10px;
  border: 1px solid var(--line); background: #fff; color: var(--ink);
  font-size: .9rem; line-height: 1.4; height: 42px;
  transition: border-color .2s, box-shadow .2s;
}
.users-toolbar .search-box input:focus{ outline: none; border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(201,162,39,.15); }
.users-toolbar .filters{ display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
.users-toolbar .filters select{
  padding: 10px 14px; height: 42px; border-radius: 10px;
  border: 1px solid var(--line); background: #fff; color: var(--ink);
  font-size: .85rem; cursor: pointer;
}
.users-toolbar .filters select:focus{ outline: none; border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(201,162,39,.15); }

/* TABLE */
.users-table-wrap{ overflow-x: auto; -webkit-overflow-scrolling: touch; }
.users-table{ width: 100%; border-collapse: collapse; text-align: left; min-width: 820px; }
.users-table thead th{
  padding: 16px 22px; font-size: .75rem; color: var(--muted);
  text-transform: uppercase; letter-spacing: .06em; font-weight: 700;
  background: var(--bg-tint); border-bottom: 1px solid var(--line); white-space: nowrap;
}
.users-table tbody tr{ border-bottom: 1px solid var(--line); transition: background .15s; }
.users-table tbody tr:hover{ background: rgba(201,162,39,.04); }
.users-table tbody td{ padding: 16px 22px; vertical-align: middle; }

/* USER CELL with photo */
.user-cell{ display: flex; align-items: center; gap: 12px; }
.user-avatar{
  width: 48px; height: 48px; border-radius: 50%;
  background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft));
  color: var(--brand-gold-light);
  display: grid; place-items: center;
  font-weight: 700; font-size: .95rem; flex-shrink: 0;
  box-shadow: 0 2px 8px -2px rgba(10,31,68,.25);
  overflow: hidden; position: relative;
}
.user-avatar img{ width: 100%; height: 100%; object-fit: cover; display: block; }
.user-avatar.has-photo{
  box-shadow: 0 0 0 2px #fff, 0 0 0 4px var(--brand-gold-soft, rgba(212,175,55,.4));
}
.user-info{ min-width: 0; }
.user-info b{ display: block; font-size: .95rem; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px; }
.user-info span{ display: block; font-size: .8rem; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px; }

/* BADGES */
.badge{
  display: inline-flex; align-items: center; gap: 6px;
  font-size: .75rem; font-weight: 700; text-transform: uppercase;
  letter-spacing: .05em; padding: 5px 12px; border-radius: 999px; white-space: nowrap;
}
.badge-role{ background: var(--bg-tint); color: var(--ink-soft); border: 1px solid var(--line); }
.badge-role.none{ background: #fffbeb; color: #92400e; border-color: #fde68a; }
.badge-status.active{ background:#ecfdf5; color:#065f46; }
.badge-status.pending{ background:#fffbeb; color:#92400e; }
.badge-status.suspended{ background:#fef2f2; color:#991b1b; }
.badge-status::before{ content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; display: inline-block; }

/* ACTIONS */
.user-actions{ display: flex; gap: 6px; justify-content: flex-end; flex-wrap: wrap; }
.btn-icon{
  display: inline-flex; align-items: center; justify-content: center; gap: 5px;
  padding: 7px 12px; border-radius: 8px;
  font-size: .78rem; font-weight: 600;
  border: 1px solid var(--line); background: #fff; color: var(--ink-soft);
  cursor: pointer; transition: background .15s, border-color .15s, color .15s, transform .1s;
  text-decoration: none; line-height: 1;
}
.btn-icon:hover{ background: var(--bg-tint); border-color: var(--brand-gold); color: var(--brand-navy); }
.btn-icon:active{ transform: scale(.97); }
.btn-icon.danger:hover{ background: #fef2f2; border-color: var(--brand-crimson); color: var(--brand-crimson); }
.btn-icon.view:hover{ background: #eff6ff; border-color: #2563eb; color: #1d4ed8; }

/* EMPTY */
.users-empty{ padding: 56px 22px; text-align: center; color: var(--muted); }
.users-empty svg{ width: 48px; height: 48px; color: var(--line); margin-bottom: 12px; }
.users-empty h4{ font-family: var(--font-head, serif); font-size: 1.1rem; color: var(--ink); margin-bottom: 4px; }
.users-empty p{ font-size: .88rem; }

/* "No matches" row shown by the filters */
#noMatches{ display: none; padding: 40px 22px; text-align: center; color: var(--muted); font-size: .9rem; }

/* PAGINATION */
.users-pagination{ padding: 16px 22px; border-top: 1px solid var(--line); display: flex; justify-content: center; }

/* ====================================================
   MOBILE CARD LAYOUT
   ==================================================== */
@media (max-width: 820px){
  .users-toolbar{ flex-direction: column; align-items: stretch; padding: 14px 16px; }
  .users-toolbar .search-box{ max-width: 100%; flex: 1 1 auto; }
  .users-toolbar .filters{ justify-content: stretch; }
  .users-toolbar .filters select{ flex: 1; }

  .users-table thead{ display: none; }
  .users-table{ min-width: 0; display: block; }
  .users-table tbody{ display: block; padding: 12px; background: var(--bg-tint); }
  .users-table tbody tr{
    display: block; background: #fff; border: 1px solid var(--line);
    border-radius: 14px; margin-bottom: 12px; padding: 16px;
    box-shadow: 0 2px 8px -4px rgba(10,31,68,.08);
    transition: box-shadow .2s, transform .2s;
  }
  .users-table tbody tr:last-child{ margin-bottom: 0; }
  .users-table tbody tr:hover{ background: #fff; box-shadow: 0 6px 18px -8px rgba(10,31,68,.18); transform: translateY(-1px); }
  .users-table tbody td{ display: block; padding: 0; border: none; }

  .user-cell{ padding-bottom: 14px; margin-bottom: 14px; border-bottom: 1px dashed var(--line); }
  .user-info b{ max-width: none; font-size: 1rem; }
  .user-info span{ max-width: none; }

  .card-meta{ display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px; }
  .card-meta .meta-item{ display: flex; flex-direction: column; gap: 4px; }
  .card-meta .meta-label{ font-size: .68rem; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); font-weight: 700; }
  .card-meta .meta-value{ font-size: .9rem; color: var(--ink); font-weight: 600; }

  .user-actions{ justify-content: stretch; gap: 8px; padding-top: 14px; border-top: 1px dashed var(--line); }
  .user-actions .btn-icon{ flex: 1; justify-content: center; padding: 11px 14px; font-size: .82rem; }
  .user-actions form{ flex: 1; display: flex; }
  .user-actions form .btn-icon{ width: 100%; }

  .desktop-only{ display: none !important; }
}

@media (min-width: 821px){
  .mobile-only{ display: none !important; }
  .card-meta{ display: none; }
}

@media (max-width: 1024px) and (min-width: 821px){
  .users-table thead th, .users-table tbody td{ padding: 14px 16px; }
  .user-info b, .user-info span{ max-width: 160px; }
}
</style>

<div class="card">
  {{-- Toolbar --}}
  <div class="users-toolbar">
    <div class="search-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
      <input type="text" id="userSearch" placeholder="Search users by name or email…" />
    </div>
    <div class="filters">
      <select id="roleFilter">
        <option value="">All Roles</option>
        <option value="admin">Admin</option>
        <option value="staff">Staff</option>
        <option value="student">Student</option>
        <option value="parent">Parent</option>
        <option value="none">No role</option>
      </select>
      <select id="statusFilter">
        <option value="">All Status</option>
        <option value="active">Active</option>
        <option value="pending">Pending</option>
        <option value="suspended">Suspended</option>
      </select>
    </div>
  </div>

  {{-- Table / Cards --}}
  <div class="users-table-wrap">
    <table class="users-table" id="usersTable">
      <thead>
        <tr>
          <th>User</th>
          <th>Role</th>
          <th>Status</th>
          <th>Joined</th>
          <th style="text-align:right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $user)
          @php
            // Safe against users that have no role (role_id empty or role deleted)
            $roleName  = $user->role?->name;
            $roleLabel = $user->role?->label ?? $roleName ?? 'No role';
            $isStaff   = $roleName === 'staff';
            $status    = $user->status ?: 'pending';
            $joined    = $user->created_at?->format('M d, Y') ?? '—';
            $isSelf    = $user->id === auth()->id();

            $staffPhoto = ($isStaff && $user->staff && $user->staff->profile_photo)
                ? asset('storage/' . ltrim($user->staff->profile_photo, '/'))
                : null;
          @endphp
          <tr data-name="{{ strtolower($user->name) }}"
              data-email="{{ strtolower($user->email) }}"
              data-role="{{ strtolower($roleName ?? 'none') }}"
              data-status="{{ strtolower($status) }}">

            {{-- USER CELL --}}
            <td>
              <div class="user-cell">
                <div class="user-avatar {{ $staffPhoto ? 'has-photo' : '' }}">
                  @if($staffPhoto)
                    <img src="{{ $staffPhoto }}" alt="{{ $user->name }}">
                  @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                  @endif
                </div>
                <div class="user-info">
                  <b>{{ $user->name }}</b>
                  <span>{{ $user->email }}</span>
                </div>
              </div>
            </td>

            {{-- DESKTOP COLUMNS --}}
            <td class="desktop-only">
              <span class="badge badge-role {{ $roleName ? '' : 'none' }}">{{ $roleLabel }}</span>
            </td>
            <td class="desktop-only">
              <span class="badge badge-status {{ $status }}">{{ ucfirst($status) }}</span>
            </td>
            <td class="desktop-only" style="font-size:.85rem; color:var(--muted);">
              {{ $joined }}
            </td>

            {{-- DESKTOP ACTIONS --}}
            <td class="desktop-only">
              <div class="user-actions">
                @if($isStaff)
                  <a href="{{ route('portal.admin.users.staff.show', $user) }}" class="btn-icon view" title="View staff profile">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    View
                  </a>
                @endif
                <a href="{{ route('portal.admin.users.edit', $user) }}" class="btn-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                  Edit
                </a>
                @unless($isSelf)
                  <form method="POST" action="{{ route('portal.admin.users.destroy', $user) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-icon danger">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                      Delete
                    </button>
                  </form>
                @endunless
              </div>
            </td>

            {{-- MOBILE CARD META + ACTIONS (hidden on desktop by CSS) --}}
            <td class="mobile-only">
              <div class="card-meta">
                <div class="meta-item">
                  <span class="meta-label">Role</span>
                  <span class="meta-value">{{ $roleLabel }}</span>
                </div>
                <div class="meta-item">
                  <span class="meta-label">Status</span>
                  <span class="badge badge-status {{ $status }}" style="align-self:flex-start;">{{ ucfirst($status) }}</span>
                </div>
                <div class="meta-item">
                  <span class="meta-label">Joined</span>
                  <span class="meta-value">{{ $joined }}</span>
                </div>
              </div>
              <div class="user-actions">
                @if($isStaff)
                  <a href="{{ route('portal.admin.users.staff.show', $user) }}" class="btn-icon view">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    View
                  </a>
                @endif
                <a href="{{ route('portal.admin.users.edit', $user) }}" class="btn-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                  Edit
                </a>
                @unless($isSelf)
                  <form method="POST" action="{{ route('portal.admin.users.destroy', $user) }}" onsubmit="return confirm('Are you sure you want to delete this user?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-icon danger">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                      Delete
                    </button>
                  </form>
                @endunless
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="users-empty">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
              <h4>No users yet</h4>
              <p>Create your first user to get started.</p>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
    <div id="noMatches">No users on this page match your search or filters.</div>
  </div>

  @if($users->hasPages())
    <div class="users-pagination">
      {{ $users->links() }}
    </div>
  @endif
</div>

<script>
(function(){
  const searchInput  = document.getElementById('userSearch');
  const roleFilter   = document.getElementById('roleFilter');
  const statusFilter = document.getElementById('statusFilter');
  const noMatches    = document.getElementById('noMatches');
  const rows = document.querySelectorAll('#usersTable tbody tr[data-name]');

  function applyFilters(){
    const q      = (searchInput.value || '').toLowerCase().trim();
    const role   = roleFilter.value;
    const status = statusFilter.value;
    let visible  = 0;

    rows.forEach(row => {
      const name  = row.dataset.name  || '';
      const email = row.dataset.email || '';
      const r     = row.dataset.role  || '';
      const s     = row.dataset.status || '';

      const show = (!q || name.includes(q) || email.includes(q))
                && (!role || r === role)
                && (!status || s === status);

      row.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    if (noMatches) noMatches.style.display = (rows.length && !visible) ? 'block' : 'none';
  }

  if(searchInput)  searchInput.addEventListener('input', applyFilters);
  if(roleFilter)   roleFilter.addEventListener('change', applyFilters);
  if(statusFilter) statusFilter.addEventListener('change', applyFilters);
})();
</script>
@endsection