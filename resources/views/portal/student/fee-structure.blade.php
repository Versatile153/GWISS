@extends('layouts.student')

@section('title', 'Fee Structure')
@section('page_title', 'Fee Structure')
@section('page_sub', 'School fees by class and term')

@section('content')
  <div class="card">
    <div class="empty">
      <b>Fee structure coming soon</b>
      The approved fees will be published here. For now, please contact the bursary.
      <div style="margin-block-start:18px">
        <a href="{{ url('/portal/student') }}" class="btn btn-navy">Back to dashboard</a>
      </div>
    </div>
  </div>
@endsection