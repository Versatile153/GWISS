<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Parent Dashboard') &middot; GWISS</title>
<link rel="icon" type="image/png" href="https://i.imgur.com/hVYde0j.png">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>
  (function(){
    try{
      var t = localStorage.getItem('gwiss_theme') || 'auto';
      var dark = t === 'dark' || (t === 'auto' && matchMedia('(prefers-color-scheme:dark)').matches);
      document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
    }catch(e){}
  })();
</script>
<style>
:root{
  --brand-navy:#0A1F44; --brand-navy-deep:#061530; --brand-navy-soft:#102a5c;
  --brand-gold:#C9A227; --brand-gold-light:#E8C766; --brand-gold-deep:#8B6B12;
  --brand-crimson:#8B1E2D; --brand-royal:#2C6E9B; --brand-royal-light:#4A96C9;
  --brand-cream:#F7F1E3; --brand-parchment:#F3ECDD;
  --bg:#F4EFE3; --bg-tint:#EDE6D4; --card:#FFFFFF;
  --ink:#0A1F44; --ink-soft:#33405A; --muted:#6B748A;
  --line:rgba(10,31,68,.10); --line-strong:rgba(10,31,68,.18);
  --side:264px; --top:66px; --r:18px; --r-sm:12px;
  --ease:cubic-bezier(.22,.61,.36,1); --spring:cubic-bezier(.34,1.56,.64,1);
  --head:'Cormorant Garamond',Georgia,serif;
  --body:'Inter',system-ui,sans-serif;
  --shadow-sm:0 1px 2px rgba(10,31,68,.05),0 2px 8px -4px rgba(10,31,68,.08);
  --shadow-md:0 4px 12px -6px rgba(10,31,68,.12),0 12px 32px -16px rgba(10,31,68,.18);
  --shadow-lg:0 16px 40px -20px rgba(10,31,68,.28);
  --grad-gold:linear-gradient(135deg,var(--brand-gold-light),var(--brand-gold) 55%,var(--brand-gold-deep));
  --grad-navy:linear-gradient(180deg,var(--brand-navy-deep),var(--brand-navy) 140%);
}
[data-theme="dark"]{
  --bg:#071228; --bg-tint:#0D1B36; --card:#0F1F3A;
  --ink:#EAF0FA; --ink-soft:#B8C4D9; --muted:#7C8AA5;
  --line:rgba(255,255,255,.09); --line-strong:rgba(255,255,255,.18);
  --brand-navy:#0D1F3F; --brand-navy-deep:#04101F;
}
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
body{background:var(--bg);color:var(--ink);font-family:var(--body);font-size:15px;line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden;background-image:radial-gradient(circle at 10% 0%,rgba(44,110,155,.06) 0,transparent 42%);}
body.nav-open{overflow:hidden}
a{color:inherit;text-decoration:none}
button{font-family:inherit;cursor:pointer;border:0;background:none;color:inherit}
img{max-width:100%;display:block}
svg.i{width:1em;height:1em;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}

.overlay{position:fixed;inset:0;background:rgba(4,16,31,.55);opacity:0;pointer-events:none;transition:opacity .25s;z-index:55}
body.nav-open .overlay{opacity:1;pointer-events:auto}

.side{position:fixed;inset:0 auto 0 0;width:var(--side);background:var(--grad-navy);color:var(--brand-cream);display:flex;flex-direction:column;z-index:60;transition:transform .32s var(--ease);box-shadow:4px 0 24px -12px rgba(0,0,0,.35)}
.brand{display:flex;align-items:center;gap:12px;padding:20px 18px;border-bottom:1px solid rgba(201,162,39,.22);color:#fff}
.brand img{width:46px;height:46px}
.brand b{display:block;font-family:var(--head);font-size:1.25rem;font-weight:700}
.brand span{font-size:.64rem;letter-spacing:.2em;text-transform:uppercase;color:var(--brand-gold-light)}
.nav{flex:1;overflow-y:auto;padding:8px 14px 20px}
.grp{font-size:.66rem;font-weight:800;letter-spacing:.18em;text-transform:uppercase;color:var(--brand-gold-light);opacity:.7;padding:20px 10px 8px}
.nav a{display:flex;align-items:center;gap:12px;min-height:42px;padding:9px 12px;margin-bottom:2px;border-radius:11px;color:#d9dfea;font-size:.9rem;font-weight:500;position:relative}
.nav a:hover{background:rgba(44,110,155,.16);color:#fff}
.nav a.on{background:linear-gradient(90deg,rgba(44,110,155,.32),rgba(44,110,155,.06));color:#fff}
.nav a.on::before{content:'';position:absolute;left:-14px;top:9px;bottom:9px;width:4px;border-radius:0 4px 4px 0;background:linear-gradient(180deg,var(--brand-royal-light),var(--brand-gold))}
.side-foot{padding:16px 20px;border-top:1px solid rgba(201,162,39,.22);text-align:center}
.side-foot em{display:block;font-family:var(--head);font-size:1rem;color:var(--brand-gold-light);font-style:normal}
.side-foot small{font-size:.66rem;color:rgba(247,241,227,.55)}

.main{margin-left:var(--side);min-width:0;min-height:100vh;display:flex;flex-direction:column;position:relative;z-index:1}
.top{position:sticky;top:0;z-index:40;height:var(--top);padding:0 clamp(16px,3vw,36px);display:flex;align-items:center;gap:10px;background:rgba(255,255,255,.82);backdrop-filter:blur(16px);border-bottom:1px solid var(--line)}
[data-theme="dark"] .top{background:rgba(15,31,58,.82)}
.icon-btn{width:42px;height:42px;border-radius:12px;border:1px solid var(--line);background:var(--card);color:var(--ink);display:grid;place-items:center;font-size:19px;flex:none}
.burger,.top-brand{display:none}
.top-brand img{width:36px;height:36px}
.sp{flex:1}
.chip{display:inline-flex;align-items:center;gap:8px;height:42px;padding:0 14px;border-radius:12px;background:var(--bg-tint);border:1px solid var(--line);font-size:.8rem;font-weight:600;color:var(--ink);white-space:nowrap}
select.chip{appearance:none;-webkit-appearance:none;padding-right:30px;background-image:url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236B748A' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'/%3e%3c/svg%3e");background-repeat:no-repeat;background-position:right 10px center;background-size:13px;cursor:pointer;font-family:var(--body)}
.user{position:relative}
.user-btn{display:flex;align-items:center;gap:10px;height:46px;padding:0 10px 0 4px;border-radius:14px;border:1px solid var(--line);background:var(--card);color:var(--ink)}
.avatar{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--brand-navy),var(--brand-navy-soft));color:var(--brand-gold-light);display:grid;place-items:center;font-weight:700;font-size:.82rem;border:2px solid var(--brand-gold)}
.user-btn .who b{display:block;font-size:.86rem;color:var(--ink);line-height:1.2}
.user-btn .who span{font-size:.72rem;color:var(--muted)}
.menu{position:absolute;right:0;top:calc(100% + 8px);min-width:230px;background:var(--card);border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow-lg);padding:6px;display:none;z-index:70}
.menu.show{display:block}
.menu a,.menu button{display:flex;align-items:center;gap:10px;width:100%;min-height:44px;padding:10px 12px;border-radius:10px;font-size:.9rem;color:var(--ink);text-align:left}
.menu a:hover,.menu button:hover{background:var(--bg-tint)}
.menu .danger{color:var(--brand-crimson)}
.menu hr{border:0;border-top:1px solid var(--line);margin:6px 0}

.page{padding:28px clamp(16px,3vw,36px) 40px;width:100%;max-width:1440px;flex:1;margin:0 auto}
.page-head{margin-bottom:24px}
.page-head h1{font-family:var(--head);font-size:clamp(1.8rem,4vw,2.4rem);color:var(--ink);font-weight:700}
.page-head p{color:var(--muted);font-size:.92rem;margin-top:6px}
.foot{padding:20px clamp(16px,3vw,36px);border-top:1px solid var(--line);font-size:.8rem;color:var(--muted);display:flex;justify-content:space-between;flex-wrap:wrap;background:var(--card)}

.card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow-sm)}
.card-h{display:flex;justify-content:space-between;align-items:center;padding:18px 22px;border-bottom:1px solid var(--line)}
.card-h h2{font-family:var(--head);font-size:1.25rem;color:var(--ink);font-weight:700}
.card-b{padding:22px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:10px 18px;border-radius:12px;font-weight:600;font-size:.9rem;text-decoration:none;border:1px solid transparent}
.btn-gold{background:var(--brand-gold);color:var(--brand-navy)}
.btn-ghost{background:var(--card);border-color:var(--line);color:var(--ink)}
.alert{padding:14px 16px;border-radius:12px;margin-bottom:18px;font-size:.9rem;border:1px solid}
.alert.ok{background:#ecfdf5;border-color:#a7f3d0;color:#065f46}
.alert.bad{background:#fef2f2;border-color:#fecaca;color:#991b1b}

@media (max-width:1024px){
  .side{transform:translateX(-102%);width:min(86vw,320px)}
  body.nav-open .side{transform:none}
  .main{margin-left:0}
  .burger{display:grid}
}
@media (max-width:720px){
  .top-brand{display:block}
  .user-btn .who{display:none}
  .user-btn{padding:0 3px;border-radius:50%;height:42px;width:42px}
  .avatar{width:34px;height:34px}
  .chip{display:none}
  .page{padding:18px 14px}
}
</style>
@stack('styles')
</head>
<body>

@php
  $user = auth()->user();
  $initials = collect(explode(' ', trim($user->name ?? 'Parent')))
      ->filter()
      ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
      ->take(2)->implode('');

  // Resolve linked students through the parent record (parent_student pivot),
  // eager-load the login user so names render, and de-dupe.
  $parentRecord = \App\Models\ParentModel::where('user_id', $user->id)->first();

  $linkedStudents = $parentRecord
      ? $parentRecord->students()->with('user')->get()->unique('id')->values()
      : collect();

  // Active child ¡ª looked up by STUDENT id (?child=STUDENT_ID) to match the controller
  $activeStudent = $linkedStudents->firstWhere('id', (int) request('child'))
      ?? $linkedStudents->first();

  $childName = $activeStudent
      ? ($activeStudent->user->name ?? $activeStudent->full_name)
      : 'No Child Linked';

  $nav = [
    'Overview' => [
      ['Dashboard', 'i-home', 'portal/parent', 'portal/parent'],
    ],
    'Child Progress' => [
      ['Results', 'i-award', 'portal/parent/results', 'portal/parent/results*'],
      ['Attendance', 'i-check', 'portal/parent/attendance', 'portal/parent/attendance*'],
      ['Assignments', 'i-clipboard', 'portal/parent/assignments', 'portal/parent/assignments*'],
    ],
    'Finance' => [
      ['School Fees', 'i-coin', 'portal/parent/fees', 'portal/parent/fees*'],
    ],
  ];
  $logoutUrl = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');
@endphp

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-home" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></symbol>
  <symbol id="i-clipboard" viewBox="0 0 24 24"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/></symbol>
  <symbol id="i-award" viewBox="0 0 24 24"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></symbol>
  <symbol id="i-coin" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9 10h4a2 2 0 1 1 0 4H9"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></symbol>
  <symbol id="i-x" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></symbol>
  <symbol id="i-down" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></symbol>
  <symbol id="i-out" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
  <symbol id="i-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></symbol>
</svg>

<aside class="side" id="side">
  <div class="brand">
    <img src="https://i.imgur.com/hVYde0j.png" alt="GWISS crest">
    <div><b>GWISS</b><span>Parent Portal</span></div>
  </div>
  <nav class="nav">
    @foreach ($nav as $group => $items)
      <div class="grp">{{ $group }}</div>
      @foreach ($items as $item)
        <a href="{{ url($item[2]) }}" class="{{ request()->is($item[3]) ? 'on' : '' }}">
          <svg class="i"><use href="#{{ $item[1] }}"/></svg>
          {{ $item[0] }}
        </a>
      @endforeach
    @endforeach
  </nav>
  <div class="side-foot"><em>In God We Trust</em><small>God's Wisdom Int'l Secondary School</small></div>
</aside>
<div class="overlay" id="overlay" onclick="document.body.classList.remove('nav-open')"></div>

<div class="main">
  <header class="top">
    <button class="icon-btn burger" id="burger" onclick="document.body.classList.toggle('nav-open')"><svg class="i"><use href="#i-menu"/></svg></button>
    <a href="{{ url('/portal/parent') }}" class="top-brand"><img src="https://i.imgur.com/hVYde0j.png" alt=""></a>

    <span class="sp"></span>

    {{-- Child switcher --}}
    @if($linkedStudents->count() > 1)
      <form method="GET" action="{{ url()->current() }}" style="display:inline-flex;">
        @foreach(request()->except(['child', 'page']) as $k => $v)
          <input type="hidden" name="{{ $k }}" value="{{ $v }}">
        @endforeach
        <select name="child" class="chip" onchange="this.form.submit()" aria-label="Switch child">
          @foreach($linkedStudents as $s)
            <option value="{{ $s->id }}" @selected($s->id === $activeStudent?->id)>
              {{ $s->user->name ?? $s->full_name }}
            </option>
          @endforeach
        </select>
      </form>
    @else
      <span class="chip" style="margin-right:12px;">
        <svg class="i"><use href="#i-user"/></svg>
        {{ $activeStudent ? 'Child: ' . $childName : 'No Child Linked' }}
      </span>
    @endif

    <div class="user">
      <button class="user-btn" id="userBtn" onclick="document.getElementById('userMenu').classList.toggle('show')">
        <span class="avatar">{{ $initials }}</span>
        <span class="who"><b>{{ $user->name }}</b><span>Parent/Guardian</span></span>
        <svg class="i"><use href="#i-down"/></svg>
      </button>
      <div class="menu" id="userMenu">
        <a href="#"><svg class="i"><use href="#i-user"/></svg>My Profile</a>
        <hr>
        <form method="POST" action="{{ $logoutUrl }}">
          @csrf
          <button type="submit" class="danger"><svg class="i"><use href="#i-out"/></svg>Log out</button>
        </form>
      </div>
    </div>
  </header>

  <main class="page" id="content">
    @if (session('status'))<div class="alert ok">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="alert bad">{{ $errors->first() }}</div>@endif
    @yield('content')
  </main>

  <footer class="foot">
    <span>&copy; {{ date('Y') }} God's Wisdom International Secondary School &middot; Parent</span>
    <span>Powered by TEKTAWA LIMITED</span>
  </footer>
</div>

</body>
</html>