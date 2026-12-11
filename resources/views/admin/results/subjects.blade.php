@extends('layouts.admin')

@section('title', 'Result Subjects')
@section('page_title', 'Result Subjects')
@section('page_sub', 'Deleting a subject removes it for every student in that class.')

@section('content')
<div style="background:var(--card);border:1px solid var(--line);border-radius:14px;overflow:hidden">
    <div style="padding:14px;display:flex;gap:10px;flex-wrap:wrap;justify-content:space-between">
        <a href="{{ route('portal.admin.results.sheets') }}" class="btn btn-ghost">&larr; Back</a>
        <input type="search" id="subjectSearch" placeholder="Search subject, class, term..."
               style="height:40px;padding:0 12px;border:1px solid var(--line);border-radius:8px;min-width:240px">
    </div>

    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;text-align:left">
            <thead style="background:var(--bg-tint)">
                <tr>
                    @foreach(['Subject', 'Class', 'Term', 'Session', 'Students', 'Action'] as $heading)
                        <th style="padding:12px 14px">{{ $heading }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody id="subjectRows">
                @forelse($groups as $g)
                    <tr style="border-top:1px solid var(--line)">
                        <td style="padding:10px 14px"><strong>{{ $g->subject }}</strong></td>
                        <td style="padding:10px 14px">{{ $g->class_name ?? '—' }}</td>
                        <td style="padding:10px 14px">{{ $g->term }}</td>
                        <td style="padding:10px 14px">{{ $g->session }}</td>
                        <td style="padding:10px 14px">{{ $g->results_count }}</td>
                        <td style="padding:10px 14px">
                            <form method="POST" action="{{ route('portal.admin.results.subjects.destroy') }}"
                                  data-confirm="Delete {{ $g->subject }} for ALL {{ $g->results_count }} students ({{ $g->class_name }}, {{ $g->term }}, {{ $g->session }})? This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="subject" value="{{ $g->subject }}">
                                <input type="hidden" name="school_class_id" value="{{ $g->school_class_id }}">
                                <input type="hidden" name="term" value="{{ $g->term }}">
                                <input type="hidden" name="session" value="{{ $g->session }}">
                                <button type="submit"
                                        style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:8px;padding:8px 14px;cursor:pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="padding:30px;text-align:center">No results yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.getElementById('subjectSearch').addEventListener('input', e => {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('#subjectRows tr').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
  });

  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', e => {
      e.preventDefault();
      if (!window.Swal) {
        if (confirm(form.dataset.confirm)) form.submit();
        return;
      }
      Swal.fire({
        title: 'Are you sure?', text: form.dataset.confirm, icon: 'warning',
        showCancelButton: true, confirmButtonText: 'Yes, delete', confirmButtonColor: '#b91c1c'
      }).then(r => { if (r.isConfirmed) form.submit(); });
    });
  });

  @if($errors->any())
    alert(@json($errors->first()));
  @endif

  @if(session('success'))
    Swal.fire({ icon: 'success', title: 'Done', text: @json(session('success')), timer: 2500, showConfirmButton: false });
  @endif
</script>
@endsection