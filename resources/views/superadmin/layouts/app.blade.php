<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') ¡¤ GWISS Control</title>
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
                        navy: { DEFAULT: '#06304F', 900: '#041F36', 700: '#0B4270' },
                        crimson: { DEFAULT: '#9B0E16', 700: '#7F0A12', 50: '#FBEFF0' },
                        flame: '#F58A2E',
                        silver: '#B9BEC6',
                        // Existing pages that use brand-* now pick up the school's crimson
                        brand: { 50: '#FBEFF0', 100: '#F6D5D8', 500: '#9B0E16', 600: '#7F0A12', 700: '#650810' },
                    },
                },
            },
        }
    </script>

    {{-- Base styles for the shared messaging pages (they were written for the admin layout) --}}
    <style>
        svg.i{width:1em;height:1em;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
        .card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 1px 2px rgba(6,48,79,.05)}
        .card-b{padding:20px}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:9px 16px;
             border-radius:10px;font-weight:600;font-size:.9rem;text-decoration:none;border:1px solid transparent;cursor:pointer}
        .btn-navy{background:#06304F;color:#fff}
        .btn-navy:hover{background:#0B4270}
        .btn-ghost{background:#fff;border-color:#cbd5e1;color:#06304F}
        .btn-ghost:hover{background:#f1f5f9}
        .empty{padding:14px;text-align:center;color:#64748b;font-size:.9rem}
        .f-row{margin-bottom:16px}
        .f-row>label{display:block;margin-bottom:6px;font-size:.8rem;font-weight:600;color:#334155}
        .f-input{width:100%;border:1px solid #cbd5e1;border-radius:10px;background:#fff;padding:10px 12px;font:inherit;font-size:.92rem;color:#0f172a}
        .f-input:focus{outline:0;border-color:#06304F;box-shadow:0 0 0 4px rgba(6,48,79,.12)}
        .chip-row{display:flex;flex-wrap:wrap;gap:8px}
        .pick{display:block;width:100%;text-align:left;padding:9px 12px;border:1px solid #e2e8f0;border-radius:10px;background:#fff;color:#0f172a;font-size:.9rem;cursor:pointer}
        .pick:hover{background:#f1f5f9;border-color:#06304F}
        .pick-list{margin-top:8px;border:1px solid #e2e8f0;border-radius:12px;background:#fff;padding:6px;display:flex;flex-direction:column;gap:4px}
    </style>
    @stack('styles')
    @stack('head')
</head>

@php
    $user = Auth::guard('super_admin')->user();
    $initials = collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');

    /*
     | Unread messages (new conversation-based messaging).
     | Only counted when the super admin is a real App\Models\User row, otherwise the
     | ids would belong to a different table and the number would be wrong.
     */
    $unreadMessagesCount = 0;
    try {
        if ($user instanceof \App\Models\User) {
            $unreadMessagesCount = (int) \App\Models\Conversation::forUser($user->id)
                ->withCount(['messages as unread_count' => fn ($q) => $q->unreadFor($user->id)])
                ->get()
                ->sum('unread_count');
        }
    } catch (\Throwable $e) { $unreadMessagesCount = 0; }

    $messagesIcon = 'M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z';
    $hasMessages  = \Illuminate\Support\Facades\Route::has('messages.index');

    // Top-level links
    $top = [
        ['route' => 'superadmin.dashboard',        'match' => 'superadmin.dashboard',    'label' => 'Dashboard',    'icon' => 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10'],
        ['route' => 'superadmin.users.index',      'match' => 'superadmin.users.*',      'label' => 'Manage users', 'icon' => 'M17 20h5v-1a6 6 0 00-9-5.2M17 20H7m10 0v-1c0-.7-.1-1.4-.4-2M7 20H2v-1a6 6 0 019-5.2M7 20v-1c0-.7.1-1.4.4-2m0 0a5 5 0 019.2 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['route' => 'superadmin.admissions.index', 'match' => 'superadmin.admissions.*', 'label' => 'Admissions',   'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.2-3.4A12 12 0 0112 21a12 12 0 01-6.2-10.4L12 14z'],
    ];

    // Messages (new messaging system) sits right after the main links
    if ($hasMessages) {
        $top[] = ['route' => 'messages.index', 'match' => 'messages.*', 'label' => 'Messages', 'icon' => $messagesIcon, 'badge' => $unreadMessagesCount];
    }

    $top[] = ['route' => 'superadmin.audit', 'match' => 'superadmin.audit*', 'label' => 'Audit trails', 'icon' => 'M9 12l2 2 4-4m5.6-1.4A9 9 0 1112 3a9 9 0 018.6 5.6z'];

    // Account activity sub-links
    $activityTypes = \App\Http\Controllers\SuperAdmin\ActivityController::TYPES;
    $inActivity    = request()->routeIs('superadmin.activity.*');

    // Model groups from config/superadmin.php
    $groups       = collect(config('superadmin.models', []))->groupBy('group', true);
    $currentModel = request()->route('model');
    $inRecords    = request()->routeIs('superadmin.records.*');

    $ring       = 'focus:outline-none focus-visible:ring-2 focus-visible:ring-flame';
    $linkBase   = 'block rounded-lg px-3 py-2 text-sm transition ' . $ring;
    $linkIdle   = 'text-slate-300 hover:bg-white/5 hover:text-white';
    $linkActive = 'bg-white/10 font-semibold text-white';
@endphp

<body class="h-full bg-[#F4F6F9] font-sans text-slate-800 antialiased">

{{-- Icons used by the shared messaging pages (Send button) --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-arrow" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></symbol>
</svg>

<div class="flex h-full">

    {{-- Mobile backdrop --}}
    <div id="backdrop" class="fixed inset-0 z-30 hidden bg-navy-900/60 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-navy text-slate-300 transition-transform duration-200 lg:static lg:translate-x-0">

        <div class="flex h-20 shrink-0 items-center gap-3 border-b-2 border-crimson bg-navy-900 px-5">
            <img src="{{ asset('images/gwiss-logo.png') }}" alt="" class="h-12 w-12 shrink-0">
            <div class="leading-tight">
                <p class="font-display text-lg font-semibold text-white">GWISS</p>
                <p class="text-xs text-silver">Control panel</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Main">

            @foreach ($top as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}" @if($active) aria-current="page" @endif
                   class="group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $ring }} {{ $active ? 'bg-white/10 text-white before:absolute before:inset-y-2 before:left-0 before:w-[3px] before:rounded-full before:bg-flame' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 {{ $active ? 'text-flame' : 'text-slate-400 group-hover:text-slate-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                    @if (!empty($item['badge']) && $item['badge'] > 0)
                        <span class="ml-auto min-w-[1.25rem] rounded-full bg-crimson px-2 py-0.5 text-center text-[11px] font-bold leading-none text-white">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach

            {{-- Account activity --}}
            <details class="group pt-3" @if($inActivity) open @endif>
                <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 text-sm font-semibold text-white hover:bg-white/5 {{ $ring }} [&::-webkit-details-marker]:hidden">
                    Account activity
                    <svg class="h-4 w-4 text-silver transition-transform group-open:rotate-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
                </summary>
                <div class="ml-4 mt-1 space-y-0.5 border-l border-white/15 pl-2">
                    @foreach ($activityTypes as $key => $label)
                        @php $active = request()->routeIs('superadmin.activity.index') && request('type', 'all') === $key; @endphp
                        <a href="{{ route('superadmin.activity.index', ['type' => $key]) }}" class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }}">{{ $label }}</a>
                    @endforeach
                </div>
            </details>

            {{-- One group per model family --}}
            @foreach ($groups as $groupName => $models)
                @php $open = $inRecords && $models->has($currentModel); @endphp
                <details class="group" @if($open) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 text-sm font-semibold text-white hover:bg-white/5 {{ $ring }} [&::-webkit-details-marker]:hidden">
                        {{ $groupName }}
                        <svg class="h-4 w-4 text-silver transition-transform group-open:rotate-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
                    </summary>
                    <div class="ml-4 mt-1 space-y-0.5 border-l border-white/15 pl-2">
                        @foreach ($models as $key => $m)
                            @php $active = $inRecords && $currentModel === $key; @endphp
                            <a href="{{ route('superadmin.records.index', $key) }}" @if($active) aria-current="page" @endif class="{{ $linkBase }} {{ $active ? $linkActive : $linkIdle }}">{{ $m['label'] }}</a>
                        @endforeach
                    </div>
                </details>
            @endforeach
        </nav>

        <div class="shrink-0 border-t border-white/10 p-3">
            <form method="POST" action="{{ route('superadmin.logout') }}">
                @csrf
                <button type="submit"
                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-crimson hover:text-white {{ $ring }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Log out
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button id="menu-btn" type="button" aria-label="Open menu"
                        class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-navy lg:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="truncate font-display text-xl font-semibold text-navy">@yield('title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-3">
                {{-- Find any account and see what it has done --}}
                <form method="GET" action="{{ route('superadmin.activity.index') }}" class="hidden md:block" role="search">
                    <input type="hidden" name="type" value="all">
                    <label for="account-search" class="sr-only">Find an account</label>
                    <input id="account-search" type="search" name="q" placeholder="Find an account"
                           class="w-56 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-4 focus:ring-navy/15">
                </form>

                @yield('actions')
                @yield('page_actions')

                @if ($hasMessages)
                    <a href="{{ route('messages.index') }}" aria-label="Messages" title="Messages"
                       class="relative rounded-lg p-2 text-slate-600 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-navy">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $messagesIcon }}"/></svg>
                        @if ($unreadMessagesCount > 0)
                            <span class="absolute right-1 top-1 h-2.5 w-2.5 rounded-full bg-crimson ring-2 ring-white"></span>
                        @endif
                    </a>
                @endif

                <a href="{{ route('superadmin.activity.super-admins.show', $user->id) }}"
                   class="flex items-center gap-3 rounded-lg border-l border-slate-200 pl-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-navy"
                   title="See your own activity">
                    <div class="hidden text-right leading-tight sm:block">
                        <p class="text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500">Super admin</p>
                    </div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-navy text-xs font-bold text-white ring-2 ring-crimson ring-offset-2">{{ $initials }}</span>
                </a>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto">
            <div class="mx-auto w-full max-w-7xl p-4 sm:p-8">

                {{-- Flash + validation messages (used by the messaging pages) --}}
                @if (session('status'))
                    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <p class="font-semibold">Please fix:</p>
                        <ul class="ml-5 mt-1 list-disc">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                @hasSection('page_sub')
                    <p class="mb-4 text-sm text-slate-500">@yield('page_sub')</p>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('backdrop');
    const toggle = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
    };
    document.getElementById('menu-btn').addEventListener('click', () => toggle(true));
    backdrop.addEventListener('click', () => toggle(false));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && toggle(false));
</script>
@stack('scripts')
</body>
</html>