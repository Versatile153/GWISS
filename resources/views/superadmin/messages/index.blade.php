@extends('superadmin.layouts.app')
@section('title', 'Messages')
@section('page_sub', 'Every conversation happening across the school, newest activity first.')

@section('content')
<div class="mb-5 grid gap-4 sm:grid-cols-2">
    <div class="card card-b"><p class="text-xs font-semibold text-slate-500">Conversations</p><p class="font-display text-2xl text-navy">{{ number_format($totalConversations) }}</p></div>
    <div class="card card-b"><p class="text-xs font-semibold text-slate-500">Messages</p><p class="font-display text-2xl text-navy">{{ number_format($totalMessages) }}</p></div>
</div>

<form method="GET" class="mb-5 flex gap-2">
    <input class="f-input" type="search" name="q" value="{{ $q }}" placeholder="Search subject, participant or message text">
    <button class="btn btn-navy" type="submit">Search</button>
    @if ($q !== '') <a href="{{ route('superadmin.messages.index') }}" class="btn btn-ghost">Clear</a> @endif
</form>

<div class="card divide-y divide-slate-100">
    @forelse ($conversations as $c)
        <a href="{{ route('superadmin.messages.show', $c) }}" class="block px-5 py-4 transition hover:bg-slate-50">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="truncate font-semibold text-navy">{{ $c->subject ?: 'No subject' }}</p>
                    <p class="mt-0.5 truncate text-sm text-slate-500">{{ $c->participants->pluck('name')->join(', ') }}</p>
                    @if ($c->latestMessage)
                        <p class="mt-1 truncate text-sm text-slate-600">
                            <span class="font-medium">{{ $c->latestMessage->sender?->name ?? 'Unknown' }}:</span>
                            {{ \Illuminate\Support\Str::limit($c->latestMessage->body, 120) }}
                        </p>
                    @endif
                </div>
                <div class="shrink-0 text-right text-xs text-slate-500">
                    <p>{{ $c->last_message_at?->diffForHumans() }}</p>
                    <p class="mt-1 rounded-full bg-slate-100 px-2 py-0.5 font-semibold">{{ $c->messages_count }} msgs</p>
                </div>
            </div>
        </a>
    @empty
        <p class="empty">No conversations found.</p>
    @endforelse
</div>

<div class="mt-5">{{ $conversations->links() }}</div>
@endsection