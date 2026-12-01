@extends('layouts.dashboard')

@section('title', 'Lesson Plans')
@section('page_title', 'Lesson Plans')
@section('page_sub', 'Manage your weekly schemes of work')

@section('content')
    <div class="lp-wrap">

        {{-- ============================================================
             FORM — Create New Plan
             ============================================================ --}}
        <section class="card lp-card">
            <div class="card-h lp-card-head">
                <h2>
                    <svg class="i lp-head-ic"><use href="#i-book"/></svg>
                    Create New Plan
                </h2>
            </div>
            <div class="card-b">
                <form method="POST" action="{{ route('staff.lesson-plans.store') }}" class="lp-form">
                    @csrf

                    <div class="lp-row-2">
                        <div class="lp-field">
                            <label class="lp-label" for="lp-class">Class</label>
                            <select id="lp-class" name="school_class_id" required class="lp-control">
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="lp-field">
                            <label class="lp-label" for="lp-subject">Subject</label>
                            <input id="lp-subject" type="text" name="subject" required
                                   placeholder="e.g. Mathematics" class="lp-control">
                        </div>
                    </div>

                    <div class="lp-field">
                        <label class="lp-label" for="lp-topic">Topic</label>
                        <input id="lp-topic" type="text" name="topic" required
                               placeholder="e.g. Introduction to Algebra" class="lp-control">
                    </div>

                    <div class="lp-field">
                        <label class="lp-label" for="lp-objectives">
                            Objectives <span class="lp-optional">(Optional)</span>
                        </label>
                        <textarea id="lp-objectives" name="objectives" rows="3"
                                  placeholder="What should students learn?"
                                  class="lp-control lp-textarea"></textarea>
                    </div>

                    <div class="lp-actions">
                        <button type="submit" class="btn btn-gold lp-submit">
                            <svg class="i" style="font-size:15px;"><use href="#i-check-c"/></svg>
                            Save Lesson Plan
                        </button>
                    </div>
                </form>
            </div>
        </section>

        {{-- ============================================================
             LIST — My Lesson Plans
             ============================================================ --}}
        <section class="card lp-card">
            <div class="card-h lp-card-head">
                <h2>
                    <svg class="i lp-head-ic"><use href="#i-clipboard"/></svg>
                    My Lesson Plans
                </h2>
                <span class="lp-count">{{ $plans->count() ?? 0 }} total</span>
            </div>

            @if($plans->isEmpty())
                <div class="card-b">
                    <div class="empty lp-empty">
                        <svg class="i lp-empty-ic"><use href="#i-book"/></svg>
                        <b>No lesson plans yet</b>
                        <p>Use the form above to create your first plan.</p>
                    </div>
                </div>
            @else
                {{-- Desktop table --}}
                <div class="table-wrap lp-table-wrap">
                    <table class="lp-table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Topic</th>
                                <th>Class</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($plans as $plan)
                                <tr>
                                    <td data-label="Subject" class="lp-subject">{{ $plan->subject }}</td>
                                    <td data-label="Topic">{{ $plan->topic }}</td>
                                    <td data-label="Class">
                                        <span class="lp-chip">{{ $plan->schoolClass->name ?? 'N/A' }}</span>
                                    </td>
                                    <td data-label="Date" class="lp-date">
                                        {{ $plan->created_at->format('M d, Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile cards (rendered from the same data) --}}
                <div class="lp-mobile-list">
                    @foreach($plans as $plan)
                        <article class="lp-mobile-card">
                            <header class="lp-mobile-head">
                                <div class="lp-mobile-subject">{{ $plan->subject }}</div>
                                <span class="lp-chip">{{ $plan->schoolClass->name ?? 'N/A' }}</span>
                            </header>
                            <div class="lp-mobile-topic">{{ $plan->topic }}</div>
                            <footer class="lp-mobile-foot">
                                <svg class="i" style="font-size:13px;"><use href="#i-cal"/></svg>
                                {{ $plan->created_at->format('M d, Y') }}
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
   LESSON PLANS — Brand-aligned responsive styles
   Navy #0A1F44 · Gold #D4AF37 · Cream #F7F1E3 · Crimson #9B2033
   ============================================================ */

.lp-wrap{
    display:grid;
    grid-template-columns:1fr;
    gap:20px;
}

/* ---- Card header accents ---- */
.lp-card-head h2{
    display:inline-flex;
    align-items:center;
    gap:10px;
}
.lp-head-ic{
    font-size:20px;
    color:var(--brand-gold-deep);
    flex:none;
}
.lp-count{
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
.lp-form{
    display:grid;
    gap:14px;
}
.lp-row-2{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
}
.lp-field{
    display:flex;
    flex-direction:column;
    min-width:0;
}
.lp-label{
    display:block;
    font-size:.78rem;
    font-weight:700;
    letter-spacing:.04em;
    text-transform:uppercase;
    color:var(--ink-soft);
    margin-bottom:6px;
}
.lp-optional{
    font-weight:500;
    text-transform:none;
    letter-spacing:0;
    color:var(--muted);
    font-size:.72rem;
    margin-left:2px;
}
.lp-control{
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
.lp-control::placeholder{ color:var(--muted); }
.lp-control:focus{
    border-color:var(--brand-gold);
    background:var(--card);
    box-shadow:0 0 0 4px rgba(212,175,55,.14);
}
select.lp-control{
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
.lp-textarea{
    padding:12px 14px;
    line-height:1.5;
    resize:vertical;
    min-height:80px;
}
.lp-actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:4px;
}
.lp-submit{
    min-height:44px;
}

/* ============================================================
   DESKTOP TABLE
   ============================================================ */
.lp-table-wrap{
    border-radius:0 0 var(--r) var(--r);
    overflow:hidden;
}
.lp-table{
    width:100%;
    border-collapse:collapse;
    min-width:560px;
}
.lp-table thead th{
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
.lp-table tbody td{
    padding:14px 20px;
    border-bottom:1px solid var(--line);
    color:var(--ink-soft);
    font-size:.9rem;
    vertical-align:middle;
}
.lp-table tbody tr:last-child td{ border-bottom:0; }
.lp-table tbody tr:nth-child(even) td{
    background:color-mix(in srgb, var(--bg-tint) 50%, transparent);
}
.lp-table tbody tr:hover td{
    background:rgba(212,175,55,.06);
}
.lp-table .lp-subject{
    font-weight:700;
    color:var(--brand-navy);
}
[data-theme="dark"] .lp-table .lp-subject{ color:var(--ink); }

/* Class chip */
.lp-chip{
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

.lp-date{
    color:var(--muted);
    font-size:.84rem;
    white-space:nowrap;
}

/* Empty state */
.lp-empty{
    padding:44px 20px;
    border-radius:14px;
    background:var(--bg-tint);
    border:1px dashed var(--line-strong);
    display:block;
}
.lp-empty-ic{
    font-size:38px;
    color:var(--brand-gold-deep);
    opacity:.55;
    margin:0 auto 12px;
    display:block;
}
.lp-empty p{
    font-size:.85rem;
    color:var(--muted);
    margin-top:4px;
}

/* Mobile list hidden by default */
.lp-mobile-list{ display:none; }

/* ============================================================
   RESPONSIVE — Tablet
   ============================================================ */
@media (max-width:900px){
    .lp-table{ min-width:0; }
}

/* ============================================================
   RESPONSIVE — Mobile: form stacks, table becomes cards
   ============================================================ */
@media (max-width:720px){
    .lp-wrap{ gap:14px; }
    .lp-row-2{ grid-template-columns:1fr; gap:14px; }
    .lp-actions{ flex-direction:column; }
    .lp-submit{ width:100%; justify-content:center; }

    /* Hide desktop table; show mobile cards */
    .lp-table-wrap{ display:none; }
    .lp-mobile-list{
        display:flex;
        flex-direction:column;
        gap:12px;
        padding:16px;
    }
    .lp-mobile-card{
        position:relative;
        border:1px solid var(--line);
        border-radius:14px;
        background:var(--card);
        box-shadow:var(--shadow-sm);
        padding:14px 16px 14px 20px;
        overflow:hidden;
        transition:transform .2s var(--ease), box-shadow .25s;
    }
    /* Gold accent bar — matches active nav + question cards */
    .lp-mobile-card::before{
        content:'';
        position:absolute;
        left:0; top:0; bottom:0;
        width:4px;
        background:var(--grad-gold);
        border-radius:0 4px 4px 0;
    }
    .lp-mobile-card:hover{
        transform:translateY(-1px);
        box-shadow:var(--shadow-md);
    }
    .lp-mobile-head{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:10px;
        margin-bottom:8px;
    }
    .lp-mobile-subject{
        font-family:var(--head);
        font-size:1.05rem;
        font-weight:700;
        color:var(--brand-navy);
        letter-spacing:-.01em;
        line-height:1.2;
        min-width:0;
        overflow:hidden;
        text-overflow:ellipsis;
        white-space:nowrap;
    }
    [data-theme="dark"] .lp-mobile-subject{ color:var(--ink); }
    .lp-mobile-topic{
        font-size:.86rem;
        color:var(--ink-soft);
        line-height:1.45;
        margin-bottom:10px;
        word-break:break-word;
    }
    .lp-mobile-foot{
        display:inline-flex;
        align-items:center;
        gap:5px;
        font-size:.75rem;
        color:var(--muted);
        padding-top:8px;
        border-top:1px dashed var(--line);
        width:100%;
    }
    .lp-mobile-foot svg{ color:var(--brand-gold-deep); }

    /* Card padding for the list container */
    .lp-card .card-b{ padding:16px; }
    .lp-card-head h2{ font-size:1.1rem; }
    .lp-head-ic{ font-size:18px; }
    .lp-count{ font-size:.66rem; padding:3px 8px; }
}

/* ============================================================
   RESPONSIVE — Very small
   ============================================================ */
@media (max-width:380px){
    .lp-mobile-head{
        flex-direction:column;
        align-items:flex-start;
        gap:6px;
    }
    .lp-mobile-subject{
        white-space:normal;
        word-break:break-word;
    }
    .lp-mobile-list{ padding:12px; gap:10px; }
}
</style>
@endpush