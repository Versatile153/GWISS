@extends('layouts.admin')

@section('title', 'Parents Directory')
@section('role_name', 'Admin Portal')
@section('page_title', 'Parents Directory')
@section('page_sub', 'View and manage all registered parents and guardians.')

@push('styles')
<style>
  .pd { display: flex; flex-direction: column; gap: 16px; }
  .pd .panel { background: var(--card); border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 2px 8px rgba(10,31,68,.04); }

  /* Flash messages */
  .pd .flash { padding: 12px 16px; border-radius: 10px; font-size: .85rem; font-weight: 600; }
  .pd .flash.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
  .pd .flash.error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

  /* Stats */
  .pd .stats { display: grid; grid-template-columns: repeat(4, 1fr); }
  .pd .stat { padding: 16px 18px; }
  .pd .stat + .stat { border-left: 1px solid var(--line); }
  .pd .stat b { display: block; font-family: var(--head); font-size: 1.4rem; color: var(--ink); }
  .pd .stat span { display: block; font-size: .75rem; color: var(--muted); font-weight: 600; }
  @media (max-width: 720px) {
    .pd .stats { grid-template-columns: repeat(2, 1fr); }
    .pd .stat:nth-child(3) { border-left: 0; }
    .pd .stat:nth-child(n+3) { border-top: 1px solid var(--line); }
  }

  /* Filter Toolbar */
  .pd .toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; padding: 14px 18px; border-bottom: 1px solid var(--line); }
  .pd .search { position: relative; flex: 1 1 240px; }
  .pd .search svg { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: var(--muted); }
  .pd .search input { width: 100%; height: 40px; padding: 0 12px 0 38px; border-radius: 10px; border: 1px solid var(--line); background: var(--card); font-size: .85rem; outline: none; }
  .pd .search input:focus { border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(212,175,55,.15); }
  .pd select { height: 40px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--card); color: var(--ink); font-family: inherit; font-size: .85rem; outline: none; cursor: pointer; }
  .pd select:focus { border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(212,175,55,.15); }

  /* Bulk bar */
  .pd .bulkbar { display: flex; align-items: center; gap: 10px; padding: 10px 18px; border-bottom: 1px solid var(--line); font-size: .82rem; color: var(--muted); }

  /* Table */
  .pd .table-wrap { overflow-x: auto; }
  .pd .data-table { width: 100%; border-collapse: collapse; text-align: left; }
  .pd .data-table th { padding: 12px 18px; background: var(--bg-tint); font-size: .72rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; white-space: nowrap; }
  .pd .data-table td { padding: 13px 18px; border-top: 1px solid var(--line); vertical-align: middle; font-size: .85rem; color: var(--ink); }
  .pd .data-table tbody tr:hover { background: var(--bg-tint); }

  .pd .who { display: flex; align-items: center; gap: 12px; }
  .pd .avatar { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; font-family: var(--head); font-weight: 700; font-size: .85rem; color: var(--brand-gold-light); background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft)); flex-shrink: 0; }
  .pd .main-line { display: block; font-weight: 600; }
  .pd .sub-line { display: block; margin-top: 2px; font-size: .76rem; color: var(--muted); }

  /* Linked students */
  .pd .child-row { display: flex; align-items: center; gap: 6px; margin-bottom: 2px; font-size: .8rem; }
  .pd .child-row form { margin: 0; }
  .pd .x-btn { border: 0; background: none; color: var(--muted); cursor: pointer; font-size: 1rem; line-height: 1; padding: 0 2px; }
  .pd .x-btn:hover { color: #b91c1c; }

  /* Status badges */
  .pd .status-badge { padding: 3px 9px; border-radius: 6px; font-size: .72rem; font-weight: 700; border: 1px solid; }
  .pd .status-badge.active { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
  .pd .status-badge.pending { background: #fffbeb; color: #92400e; border-color: #fde68a; }
  .pd .status-badge.suspended { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

  /* Actions */
  .pd .actions { display: flex; justify-content: flex-end; gap: 6px; }
  .pd .actions form { margin: 0; }
  .pd .btn-icon { width: 34px; height: 34px; padding: 0; border-radius: 8px; display: grid; place-items: center; color: var(--muted); border: 1px solid var(--line); background: var(--card); cursor: pointer; text-decoration: none; transition: background .15s, color .15s; }
  .pd .btn-icon:hover { background: var(--bg-tint); color: var(--ink); }
  .pd .btn-icon.phone:hover { background: #ecfdf5; color: #065f46; }
  .pd .btn-icon.mail:hover { background: #eff6ff; color: #1d4ed8; }
  .pd .btn-icon.print:hover { background: #fef3c7; color: #92400e; }
  .pd .btn-icon.ok:hover { background: #ecfdf5; color: #065f46; }
  .pd .btn-icon.warn:hover { background: #fffbeb; color: #92400e; }
  .pd .btn-icon.danger:hover { background: #fef2f2; color: #b91c1c; }
  .pd .btn-icon.link:hover { background: #eef2ff; color: #4338ca; }

  /* Empty & Pager */
  .pd .empty { padding: 48px 20px; text-align: center; color: var(--muted); font-size: .9rem; }
  .pd .empty h3 { margin: 0 0 4px; font-family: var(--head); font-size: 1.15rem; color: var(--ink); }
  .pd .pager { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 14px 18px; border-top: 1px solid var(--line); font-size: .82rem; color: var(--muted); }
  .pd .pager .off { opacity: .45; pointer-events: none; }

  /* Link-student modal */
  .pd .modal-bg { position: fixed; inset: 0; background: rgba(10,31,68,.45); display: none; place-items: center; z-index: 100; }
  .pd .modal-bg.open { display: grid; }
  .pd .modal { background: var(--card); border-radius: 14px; width: min(440px, 92vw); padding: 20px; }
  .pd .modal h3 { margin: 0 0 12px; font-family: var(--head); }
  .pd .modal input[type=search] { width: 100%; height: 40px; padding: 0 12px; border: 1px solid var(--line); border-radius: 10px; outline: none; }
  .pd .modal input[type=search]:focus { border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(212,175,55,.15); }
  .pd .result { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 10px 4px; border-bottom: 1px solid var(--line); font-size: .85rem; }
  .pd .result button { border: 1px solid var(--line); background: var(--card); border-radius: 8px; padding: 5px 10px; cursor: pointer; font-weight: 600; }
  .pd .result button:hover { background: var(--bg-tint); }

  .ico { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
</style>
@endpush

@section('content')
<div class="pd">

    {{-- Flash messages --}}
    @if(session('success')) <div class="flash success">{{ session('success') }}</div> @endif
    @if(session('error'))   <div class="flash error">{{ session('error') }}</div> @endif
    @if($errors->any())     <div class="flash error">{{ $errors->first() }}</div> @endif

    {{-- Stats --}}
    <div class="panel stats">
        <div class="stat">
            <b>{{ $stats['total'] }}</b>
            <span>Total Parents</span>
        </div>
        <div class="stat">
            <b>{{ $stats['with_children'] }}</b>
            <span>Parents with linked students</span>
        </div>
        <div class="stat">
            <b>{{ $stats['active'] }}</b>
            <span>Active Accounts</span>
        </div>
        <div class="stat">
            <b>{{ $stats['pending'] }}</b>
            <span>Awaiting Approval</span>
        </div>
    </div>

    {{-- Main Panel --}}
    <div class="panel">

        {{-- Filter Toolbar --}}
        <form method="GET" action="{{ route('portal.admin.parents') }}" class="toolbar">
            <div class="search">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search by name, phone, or email...">
            </div>

            <select name="class" onchange="this.form.submit()">
                <option value="">All classes</option>
                @foreach($classes as $c)
                    <option value="{{ $c }}" @selected(request('class') === $c)>{{ $c }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
            </select>

            @if(request()->hasAny(['search', 'class', 'status']))
                <a href="{{ route('portal.admin.parents') }}" class="btn btn-ghost btn-sm" style="height: 40px;">Clear filters</a>
            @endif
        </form>

        {{-- Bulk approve (checkboxes in the table attach to this form via the form="bulkForm" attribute) --}}
        <form id="bulkForm" method="POST" action="{{ route('portal.admin.parents.bulk-approve') }}" class="bulkbar"
              onsubmit="return confirm('Approve all selected parents?')">
            @csrf
            <span>Select parents in the table, then</span>
            <button type="submit" class="btn btn-ghost btn-sm">Approve selected</button>
        </form>

        {{-- Table --}}
        <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:36px;"><input type="checkbox" id="checkAll" aria-label="Select all parents"></th>
                    <th>Parent / Guardian</th>
                    <th>Contact</th>
                    <th>Linked Students</th>
                    <th>Status</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($parents as $parent)
                    @php
                        $name = $parent->full_name ?: 'Unknown Parent';
                        $initials = collect(explode(' ', $name))->filter()->map(fn($p) => substr($p, 0, 1))->take(2)->implode('');
                        $phone = $parent->phone ?: ($parent->user->phone ?? null);
                        $email = $parent->email ?? $parent->user->email ?? null;
                        $status = $parent->user->status ?? 'pending';
                    @endphp
                    <tr>
                        <td>
                            <input type="checkbox" name="ids[]" value="{{ $parent->id }}" form="bulkForm" class="row-check" aria-label="Select {{ $name }}">
                        </td>

                        <td>
                            <div class="who">
                                <div class="avatar">{{ strtoupper($initials) }}</div>
                                <div>
                                    <span class="main-line">{{ $name }}</span>
                                    <span class="sub-line">{{ $email ?? 'No email' }}</span>
                                </div>
                            </div>
                        </td>

                        <td>
                            @if($phone)
                                <span style="display:block;font-weight:600;">{{ $phone }}</span>
                            @endif
                            <span class="sub-line">{{ $parent->occupation ?? 'Parent' }}</span>
                        </td>

                        <td>
                            @if($parent->students && $parent->students->count() > 0)
                                @foreach($parent->students as $child)
                                    <div class="child-row">
                                        <span>• {{ $child->first_name ?? $child->user->name }}
                                            <span style="color:var(--muted);font-size:.7rem;">({{ $child->class_level ?? 'No Class' }})</span>
                                        </span>
                                        <form method="POST" action="{{ route('portal.admin.parents.students.unlink', [$parent, $child]) }}"
                                              onsubmit="return confirm('Unlink this student from {{ addslashes($name) }}?')">
                                            @csrf @method('DELETE')
                                            <button class="x-btn" title="Unlink student">×</button>
                                        </form>
                                    </div>
                                @endforeach
                            @else
                                <span style="color: var(--muted); font-size: 0.8rem;">No linked students</span>
                            @endif
                        </td>

                        <td>
                            <span class="status-badge {{ in_array($status, ['active','suspended']) ? $status : 'pending' }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                {{-- Approve (pending only) --}}
                                @if($status === 'pending')
                                    <form method="POST" action="{{ route('portal.admin.parents.approve', $parent) }}">
                                        @csrf
                                        <button class="btn-icon ok" title="Approve {{ $name }}">
                                            <svg class="ico" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                        </button>
                                    </form>
                                @endif

                                {{-- Link student --}}
                                <button type="button" class="btn-icon link js-link" title="Link a student"
                                        data-name="{{ $name }}"
                                        data-search="{{ route('portal.admin.parents.students.search', $parent) }}"
                                        data-link="{{ route('portal.admin.parents.students.link', $parent) }}">
                                    <svg class="ico" viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                                </button>

                                {{-- Call --}}
                                @if($phone)
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="btn-icon phone" title="Call {{ $name }}">
                                        <svg class="ico" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    </a>
                                @endif

                                {{-- Email --}}
                                @if($email)
                                    <a href="mailto:{{ $email }}" class="btn-icon mail" title="Email {{ $name }}">
                                        <svg class="ico" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22 6 12 13 2 6"/></svg>
                                    </a>
                                @endif

                                {{-- Generate Letter --}}
                                <a href="{{ route('portal.admin.parents.letter', $parent) }}" target="_blank" class="btn-icon print" title="Generate Report Letter for {{ $name }}">
                                    <svg class="ico" viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                                </a>

                                {{-- Suspend / Reactivate --}}
                                @if($status === 'active')
                                    <form method="POST" action="{{ route('portal.admin.parents.suspend', $parent) }}"
                                          onsubmit="return confirm('Suspend {{ addslashes($name) }}?')">
                                        @csrf
                                        <button class="btn-icon warn" title="Suspend">
                                            <svg class="ico" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                                        </button>
                                    </form>
                                @elseif($status === 'suspended')
                                    <form method="POST" action="{{ route('portal.admin.parents.reactivate', $parent) }}">
                                        @csrf
                                        <button class="btn-icon ok" title="Reactivate">
                                            <svg class="ico" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                                        </button>
                                    </form>
                                @endif

                                {{-- Delete --}}
                                <form method="POST" action="{{ route('portal.admin.parents.destroy', $parent) }}"
                                      onsubmit="return confirm('Permanently delete {{ addslashes($name) }}? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button class="btn-icon danger" title="Delete">
                                        <svg class="ico" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty">
                                <h3>No parents found</h3>
                                No parents match your search or filters.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        {{-- Pagination --}}
        @if($parents->hasPages())
            <nav class="pager">
                <span>Showing {{ $parents->firstItem() }}–{{ $parents->lastItem() }} of {{ $parents->total() }}</span>
                <div>
                    <a class="btn btn-ghost btn-sm {{ $parents->onFirstPage() ? 'off' : '' }}" href="{{ $parents->previousPageUrl() ?? '#' }}">Previous</a>
                    <span>Page {{ $parents->currentPage() }} of {{ $parents->lastPage() }}</span>
                    <a class="btn btn-ghost btn-sm {{ $parents->hasMorePages() ? '' : 'off' }}" href="{{ $parents->nextPageUrl() ?? '#' }}">Next</a>
                </div>
            </nav>
        @endif
    </div>

    {{-- Link-student modal --}}
    <div class="modal-bg" id="linkModal">
        <div class="modal">
            <h3>Link student to <span id="lmName"></span></h3>
            <input type="search" id="lmSearch" placeholder="Search student by name...">
            <div id="lmResults" style="margin-top:10px; max-height:260px; overflow:auto;"></div>
            <form method="POST" id="lmForm">
                @csrf
                <input type="hidden" name="student_id" id="lmStudent">
            </form>
            <div style="text-align:right; margin-top:12px;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="closeLink()">Close</button>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
(function () {
    const modal = document.getElementById('linkModal');
    const search = document.getElementById('lmSearch');
    const results = document.getElementById('lmResults');
    const form = document.getElementById('lmForm');
    let searchUrl = '', timer;

    window.closeLink = () => modal.classList.remove('open');

    async function load(q = '') {
        results.innerHTML = '<div style="padding:10px;color:var(--muted)">Searching…</div>';
        try {
            const res = await fetch(searchUrl + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            results.innerHTML = '';
            if (!data.length) {
                results.innerHTML = '<div style="padding:10px;color:var(--muted)">No unlinked students found.</div>';
                return;
            }
            data.forEach(s => {
                const row = document.createElement('div');
                row.className = 'result';
                const label = document.createElement('span');
                label.textContent = s.name + ' (' + s.class + ')';
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = 'Link';
                btn.onclick = () => { document.getElementById('lmStudent').value = s.id; form.submit(); };
                row.append(label, btn);
                results.appendChild(row);
            });
        } catch (e) {
            results.innerHTML = '<div style="padding:10px;color:#b91c1c">Could not load students.</div>';
        }
    }

    document.querySelectorAll('.js-link').forEach(b => b.addEventListener('click', () => {
        document.getElementById('lmName').textContent = b.dataset.name;
        searchUrl = b.dataset.search;
        form.action = b.dataset.link;
        search.value = '';
        modal.classList.add('open');
        load();
        search.focus();
    }));

    search.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => load(search.value), 250); });
    modal.addEventListener('click', e => { if (e.target === modal) closeLink(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLink(); });

    // Select all
    document.getElementById('checkAll')?.addEventListener('change', e =>
        document.querySelectorAll('.row-check').forEach(c => c.checked = e.target.checked));
})();
</script>
@endpush