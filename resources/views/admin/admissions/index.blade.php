@extends('layouts.admin')

@section('title', 'Admission Applications')
@section('role_name', 'Admin Portal')
@section('page_title', 'Admission Applications')
@section('page_sub', 'Review incoming applications, schedule exams, and extend offers.')

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.students') }}"><svg class="i"><use href="#i-users"/></svg> Students</a>
  <a href="{{ route('portal.admin.admissions') }}" class="on"><svg class="i"><use href="#i-clipboard"/></svg> Admissions</a>
  <a href="{{ route('portal.admin.academics') }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.finance') }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
  .stat-box { background: var(--card); border: 1px solid var(--line); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px; box-shadow: 0 2px 8px rgba(10, 31, 68, 0.04); }
  .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: grid; place-items: center; flex-shrink: 0; }
  .stat-icon svg { width: 22px; height: 22px; }
  .stat-details b { display: block; font-family: var(--head); font-size: 1.6rem; color: var(--ink); line-height: 1; margin-bottom: 4px; }
  .stat-details span { font-size: 0.75rem; color: var(--muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
  
  .bg-navy { background: rgba(10,31,68,.08); color: var(--brand-navy); }
  .bg-gold { background: rgba(212,175,55,.15); color: var(--brand-gold-deep); }
  .bg-emerald { background: #ecfdf5; color: #065f46; }
  .bg-sky { background: #eff6ff; color: #1d4ed8; }

  .toolbar { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
  .search-box { flex: 1; min-width: 250px; position: relative; }
  .search-box svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--muted); width: 16px; height: 16px; }
  .search-box input { width: 100%; padding: 10px 14px 10px 42px; border-radius: 10px; border: 1px solid var(--line); background: var(--card); font-family: inherit; font-size: .9rem; outline: none; }
  .search-box input:focus { border-color: var(--brand-gold); }
  .toolbar select { padding: 10px 14px; border-radius: 10px; border: 1px solid var(--line); background: var(--card); font-family: inherit; font-size: .85rem; outline: none; }

  .data-table{ width:100%; border-collapse:collapse; text-align:left; }
  .data-table thead tr{ background:var(--bg-tint); border-bottom:1px solid var(--line); }
  .data-table th{ padding:14px 20px; font-size:.75rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; white-space:nowrap; }
  .data-table tbody tr{ border-bottom:1px solid var(--line); transition:background .2s; }
  .data-table tbody tr:hover{ background:var(--bg-tint); }
  .data-table td{ padding:16px 20px; vertical-align:middle; }

  .badge{ display:inline-flex; align-items:center; padding:4px 10px; border-radius:6px; font-size:.75rem; font-weight:700; letter-spacing:.02em; white-space:nowrap; }
  .badge-submitted { background:#fffbeb; color:#92400e; }
  .badge-under_review { background:#eff6ff; color:#1d4ed8; }
  .badge-exam_scheduled { background:#f5f3ff; color:#5b21b6; }
  .badge-exam_completed { background:#faf5ff; color:#6b21a8; }
  .badge-offered { background:#ecfdf5; color:#065f46; }
  .badge-accepted { background:#ecfdf5; color:#065f46; }
  .badge-enrolled { background:#065f46; color:#fff; }
  .badge-rejected { background:#fef2f2; color:#991b1b; }
  .badge-draft { background:#f3f4f6; color:#4b5563; }
  .badge-withdrawn { background:#f3f4f6; color:#6b7280; }

  .action-btns{ display:flex; justify-content:flex-end; gap:6px; }
  .btn-icon{ width:34px; height:34px; border-radius:8px; display:grid; place-items:center; color:var(--muted); border:1px solid var(--line); background:var(--card); transition:all .2s; cursor:pointer; }
  .btn-icon:hover{ transform:translateY(-1px); box-shadow:0 2px 6px rgba(10,31,68,.08); }
  .btn-icon svg { width: 18px !important; height: 18px !important; display: block; stroke: currentColor; fill: none; }
  .btn-icon.view:hover { background: #fffbeb; color: var(--brand-gold-deep); border-color: #fde68a; }
  .btn-icon.danger:hover { background: #fef2f2; color: var(--brand-crimson); border-color: #fecaca; }
</style>
@endpush

@section('content')

  @if(session('status'))
    <div class="card" style="margin-bottom:20px; padding:16px; background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; border-radius:10px; font-weight:600;">
      ✅ {{ session('status') }}
    </div>
  @endif

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-box">
      <div class="stat-icon bg-navy"><svg class="i"><use href="#i-clipboard"/></svg></div>
      <div class="stat-details"><b>{{ $stats['total'] }}</b><span>Total Applications</span></div>
    </div>
    <div class="stat-box">
      <div class="stat-icon bg-gold"><svg class="i"><use href="#i-clock"/></svg></div>
      <div class="stat-details"><b>{{ $stats['pending'] }}</b><span>Pending Review</span></div>
    </div>
    <div class="stat-box">
      <div class="stat-icon bg-sky"><svg class="i"><use href="#i-users"/></svg></div>
      <div class="stat-details"><b>{{ $stats['under_review'] }}</b><span>Under Review</span></div>
    </div>
    <div class="stat-box">
      <div class="stat-icon bg-emerald"><svg class="i"><use href="#i-check"/></svg></div>
      <div class="stat-details"><b>{{ $stats['enrolled'] }}</b><span>Enrolled</span></div>
    </div>
  </div>

  <!-- Toolbar -->
  <form method="GET" class="toolbar">
    <div class="search-box">
      <svg class="i"><use href="#i-search"/></svg>
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by reference, name, or email...">
    </div>
    <select name="status" onchange="this.form.submit()">
      <option value="">All Statuses</option>
      @foreach(['submitted', 'under_review', 'exam_scheduled', 'exam_completed', 'offered', 'accepted', 'enrolled', 'rejected'] as $s)
        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $s)) }}</option>
      @endforeach
    </select>
  </form>

  <!-- Table -->
  <div class="card" style="box-shadow: 0 4px 12px rgba(10,31,68,.03);">
    <div style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
      <table class="data-table">
        <thead>
          <tr>
            <th>Reference</th>
            <th>Student</th>
            <th>Parent / Guardian</th>
            <th>Class</th>
            <th>Status</th>
            <th>Submitted</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($applications as $application)
            <tr>
              <td>
                <span style="font-size:.85rem; font-weight:700; font-family:monospace; color:var(--brand-gold-deep);">
                  {{ $application->reference }}
                </span>
              </td>
              <td>
                <div style="display:flex; align-items:center; gap:12px;">
                  <div style="width:36px; height:36px; border-radius:50%; background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft)); color:var(--brand-gold-light); display:grid; place-items:center; font-weight:700; font-size:.8rem;">
                    {{ strtoupper(substr($application->student_first_name, 0, 1)) }}
                  </div>
                  <div>
                    <b style="display:block; font-size:.9rem; color:var(--ink);">{{ $application->student_full_name }}</b>
                    <span style="font-size:.75rem; color:var(--muted);">{{ $application->student_gender }} · {{ $application->student_age }} yrs</span>
                  </div>
                </div>
              </td>
              <td>
                <b style="display:block; font-size:.85rem; color:var(--ink);">{{ $application->parent_full_name }}</b>
                <span style="font-size:.75rem; color:var(--muted);">{{ $application->parent_email }}</span>
              </td>
              <td><span class="badge" style="background:var(--bg-tint); color:var(--ink);">{{ $application->class_label }}</span></td>
              <td><span class="badge badge-{{ $application->status }}">{{ $application->status_label }}</span></td>
              <td style="font-size:.8rem; color:var(--muted);">{{ $application->created_at->format('M d, Y') }}</td>
              <td>
                <div class="action-btns">
                  <a href="{{ route('portal.admin.admissions.show', $application) }}" class="btn-icon view" title="View Application">
                    <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke-width="2"/></svg>
                  </a>
                  <form method="POST" action="{{ route('portal.admin.admissions.destroy', $application) }}" onsubmit="return confirm('Archive this application?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-icon danger" title="Archive">
                      <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6" stroke-width="2"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" stroke-width="2"/></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="padding:60px; text-align:center; color:var(--muted);">No applications found matching your filters.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($applications->hasPages())
      <div style="padding:16px 22px; border-top:1px solid var(--line);">{{ $applications->links() }}</div>
    @endif
  </div>
@endsection