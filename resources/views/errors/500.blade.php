<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 — Server Error · God's Wisdom International Secondary School</title>
    <meta name="description" content="Something has gone wrong on our end. We've been notified and are working on it.">
    <meta name="robots" content="noindex">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           500 — "A moment of stillness."
           De-escalate. Reassure. Guide back.
           ============================================================ */
        :root{
            --ink:#03060F;
            --navy:#0A1F44;
            --navy-deep:#061530;
            --gold:#D4AF37;
            --gold-light:#F0D77A;
            --gold-deep:#8B6B12;
            --crimson:#9B2033;
            --crimson-light:#C7364A;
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

        /* Blueprint grid overlay — subtler than the 404 */
        body::before{
            content: ''; position: fixed; inset: -80px;
            pointer-events: none; z-index: 0;
            background-image:
                linear-gradient(rgba(212,175,55,.022) 1px, transparent 1px),
                linear-gradient(90deg, rgba(212,175,55,.022) 1px, transparent 1px);
            background-size: 80px 80px;
            animation: gridDrift 90s linear infinite;
        }
        @keyframes gridDrift{
            to{ transform: translate(80px, 80px); }
        }

        /* Crimson-tinted ambient glow — signals "warning" subtly */
        body::after{
            content: ''; position: fixed; inset: 0;
            pointer-events: none; z-index: 0;
            background:
                radial-gradient(ellipse at 30% 20%, rgba(155,32,51,.10), transparent 55%),
                radial-gradient(ellipse at 70% 80%, rgba(212,175,55,.05), transparent 55%);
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
            border: 1.5px solid var(--crimson-light);
            display: grid; place-items: center;
            font-family: var(--font-head); font-weight: 700;
            color: #E8B8BE; font-size: .92rem;
            letter-spacing: .02em;
            background: rgba(155,32,51,.14);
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
            color: #E8B8BE;
            display: flex; align-items: center; gap: 10px;
        }
        .bar-meta::before{
            content: ''; width: 6px; height: 6px;
            border-radius: 50%; background: var(--crimson-light);
            box-shadow: 0 0 0 3px rgba(199,54,74,.2);
            animation: alertPulse 1.4s ease-in-out infinite;
        }
        @keyframes alertPulse{
            0%,100%{ box-shadow: 0 0 0 3px rgba(199,54,74,.2); }
            50%{ box-shadow: 0 0 0 7px rgba(199,54,74,.02); }
        }
        @media (max-width: 640px){
            .bar-meta{ display: none; }
        }

        /* ---------- MAIN ---------- */
        main{
            position: relative; z-index: 2;
            flex: 1; display: flex; align-items: center; justify-content: center;
            padding: clamp(48px, 8vw, 96px) clamp(24px, 5vw, 48px);
        }
        .wrap{
            width: 100%; max-width: 880px;
            display: grid;
            grid-template-columns: 1fr;
            gap: clamp(40px, 6vw, 64px);
            align-items: center;
        }
        @media (min-width: 900px){
            .wrap{ grid-template-columns: 0.9fr 1.1fr; }
        }

        /* Left: giant 500 */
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
            -webkit-text-stroke: 1px rgba(155,32,51,.22);
            user-select: none; pointer-events: none;
            z-index: 0;
            animation: ghostBreathe 5s ease-in-out infinite;
        }
        @keyframes ghostBreathe{
            0%,100%{ transform: scale(1); opacity: .8; }
            50%{ transform: scale(1.02); opacity: 1; }
        }
        .num-main{
            position: relative; z-index: 1;
            font-family: var(--font-head); font-weight: 700;
            font-size: clamp(7rem, 18vw, 13rem);
            line-height: .82; letter-spacing: -.05em;
            background: linear-gradient(160deg, #E8B8BE 0%, var(--crimson-light) 45%, var(--crimson) 100%);
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 8px 24px rgba(155,32,51,.2));
        }
        /* Two concentric rings — "server retrying" */
        .num-orbit{
            position: absolute; top: 50%; left: 50%;
            width: 82%; height: 82%;
            transform: translate(-50%, -50%);
            border: 1px solid rgba(199,54,74,.28);
            border-radius: 50%;
            z-index: 0;
            animation: orbitSpin 24s linear infinite;
        }
        .num-orbit::before{
            content: ''; position: absolute;
            top: -4px; left: 50%; transform: translateX(-50%);
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--crimson-light);
            box-shadow: 0 0 12px rgba(199,54,74,.8);
        }
        .num-orbit::after{
            content: ''; position: absolute;
            inset: -22px;
            border: 1px dashed rgba(212,175,55,.14);
            border-radius: 50%;
            animation: orbitSpin 60s linear infinite reverse;
        }
        @keyframes orbitSpin{ to{ transform: translate(-50%, -50%) rotate(360deg); } }

        /* Right: copy + actions */
        .copy{ position: relative; z-index: 2; }
        .kicker{
            font-family: var(--font-mono); font-size: .68rem;
            letter-spacing: .28em; text-transform: uppercase;
            color: #E8B8BE;
            display: inline-flex; align-items: center; gap: 12px;
            margin-bottom: 22px;
        }
        .kicker::before{
            content: ''; width: 28px; height: 1px; background: var(--crimson-light);
        }
        h1{
            font-family: var(--font-head); font-weight: 500;
            font-size: clamp(2.1rem, 4.5vw, 3.2rem);
            line-height: 1.05; letter-spacing: -.03em;
            color: var(--cream);
            margin: 0 0 20px;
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
        .lead strong{ color: var(--cream); font-weight: 600; }

        /* Status box — "we're on it" */
        .status-box{
            display: flex; align-items: flex-start; gap: 14px;
            padding: 18px 20px;
            background: rgba(155,32,51,.08);
            border: 1px solid rgba(199,54,74,.28);
            border-left: 3px solid var(--crimson-light);
            border-radius: 10px;
            margin-bottom: 28px;
            max-width: 460px;
        }
        .status-box .pulse-dot{
            flex: 0 0 auto;
            width: 10px; height: 10px;
            border-radius: 50%;
            background: var(--crimson-light);
            margin-top: 7px;
            position: relative;
        }
        .status-box .pulse-dot::after{
            content: ''; position: absolute; inset: -4px;
            border-radius: 50%;
            border: 1px solid var(--crimson-light);
            animation: ringExpand 2s ease-out infinite;
        }
        @keyframes ringExpand{
            0%{ transform: scale(.8); opacity: .8; }
            100%{ transform: scale(2.2); opacity: 0; }
        }
        .status-box .status-text{
            font-size: .88rem; line-height: 1.6;
            color: rgba(247,241,227,.82);
        }
        .status-box .status-text b{
            display: block;
            font-family: var(--font-mono); font-size: .62rem;
            letter-spacing: .18em; text-transform: uppercase;
            color: #E8B8BE; font-weight: 600;
            margin-bottom: 4px;
        }

        /* Actions */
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
            cursor: pointer;
            border: none;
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
            background: transparent;
            color: var(--cream);
            border: 1px solid var(--line-strong);
        }
        .btn-secondary:hover{
            border-color: var(--gold);
            color: var(--gold-light);
            background: rgba(212,175,55,.06);
            transform: translateY(-2px);
        }

        .btn svg{ transition: transform .3s; }
        .btn-primary:hover svg{ transform: translateX(3px); }
        .btn-secondary:hover svg{ transform: rotate(-90deg); }

        /* Support strip */
        .support{
            display: flex; align-items: center; gap: 12px;
            padding-top: 24px;
            border-top: 1px solid var(--line);
            max-width: 460px;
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
            text-decoration: none;
            font-weight: 600;
            border-bottom: 1px solid rgba(212,175,55,.3);
            transition: border-color .2s, color .2s;
        }
        .support .support-text a:hover{
            color: var(--gold);
            border-color: var(--gold);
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
        .copy .status-box{ animation-delay: .4s; }
        .copy .actions{ animation-delay: .5s; }
        .copy .support{ animation-delay: .6s; }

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
        <div class="bar-meta">Server Notice · Under Investigation</div>
    </header>

    {{-- MAIN --}}
    <main>
        <div class="wrap">

            {{-- 500 numerals --}}
            <div class="num-wrap" aria-hidden="true">
                <div class="num-ghost">500</div>
                <div class="num-orbit"></div>
                <div class="num-main">500</div>
            </div>

            {{-- Copy + actions --}}
            <div class="copy">
                <div class="kicker">Server Error · 500</div>
                <h1>A moment of <span class="accent">stillness.</span></h1>
                <p class="lead">
                    Something has gone wrong on our end. <strong>You did nothing wrong</strong> — this is on us.
                    Our team has been notified and is already on it.
                </p>

                {{-- Status box --}}
                <div class="status-box">
                    <div class="pulse-dot" aria-hidden="true"></div>
                    <div class="status-text">
                        <b>Status Update</b>
                        Our engineers have been alerted automatically. Most issues resolve within a few minutes — please try refreshing shortly.
                    </div>
                </div>

                {{-- Actions --}}
                <div class="actions">
                    <a href="{{ url('/') }}" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12L12 3l9 9"/>
                            <path d="M5 10v10h14V10"/>
                        </svg>
                        Back to Home
                    </a>
                    <button type="button" class="btn btn-secondary" onclick="window.location.reload()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 12a9 9 0 1 1-3-6.7"/>
                            <path d="M21 3v6h-6"/>
                        </svg>
                        Try Again
                    </button>
                </div>

                {{-- Support --}}
                <div class="support">
                    <div class="icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    </div>
                    <div class="support-text">
                        Persistent problem? <a href="{{ url('/contact') }}">Report it to our support team →</a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    {{-- FOOTER --}}
    <footer>
        <span>© {{ date('Y') }} God's Wisdom International Secondary School</span>
        <span class="verse">"Be still, and know."</span>
        <a href="{{ url('/contact') }}">Contact Support →</a>
    </footer>

</body>
</html>