<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>419 — Session Expired · God's Wisdom International Secondary School</title>
    <meta name="description" content="Your session has expired for security. Please refresh and try again — nothing was lost.">
    <meta name="robots" content="noindex">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           419 — "Your session has timed out."
           Amber accent. Nothing was lost. Try again.
           ============================================================ */
        :root{
            --ink:#03060F;
            --navy:#0A1F44;
            --gold:#D4AF37;
            --gold-light:#F0D77A;
            --gold-deep:#8B6B12;
            --amber:#C9881F;
            --amber-light:#F0B845;
            --amber-soft:#F8DBA0;
            --cream:#F7F1E3;
            --slate:#8A97AD;
            --line: rgba(255,255,255,.07);
            --line-strong: rgba(255,255,255,.14);
            --line-gold: rgba(212,175,55,.22);
            --line-amber: rgba(240,184,69,.28);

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

        /* Grid with warm amber tint */
        body::before{
            content: ''; position: fixed; inset: -80px;
            pointer-events: none; z-index: 0;
            background-image:
                linear-gradient(rgba(201,136,31,.024) 1px, transparent 1px),
                linear-gradient(90deg, rgba(201,136,31,.024) 1px, transparent 1px);
            background-size: 80px 80px;
            animation: gridDrift 90s linear infinite;
        }
        @keyframes gridDrift{ to{ transform: translate(80px, 80px); } }

        /* Ambient amber + gold glow */
        body::after{
            content: ''; position: fixed; inset: 0;
            pointer-events: none; z-index: 0;
            background:
                radial-gradient(ellipse at 25% 20%, rgba(201,136,31,.10), transparent 55%),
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
            border: 1.5px solid var(--amber-light);
            display: grid; place-items: center;
            font-family: var(--font-head); font-weight: 700;
            color: var(--amber-soft); font-size: .92rem;
            letter-spacing: .02em;
            background: rgba(201,136,31,.14);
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
            color: var(--amber-soft);
            display: flex; align-items: center; gap: 10px;
        }
        .bar-meta::before{
            content: ''; width: 6px; height: 6px;
            border-radius: 50%; background: var(--amber-light);
            box-shadow: 0 0 0 3px rgba(240,184,69,.22);
            animation: amberPulse 2s ease-in-out infinite;
        }
        @keyframes amberPulse{
            0%,100%{ box-shadow: 0 0 0 3px rgba(240,184,69,.22); }
            50%{ box-shadow: 0 0 0 7px rgba(240,184,69,.02); }
        }
        @media (max-width: 640px){ .bar-meta{ display: none; } }

        /* ---------- MAIN ---------- */
        main{
            position: relative; z-index: 2;
            flex: 1; display: flex; align-items: center; justify-content: center;
            padding: clamp(48px, 8vw, 96px) clamp(24px, 5vw, 48px);
        }
        .wrap{
            width: 100%; max-width: 880px;
            display: grid; grid-template-columns: 1fr;
            gap: clamp(40px, 6vw, 64px); align-items: center;
        }
        @media (min-width: 900px){ .wrap{ grid-template-columns: 0.9fr 1.1fr; } }

        /* ---------- 419 NUMERAL ---------- */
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
            -webkit-text-stroke: 1px rgba(240,184,69,.20);
            user-select: none; pointer-events: none;
            z-index: 0;
            animation: ghostFloat 9s ease-in-out infinite;
        }
        @keyframes ghostFloat{
            0%,100%{ transform: translateY(0); }
            50%{ transform: translateY(-7px); }
        }
        .num-main{
            position: relative; z-index: 1;
            font-family: var(--font-head); font-weight: 700;
            font-size: clamp(7rem, 18vw, 13rem);
            line-height: .82; letter-spacing: -.05em;
            background: linear-gradient(160deg, var(--amber-soft) 0%, var(--amber-light) 45%, var(--amber) 100%);
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 8px 24px rgba(201,136,31,.22));
        }
        /* Hourglass ring — "time has passed" */
        .num-orbit{
            position: absolute; top: 50%; left: 50%;
            width: 82%; height: 82%;
            transform: translate(-50%, -50%);
            border: 1px solid rgba(240,184,69,.28);
            border-radius: 50%;
            z-index: 0;
            animation: orbitSpin 45s linear infinite;
        }
        .num-orbit::before{
            content: ''; position: absolute;
            top: -4px; left: 50%; transform: translateX(-50%);
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--amber-light);
            box-shadow: 0 0 12px rgba(240,184,69,.8);
        }
        .num-orbit::after{
            content: ''; position: absolute;
            inset: -26px;
            border: 1px dashed rgba(212,175,55,.12);
            border-radius: 50%;
            animation: orbitSpin 70s linear infinite reverse;
        }
        @keyframes orbitSpin{
            to{ transform: translate(-50%, -50%) rotate(360deg); }
        }

        /* Hourglass badge on the numeral */
        .num-lock{
            position: absolute; z-index: 2;
            bottom: 8%;
            right: 18%;
            width: 44px; height: 44px;
            border-radius: 50%;
            background: var(--amber);
            border: 2px solid var(--ink);
            display: grid; place-items: center;
            color: var(--ink);
            box-shadow: 0 8px 20px -6px rgba(201,136,31,.6);
            animation: lockBob 3s ease-in-out infinite;
        }
        @keyframes lockBob{
            0%,100%{ transform: translateY(0) rotate(0); }
            50%{ transform: translateY(-4px) rotate(4deg); }
        }

        /* ---------- COPY ---------- */
        .copy{ position: relative; z-index: 2; }
        .kicker{
            font-family: var(--font-mono); font-size: .68rem;
            letter-spacing: .28em; text-transform: uppercase;
            color: var(--amber-soft);
            display: inline-flex; align-items: center; gap: 12px;
            margin-bottom: 22px;
        }
        .kicker::before{
            content: ''; width: 28px; height: 1px; background: var(--amber-light);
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

        /* ---------- NOTHING LOST REASSURANCE BOX ---------- */
        .reassure-box{
            background: rgba(201,136,31,.08);
            border: 1px solid var(--line-amber);
            border-left: 3px solid var(--amber-light);
            border-radius: 10px;
            padding: 20px 22px;
            margin-bottom: 28px;
            max-width: 480px;
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }
        .reassure-box .rb-icon{
            flex: 0 0 auto;
            width: 32px; height: 32px;
            border-radius: 8px;
            background: rgba(240,184,69,.16);
            display: grid; place-items: center;
            color: var(--amber-light);
        }
        .reassure-box .rb-body .rb-title{
            font-family: var(--font-mono); font-size: .62rem;
            letter-spacing: .18em; text-transform: uppercase;
            color: var(--amber-soft); font-weight: 600;
            margin-bottom: 6px;
        }
        .reassure-box .rb-body p{
            font-size: .88rem; line-height: 1.6;
            color: rgba(247,241,227,.82);
            margin: 0;
        }
        .reassure-box .rb-body p b{
            color: var(--cream); font-weight: 600;
        }

        /* ---------- WHY THIS HAPPENS LIST ---------- */
        .why-list{
            margin-bottom: 28px;
            max-width: 480px;
        }
        .why-list .wl-title{
            font-family: var(--font-mono); font-size: .62rem;
            letter-spacing: .18em; text-transform: uppercase;
            color: rgba(247,241,227,.42); font-weight: 600;
            margin-bottom: 10px;
        }
        .why-list ul{
            list-style: none; padding: 0; margin: 0;
            display: flex; flex-direction: column; gap: 8px;
        }
        .why-list li{
            display: flex; align-items: flex-start; gap: 10px;
            font-size: .85rem; line-height: 1.5;
            color: rgba(247,241,227,.7);
        }
        .why-list li::before{
            content: ''; flex: 0 0 auto;
            width: 5px; height: 5px; border-radius: 50%;
            background: var(--amber-light);
            margin-top: 8px;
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
        .btn-primary:hover svg{ transform: rotate(-180deg); }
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
        .copy .reassure-box{ animation-delay: .4s; }
        .copy .why-list{ animation-delay: .5s; }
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
        <div class="bar-meta">Session Expired · Please Refresh</div>
    </header>

    {{-- MAIN --}}
    <main>
        <div class="wrap">

            {{-- 419 numerals --}}
            <div class="num-wrap" aria-hidden="true">
                <div class="num-ghost">419</div>
                <div class="num-orbit"></div>
                <div class="num-main">419</div>
                <div class="num-lock">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2h12"/>
                        <path d="M6 22h12"/>
                        <path d="M6 2v4a4 4 0 0 0 4 4h4a4 4 0 0 0 4-4V2"/>
                        <path d="M6 22v-4a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v4"/>
                    </svg>
                </div>
            </div>

            {{-- Copy --}}
            <div class="copy">
                <div class="kicker">Session Expired · 419</div>
                <h1>Your session has <span class="accent">timed out.</span></h1>
                <p class="lead">
                    For your security, we expire inactive sessions after a period of no activity.
                    <strong>Nothing was lost</strong> — just refresh the page and try again.
                </p>

                {{-- Reassurance box --}}
                <div class="reassure-box">
                    <div class="rb-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 12l2 2 4-4"/>
                            <circle cx="12" cy="12" r="10"/>
                        </svg>
                    </div>
                    <div class="rb-body">
                        <div class="rb-title">Nothing was lost</div>
                        <p>Your form data, saved drafts, and account state are all safe. <b>Going back and submitting again usually works</b> — most browsers preserve the fields.</p>
                    </div>
                </div>

                {{-- Why list --}}
                <div class="why-list">
                    <div class="wl-title">Why does this happen?</div>
                    <ul>
                        <li>You left a form open for a long time without submitting</li>
                        <li>You opened the same form in two tabs at once</li>
                        <li>You logged in from another device</li>
                        <li>Your browser cleared cookies or you're in a private window</li>
                    </ul>
                </div>

                {{-- Actions --}}
                <div class="actions">
                    <button type="button" class="btn btn-primary" onclick="history.length > 1 ? history.back() : window.location.href='{{ url('/') }}'">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 12a9 9 0 1 1-3-6.7"/>
                            <path d="M21 3v6h-6"/>
                        </svg>
                        Go Back & Try Again
                    </button>
                    <a href="{{ url('/') }}" class="btn btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12L12 3l9 9"/>
                            <path d="M5 10v10h14V10"/>
                        </svg>
                        Back to Home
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
                        Still having trouble? <a href="{{ url('/contact') }}">Contact support →</a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    {{-- FOOTER --}}
    <footer>
        <span>© {{ date('Y') }} God's Wisdom International Secondary School</span>
        <span class="verse">"Renew a right spirit within me."</span>
        <a href="{{ url('/contact') }}">Contact Support →</a>
    </footer>

</body>
</html>