<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Result Card — {{ $card->serial }}</title>
    <style>
        @page { size: A5 portrait; margin: 8mm; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 40px 16px;
            color: #0a1f44;
        }

        .card {
            max-width: 400px;
            margin: 0 auto;
            background: #fff;
            border: 2px dashed #0a1f44;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(10,31,68,.1);
        }

        .hdr {
            background: #0a1f44;
            color: #fff;
            padding: 16px;
            text-align: center;
            border-bottom: 4px solid #c9a227;
        }
        .hdr b {
            display: block;
            font-size: 13px;
            letter-spacing: .02em;
            font-weight: 700;
        }
        .hdr small {
            display: block;
            font-size: 10px;
            color: #c5d0e4;
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: .1em;
        }

        .body { padding: 16px 20px 20px; }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 12px;
            padding: 6px 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        .row:last-of-type { border-bottom: none; }
        .row span:first-child { color: #64748b; font-weight: 500; }
        .row span:last-child { font-weight: 600; text-align: right; }

        .serial {
            font-family: 'Courier New', monospace;
            font-weight: 700;
            letter-spacing: .04em;
        }

        .pin-label {
            text-align: center;
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .15em;
            font-weight: 700;
            margin: 16px 0 6px;
        }
        .pin {
            font-family: 'Courier New', monospace;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: .15em;
            text-align: center;
            padding: 14px 8px;
            background: linear-gradient(135deg, #f8fafc, #eef2f7);
            border: 2px solid #c9a227;
            border-radius: 8px;
            color: #0a1f44;
            word-break: break-all;
        }
        .pin-blank {
            background: repeating-linear-gradient(45deg, #cbd5e1, #cbd5e1 4px, #e2e8f0 4px, #e2e8f0 8px);
            color: transparent;
            user-select: none;
        }

        .foot {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
            font-size: 10px;
            color: #64748b;
            text-align: center;
            line-height: 1.5;
        }
        .foot strong { color: #0a1f44; }
        .foot code {
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            color: #0a1f44;
            font-size: 11px;
        }

        .actions {
            text-align: center;
            margin-top: 24px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 22px;
            border: 0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-print { background: #0a1f44; color: #fff; }
        .btn-print:hover { background: #14305f; }
        .btn-back { background: #fff; color: #0a1f44; border: 1px solid #cbd5e1; }
        .btn-back:hover { background: #f8fafc; }

        .warning {
            max-width: 400px;
            margin: 0 auto 16px;
            padding: 10px 14px;
            border-radius: 8px;
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 12px;
            text-align: center;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .card { box-shadow: none; border-radius: 0; }
            .actions, .warning { display: none; }
        }
    </style>
</head>
<body>

    @if(! $plain)
        <div class="warning">
            🔒 The PIN cannot be shown again — it was only visible right after generation.
            Use the "Generate" button on the student's row to issue a new card (this will invalidate the current PIN).
        </div>
    @endif

    <div class="card">
        <div class="hdr">
            <b>GOD'S WISDOM INT'L SECONDARY SCHOOL</b>
            <small>Result Checker Scratch Card</small>
        </div>

        <div class="body">
            <div class="row">
                <span>Student</span>
                <span>{{ $card->student?->name ?? '—' }}</span>
            </div>
            <div class="row">
                <span>Class</span>
                <span>{{ $card->student?->studentRecord?->class_level ?? '—' }}</span>
            </div>
            <div class="row">
                <span>Term</span>
                <span>{{ $card->sheet?->term ?? '—' }}</span>
            </div>
            <div class="row">
                <span>Session</span>
                <span>{{ $card->sheet?->session ?? '—' }}</span>
            </div>
            <div class="row">
                <span>Serial</span>
                <span class="serial">{{ $card->serial }}</span>
            </div>

            <div class="pin-label">Scratch PIN</div>
            <div class="pin {{ $plain ? '' : 'pin-blank' }}">
                {{ $plain ?? 'XXXX-XXXX-XXXX' }}
            </div>

            <div class="row" style="margin-top: 14px;">
                <span>Valid for</span>
                <span>{{ $card->max_uses }} views</span>
            </div>
            <div class="row">
                <span>Used</span>
                <span>{{ $card->used_count }} / {{ $card->max_uses }}</span>
            </div>

            <div class="foot">
                Visit <strong>{{ url('/check-result') }}</strong><br>
                Enter: serial + PIN + student name<br>
                <span style="color:#94a3b8; margin-top:4px; display:inline-block;">
                    Not valid without the school stamp
                </span>
            </div>
        </div>
    </div>

    <div class="actions">
        <button type="button" onclick="window.print()" class="btn btn-print">
            🖨 Print Card
        </button>
        <a href="{{ route('portal.admin.results.cards') }}" class="btn btn-back">
            Back to cards
        </a>
    </div>

</body>
</html>