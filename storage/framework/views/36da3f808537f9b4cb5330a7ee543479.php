

<?php $__env->startSection('title', 'Alumni Network'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        /* Scoped CSS for unique alumni page */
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
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        /* Spotlight Section */
        .spotlight-section .swiper-slide {
            text-align: center;
            padding: 1rem;
        }
        .spotlight-section .alumni-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            transition: transform 0.3s ease;
        }
        .spotlight-section .alumni-card:hover {
            transform: scale(1.02);
        }
        .spotlight-section img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
            object-fit: cover;
        }
        .spotlight-section h3 {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
        }
        .spotlight-section p {
            font-size: clamp(0.9rem, 2.5vw, 1rem);
            line-height: 1.7;
        }
        /* Success Stories Section */
        .stories-section .story-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .stories-section .story-card:hover {
            transform: scale(1.02);
        }
        .stories-section img {
            border-radius: 10px 10px 0 0;
            aspect-ratio: 4/3;
            width: 100%;
        }
        .stories-section h3 {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
        }
        .stories-section p {
            font-size: clamp(0.9rem, 2.5vw, 1rem);
            line-height: 1.7;
        }
        /* Registration Form */
        .register-form .form-control {
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .register-form .btn-primary {
            transition: background-color 0.3s ease;
        }
        .register-form .btn-primary:hover {
            background-color: #0056b3;
        }
        /* CTA Section */
        .cta-section {
            background: var(--primary);
            color: white;
            text-align: center;
        }
        .cta-section .btn {
            border: 2px solid white;
            transition: background-color 0.3s ease;
        }
        .cta-section .btn:hover {
            background-color: white;
            color: var(--primary);
        }
        .watermark {
            z-index: 1;
            opacity: 0.03;
        }
        .modal-content {
            border-radius: 10px;
        }
        /* Mobile Responsiveness */
        @media (max-width: 576px) {
            .container-fluid {
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }
            .hero-section {
                height: 70vh;
                padding-top: 4rem;
            }
            .hero-section .hero-content {
                width: 90%;
            }
            .spotlight-section .swiper-slide {
                padding: 0.5rem;
            }
            .spotlight-section img {
                width: 120px;
                height: 120px;
            }
            .stories-section .story-card {
                margin-bottom: 1rem;
            }
            .cta-section .btn {
                display: block;
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }
        @media (min-width: 768px) {
            .stories-section .row {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
        }
    </style>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Roboto&display=swap" rel="stylesheet">

    <!-- Swiper CSS -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" rel="stylesheet">

    <!-- Hero Section -->
    <div class="hero-section wow fadeIn" data-wow-delay="0.1s">
        <div class="watermark">Hidden Treasures</div>
        <div class="hero-content">
            <h1 class="wow fadeInUp" data-wow-delay="0.2s" style="color:white;">Our Proud Alumni</h1>
            <p class="wow fadeInUp mb-4" data-wow-delay="0.3s">Connect with the Hidden Treasures High School alumni network, celebrating success and legacy.</p>
            <a href="#spotlight" class="btn btn-primary wow fadeInUp" data-wow-delay="0.4s">Meet Our Alumni</a>
        </div>
    </div>
<!-- Alumni Spotlight Section -->
<div class="container-fluid py-6 spotlight-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-primary px-3 d-inline-block">Notable Alumni</h6>
            <h2 class="mb-5">Alumni Spotlight</h2>
        </div>
        <div class="swiper spotlight-slider">
            <div class="swiper-wrapper">

                <!-- Alumni 1 -->
                <div class="swiper-slide">
                    <div class="alumni-card wow fadeInUp" data-wow-delay="0.2s">
                        <div class="alumni-image">
                            <img src="https://dailytrust.com/wp-content/uploads/2021/04/school-ict-classroom-designers.jpg"
                                 alt="Chinwe Okoro, Class of 2018"
                                 loading="lazy"
                                 onerror="this.src='https://via.placeholder.com/600x400?text=Alumni'">
                            <span class="class-badge">Class of 2018</span>
                        </div>
                        <div class="alumni-content">
                            <h3>Chinwe Okoro</h3>
                            <p><em>Software Engineer at TechCorp</em></p>
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#chinweModal">Read More</button>
                        </div>
                    </div>
                </div>

                <!-- Alumni 2 -->
                <div class="swiper-slide">
                    <div class="alumni-card wow fadeInUp" data-wow-delay="0.3s">
                        <div class="alumni-image">
                            <img src="https://guardian.ng/wp-content/uploads/2021/09/School-classroom-ICT.jpeg"
                                 alt="Tunde Adeyemi, Class of 2015"
                                 loading="lazy"
                                 onerror="this.src='https://via.placeholder.com/600x400?text=Alumni'">
                            <span class="class-badge">Class of 2015</span>
                        </div>
                        <div class="alumni-content">
                            <h3>Tunde Adeyemi</h3>
                            <p><em>Medical Doctor</em></p>
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#tundeModal">Read More</button>
                        </div>
                    </div>
                </div>

                <!-- Alumni 3 -->
                <div class="swiper-slide">
                    <div class="alumni-card wow fadeInUp" data-wow-delay="0.4s">
                        <div class="alumni-image">
                            <img src="https://media.istockphoto.com/id/1320874605/photo/young-african-female-engineer-in-a-modern-factory.jpg?s=612x612&w=0&k=20&c=lYfTCySvY0zoOkK7CLjGsnSCmCNcyNYrW_3wmoaowtY="
                                 alt="Grace Umeh, Class of 2020"
                                 loading="lazy"
                                 onerror="this.src='https://via.placeholder.com/600x400?text=Alumni'">
                            <span class="class-badge">Class of 2020</span>
                        </div>
                        <div class="alumni-content">
                            <h3>Grace Umeh</h3>
                            <p><em>Environmental Scientist</em></p>
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#graceModal">Read More</button>
                        </div>
                    </div>
                </div>

                <!-- Alumni 4 -->
                <div class="swiper-slide">
                    <div class="alumni-card wow fadeInUp" data-wow-delay="0.5s">
                        <div class="alumni-image">
                            <img src="https://img.freepik.com/free-photo/young-happy-african-man-holding-laptop-thinking_329181-15073.jpg"
                                 alt="Ifeanyi Obi, Class of 2017"
                                 loading="lazy"
                                 onerror="this.src='https://via.placeholder.com/600x400?text=Alumni'">
                            <span class="class-badge">Class of 2017</span>
                        </div>
                        <div class="alumni-content">
                            <h3>Ifeanyi Obi</h3>
                            <p><em>Entrepreneur & Founder of ObiTech</em></p>
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#ifeanyiModal">Read More</button>
                        </div>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
</div>

<!-- Success Stories Section -->
<div class="container-fluid py-6 bg-light stories-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-primary px-3 d-inline-block">Achievements</h6>
            <h2 class="mb-5">Success Stories</h2>
        </div>
        <div class="stories-grid">
            <div class="story-card wow fadeInUp" data-wow-delay="0.2s">
                <div class="story-image">
                    <img src="https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-scaled.jpg"
                         srcset="https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-scaled.webp 600w,
                                 https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-300x200.webp 300w,
                                 https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-scaled.jpg 600w,
                                 https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-300x200.jpg 300w"
                         sizes="(max-width: 576px) 100vw, 350px"
                         alt="Chinwe Okoro at TechCorp"
                         loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=TechCorp'">
                    <i class="fas fa-laptop-code story-icon"></i>
                </div>
                <div class="story-content">
                    <h3>Chinwe’s Tech Journey</h3>
                    <p>Chinwe Okoro (Class of 2018) developed a groundbreaking app at TechCorp, inspired by her STEM education at Hidden Treasures.</p>
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#chinweModal">Read More</button>
                </div>
            </div>
            <div class="story-card wow fadeInUp" data-wow-delay="0.3s">
                <div class="story-image">
                    <img src="https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track.jpg"
                         srcset="https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track.webp 600w,
                                 https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track-300x200.webp 300w,
                                 https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track.jpg 600w,
                                 https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track-300x200.jpg 300w"
                         sizes="(max-width: 576px) 100vw, 350px"
                         alt="Tunde Adeyemi in Hospital"
                         loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Hospital'">
                    <i class="fas fa-stethoscope story-icon"></i>
                </div>
                <div class="story-content">
                    <h3>Tunde’s Medical Impact</h3>
                    <p>Tunde Adeyemi (Class of 2015) leads community health initiatives, crediting his science foundation at Hidden Treasures.</p>
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#tundeModal">Read More</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add this CSS to the existing <style> block in alumni.blade.php -->
<style>
    /* Alumni Spotlight Section */
    .spotlight-section {
        background: radial-gradient(circle, #ffffff, #f8f9fa);
    }
    .spotlight-section .alumni-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 1.5rem;
        text-align: center;
        min-height: 320px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s ease;
    }
    .spotlight-section .alumni-card:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }
    .spotlight-section .alumni-image {
        position: relative;
    }
    .spotlight-section .alumni-image img {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 1rem;
        transition: transform 0.3s ease;
    }
    .spotlight-section .alumni-card:hover .alumni-image img {
        transform: scale(1.1);
    }
    .spotlight-section .class-badge {
        position: absolute;
        bottom: 0.5rem;
        right: 0.5rem;
        background: var(--primary);
        color: white;
        font-size: 0.8rem;
        padding: 0.3rem 0.6rem;
        border-radius: 12px;
    }
    .spotlight-section .alumni-content h3 {
        font-size: clamp(1.25rem, 3vw, 1.5rem);
        color: var(--dark);
        margin-bottom: 0.5rem;
    }
    .spotlight-section .alumni-content p {
        font-size: clamp(0.85rem, 2vw, 0.95rem);
        color: var(--secondary);
        font-style: italic;
        margin-bottom: 1rem;
    }
    .spotlight-section .swiper-button-prev,
    .spotlight-section .swiper-button-next {
        color: var(--primary);
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.8);
        border-radius: 50%;
        transition: background 0.3s ease;
    }
    .spotlight-section .swiper-button-prev:hover,
    .spotlight-section .swiper-button-next:hover {
        background: var(--primary);
        color: white;
    }
    .spotlight-section .swiper-pagination-bullet {
        background: var(--secondary);
    }
    .spotlight-section .swiper-pagination-bullet-active {
        background: var(--primary);
    }
    /* Success Stories Section */
    .stories-section {
        background: linear-gradient(to bottom, #f8f9fa, #e9ecef);
    }
    .stories-section .stories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 1.5rem;
        justify-content: center;
    }
    .stories-section .story-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        min-height: 420px;
        display: flex;
        flex-direction: column;
        transition: all 0.3s ease;
    }
    .stories-section .story-card:hover {
        transform: scale(1.03);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }
    .stories-section .story-image {
        position: relative;
        overflow: hidden;
    }
    .stories-section .story-image img {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 8px 8px 0 0;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    .stories-section .story-card:hover .story-image img {
        transform: scale(1.05);
    }
    .stories-section .story-image::after {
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
    .stories-section .story-card:hover .story-image::after {
        opacity: 1;
    }
    .stories-section .story-icon {
        position: absolute;
        top: 1rem;
        right: 1rem;
        font-size: 2rem;
        color: var(--primary);
        background: rgba(255, 255, 255, 0.8);
        padding: 0.5rem;
        border-radius: 50%;
        transition: transform 0.3s ease;
    }
    .stories-section .story-card:hover .story-icon {
        transform: scale(1.2);
    }
    .stories-section .story-content {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        text-align: center;
    }
    .stories-section .story-content h3 {
        font-size: clamp(1.25rem, 3vw, 1.5rem);
        color: var(--dark);
        margin-bottom: 0.75rem;
    }
    .stories-section .story-content p {
        font-size: clamp(0.85rem, 2vw, 0.95rem);
        color: var(--secondary);
        line-height: 1.7;
        flex-grow: 1;
        margin-bottom: 1rem;
    }
    /* Mobile Responsiveness */
    @media (max-width: 576px) {
        .spotlight-section .alumni-card {
            min-height: 280px;
        }
        .spotlight-section .alumni-image img {
            width: 120px;
            height: 120px;
        }
        .spotlight-section .alumni-content h3 {
            font-size: clamp(1.1rem, 2.5vw, 1.3rem);
        }
        .spotlight-section .alumni-content p {
            font-size: clamp(0.8rem, 1.8vw, 0.9rem);
        }
        .stories-section .stories-grid {
            grid-template-columns: 1fr;
        }
        .stories-section .story-card {
            min-height: 380px;
        }
        .stories-section .story-image img {
            max-height: 180px;
        }
        .stories-section .story-icon {
            font-size: 1.5rem;
        }
        .stories-section .story-content h3 {
            font-size: clamp(1.1rem, 2.5vw, 1.3rem);
        }
        .stories-section .story-content p {
            font-size: clamp(0.8rem, 1.8vw, 0.9rem);
        }
    }
</style>

<!-- Alumni Registration Form Section -->
<div class="container-fluid py-6 register-form bg-light">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp mb-4" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-primary px-3 d-inline-block">Join Us</h6>
            <h2 class="mb-3">Alumni Registration</h2>
            <p class="text-muted mb-4">Stay connected and be part of our vibrant alumni network.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-8 wow fadeInUp" data-wow-delay="0.3s">
                <div class="card shadow-sm border-0 rounded-4 p-4 bg-white">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success mb-3"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger mb-3"><?php echo e(session('error')); ?></div>
                    <?php endif; ?>
                    <form action="" method="POST" novalidate>
                        <?php echo csrf_field(); ?>
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">Full Name</label>
                            <input type="text" class="form-control rounded-3 <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name" name="name" placeholder="Your Full Name" required value="<?php echo e(old('name')); ?>">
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
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input type="email" class="form-control rounded-3 <?php $__errorArgs = ['email'];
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
                        <div class="mb-4">
                            <label for="graduation_year" class="form-label fw-semibold">Graduation Year</label>
                            <input type="number" class="form-control rounded-3 <?php $__errorArgs = ['graduation_year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="graduation_year" name="graduation_year" placeholder="e.g., 2018" required value="<?php echo e(old('graduation_year')); ?>" min="1900" max="<?php echo e(date('Y')); ?>">
                            <?php $__errorArgs = ['graduation_year'];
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
                            <label for="occupation" class="form-label fw-semibold">Current Occupation</label>
                            <input type="text" class="form-control rounded-3 <?php $__errorArgs = ['occupation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="occupation" name="occupation" placeholder="e.g., Software Engineer" value="<?php echo e(old('occupation')); ?>">
                            <?php $__errorArgs = ['occupation'];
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
                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-3">Join Alumni Network</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- CTA Section -->
    <div class="container-fluid py-6 cta-section">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h2 class="mb-4">Give Back</h2>
                <p class="mb-4">Mentor students, donate to our programs, or join our annual reunion to stay connected.</p>
                <a href="" class="btn btn-outline-light mx-2">Mentor</a>
                <a href="" class="btn btn-outline-light mx-2">Donate</a>
                <a href="" class="btn btn-outline-light mx-2">Reunion</a>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div class="modal fade" id="chinweModal" tabindex="-1" aria-labelledby="chinweModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="chinweModalLabel">Chinwe Okoro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Chinwe Okoro, Class of 2018, is a Software Engineer at TechCorp. Her app, developed during her time at Hidden Treasures, won national awards.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="tundeModal" tabindex="-1" aria-labelledby="tundeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tundeModalLabel">Tunde Adeyemi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Tunde Adeyemi, Class of 2015, is a Medical Doctor leading community health initiatives, inspired by his science education at Hidden Treasures.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Swiper Slider
            new Swiper('.spotlight-slider', {
                loop: true,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                autoplay: {
                    delay: 5000,
                },
                slidesPerView: 1,
                spaceBetween: 20,
                breakpoints: {
                    768: {
                        slidesPerView: 2,
                    },
                    992: {
                        slidesPerView: 3,
                    },
                },
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/alumni.blade.php ENDPATH**/ ?>