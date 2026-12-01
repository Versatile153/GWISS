@extends('layouts.dashboard')

@section('title', 'Announcements')
@section('page_title', 'Announcements')
@section('page_sub', 'Stay updated with school-wide news')

@section('content')
    <div class="card">
        <div class="card-h">
            <h2>All Announcements</h2>
        </div>
        <div>
            @forelse($announcements as $ann)
                <div style="padding: 20px; border-bottom: 1px solid var(--line);">
                    <div style="display: flex; align-items: flex-start; gap: 14px;">
                        <div style="width: 40px; height: 40px; border-radius: 12px; background: var(--brand-parchment); color: var(--brand-gold-deep); display: grid; place-items: center; flex: none;">
                            <svg class="i"><use href="#i-message"/></svg>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <h3 style="font-size: 1rem; font-weight: 600; color: var(--ink); margin-bottom: 4px;">{{ $ann->title ?? 'Announcement' }}</h3>
                            <p style="font-size: .88rem; color: var(--ink-soft); line-height: 1.5;">{{ $ann->content ?? $ann->body ?? '' }}</p>
                            <small style="display: block; margin-top: 8px; font-size: .72rem; color: var(--muted); text-transform: uppercase; letter-spacing: .05em;">
                                {{ $ann->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                </div>
            @empty
                <div style="padding: 60px 20px; text-align: center; color: var(--muted);">
                    <svg class="i" style="width: 48px; height: 48px; opacity: .4; margin-bottom: 12px;"><use href="#i-message"/></svg>
                    <h3 style="font-family: var(--head); color: var(--ink); margin-bottom: 4px;">No announcements yet</h3>
                    <p>You'll see school-wide updates here.</p>
                </div>
            @endforelse
        </div>
        @if($announcements->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid var(--line); display: flex; justify-content: center;">
                {{ $announcements->links() }}
            </div>
        @endif
    </div>
@endsection