@extends('layouts.student')

@section('title', 'School Fees')
@section('page_title', 'School Fees')
@section('page_sub', 'View your fee status and payment history')

@section('content')
<div class="card" style="margin-bottom: 20px;">
    <div class="card-b" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <p style="font-size: .75rem; color: var(--muted); text-transform: uppercase; font-weight: 700;">Current Term Fee</p>
            <b style="font-family: var(--head); font-size: 2rem; color: var(--brand-navy);">₦0.00</b>
        </div>
        <div style="text-align: right;">
            <span style="padding: 6px 14px; border-radius: 999px; background: #ecfdf5; color: #065f46; font-size: .85rem; font-weight: 700; display: inline-block;">
                Fully Cleared
            </span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-h"><h2>Payment History</h2></div>
    <div class="card-b" style="text-align: center; padding: 60px 20px; color: var(--muted);">
        <svg class="i" style="width: 48px; height: 48px; opacity: .35; margin-bottom: 12px;"><use href="#i-coin"/></svg>
        <h3 style="font-family: var(--head); font-size: 1.2rem; color: var(--ink); margin-bottom: 4px;">No Payment Records</h3>
        <p>Fee payment history will appear here once integrated with the finance module.</p>
    </div>
</div>
@endsection