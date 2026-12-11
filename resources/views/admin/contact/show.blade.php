@extends('layouts.admin')   {{-- change to your admin layout name --}}

@section('title', 'Message from ' . $message->name)

@section('content')
<style>
  .cm-wrap{ --navy:#0A1F44; --gold-deep:#8B6B12; --line:rgba(10,31,68,.1); --slate:#4A5568; max-width:860px; }
  .cm-back{ color:var(--navy); text-decoration:none; font-size:.9rem; font-weight:600; }
  .cm-card{ background:#fff; border:1px solid var(--line); border-radius:14px; margin-top:14px; overflow:hidden; }
  .cm-head{ padding:22px 26px; border-bottom:1px solid var(--line); background:#f7f5ef; }
  .cm-head h1{ font-size:1.4rem; color:var(--navy); margin:0 0 6px; }
  .cm-pill{ font-size:.72rem; font-weight:700; padding:4px 10px; border-radius:999px; background:#f3ecdd; color:var(--gold-deep); }
  .cm-meta{ display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; padding:22px 26px; border-bottom:1px solid var(--line); }
  .cm-meta small{ display:block; font-size:.72rem; text-transform:uppercase; letter-spacing:.08em; color:var(--slate); margin-bottom:2px; }
  .cm-meta a{ color:var(--navy); }
  .cm-body{ padding:26px; line-height:1.75; color:#1c1c1e; overflow-wrap:anywhere; }
  .cm-foot{ padding:16px 26px; border-top:1px solid var(--line); display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
  .cm-btn{ display:inline-flex; align-items:center; padding:10px 16px; border-radius:10px; border:1px solid var(--line); background:#fff; color:var(--navy); font-weight:600; cursor:pointer; text-decoration:none; font-size:.88rem; }
  .cm-btn--primary{ background:var(--navy); color:#fff; border-color:var(--navy); }
  .cm-btn--danger{ color:#b42318; }
  .cm-tech{ font-size:.78rem; color:var(--slate); margin-left:auto; }
</style>

<div class="cm-wrap">
  <a class="cm-back" href="{{ route('portal.admin.contact-messages.index') }}">← Back to messages</a>

  <div class="cm-card">
    <div class="cm-head">
      <h1>{{ $message->subject }}</h1>
      <span class="cm-pill">{{ $message->department_label }}</span>
    </div>

    <div class="cm-meta">
      <div><small>From</small>{{ $message->name }}</div>
      <div><small>Email</small><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></div>
      <div><small>Phone</small>
        @if ($message->phone)<a href="tel:{{ preg_replace('/[^\d+]/', '', $message->phone) }}">{{ $message->phone }}</a>@else — @endif
      </div>
      <div><small>Received</small>{{ $message->created_at->format('d M Y, g:i A') }}</div>
    </div>

    <div class="cm-body">{!! nl2br(e($message->message)) !!}</div>

    <div class="cm-foot">
      <a class="cm-btn cm-btn--primary"
         href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}">Reply by email</a>

      <form method="POST" action="{{ route('portal.admin.contact-messages.toggle-read', $message) }}">
        @csrf @method('PATCH')
        <button class="cm-btn" type="submit">Mark as unread</button>
      </form>

      <form method="POST" action="{{ route('portal.admin.contact-messages.destroy', $message) }}" class="js-delete">
        @csrf @method('DELETE')
        <button class="cm-btn cm-btn--danger" type="submit">Delete</button>
      </form>

      <span class="cm-tech">IP {{ $message->ip_address ?? 'n/a' }}</span>
    </div>
  </div>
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