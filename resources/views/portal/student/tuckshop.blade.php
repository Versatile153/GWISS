@extends('layouts.student')

@section('title', 'Tuckshop')
@section('page_title', 'Tuckshop')
@section('page_sub', 'Snacks, drinks and school essentials')

@section('content')
  <div class="card">
    <div class="empty">
      <b>Tuckshop coming soon</b>
      Items and prices will appear here once the tuckshop page is ready.
      <div style="margin-block-start:18px">
        <a href="{{ url('/portal/student') }}" class="btn btn-navy">Back to dashboard</a>
      </div>
    </div>
  </div>
@endsection