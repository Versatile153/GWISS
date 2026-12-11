@extends('superadmin.layouts.app')
@section('title', $conversation->subject ?: 'Conversation')
@section('page_sub', 'Participants: ' . $conversation->participants->pluck('name')->join(', '))
@section('actions')
    <a href="{{ route('superadmin.messages.index') }}" class="btn btn-ghost">Back</a>
@endsection

@section('content')
<div class="card card-b space-y-4">
    @forelse ($messages as $m)
        <div class="rounded-xl border border-slate-100 bg-slate-50 px-4 py-3">
            <div class="flex items-center justify-between text-xs text-slate-500">
                <span class="font-semibold text-navy">{{ $m->sender?->name ?? 'Unknown' }}</span>
                <time datetime="{{ $m->created_at->toIso8601String() }}">{{ $m->created_at->format('M j, Y g:i A') }}</time>
            </div>
            <p class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ $m->body }}</p>
            @if ($m->attachment_url)
                <a href="{{ $m->attachment_url }}" target="_blank" rel="noopener" class="mt-2 inline-block text-sm font-medium text-crimson underline">
                    {{ $m->attachment_name ?: 'Attachment' }}
                </a>
            @endif
        </div>
    @empty
        <p class="empty">No messages in this conversation.</p>
    @endforelse
</div>
<div class="mt-5">{{ $messages->links() }}</div>
@endsection