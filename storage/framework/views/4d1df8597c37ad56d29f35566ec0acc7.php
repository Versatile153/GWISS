

<?php $__env->startSection('title', 'Careers at Hidden Treasures'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        /* Scoped CSS for improved career page */
        :root {
            --primary: #0d6efd;
            --secondary: #6c757d;
            --dark: #212529;
            --light: #f8f9fa;
            --accent: #28a745;
        }
        body {
            font-family: 'Roboto', sans-serif;
        }
        h1, h2, h3, h5 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
        }
        .py-6 {
            padding-top: 4rem !important;
            padding-bottom: 4rem !important;
        }
        /* Hero Section */
        .hero-section {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.6)), url('https://www.raymondgeddes.com/cdn/shop/articles/best-classroom-size.jpg?v=1682075794') center/cover no-repeat;
            color: white;
        }
        .hero-section .hero-content {
            max-width: 600px;
            width: 90%;
            margin: 0 auto;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(5px);
            padding: 2rem;
            border-radius: 12px;
        }
        .hero-section h1 {
            font-size: clamp(2rem, 6vw, 3.5rem);
            line-height: 1.2;
        }
        .hero-section p {
            font-size: clamp(1rem, 3vw, 1.2rem);
            line-height: 1.7;
        }
        .hero-section .btn {
            padding: 1rem 2.5rem;
            font-size: clamp(0.9rem, 2.5vw, 1rem);
            transition: transform 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
        }
        .hero-section .btn:hover {
            transform: scale(1.05);
            background-color: #0056b3;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        }
        /* Open Positions Section */
        .positions-section .accordion-item {
            border: none;
            margin-bottom: 1rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .positions-section .accordion-button {
            font-size: clamp(1.1rem, 2.5vw, 1.25rem);
            padding: 1.25rem;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        .positions-section .accordion-button:not(.collapsed) {
            background-color: var(--primary);
            color: white;
            border-radius: 8px 8px 0 0;
        }
        .positions-section .accordion-body {
            padding: 2rem;
            font-size: clamp(0.9rem, 2.5vw, 1rem);
            line-height: 1.7;
        }
        .positions-section .btn-outline-primary {
            padding: 0.75rem 1.5rem;
        }
        /* Benefits Section */
        .benefits-section .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            justify-content: center;
        }
        .benefits-section .benefit-card {
            background: white;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            padding: 1rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            min-height: 350px;
            transition: transform 0.3s ease;
        }
        .benefits-section .benefit-card:hover {
            transform: scale(1.02);
        }
        .benefits-section img {
            border-radius: 8px;
            aspect-ratio: 4/3;
            width: 100%;
            max-height: 150px;
            object-fit: cover;
            margin-bottom: 1rem;
        }
        .benefits-section h3 {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            margin-bottom: 0.75rem;
        }
        .benefits-section p {
            font-size: clamp(0.85rem, 2vw, 0.95rem);
            line-height: 1.7;
            flex-grow: 1;
        }
        /* Application Form */
        .application-form .form-control {
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            font-size: clamp(0.9rem, 2vw, 1rem);
        }
        .application-form .form-label {
            font-size: clamp(0.9rem, 2vw, 1rem);
        }
        .application-form .custom-file-input {
            position: relative;
            overflow: hidden;
        }
        .application-form .custom-file-input::before {
            content: 'Choose File';
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            margin-right: 1rem;
        }
        .application-form .custom-file-input::-webkit-file-upload-button {
            visibility: hidden;
        }
        .application-form .btn-primary {
            transition: background-color 0.3s ease;
        }
        .application-form .btn-primary:hover {
            background-color: #0056b3;
        }
        /* CTA Section */
        .cta-section .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }
        .cta-section .btn {
            border: 2px solid white;
            border-radius: 6px;
            padding: 0.75rem 1.5rem;
            transition: background-color 0.3s ease;
        }
        .cta-section .btn:hover {
            background-color: white;
            color: var(--primary);
        }
        .watermark {
            z-index: 1;
            opacity: 0.03;
            font-size: clamp(6rem, 10vw, 8rem);
        }
        .modal-content {
            border-radius: 10px;
        }
        .modal-body {
            font-size: clamp(0.9rem, 2vw, 1rem);
            line-height: 1.7;
        }
        /* Mobile Responsiveness */
        @media (max-width: 576px) {
            .container-fluid {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }
            .hero-section {
                height: 70vh;
                padding-top: 4rem;
            }
            .hero-section .hero-content {
                width: 90%;
                padding: 1.5rem;
            }
            .benefits-section .benefits-grid {
                grid-template-columns: 1fr;
            }
            .benefits-section .benefit-card {
                margin-bottom: 1rem;
            }
            .cta-section .cta-buttons {
                flex-direction: column;
            }
            .cta-section .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .positions-section .accordion-button {
                font-size: clamp(0.9rem, 2vw, 1rem);
                padding: 1rem;
            }
            .application-form .form-control,
            .application-form .form-label {
                font-size: clamp(0.85rem, 2vw, 0.95rem);
            }
            .modal-dialog {
                max-width: 90%;
            }
        }
        .benefits-section .card {
    transition: transform 0.3s ease;
}
.benefits-section .card:hover {
    transform: translateY(-5px);
}
.benefits-section img {
    object-fit: cover;
    height: 220px;
}

    </style>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Roboto&display=swap" rel="stylesheet">

    <!-- Hero Section -->
    <div class="hero-section wow fadeIn" data-wow-delay="0.1s">
        <div class="watermark">Hidden Treasures</div>
        <div class="hero-content">
            <h1 class="wow fadeInUp" data-wow-delay="0.2s" style="color:white;">Join Our Team</h1>
            <p class="wow fadeInUp mb-4" data-wow-delay="0.3s">Shape the future of education at Hidden Treasures High School. Explore exciting career opportunities.</p>
            <a href="#positions" class="btn btn-primary wow fadeInUp" data-wow-delay="0.4s">View Open Positions</a>
        </div>
    </div>

    <!-- Open Positions Section -->
    <div class="container-fluid py-6 positions-section" id="positions">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Opportunities</h6>
                <h2 class="mb-5">Open Positions</h2>
            </div>
            <div class="accordion" id="jobAccordion">
                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                    <h3 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Mathematics Teacher
                        </button>
                    </h3>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#jobAccordion">
                        <div class="accordion-body">
                            <p><strong>Location:</strong> Main Campus<br><strong>Requirements:</strong> Bachelor’s in Mathematics, teaching certification, 3+ years experience.<br><strong>Description:</strong> Teach Algebra and Calculus to grades 9–12, develop engaging lesson plans.</p>
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#mathTeacherModal">Learn More</button>
                        </div>
                    </div>
                </div>
                <div class="accordion-item wow fadeInUp" data-wow-delay="0.3s">
                    <h3 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            School Counselor
                        </button>
                    </h3>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#jobAccordion">
                        <div class="accordion-body">
                            <p><strong>Location:</strong> Main Campus<br><strong>Requirements:</strong> Master’s in Counseling, 2+ years experience.<br><strong>Description:</strong> Provide academic and emotional support to students, collaborate with parents.</p>
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#counselorModal">Learn More</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Application Form Section -->
    <div class="container-fluid py-6 application-form">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Apply Now</h6>
                <h2 class="mb-5">Job Application</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8 wow fadeInUp" data-wow-delay="0.3s">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success mb-3"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger mb-3"><?php echo e(session('error')); ?></div>
                    <?php endif; ?>
                    <form action="" method="POST" enctype="multipart/form-data" novalidate>
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name" name="name" placeholder="Your Name" required value="<?php echo e(old('name')); ?>">
                            <?php $__errorArgs = ['name'];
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
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="email" name="email" placeholder="Your Email" required value="<?php echo e(old('email')); ?>">
                            <?php $__errorArgs = ['email'];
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
                        <div class="mb-3">
                            <label for="position" class="form-label">Position Applied For</label>
                            <select class="form-control <?php $__errorArgs = ['position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="position" name="position" required>
                                <option value="">Select Position</option>
                                <option value="Mathematics Teacher" <?php echo e(old('position') == 'Mathematics Teacher' ? 'selected' : ''); ?>>Mathematics Teacher</option>
                                <option value="School Counselor" <?php echo e(old('position') == 'School Counselor' ? 'selected' : ''); ?>>School Counselor</option>
                            </select>
                            <?php $__errorArgs = ['position'];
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
                        <div class="mb-3">
                            <label for="resume" class="form-label">Upload Resume (PDF, max 5MB)</label>
                            <input type="file" class="form-control custom-file-input <?php $__errorArgs = ['resume'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="resume" name="resume" accept=".pdf" required>
                            <?php $__errorArgs = ['resume'];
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
                        <button type="submit" class="btn btn-primary w-100 py-3">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="container-fluid py-6 cta-section">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h2 class="mb-4">Stay Connected</h2>
                <p class="mb-4">Follow us for job updates or contact our HR team for inquiries.</p>
                <div class="cta-buttons">
                    <a href="" class="btn btn-outline-light">Job Updates</a>
                    <a href="" class="btn btn-outline-light">Contact HR</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div class="modal fade" id="mathTeacherModal" tabindex="-1" aria-labelledby="mathTeacherModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mathTeacherModalLabel">Mathematics Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Teach Algebra and Calculus to grades 9–12. Develop engaging lesson plans and foster a love for mathematics. Requires Bachelor’s in Mathematics, teaching certification, and 3+ years experience.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="counselorModal" tabindex="-1" aria-labelledby="counselorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="counselorModalLabel">School Counselor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Provide academic and emotional support to students, collaborate with parents, and develop counseling programs. Requires Master’s in Counseling and 2+ years experience.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Replace only the Benefits Section in career.blade.php -->
<!-- Benefits Section -->
<div class="container-fluid py-6 bg-light benefits-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-primary px-3 d-inline-block">Why Join Us</h6>
            <h2 class="mb-5">Employee Benefits</h2>
        </div>
        <div class="benefits-grid">
           

            
            
            <div class="benefit-card wow fadeInUp" data-wow-delay="0.2s">
                <div class="card-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="card-content">
                    <h5>Professional Development</h5>
                    <p>Access workshops and certifications to grow your skills.</p>
                </div>
            </div>
            <div class="benefit-card wow fadeInUp" data-wow-delay="0.3s">
                <div class="card-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <div class="card-content">
                    <h5>Health & Wellness</h5>
                    <p>Comprehensive health insurance and wellness programs.</p>
                </div>
            </div>
            <div class="benefit-card wow fadeInUp" data-wow-delay="0.4s">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-content">
                    <h5>Collaborative Culture</h5>
                    <p>Work in a supportive and innovative team environment.</p>
                </div>
            </div>
            
        </div>
    </div>
</div>

<!-- Add this CSS to the existing <style> block in career.blade.php -->
<style>
    /* Benefits Section Redesign */
    .benefits-section {
        background: radial-gradient(circle, #f8f9fa, #e9ecef);
    }
    .benefits-section .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        justify-content: center;
    }
    .benefits-section .benefit-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-height: 360px;
        transition: all 0.3s ease;
    }
    .benefits-section .benefit-card:hover {
        transform: scale(1.03);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }
    .benefits-section .card-image {
        position: relative;
        overflow: hidden;
    }
    .benefits-section .card-image img {
        width: 100%;
        max-height: 140px;
        object-fit: cover;
        border-radius: 8px 8px 0 0;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    .benefits-section .benefit-card:hover .card-image img {
        transform: scale(1.05);
    }
    .benefits-section .card-image::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.2), transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .benefits-section .benefit-card:hover .card-image::after {
        opacity: 1;
    }
    .benefits-section .card-content {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        text-align: center;
    }
    .benefits-section .card-content h5 {
        font-size: clamp(1.25rem, 3vw, 1.5rem);
        margin-bottom: 0.75rem;
        color: var(--dark);
    }
    .benefits-section .card-content p {
        font-size: clamp(0.85rem, 2vw, 0.95rem);
        line-height: 1.7;
        color: var(--secondary);
        flex-grow: 1;
    }
    /* Icon-Based Variant */
    .benefits-section .card-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 140px;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        border-radius: 8px 8px 0 0;
    }
    .benefits-section .card-icon i {
        font-size: 3rem;
        color: white;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        transition: transform 0.3s ease;
    }
    .benefits-section .benefit-card:hover .card-icon i {
        transform: scale(1.1);
    }
    /* Mobile Responsiveness */
    @media (max-width: 576px) {
        .benefits-section .benefits-grid {
            grid-template-columns: 1fr;
        }
        .benefits-section .benefit-card {
            min-height: 320px;
        }
        .benefits-section .card-image img {
            max-height: 120px;
        }
        .benefits-section .card-content h5 {
            font-size: clamp(1.1rem, 2.5vw, 1.3rem);
        }
        .benefits-section .card-content p {
            font-size: clamp(0.8rem, 1.8vw, 0.9rem);
        }
        .benefits-section .card-icon i {
            font-size: 2.5rem;
        }
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/career1.blade.php ENDPATH**/ ?>