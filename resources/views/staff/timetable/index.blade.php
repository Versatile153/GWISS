{{-- resources/views/staff/timetable/index.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'Manage Timetable')
@section('page_title', 'Timetable Manager')
@section('page_sub', 'Upload a CSV or Excel file, add slots manually, and review the weekly schedule.')

@section('page_actions')
  <a href="#upload" class="btn btn-gold">
    <svg class="i"><use href="#i-plus"/></svg> Upload CSV / Excel
  </a>
  <a href="#add-slot" class="btn btn-ghost">
    <svg class="i"><use href="#i-cal"/></svg> Add Slot
  </a>
  <a href="{{ route('timetable.template') }}" class="btn btn-ghost">
    <svg class="i"><use href="#i-file"/></svg> Download Template
  </a>
@endsection

@push('styles')
<style>
/* ---------------------------------------------------------------
   TIMETABLE — local styles (scoped by .tt- prefix, uses layout vars)
   --------------------------------------------------------------- */
.tt-grid-form{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
  gap:14px;
}
.tt-field{display:flex;flex-direction:column;gap:6px;min-width:0}
.tt-field label{
  font-size:.72rem;font-weight:700;letter-spacing:.08em;
  text-transform:uppercase;color:var(--muted);
}
.tt-field input[type="text"],
.tt-field input[type="time"],
.tt-field input[type="file"],
.tt-field select{
  width:100%;height:44px;padding:0 14px;
  border-radius:12px;border:1px solid var(--line);
  background:var(--bg-tint);color:var(--ink);
  font:inherit;font-size:.9rem;outline:0;
  transition:border-color .2s,background .2s,box-shadow .2s;
  appearance:none;-webkit-appearance:none;
}
.tt-field select{
  background-image:
    linear-gradient(45deg,transparent 50%,var(--muted) 50%),
    linear-gradient(135deg,var(--muted) 50%,transparent 50%);
  background-position:calc(100% - 18px) 50%, calc(100% - 13px) 50%;
  background-size:5px 5px,5px 5px;
  background-repeat:no-repeat;
  padding-right:36px;
}
.tt-field input:focus,
.tt-field select:focus{
  border-color:var(--brand-gold);
  background:var(--card);
  box-shadow:0 0 0 4px rgba(212,175,55,.14);
}
.tt-field input[type="file"]{
  padding:8px 12px;font-size:.82rem;line-height:2.4;cursor:pointer;
}
.tt-field input[type="file"]::file-selector-button{
  border:1px solid var(--line);background:var(--card);color:var(--ink);
  padding:6px 12px;border-radius:8px;margin-right:10px;
  font:inherit;font-size:.8rem;font-weight:600;cursor:pointer;
  transition:border-color .2s,background .2s;
}
.tt-field input[type="file"]::file-selector-button:hover{
  border-color:var(--brand-gold);
}

/* Checkbox pill */
.tt-check{
  display:inline-flex;align-items:center;gap:8px;
  padding:10px 14px;border-radius:12px;border:1px solid var(--line);
  background:var(--bg-tint);font-size:.85rem;font-weight:600;color:var(--ink);
  cursor:pointer;user-select:none;transition:border-color .2s,background .2s;
}
.tt-check:hover{border-color:var(--brand-gold)}
.tt-check input{accent-color:var(--brand-gold);width:16px;height:16px}

/* Upload card header with code hint */
.tt-upload-hint{
  display:inline-flex;align-items:center;gap:6px;
  padding:4px 10px;border-radius:8px;
  background:rgba(10,31,68,.06);color:var(--ink-soft);
  font-family:var(--mono);font-size:.72rem;
}
[data-theme="dark"] .tt-upload-hint{background:rgba(255,255,255,.06);color:var(--ink-soft)}

/* Small helper text under the file input */
.tt-help{
  margin:12px 2px 0;font-size:.78rem;color:var(--muted);line-height:1.5;
}

/* Weekly grid */
.tt-week{
  display:grid;
  grid-template-columns:repeat(6,minmax(0,1fr));
  gap:12px;
}
@media (max-width:1100px){ .tt-week{grid-template-columns:repeat(3,minmax(0,1fr))} }
@media (max-width:640px){  .tt-week{grid-template-columns:1fr} }

.tt-day{
  background:var(--bg-tint);
  border:1px solid var(--line);
  border-radius:14px;
  padding:12px;
  display:flex;flex-direction:column;gap:8px;
  min-height:80px;
}
.tt-day-h{
  display:flex;align-items:center;justify-content:space-between;
  padding:0 2px 8px;border-bottom:1px dashed var(--line);
  font-family:var(--head);font-weight:700;font-size:1.02rem;
  color:var(--brand-navy);
}
[data-theme="dark"] .tt-day-h{color:var(--ink)}
.tt-day-h span{
  font-family:var(--body);font-size:.68rem;font-weight:700;
  letter-spacing:.08em;text-transform:uppercase;
  color:var(--muted);
}
.tt-slot{
  position:relative;
  padding:10px 12px 10px 14px;
  border-radius:10px;border:1px solid var(--line);
  background:var(--card);
  box-shadow:var(--shadow-sm);
  border-left:3px solid var(--brand-gold);
  transition:transform .2s var(--ease),box-shadow .2s;
}
.tt-slot:hover{transform:translateY(-1px);box-shadow:var(--shadow-md)}
.tt-slot b{display:block;font-size:.86rem;color:var(--brand-navy);font-weight:600;line-height:1.3}
[data-theme="dark"] .tt-slot b{color:var(--ink)}
.tt-slot .tt-time{
  display:inline-flex;align-items:center;gap:5px;
  font-family:var(--mono);font-size:.7rem;color:var(--muted);
  margin-top:2px;
}
.tt-slot .tt-meta{
  display:flex;flex-wrap:wrap;gap:4px 10px;margin-top:6px;
  font-size:.72rem;color:var(--muted);
}
.tt-slot .tt-meta span{display:inline-flex;align-items:center;gap:4px}
.tt-slot .tt-meta svg{color:var(--brand-gold-deep)}

.tt-empty{
  font-size:.78rem;color:var(--muted);text-align:center;
  padding:10px 4px;font-style:italic;
}

/* Table cells */
.tt-table{width:100%;border-collapse:collapse;font-size:.88rem}
.tt-table th{
  text-align:left;padding:12px 14px;
  background:var(--bg-tint);color:var(--muted);
  font-size:.7rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;
  border-bottom:1px solid var(--line);
}
.tt-table td{
  padding:12px 14px;border-bottom:1px solid var(--line);
  color:var(--ink);vertical-align:middle;
}
.tt-table tbody tr:hover{background:color-mix(in srgb,var(--brand-gold) 5%,transparent)}
.tt-table tbody tr:last-child td{border-bottom:0}
.tt-pill{
  display:inline-flex;align-items:center;gap:6px;
  padding:3px 10px;border-radius:999px;
  background:rgba(212,175,55,.14);color:var(--brand-gold-deep);
  font-size:.72rem;font-weight:700;
}
[data-theme="dark"] .tt-pill{background:rgba(212,175,55,.18);color:var(--brand-gold-light)}
.tt-pill.time{
  background:rgba(10,31,68,.06);color:var(--brand-navy);
  font-family:var(--mono);font-weight:600;
}
[data-theme="dark"] .tt-pill.time{background:rgba(255,255,255,.06);color:var(--ink)}

.tt-delete{
  display:inline-flex;align-items:center;justify-content:center;gap:6px;
  height:36px;padding:0 14px;border-radius:10px;
  border:1px solid rgba(155,32,51,.28);
  background:rgba(155,32,51,.06);
  color:var(--brand-crimson);
  font-size:.8rem;font-weight:600;
  transition:background .2s,border-color .2s,transform .15s;
}
.tt-delete:hover{background:var(--brand-crimson);color:#fff;border-color:var(--brand-crimson)}
.tt-delete:active{transform:scale(.97)}

/* Class banner */
.tt-banner{
  display:flex;align-items:center;gap:14px;
  padding:18px 22px;margin-bottom:18px;
  background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft));
  color:#fff;border-radius:var(--r);
  border:1px solid rgba(212,175,55,.3);
  box-shadow:var(--shadow-md);
  position:relative;overflow:hidden;
}
.tt-banner::after{
  content:'';position:absolute;inset:0;
  background:radial-gradient(circle at 90% 0%,rgba(212,175,55,.28) 0,transparent 55%);
  pointer-events:none;
}
.tt-banner .tt-banner-ic{
  width:52px;height:52px;border-radius:14px;flex:none;
  display:grid;place-items:center;font-size:22px;
  background:rgba(212,175,55,.14);color:var(--brand-gold-light);
  border:1px solid rgba(212,175,55,.35);
  position:relative;z-index:1;
}
.tt-banner h3{
  font-family:var(--head);font-size:1.35rem;font-weight:700;
  line-height:1.1;margin:0;letter-spacing:-.01em;
  position:relative;z-index:1;
}
.tt-banner p{
  margin:4px 0 0;font-size:.82rem;color:var(--brand-cream);
  opacity:.8;position:relative;z-index:1;
}

/* Card header with count */
.tt-card-h .tt-count{
  display:inline-flex;align-items:center;justify-content:center;
  min-width:26px;height:22px;padding:0 8px;border-radius:999px;
  background:rgba(212,175,55,.18);color:var(--brand-gold-deep);
  font-size:.72rem;font-weight:800;margin-left:8px;
}
[data-theme="dark"] .tt-card-h .tt-count{color:var(--brand-gold-light)}

@media (max-width:640px){
  .tt-field input,.tt-field select{height:42px}
  .tt-banner{padding:14px 16px}
  .tt-banner h3{font-size:1.15rem}
  .tt-table th,.tt-table td{padding:10px 10px;font-size:.82rem}
  .tt-delete{height:34px;padding:0 10px;font-size:.75rem}
}
</style>
@endpush

@section('content')

  {{-- ============================================================
       FLASH MESSAGES
       ============================================================ --}}
  @if(session('status'))
    <div class="alert ok" role="status" style="margin-bottom:16px">
      ✓ {{ session('status') }}
    </div>
  @endif
  @if(session('success'))
    <div class="alert ok" role="status" style="margin-bottom:16px">
      ✓ {{ session('success') }}
    </div>
  @endif
  @if($errors->any())
    <div class="alert bad" role="alert" style="margin-bottom:16px">
      <div>
        <strong>Please fix the following:</strong>
        <ul style="margin:6px 0 0 18px">
          @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
      </div>
    </div>
  @endif

  {{-- ============================================================
       FILTER BAR
       ============================================================ --}}
  <form method="GET" class="card" style="padding:16px;margin-bottom:18px">
    <div class="tt-grid-form">
      <div class="tt-field">
        <label for="f-class">Class</label>
        <select id="f-class" name="class_id" onchange="this.form.submit()">
          <option value="">— Select —</option>
          @foreach($classes as $c)
            <option value="{{ $c->id }}" @selected($classId == $c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="tt-field">
        <label for="f-session">Session</label>
        <input id="f-session" type="text" name="session" value="{{ $session }}" placeholder="2026/2027">
      </div>
      <div class="tt-field">
        <label for="f-term">Term</label>
        <select id="f-term" name="term">
          @foreach(['First Term','Second Term','Third Term'] as $t)
            <option @selected($term === $t)>{{ $t }}</option>
          @endforeach
        </select>
      </div>
      <div class="tt-field" style="justify-content:flex-end">
        <label>&nbsp;</label>
        <button type="submit" class="btn btn-ghost" style="width:100%">
          <svg class="i"><use href="#i-search"/></svg> Apply
        </button>
      </div>
    </div>
  </form>

  @if($class)

    {{-- ============================================================
         CLASS BANNER
         ============================================================ --}}
    <div class="tt-banner">
      <div class="tt-banner-ic"><svg class="i"><use href="#i-users"/></svg></div>
      <div>
        <h3>{{ $class->name }}</h3>
        <p>{{ $session }} · {{ $term }} · {{ $slots->count() }} {{ Str::plural('slot', $slots->count()) }}</p>
      </div>
    </div>

    {{-- ============================================================
         UPLOAD CSV / EXCEL  (#upload anchor for sidebar deep link)
         ============================================================ --}}
    <div class="card" id="upload" style="margin-bottom:18px;scroll-margin-top:90px">
      <div class="card-h tt-card-h">
        <h2>
          <svg class="i" style="color:var(--brand-gold-deep);margin-right:6px"><use href="#i-file"/></svg>
          Upload CSV / Excel
        </h2>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
          <span class="tt-upload-hint">day, start_time, end_time, subject, teacher_email, room</span>
          <a href="{{ route('timetable.template') }}" class="btn btn-ghost" style="height:36px">
            <svg class="i"><use href="#i-file"/></svg> Download Template
          </a>
        </div>
      </div>
      <div class="card-b">
        <form method="POST" action="{{ route('staff.timetable.upload') }}" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="school_class_id" value="{{ $class->id }}">
          <input type="hidden" name="session" value="{{ $session }}">
          <input type="hidden" name="term" value="{{ $term }}">

          <div class="tt-grid-form">
            <div class="tt-field" style="grid-column:span 2">
              <label for="u-file">CSV or Excel file</label>
              <input id="u-file" type="file" name="file"
                     accept=".csv,.txt,.xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,text/csv"
                     required>
            </div>
            <div class="tt-field" style="justify-content:flex-end">
              <label>&nbsp;</label>
              <label class="tt-check" style="width:100%;justify-content:center">
                <input type="checkbox" name="replace" value="1"> Replace existing
              </label>
            </div>
            <div class="tt-field" style="justify-content:flex-end">
              <label>&nbsp;</label>
              <button type="submit" class="btn btn-gold" style="width:100%">
                <svg class="i"><use href="#i-plus"/></svg> Upload
              </button>
            </div>
          </div>

          <p class="tt-help">
            Accepted: <b>.xlsx, .xls, .csv</b> (max 5 MB). Two layouts work: a list with the headers
            <b>day, start_time, end_time, subject</b> (one lesson per row), or a weekly grid with
            Monday–Friday across the top and times like <b>8:00 AM - 8:40 AM</b> down the side.
            Subject names must match your Subjects list — the downloadable template already uses your own subjects.
          </p>
        </form>
      </div>
    </div>

    {{-- ============================================================
         ADD SLOT MANUALLY  (#add-slot anchor for page_actions)
         ============================================================ --}}
    <div class="card" id="add-slot" style="margin-bottom:18px;scroll-margin-top:90px">
      <div class="card-h tt-card-h">
        <h2>
          <svg class="i" style="color:var(--brand-gold-deep);margin-right:6px"><use href="#i-plus"/></svg>
          Add Slot
        </h2>
      </div>
      <div class="card-b">
        <form method="POST" action="{{ route('staff.timetable.store') }}">
          @csrf
          <input type="hidden" name="school_class_id" value="{{ $class->id }}">
          <input type="hidden" name="session" value="{{ $session }}">
          <input type="hidden" name="term" value="{{ $term }}">

          <div class="tt-grid-form">
            <div class="tt-field">
              <label for="s-day">Day</label>
              <select id="s-day" name="day" required>
                @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $d)
                  <option>{{ $d }}</option>
                @endforeach
              </select>
            </div>
            <div class="tt-field">
              <label for="s-start">Start</label>
              <input id="s-start" type="time" name="start_time" required>
            </div>
            <div class="tt-field">
              <label for="s-end">End</label>
              <input id="s-end" type="time" name="end_time" required>
            </div>
            <div class="tt-field">
              <label for="s-subject">Subject</label>
              <select id="s-subject" name="subject_id">
                <option value="">— Subject —</option>
                @foreach(($subjects ?? collect()) as $s)
                  <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="tt-field">
              <label for="s-staff">Teacher</label>
              <select id="s-staff" name="staff_id">
                <option value="">— Teacher —</option>
                @foreach(($teachers ?? collect()) as $u)
                  <option value="{{ $u->id }}">{{ $u->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="tt-field">
              <label for="s-room">Room</label>
              <input id="s-room" type="text" name="room" placeholder="Optional">
            </div>
            <div class="tt-field" style="justify-content:flex-end">
              <label>&nbsp;</label>
              <button class="btn btn-gold" type="submit" style="width:100%">
                <svg class="i"><use href="#i-plus"/></svg> Add Slot
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    {{-- ============================================================
         WEEKLY GRID  — grouped by day
         ============================================================ --}}
    @if($slots->count())
      @php
        $dayOrder = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
        $byDay = $slots->groupBy('day');
      @endphp
      <div class="card" style="margin-bottom:18px">
        <div class="card-h tt-card-h">
          <h2>
            <svg class="i" style="color:var(--brand-gold-deep);margin-right:6px"><use href="#i-cal"/></svg>
            Weekly View
          </h2>
        </div>
        <div class="card-b">
          <div class="tt-week">
            @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
              @php $daySlots = $byDay[$day] ?? collect(); @endphp
              <div class="tt-day">
                <div class="tt-day-h">{{ $day }} <span>{{ $daySlots->count() }}</span></div>
                @forelse($daySlots->sortBy('start_time') as $s)
                  <div class="tt-slot">
                    <b>{{ $s->subject->name ?? 'Untitled slot' }}</b>
                    <div class="tt-time">
                      <svg class="i" style="width:12px;height:12px"><use href="#i-clock"/></svg>
                      {{ substr($s->start_time,0,5) }}–{{ substr($s->end_time,0,5) }}
                    </div>
                    <div class="tt-meta">
                      @if($s->staff)
                        <span><svg class="i" style="width:12px;height:12px"><use href="#i-user"/></svg>{{ $s->staff->name }}</span>
                      @endif
                      @if($s->room)
                        <span><svg class="i" style="width:12px;height:12px"><use href="#i-home"/></svg>{{ $s->room }}</span>
                      @endif
                    </div>
                  </div>
                @empty
                  <div class="tt-empty">No classes</div>
                @endforelse
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    {{-- ============================================================
         SLOTS TABLE — full edit / delete
         ============================================================ --}}
    <div class="card">
      <div class="card-h tt-card-h">
        <h2>
          <svg class="i" style="color:var(--brand-gold-deep);margin-right:6px"><use href="#i-clipboard"/></svg>
          All Slots
          <span class="tt-count">{{ $slots->count() }}</span>
        </h2>
      </div>
      <div class="table-wrap">
        <table class="tt-table">
          <thead>
            <tr>
              <th>Day</th>
              <th>Time</th>
              <th>Subject</th>
              <th>Teacher</th>
              <th>Room</th>
              <th style="text-align:right">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($slots as $s)
              <tr>
                <td>
                  <span class="tt-pill">{{ $s->day }}</span>
                </td>
                <td>
                  <span class="tt-pill time">
                    {{ substr($s->start_time,0,5) }}–{{ substr($s->end_time,0,5) }}
                  </span>
                </td>
                <td>{{ $s->subject->name ?? '—' }}</td>
                <td>{{ $s->staff->name ?? '—' }}</td>
                <td>{{ $s->room ?? '—' }}</td>
                <td style="text-align:right">
                  <form method="POST" action="{{ route('staff.timetable.destroy', $s) }}" onsubmit="return confirm('Remove this slot?')">
                    @csrf @method('DELETE')
                    <button class="tt-delete" type="submit">
                      <svg class="i" style="width:14px;height:14px"><use href="#i-x"/></svg>
                      Delete
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="empty" style="padding:40px 20px">
                  <b>No slots yet</b>
                  Upload a CSV or Excel file, or add a slot above, to build this timetable.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  @else

    {{-- ============================================================
         EMPTY STATE — no class selected
         ============================================================ --}}
    <div class="card">
      <div class="card-b">
        <div class="empty" style="padding:60px 24px">
          <b>Select a class to begin</b>
          Choose a class from the filter above to manage its timetable.
        </div>
      </div>
    </div>

  @endif

@endsection