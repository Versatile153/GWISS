<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>503 — Scheduled Maintenance · God's Wisdom International Secondary School</title>
    <meta name="description" content="The GWISS portal is briefly under scheduled maintenance. We'll be back very soon.">
    <meta name="robots" content="noindex">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           503 — "We'll be right back."
           Emerald. Calm. Scheduled maintenance, not failure.
           ============================================================ */
        :root{
            --ink:#03060F;
            --navy:#0A1F44;
            --gold:#D4AF37;
            --gold-light:#F0D77A;
            --gold-deep:#8B6B12;
            --emerald:#1F6B54;
            --emerald-light:#3FA883;
            --emerald-soft:#A8DEC7;
            --cream:#F7F1E3;
            --slate:#8A97AD;
            --line: rgba(255,255,255,.07);
            --line-strong: rgba(255,255,255,.14);
            --line-gold: rgba(212,175,55,.22);
            --line-emerald: rgba(63,168,131,.28);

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

        /* Grid with warm emerald tint */
        body::before{
            content: ''; position: fixed; inset: -80px;
            pointer-events: none; z-index: 0;
            background-image:
                linear-gradient(rgba(31,107,84,.024) 1px, transparent 1px),
                linear-gradient(90deg, rgba(31,107,84,.024) 1px, transparent 1px);
            background-size: 80px 80px;
            animation: gridDrift 90s linear infinite;
        }
        @keyframes gridDrift{ to{ transform: translate(80px, 80px); } }

        /* Ambient emerald + gold glow */
        body::after{
            content: ''; position: fixed; inset: 0;
            pointer-events: none; z-index: 0;
            background:
                radial-gradient(ellipse at 25% 20%, rgba(31,107,84,.12), transparent 55%),
                radial-gradient(ellipse at 75% 80%, rgba(212,175,55,.05), transparent 55%);
        }

        /* ---------- TOP BAR ---------- */
        .bar{
            position: relative; z-index: 3;
            display: flex; align-items: center; justify-content: space-between;
            padding: 24px clamp(24px, 5vw, 48px);
            border-bottom: 1px solid var(--line);
        }
        .brand{
            display: flex; align-items: center; gap: 12px;
            text-decoration: none; color: inherit;
        }
        .brand-mark{
            width: 40px; height: 40px; border-radius: 50%;
            border: 1.5px solid var(--emerald-light);
            display: grid; place-items: center;
            font-family: var(--font-head); font-weight: 700;
            color: var(--emerald-soft); font-size: .92rem;
            letter-spacing: .02em;
            background: rgba(31,107,84,.16);
        }
        .brand-text{
            display: flex; flex-direction: column; line-height: 1.15;
        }
        .brand-text b{
            font-family: var(--font-head); font-weight: 600;
            font-size: 1.05rem; color: var(--cream);
            letter-spacing: -.01em;
        }
        .brand-text span{
            font-family: var(--font-mono); font-size: .58rem;
            letter-spacing: .22em; text-transform: uppercase;
            color: var(--gold);
            margin-top: 2px;
        }
        .bar-meta{
            font-family: var(--font-mono); font-size: .68rem;
            letter-spacing: .2em; text-transform: uppercase;
            color: var(--emerald-soft);
            display: flex; align-items: center; gap: 10px;
        }
        .bar-meta::before{
            content: ''; width: 6px; height: 6px;
            border-radius: 50%; background: var(--emerald-light);
            box-shadow: 0 0 0 3px rgba(63,168,131,.24);
            animation: emeraldPulse 1.6s ease-in-out infinite;
        }
        @keyframes emeraldPulse{
            0%,100%{ box-shadow: 0 0 0 3px rgba(63,168,131,.24); }
            50%{ box-shadow: 0 0 0 8px rgba(63,168,131,.02); }
        }
        @media (max-width: 640px){ .bar-meta{ display: none; } }

        /* ---------- MAIN ---------- */
        main{
            position: relative; z-index: 2;
            flex: 1; display: flex; align-items: center; justify-content: center;
            padding: clamp(48px, 8vw, 96px) clamp(24px, 5vw, 48px);
        }
        .wrap{
            width: 100%; max-width: 900px;
            display: grid; grid-template-columns: 1fr;
            gap: clamp(40px, 6vw, 64px); align-items: center;
        }
        @media (min-width: 900px){ .wrap{ grid-template-columns: 0.9fr 1.1fr; } }

        /* ---------- 503 NUMERAL ---------- */
        .num-wrap{
            position: relative;
            display: flex; align-items: center; justify-content: center;
            min-height: 280px;
        }
        .num-ghost{
            position: absolute; inset: 0;
            display: grid; place-items: center;
            font-family: var(--font-head); font-weight: 700;
            font-size: clamp(12rem, 26vw, 22rem);
            line-height: .8; letter-spacing: -.05em;
            color: transparent;
            -webkit-text-stroke: 1px rgba(63,168,131,.20);
            user-select: none; pointer-events: none;
            z-index: 0;
            animation: ghostBreathe 6s ease-in-out infinite;
        }
        @keyframes ghostBreathe{
            0%,100%{ transform: scale(1); opacity: .75; }
            50%{ transform: scale(1.03); opacity: 1; }
        }
        .num-main{
            position: relative; z-index: 1;
            font-family: var(--font-head); font-weight: 700;
            font-size: clamp(7rem, 18vw, 13rem);
            line-height: .82; letter-spacing: -.05em;
            background: linear-gradient(160deg, var(--emerald-soft) 0%, var(--emerald-light) 45%, var(--emerald) 100%);
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 8px 24px rgba(31,107,84,.28));
        }
        /* Slow double-ring — "quiet work in progress" */
        .num-orbit{
            position: absolute; top: 50%; left: 50%;
            width: 82%; height: 82%;
            transform: translate(-50%, -50%);
            border: 1px solid rgba(63,168,131,.26);
            border-radius: 50%;
            z-index: 0;
            animation: orbitSpin 55s linear infinite;
        }
        .num-orbit::before{
            content: ''; position: absolute;
            top: -4px; left: 50%; transform: translateX(-50%);
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--emerald-light);
            box-shadow: 0 0 12px rgba(63,168,131,.8);
        }
        .num-orbit::after{
            content: ''; position: absolute;
            inset: -26px;
            border: 1px dashed rgba(212,175,55,.14);
            border-radius: 50%;
            animation: orbitSpin 90s linear infinite reverse;
        }
        @keyframes orbitSpin{
            to{ transform: translate(-50%, -50%) rotate(360deg); }
        }

        /* Wrench badge — "we're working on it" */
        .num-lock{
            position: absolute; z-index: 2;
            bottom: 8%;
            right: 18%;
            width: 44px; height: 44px;
            border-radius: 50%;
            background: var(--emerald);
            border: 2px solid var(--ink);
            display: grid; place-items: center;
            color: var(--cream);
            box-shadow: 0 8px 20px -6px rgba(31,107,84,.7);
            animation: wrenchTurn 4s ease-in-out infinite;
        }
        @keyframes wrenchTurn{
            0%,100%{ transform: rotate(-10deg); }
            50%{ transform: rotate(10deg); }
        }

        /* ---------- COPY ---------- */
        .copy{ position: relative; z-index: 2; }
        .kicker{
            font-family: var(--font-mono); font-size: .68rem;
            letter-spacing: .28em; text-transform: uppercase;
            color: var(--emerald-soft);
            display: inline-flex; align-items: center; gap: 12px;
            margin-bottom: 22px;
        }
        .kicker::before{
            content: ''; width: 28px; height: 1px; background: var(--emerald-light);
        }
        h1{
            font-family: var(--font-head); font-weight: 500;
            font-size: clamp(2.1rem, 4.5vw, 3.2rem);
            line-height: 1.05; letter-spacing: -.03em;
            color: var(--cream); margin: 0 0 20px;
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
            font-size: clamp(.96rem, 1.2vw, 1.06rem);
            line-height: 1.7; color: rgba(247,241,227,.72);
            margin: 0 0 28px; max-width: 48ch;
        }
        .lead strong{ color: var(--cream); font-weight: 700; }

        /* ---------- PROGRESS STATUS ---------- */
        .progress-card{
            background: rgba(31,107,84,.08);
            border: 1px solid var(--line-emerald);
            border-radius: 12px;
            padding: 22px 24px;
            margin-bottom: 24px;
            max-width: 480px;
        }
        .progress-card .pc-head{
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 14px;
        }
        .progress-card .pc-live{
            width: 10px; height: 10px; border-radius: 50%;
            background: var(--emerald-light);
            position: relative;
            flex-shrink: 0;
        }
        .progress-card .pc-live::after{
            content: ''; position: absolute; inset: -4px;
            border-radius: 50%;
            border: 1px solid var(--emerald-light);
            animation: ringExpand 2.2s ease-out infinite;
        }
        @keyframes ringExpand{
            0%{ transform: scale(.8); opacity: .9; }
            100%{ transform: scale(2.4); opacity: 0; }
        }
        .progress-card .pc-label{
            font-family: var(--font-mono); font-size: .62rem;
            letter-spacing: .2em; text-transform: uppercase;
            color: var(--emerald-soft); font-weight: 600;
        }
        .progress-card .pc-status{
            font-size: .92rem; line-height: 1.6;
            color: rgba(247,241,227,.85);
            margin-bottom: 14px;
        }
        .progress-card .pc-status b{
            color: var(--cream); font-weight: 600;
        }
        /* Progress bar */
        .progress-bar{
            height: 4px;
            background: rgba(255,255,255,.06);
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 10px;
        }
        .progress-bar .fill{
            height: 100%;
            width: 65%;
            background: linear-gradient(90deg, var(--emerald), var(--emerald-light));
            border-radius: 4px;
            animation: progressSweep 3s ease-in-out infinite;
        }
        @keyframes progressSweep{
            0%{ width: 55%; }
            50%{ width: 75%; }
            100%{ width: 55%; }
        }
        .progress-card .pc-eta{
            font-family: var(--font-mono); font-size: .64rem;
            letter-spacing: .16em; text-transform: uppercase;
            color: rgba(247,241,227,.5);
            display: flex; justify-content: space-between;
        }
        .progress-card .pc-eta b{
            color: var(--emerald-soft); font-weight: 600;
        }

        /* ---------- QUICK INFO ROW ---------- */
        .info-row{
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 10px; margin-bottom: 24px;
            max-width: 480px;
        }
        @media (max-width: 480px){ .info-row{ grid-template-columns: 1fr; } }
        .info-tile{
            padding: 14px 16px;
            background: rgba(255,255,255,.02);
            border: 1px solid var(--line);
            border-radius: 10px;
        }
        .info-tile .it-label{
            font-family: var(--font-mono); font-size: .56rem;
            letter-spacing: .18em; text-transform: uppercase;
            color: rgba(247,241,227,.42);
            margin-bottom: 4px;
        }
        .info-tile .it-value{
            font-family: var(--font-head); font-weight: 600;
            font-size: 1rem; color: var(--cream);
        }
        .info-tile .it-value em{
            font-style: normal; color: var(--emerald-soft);
            font-family: var(--font-mono); font-size: .82rem;
            font-weight: 500;
        }

        /* ---------- ACTIONS ---------- */
        .actions{
            display: flex; gap: 12px; flex-wrap: wrap;
            margin-bottom: 24px;
        }
        .btn{
            display: inline-flex; align-items: center; gap: 10px;
            padding: 15px 30px;
            border-radius: 999px;
            font-family: var(--font-body); font-weight: 700;
            font-size: .94rem; letter-spacing: .02em;
            text-decoration: none;
            min-height: 50px;
            cursor: pointer; border: none;
            transition: background .3s var(--ease), transform .3s var(--ease), box-shadow .3s var(--ease), color .3s var(--ease), border-color .3s var(--ease);
        }
        .btn-primary{
            background: var(--gold); color: var(--ink);
            box-shadow: 0 12px 32px -12px rgba(212,175,55,.5);
        }
        .btn-primary:hover{
            background: var(--gold-light);
            transform: translateY(-2px);
            box-shadow: 0 18px 40px -14px rgba(212,175,55,.7);
        }
        .btn-secondary{
            background: transparent; color: var(--cream);
            border: 1px solid var(--line-strong);
        }
        .btn-secondary:hover{
            border-color: var(--gold);
            color: var(--gold-light);
            background: rgba(212,175,55,.06);
            transform: translateY(-2px);
        }
        .btn svg{ transition: transform .3s; }
        .btn-primary:hover svg{ transform: rotate(-12deg) scale(1.05); }
        .btn-secondary:hover svg{ transform: translateX(-3px); }

        /* ---------- SUPPORT STRIP ---------- */
        .support{
            display: flex; align-items: center; gap: 12px;
            padding-top: 24px;
            border-top: 1px solid var(--line);
            max-width: 480px;
        }
        .support .icon{
            width: 32px; height: 32px;
            border-radius: 8px;
            background: rgba(212,175,55,.1);
            border: 1px solid var(--line-gold);
            display: grid; place-items: center;
            color: var(--gold-light);
            flex-shrink: 0;
        }
        .support .support-text{
            font-size: .82rem; line-height: 1.5;
            color: rgba(247,241,227,.56);
        }
        .support .support-text a{
            color: var(--gold-light);
            text-decoration: none; font-weight: 600;
            border-bottom: 1px solid rgba(212,175,55,.3);
            transition: border-color .2s, color .2s;
        }
        .support .support-text a:hover{
            color: var(--gold); border-color: var(--gold);
        }

        /* ---------- FOOTER ---------- */
        footer{
            position: relative; z-index: 3;
            padding: 20px clamp(24px, 5vw, 48px);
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
            footer{ justify-content: center; text-align: center; }
        }

        /* ---------- ENTRANCE ---------- */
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
        .copy .progress-card{ animation-delay: .4s; }
        .copy .info-row{ animation-delay: .5s; }
        .copy .actions{ animation-delay: .6s; }
        .copy .support{ animation-delay: .7s; }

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
        <div class="bar-meta">Scheduled Maintenance · We'll Be Right Back</div>
    </header>

    {{-- MAIN --}}
    <main>
        <div class="wrap">

            {{-- 503 numerals --}}
            <div class="num-wrap" aria-hidden="true">
                <div class="num-ghost">503</div>
                <div class="num-orbit"></div>
                <div class="num-main">503</div>
                <div class="num-lock">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                    </svg>
                </div>
            </div>

            {{-- Copy --}}
            <div class="copy">
                <div class="kicker">Scheduled Maintenance · 503</div>
                <h1>We're briefly <span class="accent">at rest.</span></h1>
                <p class="lead">
                    GWISS is undergoing scheduled maintenance to keep our systems secure and reliable.
                    <strong>We'll be back very soon</strong> — usually within the hour.
                </p>

                {{-- Progress card --}}
                <div class="progress-card">
                    <div class="pc-head">
                        <div class="pc-live" aria-hidden="true"></div>
                        <div class="pc-label">Live Status · Maintenance in progress</div>
                    </div>
                    <div class="pc-status">
                        All portals, results, and fee payments will resume as normal once maintenance completes. <b>Thank you for your patience.</b>
                    </div>
                    <div class="progress-bar">
                        <div class="fill"></div>
                    </div>
                    <div class="pc-eta">
                        <span>Estimated return</span>
                        <b>Within 1 hour</b>
                    </div>
                </div>

                {{-- Quick info --}}
                <div class="info-row">
                    <div class="info-tile">
                        <div class="it-label">What's affected</div>
                        <div class="it-value">All <em>portals</em></div>
                    </div>
                    <div class="info-tile">
                        <div class="it-label">Status</div>
                        <div class="it-value">Working <em>now</em></div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="actions">
                    <a href="tel:+2340000000000" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                        Call the School
                    </a>
                    <a href="{{ url('/') }}" class="btn btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12L12 3l9 9"/>
                            <path d="M5 10v10h14V10"/>
                        </svg>
                        Try Homepage
                    </a>
                </div>

                {{-- Support --}}
                <div class="support">
                    <div class="icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    </div>
                    <div class="support-text">
                        Urgent matter? <a href="{{ url('/contact') }}">Email the school office →</a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    {{-- FOOTER --}}
    <footer>
        <span>© {{ date('Y') }} God's Wisdom International Secondary School</span>
        <span class="verse">"He restores my soul."</span>
        <a href="{{ url('/contact') }}">Contact Support →</a>
    </footer>

</body>
</html>