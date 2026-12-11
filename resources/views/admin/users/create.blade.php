@extends('layouts.admin')

@section('title', 'Create User')
@section('role_name', 'Admin Portal')
@section('page_title', 'Create New User')
@section('page_sub', 'Add a student, parent or staff member, then email them their login details.')

@section('sidebar_links')
  <a href="{{ route('portal.admin.dashboard') }}"><svg class="i"><use href="#i-home"/></svg> Overview</a>
  <a href="{{ route('portal.admin.users') }}" class="on"><svg class="i"><use href="#i-users"/></svg> Users & Roles</a>
  <a href="{{ route('portal.admin.academics') }}"><svg class="i"><use href="#i-book"/></svg> Academics</a>
  <a href="{{ route('portal.admin.finance') }}"><svg class="i"><use href="#i-chart"/></svg> Finance</a>
  <a href="{{ route('portal.admin.announcements') }}"><svg class="i"><use href="#i-message"/></svg> Communications</a>
  <div class="grp">System</div>
  <a href="{{ route('portal.admin.settings') }}"><svg class="i"><use href="#i-edit"/></svg> Settings</a>
@endsection

@push('styles')
<style>
  .form-grid{ display:grid; grid-template-columns:1fr 1fr; gap:20px; }
  @media (max-width:640px){ .form-grid{ grid-template-columns:1fr; } }
  .form-group label{ display:block; font-size:.85rem; font-weight:600; color:var(--ink); margin-bottom:6px; }
  .form-group input, .form-group select{ width:100%; padding:12px 14px; border-radius:10px; border:1px solid var(--line); background:var(--bg-tint); color:var(--ink); font-family:inherit; font-size:.95rem; outline:none; }
  .form-group input:focus, .form-group select:focus{ border-color:var(--brand-gold); }
  .form-group .hint{ font-size:.78rem; color:var(--muted); margin-top:5px; line-height:1.45; }
  .form-group.full{ grid-column:1 / -1; }
  .err{ color:var(--brand-crimson); font-size:.8rem; margin-top:4px; }

  .pw-row{ display:flex; gap:8px; }
  .pw-row input{ flex:1; min-width:0; font-family:ui-monospace,SFMono-Regular,Menlo,monospace; letter-spacing:.02em; }
  .pw-row .btn{ flex:none; padding:10px 16px; white-space:nowrap; }

  .alert-box{ margin-bottom:20px; padding:12px 16px; border-radius:10px; font-size:.9rem; line-height:1.5; border:1px solid; }
  .alert-box.bad{ background:#FEF2F2; border-color:#FECACA; color:#991B1B; }
  .alert-box ul{ margin:6px 0 0; padding-left:18px; }

  /* Credentials card shown after a user has been created */
  .cred{ max-width:800px; margin-bottom:24px; border:1px solid var(--line); border-left:4px solid #157347; border-radius:14px; background:var(--card, #fff); overflow:hidden; }
  .cred-h{ display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; padding:16px 20px; background:#F1F9F4; }
  .cred-h strong{ color:#124B31; font-size:1rem; }
  .cred-badge{ padding:3px 12px; border-radius:99px; font-size:.78rem; font-weight:700; }
  .cred-badge.sent{ background:#DCF3E5; color:#124B31; }
  .cred-badge.not{ background:#FEF3C7; color:#92400E; }
  .cred-b{ padding:18px 20px; }
  .cred dl{ display:grid; grid-template-columns:max-content 1fr; gap:8px 20px; margin:0; font-size:.93rem; }
  .cred dt{ color:var(--muted); }
  .cred dd{ margin:0; color:var(--ink); font-weight:600; word-break:break-all; }
  .cred dd.mono{ font-family:ui-monospace,SFMono-Regular,Menlo,monospace; }
  .cred-note{ margin:14px 0 0; font-size:.82rem; color:var(--muted); }
  .cred-actions{ display:flex; flex-wrap:wrap; gap:10px; margin-top:16px; }

  .actions{ margin-top:30px; padding-top:20px; border-top:1px solid var(--line); }
  .actions-row{ display:flex; flex-wrap:wrap; gap:12px; align-items:center; }
  .actions .hint{ margin-top:12px; font-size:.8rem; color:var(--muted); }
  .btn svg{ width:16px; height:16px; vertical-align:-3px; margin-right:6px; }
</style>
@endpush

@section('content')

  {{-- Shown once, right after a user is created --}}
  @if(session('created_credentials'))
    @php $c = session('created_credentials'); @endphp
    <div class="cred" id="credCard" role="status">
      <div class="cred-h">
        <strong>{{ $c['name'] }} was created</strong>
        @if($c['emailed'])
          <span class="cred-badge sent">Login details emailed to {{ $c['email'] }}</span>
        @else
          <span class="cred-badge not">Not emailed yet</span>
        @endif
      </div>
      <div class="cred-b">
        <dl>
          <dt>Role</dt><dd>{{ $c['role'] }}</dd>
          @if(!empty($c['admission_number']))
            <dt>Admission number</dt><dd class="mono">{{ $c['admission_number'] }}</dd>
          @endif
          <dt>Email</dt><dd>{{ $c['email'] }}</dd>
          <dt>Password</dt><dd class="mono" id="credPw">{{ $c['password'] }}</dd>
        </dl>
        <p class="cred-note">This is the only time the password is shown. Copy it now if you need to give it out another way.</p>
        <div class="cred-actions">
          <button type="button" class="btn btn-gold" id="credCopy"
                  data-text="{{ trim(($c['admission_number'] ?? '') ? "Admission number: {$c['admission_number']}\n" : '') }}Email: {{ $c['email'] }}&#10;Password: {{ $c['password'] }}">Copy login details</button>
          <a href="{{ route('portal.admin.users') }}" class="btn btn-ghost">View all users</a>
        </div>
      </div>
    </div>
  @endif

  <div class="card" style="max-width:800px;">
    <div class="card-b">

      @if($errors->has('error'))
        <div class="alert-box bad" role="alert">{{ $errors->first('error') }}</div>
      @endif

      <form action="{{ route('portal.admin.users.store') }}" method="POST" id="createUserForm">
        @csrf

        <h3 style="font-family:var(--head); font-size:1.3rem; margin-bottom:20px; color:var(--ink);">Account Information</h3>

        <div class="form-grid">
          <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. John Doe">
            @error('name')<div class="err">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="user@example.com">
            <div class="hint">Login details are sent to this address.</div>
            @error('email')<div class="err">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+234...">
          </div>

          <div class="form-group">
            <label for="roleSelect">Role</label>
            <select name="role_id" id="roleSelect" required>
              <option value="">— Select Role —</option>
              @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->label ?? $role->name }}</option>
              @endforeach
            </select>
            @error('role_id')<div class="err">{{ $message }}</div>@enderror
          </div>

          <div class="form-group full">
            <label for="password">Password</label>
            <div class="pw-row">
              <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Leave blank to generate one" value="{{ old('password') }}">
              <button type="button" class="btn btn-ghost" id="pwGenerate">Generate</button>
              <button type="button" class="btn btn-ghost" id="pwToggle" aria-pressed="false">Show</button>
            </div>
            <div class="hint">Minimum 8 characters. If you leave it blank, a secure password is generated for you.</div>
            @error('password')<div class="err">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" required>
              <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
              <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending Approval</option>
              <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            <div class="hint">Only Active accounts can sign in.</div>
          </div>
        </div>

        <!-- Staff-specific fields -->
        <div id="staffFields" style="display:none; margin-top:24px; padding-top:24px; border-top:1px dashed var(--line);">
          <h3 style="font-family:var(--head); font-size:1.2rem; margin-bottom:16px; color:var(--ink);">Staff Details</h3>
          <div class="form-grid">
            <div class="form-group">
              <label for="position">Position</label>
              <input type="text" id="position" name="position" value="{{ old('position') }}" placeholder="e.g. Teacher">
            </div>
            <div class="form-group">
              <label for="department">Department</label>
              <select name="department" id="department">
                <option value="">— Select Department —</option>
                @foreach($departments as $dept)
                  <option value="{{ $dept }}" {{ old('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>

        <div class="actions">
          <div class="actions-row">
            {{-- First submit button = default for the Enter key --}}
            <button type="submit" name="send_email" value="1" class="btn btn-gold">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>Create &amp; email login details
            </button>
            <button type="submit" name="send_email" value="0" class="btn btn-ghost">Create without emailing</button>
            <a href="{{ route('portal.admin.users') }}" class="btn btn-ghost">Cancel</a>
          </div>
          <p class="hint">“Create &amp; email” sends the email address and password to the address above. You will also see the details here once, in case you need to share them another way.</p>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function () {
  'use strict';
  var $ = function (id) { return document.getElementById(id); };

  /* Show the staff fields for staff-like roles (also on page load, for old() values) */
  var roleSelect = $('roleSelect'), staffFields = $('staffFields');
  function syncStaffFields() {
    var text = roleSelect.options[roleSelect.selectedIndex].text.toLowerCase();
    staffFields.style.display = /staff|teacher|admin/.test(text) ? 'block' : 'none';
  }
  roleSelect.addEventListener('change', syncStaffFields);
  syncStaffFields();

  /* Password: generate + show/hide */
  var pw = $('password'), toggle = $('pwToggle');

  function randomPassword(length) {
    var sets = ['ABCDEFGHJKLMNPQRSTUVWXYZ', 'abcdefghijkmnopqrstuvwxyz', '23456789', '!@#$%&*?'];
    var all = sets.join('');
    var rand = function (max) {
      var buf = new Uint32Array(1);
      do { crypto.getRandomValues(buf); } while (buf[0] >= Math.floor(4294967296 / max) * max);
      return buf[0] % max;
    };
    var out = sets.map(function (s) { return s[rand(s.length)]; });   // one of each kind
    while (out.length < length) out.push(all[rand(all.length)]);
    for (var i = out.length - 1; i > 0; i--) {                         // shuffle
      var j = rand(i + 1); var t = out[i]; out[i] = out[j]; out[j] = t;
    }
    return out.join('');
  }

  function setVisible(show) {
    pw.type = show ? 'text' : 'password';
    toggle.textContent = show ? 'Hide' : 'Show';
    toggle.setAttribute('aria-pressed', String(show));
  }
  $('pwGenerate').addEventListener('click', function () {
    pw.value = randomPassword(12);
    setVisible(true);
  });
  toggle.addEventListener('click', function () { setVisible(pw.type === 'password'); });

  /* Double-submit guard that still sends which button was pressed */
  var form = $('createUserForm');
  form.addEventListener('submit', function (e) {
    if (e.submitter && e.submitter.name) {
      var h = document.createElement('input');
      h.type = 'hidden'; h.name = e.submitter.name; h.value = e.submitter.value;
      form.appendChild(h);
    }
    setTimeout(function () {
      form.querySelectorAll('button[type="submit"]').forEach(function (b) { b.disabled = true; });
    }, 0);
  });
  window.addEventListener('pageshow', function () {
    form.querySelectorAll('button[type="submit"]').forEach(function (b) { b.disabled = false; });
  });

  /* Copy the credentials card */
  var copy = $('credCopy');
  if (copy) {
    copy.addEventListener('click', function () {
      var text = copy.dataset.text;
      var done = function () { copy.textContent = 'Copied'; setTimeout(function () { copy.textContent = 'Copy login details'; }, 2000); };
      if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(done);
      } else {
        var ta = document.createElement('textarea');
        ta.value = text; document.body.appendChild(ta); ta.select();
        try { document.execCommand('copy'); done(); } catch (err) { /* ignore */ }
        ta.remove();
      }
    });
  }
})();
</script>
@endpush