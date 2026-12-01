{{-- Save as resources/views/admin/academics/classes.blade.php --}}
@extends('layouts.admin')

@section('title', 'Classes')
@section('page_title', 'Manage Classes')
@section('page_sub', 'Add classes and assign teachers to them')

@push('styles')
<style>
/* Add class form */
.class-form{
  display:grid;
  grid-template-columns:1fr 180px auto;
  gap:12px;
  align-items:end;
}
.class-form .field{min-width:0;}
.class-form label{
  font-size:.72rem;font-weight:700;display:block;margin-bottom:6px;
  text-transform:uppercase;color:var(--muted);letter-spacing:.05em;
}
.class-form input,
.class-form select{
  width:100%;height:44px;padding:0 14px;border-radius:11px;
  border:1px solid var(--line);background:var(--bg-tint);color:var(--ink);
  font:inherit;font-size:.92rem;outline:0;
  transition:border-color .2s,background .2s,box-shadow .2s;
}
.class-form input:focus,
.class-form select:focus{
  border-color:var(--brand-gold);
  background:var(--card);
  box-shadow:0 0 0 4px rgba(201,162,39,.14);
}
.class-form .btn{height:44px;white-space:nowrap;}

/* Table wrapper — horizontal scroll on small screens */
.table-wrap{
  width:100%;
  overflow-x:auto;
  -webkit-overflow-scrolling:touch;
  border-radius:0 0 var(--r) var(--r);
}
.table-wrap table{
  width:100%;
  border-collapse:collapse;
  min-width:900px;
}
.table-wrap thead tr{
  background:var(--bg-tint);
  border-bottom:1px solid var(--line);
}
.table-wrap th{
  padding:12px 20px;
  text-align:left;
  font-size:.72rem;
  color:var(--muted);
  text-transform:uppercase;
  letter-spacing:.05em;
  font-weight:700;
  white-space:nowrap;
}
.table-wrap th:last-child{text-align:right;}
.table-wrap tbody tr{
  border-bottom:1px solid var(--line);
  transition:background .2s;
}
.table-wrap tbody tr:hover{background:var(--bg-tint);}
.table-wrap tbody tr:last-child{border-bottom:0;}
.table-wrap td{
  padding:12px 20px;
  font-size:.88rem;
  color:var(--ink-soft);
  vertical-align:top;
}
.table-wrap td:first-child{font-weight:600;color:var(--ink);}
.table-wrap td:last-child{text-align:right;}
.table-wrap .pill-level{
  display:inline-block;padding:3px 10px;border-radius:6px;
  background:var(--bg-tint);font-size:.78rem;color:var(--ink-soft);
  white-space:nowrap;
}
.table-wrap .btn-danger-sm{
  display:inline-flex;align-items:center;gap:6px;
  padding:6px 12px;font-size:.78rem;font-weight:600;
  color:var(--brand-crimson);background:rgba(139,30,45,.08);
  border:1px solid rgba(139,30,45,.25);border-radius:8px;
  transition:background .2s,border-color .2s,transform .15s;
}
.table-wrap .btn-danger-sm:hover{
  background:rgba(139,30,45,.14);border-color:var(--brand-crimson);
}
.table-wrap .btn-danger-sm:active{transform:scale(.96);}
.table-wrap .empty-row td{
  padding:40px;text-align:center;color:var(--muted);
}

/* Assigned teachers */
.teacher-cell{min-width:380px;}
.teacher-chips{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px;}
.teacher-chip{
  display:inline-flex;align-items:center;gap:6px;
  padding:3px 4px 3px 10px;border-radius:999px;
  background:var(--bg-tint);border:1px solid var(--line);
  font-size:.78rem;color:var(--ink);font-weight:600;white-space:nowrap;
}
.teacher-chip .chip-subject{
  font-weight:500;color:var(--muted);
}
.teacher-chip form{display:inline;margin:0;}
.teacher-chip button{
  width:20px;height:20px;border-radius:50%;border:0;cursor:pointer;
  background:rgba(139,30,45,.1);color:var(--brand-crimson);
  font-size:.9rem;line-height:1;display:grid;place-items:center;
  transition:background .2s;
}
.teacher-chip button:hover{background:rgba(139,30,45,.22);}
.no-teacher{font-size:.8rem;color:var(--muted);font-style:italic;}

.assign-form{display:flex;gap:6px;align-items:center;flex-wrap:wrap;}
.assign-form select{
  height:34px;padding:0 10px;border-radius:8px;min-width:0;flex:1 1 130px;
  border:1px solid var(--line);background:var(--bg-tint);color:var(--ink);
  font:inherit;font-size:.8rem;outline:0;
}
.assign-form select:focus{border-color:var(--brand-gold);}
.assign-form .btn-assign{
  height:34px;padding:0 14px;border-radius:8px;border:0;cursor:pointer;
  background:var(--brand-navy);color:#fff;font-size:.78rem;font-weight:600;
  white-space:nowrap;transition:transform .15s,opacity .2s;
}
.assign-form .btn-assign:hover{opacity:.9;}
.assign-form .btn-assign:active{transform:scale(.96);}
.all-assigned{font-size:.76rem;color:var(--muted);}

/* Flash messages */
.flash{padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:.88rem;}
.flash-ok{background:rgba(34,139,84,.1);border:1px solid rgba(34,139,84,.3);color:#1d6b43;}
.flash-err{background:rgba(139,30,45,.08);border:1px solid rgba(139,30,45,.25);color:var(--brand-crimson);}

/* Responsive */
@media (max-width:720px){
  .class-form{grid-template-columns:1fr 1fr;gap:10px;}
  .class-form .field:nth-child(1){grid-column:1 / -1;}
  .class-form .btn{grid-column:1 / -1;}
  .table-wrap th,
  .table-wrap td{padding:10px 14px;font-size:.82rem;}
}
@media (max-width:480px){
  .class-form{grid-template-columns:1fr;}
  .card-h{flex-wrap:wrap;gap:10px;}
  .table-wrap th,
  .table-wrap td{padding:10px 12px;}
}
</style>
@endpush

@section('content')

@if(session('status'))
  <div class="flash flash-ok">{{ session('status') }}</div>
@endif
@if($errors->any())
  <div class="flash flash-err">{{ $errors->first() }}</div>
@endif

<div class="card" style="margin-bottom:20px;">
  <div class="card-h"><h2>Add New Class</h2></div>
  <div class="card-b">
    <form method="POST" action="{{ route('portal.admin.classes.store') }}" class="class-form">
      @csrf
      <div class="field">
        <label>Class Name</label>
        <input type="text" name="name" placeholder="e.g. JSS 1A" required>
      </div>
      <div class="field">
        <label>Level</label>
        <select name="level" required>
          <option value="JSS">JSS</option>
          <option value="SSS">SSS</option>
        </select>
      </div>
      <button type="submit" class="btn btn-gold">Add Class</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-h"><h2>Existing Classes ({{ $classes->count() }})</h2></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Class</th>
          <th>Level</th>
          <th>Students</th>
          <th>Teachers &amp; Subjects</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($classes as $class)
          @php
            $classAssignments = $assignments->get($class->id, collect());
            // Subjects linked to this class; fall back to every subject if none are linked yet
            $subjectOptions = $class->subjects->isNotEmpty()
                ? $class->subjects->pluck('name')->sort()->values()
                : $allSubjects;
          @endphp
          <tr>
            <td>{{ $class->name }}</td>
            <td><span class="pill-level">{{ $class->level }}</span></td>
            <td>{{ $class->students_count }}</td>
            <td class="teacher-cell">
              {{-- Currently assigned teachers (one chip per teacher + subject) --}}
              <div class="teacher-chips">
                @forelse($classAssignments as $row)
                  <span class="teacher-chip">
                    {{ $row->name }} <span class="chip-subject">· {{ $row->subject }}</span>
                    <form method="POST"
                          action="{{ route('portal.admin.classes.staff.unassign', [$class->id, $row->user_id]) }}"
                          onsubmit="return confirm('Remove {{ addslashes($row->name) }} ({{ addslashes($row->subject) }}) from {{ addslashes($class->name) }}?');">
                      @csrf @method('DELETE')
                      <input type="hidden" name="subject" value="{{ $row->subject }}">
                      <button type="submit" title="Remove" aria-label="Remove {{ $row->name }} from {{ $row->subject }}">&times;</button>
                    </form>
                  </span>
                @empty
                  <span class="no-teacher">No teacher assigned</span>
                @endforelse
              </div>

              {{-- Assign a teacher to a subject in this class --}}
              @if($staffMembers->isEmpty())
                <span class="all-assigned">No staff accounts exist yet.</span>
              @elseif($subjectOptions->isEmpty())
                <span class="all-assigned">Add subjects first (Academics → Subjects), then assign teachers.</span>
              @else
                <form method="POST" action="{{ route('portal.admin.classes.staff.assign', $class->id) }}" class="assign-form">
                  @csrf
                  <select name="user_id" required aria-label="Choose a teacher for {{ $class->name }}">
                    <option value="" disabled selected>Select teacher…</option>
                    @foreach($staffMembers as $member)
                      <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                  </select>
                  <select name="subject" required aria-label="Choose a subject for {{ $class->name }}">
                    <option value="" disabled selected>Select subject…</option>
                    @foreach($subjectOptions as $subjectName)
                      <option value="{{ $subjectName }}">{{ $subjectName }}</option>
                    @endforeach
                  </select>
                  <button type="submit" class="btn-assign">Assign</button>
                </form>
              @endif
            </td>
            <td>
              <form method="POST" action="{{ route('portal.admin.classes.destroy', $class) }}" style="display:inline;" onsubmit="return confirm('Delete this class? Students will be unassigned.');">
                @csrf @method('DELETE')
                <button type="submit" class="btn-danger-sm">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr class="empty-row">
            <td colspan="5">No classes yet. Add one above.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection