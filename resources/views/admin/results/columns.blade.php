@extends('layouts.admin')

@section('title', 'Result Columns')
@section('page_title', 'Manage Result Columns')
@section('page_sub', 'Add, remove, or reorder the columns shown on every report card')

@push('styles')
<style>
/* ---- Result Columns page responsive styles ---- */
.rc-form{
  display:grid;
  grid-template-columns:1fr 1fr 120px 120px auto;
  gap:12px;
  align-items:end;
}
.rc-field label{
  font-size:.75rem; font-weight:700; display:block; margin-bottom:4px;
}
.rc-field input{
  width:100%; height:40px; padding:0 10px; border-radius:8px;
  border:1px solid var(--line);
}
.rc-submit{height:40px;}

/* Table */
.rc-table{width:100%; border-collapse:collapse;}
.rc-table th, .rc-table td{padding:12px 16px;}
.rc-table th{text-align:left; background:var(--bg-tint);}
.rc-table td{vertical-align:middle;}
.rc-table tr{border-bottom:1px solid var(--line);}
.rc-table .col-actions{text-align:right;}
.rc-table code{font-family:monospace; font-size:.85rem;}
.rc-table .col-label{font-weight:600;}
.rc-table .col-order{white-space:nowrap;}
.rc-table .col-max{white-space:nowrap;}

.rc-empty{padding:30px; text-align:center; color:var(--muted);}

.rc-remove{
  padding:6px 12px; border-radius:6px;
  background:#fef2f2; color:#991b1b; border:1px solid #fecaca;
  cursor:pointer;
}

/* Alert */
.rc-alert{
  padding:14px; border-radius:10px;
  background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0;
}

/* --- Mobile: stack the add-column form --- */
@media (max-width: 768px){
  .rc-form{
    grid-template-columns:1fr 1fr;
  }
  .rc-form .rc-field-full{ grid-column:1 / -1; }
  .rc-submit{ grid-column:1 / -1; width:100%; }
}

/* --- Small mobile: collapse table into cards --- */
@media (max-width: 600px){
  .rc-form{ grid-template-columns:1fr; }

  .rc-table thead{ display:none; }
  .rc-table, .rc-table tbody, .rc-table tr, .rc-table td{
    display:block; width:100%;
  }
  .rc-table tr{
    border:1px solid var(--line);
    border-radius:12px;
    margin-bottom:12px;
    padding:12px;
    background:var(--card);
  }
  .rc-table td{
    padding:6px 0;
    border:0;
    display:flex;
    justify-content:space-between;
    gap:12px;
    text-align:right;
  }
  .rc-table td::before{
    content:attr(data-label);
    font-weight:700;
    color:var(--muted);
    font-size:.75rem;
    text-align:left;
    flex:none;
  }
  .rc-table .col-actions{ text-align:right; }
  .rc-table .col-actions form{ display:inline-block; }
  .rc-table .rc-empty{ display:block; text-align:center; }
  .rc-table .rc-empty::before{ content:none; }
}
</style>
@endpush

@section('content')
<div style="display:grid; gap:20px; max-width:900px;">

  @if(session('status'))
    <div class="alert ok rc-alert">
      {{ session('status') }}
    </div>
  @endif

  <div class="card">
    <div class="card-h"><h2>Add New Column</h2></div>
    <div class="card-b">
      <form method="POST" action="{{ route('portal.admin.results.columns.store') }}" class="rc-form">
        @csrf
        <div class="rc-field">
          <label>Key (snake_case)</label>
          <input type="text" name="key" placeholder="e.g. mid_term" required>
        </div>
        <div class="rc-field">
          <label>Label (shown on card)</label>
          <input type="text" name="label" placeholder="e.g. MID-TERM" required>
        </div>
        <div class="rc-field">
          <label>Max Score</label>
          <input type="number" name="max_score" value="20" required>
        </div>
        <div class="rc-field">
          <label>Order</label>
          <input type="number" name="order" placeholder="auto">
        </div>
        <button type="submit" class="btn btn-gold rc-submit">Add</button>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-h"><h2>Existing Columns</h2></div>
    <div class="table-wrap">
      <table class="rc-table">
        <thead>
          <tr>
            <th>Order</th>
            <th>Key</th>
            <th>Label</th>
            <th>Max</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($columns as $col)
            <tr>
              <td class="col-order" data-label="Order">{{ $col->order }}</td>
              <td data-label="Key"><code>{{ $col->key }}</code></td>
              <td class="col-label" data-label="Label">{{ $col->label }}</td>
              <td class="col-max" data-label="Max">{{ $col->max_score }}</td>
              <td class="col-actions" data-label="Actions">
                <form method="POST" action="{{ route('portal.admin.results.columns.destroy', $col) }}" style="display:inline;" onsubmit="return confirm('Remove this column?');">
                  @csrf @method('DELETE')
                  <button class="rc-remove">Remove</button>
                </form>
              </td>
            </tr>
          @endforeach
          @if($columns->isEmpty())
            <tr><td colspan="5" class="rc-empty">No columns defined yet.</td></tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection