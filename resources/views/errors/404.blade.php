<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>404 — Page Not Found · God's Wisdom International Secondary School</title>
    <meta name="description" content="The page you're looking for has wandered from the path. Return to God's Wisdom International Secondary School.">
    <meta name="robots" content="noindex">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           404 — "You've wandered from the path."
           Dark editorial. Gold accents. Fully responsive.
           ============================================================ */
        :root{
            --ink:#03060F;
            --navy:#0A1F44;
            --navy-deep:#061530;
            --gold:#D4AF37;
            --gold-light:#F0D77A;
            --gold-deep:#8B6B12;
            --cream:#F7F1E3;
            --slate:#8A97AD;
            --line: rgba(255,255,255,.07);
            --line-strong: rgba(255,255,255,.14);
            --line-gold: rgba(212,175,55,.22);

            --font-head:'Cormorant Garamond', Georgia, serif;
            --font-body:'Inter', system-ui, -apple-system, sans-serif;
            --font-mono:'JetBrains Mono', ui-monospace, monospace;
            --font-script:'Great Vibes', cursive;

            --ease: cubic-bezier(.22,.61,.36,1);
            --ease-expo: cubic-bezier(.16,1,.3,1);
        }

        *, *::before, *::after{ box-sizing: border-box; }
        html, body{ margin: 0; padding: 0; }

        body{
            font-family: var(--font-body);
            background: var(--ink);
            color: var(--cream);
            min-height: 100svh;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            position: relative;
        }

        /* Blueprint grid overlay */
        body::before{
            content: ''; position: fixed; inset: -80px;
            pointer-events: none; z-index: 0;
            background-image:
                linear-gradient(rgba(212,175,55,.028) 1px, transparent 1px),
                linear-gradient(90deg, rgba(212,175,55,.028) 1px, transparent 1px);
            background-size: 80px 80px;
            animation: gridDrift 60s linear infinite;
        }
        @keyframes gridDrift{
            to{ transform: translate(80px, 80px); }
        }

        /* Ambient gold radial glow */
        body::after{
            content: ''; position: fixed; inset: 0;
            pointer-events: none; z-index: 0;
            background:
                radial-gradient(ellipse at 20% 20%, rgba(212,175,55,.08), transparent 55%),
                radial-gradient(ellipse at 80% 80%, rgba(155,32,51,.06), transparent 55%);
        }

        /* ---------- TOP BAR ---------- */
        .bar{
            position: relative; z-index: 3;
            display: flex; align-items: center; justify-content: space-between;
            padding: 24px clamp(20px, 5vw, 48px);
            border-bottom: 1px solid var(--line);
        }
        .brand{
            display: flex; align-items: center; gap: 12px;
            text-decoration: none; color: inherit;
            min-width: 0;
        }
        .brand-mark{
            width: 40px; height: 40px; border-radius: 50%;
            border: 1.5px solid var(--gold);
            display: grid; place-items: center;
            font-family: var(--font-head); font-weight: 700;
            color: var(--gold-light); font-size: .92rem;
            letter-spacing: .02em;
            background: rgba(212,175,55,.06);
            flex-shrink: 0;
        }
        .brand-text{
            display: flex; flex-direction: column; line-height: 1.15;
            min-width: 0;
        }
        .brand-text b{
            font-family: var(--font-head); font-weight: 600;
            font-size: 1.05rem; color: var(--cream);
            letter-spacing: -.01em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .brand-text span{
            font-family: var(--font-mono); font-size: .58rem;
            letter-spacing: .22em; text-transform: uppercase;
            color: var(--gold);
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .bar-meta{
            font-family: var(--font-mono); font-size: .68rem;
            letter-spacing: .2em; text-transform: uppercase;
            color: rgba(247,241,227,.42);
            display: flex; align-items: center; gap: 10px;
            flex-shrink: 0;
        }
        .bar-meta::before{
            content: ''; width: 6px; height: 6px;
            border-radius: 50%; background: #35C77E;
            box-shadow: 0 0 0 3px rgba(53,199,126,.22);
            animation: dotPulse 2s infinite;
            flex-shrink: 0;
        }
        @keyframes dotPulse{
            0%,100%{ box-shadow: 0 0 0 3px rgba(53,199,126,.22); }
            50%{ box-shadow: 0 0 0 6px rgba(53,199,126,.04); }
        }
        @media (max-width: 640px){
            .bar-meta{ display: none; }
        }
        @media (max-width: 380px){
            .bar{ padding: 16px 18px; }
            .brand-mark{ width: 34px; height: 34px; font-size: .8rem; }
            .brand-text b{ font-size: .92rem; }
            .brand-text span{ font-size: .52rem; }
        }

        /* ---------- MAIN ---------- */
        main{
            position: relative; z-index: 2;
            flex: 1; display: flex; align-items: center; justify-content: center;
            padding: clamp(32px, 8vw, 96px) clamp(20px, 5vw, 48px);
        }
        .wrap{
            width: 100%; max-width: 880px;
            display: grid;
            grid-template-columns: 1fr;
            gap: clamp(32px, 6vw, 64px);
            align-items: center;
        }
        @media (min-width: 900px){
            .wrap{ grid-template-columns: 0.9fr 1.1fr; }
        }

        /* Left: giant 404 */
        .num-wrap{
            position: relative;
            display: flex; align-items: center; justify-content: center;
            min-height: 220px;
            width: 100%;
        }
        .num-ghost{
            position: absolute; inset: 0;
            display: grid; place-items: center;
            font-family: var(--font-head); font-weight: 700;
            font-size: clamp(8rem, 26vw, 22rem);
            line-height: .8; letter-spacing: -.05em;
            color: transparent;
            -webkit-text-stroke: 1px rgba(212,175,55,.18);
            user-select: none; pointer-events: none;
            z-index: 0;
            animation: ghostFloat 8s ease-in-out infinite;
        }
        @keyframes ghostFloat{
            0%,100%{ transform: translateY(0); }
            50%{ transform: translateY(-8px); }
        }
        .num-main{
            position: relative; z-index: 1;
            font-family: var(--font-head); font-weight: 700;
            font-size: clamp(5rem, 18vw, 13rem);
            line-height: .82; letter-spacing: -.05em;
            background: linear-gradient(160deg, var(--gold-light), var(--gold) 45%, var(--gold-deep) 100%);
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 8px 24px rgba(212,175,55,.15));
            text-align: center;
        }
        .num-orbit{
            position: absolute; top: 50%; left: 50%;
            width: 78%; height: 78%;
            transform: translate(-50%, -50%);
            border: 1px solid var(--line-gold);
            border-radius: 50%;
            z-index: 0;
            animation: orbitSpin 40s linear infinite;
            pointer-events: none;
        }
        .num-orbit::before{
            content: ''; position: absolute;
            top: -4px; left: 50%; transform: translateX(-50%);
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--gold);
            box-shadow: 0 0 12px rgba(212,175,55,.8);
        }
        @keyframes orbitSpin{ to{ transform: translate(-50%, -50%) rotate(360deg); } }

        @media (max-width: 899px){
            .num-wrap{ min-height: 160px; }
            .num-orbit{ width: 70%; height: 70%; }
        }
        @media (max-width: 480px){
            .num-wrap{ min-height: 130px; }
            .num-ghost{ font-size: clamp(6rem, 42vw, 10rem); }
            .num-main{ font-size: clamp(4rem, 30vw, 8rem); }
            .num-orbit{ width: 65%; height: 65%; }
        }

        /* Right: copy + actions */
        .copy{ position: relative; z-index: 2; width: 100%; }
        .kicker{
            font-family: var(--font-mono); font-size: .68rem;
            letter-spacing: .28em; text-transform: uppercase;
            color: var(--gold);
            display: inline-flex; align-items: center; gap: 12px;
            margin-bottom: 20px;
        }
        .kicker::before{
            content: ''; width: 28px; height: 1px; background: var(--gold);
            flex-shrink: 0;
        }
        h1{
            font-family: var(--font-head); font-weight: 500;
            font-size: clamp(1.8rem, 4.5vw, 3.2rem);
            line-height: 1.1; letter-spacing: -.03em;
            color: var(--cream);
            margin: 0 0 18px;
            text-wrap: balance;
        }
        h1 .accent{
            font-family: var(--font-script); font-style: italic;
            font-weight: 400;
            background: linear-gradient(135deg, var(--gold-light), var(--gold) 55%, var(--gold-deep));
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .lead{
            font-size: clamp(.92rem, 1.2vw, 1.06rem);
            line-height: 1.7; color: rgba(247,241,227,.72);
            margin: 0 0 24px; max-width: 48ch;
        }

        /* Search form — responsive stacking on tiny screens */
        .search-form{
            display: flex; gap: 8px;
            margin-bottom: 24px; max-width: 440px;
            width: 100%;
        }
        .search-form input{
            flex: 1; min-width: 0;
            padding: 14px 16px;
            background: rgba(255,255,255,.03);
            border: 1px solid var(--line-strong);
            border-radius: 10px;
            font-family: var(--font-body); font-size: .94rem;
            color: var(--cream);
            transition: border-color .2s, background .2s, box-shadow .2s;
            -webkit-appearance: none;
            appearance: none;
        }
        .search-form input::placeholder{
            color: rgba(247,241,227,.42);
        }
        .search-form input:focus{
            outline: none;
            border-color: var(--gold);
            background: rgba(255,255,255,.05);
            box-shadow: 0 0 0 4px rgba(212,175,55,.14);
        }
        .search-form button{
            padding: 14px 20px;
            background: var(--gold); color: var(--ink);
            border: none; border-radius: 10px;
            font-family: var(--font-body); font-weight: 700; font-size: .9rem;
            cursor: pointer;
            transition: background .2s, transform .2s;
            white-space: nowrap;
            -webkit-tap-highlight-color: transparent;
        }
        .search-form button:hover{
            background: var(--gold-light);
            transform: translateY(-1px);
        }
        .search-form button:active{
            transform: translateY(0);
        }
        @media (max-width: 420px){
            .search-form{ flex-direction: column; }
            .search-form button{ width: 100%; }
        }

        /* Quick links */
        .quick-label{
            font-family: var(--font-mono); font-size: .62rem;
            letter-spacing: .22em; text-transform: uppercase;
            color: rgba(247,241,227,.42);
            margin-bottom: 12px;
        }
        .quick{
            display: flex; gap: 8px; flex-wrap: wrap;
            margin-bottom: 28px;
        }
        .quick a{
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 14px; border-radius: 999px;
            border: 1px solid var(--line-strong);
            background: transparent;
            text-decoration: none;
            font-family: var(--font-mono); font-size: .68rem;
            letter-spacing: .1em; text-transform: uppercase;
            color: rgba(247,241,227,.72);
            transition: all .2s var(--ease);
            -webkit-tap-highlight-color: transparent;
        }
        .quick a:hover{
            border-color: var(--gold);
            color: var(--gold-light);
            background: rgba(212,175,55,.06);
            transform: translateY(-1px);
        }
        @media (max-width: 480px){
            .quick{ gap: 6px; }
            .quick a{ padding: 7px 12px; font-size: .64rem; }
        }

        /* Home button */
        .home-btn{
            display: inline-flex; align-items: center; gap: 10px;
            padding: 15px 30px;
            background: var(--gold); color: var(--ink);
            border-radius: 999px;
            font-family: var(--font-body); font-weight: 700;
            font-size: .94rem; letter-spacing: .02em;
            text-decoration: none;
            min-height: 50px;
            box-shadow: 0 12px 32px -12px rgba(212,175,55,.5);
            transition: background .3s var(--ease), transform .3s var(--ease), box-shadow .3s var(--ease);
            -webkit-tap-highlight-color: transparent;
        }
        .home-btn:hover{
            background: var(--gold-light);
            transform: translateY(-2px);
            box-shadow: 0 18px 40px -14px rgba(212,175,55,.7);
        }
        .home-btn:active{
            transform: translateY(0);
        }
        .home-btn svg{ transition: transform .3s; flex-shrink: 0; }
        .home-btn:hover svg{ transform: translateX(3px); }

        @media (max-width: 420px){
            .home-btn{
                width: 100%;
                justify-content: center;
                padding: 14px 24px;
                font-size: .9rem;
            }
        }

        /* ---------- FOOTER ---------- */
        footer{
            position: relative; z-index: 3;
            padding: 20px clamp(20px, 5vw, 48px);
            border-top: 1px solid var(--line);
            display: flex; justify-content: space-between;
            align-items: center; gap: 16px; flex-wrap: wrap;
            font-family: var(--font-mono); font-size: .64rem;
            letter-spacing: .16em; text-transform: uppercase;
            color: rgba(247,241,227,.38);
        }
        footer a{
            color: inherit; text-decoration: none;
            transition: color .2s;
        }
        footer a:hover{ color: var(--gold-light); }
        footer .verse{
            font-family: var(--font-script);
            font-size: 1rem; letter-spacing: 0;
            text-transform: none;
            color: var(--gold-light);
        }
        @media (max-width: 640px){
            footer{ justify-content: center; text-align: center; gap: 10px; }
            footer .verse{ order: 3; flex-basis: 100%; }
        }
        @media (max-width: 380px){
            footer{ font-size: .58rem; padding: 16px 18px; }
        }

        /* Entrance reveal */
        @keyframes fadeUp{
            from{ opacity: 0; transform: translateY(20px); }
            to{ opacity: 1; transform: none; }
        }
        .copy > *{
            opacity: 0;
            animation: fadeUp .9s var(--ease-expo) forwards;
        }
        .copy .kicker{ animation-delay: .1s; }
        .copy h1{ animation-delay: .2s; }
        .copy .lead{ animation-delay: .3s; }
        .copy .search-form{ animation-delay: .4s; }
        .copy .quick-label{ animation-delay: .5s; }
        .copy .quick{ animation-delay: .55s; }
        .copy .home-btn{ animation-delay: .65s; }

        .num-wrap{
            opacity: 0;
            animation: fadeUp 1s var(--ease-expo) forwards .05s;
        }

        @media (prefers-reduced-motion: reduce){
            *, *::before, *::after{
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
            .copy > *, .num-wrap{ opacity: 1; }
        }

        /* Safe area for notched devices */
        @supports (padding: max(0px)){
            .bar{ padding-top: max(24px, env(safe-area-inset-top)); }
            footer{ padding-bottom: max(20px, env(safe-area-inset-bottom)); }
        }
    </style>
</head>
<body>

    {{-- TOP BAR --}}
    <header class="bar">
        <a href="{{ url('/') }}" class="brand" aria-label="God's Wisdom International Secondary School — Home">
            <div class="brand-mark" aria-hidden="true">GW</div>
            <div class="brand-text">
                <b>God's Wisdom Int'l</b>
                <span>Secondary School · Ozubulu</span>
            </div>
        </a>
        <div class="bar-meta">Status · All Systems Normal</div>
    </header>

    {{-- MAIN --}}
    <main>
        <div class="wrap">

            {{-- 404 numerals --}}
            <div class="num-wrap" aria-hidden="true">
                <div class="num-ghost">404</div>
                <div class="num-orbit"></div>
                <div class="num-main">404</div>
            </div>

            {{-- Copy + actions --}}
            <div class="copy">
                <div class="kicker">Error · 404</div>
                <h1>You've wandered <span class="accent">from the path.</span></h1>
                <p class="lead">
                    The page you're looking for has moved, been removed, or never existed.
                    Let's get you back to where you need to be.
                </p>

                {{-- Search --}}
                <form class="search-form" action="{{ url('/') }}" method="GET" role="search">
                    <input
                        type="search"
                        name="q"
                        placeholder="Search GWISS…"
                        aria-label="Search the GWISS website"
                    />
                    <button type="submit">Search →</button>
                </form>

                {{-- Quick links --}}
                <div class="quick-label">Or jump straight to</div>
                <div class="quick">
                    <a href="{{ url('/') }}">Home</a>
                    <a href="{{ route('about') }}">About</a>
                    <a href="{{ route('academics') }}">Academics</a>
                    <a href="{{ route('admissions') }}">Admissions</a>
                    <a href="{{ route('student-life') }}">Student Life</a>
                    <a href="{{ url('/resources') }}">Resources</a>
                    <a href="{{ route('contact') }}">Contact</a>
                </div>

                <a href="{{ url('/') }}" class="home-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12L12 3l9 9"/>
                        <path d="M5 10v10h14V10"/>
                    </svg>
                    Back to Home
                </a>
            </div>

        </div>
    </main>

    {{-- FOOTER --}}
    <footer>
        <span>© {{ date('Y') }} God's Wisdom International Secondary School</span>
        <span class="verse">"Seek and you will find."</span>
        <a href="{{ url('/contact') }}">Report this error →</a>
    </footer>

</body>
</html>