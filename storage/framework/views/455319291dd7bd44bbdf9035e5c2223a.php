<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- SEO Meta -->
  <title>Hidden Treasures High School, Okwojo Ngwo</title>
    <meta name="title" content="Hidden Treasures High School, Okwojo Ngwo" />
    <meta name="description" content="Empowering students through academic excellence, moral integrity, and a strong foundation in STEM education in Okwojo Ngwo." />
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://hiddentreasureshighschool.com/" />
    <meta property="og:title" content="Hidden Treasures High School, Okwojo Ngwo" />
    <meta property="og:description" content="Founded in 2006, Hidden Treasures High School nurtures well-rounded students through rigorous academics, character building, and hands-on STEM innovation." />
    <meta property="og:image" content="https://hiddentreasureshighschool.com/images/logo.jpg" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="https://hiddentreasureshighschool.com/" />
    <meta name="twitter:title" content="Hidden Treasures High School, Okwojo Ngwo" />
    <meta name="twitter:description" content="Delivering academic excellence and moral growth with a focus on STEM and innovation in Okwojo Ngwo." />
    <meta name="twitter:image" content="https://hiddentreasureshighschool.com/images/logo.jpg" />

    <!-- Favicons -->
    <link rel="icon" href="https://hiddentreasureshighschool.com/images/favicon.ico" type="image/x-icon" />
    <link rel="apple-touch-icon" href="https://hiddentreasureshighschool.com/images/apple-touch-icon.png" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">

    <!-- Minimal CSS for New Additions -->
    <style>
        /* Watermark Styling for All Sections */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.1;
            font-size: 5rem;
            color: #0d6efd;
            font-family: 'Heebo', sans-serif;
            pointer-events: none;
            z-index: 0;
        }
        @media (max-width: 768px) {
            .watermark {
                font-size: 3rem;
            }
        }

        /* SVG Background for Carousel */
        .container-fluid.p-0.mb-5 {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%230d6efd' fill-opacity='0.1' d='M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,0,320L0,96Z'%3E%3C/path%3E%3C/svg%3E");
            background-size: cover;
            background-position: center;
            position: relative;
        }
        @media (max-width: 768px) {
            .container-fluid.p-0.mb-5 {
                margin-top: 60px; /* Increased top spacing on mobile */
            }
        }

        /* Ensure Carousel Visibility */
        .carousel-item {
            position: relative;
            min-height: 500px;
        }
        .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block !important;
        }
        .carousel-item .position-absolute {
            z-index: 2;
        }

        /* Carousel Text Responsiveness */
        .carousel-item .container {
            padding: 20px;
        }
        .carousel-item h5 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }
        .carousel-item h1 {
            font-size: 3.5rem;
            line-height: 1.2;
        }
        .carousel-item p {
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }
        .carousel-item .btn {
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
        }
        @media (max-width: 768px) {
            .carousel-item {
                min-height: 400px;
            }
            .carousel-item h5 {
                font-size: 1rem;
            }
            .carousel-item h1 {
                font-size: 2rem;
            }
            .carousel-item p {
                font-size: 0.9rem;
            }
            .carousel-item .btn {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
            }
            .carousel-item .col-sm-10 {
                padding: 0 10px;
            }
        }
        @media (max-width: 576px) {
            .carousel-item h1 {
                font-size: 1.5rem;
            }
            .carousel-item p {
                font-size: 0.8rem;
            }
        }

        /* Sticky Navbar */
        .navbar.sticky-top {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1030;
            transition: top 0.3s;
        }

        /* Dropdown Navigation Styling */
        .navbar-nav .nav-item.dropdown {
            position: relative;
        }
        .dropdown-menu {
            margin-top: 0;
            border-radius: 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            min-width: 150px;
            text-align: center;
        }
        .dropdown-menu .dropdown-item {
            padding: 10px 20px;
            transition: background-color 0.2s;
        }
        .dropdown-menu .dropdown-item:hover {
            background-color: #0d6efd;
            color: #fff;
        }
        .navbar-nav .nav-link {
            padding: 15px 20px !important;
            font-size: 1rem;
            font-weight: 500;
        }
        .navbar-nav .dropdown-toggle::after {
            vertical-align: middle;
        }
        @media (max-width: 991px) {
            .dropdown-menu {
                text-align: left;
                border: none;
                background-color: #f8f9fa;
            }
        }

        /* Section Containers with Relative Positioning for Watermark */
        .container-fluid.py-5, .container-fluid.bg-dark {
            position: relative;
        }
    </style>
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
       <!-- Mobile Display -->
<a href="/" class="navbar-brand d-flex align-items-center px-4 px-lg-5 d-lg-none">
    <h2 class="m-0 text-primary">
        <img height="50px" width="50px" src="https://i.imgur.com/sdFqLkN.jpeg" alt="Logo"> HTHS
    </h2>
</a>

<!-- Desktop Display -->
<a href="/" class="navbar-brand d-flex align-items-center px-4 px-lg-5 d-none d-lg-flex">
    <h2 class="m-0 text-primary">
        <img height="50px" width="50px" src="https://i.imgur.com/sdFqLkN.jpeg" alt="Logo"> Hidden Treasures
    </h2>
</a>

        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="/" class="nav-item nav-link active">Home</a>
                <a href="/hidden/about" class="nav-item nav-link">About</a>
                <a href="/hidden/facility" class="nav-item nav-link">Facilities</a>
                <a href="/boarding/hidden" class="nav-item nav-link">Boardings</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Portal</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="/students/portal" class="dropdown-item">Students' Portal</a>
                        <a href="/hidden/staffs" class="dropdown-item">Staff Portal</a>
                    </div>
                </div>
                <a href="/hidden/news" class="nav-item nav-link">News</a>
            </div>
            <a href="/hidden/admission" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Enroll Now<i class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->
    <!-- Main Content -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    
    
    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">School Administration</h6>
                <h1 class="mb-5">Our Leadership Team</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="https://i.imgur.com/8SlfgvE.jpeg" alt="Dr. Wilfred Onu">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                       
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="https://i.imgur.com/RYGcpoF.jpeg" alt="Professor Victoria Onu">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                       
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="https://i.imgur.com/68YeiIP.jpeg" alt="Ikechukwu Onu">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                       
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="https://i.imgur.com/m7DVX44.jpeg" alt="Engr. Tochukwu Onu">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i7056fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                      
                    </div>
                </div>
                
                 <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="https://i.imgur.com/45I40N2.jpeg" alt="Engr. Tochukwu Onu">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i7056fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                      
                    </div>
                </div>
                
                
                
                 <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="https://i.imgur.com/ZGALcTt.jpeg" alt="Engr. Tochukwu Onu">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i7056fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                      
                    </div>
                </div>
                
                
                 <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="https://i.imgur.com/x9CUczB.jpeg" alt="Engr. Tochukwu Onu">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i7056fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
    <<style>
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
    /* Testimonial section adjustments */
    .testimonial-section {
        background: #f8f9fa url('https://i.imgur.com/DTRs2S7.jpeg') no-repeat center center;
        background-size: cover;
        padding: 40px 0;
        min-height: 400px;
        display: block !important; /* Ensure visibility */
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
        border: 1px solid rgba(0, 0, 0, 0.1); /* Temporary border for debugging */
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
    /* Ensure carousel visibility */
    #testimonialCarousel {
        display: block !important;
        visibility: visible !important;
    }
    @media (max-width: 767.98px) {
        .testimonial-section {
            padding: 20px 8px !important;
        }
        .carousel-item .row {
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
        .section-title {
            font-size: 0.95rem !important;
        }
        .text-center h2 {
            font-size: 1.7rem !important;
        }
        .watermark {
            font-size: 1.8rem !important;
            opacity: 0.08 !important;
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

 <!-- Footer Start -->
<div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="watermark">Hidden Treasures</div>
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6">
                <h4 class="text-white mb-3">Quick Links</h4>
                <a class="btn btn-link" href="<?php echo e(url('/hidden/about')); ?>">About Us</a>
                <a class="btn btn-link" href="<?php echo e(url('/hidden/admission')); ?>">Admission</a>
                <a class="btn btn-link" href="<?php echo e(url('/hidden/facility')); ?>">Facilities</a>
                <div class="dropdown">
                    <a class="btn btn-link dropdown-toggle" href="#" role="button" id="moreLinksDropdown" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More Links">
                        More
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="moreLinksDropdown">
                        <li><a class="dropdown-item" href="<?php echo e(url('/hidden/academics')); ?>">Academics</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(url('/hidden/events')); ?>">Events</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(url('/hidden/alumni')); ?>">Alumni</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(url('/hidden/careers')); ?>">Careers</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(url('/hidden/gallery')); ?>">Gallery</a></li>
                 
                    </ul>
                </div>
                <a class="btn btn-link" href="<?php echo e(url('/students/portal')); ?>">Student Portal</a>
                <a class="btn btn-link" href="<?php echo e(url('/hidden/faqs')); ?>">FAQs & Help</a>
                <a class="btn btn-link" href="<?php echo e(url('/hidden/privacy')); ?>">Privacy & Terms</a>
            </div>
            <div class="col-lg-6 col-md-6">
                <h4 class="text-white mb-3">Contact</h4>
                <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Hidden Treasures High School, Opposite PRODA, PRODA Junction, Industrial Layout, Emene, Enugu State, Nigeria</p>
                <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+234 803 778 6593, +234 909 925 6743</p>
                <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@hiddentreasures.sch.ng</p>
                <div class="d-flex pt-2">
                    <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="text-white mb-3">Newsletter</h4>
                <p>Subscribe to our newsletter</p>
                <div class="position-relative mx-auto" style="max-width: 400px;">
                    <input class="form-control border-0 w-100 py-3 ps-4 pe-5" type="email" placeholder="Your email">
                    <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    © <a class="border-bottom" href="#">Hidden Treasures High School</a>, All Rights Reserved.
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->
<style>
    /* Scoped CSS for dropdown styling */
    .footer .dropdown-toggle.btn-link {
        color: #ffffff;
        text-decoration: none;
        padding: 0;
        display: block;
        width: 100%;
        text-align: left;
    }
    .footer .dropdown-toggle.btn-link:hover {
        color: #0d6efd;
    }
    .footer .dropdown-menu {
        background-color: #343a40;
        border: none;
    }
    .footer .dropdown-item {
        color: #ffffff;
        padding: 0.5rem 1rem;
    }
    .footer .dropdown-item:hover,
    .footer .dropdown-item:focus {
        background-color: #495057;
        color: #0d6efd;
    }
    @media (max-width: 576px) {
        .footer .dropdown-menu {
            width: 100%;
            text-align: left;
        }
    }
</style>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>

    <!-- Template Javascript -->
    <script>
        (function ($) {
            "use strict";

            // Spinner
            var spinner = function () {
                setTimeout(function () {
                    if ($('#spinner').length > 0) {
                        $('#spinner').removeClass('show');
                    }
                }, 1);
            };
            spinner();

            // Initiate the wowjs
            new WOW().init();

            // Dropdown on mouse hover
            const $dropdown = $(".dropdown");
            const $dropdownToggle = $(".dropdown-toggle");
            const $dropdownMenu = $(".dropdown-menu");
            const showClass = "show";

            $(window).on("load resize", function() {
                if (this.matchMedia("(min-width: 992px)").matches) {
                    $dropdown.hover(
                        function() {
                            const $this = $(this);
                            $this.addClass(showClass);
                            $this.find($dropdownToggle).attr("aria-expanded", "true");
                            $this.find($dropdownMenu).addClass(showClass);
                        },
                        function() {
                            const $this = $(this);
                            setTimeout(function() {
                                $this.removeClass(showClass);
                                $this.find($dropdownToggle).attr("aria-expanded", "false");
                                $this.find($dropdownMenu).removeClass(showClass);
                            }, 200);
                        }
                    );
                } else {
                    $dropdown.off("mouseenter mouseleave");
                }
            });

            // Back to top button
            $(window).scroll(function () {
                if ($(this).scrollTop() > 300) {
                    $('.back-to-top').fadeIn('slow');
                } else {
                    $('.back-to-top').fadeOut('slow');
                }
            });
            $('.back-to-top').click(function () {
                $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
                return false;
            });
        })(jQuery);
    </script>
</body>

</html><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/layouts/app.blade.php ENDPATH**/ ?>