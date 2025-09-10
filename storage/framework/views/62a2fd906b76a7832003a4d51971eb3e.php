<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Results - Hidden Treasures High School</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .table-auto th, .table-auto td { border: 1px solid #e2e8f0; padding: 0.75rem; }
        .table-auto tr:nth-child(even) { background-color: #f8fafc; }
        .table-auto tr:hover { background-color: #edf2f7; }
        .success { background-color: #d1fae5; border-color: #10b981; color: #065f46; }
        .warning { background-color: #fef3c7; border-color: #f59e0b; color: #92400e; }
        @media (max-width: 640px) {
            .table-auto th, .table-auto td { font-size: 0.875rem; padding: 0.5rem; }
            .table-auto thead { display: none; }
            .table-auto tr { display: block; margin-bottom: 1rem; border-bottom: 2px solid #e2e8f0; }
            .table-auto td { display: flex; justify-content: space-between; border: none; }
            .table-auto td::before { content: attr(data-label); font-weight: bold; }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <div class="container mx-auto p-6 max-w-6xl">
        <!-- Header with Back Button -->
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center space-x-3">
                <a href="<?php echo e(route('student.dashboard')); ?>" class="text-indigo-600 hover:text-indigo-800" aria-label="Go back to dashboard">
                    <i class="fas fa-arrow-left text-2xl"></i>
                </a>
                <h2 class="text-3xl font-bold text-gray-800">Your Results, <?php echo e($student->name); ?></h2>
            </div>
        </div>

        <!-- Success Message -->
        <?php if(session('success')): ?>
            <div class="success border-l-4 p-4 mb-6 rounded-r-lg shadow-sm">
                <i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="warning border-l-4 p-4 mb-6 rounded-r-lg shadow-sm">
                <i class="fas fa-exclamation-triangle mr-2"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <!-- Student Details -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Student Details</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <span class="text-gray-600 font-medium">Name:</span> <?php echo e($student->name); ?>

                </div>
                <div>
                    <span class="text-gray-600 font-medium">Student ID:</span> <?php echo e($student->registration_number ?? $student->id); ?>

                </div>
                <div>
                    <span class="text-gray-600 font-medium">Classroom:</span> <?php echo e($student->classroom ? $student->classroom->name : 'N/A'); ?>

                </div>
                <div>
                    <span class="text-gray-600 font-medium">Current Term:</span> <?php echo e($terms->where('is_active', true)->first()->name ?? 'N/A'); ?>

                </div>
            </div>
        </div>

        <!-- Unofficial Result Notice -->
        <div class="warning border-l-4 p-4 mb-6 rounded-r-lg shadow-sm">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <strong>Important Notice:</strong> The result downloaded from this section is <strong>unofficial</strong>. Please visit Hidden Treasures High School to obtain the official result template.
        </div>

        <!-- Filters -->
        <form method="GET" action="<?php echo e(route('student.results')); ?>" class="mb-8">
            <div class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-4">
                <div class="flex items-center space-x-2">
                    <label for="term_id" class="text-gray-700 font-medium">Select Term</label>
                    <select name="term_id" id="term_id" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2" onchange="this.form.submit()">
                        <option value="">All Terms</option>
                        <?php $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($term->id); ?>" <?php echo e($selectedTerm == $term->id ? 'selected' : ''); ?>><?php echo e($term->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="flex items-center space-x-2">
                    <label for="class_id" class="text-gray-700 font-medium">Select Class</label>
                    <select name="class_id" id="class_id" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($classroom->id); ?>" <?php echo e($selectedClass == $classroom->id ? 'selected' : ''); ?>><?php echo e($classroom->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
        </form>

        <!-- Results Table -->
        <?php if($results->isEmpty()): ?>
            <p class="text-gray-600 text-center text-lg">No results found for the selected term or class.</p>
        <?php else: ?>
            <div class="bg-white p-6 rounded-lg shadow-lg overflow-x-auto">
                <table class="table-auto w-full">
                    <thead>
                        <tr class="bg-indigo-100 text-indigo-900">
                            <th class="px-4 py-2">Subject</th>
                            <th class="px-4 py-2">Kick-Off Test</th>
                            <th class="px-4 py-2">Weekly Exercise</th>
                            <th class="px-4 py-2">Take-Home</th>
                            <th class="px-4 py-2">Project</th>
                            <th class="px-4 py-2">Mid-Term</th>
                            <th class="px-4 py-2">Exam</th>
                            <th class="px-4 py-2">Total Score</th>
                            <th class="px-4 py-2">Grade</th>
                            <th class="px-4 py-2">Position</th>
                            <th class="px-4 py-2">Highest Score</th>
                            <th class="px-4 py-2">Lowest Score</th>
                            <th class="px-4 py-2">Average</th>
                            <th class="px-4 py-2">Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td data-label="Subject"><?php echo e($result->subject ? $result->subject->name : 'N/A'); ?></td>
                                <td data-label="Kick-Off Test"><?php echo e($result->kick_off_test ?? '-'); ?></td>
                                <td data-label="Weekly Exercise"><?php echo e($result->weekly_exercise ?? '-'); ?></td>
                                <td data-label="Take-Home"><?php echo e($result->take_home_assignment ?? '-'); ?></td>
                                <td data-label="Project"><?php echo e($result->project ?? '-'); ?></td>
                                <td data-label="Mid-Term"><?php echo e($result->mid_term_test ?? '-'); ?></td>
                                <td data-label="Exam"><?php echo e($result->exam ?? '-'); ?></td>
                                <td data-label="Total Score"><?php echo e($result->total_score ?? '-'); ?></td>
                                <td data-label="Grade"><?php echo e($result->grade ?? '-'); ?></td>
                                <td data-label="Position"><?php echo e($result->position ?? '-'); ?></td>
                                <td data-label="Highest Score"><?php echo e($result->highest_score ?? '-'); ?></td>
                                <td data-label="Lowest Score"><?php echo e($result->lowest_score ?? '-'); ?></td>
                                <td data-label="Average"><?php echo e($result->average ?? '-'); ?></td>
                                <td data-label="Remark"><?php echo e($result->remark ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-6 text-center">
                <a href="<?php echo e(route('student.results.pdf', ['term_id' => $selectedTerm, 'class_id' => $selectedClass])); ?>" class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" aria-label="Download unofficial result PDF">
                    <i class="fas fa-download mr-2"></i> Download PDF
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html><?php /**PATH /home/apexgnoa/plus.apexjets.org/resources/views/student/results.blade.php ENDPATH**/ ?>