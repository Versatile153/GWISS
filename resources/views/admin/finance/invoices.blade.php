@extends('layouts.admin')

@section('title', 'Invoices')
@section('page_title', 'Invoices')
@section('page_sub', 'Generated student invoices')

@section('content')
<div class="card">
  @if($invoices instanceof \Illuminate\Pagination\LengthAwarePaginator && $invoices->count())
    <div class="table-wrap">
      <table style="width:100%; border-collapse:collapse; min-width:600px;">
        <thead>
          <tr style="background:var(--bg-tint); border-bottom:1px solid var(--line);">
            <th style="padding:12px 20px; text-align:left; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Student</th>
            <th style="padding:12px 20px; text-align:left; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Amount</th>
            <th style="padding:12px 20px; text-align:left; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Date</th>
          </tr>
        </thead>
        <tbody>
          @foreach($invoices as $inv)
            <tr style="border-bottom:1px solid var(--line);">
              <td style="padding:12px 20px;">{{ $inv->student_name ?? '—' }}</td>
              <td style="padding:12px 20px; font-weight:700;">₦{{ number_format($inv->amount ?? 0, 2) }}</td>
              <td style="padding:12px 20px;">{{ isset($inv->created_at) ? \Carbon\Carbon::parse($inv->created_at)->format('M d, Y') : '—' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="padding:16px; border-top:1px solid var(--line); display:flex; justify-content:center;">{{ $invoices->links() }}</div>
  @else
    <div class="card-b" style="text-align:center; padding:60px 20px; color:var(--muted);">
      <svg class="i" style="width:48px; height:48px; opacity:.35; margin-bottom:12px;"><use href="#i-file"/></svg>
      <h3 style="font-family:var(--head); font-size:1.2rem; color:var(--ink); margin-bottom:4px;">No Invoices Yet</h3>
      <p>Invoices will appear here once generated.</p>
    </div>
  @endif
</div>
@endsection