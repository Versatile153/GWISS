@extends('layouts.admin')

@section('title', 'Manage Subjects')
@section('role_name', 'Admin Portal')
@section('page_title', 'Manage Subjects')
@section('page_sub', 'View uploaded subjects, edit scores or delete a subject.')

@push('styles')
<style>
  .rs { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
  .rs * { box-sizing: border-box; }
  .rs .panel { background: var(--card); border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 2px 8px rgba(10,31,68,.04); overflow: hidden; }

  .rs .head { display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; flex-wrap: wrap; padding: 18px; }
  .rs .head h2 { margin: 0 0 2px; font-family: var(--head); font-size: 1.2rem; color: var(--ink); overflow-wrap: anywhere; }
  .rs .head p { margin: 0; font-size: .84rem; color: var(--muted); overflow-wrap: anywhere; }
  .rs .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }
  .rs .btn-sm { height: 40px; padding: 0 14px; font-size: .82rem; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; }

  .rs .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; padding: 0 18px 18px; }
  .rs .stat { background: var(--bg-tint); border: 1px solid var(--line); border-radius: 10px; padding: 10px 14px; }
  .rs .stat b { display: block; font-size: 1.15rem; color: var(--ink); }
  .rs .stat span { font-size: .72rem; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; font-weight: 700; }

  .rs .alert { margin: 0; padding: 12px 18px; font-size: .86rem; border-top: 1px solid var(--line); }
  .rs .alert-ok  { background: #ecfdf5; color: #065f46; }
  .rs .alert-err { background: #fef2f2; color: #991b1b; }
  .rs .alert-err ul { margin: 0; padding-left: 18px; }

  .rs .data-table { width: 100%; border-collapse: collapse; text-align: left; }
  .rs .data-table th { padding: 12px 18px; background: var(--bg-tint); font-size: .72rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; white-space: nowrap; }
  .rs .data-table td { padding: 12px 18px; border-top: 1px solid var(--line); font-size: .86rem; color: var(--ink); vertical-align: middle; }
  .rs .data-table tbody tr:hover { background: var(--bg-tint); }
  .rs .sub-name { font-weight: 600; overflow-wrap: anywhere; }
  .rs .col-action { text-align: right; }
  .rs .actions { display: inline-flex; gap: 8px; justify-content: flex-end; }

  .rs input[type=number] { width: 90px; height: 38px; padding: 0 10px; border-radius: 8px; border: 1px solid var(--line); background: var(--card); color: var(--ink); font-family: inherit; font-size: .88rem; outline: none; }
  .rs input[type=number]:focus { border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(212,175,55,.15); }
  .rs .max { font-size: .72rem; color: var(--muted); margin-left: 4px; text-transform: none; letter-spacing: 0; }

  .rs .grade { display: inline-flex; min-width: 28px; justify-content: center; padding: 3px 9px; border-radius: 6px; font-size: .78rem; font-weight: 700; background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
  .rs .grade-F { background: #fef2f2; color: #991b1b; border-color: #fecaca; }

  .rs .btn-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; border-radius: 10px; cursor: pointer; font-family: inherit; font-weight: 600; }
  .rs .btn-danger:hover { background: #fee2e2; }

  .rs .empty { padding: 48px 20px; text-align: center; color: var(--muted); font-size: .9rem; }
  .rs .empty h3 { margin: 0 0 4px; font-family: var(--head); font-size: 1.15rem; color: var(--ink); }

  @media (max-width: 900px) {
    .rs .data-table th, .rs .data-table td { padding: 11px 12px; }
  }

  /* ---------- Phone: rows become cards ---------- */
  @media (max-width: 640px) {
    .rs .stats { padding: 0 12px 12px; gap: 8px; }
    .rs .head { padding: 14px 12px; }
    .rs .head .btn { width: 100%; }

    .rs .data-table, .rs .data-table tbody, .rs .data-table tr, .rs .data-table td { display: block; width: 100%; }
    .rs .data-table thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }

    .rs .data-table tbody tr {
      display: grid; grid-template-columns: 1fr 1fr; gap: 10px 12px; align-items: end;
      padding: 14px; border-top: 1px solid var(--line);
    }
    .rs .data-table tbody tr:first-child { border-top: 0; }
    .rs .data-table tbody tr:hover { background: transparent; }
    .rs .data-table td { padding: 0; border: 0; }

    .rs td.c-name  { grid-column: 1 / -1; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
    .rs td.c-ca::before, .rs td.c-exam::before { content: attr(data-label); display: block; font-size: .72rem; color: var(--muted); margin-bottom: 4px; }
    .rs td.c-total { grid-column: 1 / -1; display: flex; justify-content: space-between; color: var(--muted); font-size: .84rem; }
    .rs td.c-total::before { content: 'Total'; }
    .rs td.c-total span { color: var(--ink); font-weight: 700; }
    .rs td.c-grade { display: none; }
    .rs td.c-action { grid-column: 1 / -1; }
    .rs td.c-action .actions { display: grid; grid-template-columns: 1fr 1fr; width: 100%; }
    .rs td.c-action .btn { width: 100%; height: 42px; }
    .rs input[type=number] { width: 100%; height: 42px; }
    .rs .grade-inline { display: inline-flex !important; }
  }
  .rs .grade-inline { display: none; }
</style>
@endpush

@section('content')
@php
    $stu = $card->student;
    $adm = $stu?->studentRecord?->admission_number;
    $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 1), '0'), '.');
@endphp

<div class="rs">
    <div class="panel">

        <div class="head">
            <div>
                <h2>{{ $stu ? $stu->studentName() : 'Unknown student' }}</h2>
                <p>
                    @if($adm) Adm. No: <span class="mono">{{ $adm }}</span> &middot; @endif
                    {{ $card->sheet?->term }} &middot; {{ $card->sheet?->session }}
                    &middot; Serial: <span class="mono">{{ $card->serial }}</span>
                </p>
            </div>
            <a href="{{ route('portal.admin.results.cards') }}" class="btn btn-ghost btn-sm">&larr; Back to cards</a>
        </div>

        <div class="stats">
            <div class="stat"><b>{{ $stats['count'] }}</b><span>Subjects</span></div>
            <div class="stat"><b>{{ $fmt($stats['total']) }}</b><span>Total score</span></div>
            <div class="stat"><b>{{ $fmt($stats['average']) }}</b><span>Average</span></div>
        </div>

        @if(session('success'))
            <div class="alert alert-ok" role="status">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-err" role="alert">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">Subject</th>
                    <th scope="col">CA <span class="max">/ {{ $maxCa }}</span></th>
                    <th scope="col">Exam <span class="max">/ {{ $maxExam }}</span></th>
                    <th scope="col">Total</th>
                    <th scope="col">Grade</th>
                    <th scope="col" class="col-action">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    @php $formId = 'upd-' . $row['id']; @endphp
                    <tr>
                        <td class="c-name">
                            <span class="sub-name">{{ $row['name'] }}</span>
                            @if($row['grade'])
                                <span class="grade grade-inline {{ $row['grade'] === 'F' ? 'grade-F' : '' }}">{{ $row['grade'] }}</span>
                            @endif
                        </td>

                        <td class="c-ca" data-label="CA (max {{ $maxCa }})">
                            <input type="number" name="ca" form="{{ $formId }}"
                                   value="{{ $fmt($row['ca']) }}"
                                   min="0" max="{{ $maxCa }}" step="0.5" required
                                   aria-label="CA score for {{ $row['name'] }}">
                        </td>

                        <td class="c-exam" data-label="Exam (max {{ $maxExam }})">
                            <input type="number" name="exam" form="{{ $formId }}"
                                   value="{{ $fmt($row['exam']) }}"
                                   min="0" max="{{ $maxExam }}" step="0.5" required
                                   aria-label="Exam score for {{ $row['name'] }}">
                        </td>

                        <td class="c-total"><span>{{ $fmt($row['total']) }}</span></td>

                        <td class="c-grade">
                            @if($row['grade'])
                                <span class="grade {{ $row['grade'] === 'F' ? 'grade-F' : '' }}">{{ $row['grade'] }}</span>
                            @else
                                &mdash;
                            @endif
                        </td>

                        <td class="c-action col-action">
                            <div class="actions">
                                <form id="{{ $formId }}" method="POST"
                                      action="{{ route('portal.admin.results.cards.subjects.update', [$card, $row['id']]) }}">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-gold btn-sm">Save</button>
                                </form>

                                <form method="POST"
                                      action="{{ route('portal.admin.results.cards.subjects.destroy', [$card, $row['id']]) }}"
                                      onsubmit="return confirm('Delete {{ e($row['name']) }} from this result? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty">
                                <h3>No subjects uploaded</h3>
                                No subject scores have been uploaded for this result sheet yet.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection