

<?php $__env->startSection('title', 'Results Page'); ?>

<?php $__env->startSection('content'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-blue: #1E3A8A;
            --primary-brown: #8B4513;
            --white: #FFFFFF;
            --grey: #F1F5F9;
            --dark-grey: #1F2937;
            --accent: #E5E7EB;
            --shadow: rgba(0, 0, 0, 0.1);
            --font-family: 'Inter', sans-serif;
            --transition: all 0.4s ease-in-out;
        }

        body {
            font-family: var(--font-family);
            background: linear-gradient(135deg, var(--grey) 0%, #CBD5E1 100%);
            margin: 0;
            padding: 0;
            color: var(--dark-grey);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 8rem;
            color: rgba(0, 0, 0, 0.05);
            pointer-events: none;
            z-index: 0;
            font-weight: 800;
            text-transform: uppercase;
            user-select: none;
        }

        .results-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 4rem 2rem;
            position: relative;
            z-index: 1;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary-blue);
            margin-bottom: 3rem;
            text-align: center;
            letter-spacing: -0.03em;
            animation: slideIn 0.8s ease-out;
            text-shadow: 0 2px 4px var(--shadow);
        }

        .filter-form {
            background: var(--white);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 8px 20px var(--shadow);
            margin-bottom: 3.5rem;
            border: 2px solid var(--accent);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
        }

        .filter-form::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue), var(--primary-brown));
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .form-label {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark-grey);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            transition: var(--transition);
        }

        .form-select, .form-input {
            padding: 1rem;
            border: 2px solid var(--primary-brown);
            border-radius: 12px;
            font-size: 1rem;
            color: var(--dark-grey);
            background: var(--white);
            transition: var(--transition);
            position: relative;
            z-index: 1;
        }

        .form-select:focus, .form-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 5px rgba(30, 58, 138, 0.2);
            background: var(--white);
            transform: scale(1.02);
        }

        .form-select:hover, .form-input:hover {
            border-color: var(--primary-blue);
            transform: translateY(-2px);
        }

        .form-buttons {
            display: flex;
            gap: 1.5rem;
            align-items: end;
        }

        .form-button {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .form-button.primary {
            background: var(--primary-brown);
            color: var(--white);
        }

        .form-button.primary:hover {
            background: var(--primary-blue);
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(30, 58, 138, 0.3);
        }

        .form-button.primary::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: var(--transition);
        }

        .form-button.primary:hover::after {
            width: 200%;
            height: 200%;
        }

        .form-button.secondary {
            background: var(--accent);
            color: var(--dark-grey);
        }

        .form-button.secondary:hover {
            background: #D1D5DB;
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }

        .error-message {
            background: #FFF1F2;
            color: #9F1239;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 3rem;
            text-align: center;
            font-size: 1rem;
            border: 1px solid rgba(159, 18, 57, 0.2);
            animation: shake 0.5s ease-in-out;
        }

        .classroom-section {
            margin-bottom: 3.5rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .classroom-header {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 16px;
            box-shadow: 0 6px 16px var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid var(--accent);
            position: relative;
        }

        .classroom-header:hover {
            background: var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .classroom-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark-grey);
        }

        .toggle-icon {
            color: var(--primary-blue);
            font-size: 1.2rem;
            transition: var(--transition);
        }

        .toggle-icon.rotate-180 {
            transform: rotate(180deg);
        }

        .student-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .student-card {
            background: var(--white);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 8px 20px var(--shadow);
            transition: var(--transition);
            border: 2px solid var(--accent);
            position: relative;
            overflow: hidden;
            animation: zoomIn 0.5s ease-out;
        }

        .student-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(var(--primary-blue), var(--primary-brown));
        }

        .student-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        }

        .student-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-grey);
            margin-bottom: 1rem;
        }

        .student-info {
            font-size: 1rem;
            color: var(--dark-grey);
            margin-bottom: 0.75rem;
            opacity: 0.85;
        }

        .student-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 1.5rem;
        }

        .action-button {
            flex: 1;
            padding: 0.9rem;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            color: var(--white);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .action-button.view {
            background: var(--primary-brown);
        }

        .action-button.view:hover {
            background: var(--primary-blue);
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(30, 58, 138, 0.3);
        }

        .action-button.print {
            background: #374151;
        }

        .action-button.print:hover {
            background: #1F2937;
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .action-button.download {
            background: #10B981;
        }

        .action-button.download:hover {
            background: #047857;
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        }

        .action-button::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: var(--transition);
        }

        .action-button:hover::after {
            width: 200%;
            height: 200%;
        }

        .no-results {
            background: var(--white);
            padding: 2.5rem;
            border-radius: 20px;
            text-align: center;
            font-size: 1.1rem;
            color: var(--dark-grey);
            box-shadow: 0 8px 20px var(--shadow);
            border: 2px solid var(--accent);
            animation: fadeIn 0.6s ease-out;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 5rem;
            gap: 0.75rem;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease-out;
        }

        .pagination a, .pagination span {
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            background: var(--white);
            color: var(--dark-grey);
            text-decoration: none;
            font-size: 0.95rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 8px var(--shadow);
            min-width: 3rem;
            height: 3rem;
        }

        .pagination a:hover {
            background: var(--primary-brown);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(139, 69, 19, 0.3);
        }

        .pagination .current {
            background: var(--primary-blue);
            color: var(--white);
            box-shadow: 0 6px 16px rgba(30, 58, 138, 0.3);
            transform: translateY(-2px);
        }

        .pagination .pagination-previous, .pagination .pagination-next {
            padding: 0.75rem;
            font-size: 0.9rem;
            width: 3rem;
            height: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pagination .pagination-previous i, .pagination .pagination-next i {
            font-size: 0.9rem;
        }

        .pagination .disabled {
            background: var(--grey);
            color: #9CA3AF;
            cursor: not-allowed;
            box-shadow: none;
        }

        @media (max-width: 768px) {
            .results-container {
                padding: 2rem 1.5rem;
            }

            .page-title {
                font-size: 2.25rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .student-grid {
                grid-template-columns: 1fr;
            }

            .pagination {
                margin-top: 3.5rem;
            }

            .pagination a, .pagination span {
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
                min-width: 2.5rem;
                height: 2.5rem;
            }

            .pagination .pagination-previous, .pagination .pagination-next {
                width: 2.5rem;
                height: 2.5rem;
            }
        }

        @media (max-width: 640px) {
            .student-card {
                padding: 2rem;
            }

            .classroom-title {
                font-size: 1.5rem;
            }

            .watermark {
                font-size: 5rem;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
            20%, 40%, 60%, 80% { transform: translateX(10px); }
        }
    </style>
</head>
<body>
    <div class="watermark">School Results</div>
    <div class="results-container">
        <h2 class="page-title">All Students and Results</h2>

        <!-- Filter Form -->
        <form method="GET" action="<?php echo e(route('students.index')); ?>" class="filter-form">
            <div class="form-grid">
                <div class="form-group">
                    <label for="term" class="form-label">Select Term <span class="text-red-500">*</span></label>
                    <select name="term" id="term" class="form-select" required>
                        <?php if($activeTerm): ?>
                            <option value="<?php echo e($activeTerm->name); ?>" <?php echo e($term == $activeTerm->name ? 'selected' : ''); ?>>
                                <?php echo e($activeTerm->name); ?>

                            </option>
                        <?php else: ?>
                            <option value="">No Active Term</option>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="classroom_id" class="form-label">Filter by Class</label>
                    <select name="classroom_id" id="classroom_id" class="form-select">
                        <option value="">-- All Classes --</option>
                        <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($classroom->id); ?>" <?php echo e($classroom_id == $classroom->id ? 'selected' : ''); ?>>
                                <?php echo e($classroom->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="search" class="form-label">Search by Name</label>
                    <input type="text" name="search" id="search" value="<?php echo e($search ?? ''); ?>"
                        class="form-input" placeholder="Enter student name...">
                </div>
                <div class="form-buttons">
                    <button type="submit" class="form-button primary">Filter</button>
                    <button type="button" onclick="window.location.href='<?php echo e(route('students.index')); ?>'"
                        class="form-button secondary">Clear</button>
                </div>
            </div>
        </form>

        <?php if(!$term): ?>
            <div class="error-message">
                Please select a term to view results.
            </div>
        <?php endif; ?>

        <!-- Student Cards Grouped by Classroom -->
        <?php $__empty_1 = true; $__currentLoopData = $students->groupBy('classroom.name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classroomName => $classStudents): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="classroom-section">
                <div class="classroom-header" onclick="toggleSection('class-<?php echo e(md5($classroomName)); ?>')">
                    <h3 class="classroom-title"><?php echo e($classroomName); ?></h3>
                    <i class="fas fa-chevron-down toggle-icon" id="toggle-icon-class-<?php echo e(md5($classroomName)); ?>"></i>
                </div>
                <div id="class-<?php echo e(md5($classroomName)); ?>" class="student-grid">
                    <?php $__currentLoopData = $classStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="student-card" style="animation-delay: <?php echo e($index * 0.1); ?>s;">
                            <h4 class="student-name"><?php echo e($student->name); ?></h4>
                            <p class="student-info">Reg No: <?php echo e($student->reg_no); ?></p>
                            <p class="student-info">Term: <?php echo e($term); ?></p>
                            <div class="student-actions">
                                <a href="<?php echo e(route('student.result', $student->reg_no)); ?>" target="_blank" class="action-button view">View</a>
                                <a href="<?php echo e(route('student.result', $student->reg_no)); ?>" onclick="window.print();return false;" class="action-button print">Print</a>
                              
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="no-results">
                No students found for the selected term and filters.
            </div>
        <?php endif; ?>

        <!-- Custom Pagination -->
        <?php if($students->hasPages()): ?>
            <div class="pagination">
                <!-- Previous Button -->
                <?php if($students->onFirstPage()): ?>
                    <span class="pagination-previous disabled">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                <?php else: ?>
                    <a href="<?php echo e($students->previousPageUrl()); ?>&classroom_id=<?php echo e($classroom_id); ?>&search=<?php echo e($search); ?>&term=<?php echo e($term); ?>" class="pagination-previous">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <!-- Page Numbers -->
                <?php
                    $currentPage = $students->currentPage();
                    $lastPage = $students->lastPage();
                    $startPage = max(1, $currentPage - 2);
                    $endPage = min($lastPage, $currentPage + 2);

                    if ($endPage - $startPage < 4) {
                        if ($startPage == 1) {
                            $endPage = min($lastPage, $startPage + 4);
                        } else {
                            $startPage = max(1, $endPage - 4);
                        }
                    }
                ?>

                <?php if($startPage > 1): ?>
                    <a href="<?php echo e($students->url(1)); ?>&classroom_id=<?php echo e($classroom_id); ?>&search=<?php echo e($search); ?>&term=<?php echo e($term); ?>">1</a>
                    <?php if($startPage > 2): ?>
                        <span>...</span>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for($i = $startPage; $i <= $endPage; $i++): ?>
                    <a href="<?php echo e($students->url($i)); ?>&classroom_id=<?php echo e($classroom_id); ?>&search=<?php echo e($search); ?>&term=<?php echo e($term); ?>"
                       class="<?php echo e($i == $currentPage ? 'current' : ''); ?>"><?php echo e($i); ?></a>
                <?php endfor; ?>

                <?php if($endPage < $lastPage): ?>
                    <?php if($endPage < $lastPage - 1): ?>
                        <span>...</span>
                    <?php endif; ?>
                    <a href="<?php echo e($students->url($lastPage)); ?>&classroom_id=<?php echo e($classroom_id); ?>&search=<?php echo e($search); ?>&term=<?php echo e($term); ?>"><?php echo e($lastPage); ?></a>
                <?php endif; ?>

                <!-- Next Button -->
                <?php if($students->hasMorePages()): ?>
                    <a href="<?php echo e($students->nextPageUrl()); ?>&classroom_id=<?php echo e($classroom_id); ?>&search=<?php echo e($search); ?>&term=<?php echo e($term); ?>" class="pagination-next">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php else: ?>
                    <span class="pagination-next disabled">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function toggleSection(id) {
            const section = document.getElementById(id);
            const icon = document.getElementById('toggle-icon-' + id);
            section.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const termSelect = document.getElementById('term');
            const classSelect = document.getElementById('classroom_id');

            function toggleClassroom() {
                classSelect.disabled = !termSelect.value;
                if (!termSelect.value) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Term Required',
                        text: 'Please select a term to view results.',
                        confirmButtonColor: '#1E3A8A',
                        timer: 3000,
                        timerProgressBar: true,
                        showClass: {
                            popup: 'animate__animated animate__fadeIn'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOut'
                        }
                    });
                }
            }

            termSelect.addEventListener('change', toggleClassroom);
            toggleClassroom();
        });
    </script>
</body>
</html>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/apexgnoa/plus.apexjets.org/resources/views/student/index.blade.php ENDPATH**/ ?>