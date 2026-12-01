@extends('layouts.admin')

@section('title', 'Result Cards')
@section('role_name', 'Admin Portal')
@section('page_title', 'Result Cards')
@section('page_sub', 'Manage scratch cards for result checking.')

@push('styles')
<style>
  .rc { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
  .rc * { box-sizing: border-box; }
  .rc .panel { background: var(--card); border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 2px 8px rgba(10,31,68,.04); overflow: hidden; }

  /* ---------- Toolbar / filters ---------- */
  .rc .toolbar { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)) auto; gap: 10px; align-items: center; padding: 14px 18px; border-bottom: 1px solid var(--line); }
  .rc select { width: 100%; height: 42px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--card); color: var(--ink); font-family: inherit; font-size: .88rem; outline: none; cursor: pointer; }
  .rc select:focus { border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(212,175,55,.15); }
  .rc .btn-sm { height: 40px; padding: 0 14px; font-size: .82rem; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; }

  /* ---------- Table ---------- */
  .rc .data-table { width: 100%; border-collapse: collapse; text-align: left; }
  .rc .data-table th { padding: 12px 18px; background: var(--bg-tint); font-size: .72rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; white-space: nowrap; }
  .rc .data-table td { padding: 12px 18px; border-top: 1px solid var(--line); font-size: .85rem; color: var(--ink); vertical-align: middle; }
  .rc .data-table tbody tr:hover { background: var(--bg-tint); }
  .rc .serial { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; overflow-wrap: anywhere; }
  .rc .stu-name { display: block; font-weight: 600; overflow-wrap: anywhere; }
  .rc .stu-mail { display: block; font-size: .76rem; color: var(--muted); overflow-wrap: anywhere; }
  .rc .col-action { text-align: right; }

  .rc .badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 6px; font-size: .72rem; font-weight: 700; white-space: nowrap; }
  .rc .badge-active { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
  .rc .badge-exhausted { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

  .rc .empty { padding: 48px 20px; text-align: center; color: var(--muted); font-size: .9rem; }
  .rc .empty h3 { margin: 0 0 4px; font-family: var(--head); font-size: 1.15rem; color: var(--ink); }

  /* ---------- Pager ---------- */
  .rc .pager { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 14px 18px; border-top: 1px solid var(--line); font-size: .82rem; color: var(--muted); }
  .rc .pager div { display: flex; align-items: center; gap: 10px; }
  .rc .pager .off { opacity: .45; pointer-events: none; }

  /* ---------- Tablet ---------- */
  @media (max-width: 900px) {
    .rc .toolbar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .rc .toolbar .btn { grid-column: 1 / -1; }
    .rc .data-table th, .rc .data-table td { padding: 11px 12px; }
  }

  /* ---------- Phone: table rows become cards ---------- */
  @media (max-width: 640px) {
    .rc .toolbar { grid-template-columns: 1fr 1fr; padding: 12px; }

    .rc .data-table, .rc .data-table tbody, .rc .data-table tr, .rc .data-table td { display: block; width: 100%; }
    .rc .data-table thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }

    .rc .data-table tbody tr {
      display: grid; grid-template-columns: 1fr auto; gap: 8px 12px; align-items: center;
      padding: 14px; border-top: 1px solid var(--line);
    }
    .rc .data-table tbody tr:first-child { border-top: 0; }
    .rc .data-table tbody tr:hover { background: transparent; }
    .rc .data-table td { padding: 0; border: 0; }

    .rc td.c-student { grid-column: 1; grid-row: 1; }
    .rc td.c-status  { grid-column: 2; grid-row: 1; text-align: right; }
    .rc td.c-serial  { grid-column: 1 / -1; }
    .rc td.c-term, .rc td.c-uses {
      grid-column: 1 / -1; display: flex; justify-content: space-between; gap: 12px;
      font-size: .84rem; color: var(--muted);
    }
    .rc td.c-term::before, .rc td.c-uses::before { content: attr(data-label); }
    .rc td.c-term span, .rc td.c-uses span { color: var(--ink); text-align: right; }
    .rc td.c-action { grid-column: 1 / -1; text-align: left; padding-top: 4px; }
    .rc td.c-action .btn { width: 100%; height: 42px; }

    /* empty row shouldn't use the card grid */
    .rc .data-table tbody tr.is-empty { display: block; padding: 0; }
    .rc .data-table tbody tr.is-empty td { display: block; }

    .rc .pager { flex-direction: column; align-items: stretch; text-align: center; padding: 12px; }
    .rc .pager div { justify-content: space-between; }
    .rc .pager .btn { flex: 0 0 auto; min-width: 92px; }
  }

  @media (max-width: 400px) {
    .rc .toolbar { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('content')
<div class="rc">
    <div class="panel">

        {{-- Filter Toolbar --}}
        <form method="GET" action="{{ route('portal.admin.results.cards') }}" class="toolbar">
            <select name="class" aria-label="Class" onchange="this.form.submit()">
                <option value="">All classes</option>
                @foreach($classes as $c)
                    <option value="{{ $c }}" @selected(request('class') === $c)>{{ $c }}</option>
                @endforeach
            </select>

            <select name="term" aria-label="Term" onchange="this.form.submit()">
                <option value="">All terms</option>
                @foreach($terms as $t)
                    <option value="{{ $t }}" @selected(request('term') === $t)>{{ $t }}</option>
                @endforeach
            </select>

            <select name="session" aria-label="Session" onchange="this.form.submit()">
                <option value="">All sessions</option>
                @foreach($sessions as $s)
                    <option value="{{ $s }}" @selected(request('session') === $s)>{{ $s }}</option>
                @endforeach
            </select>

            <select name="status" aria-label="Status" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="exhausted" @selected(request('status') === 'exhausted')>Exhausted</option>
            </select>

            @if(request()->hasAny(['class', 'term', 'session', 'status']))
                <a href="{{ route('portal.admin.results.cards') }}" class="btn btn-ghost btn-sm">Clear filters</a>
            @endif
        </form>

        {{-- Cards Table --}}
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">Serial</th>
                    <th scope="col">Student</th>
                    <th scope="col">Term</th>
                    <th scope="col">Uses</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="col-action">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cards as $card)
                    <tr>
                        <td class="c-serial serial">{{ $card->serial }}</td>
                        <td class="c-student">
                            <span class="stu-name">{{ $card->student?->name ?? 'Unknown' }}</span>
                            <span class="stu-mail">{{ $card->student?->email }}</span>
                        </td>
                        <td class="c-term" data-label="Term">
                            <span>{{ $card->sheet?->term }} &middot; {{ $card->sheet?->session }}</span>
                        </td>
                        <td class="c-uses" data-label="Uses">
                            <span>{{ $card->used_count }} / {{ $card->max_uses }}</span>
                        </td>
                        <td class="c-status">
                            @if($card->isUsable())
                                <span class="badge badge-active">Active</span>
                            @else
                                <span class="badge badge-exhausted">Exhausted</span>
                            @endif
                        </td>
                        <td class="c-action col-action">
                            <a href="{{ route('portal.admin.results.sheets.card.print', $card) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm" title="Print Card">
                                Show
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr class="is-empty">
                        <td colspan="6">
                            <div class="empty">
                                <h3>No result cards found</h3>
                                No cards match your filters. Go to the Students Directory to generate new cards.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($cards->hasPages())
            <nav class="pager" aria-label="Pagination">
                <span>Showing {{ $cards->firstItem() }}&ndash;{{ $cards->lastItem() }} of {{ $cards->total() }}</span>
                <div>
                    <a class="btn btn-ghost btn-sm {{ $cards->onFirstPage() ? 'off' : '' }}" href="{{ $cards->previousPageUrl() ?? '#' }}">Previous</a>
                    <span>Page {{ $cards->currentPage() }} of {{ $cards->lastPage() }}</span>
                    <a class="btn btn-ghost btn-sm {{ $cards->hasMorePages() ? '' : 'off' }}" href="{{ $cards->nextPageUrl() ?? '#' }}">Next</a>
                </div>
            </nav>
        @endif

    </div>
</div>
@endsection