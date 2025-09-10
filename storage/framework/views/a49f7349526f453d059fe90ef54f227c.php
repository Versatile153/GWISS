

<?php $__env->startSection('title', 'Student Portal'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* Prevent horizontal scroll */
    html, body {
        overflow-x: hidden;
        width: 100%;
        margin: 0;
        padding: 0;
    }
    .container-fluid, .container, .carousel, .carousel-inner, .carousel-item, img {
        max-width: 100% !important;
        width: 100% !important;
        box-sizing: border-box;
    }
    .carousel-item img {
        object-fit: cover;
        height: 100vh;
        width: 100%;
    }
    /* Navbar logo adjustments */
    .navbar-brand img {
        max-width: 40px !important;
        max-height: 40px !important;
        width: auto;
        height: auto;
    }
    .navbar-brand h2 {
        font-size: 1.5rem;
        margin: 0;
        white-space: nowrap;
    }
    .navbar {
        padding-left: 8px !important;
        padding-right: 8px !important;
    }
    /* Carousel section with background image */
    .carousel-section {
        position: relative;
        background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.75)), url('https://i.imgur.com/DTRs2S7.jpeg') no-repeat center center;
        background-size: cover;
        padding: 20px 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }
    .watermark {
        z-index: 1;
        opacity: 0.05;
    }
    /* Form and portal section adjustments */
    .form-control {
        width: 100%;
        box-sizing: border-box;
    }
    .alert {
        font-size: 0.95rem;
    }
    @media (max-width: 767.98px) {
        .carousel-section {
            min-height: 80vh;
        }
        .carousel-item {
            margin-top: -10px !important;
            height: 80vh;
        }
        .carousel-inner .row {
            margin-top: 4rem !important;
            padding: 0 8px !important;
        }
        .carousel-item h5 {
            font-size: 1.1rem !important;
        }
        .carousel-item h1 {
            font-size: 1.8rem !important;
        }
        .carousel-item p {
            font-size: 0.95rem !important;
        }
        .carousel-item .btn {
            font-size: 0.85rem !important;
            padding: 0.6rem 1.2rem !important;
        }
        #portal {
            padding-left: 8px !important;
            padding-right: 8px !important;
        }
        #portal h1 {
            font-size: 1.7rem !important;
        }
        #portal h2 {
            font-size: 1.5rem !important;
        }
        #portal h5 {
            font-size: 1.2rem !important;
        }
        #portal p, #portal li, #portal .alert, #portal .form-label {
            font-size: 0.95rem !important;
        }
        .section-title {
            font-size: 0.95rem !important;
        }
        .watermark {
            font-size: 1.8rem !important;
            opacity: 0.08 !important;
        }
        /* Ensure images and form elements don't overflow */
        .carousel-item img, #portal img {
            max-width: 100% !important;
            width: 100% !important;
            height: auto !important;
        }
        .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        /* Navbar logo on mobile */
        .navbar-brand img {
            max-width: 32px !important;
            max-height: 32px !important;
        }
        .navbar-brand h2 {
            font-size: 1.1rem;
        }
        .navbar {
            padding: 6px 4px !important;
        }
    }
</style>

<!-- Carousel Start -->
<div class="container-fluid p-0 mb-5 carousel-section">
    <div class="watermark">Hidden Treasures</div>
    <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active position-relative">
                <img class="img-fluid w-100" src="https://i.imgur.com/DTRs2S7.jpeg" alt="Classroom" onerror="this.src='https://via.placeholder.com/1200x500?text=Classroom'">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.75);">
                    <div class="container">
                        <div class="row justify-content-start mt-2 mt-md-4">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white">Student Portal</h1>
                                <p class="fs-5 text-white mb-4 pb-2">The Hidden Treasures High School Student Portal is your one-stop destination for managing your academic journey. Access results, profiles, library resources, and more, anytime, anywhere.</p>
                                <a href="#portal" class="btn btn-primary py-md-3 px-md-5 me-3">Log In Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item position-relative">
                <img class="img-fluid w-100" src="https://i.imgur.com/nWWMkAk.jpeg" alt="Science Lab" onerror="this.src='https://via.placeholder.com/1200x500?text=Science+Lab'">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.75);">
                    <div class="container">
                        <div class="row justify-content-start mt-2 mt-md-4">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white">Empowering Education</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Our portal provides seamless access to educational resources, enabling students to stay connected and excel in their studies.</p>
                                <a href="#portal" class="btn btn-primary py-md-3 px-md-5 me-3">Explore Portal</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Carousel Controls -->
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
                    <li class="mb-2">Enter your registration number in the provided field.</li>
                    <li class="mb-2">Enter your password in the designated field.</li>
                    <li class="mb-2">If the credentials are correct, you will gain access to the portal.</li>
                    <li class="mb-2">Navigate the menu on the left to access services like Profile, Results, or Library.</li>
                    <li class="mb-2">Always log out when you are done using the portal.</li>
                </ul>
                <p class="mt-4">For assistance, contact <a href="mailto:support@hiddentreasures.sch.ng">support@hiddentreasures.sch.ng</a> or WhatsApp +234 909 925 6743.</p>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-4">Student Login</h1>
                <form id="loginForm" action="/student/login" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger text-center mb-4">
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>
                    <div class="mb-4">
                        <label for="registration_number" class="form-label"><h5>Registration Number</h5></label>
                        <input type="text" class="form-control py-3" id="registration_number" name="registration_number" 
                               placeholder="Registration Number" value="<?php echo e(old('registration_number')); ?>" required>
                        <?php $__errorArgs = ['registration_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="alert alert-danger mt-2">
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <input type="hidden" name="school" value="hiddentreasures">
                    <button type="submit" class="btn btn-primary py-md-3 px-md-5 me-3">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Portal Login End -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/front/portal.blade.php ENDPATH**/ ?>