@extends('layouts.admin')

@section('title', 'CBT Approvals')
@section('page_title', 'CBT Exam Approvals')
@section('page_sub', 'Review, edit and publish exams submitted by staff')

@push('styles')
<style>
  .ex-th{ padding:14px 20px; text-align:left; font-size:.75rem; text-transform:uppercase; letter-spacing:.08em; color:var(--muted); }
  .ex-td{ padding:14px 20px; vertical-align:middle; }
  .ex-sm{ padding:6px 12px; font-size:.75rem; min-height:32px; }
  .ex-badge{ padding:4px 8px; border-radius:6px; font-size:.75rem; font-weight:700; white-space:nowrap; }
  .ex-badge.pending{ background:#fffbeb; color:#92400e; }
  .ex-badge.approved{ background:#ecfdf5; color:#065f46; }
  .ex-badge.rejected{ background:#fef2f2; color:#991b1b; }
  .ex-actions{ display:flex; gap:6px; justify-content:flex-end; flex-wrap:wrap; }
  .ex-reason{ font-size:.75rem; color:var(--muted); margin-top:4px; max-width:340px; }
  .btn-danger-ghost{ color:var(--brand-crimson); border-color:#fecaca; }
  [data-theme="dark"] .btn-danger-ghost{ color:#f08a97; border-color:rgba(240,138,151,.35); }
</style>
@endpush

@section('content')
<div class="card" style="overflow:hidden">
  <div class="table-wrap" style="overflow-x:auto">
    <table style="width:100%; border-collapse:collapse; min-width:720px">
      <thead>
        <tr style="background:var(--bg-tint); border-bottom:1px solid var(--line)">
          <th class="ex-th">Exam</th>
          <th class="ex-th">Staff</th>
          <th class="ex-th">Status</th>
          <th class="ex-th" style="text-align:right">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($exams as $exam)
          <tr style="border-bottom:1px solid var(--line)">
            <td class="ex-td">
              <a href="{{ route('portal.admin.exams.show', $exam) }}" style="text-decoration:none"><b>{{ $exam->title }}</b></a><br>
              <span style="font-size:.75rem; color:var(--muted)">{{ $exam->subject }} ¡¤ {{ $exam->schoolClass->name ?? '¡ª' }}</span>
            </td>
            <td class="ex-td">{{ $exam->staff->name ?? '¡ª' }}</td>
            <td class="ex-td">
              @if ($exam->status === 'pending')
                <span class="ex-badge pending">Pending Review</span>
              @elseif ($exam->status === 'approved')
                <span class="ex-badge approved">Approved</span>
              @else
                <span class="ex-badge rejected">Rejected</span>
                @if ($exam->admin_feedback)<div class="ex-reason">{{ $exam->admin_feedback }}</div>@endif
              @endif
            </td>
            <td class="ex-td">
              <div class="ex-actions">
                <a href="{{ route('portal.admin.exams.show', $exam) }}" class="btn btn-ghost ex-sm">View</a>

                @if ($exam->status === 'pending')
                  <a href="{{ route('portal.admin.exams.edit', $exam) }}" class="btn btn-ghost ex-sm">Edit</a>

                  <form method="POST" action="{{ route('portal.admin.exams.approve', $exam) }}">
                    @csrf
                    <button type="submit" class="btn btn-gold ex-sm">Approve</button>
                  </form>

                  <button type="button" class="btn btn-ghost btn-danger-ghost ex-sm js-reject" data-id="{{ $exam->id }}">Reject</button>
                  <form id="reject-form-{{ $exam->id }}" method="POST" action="{{ route('portal.admin.exams.reject', $exam) }}" style="display:none">
                    @csrf
                    <input type="hidden" name="feedback" id="feedback-{{ $exam->id }}">
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" style="padding:40px; text-align:center; color:var(--muted)">No exams submitted yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script>
document.querySelectorAll('.js-reject').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var id = btn.dataset.id;
    Swal.fire({
      title: 'Reject this exam?',
      input: 'textarea',
      inputLabel: 'Reason (sent back to the staff member)',
      inputAttributes: { maxlength: 500 },
      showCancelButton: true,
      confirmButtonText: 'Reject exam',
      confirmButtonColor: '#8B1E2D',
      inputValidator: function (v) { if (!v || !v.trim()) return 'Please enter a reason.'; }
    }).then(function (r) {
      if (r.isConfirmed) {
        document.getElementById('feedback-' + id).value = r.value.trim();
        document.getElementById('reject-form-' + id).submit();
      }
    });
  });
});
</script>
@endpush