@extends('layouts.dashboard')

@section('title', 'Edit Score')
@section('page_title', 'Edit Score')
@section('page_sub', 'Update a single subject score for this student')

@section('content')
<div class="card" style="max-width:600px; margin:0 auto;">
  <div class="card-h"><h2>Edit Score</h2></div>
  <div class="card-b" style="padding:24px;">

    {{-- Score Info --}}
    <div style="background:var(--bg-tint); padding:16px; border-radius:12px; margin-bottom:20px;">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; font-size:.88rem;">
        <div>
          <span style="display:block; font-size:.68rem; font-weight:700; text-transform:uppercase; color:var(--muted); letter-spacing:.05em; margin-bottom:2px;">Student</span>
          <strong style="color:var(--ink);">{{ $score->student->name ?? 'Unknown' }}</strong>
        </div>
        <div>
          <span style="display:block; font-size:.68rem; font-weight:700; text-transform:uppercase; color:var(--muted); letter-spacing:.05em; margin-bottom:2px;">Subject</span>
          <strong style="color:var(--ink);">{{ $score->subject }}</strong>
        </div>
        <div>
          <span style="display:block; font-size:.68rem; font-weight:700; text-transform:uppercase; color:var(--muted); letter-spacing:.05em; margin-bottom:2px;">Term</span>
          <span style="color:var(--ink);">{{ $score->term }}</span>
        </div>
        <div>
          <span style="display:block; font-size:.68rem; font-weight:700; text-transform:uppercase; color:var(--muted); letter-spacing:.05em; margin-bottom:2px;">Session</span>
          <span style="color:var(--ink);">{{ $score->session }}</span>
        </div>
      </div>
    </div>

    @if($errors->any())
      <div class="alert bad" style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:14px; border-radius:10px; margin-bottom:16px;">
        <ul style="margin:0; padding-left:20px; font-size:.85rem;">
          @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
        </ul>
      </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('staff.results.update', $score->id) }}" style="display:grid; gap:16px;">
      @csrf @method('PUT')

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div>
          <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">CA1 (max 5)</label>
          <input type="number" name="ca1" value="{{ old('ca1', $score->ca1) }}" min="0" max="5" step="0.01" required
                 style="width:100%; height:44px; padding:0 12px; border-radius:10px; border:1px solid var(--line); background:var(--bg); color:var(--ink); font-size:.95rem;">
        </div>
        <div>
          <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">CA2 (max 5)</label>
          <input type="number" name="ca2" value="{{ old('ca2', $score->ca2) }}" min="0" max="5" step="0.01" required
                 style="width:100%; height:44px; padding:0 12px; border-radius:10px; border:1px solid var(--line); background:var(--bg); color:var(--ink); font-size:.95rem;">
        </div>
      </div>

      <div>
        <label style="display:block; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:4px;">Exam (max 60)</label>
        <input type="number" name="exam" value="{{ old('exam', $score->exam) }}" min="0" max="60" step="0.01" required
               style="width:100%; height:44px; padding:0 12px; border-radius:10px; border:1px solid var(--line); background:var(--bg); color:var(--ink); font-size:.95rem;">
      </div>

      <div style="padding:14px 16px; background:rgba(10,31,68,.04); border-radius:10px;">
        <span style="font-size:.75rem; font-weight:700; text-transform:uppercase; color:var(--muted);">Current Total:</span>
        <strong style="font-size:1.3rem; color:var(--brand-navy); margin-left:8px;">{{ $score->total }}</strong>
        <span style="font-size:.8rem; color:var(--muted);">/ 70</span>
      </div>

      <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:8px;">
        <a href="{{ route('staff.results', ['class_id' => $score->school_class_id]) }}" class="btn btn-ghost">Cancel</a>
        <button type="submit" class="btn btn-gold">Save Changes</button>
      </div>
    </form>

  </div>
</div>
@endsection