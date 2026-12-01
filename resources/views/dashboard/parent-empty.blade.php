@extends('layouts.parent')

@section('title', 'Dashboard')
@section('page_title', 'Welcome to the Parent Portal')
@section('page_sub', 'Your account is not yet linked to a student')

@section('content')
<div class="card" style="max-width: 600px; margin: 40px auto; text-align: center;">
    <div class="card-b" style="padding: 60px 40px;">
        <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--bg-tint); color: var(--brand-gold-deep); display: grid; place-items: center; margin: 0 auto 20px; font-size: 36px;">
            <svg class="i"><use href="#i-users"/></svg>
        </div>
        <h2 style="font-family: var(--head); font-size: 1.5rem; color: var(--ink); margin-bottom: 8px;">No Student Linked</h2>
        <p style="color: var(--muted); font-size: .95rem; line-height: 1.6; margin-bottom: 24px;">
            Your account hasn't been linked to a student yet. This usually happens when the school hasn't assigned a student to your profile.
        </p>
        <p style="color: var(--muted); font-size: .85rem; margin-bottom: 24px;">
            Please contact the ICT office or school administration to link your child's profile to your account.
        </p>
        <a href="mailto:info@gwiss.edu.ng" class="btn btn-gold">Contact Support</a>
    </div>
</div>
@endsection