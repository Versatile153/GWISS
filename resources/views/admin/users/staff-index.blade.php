@extends('layouts.admin')

@section('title', 'Staff Directory')
@section('role_name', 'Admin Portal')
@section('page_title', 'Staff Directory')
@section('page_sub', 'All teaching and non-teaching staff across the school.')

@section('page_actions')
  <a href="{{ route('portal.admin.users.create') }}" class="btn btn-gold">
    <svg class="i" style="width:18px;height:18px;margin-right:4px;"><use href="#i-plus"/></svg> Create User
  </a>
@endsection

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}" class="{{ request()->routeIs('portal.admin.dashboard') ? 'on' : '' }}">
    <svg class="i"><use href="#i-home"/></svg> Overview
  </a>
  <a href="{{ route('portal.admin.users') }}" class="{{ request()->routeIs('portal.admin.users*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-users"/></svg> Users & Roles
  </a>
  <a href="{{ route('portal.admin.staff') }}" class="{{ request()->routeIs('portal.admin.staff*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-id"/></svg> Staff Directory
  </a>
  <a href="{{ route('portal.admin.academics') }}" class="{{ request()->routeIs('portal.admin.academics*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-book"/></svg> Academics
  </a>
  <a href="{{ route('portal.admin.finance') }}" class="{{ request()->routeIs('portal.admin.finance*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-chart"/></svg> Finance
  </a>
  <a href="{{ route('portal.admin.announcements') }}" class="{{ request()->routeIs('portal.admin.announcements*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-message"/></svg> Communications
  </a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}" class="{{ request()->routeIs('portal.admin.settings*') ? 'on' : '' }}">
    <svg class="i"><use href="#i-edit"/></svg> Settings
  </a>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
  /* ====================================================
     TOOLBAR
     ==================================================== */
  .staff-toolbar{
    display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between;
    gap:14px; padding:18px 22px; border-bottom:1px solid var(--line); background:var(--bg-tint);
  }
  .staff-toolbar .select-all{
    display:flex; align-items:center; gap:8px;
    font-size:.82rem; font-weight:700; color:var(--ink-soft);
    cursor:pointer; user-select:none; white-space:nowrap;
  }
  .staff-toolbar .select-all input{
    width:16px; height:16px; cursor:pointer; accent-color:var(--brand-gold, #C9A227);
  }
  .staff-toolbar .search-box{
    flex:1 1 260px; max-width:380px; position:relative; display:flex; align-items:center;
  }
  .staff-toolbar .search-box svg{
    position:absolute; left:14px; top:50%; transform:translateY(-50%);
    width:16px; height:16px; color:var(--muted); pointer-events:none; z-index:1;
  }
  .staff-toolbar .search-box input{
    width:100%; padding:10px 14px 10px 40px; border-radius:10px;
    border:1px solid var(--line); background:#fff; color:var(--ink);
    font-size:.9rem; height:42px; transition:border-color .2s, box-shadow .2s;
  }
  .staff-toolbar .search-box input:focus{
    outline:none; border-color:var(--brand-gold); box-shadow:0 0 0 3px rgba(201,162,39,.15);
  }
  .staff-toolbar .filters{ display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
  .staff-toolbar .filters select{
    padding:10px 14px; height:42px; border-radius:10px;
    border:1px solid var(--line); background:#fff; color:var(--ink);
    font-size:.85rem; cursor:pointer;
  }
  .staff-toolbar .filters select:focus{
    outline:none; border-color:var(--brand-gold); box-shadow:0 0 0 3px rgba(201,162,39,.15);
  }
  .staff-toolbar .count-pill{
    font-size:.78rem; font-weight:700; color:var(--ink-soft);
    background:#fff; border:1px solid var(--line);
    padding:8px 14px; border-radius:999px; white-space:nowrap;
  }

  /* Bulk action buttons */
  .staff-toolbar .bulk-actions{
    display:flex; gap:8px; flex-wrap:wrap; align-items:center;
  }
  .staff-toolbar .bulk-btn{
    display:inline-flex; align-items:center; gap:6px;
    padding:10px 16px; height:42px; border-radius:10px;
    font-size:.82rem; font-weight:700; cursor:pointer;
    border:1px solid transparent; transition:all .15s;
    white-space:nowrap;
  }
  .staff-toolbar .bulk-btn:active{ transform:scale(.98); }
  .staff-toolbar .bulk-btn.primary{
    background:var(--brand-navy, #0A1F44); color:#fff; border-color:var(--brand-navy, #0A1F44);
  }
  .staff-toolbar .bulk-btn.primary:hover:not(:disabled){
    background:var(--brand-navy-soft, #102a5c); border-color:var(--brand-navy-soft, #102a5c);
    color:var(--brand-gold-light, #E8C766);
  }
  .staff-toolbar .bulk-btn.primary:disabled{
    opacity:.45; cursor:not-allowed;
  }
  .staff-toolbar .bulk-btn.danger-outline{
    background:#fff; color:#8B1E2D; border-color:#8B1E2D;
  }
  .staff-toolbar .bulk-btn.danger-outline:hover{
    background:#8B1E2D; color:#fff;
  }

  /* ====================================================
     GRID
     ==================================================== */
  .staff-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));
    gap:20px;
    padding:24px;
  }

  .staff-card{
    background:#fff; border:1px solid var(--line); border-radius:16px;
    overflow:hidden; display:flex; flex-direction:column;
    transition: transform .2s, box-shadow .2s, border-color .2s;
    position:relative;
  }
  .staff-card:hover{
    transform:translateY(-3px);
    box-shadow:0 18px 40px -20px rgba(10,31,68,.28);
    border-color:var(--brand-gold-soft, rgba(212,175,55,.5));
  }
  .staff-card.is-selected{
    border-color:var(--brand-gold, #C9A227);
    box-shadow:0 0 0 3px rgba(201,162,39,.18);
  }

  /* Photo header */
  .staff-card .photo{
    width:100%; aspect-ratio:1.15 / 1; position:relative;
    background:linear-gradient(135deg, var(--brand-navy), var(--brand-navy-soft));
    display:grid; place-items:center; overflow:hidden;
  }
  .staff-card .photo img{
    width:100%; height:100%; object-fit:cover; display:block;
    transition:transform .4s;
  }
  .staff-card:hover .photo img{ transform:scale(1.04); }
  .staff-card .photo .initials{
    font-family:var(--font-head, serif);
    font-size:3.2rem; font-weight:800; color:var(--brand-gold-light);
    letter-spacing:.03em;
  }

  /* Selection checkbox (top-left) */
  .staff-card .photo .staff-select{
    position:absolute; top:10px; left:10px; z-index:3;
    display:flex; align-items:center; justify-content:center;
    width:28px; height:28px; border-radius:8px;
    background:rgba(255,255,255,.92);
    box-shadow:0 2px 6px rgba(0,0,0,.2);
    cursor:pointer;
  }
  .staff-card .photo .staff-select input{
    width:16px; height:16px; cursor:pointer;
    accent-color:var(--brand-gold, #C9A227);
  }

  /* Login chip (bottom-left so it doesn't clash with checkbox) */
  .staff-card .photo .login-chip{
    position:absolute; bottom:10px; left:10px;
    display:inline-flex; align-items:center; gap:5px;
    padding:4px 10px; border-radius:999px;
    font-size:.64rem; font-weight:800; letter-spacing:.06em;
    text-transform:uppercase; color:#fff;
    background:rgba(31,95,74,.92);
    backdrop-filter:blur(6px);
  }
  .staff-card .photo .login-chip svg{ width:10px; height:10px; }

  /* Status chip on photo */
  .staff-card .photo .status-chip{
    position:absolute; top:12px; right:12px;
    display:inline-flex; align-items:center; gap:6px;
    padding:4px 10px; border-radius:999px;
    font-size:.66rem; font-weight:800; letter-spacing:.06em;
    text-transform:uppercase; color:#fff;
    backdrop-filter:blur(6px);
    background:rgba(0,0,0,.4);
  }
  .staff-card .photo .status-chip.active{ background:rgba(31,107,84,.85); }
  .staff-card .photo .status-chip.pending{ background:rgba(146,64,14,.85); }
  .staff-card .photo .status-chip.suspended{ background:rgba(155,32,51,.85); }
  .staff-card .photo .status-chip .dot{
    width:6px; height:6px; border-radius:50%; background:#fff;
  }

  /* Body */
  .staff-card .body{ padding:18px 18px 0; flex:1; display:flex; flex-direction:column; }
  .staff-card .body h3{
    font-family:var(--font-head, serif);
    font-size:1.12rem; color:var(--ink); margin:0 0 4px;
    line-height:1.25; overflow:hidden; text-overflow:ellipsis;
  }
  .staff-card .body .position{
    font-size:.75rem; font-weight:700; letter-spacing:.06em;
    text-transform:uppercase; color:var(--brand-gold-deep, #8B6B12);
    margin-bottom:2px;
  }
  .staff-card .body .department{
    font-size:.82rem; color:var(--ink-soft); margin-bottom:14px;
  }

  /* Detail rows */
  .staff-card .details{
    display:flex; flex-direction:column; gap:8px;
    padding-top:14px; border-top:1px dashed var(--line);
    margin-bottom:16px;
  }
  .staff-card .details .row{
    display:flex; align-items:flex-start; gap:8px;
    font-size:.8rem; color:var(--ink-soft);
  }
  .staff-card .details .row svg{
    width:14px; height:14px; flex-shrink:0; margin-top:2px;
    color:var(--muted);
  }
  .staff-card .details .row span{
    overflow:hidden; text-overflow:ellipsis; white-space:nowrap;
  }

  /* Actions */
  .staff-card .actions{
    display:flex; gap:8px; padding:14px 18px 18px;
    border-top:1px solid var(--line); background:var(--bg-tint);
    flex-wrap:wrap;
  }
  .staff-card .actions > a,
  .staff-card .actions > form,
  .staff-card .actions > .no-profile{
    flex:1 1 calc(33.333% - 6px);
    min-width: 72px;
    display: flex;
  }
  .staff-card .actions a,
  .staff-card .actions button{
    flex:1; display:inline-flex; align-items:center; justify-content:center; gap:6px;
    padding:10px 8px; border-radius:9px;
    font-size:.78rem; font-weight:700; line-height:1; cursor:pointer;
    text-decoration:none; border:1px solid var(--line); background:#fff; color:var(--ink);
    transition:background .15s, border-color .15s, color .15s, transform .1s;
    white-space: nowrap;
    width: 100%;
  }
  .staff-card .actions a:hover,
  .staff-card .actions button:hover{ background:var(--bg-tint); border-color:var(--brand-gold); }
  .staff-card .actions a:active,
  .staff-card .actions button:active{ transform:scale(.98); }
  .staff-card .actions .btn-view:hover{ border-color:#2563eb; color:#1d4ed8; background:#eff6ff; }
  .staff-card .actions .btn-edit:hover{ border-color:var(--brand-gold); color:var(--brand-navy); }
  .staff-card .actions .btn-login{
    background: var(--brand-navy);
    color: #fff;
    border-color: var(--brand-navy);
  }
  .staff-card .actions .btn-login:hover{
    background: var(--brand-navy-soft);
    border-color: var(--brand-navy-soft);
    color: var(--brand-gold-light);
  }
  .staff-card .actions .btn-login.has-login{
    background: #fffbeb;
    color: #8B6B12;
    border-color: var(--brand-gold, #C9A227);
  }
  .staff-card .actions .btn-login.has-login:hover{
    background: var(--brand-gold, #C9A227);
    color: var(--brand-navy);
    border-color: var(--brand-gold, #C9A227);
  }
  /* Staff member with no profile row yet: login can't be generated */
  .staff-card .actions .no-profile button:disabled{
    opacity:.5; cursor:not-allowed; background:#f1f5f9; border-color:var(--line);
  }
  .staff-card .actions .no-profile button:disabled:hover{
    background:#f1f5f9; border-color:var(--line);
  }

  /* Empty state */
  .staff-empty{
    grid-column:1 / -1; padding:80px 24px; text-align:center; color:var(--muted);
  }
  .staff-empty svg{ width:56px; height:56px; color:var(--line); margin-bottom:16px; }
  .staff-empty h4{
    font-family:var(--font-head, serif); font-size:1.25rem; color:var(--ink); margin-bottom:6px;
  }
  .staff-empty p{ font-size:.9rem; }

  /* Pagination */
  .staff-pagination{
    padding:16px 22px; border-top:1px solid var(--line);
    display:flex; justify-content:center;
  }

  /* Flash alerts */
  .flash-alert{
    padding:14px 18px; border-radius:10px; margin-bottom:18px;
    font-size:.9rem; display:flex; align-items:flex-start; gap:10px;
  }
  .flash-alert.success{
    background:#ecfdf5; border:1px solid #10b981; color:#065f46;
  }
  .flash-alert.error{
    background:#fef2f2; border:1px solid #ef4444; color:#991b1b;
  }
  .flash-alert strong{ font-weight:800; }

  /* ====================================================
     MODALS — FIXED RESPONSIVE
     ==================================================== */
  .creds-backdrop{
    position:fixed; inset:0; z-index:9999;
    background:rgba(6,21,48,.75);
    display:flex; align-items:center; justify-content:center;
    padding:16px;
    backdrop-filter: blur(4px);
    animation: fadeIn .2s ease-out;
    /* CRITICAL: allow scrolling if content overflows */
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
  }
  @keyframes fadeIn{ from{opacity:0;} to{opacity:1;} }
  @keyframes credsIn{
    from { opacity:0; transform: translateY(20px) scale(.96); }
    to   { opacity:1; transform: none; }
  }
  .creds-modal{
    background:#fff; border-radius:20px; max-width:520px; width:100%;
    box-shadow: 0 40px 80px -30px rgba(10,31,68,.6);
    overflow:hidden;
    animation: credsIn .35s cubic-bezier(.22,.61,.36,1);
    /* CRITICAL: constrain height so body can scroll */
    max-height: calc(100vh - 32px);
    display: flex;
    flex-direction: column;
  }
  .creds-modal.wide{ max-width:680px; }

  /* HEADER — never shrinks */
  .creds-modal .creds-head{
    background: linear-gradient(135deg, #0A1F44 0%, #102a5c 100%);
    padding: 24px 28px; color:#fff; position:relative;
    flex-shrink: 0;
  }
  .creds-modal .creds-head .eyebrow{
    font-size:.72rem; letter-spacing:.14em; text-transform:uppercase;
    color:#E8C766; font-weight:800; margin-bottom:6px;
  }
  .creds-modal .creds-head h2{
    color:#fff; margin:0; font-size:1.35rem;
    font-family:var(--font-head, serif);
    padding-right: 100px; /* space for close + print buttons */
    word-break: break-word;
  }
  .creds-modal .creds-close{
    position:absolute; top:16px; right:16px;
    background:rgba(255,255,255,.15); border:0; color:#fff;
    width:34px; height:34px; border-radius:50%; cursor:pointer;
    font-size:18px; line-height:1;
    transition: background .15s;
    z-index: 2;
  }
  .creds-modal .creds-close:hover{ background:rgba(255,255,255,.3); }

  /* BODY — scrolls if content is too tall */
  .creds-modal .creds-body{
    padding: 26px 28px;
    overflow-y: auto;
    flex: 1 1 auto;
    -webkit-overflow-scrolling: touch;
  }
  .creds-modal .creds-body p.intro{
    color:#4A5568; font-size:.9rem; margin:0 0 20px;
  }
  .creds-modal .creds-body p.intro strong{ color:#8B1E2D; }
  .creds-modal .creds-field{ margin-bottom:16px; }
  .creds-modal .creds-field:last-of-type{ margin-bottom:22px; }
  .creds-modal .creds-field label{
    display:block; font-size:.72rem; font-weight:800; letter-spacing:.08em;
    text-transform:uppercase; color:#4A5568; margin-bottom:6px;
  }
  .creds-modal .creds-field .field-row{ display:flex; gap:8px; flex-wrap:wrap; }
  .creds-modal .creds-field input{
    flex:1 1 180px; min-width: 0;
    padding:12px 14px; border-radius:10px;
    border:1.5px solid #e2e8f0; background:#f7fafc;
    font-family: monospace; font-size:.92rem; color:#0A1F44;
    box-sizing: border-box;
  }
  .creds-modal .creds-field.password input{
    border-color:#C9A227; background:#fffbeb;
    color:#8B1E2D; font-weight:700;
  }
  .creds-modal .creds-field .copy-btn{
    padding:12px 16px; border-radius:10px; flex-shrink: 0;
    border:1.5px solid #0A1F44; background:#fff; color:#0A1F44;
    font-weight:700; font-size:.82rem; cursor:pointer;
    transition: background .15s, color .15s;
  }
  .creds-modal .creds-field .copy-btn:hover{ background:#0A1F44; color:#fff; }
  .creds-modal .creds-field.password .copy-btn{
    border-color:#C9A227; background:#C9A227; color:#0A1F44;
  }
  .creds-modal .creds-field.password .copy-btn:hover{
    background:#8B6B12; color:#fff; border-color:#8B6B12;
  }
  .creds-modal .email-sent-note{
    font-size:.82rem; color:#1F5F4A; background:#ecfdf5;
    padding:10px 14px; border-radius:8px; margin:0;
  }

  /* FOOTER — never shrinks */
  .creds-modal .creds-foot{
    padding: 16px 28px; background:#f7fafc;
    border-top:1px solid #e2e8f0; display:flex; flex-wrap:wrap; justify-content:flex-end; gap:10px;
    flex-shrink: 0;
  }
  .creds-modal .creds-foot button{
    padding:10px 22px; border-radius:999px; border:0;
    background:#0A1F44; color:#fff; font-weight:700; font-size:.88rem;
    cursor:pointer;
  }
  .creds-modal .creds-foot button:hover{ background:#061530; }
  .creds-modal .creds-foot button.ghost{
    background:#fff; color:#4A5568; border:1.5px solid #e2e8f0;
  }
  .creds-modal .creds-foot button.ghost:hover{ background:#f1f5f9; }

  /* Print button in bulk modal header */
  .creds-modal .creds-head .print-btn{
    position:absolute; top:16px; right:56px;
    background:rgba(255,255,255,.15); border:0; color:#fff;
    height:34px; padding:0 14px; border-radius:999px; cursor:pointer;
    font-size:.78rem; font-weight:700; letter-spacing:.04em;
    display:inline-flex; align-items:center; gap:6px;
    transition:background .15s;
    z-index: 2;
  }
  .creds-modal .creds-head .print-btn:hover{ background:rgba(255,255,255,.3); }
  .creds-modal .creds-head .print-btn svg{ width:14px; height:14px; }

  /* Bulk edit rows */
  .bulk-row{
    margin-bottom:12px; padding:12px;
    border:1px solid #e2e8f0; border-radius:10px; background:#fff;
  }
  .bulk-row .bulk-name{
    font-weight:700; font-size:.9rem; margin-bottom:6px; color:#0A1F44;
    display:flex; align-items:center; gap:8px; flex-wrap:wrap;
  }
  .bulk-row .bulk-badge{
    font-size:.6rem; font-weight:800; letter-spacing:.05em;
    padding:2px 8px; border-radius:999px; text-transform:uppercase;
  }
  .bulk-row .bulk-badge.has-login{ background:#ecfdf5; color:#065f46; border:1px solid #10b981; }
  .bulk-row .bulk-badge.no-login{ background:#fffbeb; color:#8B6B12; border:1px solid #C9A227; }
  .bulk-row input[type="email"]{
    width:100%; padding:8px 10px; border:1px solid #e2e8f0; border-radius:8px;
    font-size:.85rem; font-family:monospace; box-sizing:border-box;
    color:#0A1F44;
  }
  .bulk-row input[type="email"]:focus{
    outline:none; border-color:#C9A227; box-shadow:0 0 0 3px rgba(201,162,39,.15);
  }
  .bulk-row .reset-label{
    display:flex; align-items:center; gap:6px; margin-top:8px;
    font-size:.78rem; color:#8B1E2D; font-weight:700; cursor:pointer;
  }
  .bulk-row .reset-label input{ width:14px; height:14px; accent-color:#C9A227; }

  /* Bulk credentials table */
  .bulk-table-wrap{
    width:100%;
    overflow-x:auto;
    -webkit-overflow-scrolling: touch;
  }
  .bulk-table{ width:100%; border-collapse:collapse; font-size:.82rem; min-width: 480px; }
  .bulk-table th{
    text-align:left; padding:8px 6px; border-bottom:1px solid #e2e8f0;
    font-size:.7rem; text-transform:uppercase; letter-spacing:.06em; color:#4A5568;
  }
  .bulk-table td{ padding:8px 6px; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
  .bulk-table td.mono{ font-family:monospace; word-break: break-all; }
  .bulk-table td.pass{ color:#8B1E2D; font-weight:700; }
  .bulk-table .mini-copy{
    padding:5px 10px; border-radius:6px; border:1px solid #0A1F44;
    background:#fff; color:#0A1F44; font-size:.7rem; font-weight:700; cursor:pointer;
    white-space: nowrap;
  }
  .bulk-table .mini-copy:hover{ background:#0A1F44; color:#fff; }

  /* Pattern picker */
  .pattern-bar{
    display:flex; align-items:center; gap:10px; flex-wrap:wrap;
    padding:10px 12px; margin-bottom:14px; background:#f7fafc;
    border:1px solid #e2e8f0; border-radius:10px; font-size:.82rem;
  }
  .pattern-bar label{ font-weight:700; color:#4A5568; }
  .pattern-bar select{
    padding:6px 10px; border:1px solid #e2e8f0; border-radius:8px;
    font-size:.82rem; cursor:pointer;
  }
  .pattern-bar button{
    padding:6px 14px; border-radius:8px; border:1px solid #0A1F44;
    background:#fff; color:#0A1F44; font-weight:700; font-size:.78rem; cursor:pointer;
  }
  .pattern-bar button:hover{ background:#0A1F44; color:#fff; }
  .pattern-bar .hint{ color:#8B6B12; font-size:.75rem; }

  .print-only{ display:none; }

  /* Print — the credentials modal (single or bulk) */
  @media print {
    body * { visibility: hidden !important; }
    #bulkCredsModal,
    #bulkCredsModal *,
    #credentialsModal,
    #credentialsModal * { visibility: visible !important; }
    #bulkCredsModal,
    #credentialsModal {
      position: absolute !important;
      inset: 0 !important;
      background: #fff !important;
      padding: 0 !important;
      backdrop-filter: none !important;
      overflow: visible !important;
    }
    .creds-modal {
      box-shadow: none !important;
      max-width: 100% !important;
      border-radius: 0 !important;
      max-height: none !important;
      overflow: visible !important;
      display: block !important;
    }
    .creds-modal .creds-body { overflow: visible !important; max-height: none !important; }
    .creds-modal .creds-close,
    .creds-modal .creds-foot,
    .creds-modal .mini-copy,
    .creds-modal .email-sent-note,
    .creds-modal .print-btn,
    .creds-modal .copy-btn { display: none !important; }
    .creds-modal .creds-head {
      background: #fff !important;
      color: #000 !important;
      border-bottom: 2px solid #000 !important;
    }
    .creds-modal .creds-head .eyebrow,
    .creds-modal .creds-head h2 { color: #000 !important; }
    .creds-modal .creds-body { padding: 16px !important; }
    .bulk-table th,
    .bulk-table td { border-color: #999 !important; }
    .bulk-table td.pass { color: #000 !important; }
    .bulk-table-wrap { overflow: visible !important; }
    .creds-modal .creds-field input {
      border: 1px solid #000 !important;
      background: #fff !important;
      color: #000 !important;
    }
    .print-only { display: block !important; margin-bottom: 14px; }
    .print-only .print-school { font-weight: 700; font-size: 16px; margin: 0 0 2px; color: #000; }
    .print-only .print-meta { font-size: 11px; margin: 0; color: #333; }
  }

  /* ====================================================
     RESPONSIVE
     ==================================================== */
  @media (max-width:640px){
    .staff-toolbar{ flex-direction:column; align-items:stretch; padding:14px 16px; }
    .staff-toolbar .search-box{ max-width:100%; }
    .staff-toolbar .filters select{ flex:1; }
    .staff-toolbar .count-pill{ align-self:flex-start; }
    .staff-toolbar .bulk-actions{ flex-direction:column; align-items:stretch; }
    .staff-toolbar .bulk-btn{ justify-content:center; }
    .staff-grid{ grid-template-columns:1fr; padding:16px; gap:16px; }
    .staff-card .actions > a,
    .staff-card .actions > form,
    .staff-card .actions > .no-profile{ flex:1 1 100%; }

    /* Modal mobile fixes */
    .creds-backdrop{ padding: 8px; }
    .creds-modal{ max-height: calc(100vh - 16px); border-radius: 16px; }
    .creds-modal .creds-head{ padding: 18px 20px; }
    .creds-modal .creds-head h2{ font-size: 1.1rem; padding-right: 90px; }
    .creds-modal .creds-body{ padding: 18px 20px; }
    .creds-modal .creds-field .field-row{ flex-direction:column; }
    .creds-modal .creds-field input{ flex: 1 1 auto; width: 100%; }
    .creds-modal .creds-field .copy-btn{ width: 100%; }
    .creds-modal .creds-foot{ padding: 14px 20px; }
    .creds-modal .creds-head .print-btn{ padding: 0 10px; font-size: .72rem; }
  }

  @media (max-width:400px){
    .creds-modal .creds-head .print-btn span{ display: none; }
    .creds-modal .creds-head h2{ padding-right: 80px; }
  }
</style>
@endpush

@section('content')

{{-- ===== FLASH MESSAGES (hidden markup kept for no-JS fallback) ===== --}}
@if(session('status'))
  <div class="flash-alert success" data-flash-success>
    <strong>✓</strong> <span>{{ session('status') }}</span>
  </div>
@endif

@if($errors->any())
  <div class="flash-alert error" data-flash-error data-message="{{ $errors->first() }}">
    <strong>Error:</strong> <span>{{ $errors->first() }}</span>
  </div>
@endif

{{-- ===== SINGLE STAFF CREDENTIALS MODAL ===== --}}
@if(session('staff_credentials'))
  @php $creds = session('staff_credentials'); @endphp
  <div id="credentialsModal" class="creds-backdrop">
    <div class="creds-modal">
      <div class="creds-head">
        <div class="eyebrow">Login Credentials Generated</div>
        <h2>{{ $creds['name'] }}</h2>

        <button type="button" class="print-btn" onclick="window.print()" title="Print or save as PDF">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 6 2 18 2 18 9"/>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
            <rect x="6" y="14" width="12" height="8"/>
          </svg>
          Print / Save
        </button>

        <button type="button" class="creds-close" onclick="document.getElementById('credentialsModal').remove()" title="Close">×</button>
      </div>

      <div class="creds-body">
        <div class="print-only">
          <p class="print-school">God's Wisdom International Secondary School</p>
          <p class="print-meta">Staff login details &middot; Login page: {{ route('login') }} &middot; Printed {{ now()->format('j F Y, g:i A') }}</p>
        </div>

        <p class="intro">
          Share these credentials with the staff member securely.
          <strong>The password will not be shown again.</strong>
        </p>

        <div class="creds-field">
          <label>Email</label>
          <div class="field-row">
            <input type="text" value="{{ $creds['email'] }}" readonly id="credsEmail">
            <button type="button" class="copy-btn" onclick="copyCreds('credsEmail', this)">Copy</button>
          </div>
        </div>

        <div class="creds-field password">
          <label>Password</label>
          <div class="field-row">
            <input type="text" value="{{ $creds['password'] }}" readonly id="credsPassword">
            <button type="button" class="copy-btn" onclick="copyCreds('credsPassword', this)">Copy</button>
          </div>
        </div>

        @if($creds['emailed'])
          <p class="email-sent-note">
            ✓ Credentials have also been emailed to <strong>{{ $creds['email'] }}</strong>
          </p>
        @endif
      </div>

      <div class="creds-foot">
        <button type="button" class="ghost" onclick="downloadCreds('single')">Download CSV</button>
        <button type="button" class="ghost" onclick="window.print()">Print / Save</button>
        <button type="button" onclick="document.getElementById('credentialsModal').remove()">Done</button>
      </div>
    </div>
  </div>
@endif

{{-- ===== BULK CREDENTIALS RESULTS MODAL ===== --}}
@if(session('bulk_credentials'))
  @php $bulk = session('bulk_credentials'); @endphp
  <div id="bulkCredsModal" class="creds-backdrop">
    <div class="creds-modal wide">
      <div class="creds-head">
        <div class="eyebrow">Bulk Credentials</div>
        <h2>{{ count($bulk['results']) }} staff login(s) generated</h2>

        <button type="button" class="print-btn" onclick="window.print()" title="Print or save as PDF">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 6 2 18 2 18 9"/>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
            <rect x="6" y="14" width="12" height="8"/>
          </svg>
          Print / Save
        </button>

        <button type="button" class="creds-close" onclick="document.getElementById('bulkCredsModal').remove()" title="Close">×</button>
      </div>

      <div class="creds-body">
        <div class="print-only">
          <p class="print-school">God's Wisdom International Secondary School</p>
          <p class="print-meta">Staff login details &middot; Login page: {{ route('login') }} &middot; Printed {{ now()->format('j F Y, g:i A') }}</p>
        </div>

        @if(!empty($bulk['errors']))
          <div class="flash-alert error" style="margin-bottom:14px;">
            <strong>Skipped:</strong>
            <span>{!! implode('<br>', array_map('e', $bulk['errors'])) !!}</span>
          </div>
        @endif

        @if(count($bulk['results']))
          <p class="intro">
            Share these credentials securely. <strong>Passwords will not be shown again.</strong>
          </p>

          <div class="bulk-table-wrap">
            <table class="bulk-table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Password</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @foreach($bulk['results'] as $r)
                  <tr>
                    <td style="font-weight:700;">{{ $r['name'] }}</td>
                    <td class="mono">{{ $r['email'] }}</td>
                    <td class="mono pass">{{ $r['password'] }}</td>
                    <td>
                      <button type="button" class="mini-copy"
                              onclick="copyRow('{{ addslashes($r['email']) }}','{{ addslashes($r['password']) }}', this)">
                        Copy
                      </button>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          @if($bulk['emailed'])
            <p class="email-sent-note" style="margin-top:16px;">
              ✓ Credentials emailed to all recipients.
            </p>
          @endif
        @endif
      </div>

      <div class="creds-foot">
        <button type="button" class="ghost" onclick="downloadCreds('bulk')">Download CSV</button>
        <button type="button" class="ghost" onclick="window.print()">Print / Save</button>
        <button type="button" onclick="document.getElementById('bulkCredsModal').remove()">Done</button>
      </div>
    </div>
  </div>
@endif

<div class="card">
  {{-- Toolbar --}}
  <div class="staff-toolbar">
    <label class="select-all">
      <input type="checkbox" id="selectAll">
      Select all
    </label>

    <div class="search-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
      </svg>
      <input type="text" id="staffSearch" placeholder="Search by name, staff number, or email…" />
    </div>

    <div class="filters">
      <select id="departmentFilter">
        <option value="">All Departments</option>
        @foreach($departments as $dept)
          <option value="{{ strtolower($dept) }}">{{ $dept }}</option>
        @endforeach
      </select>
      <select id="statusFilter">
        <option value="">All Status</option>
        <option value="active">Active</option>
        <option value="pending">Pending</option>
        <option value="suspended">Suspended</option>
      </select>
    </div>

    <span class="count-pill">{{ $staff->total() }} {{ Str::plural('staff', $staff->total()) }}</span>

    <div class="bulk-actions">
      <button type="button" id="bulkGenBtn" class="bulk-btn primary" disabled>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;">
          <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
          <polyline points="10 17 15 12 10 7"/>
          <line x1="15" y1="12" x2="3" y2="12"/>
        </svg>
        Generate Selected (<span id="selCount">0</span>)
      </button>

      <form method="POST" action="{{ route('portal.admin.staff.regenerate-all') }}" id="regenAllForm" style="display:inline;">
        @csrf
        <input type="hidden" name="send_email" value="1">
        <input type="hidden" name="pattern" value="first.last" id="regenPatternInput">
        <button type="submit" class="bulk-btn danger-outline" title="Regenerate credentials for every staff member">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;">
            <path d="M23 4v6h-6M1 20v-6h6"/>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
          </svg>
          Regenerate All Staff
        </button>
      </form>
    </div>
  </div>

  {{-- Grid --}}
  <div class="staff-grid" id="staffGrid">
    @forelse($staff as $user)
      @php
        $profile = $user->staff;
        $photoUrl = ($profile && $profile->profile_photo)
            ? asset('storage/' . ltrim($profile->profile_photo, '/'))
            : null;
        $fullName = $profile->full_name ?? $user->name;
        $initials = $profile
            ? strtoupper(substr($profile->first_name ?? $user->name, 0, 1))
              . strtoupper(substr($profile->last_name ?? '', 0, 1))
            : strtoupper(substr($user->name, 0, 1));

        $hasLogin = (bool) ($profile && $profile->user_id);

        $search  = strtolower(trim(
            ($profile->full_name ?? $user->name) . ' ' .
            ($profile->staff_number ?? '') . ' ' .
            $user->email . ' ' .
            ($profile->position ?? '') . ' ' .
            ($profile->department ?? '')
        ));
      @endphp

      <article class="staff-card"
               data-search="{{ $search }}"
               data-department="{{ strtolower($profile->department ?? '') }}"
               data-status="{{ strtolower($user->status) }}">

        {{-- Photo --}}
        <div class="photo">
          @if($photoUrl)
            <img src="{{ $photoUrl }}" alt="{{ $fullName }}">
          @else
            <span class="initials">{{ $initials ?: '?' }}</span>
          @endif

          @if($profile)
            <label class="staff-select" title="Select for bulk action">
              <input type="checkbox" class="staff-cb"
                     value="{{ $profile->id }}"
                     data-name="{{ $fullName }}"
                     data-first="{{ $profile->first_name ?? '' }}"
                     data-last="{{ $profile->last_name ?? '' }}"
                     data-email="{{ $user->email }}"
                     data-has-login="{{ $hasLogin ? '1' : '0' }}">
            </label>
          @endif

          @if($hasLogin)
            <span class="login-chip">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                <polyline points="20 6 9 17 4 12"/>
              </svg>
              Login
            </span>
          @endif

          <span class="status-chip {{ $user->status }}">
            <span class="dot"></span>{{ ucfirst($user->status) }}
          </span>
        </div>

        {{-- Body --}}
        <div class="body">
          <h3 title="{{ $fullName }}">{{ $fullName }}</h3>
          <div class="position">{{ $profile->position ?? 'Staff Member' }}</div>
          @if(!empty($profile->department))
            <div class="department">{{ $profile->department }}</div>
          @else
            <div class="department" style="font-style:italic; opacity:.6;">No department set</div>
          @endif

          <div class="details">
            <div class="row">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="16" rx="2"/>
                <path d="M7 9h10M7 13h6"/>
              </svg>
              <span>{{ $profile->staff_number ?? '—' }}</span>
            </div>

            <div class="row">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="m22 7-10 6L2 7"/>
              </svg>
              <span title="{{ $user->email }}">{{ $user->email }}</span>
            </div>

            <div class="row">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>
              </svg>
              <span>{{ $user->phone ?? $profile->emergency_contact_phone ?? '—' }}</span>
            </div>

            @if(!empty($profile->qualification))
              <div class="row">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                  <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
                <span title="{{ $profile->qualification }}">{{ $profile->qualification }}</span>
              </div>
            @endif
          </div>
        </div>

        {{-- Actions --}}
        <div class="actions">
          <a href="{{ route('portal.admin.users.staff.show', $user) }}" class="btn-view" title="View profile">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;">
              <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
            View
          </a>
          <a href="{{ route('portal.admin.users.edit', $user) }}" class="btn-edit" title="Edit profile">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;">
              <path d="M12 20h9"/>
              <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
            </svg>
            Edit
          </a>

          {{-- Generate / Reset Login (needs a staff profile row) --}}
          @if($profile)
            <form method="POST"
                  action="{{ route('portal.admin.staff.generate-login', $profile) }}"
                  class="single-login-form"
                  data-has-login="{{ $hasLogin ? '1' : '0' }}"
                  data-name="{{ $fullName }}">
              @csrf
              @if($hasLogin)
                <input type="hidden" name="reset" value="1">
              @endif
              <input type="hidden" name="send_email" value="1">

              <button type="submit" class="btn-login {{ $hasLogin ? 'has-login' : '' }}"
                      title="{{ $hasLogin ? 'Reset password' : 'Generate login' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;">
                  @if($hasLogin)
                    <path d="M23 4v6h-6M1 20v-6h6"/>
                    <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                  @else
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                    <polyline points="10 17 15 12 10 7"/>
                    <line x1="15" y1="12" x2="3" y2="12"/>
                  @endif
                </svg>
                {{ $hasLogin ? 'Reset' : 'Login' }}
              </button>
            </form>
          @else
            <div class="no-profile">
              <button type="button" disabled title="This user has no staff profile yet. Use Edit to create one.">
                No profile
              </button>
            </div>
          @endif
        </div>
      </article>
    @empty
      <div class="staff-empty">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
        </svg>
        <h4>No staff members yet</h4>
        <p>Once you create staff users, they'll appear here.</p>
      </div>
    @endforelse
  </div>

  @if($staff->hasPages())
    <div class="staff-pagination">
      {{ $staff->links() }}
    </div>
  @endif
</div>

{{-- ===== BULK EDIT MODAL ===== --}}
<div id="bulkEditModal" class="creds-backdrop" style="display:none;">
  <div class="creds-modal wide">
    <div class="creds-head">
      <div class="eyebrow">Bulk Generate Logins</div>
      <h2>Customize emails</h2>
      <button type="button" class="creds-close" onclick="closeBulkEdit()">×</button>
    </div>

    <div class="creds-body">
      <p class="intro">
        Review and edit each staff email. Existing accounts will have their passwords reset.
      </p>

      <div class="pattern-bar">
        <label for="emailPattern">Email pattern:</label>
        <select id="emailPattern">
          <option value="first.last">first.last@…</option>
          <option value="firstlast">firstlast@…</option>
          <option value="flast">flast@…</option>
          <option value="first">first@…</option>
          <option value="last">last@…</option>
          <option value="staffid">staff{id}@…</option>
        </select>
        <button type="button" onclick="applyEmailPattern()">Apply to all</button>
        <span class="hint">Rebuilds each row from name. You can still tweak individually.</span>
      </div>

      <div id="bulkRows"></div>

      <label style="display:flex;align-items:center;gap:8px;margin-top:16px;font-size:.85rem;font-weight:600;cursor:pointer;">
        <input type="checkbox" id="bulkSendEmail" checked style="width:16px;height:16px;accent-color:#C9A227;">
        Email credentials to each staff member
      </label>
    </div>

    <div class="creds-foot">
      <button type="button" class="ghost" onclick="closeBulkEdit()">Cancel</button>
      <button type="button" onclick="submitBulk()">Generate</button>
    </div>
  </div>
</div>

{{-- Hidden form that the bulk modal submits --}}
<form id="bulkForm" method="POST" action="{{ route('portal.admin.staff.bulk-generate-login') }}" style="display:none;">
  @csrf
</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function(){
  const EMAIL_DOMAIN = 'gwiss.edu.ng';

  /* ============================================
     HELPERS
     ============================================ */
  function escapeHtml(s){
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function slugPart(s){
    return String(s || '')
      .toLowerCase()
      .normalize('NFKD').replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9]+/g, '')
      .trim();
  }

  function buildLocal(first, last, staffId, pattern){
    const f = slugPart(first) || 'staff';
    const l = slugPart(last)  || '';
    switch (pattern){
      case 'firstlast': return f + l;
      case 'flast':     return f.slice(0,1) + l;
      case 'first':     return f;
      case 'last':      return l || f;
      case 'staffid':   return 'staff' + (staffId || '');
      case 'first.last':
      default:          return l ? (f + '.' + l) : f;
    }
  }

  function buildEmail(first, last, staffId, pattern){
    return buildLocal(first, last, staffId, pattern) + '@' + EMAIL_DOMAIN;
  }

  /* ============================================
     FILTERS
     ============================================ */
  const searchInput      = document.getElementById('staffSearch');
  const departmentFilter = document.getElementById('departmentFilter');
  const statusFilter     = document.getElementById('statusFilter');
  const cards            = document.querySelectorAll('#staffGrid .staff-card');

  function applyFilters(){
    const q    = (searchInput.value || '').toLowerCase().trim();
    const dept = departmentFilter.value;
    const stat = statusFilter.value;

    cards.forEach(card => {
      const hay   = card.dataset.search || '';
      const cDept = card.dataset.department || '';
      const cStat = card.dataset.status || '';

      const matchQ    = !q    || hay.includes(q);
      const matchDept = !dept || cDept === dept;
      const matchStat = !stat || cStat === stat;

      card.style.display = (matchQ && matchDept && matchStat) ? '' : 'none';
    });

    updateSelectionUI();
  }

  if (searchInput)      searchInput.addEventListener('input',  applyFilters);
  if (departmentFilter) departmentFilter.addEventListener('change', applyFilters);
  if (statusFilter)     statusFilter.addEventListener('change', applyFilters);

  /* ============================================
     SELECTION
     ============================================ */
  const selectAll  = document.getElementById('selectAll');
  const bulkGenBtn = document.getElementById('bulkGenBtn');
  const selCount   = document.getElementById('selCount');

  function visibleCheckboxes(){
    return [...document.querySelectorAll('.staff-cb')]
      .filter(cb => cb.closest('.staff-card').style.display !== 'none');
  }

  function syncCardHighlight(cb){
    const card = cb.closest('.staff-card');
    if (!card) return;
    card.classList.toggle('is-selected', cb.checked);
  }

  function updateSelectionUI(){
    const visible  = visibleCheckboxes();
    const selected = visible.filter(cb => cb.checked);

    selCount.textContent = selected.length;
    bulkGenBtn.disabled  = selected.length === 0;

    if (selectAll){
      selectAll.checked       = visible.length > 0 && selected.length === visible.length;
      selectAll.indeterminate = selected.length > 0 && selected.length < visible.length;
    }
  }

  document.getElementById('staffGrid')?.addEventListener('change', e => {
    if (e.target.classList.contains('staff-cb')){
      syncCardHighlight(e.target);
      updateSelectionUI();
    }
  });

  selectAll?.addEventListener('change', () => {
    const on = selectAll.checked;
    visibleCheckboxes().forEach(cb => {
      cb.checked = on;
      syncCardHighlight(cb);
    });
    updateSelectionUI();
  });

  /* ============================================
     BULK EDIT MODAL
     ============================================ */
  const bulkModal = document.getElementById('bulkEditModal');
  const bulkRows  = document.getElementById('bulkRows');
  const bulkForm  = document.getElementById('bulkForm');
  const patternEl = document.getElementById('emailPattern');

  bulkGenBtn?.addEventListener('click', () => {
    const selected = [...document.querySelectorAll('.staff-cb')].filter(cb => cb.checked);
    if (!selected.length) return;

    const pattern = patternEl?.value || 'first.last';

    bulkRows.innerHTML = selected.map(cb => {
      const id       = cb.value;
      const name     = cb.dataset.name  || '';
      const first    = cb.dataset.first || '';
      const last     = cb.dataset.last  || '';
      const email    = cb.dataset.email || '';
      const hasLogin = cb.dataset.hasLogin === '1';

      const suggested = email || buildEmail(first, last, id, pattern);

      return `
        <div class="bulk-row" data-name="${escapeHtml(name)}" data-first="${escapeHtml(first)}" data-last="${escapeHtml(last)}" data-staff-id="${id}">
          <div class="bulk-name">
            ${escapeHtml(name)}
            <span class="bulk-badge ${hasLogin ? 'has-login' : 'no-login'}">
              ${hasLogin ? 'Has login' : 'No login'}
            </span>
          </div>
          <input type="email"
                 name="staff[${id}][email]"
                 value="${escapeHtml(suggested)}"
                 placeholder="staff@${EMAIL_DOMAIN}"
                 autocomplete="off">
          ${hasLogin ? `
            <label class="reset-label">
              <input type="checkbox" name="staff[${id}][reset]" value="1" checked>
              Reset existing password
            </label>
          ` : `
            <input type="hidden" name="staff[${id}][reset]" value="0">
          `}
        </div>
      `;
    }).join('');

    bulkModal.style.display = 'flex';
    // Lock body scroll while modal is open
    document.body.style.overflow = 'hidden';
  });

  window.applyEmailPattern = function () {
    const pattern = patternEl.value;
    bulkRows.querySelectorAll('.bulk-row').forEach(row => {
      const input  = row.querySelector('input[type="email"]');
      const first  = row.dataset.first    || '';
      const last   = row.dataset.last     || '';
      const sid    = row.dataset.staffId  || '';
      if (input) input.value = buildEmail(first, last, sid, pattern);
    });

    Swal.fire({
      icon: 'success',
      title: 'Pattern applied',
      text: 'All email fields updated from each staff member\'s name.',
      timer: 1400,
      showConfirmButton: false,
      toast: true,
      position: 'top-end',
    });
  };

  window.closeBulkEdit = function(){
    bulkModal.style.display = 'none';
    document.body.style.overflow = '';
  };

  window.submitBulk = function(){
    const rows  = [...bulkRows.querySelectorAll('.bulk-row')];
    const blank = rows.filter(r => !r.querySelector('input[type="email"]').value.trim());

    if (blank.length){
      Swal.fire({
        icon: 'error',
        title: 'Missing emails',
        html: `<strong>${blank.length}</strong> row(s) have an empty email.<br>Use the pattern picker + "Apply to all", or fill them in manually.`,
        confirmButtonColor: '#0A1F44',
      });
      return;
    }

    const count = rows.length;

    Swal.fire({
      icon: 'question',
      title: `Generate ${count} login${count === 1 ? '' : 's'}?`,
      html: 'Existing accounts among these will have their passwords reset. Credentials will be emailed.',
      showCancelButton: true,
      confirmButtonText: 'Yes, generate',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#0A1F44',
      cancelButtonColor: '#6B7280',
      reverseButtons: true,
    }).then(result => {
      if (!result.isConfirmed) return;

      // Clean previous hidden fields
      bulkForm.querySelectorAll('input[name^="staff"], input[name="send_email"], input[name="pattern"]')
        .forEach(el => el.remove());

      // Clone all bulk inputs into the hidden form
      bulkModal.querySelectorAll('input[name^="staff"]').forEach(el => {
        if (el.type === 'checkbox' && !el.checked) return;
        const clone = document.createElement('input');
        clone.type  = 'hidden';
        clone.name  = el.name;
        clone.value = el.type === 'checkbox' ? '1' : el.value;
        bulkForm.appendChild(clone);
      });

      // Send email toggle
      const send = document.createElement('input');
      send.type  = 'hidden';
      send.name  = 'send_email';
      send.value = document.getElementById('bulkSendEmail').checked ? '1' : '0';
      bulkForm.appendChild(send);

      // Pattern
      const pat = document.createElement('input');
      pat.type  = 'hidden';
      pat.name  = 'pattern';
      pat.value = patternEl?.value || 'first.last';
      bulkForm.appendChild(pat);

      Swal.fire({
        title: 'Generating…',
        html: 'Please wait.',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading(),
      });

      // Unlock scroll before form submit navigation
      document.body.style.overflow = '';
      bulkForm.submit();
    });
  };

  /* ============================================
     SWEETALERT CONFIRMS — Regenerate All
     ============================================ */
  const regenAllForm = document.getElementById('regenAllForm');
  regenAllForm?.addEventListener('submit', function (e) {
    if (regenAllForm.dataset.confirmed === '1') return;
    e.preventDefault();

    Swal.fire({
      icon: 'warning',
      title: 'Regenerate ALL staff credentials?',
      html: 'Every staff member\'s password will be <strong>changed immediately</strong>.<br>'
          + 'This cannot be undone. Credentials will be emailed to each recipient.',
      showCancelButton: true,
      confirmButtonText: 'Yes, regenerate all',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#8B1E2D',
      cancelButtonColor: '#6B7280',
      reverseButtons: true,
      focusCancel: true,
    }).then(result => {
      if (result.isConfirmed){
        regenAllForm.dataset.confirmed = '1';
        regenAllForm.submit();
      }
    });
  });

  /* ============================================
     SWEETALERT CONFIRMS — Single Login / Reset
     ============================================ */
  document.querySelectorAll('.single-login-form').forEach(f => {
    f.addEventListener('submit', function (e) {
      if (f.dataset.confirmed === '1') return;
      e.preventDefault();

      const isReset = f.dataset.hasLogin === '1';
      const name    = f.dataset.name || 'this staff member';

      Swal.fire({
        icon: isReset ? 'warning' : 'question',
        title: isReset ? 'Reset login credentials?' : 'Generate login credentials?',
        html: isReset
          ? `<strong>${escapeHtml(name)}</strong>'s current password will stop working and a new one will be emailed.`
          : `A new login will be created for <strong>${escapeHtml(name)}</strong> and the credentials emailed.`,
        showCancelButton: true,
        confirmButtonText: isReset ? 'Yes, reset' : 'Yes, generate',
        cancelButtonText: 'Cancel',
        confirmButtonColor: isReset ? '#8B1E2D' : '#0A1F44',
        cancelButtonColor: '#6B7280',
        reverseButtons: true,
      }).then(result => {
        if (result.isConfirmed){
          f.dataset.confirmed = '1';
          f.submit();
        }
      });
    });
  });

  /* ============================================
     COPY HELPERS — FIXED FOR ALL BROWSERS / HTTP
     ============================================ */
  function copyToClipboard(text, onSuccess) {
    // Try modern API first (requires secure context: https or localhost)
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(() => {
        onSuccess();
      }).catch(() => {
        // Fallback for when clipboard API is available but write fails
        fallbackCopy(text, onSuccess);
      });
    } else {
      // Fallback for http / older browsers
      fallbackCopy(text, onSuccess);
    }
  }

  function fallbackCopy(text, onSuccess) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.left = '-9999px';
    ta.style.top = '0';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.focus();
    ta.select();
    ta.setSelectionRange(0, ta.value.length);
    try {
      const ok = document.execCommand('copy');
      if (ok) {
        onSuccess();
      } else {
        // Last-resort: show manual selection
        prompt('Copy this manually:', text);
      }
    } catch (e) {
      prompt('Copy this manually:', text);
    }
    document.body.removeChild(ta);
  }

  /* ============================================
     DOWNLOAD CREDENTIALS AS CSV
     ============================================ */
  function csvCell(value, guard){
    let t = String(value == null ? '' : value);
    // Stop spreadsheets treating names/emails as formulas
    if (guard && /^[=+\-@\t\r]/.test(t)) t = "'" + t;
    return '"' + t.replace(/"/g, '""') + '"';
  }

  function downloadCsv(filename, rows){
    const lines = [['Name', 'Email', 'Password']]
      .concat(rows)
      .map(r => r.map((c, i) => csvCell(c, i < 2)).join(','));

    // BOM so Excel reads accented names correctly
    const blob = new Blob(['\ufeff' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
    const url  = URL.createObjectURL(blob);
    const a    = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(() => URL.revokeObjectURL(url), 1000);
  }

  window.downloadCreds = function(kind){
    const today = new Date().toISOString().slice(0, 10);

    if (kind === 'bulk'){
      const rows = [...document.querySelectorAll('#bulkCredsModal .bulk-table tbody tr')].map(tr => {
        const td = tr.querySelectorAll('td');
        return [td[0].textContent.trim(), td[1].textContent.trim(), td[2].textContent.trim()];
      });
      if (!rows.length) return;
      downloadCsv('staff-logins-' + today + '.csv', rows);
      return;
    }

    const modal = document.getElementById('credentialsModal');
    if (!modal) return;
    const name  = modal.querySelector('.creds-head h2').textContent.trim();
    const email = document.getElementById('credsEmail').value;
    const pass  = document.getElementById('credsPassword').value;
    const slug  = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'staff';
    downloadCsv('login-' + slug + '-' + today + '.csv', [[name, email, pass]]);
  };

  window.copyCreds = function(id, btn){
    const input = document.getElementById(id);
    if (!input) return;
    copyToClipboard(input.value, () => {
      const original = btn.textContent;
      btn.textContent = '✓ Copied';
      setTimeout(() => { btn.textContent = original; }, 1800);
    });
  };

  window.copyRow = function(email, password, btn){
    const text = email + ' / ' + password;
    copyToClipboard(text, () => {
      const old = btn.textContent;
      btn.textContent = '✓';
      setTimeout(() => btn.textContent = old, 1500);
    });
  };

  /* ============================================
     FLASH → SWEETALERT
     ============================================ */
  function showFlashAlerts(){
    const ok  = document.querySelector('[data-flash-success] span');
    const err = document.querySelector('[data-flash-error]');

    if (ok && ok.textContent.trim()){
      Swal.fire({
        icon: 'success',
        title: 'Done',
        text: ok.textContent.trim(),
        timer: 2200,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
      });
      ok.closest('.flash-alert').style.display = 'none';
    }

    if (err){
      Swal.fire({
        icon: 'error',
        title: 'Something went wrong',
        text: err.dataset.message || err.textContent.trim(),
        confirmButtonColor: '#0A1F44',
      });
      err.style.display = 'none';
    }
  }

  updateSelectionUI();

  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', showFlashAlerts);
  } else {
    showFlashAlerts();
  }
})();
</script>

@endsection