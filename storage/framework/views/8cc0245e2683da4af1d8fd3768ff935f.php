

<?php $__env->startSection('title', 'Results Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1E40AF;
            --primary-brown: #8B4513;
            --white: #FFFFFF;
            --grey: #F1F5F9;
            --dark-grey: #1F2937;
            --shadow: rgba(0, 0, 0, 0.12);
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

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
            position: relative;
            z-index: 1;
        }

        .center-container {
            display: flex;
            flex-direction: column;
            gap: 3rem;
        }

        .info-cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 6px 16px var(--shadow);
            display: flex;
            align-items: center;
            gap: 1.5rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue), var(--primary-brown));
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .card i {
            font-size: 2.5rem;
            color: var(--primary-blue);
            transition: var(--transition);
        }

        .card:hover i {
            transform: scale(1.1);
        }

        .info-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-grey);
        }

        .info-type {
            font-size: 1rem;
            color: var(--primary-brown);
            font-weight: 500;
        }

        .content-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2.5rem;
        }

        .order {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 6px 16px var(--shadow);
            transition: var(--transition);
            position: relative;
            animation: zoomIn 0.6s ease-out;
        }

        .order:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .card-head-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            text-shadow: 0 1px 2px var(--shadow);
        }

        .card-description {
            font-size: 0.95rem;
            color: var(--dark-grey);
            opacity: 0.8;
        }

        .card-icon-container i {
            font-size: 1.3rem;
            color: var(--primary-brown);
            margin-left: 0.75rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .card-icon-container i:hover {
            color: var(--primary-blue);
            transform: scale(1.2);
        }

        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            background: var(--white);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            font-size: 0.95rem;
            max-width: 250px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        th {
            background: var(--primary-blue);
            color: var(--white);
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        td {
            border-bottom: 2px solid var(--grey);
        }

        tr {
            transition: var(--transition);
        }

        tr:hover {
            background: rgba(139, 69, 19, 0.15);
            transform: scale(1.01);
        }

        .status {
            padding: 0.4rem 0.8rem;
            border-radius: 12px;
            font-size: 0.85rem;
            text-decoration: none;
            transition: var(--transition);
        }

        .status.completed {
            background: #22C55E;
            color: var(--white);
        }

        .status:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .no-data {
            text-align: center;
            padding: 1.5rem;
            color: var(--dark-grey);
            font-size: 1rem;
        }

        td img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-right: 0.75rem;
            vertical-align: middle;
            border: 2px solid var(--primary-blue);
        }

        .employee-details {
            display: inline-block;
            vertical-align: middle;
        }

        .employee-name {
            font-weight: 600;
            color: var(--dark-grey);
        }

        .employee-job {
            font-size: 0.85rem;
            color: var(--primary-brown);
        }

        @media (max-width: 768px) {
            .container {
                padding: 2rem 1rem;
            }

            .content-container {
                grid-template-columns: 1fr;
            }

            .info-cards-container {
                grid-template-columns: 1fr;
            }

            th, td {
                padding: 0.75rem;
                font-size: 0.9rem;
                max-width: 180px;
            }

            .watermark {
                font-size: 5rem;
            }
        }

        @media (max-width: 640px) {
            th, td {
                font-size: 0.85rem;
                max-width: 120px;
            }

            .card {
                padding: 1.5rem;
            }

            .info-number {
                font-size: 1.75rem;
            }

            .card-head-text {
                font-size: 1.25rem;
            }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="watermark">Results Dashboard</div>
    <main class="container">
        <div class="center-container">
            <!-- Info Cards -->
            <div class="info-cards-container">
                <main class="card">
                    <i class="fas fa-calendar-check"></i>
                    <span class="text">
                        <h3 class="info-number"><?php echo e($teacherCount); ?></h3>
                        <p class="info-type">Teachers</p>
                    </span>
                </main>
                <main class="card">
                    <i class="fas fa-users"></i>
                    <span class="text">
                        <h3 class="info-number"><?php echo e($studentCount); ?></h3>
                        <p class="info-type">Students</p>
                    </span>
                </main>
                <main class="card">
                    <i class="fas fa-sort-numeric-up"></i>
                    <span class="text">
                        <h3 class="info-number"><?php echo e($resultCount); ?></h3>
                        <p class="info-type">Result Count</p>
                    </span>
                </main>
            </div>

            <div class="content-container">
                <!-- New Students -->
                <div class="order">
                    <span class="card-header">
                        <span>
                            <h3 class="card-head-text">New Students</h3>
                            <p class="card-description">All Terms</p>
                        </span>
                        <span class="card-icon–container">
                            <i class="fas fa-search"></i>
                            <i class="fas fa-filter"></i>
                        </span>
                    </span>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Class</th>
                                    <th>Subjects</th>
                                    <th>Results</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $students->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <img src="https://cdn.pixabay.com/photo/2019/08/11/18/59/icon-4399701_1280.png" alt="<?php echo e($student->name); ?>" />
                                            <span class="employee-details">
                                                <p class="employee-name"><?php echo e($student->name); ?></p>
                                                <p class="employee-job"><?php echo e($student->reg_no); ?></p>
                                            </span>
                                        </td>
                                        <td><?php echo e($student->classroom ? $student->classroom->name : 'N/A'); ?></td>
                                        <td><?php echo e($student->results->pluck('subject.name')->unique()->implode(', ') ?: 'None'); ?></td>
                                        <td><a href="<?php echo e(route('teacher.results.show', $student->id)); ?>" class="status completed">View</a></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php if($students->isEmpty()): ?>
                                    <tr>
                                        <td colspan="4" class="no-data">No students found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Top Performers -->
                <div class="order">
                    <div class="card-header">
                        <span>
                            <h3 class="card-head-text">Top Performers</h3>
                            <p class="card-description">Best Students</p>
                        </span>
                        <span class="card-icon-container">
                            <i class="fas fa-search"></i>
                            <i class="fas fa-filter"></i>
                        </span>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Class</th>
                                    <th>Average Score</th>
                                    <th>Subjects</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $topPerformers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $performer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <img src="https://cdn.pixabay.com/photo/2019/08/11/18/59/icon-4399701_1280.png" alt="<?php echo e($performer['name']); ?>" />
                                            <span class="employee-details">
                                                <p class="employee-name"><?php echo e($performer['name']); ?></p>
                                                <p class="employee-job">Student</p>
                                            </span>
                                        </td>
                                        <td><?php echo e($performer['classroom']); ?></td>
                                        <td><?php echo e($performer['average_score']); ?></td>
                                        <td><?php echo e($performer['subjects'] ?: 'None'); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php if($topPerformers->isEmpty()): ?>
                                    <tr>
                                        <td colspan="4" class="no-data">No top performers found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/teacher/dashboard.blade.php ENDPATH**/ ?>