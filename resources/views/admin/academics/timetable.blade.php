@extends('layouts.admin')

@section('title', 'Timetable')
@section('page_title', 'Timetable Manager')
@section('page_sub', 'Approve, modify, or delete class schedules.')

@push('styles')
<style>
  .tt-grid { width: 100%; border-collapse: collapse; }
  .tt-grid th, .tt-grid td { border: 1px solid var(--line); padding: 6px; text-align: center; vertical-align: top; }
  .tt-grid th { background: var(--bg-tint); font-weight: 700; font-size: .75rem; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; }
  .tt-grid td { min-width: 130px; height: 90px; }
  .tt-time { font-size: .75rem; font-weight: 700; color: var(--ink); background: #f8fafc; vertical-align: middle !important; }
  
  .slot-card { background: #fff; border-radius: 6px; padding: 8px 6px; box-shadow: 0 1px 3px rgba(0,0,0,.05); border: 1px solid #e2e8f0; cursor: pointer; transition: all 0.2s; text-align: left; position: relative; height: 100%; display: flex; flex-direction: column; }
  .slot-card:hover { border-color: var(--brand-gold); box-shadow: 0 4px 12px rgba(201,162,39,.15); transform: translateY(-1px); }
  .slot-card.approved { border-left: 3px solid #10b981; }
  .slot-card.pending { border-left: 3px solid #f59e0b; }
  
  /* Text wrapping to fix cut-off subjects */
  .slot-card b { display: block; font-size: .8rem; color: var(--brand-navy); margin-bottom: 2px; white-space: normal; line-height: 1.2; padding-right: 45px; /* space for badge */ }
  .slot-card span { display: block; font-size: .7rem; color: var(--muted); white-space: normal; }
  .slot-card .room { font-size: .65rem; color: #64748b; margin-top: auto; background: #f1f5f9; padding: 2px 4px; border-radius: 4px; align-self: flex-start; }
  .badge-status { font-size: .6rem; padding: 1px 4px; border-radius: 3px; position: absolute; top: 6px; right: 6px; }
  .badge-pending { background: #fef3c7; color: #92400e; }
  .badge-approved { background: #ecfdf5; color: #065f46; }
  
  .toolbar { display: flex; gap: 10px; align-items: center; padding: 14px 18px; border-bottom: 1px solid var(--line); flex-wrap: wrap; }
  .toolbar select { height: 40px; border-radius: 10px; border: 1px solid var(--line); padding: 0 12px; font-size: .85rem; font-family: inherit; outline: none; }
  .toolbar .btn-gold { height: 40px; margin-left: 10px; }

  /* Modal */
  .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,.5); z-index: 1000; align-items: center; justify-content: center; }
  .modal.show { display: flex; }
  .modal-content { background: #fff; width: 100%; max-width: 480px; padding: 24px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,.2); max-height: 90vh; overflow-y: auto; }
  .modal-header { display: flex; justify-content: space-between; margin-bottom: 15px; }
  .modal-header h3 { font-family: var(--head); font-size: 1.2rem; color: var(--ink); }
  .modal-body label { display: block; font-size: .8rem; font-weight: 600; color: var(--ink); margin-bottom: 4px; margin-top: 12px; }
  .modal-body select, .modal-body input { width: 100%; padding: 10px 12px; border: 1px solid var(--line); border-radius: 8px; font-size: .9rem; font-family: inherit; }
  .modal-footer { display: flex; gap: 10px; margin-top: 24px; }
  
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
</style>
@endpush

@section('content')
<div class="card">
  
  {{-- Toolbar --}}
  <form method="GET" action="{{ route('portal.admin.timetable') }}" class="toolbar">
    <label style="font-weight: 600; font-size: .85rem; color: var(--muted);">Select Class:</label>
    <select name="class_id" onchange="this.form.submit()" style="width: 200px;">
      @foreach($classes as $class)
        <option value="{{ $class->id }}" @selected($classId == $class->id)>{{ $class->name }}</option>
      @endforeach
    </select>
    
    <button type="button" class="btn btn-gold" onclick="openAddModal()">
       + Add Slot
    </button>

    <span class="chip" style="margin-left: auto; background: var(--bg-tint); padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: .8rem;">
        {{ $session }} · {{ $term }}
    </span>
  </form>

  {{-- Grid --}}
  <div class="card-b" style="overflow-x: auto;">
    @if($slots->isEmpty())
      <div style="text-align:center; padding:60px 20px; color:var(--muted);">
        <h3 style="font-family:var(--head); font-size:1.2rem; color:var(--ink); margin-bottom:6px;">No Timetable Found</h3>
        <p>There are no slots for this class in the current term.</p>
      </div>
    @else
      @php
        $times = $slots->map(fn($s) => \Carbon\Carbon::parse($s->start_time)->format('H:i') . ' - ' . \Carbon\Carbon::parse($s->end_time)->format('H:i'))->unique()->sort()->values();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        if ($slots->contains('day', 'Saturday')) $days[] = 'Saturday';
        
        $grid = [];
        foreach ($slots as $slot) {
            $time = \Carbon\Carbon::parse($slot->start_time)->format('H:i') . ' - ' . \Carbon\Carbon::parse($slot->end_time)->format('H:i');
            $grid[$slot->day][$time] = $slot;
        }
      @endphp

      <table class="tt-grid">
        <thead>
          <tr>
            <th style="width: 120px;">Time</th>
            @foreach($days as $day) <th>{{ $day }}</th> @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach($times as $time)
            <tr>
              <td class="tt-time">{{ $time }}</td>
              @foreach($days as $day)
                <td>
                  @if(isset($grid[$day][$time]))
                    @php 
                        $slot = $grid[$day][$time]; 
                        
                        $subjectName = $slot->subject?->name ?? 'Unknown Subject';
                        $staffName = $slot->staff?->full_name ?? $slot->staff?->name ?? 'No Teacher';
                    @endphp
                    <div class="slot-card {{ $slot->status }}" onclick="openModal({{ $slot->id }}, '{{ addslashes($subjectName) }}', '{{ addslashes($staffName) }}', '{{ addslashes($slot->room ?? '') }}', '{{ $slot->status }}', {{ $slot->staff_id ?? 'null' }})">
                      <span class="badge-status badge-{{ $slot->status }}">{{ ucfirst($slot->status) }}</span>
                      <b>{{ $subjectName }}</b>
                      <span>{{ $staffName }}</span>
                      @if($slot->room) 
                        <span class="room">📍 {{ $slot->room }}</span> 
                      @endif
                    </div>
                  @else
                    <span style="color: #e2e8f0; font-size: 1.2rem;">—</span>
                  @endif
                </td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
</div>

{{-- Modal for Editing Existing Slot --}}
<div id="slotModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Manage Timetable Slot</h3>
      <button onclick="closeModal()" style="background:none; border:none; font-size:1.5rem; cursor:pointer;">&times;</button>
    </div>
    
    <form id="slotForm" method="POST" action="">
      @csrf
      @method('PUT')
      
      <div class="modal-body">
        <p style="font-size: .85rem; color: var(--muted); margin-bottom: 10px;">Update the teacher or room, or approve the slot.</p>
        
        <label>Teacher</label>
        <select name="staff_id" id="modal-staff">
          <option value="">-- Select Teacher --</option>
          @foreach($staffMembers as $staff)
            <option value="{{ $staff->id }}">{{ $staff->first_name }} {{ $staff->last_name }}</option>
          @endforeach
        </select>
        
        <label>Room</label>
        <input type="text" name="room" id="modal-room" placeholder="e.g. Room 4">
      </div>
      
      <div class="modal-footer">
        <button type="submit" class="btn btn-navy" style="flex:1;">Save Changes</button>
        <button type="button" class="btn btn-gold" id="btnApprove" style="flex:1;">Approve</button>
      </div>
    </form>
    
    <form id="deleteForm" method="POST" style="margin-top: 10px;">
        @csrf 
        @method('DELETE')
        <button type="submit" class="btn btn-crimson" style="width: 100%;" onclick="return confirm('Delete this slot?')">Delete Slot</button>
    </form>
  </div>
</div>

{{-- Modal for Adding New Slot --}}
<div id="addModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Add New Timetable Slot</h3>
      <button onclick="closeAddModal()" style="background:none; border:none; font-size:1.5rem; cursor:pointer;">&times;</button>
    </div>
    
    <form method="POST" action="{{ route('portal.admin.timetable.store') }}">
      @csrf
      <input type="hidden" name="school_class_id" value="{{ $classId }}">
      <input type="hidden" name="session" value="{{ $session }}">
      <input type="hidden" name="term" value="{{ $term }}">
      
      <div class="modal-body">
        <label>Subject</label>
        <select name="subject_id" required>
          <option value="">-- Select Subject --</option>
          @foreach(\App\Models\Subject::orderBy('name')->get() as $subject)
            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
          @endforeach
        </select>

        <label>Teacher</label>
        <select name="staff_id" required>
          <option value="">-- Select Teacher --</option>
          @foreach($staffMembers as $staff)
            <option value="{{ $staff->id }}">{{ $staff->first_name }} {{ $staff->last_name }}</option>
          @endforeach
        </select>

        <label>Day</label>
        <select name="day" required>
          <option value="Monday">Monday</option>
          <option value="Tuesday">Tuesday</option>
          <option value="Wednesday">Wednesday</option>
          <option value="Thursday">Thursday</option>
          <option value="Friday">Friday</option>
          <option value="Saturday">Saturday</option>
        </select>

        <div class="form-grid">
            <div>
                <label>Start Time</label>
                <input type="time" name="start_time" required>
            </div>
            <div>
                <label>End Time</label>
                <input type="time" name="end_time" required>
            </div>
        </div>
        
        <label>Room (Optional)</label>
        <input type="text" name="room" placeholder="e.g. Room 4">
      </div>
      
      <div class="modal-footer">
        <button type="submit" class="btn btn-gold" style="flex:1;">Save Slot</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Edit Modal
  function openModal(id, subject, staffName, room, status, staffId) {
    document.getElementById('slotModal').classList.add('show');
    
    document.getElementById('slotForm').action = `/portal/admin/timetable/${id}`;
    document.getElementById('deleteForm').action = `/portal/admin/timetable/${id}`;
    
    document.getElementById('modal-staff').value = staffId || '';
    document.getElementById('modal-room').value = room || '';
    
    let approveBtn = document.getElementById('btnApprove');
    if (status === 'approved') {
        approveBtn.style.display = 'none';
    } else {
        approveBtn.style.display = 'block';
        approveBtn.onclick = function() {
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = `/portal/admin/timetable/${id}/approve`;
            
            let csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            
            form.appendChild(csrf);
            document.body.appendChild(form);
            form.submit();
        };
    }
  }

  function closeModal() {
    document.getElementById('slotModal').classList.remove('show');
  }
  
  // Add Modal
  function openAddModal() {
    document.getElementById('addModal').classList.add('show');
  }
  function closeAddModal() {
    document.getElementById('addModal').classList.remove('show');
  }
  
  // Close modals when clicking outside
  document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('show');
        }
    });
  });
</script>
@endpush