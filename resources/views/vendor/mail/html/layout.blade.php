<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="color-scheme" content="light">
  <meta name="supported-color-schemes" content="light">
  <title>{{ $subject ?? config('app.name') }}</title>
  <style>
    /* ---------- Reset ---------- */
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
    body { margin: 0; padding: 0; width: 100% !important; height: 100% !important; background: #F3ECDD; }

    /* ---------- Typography ---------- */
    body, .email-body {
      font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
      font-size: 15px; line-height: 1.6; color: #1C1C1E;
    }

    /* ---------- Wrapper ---------- */
    .email-wrapper { width: 100%; background: #F3ECDD; padding: 32px 0; }
    .email-container {
      max-width: 600px; margin: 0 auto; background: #ffffff;
      border-radius: 16px; overflow: hidden;
      box-shadow: 0 8px 32px -12px rgba(10,31,68,.25);
    }

    /* ---------- Header ---------- */
    .email-header {
      background: linear-gradient(135deg, #0A1F44 0%, #1a3a6b 100%);
      padding: 28px 40px; text-align: center;
    }
    .email-header .brand {
      font-family: Georgia, 'Times New Roman', serif;
      font-size: 26px; font-weight: 800; color: #E8C766;
      letter-spacing: 2px; text-decoration: none;
    }
    .email-header .tagline {
      display: block; margin-top: 4px;
      font-size: 11px; letter-spacing: 2px; text-transform: uppercase;
      color: rgba(255,255,255,.6);
    }

    /* ---------- Body ---------- */
    .email-body { padding: 36px 40px; }
    .email-body h1 {
      font-family: Georgia, 'Times New Roman', serif;
      font-size: 24px; font-weight: 800; color: #0A1F44;
      margin: 0 0 16px; line-height: 1.25;
    }
    .email-body h2 {
      font-size: 18px; font-weight: 700; color: #0A1F44;
      margin: 28px 0 12px;
    }
    .email-body p { margin: 0 0 16px; color: #4A5568; }
    .email-body a { color: #8B6B12; font-weight: 600; text-decoration: underline; }
    .email-body strong { color: #1C1C1E; }

    /* ---------- Divider ---------- */
    .email-body hr {
      border: 0; border-top: 1px solid rgba(10,31,68,.08);
      margin: 28px 0;
    }

    /* ---------- Callout / Info box ---------- */
    .callout {
      background: #F3ECDD; border-left: 4px solid #C9A227;
      border-radius: 8px; padding: 14px 18px; margin: 20px 0;
      font-size: 14px; color: #4A5568;
    }
    .callout strong { color: #0A1F44; }

    /* ---------- Button ---------- */
    .btn-wrap { text-align: center; margin: 28px 0; }
    .btn {
      display: inline-block; padding: 14px 34px;
      background: linear-gradient(135deg, #E8C766 0%, #C9A227 100%);
      color: #0A1F44 !important; font-weight: 800; font-size: 15px;
      text-decoration: none !important; border-radius: 999px;
      letter-spacing: .02em;
    }

    /* ---------- Table ---------- */
    .data-table { width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px; }
    .data-table th, .data-table td {
      padding: 10px 14px; text-align: left;
      border-bottom: 1px solid #eef0f4;
    }
    .data-table th { background: #F3ECDD; color: #0A1F44; font-weight: 700; }
    .data-table td { color: #4A5568; }

    /* ---------- Footer ---------- */
    .email-footer {
      background: #F9F6EF; padding: 24px 40px; text-align: center;
      border-top: 1px solid rgba(10,31,68,.06);
    }
    .email-footer p { margin: 4px 0; font-size: 12px; color: #8A94A6; }
    .email-footer a { color: #8B6B12; font-weight: 600; text-decoration: none; }
    .email-footer .social a { margin: 0 6px; }

    /* ---------- Responsive ---------- */
    @media only screen and (max-width: 620px) {
      .email-wrapper { padding: 0 !important; }
      .email-container { border-radius: 0 !important; }
      .email-header { padding: 22px 24px !important; }
      .email-body { padding: 28px 22px !important; }
      .email-footer { padding: 20px 22px !important; }
      .email-body h1 { font-size: 21px !important; }
    }
  </style>
</head>
<body>
  <div class="email-wrapper">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
      <tr>
        <td align="center">
          <div class="email-container">

            {{-- ===== HEADER ===== --}}
            <div class="email-header">
              <a href="{{ config('app.url') }}" class="brand">GWISS</a>
              <span class="tagline">Great Word International Schools</span>
            </div>

            {{-- ===== BODY ===== --}}
            <div class="email-body">
              {{-- Optional greeting --}}
              @isset($greeting)
                <h1>{{ $greeting }}</h1>
              @endisset

              {{-- Main content slot --}}
              {{ $slot }}

              {{-- Optional action button --}}
              @isset($actionText)
                <div class="btn-wrap">
                  <a href="{{ $actionUrl ?? config('app.url') }}" class="btn">{{ $actionText }}</a>
                </div>
              @endisset

              {{-- Optional signature --}}
              <p style="margin-top:28px;">
                Warm regards,<br>
                <strong>The GWISS Team</strong>
              </p>
            </div>

            {{-- ===== FOOTER ===== --}}
            <div class="email-footer">
              <p><strong>Great Word International Schools</strong></p>
              <p>123 Education Way, Lagos, Nigeria</p>
              <p>
                <a href="{{ config('app.url') }}">Visit Portal</a> &nbsp;•&nbsp;
                <a href="{{ url('/legal?tab=terms') }}">Terms</a> &nbsp;•&nbsp;
                <a href="{{ url('/legal?tab=privacy') }}">Privacy</a>
              </p>
              <p style="margin-top:10px;">© {{ date('Y') }} GWISS. All rights reserved.</p>
              <p>You're receiving this email because you registered on the GWISS Portal.</p>
            </div>

          </div>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>