@extends('layouts.dashboard')

@section('title', 'Resources')
@section('page_title', 'Learning Resources')
@section('page_sub', 'Upload and manage study materials for your students')

@section('content')
    <div class="res-wrap">

        @if(session('status'))
            <div class="alert ok res-alert" role="status">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert bad res-alert" role="alert">
                <div>
                    <strong>Please fix the following:</strong>
                    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            </div>
        @endif

        {{-- ============================================================
             FORM ！ Upload New Resource
             ============================================================ --}}
        <section class="card res-card res-card--form">
            <div class="card-h res-card-head">
                <h2>
                    <svg class="i res-head-ic"><use href="#i-up"/></svg>
                    Upload New Resource
                </h2>
            </div>
            <div class="card-b">
                <form method="POST" action="{{ route('staff.resources.store') }}"
                      enctype="multipart/form-data" class="res-form">
                    @csrf

                    <div class="res-field">
                        <label class="res-label" for="res-title">Title</label>
                        <input id="res-title" type="text" name="title" required
                               placeholder="e.g. Chapter 5 Notes" class="res-control">
                    </div>

                    <div class="res-field">
                        <label class="res-label" for="res-class">Class</label>
                        <select id="res-class" name="school_class_id" required class="res-control">
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="res-field">
                        <label class="res-label" for="res-subject">
                            Subject <span class="res-optional">(Optional)</span>
                        </label>
                        <input id="res-subject" type="text" name="subject"
                               placeholder="e.g. Mathematics" class="res-control">
                    </div>

                    <div class="res-field">
                        <label class="res-label" for="res-desc">
                            Description <span class="res-optional">(Optional)</span>
                        </label>
                        <textarea id="res-desc" name="description" rows="2"
                                  placeholder="Short summary..."
                                  class="res-control res-textarea"></textarea>
                    </div>

                    <div class="res-field">
                        <label class="res-label" for="res-file">
                            File <span class="res-optional">(PDF, DOCX, PPTX, etc.)</span>
                        </label>
                        <label class="res-file-drop" for="res-file">
                            <svg class="i res-file-icon"><use href="#i-file"/></svg>
                            <span class="res-file-text" data-default="Choose a file or drag it here">
                                Choose a file or drag it here
                            </span>
                            <input id="res-file" type="file" name="file" required>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-gold res-submit">
                        <svg class="i" style="font-size:15px;"><use href="#i-up"/></svg>
                        Upload Resource
                    </button>
                </form>
            </div>
        </section>

        {{-- ============================================================
             LIST ！ My Uploads
             ============================================================ --}}
        <section class="card res-card res-card--list">
            <div class="card-h res-card-head">
                <h2>
                    <svg class="i res-head-ic"><use href="#i-file"/></svg>
                    My Uploads
                </h2>
                <span class="res-count">{{ $resources->count() ?? 0 }} total</span>
            </div>

            @if($resources->isEmpty())
                <div class="card-b">
                    <div class="empty res-empty">
                        <svg class="i res-empty-ic"><use href="#i-file"/></svg>
                        <b>No resources uploaded yet</b>
                        <p>Use the form to add your first study material.</p>
                    </div>
                </div>
            @else
                {{-- Desktop table --}}
                <div class="table-wrap res-table-wrap">
                    <table class="res-table">
                        <thead>
                            <tr>
                                <th>Resource</th>
                                <th>Class</th>
                                <th class="res-th-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($resources as $res)
                                <tr>
                                    <td data-label="Resource" class="res-title-cell">
                                        <b class="res-title">{{ $res->title }}</b>
                                        <span class="res-meta">
                                            <span class="res-filetype">{{ strtoupper($res->file_type) }}</span>
                                            <span class="res-meta-dot">，</span>
                                            <span>{{ $res->subject ?? 'General' }}</span>
                                        </span>
                                    </td>
                                    <td data-label="Class">
                                        <span class="res-chip">{{ $res->schoolClass->name ?? 'All' }}</span>
                                    </td>
                                    <td data-label="Actions" class="res-actions-cell">
                                        <a href="{{ asset('storage/' . $res->file_path) }}" target="_blank"
                                           class="res-btn res-btn--view">
                                            <svg class="i" style="font-size:13px;"><use href="#i-file"/></svg>
                                            View
                                        </a>
                                        <form method="POST" action="{{ route('staff.resources.destroy', $res) }}"
                                              class="res-delete-form"
                                              onsubmit="return confirm('Delete this resource?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="res-btn res-btn--delete">
                                                <svg class="i" style="font-size:13px;"><use href="#i-x"/></svg>
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile cards --}}
                <div class="res-mobile-list">
                    @foreach($resources as $res)
                        <article class="res-mobile-card">
                            <header class="res-mobile-head">
                                <div class="res-mobile-title">{{ $res->title }}</div>
                                <span class="res-chip">{{ $res->schoolClass->name ?? 'All' }}</span>
                            </header>
                            <div class="res-mobile-meta">
                                <span class="res-filetype">{{ strtoupper($res->file_type) }}</span>
                                <span class="res-meta-dot">，</span>
                                <span>{{ $res->subject ?? 'General' }}</span>
                            </div>
                            <footer class="res-mobile-actions">
                                <a href="{{ asset('storage/' . $res->file_path) }}" target="_blank"
                                   class="res-btn res-btn--view res-btn--block">
                                    <svg class="i" style="font-size:13px;"><use href="#i-file"/></svg>
                                    View
                                </a>
                                <form method="POST" action="{{ route('staff.resources.destroy', $res) }}"
                                      class="res-delete-form res-delete-form--block"
                                      onsubmit="return confirm('Delete this resource?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="res-btn res-btn--delete res-btn--block">
                                        <svg class="i" style="font-size:13px;"><use href="#i-x"/></svg>
                                        Delete
                                    </button>
                                </form>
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
   RESOURCES ！ Brand-aligned responsive styles
   Navy #0A1F44 ， Gold #D4AF37 ， Cream #F7F1E3 ， Crimson #9B2033
   ============================================================ */

.res-wrap{
    display:grid;
    grid-template-columns:1fr 2fr;
    gap:20px;
    align-items:start;
}

/* Alerts ！ use existing .alert classes, only add spacing tweaks */
.res-alert{ margin-bottom:0; }
.res-alert ul{ margin:6px 0 0 18px; }

/* ---- Card header accents ---- */
.res-card-head h2{
    display:inline-flex;
    align-items:center;
    gap:10px;
}
.res-head-ic{
    font-size:20px;
    color:var(--brand-gold-deep);
    flex:none;
}
.res-count{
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
.res-form{
    display:grid;
    gap:14px;
}
.res-field{
    display:flex;
    flex-direction:column;
    min-width:0;
}
.res-label{
    display:block;
    font-size:.78rem;
    font-weight:700;
    letter-spacing:.04em;
    text-transform:uppercase;
    color:var(--ink-soft);
    margin-bottom:6px;
}
.res-optional{
    font-weight:500;
    text-transform:none;
    letter-spacing:0;
    color:var(--muted);
    font-size:.72rem;
    margin-left:2px;
}
.res-control{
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
.res-control::placeholder{ color:var(--muted); }
.res-control:focus{
    border-color:var(--brand-gold);
    background:var(--card);
    box-shadow:0 0 0 4px rgba(212,175,55,.14);
}
select.res-control{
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
.res-textarea{
    padding:12px 14px;
    line-height:1.5;
    resize:vertical;
    min-height:80px;
}

/* File drop-zone */
.res-file-drop{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 14px;
    min-height:48px;
    border:1.5px dashed var(--line-strong);
    border-radius:12px;
    background:var(--bg-tint);
    color:var(--muted);
    cursor:pointer;
    transition:border-color .2s, background .2s, color .2s;
    position:relative;
    overflow:hidden;
    font-size:.85rem;
    font-weight:500;
}
.res-file-drop:hover{
    border-color:var(--brand-gold);
    background:var(--card);
    color:var(--brand-navy);
}
[data-theme="dark"] .res-file-drop:hover{ color:var(--ink); }
.res-file-icon{
    font-size:18px;
    color:var(--brand-gold-deep);
    flex:none;
}
.res-file-text{
    flex:1;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}
.res-file-drop input[type="file"]{
    position:absolute;
    inset:0;
    opacity:0;
    cursor:pointer;
    width:100%;
    height:100%;
}
.res-file-drop.has-file{
    border-color:var(--brand-gold);
    border-style:solid;
    background:rgba(212,175,55,.08);
    color:var(--brand-navy);
}
[data-theme="dark"] .res-file-drop.has-file{ color:var(--ink); }

.res-submit{
    min-height:44px;
    width:100%;
    justify-content:center;
    margin-top:4px;
}

/* ============================================================
   DESKTOP TABLE
   ============================================================ */
.res-table-wrap{
    border-radius:0 0 var(--r) var(--r);
    overflow:hidden;
}
.res-table{
    width:100%;
    border-collapse:collapse;
    min-width:500px;
}
.res-table thead th{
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
.res-table thead th.res-th-actions{
    text-align:right;
}
.res-table tbody td{
    padding:14px 20px;
    border-bottom:1px solid var(--line);
    color:var(--ink-soft);
    font-size:.9rem;
    vertical-align:middle;
}
.res-table tbody tr:last-child td{ border-bottom:0; }
.res-table tbody tr:nth-child(even) td{
    background:color-mix(in srgb, var(--bg-tint) 50%, transparent);
}
.res-table tbody tr:hover td{
    background:rgba(212,175,55,.06);
}
.res-title-cell{
    min-width:0;
}
.res-title{
    display:block;
    font-weight:700;
    color:var(--brand-navy);
    font-size:.92rem;
    line-height:1.3;
    margin-bottom:2px;
    word-break:break-word;
}
[data-theme="dark"] .res-title{ color:var(--ink); }
.res-meta{
    display:inline-flex;
    align-items:center;
    gap:6px;
    font-size:.72rem;
    color:var(--muted);
    text-transform:uppercase;
    letter-spacing:.04em;
    flex-wrap:wrap;
}
.res-filetype{
    display:inline-flex;
    align-items:center;
    padding:2px 7px;
    border-radius:5px;
    background:rgba(10,31,68,.06);
    color:var(--brand-navy);
    font-weight:800;
    font-size:.66rem;
    letter-spacing:.08em;
}
[data-theme="dark"] .res-filetype{
    background:rgba(255,255,255,.08);
    color:var(--ink);
}
.res-meta-dot{ opacity:.4; }

/* Class chip */
.res-chip{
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

/* Action buttons */
.res-actions-cell{
    text-align:right;
    white-space:nowrap;
}
.res-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:5px;
    padding:6px 12px;
    border-radius:8px;
    font-size:.76rem;
    font-weight:700;
    text-decoration:none;
    border:1px solid transparent;
    cursor:pointer;
    transition:transform .15s, background .2s, border-color .2s, box-shadow .2s;
    font-family:inherit;
    line-height:1;
    min-height:32px;
}
.res-btn:hover{ transform:translateY(-1px); }
.res-btn:active{ transform:translateY(0); }

.res-btn--view{
    background:rgba(212,175,55,.10);
    color:var(--brand-gold-deep);
    border-color:rgba(212,175,55,.30);
}
.res-btn--view:hover{
    background:var(--brand-gold);
    color:var(--brand-navy);
    border-color:var(--brand-gold);
    box-shadow:0 6px 14px -6px rgba(212,175,55,.55);
}

.res-btn--delete{
    background:rgba(155,32,51,.08);
    color:var(--brand-crimson);
    border-color:rgba(155,32,51,.25);
}
.res-btn--delete:hover{
    background:var(--brand-crimson);
    color:#fff;
    border-color:var(--brand-crimson);
    box-shadow:0 6px 14px -6px rgba(155,32,51,.55);
}

.res-delete-form{
    display:inline-block;
    margin-left:4px;
}

/* Empty state */
.res-empty{
    padding:44px 20px;
    border-radius:14px;
    background:var(--bg-tint);
    border:1px dashed var(--line-strong);
    display:block;
}
.res-empty-ic{
    font-size:38px;
    color:var(--brand-gold-deep);
    opacity:.55;
    margin:0 auto 12px;
    display:block;
}
.res-empty p{
    font-size:.85rem;
    color:var(--muted);
    margin-top:4px;
}

/* Mobile list hidden by default */
.res-mobile-list{ display:none; }

/* ============================================================
   RESPONSIVE ！ Tablet
   ============================================================ */
@media (max-width:1100px){
    .res-wrap{
        grid-template-columns:1fr;
    }
    .res-card--form .card-b{
        padding:20px;
    }
}
@media (max-width:900px){
    .res-table{ min-width:0; }
}

/* ============================================================
   RESPONSIVE ！ Mobile: table becomes cards
   ============================================================ */
@media (max-width:720px){
    .res-wrap{ gap:14px; }
    .res-submit{ width:100%; }

    /* Hide desktop table; show mobile cards */
    .res-table-wrap{ display:none; }
    .res-mobile-list{
        display:flex;
        flex-direction:column;
        gap:12px;
        padding:16px;
    }
    .res-mobile-card{
        position:relative;
        border:1px solid var(--line);
        border-radius:14px;
        background:var(--card);
        box-shadow:var(--shadow-sm);
        padding:14px 16px 14px 20px;
        overflow:hidden;
        transition:transform .2s var(--ease), box-shadow .25s;
    }
    /* Gold accent bar ！ matches other list cards */
    .res-mobile-card::before{
        content:'';
        position:absolute;
        left:0; top:0; bottom:0;
        width:4px;
        background:var(--grad-gold);
        border-radius:0 4px 4px 0;
    }
    .res-mobile-card:hover{
        transform:translateY(-1px);
        box-shadow:var(--shadow-md);
    }
    .res-mobile-head{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:10px;
        margin-bottom:6px;
    }
    .res-mobile-title{
        font-family:var(--head);
        font-size:1.05rem;
        font-weight:700;
        color:var(--brand-navy);
        letter-spacing:-.01em;
        line-height:1.25;
        min-width:0;
        word-break:break-word;
        flex:1;
    }
    [data-theme="dark"] .res-mobile-title{ color:var(--ink); }
    .res-mobile-meta{
        display:flex;
        align-items:center;
        gap:6px;
        font-size:.72rem;
        color:var(--muted);
        text-transform:uppercase;
        letter-spacing:.04em;
        flex-wrap:wrap;
        margin-bottom:12px;
    }
    .res-mobile-actions{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:8px;
        padding-top:12px;
        border-top:1px dashed var(--line);
    }
    .res-btn--block{
        width:100%;
        justify-content:center;
        min-height:38px;
        font-size:.78rem;
    }
    .res-delete-form--block{
        display:block;
        margin-left:0;
    }
    .res-delete-form--block .res-btn{
        width:100%;
    }

    /* Card padding */
    .res-card .card-b{ padding:16px; }
    .res-card-head h2{ font-size:1.1rem; }
    .res-head-ic{ font-size:18px; }
    .res-count{ font-size:.66rem; padding:3px 8px; }
}

/* ============================================================
   RESPONSIVE ！ Very small
   ============================================================ */
@media (max-width:380px){
    .res-mobile-head{
        flex-direction:column;
        align-items:flex-start;
        gap:6px;
    }
    .res-mobile-actions{
        grid-template-columns:1fr;
    }
    .res-mobile-list{ padding:12px; gap:10px; }
}
</style>
@endpush

@push('scripts')
<script>
(function(){
    // File drop-zone: show chosen filename + gold "has-file" state
    var input = document.getElementById('res-file');
    if (!input) return;
    var label = input.closest('.res-file-drop');
    var textEl = label.querySelector('.res-file-text');
    var defaultText = textEl.dataset.default || textEl.textContent.trim();

    function update() {
        if (input.files && input.files.length) {
            var name = input.files[0].name;
            textEl.textContent = name.length > 38 ? name.slice(0, 35) + '´' : name;
            label.classList.add('has-file');
        } else {
            textEl.textContent = defaultText;
            label.classList.remove('has-file');
        }
    }
    input.addEventListener('change', update);

    // Optional: also accept drag & drop onto the label
    ['dragenter', 'dragover'].forEach(function(ev){
        label.addEventListener(ev, function(e){
            e.preventDefault();
            label.style.borderColor = 'var(--brand-gold)';
            label.style.background = 'rgba(212,175,55,.12)';
        });
    });
    ['dragleave', 'drop'].forEach(function(ev){
        label.addEventListener(ev, function(e){
            e.preventDefault();
            label.style.borderColor = '';
            label.style.background = '';
        });
    });
})();
</script>
@endpush