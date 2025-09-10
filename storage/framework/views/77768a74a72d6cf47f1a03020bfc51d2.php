

<?php $__env->startSection('title', 'Results Upload'); ?>

<?php $__env->startSection('content'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-blue: #222CA7;
            --primary-brown: #A2522B;
            --white: #FFFFFF;
            --grey: #F5F5F5;
            --dark-grey: #4B4B4B;
            --shadow: rgba(0, 0, 0, 0.1);
            --font-family: 'Inter', sans-serif;
            --transition: all 0.3s ease;
        }

        body {
            font-family: var(--font-family);
            background: var(--grey);
            margin: 0;
            padding: 0;
            color: var(--dark-grey);
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
            min-height: calc(100vh - 4rem);
        }

        .welcome-section {
            background: var(--white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px var(--shadow);
            margin-bottom: 2rem;
            text-align: center;
            transition: var(--transition);
        }

        .welcome-section:hover {
            transform: translateY(-4px);
        }

        .section-card {
            background: var(--white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px var(--shadow);
            margin-bottom: 2rem;
            transition: var(--transition);
        }

        .section-card:hover {
            transform: translateY(-4px);
        }

        .section-title {
            color: var(--primary-blue);
            font-size: 1.75rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--dark-grey);
            margin-bottom: 0.5rem;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--primary-brown);
            border-radius: 8px;
            font-size: 0.9rem;
            color: var(--dark-grey);
            background: var(--white);
            transition: var(--transition);
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(34, 44, 167, 0.2);
        }

        .form-input:hover, .form-select:hover, .form-textarea:hover {
            border-color: var(--primary-blue);
        }

        .form-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: var(--primary-brown);
            color: var(--white);
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }

        .form-button:hover {
            background: var(--primary-blue);
            transform: translateY(-2px);
        }

        .form-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .table-container {
            overflow-x: auto;
            margin-top: 1.5rem;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: var(--white);
            border-radius: 8px;
            overflow: hidden;
        }

        .table th, .table td {
            padding: 1rem;
            text-align: left;
            font-size: 0.9rem;
        }

        .table th {
            background: var(--primary-blue);
            color: var(--white);
            font-weight: 600;
        }

        .table td {
            border-bottom: 1px solid var(--grey);
        }

        .table tr:hover {
            background: rgba(162, 82, 43, 0.1);
        }

        .table a {
            color: var(--primary-blue);
            text-decoration: none;
            transition: var(--transition);
        }

        .table a:hover {
            text-decoration: underline;
            color: var(--primary-brown);
        }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .quick-link {
            background: var(--white);
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--dark-grey);
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 0 2px 8px var(--shadow);
        }

        .quick-link:hover {
            background: var(--primary-brown);
            color: var(--white);
            transform: translateY(-4px);
        }

        .error-message {
            color: #EF4444;
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        .no-data {
            color: var(--dark-grey);
            font-size: 0.9rem;
            text-align: center;
            margin-top: 1rem;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .welcome-section {
                padding: 1.5rem;
            }

            .section-card {
                padding: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            .quick-links {
                grid-template-columns: 1fr;
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <main class="dashboard-container">
        <!-- Welcome Section -->
        <section class="welcome-section animate-fade-in">
            <h6 class="text-[#222CA7] font-semibold text-sm sm:text-base">Teacher Dashboard</h6>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#070304] mb-3">Welcome, <?php echo e(Auth::guard('teacher')->user()->name ?? 'Teacher'); ?></h1>
            <p class="text-[#222CA7] text-sm sm:text-base">School: Hidden Treasures High School, Okwojo Ngwo, Enugu State</p>
        </section>

        <!-- Curriculum Upload Section -->
        <section class="section-card" id="curriculum">
            <h3 class="section-title">Upload Curriculum</h3>
            <form action="<?php echo e(route('curriculum.store')); ?>" method="POST" enctype="multipart/form-data" id="curriculum-form" class="space-y-5">
                <?php echo csrf_field(); ?>
                <div class="form-group animate-fade-in">
                    <label for="curriculum_file" class="form-label">Curriculum File (PDF)</label>
                    <input type="file" id="curriculum_file" name="curriculum_file" accept=".pdf" required class="form-input">
                    <?php $__errorArgs = ['curriculum_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="error-message"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group animate-fade-in">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="text" id="subject" name="subject" placeholder="e.g., Mathematics" required class="form-input" value="<?php echo e(old('subject')); ?>">
                    <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="error-message"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <input type="hidden" name="teacher_name" value="<?php echo e(Auth::guard('teacher')->user()->name ?? ''); ?>">
                <button type="submit" class="form-button" id="curriculum-submit-btn">
                    <span>Upload Curriculum</span>
                    <i class="fas fa-spinner fa-spin hidden" id="curriculum-spinner"></i>
                </button>
            </form>
            <div class="table-container">
                <h5 class="text-lg font-semibold text-[#222CA7] mb-4">Uploaded Curricula</h5>
                <?php if(isset($curricula) && $curricula->isNotEmpty()): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>File</th>
                                <th>Uploaded By</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $curricula; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $curriculum): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($curriculum->subject); ?></td>
                                    <td><a href="<?php echo e(asset('storage/curricula/' . $curriculum->file)); ?>" target="_blank">View</a></td>
                                    <td><?php echo e($curriculum->teacher_name); ?></td>
                                    <td><?php echo e($curriculum->created_at->format('d M, Y')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="no-data">No curricula uploaded yet.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Quick Links Section -->
        <section class="section-card">
            <h3 class="section-title">Quick Links</h3>
            <div class="quick-links">
                <a href="/teacher/students" class="quick-link">Student Profiles</a>
                <a href="/teacher/schedules" class="quick-link">View Schedules</a>
                <a href="#e-learning" class="quick-link">E-Learning Portal</a>
            </div>
        </section>
    </main>

    <script>
        // Form submission handling with SweetAlert2
        document.querySelectorAll('#curriculum-form, #results-form, #elearning-form').forEach(form => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formId = form.id;
                const submitBtn = form.querySelector('.form-button');
                const spinner = form.querySelector('.fa-spinner');
                submitBtn.disabled = true;
                spinner.classList.remove('hidden');

                try {
                    const formData = new FormData(form);
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        }
                    });

                    const result = await response.json();

                    if (response.ok) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: result.message || 'Operation completed successfully!',
                            confirmButtonColor: '#222CA7',
                            timer: 2000,
                            timerProgressBar: true
                        }).then(() => {
                            window.location.reload(); // Refresh to show updated data
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Something went wrong!',
                            confirmButtonColor: '#222CA7'
                        });
                    }
                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred. Please try again.',
                        confirmButtonColor: '#222CA7'
                    });
                } finally {
                    submitBtn.disabled = false;
                    spinner.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/teacher/curi.blade.php ENDPATH**/ ?>