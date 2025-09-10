

<?php $__env->startSection('title', 'Gallery - Hidden Treasures High School'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        :root {
            --primary: #0d6efd;
            --secondary: #6c757d;
            --dark: #212529;
            --light: #f8f9fa;
            --accent: #28a745;
        }
        body {
            font-family: 'Roboto', sans-serif;
            background: #f8f9fa;
        }
        h1, h2, h3 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
        }
        .py-6 {
            padding-top: 3rem !important;
            padding-bottom: 3rem !important;
        }
        /* Gallery Section */
        .gallery-section {
            background: #ffffff;
        }
        .gallery-section .nav-pills .nav-link {
            font-size: clamp(0.9rem, 1.8vw, 1rem);
            padding: 0.5rem 1.25rem;
            margin: 0.2rem;
            border-radius: 25px;
            color: var(--dark);
            background: var(--light);
            transition: all 0.3s ease;
        }
        .gallery-section .nav-pills .nav-link.active,
        .gallery-section .nav-pills .nav-link:hover {
            background: var(--primary);
            color: white;
        }
        .gallery-section .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
            margin-top: 1.5rem;
        }
        .gallery-section .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .gallery-section .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .gallery-section .gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 10px;
            display: block;
        }
        .gallery-section .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.65);
            color: white;
            padding: 0.75rem;
            opacity: 0;
            transition: opacity 0.3s ease;
            font-size: clamp(0.85rem, 1.8vw, 0.95rem);
            text-align: center;
        }
        .gallery-section .gallery-item:hover .gallery-caption {
            opacity: 1;
        }
        /* Video Section */
        .video-section {
            background: var(--light);
        }
        .video-section .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }
        .video-section .video-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .video-section .video-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .video-section .video-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }
        .video-section .play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 2.5rem;
            color: white;
            background: rgba(0, 0, 0, 0.5);
            padding: 0.75rem;
            border-radius: 50%;
            transition: transform 0.3s ease;
        }
        .video-section .video-item:hover .play-icon {
            transform: translate(-50%, -50%) scale(1.1);
        }
        .video-section .video-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.65);
            color: white;
            padding: 0.75rem;
            opacity: 0;
            transition: opacity 0.3s ease;
            font-size: clamp(0.85rem, 1.8vw, 0.95rem);
            text-align: center;
        }
        .video-section .video-item:hover .video-caption {
            opacity: 1;
        }
        /* Watermark */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: clamp(5rem, 8vw, 7rem);
            color: rgba(0, 0, 0, 0.05);
            pointer-events: none;
        }
        /* Responsive Design */
        @media (max-width: 576px) {
            .container-fluid {
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }
            .gallery-section .gallery-grid,
            .video-section .video-grid {
                grid-template-columns: 1fr;
            }
            .gallery-section .gallery-item img {
                height: 180px;
            }
            .video-section .video-item img {
                height: 160px;
            }
            .gallery-section .nav-pills .nav-link {
                font-size: clamp(0.8rem, 1.6vw, 0.9rem);
                padding: 0.4rem 1rem;
            }
            .gallery-section h2,
            .video-section h2 {
                font-size: clamp(1.4rem, 3vw, 1.8rem);
            }
        }
    </style>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Roboto&display=swap" rel="stylesheet">
    <!-- Font Awesome for Play Icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- PhotoSwipe CSS -->
    <link href="https://unpkg.com/photoswipe@5.4.2/dist/photoswipe.css" rel="stylesheet">

    <!-- Gallery Section -->
    <div class="container-fluid py-6 gallery-section position-relative">
        <div class="watermark">HiddenTreasures</div>
        <div class="container">
            <div class="text-center my-5">
                <h6 class="section-title bg-white text-primary px-3 d-inline-block">Memories</h6>
                <h2>Photo Gallery</h2>
            </div>
            <ul class="nav nav-pills justify-content-center mb-4" id="galleryTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-filter="all" type="button">All</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="events-tab" data-filter="events" type="button">Events</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="academics-tab" data-filter="academics" type="button">Academics</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sports-tab" data-filter="sports" type="button">Sports</button>
                </li>
            </ul>
            <div class="gallery-grid" id="galleryGrid">
                <!-- Gallery Item 1: Events -->
                <div class="gallery-item events" data-src="https://images.unsplash.com/photo-1516321497487-e288fb19713f">
                    <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=600&h=400" 
                         alt="Science Fair 2023"
                         loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Science+Fair+2023'">
                    <div class="gallery-caption">Science Fair 2023</div>
                </div>
                <!-- Gallery Item 2: Academics -->
                <div class="gallery-item academics" data-src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1">
                    <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=600&h=400" 
                         alt="Classroom Learning"
                         loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Classroom+Learning'">
                    <div class="gallery-caption">Classroom Learning</div>
                </div>
                <!-- Gallery Item 3: Sports -->
                <div class="gallery-item sports" data-src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211">
                    <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=600&h=400" 
                         alt="Track Meet 2024"
                         loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Track+Meet+2024'">
                    <div class="gallery-caption">Track Meet 2024</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Section -->
    <div class="container-fluid py-6 video-section position-relative">
        <div class="watermark">Shalom Academy</div>
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="section-title bg-white text-primary px-3 d-inline-block">Moments</h6>
                <h2>Video Gallery</h2>
            </div>
            <div class="video-grid">
                <!-- Video Item 1 -->
                <div class="video-item" data-bs-toggle="modal" data-bs-target="#videoModal1">
                    <img src="https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg" 
                         alt="Graduation Ceremony 2023"
                         loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Graduation+Ceremony'">
                    <i class="fas fa-play play-icon"></i>
                    <div class="video-caption">Graduation Ceremony 2023</div>
                </div>
                <!-- Video Item 2 -->
                <div class="video-item" data-bs-toggle="modal" data-bs-target="#videoModal2">
                    <img src="https://img.youtube.com/vi/3JZ_D3ELwOQ/hqdefault.jpg" 
                         alt="Sports Day Highlights"
                         loading="lazy"
                         onerror="this.src='https://via.placeholder.com/600x400?text=Sports+Day+Highlights'">
                    <i class="fas fa-play play-icon"></i>
                    <div class="video-caption">Sports Day Highlights</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Modals -->
    <div class="modal fade" id="videoModal1" tabindex="-1" aria-labelledby="videoModal1Label" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="videoModal1Label">Graduation Ceremony 2023</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ?rel=0" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="videoModal2" tabindex="-1" aria-labelledby="videoModal2Label" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="videoModal2Label">Sports Day Highlights</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/3JZ_D3ELwOQ?rel=0" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://unpkg.com/photoswipe@5.4.2/dist/photoswipe.umd.min.js"></script>
    <script src="https://unpkg.com/isotope-layout@3.0.6/dist/isotope.pkgd.min.js"></script>
    <script>
        // Initialize Isotope for filtering
        const grid = document.querySelector('#galleryGrid');
        const iso = new Isotope(grid, {
            itemSelector: '.gallery-item',
            layoutMode: 'masonry',
            masonry: {
                columnWidth: '.gallery-item',
                gutter: 20
            }
        });

        // Filter items on button click
        document.querySelectorAll('#galleryTabs .nav-link').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('#galleryTabs .nav-link').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                const filterValue = this.getAttribute('data-filter');
                iso.arrange({
                    filter: filterValue === 'all' ? '*' : '.' + filterValue
                });
            });
        });

        // Initialize PhotoSwipe
        const lightbox = new PhotoSwipeLightbox({
            gallery: '#galleryGrid',
            children: '.gallery-item',
            pswpModule: PhotoSwipe,
            showHideAnimationType: 'fade',
            bgOpacity: 0.9
        });
        lightbox.on('uiRegister', function() {
            lightbox.pswp.ui.registerElement({
                name: 'custom-caption',
                order: 9,
                isButton: false,
                appendTo: 'root',
                html: '',
                onInit: (el, pswp) => {
                    pswp.on('change', () => {
                        const currSlide = pswp.currSlide;
                        el.innerHTML = currSlide.element.querySelector('.gallery-caption').innerText;
                    });
                }
            });
        });
        lightbox.init();

        // Ensure images load correctly
        document.querySelectorAll('.gallery-item img, .video-item img').forEach(img => {
            img.addEventListener('error', function() {
                this.src = this.getAttribute('onerror').match(/'([^']+)'/)[1];
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/gallery.blade.php ENDPATH**/ ?>