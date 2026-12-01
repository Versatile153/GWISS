<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Result Card — {{ $card->serial }}</title>
<style>
    @page { size: A4; margin: 10mm; }
    body { font-family: system-ui, sans-serif; margin: 0; }
    .card { width: 85mm; border: 2px dashed #0a1f44; border-radius: 10px; padding: 14px 16px; margin: 0 auto; }
    .hdr { text-align: center; border-bottom: 1px solid #cbd5e1; padding-bottom: 8px; margin-bottom: 10px; }
    .hdr b { display: block; color: #0a1f44; font-size: 13px; }
    .hdr small { color: #64748b; font-size: 10px; }
    .row { display: flex; justify-content: space-between; font-size: 11px; margin: 4px 0; }
    .row span:first-child { color: #64748b; }
    .serial { font-family: monospace; font-weight: 700; letter-spacing: .04em; }
    .pin { font-family: monospace; font-size: 18px; font-weight: 700; letter-spacing: .12em; color: #0a1f44; text-align: center; padding: 8px; background: #f8fafc; border-radius: 6px; margin: 8px 0; }
    .scratch { background: repeating-linear-gradient(45deg, #cbd5e1, #cbd5e1 4px, #e2e8f0 4px, #e2e8f0 8px); color: transparent; user-select: none; }
    .foot { font-size: 9px; color: #64748b; text-align: center; margin-top: 8px; }
</style></head>
<body>
    <div class="card">
        <div class="hdr">
            <b>GOD'S WISDOM INT'L SEC. SCHOOL</b>
            <small>Result Checker Scratch Card</small>
        </div>
        <div class="row"><span>Student</span><span>{{ $card->student->name }}</span></div>
        <div class="row"><span>Term</span><span>{{ $card->sheet->term }} · {{ $card->sheet->session }}</span></div>
        <div class="row"><span>Serial</span><span class="serial">{{ $card->serial }}</span></div>

        @if($plain)
            <div class="pin">{{ $plain }}</div>
        @else
            <div class="pin scratch">XXXX-XXXX-XXXX</div>
        @endif

        <div class="row"><span>Valid for</span><span>5 views</span></div>
        <div class="foot">
            Visit {{ url('/check-result') }}<br>
            Enter serial + PIN + student name
        </div>
    </div>
</body></html>