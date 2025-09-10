

<?php $__env->startSection('title', 'Students Database'); ?>

<?php $__env->startSection('content'); ?>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .table-auto th, .table-auto td {
            border: 1px solid #e2e8f0;
            padding: 0.75rem;
        }
        .table-auto tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .table-auto tr:hover {
            background-color: #edf2f7;
        }
        .success {
            background-color: #d1fae5;
            border-color: #10b981;
            color: #065f46;
        }
        .warning {
            background-color: #fef3c7;
            border-color: #f59e0b;
            color: #92400e;
        }
        .count {
            background-color: #e0f2fe;
            border-color: #0284c7;
            color: #1e3a8a;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background: #ffffff;
            border-radius: 12px;
            padding: 2rem;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            border: 2px solid #BD5B1F;
        }
        .modal-content h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1E40AF;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            font-size: 1rem;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 0.5rem;
            display: block;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #EDF2F7;
            border-radius: 8px;
            font-size: 1rem;
            color: #1F2937;
            font-family: 'Inter', sans-serif;
        }
        .btn-custom {
            padding: 0.8rem 2rem;
            margin: 0 1rem;
            background: linear-gradient(to right, #1E40AF, #3B82F6);
            color: #ffffff;
            border: 2px solid #BD5B1F;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s ease;
        }
        .btn-custom:hover {
            background: linear-gradient(to right, #BD5B1F, #E6955A);
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(189, 91, 31, 0.4);
        }
        @media (max-width: 640px) {
            .table-auto th, .table-auto td {
                font-size: 0.875rem;
                padding: 0.5rem;
            }
            .table-auto thead {
                display: none;
            }
            .table-auto tr {
                display: block;
                margin-bottom: 1rem;
                border-bottom: 2px solid #e2e8f0;
            }
            .table-auto td {
                display: flex;
                justify-content: space-between;
                border: none;
            }
            .table-auto td::before {
                content: attr(data-label);
                font-weight: bold;
            }
            .table-auto td.actions {
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
            }
            .modal-content {
                width: 90%;
                padding: 1.5rem;
            }
        }
    </style>

    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Header with Back Button -->
       <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <!-- Left section: Back button and title -->
    <div class="flex items-center space-x-3">
        <a href="<?php echo e(route('student.dashboard')); ?>" class="text-indigo-600 hover:text-indigo-800 transition-colors duration-200" aria-label="Go back to dashboard">
            <i class="fas fa-arrow-left text-2xl"></i>
        </a>
        <h2 class="text-xl md:text-3xl font-bold text-gray-800">Students Database</h2>
    </div>

    <!-- Right section: Button -->
    <button class="btn-custom w-full md:w-auto" onclick="openModal()">Edit Report Settings</button>
</div>


        <!-- Bulk Gender Update Form -->
        <?php if(!$students->isEmpty()): ?>
            <form id="bulk-update-form" action="<?php echo e(route('student.bulk_update_gender')); ?>" method="POST" class="mb-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <div class="flex items-center space-x-4">
                    <label for="bulk_gender" class="text-gray-700 font-medium">Set Gender for Selected:</label>
                    <select name="gender" id="bulk_gender" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2">
                        <option value="">None</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 transition-colors duration-200" aria-label="Update selected students' gender">
                        <i class="fas fa-save mr-2"></i> Update Gender
                    </button>
                </div>
            </form>
        <?php endif; ?>

        <!-- Filters -->
        <form method="GET" action="<?php echo e(route('all')); ?>" class="mb-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="flex flex-col">
                    <label for="class_id" class="text-gray-700 font-medium mb-1">Class</label>
                    <select name="class_id" id="class_id" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 w-full" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($classroom->id); ?>" <?php echo e($classId == $classroom->id ? 'selected' : ''); ?>><?php echo e($classroom->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="flex flex-col">
                    <label for="name" class="text-gray-700 font-medium mb-1">Name</label>
                    <input type="text" name="name" id="name" value="<?php echo e($name ?? ''); ?>" placeholder="Enter student name" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 w-full" aria-label="Filter by name">
                </div>
                <div class="flex flex-col">
                    <label for="reg_no" class="text-gray-700 font-medium mb-1">Reg. Number</label>
                    <input type="text" name="reg_no" id="reg_no" value="<?php echo e($regNo ?? ''); ?>" placeholder="Enter reg. number" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 w-full" aria-label="Filter by reg. number">
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 transition-colors duration-200 w-full sm:w-auto" aria-label="Apply filters">
                        <i class="fas fa-filter mr-2"></i> Filter
                    </button>
                    <a href="<?php echo e(route('all')); ?>" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 focus:ring-2 focus:ring-gray-500 transition-colors duration-200 w-full sm:w-auto" aria-label="Reset filters">
                        <i class="fas fa-undo mr-2"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <!-- Student Count -->
        <div class="count border-l-4 p-4 mb-6 rounded-r-lg shadow-sm">
            <i class="fas fa-users mr-2"></i>
            <strong>Total Students<?php echo e($selectedClassName ? ' in ' . $selectedClassName : ''); ?>:</strong> <?php echo e($studentCount); ?>

        </div>

        <!-- Students Table -->
        <?php if($students->isEmpty()): ?>
            <p class="text-gray-600 text-center text-lg">No students found for the selected filters.</p>
        <?php else: ?>
            <div class="bg-white p-6 rounded-lg shadow-lg w-full overflow-x-auto">
                <table class="table-auto w-full">
                    <thead>
                        <tr class="bg-indigo-100 text-indigo-900">
                            <th class="px-4 py-2">
                                <input type="checkbox" id="select-all" aria-label="Select all students">
                            </th>
                            <th class="px-4 py-2">Name</th>
                            <th class="px-4 py-2">Reg. Number</th>
                            <th class="px-4 py-2">Classroom</th>
                            <th class="px-4 py-2">Gender</th>
                            <th class="px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr key="<?php echo e($student->id); ?>">
                                <td data-label="Select" class="text-center">
                                    <input type="checkbox" name="student_ids[]" value="<?php echo e($student->id); ?>" form="bulk-update-form" class="student-checkbox" aria-label="Select <?php echo e($student->name); ?>">
                                </td>
                                <td data-label="Name"><?php echo e($student->name); ?></td>
                                <td data-label="Reg. Number"><?php echo e($student->reg_no ?? $student->id); ?></td>
                                <td data-label="Classroom"><?php echo e($student->classroom ? $student->classroom->name : 'N/A'); ?></td>
                                <td data-label="Gender"><?php echo e(ucfirst($student->gender) ?? 'N/A'); ?></td>
                                <td data-label="Actions" class="actions">
                                   
                                    <form action="<?php echo e(route('student.update_gender', $student->id)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <select name="gender" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-1" onchange="this.form.submit()">
                                            <option value="" <?php echo e(is_null($student->gender) ? 'selected' : ''); ?>>None</option>
                                            <option value="male" <?php echo e($student->gender == 'male' ? 'selected' : ''); ?>>Male</option>
                                            <option value="female" <?php echo e($student->gender == 'female' ? 'selected' : ''); ?>>Female</option>
                                        </select>
                                    </form>
                                    <form action="<?php echo e(route('student.destroy', $student->id)); ?>" method="POST" class="inline delete-form">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="bg-red-600 text-white px-2 py-1 rounded-md hover:bg-red-700 focus:ring-2 focus:ring-red-500 transition-colors duration-200" aria-label="Delete student">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <!-- Modal for Editing Report Settings -->
        <div id="report-settings-modal" class="modal">
            <div class="modal-content">
                <h3>Edit Report Settings</h3>
                <form id="report-settings-form" action="<?php echo e(route('student.update_global_report_settings')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <div class="form-group">
                        <label for="term_id">Term</label>
                        <select id="term_id" name="term_id" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 w-full">
                            <?php $__currentLoopData = \App\Models\Term::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($term->id); ?>"><?php echo e($term->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="session">Session</label>
                        <input type="text" id="session" name="session" value="2024/2025" placeholder="Enter session (e.g., 2024/2025)">
                    </div>
                    <div class="form-group">
                        <label for="next_term_begins">Next Term Begins</label>
                        <input type="date" id="next_term_begins" name="next_term_begins" value="<?php echo e(now()->addMonths(3)->format('Y-m-d')); ?>">
                    </div>
                    <div class="btn-container">
                        <button type="submit" class="btn-custom">Save Changes</button>
                        <button type="button" class="btn-custom" onclick="closeModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Handle delete confirmation
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const form = this;
                    Swal.fire({
                        title: 'Are you sure?',
                        text: `You are about to delete ${form.closest('tr').querySelector('[data-label="Name"]').textContent}. This action cannot be undone.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // Handle bulk update form submission
            document.getElementById('bulk-update-form').addEventListener('submit', function (e) {
                e.preventDefault();
                const form = this;
                const selectedStudents = Array.from(document.querySelectorAll('.student-checkbox')).filter(cb => cb.checked);
                if (selectedStudents.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Students Selected',
                        text: 'Please select at least one student to update.',
                        confirmButtonColor: '#3085d6'
                    });
                    return;
                }
                const gender = form.querySelector('#bulk_gender').value || 'None';
                Swal.fire({
                    title: 'Confirm Bulk Update',
                    text: `Are you sure you want to set the gender to "${gender}" for ${selectedStudents.length} selected student(s)?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, update!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Show session-based alerts
            <?php if(session('success')): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '<?php echo e(session('success')); ?>',
                    confirmButtonColor: '#3085d6'
                });
            <?php endif; ?>
            <?php if(session('error')): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '<?php echo e(session('error')); ?>',
                    confirmButtonColor: '#3085d6'
                });
            <?php endif; ?>

            // Handle select all checkbox
            const selectAllCheckbox = document.getElementById('select-all');
            const studentCheckboxes = document.querySelectorAll('.student-checkbox');
            selectAllCheckbox.addEventListener('change', function () {
                studentCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });

            // Modal functions
            window.openModal = function() {
                document.getElementById('report-settings-modal').style.display = 'flex';
            };

            window.closeModal = function() {
                document.getElementById('report-settings-modal').style.display = 'none';
            };

            // Handle report settings form submission
            document.getElementById('report-settings-form').addEventListener('submit', function (e) {
                e.preventDefault();
                const form = this;
                const termName = form.querySelector('#term_id').options[form.querySelector('#term_id').selectedIndex].text;
                Swal.fire({
                    title: 'Confirm Changes',
                    text: `These changes will apply to all students for ${termName}. Are you sure?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, save!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/all.blade.php ENDPATH**/ ?>