@extends('layouts.admin')

@section('title', 'Front-End Content Editor')
@section('role_name', 'Admin Portal')
@section('page_title', 'Front-End Content Editor')
@section('page_sub', 'Edit text visible on public pages. Changes appear instantly on the website.')

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.students') }}"><svg class="i"><use href="#i-users"/></svg> Students</a>
  <a href="{{ route('portal.admin.academics') }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.finance') }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}" class="on"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  .settings-grid{ display: grid; grid-template-columns: 240px 1fr; gap: 24px; align-items: flex-start;}
  @media (max-width: 900px){ .settings-grid{ grid-template-columns: 1fr; } }

  .settings-nav{ background: var(--card); border: 1px solid var(--line); border-radius: var(--r); overflow: hidden; display: flex; flex-direction: column; }
  .settings-nav a{ display: flex; align-items: center; gap: 12px; padding: 14px 20px; color: var(--ink-soft); font-size: .9rem; font-weight: 600; border-left: 3px solid transparent; transition: all .2s; text-decoration: none; }
  .settings-nav a:hover{ background: var(--bg-tint); color: var(--brand-gold-deep); }
  .settings-nav a.on{ background: var(--bg-tint); color: var(--brand-navy); border-left-color: var(--brand-gold); }
  @media (max-width: 900px){ .settings-nav{ flex-direction: row; overflow-x: auto; } .settings-nav a{ white-space: nowrap; } }

  .settings-content{ background: var(--card); border: 1px solid var(--line); border-radius: var(--r); padding: 30px; }

  /* ---- Page selector ---- */
  .page-selector{
    display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
    padding: 16px 20px; margin-bottom: 24px;
    background: var(--bg-tint); border: 1px solid var(--line); border-radius: 12px;
  }
  .page-selector label{
    font-size: .78rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em;
    color: var(--muted); display: flex; align-items: center; gap: 8px;
  }
  .page-selector select{
    flex: 1 1 auto; min-width: 220px; max-width: 360px;
    padding: 10px 14px; border-radius: 8px; border: 1px solid var(--line);
    background: var(--card); color: var(--ink); font-family: inherit; font-size: .92rem;
    font-weight: 600; outline: none; cursor: pointer;
    transition: border-color .2s, box-shadow .2s;
  }
  .page-selector select:focus{
    border-color: var(--brand-gold); box-shadow: 0 0 0 3px rgba(212,175,55,.15);
  }
  .page-selector .meta{
    font-size: .78rem; color: var(--muted); margin-left: auto;
  }

  /* ---- Page groups ---- */
  .page-group{ margin-bottom: 32px; border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
  .page-group[hidden]{ display: none; }
  .page-group-header{
    padding: 16px 20px; background: var(--bg-tint); border-bottom: 1px solid var(--line);
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
  }
  .page-group-header h3{ font-family: var(--head); font-size: 1.15rem; color: var(--ink); margin: 0; }
  .page-group-header .preview-link{
    font-size: .75rem; font-weight: 700; color: var(--brand-gold-deep);
    text-decoration: none; display: inline-flex; align-items: center; gap: 4px;
    padding: 4px 10px; border-radius: 6px; background: var(--card); border: 1px solid var(--line);
  }
  .page-group-header .preview-link:hover{ background: var(--brand-navy); color: #fff; border-color: var(--brand-navy); }
  .page-group-body{ padding: 20px; }

  /* Field styling */
  .field{ margin-bottom: 22px; }
  .field:last-child{ margin-bottom: 0; }
  .field label{
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    font-size: .8rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .05em; color: var(--muted); margin-bottom: 6px;
  }
  .field .key-hint{ font-size: .68rem; color: var(--brand-gold-deep); font-family: monospace; opacity: .7; font-weight: 500; }
  .field .char-count{ font-size: .7rem; color: var(--muted); font-family: monospace; opacity: .6; }
  .field .empty-warn{ font-size:.72rem; color:#b45309; margin: 0 0 6px; }
  .field input, .field textarea{
    width: 100%; padding: 11px 13px; border-radius: 8px; border: 1px solid var(--line);
    background: var(--bg-tint); color: var(--ink); font-family: inherit; font-size: .9rem; outline: none;
    transition: border-color .2s, background .2s, box-shadow .2s;
  }
  .field input:focus, .field textarea:focus{
    border-color: var(--brand-gold); background: var(--card);
    box-shadow: 0 0 0 3px rgba(212,175,55,.1);
  }
  .field textarea{ resize: vertical; min-height: 100px; line-height: 1.6; overflow: hidden; }

  /* Save bar */
  .save-bar{
    position: sticky; bottom: 20px; display: flex; justify-content: space-between;
    align-items: center; gap: 16px; padding: 16px 20px;
    background: var(--card); border: 1px solid var(--line); border-radius: 12px;
    margin-top: 24px; box-shadow: 0 -4px 20px rgba(10,31,68,.08);
  }
  .save-bar .info{ font-size: .82rem; color: var(--muted); }
  .save-bar .btn{ min-width: 160px; }
  .save-bar .btn[disabled]{ cursor: not-allowed; opacity: .5; }
</style>
@endpush

@section('content')
  <div class="settings-grid">
    <aside class="settings-nav">
      <a href="{{ route('portal.admin.settings') }}">General</a>
      <a href="{{ route('portal.admin.settings.academic') }}">Academic Session</a>
      <a href="{{ route('portal.admin.settings.roles') }}">Roles & Permissions</a>
      <a href="{{ route('portal.admin.settings.content') }}" class="on">Front-End Content</a>
      <a href="{{ route('portal.admin.settings.system') }}">Backup & Restore</a>
    </aside>

    <div class="settings-content">
      @if(session('status'))
        <div style="padding:14px 18px; background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; border-radius:10px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:8px;">
          <svg class="i" style="width:18px;height:18px;"><use href="#i-check"/></svg>
          {{ session('status') }}
        </div>
      @endif

      <h2 style="font-family:var(--head); font-size:1.5rem; color:var(--ink); margin-bottom:6px;">Front-End Content</h2>
      <p style="color:var(--muted); font-size:.9rem; margin-bottom:24px;">
        Changes made here appear immediately on the public website. All fields are saved together when you click <strong>Save All Changes</strong>.
      </p>

      @php
        // Map page key → public URL for the Preview button
        $previewRoutes = [
          'home'       => url('/'),
          'about'      => route('about'),
          'academics'  => route('academics'),
          'contact'    => route('contact'),
          'admissions' => route('admissions'),
        ];
      @endphp

      {{-- ============ PAGE SELECTOR ============ --}}
      @if($contents->isNotEmpty())
        <div class="page-selector">
          <label for="pageFilter">
            <svg class="i" style="width:16px;height:16px;"><use href="#i-file"/></svg>
            Show page:
          </label>
          <select id="pageFilter" aria-label="Filter content by page">
            <option value="">All pages ({{ $contents->count() }})</option>
            @foreach($contents as $page => $items)
              <option value="{{ $page }}">
                {{ Str::headline($page) }} ({{ $items->count() }} fields)
              </option>
            @endforeach
          </select>
          <span class="meta" id="filterMeta"></span>
        </div>
      @endif

      <form action="{{ route('portal.admin.settings.content.update') }}" method="POST" id="contentForm">
        @csrf
        {{-- Hidden field tells the server which page to save (empty = save all visible) --}}
        <input type="hidden" name="page" id="pageInput" value="">

        @forelse($contents as $page => $items)
          <div class="page-group" data-page="{{ $page }}">
            <div class="page-group-header">
              <h3>
                <svg class="i" style="color:var(--brand-gold-deep); font-size:16px; vertical-align:middle; margin-right:6px;"><use href="#i-file"/></svg>
                {{ Str::headline($page) }} Page
                <span style="font-size:.72rem; font-weight:500; color:var(--muted); margin-left:6px;">({{ $items->count() }} fields)</span>
              </h3>
              @if(isset($previewRoutes[$page]))
                <a href="{{ $previewRoutes[$page] }}" target="_blank" rel="noopener" class="preview-link">
                  <svg class="i" style="width:14px;height:14px;"><use href="#i-arrow"/></svg> Preview
                </a>
              @endif
            </div>
            <div class="page-group-body">
              @foreach($items as $item)
                @php
                  $value = $item->value ?? '';
                  $isLong = strlen($value) > 100
                    || str_contains($item->key, 'paragraph')
                    || str_contains($item->key, 'text')
                    || str_contains($item->key, 'lead')
                    || str_contains($item->key, 'body')
                    || str_contains($item->key, 'quote')
                    || str_contains($item->key, 'subhead')
                    || str_contains($item->key, 'intro')
                    || str_contains($item->key, 'verse')
                    || str_contains($item->key, 'chorus')
                    || str_contains($item->key, 'list')
                    || str_contains($item->key, 'features')
                    || str_contains($item->key, 'details');
                @endphp
                <div class="field">
                  <label>
                    <span>
                      {{ $item->label ?? ucwords(str_replace('_', ' ', $item->key)) }}
                      <span class="key-hint">{{ $item->key }}</span>
                    </span>
                    <span class="char-count" data-count-for="field-{{ $item->id }}">{{ strlen($value) }}</span>
                  </label>

                  @if(trim($value) === '')
                    <div class="empty-warn">⚠ This field is empty and will render blank on the website.</div>
                  @endif

                  @if($isLong)
                    <textarea name="contents[{{ $item->id }}]" id="field-{{ $item->id }}" data-watch>{{ $value }}</textarea>
                  @else
                    <input type="text" name="contents[{{ $item->id }}]" id="field-{{ $item->id }}" data-watch value="{{ $value }}">
                  @endif
                </div>
              @endforeach
            </div>
          </div>
        @empty
          <div style="padding:60px; text-align:center; color:var(--muted);">
            <svg class="i" style="width:48px;height:48px;opacity:.3;margin-bottom:16px;"><use href="#i-file"/></svg>
            <p>No content blocks seeded yet.</p>
            <p style="font-size:.85rem; margin-top:8px;">
              Run <code style="background:var(--bg-tint);padding:2px 8px;border-radius:4px;">php artisan db:seed --class=AboutPageSeeder</code> or <code style="background:var(--bg-tint);padding:2px 8px;border-radius:4px;">AcademicsPageSeeder</code> to populate.
            </p>
          </div>
        @endforelse

        @if($contents->isNotEmpty())
          <div class="save-bar">
            <span class="info">📝 Edits are not saved until you click Save.</span>
            <button type="submit" class="btn btn-gold" id="saveBtn">
              <svg class="i" style="width:16px;height:16px;"><use href="#i-check"/></svg>
              Save All Changes
            </button>
          </div>
        @endif
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    /* ---------------- Char counters ---------------- */
    document.querySelectorAll('[data-watch]').forEach(field => {
      const counter = document.querySelector(`[data-count-for="${field.id}"]`);
      if (!counter) return;
      field.addEventListener('input', () => {
        counter.textContent = field.value.length;
      });
    });

    /* ---------------- Auto-grow textareas ---------------- */
    document.querySelectorAll('textarea[data-watch]').forEach(ta => {
      const grow = () => { ta.style.height = 'auto'; ta.style.height = ta.scrollHeight + 'px'; };
      grow();
      ta.addEventListener('input', grow);
    });

    /* ---------------- Page filter dropdown ---------------- */
    const pageFilter = document.getElementById('pageFilter');
    const pageInput  = document.getElementById('pageInput');
    const meta       = document.getElementById('filterMeta');
    const groups     = document.querySelectorAll('.page-group');

    function applyFilter(page) {
      let visibleFields = 0;
      groups.forEach(group => {
        const match = !page || group.dataset.page === page;
        group.hidden = !match;
        if (match) visibleFields += group.querySelectorAll('.field').length;
      });

      if (meta) {
        meta.textContent = page
          ? `${visibleFields} fields visible`
          : `${visibleFields} fields total`;
      }
      if (pageInput) pageInput.value = page;

      // Update URL ?page= without reload
      const url = new URL(window.location.href);
      if (page) url.searchParams.set('page', page);
      else      url.searchParams.delete('page');
      history.replaceState({}, '', url);
    }

    if (pageFilter) {
      // Restore selection from ?page= query string (deep-link support)
      const initial = new URL(window.location.href).searchParams.get('page') || '';
      if (initial) pageFilter.value = initial;
      applyFilter(pageFilter.value);

      pageFilter.addEventListener('change', () => applyFilter(pageFilter.value));
    }

    /* ---------------- Dirty-state + save gating ---------------- */
    let formChanged = false;
    const form    = document.getElementById('contentForm');
    const saveBtn = document.getElementById('saveBtn');

    if (form && saveBtn) {
      saveBtn.disabled = true;

      form.addEventListener('input', () => {
        formChanged = true;
        saveBtn.disabled = false;
      });

      form.addEventListener('submit', () => { formChanged = false; });

      window.addEventListener('beforeunload', (e) => {
        if (formChanged) { e.preventDefault(); e.returnValue = ''; }
      });
    }
  });
</script>
@endpush