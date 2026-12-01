@extends('layouts.app')

@section('title', 'Boarding Life')

@section('content')
<style>
    /* Prevent horizontal scroll */
    html, body {
        overflow-x: hidden;
        width: 100%;
        margin: 0;
        padding: 0;
    }
    .container-fluid, .container, .carousel, .carousel-inner, .carousel-item, img, .masonry-gallery, .gallery-item {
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
    /* Boarding header with background image */
    .boarding-header {
        position: relative;
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%), url('https://i.imgur.com/ZvLbaEv.jpeg') no-repeat center center;
        background-size: cover;
        padding: 20px 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }
    .boarding-section {
        background: #f0f4ff;
    }
    /* Masonry gallery adjustments */
    .masonry-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 15px;
        padding: 20px 0;
    }
    .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        transition: transform 0.3s ease;
    }
    .gallery-item img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
    }
    .gallery-item:hover {
        transform: scale(1.05);
    }
    .gallery-item .caption {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 10px;
        text-align: center;
        font-size: 0.9rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .gallery-item:hover .caption {
        opacity: 1;
    }
    .watermark {
        z-index: 1;
        opacity: 0.05;
    }
    @media (max-width: 576px) {
        .boarding-header {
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
        .boarding-section {
            padding-left: 8px !important;
            padding-right: 8px !important;
        }
        .boarding-section h1 {
            font-size: 1.7rem !important;
        }
        .boarding-section h5 {
            font-size: 1.2rem !important;
        }
        .boarding-section p, .boarding-section small {
            font-size: 0.95rem !important;
        }
        .section-title {
            font-size: 0.95rem !important;
        }
        .watermark {
            font-size: 1.8rem !important;
            opacity: 0.08 !important;
        }
        /* Masonry gallery mobile adjustments */
        .masonry-gallery {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
        }
        .gallery-item .caption {
            font-size: 0.85rem !important;
            padding: 8px;
        }
        /* Ensure images don't overflow */
        .carousel-item img, .gallery-item img, .boarding-section img {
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
<div class="container-fluid p-0 mb-5 boarding-header">
    <div class="watermark">Hidden Treasures</div>
    <div id="boardingCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#boardingCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#boardingCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active position-relative">
                <img class="img-fluid w-100" src="https://i.imgur.com/ZvLbaEv.jpeg" alt="Boarding Dormitory" onerror="this.src='https://via.placeholder.com/1200x500?text=Boarding+Dormitory'">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.85);">
                    <div class="container">
                        <div class="row justify-content-start mt-4 mt-sm-0">
                            <div class="col-sm-10 col-lg-6 ms-lg-5" style="max-width: 550px;"> <!-- reduced width + left spacing -->
                                <h5 class="text-primary text-uppercase mb-3" style="font-family: 'Georgia', serif;">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white" style="font-family: 'Georgia', serif;">Boarding Life</h1>
                                <p class="fs-5 text-white mb-4 pb-2">
                                    Discover a vibrant community in Okwojo Ngwo, where students grow through discipline, camaraderie, and enriching experiences.
                                </p>
                                <a href="/hidden/about" class="btn btn-primary py-md-3 px-md-5 me-3">Learn More</a>
                                <a href="/hidden/admission" class="btn btn-light py-md-3 px-md-5">Apply Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item position-relative">
                <img class="img-fluid w-100" src="https://i.imgur.com/vWRlEb1.jpeg" alt="Boarding Activities" onerror="this.src='https://via.placeholder.com/1200x500?text=Boarding+Activities'">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.85);">
                    <div class="container">
                        <div class="row justify-content-start mt-4 mt-sm-0">
                            <div class="col-sm-10 col-lg-6 ms-lg-5" style="max-width: 550px;"> <!-- reduced width + left spacing -->
                                <h5 class="text-primary text-uppercase mb-3" style="font-family: 'Georgia', serif;">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white" style="font-family: 'Georgia', serif;">Student Life</h1>
                                <p class="fs-5 text-white mb-4 pb-2">
                                    Engage in a dynamic blend of academics, sports, and cultural activities in Enugu State, fostering holistic growth.
                                </p>
                                <a href="/hidden/about" class="btn btn-primary py-md-3 px-md-5 me-3">Learn More</a>
                                <a href="/hidden/admission" class="btn btn-light py-md-3 px-md-5">Apply Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Carousel Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#boardingCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#boardingCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
<!-- Carousel End -->

<!-- Boarding Life Start -->
<div class="container-fluid py-5 boarding-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3" style="font-family: 'Georgia', serif;">Boarding Life</h6>
            <h1 class="mb-5" style="font-family: 'Georgia', serif;">Life at Our Boarding School</h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-bed text-primary mb-4"></i>
                        <h5 class="mb-3">Cozy Dormitories</h5>
                        <p>Spacious, modern dorms in Okwojo Ngwo offer a comfortable and secure space for rest and study.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-utensils text-primary mb-4"></i>
                        <h5 class="mb-3">Healthy Dining</h5>
                        <p>Enjoy nutritious, locally sourced meals in our dining hall, tailored to diverse dietary preferences.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-users text-primary mb-4"></i>
                        <h5 class="mb-3">Supportive Community</h5>
                        <p>Our house parents and counselors provide 24/7 guidance, fostering a sense of belonging.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Boarding Life End -->

<!-- Photo Gallery Start -->
<div class="container-fluid py-5 boarding-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3" style="font-family: 'Georgia', serif;">Photo Gallery</h6>
            <h1 class="mb-5" style="font-family: 'Georgia', serif;">Boarding Activities</h1>
        </div>
        <div class="masonry-gallery">
            <div class="gallery-item wow zoomIn" data-wow-delay="0.1s">
                <img src="https://i.imgur.com/8aCnV3n.jpeg" alt="Sports Activity" loading="lazy" onerror="this.src='https://via.placeholder.com/250x250?text=Sports+Activity'">
                <div class="caption">Students enjoying a soccer match on our fields</div>
            </div>
            <div class="gallery-item wow zoomIn" data-wow-delay="0.2s">
                <img src="https://i.imgur.com/ZvLbaEv.jpeg" alt="Study Session" loading="lazy" onerror="this.src='https://via.placeholder.com/250x250?text=Study+Session'">
                <div class="caption">Collaborative study session in the quiet study room</div>
            </div>
            <div class="gallery-item wow zoomIn" data-wow-delay="0.3s">
                <img src="https://www.tantuaschool.com/uploads/culture/ibibio/ibi2.jpg" alt="Cultural Event" loading="lazy" onerror="this.src='https://via.placeholder.com/250x250?text=Cultural+Event'">
                <div class="caption">Cultural day celebration showcasing Nigerian heritage</div>
            </div>
            <div class="gallery-item wow zoomIn" data-wow-delay="0.4s">
                <img src="https://images.squarespace-cdn.com/content/v1/614cd18723a5f5651a9bf298/1df7bff6-dc0d-41c5-a6e8-2faae2aebdc9/Dorm+8.jpg" alt="Dorm Life" loading="lazy" onerror="this.src='https://via.placeholder.com/250x250?text=Dorm+Life'">
                <div class="caption">Students bonding in the cozy dormitory lounge</div>
            </div>
            <div class="gallery-item wow zoomIn" data-wow-delay="0.5s">
                <img src="https://i.imgur.com/vWRlEb1.jpeg" alt="Group Activity" loading="lazy" onerror="this.src='https://via.placeholder.com/250x250?text=Group+Activity'">
                <div class="caption">Team-building activities during weekend programs</div>
            </div>
        </div>
    </div>
</div>
<!-- Photo Gallery End -->

<!-- Boarding Facilities Start -->
<div class="container-fluid py-5 category boarding-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3" style="font-family: 'Georgia', serif;">Boarding Facilities</h6>
            <h1 class="mb-5" style="font-family: 'Georgia', serif;">Our Boarding Facilities</h1>
        </div>
        <div class="row g-3">
            <div class="col-lg-7 col-md-6">
                <div class="row g-3">
                    <div class="col-lg-12 col-md-12 wow zoomIn" data-wow-delay="0.1s">
                        <a class="position-relative d-block overflow-hidden" href="/hidden/facility">
                            <img class="img-fluid" src="https://i.imgur.com/PYVRwbM.jpeg" alt="Dormitories" loading="lazy" onerror="this.src='https://via.placeholder.com/600x400?text=Dormitories'">
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                <h5 class="m-0">Dormitories</h5>
                                <small class="text-primary">4 Modern Dorm Buildings</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.3s">
                        <a class="position-relative d-block overflow-hidden" href="/hidden/facility">
                            <img class="img-fluid" src="https://i.imgur.com/8aCnV3n.jpeg" alt="Recreational Areas" loading="lazy" onerror="this.src='https://via.placeholder.com/300x200?text=Recreational+Areas'">
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                <h5 class="m-0">Recreational Areas</h5>
                                <small class="text-primary">2 Outdoor Spaces</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.5s">
                        <a class="position-relative d-block overflow-hidden" href="/hidden/facility">
                            <img class="img-fluid" src="https://i.imgur.com/tgMouLR.jpeg" alt="Study Rooms" loading="lazy" onerror="this.src='https://via.placeholder.com/300x200?text=Study+Rooms'">
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                <h5 class="m-0">Study Rooms</h5>
                                <small class="text-primary">3 Quiet Study Areas</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-6 wow zoomIn" data-wow-delay="0.7s" style="min-height: 350px;">
                <a class="position-relative d-block h-100 overflow-hidden" href="/hidden/facility">
                    <img class="img-fluid position-absolute w-100 h-100" src="https://i.imgur.com/AWni9zc.jpeg" alt="Dining Hall" style="object-fit: cover;" loading="lazy" onerror="this.src='https://via.placeholder.com/400x350?text=Dining+Hall'">
                    <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                        <h5 class="m-0">Dining Hall</h5>
                        <small class="text-primary">Spacious & Modern Dining Area</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Boarding Facilities End -->

<!-- About Boarding Start -->
<div class="container-fluid py-5 boarding-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100" src="https://i.imgur.com/8YFzKT4.jpeg" alt="Boarding Community" style="object-fit: cover;" loading="lazy" onerror="this.src='https://via.placeholder.com/600x400?text=Boarding+Community'">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <h6 class="section-title bg-white text-start text-primary pe-3" style="font-family: 'Georgia', serif;">About Boarding</h6>
                <h1 class="mb-4" style="font-family: 'Georgia', serif;">A Home Away From Home</h1>
                <p class="mb-4">Since 2006, Hidden Treasures High School in Okwojo Ngwo has offered a nurturing boarding environment. Our modern dormitories, structured routines, and vibrant community ensure students thrive academically and socially.</p>
                <p class="mb-4">With dedicated house parents, daily activities, and state-of-the-art facilities, we create a supportive space for students to build lifelong skills and friendships in Enugu State.</p>
                <div class="row gy-2 gx-4 mb-4">
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Safe & Secure Campus</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>24/7 Supervision</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Structured Daily Routine</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Extracurricular Programs</p>
                    </div>
                </div>
                <a class="btn btn-primary py-3 px-5 mt-2" href="/hidden/admission">Apply Now</a>
            </div>
        </div>
    </div>
</div>
<!-- About Boarding End -->
@endsection