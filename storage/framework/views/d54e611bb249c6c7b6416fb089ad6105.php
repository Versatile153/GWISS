

<?php $__env->startSection('title', 'Results Page'); ?>

<?php $__env->startSection('content'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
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
            --transition: all 0.3s ease-in-out;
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
            font-size: 6rem;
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
            padding: 3rem 1.5rem;
            position: relative;
            z-index: 1;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-blue);
            margin-bottom: 2rem;
            text-align: center;
            letter-spacing: -0.03em;
            animation: slideIn 0.8s ease-out;
            text-shadow: 0 2px 4px var(--shadow);
        }

        .filter-form {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 6px 16px var(--shadow);
            margin-bottom: 2.5rem;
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
            height: 3px;
            background: linear-gradient(90deg, var(--primary-blue), var(--primary-brown));
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .form-label {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--dark-grey);
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            transition: var(--transition);
        }

        .form-select, .form-input {
            padding: 0.8rem;
            border: 2px solid var(--primary-brown);
            border-radius: 10px;
            font-size: 0.95rem;
            color: var(--dark-grey);
            background: var(--white);
            transition: var(--transition);
            position: relative;
            z-index: 1;
        }

        .form-select:focus, .form-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.2);
            background: var(--white);
            transform: scale(1.01);
        }

        .form-select:hover, .form-input:hover {
            border-color: var(--primary-blue);
            transform: translateY(-1px);
        }

        .form-buttons {
            display: flex;
            gap: 1rem;
            align-items: end;
        }

        .form-button {
            flex: 1;
            padding: 0.8rem;
            border: none;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            min-height: 44px; /* Ensure touch target size */
        }

        .form-button.primary {
            background: var(--primary-brown);
            color: var(--white);
        }

        .form-button.primary:hover {
            background: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3);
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
            width: 150%;
            height: 150%;
        }

        .form-button.secondary {
            background: var(--accent);
            color: var(--dark-grey);
        }

        .form-button.secondary:hover {
            background: #D1D5DB;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .error-message {
            background: #FFF1F2;
            color: #9F1239;
            padding: 1.2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
            font-size: 0.95rem;
            border: 1px solid rgba(159, 18, 57, 0.2);
            animation: shake 0.5s ease-in-out;
        }

        .classroom-section {
            margin-bottom: 2.5rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .classroom-header {
            background: var(--white);
            padding: 1.2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px var(--shadow);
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
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }

        .classroom-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-grey);
        }

        .toggle-icon {
            color: var(--primary-blue);
            font-size: 1rem;
            transition: var(--transition);
        }

        .toggle-icon.rotate-180 {
            transform: rotate(180deg);
        }

        .student-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .student-card {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 6px 16px var(--shadow);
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
            width: 5px;
            height: 100%;
            background: linear-gradient(var(--primary-blue), var(--primary-brown));
        }

        .student-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .student-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dark-grey);
            margin-bottom: 0.8rem;
        }

        .student-info {
            font-size: 0.95rem;
            color: var(--dark-grey);
            margin-bottom: 0.6rem;
            opacity: 0.85;
        }

        .student-actions {
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }

        .action-button {
            flex: 1;
            padding: 0.8rem;
            border: none;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            text-align: center;
            color: var(--white);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            min-height: 44px; /* Ensure touch target size */
        }

        .action-button.view {
            background: var(--primary-brown);
        }

        .action-button.view:hover {
            background: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3);
        }

        .action-button.edit {
            background: #6B7280;
        }

        .action-button.edit:hover {
            background: #4B5563;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .action-button.download {
            background: #10B981;
        }

        .action-button.download:hover {
            background: #047857;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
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
            width: 150%;
            height: 150%;
        }

        .no-results {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            text-align: center;
            font-size: 1rem;
            color: var(--dark-grey);
            box-shadow: 0 6px 16px var(--shadow);
            border: 2px solid var(--accent);
            animation: fadeIn 0.6s ease-out;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 3rem;
            gap: 0.5rem;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease-out;
        }

        .pagination a, .pagination span {
            padding: 0.6rem 1rem;
            border-radius: 10px;
            background: var(--white);
            color: var(--dark-grey);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px var(--shadow);
            min-width: 2.5rem;
            height: 2.5rem;
        }

        .pagination a:hover {
            background: var(--primary-brown);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 69, 19, 0.3);
        }

        .pagination .current {
            background: var(--primary-blue);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3);
            transform: translateY(-1px);
        }

        .pagination .pagination-previous, .pagination .pagination-next {
            padding: 0.6rem;
            font-size: 0.85rem;
            width: 2.5rem;
            height: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pagination .pagination-previous i, .pagination .pagination-next i {
            font-size: 0.85rem;
        }

        .pagination .disabled {
            background: var(--grey);
            color: #9CA3AF;
            cursor: not-allowed;
            box-shadow: none;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            pointer-events: auto;
        }

        .modal-content {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 12px;
            max-width: 95%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 6px 16px var(--shadow);
            position: relative;
            animation: fadeInUp 0.4s ease-out;
            z-index: 1001;
            pointer-events: auto;
        }

        .modal-content h2 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 0.8rem;
        }

        .modal-content table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0.8rem;
        }

        .modal-content th, .modal-content td {
            border: 1px solid var(--accent);
            padding: 0.4rem;
            text-align: center;
            font-size: 0.85rem;
        }

        .modal-content th {
            background: var(--primary-brown);
            color: var(--white);
            font-weight: 600;
        }

        .modal-content input, .modal-content select {
            width: 100%;
            padding: 0.4rem;
            border: 1px solid var(--primary-brown);
            border-radius: 6px;
            font-size: 0.85rem;
        }

        .modal-content input:focus, .modal-content select:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 4px rgba(30, 58, 138, 0.2);
        }

        .modal-content .delete-btn {
            background: #DC2626;
            color: var(--white);
            border: none;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            min-height: 36px;
        }

        .modal-content .delete-btn:hover {
            background: #B91C1C;
            transform: translateY(-1px);
        }

        .modal-content .add-row-btn {
            background: var(--primary-blue);
            color: var(--white);
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            margin-top: 0.8rem;
            min-height: 44px;
        }

        .modal-content .add-row-btn:hover {
            background: #1E3A8A;
            transform: translateY(-1px);
        }

        .modal-content .save-btn {
            background: #10B981;
            color: var(--white);
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            margin-top: 0.8rem;
            min-height: 44px;
        }

        .modal-content .save-btn:hover {
            background: #047857;
            transform: translateY(-1px);
        }

        .modal-content .close-btn {
            position: absolute;
            top: 0.8rem;
            right: 0.8rem;
            background: transparent;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: var(--dark-grey);
            min-height: 36px;
            min-width: 36px;
        }

        @media (max-width: 768px) {
            .results-container {
                padding: 1.5rem 1rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .student-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .form-button {
                padding: 0.6rem;
                font-size: 0.8rem;
                min-height: 40px;
            }

            .action-button {
                padding: 0.6rem;
                font-size: 0.8rem;
                min-height: 40px;
            }

            .pagination {
                margin-top: 2rem;
                gap: 0.4rem;
            }

            .pagination a, .pagination span {
                padding: 0.5rem 0.8rem;
                font-size: 0.85rem;
                min-width: 2rem;
                height: 2rem;
            }

            .pagination .pagination-previous, .pagination .pagination-next {
                width: 2rem;
                height: 2rem;
            }

            .modal-content {
                max-width: 90%;
                padding: 1rem;
            }

            .modal-content h2 {
                font-size: 1.2rem;
            }

            .modal-content th, .modal-content td {
                font-size: 0.75rem;
                padding: 0.3rem;
            }

            .modal-content input, .modal-content select {
                font-size: 0.75rem;
                padding: 0.3rem;
            }

            .modal-content .delete-btn {
                padding: 0.3rem 0.6rem;
                font-size: 0.8rem;
                min-height: 32px;
            }

            .modal-content .add-row-btn, .modal-content .save-btn {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
                min-height: 40px;
            }

            .modal-content .close-btn {
                font-size: 1rem;
                min-height: 32px;
                min-width: 32px;
            }

            .modal-content table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
                -webkit-overflow-scrolling: touch;
                border: 1px solid var(--accent);
                border-radius: 6px;
            }

            .modal-content table::-webkit-scrollbar {
                height: 8px;
            }

            .modal-content table::-webkit-scrollbar-thumb {
                background: var(--primary-brown);
                border-radius: 4px;
            }

            .modal-content table::-webkit-scrollbar-track {
                background: var(--grey);
            }
        }

        @media (max-width: 640px) {
            .page-title {
                font-size: 1.75rem;
            }

            .student-card {
                padding: 1.5rem;
            }

            .classroom-title {
                font-size: 1.3rem;
            }

            .watermark {
                font-size: 4rem;
            }

            .form-label {
                font-size: 0.9rem;
            }

            .form-select, .form-input {
                font-size: 0.9rem;
                padding: 0.6rem;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        
        .student-actions {
    display: flex;
    gap: 12px;
    margin-top: 10px;
}

.icon-button {
    background-color: transparent;
    border: none;
    cursor: pointer;
    padding: 6px;
    border-radius: 6px;
    transition: background-color 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-button:hover {
    background-color: rgba(0, 0, 0, 0.1);
}

.icon-button svg.icon {
    width: 20px;
    height: 20px;
    stroke-width: 1.5;
    stroke: #333;
}

/* Optional: color by type */
.icon-button.view svg {
    stroke: #4f46e5;
}

.icon-button.edit svg {
    stroke: #f97316;
}

.icon-button.download svg {
    stroke: #10b981;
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
        <!-- View -->
        <a href="<?php echo e(route('student.result', $student->reg_no)); ?>" target="_blank" class="icon-button view" title="View Result">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 110-10 5 5 0 010 10z"/>
            </svg>
        </a>

        <!-- Edit -->
        <button class="icon-button edit" title="Edit Result" onclick="openEditModal('<?php echo e($student->id); ?>', '<?php echo e($student->name); ?>', '<?php echo e($student->reg_no); ?>', '<?php echo e($term); ?>', '<?php echo e($student->classroom_id); ?>')">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M15.232 5.232l3.536 3.536M9 13l6-6 3 3-6 6H9v-3z"/>
                <path d="M3 21h18"/>
            </svg>
        </button>

        <!-- Download -->
        <a href="<?php echo e(route('student.result', $student->reg_no)); ?>" class="icon-button download" title="Download Result">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M4 17h16M12 3v12m0 0l-5-5m5 5l5-5"/>
            </svg>
        </a>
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

        <!-- Edit Results Modal -->
        <div id="edit-results-modal" class="modal">
            <div class="modal-content">
                <button class="close-btn" onclick="closeEditModal()">×</button>
                <h2>Edit Results for <span id="modal-student-name"></span> (Reg No: <span id="modal-student-regno"></span>)</h2>
                <form id="edit-results-form">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="student_id" id="modal-student-id">
                    <input type="hidden" name="term" id="modal-term">
                    <input type="hidden" name="classroom_id" id="modal-classroom-id">
                    <table>
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Kick-off (5)</th>
                                <th>Weekly (5)</th>
                                <th>Assign (5)</th>
                                <th>Project (5)</th>
                                <th>Mid-term (20)</th>
                                <th>Exam (60)</th>
                                <th>Total</th>
                                <th>Grade</th>
                                <th>Remark</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="results-table-body">
                            <!-- Populated dynamically via JavaScript -->
                        </tbody>
                    </table>
                    <button type="button" class="add-row-btn" onclick="addResultRow()">Add New Result</button>
                    <button type="submit" class="save-btn">Save Changes</button>
                </form>
            </div>
        </div>

        <!-- Custom Pagination -->
        <?php if($students->hasPages()): ?>
            <div class="pagination">
                <?php if($students->onFirstPage()): ?>
                    <span class="pagination-previous disabled">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                <?php else: ?>
                    <a href="<?php echo e($students->previousPageUrl()); ?>&classroom_id=<?php echo e($classroom_id); ?>&search=<?php echo e($search); ?>&term=<?php echo e($term); ?>" class="pagination-previous">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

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
        // Fetch subjects for dropdown
        let subjects = [];
        fetch('<?php echo e(url('/subjects')); ?>')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to fetch subjects');
                }
                return response.json();
            })
            .then(data => {
                subjects = data;
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load subjects: ' + error.message,
                    confirmButtonColor: '#1E3A8A',
                });
            });

        function openEditModal(studentId, studentName, regNo, term, classroomId) {
            const modal = document.getElementById('edit-results-modal');
            document.getElementById('modal-student-name').textContent = studentName;
            document.getElementById('modal-student-regno').textContent = regNo;
            document.getElementById('modal-student-id').value = studentId;
            document.getElementById('modal-term').value = term;
            document.getElementById('modal-classroom-id').value = classroomId;

            // Fetch existing results
            fetch(`<?php echo e(url('/student-results')); ?>/${studentId}?term=${encodeURIComponent(term)}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to fetch results');
                    }
                    return response.json();
                })
                .then(results => {
                    const tbody = document.getElementById('results-table-body');
                    tbody.innerHTML = '';
                    results.forEach(result => {
                        addResultRow(result);
                    });
                    modal.style.display = 'flex';
                    // Focus on the first input in the modal
                    const firstInput = modal.querySelector('input, select');
                    if (firstInput) firstInput.focus();
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load results: ' + error.message,
                        confirmButtonColor: '#1E3A8A',
                    });
                });

            // Add click handler for closing modal when clicking outside modal-content
            modal.addEventListener('click', function handler(event) {
                if (event.target === modal) {
                    closeEditModal();
                    modal.removeEventListener('click', handler); // Clean up
                }
            });
        }

        function closeEditModal() {
            const modal = document.getElementById('edit-results-modal');
            modal.style.display = 'none';
            // Clear table to prevent stale data
            document.getElementById('results-table-body').innerHTML = '';
        }

        function addResultRow(result = null) {
            const tbody = document.getElementById('results-table-body');
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>
                    <select name="results[${tbody.children.length}][subject_id]" class="subject-select" required>
                        <option value="">Select Subject</option>
                        ${subjects.map(subject => `<option value="${subject.id}" ${result && result.subject_id == subject.id ? 'selected' : ''}>${subject.name}</option>`).join('')}
                    </select>
                </td>
                <td><input type="number" name="results[${tbody.children.length}][kick_off_test]" value="${result ? result.kick_off_test || 0 : 0}" min="0" max="5" class="score-input" oninput="calculateTotal(this)"></td>
                <td><input type="number" name="results[${tbody.children.length}][weekly_exercise]" value="${result ? result.weekly_exercise || 0 : 0}" min="0" max="5" class="score-input" oninput="calculateTotal(this)"></td>
                <td><input type="number" name="results[${tbody.children.length}][take_home_assignment]" value="${result ? result.take_home_assignment || 0 : 0}" min="0" max="5" class="score-input" oninput="calculateTotal(this)"></td>
                <td><input type="number" name="results[${tbody.children.length}][project]" value="${result ? result.project || 0 : 0}" min="0" max="5" class="score-input" oninput="calculateTotal(this)"></td>
                <td><input type="number" name="results[${tbody.children.length}][mid_term_test]" value="${result ? result.mid_term_test || 0 : 0}" min="0" max="20" class="score-input" oninput="calculateTotal(this)"></td>
                <td><input type="number" name="results[${tbody.children.length}][exam]" value="${result ? result.exam || 0 : 0}" min="0" max="60" class="score-input" oninput="calculateTotal(this)"></td>
                <td><input type="number" name="results[${tbody.children.length}][total_score]" value="${result ? result.total_score || 0 : 0}" readonly class="total-score"></td>
                <td><input type="text" name="results[${tbody.children.length}][grade]" value="${result ? result.grade || '' : ''}" readonly class="grade"></td>
                <td><input type="text" name="results[${tbody.children.length}][remark]" value="${result ? result.remark || '' : ''}" readonly class="remark"></td>
                <td>
                    <input type="hidden" name="results[${tbody.children.length}][id]" value="${result ? result.id || '' : ''}">
                    <button type="button" class="delete-btn" onclick="deleteResultRow(this, '${result ? result.id || '' : ''}')">Delete</button>
                </td>
            `;
            tbody.appendChild(row);
            calculateTotal(row.querySelector('.score-input'));
        }

        function calculateTotal(input) {
            const row = input.closest('tr');
            const kickOff = parseFloat(row.querySelector('[name*="[kick_off_test]"]').value) || 0;
            const weekly = parseFloat(row.querySelector('[name*="[weekly_exercise]"]').value) || 0;
            const assignment = parseFloat(row.querySelector('[name*="[take_home_assignment]"]').value) || 0;
            const project = parseFloat(row.querySelector('[name*="[project]"]').value) || 0;
            const midTerm = parseFloat(row.querySelector('[name*="[mid_term_test]"]').value) || 0;
            const exam = parseFloat(row.querySelector('[name*="[exam]"]').value) || 0;

            // Cap scores
            const cappedKickOff = Math.min(kickOff, 5);
            const cappedWeekly = Math.min(weekly, 5);
            const cappedAssignment = Math.min(assignment, 5);
            const cappedProject = Math.min(project, 5);
            const cappedMidTerm = Math.min(midTerm, 20);
            const cappedExam = Math.min(exam, 60);

            const total = cappedKickOff + cappedWeekly + cappedAssignment + cappedProject + cappedMidTerm + cappedExam;
            row.querySelector('.total-score').value = total.toFixed(2);

            // Grading logic
            let grade, remark;
            if (total >= 90) {
                grade = 'A1';
                remark = 'Excellent';
            } else if (total >= 80) {
                grade = 'A';
                remark = 'Excellent';
            } else if (total >= 70) {
                grade = 'B';
                remark = 'Very Good';
            } else if (total >= 55) {
                grade = 'C';
                remark = 'Credit';
            } else if (total >= 45) {
                grade = 'P';
                remark = 'Pass';
            } else {
                grade = 'F';
                remark = 'Fail';
            }

            row.querySelector('.grade').value = grade;
            row.querySelector('.remark').value = remark;
        }

        function deleteResultRow(button, resultId) {
            if (resultId) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This will permanently delete the result.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#DC2626',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: 'Delete',
                }).then(result => {
                    if (result.isConfirmed) {
                        fetch(`<?php echo e(url('/student-results')); ?>/${resultId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                        })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Failed to delete result');
                                }
                                return response.json();
                            })
                            .then(data => {
                                if (data.success) {
                                    button.closest('tr').remove();
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted',
                                        text: 'Result deleted successfully.',
                                        confirmButtonColor: '#1E3A8A',
                                        timer: 2000,
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: data.message,
                                        confirmButtonColor: '#1E3A8A',
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to delete result: ' + error.message,
                                    confirmButtonColor: '#1E3A8A',
                                });
                            });
                    }
                });
            } else {
                button.closest('tr').remove();
            }
        }

        document.getElementById('edit-results-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const results = [];
            document.querySelectorAll('#results-table-body tr').forEach(row => {
                const result = {
                    id: row.querySelector('[name*="[id]"]').value,
                    subject_id: row.querySelector('[name*="[subject_id]"]').value,
                    kick_off_test: row.querySelector('[name*="[kick_off_test]"]').value,
                    weekly_exercise: row.querySelector('[name*="[weekly_exercise]"]').value,
                    take_home_assignment: row.querySelector('[name*="[take_home_assignment]"]').value,
                    project: row.querySelector('[name*="[project]"]').value,
                    mid_term_test: row.querySelector('[name*="[mid_term_test]"]').value,
                    exam: row.querySelector('[name*="[exam]"]').value,
                    total_score: row.querySelector('[name*="[total_score]"]').value,
                    grade: row.querySelector('[name*="[grade]"]').value,
                    remark: row.querySelector('[name*="[remark]"]').value,
                };
                if (result.subject_id) results.push(result);
            });

            fetch('<?php echo e(url('/student-results/bulk-update')); ?>', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    student_id: document.getElementById('modal-student-id').value,
                    term: document.getElementById('modal-term').value,
                    classroom_id: document.getElementById('modal-classroom-id').value,
                    results: results,
                }),
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to save results');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Saved',
                            text: 'Results updated successfully.',
                            confirmButtonColor: '#1E3A8A',
                            timer: 2000,
                        });
                        closeEditModal();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message,
                            confirmButtonColor: '#1E3A8A',
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to save results: ' + error.message,
                        confirmButtonColor: '#1E3A8A',
                    });
                });
        });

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
<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/student/index.blade.php ENDPATH**/ ?>