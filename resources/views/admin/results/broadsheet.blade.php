@extends('layouts.admin')

@section('title', 'Broadsheet')
@section('page_title', 'Broadsheet')
@section('page_sub', 'Class results for one term')

@push('styles')
<style>
  .bs-filter{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
  .bs-filter select{height:40px;padding:0 12px;border:1px solid var(--line);border-radius:8px;background:var(--card)}
  .bs{background:#fff;color:#111;padding:16px;border:1px solid var(--line);border-radius:12px;min-width:0}
  .bs h2,.bs p{text-align:center;margin:0 0 4px}
  .bs-scroll{overflow-x:auto;margin-top:12px}
  .bs table{width:100%;border-collapse:collapse;font-size:.76rem}
  .bs th,.bs td{border:1px solid #999;padding:5px 6px;text-align:center}
  .bs th.sub{writing-mode:vertical-rl;transform:rotate(180deg);height:150px;text-align:left}
  .bs td.name{text-align:left;white-space:nowrap}
  @media print{
    @page{size:A4 landscape;margin:8mm}
    body *{visibility:hidden}
    .bs,.bs *{visibility:visible}
    .bs{position:absolute;left:0;top:0;width:100%;border:0;padding:0}
    .bs-scroll{overflow:visible}
    .bs table{font-size:8px}
    .bs th,.bs td{padding:2px 3px}
  }
</style>
@endpush

@section('content')
<form method="GET" action="{{ route('portal.admin.results.broadsheet') }}" class="bs-filter">
    <select name="class_id" required>
        <option value="">Select class</option>
        @foreach($classes as $c)
            <option value="{{ $c->id }}" @selected(request('class_id') == $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
    <select name="term" required>
        <option value="">Select term</option>
        @foreach(['First', 'Second', 'Third'] as $t)
            <option value="{{ $t }}" @selected(request('term') === $t)>{{ $t }} Term</option>
        @endforeach
    </select>
    <select name="session" required>
        <option value="">Select session</option>
        @foreach($sessions as $s)
            <option value="{{ $s }}" @selected(request('session') === $s)>{{ $s }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-gold">Show</button>
    @if($rows->isNotEmpty())
        <button type="button" class="btn btn-ghost" onclick="window.print()">Print / Save PDF</button>
    @endif
</form>

@if($rows->isNotEmpty())
<div class="bs">
    <h2>God's Wisdom International Secondary School</h2>
    <p><strong>BROADSHEET:</strong> {{ $class->name ?? '' }} &middot; {{ request('term') }} Term &middot; {{ request('session') }}</p>

    <div class="bs-scroll">
        <table>
            <thead>
                <tr>
                    <th>S/N</th>
                    <th>Student</th>
                    <th>Adm. No.</th>
                    @foreach($subjects as $subject)
                        <th class="sub">{{ $subject }}</th>
                    @endforeach
                    <th>Total</th>
                    <th>Average</th>
                    <th>Position</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="name">{{ $row['name'] }}</td>
                        <td>{{ $row['admission'] }}</td>
                        @foreach($subjects as $subject)
                            <td>{{ $row['scores'][$subject] ?? '-' }}</td>
                        @endforeach
                        <td><strong>{{ $row['total'] }}</strong></td>
                        <td>{{ number_format($row['average'], 2) }}</td>
                        <td>{{ $row['position'] }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3"><strong>Subject average</strong></td>
                    @foreach($subjects as $subject)
                        <td><strong>{{ $subjectAverages[$subject] }}</strong></td>
                    @endforeach
                    <td colspan="3"></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@elseif(request()->filled(['class_id', 'term', 'session']))
    <p>No results found for this class, term and session.</p>
@else
    <p>Select a class, term and session to view the broadsheet.</p>
@endif
@endsection