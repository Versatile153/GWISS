{{-- resources/views/results/check-form.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Result Checker — God's Wisdom Int'l</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0A1F44;
            --navy-light: #14305F;
            --gold: #D4AF37;
            --gold-hover: #B8892B;
            --bg: #E9EDF4;
            --card-bg: #ffffff;
            --text-main: #172033;
            --text-muted: #5B667A;
            --border: #E3E7EF;
            --error-bg: #FBE8E5;
            --error-text: #BF3B2E;
        }
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: 'Inter', system-ui, sans-serif; 
            background: var(--bg); 
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Branding */
        .page-header {
            background: var(--navy);
            color: #fff;
            text-align: center;
            padding: 24px 16px;
            border-bottom: 4px solid var(--gold);
        }
        .page-header img {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #fff;
            padding: 3px;
            object-fit: contain;
            margin-bottom: 12px;
        }
        .page-header h1 {
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            margin-bottom: 4px;
        }
        .page-header p {
            color: #C5D0E4;
            font-size: 0.9rem;
        }

        /* Main Container */
        .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        /* The Checker Box */
        .checker-box {
            background: var(--card-bg);
            width: 100%;
            max-width: 480px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(10,31,68,.08);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .box-header {
            padding: 24px 28px 16px;
            border-bottom: 1px solid var(--border);
            text-align: center;
        }
        .box-header h2 {
            font-size: 1.2rem;
            color: var(--navy);
            font-weight: 700;
        }
        .box-header p {
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-top: 6px;
            line-height: 1.4;
        }

        .box-body {
            padding: 24px 28px 32px;
        }

        /* Error Alert */
        .alert-error {
            background: var(--error-bg);
            border: 1px solid #fca5a5;
            color: var(--error-text);
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.4;
        }

        /* Form Fields */
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 8px;
        }
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            font-family: monospace;
            color: var(--navy);
            background: #f8fafc;
            transition: all 0.2s;
        }
        .form-group input::placeholder {
            font-family: 'Inter', sans-serif;
            color: #94a3b8;
            font-size: 0.9rem;
            font-weight: 400;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--gold);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(212,175,55,.15);
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 14px;
            border: 0;
            border-radius: 8px;
            background: var(--navy);
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }
        .btn-submit:hover {
            background: var(--navy-light);
        }
        .btn-submit svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
        }

        /* Footer Text */
        .box-footer {
            background: #f8fafc;
            padding: 16px 28px;
            border-top: 1px solid var(--border);
            font-size: 0.78rem;
            color: var(--text-muted);
            text-align: center;
            line-height: 1.5;
        }
        .box-footer strong {
            color: var(--error-text);
        }
    </style>
</head>
<body>

    <!-- School Branding Header -->
    <header class="page-header">
        <img src="https://i.imgur.com/hVYde0j.png" alt="School Logo">
        <h1>God's Wisdom Int'l Secondary School</h1>
        <p>Online Result Checker Portal</p>
    </header>

    <!-- Main Checker Area -->
    <main class="main-content">
        <div class="checker-box">
            <div class="box-header">
                <h2>Enter Scratch Card Details</h2>
                <p>Type the Serial Number and PIN from your card exactly as shown. Cards are valid for 5 views.</p>
            </div>

            <div class="box-body">
                <form method="POST" action="{{ route('results.check.submit') }}">
                    @csrf

                    @if($errors->any())
                        <div class="alert-error">
                            <svg style="width:18px;height:18px;flex-shrink:0;fill:none;stroke:currentColor;stroke-width:2;" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            <div>{{ $errors->first() }}</div>
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="serial">Card Serial Number</label>
                        <input type="text" id="serial" name="serial" value="{{ old('serial') }}" placeholder="e.g. GWISS-2026-000123" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="pin">Scratch Card PIN</label>
                        <input type="text" id="pin" name="pin" placeholder="e.g. K7PQ-M2XR-9TZA" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="student">Student Surname or Admission Number</label>
                        <input type="text" id="student" name="student" value="{{ old('student') }}" placeholder="e.g. Celestine or GWISS/2026/0112" required autocomplete="off">
                    </div>

                    <button type="submit" class="btn-submit">
                        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        View Result
                    </button>
                </form>
            </div>

            <div class="box-footer">
                <strong>Note:</strong> Lost your card? Contact the school office. Cards cannot be recovered once the 5 views are exhausted.
            </div>
        </div>
    </main>

</body>
</html>