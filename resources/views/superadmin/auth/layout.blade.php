<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · GWISS System Control</title>
    <link rel="icon" href="{{ asset('images/gwiss-logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: { DEFAULT: '#06304F', 900: '#041F36', 700: '#0B4270' },
                        crimson: { DEFAULT: '#9B0E16', 700: '#7F0A12', 50: '#FBEFF0' },
                        flame: '#F58A2E',
                        silver: '#B9BEC6',
                    },
                    fontFamily: {
                        display: ['Fraunces', 'Georgia', 'serif'],
                        sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif; }
        /* One orchestrated moment: the badge settles in on page load */
        @keyframes settle { from { opacity: 0; transform: scale(.94) rotate(-3deg); } to { opacity: 1; transform: none; } }
        .badge-in { animation: settle .8s cubic-bezier(.2,.7,.2,1) both; }
        @media (prefers-reduced-motion: reduce) { .badge-in { animation: none; } }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">
<div class="min-h-screen lg:grid lg:grid-cols-[5fr_6fr]">

    {{-- Brand panel --}}
    <aside class="relative hidden overflow-hidden bg-navy lg:flex lg:flex-col lg:justify-between lg:p-12">
        {{-- Rings echo the badge --}}
        <div class="pointer-events-none absolute -left-40 -top-40 h-[34rem] w-[34rem] rounded-full border-[18px] border-crimson/70"></div>
        <div class="pointer-events-none absolute -left-24 -top-24 h-[28rem] w-[28rem] rounded-full border border-silver/20"></div>
        <div class="pointer-events-none absolute -bottom-52 -right-52 h-[36rem] w-[36rem] rounded-full border-[18px] border-crimson/40"></div>

        <div class="relative flex items-center gap-3 text-silver">
            <span class="h-px w-10 bg-flame"></span>
            <span class="text-sm font-medium">System Control</span>
        </div>

        <div class="relative">
            <img src="{{ asset('images/gwiss-logo.png') }}" alt="God’s Wisdom International Secondary School badge"
                 class="badge-in mx-auto w-72 drop-shadow-[0_20px_40px_rgba(0,0,0,.35)] xl:w-80">
            <h2 class="mt-10 text-center font-display text-3xl font-semibold leading-tight text-white xl:text-4xl">
                Every school, staff record and setting in one place.
            </h2>
            <p class="mx-auto mt-4 max-w-sm text-center text-base leading-relaxed text-slate-300">
                Sign in to manage God’s Wisdom International Secondary School.
            </p>
        </div>

        <p class="relative text-sm text-slate-400">&copy; {{ date('Y') }} God’s Wisdom International Schools</p>
    </aside>

    {{-- Form panel --}}
    <main class="flex min-h-screen items-center justify-center px-6 py-12 sm:px-12">
        <div class="w-full max-w-md">
            <div class="mb-10 flex items-center gap-4 lg:hidden">
                <img src="{{ asset('images/gwiss-logo.png') }}" alt="GWISS badge" class="h-16 w-16">
                <div>
                    <p class="font-display text-xl font-semibold text-navy">GWISS</p>
                    <p class="text-sm text-slate-500">System Control</p>
                </div>
            </div>

            @yield('content')

            <p class="mt-12 border-t border-slate-200 pt-6 text-xs leading-relaxed text-slate-500">
                This area is for authorized personnel only. Activity is logged.
            </p>
        </div>
    </main>
</div>

<script>
    // Show / hide password
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.togglePassword);
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Hide' : 'Show';
            btn.setAttribute('aria-pressed', show);
        });
    });
</script>
</body>
</html>