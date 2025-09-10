<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Report Card</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        :root {
            --primary-blue: #1E40AF;
            --primary-brown: #BD5B1F;
            --white: #FFFFFF;
            --dark-grey: #1F2937;
            --light-grey: #EDF2F7;
            --shadow: rgba(0, 0, 0, 0.1);
            --font-family: 'Inter', sans-serif;
            --transition: all 0.2s ease;
        }

        body {
            font-family: var(--font-family);
            background: var(--white);
            padding: 0.5rem;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .report-card {
            max-width: 190mm;
            width: 100%;
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 10px var(--shadow);
            padding: 1rem;
            position: relative;
            border: 1px solid var(--primary-brown);
        }

        .header {
            display: grid;
            grid-template-columns: 80px 1fr;
            align-items: center;
            padding: 0.5rem;
            border-bottom: 1px solid var(--primary-brown);
            margin-bottom: 0.5rem;
        }

        .header .logo-section {
            text-align: left;
        }

        .header .school-info {
            text-align: center;
        }

        .header img.logo {
            max-height: 60px;
        }

        .header h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin: 0.25rem 0;
        }

        .header p {
            font-size: 0.75rem;
            color: var(--dark-grey);
            margin: 0.2rem 0;
            font-weight: 500;
        }

        .info-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 0.5rem;
            padding: 0.5rem;
            border-left: 2px solid var(--primary-brown);
            margin-bottom: 0.5rem;
            background: var(--light-grey);
            border-radius: 6px;
        }

        .info-section p {
            font-size: 0.75rem;
            margin: 0.3rem 0;
            color: var(--dark-grey);
            font-weight: 500;
        }

        .info-section strong {
            color: var(--primary-brown);
            font-weight: 600;
        }

        .table-section {
            margin-bottom: 0.5rem;
        }

        .table-section h3 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
            border-bottom: 1px solid var(--primary-brown);
            padding-bottom: 0.3rem;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            border: 0.5px solid var(--light-grey);
            border-radius: 6px;
            overflow: hidden;
        }

        .table th, .table td {
            border: 0.5px solid var(--light-grey);
            padding: 0.3rem;
            text-align: center;
            font-size: 0.65rem;
            max-width: 90px;
        }

        .table th:first-child, .table td:first-child {
            text-align: left;
            white-space: normal;
            word-wrap: break-word;
            max-width: 120px;
        }

        .table th {
            background: var(--primary-brown);
            color: var(--white);
            font-weight: 600;
            text-transform: uppercase;
            border-bottom: 1px solid var(--primary-brown);
            line-height: 1.1;
        }

        .table td {
            background: var(--white);
            color: var(--dark-grey);
        }

        .table tr:hover td {
            background: var(--light-grey);
        }

        .key-section, .comment-section {
            padding: 0.5rem;
            border-left: 2px solid var(--primary-brown);
            margin-bottom: 0.5rem;
            background: var(--light-grey);
            border-radius: 6px;
        }

        .key-section p, .comment-section p {
            font-size: 0.7rem;
            margin: 0.3rem 0;
            color: var(--dark-grey);
            font-weight: 500;
        }

        .dotted-line {
            border-bottom: 1px dashed var(--primary-brown);
            margin: 0.5rem 0;
            font-size: 0.7rem;
            color: var(--dark-grey);
            text-align: center;
        }

        .btn-container {
            text-align: center;
            margin-top: 0.5rem;
        }

        .btn-custom {
            padding: 0.4rem 1rem;
            margin: 0 0.5rem;
            background: linear-gradient(to right, var(--primary-blue), #3B82F6);
            color: var(--white);
            border: 1px solid var(--primary-brown);
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-custom:hover {
            background: linear-gradient(to right, var(--primary-brown), #E6955A);
            transform: scale(1.05);
        }

        @media screen and (max-width: 768px) {
            .report-card {
                padding: 0.75rem;
            }

            .header {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .header .logo-section, .header .school-info {
                justify-self: center;
            }

            .header img.logo {
                max-height: 50px;
            }

            .header h2 {
                font-size: 1rem;
            }

            .header p {
                font-size: 0.65rem;
            }

            .info-section {
                grid-template-columns: 1fr;
                padding: 0.4rem;
            }

            .info-section p {
                font-size: 0.65rem;
            }

            .table th, .table td {
                font-size: 0.6rem;
                padding: 0.2rem;
                max-width: 80px;
            }

            .table th:first-child, .table td:first-child {
                max-width: 100px;
            }

            .table-section h3 {
                font-size: 0.9rem;
            }

            .btn-custom {
                padding: 0.3rem 0.8rem;
                font-size: 0.65rem;
            }

            .key-section p, .comment-section p {
                font-size: 0.65rem;
            }

            .dotted-line {
                font-size: 0.6rem;
            }
        }

        @media print {
            body {
                background: var(--white);
                padding: 0;
                margin: 0;
            }

            .report-card {
                max-width: 210mm;
                box-shadow: none;
                border: none;
                padding: 0.3rem;
                background: var(--white);
            }

            .report-card::before {
                font-size: 1.5rem;
                color: rgba(0, 0, 0, 0.1);
                opacity: 0.2;
            }

            .header {
                border-bottom: 0.5px solid #000000;
                padding: 0.3rem;
            }

            .header img.logo {
                max-height: 40px;
            }

            .header h2, .header p {
                color: #000000;
            }

            .info-section, .table-section, .key-section, .comment-section {
                border: none;
                border-left: 0.5px solid #000000;
                padding: 0.3rem;
                background: var(--white);
            }

            .table {
                border: 0.3px solid #000000;
            }

            .table th {
                background: var(--primary-brown);
                color: #000000;
                border-bottom: 0.5px solid #000000;
                font-size: 0.6rem;
                padding: 0.2rem;
            }

            .table td {
                background: var(--white);
                border: 0.3px solid #000000;
                font-size: 0.6rem;
                padding: 0.2rem;
            }

            .table th:first-child, .table td:first-child {
                text-align: left;
                white-space: normal;
                word-wrap: break-word;
                max-width: 120px;
            }

            .table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .dotted-line {
                border-bottom: 0.3px dashed #000000;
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
                font-size: 2rem;
                font-weight: 700;
                color: rgba(189, 91, 31, 0.1);
                opacity: 0.3;
                z-index: 0;
                text-align: center;
                white-space: nowrap;
            }

            @media print {
                .report-card::before {
                    content: '<?php echo e(addslashes($student->name ?? "Student Name")); ?>';
                    font-size: 1.5rem;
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
                <p>Okwojo Ngwo via Uzo Mike Bustop, Ngwo, Udi Local Government, Enugu State, Nigeria</p>
                <p>Email: htsngwo@gmail.com | Phone: +2348164599847, +2348059873355, +2348053037459, +2347037512519</p>
                <p>Website: www.hiddentreasureshighschool.com</p>
            </div>
        </div>

        <?php
            $term_id = request()->route('term_id');
            $reportSetting = DB::table('report_settings')
                ->where('student_id', $student->id)
                ->where('term_id', $term_id)
                ->first();

            $averageScore = $student->results->avg('total_score') ?? 0;
            $grades = $student->results->pluck('grade')->toArray();
            $distinctions = count(array_filter($grades, fn($grade) => $grade === 'A1')); // 90-100
            $excellentA = count(array_filter($grades, fn($grade) => $grade === 'A')); // 80-89
            $veryGood = count(array_filter($grades, fn($grade) => $grade === 'B')); // 70-79
            $credits = count(array_filter($grades, fn($grade) => $grade === 'C')); // 55-69
            $passes = count(array_filter($grades, fn($grade) => $grade === 'P')); // 45-54
            $fails = count(array_filter($grades, fn($grade) => $grade === 'F')); // 0-44
            $totalSubjects = count($grades);
            $nonFailingGrades = $distinctions + $excellentA + $veryGood + $credits + $passes;

            // Generate a summary of grades for comments
            $gradeSummary = [];
            if ($distinctions > 0) $gradeSummary[] = "$distinctions A1";
            if ($excellentA > 0) $gradeSummary[] = "$excellentA A";
            if ($veryGood > 0) $gradeSummary[] = "$veryGood B";
            if ($credits > 0) $gradeSummary[] = "$credits C";
            if ($passes > 0) $gradeSummary[] = "$passes P";
            if ($fails > 0) $gradeSummary[] = "$fails F";
            $gradeSummaryText = $gradeSummary ? implode(', ', $gradeSummary) : 'no grades';

            // Comment logic prioritizing grade distribution
            $formTeacherComment = $reportSetting && $reportSetting->form_teacher_comment
                ? $reportSetting->form_teacher_comment
                : match (true) {
                    $totalSubjects === 0 => "No scores available for comment.",
                    $fails >= $nonFailingGrades && $fails > 0 => "Unsatisfactory performance with $gradeSummaryText. Urgent academic support is needed.",
                    $nonFailingGrades > $fails && $fails > 0 => "Mixed performance with $gradeSummaryText. Focus on improving failing subjects.",
                    $distinctions >= 1 && $fails === 0 => "Excellent performance with $gradeSummaryText. Maintain your high standards!",
                    $excellentA >= 1 && $distinctions === 0 && $fails === 0 => "Very good performance with $gradeSummaryText. Aim for more A1 grades.",
                    $veryGood >= $totalSubjects / 2 && $fails === 0 => "Good performance with $gradeSummaryText. Strive for higher grades.",
                    $credits >= $totalSubjects / 2 && $fails === 0 => "Fair performance with $gradeSummaryText. Work harder to improve grades.",
                    $passes >= $totalSubjects / 2 && $fails === 0 => "Adequate performance with $gradeSummaryText. Greater effort is needed.",
                    default => "Fair to good performance with $gradeSummaryText. Consistent effort will improve results."
                };

            $principalComment = $reportSetting && $reportSetting->principal_comment
                ? $reportSetting->principal_comment
                : match (true) {
                    $totalSubjects === 0 => "Insufficient data for evaluation.",
                    $fails >= $nonFailingGrades && $fails > 0 => "Poor academic performance with $gradeSummaryText. Engage with teachers for improvement.",
                    $nonFailingGrades > $fails && $fails > 0 => "Inconsistent results with $gradeSummaryText. Address weaknesses promptly.",
                    $distinctions >= 1 && $fails === 0 => "Outstanding results with $gradeSummaryText. Continue your excellent work!",
                    $excellentA >= 1 && $distinctions === 0 && $fails === 0 => "Strong performance with $gradeSummaryText. Push for A1 distinctions.",
                    $veryGood >= $totalSubjects / 2 && $fails === 0 => "Commendable effort with $gradeSummaryText. Aim for higher consistency.",
                    $credits >= $totalSubjects / 2 && $fails === 0 => "Satisfactory results with $gradeSummaryText. Consistent effort needed.",
                    $passes >= $totalSubjects / 2 && $fails === 0 => "Adequate results with $gradeSummaryText. Increased effort required.",
                    default => "Fair results with $gradeSummaryText. Steady improvement is encouraged."
                };
        ?>

        <div class="info-section">
            <div>
                <p><strong>Name:</strong> <?php echo e($student->name); ?></p>
                <p><strong>Adm No:</strong> <?php echo e($student->reg_no); ?></p>
                <p><strong>Avg Score:</strong> <?php echo e(number_format($student->results->avg('total_score'), 2)); ?></p>
            </div>
            <div>
                <p><strong>Class:</strong> <?php echo e(str_replace(['JS1', 'JS2', 'JS3', 'SS1', 'SS2', 'SS3'], ['Basic 7', 'Basic 8', 'Basic 9', 'Senior 1', 'Senior 2', 'Senior 3'], $student->classroom->name ?? 'N/A')); ?></p>
                <p><strong>Term:</strong> <?php echo e($student->results->first()->term->name ?? 'N/A'); ?></p>
                <p><strong>Session:</strong> <?php echo e($reportSetting ? $reportSetting->session : '2024/2025'); ?></p>
            </div>
            <div>
                <p><strong>Total Marks:</strong> <?php echo e(number_format($student->results->sum('total_score'), 2)); ?></p>
                <p><strong>Total Obtainable:</strong> <?php echo e($student->results->count() * 100); ?></p>
                <p><strong>Gender:</strong> <?php echo e($student->gender ?? 'N/A'); ?></p>
            </div>
            <div>
                <p><strong>Next Term:</strong>15th Sept 2025</p>
            </div>
        </div>

        <div class="table-section">
            <h3><?php echo e(in_array($student->classroom->name ?? 'N/A', ['JS1', 'JS2', 'JS3']) ? 'Junior Secondary Report' : 'Senior Secondary Report'); ?></h3>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Kick-off<br>(5%)</th>
                            <th>Weekly<br>(5%)</th>
                            <th>Assign<br>(5%)</th>
                            <th>Project<br>(5%)</th>
                            <th>Mid-term<br>(20%)</th>
                            <th>Exam<br>(60%)</th>
                            <th>Total</th>
                            <th>Grade</th>
                            <th>Highest</th>
                            <th>Lowest</th>
                            <th>Average</th>
                            <th>Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $student->results->sortBy(function($result) { return $result->subject->name; })->take(15); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
            <p><strong>Grade Key:</strong> A1=90-100 (Excellent), A=80-89 (Excellent), B=70-79 (Very Good), C=55-69 (Credit), P=45-54 (Pass), F=0-44 (Fail)</p>
            <p><strong>Rating Key:</strong> Excellent, Very Good, Credit, Pass, Fail</p>
        </div>

        <div class="comment-section">
            <p><strong>Teacher's Comment:</strong> <?php echo e($formTeacherComment); ?></p>
            <div class="dotted-line">Signature .................... Date ....................</div>
            <p><strong>Principal's Comment:</strong> <?php echo e($principalComment); ?></p>
            <div class="dotted-line">Signature .................... Date ....................</div>
        </div>

        <div class="btn-container">
            <button class="btn-custom" onclick="window.print()">Print</button>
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
            html2canvas(element, { scale: 2, useCORS: true, width: element.scrollWidth }).then(canvas => {
                buttons.style.display = '';
                const imgData = canvas.toDataURL('image/png');
                const doc = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: 'a4'
                });
                const pageWidth = doc.internal.pageSize.getWidth();
                const pageHeight = doc.internal.pageSize.getHeight();
                const imgWidth = pageWidth - 5;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                if (imgHeight > pageHeight - 5) {
                    const contentHeight = pageHeight - 5;
                    const numberOfPages = Math.ceil(imgHeight / contentHeight);
                    for (let i = 0; i < numberOfPages; i++) {
                        if (i > 0) doc.addPage();
                        const srcY = (i * contentHeight * canvas.width) / imgWidth;
                        doc.addImage(imgData, 'PNG', 2.5, 2.5, imgWidth, contentHeight, null, 'FAST');
                    }
                } else {
                    doc.addImage(imgData, 'PNG', 2.5, 2.5, imgWidth, imgHeight, null, 'FAST');
                }
                doc.save('report_card_<?php echo e($student->reg_no); ?>.pdf');
            });
        }
    </script>
</body>
</html><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/report-sheet.blade.php ENDPATH**/ ?>