@extends('layouts.admin')   {{-- change to your admin layout name --}}

@section('title', 'Contact Messages')

@section('content')
<style>
  .cm-wrap{ --navy:#0A1F44; --gold:#C9A227; --gold-deep:#8B6B12; --line:rgba(10,31,68,.1); --slate:#4A5568; }
  .cm-wrap h1{ font-size:1.6rem; color:var(--navy); margin:0 0 4px; }
  .cm-sub{ color:var(--slate); margin:0 0 20px; font-size:.92rem; }
  .cm-stats{ display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px; }
  .cm-stat{ background:#fff; border:1px solid var(--line); border-radius:12px; padding:12px 18px; }
  .cm-stat b{ display:block; font-size:1.4rem; color:var(--navy); line-height:1.1; }
  .cm-stat span{ font-size:.75rem; text-transform:uppercase; letter-spacing:.08em; color:var(--slate); }
  .cm-filters{ display:flex; gap:10px; flex-wrap:wrap; margin-bottom:18px; }
  .cm-filters input,.cm-filters select{ padding:10px 12px; border:1px solid var(--line); border-radius:10px; font:inherit; background:#fff; }
  .cm-filters input[type=search]{ flex:1 1 240px; }
  .cm-btn{ display:inline-flex; align-items:center; gap:6px; padding:10px 16px; border-radius:10px; border:1px solid var(--line); background:#fff; color:var(--navy); font-weight:600; cursor:pointer; text-decoration:none; font-size:.88rem; }
  .cm-btn--primary{ background:var(--navy); color:#fff; border-color:var(--navy); }
  .cm-btn--danger{ color:#b42318; }
  .cm-card{ background:#fff; border:1px solid var(--line); border-radius:14px; overflow:hidden; }
  .cm-scroll{ overflow-x:auto; }
  .cm-table{ width:100%; border-collapse:collapse; min-width:760px; }
  .cm-table th{ text-align:left; font-size:.72rem; text-transform:uppercase; letter-spacing:.08em; color:var(--slate); padding:12px 16px; background:#f7f5ef; border-bottom:1px solid var(--line); }
  .cm-table td{ padding:14px 16px; border-bottom:1px solid var(--line); vertical-align:top; font-size:.92rem; }
  .cm-table tr:last-child td{ border-bottom:0; }
  .cm-table tr.is-unread{ background:rgba(201,162,39,.07); }
  .cm-table tr.is-unread .cm-subject{ font-weight:700; }
  .cm-dot{ display:inline-block; width:9px; height:9px; border-radius:50%; background:var(--gold); margin-right:8px; }
  .cm-dot.read{ background:#cbd2dc; }
  .cm-subject{ color:var(--navy); text-decoration:none; }
  .cm-subject:hover{ text-decoration:underline; }
  .cm-snip{ color:var(--slate); font-size:.84rem; margin-top:2px; }
  .cm-pill{ font-size:.72rem; font-weight:700; padding:4px 10px; border-radius:999px; background:#f3ecdd; color:var(--gold-deep); white-space:nowrap; }
  .cm-actions{ display:flex; gap:6px; flex-wrap:wrap; }
  .cm-actions .cm-btn{ padding:6px 10px; font-size:.8rem; }
  .cm-empty{ padding:48px 16px; text-align:center; color:var(--slate); }
  .cm-pager{ margin-top:18px; }
</style>

<div class="cm-wrap">
  <h1>Contact Messages</h1>
  <p class="cm-sub">Enquiries submitted through the website contact form.</p>

  <div class="cm-stats">
    <div class="cm-stat"><b>{{ $total }}</b><span>Total</span></div>
    <div class="cm-stat"><b>{{ $unreadCount }}</b><span>Unread</span></div>
    <div class="cm-stat"><b>{{ $total - $unreadCount }}</b><span>Read</span></div>
  </div>

  <form method="GET" class="cm-filters">
    <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search name, email, phone, subject, message…">
    <select name="department">
      <option value="">All departments</option>
      @foreach ($departments as $key => $label)
        <option value="{{ $key }}" @selected($filters['dept'] === $key)>{{ $label }}</option>
      @endforeach
    </select>
    <select name="status">
      <option value="">All statuses</option>
      <option value="unread" @selected($filters['status'] === 'unread')>Unread</option>
      <option value="read"   @selected($filters['status'] === 'read')>Read</option>
    </select>
    <button class="cm-btn cm-btn--primary" type="submit">Filter</button>
    @if ($filters['q'] || $filters['dept'] || $filters['status'])
      <a class="cm-btn" href="{{ route('portal.admin.contact-messages.index') }}">Reset</a>
    @endif
  </form>

  @if ($unreadCount)
    <form method="POST" action="{{ route('portal.admin.contact-messages.mark-all-read') }}" style="margin-bottom:14px">
      @csrf
      <button class="cm-btn" type="submit">Mark all as read</button>
    </form>
  @endif

  <div class="cm-card">
    @if ($messages->count())
      <div class="cm-scroll">
        <table class="cm-table">
          <thead>
            <tr><th>Sender</th><th>Subject</th><th>Department</th><th>Received</th><th>Actions</th></tr>
          </thead>
          <tbody>
            @foreach ($messages as $m)
              <tr class="{{ $m->is_read ? '' : 'is-unread' }}">
                <td>
                  <span class="cm-dot {{ $m->is_read ? 'read' : '' }}"></span><strong>{{ $m->name }}</strong>
                  <div class="cm-snip">{{ $m->email }}@if($m->phone) · {{ $m->phone }}@endif</div>
                </td>
                <td>
                  <a class="cm-subject" href="{{ route('portal.admin.contact-messages.show', $m) }}">{{ $m->subject }}</a>
                  <div class="cm-snip">{{ \Illuminate\Support\Str::limit($m->message, 80) }}</div>
                </td>
                <td><span class="cm-pill">{{ $m->department_label }}</span></td>
                <td title="{{ $m->created_at->format('d M Y, g:i A') }}">{{ $m->created_at->diffForHumans() }}</td>
                <td>
                  <div class="cm-actions">
                    <a class="cm-btn" href="{{ route('portal.admin.contact-messages.show', $m) }}">View</a>
                    <form method="POST" action="{{ route('portal.admin.contact-messages.toggle-read', $m) }}">
                      @csrf @method('PATCH')
                      <button class="cm-btn" type="submit">{{ $m->is_read ? 'Mark unread' : 'Mark read' }}</button>
                    </form>
                    <form method="POST" action="{{ route('portal.admin.contact-messages.destroy', $m) }}" class="js-delete">
                      @csrf @method('DELETE')
                      <button class="cm-btn cm-btn--danger" type="submit">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="cm-empty">No messages found.</div>
    @endif
  </div>

  <div class="cm-pager">{{ $messages->links() }}</div>
</div>

@include('partials.sweetalert')
<script>
document.querySelectorAll('form.js-delete').forEach(function (form) {
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    Swal.fire({
      icon: 'warning', title: 'Delete this message?', text: 'This cannot be undone.',
      showCancelButton: true, confirmButtonText: 'Yes, delete', confirmButtonColor: '#b42318', cancelButtonText: 'Cancel'
    }).then(function (r) { if (r.isConfirmed) form.submit(); });
  });
});
</script>
@endsection