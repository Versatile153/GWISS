

<?php $__env->startSection('title', 'About Page'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* Prevent horizontal scroll */
    body {
        overflow-x: hidden;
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
        padding-left: 10px !important;
        padding-right: 10px !important;
    }
    @media (max-width: 576px) {
        .carousel-item {
            margin-top: -20px !important; /* Adjusted to account for navbar */
        }
        .carousel-inner .row {
            margin-top: 5rem !important;
            padding: 0 10px !important;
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
        .service-item h2 {
            font-size: 1.4rem !important;
        }
        .service-item p {
            font-size: 0.95rem !important;
        }
        .section-title {
            font-size: 0.95rem !important;
        }
        .about-section h1 {
            font-size: 1.7rem !important;
        }
        .about-section p {
            font-size: 0.95rem !important;
        }
        .category h1 {
            font-size: 1.7rem !important;
        }
        .category p {
            font-size: 0.95rem !important;
        }
        .watermark {
            font-size: 1.8rem !important;
            opacity: 0.08 !important;
        }
        /* Ensure images and containers don't overflow */
        .about-section img, .category img {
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
            max-width: 35px !important;
            max-height: 35px !important;
        }
        .navbar-brand h2 {
            font-size: 1.2rem;
        }
        .navbar {
            padding: 8px 5px !important;
        }
    }
</style>

<!-- Carousel Start -->
<div class="container-fluid p-0 mb-5">
    <div class="watermark">Hidden Treasures High School</div>
    <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active position-relative">
                <img class="img-fluid w-100" src="https://i.imgur.com/0L40VZE.jpeg" alt="School Building">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.75);">
                    <div class="container">
                        <div class="row justify-content-start mt-4 mt-sm-0">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white">About Us</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Established in 2006 in Okwojo Ngwo, Enugu State, HTHS is a premier STEM-focused school dedicated to fostering innovation and excellence.</p>
                                <a href="/hidden/admission" class="btn btn-primary py-md-3 px-md-5 me-3">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item position-relative">
                <img class="img-fluid w-100" src="https://i.imgur.com/vWRlEb1.jpeg" alt="Students Learning">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.75);">
                    <div class="container">
                        <div class="row justify-content-start mt-4 mt-sm-0">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white">Our Commitment</h1>
                                <p class="fs-5 text-white mb-4 pb-2">In Okwojo Ngwo, we nurture well-rounded leaders with exceptional STEM skills and strong moral values for Nigeria's future.</p>
                                <a href="/hidden/admission" class="btn btn-primary py-md-3 px-md-5 me-3">Enroll Now</a>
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

<!-- Service Start -->
<div class="container-fluid py-5">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6 col-sm-12 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-eye text-primary mb-4"></i>
                        <h2 class="mb-3">Our Vision</h2>
                        <p class="fs-5">To empower the next generation in Okwojo Ngwo, Enugu State, with cutting-edge STEM education for Nigeria's scientific and technological advancement.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-sm-12 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-tasks text-primary mb-4"></i>
                        <h2 class="mb-3">Our Mission</h2>
                        <p class="fs-5">To foster holistic development through practical STEM education, equipping students in Okwojo Ngwo with skills and character for a prosperous Nigeria.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Service End -->

<!-- About Start -->
<div class="container-fluid py-5 about-section">
    <div class="watermark">Hidden</div>
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100" src="https://i.imgur.com/ZRU6G0F.jpeg" alt="About School" style="object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <h6 class="section-title bg-white text-start text-primary pe-3">From the Directors</h6>
                <h1 class="mb-4">Hidden Treasures</h1>
                <p class="mb-4">At Hidden Treasures High School in Okwojo Ngwo, Enugu State, we are committed to providing peace of mind for parents by nurturing their children’s intellectual, physical, and moral growth. Founded in 2006, our school upholds a sacred responsibility to develop well-rounded students through exceptional education.</p>
                <p class="mb-4">Our focus on Science, Technology, Engineering, and Mathematics (STEM) equips students with practical skills for a tech-driven world. With state-of-the-art facilities, including a robotics lab, we foster innovation and hands-on learning tailored to the needs of Okwojo Ngwo’s vibrant community.</p>
                <p class="mb-4">Beyond academics, we prioritize character development, instilling values like integrity and resilience to prepare students for life’s challenges. Our day and boarding programs create a supportive environment where students thrive as future leaders.</p>
                <p class="mb-4">Dr. & Prof. (Mrs.) Winifred Onu</p>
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
            <h6 class="section-title bg-white text-center text-primary px-3">Why You Should Enroll</h6>
            <h1 class="mb-5">Discover Our Strengths</h1>
        </div>
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100" src="https://i.imgur.com/tgMouLR.jpeg" alt="State-of-the-art Facilities" style="object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-4">State-of-the-art Facilities</h1>
                <p class="mb-4">In Okwojo Ngwo, our advanced facilities include modern classrooms, science and robotics labs, sports fields, and creative arts studios. These resources provide an ideal environment for academic excellence and personal growth, ensuring students thrive in both day and boarding settings.</p>
            </div>
        </div>
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-4">Experienced and Dedicated Staff</h1>
                <p class="mb-4">Our passionate faculty in Okwojo Ngwo uses innovative teaching methods to inspire curiosity and cater to diverse learning styles. They mentor students in critical thinking and collaborate with parents to provide holistic support, ensuring academic and personal success.</p>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100" src="https://i.imgur.com/6yeo78z.jpeg" alt="Experienced Staff" style="object-fit: cover;">
                </div>
            </div>
        </div>
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100" src="https://i.imgur.com/vUgBipY.jpeg" alt="Holistic Education" style="object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-4">Holistic Education Approach</h1>
                <p class="mb-4">Our curriculum in Okwojo Ngwo balances rigorous academics with arts, sports, and character education. We foster creativity, teamwork, and values like respect and empathy through community engagement, preparing students for success in all aspects of life.</p>
            </div>
        </div>
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-4">Strong Morals and Values</h1>
                <p class="mb-4">We cultivate a supportive community in Okwojo Ngwo, emphasizing respect, integrity, and empathy. Through team-building and service projects, we instill a sense of responsibility, empowering students to contribute positively to society.</p>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100" src="https://i.imgur.com/TsxCZh2.jpeg" alt="Strong Morals" style="object-fit: cover;">
                </div>
            </div>
        </div>
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100" src="https://i.imgur.com/0G8EC6B.jpeg" alt="Proven Success" style="object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-4">Proven Track Record of Success</h1>
                <p class="mb-4">Since 2006, our graduates from Okwojo Ngwo have excelled in universities and careers, earning scholarships and awards. Our robust STEM programs and extracurriculars develop leadership and skills, supported by a strong alumni network.</p>
            </div>
        </div>
    </div>
</div>
<!-- Categories End -->

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/front/about.blade.php ENDPATH**/ ?>