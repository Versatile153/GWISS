@extends('layouts.admin')

@section('content')

<style>
    .promotion-page {
        --promo-primary: #4f46e5;
        --promo-primary-dark: #4338ca;
        --promo-primary-light: #eef2ff;
        --promo-dark: #1e1b4b;
        --promo-muted: #64748b;
        --promo-success: #10b981;
        --promo-warning: #f59e0b;
        --promo-danger: #ef4444;
        color: #1e293b;
        padding-bottom: 35px;
    }

    /* ---------- Header ---------- */
    .promotion-header {
        background: linear-gradient(120deg, #312e81 0%, #4f46e5 55%, #6366f1 100%);
        color: #fff;
        padding: 30px 32px;
        border-radius: 20px;
        margin-bottom: 26px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(79, 70, 229, .22);
    }

    .promotion-header::after {
        content: "";
        position: absolute;
        top: -60px;
        right: -60px;
        width: 220px;
        height: 220px;
        background: rgba(255, 255, 255, .07);
        border-radius: 50%;
    }

    .promotion-header::before {
        content: "";
        position: absolute;
        bottom: -90px;
        right: 40px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, .05);
        border-radius: 50%;
    }

    .promotion-header h4 {
        font-weight: 750;
        margin-bottom: 7px;
        font-size: 24px;
        letter-spacing: -.3px;
    }

    .promotion-header p {
        margin: 0;
        color: rgba(255, 255, 255, .82);
        font-size: 13.5px;
    }

    .promotion-header .header-icon {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: rgba(255, 255, 255, .18);
        font-size: 26px;
        position: relative;
        z-index: 1;
        backdrop-filter: blur(4px);
    }

    /* ---------- Cards ---------- */
    .promotion-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 18px;
        padding: 26px;
        margin-bottom: 24px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .04);
        transition: box-shadow .2s ease;
    }

    .promotion-card:hover {
        box-shadow: 0 6px 22px rgba(15, 23, 42, .06);
    }

    .section-heading {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .section-heading i {
        color: var(--promo-primary);
        font-size: 15px;
    }

    .section-subtitle {
        font-size: 12.5px;
        color: var(--promo-muted);
        margin-bottom: 20px;
        line-height: 1.5;
    }

    /* ---------- Form Controls ---------- */
    .promotion-page .form-label {
        font-size: 12.5px;
        font-weight: 650;
        color: #475569;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .promotion-page .form-select,
    .promotion-page .form-control {
        min-height: 46px;
        border: 1px solid #dbe2ea;
        border-radius: 10px;
        font-size: 13.5px;
        box-shadow: none;
        background-color: #fff;
        transition: all .2s ease;
    }

    .promotion-page .form-select:focus,
    .promotion-page .form-control:focus {
        border-color: var(--promo-primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, .10);
    }

    /* ---------- Class Selector ---------- */
    .class-selector {
        background: linear-gradient(135deg, #f8faff, #f1f4ff);
        border: 1px solid #e6eaf5;
        border-radius: 14px;
        padding: 22px;
    }

    /* ---------- Alerts ---------- */
    .promotion-alert {
        border: 0;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .promotion-alert.alert-success {
        background: #ecfdf5;
        color: #065f46;
    }

    .promotion-alert.alert-danger {
        background: #fef2f2;
        color: #991b1b;
    }

    /* ---------- Student Table ---------- */
    .student-table {
        border: 1px solid #e8edf5;
        border-radius: 14px;
        overflow: hidden;
    }

    .student-table table {
        margin-bottom: 0;
    }

    .student-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .6px;
        font-weight: 750;
        padding: 15px 18px;
        border-bottom: 1px solid #e8edf5;
        white-space: nowrap;
    }

    .student-table tbody td {
        padding: 14px 18px;
        font-size: 13.5px;
        vertical-align: middle;
        border-color: #f0f2f6;
    }

    .student-table tbody tr {
        transition: background .15s ease;
    }

    .student-table tbody tr:hover {
        background: #fafbff;
    }

    .student-number {
        color: #94a3b8;
        font-weight: 700;
        font-size: 12px;
    }

    .student-name {
        color: #334155;
        font-weight: 650;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .student-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #eef2ff, #e0e7ff);
        color: var(--promo-primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 12px;
        flex-shrink: 0;
    }

    /* ---------- Decision Selects ---------- */
    .decision {
        min-width: 170px;
        font-weight: 600;
        font-size: 13px;
        border-radius: 9px;
        transition: all .2s ease;
    }

    .decision.decision-promote {
        border-color: #a7f3d0;
        background: #f0fdf9;
        color: #047857;
    }

    .decision.decision-repeat {
        border-color: #fde68a;
        background: #fffbeb;
        color: #b45309;
    }

    .decision.decision-graduate {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .decision.decision-skip {
        border-color: #e2e8f0;
        background: #f8fafc;
        color: #64748b;
    }

    /* ---------- Bulk Actions ---------- */
    .bulk-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .bulk-actions .btn {
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 650;
        padding: 9px 14px;
        transition: all .18s ease;
    }

    .bulk-actions .btn:hover {
        transform: translateY(-1px);
    }

    /* ---------- Promote Button ---------- */
    .btn-promote {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: #fff;
        border: 0;
        border-radius: 10px;
        padding: 12px 26px;
        font-size: 13.5px;
        font-weight: 700;
        box-shadow: 0 6px 18px rgba(79, 70, 229, .28);
        transition: all .2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-promote:hover {
        background: linear-gradient(135deg, #4338ca, #4f46e5);
        color: #fff;
        box-shadow: 0 8px 22px rgba(79, 70, 229, .35);
        transform: translateY(-1px);
    }

    .btn-promote:active {
        transform: translateY(0);
    }

    /* ---------- Empty State ---------- */
    .empty-students {
        padding: 45px 15px !important;
        color: #94a3b8;
        text-align: center;
    }

    .empty-students i {
        display: block;
        font-size: 30px;
        margin-bottom: 10px;
        color: #c7d2fe;
    }

    /* ---------- Footer ---------- */
    .promotion-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid #f0f2f6;
    }

    .promotion-footer small {
        color: #94a3b8;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
        max-width: 480px;
        line-height: 1.5;
    }

    /* ---------- Empty Card ---------- */
    .empty-card-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: linear-gradient(135deg, #eef2ff, #e0e7ff);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        color: #818cf8;
    }

    /* ---------- Stats Badge ---------- */
    .stat-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--promo-primary-light);
        color: var(--promo-primary);
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 650;
    }

    /* ---------- Responsive ---------- */
    @media(max-width: 767px) {
        .promotion-header {
            padding: 22px 18px;
        }

        .promotion-header h4 {
            font-size: 19px;
        }

        .promotion-card {
            padding: 18px;
        }

        .student-table {
            overflow-x: auto;
        }

        .student-table table {
            min-width: 560px;
        }

        .promotion-footer {
            align-items: stretch;
        }

        .promotion-footer button {
            width: 100%;
        }
    }
</style>

<div class="container-fluid promotion-page">

    {{-- Page Header --}}
    <div class="promotion-header">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div>
                <h4>Student Promotion</h4>
                <p>Manage student progression, class repetition and graduation.</p>
            </div>
            <div class="header-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
        </div>
    </div>

    {{-- Select Class --}}
    <div class="promotion-card">
        <div class="section-heading">
            <i class="fas fa-filter"></i> Select Source Class
        </div>
        <div class="section-subtitle">
            Choose the class whose students you want to process for promotion.
        </div>

        <form method="GET" class="class-selector">
            <div class="row align-items-end g-3">
                <div class="col-md-5">
                    <label class="form-label">Current Class</label>
                    <select name="class_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Select class to promote from...</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}"
                                @selected(optional($class)->id === $c->id)>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-7">
                    <small class="text-muted d-flex align-items-center gap-2">
                        <i class="fas fa-info-circle text-primary"></i>
                        Selecting a class will load its registered students.
                    </small>
                </div>
            </div>
        </form>
    </div>

    @if($class)

        <form method="POST"
              action="{{ route('portal.admin.promotions.store') }}"
              id="promotionForm">
            @csrf

            <input type="hidden" name="from_class_id" value="{{ $class->id }}">

            {{-- Promotion Settings --}}
            <div class="promotion-card">
                <div class="section-heading">
                    <i class="fas fa-sliders-h"></i> Promotion Settings
                </div>
                <div class="section-subtitle">
                    Configure the academic session and destination class.
                </div>

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Academic Session</label>
                        <input type="text"
                               name="session"
                               class="form-control"
                               placeholder="2026/2027"
                               value="{{ old('session') }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Promote Students To</label>
                        <select name="to_class_id" class="form-select" id="toClassSelect">
                            <option value="">None — Graduating Class</option>

                            @foreach($classes->where('id', '!=', $class->id) as $c)
                                <option value="{{ $c->id }}"
                                    @selected(old('to_class_id', $class->next_class_id) == $c->id)>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label">Bulk Decision</label>
                        <div class="bulk-actions">
                            <button type="button"
                                    class="btn btn-outline-success"
                                    data-bulk="promote">
                                <i class="fas fa-arrow-up me-1"></i> All Promote
                            </button>

                            <button type="button"
                                    class="btn btn-outline-warning"
                                    data-bulk="repeat">
                                <i class="fas fa-redo me-1"></i> All Repeat
                            </button>

                            <button type="button"
                                    class="btn btn-outline-danger"
                                    data-bulk="graduate">
                                <i class="fas fa-graduation-cap me-1"></i> All Graduate
                            </button>

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    data-bulk="skip">
                                <i class="fas fa-forward me-1"></i> Skip All
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Student List --}}
            <div class="promotion-card">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <div class="section-heading">
                            <i class="fas fa-users"></i> Student Promotion List
                        </div>
                        <div class="section-subtitle mb-0">
                            Class: <strong>{{ $class->name }}</strong>
                        </div>
                    </div>
                    <span class="stat-badge">
                        <i class="fas fa-user-check"></i>
                        {{ $students->count() }} student(s) found
                    </span>
                </div>

                <div class="student-table">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width:65px">S/N</th>
                                <th>Student Name</th>
                                <th style="width:230px">Promotion Decision</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($students as $i => $s)
                                @php
                                    $initials = collect(explode(' ', trim($s->name)))
                                        ->map(fn($p) => strtoupper(substr($p, 0, 1)))
                                        ->take(2)
                                        ->implode('');
                                @endphp
                                <tr>
                                    <td class="student-number">{{ $i + 1 }}</td>
                                    <td class="student-name">
                                        <span class="student-avatar">{{ $initials }}</span>
                                        {{ $s->name }}
                                    </td>
                                    <td>
                                        <select name="decisions[{{ $s->id }}]"
                                                class="form-select decision"
                                                data-student="{{ $s->name }}">
                                            <option value="promote">Promote</option>
                                            <option value="repeat">Repeat Class</option>
                                            <option value="graduate">Graduate</option>
                                            <option value="skip">Skip for Now</option>
                                        </select>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-students">
                                        <i class="fas fa-users"></i>
                                        No students found in this class.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($students->count())
                    <div class="promotion-footer">
                        <small>
                            <i class="fas fa-shield-alt"></i>
                            Review all decisions before processing. This action moves students between classes.
                        </small>

                        <button type="button"
                                class="btn btn-promote"
                                id="processBtn">
                            <i class="fas fa-check-circle"></i>
                            Process Promotions
                        </button>
                    </div>
                @endif
            </div>

        </form>

    @else
        <div class="promotion-card text-center py-5">
            <div class="empty-card-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <h6 class="fw-bold mb-2">Ready to Promote Students?</h6>
            <p class="text-muted small mb-0">
                Select a source class above to view students and configure their promotion decisions.
            </p>
        </div>
    @endif

</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    /* ---------- Session flash via SweetAlert ---------- */
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: @json(session('success')),
            confirmButtonColor: '#4f46e5',
            timer: 4000,
            timerProgressBar: true,
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: @json(session('error')),
            confirmButtonColor: '#ef4444',
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'warning',
            title: 'Validation Error',
            text: @json($errors->first()),
            confirmButtonColor: '#f59e0b',
        });
    @endif
</script>

@if($class)
<script>
    /* ---------- Bulk decision ---------- */
    function applyDecision(value) {
        document.querySelectorAll('.decision').forEach(function (select) {
            select.value = value;
        });
        refreshDecisionStyles();
    }

    document.querySelectorAll('[data-bulk]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const value = this.dataset.bulk;
            applyDecision(value);

            const labels = {
                promote: 'All students set to Promote',
                repeat: 'All students set to Repeat',
                graduate: 'All students set to Graduate',
                skip: 'All students set to Skip',
            };

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: labels[value],
                showConfirmButton: false,
                timer: 1800,
                timerProgressBar: true,
            });
        });
    });

    /* ---------- Colored decision styling ---------- */
    function refreshDecisionStyles() {
        document.querySelectorAll('.decision').forEach(function (sel) {
            sel.classList.remove(
                'decision-promote', 'decision-repeat',
                'decision-graduate', 'decision-skip'
            );
            sel.classList.add('decision-' + sel.value);
        });
    }

    document.querySelectorAll('.decision').forEach(function (sel) {
        sel.addEventListener('change', refreshDecisionStyles);
    });
    refreshDecisionStyles();

    /* ---------- Process promotions ---------- */
    const processBtn = document.getElementById('processBtn');

    if (processBtn) {
        processBtn.addEventListener('click', function () {
            const form = document.getElementById('promotionForm');

            const sessionInput  = form.querySelector('[name="session"]');
            const toClassSelect = form.querySelector('[name="to_class_id"]');
            const decisions     = Array.from(form.querySelectorAll('.decision'));

            const sessionVal   = sessionInput.value.trim();
            const sessionRegex = /^\d{4}\/\d{4}$/;

            if (!sessionRegex.test(sessionVal)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Session',
                    text: 'Please enter the academic session in the format YYYY/YYYY (e.g. 2026/2027).',
                    confirmButtonColor: '#f59e0b',
                });
                sessionInput.focus();
                return;
            }

            const anyPromote = decisions.some(d => d.value === 'promote');

            if (anyPromote && !toClassSelect.value) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Destination Required',
                    text: 'You have students set to Promote but no destination class is selected.',
                    confirmButtonColor: '#f59e0b',
                });
                toClassSelect.focus();
                return;
            }

            const counts = { promote: 0, repeat: 0, graduate: 0, skip: 0 };
            decisions.forEach(d => counts[d.value]++);

            if (counts.promote + counts.repeat + counts.graduate === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'Nothing to Process',
                    text: 'All students are set to "Skip". Choose at least one decision to process.',
                    confirmButtonColor: '#4f46e5',
                });
                return;
            }

            const destName = toClassSelect.value
                ? toClassSelect.options[toClassSelect.selectedIndex].text
                : '—';

            Swal.fire({
                title: 'Confirm Promotion?',
                html: `
                    <div style="text-align:left;font-size:14px;line-height:1.9">
                        <p style="margin-bottom:12px;color:#64748b">
                            You are about to process promotions for
                            <strong>{{ $class->name }}</strong>.
                        </p>
                        <div style="background:#f8fafc;border-radius:10px;padding:14px 16px">
                            <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                                <span>✅ Promote</span>
                                <strong>${counts.promote}</strong>
                            </div>
                            <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                                <span>🔁 Repeat</span>
                                <strong>${counts.repeat}</strong>
                            </div>
                            <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                                <span>🎓 Graduate</span>
                                <strong>${counts.graduate}</strong>
                            </div>
                            <div style="display:flex;justify-content:space-between">
                                <span>⏭️ Skip</span>
                                <strong>${counts.skip}</strong>
                            </div>
                        </div>
                        <p style="margin-top:12px;color:#64748b">
                            <strong>Session:</strong> ${sessionVal}<br>
                            <strong>Destination:</strong> ${destName}
                        </p>
                        <p style="margin-top:10px;color:#ef4444;font-size:12.5px">
                            <i class="fas fa-exclamation-triangle"></i>
                            This action moves students between classes and cannot be undone.
                        </p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-check"></i> Yes, Process',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#94a3b8',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    popup: 'rounded-4',
                },
            }).then(function (result) {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Processing...',
                        html: 'Please wait while promotions are being applied.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: function () {
                            Swal.showLoading();
                        },
                    });

                    processBtn.disabled = true;
                    processBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                    form.submit();
                }
            });
        });
    }
</script>
@endif

@endsection