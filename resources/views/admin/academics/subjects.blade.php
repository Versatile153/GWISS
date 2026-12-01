@extends('layouts.admin')

@section('title', 'Subjects')
@section('page_title', 'Manage Subjects')
@section('page_sub', 'Add, edit, or remove subjects from the curriculum')

@push('styles')
<style>
/* ============================================================
   ADD SUBJECT FORM
   ============================================================ */
.subject-form{
  display:grid;
  grid-template-columns:2fr 1fr 120px 1fr auto;
  gap:12px;
  align-items:end;
}
.subject-form .field{min-width:0;}
.subject-form label,
.edit-form label{
  font-size:.72rem;font-weight:700;display:block;margin-bottom:6px;
  text-transform:uppercase;color:var(--muted);letter-spacing:.05em;
}
.subject-form input,
.subject-form select,
.edit-form input[type="text"],
.edit-form select,
.edit-form textarea{
  width:100%;height:44px;padding:0 14px;border-radius:11px;
  border:1px solid var(--line);background:var(--bg-tint);color:var(--ink);
  font:inherit;font-size:.92rem;outline:0;
  transition:border-color .2s,background .2s,box-shadow .2s;
}
.subject-form input:focus,
.subject-form select:focus,
.edit-form input[type="text"]:focus,
.edit-form select:focus,
.edit-form textarea:focus{
  border-color:var(--brand-gold);
  background:var(--card);
  box-shadow:0 0 0 4px rgba(201,162,39,.14);
}
.subject-form .btn{height:44px;white-space:nowrap;}

/* ============================================================
   TABLE (desktop / tablet)
   ============================================================ */
.table-wrap{
  width:100%;
  overflow-x:auto;
  -webkit-overflow-scrolling:touch;
  border-radius:0 0 var(--r) var(--r);
}
.table-wrap table{
  width:100%;
  border-collapse:collapse;
  min-width:820px;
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
  vertical-align:middle;
}
.table-wrap td:first-child{font-weight:600;color:var(--ink);}
.table-wrap td:last-child{text-align:right;white-space:nowrap;}
.table-wrap .code-cell{font-family:monospace;font-size:.85rem;}
.table-wrap .pill-level{
  display:inline-block;padding:3px 10px;border-radius:6px;
  background:var(--bg-tint);font-size:.75rem;font-weight:600;
  color:var(--ink-soft);white-space:nowrap;
}
.table-wrap .pill-status{
  display:inline-block;padding:3px 10px;border-radius:6px;
  font-size:.75rem;font-weight:700;white-space:nowrap;
}
.table-wrap .pill-status.active{background:rgba(16,185,129,.12);color:#065f46;}
.table-wrap .pill-status.inactive{background:rgba(139,30,45,.10);color:#991b1b;}
[data-theme="dark"] .table-wrap .pill-status.active{color:#6ee7b7;}
[data-theme="dark"] .table-wrap .pill-status.inactive{color:#f08a97;}
.table-wrap .highest{color:var(--brand-gold-deep);font-weight:700;}
[data-theme="dark"] .table-wrap .highest{color:var(--brand-gold-light);}
.table-wrap .empty-row td{padding:40px;text-align:center;color:var(--muted);}

.row-actions{display:inline-flex;gap:6px;align-items:center;}
.row-actions form{display:inline;margin:0;}

/* Small action buttons */
.btn-edit-sm,
.btn-delete-sm{
  display:inline-flex;align-items:center;justify-content:center;gap:6px;
  padding:6px 12px;border-radius:8px;font-size:.78rem;font-weight:600;
  transition:background .2s,border-color .2s,transform .15s;
  cursor:pointer;
}
.btn-edit-sm{
  color:#1d4ed8;background:rgba(29,78,216,.08);border:1px solid rgba(29,78,216,.25);
}
.btn-edit-sm:hover{background:rgba(29,78,216,.14);border-color:#1d4ed8;}
.btn-delete-sm{
  color:var(--brand-crimson);background:rgba(139,30,45,.08);
  border:1px solid rgba(139,30,45,.25);
}
.btn-delete-sm:hover{background:rgba(139,30,45,.14);border-color:var(--brand-crimson);}
.btn-edit-sm:active,
.btn-delete-sm:active{transform:scale(.96);}
[data-theme="dark"] .btn-edit-sm{color:#93b4ff;border-color:rgba(147,180,255,.35);}
[data-theme="dark"] .btn-delete-sm{color:#f08a97;border-color:rgba(240,138,151,.35);}

/* ============================================================
   EDIT MODAL
   ============================================================ */
#editModal{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(3,6,15,.6);
  z-index:200;
  backdrop-filter:blur(4px);
  align-items:center;
  justify-content:center;
  padding:20px;
  overflow-y:auto;
}
#editModal.show{display:flex;}
.edit-modal-card{
  max-width:520px;
  width:100%;
  max-height:calc(100vh - 40px);
  max-height:calc(100dvh - 40px);
  overflow-y:auto;
}
.edit-modal-close{
  width:40px;height:40px;border-radius:10px;
  border:1px solid var(--line);background:var(--bg-tint);color:var(--ink);
  display:grid;place-items:center;font-size:18px;cursor:pointer;
  transition:background .2s,border-color .2s;flex:none;
}
.edit-modal-close:hover{background:var(--card);border-color:var(--line-strong);}
.edit-form{display:grid;gap:14px;}
.edit-form .field-row{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:12px;
}
.edit-form textarea{
  height:auto;padding:10px 14px;resize:vertical;min-height:72px;
}
.edit-form .checkbox-row{
  display:flex;align-items:center;gap:8px;margin:0;
  font-size:.88rem;cursor:pointer;color:var(--ink);
  text-transform:none;letter-spacing:0;font-weight:500;
}
.edit-form .checkbox-row input{
  width:18px;height:18px;accent-color:var(--brand-gold);
}
.edit-form .actions{
  display:flex;justify-content:flex-end;gap:8px;margin-top:8px;
}

/* ============================================================
   RESPONSIVE
   ============================================================ */

/* Large tablets: keep the table, tighten spacing, scroll if needed */
@media (max-width:1100px){
  .subject-form{grid-template-columns:2fr 1fr 110px 1fr;}
  .subject-form .btn{grid-column:1 / -1;}
  .table-wrap th,
  .table-wrap td{padding:12px 14px;}
}

/* Tablets & phones: each table row becomes a card */
@media (max-width:820px){
  .subject-form{grid-template-columns:1fr 1fr;}
  .subject-form .field:nth-child(1),
  .subject-form .field:nth-child(4){grid-column:1 / -1;}

  .table-wrap{overflow:visible;}
  .table-wrap table,
  .table-wrap tbody{display:block;min-width:0;width:100%;}
  .table-wrap thead{display:none;}

  .table-wrap tbody{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
    padding:16px;
  }
  .table-wrap tbody tr{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px 16px;
    padding:16px;
    border:1px solid var(--line);
    border-radius:14px;
    background:var(--card);
    box-shadow:var(--shadow-sm);
  }
  .table-wrap tbody tr:last-child{border-bottom:1px solid var(--line);}
  .table-wrap tbody tr:hover{background:var(--card);}

  .table-wrap td{
    display:block;
    padding:0;
    border:0;
    font-size:.9rem;
    text-align:left;
    min-width:0;
    white-space:normal;
  }
  .table-wrap td:last-child{text-align:left;white-space:normal;}

  /* Label above each value */
  .table-wrap td[data-label]::before{
    content:attr(data-label);
    display:block;
    margin-bottom:3px;
    font-size:.66rem;
    font-weight:700;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:var(--muted);
  }

  /* Subject name = card title */
  .table-wrap td.cell-name{
    grid-column:1 / -1;
    font-family:var(--head);
    font-size:1.2rem;
    line-height:1.2;
    padding-bottom:10px;
    border-bottom:1px dashed var(--line);
    overflow-wrap:anywhere;
  }

  /* Actions = full-width button row */
  .table-wrap td.cell-actions{
    grid-column:1 / -1;
    padding-top:12px;
    border-top:1px dashed var(--line);
  }
  .row-actions{display:flex;gap:10px;width:100%;}
  .row-actions form{flex:1;display:block;}
  .row-actions .btn-edit-sm,
  .row-actions .btn-delete-sm{width:100%;min-height:42px;font-size:.85rem;}
  .row-actions > .btn-edit-sm{flex:1;}

  .table-wrap .empty-row{display:block;grid-column:1 / -1;border:0;box-shadow:none;background:transparent;padding:0;}
  .table-wrap .empty-row td{display:block;padding:32px 12px;text-align:center;}
}

/* Phones: single column cards, modal becomes a bottom sheet */
@media (max-width:560px){
  .subject-form{grid-template-columns:1fr;}
  .subject-form .field{grid-column:auto !important;}
  .subject-form input,
  .subject-form select{font-size:16px;} /* stops iOS zoom-on-focus */

  .table-wrap tbody{grid-template-columns:1fr;padding:12px;}

  .card-h{flex-wrap:wrap;gap:10px;}

  #editModal{align-items:flex-end;padding:0;}
  .edit-modal-card{
    max-width:none;
    border-radius:20px 20px 0 0;
    max-height:92vh;
    max-height:92dvh;
    padding-bottom:var(--sab);
    animation:sheetUp .28s var(--ease);
  }
  .edit-form .field-row{grid-template-columns:1fr;}
  .edit-form input[type="text"],
  .edit-form select,
  .edit-form textarea{font-size:16px;}
  .edit-form .actions{flex-direction:column-reverse;}
  .edit-form .actions .btn{width:100%;justify-content:center;}
}
@keyframes sheetUp{from{transform:translateY(40px);opacity:0}to{transform:none;opacity:1}}
</style>
@endpush

@section('content')
<div style="display:grid; gap:20px;">

  {{-- Add new subject --}}
  <div class="card">
    <div class="card-h"><h2>Add New Subject</h2></div>
    <div class="card-b">
      <form method="POST" action="{{ route('portal.admin.subjects.store') }}" class="subject-form">
        @csrf
        <div class="field">
          <label for="newName">Subject Name</label>
          <input type="text" id="newName" name="name" placeholder="e.g. Mathematics" required>
        </div>
        <div class="field">
          <label for="newCode">Code</label>
          <input type="text" id="newCode" name="code" placeholder="e.g. MTH">
        </div>
        <div class="field">
          <label for="newLevel">Level</label>
          <select id="newLevel" name="level" required>
            <option value="Both">Both</option>
            <option value="JSS">JSS</option>
            <option value="SSS">SSS</option>
          </select>
        </div>
        <div class="field">
          <label for="newDesc">Description</label>
          <input type="text" id="newDesc" name="description" placeholder="Optional">
        </div>
        <button type="submit" class="btn btn-gold">Add Subject</button>
      </form>
    </div>
  </div>

  {{-- List subjects --}}
  <div class="card" style="overflow:hidden;">
    <div class="card-h"><h2>All Subjects ({{ $subjects->count() }})</h2></div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Subject</th>
            <th>Code</th>
            <th>Level</th>
            <th>Status</th>
            <th>Entries</th>
            <th>Avg</th>
            <th>Highest</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($subjects as $subject)
            <tr>
              <td class="cell-name">{{ $subject->name }}</td>
              <td class="code-cell" data-label="Code">{{ $subject->code ?? '—' }}</td>
              <td data-label="Level"><span class="pill-level">{{ $subject->level }}</span></td>
              <td data-label="Status">
                @if($subject->is_active)
                  <span class="pill-status active">Active</span>
                @else
                  <span class="pill-status inactive">Inactive</span>
                @endif
              </td>
              <td data-label="Entries">{{ $subject->entries_count }}</td>
              <td data-label="Average">{{ $subject->average_score }}</td>
              <td class="highest" data-label="Highest">{{ $subject->highest_score }}</td>
              <td class="cell-actions">
                <div class="row-actions">
                  <button type="button" class="btn-edit-sm js-edit"
                    data-subject="{{ json_encode([
                        'id'          => $subject->id,
                        'name'        => $subject->name,
                        'code'        => $subject->code,
                        'level'       => $subject->level,
                        'is_active'   => (bool) $subject->is_active,
                        'description' => $subject->description,
                    ]) }}">
                    Edit
                  </button>
                  <form method="POST" action="{{ route('portal.admin.subjects.destroy', $subject) }}" onsubmit="return confirm('Delete this subject? Historical scores are preserved.');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-delete-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr class="empty-row">
              <td colspan="8">No subjects yet. Add one above.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" role="dialog" aria-modal="true" aria-labelledby="editTitle">
  <div class="card edit-modal-card">
    <div class="card-h">
      <h2 id="editTitle">Edit Subject</h2>
      <button type="button" class="edit-modal-close" onclick="closeEditModal()" aria-label="Close">✕</button>
    </div>
    <div class="card-b">
      <form method="POST" id="editForm" class="edit-form">
        @csrf @method('PUT')
        <div>
          <label for="editName">Subject Name</label>
          <input type="text" name="name" id="editName" required>
        </div>
        <div class="field-row">
          <div>
            <label for="editCode">Code</label>
            <input type="text" name="code" id="editCode">
          </div>
          <div>
            <label for="editLevel">Level</label>
            <select name="level" id="editLevel" required>
              <option value="Both">Both</option>
              <option value="JSS">JSS</option>
              <option value="SSS">SSS</option>
            </select>
          </div>
        </div>
        <div>
          <label for="editDescription">Description</label>
          <textarea name="description" id="editDescription" rows="2"></textarea>
        </div>
        <label class="checkbox-row">
          <input type="checkbox" name="is_active" id="editActive" value="1">
          Active (visible in score entry)
        </label>
        <div class="actions">
          <button type="button" onclick="closeEditModal()" class="btn btn-ghost">Cancel</button>
          <button type="submit" class="btn btn-gold">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
var subjectsBase = @json(url('/portal/admin/subjects'));

function openEditModal(s) {
  document.getElementById('editForm').action = subjectsBase + '/' + s.id;
  document.getElementById('editName').value = s.name || '';
  document.getElementById('editCode').value = s.code || '';
  document.getElementById('editLevel').value = s.level || 'Both';
  document.getElementById('editActive').checked = !!s.is_active;
  document.getElementById('editDescription').value = s.description || '';
  document.getElementById('editModal').classList.add('show');
  document.body.style.overflow = 'hidden';
  document.getElementById('editName').focus();
}

function closeEditModal() {
  document.getElementById('editModal').classList.remove('show');
  document.body.style.overflow = '';
}

document.querySelectorAll('.js-edit').forEach(function (btn) {
  btn.addEventListener('click', function () {
    openEditModal(JSON.parse(btn.dataset.subject));
  });
});

document.getElementById('editModal').addEventListener('click', function (e) {
  if (e.target === this) closeEditModal();
});

document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') closeEditModal();
});
</script>
@endsection