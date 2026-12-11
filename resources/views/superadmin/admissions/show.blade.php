@extends('superadmin.layouts.app')

@section('title', 'Application ' . $application->reference)

@push('styles')
<style>
    .app-show {
        --show-primary: #06304F;
        --show-primary-light: #EAF0F5;
        --show-crimson: #9B0E16;
        --show-muted: #64748b;
        color: #1e293b;
        padding-bottom: 35px;
    }

    /* ---------- Header ---------- */
    .show-header {
        background: linear-gradient(160deg, #08385C 0%, #06304F 48%, #041F36 100%);
        color: #fff;
        padding: 28px 30px;
        border-radius: 16px;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 18px 38px -26px rgba(4, 31, 54, .75);
    }
    .show-header::after {
        content: "";
        position: absolute;
        left: 0; right: 0; bottom: 0;
        height: 4px;
        background: var(--show-crimson);
        box-shadow: 0 -1px 0 rgba(185, 190, 198, .4);
    }
    .show-header h4 {
        font-weight: 750;
        font-size: 23px;
        margin-bottom: 6px;
        letter-spacing: -.02em;
    }
    .show-header p {
        margin: 0;
        color: rgba(255, 255, 255, .82);
        font-size: 13px;
    }
    .show-header .header-icon {
        width: 54px; height: 54px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 16px;
        background: rgba(255, 255, 255, .18);
        font-size: 25px;
        position: relative; z-index: 1;
    }

    /* ---------- Tabs ---------- */
    .show-tabs {
        display: flex;
        align-items: center;
        gap: 4px;
        border-bottom: 1px solid #E3E8EF;
        margin-bottom: 22px;
    }
    .show-tabs a {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 16px;
        border-bottom: 2px solid transparent;
        font-size: 13px; font-weight: 600;
        color: #64748b;
        text-decoration: none;
        transition: all .15s ease;
    }
    .show-tabs a:hover { color: var(--show-primary); }
    .show-tabs a.active {
        color: var(--show-primary);
        border-bottom-color: var(--show-primary);
    }
    .show-tabs .ml-auto { margin-left: auto; }

    /* ---------- Cards ---------- */
    .show-card {
        background: #fff;
        border: 1px solid #E3E8EF;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 1px 2px rgba(6, 48, 79, .04), 0 6px 20px -14px rgba(6, 48, 79, .14);
    }
    .show-card .section-heading {
        font-size: 15px;
        font-weight: 700;
        color: #06304F;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 9px;
    }
    .show-card .section-heading i { color: var(--show-crimson); }

    /* ---------- Info grid ---------- */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
    }
    .info-item label {
        display: block;
        font-size: 11px; font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 4px;
    }
    .info-item .value {
        font-size: 13.5px;
        color: #334155;
        font-weight: 600;
        word-break: break-word;
    }

    /* ---------- Status pill ---------- */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }
    .status-pill.pending  { background: #FEF3C7; color: #B45309; }
    .status-pill.approved { background: #D1FAE5; color: #047857; }
    .status-pill.rejected { background: #FEE2E2; color: #B91C1C; }
    .status-pill.info     { background: #DBEAFE; color: #1D4ED8; }
    .status-pill.grey     { background: #F1F5F9; color: #64748B; }

    /* ---------- Documents ---------- */
    .doc-list { display: flex; flex-direction: column; gap: 10px; }
    .doc-link {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 16px;
        border: 1px solid #E3E8EF;
        border-radius: 10px;
        background: #FAFBFC;
        color: #334155;
        text-decoration: none;
        font-size: 13px; font-weight: 600;
        transition: all .18s ease;
    }
    .doc-link:hover {
        border-color: var(--show-primary);
        background: var(--show-primary-light);
        color: var(--show-primary);
    }
    .doc-link i { color: var(--show-crimson); font-size: 16px; }
    .doc-link.missing { opacity: .55; pointer-events: none; }

    /* ---------- Timeline ---------- */
    .timeline { position: relative; padding-left: 26px; }
    .timeline::before {
        content: "";
        position: absolute;
        left: 7px; top: 4px; bottom: 4px;
        width: 2px;
        background: #E3E8EF;
    }
    .timeline-item { position: relative; padding-bottom: 18px; }
    .timeline-item:last-child { padding-bottom: 0; }
    .timeline-item::before {
        content: "";
        position: absolute;
        left: -23px; top: 4px;
        width: 12px; height: 12px;
        border-radius: 50%;
        background: var(--show-primary);
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px var(--show-primary-light);
    }
    .timeline-item .t-title {
        font-size: 13px; font-weight: 650; color: #334155;
    }
    .timeline-item .t-meta {
        font-size: 11.5px; color: #94a3b8; margin-top: 2px;
    }

    /* ---------- Action bar ---------- */
    .action-bar {
        display: flex; flex-wrap: wrap; gap: 10px; align-items: center;
    }
    .btn-act {
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 18px;
        border: 1px solid transparent;
        transition: all .18s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
    }
    .btn-act.approve { background: #10b981; color: #fff; border-color: #10b981; }
    .btn-act.approve:hover { background: #059669; border-color: #059669; }
    .btn-act.decline { background: var(--show-crimson); color: #fff; border-color: var(--show-crimson); }
    .btn-act.decline:hover { background: #B3121B; border-color: #B3121B; }
    .btn-act.reopen  { background: #F58A2E; color: #fff; border-color: #F58A2E; }
    .btn-act.reopen:hover { background: #E07A1E; border-color: #E07A1E; }
    .btn-act.back    { background: #fff; color: #475569; border-color: #DBE2EA; }
    .btn-act.back:hover { background: #F8FAFC; color: var(--show-primary); }

    @media (max-width: 767px) {
        .show-header { padding: 22px 18px; }
        .show-header h4 { font-size: 19px; }
        .show-card { padding: 18px; }
        .show-tabs a { padding: 8px 12px; font-size: 12px; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid app-show">

    {{-- Header --}}
    <div class="show-header">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div>
                <h4>Application {{ $application->reference }}</h4>
                <p>
                    {{ $application->student_full_name }} &middot; {{ $application->class_label }}
                    &middot; Submitted {{ optional($application->created_at)->format('d M Y, H:i') }}
                </p>
            </div>
            <div class="header-icon">
                <i class="fas fa-file-signature"></i>
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <nav class="show-tabs" aria-label="Application sections">
        <a href="{{ route('superadmin.admissions.index') }}">
            <i class="fas fa-list"></i> All applications
        </a>
        <a href="{{ route('superadmin.admissions.show', $application) }}" class="active">
            <i class="fas fa-file-signature"></i> {{ $application->reference }}
        </a>
        @if (Route::has('superadmin.admissions.export'))
            <a href="{{ route('superadmin.admissions.export', request()->query()) }}" class="ml-auto">
                <i class="fas fa-download"></i> Export CSV
            </a>
        @endif
    </nav>

    {{-- Flash / errors --}}
    @if(session('success'))
        <div class="alert alert-success mb-3">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mb-3">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    {{-- Status + actions --}}
    <div class="show-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                @php
                    $statusClass = match($application->status) {
                        'submitted' => 'pending',
                        'under_review' => 'info',
                        'accepted', 'enrolled', 'offered' => 'approved',
                        'rejected', 'withdrawn' => 'rejected',
                        default => 'grey',
                    };
                @endphp
                <span class="status-pill {{ $statusClass }}">
                    <i class="fas fa-circle" style="font-size:7px"></i>
                    {{ $application->status_label }}
                </span>
            </div>

            <div class="action-bar">
                <a href="{{ route('superadmin.admissions.index') }}" class="btn-act back">
                    <i class="fas fa-arrow-left"></i> Back to list
                </a>

                @if(in_array($application->status, ['submitted', 'under_review', 'exam_scheduled', 'exam_completed', 'offered']))
                    <form method="POST" action="{{ route('superadmin.admissions.decide', $application) }}" class="d-inline js-confirm"
                          data-icon="question"
                          data-title="Approve {{ $application->student_full_name }}?"
                          data-text="Application {{ $application->reference }} will be marked as approved."
                          data-confirm="Yes, approve" data-color="#10b981">
                        @csrf @method('PATCH')
                        <input type="hidden" name="decision" value="approve">
                        <button type="submit" class="btn-act approve">
                            <i class="fas fa-check"></i> Approve
                        </button>
                    </form>

                    <form method="POST" action="{{ route('superadmin.admissions.decide', $application) }}" class="d-inline js-confirm"
                          data-icon="warning"
                          data-title="Decline {{ $application->student_full_name }}?"
                          data-text="Application {{ $application->reference }} will be marked as declined. You can reopen it later."
                          data-confirm="Yes, decline" data-color="#9B0E16">
                        @csrf @method('PATCH')
                        <input type="hidden" name="decision" value="decline">
                        <button type="submit" class="btn-act decline">
                            <i class="fas fa-times"></i> Decline
                        </button>
                    </form>
                @endif

                @if(in_array($application->status, ['accepted', 'rejected', 'enrolled', 'withdrawn']))
                    <form method="POST" action="{{ route('superadmin.admissions.decide', $application) }}" class="d-inline js-confirm"
                          data-icon="question"
                          data-title="Reopen {{ $application->reference }}?"
                          data-text="It goes back to awaiting a decision."
                          data-confirm="Yes, reopen" data-color="#F58A2E">
                        @csrf @method('PATCH')
                        <input type="hidden" name="decision" value="reopen">
                        <button type="submit" class="btn-act reopen">
                            <i class="fas fa-undo"></i> Reopen
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Parent / Student --}}
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="show-card h-100">
                <div class="section-heading">
                    <i class="fas fa-user-friends"></i> Parent / Guardian
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Full Name</label>
                        <div class="value">{{ $application->parent_full_name ?: '—' }}</div>
                    </div>
                    <div class="info-item">
                        <label>Email</label>
                        <div class="value">{{ $application->parent_email ?: '—' }}</div>
                    </div>
                    <div class="info-item">
                        <label>Phone</label>
                        <div class="value">{{ $application->parent_phone ?: '—' }}</div>
                    </div>
                    <div class="info-item">
                        <label>Relation</label>
                        <div class="value">{{ $application->parent_relation ?: '—' }}</div>
                    </div>
                    <div class="info-item">
                        <label>Occupation</label>
                        <div class="value">{{ $application->parent_occupation ?: '—' }}</div>
                    </div>
                    <div class="info-item" style="grid-column:1/-1">
                        <label>Address</label>
                        <div class="value">{{ $application->parent_address ?: '—' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="show-card h-100">
                <div class="section-heading">
                    <i class="fas fa-user-graduate"></i> Student
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Full Name</label>
                        <div class="value">{{ $application->student_full_name ?: '—' }}</div>
                    </div>
                    <div class="info-item">
                        <label>Date of Birth</label>
                        <div class="value">{{ optional($application->student_dob)->format('d M Y') ?: '—' }}</div>
                    </div>
                    <div class="info-item">
                        <label>Age</label>
                        <div class="value">{{ $application->student_age ?? '—' }}</div>
                    </div>
                    <div class="info-item">
                        <label>Gender</label>
                        <div class="value">{{ $application->student_gender ? ucfirst($application->student_gender) : '—' }}</div>
                    </div>
                    <div class="info-item">
                        <label>State</label>
                        <div class="value">{{ $application->student_state ?: '—' }}</div>
                    </div>
                    <div class="info-item">
                        <label>LGA</label>
                        <div class="value">{{ $application->student_lga ?: '—' }}</div>
                    </div>
                    <div class="info-item">
                        <label>Class Applying</label>
                        <div class="value">{{ $application->class_label ?: '—' }}</div>
                    </div>
                    <div class="info-item">
                        <label>Boarding Pref</label>
                        <div class="value">{{ $application->boarding_pref ? ucfirst($application->boarding_pref) : '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Academic background --}}
    <div class="show-card">
        <div class="section-heading">
            <i class="fas fa-book-open"></i> Academic Background
        </div>
        <div class="info-grid">
            <div class="info-item">
                <label>Previous School</label>
                <div class="value">{{ $application->prev_school ?: '—' }}</div>
            </div>
            <div class="info-item">
                <label>Previous Class</label>
                <div class="value">{{ $application->prev_class ?: '—' }}</div>
            </div>
            <div class="info-item">
                <label>Previous Year</label>
                <div class="value">{{ $application->prev_year ?: '—' }}</div>
            </div>
            <div class="info-item">
                <label>School Location</label>
                <div class="value">{{ $application->prev_school_location ?: '—' }}</div>
            </div>
            <div class="info-item" style="grid-column:1/-1">
                <label>Interests</label>
                <div class="value">
                    @if($application->interests && count($application->interests))
                        {{ implode(', ', $application->interests) }}
                    @else
                        —
                    @endif
                </div>
            </div>
            <div class="info-item" style="grid-column:1/-1">
                <label>Learning Needs</label>
                <div class="value">{{ $application->learning_needs ?: '—' }}</div>
            </div>
        </div>
    </div>

    {{-- Documents --}}
    <div class="show-card">
        <div class="section-heading">
            <i class="fas fa-paperclip"></i> Uploaded Documents
        </div>
        <div class="doc-list">
            @php
                $docs = [
                    ['label' => 'Birth Certificate', 'type' => 'birth_cert', 'path' => $application->doc_birth_cert_path],
                    ['label' => 'Results',           'type' => 'results',    'path' => $application->doc_results_path],
                    ['label' => 'Passport Photo',    'type' => 'passport',   'path' => $application->doc_passport_path],
                    ['label' => 'Extra Document',    'type' => 'extra',      'path' => $application->doc_extra_path],
                ];
            @endphp

            @foreach($docs as $d)
                @php
                    $url = null;
                    try { $url = $application->documentUrl($d['type']); } catch (\Throwable $e) {}
                @endphp
                @if($d['path'])
                    <a href="{{ $url }}" target="_blank" rel="noopener" class="doc-link {{ $url ? '' : 'missing' }}">
                        <i class="fas fa-file-alt"></i>
                        <span>{{ $d['label'] }}</span>
                        <span class="ms-auto text-muted" style="font-size:11px">
                            {{ $url ? 'Open' : 'Unavailable' }}
                        </span>
                    </a>
                @else
                    <div class="doc-link missing">
                        <i class="fas fa-file-excel"></i>
                        <span>{{ $d['label'] }}</span>
                        <span class="ms-auto text-muted" style="font-size:11px">Not uploaded</span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Fees --}}
    <div class="show-card">
        <div class="section-heading">
            <i class="fas fa-receipt"></i> Fees &amp; Payment
        </div>
        <div class="info-grid">
            <div class="info-item">
                <label>Application Fee</label>
                <div class="value">{{ $application->application_fee ? '₦' . number_format($application->application_fee, 2) : '—' }}</div>
            </div>
            <div class="info-item">
                <label>Fee Status</label>
                <div class="value">{{ $application->fee_status ? ucfirst($application->fee_status) : '—' }}</div>
            </div>
            <div class="info-item">
                <label>Payment Reference</label>
                <div class="value">{{ $application->payment_reference ?: '—' }}</div>
            </div>
            <div class="info-item">
                <label>Paid At</label>
                <div class="value">{{ optional($application->fee_paid_at)->format('d M Y, H:i') ?: '—' }}</div>
            </div>
        </div>
    </div>

    {{-- Activity Timeline --}}
    <div class="show-card">
        <div class="section-heading">
            <i class="fas fa-history"></i> Activity Timeline
        </div>
        @if($timeline->isEmpty())
            <p class="text-muted small mb-0">No activity recorded yet.</p>
        @else
            <div class="timeline">
                @foreach($timeline as $log)
                    <div class="timeline-item">
                        <div class="t-title">
                            {{ $log->description }}
                            @if($log->causer)
                                <span class="text-muted fw-normal">— {{ $log->causer->name ?? 'System' }}</span>
                            @endif
                        </div>
                        <div class="t-meta">{{ optional($log->created_at)->format('d M Y, H:i') }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const Toast = Swal.mixin({
        toast: true, position: 'top-end',
        showConfirmButton: false, timer: 3500, timerProgressBar: true,
    });

    @if(session('success'))
        Toast.fire({ icon: 'success', title: @json(session('success')) });
    @endif
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Something went wrong',
            text: @json(session('error')),
            confirmButtonColor: '#06304F',
        });
    @endif

    // Confirm-then-submit for action forms
    document.addEventListener('submit', (e) => {
        const form = e.target.closest('form.js-confirm');
        if (!form || form.dataset.confirmed === '1') return;
        e.preventDefault();
        Swal.fire({
            icon: form.dataset.icon || 'question',
            title: form.dataset.title,
            text: form.dataset.text,
            showCancelButton: true,
            confirmButtonText: form.dataset.confirm || 'Yes',
            confirmButtonColor: form.dataset.color || '#06304F',
            reverseButtons: true,
        }).then((r) => {
            if (r.isConfirmed) {
                form.dataset.confirmed = '1';
                form.submit();
            }
        });
    });
});
</script>
@endpush