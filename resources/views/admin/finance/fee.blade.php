@extends('layouts.admin')

@section('title', 'Fees')
@section('page_title', 'Fee Schedule')
@section('page_sub', 'Fee types and amounts per class')

@section('content')
<div class="card">
  <div class="card-b" style="text-align:center; padding:60px 20px; color:var(--muted);">
    <svg class="i" style="width:48px; height:48px; opacity:.35; margin-bottom:12px;"><use href="#i-coin"/></svg>
    <h3 style="font-family:var(--head); font-size:1.2rem; color:var(--ink); margin-bottom:4px;">Fee Management</h3>
    <p>Create a <code>fees</code> table to define fee structures here.</p>
  </div>
</div>
@endsection