@extends('layouts.student')

@section('title', 'Notifications')

@push('styles')
<style>
  .notif-hero{
    border-radius:18px;padding:24px 26px;margin-bottom:18px;color:#fff;
    background:linear-gradient(125deg,var(--brand-navy),var(--brand-royal));
  }
  .notif-hero h1{margin:0 0 6px;font-family:var(--head);font-size:clamp(1.5rem,3vw,2rem)}
  .notif-hero p{margin:0;color:rgba(247,241,227,.85);font-size:.9rem}

  .notif-list{display:flex;flex-direction:column;gap:12px}

  .notif-item{
    display:flex;gap:14px;padding:18px 20px;border-radius:14px;
    background:#fff;border:1px solid var(--line);position:relative;
  }
  .notif-item.pinned{border-left:4px solid var(--brand-gold)}
  .notif-ic{
    width:40px;height:40px;border-radius:11px;flex:none;display:grid;place-items:center;color:#fff;
    background:linear-gradient(135deg,var(--brand-royal),var(--brand-royal-light));
  }
  .notif-item.pinned .notif-ic{background:linear-gradient(135deg,var(--brand-gold),var(--brand-gold-deep))}
  .notif-body{flex:1;min-width:0}
  .notif-body h3{margin:0 0 6px;font-size:1rem;color:var(--ink);font-weight:600;display:flex;align-items:center;gap:8px}
  .notif-body h3 .pin{
    font-size:.62rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;
    padding:2px 8px;border-radius:999px;color:var(--brand-gold-deep);background:rgba(201,162,39,.16);
  }
  .notif-body .content{font-size:.88rem;color:var(--muted);line-height:1.55;white-space:pre-line}
  .notif-meta{display:flex;gap:14px;flex-wrap:wrap;margin-top:10px;font-size:.72rem;color:var(--muted)}
  .notif-meta span{display:inline-flex;align-items:center;gap:5px}

  .empty{
    text-align:center;padding:60px 20px;color:var(--muted);
    background:#fff;border:1px dashed var(--line);border-radius:14px;
  }
  .empty b{display:block;color:var(--ink);margin-bottom:4px;font-family:var(--head)}

  .pager{margin-top:18px}
</style>
@endpush

@section('content')
  <section class="notif-hero">
    <h1>Notifications</h1>
    <p>Announcements and updates from your school.</p>
  </section>

  @if($announcements->count())
    <div class="notif-list">
      @foreach($announcements as $a)
        <article class="notif-item {{ $a->is_pinned ? 'pinned' : '' }}">
          <div class="notif-ic">
            <svg class="i"><use href="#i-clipboard"/></svg>
          </div>
          <div class="notif-body">
            <h3>
              {{ $a->title }}
              @if($a->is_pinned)<span class="pin">Pinned</span>@endif
            </h3>
            <div class="content">{!! nl2br(e($a->content)) !!}</div>
            <div class="notif-meta">
              <span>👤 {{ $a->author->name ?? 'School Admin' }}</span>
              <span>🗓 {{ optional($a->created_at)->format('D j M, Y · g:i A') }}</span>
              <span>🏷 {{ ucfirst($a->audience) }}</span>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    <div class="pager">{{ $announcements->links() }}</div>
  @else
    <div class="empty">
      <b>No notifications yet</b>
      You'll see announcements here when your school posts them.
    </div>
  @endif
@endsection