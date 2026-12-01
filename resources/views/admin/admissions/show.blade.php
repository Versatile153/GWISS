@extends('layouts.admin')

@section('title', 'Review Application')
@section('role_name', 'Admin Portal')
@section('page_title', 'Application: ' . $application->reference)
@section('page_sub', 'Review student information, documents, and process the application.')

@section('page_actions')
  <a href="{{ route('portal.admin.admissions') }}" class="btn btn-ghost">← Back to Applications</a>
@endsection

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.students') }}"><svg class="i"><use href="#i-users"/></svg> Students</a>
  <a href="{{ route('portal.admin.admissions') }}" class="on"><svg class="i"><use href="#i-clipboard"/></svg> Admissions</a>
  <a href="{{ route('portal.admin.academics') }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.finance') }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  .review-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: flex-start; }
  @media (max-width: 900px) { .review-grid { grid-template-columns: 1fr; } }
  
  .info-card { background: var(--card); border: 1px solid var(--line); border-radius: var(--r); padding: 24px; margin-bottom: 24px; }
  .info-card h3 { font-family: var(--head); font-size: 1.2rem; color: var(--ink); margin-bottom: 20px; border-bottom: 1px solid var(--line); padding-bottom: 12px; display: flex; align-items: center; gap: 8px; }
  
  .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  @media (max-width: 600px) { .info-grid { grid-template-columns: 1fr; } }
  .info-item span { display: block; font-size:.75rem; color:var(--muted); text-transform:uppercase; font-weight:700; margin-bottom:4px; }
  .info-item b { font-size:.95rem; color:var(--ink); font-weight: 600; }
  .info-item.full { grid-column: 1 / -1; }

  .status-banner { display: flex; justify-content: space-between; align-items: center; padding: 20px; border-radius: var(--r); margin-bottom: 24px; background: var(--bg-tint); border: 1px solid var(--line); }
  .status-banner h2 { font-family: var(--head); font-size: 1.5rem; color: var(--ink); margin: 0; }
  .status-badge { display: inline-flex; padding: 8px 16px; border-radius: 99px; font-weight: 700; font-size: .85rem; text-transform: uppercase; letter-spacing: .05em; }

  .document-list { display: flex; flex-direction: column; gap: 12px; }
  .doc-item { display: flex; justify-content: space-between; align-items: center; padding: 14px 16px; background: var(--bg-tint); border: 1px solid var(--line); border-radius: 10px; }
  .doc-item span { font-size: .9rem; font-weight: 600; color: var(--ink); display: flex; align-items: center; gap: 8px; }
  .doc-item a { font-size: .82rem; font-weight: 700; color: var(--brand-gold-deep); }
  .doc-item a:hover { color: var(--brand-navy); }

  .workflow-form select, .workflow-form textarea { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--bg-tint); color: var(--ink); font-family: inherit; font-size: .95rem; outline: none; margin-bottom: 16px; }
  .workflow-form select:focus, .workflow-form textarea:focus { border-color: var(--brand-gold); }

  /* Exam Score Display */
  .score-display { display: flex; align-items: center; gap: 16px; padding: 16px; background: var(--bg-tint); border-radius: 10px; border: 1px solid var(--line); }
  .score-circle { width: 64px; height: 64px; border-radius: 50%; background: var(--grad-gold); color: var(--brand-navy); display: grid; place-items: center; font-family: var(--head); font-size: 1.5rem; font-weight: 800; flex-shrink: 0; }
  .score-details b { display: block; font-size: 1.1rem; color: var(--ink); font-family: var(--head); }
  .score-details span { font-size: .8rem; color: var(--muted); }
</style>
@endpush

@section('content')

  @if(session('status'))
    <div class="card" style="margin-bottom:20px; padding:16px; background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; border-radius:10px; font-weight:600;">✅ {{ session('status') }}</div>
  @endif
  @if($errors->any())
    <div class="card" style="margin-bottom:20px; padding:16px; background:#fef2f2; color:#991b1b; border:1px solid #fecaca; border-radius:10px; font-weight:600;">⚠️ {{ $errors->first() }}</div>
  @endif

  <!-- Status Banner -->
  <div class="status-banner">
    <div>
      <div style="font-size:.8rem; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; font-weight:700; margin-bottom:4px;">Current Status</div>
      <h2>{{ $application->status_label }}</h2>
    </div>
    <span class="status-badge badge-{{ $application->status }}">{{ $application->status_label }}</span>
  </div>

  <div class="review-grid">
    
    <!-- Left Column -->
    <div>
      <!-- Student Info -->
      <div class="info-card">
        <h3><svg class="i" style="width:20px;height:20px;"><use href="#i-user"/></svg> Student Information</h3>
        <div class="info-grid">
          <div class="info-item"><span>Full Name</span><b>{{ $application->student_full_name }}</b></div>
          <div class="info-item"><span>Gender</span><b>{{ ucfirst($application->student_gender) }}</b></div>
          <div class="info-item"><span>Date of Birth</span><b>{{ $application->student_dob?->format('M d, Y') }}</b></div>
          <div class="info-item"><span>Age</span><b>{{ $application->student_age }} years</b></div>
          <div class="info-item"><span>State of Origin</span><b>{{ $application->student_state ?? '—' }}</b></div>
          <div class="info-item"><span>LGA</span><b>{{ $application->student_lga ?? '—' }}</b></div>
          <div class="info-item"><span>Applying For</span><b>{{ $application->class_label }}</b></div>
          <div class="info-item"><span>Boarding Pref.</span><b>{{ ucfirst($application->boarding_pref) }}</b></div>
        </div>
      </div>

      <!-- Parent Info -->
      <div class="info-card">
        <h3><svg class="i" style="width:20px;height:20px;"><use href="#i-users"/></svg> Parent / Guardian</h3>
        <div class="info-grid">
          <div class="info-item"><span>Name</span><b>{{ $application->parent_full_name }}</b></div>
          <div class="info-item"><span>Relationship</span><b>{{ ucfirst($application->parent_relation) }}</b></div>
          <div class="info-item"><span>Email</span><b>{{ $application->parent_email }}</b></div>
          <div class="info-item"><span>Phone</span><b>{{ $application->parent_phone }}</b></div>
          <div class="info-item full"><span>Address</span><b>{{ $application->parent_address }}</b></div>
          <div class="info-item full"><span>Occupation</span><b>{{ $application->parent_occupation ?? '—' }}</b></div>
        </div>
      </div>

      <!-- Academic -->
      <div class="info-card">
        <h3><svg class="i" style="width:20px;height:20px;"><use href="#i-book"/></svg> Previous School</h3>
        <div class="info-grid">
          <div class="info-item"><span>School</span><b>{{ $application->prev_school ?? '—' }}</b></div>
          <div class="info-item"><span>Last Class</span><b>{{ $application->prev_class ?? '—' }}</b></div>
          <div class="info-item"><span>Location</span><b>{{ $application->prev_school_location ?? '—' }}</b></div>
          <div class="info-item"><span>Year</span><b>{{ $application->prev_year ?? '—' }}</b></div>
        </div>
      </div>

      <!-- Entrance Exam Section -->
      <div class="info-card">
        <h3><svg class="i" style="width:20px;height:20px;"><use href="#i-award"/></svg> Entrance Exam</h3>
        
        @if($application->entranceExam)
          <div class="info-grid" style="margin-bottom:16px;">
            <div class="info-item"><span>Exam Name</span><b>{{ $application->entranceExam->name }}</b></div>
            <div class="info-item"><span>Date & Time</span><b>{{ $application->entranceExam->exam_date->format('M d, Y g:i A') }}</b></div>
            <div class="info-item"><span>Venue</span><b>{{ $application->entranceExam->venue ?? 'TBA' }}</b></div>
            <div class="info-item"><span>Duration</span><b>{{ $application->entranceExam->duration_minutes }} mins</b></div>
          </div>

          @if($application->entrance_score !== null)
            <div class="score-display">
              <div class="score-circle">{{ $application->entrance_score }}</div>
              <div class="score-details">
                <b>Score Recorded</b>
                <span>Out of {{ $application->entranceExam->max_score }} points</span>
              </div>
            </div>
          @else
            <div style="padding:16px; background:var(--bg-tint); border-radius:10px; border:1px dashed var(--line); text-align:center; font-size:.9rem; color:var(--muted);">
              Score not yet recorded. The exam is scheduled for {{ $application->entranceExam->exam_date->format('M d, Y') }}.
            </div>
          @endif

        @else
          <div style="padding:24px; text-align:center; color:var(--muted); font-size:.9rem;">
            No entrance exam has been scheduled for this application yet.
          </div>
        @endif
      </div>

      <!-- Documents -->
      <div class="info-card">
        <h3><svg class="i" style="width:20px;height:20px;"><use href="#i-clipboard"/></svg> Uploaded Documents</h3>
        <div class="document-list">
          @php
            $docs = [
                'Birth Certificate' => $application->documentUrl('birth_cert'),
                'Previous Results'  => $application->documentUrl('results'),
                'Passport Photo'    => $application->documentUrl('passport'),
                'Extra Document'    => $application->documentUrl('extra'),
            ];
          @endphp
          @foreach($docs as $label => $url)
            <div class="doc-item">
              <span>📄 {{ $label }}</span>
              @if($url)
                <a href="{{ $url }}" target="_blank">View ↗</a>
              @else
                <span style="color:var(--muted); font-weight:400; font-size:.85rem;">Not uploaded</span>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Right Column: Workflow Actions -->
    <div>
      <div class="info-card">
        <h3>Process Application</h3>
        
        <form method="POST" action="{{ route('portal.admin.admissions.status', $application) }}" class="workflow-form">
          @csrf
          
          <label style="display:block; font-size:.85rem; font-weight:600; color:var(--ink); margin-bottom:6px;">Next Status</label>
          <select name="status" required>
            <option value="">— Select Action —</option>
            @if($application->status === 'submitted')
              <option value="under_review">Move to Under Review</option>
            @endif
            @if($application->status === 'under_review')
              <option value="exam_scheduled">Schedule Entrance Exam</option>
              <option value="rejected">Reject Application</option>
            @endif
            @if($application->status === 'exam_scheduled')
              <option value="exam_completed">Mark Exam as Completed</option>
            @endif
            @if($application->status === 'exam_completed')
              <option value="offered">Extend Offer</option>
              <option value="rejected">Reject Application</option>
            @endif
            @if($application->status === 'offered')
              <option value="accepted">Mark Offer as Accepted</option>
              <option value="rejected">Withdraw Offer</option>
            @endif
            @if($application->status === 'accepted')
              <option value="enrolled">Enroll as Student</option>
            @endif
          </select>
          
          <label style="display:block; font-size:.85rem; font-weight:600; color:var(--ink); margin-bottom:6px;">Review Notes (Internal)</label>
          <textarea name="notes" rows="3" placeholder="Optional notes about this decision...">{{ $application->review_notes }}</textarea>
          
          <button type="submit" class="btn btn-gold" style="width:100%;">Update Status</button>
        </form>
      </div>

      <!-- Audit Trail -->
      <div class="info-card">
        <h3>Audit Trail</h3>
        <div class="info-grid" style="grid-template-columns: 1fr;">
          <div class="info-item"><span>Submitted</span><b>{{ $application->created_at->format('M d, Y g:i A') }}</b></div>
          @if($application->reviewed_at)
            <div class="info-item"><span>Last Reviewed</span><b>{{ $application->reviewed_at->format('M d, Y g:i A') }}</b></div>
            <div class="info-item"><span>Reviewed By</span><b>{{ $application->reviewer->name ?? 'Unknown' }}</b></div>
          @endif
          @if($application->offer_sent_at)
            <div class="info-item"><span>Offer Sent</span><b>{{ $application->offer_sent_at->format('M d, Y') }}</b></div>
          @endif
          @if($application->offer_accepted_at)
            <div class="info-item"><span>Offer Accepted</span><b>{{ $application->offer_accepted_at->format('M d, Y') }}</b></div>
          @endif
          @if($application->fee_paid_at)
            <div class="info-item"><span>Fee Paid</span><b>{{ $application->fee_paid_at->format('M d, Y') }}</b></div>
          @endif
        </div>
      </div>
    </div>
  </div>

@endsection