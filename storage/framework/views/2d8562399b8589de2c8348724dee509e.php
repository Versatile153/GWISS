<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Hidden Treasures</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-slide-in {
            animation: slideIn 0.6s ease-out;
        }
        .animate-fade-in {
            animation: fadeIn 1s ease-out;
        }
        .watermark {
            position: fixed;
            opacity: 0.03;
            font-size: clamp(1.5rem, 5vw, 3rem);
            color: #00d4ff;
            transform: rotate(-45deg);
            pointer-events: none;
            z-index: 0;
        }
        .ripple {
            position: relative;
            overflow: hidden;
        }
        .ripple::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }
        .ripple:hover::before {
            width: 300px;
            height: 300px;
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        /* Modal Styles */
        .modal {
            z-index: 1000;
            display: flex;
        }
        .modal-backdrop {
            z-index: 999;
            cursor: pointer;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-200 font-sans text-gray-900 relative overflow-x-hidden">
    <!-- Watermarks -->
    <div class="watermark top-[20%] left-[10%]">Hidden Treasures</div>
    <div class="watermark top-[60%] left-[30%]">HTHS</div>
    <div class="watermark top-[40%] right-[20%]">Hidden Treasures</div>
    <div class="watermark bottom-[10%] right-[10%]">HTHS</div>

    <!-- Header Navigation -->
    <header class="bg-white/95 backdrop-blur-md shadow-md fixed top-0 left-0 right-0 z-50">
        <div class="relative">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center">
                    <a href="/" class="text-xl font-bold text-blue-600 flex items-center">
                        <i class="fas fa-school mr-2"></i> Hidden Treasures
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="/" class="text-gray-700 hover:text-blue-600 transition-colors">Home</a>
                    <a href="/teacher/dashboard" class="text-gray-700 hover:text-blue-600 font-semibold transition-colors">Dashboard</a>
                    <a href="/teacher/profile" class="text-gray-700 hover:text-blue-600 transition-colors">Profile</a>
                    <a href="<?php echo e(route('logout')); ?>" class="text-red-600 hover:text-red-700 transition-colors" onclick="event.preventDefault(); showLogoutModal();">Logout</a>
                </div>
                <button id="hamburger" class="md:hidden text-blue-600 p-2 rounded-full hover:bg-blue-100 transition-transform hover:scale-110" aria-label="Toggle Sidebar">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </nav>
            <!-- SVG Wave Background -->
            <svg class="absolute bottom-0 left-0 w-full h-8" viewBox="0 0 1440 50" preserveAspectRatio="none">
                <path fill="#00d4ff" fill-opacity="0.1" d="M0,50 C320,30,520,70,720,50 C920,30,1120,70,1440,50 V0 H0 V50 Z"></path>
            </svg>
        </div>
    </header>

    <!-- Overlay for Mobile Sidebar -->
    <div id="overlay" class="fixed inset-0 bg-black/50 z-40 hidden transition-opacity duration-300" aria-hidden="true"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed top-0 left-0 w-64 h-full bg-white/95 backdrop-blur-md shadow-lg transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out z-50 md:top-16 md:h-[calc(100vh-4rem)]" aria-label="Teacher Navigation">
        <div class="p-6 flex flex-col h-full">
            <div class="flex items-center justify-between mb-6 md:mb-4">
                <h5 class="text-blue-600 text-lg font-semibold">Teacher Menu</h5>
                <button id="sidebar-toggle" class="md:block hidden text-blue-600 hover:bg-blue-100 p-2 rounded-full transition-transform duration-300 hover:rotate-180" aria-label="Toggle Sidebar Width">
                    <i class="fas fa-chevron-left"></i>
                </button>
            </div>
            <nav class="flex-1">
                <ul class="space-y-2">
                    <li>
                        <a href="#curriculum" class="flex items-center p-3 rounded-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white transition-all ripple" title="Curriculum">
                            <i class="fas fa-book w-6 text-blue-600"></i>
                            <span class="ml-3">Curriculum</span>
                        </a>
                    </li>
                    <li>
                        <a href="#results" class="flex items-center p-3 rounded-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white transition-all ripple" title="Results">
                            <i class="fas fa-chart-line w-6 text-blue-600"></i>
                            <span class="ml-3">Results</span>
                        </a>
                    </li>
                    <li>
                        <a href="/teacher/profile" class="flex items-center p-3 rounded-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white transition-all ripple" title="Profile">
                            <i class="fas fa-user w-6 text-blue-600"></i>
                            <span class="ml-3">Profile</span>
                        </a>
                    </li>
                    <li>
                        <a href="/teacher/schedules" class="flex items-center p-3 rounded-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white transition-all ripple" title="Schedules">
                            <i class="fas fa-calendar w-6 text-blue-600"></i>
                            <span class="ml-3">Schedules</span>
                        </a>
                    </li>
                    <li>
                        <a href="/teacher/e-learning" class="flex items-center p-3 rounded-lg hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white transition-all ripple" title="e-Learning">
                            <i class="fas fa-laptop w-6 text-blue-600"></i>
                            <span class="ml-3">e-Learning</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('logout')); ?>" class="flex items-center p-3 rounded-lg hover:bg-red-500 hover:text-white transition-all ripple" onclick="event.preventDefault(); showLogoutModal();" title="Logout">
                            <i class="fas fa-sign-out-alt w-6 text-red-600"></i>
                            <span class="ml-3">Logout</span>
                        </a>
                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="hidden">
                            <?php echo csrf_field(); ?>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Session Notification Modals -->
    <?php if(session('success')): ?>
        <div id="success-modal" class="modal fixed inset-0 flex items-center justify-center bg-black/50 modal-backdrop" aria-labelledby="success-modal-title">
            <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-xl animate-fade-in">
                <h3 id="success-modal-title" class="text-lg font-semibold text-green-600">Success</h3>
                <p class="text-gray-700 mt-2"><?php echo e(session('success')); ?></p>
                <button onclick="closeModal('success-modal')" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors">OK</button>
            </div>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div id="error-modal" class="modal fixed inset-0 flex items-center justify-center bg-black/50 modal-backdrop" aria-labelledby="error-modal-title">
            <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-xl animate-fade-in">
                <h3 id="error-modal-title" class="text-lg font-semibold text-red-600">Error</h3>
                <p class="text-gray-700 mt-2"><?php echo e(session('error')); ?></p>
                <button onclick="closeModal('error-modal')" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors">OK</button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Logout Confirmation Modal (Hidden by Default) -->
    <div id="logout-modal" class="modal fixed inset-0 flex items-center justify-center bg-black/50 modal-backdrop hidden" aria-labelledby="logout-modal-title">
        <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-xl animate-fade-in">
            <h3 id="logout-modal-title" class="text-lg font-semibold text-gray-900">Confirm Logout</h3>
            <p class="text-gray-700 mt-2">Are you sure you want to log out?</p>
            <div class="mt-4 flex justify-end space-x-2">
                <button onclick="closeModal('logout-modal')" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">Cancel</button>
                <button onclick="document.getElementById('logout-form').submit()" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors">Log Out</button>
            </div>
        </div>
    </div>


    <!-- Main Content -->
    <main class="container mx-auto py-8">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

  
    <script>
        // Modal Functions
        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        function showModal(modalId, message = '') {
            const modal = document.getElementById(modalId);
            if (modal) {
                if (message && modal.querySelector('p')) {
                    modal.querySelector('p').textContent = message;
                }
                modal.classList.remove('hidden');
            }
        }

        function showLogoutModal() {
            showModal('logout-modal');
        }

        // Close modals on backdrop click
        document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
            backdrop.addEventListener('click', (e) => {
                if (e.target === backdrop) {
                    closeModal(backdrop.id);
                }
            });
        });

        // Sidebar and Hamburger Logic
        const sidebar = document.getElementById('sidebar');
        const hamburger = document.getElementById('hamburger');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const mainContent = document.getElementById('main-content');
        const overlay = document.getElementById('overlay');

        // Initialize sidebar state
        const sidebarState = localStorage.getItem('sidebarState') || 'expanded';
        if (sidebarState === 'collapsed' && window.innerWidth >= 768) {
            sidebar.classList.add('w-16');
            sidebar.classList.remove('w-64');
            mainContent.classList.remove('md:ml-64');
            mainContent.classList.add('md:ml-16');
            sidebarToggle.querySelector('i').classList.remove('fa-chevron-left');
            sidebarToggle.querySelector('i').classList.add('fa-chevron-right');
            document.querySelectorAll('#sidebar li span').forEach(span => span.classList.add('hidden'));
        }

        // Hamburger Menu Toggle (Mobile)
        hamburger.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
            sidebar.setAttribute('aria-hidden', sidebar.classList.contains('-translate-x-full') ? 'true' : 'false');
        });

        // Sidebar Toggle (Desktop)
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('w-16');
            sidebar.classList.toggle('w-64');
            mainContent.classList.toggle('md:ml-64');
            mainContent.classList.toggle('md:ml-16');
            const icon = sidebarToggle.querySelector('i');
            icon.classList.toggle('fa-chevron-left');
            icon.classList.toggle('fa-chevron-right');
            document.querySelectorAll('#sidebar li span').forEach(span => span.classList.toggle('hidden'));
            localStorage.setItem('sidebarState', sidebar.classList.contains('w-16') ? 'collapsed' : 'expanded');
        });

        // Close Sidebar on Link Click (Mobile)
        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                    sidebar.setAttribute('aria-hidden', 'true');
                }
            });
        });

        // Close Sidebar on Overlay Click (Mobile)
        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            sidebar.setAttribute('aria-hidden', 'true');
        });

        // Smooth Scroll for Sidebar Links
        document.querySelectorAll('#sidebar a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Curriculum Form Validation
        document.getElementById('curriculum-form')?.addEventListener('submit', function (e) {
            const file = document.getElementById('curriculum_file').value;
            const subject = document.getElementById('subject').value.trim();
            const spinner = document.getElementById('curriculum-spinner');
            const button = document.getElementById('curriculum-submit-btn');

            if (!file.endsWith('.pdf')) {
                e.preventDefault();
                showModal('curriculum-error-modal', 'Please upload a PDF file.');
            } else if (!subject) {
                e.preventDefault();
                showModal('curriculum-error-modal', 'Please enter a subject.');
            } else {
                spinner.classList.remove('hidden');
                button.disabled = true;
            }
        });

        // Results Form Validation
        document.getElementById('results-form')?.addEventListener('submit', function (e) {
            const file = document.getElementById('results_file').value;
            const term = document.getElementById('term').value;
            const spinner = document.getElementById('results-spinner');
            const button = document.getElementById('results-submit-btn');

            if (!file.match(/\.(xlsx|csv)$/i)) {
                e.preventDefault();
                showModal('results-error-modal', 'Please upload an Excel (.xlsx) or CSV file.');
            } else if (!term) {
                e.preventDefault();
                showModal('results-error-modal', 'Please select a term.');
            } else {
                spinner.classList.remove('hidden');
                button.disabled = true;
            }
        });

        // Keyboard Navigation for Sidebar and Modals
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                // Close modals
                document.querySelectorAll('.modal:not(.hidden)').forEach(modal => {
                    closeModal(modal.id);
                });
                // Close sidebar
                if (!sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                    sidebar.setAttribute('aria-hidden', 'true');
                    hamburger.focus();
                }
            }
        });
    </script>
</body>
</html><?php /**PATH /home/apexgnoa/plus.apexjets.org/resources/views/layouts/teacher.blade.php ENDPATH**/ ?>