

<?php $__env->startSection('title', 'School Events'); ?>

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
            background: linear-gradient(rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.6)), url('https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track.jpg') center/cover no-repeat;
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
        .countdown {
            display: flex;
            justify-content: center;
            gap: 1rem;
            font-size: clamp(0.9rem, 2vw, 1rem);
            font-weight: 700;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        .countdown span {
            min-width: 2.5rem;
            text-align: center;
        }
        /* Events Section */
        .events-section .filters {
            margin-bottom: 2rem;
        }
        .events-section .filter-btn {
            margin: 0.25rem;
            transition: background-color 0.3s ease;
        }
        .events-section .filter-btn.active {
            background-color: var(--primary);
            color: white;
        }
        .events-section .masonry-grid {
            column-gap: 1.5rem;
        }
        .events-section .event-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            break-inside: avoid;
            transition: transform 0.3s ease;
        }
        .events-section .event-card:hover {
            transform: scale(1.02);
        }
        .events-section img {
            border-radius: 10px 10px 0 0;
            aspect-ratio: 4/3;
            width: 100%;
        }
        .events-section h3 {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
        }
        .events-section p {
            font-size: clamp(0.9rem, 2.5vw, 1rem);
            line-height: 1.7;
        }
        /* Gallery Section */
        .gallery-section .swiper-slide {
            text-align: center;
        }
        .gallery-section img {
            aspect-ratio: 4/3;
            width: 100%;
            border-radius: 8px;
        }
        .gallery-section .caption {
            margin-top: 0.5rem;
            font-size: clamp(0.9rem, 2vw, 1rem);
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
            .events-section .masonry-grid {
                column-count: 1;
            }
            .events-section .filter-btn {
                width: 100%;
                text-align: center;
            }
            .countdown {
                flex-wrap: wrap;
                gap: 0.5rem;
                font-size: clamp(0.8rem, 1.8vw, 0.9rem);
            }
        }
        @media (min-width: 577px) {
            .events-section .masonry-grid {
                column-count: 2;
            }
        }
        @media (min-width: 992px) {
            .events-section .masonry-grid {
                column-count: 3;
            }
        }
    </style>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Roboto&display=swap" rel="stylesheet">

    <!-- Swiper CSS -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" rel="stylesheet">

    <!-- Isotope CSS -->
    <style>
        .masonry-grid .event-card { display: none; }
        .masonry-grid.isotope-initialized .event-card { display: block; }
    </style>

    <!-- Hero Section -->
    <div class="hero-section wow fadeIn" data-wow-delay="0.1s">
        <div class="watermark">Hidden Treasures</div>
        <div class="hero-content">
            <h1 class="wow fadeInUp" data-wow-delay="0.2s" style="color:white;">Join Our Vibrant Events</h1>
            <p class="wow fadeInUp mb-4" data-wow-delay="0.3s">Celebrate learning, creativity, and community at Hidden Treasures High School’s exciting events.</p>
            <div id="countdown" class="countdown wow fadeInUp" data-wow-delay="0.4s"></div>
            <a href="#events" class="btn btn-primary wow fadeInUp mt-3" data-wow-delay="0.5s">Explore Events</a>
        </div>
    </div>

    <!-- Upcoming Events Section -->
    <div class="container-fluid py-6 events-section" id="events">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">What’s Happening</h6>
                <h2 class="mb-5">Upcoming Events</h2>
            </div>
            <div class="filters text-center mb-4 wow fadeInUp" data-wow-delay="0.2s">
                <button class="btn btn-outline-primary filter-btn active" data-filter="*">All</button>
                <button class="btn btn-outline-primary filter-btn" data-filter=".academic">Academic</button>
                <button class="btn btn-outline-primary filter-btn" data-filter=".sports">Sports</button>
                <button class="btn btn-outline-primary filter-btn" data-filter=".cultural">Cultural</button>
            </div>
            <div class="masonry-grid">
                <div class="event-card academic wow fadeInUp" data-wow-delay="0.2s">
                    <img src="https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-scaled.jpg" 
                         srcset="https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-scaled.webp 600w, 
                                 https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-300x200.webp 300w, 
                                 https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-scaled.jpg 600w, 
                                 https://www.jks.edu.sa/wp-content/uploads/2023/10/Lab_3-300x200.jpg 300w" 
                         sizes="(max-width: 576px) 300px, 600px" 
                         alt="Science Fair" 
                         loading="lazy" 
                         onerror="this.src='https://via.placeholder.com/600x400?text=Science+Fair'">
                    <div class="p-3">
                        <h3>Science Fair 2025</h3>
                        <p>Date: July 10, 2025<br>Location: School Auditorium<br>Showcase innovative student projects.</p>
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#scienceFairModal">View Details</button>
                    </div>
                </div>
                <div class="event-card sports wow fadeInUp" data-wow-delay="0.3s">
                    <img src="https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track.jpg" 
                         srcset="https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track.webp 600w, 
                                 https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track-300x200.webp 300w, 
                                 https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track.jpg 600w, 
                                 https://media.premiumtimesng.com/wp-content/files/2017/10/Young-athletes-on-the-track-300x200.jpg 300w" 
                         sizes="(max-width: 576px) 300px, 600px" 
                         alt="Sports Day" 
                         loading="lazy" 
                         onerror="this.src='https://via.placeholder.com/600x400?text=Sports+Day'">
                    <div class="p-3">
                        <h3>Annual Sports Day</h3>
                        <p>Date: August 15, 2025<br>Location: School Field<br>Compete in track and field events.</p>
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#sportsDayModal">View Details</button>
                    </div>
                </div>
                <div class="event-card cultural wow fadeInUp" data-wow-delay="0.4s">
                    <img src="https://www.raymondgeddes.com/cdn/shop/articles/best-classroom-size.jpg?v=1682075794" 
                         srcset="https://www.raymondgeddes.com/cdn/shop/articles/best-classroom-size.webp?v=1682075794 600w, 
                                 https://www.raymondgeddes.com/cdn/shop/articles/best-classroom-size-300x200.webp?v=1682075794 300w, 
                                 https://www.raymondgeddes.com/cdn/shop/articles/best-classroom-size.jpg?v=1682075794 600w, 
                                 https://www.raymondgeddes.com/cdn/shop/articles/best-classroom-size-300x200.jpg?v=1682075794 300w" 
                         sizes="(max-width: 576px) 300px, 600px" 
                         alt="Cultural Festival" 
                         loading="lazy" 
                         onerror="this.src='https://via.placeholder.com/600x400?text=Cultural+Festival'">
                    <div class="p-3">
                        <h3>Cultural Festival</h3>
                        <p>Date: September 20, 2025<br>Location: Main Hall<br>Celebrate diversity with performances.</p>
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#culturalFestivalModal">View Details</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <!-- Past Events Gallery Section -->
<div class="container-fluid py-6 bg-light gallery-section">
    <div class="watermark">Hidden Treasures</div>
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Memories</h6>
            <h2 class="mb-5">Past Events</h2>
        </div>
        <div class="swiper gallery-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="https://fordschool.umich.edu/sites/default/files/styles/large/public/2025-05/2024-spirit-day-2-featured-1090x681px.jpg?itok=2bvf6gZc"
                         alt="Spirit Day 2024" loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Event+Image'">
                    <div class="caption">Spirit Day 2024</div>
                </div>
                <div class="swiper-slide">
                    <img src="https://www.fm.pitt.edu/sites/default/files/20231011_JW_ILOVEPITTDAY2023_0026.jpg"
                         alt="I Love Pitt Day" loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Event+Image'">
                    <div class="caption">I Love Pitt Day</div>
                </div>
                <div class="swiper-slide">
                    <img src="https://eventthood.com/wp-content/uploads/2023/07/62a8e9a50f19b73012512a91_college-students-hanging-out-on-campus.jpg"
                         alt="Campus Hangout" loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Event+Image'">
                    <div class="caption">Campus Hangout</div>
                </div>
                <div class="swiper-slide">
                    <img src="https://i0.wp.com/www.gigsalad.com/blog/wp-content/uploads/2022/01/iStock-1037044238.jpg?fit=2121%2C1414&ssl=1"
                         alt="Campus Games Day" loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Event+Image'">
                    <div class="caption">Games Day Fun</div>
                </div>
                <div class="swiper-slide">
                    <img src="https://i0.wp.com/www.advanceeducation.com/wp-content/uploads/2022/06/iStock-1349297974-scaled.jpg"
                         alt="STEM Workshop" loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Event+Image'">
                    <div class="caption">STEM Workshop</div>
                </div>
                <div class="swiper-slide">
                    <img src="https://study.com/cimages/multimages/16/ctips4.jpg"
                         alt="Career Tips Seminar" loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Event+Image'">
                    <div class="caption">Career Tips Seminar</div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</div>

    <!-- Event Registration Form Section -->
    <div class="container-fluid py-6 register-form">
        <div class="watermark">Hidden Treasures</div>
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Participate</h6>
                <h2 class="mb-5">Event Registration</h2>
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
                            <label for="event" class="form-label">Event</label>
                            <select class="form-control <?php $__errorArgs = ['event'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="event" name="event" required>
                                <option value="">Select Event</option>
                                <option value="Science Fair 2025" <?php echo e(old('event') == 'Science Fair 2025' ? 'selected' : ''); ?>>Science Fair 2025</option>
                                <option value="Annual Sports Day" <?php echo e(old('event') == 'Annual Sports Day' ? 'selected' : ''); ?>>Annual Sports Day</option>
                                <option value="Cultural Festival" <?php echo e(old('event') == 'Cultural Festival' ? 'selected' : ''); ?>>Cultural Festival</option>
                            </select>
                            <?php $__errorArgs = ['event'];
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
                        <button type="submit" class="btn btn-primary w-100 py-3">Register Now</button>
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
                <h2 class="mb-4">Stay Updated</h2>
                <p class="mb-4">Subscribe to our newsletter for the latest event updates or download our 2025 event calendar.</p>
                <a href="<?php echo e(url('/newsletter')); ?>" class="btn btn-outline-light mx-2">Subscribe</a>
                <a href="<?php echo e(asset('calendar/2025.pdf')); ?>" class="btn btn-outline-light mx-2">Download Calendar</a>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div class="modal fade" id="scienceFairModal" tabindex="-1" aria-labelledby="scienceFairModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="scienceFairModalLabel">Science Fair 2025</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Join us to explore innovative student projects in science and technology. Open to all grades, with awards for top entries.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="sportsDayModal" tabindex="-1" aria-labelledby="sportsDayModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sportsDayModalLabel">Annual Sports Day</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Compete in track and field events, fostering teamwork and sportsmanship. All students and parents are welcome.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="culturalFestivalModal" tabindex="-1" aria-labelledby="culturalFestivalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="culturalFestivalModalLabel">Cultural Festival</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Celebrate diversity with music, dance, and drama performances by our talented students.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <!-- Isotope JS -->
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Countdown Timer
            const eventDate = new Date('2025-07-10T09:00:00');
            function updateCountdown() {
                const now = new Date();
                const diff = eventDate - now;
                if (diff <= 0) {
                    document.getElementById('countdown').innerHTML = 'Event Started!';
                    return;
                }
                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                document.getElementById('countdown').innerHTML = `
                    <span>${days}d</span> <span>${hours}h</span> <span>${minutes}m</span> <span>${seconds}s</span>
                `;
            }
            updateCountdown();
            setInterval(updateCountdown, 1000);

            // Swiper Slider
            new Swiper('.gallery-slider', {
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
                    992: {
                        slidesPerView: 3,
                    },
                },
            });

            // Isotope Masonry
            const grid = document.querySelector('.masonry-grid');
            const iso = new Isotope(grid, {
                itemSelector: '.event-card',
                layoutMode: 'masonry',
                masonry: {
                    columnWidth: '.event-card',
                    gutter: 24,
                },
            });
            const filterBtns = document.querySelectorAll('.filter-btn');
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    const filterValue = this.getAttribute('data-filter');
                    iso.arrange({ filter: filterValue });
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/events.blade.php ENDPATH**/ ?>