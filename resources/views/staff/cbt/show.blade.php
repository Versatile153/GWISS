@extends('layouts.dashboard')

@section('title', $exam->title)
@section('page_title', $exam->title)
@section('page_sub', $exam->exam_type . ' · ' . $siblings->count() . ' subject(s)')

@section('page_actions')
    <form method="POST" action="{{ route('staff.exams.submit', $exam) }}" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-gold">
            <svg class="i" style="font-size:15px;margin-right:2px;"><use href="#i-check-c"/></svg>
            Submit for Approval
        </button>
    </form>
    <a href="{{ route('staff.exams') }}" class="btn btn-ghost">
        <svg class="i" style="font-size:15px;"><use href="#i-arrow"/></svg>
        Back
    </a>
@endsection

@section('content')
    @if(session('status'))
        <div class="alert ok" role="status">{{ session('status') }}</div>
    @endif

    @error('questions')<div class="alert bad" role="alert">{{ $message }}</div>@enderror
    @error('excel_file')<div class="alert bad" role="alert">{{ $message }}</div>@enderror

    <div class="exam-grid">
        @foreach($siblings as $subjectExam)
            <div class="card exam-card">
                <div class="card-h exam-card-head">
                    <div class="exam-head-main">
                        <img src="https://i.imgur.com/hVYde0j.png" alt="" class="exam-crest">
                        <div class="exam-head-text">
                            <h2>{{ $subjectExam->subject }}</h2>
                            <span class="exam-meta">
                                <svg class="i" style="font-size:13px;"><use href="#i-clock"/></svg>
                                {{ $subjectExam->duration_minutes }} min
                                <span class="exam-dot">·</span>
                                <svg class="i" style="font-size:13px;"><use href="#i-clipboard"/></svg>
                                {{ $subjectExam->questions->count() }} question(s)
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-b exam-card-body">

                    {{-- Toolbar: template + upload --}}
                    <div class="exam-toolbar">
                        <a href="{{ route('staff.exams.template') }}" class="btn btn-ghost exam-template-btn">
                            <svg class="i" style="font-size:15px;"><use href="#i-down"/></svg>
                            Download Template (CSV)
                        </a>

                        <form method="POST" action="{{ route('staff.exams.import', $subjectExam) }}"
                              enctype="multipart/form-data" class="exam-upload">
                            @csrf
                            <label class="file-drop" for="file-{{ $subjectExam->id }}">
                                <svg class="i" style="font-size:16px;"><use href="#i-file"/></svg>
                                <span class="file-drop-text">Choose Excel / CSV</span>
                                <input type="file" id="file-{{ $subjectExam->id }}" name="excel_file"
                                       accept=".xlsx,.xls,.csv" required>
                            </label>
                            <button type="submit" class="btn btn-navy exam-upload-btn">
                                <svg class="i" style="font-size:15px;"><use href="#i-up"/></svg>
                                Upload Questions
                            </button>
                        </form>
                    </div>

                    @if($subjectExam->questions->isEmpty())
                        <div class="empty exam-empty">
                            <svg class="i exam-empty-ic"><use href="#i-clipboard"/></svg>
                            <b>No questions yet</b>
                            <p>Upload an Excel file with columns:</p>
                            <code>question, option_a, option_b, option_c, option_d, correct_answer, marks</code>
                        </div>
                    @else
                        <div class="table-wrap exam-table-wrap">
                            <table class="exam-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th class="col-question">Question</th>
                                        <th>A</th>
                                        <th>B</th>
                                        <th>C</th>
                                        <th>D</th>
                                        <th>Answer</th>
                                        <th>Marks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subjectExam->questions as $i => $q)
                                        <tr>
                                            <td data-label="#">{{ $i + 1 }}</td>
                                            <td data-label="Question" class="col-question">{{ $q->question }}</td>
                                            <td data-label="A">{{ $q->option_a }}</td>
                                            <td data-label="B">{{ $q->option_b }}</td>
                                            <td data-label="C">{{ $q->option_c }}</td>
                                            <td data-label="D">{{ $q->option_d }}</td>
                                            <td data-label="Answer">
                                                <span class="answer-badge">{{ $q->correct_answer }}</span>
                                            </td>
                                            <td data-label="Marks">{{ $q->marks }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('styles')
<style>
/* ============================================================
   EXAM MANAGEMENT — Brand-aligned responsive styles
   Navy #0A1F44 · Gold #D4AF37 · Cream #F7F1E3 · Crimson #9B2033
   ============================================================ */

.exam-grid{
    display:grid;
    grid-template-columns:1fr;
    gap:18px;
}

/* ---- Card header with crest ---- */
.exam-card{
    overflow:hidden;
}
.exam-card-head{
    padding:16px 20px;
    background:
        linear-gradient(90deg, rgba(212,175,55,.06), transparent 40%),
        var(--card);
}
.exam-head-main{
    display:flex;
    align-items:center;
    gap:14px;
    min-width:0;
    flex:1;
}
.exam-crest{
    width:42px;
    height:42px;
    flex:none;
    border-radius:50%;
    padding:3px;
    background:radial-gradient(circle at 30% 30%, #fff 0%, var(--brand-cream) 60%, var(--brand-parchment) 100%);
    border:2px solid var(--brand-gold);
    box-shadow:0 0 0 2px rgba(212,175,55,.14);
    object-fit:contain;
}
.exam-head-text{
    min-width:0;
    flex:1;
}
.exam-head-text h2{
    font-family:var(--head);
    font-size:1.2rem;
    font-weight:700;
    color:var(--brand-navy);
    letter-spacing:-.01em;
    line-height:1.2;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}
[data-theme="dark"] .exam-head-text h2{ color:var(--ink); }
.exam-meta{
    display:inline-flex;
    align-items:center;
    gap:5px;
    flex-wrap:wrap;
    margin-top:4px;
    font-size:.75rem;
    color:var(--muted);
}
.exam-meta svg{ color:var(--brand-gold-deep); }
.exam-dot{ opacity:.5; margin:0 2px; }

/* ---- Card body ---- */
.exam-card-body{
    padding:20px;
}

/* ---- Toolbar ---- */
.exam-toolbar{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    align-items:stretch;
    margin-bottom:18px;
    padding-bottom:18px;
    border-bottom:1px dashed var(--line);
}
.exam-template-btn{
    min-height:40px;
    padding:8px 14px;
    font-size:.82rem;
    gap:6px;
    flex:none;
}
.exam-upload{
    display:flex;
    gap:10px;
    flex:1;
    min-width:260px;
    flex-wrap:wrap;
}

/* File drop zone */
.file-drop{
    flex:1;
    min-width:180px;
    display:flex;
    align-items:center;
    gap:10px;
    padding:8px 14px;
    border:1.5px dashed var(--line-strong);
    border-radius:12px;
    background:var(--bg-tint);
    cursor:pointer;
    transition:border-color .2s, background .2s;
    font-size:.82rem;
    color:var(--muted);
    position:relative;
    overflow:hidden;
}
.file-drop:hover{
    border-color:var(--brand-gold);
    background:var(--card);
    color:var(--brand-navy);
}
[data-theme="dark"] .file-drop:hover{ color:var(--ink); }
.file-drop svg{ color:var(--brand-gold-deep); flex:none; }
.file-drop-text{
    flex:1;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
    font-weight:500;
}
.file-drop input[type="file"]{
    position:absolute;
    inset:0;
    opacity:0;
    cursor:pointer;
    width:100%;
    height:100%;
}
.file-drop.has-file{
    border-color:var(--brand-gold);
    background:rgba(212,175,55,.08);
    color:var(--brand-navy);
    border-style:solid;
}
[data-theme="dark"] .file-drop.has-file{ color:var(--ink); }

.exam-upload-btn{
    min-height:40px;
    padding:8px 16px;
    font-size:.85rem;
    gap:6px;
    flex:none;
}

/* ---- Empty state ---- */
.exam-empty{
    padding:36px 20px;
    text-align:center;
    border-radius:14px;
    background:var(--bg-tint);
    border:1px dashed var(--line-strong);
}
.exam-empty-ic{
    font-size:36px;
    color:var(--brand-gold-deep);
    margin:0 auto 10px;
    opacity:.6;
    display:block;
}
.exam-empty b{
    display:block;
    font-family:var(--head);
    font-size:1.15rem;
    color:var(--brand-navy);
    margin-bottom:6px;
}
[data-theme="dark"] .exam-empty b{ color:var(--ink); }
.exam-empty p{
    font-size:.85rem;
    color:var(--muted);
    margin-bottom:8px;
}
.exam-empty code{
    display:inline-block;
    font-family:var(--mono);
    font-size:.72rem;
    background:var(--card);
    border:1px solid var(--line);
    color:var(--brand-crimson);
    padding:6px 10px;
    border-radius:8px;
    word-break:break-word;
    max-width:100%;
}

/* ---- Table ---- */
.exam-table-wrap{
    border-radius:12px;
    border:1px solid var(--line);
    overflow:hidden;
}
.exam-table{
    width:100%;
    border-collapse:collapse;
    font-size:.85rem;
}
.exam-table thead th{
    text-align:left;
    padding:11px 12px;
    font-size:.68rem;
    font-weight:800;
    letter-spacing:.1em;
    text-transform:uppercase;
    color:var(--brand-gold-light);
    background:var(--brand-navy);
    border-bottom:1px solid var(--brand-navy-deep);
    white-space:nowrap;
}
.exam-table thead th.col-question{ min-width:180px; }
.exam-table tbody td{
    padding:11px 12px;
    border-bottom:1px solid var(--line);
    color:var(--ink-soft);
    vertical-align:top;
    line-height:1.45;
}
[data-theme="dark"] .exam-table tbody td{ color:var(--ink-soft); }
.exam-table tbody tr:last-child td{ border-bottom:0; }
.exam-table tbody tr:nth-child(even) td{
    background:color-mix(in srgb, var(--bg-tint) 55%, transparent);
}
.exam-table tbody tr:hover td{
    background:rgba(212,175,55,.06);
}
.exam-table .col-question{
    color:var(--ink);
    font-weight:500;
}
[data-theme="dark"] .exam-table .col-question{ color:var(--ink); }

/* Answer badge — gold seal */
.answer-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:26px;
    height:26px;
    padding:0 8px;
    border-radius:50%;
    background:var(--grad-gold);
    color:var(--brand-navy);
    font-weight:800;
    font-size:.78rem;
    box-shadow:0 2px 6px -2px rgba(212,175,55,.6);
    letter-spacing:.02em;
}

/* ============================================================
   RESPONSIVE — Tablet
   ============================================================ */
@media (max-width:900px){
    .exam-toolbar{ flex-direction:column; align-items:stretch; }
    .exam-template-btn{ justify-content:center; }
    .exam-upload{ min-width:0; }
}

/* ============================================================
   RESPONSIVE — Mobile: cards instead of table
   ============================================================ */
@media (max-width:720px){
    .exam-card-head{ padding:14px 16px; }
    .exam-card-body{ padding:16px; }
    .exam-crest{ width:36px; height:36px; }
    .exam-head-text h2{ font-size:1.1rem; }
    .exam-meta{ font-size:.72rem; }

    .exam-toolbar{ gap:10px; margin-bottom:14px; padding-bottom:14px; }
    .exam-upload{ flex-direction:column; gap:10px; }
    .file-drop{ min-height:44px; }
    .exam-upload-btn{ width:100%; justify-content:center; }

    /* Hide table header; rows become cards */
    .exam-table-wrap{
        border:0;
        background:transparent;
        overflow:visible;
    }
    .exam-table{ display:block; }
    .exam-table thead{ display:none; }
    .exam-table tbody{ display:flex; flex-direction:column; gap:12px; }
    .exam-table tbody tr{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:0;
        padding:12px 14px;
        border:1px solid var(--line);
        border-radius:14px;
        background:var(--card);
        box-shadow:var(--shadow-sm);
        position:relative;
        overflow:hidden;
    }
    /* gold accent bar on the left of each question card */
    .exam-table tbody tr::before{
        content:'';
        position:absolute;
        left:0; top:0; bottom:0;
        width:4px;
        background:var(--grad-gold);
        border-radius:0 4px 4px 0;
    }
    .exam-table tbody tr:nth-child(even) td,
    .exam-table tbody tr:hover td{
        background:transparent;
    }
    .exam-table tbody td{
        padding:6px 8px;
        border-bottom:0;
        font-size:.82rem;
        display:flex;
        flex-direction:column;
        gap:2px;
        min-width:0;
        word-break:break-word;
    }
    .exam-table tbody td::before{
        content:attr(data-label);
        font-size:.62rem;
        font-weight:800;
        letter-spacing:.1em;
        text-transform:uppercase;
        color:var(--muted);
        margin-bottom:2px;
    }
    /* Number cell (row index) */
    .exam-table tbody td:first-child{
        grid-column:1 / -1;
        flex-direction:row;
        align-items:center;
        gap:6px;
        padding-bottom:8px;
        margin-bottom:6px;
        border-bottom:1px dashed var(--line);
    }
    .exam-table tbody td:first-child::before{ content:'Question'; }
    .exam-table tbody td:first-child{
        font-family:var(--head);
        font-size:1rem;
        font-weight:700;
        color:var(--brand-navy);
    }
    [data-theme="dark"] .exam-table tbody td:first-child{ color:var(--brand-gold-light); }
    .exam-table tbody td:first-child{
        /* Show "#N" as the value, label handled by ::before */
        font-family:var(--head);
    }
    /* Question text — spans full width */
    .exam-table tbody td.col-question{
        grid-column:1 / -1;
        padding-top:0;
        margin-bottom:4px;
        color:var(--ink);
        font-weight:600;
        font-size:.88rem;
        line-height:1.45;
    }
    /* Options A/B/C/D — 2x2 */
    .exam-table tbody td:nth-child(3),
    .exam-table tbody td:nth-child(4),
    .exam-table tbody td:nth-child(5),
    .exam-table tbody td:nth-child(6){
        background:var(--bg-tint);
        border-radius:8px;
        margin:2px 0;
        padding:8px 10px;
    }
    /* Answer + Marks sit side by side */
    .exam-table tbody td:nth-child(7){
        grid-column:1 / 2;
        align-items:flex-start;
    }
    .exam-table tbody td:nth-child(8){
        grid-column:2 / 3;
        align-items:flex-end;
    }
    .answer-badge{
        min-width:30px;
        height:30px;
        font-size:.85rem;
    }
}

/* ============================================================
   RESPONSIVE — Very small
   ============================================================ */
@media (max-width:380px){
    .exam-table tbody tr{ grid-template-columns:1fr; }
    .exam-table tbody td:nth-child(3),
    .exam-table tbody td:nth-child(4),
    .exam-table tbody td:nth-child(5),
    .exam-table tbody td:nth-child(6){
        grid-column:1 / -1;
    }
    .exam-table tbody td:nth-child(7),
    .exam-table tbody td:nth-child(8){
        grid-column:auto;
        align-items:flex-start;
    }
}
</style>
@endpush

@push('scripts')
<script>
(function(){
    // Enhance file inputs with chosen-file feedback
    document.querySelectorAll('.file-drop input[type="file"]').forEach(function(input){
        input.addEventListener('change', function(){
            var label = input.closest('.file-drop');
            var textEl = label.querySelector('.file-drop-text');
            if (!textEl) return;
            if (input.files && input.files.length){
                var name = input.files[0].name;
                textEl.textContent = name.length > 32 ? name.slice(0,29) + '…' : name;
                label.classList.add('has-file');
            } else {
                textEl.textContent = 'Choose Excel / CSV';
                label.classList.remove('has-file');
            }
        });
    });
})();
</script>
@endpush