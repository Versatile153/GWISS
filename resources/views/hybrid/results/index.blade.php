@extends('layouts.hybrid-exam')

@section('title', 'Student Results')
@section('page_title', 'Student Results')
@section('page_sub', 'Total scores and printable report cards.')

@section('page_actions')
  <a href="{{ route('staff.hybrid.attempts.index') }}" class="btn btn-ghost">Grading queue</a>
  <a href="{{ route('staff.hybrid.papers.index') }}" class="btn btn-ghost">All papers</a>
@endsection

@section('content')
  <form method="GET" style="display:flex;gap:10px;margin-bottom:18px;max-width:520px">
    <input type="search" name="q" value="{{ $search }}" placeholder="Search by name or class" aria-label="Search by name or class" class="input">
    <button type="submit" class="btn btn-navy">Search</button>
  </form>

  <section class="panel">
    @if (count($results))
      <div class="tbl-wrap">
        <table class="tbl">
          <thead>
            <tr>
              <th>Student</th>
              <th>Term</th>
              <th>Exams</th>
              <th>Total score</th>
              <th>%</th>
              <th>Grade</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($results as $row)
              <tr>
                <td><span class="t-title">{{ $row['name'] }}</span><span class="t-sub">{{ $row['class'] }}</span></td>
                <td>{{ $row['label'] }}</td>
                <td>{{ $row['exams'] }}</td>
                <td><b>{{ $row['total'] }}</b> / {{ $row['max'] }}</td>
                <td>{{ $row['percent'] }}</td>
                <td><span class="tag">{{ $row['grade'] }}</span></td>
                <td class="t-end">
                  <a href="{{ route('staff.hybrid.results.show', ['user' => $row['user_id'], 'period' => $row['period']]) }}" class="btn btn-gold btn-sm">Report card</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="empty">
        <b>No results found</b>
        Results appear once exams have been graded.
      </div>
    @endif
  </section>
@endsection