@extends('layouts.admin')

@section('title', 'Finance')
@section('page_title', 'Finance Overview')
@section('page_sub', 'Fees, payments, and invoices')

@section('content')
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin-bottom:24px;">
  <div class="card" style="padding:20px;">
    <p style="font-size:.72rem; color:var(--muted); text-transform:uppercase; letter-spacing:.06em; font-weight:700;">Total Expected</p>
    <b style="font-family:var(--head); font-size:1.8rem; color:var(--brand-navy); display:block;">₦{{ number_format($stats['total_expected'], 2) }}</b>
  </div>
  <div class="card" style="padding:20px;">
    <p style="font-size:.72rem; color:var(--muted); text-transform:uppercase; letter-spacing:.06em; font-weight:700;">Total Collected</p>
    <b style="font-family:var(--head); font-size:1.8rem; color:#065f46; display:block;">₦{{ number_format($stats['total_collected'], 2) }}</b>
  </div>
  <div class="card" style="padding:20px;">
    <p style="font-size:.72rem; color:var(--muted); text-transform:uppercase; letter-spacing:.06em; font-weight:700;">Outstanding</p>
    <b style="font-family:var(--head); font-size:1.8rem; color:var(--brand-crimson); display:block;">₦{{ number_format($stats['outstanding'], 2) }}</b>
  </div>
  <div class="card" style="padding:20px;">
    <p style="font-size:.72rem; color:var(--muted); text-transform:uppercase; letter-spacing:.06em; font-weight:700;">This Month</p>
    <b style="font-family:var(--head); font-size:1.8rem; color:var(--brand-gold-deep); display:block;">₦{{ number_format($stats['this_month'], 2) }}</b>
  </div>
</div>

<div class="card">
  <div class="card-b" style="text-align:center; padding:60px 20px; color:var(--muted);">
    <svg class="i" style="width:48px; height:48px; opacity:.35; margin-bottom:12px;"><use href="#i-chart"/></svg>
    <p>Set up your <code>fees</code>, <code>payments</code>, and <code>invoices</code> tables to see financial data here.</p>
    <p style="font-size:.82rem; margin-top:6px;">Use the sub-menu to browse each area.</p>
  </div>
</div>
@endsection