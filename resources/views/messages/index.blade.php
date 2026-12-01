@extends($layout)

@section('title', 'Messages')
@section('page_title', 'Messages')
@section('page_sub', 'Chat with staff, students and school administration')

@section('page_actions')
  <a href="{{ route('messages.create') }}" class="btn btn-gold"><svg class="i"><use href="#i-plus"/></svg>New message</a>
@endsection

@push('styles') @include('messages._styles') @endpush

@section('content')
<div class="card">
  @forelse ($conversations as $c)
    @php $other = $c->otherParticipant(auth()->user()); $last = $c->latestMessage; @endphp
    <a href="{{ route('messages.show', $c) }}" class="msg-row {{ $c->unread_count ? 'unread' : '' }}">
      <span class="avatar">{{ $other->messagingInitials() }}</span>
      <div class="msg-main">
        <b>{{ $other->name }} <em class="role-tag">{{ $other->messagingLabel() }}</em></b>
        <p>@if($last){{ $last->sender_id === auth()->id() ? 'You: ' : '' }}{{ \Illuminate\Support\Str::limit($last->body, 90) }}@endif</p>
      </div>
      <div class="msg-meta">
        <span>{{ optional($c->last_message_at)->diffForHumans(short: true) }}</span>
        @if ($c->unread_count)<span class="msg-badge">{{ $c->unread_count }}</span>@endif
      </div>
    </a>
  @empty
    <div class="empty"><b>No messages yet</b>Start a conversation with an admin, a teacher or a classmate.</div>
  @endforelse
</div>
<div style="margin-top:16px">{{ $conversations->links() }}</div>
@endsection