<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Academic Report - {{ $parent->full_name }}</title>
    <style>
        @page { size: A4; margin: 20mm 15mm; }
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            font-size: 13px; 
            line-height: 1.6; 
            color: #333; 
            background: #f4f6f8;
            margin: 0;
            padding: 20px;
        }

        /* Center the letter on the page */
        .letter-container {
            max-width: 800px; /* A4 width */
            margin: 0 auto;
            background: #fff;
            padding: 40px 50px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-radius: 8px;
        }
        
        /* Letterhead */
        .letterhead { display: flex; align-items: center; border-bottom: 2px solid #0a1f44; padding-bottom: 15px; margin-bottom: 25px; }
        .letterhead .logo { width: 70px; height: 70px; object-fit: contain; margin-right: 20px; }
        .letterhead .school-info { flex: 1; }
        .letterhead .school-info h1 { margin: 0; font-size: 22px; color: #0a1f44; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 700; }
        .letterhead .school-info p { margin: 4px 0 0; font-size: 11px; color: #555; }
        
        /* Meta Data */
        .meta { display: flex; justify-content: space-between; margin-bottom: 30px; font-size: 12px; }
        .meta .address { line-height: 1.5; }
        .meta .date { text-align: right; }
        
        /* Letter Body */
        .salutation { margin-bottom: 15px; }
        .intro { margin-bottom: 25px; text-align: justify; }
        
        /* Student Report Box */
        .student-box { margin-bottom: 40px; page-break-inside: avoid; background: #f8fafc; border: 1px solid #e2e8f0; padding: 20px; border-radius: 8px; }
        .student-title { font-size: 16px; font-weight: bold; color: #0a1f44; margin-bottom: 15px; border-bottom: 1px solid #cbd5e1; padding-bottom: 8px; display: flex; justify-content: space-between; }
        
        /* Summary Cards */
        .summary-grid { display: flex; gap: 12px; margin-bottom: 20px; }
        .summary-card { flex: 1; background: #fff; border: 1px solid #e2e8f0; padding: 12px; text-align: center; border-radius: 6px; }
        .summary-card span { display: block; font-size: 10px; color: #64748b; text-transform: uppercase; font-weight: 600; margin-bottom: 4px; }
        .summary-card b { display: block; font-size: 18px; color: #0a1f44; }
        
        /* Tables */
        .report-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 12px; background: #fff; }
        .report-table th, .report-table td { border: 1px solid #ddd; padding: 10px 12px; text-align: left; }
        .report-table th { background: #0a1f44; color: #fff; font-weight: 600; }
        .report-table td.numeric { text-align: center; }
        
        /* Footer */
        .closing { margin-top: 30px; margin-bottom: 40px; }
        .signature { margin-top: 40px; }
        .signature .line { width: 180px; border-bottom: 1px solid #000; margin-bottom: 5px; }
        .signature strong { display: block; font-size: 13px; }
        .signature span { font-size: 11px; color: #555; }
        
        /* Actions (Hidden on Print) */
        .actions { text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px dashed #ccc; }
        .btn { padding: 10px 24px; background: #0a1f44; color: #fff; text-decoration: none; border-radius: 6px; font-size: 14px; cursor: pointer; border: none; font-weight: 600; }
        
        @media print {
            body { background: #fff; padding: 0; }
            .letter-container { box-shadow: none; padding: 0; max-width: 100%; margin: 0; }
            .actions { display: none; }
            .student-box { page-break-after: always; page-break-inside: avoid; }
            .student-box:last-child { page-break-after: auto; }
        }
    </style>
</head>
<body>

    <div class="letter-container">

        {{-- Letterhead --}}
        <div class="letterhead">
            <img src="https://i.imgur.com/hVYde0j.png" alt="School Logo" class="logo">
            <div class="school-info">
                <h1>God's Wisdom International Secondary School</h1>
                <p>Behind UNIZIK Teaching Hospital, Ozubulu, Anambra State</p>
                <p>Email: info@gwiss.edu.ng | Phone: +234 000 000 0000</p>
            </div>
        </div>

        {{-- Date and Address --}}
        <div class="meta">
            <div class="address">
                <strong>To:</strong><br>
                {{ $parent->full_name }}<br>
                {{ $parent->address ?? 'Address not provided' }}<br>
                {{ $parent->phone ?? 'Phone not provided' }}
            </div>
            <div class="date">
                <strong>Date:</strong> {{ now()->format('jS F, Y') }}
            </div>
        </div>

        {{-- Salutation --}}
        <div class="salutation">
            Dear {{ $parent->first_name }},
        </div>

        <div class="intro">
            We hope this letter finds you well. Please find below the academic and behavioral summary for your child(ren) enrolled at God's Wisdom International Secondary School for the current term.
        </div>

        {{-- Loop through students --}}
        @forelse($studentData as $data)
            @php
                $s = $data['student'];
                $r = $data['result'];
            @endphp
            <div class="student-box">
                
                {{-- Student Title --}}
                <div class="student-title">
                    <span>Student: {{ $s->user->name ?? 'Unknown' }} ({{ $s->class_level ?? 'No Class' }})</span>
                    @if($r)
                        <span style="font-size: 13px; font-weight: normal; color: #555;">
                            {{ $r->term }} Term, {{ $r->session }} Session
                        </span>
                    @endif
                </div>

                {{-- Summary Boxes --}}
                <div class="summary-grid">
                    <div class="summary-card">
                        <span>Overall Average</span>
                        <b>{{ $r ? number_format($r->avg_score, 1) . '%' : 'N/A' }}</b>
                    </div>
                    <div class="summary-card">
                        <span>Attendance Rate</span>
                        <b>{{ $data['attendance']['rate'] }}%</b>
                    </div>
                    <div class="summary-card">
                        <span>Pending Assignments</span>
                        <b>{{ $data['assignments']['pending'] }}</b>
                    </div>
                </div>

                {{-- Academic Results Table --}}
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Total Marks Obtained</th>
                            <th>Total Obtainable</th>
                            <th>Term Average</th>
                            <th>Class Teacher's Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($r)
                            <tr>
                                <td class="numeric">{{ $r->total_marks }}</td>
                                <td class="numeric">{{ $r->total_obtainable }}</td>
                                <td class="numeric">{{ number_format($r->avg_score, 1) }}%</td>
                                <td>{{ $r->teacher_comment ?? 'No remark provided.' }}</td>
                            </tr>
                        @else
                            <tr>
                                <td colspan="4" style="text-align: center; color: #666; font-style: italic;">
                                    No result sheets have been published for this student yet.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                {{-- Attendance Breakdown Table --}}
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Total School Days</th>
                            <th>Days Present</th>
                            <th>Days Absent</th>
                            <th>Attendance Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="numeric">{{ $data['attendance']['total'] }}</td>
                            <td class="numeric">{{ $data['attendance']['present'] }}</td>
                            <td class="numeric">{{ $data['attendance']['total'] - $data['attendance']['present'] }}</td>
                            <td>
                                @if($data['attendance']['rate'] >= 90)
                                    <span style="color: #065f46; font-weight: bold;">Excellent</span>
                                @elseif($data['attendance']['rate'] >= 75)
                                    <span style="color: #92400e; font-weight: bold;">Good</span>
                                @else
                                    <span style="color: #991b1b; font-weight: bold;">Needs Attention</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @empty
            <p style="color: #666; font-style: italic;">No students are currently linked to this parent account.</p>
        @endforelse

        {{-- Closing --}}
        <div class="closing">
            <p>We encourage you to log in to the school portal for more detailed information. If you have any questions or wish to schedule a meeting with the teachers, please contact the school office.</p>
            <p>Thank you for your continued support.</p>
        </div>

        {{-- Signature --}}
        <div class="signature">
            <div class="line"></div>
            <strong>School Administration</strong>
            <span>God's Wisdom Int'l Sec. School</span>
        </div>

        {{-- Action Buttons --}}
        <div class="actions">
            <button onclick="window.print()" class="btn">🖨 Print Letter</button>
        </div>

    </div>

</body>
</html>