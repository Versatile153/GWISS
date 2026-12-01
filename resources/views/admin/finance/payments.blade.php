@extends('layouts.admin')

@section('title', 'Payments')
@section('page_title', 'Payments')
@section('page_sub', 'Recorded student payments')

@section('content')
<div class="card" style="margin-bottom:20px;">
  <div class="card-b">
    <form method="GET" action="{{ route('portal.admin.payments') }}" style="display:flex; gap:12px; flex-wrap:wrap; align-items:end;">
      <div>
        <label style="font-size:.72rem; font-weight:700; display:block; margin-bottom:4px; text-transform:uppercase; color:var(--muted);">From</label>
        <input type="date" name="from" value="{{ request('from') }}" style="height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line); background:var(--bg); color:var(--ink);">
      </div>
      <div>
        <label style="font-size:.72rem; font-weight:700; display:block; margin-bottom:4px; text-transform:uppercase; color:var(--muted);">To</label>
        <input type="date" name="to" value="{{ request('to') }}" style="height:42px; padding:0 12px; border-radius:10px; border:1px solid var(--line); background:var(--bg); color:var(--ink);">
      </div>
      <button type="submit" class="btn btn-navy" style="height:42px;">Filter</button>
    </form>
  </div>
</div>

<div class="card">
  @if($payments instanceof \Illuminate\Pagination\LengthAwarePaginator && $payments->count())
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
          @foreach($payments as $p)
            <tr style="border-bottom:1px solid var(--line);">
              <td style="padding:12px 20px;">{{ $p->student_name ?? '—' }}</td>
              <td style="padding:12px 20px; font-weight:700;">₦{{ number_format($p->amount ?? 0, 2) }}</td>
              <td style="padding:12px 20px;">{{ isset($p->created_at) ? \Carbon\Carbon::parse($p->created_at)->format('M d, Y') : '—' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="padding:16px; border-top:1px solid var(--line); display:flex; justify-content:center;">{{ $payments->links() }}</div>
  @else
    <div class="card-b" style="text-align:center; padding:60px 20px; color:var(--muted);">
      <svg class="i" style="width:48px; height:48px; opacity:.35; margin-bottom:12px;"><use href="#i-card"/></svg>
      <h3 style="font-family:var(--head); font-size:1.2rem; color:var(--ink); margin-bottom:4px;">No Payments Yet</h3>
      <p>Payments will appear here once recorded.</p>
    </div>
  @endif
</div>
@endsection