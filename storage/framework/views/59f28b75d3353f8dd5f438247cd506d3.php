<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Report Card</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        :root {
            --primary-blue: #1E40AF;
            --primary-brown: #BD5B1F;
            --white: #FFFFFF;
            --dark-grey: #1F2937;
            --light-grey: #EDF2F7;
            --shadow: rgba(0, 0, 0, 0.12);
            --font-family: 'Inter', sans-serif;
            --transition: all 0.3s ease;
        }

        body {
            font-family: var(--font-family);
            background: linear-gradient(to bottom, #F7FAFC, #E2E8F0);
            padding: 2rem;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .report-card {
            max-width: 1400px;
            width: 100%;
            background: linear-gradient(to bottom right, var(--white), #F7FAFC);
            border-radius: 20px;
            box-shadow: 0 10px 30px var(--shadow);
            padding: 2.5rem;
            position: relative;
            border: 2px solid var(--primary-brown);
            transition: transform 0.3s ease;
        }

        .report-card:hover {
            transform: translateY(-10px);
        }

        .report-card > * {
            position: relative;
            z-index: 1;
        }

        .header {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            padding: 2rem;
            border-bottom: 2px solid var(--primary-brown);
            margin-bottom: 2rem;
        }

        .header .logo-section {
            text-align: left;
            justify-self: start;
        }

        .header .school-info {
            text-align: center;
        }

        .header .passport-section {
            text-align: right;
            justify-self: end;
        }

        .header img.logo {
            max-height: 100px;
            margin-bottom: 1rem;
        }

        .header img.passport {
            width: 120px;
            height: 120px;
            border-radius: 16px;
            border: 3px solid var(--primary-brown);
            margin-bottom: 1rem;
        }

        .header h2 {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--primary-blue);
            margin: 0.75rem 0;
        }

        .header p {
            font-size: 1rem;
            color: var(--dark-grey);
            margin: 0.4rem 0;
            font-weight: 500;
        }

        .info-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
            padding: 2rem;
            border-left: 4px solid var(--primary-brown);
            margin-bottom: 2rem;
            background: var(--light-grey);
            border-radius: 10px;
        }

        .info-section p {
            font-size: 1rem;
            margin: 0.6rem 0;
            color: var(--dark-grey);
            font-weight: 500;
        }

        .info-section strong {
            color: var(--primary-brown);
            font-weight: 700;
        }

        .table-section {
            margin-bottom: 2rem;
        }

        .table-section h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 1rem;
            border-bottom: 2px solid var(--primary-brown);
            padding-bottom: 0.75rem;
        }

        .table-container {
            width: 100%;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid var(--light-grey);
            border-radius: 12px;
            overflow: hidden;
        }

        .table th, .table td {
            border: 1px solid var(--light-grey);
            padding: 1rem;
            text-align: center;
            font-size: 0.85rem;
            max-width: 160px;
            overflow: hidden;
            transition: background 0.2s ease;
        }

        .table th {
            background: var(--primary-brown);
            color: var(--white);
            font-weight: 700;
            text-transform: uppercase;
            border-bottom: 2px solid var(--primary-brown);
            white-space: normal;
            line-height: 1.2;
        }

        .table td {
            background: var(--white);
            color: var(--dark-grey);
            white-space: nowrap;
        }

        .table tr:hover td {
            background: var(--light-grey);
            transform: scale(1.02);
        }

        .key-section, .comment-section {
            padding: 2rem;
            border-left: 4px solid var(--primary-brown);
            margin-bottom: 2rem;
            background: var(--light-grey);
            border-radius: 10px;
        }

        .key-section p, .comment-section p {
            font-size: 1rem;
            margin: 0.6rem 0;
            color: var(--dark-grey);
            font-weight: 500;
        }

        .dotted-line {
            border-bottom: 1.5px dashed var(--primary-brown);
            margin: 1rem 0;
            font-size: 0.9rem;
            color: var(--dark-grey);
            text-align: center;
        }

        .btn-container {
            text-align: center;
            margin-top: 2rem;
        }

        .btn-custom {
            padding: 0.8rem 2rem;
            margin: 0 1rem;
            background: linear-gradient(to right, var(--primary-blue), #3B82F6);
            color: var(--white);
            border: 2px solid var(--primary-brown);
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .btn-custom:hover {
            background: linear-gradient(to right, var(--primary-brown), #E6955A);
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(189, 91, 31, 0.4);
        }

        @media screen and (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .report-card {
                padding: 1.5rem;
                max-width: 100%;
            }

            .header {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .header .logo-section, .header .passport-section {
                text-align: center;
                justify-self: center;
            }

            .header img.logo {
                max-height: 80px;
            }

            .header img.passport {
                width: 100px;
                height: 100px;
            }

            .header h2 {
                font-size: 1.75rem;
            }

            .header p {
                font-size: 0.9rem;
            }

            .info-section {
                grid-template-columns: 1fr;
                padding: 1.5rem;
            }

            .info-section p {
                font-size: 0.9rem;
            }

            .table th, .table td {
                font-size: 0.75rem;
                padding: 0.6rem;
                max-width: 120px;
            }

            .table-section h3 {
                font-size: 1.25rem;
            }

            .report-card::before {
                font-size: 2.5rem;
            }

            .btn-custom {
                padding: 0.7rem 1.5rem;
                font-size: 0.9rem;
            }

            .key-section p, .comment-section p {
                font-size: 0.9rem;
            }

            .dotted-line {
                font-size: 0.85rem;
            }
        }

        @media screen and (max-width: 480px) {
            .report-card::before {
                font-size: 1.75rem;
            }

            .table th, .table td {
                font-size: 0.65rem;
                padding: 0.5rem;
                max-width: 100px;
            }
        }

        @media print {
            body {
                background: var(--white);
                padding: 0;
            }

            .report-card {
                max-width: 100%;
                box-shadow: none;
                border: none;
                padding: 0.5rem;
                background: var(--white);
            }

            .report-card:hover {
                transform: none;
            }

            .report-card::before {
                font-size: 2rem;
                color: rgba(0, 0, 0, 0.1);
                opacity: 0.2;
            }

            .header {
                border-bottom: 1px solid #000000;
                padding: 0.5rem;
            }

            .header img.logo {
                max-height: 60px;
            }

            .header img.passport {
                width: 80px;
                height: 80px;
            }

            .header h2, .header p {
                color: #000000;
            }

            .info-section, .table-section, .key-section, .comment-section {
                border: none;
                border-left: 1px solid #000000;
                padding: 0.5rem;
                background: var(--white);
            }

            .table {
                border: 0.5px solid #000000;
                width: 100%;
            }

            .table th {
                background: var(--primary-brown);
                color: #000000;
                border-bottom: 1px solid #000000;
                font-size: 0.7rem;
                padding: 0.4rem;
            }

            .table td {
                background: var(--white);
                border: 0.5px solid #000000;
                font-size: 0.7rem;
                padding: 0.4rem;
            }

            .table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .dotted-line {
                border-bottom: 0.5px dashed #000000;
                color: #000000;
            }

            .btn-container {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="report-card">
        <style>
            .report-card::before {
                content: '<?php echo e(addslashes($student->name ?? "Student Name")); ?>';
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%) rotate(-45deg);
                font-size: 4rem;
                font-weight: 800;
                color: rgba(189, 91, 31, 0.1);
                opacity: 0.3;
                z-index: 0;
                text-align: center;
                white-space: nowrap;
            }

            @media print {
                .report-card::before {
                    content: '<?php echo e(addslashes($student->name ?? "Student Name")); ?>';
                    font-size: 2rem;
                    color: rgba(0, 0, 0, 0.1);
                    opacity: 0.2;
                }
            }
        </style>
        <div class="header">
            <div class="logo-section">
                <img src="https://i.imgur.com/sdFqLkN.jpeg" alt="Hidden Treasures High School Logo" class="logo">
            </div>
            <div class="school-info">
                <h2>Hidden Treasures High School</h2>
                <p>Postal Address: Okwojo Ngwo, Enugu, Nigeria</p>
                <p>Email: htsngwo@gmail.com | Phone: +2348056100100</p>
                <p>Website: www.hiddentreasureshighschool.com.ng</p>
            </div>
            <div class="passport-section">
                <img src="<?php echo e($student->passport ?? 'https://e7.pngegg.com/pngimages/456/735/png-clipart-student-computer-icons-school-illustration-student-angle-people.png'); ?>" alt="Student Passport" class="passport">
            </div>
        </div>

        <?php
            $term_id = request()->route('term_id');
            $reportSetting = DB::table('report_settings')
                ->where('student_id', $student->id)
                ->where('term_id', $term_id)
                ->first();

            // Generate remarks based on results
            $averageScore = $student->results->avg('total_score') ?? 0;
            $grades = $student->results->pluck('grade')->toArray();
            $distinctions = count(array_filter($grades, fn($grade) => $grade === 'A'));
            $credits = count(array_filter($grades, fn($grade) => in_array($grade, ['C', 'C', 'C'])));
            $passes = count(array_filter($grades, fn($grade) => in_array($grade, ['D', ''])));
            $fails = count(array_filter($grades, fn($grade) => $grade === 'F'));
            $totalSubjects = count($grades);

            // Form Teacher's Comment
            $formTeacherComment = $reportSetting && $reportSetting->form_teacher_comment
                ? $reportSetting->form_teacher_comment
                : match (true) {
                    $averageScore >= 75 => "Excellent performance with $distinctions distinction(s). Keep up the outstanding work!",
                    $averageScore >= 60 => "Good effort with $credits credit(s). Focus on improving weaker subjects.",
                    $averageScore >= 50 => "Fair performance with $passes pass(es). More effort is needed to achieve better grades.",
                    $totalSubjects > 0 => "Performance needs significant improvement with $fails failure(s). Seek additional support.",
                    default => "No scores available for comment."
                };

            // Principal's Comment
            $principalComment = $reportSetting && $reportSetting->principal_comment
                ? $reportSetting->principal_comment
                : match (true) {
                    $averageScore >= 75 => "Outstanding results! Continue to strive for excellence in all subjects.",
                    $averageScore >= 60 => "Solid performance. Work harder to turn credits into distinctions.",
                    $averageScore >= 50 => "Satisfactory results. Consistent study habits will improve your grades.",
                    $totalSubjects > 0 => "Unsatisfactory performance. Please engage with teachers for better outcomes.",
                    default => "Insufficient data for evaluation."
                };
        ?>

        <div class="info-section">
            <div>
                <p><strong>Student Name:</strong> <?php echo e($student->name); ?></p>
                <p><strong>Admission No:</strong> <?php echo e($student->reg_no); ?></p>
                <p><strong>Average Score:</strong> <?php echo e(number_format($student->results->avg('total_score'), 2)); ?></p>
            </div>
            <div>
                <p><strong>Class:</strong> <?php echo e(str_replace(['JS1', 'JS2', 'JS3', 'SS1', 'SS2', 'SS3'], ['Basic 7 (JS1)', 'Basic 8 (JS2)', 'Basic 9 (JS3)', 'Senior High School 1 (SS1)', 'Senior High School 2 (SS2)', 'Senior High School 3 (SS3)'], $student->classroom->name ?? 'N/A')); ?></p>
                <p><strong>Term:</strong> <?php echo e($student->results->first()->term->name ?? 'N/A'); ?></p>
                <p><strong>Session:</strong> <?php echo e($reportSetting ? $reportSetting->session : '2024/2025'); ?></p>
            </div>
            <div>
                <p><strong>Total Marks:</strong> <?php echo e(number_format($student->results->sum('total_score'), 2)); ?></p>
                <p><strong>Total Obtainable:</strong> <?php echo e($student->results->count() * 100); ?></p>
            </div>
            <div>
                <p><strong>Gender:</strong> <?php echo e($student->gender ?? 'N/A'); ?></p>
                <p><strong>Next Term Begins:</strong> <?php echo e($reportSetting && $reportSetting->next_term_begins ? \Carbon\Carbon::parse($reportSetting->next_term_begins)->format('d M Y') : \Carbon\Carbon::now()->addMonths(3)->format('d M Y')); ?></p>
            </div>
        </div>

        <div class="table-section">
            <h3><?php echo e(in_array($student->classroom->name ?? 'N/A', ['JS1', 'JS2', 'JS3']) ? 'Junior Secondary Report' : 'Senior Secondary Report'); ?></h3>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Kick-off (5%)</th>
                            <th>Weekly Ex. (5%)</th>
                            <th>Assignment (5%)</th>
                            <th>Project (5%)</th>
                            <th>Mid-term (20%)</th>
                            <th>Exam (60%)</th>
                            <th>Total</th>
                            <th>Grade</th>
                            <th>Highest</th>
                            <th>Lowest</th>
                            <th>Average</th>
                            <th>Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $student->results->sortBy(function($result) { return $result->subject->name; }); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($result->subject->name ?? 'N/A'); ?></td>
                                <td><?php echo e($result->kick_off_test); ?></td>
                                <td><?php echo e($result->weekly_exercise); ?></td>
                                <td><?php echo e($result->take_home_assignment); ?></td>
                                <td><?php echo e($result->project); ?></td>
                                <td><?php echo e($result->mid_term_test); ?></td>
                                <td><?php echo e($result->exam); ?></td>
                                <td><?php echo e($result->total_score); ?></td>
                                <td><?php echo e($result->grade); ?></td>
                                <td><?php echo e($result->highest_score); ?></td>
                                <td><?php echo e($result->lowest_score); ?></td>
                                <td><?php echo e(number_format($result->average, 2)); ?></td>
                                <td><?php echo e($result->remark); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="key-section">
            <p><strong>Grade Key:</strong> A1 = Distinction (75-100), B2 = Very Good (70-74), B3 = Good (65-69), C4 = Credit (60-64), C5 = Credit (55-59), C6 = Credit (50-54), D7 = Pass (45-49), E8 = Pass (40-44), F9 = Fail (0-39)</p>
            <p><strong>Rating Key:</strong> 1 = Poor, 2 = Fair, 3 = Good, 4 = Very Good, 5 = Excellent</p>
        </div>

        <div class="comment-section">
            <p><strong>Form Teacher's Comment:</strong> <?php echo e($formTeacherComment); ?></p>
            <div class="dotted-line">Signature ............................................. Date .............................................</div>
            <p><strong>Principal's Comment:</strong> <?php echo e($principalComment); ?></p>
            <div class="dotted-line">Signature ............................................. Date .............................................</div>
        </div>

        <div class="btn-container">
            <button class="btn-custom" onclick="window.print()">Print Report</button>
            <button class="btn-custom" onclick="downloadPDF()">Download PDF</button>
        </div>
    </div>

    <script>
        function downloadPDF() {
            const { jsPDF } = window.jspdf;
            const { html2canvas } = window;
            const element = document.querySelector('.report-card');
            const buttons = document.querySelector('.btn-container');

            buttons.style.display = 'none';
            html2canvas(element, { scale: 3, useCORS: true, width: element.scrollWidth }).then(canvas => {
                buttons.style.display = '';
                const imgData = canvas.toDataURL('image/png');
                const doc = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: 'a4'
                });
                const pageWidth = doc.internal.pageSize.getWidth();
                const pageHeight = doc.internal.pageSize.getHeight();
                const imgWidth = pageWidth - 10;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                if (imgHeight > pageHeight - 10) {
                    const contentHeight = pageHeight - 10;
                    const numberOfPages = Math.ceil(imgHeight / contentHeight);
                    for (let i = 0; i < numberOfPages; i++) {
                        if (i > 0) doc.addPage();
                        const srcY = (i * contentHeight * canvas.width) / imgWidth;
                        doc.addImage(imgData, 'PNG', 5, 5, imgWidth, contentHeight, null, 'FAST');
                    }
                } else {
                    doc.addImage(imgData, 'PNG', 5, 5, imgWidth, imgHeight, null, 'FAST');
                }
                doc.save('report_card_<?php echo e($student->reg_no); ?>.pdf');
            });
        }
    </script>
</body>
</html><?php /**PATH /home/apexgnoa/plus.apexjets.org/resources/views/report-sheet.blade.php ENDPATH**/ ?>