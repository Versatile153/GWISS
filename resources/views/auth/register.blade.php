@extends('layouts.app')

@section('title', 'Create Account — GWISS Portal')
@section('meta_description', 'Register for the GWISS Portal — student, parent, or staff account.')

@push('styles')
<style>
/* ============================================================
   REGISTRATION PAGE — GWISS v2
   Premium, mobile-first, with live validation
   ============================================================ */
.reg-page{
  background:
    radial-gradient(circle at 10% 10%, rgba(201,162,39,.08), transparent 40%),
    radial-gradient(circle at 90% 90%, rgba(10,31,68,.06), transparent 40%),
    var(--bg-alt, #F3ECDD);
  min-height: 100vh;
  padding: clamp(28px, 6vw, 80px) 0;
  position: relative;
  overflow: hidden;
}
.reg-page::before{
  content:'GWISS';
  position:absolute; top:10px; left:-40px;
  font-family: var(--font-head, serif); font-weight:800;
  font-size: clamp(8rem, 22vw, 20rem);
  color: var(--navy, #0A1F44); opacity:.03;
  line-height:1; pointer-events:none; z-index:0; white-space:nowrap;
}

.reg-container{ position: relative; z-index: 2; max-width: 720px; margin: 0 auto; padding: 0 16px; }

/* ---------- CARD ---------- */
.reg-card{
  background: #fff;
  border-radius: 28px;
  padding: clamp(24px, 4vw, 52px);
  border: 1px solid rgba(10,31,68,.08);
  box-shadow: 0 30px 80px -30px rgba(10,31,68,.35);
  position: relative;
  overflow: hidden;
}
.reg-card::before{
  content:'';
  position: absolute; top: 0; left: 0; right: 0; height: 5px;
  background: linear-gradient(90deg, #0A1F44 0%, #1a3a6b 50%, #C9A227 100%);
}

/* ---------- HEADER ---------- */
.reg-head{ text-align: center; margin-bottom: clamp(24px, 4vw, 36px); }
.reg-head .badge{
  display: inline-flex; align-items: center; gap: 8px;
  padding: 6px 14px; border-radius: 999px;
  background: rgba(201,162,39,.12); border: 1px solid rgba(201,162,39,.4);
  color: var(--gold-deep, #8B6B12);
  font-size: .68rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase;
  margin-bottom: 14px;
}
.reg-head .badge .dot{
  width: 6px; height: 6px; border-radius: 50%; background: var(--gold, #C9A227);
}
.reg-head h1{
  font-family: var(--font-head, serif);
  color: var(--navy, #0A1F44);
  font-size: clamp(1.5rem, 4vw, 2.2rem);
  line-height: 1.15;
  margin-bottom: 8px;
  font-weight: 800;
}
.reg-head .sub{
  color: var(--slate, #4A5568);
  font-size: clamp(.88rem, 2.4vw, .98rem);
  max-width: 52ch; margin: 0 auto;
  line-height: 1.5;
}

/* ---------- ROLE TABS ---------- */
.role-tabs{
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 6px;
  padding: 6px;
  background: var(--parchment, #F3ECDD);
  border-radius: 16px;
  margin-bottom: clamp(22px, 4vw, 32px);
  border: 1px solid rgba(10,31,68,.06);
}
.role-tab{
  display: flex; flex-direction: column; align-items: center; gap: 4px;
  padding: 12px 8px; border-radius: 12px;
  background: transparent; border: 0; cursor: pointer;
  color: var(--slate, #4A5568);
  font-weight: 700; font-size: .82rem;
  transition: background .25s, color .25s, box-shadow .25s, transform .2s;
  min-height: 64px;
  font-family: inherit;
  position: relative;
}
.role-tab .icon{ font-size: 1.15rem; line-height: 1; }
.role-tab:hover{ color: var(--navy, #0A1F44); }
.role-tab.active{
  background: #fff;
  color: var(--navy, #0A1F44);
  box-shadow: 0 4px 14px -4px rgba(10,31,68,.15);
  transform: translateY(-1px);
}
.role-tab.active::after{
  content: ''; position: absolute; bottom: -2px; left: 50%; transform: translateX(-50%);
  width: 20px; height: 2px; border-radius: 2px;
  background: var(--gold, #C9A227);
}

/* ---------- FORM SECTIONS ---------- */
.reg-section{
  margin-bottom: clamp(20px, 3.5vw, 28px);
  padding-bottom: clamp(20px, 3.5vw, 28px);
  border-bottom: 1px dashed rgba(10,31,68,.1);
}
.reg-section:last-of-type{ border-bottom: 0; padding-bottom: 0; }
.reg-section-title{
  display: flex; align-items: center; gap: 10px;
  font-size: .74rem; font-weight: 800; letter-spacing: .14em;
  text-transform: uppercase; color: var(--gold-deep, #8B6B12);
  margin-bottom: 16px;
}
.reg-section-title .num{
  display: grid; place-items: center;
  width: 24px; height: 24px; border-radius: 50%;
  background: var(--navy, #0A1F44); color: var(--gold-light, #E8C766);
  font-family: var(--font-head, serif); font-size: .78rem; font-weight: 800;
}

/* ---------- FIELDS ---------- */
.field{ margin-bottom: 16px; position: relative; }
.field label{
  display: block;
  font-size: .74rem; font-weight: 800; letter-spacing: .08em;
  text-transform: uppercase; color: var(--navy, #0A1F44);
  margin-bottom: 6px;
}
.field label .req{ color: #dc2626; margin-left: 2px; }
.field input,
.field select{
  width: 100%; padding: 13px 14px;
  border-radius: 12px;
  border: 1.5px solid #e2e5ec;
  background: #fbfcfe;
  font-family: inherit;
  font-size: 16px; /* prevents iOS zoom */
  color: var(--charcoal, #1C1C1E);
  transition: border-color .2s, box-shadow .2s, background .2s;
  min-height: 48px;
  appearance: none;
}
.field select{
  background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%234A5568' stroke-width='2'%3e%3cpolyline points='6 9 12 15 18 9'/%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: right 14px center;
  background-size: 16px;
  padding-right: 40px;
}
.field input:hover,
.field select:hover{ border-color: #c7cdd6; }
.field input:focus,
.field select:focus{
  outline: none;
  border-color: var(--gold, #C9A227);
  background: #fff;
  box-shadow: 0 0 0 4px rgba(201,162,39,.16);
}
.field input.error{ border-color: #dc2626; background: #fef2f2; }
.field input.success{ border-color: #16a34a; }

/* Input wrapper (for toggle buttons) */
.input-wrap{ position: relative; }
.input-wrap input{ padding-right: 48px; }
.input-wrap .toggle{
  position: absolute; right: 6px; top: 50%; transform: translateY(-50%);
  width: 40px; height: 40px;
  display: grid; place-items: center;
  border-radius: 10px; background: transparent; border: 0; cursor: pointer;
  color: var(--slate, #4A5568);
  transition: background .2s, color .2s;
}
.input-wrap .toggle:hover{ background: var(--parchment, #F3ECDD); color: var(--navy, #0A1F44); }

/* Field feedback */
.field .hint{
  font-size: .76rem; color: var(--slate, #4A5568);
  margin-top: 6px; display: flex; align-items: center; gap: 6px;
}
.field .hint.ok{ color: #16a34a; }
.field .hint.bad{ color: #dc2626; }

/* Two-column rows */
.row2{ display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
@media (max-width: 560px){ .row2{ grid-template-columns: 1fr; } }

/* ---------- PASSWORD STRENGTH ---------- */
.pw-meter{
  display: grid; grid-template-columns: repeat(4, 1fr); gap: 4px;
  margin-top: 8px;
}
.pw-meter .bar{
  height: 4px; border-radius: 2px; background: #e5e7eb;
  transition: background .25s;
}
.pw-meter[data-level="1"] .bar:nth-child(1){ background: #dc2626; }
.pw-meter[data-level="2"] .bar:nth-child(-n+2){ background: #f59e0b; }
.pw-meter[data-level="3"] .bar:nth-child(-n+3){ background: #0ea5e9; }
.pw-meter[data-level="4"] .bar{ background: #16a34a; }

.pw-label{
  display: flex; justify-content: space-between; align-items: center;
  font-size: .74rem; margin-top: 6px;
  color: var(--slate, #4A5568);
}
.pw-label .strength{ font-weight: 800; }
.pw-label .strength[data-level="1"]{ color: #dc2626; }
.pw-label .strength[data-level="2"]{ color: #f59e0b; }
.pw-label .strength[data-level="3"]{ color: #0ea5e9; }
.pw-label .strength[data-level="4"]{ color: #16a34a; }

/* Requirement checklist */
.pw-reqs{
  display: grid; grid-template-columns: 1fr 1fr; gap: 6px 16px;
  margin-top: 10px;
  padding: 12px 14px; border-radius: 10px;
  background: var(--parchment, #F3ECDD);
  border: 1px solid rgba(10,31,68,.06);
}
@media (max-width: 480px){ .pw-reqs{ grid-template-columns: 1fr; } }
.pw-req{
  display: flex; align-items: center; gap: 8px;
  font-size: .78rem; color: var(--slate, #4A5568);
  transition: color .2s;
}
.pw-req .mark{
  width: 16px; height: 16px; border-radius: 50%;
  display: grid; place-items: center;
  background: #e5e7eb; color: #9ca3af;
  font-size: .6rem; font-weight: 800;
  flex-shrink: 0;
  transition: background .2s, color .2s;
}
.pw-req.met{ color: #16a34a; }
.pw-req.met .mark{ background: #16a34a; color: #fff; }

/* Password match */
.pw-match{
  display: flex; align-items: center; gap: 6px;
  font-size: .78rem; margin-top: 6px;
  color: var(--slate, #4A5568);
}
.pw-match.ok{ color: #16a34a; }
.pw-match.bad{ color: #dc2626; }

/* ---------- ROLE-SPECIFIC PANELS ---------- */
.role-fields{ display: none; animation: fadeSlide .35s ease-out; }
.role-fields.active{ display: block; }
@keyframes fadeSlide{
  from{ opacity: 0; transform: translateY(8px); }
  to{ opacity: 1; transform: translateY(0); }
}

/* ---------- TERMS ---------- */
.terms-field{
  display: flex; align-items: flex-start; gap: 10px;
  padding: 14px; border-radius: 12px;
  background: var(--parchment, #F3ECDD);
  border: 1px solid rgba(10,31,68,.06);
  margin: 20px 0;
}
.terms-field input[type="checkbox"]{
  width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px;
  accent-color: var(--gold, #C9A227); cursor: pointer;
}
.terms-field label{
  font-size: .86rem; font-weight: 500;
  text-transform: none; letter-spacing: 0;
  color: var(--slate, #4A5568); line-height: 1.5;
  cursor: pointer; margin: 0;
}
.terms-field label a{
  color: var(--gold-deep, #8B6B12); font-weight: 700;
  text-decoration: underline;
}

/* ---------- SUBMIT BUTTON ---------- */
.submit-btn{
  width: 100%;
  padding: 15px 26px;
  border-radius: 999px;
  background: linear-gradient(135deg, #E8C766 0%, #C9A227 100%);
  color: var(--navy, #0A1F44);
  font-weight: 800;
  font-size: 1rem;
  border: 0; cursor: pointer;
  transition: transform .25s, box-shadow .25s, opacity .2s;
  min-height: 52px;
  display: flex; align-items: center; justify-content: center; gap: 8px;
  font-family: inherit;
  letter-spacing: .02em;
}
.submit-btn:hover:not(:disabled){
  transform: translateY(-2px);
  box-shadow: 0 20px 44px -14px rgba(201,162,39,.85);
}
.submit-btn:disabled{
  opacity: .7; cursor: not-allowed;
}

/* ---------- ALERTS ---------- */
.alert{
  display: flex; align-items: flex-start; gap: 12px;
  padding: 14px 16px; border-radius: 12px;
  margin-bottom: 20px; font-size: .88rem;
  line-height: 1.5;
}
.alert.error{ background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
.alert.info{ background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a; }
.alert .icon{ font-size: 1.15rem; flex-shrink: 0; }
.alert ul{ margin: 6px 0 0 16px; }
.alert li{ margin-top: 2px; }

/* ---------- FOOTER ---------- */
.reg-footer{
  margin-top: 24px; padding-top: 20px;
  border-top: 1px solid rgba(10,31,68,.06);
  text-align: center;
  font-size: .9rem; color: var(--slate, #4A5568);
}
.reg-footer a{ color: var(--gold-deep, #8B6B12); font-weight: 700; }
.reg-footer a:hover{ color: var(--navy, #0A1F44); }

/* ---------- MOBILE OPTIMIZATIONS ---------- */
@media (max-width: 480px){
  .reg-card{ border-radius: 20px; padding: 24px 18px; }
  .role-tab{ padding: 10px 6px; font-size: .76rem; min-height: 58px; }
  .role-tab .icon{ font-size: 1rem; }
  .reg-head h1{ font-size: 1.4rem; }
  .submit-btn{ font-size: .95rem; padding: 14px 22px; }
  .input-wrap input{ padding-right: 44px; }
  .input-wrap .toggle{ width: 36px; height: 36px; right: 5px; }
}

/* ---------- REDUCED MOTION ---------- */
@media (prefers-reduced-motion: reduce){
  .role-fields{ animation: none; }
  *{ transition-duration: .01ms !important; }
}
</style>
@endpush

@section('content')
<div class="reg-page">
  <div class="reg-container">
    <div class="reg-card">

      <div class="reg-head">
        <span class="badge"><span class="dot"></span> Join GWISS</span>
        <h1>Create Your Account</h1>
        <p class="sub">Pick your role and we'll set up the right dashboard for you. It takes less than 2 minutes.</p>
      </div>

      {{-- Session errors --}}
      @if($errors->any())
        <div class="alert error" role="alert">
          <span class="icon">⚠️</span>
          <div>
            <strong>Please fix the following:</strong>
            <ul>
              @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
          </div>
        </div>
      @endif

      <form method="POST" action="{{ route('register.post') }}" id="registerForm" novalidate>
        @csrf
        <input type="hidden" name="role" id="roleField" value="{{ old('role', 'student') }}" />

        {{-- ============ ROLE TABS ============ --}}
        <div class="role-tabs" role="tablist" aria-label="Choose account type">
          <button type="button" class="role-tab active" data-role-tab="student" role="tab" aria-selected="true">
            <span class="icon" aria-hidden="true">🎓</span>
            <span>Student</span>
          </button>
          <button type="button" class="role-tab" data-role-tab="parent" role="tab" aria-selected="false">
            <span class="icon" aria-hidden="true">👨‍👩‍👧</span>
            <span>Parent</span>
          </button>
          <button type="button" class="role-tab" data-role-tab="staff" role="tab" aria-selected="false">
            <span class="icon" aria-hidden="true">📚</span>
            <span>Staff</span>
          </button>
        </div>

        {{-- ============ SECTION 1 — ACCOUNT ============ --}}
        <div class="reg-section">
          <div class="reg-section-title"><span class="num">1</span> Account Details</div>

          <div class="field">
            <label for="name">Full Name <span class="req">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Chidi Okonkwo" autocomplete="name" />
          </div>

          <div class="row2">
            <div class="field">
              <label for="email">Email Address <span class="req">*</span></label>
              <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com" autocomplete="email" />
            </div>
            <div class="field">
              <label for="phone">Phone Number</label>
              <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+234 800 000 0000" autocomplete="tel" />
            </div>
          </div>

          {{-- Password --}}
          <div class="field">
            <label for="password">Password <span class="req">*</span></label>
            <div class="input-wrap">
              <input type="password" id="password" name="password" required minlength="8" placeholder="Create a strong password" autocomplete="new-password" />
              <button type="button" class="toggle" data-pw-toggle="password" aria-label="Show password">👁</button>
            </div>
            <div class="pw-meter" id="pwMeter" data-level="0"><span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span></div>
            <div class="pw-label">
              <span>Strength: <span class="strength" id="pwStrength" data-level="0">—</span></span>
              <span id="pwCount">0 / 8+</span>
            </div>
            <div class="pw-reqs" id="pwReqs">
              <div class="pw-req" data-req="length"><span class="mark">✓</span> At least 8 characters</div>
              <div class="pw-req" data-req="upper"><span class="mark">✓</span> One uppercase letter</div>
              <div class="pw-req" data-req="lower"><span class="mark">✓</span> One lowercase letter</div>
              <div class="pw-req" data-req="number"><span class="mark">✓</span> One number</div>
              <div class="pw-req" data-req="special"><span class="mark">✓</span> One special character</div>
            </div>
          </div>

          {{-- Confirm Password --}}
          <div class="field">
            <label for="password_confirmation">Confirm Password <span class="req">*</span></label>
            <div class="input-wrap">
              <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Repeat your password" autocomplete="new-password" />
              <button type="button" class="toggle" data-pw-toggle="password_confirmation" aria-label="Show password">👁</button>
            </div>
            <div class="pw-match" id="pwMatch"></div>
          </div>
        </div>

        {{-- ============ SECTION 2 — ROLE-SPECIFIC ============ --}}
        <div class="reg-section">
          <div class="reg-section-title"><span class="num">2</span> <span id="roleSectionTitle">Student Information</span></div>

          {{-- Student fields --}}
          <div class="role-fields active" data-role-fields="student">
            <div class="row2">
              <div class="field">
                <label for="date_of_birth">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" />
              </div>
              <div class="field">
                <label for="gender">Gender</label>
                <select id="gender" name="gender">
                  <option value="">— Select —</option>
                  <option value="male" {{ old('gender')==='male'?'selected':'' }}>Male</option>
                  <option value="female" {{ old('gender')==='female'?'selected':'' }}>Female</option>
                  <option value="other" {{ old('gender')==='other'?'selected':'' }}>Other</option>
                </select>
              </div>
            </div>
            <div class="field">
              <label for="class_level">Class Applying For / Current Class</label>
              <select id="class_level" name="class_level">
                <option value="">— Select —</option>
                @foreach(['JSS 1','JSS 2','JSS 3','SSS 1','SSS 2','SSS 3'] as $cls)
                  <option value="{{ $cls }}" {{ old('class_level')===$cls?'selected':'' }}>{{ $cls }}</option>
                @endforeach
              </select>
            </div>
            <div class="row2">
              <div class="field">
                <label for="guardian_name">Parent / Guardian Name</label>
                <input type="text" id="guardian_name" name="guardian_name" value="{{ old('guardian_name') }}" placeholder="e.g. Mr. Emeka Okonkwo" />
              </div>
              <div class="field">
                <label for="guardian_phone">Parent / Guardian Phone</label>
                <input type="tel" id="guardian_phone" name="guardian_phone" value="{{ old('guardian_phone') }}" placeholder="+234..." />
              </div>
            </div>
          </div>

          {{-- Parent fields --}}
          <div class="role-fields" data-role-fields="parent">
            <div class="field">
              <label for="relationship">Your Relationship to Student <span class="req">*</span></label>
              <select id="relationship" name="relationship">
                <option value="">— Select —</option>
                <option value="father" {{ old('relationship')==='father'?'selected':'' }}>Father</option>
                <option value="mother" {{ old('relationship')==='mother'?'selected':'' }}>Mother</option>
                <option value="guardian" {{ old('relationship')==='guardian'?'selected':'' }}>Guardian</option>
                <option value="other" {{ old('relationship')==='other'?'selected':'' }}>Other</option>
              </select>
            </div>
          </div>

        {{-- Staff fields --}}
<div class="role-fields" data-role-fields="staff">
  <div class="row2">
    <div class="field">
      <label for="position">Role <span class="req">*</span></label>
      <select id="position" name="position">
        <option value="">— Select Role —</option>
        @foreach($roles as $r)
          <option value="{{ $r->name }}" {{ old('position') === $r->name ? 'selected' : '' }}>
            {{ ucwords(str_replace('_', ' ', $r->name)) }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="field">
      <label for="department">Department <span class="req">*</span></label>
      <select id="department" name="department">
        <option value="">— Select Department —</option>
        @foreach($departments as $dept)
          <option value="{{ $dept }}" {{ old('department') === $dept ? 'selected' : '' }}>
            {{ $dept }}
          </option>
        @endforeach
      </select>
    </div>
  </div>
</div>

        {{-- ============ TERMS ============ --}}
        <div class="terms-field">
          <input type="checkbox" name="terms" id="terms" required />
          <label for="terms">
            I agree to the school's
            <a href="{{ url('/legal?tab=terms') }}" target="_blank" rel="noopener">Terms of Service</a>
            and
            <a href="{{ url('/legal?tab=privacy') }}" target="_blank" rel="noopener">Privacy Policy</a>.
          </label>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn">
          Create Account →
        </button>
      </form>

      <div class="reg-footer">
        Already have an account? <a href="/students/portal#login">Sign in here →</a>
      </div>

    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  'use strict';

  /* ============================================================
     ROLE TABS
     ============================================================ */
  const roleField = document.getElementById('roleField');
  const tabs = document.querySelectorAll('[data-role-tab]');
  const groups = document.querySelectorAll('[data-role-fields]');
  const roleTitle = document.getElementById('roleSectionTitle');

  const roleTitles = {
    student: 'Student Information',
    parent: 'Parent Information',
    staff: 'Staff Information'
  };

  function setRole(role){
    if(!roleTitles[role]) role = 'student';
    roleField.value = role;
    tabs.forEach(t => {
      const isActive = t.dataset.roleTab === role;
      t.classList.toggle('active', isActive);
      t.setAttribute('aria-selected', String(isActive));
    });
    groups.forEach(g => {
      g.classList.toggle('active', g.dataset.roleFields === role);
    });
    if(roleTitle) roleTitle.textContent = roleTitles[role];
  }

  tabs.forEach(t => {
    t.addEventListener('click', () => setRole(t.dataset.roleTab));
  });

  // Initial state
  if(roleField.value) setRole(roleField.value);

  /* ============================================================
     PASSWORD SHOW / HIDE
     ============================================================ */
  document.querySelectorAll('[data-pw-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.pwToggle;
      const input = document.getElementById(id);
      if(!input) return;
      const showing = input.type === 'text';
      input.type = showing ? 'password' : 'text';
      btn.textContent = showing ? '👁' : '🙈';
      btn.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
    });
  });

  /* ============================================================
     PASSWORD STRENGTH + REQUIREMENTS
     ============================================================ */
  const pw = document.getElementById('password');
  const pwMeter = document.getElementById('pwMeter');
  const pwStrength = document.getElementById('pwStrength');
  const pwCount = document.getElementById('pwCount');
  const pwReqs = document.getElementById('pwReqs');
  const pwMatch = document.getElementById('pwMatch');
  const confirmPw = document.getElementById('password_confirmation');

  const strengthLabels = ['—','Weak','Fair','Good','Strong'];

  function evaluatePassword(value){
    const reqs = {
      length: value.length >= 8,
      upper:  /[A-Z]/.test(value),
      lower:  /[a-z]/.test(value),
      number: /[0-9]/.test(value),
      special:/[^A-Za-z0-9]/.test(value),
    };
    const metCount = Object.values(reqs).filter(Boolean).length;

    // Strength level: 0=none, 1=weak, 2=fair, 3=good, 4=strong
    let level = 0;
    if(value.length > 0){
      if(!reqs.length)             level = 1; // fails minimum → weak
      else if(metCount <= 2)       level = 2;
      else if(metCount === 3)      level = 3;
      else                         level = 4;
    }

    return { reqs, level, metCount };
  }

  function renderReqs(reqs){
    if(!pwReqs) return;
    pwReqs.querySelectorAll('[data-req]').forEach(el => {
      const key = el.dataset.req;
      el.classList.toggle('met', !!reqs[key]);
    });
  }

  function updateStrength(){
    const value = pw?.value || '';
    const { reqs, level, metCount } = evaluatePassword(value);

    if(pwMeter) pwMeter.dataset.level = String(level);
    if(pwStrength){
      pwStrength.dataset.level = String(level);
      pwStrength.textContent = strengthLabels[level];
    }
    if(pwCount){
      pwCount.textContent = `${value.length} / 8+`;
      pwCount.style.color = reqs.length ? '#16a34a' : 'var(--slate)';
    }
    renderReqs(reqs);

    // Re-check match when password changes
    checkMatch();
  }

  function checkMatch(){
    if(!pwMatch || !pw || !confirmPw) return;
    const v = pw.value, c = confirmPw.value;

    if(!c){
      pwMatch.textContent = '';
      pwMatch.className = 'pw-match';
      confirmPw.classList.remove('error','success');
      return;
    }

    if(v === c){
      pwMatch.innerHTML = '✓ Passwords match';
      pwMatch.className = 'pw-match ok';
      confirmPw.classList.remove('error');
      confirmPw.classList.add('success');
    } else {
      pwMatch.innerHTML = '✗ Passwords do not match';
      pwMatch.className = 'pw-match bad';
      confirmPw.classList.remove('success');
      confirmPw.classList.add('error');
    }
  }

  if(pw){
    pw.addEventListener('input', updateStrength);
  }
  if(confirmPw){
    confirmPw.addEventListener('input', checkMatch);
  }

  // Init on load (in case browser autofilled)
  updateStrength();

  /* ============================================================
     SUBMIT GUARD
     ============================================================ */
  const form = document.getElementById('registerForm');
  const submitBtn = document.getElementById('submitBtn');

  form?.addEventListener('submit', (e) => {
    // Check password match
    if(pw && confirmPw && pw.value !== confirmPw.value){
      e.preventDefault();
      confirmPw.focus();
      pwMatch.innerHTML = '✗ Passwords do not match';
      pwMatch.className = 'pw-match bad';
      return;
    }

    // Check minimum requirements
    const { reqs } = evaluatePassword(pw?.value || '');
    if(!reqs.length || !reqs.upper || !reqs.lower || !reqs.number){
      e.preventDefault();
      pw?.focus();
      return;
    }

    // Show loading state
    if(submitBtn){
      submitBtn.disabled = true;
      submitBtn.textContent = 'Creating account…';
    }
  });

})();
</script>
@endpush