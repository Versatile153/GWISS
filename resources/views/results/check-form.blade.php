{{-- resources/views/results/check-form.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Result Checker | God's Wisdom Int'l Secondary School</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0A1F44;
            --navy-2: #14305F;
            --gold: #D4AF37;
            --gold-soft: rgba(212, 175, 55, .16);
            --ink: #0F172A;
            --muted: #64748B;
            --line: #E2E8F0;
            --surface: #FFFFFF;
            --bg: #F5F7FB;
            --danger: #B42318;
            --danger-bg: #FEF3F2;
            --danger-line: #FDA29B;
            --radius: 14px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { -webkit-text-size-adjust: 100%; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--ink);
            background: var(--bg);
            min-height: 100vh;
            min-height: 100dvh;
            -webkit-font-smoothing: antialiased;
        }

        .shell {
            display: grid;
            grid-template-columns: minmax(0, 5fr) minmax(0, 6fr);
            min-height: 100vh;
            min-height: 100dvh;
        }

        /* ---------- Brand panel ---------- */
        .brand {
            position: relative;
            overflow: hidden;
            color: #fff;
            padding: 56px 56px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background:
                radial-gradient(600px 400px at 90% -10%, rgba(212,175,55,.28), transparent 60%),
                radial-gradient(500px 500px at -10% 110%, rgba(255,255,255,.08), transparent 60%),
                linear-gradient(160deg, var(--navy) 0%, var(--navy-2) 100%);
        }
        .brand::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.07) 1px, transparent 1px);
            background-size: 22px 22px;
            mask-image: linear-gradient(to bottom, transparent, #000 40%, transparent);
            -webkit-mask-image: linear-gradient(to bottom, transparent, #000 40%, transparent);
            pointer-events: none;
        }
        .brand > * { position: relative; z-index: 1; }

        .brand-top { display: flex; align-items: center; gap: 14px; }
        .brand-top img {
            width: 52px; height: 52px;
            border-radius: 14px;
            background: #fff;
            padding: 4px;
            object-fit: contain;
            box-shadow: 0 6px 20px rgba(0,0,0,.25);
        }
        .brand-top span {
            font-weight: 600;
            font-size: .95rem;
            line-height: 1.3;
            color: #DCE4F3;
        }

        .brand-main h1 {
            font-size: clamp(1.9rem, 3vw, 2.7rem);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -.02em;
            margin-bottom: 16px;
        }
        .brand-main h1 em {
            font-style: normal;
            color: var(--gold);
        }
        .brand-main p {
            color: #B9C6DE;
            font-size: 1rem;
            line-height: 1.6;
            max-width: 420px;
        }

        .points { list-style: none; margin-top: 32px; display: grid; gap: 14px; }
        .points li {
            display: flex; align-items: center; gap: 12px;
            font-size: .92rem; color: #DCE4F3;
        }
        .points .dot {
            flex: none;
            width: 32px; height: 32px;
            border-radius: 10px;
            display: grid; place-items: center;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.14);
            color: var(--gold);
        }
        .points svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        .brand-foot { font-size: .78rem; color: #8FA0BF; }

        /* ---------- Form panel ---------- */
        .panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
        }
        .panel-inner { width: 100%; max-width: 420px; }

        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: .75rem; font-weight: 700;
            letter-spacing: .08em; text-transform: uppercase;
            color: var(--navy-2);
            background: var(--gold-soft);
            padding: 6px 12px;
            border-radius: 999px;
            margin-bottom: 18px;
        }
        .eyebrow::before {
            content: ""; width: 6px; height: 6px; border-radius: 50%; background: var(--gold);
        }

        .panel h2 {
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -.02em;
            color: var(--navy);
            margin-bottom: 8px;
        }
        .panel .sub {
            color: var(--muted);
            font-size: .95rem;
            line-height: 1.55;
            margin-bottom: 28px;
        }

        .alert {
            display: flex; gap: 10px; align-items: flex-start;
            background: var(--danger-bg);
            border: 1px solid var(--danger-line);
            color: var(--danger);
            border-radius: 12px;
            padding: 12px 14px;
            font-size: .88rem;
            line-height: 1.45;
            margin-bottom: 20px;
            animation: shake .4s ease;
        }
        .alert svg { flex: none; width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; margin-top: 1px; }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .field label {
            display: block;
            font-size: .85rem; font-weight: 600;
            color: var(--ink);
            margin-bottom: 8px;
        }
        .input-wrap { position: relative; }
        .input-wrap svg {
            position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
            width: 20px; height: 20px;
            fill: none; stroke: #94A3B8; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
            pointer-events: none;
            transition: stroke .2s;
        }
        .input-wrap input {
            width: 100%;
            height: 56px;
            padding: 0 16px 0 48px;
            border: 1.5px solid var(--line);
            border-radius: var(--radius);
            background: var(--surface);
            font: 600 1.05rem/1 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--navy);
            transition: border-color .2s, box-shadow .2s;
        }
        .input-wrap input::placeholder {
            font: 400 .92rem 'Inter', sans-serif;
            letter-spacing: 0;
            text-transform: none;
            color: #A3AEC0;
        }
        .input-wrap input:hover { border-color: #CBD5E1; }
        .input-wrap input:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 4px var(--gold-soft);
        }
        .input-wrap:focus-within svg { stroke: var(--navy); }
        .input-wrap.has-error input { border-color: var(--danger-line); }

        .hint { margin-top: 8px; font-size: .8rem; color: var(--muted); }

        .btn {
            margin-top: 24px;
            width: 100%;
            height: 56px;
            border: 0;
            border-radius: var(--radius);
            background: linear-gradient(180deg, var(--navy-2), var(--navy));
            color: #fff;
            font: 700 1rem 'Inter', sans-serif;
            cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            box-shadow: 0 10px 24px rgba(10,31,68,.22);
            transition: transform .15s, box-shadow .2s, opacity .2s;
        }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 14px 28px rgba(10,31,68,.28); }
        .btn:active { transform: translateY(0); }
        .btn:focus-visible { outline: 3px solid var(--gold); outline-offset: 3px; }
        .btn svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
        .btn[disabled] { opacity: .85; cursor: progress; transform: none; }
        .btn .spinner {
            display: none;
            width: 18px; height: 18px;
            border: 2.5px solid rgba(255,255,255,.35);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }
        .btn.loading .spinner { display: inline-block; }
        .btn.loading .arrow { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .help {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
            font-size: .85rem;
            color: var(--muted);
            line-height: 1.5;
        }
        .help strong { color: var(--navy); }

        /* ---------- Responsive ---------- */
        @media (max-width: 900px) {
            .shell { grid-template-columns: 1fr; }
            .brand { padding: 28px 24px 32px; gap: 20px; }
            .brand-main p, .points, .brand-foot { display: none; }
            .brand-main h1 { font-size: 1.5rem; margin: 0; }
            .panel { align-items: flex-start; padding: 28px 20px 48px; }
            .panel h2 { font-size: 1.5rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body>

<div class="shell">

    {{-- Brand panel --}}
    <aside class="brand">
        <div class="brand-top">
            <img src="https://i.imgur.com/hVYde0j.png" alt="School logo">
            <span>God's Wisdom Int'l<br>Secondary School</span>
        </div>

        <div class="brand-main">
            <h1>Your child's results, <em>one step away.</em></h1>
            <p>Use the student's admission number to view the latest result sheet securely, anytime and from any device.</p>

            <ul class="points">
                <li>
                    <span class="dot"><svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg></span>
                    Private and secure access
                </li>
                <li>
                    <span class="dot"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                    Available 24 hours a day
                </li>
                <li>
                    <span class="dot"><svg viewBox="0 0 24 24"><path d="M6 9V3h12v6"/><rect x="4" y="9" width="16" height="8" rx="2"/><path d="M7 14h10v7H7z"/></svg></span>
                    Print-ready result sheet
                </li>
            </ul>
        </div>

        <div class="brand-foot">&copy; {{ date('Y') }} God's Wisdom Int'l Secondary School</div>
    </aside>

    {{-- Form panel --}}
    <main class="panel">
        <div class="panel-inner">
            <span class="eyebrow">Result Checker Portal</span>
            <h2>Check your result</h2>
            <p class="sub">Enter the student's admission number exactly as it appears on school records.</p>

            <form method="POST" action="{{ route('results.check.submit') }}" id="checkForm" novalidate>
                @csrf

                @if($errors->any())
                    <div class="alert" role="alert">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <div class="field">
                    <label for="admission_number">Admission Number</label>
                    <div class="input-wrap {{ $errors->any() ? 'has-error' : '' }}">
                        <input
                            type="text"
                            id="admission_number"
                            name="admission_number"
                            value="{{ old('admission_number') }}"
                            placeholder="e.g. GWISS/26/0011"
                            required
                            autofocus
                            autocomplete="off"
                            autocapitalize="characters"
                            spellcheck="false"
                            maxlength="40">
                        <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.6-1.6 1.8-2.5 3-2.5s2.4.9 3 2.5M15 10h3M15 14h3"/></svg>
                    </div>
                    <p class="hint">Slashes and dashes are optional, e.g. GWISS/26/0011.</p>
                </div>

                <button type="submit" class="btn" id="submitBtn">
                    <span class="spinner" aria-hidden="true"></span>
                    <span class="label">View Result</span>
                    <svg class="arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </form>

            <p class="help">
                <strong>Need help?</strong> If your admission number is not recognised, please contact the school office.
            </p>
        </div>
    </main>

</div>

<script>
    (function () {
        var form  = document.getElementById('checkForm');
        var btn   = document.getElementById('submitBtn');
        var input = document.getElementById('admission_number');

        // Strip stray spaces as the user types.
        input.addEventListener('input', function () {
            var pos = input.selectionStart;
            var cleaned = input.value.replace(/\s+/g, '');
            if (cleaned !== input.value) {
                input.value = cleaned;
                input.setSelectionRange(pos - 1, pos - 1);
            }
        });

        // Loading state + double-submit guard.
        form.addEventListener('submit', function (e) {
            if (!input.value.trim()) {
                e.preventDefault();
                input.focus();
                return;
            }
            btn.disabled = true;
            btn.classList.add('loading');
            btn.querySelector('.label').textContent = 'Checking...';
        });

        // Restore the button if the user comes back via the browser back button.
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) {
                btn.disabled = false;
                btn.classList.remove('loading');
                btn.querySelector('.label').textContent = 'View Result';
            }
        });
    })();
</script>

</body>
</html>