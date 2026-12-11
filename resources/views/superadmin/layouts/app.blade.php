<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — GWISS Control</title>
    <link rel="icon" href="{{ asset('images/gwiss-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Fraunces', 'Georgia', 'serif'],
                    },
                    colors: {
                        navy: { DEFAULT: '#06304F', 900: '#041F36', 800: '#052A47', 700: '#0B4270' },
                        crimson: { DEFAULT: '#9B0E16', 700: '#7F0A12', 50: '#FBEFF0' },
                        flame: '#F58A2E',
                        silver: '#B9BEC6',
                        brand: { 50: '#FBEFF0', 100: '#F6D5D8', 500: '#9B0E16', 600: '#7F0A12', 700: '#650810' },
                    },
                },
            },
        }
    </script>

    <style>
        :root{ --navy:#06304F; --navy-700:#0B4270; --crimson:#9B0E16; --flame:#F58A2E; --line:#E3E8EF; }
        svg.i{width:1em;height:1em;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}

        .card{background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 1px 2px rgba(6,48,79,.04),0 6px 20px -12px rgba(6,48,79,.12)}
        .card-b{padding:20px}

        .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:9px 16px;
             border-radius:10px;font-weight:600;font-size:.9rem;text-decoration:none;border:1px solid transparent;cursor:pointer;
             transition:background .15s,border-color .15s,color .15s}
        .btn:focus-visible{outline:3px solid rgba(155,14,22,.35);outline-offset:2px}
        .btn-navy{background:var(--navy);color:#fff}
        .btn-navy:hover{background:var(--navy-700)}
        .btn-crimson{background:var(--crimson);color:#fff}
        .btn-crimson:hover{background:#7F0A12}
        .btn-ghost{background:#fff;border-color:#cbd5e1;color:var(--navy)}
        .btn-ghost:hover{background:#f1f5f9;border-color:#94a3b8}

        .empty{padding:28px 14px;text-align:center;color:#64748b;font-size:.9rem}

        .f-row{margin-bottom:16px}
        .f-row>label{display:block;margin-bottom:6px;font-size:.82rem;font-weight:600;color:#334155}
        .f-input{width:100%;border:1px solid #cbd5e1;border-radius:10px;background:#fff;padding:10px 12px;font:inherit;font-size:.92rem;color:#0f172a;transition:border-color .15s,box-shadow .15s}
        .f-input::placeholder{color:#94a3b8}
        .f-input:focus{outline:0;border-color:var(--navy);box-shadow:0 0 0 4px rgba(6,48,79,.12)}

        .chip-row{display:flex;flex-wrap:wrap;gap:8px}
        .pick{display:block;width:100%;text-align:left;padding:9px 12px;border:1px solid var(--line);border-radius:10px;background:#fff;color:#0f172a;font-size:.9rem;cursor:pointer}
        .pick:hover{background:#f1f5f9;border-color:var(--navy)}
        .pick-list{margin-top:8px;border:1px solid var(--line);border-radius:12px;background:#fff;padding:6px;display:flex;flex-direction:column;gap:4px;box-shadow:0 12px 28px -16px rgba(6,48,79,.3)}

        .nav-scroll{scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.18) transparent}
        .nav-scroll::-webkit-scrollbar{width:6px}
        .nav-scroll::-webkit-scrollbar-thumb{background:rgba(255,255,255,.18);border-radius:6px}

        .brand-rule{height:3px;background:linear-gradient(90deg,var(--crimson) 0%,var(--crimson) 55%,var(--flame) 100%)}

        @media (prefers-reduced-motion: reduce){ *{transition:none !important;animation:none !important} }
    </style>
    @stack('styles')
    @stack('head')
</head>

@php
    /* ---------- Auth: super_admin guard first, then web ---------- */
    $user        = Auth::guard('super_admin')->user() ?? Auth::user();
    $displayName = $user?->name ?? 'Guest';

    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
        ->implode('');

    /* ---------- Sidebar / messages ---------- */
    $messagesIcon = 'M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z';
    $hasMessages  = \Illuminate\Support\Facades\Route::has('superadmin.messages.index');

    $top = [
        ['route' => 'superadmin.dashboard',        'match' => 'superadmin.dashboard',    'label' => 'Dashboard',    'icon' => 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10'],
        ['route' => 'superadmin.users.index',      'match' => 'superadmin.users.*',      'label' => 'Manage users', 'icon' => 'M17 20h5v-1a6 6 0 00-9-5.2M17 20H7m10 0v-1c0-.7-.1-1.4-.4-2M7 20H2v-1a6 6 0 019-5.2M7 20v-1c0-.7.1-1.4.4-2m0 0a5 5 0 019.2 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['route' => 'superadmin.admissions.index', 'match' => 'superadmin.admissions.*', 'label' => 'Admissions',   'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.2-3.4A12 12 0 0112 21a12 12 0 01-6.2-10.4L12 14z'],
    ];

    if ($hasMessages) {
        $top[] = ['route' => 'superadmin.messages.index', 'match' => 'superadmin.messages.*', 'label' => 'Messages', 'icon' => $messagesIcon];
    }

    $top[] = ['route' => 'superadmin.audit', 'match' => 'superadmin.audit*', 'label' => 'Audit trails', 'icon' => 'M9 12l2 2 4-4m5.6-1.4A9 9 0 1112 3a9 9 0 018.6 5.6z'];

    $activityTypes = \App\Http\Controllers\SuperAdmin\ActivityController::TYPES;
    $inActivity    = request()->routeIs('superadmin.activity.*');

    $groups       = collect(config('superadmin.models', []))->groupBy('group', true);
    $currentModel = request()->route('model');
    $inRecords    = request()->routeIs('superadmin.records.*');

    $ring       = 'focus:outline-none focus-visible:ring-2 focus-visible:ring-flame';
    $linkBase   = 'relative block rounded-md px-3 py-1.5 text-[13px] transition ' . $ring;
    $linkIdle   = 'text-slate-400 hover:bg-white/5 hover:text-white';
    $linkActive = 'bg-white/10 font-semibold text-white';
    $sectionLbl = 'px-3 pb-1.5 pt-5 text-xs font-semibold text-silver/70';
    $summaryCls = 'flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 text-sm font-semibold text-slate-100 transition hover:bg-white/5 ' . $ring . ' [&::-webkit-details-marker]:hidden';
    $chevron    = 'h-4 w-4 text-silver transition-transform group-open:rotate-90';
@endphp

<body class="h-full bg-[#F4F6F9] font-sans text-slate-800 antialiased">

<a href="#main"
   class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-navy focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
    Skip to content
</a>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-arrow" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></symbol>
</svg>

<div class="flex h-full">

    {{-- Mobile backdrop --}}
    <div id="backdrop" class="fixed inset-0 z-30 hidden bg-navy-900/60 backdrop-blur-[2px] lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-gradient-to-b from-navy to-navy-900 text-slate-300 shadow-2xl transition-transform duration-200 lg:static lg:translate-x-0 lg:shadow-none">

        <div class="shrink-0 bg-navy-900">
            <div class="flex h-[72px] items-center gap-3 px-5">
                <img src="{{ asset('images/gwiss-logo.png') }}" alt="" class="h-11 w-11 shrink-0 object-contain">
                <div class="min-w-0 leading-tight">
                    <p class="font-display text-lg font-semibold tracking-wide text-white">GWISS</p>
                    <p class="truncate text-xs text-silver">Control panel</p>
                </div>
                <button id="close-btn" type="button" aria-label="Close menu"
                        class="ml-auto rounded-lg p-1.5 text-silver hover:bg-white/10 hover:text-white {{ $ring }} lg:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
            <div class="brand-rule"></div>
        </div>

        <nav class="nav-scroll flex-1 overflow-y-auto px-3 pb-4 pt-3" aria-label="Main">

            @foreach ($top as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}" @if($active) aria-current="page" @endif
                   class="group relative mb-0.5 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $ring }} {{ $active ? 'bg-white/10 text-white before:absolute before:inset-y-2 before:-left-3 before:w-1 before:rounded-r-full before:bg-flame' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 {{ $active ? 'text-flame' : 'text-slate-400 group-hover:text-slate-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
            @endforeach

            <p class="{{ $sectionLbl }}">Activity</p>

            <details class="group" @if($inActivity) open @endif>
                <summary class="{{ $summaryCls }}">
                    Account activity
                    <svg class="{{ $chevron }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
                </summary>
                <div class="ml-5 mt-1 space-y-0.5 border-l border-white/15 pl-2">
                    @foreach ($activityTypes as $key => $label)
                        @php $active = request()->routeIs('superadmin.activity.index') && request('type', 'all') === $key; @endphp
                        <a href="{{ route('superadmin.activity.index', ['type' => $key]) }}" @if($active) aria-current="page" @endif class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }}">{{ $label }}</a>
                    @endforeach
                </div>
            </details>

            @if ($groups->isNotEmpty())
                <p class="{{ $sectionLbl }}">Records</p>
            @endif

            @foreach ($groups as $groupName => $models)
                @php $open = $inRecords && $models->has($currentModel); @endphp
                <details class="group" @if($open) open @endif>
                    <summary class="{{ $summaryCls }}">
                        <span>{{ $groupName }}</span>
                        <span class="ml-auto mr-2 rounded-full bg-white/10 px-2 py-0.5 text-[11px] font-medium text-silver">{{ $models->count() }}</span>
                        <svg class="{{ $chevron }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
                    </summary>
                    <div class="ml-5 mt-1 space-y-0.5 border-l border-white/15 pl-2">
                        @foreach ($models as $key => $m)
                            @php $active = $inRecords && $currentModel === $key; @endphp
                            <a href="{{ route('superadmin.records.index', $key) }}" @if($active) aria-current="page" @endif class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }}">{{ $m['label'] }}</a>
                        @endforeach
                    </div>
                </details>
            @endforeach
        </nav>

        {{-- Signed-in account + log out --}}
        <div class="shrink-0 border-t border-white/10 bg-navy-900/60 p-3">
            <div class="flex items-center gap-3 rounded-lg px-2 py-1.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10 text-xs font-bold text-white ring-1 ring-silver/40">{{ $initials }}</span>
                <div class="min-w-0 leading-tight">
                    <p class="truncate text-sm font-semibold text-white">{{ $displayName }}</p>
                    <p class="text-xs text-silver">Super admin</p>
                </div>
            </div>
            @if (\Illuminate\Support\Facades\Route::has('superadmin.logout'))
                <form method="POST" action="{{ route('superadmin.logout') }}" class="mt-2">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-crimson hover:text-white {{ $ring }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Log out
                    </button>
                </form>
            @endif
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button id="menu-btn" type="button" aria-label="Open menu" aria-controls="sidebar" aria-expanded="false"
                        class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-navy lg:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <span class="hidden h-6 w-1 shrink-0 rounded-full bg-crimson sm:block" aria-hidden="true"></span>
                <h1 class="truncate font-display text-xl font-semibold text-navy">@yield('title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <form method="GET" action="{{ route('superadmin.activity.index') }}" class="relative hidden md:block" role="search">
                    <input type="hidden" name="type" value="all">
                    <label for="account-search" class="sr-only">Find an account</label>
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    <input id="account-search" type="search" name="q" value="{{ request()->routeIs('superadmin.activity.*') ? request('q') : '' }}" placeholder="Find an account"
                           class="w-60 rounded-lg border border-slate-200 bg-slate-50 py-2 pl-9 pr-9 text-sm placeholder:text-slate-400 transition focus:border-navy focus:bg-white focus:outline-none focus:ring-4 focus:ring-navy/15">
                    <kbd class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 rounded border border-slate-200 bg-white px-1.5 text-[11px] font-medium text-slate-400">/</kbd>
                </form>

                @yield('actions')
                @yield('page_actions')

                @if ($hasMessages)
                    <a href="{{ route('superadmin.messages.index') }}" aria-label="All messages" title="All messages"
                       class="relative rounded-lg p-2 text-slate-600 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-navy">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $messagesIcon }}"/></svg>
                    </a>
                @endif

                @if ($user)
                    <a href="{{ route('superadmin.activity.super-admins.show', $user->id) }}"
                       class="flex items-center gap-3 rounded-lg border-l border-slate-200 pl-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-navy"
                       title="See your own activity">
                        <div class="hidden text-right leading-tight sm:block">
                            <p class="text-sm font-semibold text-slate-900">{{ $displayName }}</p>
                            <p class="text-xs text-slate-500">Super admin</p>
                        </div>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-navy text-xs font-bold text-white ring-2 ring-crimson ring-offset-2">{{ $initials }}</span>
                    </a>
                @else
                    <div class="flex items-center gap-3 rounded-lg border-l border-slate-200 pl-3">
                        <div class="hidden text-right leading-tight sm:block">
                            <p class="text-sm font-semibold text-slate-900">{{ $displayName }}</p>
                            <p class="text-xs text-slate-500">Not signed in</p>
                        </div>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-navy text-xs font-bold text-white ring-2 ring-crimson ring-offset-2">{{ $initials ?: '?' }}</span>
                    </div>
                @endif
            </div>
        </header>

        <main id="main" class="flex-1 overflow-y-auto" tabindex="-1">
            <div class="mx-auto w-full max-w-7xl p-4 sm:p-8">

                @if (session('status'))
                    <div role="status" data-flash
                         class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/></svg>
                        <p class="flex-1">{{ session('status') }}</p>
                        <button type="button" data-dismiss aria-label="Dismiss" class="rounded p-0.5 text-emerald-700 hover:bg-emerald-100 {{ $ring }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                        </button>
                    </div>
                @endif
                @if ($errors->any())
                    <div role="alert" data-flash
                         class="mb-5 flex items-start gap-3 rounded-xl border border-crimson/25 bg-crimson-50 px-4 py-3 text-sm text-crimson-700">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-crimson" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5m0 3.5v.01M10.3 3.9L2.4 17.6A2 2 0 004.1 20.5h15.8a2 2 0 001.7-2.9L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
                        <div class="flex-1">
                            <p class="font-semibold">Please fix the following</p>
                            <ul class="ml-5 mt-1 list-disc">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                        </div>
                        <button type="button" data-dismiss aria-label="Dismiss" class="rounded p-0.5 text-crimson hover:bg-crimson/10 {{ $ring }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                        </button>
                    </div>
                @endif

                @hasSection('page_sub')
                    <p class="mb-5 max-w-3xl text-[15px] leading-relaxed text-slate-500">@yield('page_sub')</p>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>

<script>
    const sidebar  = document.getElementById('sidebar');
    const backdrop = document.getElementById('backdrop');
    const menuBtn  = document.getElementById('menu-btn');
    const toggle = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.classList.toggle('overflow-hidden', open && window.innerWidth < 1024);
    };
    menuBtn.addEventListener('click', () => toggle(true));
    document.getElementById('close-btn').addEventListener('click', () => { toggle(false); menuBtn.focus(); });
    backdrop.addEventListener('click', () => toggle(false));
    window.addEventListener('resize', () => window.innerWidth >= 1024 && toggle(false));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') toggle(false);
        const t = e.target, typing = t.matches && t.matches('input, textarea, select, [contenteditable]');
        if (e.key === '/' && !typing && !e.metaKey && !e.ctrlKey) {
            const s = document.getElementById('account-search');
            if (s && s.offsetParent !== null) { e.preventDefault(); s.focus(); }
        }
    });

    document.querySelectorAll('[data-flash] [data-dismiss]').forEach((b) =>
        b.addEventListener('click', () => b.closest('[data-flash]').remove()));
</script>
@stack('scripts')
</body>
</html>