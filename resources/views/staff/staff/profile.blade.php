@extends('layouts.dashboard')

@section('title', 'My Profile')
@section('page_title', 'My Profile')
@section('page_sub', 'Your personal information')

@section('content')
    <div class="card" style="max-width: 600px;">
        <div class="card-b" style="padding: 30px;">
            <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid var(--line);">
                <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft)); color: var(--brand-gold-light); display: grid; place-items: center; font-family: var(--head); font-size: 1.8rem; font-weight: 700; border: 3px solid var(--brand-gold); box-shadow: 0 0 0 4px var(--card) inset;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <h2 style="font-family: var(--head); font-size: 1.6rem; color: var(--ink); margin-bottom: 4px;">{{ auth()->user()->name }}</h2>
                    <p style="color: var(--muted); font-size: .9rem;">{{ optional(auth()->user()->staff)->position ?? 'Staff' }}</p>
                </div>
            </div>
            <div style="display: grid; gap: 16px;">
                <div>
                    <label style="display: block; font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); margin-bottom: 4px;">Email</label>
                    <p style="font-size: .95rem; color: var(--ink);">{{ auth()->user()->email }}</p>
                </div>
                <div>
                    <label style="display: block; font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); margin-bottom: 4px;">Phone</label>
                    <p style="font-size: .95rem; color: var(--ink);">{{ auth()->user()->phone ?? 'Not provided' }}</p>
                </div>
                <div>
                    <label style="display: block; font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); margin-bottom: 4px;">Staff Number</label>
                    <p style="font-size: .95rem; color: var(--ink);">{{ optional(auth()->user()->staff)->staff_number ?? 'N/A' }}</p>
                </div>
                <div>
                    <label style="display: block; font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); margin-bottom: 4px;">Department</label>
                    <p style="font-size: .95rem; color: var(--ink);">{{ optional(auth()->user()->staff)->department ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection