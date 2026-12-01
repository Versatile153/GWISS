<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="format-detection" content="telephone=no,address=no,email=no,date=no,url=no">
    <title>Application Received — GWISS</title>
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
    <style>
        /* Client resets — most will strip these, that's why everything is inlined below */
        body { margin: 0; padding: 0; width: 100% !important; }
        table { border-collapse: collapse; }
        img { border: 0; outline: none; text-decoration: none; display: block; }
        a { text-decoration: none; }
        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        @media screen and (max-width: 620px) {
            .gwiss-container { width: 100% !important; padding: 0 !important; }
            .gwiss-hero { padding: 32px 24px !important; }
            .gwiss-body { padding: 32px 24px !important; }
            .gwiss-h1 { font-size: 26px !important; line-height: 1.15 !important; }
            .gwiss-h2 { font-size: 18px !important; }
            .gwiss-ref-value { font-size: 18px !important; letter-spacing: 0.04em !important; }
            .gwiss-step-row td { padding: 14px 16px !important; }
            .gwiss-btn { display: block !important; width: 100% !important; padding: 14px 20px !important; }
            .gwiss-mobile-stack { display: block !important; width: 100% !important; }
            .gwiss-mobile-stack + .gwiss-mobile-stack { margin-top: 8px !important; }
        }

        /* Dark mode — respect user preference, gracefully */
        @media (prefers-color-scheme: dark) {
            .gwiss-outer-bg { background-color: #03060F !important; }
            .gwiss-card { background-color: #0A1F44 !important; }
            .gwiss-body-text { color: #F7F1E3 !important; }
            .gwiss-muted-text { color: #8A97AD !important; }
            .gwiss-ref-card { background-color: #061530 !important; border-color: #C9A227 !important; }
            .gwiss-ref-value { color: #E8C766 !important; }
            .gwiss-step-card { background-color: #0A1F44 !important; border-color: rgba(201,162,39,.25) !important; }
            .gwiss-step-title { color: #F7F1E3 !important; }
            .gwiss-step-desc { color: #8A97AD !important; }
            .gwiss-divider { background-color: rgba(255,255,255,.08) !important; }
            .gwiss-footer { background-color: #03060F !important; color: #8A97AD !important; }
        }
    </style>
</head>
<body class="gwiss-outer-bg" style="margin:0;padding:0;background-color:#F3ECDD;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">

    {{-- Preheader (hidden preview text) --}}
    <div style="display:none;font-size:1px;color:#F3ECDD;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;">
        Your application {{ $application->reference }} has been received. Here's what happens next.
    </div>

    {{-- Outer wrapper --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="gwiss-outer-bg" style="background-color:#F3ECDD;">
        <tr>
            <td align="center" style="padding:32px 16px;">

                {{-- Main container --}}
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" class="gwiss-container" style="width:600px;max-width:600px;">

                    {{-- Top brand bar --}}
                    <tr>
                        <td style="padding:0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="left" style="padding:0 0 20px 0;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td valign="middle" style="padding-right:12px;">
                                                    <div style="width:44px;height:44px;border-radius:50%;background:#0A1F44;border:2px solid #C9A227;text-align:center;line-height:40px;font-family:Georgia,'Times New Roman',serif;font-weight:700;font-size:16px;color:#E8C766;letter-spacing:0.02em;">
                                                        GW
                                                    </div>
                                                </td>
                                                <td valign="middle">
                                                    <div style="font-family:Georgia,'Times New Roman',serif;font-size:17px;font-weight:700;color:#0A1F44;letter-spacing:-0.01em;line-height:1.2;">
                                                        God's Wisdom Int'l
                                                    </div>
                                                    <div style="font-family:'Courier New',Courier,monospace;font-size:10px;letter-spacing:0.22em;text-transform:uppercase;color:#8B6B12;font-weight:600;margin-top:3px;">
                                                        Secondary School · Ozubulu
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td align="right" style="padding:0 0 20px 0;">
                                        <div style="display:inline-block;padding:6px 12px;border-radius:999px;background:#ECFDF5;border:1px solid #A7F3D0;font-family:'Courier New',Courier,monospace;font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:#065F46;font-weight:700;">
                                            ● Submitted
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Main card --}}
                    <tr>
                        <td class="gwiss-card" style="background-color:#FFFFFF;border-radius:16px;overflow:hidden;box-shadow:0 20px 40px -16px rgba(10,31,68,0.25);">

                            {{-- Gold accent strip --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="height:5px;background:linear-gradient(90deg,#E8C766 0%,#C9A227 50%,#8B6B12 100%);font-size:0;line-height:0;">&nbsp;</td>
                                </tr>
                            </table>

                            {{-- Hero --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td class="gwiss-hero" style="padding:48px 48px 32px 48px;background:linear-gradient(180deg,#FBF8F1 0%,#FFFFFF 100%);">

                                        {{-- Seal checkmark --}}
                                        <div style="text-align:center;margin-bottom:24px;">
                                            <div style="display:inline-block;width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#E8C766 0%,#C9A227 100%);text-align:center;line-height:80px;font-size:38px;color:#0A1F44;font-weight:800;box-shadow:0 0 0 8px rgba(201,162,39,0.12),0 16px 32px -10px rgba(201,162,39,0.4);">
                                                ✓
                                            </div>
                                        </div>

                                        <p style="margin:0 0 12px 0;text-align:center;font-family:'Courier New',Courier,monospace;font-size:11px;letter-spacing:0.24em;text-transform:uppercase;color:#1F5F4A;font-weight:700;">
                                            Application Received
                                        </p>

                                        <h1 class="gwiss-h1" style="margin:0 0 16px 0;text-align:center;font-family:Georgia,'Times New Roman',serif;font-size:34px;line-height:1.1;font-weight:700;color:#0A1F44;letter-spacing:-0.02em;">
                                            Thank you, {{ $application->parent_first_name }}.
                                        </h1>

                                        <p class="gwiss-body-text gwiss-muted-text" style="margin:0;text-align:center;font-size:15px;line-height:1.65;color:#4A5568;">
                                            Your application on behalf of <strong style="color:#0A1F44;font-weight:700;">{{ $application->student_full_name }}</strong> has been received and recorded by our admissions team.
                                        </p>

                                    </td>
                                </tr>
                            </table>

                            {{-- Divider --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="padding:0 48px;">
                                        <div class="gwiss-divider" style="height:1px;background:#E5E7EB;font-size:0;line-height:0;">&nbsp;</div>
                                    </td>
                                </tr>
                            </table>

                            {{-- Reference card --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td class="gwiss-body" style="padding:32px 48px;">

                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="gwiss-ref-card" style="background-color:#FBF8F1;border:1px solid rgba(201,162,39,0.3);border-radius:12px;">
                                            <tr>
                                                <td style="padding:24px 20px;text-align:center;">

                                                    <p style="margin:0 0 8px 0;font-family:'Courier New',Courier,monospace;font-size:10px;letter-spacing:0.22em;text-transform:uppercase;color:#8B6B12;font-weight:700;">
                                                        Your Reference Number
                                                    </p>

                                                    <p class="gwiss-ref-value" style="margin:0 0 4px 0;font-family:'Courier New',Courier,monospace;font-size:22px;font-weight:800;color:#0A1F44;letter-spacing:0.05em;word-break:break-all;">
                                                        {{ $application->reference }}
                                                    </p>

                                                    <p style="margin:8px 0 0 0;font-size:12px;color:#8B6B12;font-style:italic;">
                                                        Please save this — you'll need it for all correspondence.
                                                    </p>

                                                </td>
                                            </tr>
                                        </table>

                                    </td>
                                </tr>
                            </table>

                            {{-- Application details --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="padding:0 48px 32px 48px;">

                                        <p style="margin:0 0 14px 0;font-family:'Courier New',Courier,monospace;font-size:11px;letter-spacing:0.18em;text-transform:uppercase;color:#8B6B12;font-weight:700;">
                                            Application Details
                                        </p>

                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #E5E7EB;">

                                            <tr>
                                                <td style="padding:12px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#6B7280;width:45%;">
                                                    Submitted
                                                </td>
                                                <td style="padding:12px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#0A1F44;font-weight:600;text-align:right;">
                                                    {{ $application->created_at->format('j M Y, g:i A') }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="padding:12px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#6B7280;">
                                                    Class Applying For
                                                </td>
                                                <td style="padding:12px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#0A1F44;font-weight:600;text-align:right;">
                                                    {{ strtoupper($application->class_applying) }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="padding:12px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#6B7280;">
                                                    Boarding Preference
                                                </td>
                                                <td style="padding:12px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#0A1F44;font-weight:600;text-align:right;">
                                                    {{ $application->boarding_pref === 'boarding' ? 'Full Boarding' : 'Day Student' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="padding:12px 0;font-size:13px;color:#6B7280;">
                                                    Contact Email
                                                </td>
                                                <td style="padding:12px 0;font-size:13px;color:#0A1F44;font-weight:600;text-align:right;word-break:break-all;">
                                                    {{ $application->parent_email }}
                                                </td>
                                            </tr>

                                        </table>

                                    </td>
                                </tr>
                            </table>

                            {{-- Divider --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="padding:0 48px;">
                                        <div class="gwiss-divider" style="height:1px;background:#E5E7EB;font-size:0;line-height:0;">&nbsp;</div>
                                    </td>
                                </tr>
                            </table>

                            {{-- Next steps --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td class="gwiss-body" style="padding:32px 48px;">

                                        <h2 class="gwiss-h2" style="margin:0 0 20px 0;font-family:Georgia,'Times New Roman',serif;font-size:20px;font-weight:700;color:#0A1F44;letter-spacing:-0.01em;">
                                            What happens next
                                        </h2>

                                        {{-- Step 1 --}}
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="gwiss-step-card" style="background:#FBF8F1;border:1px solid #E5E7EB;border-radius:10px;margin-bottom:10px;">
                                            <tr class="gwiss-step-row">
                                                <td style="padding:16px 20px;width:44px;vertical-align:top;">
                                                    <div style="width:28px;height:28px;border-radius:50%;background:#0A1F44;color:#E8C766;text-align:center;line-height:28px;font-family:'Courier New',Courier,monospace;font-size:12px;font-weight:700;">
                                                        1
                                                    </div>
                                                </td>
                                                <td style="padding:16px 20px 16px 0;vertical-align:top;">
                                                    <p class="gwiss-step-title" style="margin:0 0 4px 0;font-size:14px;font-weight:700;color:#0A1F44;">
                                                        Check your inbox
                                                    </p>
                                                    <p class="gwiss-step-desc" style="margin:0;font-size:13px;color:#6B7280;line-height:1.55;">
                                                        A confirmation of this submission has been sent to <strong style="color:#0A1F44;">{{ $application->parent_email }}</strong>. Save it for your records.
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                        {{-- Step 2 --}}
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="gwiss-step-card" style="background:#FBF8F1;border:1px solid #E5E7EB;border-radius:10px;margin-bottom:10px;">
                                            <tr class="gwiss-step-row">
                                                <td style="padding:16px 20px;width:44px;vertical-align:top;">
                                                    <div style="width:28px;height:28px;border-radius:50%;background:#0A1F44;color:#E8C766;text-align:center;line-height:28px;font-family:'Courier New',Courier,monospace;font-size:12px;font-weight:700;">
                                                        2
                                                    </div>
                                                </td>
                                                <td style="padding:16px 20px 16px 0;vertical-align:top;">
                                                    <p class="gwiss-step-title" style="margin:0 0 4px 0;font-size:14px;font-weight:700;color:#0A1F44;">
                                                        Wait for our call
                                                    </p>
                                                    <p class="gwiss-step-desc" style="margin:0;font-size:13px;color:#6B7280;line-height:1.55;">
                                                        Within <strong style="color:#0A1F44;">48 hours</strong>, an admissions officer will contact you on <strong style="color:#0A1F44;">{{ $application->parent_phone }}</strong> to confirm details.
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                        {{-- Step 3 --}}
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="gwiss-step-card" style="background:#FBF8F1;border:1px solid #E5E7EB;border-radius:10px;margin-bottom:10px;">
                                            <tr class="gwiss-step-row">
                                                <td style="padding:16px 20px;width:44px;vertical-align:top;">
                                                    <div style="width:28px;height:28px;border-radius:50%;background:#0A1F44;color:#E8C766;text-align:center;line-height:28px;font-family:'Courier New',Courier,monospace;font-size:12px;font-weight:700;">
                                                        3
                                                    </div>
                                                </td>
                                                <td style="padding:16px 20px 16px 0;vertical-align:top;">
                                                    <p class="gwiss-step-title" style="margin:0 0 4px 0;font-size:14px;font-weight:700;color:#0A1F44;">
                                                        Entrance exam
                                                    </p>
                                                    <p class="gwiss-step-desc" style="margin:0;font-size:13px;color:#6B7280;line-height:1.55;">
                                                        We'll schedule the entrance exam within <strong style="color:#0A1F44;">5 working days</strong>. Exams are held on scheduled Saturdays at our ICT Centre.
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                        {{-- Step 4 --}}
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="gwiss-step-card" style="background:#FBF8F1;border:1px solid #E5E7EB;border-radius:10px;">
                                            <tr class="gwiss-step-row">
                                                <td style="padding:16px 20px;width:44px;vertical-align:top;">
                                                    <div style="width:28px;height:28px;border-radius:50%;background:#0A1F44;color:#E8C766;text-align:center;line-height:28px;font-family:'Courier New',Courier,monospace;font-size:12px;font-weight:700;">
                                                        4
                                                    </div>
                                                </td>
                                                <td style="padding:16px 20px 16px 0;vertical-align:top;">
                                                    <p class="gwiss-step-title" style="margin:0 0 4px 0;font-size:14px;font-weight:700;color:#0A1F44;">
                                                        Decision &amp; offer
                                                    </p>
                                                    <p class="gwiss-step-desc" style="margin:0;font-size:13px;color:#6B7280;line-height:1.55;">
                                                        Results are sent within <strong style="color:#0A1F44;">5 working days</strong> of the exam. Successful candidates receive a formal offer letter by email.
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                    </td>
                                </tr>
                            </table>

                            {{-- CTA --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="padding:0 48px 40px 48px;text-align:center;">

                                        <a href="{{ route('admissions.success', ['reference' => $application->reference]) }}"
                                           class="gwiss-btn"
                                           style="display:inline-block;padding:15px 36px;background:linear-gradient(135deg,#E8C766 0%,#C9A227 100%);color:#0A1F44;text-decoration:none;border-radius:999px;font-size:14px;font-weight:700;letter-spacing:0.02em;box-shadow:0 12px 28px -10px rgba(201,162,39,0.55);">
                                            View Application Summary →
                                        </a>

                                        <p style="margin:16px 0 0 0;font-size:12px;color:#8B6B12;">
                                            Or copy this link into your browser: <br>
                                            <span style="word-break:break-all;color:#8B6B12;">{{ route('admissions.success', ['reference' => $application->reference]) }}</span>
                                        </p>

                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    {{-- Help strip --}}
                    <tr>
                        <td style="padding:32px 0 0 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="padding:24px;background:#FFFFFF;border:1px solid #E5E7EB;border-radius:12px;text-align:center;">
                                        <p style="margin:0 0 8px 0;font-family:'Courier New',Courier,monospace;font-size:11px;letter-spacing:0.16em;text-transform:uppercase;color:#8B6B12;font-weight:700;">
                                            Questions?
                                        </p>
                                        <p style="margin:0 0 12px 0;font-size:13px;color:#4A5568;line-height:1.6;">
                                            Reply to this email or reach us on <strong style="color:#0A1F44;">+234 000 000 0000</strong>
                                        </p>
                                        <p style="margin:0;font-size:13px;">
                                            <a href="mailto:admissions@gwiss.edu.ng" style="color:#8B6B12;text-decoration:none;font-weight:700;border-bottom:1px solid rgba(139,107,18,0.3);">
                                                admissions@gwiss.edu.ng
                                            </a>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td class="gwiss-footer" style="padding:32px 16px 0 16px;text-align:center;">

                            <p style="margin:0 0 8px 0;font-family:Georgia,'Times New Roman',serif;font-style:italic;font-size:18px;color:#8B6B12;">
                                In God We Trust
                            </p>

                            <p style="margin:0 0 12px 0;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:#8A97AD;font-family:'Courier New',Courier,monospace;font-weight:600;">
                                God's Wisdom International Secondary School
                            </p>

                            <p style="margin:0 0 20px 0;font-size:11px;color:#8A97AD;line-height:1.6;">
                                Ozubulu, Anambra State, Nigeria<br>
                                © {{ date('Y') }} All rights reserved.
                            </p>

                            <p style="margin:0;font-size:11px;color:#9CA3AF;line-height:1.6;">
                                Reference: <strong>{{ $application->reference }}</strong> · If you did not submit this application, please contact the school immediately at <a href="mailto:info@gwiss.edu.ng" style="color:#8B6B12;text-decoration:underline;">info@gwiss.edu.ng</a>.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>