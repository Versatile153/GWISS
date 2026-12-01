@extends('layouts.admin')

@section('title', 'Edit Mid-Term Results')
@section('page_title', 'Edit Mid-Term Results')

@section('page_sub')
    Update scores for {{ $student->name ?? 'Student' }}
@endsection

@section('content')
<div class="card" style="max-width: 800px;">
  <div class="card-h">
    <h2>{{ $student->name ?? 'Student' }} ({{ $student->admission_number ?? 'N/A' }})</h2>
  </div>
  
  <div class="card-b">
    <form method="POST" action="{{ route('portal.admin.results.midterm.update', $studentId) }}">
      @csrf
      @method('PUT')

      <div class="table-wrap" style="margin-bottom: 20px;">
        <table style="width:100%; border-collapse:collapse;">
          <thead>
            <tr style="background:var(--bg-tint); border-bottom:1px solid var(--line);">
              <th style="padding:12px; text-align:left; font-size:.72rem; color:var(--muted); text-transform:uppercase;">Subject</th>
              <th style="padding:12px; text-align:center; font-size:.72rem; color:var(--muted); text-transform:uppercase;">TMA</th>
              <th style="padding:12px; text-align:center; font-size:.72rem; color:var(--muted); text-transform:uppercase;">CAT 1</th>
              {{-- Uncomment these if you are using CAT 2 and EXAM --}}
              {{-- <th style="padding:12px; text-align:center; font-size:.72rem; color:var(--muted); text-transform:uppercase;">CAT 2</th> --}}
              {{-- <th style="padding:12px; text-align:center; font-size:.72rem; color:var(--muted); text-transform:uppercase;">EXAM</th> --}}
            </tr>
          </thead>
          <tbody>
            @foreach($results as $result)
              <tr style="border-bottom:1px solid var(--line);">
                <td style="padding:12px; font-weight:600;">{{ $result->subject }}</td>
                
                {{-- TMA Input (Removed max="10") --}}
                <td style="padding:12px; text-align:center;">
                  <input type="number" step="0.01" min="0" name="scores[{{ $result->id }}][tma]" value="{{ $result->tma }}" 
                         style="width: 80px; padding: 8px; border: 1px solid var(--line); border-radius: 8px; text-align: center;">
                </td>
                
                {{-- CAT 1 Input (Removed max="10") --}}
                <td style="padding:12px; text-align:center;">
                  <input type="number" step="0.01" min="0" name="scores[{{ $result->id }}][cat_1]" value="{{ $result->cat_1 }}" 
                         style="width: 80px; padding: 8px; border: 1px solid var(--line); border-radius: 8px; text-align: center;">
                </td>
                
                {{-- Uncomment these if you are using CAT 2 and EXAM in your table --}}
                {{-- 
                <td style="padding:12px; text-align:center;">
                  <input type="number" step="0.01" min="0" name="scores[{{ $result->id }}][cat_2]" value="{{ $result->cat_2 ?? 0 }}" 
                         style="width: 80px; padding: 8px; border: 1px solid var(--line); border-radius: 8px; text-align: center;">
                </td>
                <td style="padding:12px; text-align:center;">
                  <input type="number" step="0.01" min="0" name="scores[{{ $result->id }}][exam]" value="{{ $result->exam ?? 0 }}" 
                         style="width: 80px; padding: 8px; border: 1px solid var(--line); border-radius: 8px; text-align: center;">
                </td>
                --}}
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div style="display: flex; gap: 10px;">
        <button type="submit" class="btn btn-gold">Save Changes</button>
        <a href="{{ route('portal.admin.results.midterm') }}" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection