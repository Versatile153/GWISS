@extends('layouts.dashboard')

@section('title', 'Assignments')
@section('page_title', 'Assignments')
@section('page_sub', 'Create and manage class assignments')

@section('content')
    <div class="asg-wrap">

        {{-- ============================================================
             FORM — New Assignment
             ============================================================ --}}
        <section class="card asg-card">
            <div class="card-h asg-card-head">
                <h2>
                    <svg class="i asg-head-ic"><use href="#i-clipboard"/></svg>
                    New Assignment
                </h2>
            </div>
            <div class="card-b">
                <form method="POST" action="{{ route('staff.assignments.store') }}" class="asg-form">
                    @csrf

                    <div class="asg-row-2">
                        <div class="asg-field">
                            <label class="asg-label" for="asg-class">Class</label>
                            <select id="asg-class" name="school_class_id" required class="asg-control">
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="asg-field">
                            <label class="asg-label" for="asg-due">Due Date</label>
                            <input id="asg-due" type="date" name="due_date" required class="asg-control">
                        </div>
                    </div>

                    <div class="asg-field">
                        <label class="asg-label" for="asg-title">Title</label>
                        <input id="asg-title" type="text" name="title" required
                               placeholder="e.g. Chapter 5 Exercise" class="asg-control">
                    </div>

                    <div class="asg-field">
                        <label class="asg-label" for="asg-desc">Description</label>
                        <textarea id="asg-desc" name="description" rows="3" required
                                  placeholder="Details about the assignment..."
                                  class="asg-control asg-textarea"></textarea>
                    </div>

                    <div class="asg-row-2 asg-row-2--bottom">
                        <div class="asg-field">
                            <label class="asg-label" for="asg-marks">Total Marks</label>
                            <input id="asg-marks" type="number" name="total_marks"
                                   value="10" min="1" required class="asg-control">
                        </div>
                        <div class="asg-field asg-field--action">
                            <button type="submit" class="btn btn-gold asg-submit">
                                <svg class="i" style="font-size:15px;"><use href="#i-check-c"/></svg>
                                Publish Assignment
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        {{-- ============================================================
             LIST — Published Assignments
             ============================================================ --}}
        <section class="card asg-card">
            <div class="card-h asg-card-head">
                <h2>
                    <svg class="i asg-head-ic"><use href="#i-clipboard"/></svg>
                    Published Assignments
                </h2>
                <span class="asg-count">{{ $assignments->count() ?? 0 }} total</span>
            </div>

            @if($assignments->isEmpty())
                <div class="card-b">
                    <div class="empty asg-empty">
                        <svg class="i asg-empty-ic"><use href="#i-clipboard"/></svg>
                        <b>No assignments yet</b>
                        <p>Use the form above to publish your first assignment.</p>
                    </div>
                </div>
            @else
                {{-- Desktop table --}}
                <div class="table-wrap asg-table-wrap">
                    <table class="asg-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Class</th>
                                <th>Due Date</th>
                                <th>Marks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($assignments as $asg)
                                <tr>
                                    <td data-label="Title" class="asg-title">{{ $asg->title }}</td>
                                    <td data-label="Class">
                                        <span class="asg-chip">{{ $asg->schoolClass->name ?? 'N/A' }}</span>
                                    </td>
                                    <td data-label="Due Date" class="asg-due">
                                        <svg class="i" style="font-size:12px;"><use href="#i-cal"/></svg>
                                        {{ \Carbon\Carbon::parse($asg->due_date)->format('M d, Y') }}
                                    </td>
                                    <td data-label="Marks" class="asg-marks">
                                        <span class="asg-marks-badge">{{ $asg->total_marks }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile cards (same data) --}}
                <div class="asg-mobile-list">
                    @foreach($assignments as $asg)
                        <article class="asg-mobile-card">
                            <header class="asg-mobile-head">
                                <div class="asg-mobile-title">{{ $asg->title }}</div>
                                <span class="asg-chip">{{ $asg->schoolClass->name ?? 'N/A' }}</span>
                            </header>
                            <footer class="asg-mobile-foot">
                                <span class="asg-mobile-due">
                                    <svg class="i" style="font-size:13px;"><use href="#i-cal"/></svg>
                                    {{ \Carbon\Carbon::parse($asg->due_date)->format('M d, Y') }}
                                </span>
                                <span class="asg-marks-badge">{{ $asg->total_marks }}<span class="asg-marks-suffix">marks</span></span>
                            </footer>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection

@push('styles')
<style>
/* ============================================================
   ASSIGNMENTS — Brand-aligned responsive styles
   Navy #0A1F44 · Gold #D4AF37 · Cream #F7F1E3 · Crimson #9B2033
   ============================================================ */

.asg-wrap{
    display:grid;
    grid-template-columns:1fr;
    gap:20px;
}

/* ---- Card header accents ---- */
.asg-card-head h2{
    display:inline-flex;
    align-items:center;
    gap:10px;
}
.asg-head-ic{
    font-size:20px;
    color:var(--brand-gold-deep);
    flex:none;
}
.asg-count{
    font-family:var(--body);
    font-size:.72rem;
    font-weight:700;
    letter-spacing:.06em;
    text-transform:uppercase;
    color:var(--brand-gold-deep);
    background:rgba(212,175,55,.12);
    border:1px solid rgba(212,175,55,.28);
    padding:4px 10px;
    border-radius:999px;
    white-space:nowrap;
}

/* ============================================================
   FORM
   ============================================================ */
.asg-form{
    display:grid;
    gap:14px;
}
.asg-row-2{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
}
.asg-row-2--bottom{
    align-items:end;
}
.asg-field{
    display:flex;
    flex-direction:column;
    min-width:0;
}
.asg-field--action{
    justify-content:flex-end;
}
.asg-label{
    display:block;
    font-size:.78rem;
    font-weight:700;
    letter-spacing:.04em;
    text-transform:uppercase;
    color:var(--ink-soft);
    margin-bottom:6px;
}
.asg-control{
    width:100%;
    min-height:44px;
    padding:0 14px;
    border-radius:12px;
    border:1px solid var(--line);
    background:var(--bg-tint);
    color:var(--ink);
    font:inherit;
    font-size:.92rem;
    outline:0;
    transition:border-color .2s, background .2s, box-shadow .2s;
}
.asg-control::placeholder{ color:var(--muted); }
.asg-control:focus{
    border-color:var(--brand-gold);
    background:var(--card);
    box-shadow:0 0 0 4px rgba(212,175,55,.14);
}
select.asg-control{
    appearance:none;
    -webkit-appearance:none;
    background-image:
        linear-gradient(45deg, transparent 50%, var(--brand-gold-deep) 50%),
        linear-gradient(135deg, var(--brand-gold-deep) 50%, transparent 50%);
    background-position:
        calc(100% - 18px) 50%,
        calc(100% - 13px) 50%;
    background-size:5px 5px, 5px 5px;
    background-repeat:no-repeat;
    padding-right:38px;
    cursor:pointer;
}
/* Date input — align the icon with the brand */
input[type="date"].asg-control{
    cursor:pointer;
    color-scheme:light;
}
[data-theme="dark"] input[type="date"].asg-control{
    color-scheme:dark;
}
.asg-textarea{
    padding:12px 14px;
    line-height:1.5;
    resize:vertical;
    min-height:88px;
}
.asg-submit{
    min-height:44px;
    width:100%;
    justify-content:center;
}

/* ============================================================
   DESKTOP TABLE
   ============================================================ */
.asg-table-wrap{
    border-radius:0 0 var(--r) var(--r);
    overflow:hidden;
}
.asg-table{
    width:100%;
    border-collapse:collapse;
    min-width:560px;
}
.asg-table thead th{
    text-align:left;
    padding:14px 20px;
    font-size:.7rem;
    font-weight:800;
    letter-spacing:.1em;
    text-transform:uppercase;
    color:var(--brand-gold-light);
    background:var(--brand-navy);
    border-bottom:1px solid var(--brand-navy-deep);
    white-space:nowrap;
}
.asg-table tbody td{
    padding:14px 20px;
    border-bottom:1px solid var(--line);
    color:var(--ink-soft);
    font-size:.9rem;
    vertical-align:middle;
}
.asg-table tbody tr:last-child td{ border-bottom:0; }
.asg-table tbody tr:nth-child(even) td{
    background:color-mix(in srgb, var(--bg-tint) 50%, transparent);
}
.asg-table tbody tr:hover td{
    background:rgba(212,175,55,.06);
}
.asg-table .asg-title{
    font-weight:700;
    color:var(--brand-navy);
}
[data-theme="dark"] .asg-table .asg-title{ color:var(--ink); }

/* Due date — crimson emphasis (semantic accent) */
.asg-due{
    display:inline-flex;
    align-items:center;
    gap:6px;
    color:var(--brand-crimson);
    font-weight:700;
    font-size:.85rem;
    white-space:nowrap;
}
[data-theme="dark"] .asg-due{ color:#F07489; }
.asg-due svg{ color:var(--brand-crimson); opacity:.75; }
[data-theme="dark"] .asg-due svg{ color:#F07489; }

/* Class chip */
.asg-chip{
    display:inline-flex;
    align-items:center;
    padding:4px 10px;
    border-radius:8px;
    background:var(--bg-tint);
    color:var(--ink-soft);
    border:1px solid var(--line);
    font-size:.78rem;
    font-weight:600;
    white-space:nowrap;
}

/* Marks badge */
.asg-marks{
    white-space:nowrap;
}
.asg-marks-badge{
    display:inline-flex;
    align-items:center;
    gap:4px;
    padding:4px 10px;
    border-radius:8px;
    background:var(--grad-gold);
    color:var(--brand-navy);
    font-weight:800;
    font-size:.8rem;
    letter-spacing:.02em;
    box-shadow:0 2px 6px -2px rgba(212,175,55,.5);
}
.asg-marks-suffix{
    font-size:.68rem;
    font-weight:700;
    opacity:.7;
    letter-spacing:.04em;
    text-transform:uppercase;
}

/* Empty state */
.asg-empty{
    padding:44px 20px;
    border-radius:14px;
    background:var(--bg-tint);
    border:1px dashed var(--line-strong);
    display:block;
}
.asg-empty-ic{
    font-size:38px;
    color:var(--brand-gold-deep);
    opacity:.55;
    margin:0 auto 12px;
    display:block;
}
.asg-empty p{
    font-size:.85rem;
    color:var(--muted);
    margin-top:4px;
}

/* Mobile list hidden by default */
.asg-mobile-list{ display:none; }

/* ============================================================
   RESPONSIVE — Tablet
   ============================================================ */
@media (max-width:900px){
    .asg-table{ min-width:0; }
}

/* ============================================================
   RESPONSIVE — Mobile: form stacks, table becomes cards
   ============================================================ */
@media (max-width:720px){
    .asg-wrap{ gap:14px; }
    .asg-row-2{ grid-template-columns:1fr; gap:14px; }
    .asg-row-2--bottom{ gap:14px; }
    .asg-submit{ width:100%; }

    /* Hide desktop table; show mobile cards */
    .asg-table-wrap{ display:none; }
    .asg-mobile-list{
        display:flex;
        flex-direction:column;
        gap:12px;
        padding:16px;
    }
    .asg-mobile-card{
        position:relative;
        border:1px solid var(--line);
        border-radius:14px;
        background:var(--card);
        box-shadow:var(--shadow-sm);
        padding:14px 16px 14px 20px;
        overflow:hidden;
        transition:transform .2s var(--ease), box-shadow .25s;
    }
    /* Gold accent bar — matches lesson plan cards + nav */
    .asg-mobile-card::before{
        content:'';
        position:absolute;
        left:0; top:0; bottom:0;
        width:4px;
        background:var(--grad-gold);
        border-radius:0 4px 4px 0;
    }
    .asg-mobile-card:hover{
        transform:translateY(-1px);
        box-shadow:var(--shadow-md);
    }
    .asg-mobile-head{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:10px;
        margin-bottom:10px;
    }
    .asg-mobile-title{
        font-family:var(--head);
        font-size:1.05rem;
        font-weight:700;
        color:var(--brand-navy);
        letter-spacing:-.01em;
        line-height:1.25;
        min-width:0;
        overflow:hidden;
        text-overflow:ellipsis;
        display:-webkit-box;
        -webkit-line-clamp:2;
        -webkit-box-orient:vertical;
    }
    [data-theme="dark"] .asg-mobile-title{ color:var(--ink); }
    .asg-mobile-foot{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:10px;
        padding-top:10px;
        border-top:1px dashed var(--line);
    }
    .asg-mobile-due{
        display:inline-flex;
        align-items:center;
        gap:5px;
        font-size:.78rem;
        font-weight:700;
        color:var(--brand-crimson);
    }
    [data-theme="dark"] .asg-mobile-due{ color:#F07489; }
    .asg-mobile-due svg{ color:inherit; opacity:.75; }

    /* Card padding for containers */
    .asg-card .card-b{ padding:16px; }
    .asg-card-head h2{ font-size:1.1rem; }
    .asg-head-ic{ font-size:18px; }
    .asg-count{ font-size:.66rem; padding:3px 8px; }
}

/* ============================================================
   RESPONSIVE — Very small
   ============================================================ */
@media (max-width:380px){
    .asg-mobile-head{
        flex-direction:column;
        align-items:flex-start;
        gap:8px;
    }
    .asg-mobile-title{
        -webkit-line-clamp:3;
    }
    .asg-mobile-list{ padding:12px; gap:10px; }
}
</style>
@endpush