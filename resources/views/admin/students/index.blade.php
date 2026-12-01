@extends('layouts.admin')

@section('title', 'Students Directory')
@section('role_name', 'Admin Portal')
@section('page_title', 'Students Directory')
@section('page_sub', 'View, search, and manage all registered students in the school.')

@section('page_actions')
  <a href="{{ route('portal.admin.students.import') }}" class="btn btn-ghost" style="margin-right:8px;">
    <svg class="i" style="width:18px;height:18px;margin-right:4px;"><use href="#i-file"/></svg> Bulk Assign via Excel
  </a>
  <a href="{{ route('portal.admin.users.create') }}" class="btn btn-gold">
    <svg class="i" style="width:18px;height:18px;margin-right:4px;"><use href="#i-plus"/></svg> Add New Student
  </a>
@endsection

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.students') }}" class="on"><svg class="i"><use href="#i-users"/></svg> Students</a>
  <a href="{{ route('portal.admin.academics') }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.finance') }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  .sd { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
  .sd *, .sd *::before, .sd *::after { box-sizing: border-box; }
  .sd .btn-sm { height: 38px; padding: 0 14px; font-size: .82rem; }
  .ico { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex: none; }

  .panel { background: var(--card); border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 2px 8px rgba(10,31,68,.04); }

  /* ---------- Stats ---------- */
  .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); }
  .stat { display: flex; align-items: center; gap: 12px; padding: 16px 18px; min-width: 0; }
  .stat + .stat { border-left: 1px solid var(--line); }
  .stat-icon { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; flex: none; }
  .stat-icon svg { width: 20px; height: 20px; }
  .stat b { display: block; font-family: var(--head); font-size: 1.4rem; line-height: 1.1; color: var(--ink); }
  .stat span { display: block; font-size: .75rem; color: var(--muted); font-weight: 600; }
  .bg-navy { background: rgba(10,31,68,.08); color: var(--brand-navy); }
  .bg-gold { background: rgba(212,175,55,.15); color: var(--brand-gold-deep); }
  .bg-steel { background: #f1f5f9; color: #475569; }
  .bg-crimson { background: rgba(155,32,51,.08); color: var(--brand-crimson); }

  /* ---------- Generated panels (logins + cards) ---------- */
  .creds { border: 2px solid var(--brand-gold); overflow: hidden; }
  .creds.cards { border-color: #7e22ce; }
  .creds-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 16px 18px; background: rgba(212,175,55,.12); }
  .creds.cards .creds-head { background: rgba(126,34,206,.08); }
  .creds-head h2 { margin: 0; font-family: var(--head); font-size: 1.1rem; color: var(--ink); }
  .creds-head p { margin: 4px 0 0; font-size: .82rem; color: #78350f; }
  .creds.cards .creds-head p { color: #6b21a8; }
  .creds-actions { display: flex; gap: 8px; flex-wrap: wrap; }
  .creds-scroll { max-height: 420px; overflow: auto; }
  .creds table { width: 100%; border-collapse: collapse; font-size: .86rem; color: var(--ink); }
  .creds th, .creds td { padding: 11px 18px; text-align: left; border-top: 1px solid var(--line); }
  .creds th { position: sticky; top: 0; background: var(--bg-tint); font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; color: var(--muted); }
  .pw { font-family: Consolas, "Courier New", monospace; font-size: 1rem; font-weight: 700; letter-spacing: .04em; white-space: nowrap; }
  .mail { overflow-wrap: anywhere; }

  /* ---------- Class access ---------- */
  .class-access { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 14px 18px; }
  .class-access b { display: block; font-family: var(--head); font-size: .95rem; color: var(--ink); }
  .class-access small { display: block; font-size: .76rem; color: var(--muted); }
  .ca-controls { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
  .sd select, .sd .search input { height: 40px; border-radius: 10px; border: 1px solid var(--line); background: var(--card); color: var(--ink); font-family: inherit; font-size: .85rem; outline: none; }
  .sd select { padding: 0 12px; cursor: pointer; }
  .sd select:focus, .sd .search input:focus { border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(212,175,55,.15); }

  .access-error { padding: 12px 16px; border-radius: 12px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: .88rem; }

  /* ---------- Toolbar ---------- */
  .toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; padding: 14px 18px; border-bottom: 1px solid var(--line); }
  .search { position: relative; flex: 1 1 240px; }
  .search .ico { position: absolute; left: 13px; top: 12px; width: 16px; height: 16px; color: var(--muted); pointer-events: none; }
  .sd .search input { width: 100%; padding: 0 12px 0 38px; }
  .check-all { display: inline-flex; align-items: center; gap: 8px; height: 40px; font-size: .84rem; font-weight: 600; color: var(--ink); cursor: pointer; user-select: none; }
  .sd input[type="checkbox"] { width: 17px; height: 17px; margin: 0; accent-color: var(--brand-gold); cursor: pointer; }

  /* ---------- Table ---------- */
  .data-table { width: 100%; border-collapse: collapse; text-align: left; }
  .data-table th { padding: 12px 18px; background: var(--bg-tint); font-size: .72rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; white-space: nowrap; }
  .data-table td { padding: 13px 18px; border-top: 1px solid var(--line); vertical-align: middle; font-size: .85rem; color: var(--ink); }
  .data-table tbody tr:hover { background: var(--bg-tint); }
  .data-table tbody tr.is-selected { background: rgba(212,175,55,.1); }
  .who { display: flex; align-items: center; gap: 12px; min-width: 0; }
  .check-slot { width: 17px; flex: none; display: flex; }
  .avatar { width: 40px; height: 40px; border-radius: 50%; flex: none; display: grid; place-items: center; font-family: var(--head); font-weight: 700; font-size: .85rem; color: var(--brand-gold-light); background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft)); }
  .who > div:last-child { min-width: 0; }
  .main-line { display: block; font-weight: 600; overflow-wrap: anywhere; }
  .sub-line { display: block; margin-top: 2px; font-size: .76rem; color: var(--muted); overflow-wrap: anywhere; }
  .mono { font-family: monospace; }

  .badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 6px; font-size: .72rem; font-weight: 700; white-space: nowrap; }
  .badge-class { background: rgba(10,31,68,.06); color: var(--brand-navy); border: 1px solid rgba(10,31,68,.1); }
  .badge-active { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
  .badge-pending { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
  .badge-suspended { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

  .actions { display: flex; justify-content: flex-end; gap: 6px; flex-wrap: wrap; }
  .actions form { display: flex; margin: 0; }
  .btn-icon { width: 34px; height: 34px; padding: 0; border-radius: 8px; display: grid; place-items: center; color: var(--muted); border: 1px solid var(--line); background: var(--card); cursor: pointer; text-decoration: none; transition: background .15s, color .15s; }
  .btn-icon.view:hover { background: #fffbeb; color: var(--brand-gold-deep); }
  .btn-icon.edit:hover { background: #eff6ff; color: #1d4ed8; }
  .btn-icon.key:hover { background: #ecfdf5; color: #065f46; }
  .btn-icon.card:hover { background: #fdf4ff; color: #7e22ce; }
  .btn-icon.power:hover { background: #fff7ed; color: #9a3412; }
  .btn-icon.danger:hover { background: #fef2f2; color: var(--brand-crimson); }

  .empty { padding: 48px 20px; text-align: center; color: var(--muted); font-size: .9rem; }
  .empty h3 { margin: 0 0 4px; font-family: var(--head); font-size: 1.15rem; color: var(--ink); }

  .pager { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 14px 18px; border-top: 1px solid var(--line); font-size: .82rem; color: var(--muted); }
  .pager div { display: flex; align-items: center; gap: 10px; }
  .pager .off { opacity: .45; pointer-events: none; }

  /* ---------- Selection bar ---------- */
  .sel-bar { display: none; position: sticky; bottom: 12px; z-index: 5; align-items: center; gap: 10px; flex-wrap: wrap; padding: 12px 18px; border-radius: 14px; background: #fff8e1; border: 1px solid var(--brand-gold); box-shadow: 0 8px 24px rgba(10,31,68,.18); font-size: .88rem; color: #1f2937; }
  .sel-bar span { margin-right: auto; }

  /* ---------- Small screens ---------- */
  @media (max-width: 900px) {
    .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .stat:nth-child(3) { border-left: 0; }
    .stat:nth-child(n+3) { border-top: 1px solid var(--line); }

    .data-table, .data-table tbody, .data-table td { display: block; }
    .data-table thead { display: none; }
    .data-table tbody tr { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; padding: 16px; border-top: 1px solid var(--line); }
    .data-table td { padding: 0; border: 0; min-width: 0; }
    .data-table td.c-student, .data-table td.c-actions, .data-table td.c-empty { grid-column: 1 / -1; }
    .data-table td[data-label]::before { content: attr(data-label); display: block; margin-bottom: 4px; font-size: .66rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); }
    .actions > *, .actions form button { flex: 1; width: 100%; height: 40px; }

    .creds-scroll { max-height: none; }
    .creds thead { display: none; }
    .creds table, .creds tbody, .creds tr, .creds td { display: block; }
    .creds tr { padding: 12px 18px; border-top: 1px solid var(--line); }
    .creds td { display: flex; justify-content: space-between; gap: 12px; padding: 4px 0; border: 0; text-align: right; }
    .creds td::before { content: attr(data-label); color: var(--muted); font-size: .76rem; text-align: left; }
  }

  /* ---------- Printing ---------- */
  #printArea, #cardsPrintArea { display: none; }
  @media print {
    body.printing-logins > *:not(#printArea):not(#cardsPrintArea) { display: none !important; }
    body.printing-logins { background: #fff !important; }
    body.printing-logins #printArea,
    body.printing-logins #cardsPrintArea { display: block; color: #000; font-family: Arial, sans-serif; }
    #printArea table, #cardsPrintArea table { width: 100%; border-collapse: collapse; font-size: 12px; }
    #printArea th, #printArea td,
    #cardsPrintArea th, #cardsPrintArea td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
    #printArea tr, #cardsPrintArea tr { page-break-inside: avoid; }
  }
</style>
@endpush

@section('content')

  @php
    $generated      = session('generated_credentials', []);
    $generatedCards = session('generated_cards', []);
    $cardsMissing   = session('cards_missing', []);

    $accessRoute = \Illuminate\Support\Facades\Route::has('portal.admin.students.access')
                    ? 'portal.admin.students.access'
                    : 'students.access';
  @endphp

  {{-- Icons --}}
  <svg xmlns="http://www.w3.org/2000/svg" style="display:none;">
    <symbol id="s-eye" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="s-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
    <symbol id="s-key" viewBox="0 0 24 24"><path d="m21 2-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0 3 3L22 7l-3-3m-3.5 3.5L19 4"/></symbol>
    <symbol id="s-card" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/><path d="M6 15h4M14 15h4"/></symbol>
    <symbol id="s-power" viewBox="0 0 24 24"><path d="M18.36 6.64a9 9 0 1 1-12.73 0"/><path d="M12 2v10"/></symbol>
    <symbol id="s-trash" viewBox="0 0 24 24"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M10 11v6M14 11v6"/></symbol>
    <symbol id="s-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></symbol>
  </svg>

  <div class="sd">

    @if($errors->has('access'))
      <div class="access-error" role="alert">{{ $errors->first('access') }}</div>
    @endif

    {{-- ============================================================
         Newly generated result cards (shown once)
         ============================================================ --}}
    @if(! empty($generatedCards))
      <section class="panel creds cards" id="cardsPanel">
        <div class="creds-head">
          <div>
            <h2>New result cards ({{ count($generatedCards) }})</h2>
            <p><strong>Print or download these now.</strong> PINs disappear when you leave or refresh this page. Each card is valid for 5 views.</p>
          </div>
          <div class="creds-actions">
            <button type="button" class="btn btn-gold btn-sm" id="printCards">Print</button>
            <button type="button" class="btn btn-ghost btn-sm" id="csvCards">Download CSV</button>
            <button type="button" class="btn btn-ghost btn-sm" id="closeCards">Done</button>
          </div>
        </div>
        <div class="creds-scroll">
          <table>
            <thead>
              <tr>
                <th>Student</th>
                <th>Class</th>
                <th>Term</th>
                <th>Serial</th>
                <th>PIN</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @foreach($generatedCards as $c)
                <tr>
                  <td data-label="Student"><strong>{{ $c['name'] }}</strong></td>
                  <td data-label="Class">{{ $c['class'] ?: '-' }}</td>
                  <td data-label="Term">{{ $c['term'] }} · {{ $c['session'] }}</td>
                  <td data-label="Serial" class="mono">{{ $c['serial'] }}</td>
                  <td data-label="PIN"><span class="pw">{{ $c['pin'] }}</span></td>
                  <td data-label="">
                    <button type="button" class="btn btn-ghost btn-sm" data-copy-card="{{ $loop->index }}">Copy</button>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>
    @endif

    @if(! empty($cardsMissing))
      <div class="access-error" role="alert">
        Skipped — no result sheet yet: {{ implode(', ', $cardsMissing) }}.
      </div>
    @endif

    {{-- ============================================================
         Newly generated logins (shown once)
         ============================================================ --}}
    @if(! empty($generated))
      <section class="panel creds" id="credsPanel">
        <div class="creds-head">
          <div>
            <h2>New login details ({{ count($generated) }})</h2>
            <p><strong>Print or download these now.</strong> They disappear when you leave or refresh this page.{{ session('credentials_note') }}</p>
          </div>
          <div class="creds-actions">
            <button type="button" class="btn btn-gold btn-sm" id="printCreds">Print</button>
            <button type="button" class="btn btn-ghost btn-sm" id="csvCreds">Download CSV</button>
            <button type="button" class="btn btn-ghost btn-sm" id="closeCreds">Done</button>
          </div>
        </div>
        <div class="creds-scroll">
          <table>
            <thead>
              <tr><th>Name</th><th>Class</th><th>Admission No.</th><th>Email</th><th>Password</th><th></th></tr>
            </thead>
            <tbody>
              @foreach($generated as $c)
                <tr>
                  <td data-label="Name"><strong>{{ $c['name'] }}</strong></td>
                  <td data-label="Class">{{ $c['class'] ?: '-' }}</td>
                  <td data-label="Admission No.">{{ $c['admission'] ?: '-' }}</td>
                  <td data-label="Email" class="mail">{{ $c['email'] }}</td>
                  <td data-label="Password"><span class="pw">{{ $c['password'] }}</span></td>
                  <td data-label=""><button type="button" class="btn btn-ghost btn-sm" data-copy="{{ $loop->index }}">Copy</button></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>
    @endif

    {{-- Stats --}}
    <div class="panel stats">
      <div class="stat">
        <div class="stat-icon bg-navy"><svg class="i"><use href="#i-users"/></svg></div>
        <div><b>{{ $stats['total'] }}</b><span>Total students</span></div>
      </div>
      <div class="stat">
        <div class="stat-icon bg-gold"><svg class="i"><use href="#i-check"/></svg></div>
        <div><b>{{ $stats['active'] }}</b><span>Active accounts</span></div>
      </div>
      <div class="stat">
        <div class="stat-icon bg-steel"><svg class="i"><use href="#i-user"/></svg></div>
        <div><b>{{ $stats['male'] }}</b><span>Male</span></div>
      </div>
      <div class="stat">
        <div class="stat-icon bg-crimson"><svg class="i"><use href="#i-user"/></svg></div>
        <div><b>{{ $stats['female'] }}</b><span>Female</span></div>
      </div>
    </div>

    {{-- Whole-class actions --}}
    <div class="panel class-access">
      <div>
        <b>Class bulk actions</b>
        <small>Applies to every student in the chosen class.</small>
      </div>
      <div class="ca-controls">
        <select id="bulkClass" aria-label="Choose a class">
          <option value="">Choose a class…</option>
          @foreach($classes as $cls)
            <option value="{{ $cls->name }}">{{ $cls->name }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-gold btn-sm" data-class-act="generate">Generate logins</button>
        <button type="button" class="btn btn-ghost btn-sm" data-class-act="activate">Activate</button>
        <button type="button" class="btn btn-ghost btn-sm" data-class-act="deactivate">Deactivate</button>
        <button type="button" class="btn btn-ghost btn-sm" data-class-act="cards">Generate result cards</button>
      </div>
    </div>

    {{-- Students table --}}
    <div class="panel">
      <div class="toolbar">
        <label class="check-all"><input type="checkbox" id="selectAll"> Select all</label>
        <div class="search">
          <svg class="ico"><use href="#s-search"/></svg>
          <input type="search" id="studentSearch" placeholder="Search this page…" aria-label="Search students on this page">
        </div>
        <select id="classFilter" aria-label="Filter by class">
          <option value="">All classes</option>
          @foreach($classes as $cls)
            <option value="{{ $cls->name }}">{{ $cls->name }}</option>
          @endforeach
        </select>
        <select id="statusFilter" aria-label="Filter by status">
          <option value="">All statuses</option>
          <option value="active">Active</option>
          <option value="pending">Pending</option>
          <option value="suspended">Suspended</option>
        </select>
      </div>

      <table class="data-table" id="studentsTable">
        <thead>
          <tr>
            <th>Student</th>
            <th>Class</th>
            <th>Account</th>
            <th>Guardian</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($students as $student)
            @php
              $u          = $student->user;
              $status     = $u->status ?? 'pending';
              $badgeClass = match($status) {
                'active'    => 'badge-active',
                'suspended' => 'badge-suspended',
                default     => 'badge-pending'
              };
              $issuedAt   = $u && $u->credentials_generated_at
                              ? \Carbon\Carbon::parse($u->credentials_generated_at)->format('d M Y')
                              : null;
              $isActive   = $status === 'active';
              $fullName   = trim($student->first_name . ' ' . $student->last_name);
            @endphp
            <tr
              data-name="{{ strtolower($fullName) }}"
              data-email="{{ strtolower($u->email ?? '') }}"
              data-admission="{{ strtolower($student->admission_number ?? '') }}"
              data-class="{{ strtolower(trim($student->class_level ?? '')) }}"
              data-status="{{ strtolower($status) }}"
            >
              <td class="c-student">
                <div class="who">
                  <span class="check-slot">
                    {{-- Always selectable: cards work without a user account --}}
                    <input type="checkbox" class="row-check" value="{{ $student->id }}" aria-label="Select {{ $fullName }}">
                  </span>
                  <div class="avatar">{{ strtoupper(substr($student->first_name ?? '', 0, 1)) }}</div>
                  <div>
                    <span class="main-line">{{ $fullName }}</span>
                    <span class="sub-line">{{ $u->email ?? 'No user account' }}</span>
                  </div>
                </div>
              </td>

              <td data-label="Class">
                <span class="badge badge-class">{{ $student->class_level ?: 'Unassigned' }}</span>
                <span class="sub-line mono">{{ $student->admission_number }}</span>
              </td>

              <td data-label="Account">
                <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                <span class="sub-line">{{ $issuedAt ? 'Login issued ' . $issuedAt : 'No login issued' }}</span>
              </td>

              <td data-label="Guardian">
                <span class="main-line">{{ $student->guardian_name ?: '-' }}</span>
                <span class="sub-line">{{ $student->guardian_phone }}</span>
              </td>

              <td class="c-actions">
                <div class="actions">
                  <a href="{{ route('portal.admin.students.show', $student) }}" class="btn-icon view" title="View profile" aria-label="View {{ $fullName }}">
                    <svg class="ico"><use href="#s-eye"/></svg>
                  </a>
                  <a href="{{ route('portal.admin.students.edit', $student) }}" class="btn-icon edit" title="Assign class" aria-label="Assign class to {{ $fullName }}">
                    <svg class="ico"><use href="#s-edit"/></svg>
                  </a>
                  @if($u)
                    <button type="button" class="btn-icon key" data-act="generate" data-id="{{ $student->id }}" data-student="{{ $fullName }}" data-issued="{{ $issuedAt ? 1 : 0 }}" title="{{ $issuedAt ? 'Regenerate login' : 'Generate login' }}" aria-label="{{ $issuedAt ? 'Regenerate' : 'Generate' }} login for {{ $fullName }}">
                      <svg class="ico"><use href="#s-key"/></svg>
                    </button>
                  @endif
                  {{-- Cards work without a login, so this is always available --}}
                  <button type="button" class="btn-icon card" data-act="cards" data-id="{{ $student->id }}" data-student="{{ $fullName }}" title="Generate result card" aria-label="Generate result card for {{ $fullName }}">
                    <svg class="ico"><use href="#s-card"/></svg>
                  </button>
                  @if($u)
                    <button type="button" class="btn-icon power" data-act="{{ $isActive ? 'deactivate' : 'activate' }}" data-id="{{ $student->id }}" data-student="{{ $fullName }}" title="{{ $isActive ? 'Deactivate account' : 'Activate account' }}" aria-label="{{ $isActive ? 'Deactivate' : 'Activate' }} {{ $fullName }}">
                      <svg class="ico"><use href="#s-power"/></svg>
                    </button>
                  @endif
                  <form method="POST" action="{{ route('portal.admin.students.destroy', $student) }}" class="js-delete" data-student="{{ $fullName }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-icon danger" title="Delete student" aria-label="Delete {{ $fullName }}">
                      <svg class="ico"><use href="#s-trash"/></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="c-empty">
                <div class="empty">
                  <h3>No students found</h3>
                  Get started by adding a new student.
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div class="empty" id="noMatch" style="display:none;">No students on this page match your search or filters.</div>

      @if($students->hasPages())
        <nav class="pager" aria-label="Pagination">
          <span>Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ $students->total() }}</span>
          <div>
            <a class="btn btn-ghost btn-sm {{ $students->onFirstPage() ? 'off' : '' }}" href="{{ $students->previousPageUrl() ?? '#' }}">Previous</a>
            <span>Page {{ $students->currentPage() }} of {{ $students->lastPage() }}</span>
            <a class="btn btn-ghost btn-sm {{ $students->hasMorePages() ? '' : 'off' }}" href="{{ $students->nextPageUrl() ?? '#' }}">Next</a>
          </div>
        </nav>
      @endif
    </div>

    {{-- Sticky selection bar --}}
    <div class="sel-bar" id="selBar">
      <span><b id="selCount">0</b> selected</span>
      <button type="button" class="btn btn-gold btn-sm" data-bulk="generate">Generate logins</button>
      <button type="button" class="btn btn-ghost btn-sm" data-bulk="activate">Activate</button>
      <button type="button" class="btn btn-ghost btn-sm" data-bulk="deactivate">Deactivate</button>
      <button type="button" class="btn btn-ghost btn-sm" data-bulk="cards">Generate result cards</button>
      <button type="button" class="btn btn-ghost btn-sm" id="clearSel">Clear</button>
    </div>
  </div>

  {{-- Single hidden form used by every action button --}}
  <form id="accessForm" method="POST" action="{{ route($accessRoute) }}" style="display:none;">
    @csrf
    <input type="hidden" name="action" value="">
    <input type="hidden" name="scope" value="">
    <input type="hidden" name="class_level" value="">
  </form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const searchInput  = document.getElementById('studentSearch');
    const classFilter  = document.getElementById('classFilter');
    const statusFilter = document.getElementById('statusFilter');
    const rows         = Array.from(document.querySelectorAll('#studentsTable tbody tr[data-name]'));
    const noMatch      = document.getElementById('noMatch');

    const selectAll  = document.getElementById('selectAll');
    const selBar     = document.getElementById('selBar');
    const selCount   = document.getElementById('selCount');
    const accessForm = document.getElementById('accessForm');

    /* ---------- pop-ups ---------- */
    let unsavedLogins = false;
    const lostWarning = 'You have not printed or downloaded the new list. It will be lost.';

    function ask({ title, text, button, icon = 'question', danger = false }) {
      if (!window.Swal) return Promise.resolve(window.confirm(title + '\n\n' + text));
      return Swal.fire({
        titleText: title, text: text, icon: icon,
        showCancelButton: true, confirmButtonText: button, cancelButtonText: 'Cancel',
        confirmButtonColor: danger ? '#9b2033' : '#0a1f44',
        reverseButtons: true, focusCancel: danger
      }).then(r => r.isConfirmed);
    }

    function notify(title, text) {
      if (!window.Swal) { window.alert(title + '\n\n' + text); return; }
      Swal.fire({ titleText: title, text: text, icon: 'info', confirmButtonColor: '#0a1f44' });
    }

    window.addEventListener('pageshow', (e) => { if (e.persisted && window.Swal) Swal.close(); });

    /* ---------- delete ---------- */
    document.querySelectorAll('.js-delete').forEach(form => {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        ask({
          title: 'Delete student?',
          text: (form.dataset.student || 'This student') + ' will be deleted. This cannot be undone.'
                + (unsavedLogins ? ' ' + lostWarning : ''),
          button: 'Yes, delete', icon: 'warning', danger: true
        }).then(ok => {
          if (!ok) return;
          unsavedLogins = false;
          form.submit();
        });
      });
    });

    /* ---------- selection ---------- */
    const visibleChecks = () => rows
      .filter(r => r.style.display !== 'none')
      .map(r => r.querySelector('.row-check'))
      .filter(Boolean);
    const selectedIds = () => visibleChecks().filter(c => c.checked).map(c => c.value);

    function updateBar() {
      const total = visibleChecks().length;
      const n = selectedIds().length;
      selCount.textContent = n;
      selBar.style.display = n ? 'flex' : 'none';
      selectAll.checked = total > 0 && n === total;
      selectAll.indeterminate = n > 0 && n < total;
      rows.forEach(r => r.classList.toggle('is-selected', !!r.querySelector('.row-check:checked')));
    }

    /* ---------- search / filters ---------- */
    function filterTable() {
      const term   = searchInput.value.toLowerCase().trim();
      const cls    = classFilter.value.toLowerCase().trim();
      const status = statusFilter.value;
      let shown = 0;

      rows.forEach(row => {
        const d = row.dataset;
        const ok = (!term || d.name.includes(term) || d.email.includes(term) || d.admission.includes(term))
                && (!cls || d.class === cls)
                && (!status || d.status === status);
        row.style.display = ok ? '' : 'none';
        if (ok) shown++;
      });

      noMatch.style.display = rows.length && !shown ? 'block' : 'none';
      updateBar();
    }

    searchInput.addEventListener('input', filterTable);
    classFilter.addEventListener('change', filterTable);
    statusFilter.addEventListener('change', filterTable);

    document.querySelectorAll('.row-check').forEach(c => c.addEventListener('change', updateBar));

    selectAll.addEventListener('change', () => {
      const on = selectAll.checked;
      visibleChecks().forEach(c => { c.checked = on; });
      updateBar();
    });

    document.getElementById('clearSel').addEventListener('click', () => {
      document.querySelectorAll('.row-check').forEach(c => { c.checked = false; });
      updateBar();
    });

    /* ---------- submit ---------- */
    function sendAccess(action, scope, ids, classLevel) {
      accessForm.querySelector('[name="action"]').value = action;
      accessForm.querySelector('[name="scope"]').value = scope;
      accessForm.querySelector('[name="class_level"]').value = classLevel || '';

      accessForm.querySelectorAll('input[name="student_ids[]"]').forEach(el => el.remove());
      (ids || []).forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'student_ids[]';
        input.value = id;
        accessForm.appendChild(input);
      });

      accessForm.submit();
    }

    function confirmAccess(action, scope, ids, classLevel, title, text) {
      const buttons = {
        generate: 'Yes, generate',
        activate: 'Yes, activate',
        deactivate: 'Yes, deactivate',
        cards: 'Yes, generate cards'
      };
      const risky = action !== 'activate';

      ask({
        title: title,
        text: text + (unsavedLogins ? ' ' + lostWarning : ''),
        button: buttons[action],
        icon: risky || unsavedLogins ? 'warning' : 'question',
        danger: action === 'deactivate' || unsavedLogins
      }).then(ok => {
        if (!ok) return;
        unsavedLogins = false;
        if (window.Swal) {
          Swal.fire({ titleText: 'Please wait…', allowOutsideClick: false, allowEscapeKey: false, didOpen: () => Swal.showLoading() });
        }
        sendAccess(action, scope, ids, classLevel);
      });
    }

    const titles = {
      generate: 'Generate logins?',
      activate: 'Activate accounts?',
      deactivate: 'Deactivate accounts?',
      cards: 'Generate result cards?'
    };
    const verb = {
      generate: 'generate (or regenerate) logins for',
      activate: 'activate',
      deactivate: 'deactivate',
      cards: 'generate result cards for'
    };
    const warning     = ' Their accounts will be activated and any existing password will stop working. The new passwords are shown only once.';
    const cardWarning = ' Each card is valid for 5 views. Any existing card for the same term is replaced. PINs are shown only once. Cards do not require a login account.';

    // One student
    document.querySelectorAll('[data-act]').forEach(btn => {
      btn.addEventListener('click', () => {
        const act  = btn.dataset.act;
        const name = btn.dataset.student || 'this student';
        const again = act === 'generate' && btn.dataset.issued === '1';

        const heading = {
          generate: again ? 'Regenerate login?' : 'Generate login?',
          activate: 'Activate account?',
          deactivate: 'Deactivate account?',
          cards: 'Generate result card?'
        };
        const messages = {
          generate: again
            ? 'The current password for ' + name + ' will stop working, and the new one is shown only once.'
            : 'The account for ' + name + ' will be activated and the password is shown only once.',
          deactivate: name + ' will not be able to log in.',
          activate: name + ' will be able to log in again.',
          cards: 'A scratch card for ' + name + '\'s latest result sheet will be generated. Any existing card for that sheet is replaced. PIN is shown only once.'
        };

        confirmAccess(act, 'selected', [btn.dataset.id], '', heading[act], messages[act]);
      });
    });

    // Ticked students
    document.querySelectorAll('[data-bulk]').forEach(btn => {
      btn.addEventListener('click', () => {
        const ids = selectedIds();
        if (!ids.length) return;
        const act = btn.dataset.bulk;
        const extra = act === 'generate' ? warning : (act === 'cards' ? cardWarning : '');
        confirmAccess(act, 'selected', ids, '', titles[act],
          'You are about to ' + verb[act] + ' ' + ids.length + ' selected student(s).' + extra);
      });
    });

    // Whole class
    document.querySelectorAll('[data-class-act]').forEach(btn => {
      btn.addEventListener('click', () => {
        const cls = document.getElementById('bulkClass').value;
        if (!cls) { notify('Choose a class', 'Select a class first, then try again.'); return; }
        const act = btn.dataset.classAct;
        const extra = act === 'generate' ? warning : (act === 'cards' ? cardWarning : '');
        confirmAccess(act, 'class', [], cls, titles[act],
          'You are about to ' + verb[act] + ' EVERY student in ' + cls + '.' + extra);
      });
    });

    updateBar();

    /* ============================================================
       Login credentials panel
       ============================================================ */
    const panel = document.getElementById('credsPanel');
    if (panel) {
      const logins = @json($generated);
      unsavedLogins = true;
      const headings = ['Name', 'Class', 'Admission No.', 'Email', 'Password'];
      const values = c => [c.name, c.class, c.admission, c.email, c.password];

      window.addEventListener('beforeunload', (e) => {
        if (!unsavedLogins) return;
        e.preventDefault();
        e.returnValue = '';
      });

      document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href]');
        if (!link || !unsavedLogins || e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey) return;
        const href = link.getAttribute('href');
        if (href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank' || link.hasAttribute('download')) return;
        e.preventDefault();
        ask({ title: 'Leave this page?', text: lostWarning, button: 'Yes, leave', icon: 'warning', danger: true })
          .then(ok => {
            if (!ok) return;
            unsavedLogins = false;
            window.location.href = link.href;
          });
      });

      document.getElementById('printCreds').addEventListener('click', () => {
        let area = document.getElementById('printArea');
        if (!area) {
          area = document.createElement('div');
          area.id = 'printArea';
          const title = document.createElement('h2');
          title.textContent = 'Student Login Details';
          area.appendChild(title);
          const table = document.createElement('table');
          [headings].concat(logins.map(values)).forEach((row, i) => {
            const tr = table.insertRow();
            row.forEach(value => {
              const cell = document.createElement(i === 0 ? 'th' : 'td');
              cell.textContent = value || '-';
              tr.appendChild(cell);
            });
          });
          area.appendChild(table);
          document.body.appendChild(area);
        }
        document.body.classList.add('printing-logins');
        unsavedLogins = false;
        window.print();
      });

      document.getElementById('csvCreds').addEventListener('click', () => {
        const cell = (value) => {
          let text = String(value ?? '');
          if (/^[=+\-@\t\r]/.test(text)) text = "'" + text;
          return '"' + text.replace(/"/g, '""') + '"';
        };
        const csv = [headings].concat(logins.map(values)).map(r => r.map(cell).join(',')).join('\r\n');
        const url = URL.createObjectURL(new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' }));
        const link = document.createElement('a');
        link.href = url;
        link.download = 'student-logins-{{ now()->format('Y-m-d') }}.csv';
        document.body.appendChild(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        unsavedLogins = false;
      });

      panel.querySelectorAll('[data-copy]').forEach(btn => {
        btn.addEventListener('click', () => {
          const c = logins[Number(btn.dataset.copy)];
          const text = c.name + '\nEmail: ' + c.email + '\nPassword: ' + c.password;
          const fallback = () => {
            if (!window.Swal) { window.prompt('Copy these login details:', text); return; }
            Swal.fire({
              titleText: 'Copy these login details',
              input: 'textarea', inputValue: text,
              inputAttributes: { readonly: 'readonly', rows: 4 },
              confirmButtonText: 'Close', confirmButtonColor: '#0a1f44',
              didOpen: () => Swal.getInput().select()
            });
          };
          if (!navigator.clipboard) { fallback(); return; }
          navigator.clipboard.writeText(text).then(() => {
            btn.textContent = 'Copied';
            setTimeout(() => { btn.textContent = 'Copy'; }, 1500);
          }, fallback);
        });
      });

      document.getElementById('closeCreds').addEventListener('click', () => {
        ask({
          title: 'Remove this list?',
          text: 'The passwords cannot be shown again.',
          button: 'Yes, remove', icon: 'warning', danger: true
        }).then(ok => {
          if (!ok) return;
          unsavedLogins = false;
          document.body.classList.remove('printing-logins');
          document.getElementById('printArea')?.remove();
          panel.remove();
        });
      });
    }

    /* ============================================================
       Result cards panel
       ============================================================ */
    const cardsPanel = document.getElementById('cardsPanel');
    if (cardsPanel) {
      const cards = @json($generatedCards);
      unsavedLogins = true;

      const cardHeadings = ['Student', 'Class', 'Term', 'Session', 'Serial', 'PIN'];
      const cardValues   = c => [c.name, c.class, c.term, c.session, c.serial, c.pin];

      document.getElementById('printCards').addEventListener('click', () => {
        let area = document.getElementById('cardsPrintArea');
        if (!area) {
          area = document.createElement('div');
          area.id = 'cardsPrintArea';
          const title = document.createElement('h2');
          title.textContent = 'Student Result Cards';
          area.appendChild(title);
          const table = document.createElement('table');
          [cardHeadings].concat(cards.map(cardValues)).forEach((row, i) => {
            const tr = table.insertRow();
            row.forEach(value => {
              const cell = document.createElement(i === 0 ? 'th' : 'td');
              cell.textContent = value || '-';
              tr.appendChild(cell);
            });
          });
          area.appendChild(table);
          document.body.appendChild(area);
        }
        document.body.classList.add('printing-logins');
        unsavedLogins = false;
        window.print();
      });

      document.getElementById('csvCards').addEventListener('click', () => {
        const cell = (value) => {
          let text = String(value ?? '');
          if (/^[=+\-@\t\r]/.test(text)) text = "'" + text;
          return '"' + text.replace(/"/g, '""') + '"';
        };
        const csv = [cardHeadings].concat(cards.map(cardValues)).map(r => r.map(cell).join(',')).join('\r\n');
        const url = URL.createObjectURL(new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' }));
        const link = document.createElement('a');
        link.href = url;
        link.download = 'result-cards-{{ now()->format('Y-m-d') }}.csv';
        document.body.appendChild(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        unsavedLogins = false;
      });

      cardsPanel.querySelectorAll('[data-copy-card]').forEach(btn => {
        btn.addEventListener('click', () => {
          const c = cards[Number(btn.dataset.copyCard)];
          const text = 'Serial: ' + c.serial
                     + '\nPIN: ' + c.pin
                     + '\nCheck at: {{ url('/check-result') }}';
          if (!navigator.clipboard) { window.prompt('Copy these card details:', text); return; }
          navigator.clipboard.writeText(text).then(() => {
            btn.textContent = 'Copied';
            setTimeout(() => { btn.textContent = 'Copy'; }, 1500);
          }, () => window.prompt('Copy these card details:', text));
        });
      });

      document.getElementById('closeCards').addEventListener('click', () => {
        ask({
          title: 'Remove this list?',
          text: 'The PINs cannot be shown again.',
          button: 'Yes, remove', icon: 'warning', danger: true
        }).then(ok => {
          if (!ok) return;
          unsavedLogins = false;
          document.getElementById('cardsPrintArea')?.remove();
          cardsPanel.remove();
        });
      });
    }
  });
</script>
@endpush