

<?php $__env->startSection('title', 'Staff Portal'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div class="watermark">Hidden Treasures</div>
        <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active position-relative">
                    <img class="img-fluid w-100" src="https://i.imgur.com/vUgBipY.jpeg" alt="School Building" style="object-fit: cover; height: 100vh;" onerror="this.src='https://via.placeholder.com/1200x500?text=School+Building'">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.75);">
                        <div class="container">
                            <div class="row justify-content-start mt-4 mt-sm-0">
                                <div class="col-sm-10 col-lg-8">
                                    <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                    <h1 class="display-3 text-white">Staff Portal</h1>
                                    <p class="fs-5 text-white mb-4 pb-2">The Hidden Treasures High School Staff Portal is your centralized hub for managing administrative and academic tasks. Access profiles, schedules, e-Learning resources, and more, anytime, anywhere.</p>
                                    <a href="#portal" class="btn btn-primary py-md-3 px-md-5 me-3">Log In Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item position-relative">
                    <img class="img-fluid w-100" src="https://i.imgur.com/0G8EC6B.jpeg" alt="Science Lab" style="object-fit: cover; height: 100vh;" onerror="this.src='https://via.placeholder.com/1200x500?text=Science+Lab'">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.75);">
                        <div class="container">
                            <div class="row justify-content-start mt-4 mt-sm-0">
                                <div class="col-sm-10 col-lg-8">
                                    <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                    <h1 class="display-3 text-white">Streamlined Management</h1>
                                    <p class="fs-5 text-white mb-4 pb-2">Our Staff Portal empowers educators and administrators with tools to enhance teaching, track progress, and manage school operations efficiently.</p>
                                    <a href="#portal" class="btn btn-primary py-md-3 px-md-5 me-3">Access Portal</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Portal Login Start -->
    <div class="container-fluid py-5" id="portal">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">Access Our Portal</h6>
                    <h2 class="mb-4">Steps to Follow</h2>
                    <ul class="list-unstyled">
                        <li class="mb-2">Enter your username in the provided field.</li>
                        <li class="mb-2">Enter your password in the designated field.</li>
                        <li class="mb-2">If the credentials are correct, you will gain access to the portal.</li>
                        <li class="mb-2">Navigate the menu on the left to access services like Profile, Schedules, or e-Learning.</li>
                        <li class="mb-2">Always log out when you are done using the portal.</li>
                    </ul>
                    <p class="mt-4">For assistance, contact <a href="mailto:support@hiddentreasures.sch.ng">support@hiddentreasures.sch.ng</a> or WhatsApp +234 909 925 6743.</p>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
    <h1 class="mb-4">Staff Login</h1>
    <form id="loginForm" action="<?php echo e(route('teacher.login')); ?>" method="POST">
    <?php echo csrf_field(); ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="mb-4">
        <label for="teacher_name" class="form-label"><h5>Your Name (Optional)</h5></label>
        <input type="text" class="form-control py-3" id="teacher_name" name="teacher_name" placeholder="Enter your full name" value="<?php echo e(old('teacher_name')); ?>">
    </div>

    <div class="mb-4">
        <label for="username" class="form-label"><h5>Username</h5></label>
        <input type="text" class="form-control py-3 <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="username" name="username" placeholder="Username" required value="<?php echo e(old('username')); ?>">
        <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-4">
        <label for="password" class="form-label"><h5>Password</h5></label>
        <input type="password" class="form-control py-3 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="password" name="password" placeholder="Password" required>
        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <button type="submit" class="btn btn-primary py-md-3 px-md-5 me-3">Login</button>
    <input type="hidden" name="school" value="hiddentreasures">
</form>

</div>
            </div>
        </div>
    </div>
    <!-- Portal Login End -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/front/staff.blade.php ENDPATH**/ ?>