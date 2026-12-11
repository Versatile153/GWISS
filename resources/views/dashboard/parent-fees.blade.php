@extends('layouts.parent')

@section('title', 'School Fees')

@section('content')
<div class="page-head">
    <h1>School Fees</h1>
    <p>{{ $child->name }}</p>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-h"><h2>Outstanding</h2></div>
    <div class="card-b">
        <p style="font-size:1.6rem;font-family:var(--head);color:var(--ink);">
            {{ $currency }}{{ number_format($outstanding, 2) }}
        </p>
        <p style="color:var(--muted);font-size:.85rem;">Fees module is not yet wired up.</p>
    </div>
</div>

<div class="card">
    <div class="card-h"><h2>Invoices</h2></div>
    <div class="card-b">
        @forelse($invoices as $inv)
            <div style="padding:10px 0;border-bottom:1px solid var(--line);">{{ $inv->title }}</div>
        @empty
            <p>No invoices on file yet.</p>
        @endforelse
    </div>
</div>
@endsection