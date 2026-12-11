@extends('layouts.admin')

@section('title', 'Manage Subjects')
@section('page_title', 'Manage Subjects')
@section('page_sub', 'View uploaded subjects, edit scores or delete a subject.')

@push('styles')
<style>
  .rs { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
  .rs * { box-sizing: border-box; }
  .rs .panel { background: var(--card); border: 1px solid var(--line); border-radius: 14px; overflow: hidden; }
  .rs .head { display: flex; justify-content: space-between; gap: 14px; flex-wrap: wrap; padding: 18px; }
  .rs .head h2 { margin: 0 0 2px; font-family: var(--head); font-size: 1.2rem; color: var(--ink); }
  .rs .head p { margin: 0; font-size: .84rem; color: var(--muted); }
  .rs .links { display: flex; gap: 8px; flex-wrap: wrap; }
  .rs .btn-sm { height: 40px; padding: 0 14px; font-size: .82rem; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; }
  .rs .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; padding: 0 18px 18px; }
  .rs .stat { background: var(--bg-tint); border: 1px solid var(--line); border-radius: 10px; padding: 10px 14px; }
  .rs .stat b { display: block; font-size: 1.15rem; color: var(--ink); }
  .rs .stat span { font-size: .72rem; color: var(--muted); text-transform: uppercase; font-weight: 700; }
  .rs .scroll { overflow-x: auto; }
  .rs table { width: 100%; border-collapse: collapse; text-align: left; }
  .rs th { padding: 12px 14px; background: var(--bg-tint); font-size: .72rem; color: var(--muted); text-transform: uppercase; white-space: nowrap; }
  .rs td { padding: 10px 14px; border-top: 1px solid var(--line); font-size: .86rem; color: var(--ink); }
  .rs input[type=number] { width: 84px; height: 38px; padding: 0 10px; border-radius: 8px; border: 1px solid var(--line); background: var(--card); color: var(--ink); }
  .rs .actions { display: flex; gap: 8px; justify-content: flex-end; }
  .rs .btn-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; border-radius: 10px; cursor: pointer; font-weight: 600; }

  @media (max-width: 640px) {
    .rs table, .rs tbody, .rs tr, .rs td { display: block; width: 100%; }
    .rs thead { display: none; }
    .rs tr { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; padding: 14px; border-top: 1px solid var(--line); }
    .rs td { padding: 0; border: 0; }
    .rs td[data-label]::before { content: attr(data-label); display: block; font-size: .72rem; color: var(--muted); margin-bottom: 4px; }
    .rs td.c-name, .rs td.c-action, .rs td.c-empty { grid-column: 1 / -1; }
    .rs input[type=number] { width: 100%; }
    .rs .actions { justify-content: stretch; }
    .rs .actions form, .rs .actions button { flex: 1; width: 100%; }
  }
</style>
@endpush

@section('content')
@php
    $stu = $sheet->student;
    $adm = $stu?->studentRecord?->admission_number;
    $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, '.', ''), '0'), '.');
    $label = fn ($k) => strlen($k) <= 3 ? strtoupper($k) : ucwords(str_replace('_', ' ', $k));
@endphp

<div class="rs">
    <div class="panel">
        <div class="head">
            <div>
                <h2>{{ $stu->name ?? 'Unknown student' }}</h2>
                <p>
                    @if($adm) Adm. No: {{ $adm }} &middot; @endif
                    {{ $sheet->schoolClass->name ?? '—' }}
                    &middot; {{ $sheet->term }} Term &middot; {{ $sheet->session }}
                </p>
            </div>
            <div class="links">
                <a href="{{ route('portal.admin.results.sheets') }}" class="btn btn-ghost btn-sm">&larr; Back</a>
                <a href="{{ route('portal.admin.results.subjects') }}" class="btn btn-ghost btn-sm">All subjects</a>
                <a href="{{ route('portal.admin.results.sheets.show', $sheet) }}" class="btn btn-ghost btn-sm">View</a>
                <a href="{{ route('portal.admin.results.sheets.print', $sheet) }}" target="_blank" class="btn btn-ghost btn-sm">Print</a>
            </div>
        </div>

        <div class="stats">
            <div class="stat"><b>{{ $stats['count'] }}</b><span>Subjects</span></div>
            <div class="stat"><b>{{ $fmt($stats['total']) }}</b><span>Total score</span></div>
            <div class="stat"><b>{{ $fmt($stats['average']) }}</b><span>Average</span></div>
        </div>

        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        @foreach($scoreKeys as $key)
                            <th>{{ $label($key) }}</th>
                        @endforeach
                        <th>Total</th>
                        <th>Grade</th>
                        <th style="text-align:right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        @php $formId = 'upd-' . $row['id']; @endphp
                        <tr>
                            <td class="c-name"><strong>{{ $row['name'] }}</strong></td>

                            @foreach($scoreKeys as $key)
                                <td data-label="{{ $label($key) }}">
                                    <input type="number" name="scores[{{ $key }}]" form="{{ $formId }}"
                                           value="{{ isset($row['scores'][$key]) && is_numeric($row['scores'][$key]) ? $fmt($row['scores'][$key]) : '' }}"
                                           min="0" max="100" step="any"
                                           aria-label="{{ $label($key) }} for {{ $row['name'] }}">
                                </td>
                            @endforeach

                            <td data-label="Total"><strong>{{ $fmt($row['total']) }}</strong></td>
                            <td data-label="Grade">{{ $row['grade'] ?? '—' }}</td>

                            <td class="c-action">
                                <div class="actions">
                                    <form id="{{ $formId }}" method="POST"
                                          action="{{ route('portal.admin.results.sheets.entries.update', [$sheet, $row['id']]) }}">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-gold btn-sm">Save</button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('portal.admin.results.sheets.entries.destroy', [$sheet, $row['id']]) }}"
                                          data-confirm="Delete {{ $row['name'] }} from this result? This cannot be undone.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="c-empty" colspan="{{ count($scoreKeys) + 4 }}">No subjects uploaded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', e => {
      e.preventDefault();
      Swal.fire({
        title: 'Are you sure?', text: form.dataset.confirm, icon: 'warning',
        showCancelButton: true, confirmButtonText: 'Yes, delete', confirmButtonColor: '#b91c1c'
      }).then(r => { if (r.isConfirmed) form.submit(); });
    });
  });

  @if(session('success'))
    Swal.fire({ icon: 'success', title: 'Done', text: @json(session('success')), timer: 2500, showConfirmButton: false });
  @endif

  @if($errors->any())
    Swal.fire({ icon: 'error', title: 'Not saved', text: @json($errors->first()) });
  @endif
</script>
@endsection