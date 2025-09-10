

<?php $__env->startSection('title', 'Results Upload'); ?>

<?php $__env->startSection('content'); ?>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<div class="container max-w-7xl mx-auto px-4 py-8 font-inter">
    <!-- Success/Error Messages -->
    <?php if(session('success') || session('error')): ?>
        <div id="session-message" class="hidden"
             data-success="<?php echo e(session('success')); ?>"
             data-error="<?php echo e(session('error')); ?>">
        </div>
    <?php endif; ?>

    <!-- Teacher Bio Data Form -->
    <div class="bg-gradient-to-br from-white to-gray-50 shadow-xl rounded-xl p-8 mb-8 border-2 border-[#BD5B1F] transform transition-all duration-300 hover:shadow-2xl">
        <h2 class="text-3xl font-extrabold text-[#1E40AF] mb-8 border-b-2 border-[#BD5B1F] pb-4">Add Teacher Bio Data</h2>
        <form action="<?php echo e(route('teachers.store')); ?>" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php echo csrf_field(); ?>
            <div class="relative">
                <input type="text" name="name" id="name" required value="<?php echo e(old('name')); ?>"
                       class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                       placeholder=" ">
                <label for="name"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Name</label>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-1 animate-pulse"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="relative">
                <input type="email" name="email" id="email" required value="<?php echo e(old('email')); ?>"
                       class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                       placeholder=" ">
                <label for="email"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Email</label>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-1 animate-pulse"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="relative">
                <input type="text" name="phone" id="phone" required value="<?php echo e(old('phone')); ?>"
                       class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                       placeholder=" ">
                <label for="phone"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Phone</label>
                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-1 animate-pulse"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="relative">
                <input type="text" name="subject" id="subject" required value="<?php echo e(old('subject')); ?>"
                       class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                       placeholder=" ">
                <label for="subject"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Subject</label>
                <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-1 animate-pulse"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="relative">
                <select name="gender" id="gender" required
                        class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300 appearance-none">
                    <option value="" disabled <?php echo e(old('gender') ? '' : 'selected'); ?>>Select Gender</option>
                    <option value="Male" <?php echo e(old('gender') == 'Male' ? 'selected' : ''); ?>>Male</option>
                    <option value="Female" <?php echo e(old('gender') == 'Female' ? 'selected' : ''); ?>>Female</option>
                    <option value="Other" <?php echo e(old('gender') == 'Other' ? 'selected' : ''); ?>>Other</option>
                </select>
                <label for="gender"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Gender</label>
                <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-1 animate-pulse"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="relative">
                <input type="date" name="dob" id="dob" required value="<?php echo e(old('dob')); ?>"
                       class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                       placeholder=" ">
                <label for="dob"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Date of Birth</label>
                <?php $__errorArgs = ['dob'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-1 animate-pulse"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="md:col-span-2 relative">
                <textarea name="address" id="address" required
                          class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                          placeholder=" "><?php echo e(old('address')); ?></textarea>
                <label for="address"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Address</label>
                <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-1 animate-pulse"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="relative">
                <label for="picture" class="block text-sm font-medium text-gray-700 mb-2">Passport Photo</label>
                <div class="flex items-center space-x-4">
                    <input type="file" name="picture" id="picture" accept="image/jpeg,image/png"
                           class="mt-1 block w-full border-2 border-gray-300 rounded-lg p-2 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300">
                    <img id="picture-preview"
                         src="<?php echo e(old('picture') ?: 'https://e7.pngegg.com/pngimages/456/735/png-clipart-student-computer-icons-school-illustration-student-angle-people.png'); ?>"
                         alt="Passport Preview" class="w-20 h-20 rounded-lg border-2 border-[#BD5B1F] object-cover">
                </div>
                <?php $__errorArgs = ['picture'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-1 animate-pulse"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="md:col-span-2 text-center">
                <button type="submit" style="background:#BD5B1F ! important; color:white;"
                        class="bg-[#BD5B1F ] text-white border-2 border-[#BD5B1F] rounded-lg px-8 py-3 font-semibold text-lg hover:bg-[#BD5B1F] hover:shadow-xl hover:scale-105 transition-all duration-300 transform">Submit Bio Data</button>
            </div>
        </form>
    </div>

    <!-- Teachers Album -->
    <div class="bg-white shadow-lg rounded-lg p-6 border-2 border-[#BD5B1F]">
        <h2 class="text-2xl font-bold text-[#1E40AF] mb-6 border-b-2 border-[#BD5B1F] pb-3">Teachers Album</h2>
        <?php if($teachers->isEmpty()): ?>
            <p class="text-center text-gray-500">No teachers found.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-gradient-to-br from-white to-gray-50 shadow-md rounded-lg p-4 border-2 border-[#BD5B1F] transform transition-all duration-300 hover:shadow-xl hover:scale-105">
                        <img src="<?php echo e($teacher->picture ? Storage::url($teacher->picture) : asset('images/default-passport.jpg')); ?>"
                             alt="<?php echo e($teacher->name); ?>'s Picture" class="w-full h-48 object-cover rounded-lg border-2 border-[#BD5B1F] mb-4">
                        <h3 class="text-lg font-semibold text-[#1E40AF]"><?php echo e($teacher->name); ?></h3>
                        <p class="text-sm text-gray-600"><strong>Email:</strong> <?php echo e($teacher->email); ?></p>
                        <p class="text-sm text-gray-600"><strong>Phone:</strong> <?php echo e($teacher->phone); ?></p>
                        <p class="text-sm text-gray-600"><strong>Subject:</strong> <?php echo e($teacher->subject); ?></p>
                        <p class="text-sm text-gray-600"><strong>Gender:</strong> <?php echo e($teacher->gender); ?></p>
                        <p class="text-sm text-gray-600"><strong>DOB:</strong> <?php echo e(\Carbon\Carbon::parse($teacher->dob)->format('d M Y')); ?></p>
                        <p class="text-sm text-gray-600"><strong>Address:</strong> <?php echo e(Str::limit($teacher->address, 50)); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .object-cover {
        object-fit: cover;
    }

    /* Floating label styles */
    .peer:focus ~ label,
    .peer:not(:placeholder-shown) ~ label {
        top: -2.5rem;
        font-size: 0.75rem;
        color: #BD5B1F;
    }

    /* Enhanced responsive design */
    @media screen and (max-width: 768px) {
        .container {
            padding: 1rem;
        }

        .text-3xl {
            font-size: 1.75rem;
        }

        button {
            padding: 0.75rem 2rem;
            font-size: 1rem;
        }

        .grid-cols-2 {
            grid-template-columns: 1fr;
        }
    }

    @media screen and (max-width: 640px) {
        .text-2xl {
            font-size: 1.5rem;
        }

        .grid-cols-3, .grid-cols-4 {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }
    }

    @media print {
        .container {
            padding: 0;
            max-width: 100%;
        }

        .bg-white, .bg-gradient-to-br {
            background: none;
            box-shadow: none;
            border: none;
        }

        form {
            display: none;
        }

        .grid > div {
            border: 0.5px solid #000;
            page-break-inside: avoid;
        }

        .grid img {
            width: 80px;
            height: 80px;
        }

        .grid h3 {
            color: #000;
            font-size: 0.85rem;
        }

        .grid p {
            font-size: 0.65rem;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Image preview for passport photo
    document.getElementById('picture').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('picture-preview');
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = '<?php echo e(asset('images/default-passport.jpg')); ?>';
        }
    });

    // SweetAlert2 for session messages
    document.addEventListener('DOMContentLoaded', function() {
        const sessionMessage = document.getElementById('session-message');
        if (sessionMessage) {
            const success = sessionMessage.dataset.success;
            const error = sessionMessage.dataset.error;

            if (success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: success,
                    confirmButtonColor: '#1E40AF',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: true,
                    backdrop: `
                        rgba(0,0,123,0.4)
                        url("https://sweetalert2.github.io/images/nyan-cat.gif")
                        left top
                        no-repeat
                    `
                });
            } else if (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error,
                    confirmButtonColor: '#1E40AF',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: true
                });
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/teacher/teachers.blade.php ENDPATH**/ ?>