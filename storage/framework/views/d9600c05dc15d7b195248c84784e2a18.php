<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - SSTAC</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #A2522B; /* Warm brown */
            --background: #F0FBFC; /* Light cyan */
            --white: #FFFFFF; /* White */
            --dark: #1f2937; /* Dark gray for text */
            --gradient: linear-gradient(135deg, #A2522B, #D47B4F);
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--dark);
        }
        .sidebar {
            background: var(--primary);
            color: var(--white);
            width: 260px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 1.5rem 1rem;
            transition: width 0.3s ease, transform 0.3s ease;
            z-index: 50;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        .sidebar.collapsed {
            width: 60px;
            overflow: hidden;
        }
        .sidebar.collapsed .sidebar-text {
            display: none;
        }
        .sidebar a {
            color: var(--white);
            padding: 0.75rem;
            display: flex;
            align-items: center;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(3px);
        }
        .sidebar a.active {
            background: var(--white);
            color: var(--primary);
        }
        .main-content {
            margin-left: 260px;
            padding: 2rem;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        .main-content.collapsed {
            margin-left: 60px;
        }
        .header {
            background: var(--gradient);
            color: var(--white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .dashboard-card {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        .announcement-card {
            background: var(--white);
            border-left: 4px solid var(--primary);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: box-shadow 0.3s ease;
        }
        .announcement-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .progress-bar {
            background: #e5e7eb;
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-bar-fill {
            background: var(--primary);
            height: 100%;
            transition: width 0.5s ease;
        }
        .calendar-event {
            background: var(--white);
            border-radius: 8px;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
        }
        .footer {
            background: var(--primary);
            color: var(--white);
            padding: 2rem 1rem;
            margin-top: 2rem;
        }
        .hamburger-btn {
            background: var(--primary);
            color: var(--white);
            padding: 0.75rem;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            transition: background 0.3s ease;
        }
        .hamburger-btn:hover {
            background: #854229; /* Darker brown */
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-260px);
            }
            .sidebar.active {
                transform: translateX(0);
                width: 260px;
            }
            .main-content {
                margin-left: 0;
            }
            .main-content.collapsed {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-3">
                
                <div class="sidebar-text">
                    <h2 class="text-xl font-bold">SSTAC Portal</h2>
                    <p class="text-sm text-gray-200">Welcome, <?php echo e(auth()->user()->name); ?></p>
                </div>
            </div>
            <button class="text-white hover:text-gray-200 md:hidden" onclick="toggleSidebar()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav>
            <a href="<?php echo e(route('student.dashboard')); ?>" class="active"><i class="fas fa-tachometer-alt mr-2"></i><span class="sidebar-text">Dashboard</span></a>
            <a href="<?php echo e(route('student.profile')); ?>"><i class="fas fa-user mr-2"></i><span class="sidebar-text">Profile</span></a>
            <a href="<?php echo e(route('student.results')); ?>"><i class="fas fa-chart-line mr-2"></i><span class="sidebar-text">Results</span></a>
            <a href="<?php echo e(route('student.e-learning')); ?>"><i class="fas fa-laptop mr-2"></i><span class="sidebar-text">e-Learning</span></a>
            <a href="<?php echo e(route('student.logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt mr-2"></i><span class="sidebar-text">Logout</span></a>
            <form id="logout-form" action="<?php echo e(route('student.logout')); ?>" method="POST" class="hidden">
                <?php echo csrf_field(); ?>
            </form>
        </nav>
        <button class="absolute top-4 right-4 text-white hover:text-gray-200 hidden md:block" onclick="toggleCollapse()">
            <i class="fas fa-bars" id="collapse-icon"></i>
        </button>
    </div>


    <!-- Main Content -->
    <main class="container mx-auto py-8">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

  
    <!-- Footer -->
    <footer class="footer">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0 text-center md:text-left">
                <h3 class="text-lg font-bold">Shalom Science and Technology Academy</h3>
                <p class="text-sm">Contact: info@sstac.sch.ng | +234 123 456 7890</p>
            </div>
            <div>
                <h3 class="text-lg font-bold mb-2">Newsletter</h3>
                <form action="/newsletter/subscribe" method="POST" class="flex">
                    <?php echo csrf_field(); ?>
                    <input type="email" name="email" placeholder="Enter your email" class="p-2 text-dark rounded-l-md focus:outline-none">
                    <button type="submit" class="bg-white text-primary p-2 rounded-r-md hover:bg-gray-100">Subscribe</button>
                </form>
            </div>
        </div>
    </footer>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }

        function toggleCollapse() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const icon = document.getElementById('collapse-icon');
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-arrow-right');
        }
    </script>
</body>
</html><?php /**PATH /home/apexgnoa/plus.apexjets.org/resources/views/layouts/app1.blade.php ENDPATH**/ ?>