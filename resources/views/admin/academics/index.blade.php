@extends('layouts.admin')

@section('title', 'Academics')
@section('page_title', 'Academics Overview')
@section('page_sub', 'Classes, subjects, attendance, and results at a glance')

@push('styles')
<style>
/* Stat cards */
.acad-stats{
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(180px, 1fr));
  gap:16px;
  margin-bottom:24px;
}
.acad-stat{
  padding:20px;
  position:relative;
  overflow:hidden;
  transition:transform .25s var(--ease), box-shadow .25s, border-color .25s;
}
.acad-stat:hover{
  transform:translateY(-3px);
  box-shadow:var(--shadow-md);
  border-color:var(--line-strong);
}
.acad-stat::after{
  content:'';position:absolute;right:-24px;top:-24px;width:80px;height:80px;border-radius:50%;
  background:radial-gradient(circle,rgba(201,162,39,.10),transparent 70%);
  pointer-events:none;
}
.acad-stat p{
  font-size:.72rem;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;
  font-weight:700;margin:0 0 8px;
}
.acad-stat b{
  font-family:var(--head);font-size:2.4rem;color:var(--brand-navy);
  display:block;line-height:1;letter-spacing:-.02em;
}
[data-theme="dark"] .acad-stat b{color:var(--ink)}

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
  min-width:500px;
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
  vertical-align:middle;
}
.table-wrap td:first-child{font-weight:600;color:var(--ink);}
.table-wrap .pill-level{
  display:inline-block;
  padding:3px 10px;
  border-radius:6px;
  background:var(--bg-tint);
  font-size:.78rem;
  color:var(--ink-soft);
  white-space:nowrap;
}
.table-wrap .empty-row td{
  padding:30px;
  text-align:center;
  color:var(--muted);
}

/* Responsive */
@media (max-width:720px){
  .acad-stats{grid-template-columns:repeat(2,1fr);gap:12px;}
  .acad-stat{padding:16px;}
  .acad-stat b{font-size:1.9rem;}
  .acad-stat p{font-size:.68rem;}
  .table-wrap th,
  .table-wrap td{padding:10px 14px;font-size:.82rem;}
}
@media (max-width:480px){
  .acad-stats{grid-template-columns:1fr 1fr;gap:10px;}
  .acad-stat{padding:14px;}
  .acad-stat b{font-size:1.7rem;}
  .table-wrap th,
  .table-wrap td{padding:10px 12px;}
  .card-h{flex-wrap:wrap;gap:10px;}
  .card-h .btn{width:100%;justify-content:center;}
}
</style>
@endpush

@section('content')
<div class="acad-stats">
  <div class="card acad-stat">
    <p>Classes</p>
    <b>{{ $stats['classes'] }}</b>
  </div>
  <div class="card acad-stat">
    <p>Students</p>
    <b>{{ $stats['students'] }}</b>
  </div>
  <div class="card acad-stat">
    <p>Subjects</p>
    <b>{{ $stats['subjects'] }}</b>
  </div>
  <div class="card acad-stat">
    <p>Marked Today</p>
    <b>{{ $stats['attendance_today'] }}</b>
  </div>
</div>

<div class="card">
  <div class="card-h">
    <h2>Classes at a Glance</h2>
    <a href="{{ route('portal.admin.academics.classes') }}" class="btn btn-ghost">Manage Classes</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Class</th>
          <th>Level</th>
          <th>Students</th>
        </tr>
      </thead>
      <tbody>
        @forelse($classes as $class)
          <tr>
            <td>{{ $class->name }}</td>
            <td><span class="pill-level">{{ $class->level }}</span></td>
            <td>{{ $class->students_count }}</td>
          </tr>
        @empty
          <tr class="empty-row">
            <td colspan="3">No classes yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection