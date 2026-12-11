@extends($layout)

@section('title', 'Messages')
@section('page_title', 'Messages')
@section('page_sub', 'Chat with staff, students and school administration')

@section('page_actions')
  <a href="{{ route('messages.create') }}" class="btn btn-gold">
    <svg class="i"><use href="#i-plus"/></svg>New message
  </a>
@endsection

@push('styles')
@include('messages._styles')
<style>
  .ib { --navy:#1b2a4a; --gold:#c9a227; --cream:#f1ede2; --line:#e8e4d8; --muted:#6b7488; }

  /* Toolbar */
  .ib-bar { display:flex; flex-wrap:wrap; gap:10px; align-items:center; justify-content:space-between;
            padding:14px 16px; border-bottom:1px solid var(--line); }
  .ib-search { position:relative; flex:1 1 220px; max-width:360px; }
  .ib-search input { width:100%; padding:9px 12px 9px 34px; border:1px solid var(--line); border-radius:10px;
                     font-size:14px; background:#fff; color:var(--navy); outline:none; }
  .ib-search input:focus { border-color:var(--navy); box-shadow:0 0 0 3px rgba(27,42,74,.08); }
  .ib-search svg { position:absolute; left:11px; top:50%; transform:translateY(-50%); width:16px; height:16px;
                   stroke:var(--muted); fill:none; stroke-width:2; }
  .ib-tabs { display:inline-flex; background:var(--cream); border-radius:10px; padding:3px; }
  .ib-tab { border:0; background:transparent; padding:6px 14px; border-radius:8px; font-size:13px; font-weight:600;
            color:var(--muted); cursor:pointer; }
  .ib-tab.on { background:#fff; color:var(--navy); box-shadow:0 1px 3px rgba(27,42,74,.12); }
  .ib-count { display:inline-block; min-width:18px; padding:0 5px; margin-left:6px; border-radius:9px;
              background:var(--gold); color:#fff; font-size:11px; line-height:18px; text-align:center; }

  /* Rows */
  .ib-row { display:flex; align-items:center; gap:14px; padding:14px 16px; text-decoration:none; color:var(--navy);
            border-bottom:1px solid var(--line); position:relative; transition:background .15s; }
  .ib-row:last-child { border-bottom:0; }
  .ib-row:hover { background:#faf8f2; }
  .ib-row.unread { background:#fffdf5; }
  .ib-row.unread::before { content:""; position:absolute; left:0; top:0; bottom:0; width:3px; background:var(--gold); }

  .ib-avatar { flex:0 0 44px; width:44px; height:44px; border-radius:50%; display:flex; align-items:center;
               justify-content:center; font-weight:700; font-size:15px; color:#fff; letter-spacing:.5px; }
  .ib-avatar svg { width:22px; height:22px; stroke:#fff; fill:none; stroke-width:2; }

  .ib-main { flex:1; min-width:0; }
  .ib-top { display:flex; align-items:center; gap:8px; }
  .ib-name { font-size:15px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .ib-row.unread .ib-name { font-weight:800; }
  .ib-tag { flex:none; font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:.4px;
            padding:2px 7px; border-radius:6px; background:var(--cream); color:var(--navy); }
  .ib-tag.group { background:#e6ebf5; }
  .ib-preview { margin:3px 0 0; font-size:13.5px; color:var(--muted); white-space:nowrap; overflow:hidden;
                text-overflow:ellipsis; }
  .ib-row.unread .ib-preview { color:var(--navy); }
  .ib-preview .you { color:var(--muted); }
  .ib-preview .subj { font-weight:600; color:var(--navy); }

  .ib-side { flex:none; display:flex; flex-direction:column; align-items:flex-end; gap:6px; min-width:54px; }
  .ib-time { font-size:12px; color:var(--muted); white-space:nowrap; }
  .ib-row.unread .ib-time { color:var(--navy); font-weight:600; }
  .ib-badge { min-width:22px; padding:0 7px; height:22px; line-height:22px; border-radius:11px; background:var(--navy);
              color:#fff; font-size:12px; font-weight:700; text-align:center; }
  .ib-clip { width:14px; height:14px; stroke:var(--muted); fill:none; stroke-width:2; }

  /* Empty */
  .ib-empty { text-align:center; padding:56px 20px; color:var(--muted); }
  .ib-empty .ring { width:64px; height:64px; border-radius:50%; background:var(--cream); margin:0 auto 14px;
                    display:flex; align-items:center; justify-content:center; }
  .ib-empty .ring svg { width:28px; height:28px; stroke:var(--navy); fill:none; stroke-width:1.8; }
  .ib-empty b { display:block; color:var(--navy); font-size:17px; margin-bottom:4px; }
  .ib-empty .btn { margin-top:16px; }
  #ibNone { display:none; }

  @media (max-width:560px) {
    .ib-row { gap:10px; padding:12px; }
    .ib-avatar { flex-basis:40px; width:40px; height:40px; font-size:14px; }
    .ib-tag { display:none; }
  }
</style>
@endpush

@section('content')
@php
  $me = auth()->user();

  $palette = ['#1b2a4a', '#8a5a14', '#1f6f5c', '#6b3fa0', '#a23b3b', '#2f6db5', '#5b6b1f'];

  $initials = function (?string $name): string {
      $parts = preg_split('/\s+/', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
      $out = '';
      foreach (array_slice($parts, 0, 2) as $p) {
          $out .= mb_strtoupper(mb_substr($p, 0, 1));
      }
      return $out ?: '?';
  };

  $roleLabel = function ($u): string {
      if (! $u) return '';
      if (method_exists($u, 'messagingLabel')) {
          try { return (string) $u->messagingLabel(); } catch (\Throwable $e) {}
      }
      return ! empty($u->role) && is_string($u->role) ? ucfirst($u->role) : '';
  };

  $totalUnread = $conversations->getCollection()->sum('unread_count');
@endphp

<div class="card ib">
  <div class="ib-bar">
    <div class="ib-search">
      <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input type="search" id="ibSearch" placeholder="Search this page…" autocomplete="off">
    </div>
    <div class="ib-tabs" role="tablist">
      <button type="button" class="ib-tab on" data-filter="all">All</button>
      <button type="button" class="ib-tab" data-filter="unread">Unread
        @if ($totalUnread)<span class="ib-count">{{ $totalUnread }}</span>@endif
      </button>
    </div>
  </div>

  <div id="ibList">
    @forelse ($conversations as $c)
      @php
        $last    = $c->latestMessage;
        $isGroup = $c->participants->count() > 2;
        $other   = $isGroup ? null : $c->otherParticipant($me);

        $title = $isGroup
            ? ($c->subject ?: 'Group conversation')
            : ($other->name ?? 'Unknown user');

        $tag   = $isGroup ? $c->participants->count() . ' people' : $roleLabel($other);
        $color = $palette[(($isGroup ? $c->id : ($other->id ?? 0)) ?: 0) % count($palette)];
        $unread = (int) ($c->unread_count ?? 0);
      @endphp

      <a href="{{ route('messages.show', $c) }}"
         class="ib-row {{ $unread ? 'unread' : '' }}"
         data-unread="{{ $unread ? 1 : 0 }}"
         data-search="{{ \Illuminate\Support\Str::lower($title . ' ' . $tag . ' ' . $c->subject . ' ' . optional($last)->body) }}">

        <span class="ib-avatar" style="background:{{ $color }}">
          @if ($isGroup)
            <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.4"/><path d="M16 14.2c2.9 0 5 2 5 5.3"/></svg>
          @else
            {{ $initials($other->name ?? '') }}
          @endif
        </span>

        <div class="ib-main">
          <div class="ib-top">
            <span class="ib-name">{{ $title }}</span>
            @if ($tag)<span class="ib-tag {{ $isGroup ? 'group' : '' }}">{{ $tag }}</span>@endif
          </div>
          <p class="ib-preview">
            @if ($last)
              @if ($last->sender_id === $me->id)<span class="you">You: </span>@endif
              @if (! $isGroup && $c->subject)<span class="subj">{{ \Illuminate\Support\Str::limit($c->subject, 40) }} · </span>@endif
              {{ \Illuminate\Support\Str::limit($last->body, 90) }}
            @else
              <em>No messages yet</em>
            @endif
          </p>
        </div>

        <div class="ib-side">
          <span class="ib-time">{{ optional($c->last_message_at)->diffForHumans(short: true) }}</span>
          @if ($unread)
            <span class="ib-badge">{{ $unread > 99 ? '99+' : $unread }}</span>
          @elseif ($last && $last->attachment_path)
            <svg class="ib-clip" viewBox="0 0 24 24" aria-label="Has attachment"><path d="m21 11-8.5 8.5a5 5 0 0 1-7-7L14 4a3.5 3.5 0 0 1 5 5l-8.5 8.5a2 2 0 0 1-3-3L15 7"/></svg>
          @endif
        </div>
      </a>
    @empty
      <div class="ib-empty">
        <div class="ring">
          <svg viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12Z"/></svg>
        </div>
        <b>No messages yet</b>
        Start a conversation with an admin, a teacher or a classmate.
        <div><a href="{{ route('messages.create') }}" class="btn btn-gold">Write a message</a></div>
      </div>
    @endforelse
  </div>

  <div class="ib-empty" id="ibNone">
    <b>Nothing matches</b>
    Try a different search or switch back to All.
  </div>
</div>

@if ($conversations->hasPages())
  <div style="margin-top:16px">{{ $conversations->links() }}</div>
@endif
@endsection

@push('scripts')
<script>
(function () {
  var rows = Array.prototype.slice.call(document.querySelectorAll('#ibList .ib-row')),
      none = document.getElementById('ibNone'),
      search = document.getElementById('ibSearch'),
      tabs = document.querySelectorAll('.ib-tab'),
      mode = 'all';

  function apply() {
    var q = search.value.trim().toLowerCase(), shown = 0;
    rows.forEach(function (r) {
      var ok = (mode === 'all' || r.dataset.unread === '1') &&
               (!q || r.dataset.search.indexOf(q) !== -1);
      r.style.display = ok ? '' : 'none';
      if (ok) shown++;
    });
    none.style.display = (rows.length && !shown) ? 'block' : 'none';
  }

  search.addEventListener('input', apply);
  tabs.forEach(function (t) {
    t.addEventListener('click', function () {
      mode = t.dataset.filter;
      tabs.forEach(function (x) { x.classList.toggle('on', x === t); });
      apply();
    });
  });
})();
</script>
@endpush