@extends('layouts.admin')

@section('title', 'Report Cards')
@section('page_title', 'Report Cards')
@section('page_sub', 'Browse and print student report cards')

@section('page_actions')
  <a href="{{ route('portal.admin.results.import') }}" class="btn btn-gold">
    <svg class="i" style="width:16px;height:16px;margin-right:4px;"><use href="#i-file"/></svg> Import Results
  </a>
@endsection

@push('styles')
<style>
/* ---- Filters ---- */
.filter-bar {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    padding: 20px;
    background: var(--bg-tint);
    border-bottom: 1px solid var(--line);
    align-items: flex-end;
}
.filter-bar .form-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 140px;
    flex: 1;
}
.filter-bar label {
    font-size: .75rem;
    font-weight: 700;
    color: var(--muted);
    text-transform: uppercase;
}
.filter-bar select, .filter-bar input {
    height: 38px;
    padding: 0 12px;
    border-radius: 8px;
    border: 1px solid var(--line);
    background: var(--card);
    font-size: .85rem;
}
.filter-bar .btn-group {
    display: flex;
    gap: 8px;
    flex: none;
}

/* ---- Report Cards page responsive styles ---- */
.rcards-table{width:100%; border-collapse:collapse; min-width:700px;}
.rcards-table th{
  padding:14px 20px; text-align:left;
  font-size:.72rem; color:var(--muted); text-transform:uppercase;
  background:var(--bg-tint); border-bottom:1px solid var(--line);
}
.rcards-table th.col-actions{text-align:right;}
.rcards-table td{padding:14px 20px; vertical-align:middle;}
.rcards-table tr{border-bottom:1px solid var(--line);}
.rcards-table .col-student{font-weight:600;}
.rcards-table .col-avg{font-weight:700; color:var(--brand-navy);}
.rcards-table .col-class span{
  padding:3px 10px; border-radius:6px;
  background:var(--bg-tint); font-size:.78rem;
}
.rcards-table .col-actions{text-align:right;}
.rcards-table .col-actions .btn{
  min-height:34px; padding:4px 12px; font-size:.78rem;
}

.rcards-empty{padding:60px 20px; text-align:center; color:var(--muted);}
.rcards-empty .i{width:48px; height:48px; opacity:.35; margin-bottom:12px;}
.rcards-empty h3{
  font-family:var(--head); font-size:1.2rem;
  color:var(--ink); margin-bottom:4px;
}
.rcards-empty .btn{margin-top:16px;}

.rcards-pagination{
  padding:16px; border-top:1px solid var(--line);
  display:flex; justify-content:center;
}

/* --- Mobile: collapse table into cards --- */
@media (max-width: 700px){
  .rcards-table{ min-width:0; }

  .rcards-table thead{ display:none; }
  .rcards-table, .rcards-table tbody, .rcards-table tr, .rcards-table td{
    display:block; width:100%;
  }
  .rcards-table tr{
    border:1px solid var(--line);
    border-radius:12px;
    margin:0 12px 12px;
    padding:14px;
    background:var(--card);
  }
  .rcards-table tr:first-child{ margin-top:12px; }
  .rcards-table td{
    padding:6px 0;
    border:0;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    text-align:right;
  }
  .rcards-table td::before{
    content:attr(data-label);
    font-weight:700;
    color:var(--muted);
    font-size:.72rem;
    text-transform:uppercase;
    letter-spacing:.04em;
    text-align:left;
    flex:none;
  }
  .rcards-table .col-actions{
    text-align:right;
    padding-top:12px;
    margin-top:6px;
    border-top:1px solid var(--line);
    justify-content:flex-end;
    gap:8px;
  }
  .rcards-table .col-actions::before{ content:none; }
  .rcards-table .col-actions .btn{ flex:1; text-align:center; }

  /* Empty state full-width, no label */
  .rcards-table .rcards-empty{
    display:block;
    text-align:center;
    padding:40px 16px;
    border:0;
    margin:0;
  }
  .rcards-table .rcards-empty::before{ content:none; }
}
</style>
@endpush

@section('content')
<div class="card">
  
  {{-- FILTER BAR --}}
  <form method="GET" action="{{ route('portal.admin.results.sheets') }}" class="filter-bar">
      <div class="form-group">
          <label>Class</label>
          <select name="class_id">
              <option value="">All Classes</option>
              @foreach($classes as $class)
                  <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>
                      {{ $class->name }}
                  </option>
              @endforeach
          </select>
      </div>

      <div class="form-group">
          <label>Term</label>
          <select name="term">
              <option value="">All Terms</option>
              <option value="First" @selected(request('term') === 'First')>First Term</option>
              <option value="Second" @selected(request('term') === 'Second')>Second Term</option>
              <option value="Third" @selected(request('term') === 'Third')>Third Term</option>
          </select>
      </div>

      <div class="form-group">
          <label>Session</label>
          <input type="text" name="session" value="{{ request('session') }}" placeholder="e.g. 2025/2026">
      </div>

      <div class="btn-group">
          <button type="submit" class="btn btn-gold">Filter</button>
          @if(request()->hasAny(['class_id', 'term', 'session']))
              <a href="{{ route('portal.admin.results.sheets') }}" class="btn btn-ghost">Clear</a>
          @endif
      </div>
  </form>

  <div class="card-h">
    <h2>Report Cards ({{ $sheets->total() }})</h2>
  </div>
  
  <div class="table-wrap">
    <table class="rcards-table">
      <thead>
        <tr>
          <th>Student</th>
          <th>Class</th>
          <th>Term</th>
          <th>Session</th>
          <th>Avg</th>
          <th class="col-actions">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($sheets as $sheet)
          <tr>
            <td class="col-student" data-label="Student">
                {{ $sheet->student->name ?? '—' }}
            </td>
            <td class="col-class" data-label="Class">
              <span>{{ $sheet->schoolClass->name ?? '—' }}</span>
            </td>
            <td data-label="Term">{{ $sheet->term }}</td>
            <td data-label="Session">{{ $sheet->session }}</td>
            <td class="col-avg" data-label="Avg">
              {{ number_format($sheet->avg_score, 2) }}
            </td>
            <td class="col-actions" data-label="Actions">
              <a href="{{ route('portal.admin.results.sheets.show', $sheet) }}" class="btn btn-ghost">View</a>
              <a href="{{ route('portal.admin.results.sheets.print', $sheet) }}" target="_blank" class="btn btn-gold">Print</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="rcards-empty">
              <svg class="i"><use href="#i-award"/></svg>
              <h3>No report cards found</h3>
              <p>Adjust your filters or import results to generate report cards.</p>
              <a href="{{ route('portal.admin.results.import') }}" class="btn btn-gold">Import Results</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($sheets->hasPages())
    <div class="rcards-pagination">{{ $sheets->links() }}</div>
  @endif
</div>
@endsection