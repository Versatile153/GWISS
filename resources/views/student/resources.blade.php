@extends('layouts.student')

@section('title', 'Library & Resources')
@section('page_title', 'Library & Resources')
@section('page_sub', 'Access textbooks, past questions, and study materials')

@section('content')
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px;">
    @forelse($resources as $res)
        <div class="card" style="padding: 20px; display: flex; flex-direction: column;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--bg-tint); color: var(--brand-royal); display: grid; place-items: center; margin-bottom: 14px; font-size: 22px;">
                <svg class="i"><use href="#i-file"/></svg>
            </div>
            
            <h3 style="font-family: var(--head); font-size: 1.15rem; color: var(--ink); margin-bottom: 4px; line-height: 1.2;">{{ $res->title }}</h3>
            <p style="font-size: .8rem; color: var(--brand-royal); font-weight: 600; margin-bottom: 8px;">{{ $res->subject ?? 'General' }}</p>
            
            <p style="font-size: .8rem; color: var(--muted); margin-bottom: 16px; flex: 1;">{{ $res->description ?? 'No description provided.' }}</p>
            
            <div style="font-size: .75rem; color: var(--muted); margin-bottom: 12px;">
                Uploaded by: <strong>{{ $res->staff->name ?? 'Staff' }}</strong>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 12px; border-top: 1px dashed var(--line);">
                <span style="font-size: .7rem; color: var(--muted); text-transform: uppercase;">{{ $res->file_type }} file</span>
                <a href="{{ asset('storage/' . $res->file_path) }}" target="_blank" class="btn btn-ghost" style="padding: 6px 12px; font-size: .75rem; min-height: 32px;">
                    Download
                </a>
            </div>
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1;">
            <div class="card-b" style="text-align: center; padding: 60px 20px; color: var(--muted);">
                <svg class="i" style="width: 48px; height: 48px; opacity: .35; margin-bottom: 12px;"><use href="#i-book"/></svg>
                <h3 style="font-family: var(--head); font-size: 1.2rem; color: var(--ink); margin-bottom: 4px;">No resources yet</h3>
                <p>Your teachers haven't uploaded any study materials for <strong>{{ $className }}</strong> yet.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection