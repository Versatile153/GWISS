@extends('layouts.admin')

@section('title', 'Parents Directory')
@section('role_name', 'Admin Portal')
@section('page_title', 'Parents Directory')
@section('page_sub', 'View and manage all registered parents and guardians.')

@push('styles')
<style>
  .pd { display: flex; flex-direction: column; gap: 16px; }
  .pd .panel { background: var(--card); border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 2px 8px rgba(10,31,68,.04); }
  
  /* Stats */
  .pd .stats { display: grid; grid-template-columns: repeat(3, 1fr); }
  .pd .stat { padding: 16px 18px; }
  .pd .stat + .stat { border-left: 1px solid var(--line); }
  .pd .stat b { display: block; font-family: var(--head); font-size: 1.4rem; color: var(--ink); }
  .pd .stat span { display: block; font-size: .75rem; color: var(--muted); font-weight: 600; }

  /* Filter Toolbar */
  .pd .toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; padding: 14px 18px; border-bottom: 1px solid var(--line); }
  .pd .search { position: relative; flex: 1 1 240px; }
  .pd .search svg { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: var(--muted); }
  .pd .search input { width: 100%; height: 40px; padding: 0 12px 0 38px; border-radius: 10px; border: 1px solid var(--line); background: var(--card); font-size: .85rem; outline: none; }
  .pd .search input:focus { border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(212,175,55,.15); }
  .pd select { height: 40px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--card); color: var(--ink); font-family: inherit; font-size: .85rem; outline: none; cursor: pointer; }
  .pd select:focus { border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(212,175,55,.15); }

  /* Table */
  .pd .data-table { width: 100%; border-collapse: collapse; text-align: left; }
  .pd .data-table th { padding: 12px 18px; background: var(--bg-tint); font-size: .72rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; white-space: nowrap; }
  .pd .data-table td { padding: 13px 18px; border-top: 1px solid var(--line); vertical-align: middle; font-size: .85rem; color: var(--ink); }
  .pd .data-table tbody tr:hover { background: var(--bg-tint); }
  
  .pd .who { display: flex; align-items: center; gap: 12px; }
  .pd .avatar { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; font-family: var(--head); font-weight: 700; font-size: .85rem; color: var(--brand-gold-light); background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft)); }
  .pd .main-line { display: block; font-weight: 600; }
  .pd .sub-line { display: block; margin-top: 2px; font-size: .76rem; color: var(--muted); }

  /* Actions */
  .pd .actions { display: flex; justify-content: flex-end; gap: 6px; }
  .pd .btn-icon { width: 34px; height: 34px; padding: 0; border-radius: 8px; display: grid; place-items: center; color: var(--muted); border: 1px solid var(--line); background: var(--card); cursor: pointer; text-decoration: none; transition: background .15s, color .15s; }
  .pd .btn-icon:hover { background: var(--bg-tint); color: var(--ink); }
  .pd .btn-icon.phone:hover { background: #ecfdf5; color: #065f46; }
  .pd .btn-icon.mail:hover { background: #eff6ff; color: #1d4ed8; }
  .pd .btn-icon.print:hover { background: #fef3c7; color: #92400e; }

  /* Empty & Pager */
  .pd .empty { padding: 48px 20px; text-align: center; color: var(--muted); font-size: .9rem; }
  .pd .empty h3 { margin: 0 0 4px; font-family: var(--head); font-size: 1.15rem; color: var(--ink); }
  .pd .pager { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 14px 18px; border-top: 1px solid var(--line); font-size: .82rem; color: var(--muted); }
  .pd .pager .off { opacity: .45; pointer-events: none; }
  
  .ico { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
</style>
@endpush

@section('content')
<div class="pd">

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

        {{-- Table --}}
        <table class="data-table">
            <thead>
                <tr>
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
                    @endphp
                    <tr>
                        <td>
                            <div class="who">
                                <div class="avatar">{{ strtoupper($initials) }}</div>
                                <div>
                                    <span class="main-line">{{ $name }}</span>
                                    <span class="sub-line">{{ $parent->email ?? $parent->user->email ?? 'No email' }}</span>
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
                                    <span style="display:block; font-size: 0.8rem; margin-bottom: 2px;">
                                        • {{ $child->first_name ?? $child->user->name }} 
                                        <span style="color:var(--muted); font-size:0.7rem;">({{ $child->class_level ?? 'No Class' }})</span>
                                    </span>
                                @endforeach
                            @else
                                <span style="color: var(--muted); font-size: 0.8rem;">No linked students</span>
                            @endif
                        </td>
                        <td>
                            @php $status = $parent->user->status ?? 'pending'; @endphp
                            <span class="badge {{ $status === 'active' ? 'badge-active' : 'badge-pending' }}" style="padding: 3px 9px; border-radius: 6px; font-size: .72rem; font-weight: 700; background: {{ $status === 'active' ? '#ecfdf5' : '#fffbeb' }}; color: {{ $status === 'active' ? '#065f46' : '#92400e' }}; border: 1px solid {{ $status === 'active' ? '#a7f3d0' : '#fde68a' }};">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td class="actions">
                            {{-- Call --}}
                            @if($phone)
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="btn-icon phone" title="Call {{ $name }}">
                                    <svg class="ico" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                </a>
                            @endif

                            {{-- Email --}}
                            @if($parent->email ?? $parent->user->email ?? false)
                                <a href="mailto:{{ $parent->email ?? $parent->user->email }}" class="btn-icon mail" title="Email {{ $name }}">
                                    <svg class="ico" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22 6 12 13 2 6"/></svg>
                                </a>
                            @endif

                            {{-- Generate Letter --}}
                            <a href="{{ route('portal.admin.parents.letter', $parent) }}" target="_blank" class="btn-icon print" title="Generate Report Letter for {{ $name }}">
                                <svg class="ico" viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty">
                                <h3>No parents found</h3>
                                No parents match your search or filters.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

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

</div>
@endsection