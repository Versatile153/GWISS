@extends($layout)

@section('title', $other ? $other->name : 'Conversation')
@section('page_title', $other ? $other->name : 'Conversation')
@section('page_sub', $other ? $other->messagingLabel() : ($conversation->subject ?? ''))

@section('page_actions')
  <a href="{{ route('messages.index') }}" class="btn btn-ghost">Back to inbox</a>
@endsection

@push('styles')
@include('messages._styles')
<style>
  .thread { display:flex; flex-direction:column; gap:12px; max-height:60vh; overflow-y:auto; padding:4px 2px 12px; }
  .msg-row { display:flex; }
  .msg-row.mine { justify-content:flex-end; }
  .msg-bubble { max-width:78%; padding:10px 14px; border-radius:14px; background:#f1ede2; color:#1b2a4a; }
  .msg-row.mine .msg-bubble { background:#1b2a4a; color:#fff; }
  .msg-meta { font-size:11px; opacity:.7; margin-bottom:4px; }
  .msg-body { white-space:pre-wrap; word-wrap:break-word; line-height:1.45; }
  .msg-file { display:inline-block; margin-top:8px; font-size:13px; text-decoration:underline; color:inherit; }
  .msg-subject { font-weight:600; margin-bottom:10px; }
</style>
@endpush

@section('content')
@php $meId = auth()->id(); @endphp

@if (session('status'))
  <div class="empty" style="color:#15803d;margin-bottom:10px">{{ session('status') }}</div>
@endif

<div class="card">
  <div class="card-b">
    @if ($conversation->subject)
      <div class="msg-subject">{{ $conversation->subject }}</div>
    @endif

    <div class="thread" id="thread">
      @forelse ($messages as $m)
        <div class="msg-row {{ $m->sender_id === $meId ? 'mine' : '' }}">
          <div class="msg-bubble">
            <div class="msg-meta">
              {{ $m->sender_id === $meId ? 'You' : optional($m->sender)->name }}
              · {{ $m->created_at->format('M j, g:i A') }}
            </div>
            <div class="msg-body">{{ $m->body }}</div>
            @if ($m->attachment_path)
              <a class="msg-file" href="{{ asset('storage/' . $m->attachment_path) }}" target="_blank" rel="noopener">
                📎 {{ $m->attachment_name ?? 'Attachment' }}
              </a>
            @endif
          </div>
        </div>
      @empty
        <div class="empty">No messages yet.</div>
      @endforelse
    </div>
  </div>
</div>

<div class="card" style="margin-top:14px">
  <form class="card-b" method="POST" action="{{ route('messages.reply', $conversation) }}" enctype="multipart/form-data">
    @csrf

    @if ($errors->any())
      <div class="empty" style="color:#b91c1c;margin-bottom:10px">{{ $errors->first() }}</div>
    @endif

    <div class="f-row">
      <label for="body">Reply</label>
      <textarea id="body" name="body" class="f-input" rows="3" maxlength="5000" required>{{ old('body') }}</textarea>
    </div>

    <div class="f-row">
      <label for="attachment">Attachment (optional, max 5 MB)</label>
      <input type="file" id="attachment" name="attachment" class="file">
    </div>

    <button type="submit" class="btn btn-navy"><svg class="i"><use href="#i-arrow"/></svg>Send reply</button>
  </form>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    var t = document.getElementById('thread');
    if (t) { t.scrollTop = t.scrollHeight; }
  })();
</script>
@endpush