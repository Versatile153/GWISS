@extends('layouts.admin')

@section('title', 'Announcements')
@section('role_name', 'Admin Portal')
@section('page_title', 'Announcements')
@section('page_sub', 'Publish news and updates to the entire school community.')

@section('page_actions')
  <button class="btn btn-gold" onclick="document.getElementById('createModal').classList.add('is-open')">
    <svg class="i" style="width:18px;height:18px;margin-right:4px;"><use href="#i-plus"/></svg> New Announcement
  </button>
@endsection

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.students') }}"><svg class="i"><use href="#i-users"/></svg> Students</a>
  <a href="{{ route('portal.admin.academics') }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.finance') }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}" class="on"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  /* Responsive Sub-Navigation */
  .settings-grid { display: grid; grid-template-columns: 240px 1fr; gap: 24px; align-items: flex-start; }
  @media (max-width: 900px) { .settings-grid { grid-template-columns: 1fr; } }
  
  .settings-nav { background: var(--card); border: 1px solid var(--line); border-radius: var(--r); overflow: hidden; display: flex; flex-direction: column; }
  .settings-nav a { display: flex; align-items: center; gap: 12px; padding: 14px 20px; color: var(--ink-soft); font-size: .9rem; font-weight: 600; border-left: 3px solid transparent; transition: all .2s; text-decoration: none; }
  .settings-nav a:hover { background: var(--bg-tint); color: var(--brand-gold-deep); }
  .settings-nav a.on { background: var(--bg-tint); color: var(--brand-navy); border-left-color: var(--brand-gold); }
  
  @media (max-width: 900px) {
    .settings-nav { flex-direction: row; overflow-x: auto; border-radius: 10px; padding: 4px; }
    .settings-nav a { padding: 10px 16px; border-left: 0; border-bottom: 3px solid transparent; white-space: nowrap; border-radius: 6px; }
    .settings-nav a.on { border-bottom-color: var(--brand-gold); background: var(--card); }
  }

  /* Stats Cards */
  .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
  .stat-box { background: var(--card); border: 1px solid var(--line); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px; box-shadow: 0 2px 8px rgba(10, 31, 68, 0.04); }
  .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: grid; place-items: center; flex-shrink: 0; }
  .stat-icon svg { width: 22px; height: 22px; }
  .stat-details b { display: block; font-family: var(--head); font-size: 1.6rem; color: var(--ink); line-height: 1; margin-bottom: 4px; }
  .stat-details span { font-size: 0.75rem; color: var(--muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
  
  .bg-navy { background: rgba(10,31,68,.08); color: var(--brand-navy); }
  .bg-gold { background: rgba(212,175,55,.15); color: var(--brand-gold-deep); }
  .bg-steel { background: #f1f5f9; color: #475569; }

  /* Announcement Cards Grid */
  .settings-content { background: var(--card); border: 1px solid var(--line); border-radius: var(--r); padding: 24px; }
  .announcements-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; }
  
  .announcement-card {
    background: var(--bg-tint); border: 1px solid var(--line); border-radius: 12px;
    padding: 20px; position: relative; display: flex; flex-direction: column;
    transition: transform .2s, box-shadow .2s;
  }
  .announcement-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px -8px rgba(10,31,68,.15); }

  .announcement-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 12px; }
  .announcement-title { font-family: var(--head); font-size: 1.15rem; color: var(--ink); font-weight: 700; line-height: 1.3; }
  .pin-icon { color: var(--brand-gold); font-size: 1.1rem; margin-right: 4px; flex-shrink: 0; }
  
  .btn-delete { color: var(--muted); background: transparent; border: 0; cursor: pointer; padding: 4px; border-radius: 6px; transition: all .2s; }
  .btn-delete:hover { background: #fef2f2; color: var(--brand-crimson); }

  .announcement-body { font-size: .9rem; color: var(--ink-soft); line-height: 1.6; margin-bottom: 16px; flex: 1; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; }

  .announcement-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 16px; border-top: 1px solid var(--line); margin-top: auto; }
  
  .audience-tag { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 99px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; font-size: .65rem; }
  .audience-tag.all { background: rgba(10,31,68,.06); color: var(--brand-navy); }
  .audience-tag.students { background: #eff6ff; color: #1d4ed8; }
  .audience-tag.parents { background: #ecfdf5; color: #065f46; }
  .audience-tag.staff { background: #fffbeb; color: #92400e; }

  .meta-info { font-size: .75rem; color: var(--muted); }
  
  /* Empty state */
  .empty-state { text-align: center; padding: 60px 20px; }
  .empty-state svg { width: 64px; height: 64px; color: var(--line-strong); margin-bottom: 16px; }
  .empty-state h3 { font-family: var(--head); font-size: 1.3rem; color: var(--ink); margin-bottom: 6px; }
  .empty-state p { font-size: .9rem; color: var(--muted); }

  /* 
   * MODAL FIX 
   * Using flexbox on the overlay and modal-card to allow the body to scroll.
   */
  .modal-overlay {
    position: fixed; inset: 0; background: rgba(3,6,15,.6); backdrop-filter: blur(4px);
    display: none; align-items: center; justify-content: center; z-index: 9000; padding: 20px;
    animation: fadeIn .2s ease; overflow-y: auto;
  }
  .modal-overlay.is-open { display: flex; }
  
  .modal-card {
    background: var(--card); border-radius: var(--r); width: 100%; max-width: 600px;
    box-shadow: 0 20px 60px -20px rgba(0,0,0,.5);
    animation: slideUp .3s ease;
    /* Critical for scrollable body */
    display: flex; flex-direction: column;
    max-height: 90vh; /* Never taller than the screen */
    margin: auto; /* Helps with centering when taller than screen */
  }
  @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }
  @keyframes slideUp { from{opacity:0; transform:translateY(20px) scale(.98);} to{opacity:1; transform:none;} }
  
  /* Header and Footer stay fixed */
  .modal-header { padding: 20px 24px; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; flex-shrink: 0; }
  .modal-header h3 { font-family: var(--head); font-size: 1.3rem; color: var(--ink); }
  .modal-close { width: 32px; height: 32px; border-radius: 8px; display: grid; place-items: center; color: var(--muted); background: transparent; cursor: pointer; transition: background .2s; }
  .modal-close:hover { background: var(--bg-tint); color: var(--ink); }

  /* Body scrolls */
  .modal-body { padding: 24px; overflow-y: auto; flex: 1; -webkit-overflow-scrolling: touch; }
  
  .form-group { margin-bottom: 20px; }
  .form-group label { display: block; font-size: .85rem; font-weight: 600; color: var(--ink); margin-bottom: 6px; }
  .form-group input, .form-group textarea, .form-group select {
    width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid var(--line);
    background: var(--bg-tint); color: var(--ink); font-family: inherit; font-size: .95rem; outline: none;
    transition: border-color .2s;
  }
  .form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: var(--brand-gold); background: var(--card); }
  .form-group textarea { resize: vertical; min-height: 120px; }
  
  .form-check { display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: .9rem; color: var(--ink); }
  .form-check input { width: 18px; height: 18px; accent-color: var(--brand-gold); cursor: pointer; }

  /* Footer stays fixed */
  .modal-footer { padding: 16px 24px; border-top: 1px solid var(--line); background: var(--bg-tint); display: flex; justify-content: flex-end; gap: 10px; flex-shrink: 0; border-radius: 0 0 var(--r) var(--r); }

  /* Mobile Adjustments */
  @media (max-width: 600px) {
    .modal-overlay { padding: 10px; }
    .modal-card { max-height: 95vh; }
    .modal-footer { flex-direction: column; }
    .modal-footer .btn { width: 100%; }
  }
</style>
@endpush

@section('content')

  @if(session('status'))
    <div class="card" style="margin-bottom:20px; padding:16px; background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; border-radius:10px; font-weight:600; display:flex; align-items:center; gap:10px;">
      <svg class="i" style="width:20px;height:20px;flex-shrink:0;"><use href="#i-check-c"/></svg>
      <span>{{ session('status') }}</span>
    </div>
  @endif

  <!-- Stats Overview -->
  <div class="stats-grid">
    <div class="stat-box">
      <div class="stat-icon bg-navy"><svg class="i"><use href="#i-message"/></svg></div>
      <div class="stat-details">
        <b>{{ $announcements->total() }}</b>
        <span>Total Announcements</span>
      </div>
    </div>
    <div class="stat-box">
      <div class="stat-icon bg-gold"><svg class="i"><use href="#i-check"/></svg></div>
      <div class="stat-details">
        <b>{{ $announcements->where('audience', 'all')->count() }}</b>
        <span>Global Notices</span>
      </div>
    </div>
    <div class="stat-box">
      <div class="stat-icon bg-steel"><svg class="i"><use href="#i-user"/></svg></div>
      <div class="stat-details">
        <b>{{ $announcements->where('is_pinned', true)->count() }}</b>
        <span>Pinned Notices</span>
      </div>
    </div>
  </div>

  <div class="settings-grid">
    <!-- Sub-Nav -->
    <aside class="settings-nav">
      <a href="{{ route('portal.admin.announcements') }}" class="on">Announcements</a>
      <a href="{{ route('portal.admin.messages') }}">Messages</a>
      <a href="{{ route('portal.admin.notifications') }}">Notifications</a>
    </aside>

    <!-- Content -->
    <div class="settings-content">
      @if($announcements->count() > 0)
        <div class="announcements-grid">
          @foreach($announcements as $announcement)
            <div class="announcement-card">
              <div class="announcement-header">
                <h3 class="announcement-title">
                  @if($announcement->is_pinned)<span class="pin-icon">📌</span>@endif
                  {{ $announcement->title }}
                </h3>
                <form method="POST" action="{{ route('portal.admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-delete" title="Delete announcement">
                    <svg class="i" style="width:18px;height:18px;"><use href="#i-x"/></svg>
                  </button>
                </form>
              </div>
              <p class="announcement-body">{{ $announcement->content }}</p>
              <div class="announcement-footer">
                <span class="audience-tag {{ $announcement->audience }}">{{ $announcement->audience }}</span>
                <span class="meta-info">By {{ $announcement->author->name ?? 'Unknown' }} · {{ $announcement->created_at->diffForHumans() }}</span>
              </div>
            </div>
          @endforeach
        </div>
        
        @if($announcements->hasPages())
          <div style="margin-top:24px;">{{ $announcements->links() }}</div>
        @endif
      @else
        <div class="empty-state">
          <svg class="i" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
          <h3>No announcements yet</h3>
          <p>Click "New Announcement" to publish your first update.</p>
        </div>
      @endif
    </div>
  </div>

  <!-- Create Announcement Modal -->
  <div class="modal-overlay" id="createModal">
    <div class="modal-card">
      <div class="modal-header">
        <h3>Create Announcement</h3>
        <button type="button" class="modal-close" onclick="document.getElementById('createModal').classList.remove('is-open')">
          <svg class="i" style="width:20px;height:20px;"><use href="#i-x"/></svg>
        </button>
      </div>
      
      <form action="{{ route('portal.admin.announcements.store') }}" method="POST" style="display:flex; flex-direction:column; overflow:hidden; flex:1;">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label>Title <span style="color:var(--brand-crimson);">*</span></label>
            <input type="text" name="title" required placeholder="e.g. Mid-Term Break Notice" value="{{ old('title') }}">
            @error('title')<div style="color:var(--brand-crimson); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
          </div>
          
          <div class="form-group">
            <label>Content <span style="color:var(--brand-crimson);">*</span></label>
            <textarea name="content" required placeholder="Write the full announcement message here...">{{ old('content') }}</textarea>
            @error('content')<div style="color:var(--brand-crimson); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
          </div>
          
          <div class="form-group">
            <label>Audience</label>
            <select name="audience" required>
              <option value="all" {{ old('audience') === 'all' ? 'selected' : '' }}>Everyone (All Users)</option>
              <option value="students" {{ old('audience') === 'students' ? 'selected' : '' }}>Students Only</option>
              <option value="parents" {{ old('audience') === 'parents' ? 'selected' : '' }}>Parents Only</option>
              <option value="staff" {{ old('audience') === 'staff' ? 'selected' : '' }}>Staff Only</option>
            </select>
          </div>
          
          <label class="form-check">
            <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned') ? 'checked' : '' }}>
            <span>Pin this announcement to the top</span>
          </label>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost" onclick="document.getElementById('createModal').classList.remove('is-open')">Cancel</button>
          <button type="submit" class="btn btn-gold">Publish Announcement</button>
        </div>
      </form>
    </div>
  </div>

@endsection

@push('scripts')
<script>
  const modal = document.getElementById('createModal');

  // Close modal when clicking outside
  if (modal) {
    modal.addEventListener('click', function(e) {
      if (e.target === this) this.classList.remove('is-open');
    });
  }

  // Close modal on Escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modal) modal.classList.remove('is-open');
  });

  // Re-open modal if there are validation errors on page load
  @if($errors->any())
    if (modal) modal.classList.add('is-open');
  @endif
</script>
@endpush