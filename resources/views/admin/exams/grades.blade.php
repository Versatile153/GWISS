@extends('layouts.admin')

@section('title', 'Grade Boundaries')
@section('page_title', 'Grade Boundaries')
@section('page_sub', 'Define the score ranges for A, B, C, etc.')

@push('styles')
<style>
  .gb-grid { display: grid; grid-template-columns: minmax(260px, 1fr) minmax(0, 2fr); gap: 20px; align-items: start; }
  .gb-grid * { box-sizing: border-box; }

  /* ---------- Shared form controls ---------- */
  .gb-label { display: block; font-weight: 600; font-size: .85rem; margin-bottom: 4px; color: var(--ink); }
  .gb-input {
    width: 100%; height: 44px; padding: 0 12px; border: 1px solid var(--line); border-radius: 10px;
    background: var(--card); color: var(--ink); font-family: inherit; font-size: .9rem; outline: none;
    transition: border-color .2s, box-shadow .2s;
  }
  .gb-input:focus { border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(201,162,39,.15); }
  .gb-field { margin-bottom: 14px; }
  .gb-row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px; }
  .gb-row2 .gb-field { margin-bottom: 0; }

  /* ---------- Table ---------- */
  .gb-table { width: 100%; border-collapse: collapse; }
  .gb-table th { padding: 12px 18px; background: var(--bg-tint); font-size: .72rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; text-align: left; white-space: nowrap; }
  .gb-table td { padding: 10px 18px; border-bottom: 1px solid var(--line); font-size: .85rem; vertical-align: middle; }
  .gb-table tbody tr:last-child td { border-bottom: 0; }
  .gb-table .gb-input { height: 40px; }
  .gb-table .c-act { text-align: right; white-space: nowrap; }
  .gb-table .c-act .btn { min-height: 38px; padding: 6px 14px; font-size: .78rem; }
  .gb-del { min-height: 38px; padding: 6px 10px; border: 0; background: none; color: var(--brand-crimson); font-weight: 600; font-size: .78rem; cursor: pointer; border-radius: 8px; font-family: inherit; }
  .gb-del:hover { background: rgba(139,30,45,.08); }

  .grade-badge {
    display: inline-grid; place-items: center; min-width: 38px; height: 38px; padding: 0 8px;
    border-radius: 10px; background: var(--bg-tint); border: 1px solid var(--line-gold);
    font-weight: 800; font-size: 1.05rem; color: var(--brand-navy);
  }
  [data-theme="dark"] .grade-badge { color: var(--brand-gold-light); }

  .gb-empty { padding: 40px 20px; text-align: center; color: var(--muted); font-size: .9rem; }

  /* ---------- Tablet: stack panels, scale first ---------- */
  @media (max-width: 900px) {
    .gb-grid { grid-template-columns: 1fr; }
    .gb-scale { order: 1; }
    .gb-add   { order: 2; }
    .gb-table th, .gb-table td { padding: 10px 12px; }
  }

  /* ---------- Phone: rows become editable cards ---------- */
  @media (max-width: 640px) {
    .gb-table, .gb-table tbody, .gb-table tr, .gb-table td { display: block; width: 100%; }
    .gb-table thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }

    .gb-table tbody tr {
      display: grid; grid-template-columns: 1fr 1fr; gap: 10px 12px; align-items: end;
      padding: 14px; border-bottom: 1px solid var(--line);
    }
    .gb-table tbody tr:last-child { border-bottom: 0; }
    .gb-table td { padding: 0; border: 0; }

    .gb-table td.c-grade  { grid-column: 1; grid-row: 1; align-self: center; }
    .gb-table td.c-act    { grid-column: 2; grid-row: 1; align-self: center; display: flex; justify-content: flex-end; align-items: center; gap: 6px; }
    .gb-table td.c-min    { grid-column: 1; }
    .gb-table td.c-max    { grid-column: 2; }
    .gb-table td.c-remark { grid-column: 1 / -1; }

    .gb-table td.c-min::before,
    .gb-table td.c-max::before,
    .gb-table td.c-remark::before {
      content: attr(data-label); display: block; margin-bottom: 4px;
      font-size: .7rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: var(--muted);
    }

    /* 16px stops iOS from zooming when an input is focused */
    .gb-input, .gb-table .gb-input { font-size: 16px; height: 46px; }
    .gb-table .c-act .btn { min-height: 42px; padding: 8px 18px; }
    .gb-del { min-height: 42px; padding: 8px 12px; }
  }
</style>
@endpush

@section('content')
<div class="gb-grid">

    {{-- Current Grading Scale (editable inline) --}}
    <div class="card gb-scale">
        <div class="card-h"><h2>Current Grading Scale</h2></div>
        <div class="card-b" style="padding:0;">
            @if($grades->count())
            <div class="table-wrap">
                <table class="gb-table">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 70px;">Grade</th>
                            <th scope="col" style="width: 110px;">Min</th>
                            <th scope="col" style="width: 110px;">Max</th>
                            <th scope="col">Remark</th>
                            <th scope="col" class="c-act" style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grades as $grade)
                        <tr>
                            <td class="c-grade"><span class="grade-badge">{{ $grade->grade }}</span></td>
                            <td class="c-min" data-label="Min">
                                <input class="gb-input" type="number" name="min_score" value="{{ $grade->min_score }}" required
                                       form="updateForm-{{ $grade->id }}" aria-label="Minimum score for {{ $grade->grade }}">
                            </td>
                            <td class="c-max" data-label="Max">
                                <input class="gb-input" type="number" name="max_score" value="{{ $grade->max_score }}" required
                                       form="updateForm-{{ $grade->id }}" aria-label="Maximum score for {{ $grade->grade }}">
                            </td>
                            <td class="c-remark" data-label="Remark">
                                <input class="gb-input" type="text" name="remark" value="{{ $grade->remark }}" required
                                       form="updateForm-{{ $grade->id }}" aria-label="Remark for {{ $grade->grade }}">
                            </td>
                            <td class="c-act">
                                <button type="submit" class="btn btn-ghost" form="updateForm-{{ $grade->id }}">Save</button>
                                <button type="submit" class="gb-del" form="deleteForm-{{ $grade->id }}"
                                        onclick="return confirm('Delete this grade?')">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Forms live outside the table (valid HTML); inputs/buttons link to them via the form="" attribute --}}
            @foreach($grades as $grade)
                <form method="POST" action="{{ route('portal.admin.exams.grades.update', $grade) }}" id="updateForm-{{ $grade->id }}" hidden>
                    @csrf @method('PUT')
                </form>
                <form method="POST" action="{{ route('portal.admin.exams.grades.destroy', $grade) }}" id="deleteForm-{{ $grade->id }}" hidden>
                    @csrf @method('DELETE')
                </form>
            @endforeach
            @else
                <div class="gb-empty">No grades defined yet. Add your first grade to get started.</div>
            @endif
        </div>
    </div>

    {{-- Add New Grade Form --}}
    <div class="card gb-add">
        <div class="card-h"><h2>Add New Grade</h2></div>
        <div class="card-b">
            <form method="POST" action="{{ route('portal.admin.exams.grades.store') }}">
                @csrf
                <div class="gb-field">
                    <label class="gb-label" for="gb-grade">Grade Letter</label>
                    <input class="gb-input" id="gb-grade" type="text" name="grade" placeholder="e.g. A" required>
                </div>

                <div class="gb-row2">
                    <div class="gb-field">
                        <label class="gb-label" for="gb-min">Min Score</label>
                        <input class="gb-input" id="gb-min" type="number" name="min_score" placeholder="75" required inputmode="numeric">
                    </div>
                    <div class="gb-field">
                        <label class="gb-label" for="gb-max">Max Score</label>
                        <input class="gb-input" id="gb-max" type="number" name="max_score" placeholder="100" required inputmode="numeric">
                    </div>
                </div>

                <div class="gb-field" style="margin-bottom:16px;">
                    <label class="gb-label" for="gb-remark">Remark</label>
                    <input class="gb-input" id="gb-remark" type="text" name="remark" placeholder="e.g. Excellent" required>
                </div>

                <button type="submit" class="btn btn-gold" style="width:100%;">Add Grade</button>
            </form>
        </div>
    </div>

</div>
@endsection