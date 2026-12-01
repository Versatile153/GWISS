@extends('layouts.app')

@section('title', 'Facilities Page')

@section('content')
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
    /* Category section adjustments */
    .category img {
        aspect-ratio: 4/3;
        max-height: 300px;
        width: 100%;
        object-fit: cover;
    }
    .category h1 {
        font-size: clamp(1.25rem, 4vw, 1.75rem);
    }
    .category p {
        font-size: clamp(0.85rem, 2.5vw, 0.95rem);
    }
    .watermark {
        z-index: 1;
        opacity: 0.05;
    }
    @media (max-width: 576px) {
        .carousel-item {
            margin-top: -10px !important; /* Adjusted for navbar */
            height: 80vh; /* Reduced height for mobile */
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
        .container-fluid.category {
            padding-left: 8px !important;
            padding-right: 8px !important;
        }
        .category .row {
            flex-direction: column;
            gap: 1rem;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .category .row:nth-child(even) .col-md-6:first-child {
            order: 2;
        }
        .category .row:nth-child(even) .col-md-6:last-child {
            order: 1;
        }
        .category h1 {
            font-size: 1.7rem !important;
        }
        .category p {
            font-size: 0.95rem !important;
            margin-bottom: 0.75rem;
        }
        .section-title {
            font-size: 0.95rem !important;
        }
        .watermark {
            font-size: 1.8rem !important;
            opacity: 0.08 !important;
        }
        /* Ensure images don't overflow */
        .category img, .carousel-item img {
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
<div class="container-fluid p-0 mb-5">
    <div class="watermark">Hidden Treasures</div>
    <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active position-relative">
                <img class="img-fluid w-100" src="https://i.imgur.com/8aCnV3n.jpeg" alt="Science Lab" onerror="this.src='https://via.placeholder.com/1200x500?text=Science+Lab'">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.75);">
                    <div class="container">
                        <div class="row justify-content-start mt-4 mt-sm-0">
                            <div class="col-sm-10 col-lg-6 ms-lg-5" style="max-width: 550px;"> <!-- reduced width + left spacing -->
                                <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white">Our Facilities</h1>
                                <p class="fs-5 text-white mb-4 pb-2">
                                    At Hidden Treasures High School, our state-of-the-art facilities provide an unparalleled environment for academic excellence, creativity, and physical development.
                                </p>
                                <a href="{{ url('/hidden/admission') }}" class="btn btn-primary py-md-3 px-md-5 me-3">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item position-relative">
                <img class="img-fluid w-100" src="https://i.imgur.com/tgMouLR.jpeg" alt="Classroom" onerror="this.src='https://via.placeholder.com/1200x500?text=Classroom'">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, 0.75);">
                    <div class="container">
                        <div class="row justify-content-start mt-4 mt-sm-0">
                            <div class="col-sm-10 col-lg-6 ms-lg-5" style="max-width: 550px;"> <!-- reduced width + left spacing -->
                                <h5 class="text-primary text-uppercase mb-3">Hidden Treasures High School</h5>
                                <h1 class="display-3 text-white">Modern Learning Spaces</h1>
                                <p class="fs-5 text-white mb-4 pb-2">
                                    Our advanced classrooms and labs are equipped with cutting-edge technology to foster innovation and hands-on learning.
                                </p>
                                <a href="{{ url('/hidden/admission') }}" class="btn btn-primary py-md-3 px-md-5 me-3">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Controls -->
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

<!-- Categories Start -->
<div class="container-fluid py-5 category">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp py-4 py-md-5" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-primary d-inline-block px-3 py-1 rounded shadow-sm mb-2 small fw-semibold">
                Our State-of-the-art Facilities
            </h6>
            <h1 class="mb-4 fw-bold fs-3 fs-md-1">
                Explore Our Campus
            </h1>
        </div>
        <div class="row g-3 g-md-5">
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="position-relative">
                    <img class="img-fluid" 
                         src="https://i.imgur.com/tgMouLR.jpeg" 
                         srcset="https://i.imgur.com/tgMouLR.jpeg 600w, 
                                 https://i.imgur.com/tgMouLR.jpeg 300w" 
                         sizes="(max-width: 576px) 300px, 600px" 
                         alt="Computer Labs" 
                         loading="lazy" 
                         onerror="this.src='https://via.placeholder.com/600x400?text=Computer+Labs'">
                </div>
            </div>
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-3 mb-md-4">State-of-the-Art Computer Labs</h1>
                <p class="mb-3 mb-md-4">Our computer labs at Hidden Treasures High School are equipped with the latest hardware and software, providing students with the tools they need to develop coding skills, engage in digital design, and explore computer science concepts. Each workstation features high-performance computers, dual monitors, and the latest software for programming, graphic design, and data analysis. Interactive learning software, virtual simulation programs, and access to online educational resources support both individual and collaborative projects, ensuring students are well-prepared for the digital world.</p>
            </div>
        </div>
        <div class="row g-3 g-md-5">
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-3 mb-md-4">Modern Science Labs</h1>
                <p class="mb-3 mb-md-4">Our science labs are outfitted with cutting-edge equipment, enabling students to conduct experiments and explore scientific theories through hands-on learning. Catering to biology, chemistry, physics, and environmental science, our labs feature high-quality microscopes, lab benches with built-in gas and water supplies, and specialized apparatus. These facilities support Hidden Treasures High School’s commitment to STEM education, fostering critical thinking and problem-solving skills through practical experimentation.</p>
            </div>
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="position-relative">
                    <img class="img-fluid" 
                         src="https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-scaled.jpg" 
                         srcset="https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-scaled.jpg 600w, 
                                 https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-300x200.jpg 300w" 
                         sizes="(max-width: 576px) 300px, 600px" 
                         alt="Science Labs" 
                         loading="lazy" 
                         onerror="this.src='https://via.placeholder.com/600x400?text=Science+Labs'">
                </div>
            </div>
        </div>
        <div class="row g-3 g-md-5">
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="position-relative">
                    <img class="img-fluid" 
                         src="https://i.imgur.com/aMu7456.jpeg" 
                         srcset="https://i.imgur.com/aMu7456.jpeg 600w, 
                                 https://i.imgur.com/aMu7456.jpeg 300w" 
                         sizes="(max-width: 576px) 300px, 600px" 
                         alt="Sports Facilities" 
                         loading="lazy" 
                         onerror="this.src='https://via.placeholder.com/600x400?text=Sports+Facilities'">
                </div>
            </div>
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-3 mb-md-4">Comprehensive Sports Facilities</h1>
                <p class="mb-3 mb-md-4">Physical activity is essential at Hidden Treasures High School, and our sports facilities promote fitness, teamwork, and a healthy lifestyle. Our modern gymnasium includes fitness equipment, basketball courts, and indoor tracks, while outdoor fields feature soccer pitches, baseball diamonds, and tennis courts. Specialized courts for volleyball and badminton allow students to explore diverse athletic interests, supporting a well-rounded education.</p>
            </div>
        </div>
        <div class="row g-3 g-md-5">
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-3 mb-md-4">Advanced Learning Spaces</h1>
                <p class="mb-3 mb-md-4">Our classrooms at Hidden Treasures High School are equipped with interactive whiteboards, high-speed internet, and digital projectors, making learning engaging and interactive. Flexible seating arrangements and ergonomic furniture create a comfortable environment, fostering collaboration and active participation. These tools allow teachers to incorporate multimedia resources, online research, and virtual simulations into lessons.</p>
            </div>
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="position-relative">
                    <img class="img-fluid" 
                         src="https://www.raymondgeddes.com/cdn/shop/articles/best-classroom-size.jpg?v=1682075794" 
                         srcset="https://www.raymondgeddes.com/cdn/shop/articles/best-classroom-size.jpg?v=1682075794 600w, 
                                 https://www.raymondgeddes.com/cdn/shop/articles/best-classroom-size-300x200.jpg?v=1682075794 300w" 
                         sizes="(max-width: 576px) 300px, 600px" 
                         alt="Classrooms" 
                         loading="lazy" 
                         onerror="this.src='https://via.placeholder.com/600x400?text=Classrooms'">
                </div>
            </div>
        </div>
        <div class="row g-3 g-md-5">
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="position-relative">
                    <img class="img-fluid" 
                         src="https://i.imgur.com/nOmUvD0.jpeg" 
                         srcset="https://i.imgur.com/nOmUvD0.jpeg 600w, 
                                 https://i.imgur.com/nOmUvD0.jpeg 300w" 
                         sizes="(max-width: 576px) 300px, 600px" 
                         alt="Campus Environment" 
                         loading="lazy" 
                         onerror="this.src='https://via.placeholder.com/600x400?text=Campus+Environment'">
                </div>
            </div>
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-3 mb-md-4">Safe and Comfortable Environment</h1>
                <p class="mb-3 mb-md-4">At Hidden Treasures High School, student safety and comfort are paramount. Our campus features advanced security systems, including surveillance cameras and secure access points, ensuring a safe environment. Spacious, well-ventilated classrooms with ample natural light and climate control create a pleasant atmosphere. Common areas provide spaces for relaxation and socialization, fostering a strong sense of community.</p>
            </div>
        </div>
        <div class="row g-3 g-md-5">
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <h1 class="mb-3 mb-md-4">Practical Engineering Lab</h1>
                <p class="mb-3 mb-md-4">Our engineering lab at Hidden Treasures High School is equipped with state-of-the-art tools and resources, allowing students to engage in practical projects that bridge theory and application. Featuring 3D printers, robotics kits, and prototyping equipment, the lab supports hands-on learning in mechanical, electrical, and civil engineering. Students collaborate on real-world challenges, developing problem-solving skills and preparing for STEM careers.</p>
            </div>
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="position-relative">
                    <img class="img-fluid" 
                         src="https://grundtvigpolytechnic.com/wp-content/uploads/2024/04/DSC_0060-scaled.jpeg" 
                         srcset="https://grundtvigpolytechnic.com/wp-content/uploads/2024/04/DSC_0060-scaled.jpeg 600w, 
                                 https://grundtvigpolytechnic.com/wp-content/uploads/2024/04/DSC_0060-scaled.jpeg 300w" 
                         sizes="(max-width: 576px) 300px, 600px" 
                         alt="Engineering Lab" 
                         loading="lazy" 
                         onerror="this.src='https://via.placeholder.com/600x400?text=Engineering+Lab'">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Categories End -->
@endsection