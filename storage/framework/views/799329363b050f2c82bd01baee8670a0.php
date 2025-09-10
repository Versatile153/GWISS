

<?php $__env->startSection('title', 'Academic Offerings'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        /* Scoped CSS for enhanced hero and consistent design */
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
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.5)), url('https://i.imgur.com/nWWMkAk.jpeg') center/cover no-repeat;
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
            transition: transform 0.3s ease, background-color 0.3s ease;
        }
        .hero-section .btn:hover {
            transform: scale(1.05);
            background-color: #0056b3;
        }
        /* Programs Section */
        .programs-section .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .programs-section .card:hover {
            transform: translateY(-10px);
        }
        .programs-section img {
            border-radius: 10px 10px 0 0;
            aspect-ratio: 4/3;
            width: 100%;
        }
        .programs-section h3 {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
        }
        .programs-section p {
            font-size: clamp(0.9rem, 2.5vw, 1rem);
            line-height: 1.7;
        }
        /* Parallax Section */
        .parallax-section {
            position: relative;
            background: url('https://i.imgur.com/nWWMkAk.jpeg') center/cover fixed;
            color: white;
            padding: 6rem 0;
        }
        .parallax-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
        }
        .parallax-section h2 {
            font-size: clamp(1.75rem, 4vw, 2.25rem);
        }
        /* Achievements Section */
        .achievements-section .achievement {
            background: var(--light);
            border-radius: 8px;
            padding: 1.5rem;
        }
        .achievements-section img {
            aspect-ratio: 4/3;
            width: 100%;
            border-radius: 8px;
        }
        /* Timeline Section */
        .timeline-section .timeline {
            position: relative;
            padding: 2rem 0;
        }
        .timeline-section .timeline::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            width: 4px;
            height: 100%;
            background: var(--primary);
        }
        .timeline-section .timeline-item {
            position: relative;
            margin-bottom: 2rem;
        }
        .timeline-section .timeline-item:nth-child(even) {
            text-align: right;
        }
        .timeline-section .timeline-content {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        /* Testimonials Section */
        .testimonials-section .swiper-slide {
            padding: 1rem;
        }
        .testimonials-section .testimonial {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        /* Contact Form */
        .contact-form .form-control {
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .contact-form .btn-primary {
            transition: background-color 0.3s ease;
        }
        .contact-form .btn-primary:hover {
            background-color: #0056b3;
        }
        .watermark {
            z-index: 1;
            opacity: 0.03;
        }
        /* Modal */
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
            }
            .hero-section .hero-content {
                width: 90%;
            }
            .programs-section .card {
                margin-bottom: 1rem;
            }
            .timeline-section .timeline::before {
                left: 20px;
            }
            .timeline-section .timeline-item {
                text-align: left !important;
            }
            .timeline-section .timeline-content {
                margin-left: 40px;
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
            <h1 class="wow fadeInUp" data-wow-delay="0.2s" style="color:white;">Empowering Future Leaders</h1>
            <p class="wow fadeInUp mb-4" data-wow-delay="0.3s">Discover a transformative academic experience at Hidden Treasures High School, where innovation meets excellence.</p>
            <a href="<?php echo e(url('/hidden/admission')); ?>" class="btn btn-primary wow fadeInUp" data-wow-delay="0.4s">Apply Now</a>
        </div>
    </div>

  <!-- Programs Section -->
<div class="container-fluid py-6 programs-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Our Curriculum</h6>
            <h2 class="mb-5">Academic Programs</h2>
        </div>
        <div class="row g-4">
            <!-- Program 1 -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card h-100">
                    <img src="https://www.proxi.id/images/blog/blog-academic-programs.png" 
                         class="card-img-top" 
                         alt="Academic Programs">
                    <div class="card-body">
                        <h3 class="card-title">Undergraduate Programs</h3>
                        <p class="card-text">A strong foundation across multiple disciplines preparing students for future careers.</p>
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#ugModal">Learn More</button>
                    </div>
                </div>
            </div>
            <!-- Program 2 -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
                <div class="card h-100">
                    <img src="https://apuedge.com/wp-content/uploads/AdobeStock_62329886.jpeg" 
                         class="card-img-top" 
                         alt="Graduate Studies">
                    <div class="card-body">
                        <h3 class="card-title">Graduate Studies</h3>
                        <p class="card-text">Advanced degrees that promote research, innovation, and academic excellence.</p>
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#gradModal">Learn More</button>
                    </div>
                </div>
            </div>
            <!-- Program 3 -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="card h-100">
                    <img src="https://www.shutterstock.com/image-photo/rear-view-university-graduates-wearing-600nw-2268966413.jpg" 
                         class="card-img-top" 
                         alt="Graduation Ceremony">
                    <div class="card-body">
                        <h3 class="card-title">Honors & Certifications</h3>
                        <p class="card-text">Recognizing excellence with certified programs and graduation honors.</p>
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#honorModal">Learn More</button>
                    </div>
                </div>
            </div>
            <!-- Program 4 -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card h-100">
                    <img src="https://www.yorku.ca/edu/wp-content/uploads/sites/28/2023/10/programs-banner.jpg" 
                         class="card-img-top" 
                         alt="Programs Banner">
                    <div class="card-body">
                        <h3 class="card-title">Teacher Education</h3>
                        <p class="card-text">Empowering future educators through rigorous training and classroom experience.</p>
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#teacherModal">Learn More</button>
                    </div>
                </div>
            </div>
            <!-- Program 5 -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
                <div class="card h-100">
                    <img src="https://learningcommons.yorku.ca/wp-content/uploads/2022/07/FES_students7.jpg" 
                         class="card-img-top" 
                         alt="Students Learning">
                    <div class="card-body">
                        <h3 class="card-title">Community Learning</h3>
                        <p class="card-text">Engage with local communities through outreach, service, and co-learning opportunities.</p>
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#communityModal">Learn More</button>
                    </div>
                </div>
            </div>
            <!-- Program 6 (repeated image example) -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="card h-100">
                    <img src="https://www.proxi.id/images/blog/blog-academic-programs.png" 
                         class="card-img-top" 
                         alt="Academic Support">
                    <div class="card-body">
                        <h3 class="card-title">Academic Support</h3>
                        <p class="card-text">Personalized tutoring, mentoring, and academic advising to ensure student success.</p>
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#supportModal">Learn More</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

   <!-- Faculty Section -->
<div class="container-fluid py-6 bg-light">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Our Educators</h6>
            <h2 class="mb-5">Expert Faculty</h2>
        </div>
        <div class="row g-4 align-items-center">
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div id="facultyCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner rounded-3">
                        <div class="carousel-item active">
                            <img src="https://www.proxi.id/images/blog/blog-academic-programs.png" class="d-block w-100 img-fluid" alt="Faculty Image 1">
                        </div>
                        <div class="carousel-item">
                            <img src="https://apuedge.com/wp-content/uploads/AdobeStock_62329886.jpeg" class="d-block w-100 img-fluid" alt="Faculty Image 2">
                        </div>
                        <div class="carousel-item">
                            <img src="https://www.shutterstock.com/image-photo/rear-view-university-graduates-wearing-600nw-2268966413.jpg" class="d-block w-100 img-fluid" alt="Faculty Image 3">
                        </div>
                        <div class="carousel-item">
                            <img src="https://www.yorku.ca/edu/wp-content/uploads/sites/28/2023/10/programs-banner.jpg" class="d-block w-100 img-fluid" alt="Faculty Image 4">
                        </div>
                        <div class="carousel-item">
                            <img src="https://learningcommons.yorku.ca/wp-content/uploads/2022/07/FES_students7.jpg" class="d-block w-100 img-fluid" alt="Faculty Image 5">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#facultyCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#facultyCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <p class="mb-4">
                    Our faculty comprises highly qualified educators with advanced degrees and extensive teaching experience. 
                    They employ innovative methods, mentorship, and personalized guidance to nurture academic and personal growth.
                </p>
                <a href="<?php echo e(url('/hidden/facility')); ?>" class="btn btn-outline-primary">Explore Facilities</a>
            </div>
        </div>
    </div>
</div>


    <!-- Learning Philosophy Section -->
    <div class="container-fluid py-6 parallax-section wow fadeIn" data-wow-delay="0.1s">
        <div class="watermark">Hidden Treasures</div>
        <div class="container position-relative">
            <div class="text-center">
                <h6 class="section-title bg-dark text-center text-white px-3">Our Approach</h6>
                <h2 class="mb-5" style="color:white;">Learning Philosophy</h2>
                <p class="mb-4">We embrace inquiry-based learning, encouraging students to question, explore, and innovate. Our holistic approach integrates academic rigor with character development, fostering critical thinkers and compassionate leaders.</p>
                <a href="<?php echo e(url('/hidden/about')); ?>" class="btn btn-outline-light">About Us</a>
            </div>
        </div>
    </div>

   <!-- Achievements Section -->
<div class="container-fluid py-6 achievements-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Our Success</h6>
            <h2 class="mb-5">Student Achievements</h2>
        </div>
        <div class="row g-4">
            <!-- Achievement 1 -->
            <div class="col-md-6 wow fadeInUp achievement" data-wow-delay="0.2s">
                <h3>National Science Olympiad</h3>
                <p>Our students won gold in the 2024 National Science Olympiad, showcasing excellence in physics and chemistry.</p>
                <div id="olympiadCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner rounded-3">
                        <div class="carousel-item active">
                            <img src="https://i.imgur.com/MVCcCdR.jpeg" class="d-block w-100 img-fluid" alt="Olympiad 1">
                        </div>
                        <div class="carousel-item">
                            <img src="https://i.imgur.com/QIytyap.jpeg" class="d-block w-100 img-fluid" alt="Olympiad 2">
                        </div>
                        <div class="carousel-item">
                            <img src="https://i.imgur.com/I4QFHeN.jpeg" class="d-block w-100 img-fluid" alt="Olympiad 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#olympiadCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#olympiadCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>

            <!-- Achievement 2 -->
            <div class="col-md-6 wow fadeInUp achievement" data-wow-delay="0.3s">
                <h3>JAMB Excellence</h3>
                <p>95% of our 2024 graduates scored between 250 -350 in  2024 JAMB, with top performers in Mathematics and English.</p>
                <div id="waecCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner rounded-3">
                        <div class="carousel-item active">
                            <img src="https://i.imgur.com/I4QFHeN.jpeg" class="d-block w-100 img-fluid" alt="WAEC 1">
                        </div>
                        <div class="carousel-item">
                            <img src="https://i.imgur.com/I4QFHeN.jpeg" class="d-block w-100 img-fluid" alt="WAEC 2">
                        </div>
                        <div class="carousel-item">
                            <img src="https://i.imgur.com/I4QFHeN.jpeg" class="d-block w-100 img-fluid" alt="WAEC 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#waecCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#waecCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Academic Calendar Section -->
    <div class="container-fluid py-6 bg-light timeline-section">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Key Dates</h6>
                <h2 class="mb-5">Academic Calendar</h2>
            </div>
            <div class="timeline">
                <div class="timeline-item wow fadeInUp" data-wow-delay="0.2s">
                    <div class="timeline-content">
                        <h3>September 15, 2025</h3>
                        <p>First Term Begins</p>
                    </div>
                </div>
                <div class="timeline-item wow fadeInUp" data-wow-delay="0.3s">
                    <div class="timeline-content">
                        <h3>October 20, 2025</h3>
                        <p>Mid-Term Break</p>
                    </div>
                </div>
                <div class="timeline-item wow fadeInUp" data-wow-delay="0.4s">
                    <div class="timeline-content">
                        <h3>December 15, 2025</h3>
                        <p>First Term Exams</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="container-fluid py-6 testimonials-section">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Voices</h6>
                <h2 class="mb-5">Testimonials</h2>
            </div>
            <div class="swiper testimonials-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="testimonial wow fadeInUp" data-wow-delay="0.2s">
                            <p>"The STEM program transformed my child's interest in science into a passion for innovation."</p>
                            <h5>Mrs. Adaobi Okoye, Parent</h5>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial wow fadeInUp" data-wow-delay="0.3s">
                            <p>"The faculty's dedication made my WAEC preparation seamless and successful."</p>
                            <h5>Chukwuma Eze, Alumnus</h5>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>

    <!-- Contact Form Section -->
    <div class="container-fluid py-6 bg-light contact-form">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Get in Touch</h6>
                <h2 class="mb-5">Academic Inquiries</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8 wow fadeInUp" data-wow-delay="0.3s">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success mb-3"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger mb-3"><?php echo e(session('error')); ?></div>
                    <?php endif; ?>
                    <form action="" method="POST" novalidate>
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
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="message" name="message" rows="5" placeholder="Your Inquiry" required><?php echo e(old('message')); ?></textarea>
                            <?php $__errorArgs = ['message'];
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
                        <button type="submit" class="btn btn-primary w-100 py-3">Submit Inquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div class="modal fade" id="stemModal" tabindex="-1" aria-labelledby="stemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="stemModalLabel">STEM Curriculum</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Our STEM program includes Advanced Mathematics, Physics, Chemistry, Biology, and Computer Science, aligned with WAEC and NECO standards. Students engage in coding projects, robotics, and laboratory experiments to develop problem-solving skills.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="artsModal" tabindex="-1" aria-labelledby="artsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="artsModalLabel">Arts & Humanities</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Explore Literature, History, Government, and Visual Arts, with opportunities in drama and music programs to foster creativity and critical thinking.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="extraModal" tabindex="-1" aria-labelledby="extraModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extraModalLabel">Extracurricular Academics</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Join academic clubs like Debate, Robotics, and Science Olympiad to enhance leadership, teamwork, and critical thinking skills.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new Swiper('.testimonials-slider', {
                loop: true,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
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
                },
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/academics.blade.php ENDPATH**/ ?>