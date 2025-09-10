

<?php $__env->startSection('title', 'HomePage'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* Prevent horizontal scroll */
    html, body {
        overflow-x: hidden;
        width: 100%;
        margin: 0;
        padding: 0;
    }
    .container-fluid, .container, .carousel, .carousel-inner, .carousel-item, .card, img {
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
        background: linear-gradient(rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.85)), url('https://i.imgur.com/0L40VZE.jpeg') no-repeat center center;
        background-size: cover;
        padding: 20px 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }
    /* Testimonial section adjustments */
    .testimonial-section {
        background: #f8f9fa url('https://i.imgur.com/DTRs2S7.jpeg') no-repeat center center;
        background-size: cover;
        padding: 40px 0;
        min-height: 400px;
        display: block !important;
        visibility: visible !important;
    }
    .carousel-item .row {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .card {
        border-radius: 10px;
        transition: transform 0.3s ease;
        background: #fff;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .card img {
        object-fit: cover;
        width: 100px;
        height: 100px;
    }
    .watermark {
        z-index: 1;
        opacity: 0.05;
    }
    .carousel-control-prev-icon, .carousel-control-next-icon {
        background-color: #0185EA;
    }
    #testimonialCarousel {
        display: block !important;
        visibility: visible !important;
    }
    @media (max-width: 576px) {
        .carousel-section {
            min-height: 80vh;
            margin-top: 2rem !important; /* Increased space above carousel */
        }
        .carousel-item {
            margin-top: -40px !important;
        }
        .carousel-item:nth-child(2) {
            margin-top: -30px !important;
        }
        .carousel-inner .row {
            margin-top: 4rem !important; /* Reduced space above text */
            padding: 0 15px !important;
        }
        .carousel-item h5 {
            font-size: 1.2rem !important;
        }
        .carousel-item h1 {
            font-size: 2rem !important;
        }
        .carousel-item p {
            font-size: 1rem !important;
        }
        .carousel-item .btn {
            font-size: 0.9rem !important;
            padding: 0.75rem 1.5rem !important;
        }
        .service-item h5 {
            font-size: 1.1rem !important;
        }
        .service-item p {
            font-size: 0.95rem !important;
        }
        .section-title {
            font-size: 1rem !important;
        }
        .about-section h1 {
            font-size: 1.8rem !important;
        }
        .about-section p {
            font-size: 1rem !important;
        }
        .about-section .btn {
            font-size: 0.9rem !important;
        }
        .category h1 {
            font-size: 1.8rem !important;
        }
        .category h5 {
            font-size: 1.1rem !important;
        }
        .category small {
            font-size: 0.9rem !important;
        }
        .testimonial-section {
            padding: 20px 8px !important;
        }
        .testimonial-section .row {
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem !important;
        }
        .card {
            width: 100%;
            max-width: 350px;
        }
        .card h5 {
            font-size: 1.2rem !important;
        }
        .card small {
            font-size: 0.9rem !important;
        }
        .card p {
            font-size: 0.95rem !important;
        }
        .text-center h2 {
            font-size: 1.7rem !important;
        }
        .watermark {
            font-size: 2rem !important;
            opacity: 0.1 !important;
        }
        .card img {
            max-width: 80px !important;
            max-height: 80px !important;
        }
        .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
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
<div class="carousel-section mb-5">
    <div class="watermark">Hidden Treasures</div>
    <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active position-relative">
                <img class="img-fluid w-100" src="https://i.imgur.com/0L40VZE.jpeg" alt="School Building" loading="lazy" onerror="this.src='https://via.placeholder.com/1200x500?text=School+Building'">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.85);">
                    <div class="container">
                        <div class="row justify-content-start mt-4 mt-sm-0">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white">Our Vision</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Empowering the next generation of Nigerian innovators through cutting-edge STEM education in Okwojo Ngwo, Enugu State.</p>
                                <a href="/hidden/about" class="btn btn-primary py-md-3 px-md-5 me-3">Read More</a>
                                <a href="/hidden/admission" class="btn btn-light py-md-3 px-md-5">Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item position-relative">
                <img class="img-fluid w-100" src="https://i.imgur.com/o3U6fHG.jpeg" alt="Students Learning" loading="lazy" onerror="this.src='https://via.placeholder.com/1200x500?text=Students+Learning'">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.85);">
                    <div class="container">
                        <div class="row justify-content-start mt-4 mt-sm-0">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white">Our Mission</h1>
                                <p class="fs-5 text-white mb-4 pb-2">To nurture young minds in Okwojo Ngwo with practical STEM skills, fostering character, leadership, and technological expertise for Nigeria's future prosperity.</p>
                                <a href="/hidden/about" class="btn btn-primary py-md-3 px-md-5 me-3">Read More</a>
                                <a href="/hidden/admission" class="btn btn-light py-md-3 px-md-5">Enroll Now</a>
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

<!-- Service Start -->
<div class="container-fluid py-5">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-graduation-cap text-primary mb-4"></i>
                        <h5 class="mb-3">Expert Faculty</h5>
                        <p>Learn from dedicated educators in Okwojo Ngwo, committed to unlocking every student's potential.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-globe text-primary mb-4"></i>
                        <h5 class="mb-3">Holistic Education</h5>
                        <p>Receive a balanced education in Enugu State, blending academic excellence with moral values.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-home text-primary mb-4"></i>
                        <h5 class="mb-3">Advanced STEM Programs</h5>
                        <p>Engage in hands-on STEM training designed to prepare students for global technological challenges.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-book-open text-primary mb-4"></i>
                        <h5 class="mb-3">Modern Infrastructure</h5>
                        <p>Experience learning in state-of-the-art facilities, including robotics labs, in Okwojo Ngwo.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Service End -->

<!-- About Start -->
<div class="container-fluid py-5 about-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100" src="https://i.imgur.com/Ubvxmto.jpeg" alt="About School" style="object-fit: cover;" loading="lazy" onerror="this.src='https://via.placeholder.com/600x400?text=About+School'">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <h6 class="section-title bg-white text-start text-primary pe-3">About Us</h6>
                <h1 class="mb-4">Welcome to Hidden Treasures</h1>
                <p class="mb-4">Located in Okwojo Ngwo, Enugu State, Hidden Treasures High School is a premier institution founded in 2006 to advance STEM education. Renowned for its day and boarding facilities, the school has earned accolades for fostering scientific and technological innovation among students.</p>
                <p class="mb-4">Equipped with cutting-edge laboratories, including a dedicated robotics lab, our school empowers students with practical skills for a tech-driven future, rooted in the vibrant community of Ngwo.</p>
                <div class="row gy-2 gx-4 mb-4">
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Expert Faculty</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Online Learning</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Global Certifications</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Advanced Facilities</p>
                    </div>
                </div>
                <a class="btn btn-primary py-3 px-5 mt-2" href="/hidden/about">Read More</a>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Categories Start -->
<div class="container-fluid py-5 category">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Facilities</h6>
            <h1 class="mb-5">Our Facilities</h1>
        </div>
        <div class="row g-3">
            <div class="col-lg-7 col-md-6">
                <div class="row g-3">
                    <div class="col-lg-12 col-md-12 wow zoomIn" data-wow-delay="0.1s">
                        <a class="position-relative d-block overflow-hidden" href="/hidden/facility">
                            <img class="img-fluid" src="https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-scaled.jpg" alt="Laboratories" loading="lazy" onerror="this.src='https://via.placeholder.com/600x400?text=Laboratories'">
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                <h5 class="m-0">Laboratories</h5>
                                <small class="text-primary">3 Advanced Labs</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.3s">
                        <a class="position-relative d-block overflow-hidden" href="/hidden/facility">
                            <img class="img-fluid" src="https://i.imgur.com/8aCnV3n.jpeg" alt="Sports Fields" loading="lazy" onerror="this.src='https://via.placeholder.com/300x200?text=Sports+Fields'">
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                <h5 class="m-0">Sports</h5>
                                <small class="text-primary">2 Sporting Fields</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.5s">
                        <a class="position-relative d-block overflow-hidden" href="/hidden/facility">
                            <img class="img-fluid" src="https://i.imgur.com/tgMouLR.jpeg" alt="ICT Centers" loading="lazy" onerror="this.src='https://via.placeholder.com/300x200?text=ICT+Centers'">
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                <h5 class="m-0">ICT</h5>
                                <small class="text-primary">3 ICT Centers</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-6 wow zoomIn" data-wow-delay="0.7s" style="min-height: 350px;">
                <a class="position-relative d-block h-100 overflow-hidden" href="/hidden/facility">
                    <img class="img-fluid position-absolute w-100 h-100" src="https://i.imgur.com/vUgBipY.jpeg" alt="Classrooms" style="object-fit: cover;" loading="lazy" onerror="this.src='https://via.placeholder.com/400x350?text=Classrooms'">
                    <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                        <h5 class="m-0">Classrooms</h5>
                        <small class="text-primary">12 Classrooms</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Categories End -->

<!-- Testimonial Start -->
<div class="container-fluid py-5 testimonial-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="section-title text-primary fw-bold" style="font-family: 'Georgia', serif;">Testimonials</h6>
            <h2 class="fw-bold" style="font-family: 'Georgia', serif;">What Our Community Says</h2>
        </div>
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="row justify-content-center g-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0 text-center p-3">
                                <img src="https://www.ietp.com/sites/default/files/styles/large/public/Fiche-EdPartners.png?itok=bk1Tnlqy" class="rounded-circle mx-auto mb-3" alt="Chinwe Okoye" loading="lazy" onerror="this.src='https://via.placeholder.com/100x100?text=Chinwe+Okoye'">
                                <h5 class="mb-0">Chinwe Okoye</h5>
                                <small class="text-muted">Parent</small>
                                <div class="mt-3">
                                    <p class="text-muted small">"Hidden Treasures has transformed my daughter's interest in science. The hands-on STEM labs are exceptional!"</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0 text-center p-3">
                                <img src="https://www.thecable.ng/wp-content/uploads/2024/01/Teacher-Nigerian.png" class="rounded-circle mx-auto mb-3" alt="Emeka Nwosu" loading="lazy" onerror="this.src='https://via.placeholder.com/100x100?text=Emeka+Nwosu'">
                                <h5 class="mb-0">Emeka Nwosu</h5>
                                <small class="text-muted">Student</small>
                                <div class="mt-3">
                                    <p class="text-muted small">"The robotics club at HTS gave me the skills to compete internationally. I’m so grateful!"</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="row justify-content-center g-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0 text-center p-3">
                                <img src="https://www.bellanaija.com/wp-content/uploads/2016/10/dreamstime_m_12528934.jpg" class="rounded-circle mx-auto mb-3" alt="Ngozi Eze" loading="lazy" onerror="this.src='https://via.placeholder.com/100x100?text=Ngozi+Eze'">
                                <h5 class="mb-0">Ngozi Eze</h5>
                                <small class="text-muted">Parent</small>
                                <div class="mt-3">
                                    <p class="text-muted small">"The teachers are dedicated, and the facilities are top-notch. My son loves going to school every day."</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0 text-center p-3">
                                <img src="https://i.imgur.com/EX5nXTA.jpeg" class="rounded-circle mx-auto mb-3" alt="Adaobi Chukwu" loading="lazy" onerror="this.src='https://via.placeholder.com/100x100?text=Adaobi+Chukwu'">
                                <h5 class="mb-0">Adaobi Chukwu</h5>
                                <small class="text-muted">Alumna</small>
                                <div class="mt-3">
                                    <p class="text-muted small">"HTS prepared me for university with a strong STEM foundation. I’m now studying engineering!"</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</div>
<!-- Testimonial End -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/welcome.blade.php ENDPATH**/ ?>