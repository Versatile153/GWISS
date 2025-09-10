<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Student Dashboard - Hidden Treasures High School</title>
    <meta name="title" content="Hidden Treasures High School, Okwojo Ngwo">
    <meta name="description" content="Nurturing students in Okwojo Ngwo through intellectual, physical, and moral growth with a strong STEM foundation and hands-on innovation.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://hiddentreasureshighschool.com.ng/">
    <meta property="og:title" content="Hidden Treasures High School, Okwojo Ngwo">
    <meta property="og:description" content="Founded in 2006, we provide peace of mind to parents by fostering intellectual, physical, and moral development in students. Our STEM focus and robotics lab support hands-on, tech-driven learning.">
    <meta property="og:image" content="https://i.imgur.com/sdFqLkN.jpeg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://hiddentreasureshighschool.com.ng/">
    <meta name="twitter:title" content="Hidden Treasures High School, Okwojo Ngwo">
    <meta name="twitter:description" content="Exceptional STEM education with state-of-the-art facilities and a focus on well-rounded student growth in Okwojo Ngwo.">
    <meta name="twitter:image" content="https://i.imgur.com/sdFqLkN.jpeg">
    <link href="https://i.imgur.com/sdFqLkN.jpeg" rel="icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap");
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        :root {
            --light: #ffffff;
            --grey: #f5f6fa;
            --dark-grey: #6b7280;
            --gray-100: #e5e7eb;
            --gray-200: #d1d5db;
            --gray-300: #4b5563;
            --gray-400: #1f2937;
            --blue-100: #60a5fa;
            --blue-200: #3b82f6;
            --blue-300: #2563eb;
            --blue-400: #1d4ed8;
            --red-100: #f87171;
            --red-200: #ef4444;
            --green-100: #6ee7b7;
            --green-200: #10b981;
            --yellow-100: #facc15;
            --primary-brown: #BD5B1F;
            --font-family: "Inter", sans-serif;
            --border-radius-sm: 8px;
            --border-radius-md: 12px;
            --border-radius-lg: 16px;
            --transition: 0.2s ease;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            --box-shadow-hover: 0 6px 12px rgba(0, 0, 0, 0.1);
        }
        body.dark {
            --light: #1f2937;
            --grey: #111827;
            --dark-grey: #9ca3af;
            --gray-100: #374151;
            --gray-200: #4b5563;
            --gray-300: #d1d5db;
            --gray-400: #f3f4f6;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            --box-shadow-hover: 0 6px 12px rgba(0, 0, 0, 0.3);
        }
        body {
            font-family: var(--font-family);
            background: var(--grey);
            color: var(--gray-400);
            line-height: 1.5;
            font-size: 16px;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 15px;
        }
        .main-container {
            display: flex;
            min-height: 100vh;
        }
        .card {
            background: var(--light);
            border-radius: var(--border-radius-md);
            padding: 16px;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }
        .card:hover {
            box-shadow: var(--box-shadow-hover);
            transform: translateY(-3px);
        }
        .sidebar {
            width: 240px;
            background: var(--light);
            border-right: 1px solid var(--gray-100);
            padding: 15px 0;
            position: fixed;
            height: 100%;
            overflow-y: auto;
            transition: var(--transition);
            z-index: 100;
            left: -240px;
        }
        .sidebar.hide {
            left: -240px;
        }
        .sidebar.show {
            left: 0;
        }
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--gray-200);
            border-radius: var(--border-radius-sm);
        }
        .sidebar-header-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 15px;
            border-bottom: 1px solid var(--gray-100);
        }
        .logo-container {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 18px;
            font-weight: 600;
            color: var(--gray-400);
            text-decoration: none;
        }
        .logo-text {
            font-size: 18px;
            font-weight: 700;
        }
        .sidebar.show .logo-text {
            display: inline;
        }
        .close-btn {
            display: block;
            background: none;
            border: none;
            font-size: 18px;
            color: var(--gray-400);
            cursor: pointer;
        }
        .side-menu {
            padding: 15px;
        }
        .side-menu li {
            margin-bottom: 8px;
            border-radius: var(--border-radius-sm);
            list-style: none;
        }
        .side-menu li a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: var(--gray-400);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            transition: var(--transition);
            list-style: none;
        }
        .sidebar.show .side-menu li a {
            justify-content: flex-start;
        }
        .sidebar-text {
            display: inline;
        }
        .sidebar.show .sidebar-text {
            display: inline;
        }
        .side-menu li.active a, .side-menu li a:hover {
            background: var(--blue-200);
            color: var(--light);
        }
        .side-menu.bottom li a.logout {
            color: var(--red-200);
        }
        .side-menu li a i {
            font-size: 16px;
        }
        .content {
            margin-left: 0;
            width: 100%;
            transition: var(--transition);
        }
        .sidebar.show ~ .content {
            margin-left: 240px;
            width: calc(100% - 240px);
        }
        .content nav {
            background: var(--light);
            padding: 12px 15px;
            box-shadow: var(--box-shadow);
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .toggle-btn {
            background: none;
            border: none;
            font-size: 18px;
            color: var(--gray-400);
            cursor: pointer;
            transition: var(--transition);
        }
        .toggle-btn:hover {
            color: var(--blue-200);
        }
        .nav-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .nav-links {
            display: flex;
            gap: 12px;
        }
        .nav-links li {
            list-style: none;
        }
        .nav-links a {
            color: var(--gray-400);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
        }
        .nav-links a:hover {
            color: var(--blue-200);
        }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .nav-search-btn {
            background: none;
            border: none;
            font-size: 16px;
            color: var(--gray-400);
            cursor: pointer;
        }
        .nav-search-btn:hover {
            color: var(--blue-200);
        }
        .form-main {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 120;
            backdrop-filter: blur(4px);
        }
        .form-main.show-form {
            display: flex;
        }
        .form-input-container {
            background: var(--light);
            max-width: 450px;
            width: 90%;
            border-radius: var(--border-radius-md);
            box-shadow: var(--box-shadow);
        }
        .input-main {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px;
            border-bottom: 1px solid var(--gray-100);
        }
        .form-input-container input {
            flex: 1;
            padding: 8px;
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius-sm);
            font-size: 14px;
            color: var(--gray-400);
        }
        .modal-close-btn {
            background: var(--blue-200);
            color: var(--light);
            border: none;
            padding: 6px 10px;
            border-radius: var(--border-radius-sm);
            cursor: pointer;
        }
        .modal-links-section {
            padding: 12px;
            max-height: 250px;
            overflow-y: auto;
        }
        .modal-links-section::-webkit-scrollbar {
            width: 5px;
        }
        .modal-links-section::-webkit-scrollbar-thumb {
            background: var(--gray-200);
            border-radius: var(--border-radius-sm);
        }
        .modal-header {
            font-size: 15px;
            font-weight: 600;
            padding: 8px 0;
            color: var(--gray-400);
        }
        .modal-links li {
            padding: 6px;
            font-size: 13px;
            list-style: none;
        }
        .modal-links a {
            color: var(--gray-400);
            text-decoration: none;
            display: block;
            padding: 6px;
            border-radius: var(--border-radius-sm);
        }
        .modal-links a:hover {
            background: var(--blue-100);
            color: var(--light);
        }
        .notification {
            position: relative;
        }
        .notification i {
            font-size: 16px;
            color: var(--blue-200);
        }
        .notification .num {
            position: absolute;
            top: -6px;
            right: -6px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--red-200);
            color: var(--light);
            font-size: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .profile img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }
        .dark-mode {
            width: 36px;
            height: 18px;
            background: var(--gray-200);
            border-radius: 18px;
            cursor: pointer;
            position: relative;
        }
        .dark-mode::before {
            content: "";
            position: absolute;
            top: 2px;
            left: 2px;
            width: 14px;
            height: 14px;
            background: var(--blue-200);
            border-radius: 50%;
            transition: var(--transition);
        }
        #dark-mode:checked + .dark-mode::before {
            left: calc(100% - 16px);
        }
        .info-cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin: 15px 0;
        }
        .info-cards-container .card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
        }
        .info-cards-container .card i {
            width: 40px;
            height: 40px;
            border-radius: var(--border-radius-sm);
            background: var(--blue-100);
            color: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        body.dark .info-cards-container .card i {
            background: var(--blue-300);
        }
        .info-number {
            font-size: 16px;
            font-weight: 600;
            color: var(--gray-400);
        }
        .info-type {
            font-size: 12px;
            color: var(--dark-grey);
        }
        .content-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 12px;
            margin-top: 15px;
        }
        .order, .order-half {
            border-radius: var(--border-radius-md);
            box-shadow: var(--box-shadow);
            padding: 16px;
            background: var(--light);
            transition: var(--transition);
        }
        .order:hover, .order-half:hover {
            box-shadow: var(--box-shadow-hover);
            transform: translateY(-3px);
        }
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .card-head-text {
            font-size: 16px;
            font-weight: 600;
            color: var(--gray-400);
        }
        .card-description {
            font-size: 12px;
            color: var(--dark-grey);
        }
        .card-icon-container a {
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
        }
        .table-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            background: var(--light);
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid var(--gray-100);
        }
        th {
            background: var(--blue-200);
            color: var(--light);
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 5;
        }
        tbody tr:nth-child(odd) {
            background: var(--grey);
        }
        tbody tr:hover {
            background: var(--gray-100);
        }
        .status {
            padding: 5px 12px;
            border-radius: var(--border-radius-sm);
            font-size: 11px;
            font-weight: 500;
            text-align: center;
            display: inline-block;
        }
        .status.completed {
            background: var(--green-100);
            color: var(--green-200);
        }
        .status.pending {
            background: var(--red-100);
            color: var(--red-200);
        }
        .status.download {
            background: var(--blue-200);
            color: var(--light);
        }
        .filter-container {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }
        select, button {
            padding: 6px 10px;
            border-radius: var(--border-radius-sm);
            border: 1px solid var(--gray-200);
            font-size: 13px;
            color: var(--gray-400);
            background: var(--light);
            transition: var(--transition);
        }
        button:hover, select:hover {
            background: var(--blue-200);
            color: var(--light);
            border-color: var(--blue-200);
        }
        button:focus, select:focus {
            outline: 2px solid var(--blue-200);
            outline-offset: 2px;
        }
        .no-data {
            text-align: center;
            padding: 12px;
            color: var(--dark-grey);
            font-size: 13px;
        }
        /* Responsive Table Styles */
        @media screen and (max-width: 576px) {
            .table-container {
                overflow-x: visible;
            }
            table {
                display: block;
                width: 100%;
            }
            thead {
                display: none;
            }
            tbody, tr, td {
                display: block;
                width: 100%;
            }
            tr {
                margin-bottom: 12px;
                border: 1px solid var(--gray-100);
                border-radius: var(--border-radius-sm);
                background: var(--light);
                box-shadow: var(--box-shadow);
            }
            td {
                padding: 8px;
                text-align: left;
                border-bottom: none;
                position: relative;
                font-size: 12px;
            }
            td:before {
                content: attr(data-label);
                font-weight: 600;
                color: var(--gray-400);
                display: block;
                margin-bottom: 4px;
                font-size: 11px;
            }
            td:last-child {
                border-bottom: none;
            }
            .no-data {
                padding: 10px;
                font-size: 12px;
            }
        }
        @media screen and (max-width: 1200px) {
            .sidebar {
                position: fixed;
                left: -240px;
                z-index: 110;
            }
            .sidebar.show {
                left: 0;
            }
            .sidebar.hide ~ .content {
                margin-left: 0;
                width: 100%;
            }
            .close-btn {
                display: block;
            }
            .nav-links {
                display: none;
            }
            .content nav {
                padding: 10px 12px;
            }
        }
        @media screen and (max-width: 768px) {
            .content-container {
                grid-template-columns: 1fr;
            }
            .info-cards-container {
                grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            }
            .table-container {
                min-width: 100%;
            }
            table {
                font-size: 12px;
            }
            th, td {
                padding: 6px;
            }
            .card-head-text {
                font-size: 15px;
            }
            .card-description {
                font-size: 11px;
            }
        }
        @media screen and (max-width: 576px) {
            .container {
                padding: 10px;
            }
            .sidebar {
                width: 220px;
            }
            .sidebar.show {
                left: 0;
            }
            .sidebar.hide {
                left: -220px;
            }
            .sidebar.show ~ .content {
                margin-left: 220px;
                width: calc(100% - 220px);
            }
            .info-cards-container {
                grid-template-columns: 1fr;
            }
            .filter-container {
                flex-direction: column;
                gap: 6px;
            }
            select, button {
                width: 100%;
                font-size: 12px;
            }
            .form-input-container {
                width: 95%;
            }
            .card-icon-container a {
                font-size: 11px;
                padding: 5px 10px;
            }
            .modal-header {
                font-size: 14px;
            }
            .modal-links li {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <?php if(auth()->guard('student')->check()): ?>
    <main class="main-container">
        <div class="shadow-overlay"></div>
        <section class="sidebar hide">
            <div class="sidebar-header-container">
                <a href="/" class="logo-container">
                    <img height="36px" width="36px" src="https://i.imgur.com/sdFqLkN.jpeg" alt="Hidden Treasures Logo">
                    <span class="sidebar-text logo-text">HTS</span>
                </a>
                <button class="close-btn" aria-label="Close Sidebar"><i class="fas fa-xmark"></i></button>
            </div>
            <ul class="side-menu top">
                <li class="<?php echo e(Route::is('student.dashboard') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('student.dashboard')); ?>" aria-label="Dashboard">
                        <i class="fas fa-tachometer-alt"></i>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                </li>
                <li class="<?php echo e(Route::is('student.profile') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('student.profile')); ?>" aria-label="Profile">
                        <i class="fas fa-user"></i>
                        <span class="sidebar-text">Profile</span>
                    </a>
                </li>
                <li class="<?php echo e(Route::is('student.results') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('student.results')); ?>" aria-label="Results">
                        <i class="fas fa-chart-pie"></i>
                        <span class="sidebar-text">Results</span>
                    </a>
                </li>
                <li class="<?php echo e(Route::is('student.assignments') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('student.assignments')); ?>" aria-label="Assignments">
                        <i class="fas fa-tasks"></i>
                        <span class="sidebar-text">Assignments</span>
                    </a>
                </li>
                <li class="<?php echo e(Route::is('student.curriculum') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('student.curriculum')); ?>" aria-label="Curriculum">
                        <i class="fas fa-book"></i>
                        <span class="sidebar-text">Curriculum</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('student.e-learning')); ?>" aria-label="E-Learning">
                        <i class="fas fa-laptop"></i>
                        <span class="sidebar-text">E-Learning</span>
                    </a>
                </li>
                <li style="margin-left:1rem;">
                    <form method="POST" action="<?php echo e(route('student.logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit"  style="background: none; border: none; padding: 0; cursor: pointer;">
                            <i class="fas fa-sign-out-alt"></i>
                            <span class="sidebar-text">Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
            

                
            
        </section>
        <section class="content">
            <nav>
                <div class="form-main">
                    <div class="form-input-container">
                        <div class="input-main">
                            <input type="search" placeholder="Search..." aria-label="Search dashboard">
                            <button class="modal-close-btn" aria-label="Close search"><i class="fas fa-xmark"></i></button>
                        </div>
                        <div class="modal-links-section">
                            <h1 class="modal-header">Quick Links</h1>
                            <ul class="modal-links">
                                <li><a href="<?php echo e(route('student.dashboard')); ?>">Dashboard <br> <span class="full-link">/student/dashboard</span></a></li>
                                <li><a href="<?php echo e(route('student.profile')); ?>">Profile <br> <span class="full-link">/student/profile</span></a></li>
                                <li><a href="<?php echo e(route('student.results')); ?>">Results <br> <span class="full-link">/student/results</span></a></li>
                                <li><a href="<?php echo e(route('student.assignments')); ?>">Assignments <br> <span class="full-link">/student/assignments</span></a></li>
                                <li><a href="<?php echo e(route('student.curriculum')); ?>">Curriculum <br> <span class="full-link">/student/curriculum</span></a></li>
                                <li><a href="<?php echo e(route('student.e-learning')); ?>">E-Learning <br> <span class="full-link">/student/e-learning</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="nav-left">
                    <button class="toggle-btn" aria-label="Toggle Sidebar"><i class="fas fa-bars"></i></button>
                    <button class="nav-search-btn" aria-label="Open Search"><i class="fas fa-search"></i></button>
                    <ul class="nav-links">
                        <li><a href="<?php echo e(route('student.dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('student.profile')); ?>">Profile</a></li>
                        <li><a href="<?php echo e(route('student.results')); ?>">Results</a></li>
                    </ul>
                </div>
                <div class="nav-right">
                    <input type="checkbox" id="dark-mode" hidden />
                    <label for="dark-mode" class="dark-mode" aria-label="Toggle Dark Mode"></label>
                    <a href="#" class="notification" aria-label="Notifications">
                        <i class="fas fa-bell"></i>
                        <span class="num">4</span>
                    </a>
                    <a href="<?php echo e(route('student.profile')); ?>" class="profile" aria-label="Profile">
                        <img src="https://cdn.pixabay.com/photo/2019/08/11/18/59/icon-4399701_1280.png" alt="Profile Image">
                    </a>
                </div>
            </nav>
            <main class="container">
                <div class="info-cards-container">
                    <div class="card">
                        <i class="fas fa-user-graduate"></i>
                        <span class="text">
                            <h3 class="info-number"><?php echo e(auth()->guard('student')->user()->name); ?></h3>
                            <p class="info-type">Student Name</p>
                        </span>
                    </div>
                    <div class="card">
                        <i class="fas fa-school"></i>
                        <span class="text">
                            <h3 class="info-number"><?php echo e(auth()->guard('student')->user()->classroom ? auth()->guard('student')->user()->classroom->name : 'N/A'); ?></h3>
                            <p class="info-type">Current Class</p>
                        </span>
                    </div>
                    <div class="card">
                        <i class="fas fa-tasks"></i>
                        <span class="text">
                            <h3 class="info-number"><?php echo e($pendingAssignmentsCount); ?></h3>
                            <p class="info-type">Pending Assignments</p>
                        </span>
                    </div>
                    <div class="card">
                        <i class="fas fa-percentage"></i>
                        <span class="text">
                            <h3 class="info-number"><?php echo e(number_format($averageGrade, 1)); ?>%</h3>
                            <p class="info-type">Average Grade</p>
                        </span>
                    </div>
                </div>
                <div class="content-container">
                    <div class="order chart-container">
                        <div class="card-header">
                            <div>
                                <h3 class="card-head-text">Grade Performance</h3>
                                <p class="card-description">Your grades for <?php echo e($currentTerm); ?> <?php echo e($currentYear); ?></p>
                            </div>
                            <div class="card-icon-container">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                        </div>
                        <div id="barChart"></div>
                    </div>
                    <div class="order">
                        <div class="card-header">
                            <div>
                                <h3 class="card-head-text">My Results</h3>
                                <p class="card-description">View and filter your academic results</p>
                            </div>
                            <div class="card-icon-container">
                                <a href="<?php echo e(route('student.results')); ?>" class="status download" aria-label="View All Results">View All</a>
                            </div>
                        </div>
                        <div class="filter-container">
                            <select id="termFilter" aria-label="Filter by Term">
                                <option value="">All Terms</option>
                                <?php $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($term->id); ?>" <?php echo e(request('term_id') == $term->id ? 'selected' : ''); ?>><?php echo e($term->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <select id="classFilter" aria-label="Filter by Class">
                                <option value="">All Classes</option>
                                <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($classroom->id); ?>" <?php echo e(request('class_id') == $classroom->id ? 'selected' : ''); ?>><?php echo e($classroom->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <button onclick="filterResults()" aria-label="Apply Filters">Filter</button>
                            <button onclick="resetFilters()" aria-label="Reset Filters">Reset</button>
                            
                        </div>
                        <div class="table-container">
                            <table role="grid">
                                <thead>
                                    <tr>
                                        <th scope="col">Subject</th>
                                        <th scope="col">Class</th>
                                        <th scope="col">Term</th>
                                        <th scope="col">Score</th>
                                        <th scope="col">Grade</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="resultsTable">
                                    <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td data-label="Subject"><?php echo e($result->subject ? $result->subject->name : 'N/A'); ?></td>
                                            <td data-label="Class"><?php echo e($result->classroom ? $result->classroom->name : 'N/A'); ?></td>
                                            <td data-label="Term"><?php echo e($result->term ? $result->term->name : 'N/A'); ?></td>
                                            <td data-label="Score"><?php echo e($result->total_score ?? '-'); ?>%</td>
                                            <td data-label="Grade"><?php echo e($result->grade ?? '-'); ?></td>
                                            <td data-label="Action">
                                                <a href="<?php echo e(route('student.results')); ?>?term_id=<?php echo e($result->term_id); ?>&class_id=<?php echo e($result->classroom_id); ?>" class="status completed" aria-label="View Result Details">View</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($results->isEmpty()): ?>
                                        <tr>
                                            <td colspan="6" class="no-data">No results found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <!-- Only the assignments section is shown; the rest remains unchanged -->
<div class="order-half">
    <div class="card-header">
        <div>
            <h3 class="card-head-text">Assignments</h3>
            <p class="card-description">Recent assignments</p>
        </div>
        <div class="card-icon-container">
            <a href="<?php echo e(route('student.assignments')); ?>" class="status download" aria-label="View All Assignments">View All</a>
        </div>
    </div>
    <div class="table-container">
        <table role="grid">
            <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Due Date</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td data-label="Title"><?php echo e($assignment->title); ?></td>
                        <td data-label="Due Date"><?php echo e(\Carbon\Carbon::parse($assignment->due_date)->format('M d, Y')); ?></td>
                        <td data-label="Status"><span class="status <?php echo e($assignment->status); ?>"><?php echo e(ucfirst($assignment->status)); ?></span></td>
                        <td data-label="Action">
                            <?php if($assignment->file_path): ?>
                                <a href="<?php echo e(asset('storage/' . $assignment->file_path)); ?>" class="status download" download aria-label="Download Assignment">Download</a>
                            <?php elseif($assignment->external_link): ?>
                                <a href="<?php echo e($assignment->external_link); ?>" class="status download" target="_blank" aria-label="View External Link">View</a>
                            <?php else: ?>
                                <span class="status download" aria-label="No File Available">N/A</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($assignments->isEmpty()): ?>
                    <tr>
                        <td colspan="4" class="no-data">No assignments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
                    <div class="order-half">
                        <div class="card-header">
                            <div>
                                <h3 class="card-head-text">Curriculum</h3>
                                <p class="card-description">Recent curriculum resources</p>
                            </div>
                            <div class="card-icon-container">
                                <a href="<?php echo e(route('student.curriculum')); ?>" class="status download" aria-label="View All Curriculum">View All</a>
                            </div>
                        </div>
                        <div class="table-container">
                            <table role="grid">
                                <thead>
                                    <tr>
                                        <th scope="col">Subject</th>
                                        <th scope="col">Teacher</th>
                                        <th scope="col">File</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $curriculumItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td data-label="Subject"><?php echo e($item->subject ?? 'N/A'); ?></td>
                                            <td data-label="Teacher"><?php echo e($item->teacher_name ?? 'N/A'); ?></td>
                                            <td data-label="File">
    <a href="<?php echo e(asset('storage/curricula/' . $item->file)); ?>" class="status download" download aria-label="Download Curriculum File">Download</a>
</td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($curriculumItems->isEmpty()): ?>
                                        <tr>
                                            <td colspan="3" class="no-data">No curriculum found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="order-half">
                        <div class="card-header">
                            <div>
                                <h3 class="card-head-text">Upcoming Events</h3>
                                <p class="card-description">School calendar</p>
                            </div>
                            <div class="card-icon-container">
                                <a href="" class="status download" aria-label="View All Events">View All</a>
                            </div>
                        </div>
                        <div class="table-container">
                            <table role="grid">
                                <thead>
                                    <tr>
                                        <th scope="col">Event</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td data-label="Event"><?php echo e($event->title); ?></td>
                                            <td data-label="Date"><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('M d, Y')); ?></td>
                                            <td data-label="Details"><?php echo e($event->description); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($events->isEmpty()): ?>
                                        <tr>
                                            <td colspan="3" class="no-data">No events found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </section>
    </main>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // Dark Mode Toggle
        const darkMode = document.getElementById('dark-mode');
        darkMode.addEventListener('change', () => {
            document.body.classList.toggle('dark');
            localStorage.setItem('darkMode', document.body.classList.contains('dark'));
        });

        // Load Dark Mode Preference
        if (localStorage.getItem('darkMode') === 'true') {
            document.body.classList.add('dark');
            darkMode.checked = true;
        }

        // Sidebar Handling
        const toggleBtn = document.querySelector('.toggle-btn');
        const closeBtn = document.querySelector('.close-btn');
        const sidebar = document.querySelector('.sidebar');
        const shadowOverlay = document.querySelector('.shadow-overlay');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            sidebar.classList.toggle('hide', !sidebar.classList.contains('show'));
            shadowOverlay.classList.toggle('show-shadow', sidebar.classList.contains('show'));
            document.body.style.overflowY = sidebar.classList.contains('show') ? 'hidden' : 'auto';
        });

        closeBtn.addEventListener('click', () => {
            sidebar.classList.remove('show');
            sidebar.classList.add('hide');
            shadowOverlay.classList.remove('show-shadow');
            document.body.style.overflowY = 'auto';
        });

        document.addEventListener('click', (e) => {
            if (shadowOverlay.classList.contains('show-shadow') && !sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('show');
                sidebar.classList.add('hide');
                shadowOverlay.classList.remove('show-shadow');
                document.body.style.overflowY = 'auto';
            }
        });

        // Search Modal
        const searchBtn = document.querySelector('.nav-search-btn');
        const formMain = document.querySelector('.form-main');
        const modalCloseBtn = document.querySelector('.modal-close-btn');
        const formInputContainer = document.querySelector('.form-input-container');

        searchBtn.addEventListener('click', () => {
            formMain.classList.add('show-form');
            document.body.style.overflowY = 'hidden';
            formInputContainer.querySelector('input').focus();
        });

        modalCloseBtn.addEventListener('click', () => {
            formMain.classList.remove('show-form');
            document.body.style.overflowY = 'auto';
        });

        document.addEventListener('click', (e) => {
            if (formMain.classList.contains('show-form') && !formInputContainer.contains(e.target) && !searchBtn.contains(e.target)) {
                formMain.classList.remove('show-form');
                document.body.style.overflowY = 'auto';
            }
        });

        // Sidebar Menu Highlight
        const sideMenuLinks = document.querySelectorAll('.side-menu.top li a');
        sideMenuLinks.forEach(link => {
            link.addEventListener('click', () => {
                sideMenuLinks.forEach(l => l.parentElement.classList.remove('active'));
                link.parentElement.classList.add('active');
            });
        });

        // Results Filter
        function filterResults() {
            const termId = document.getElementById('termFilter').value;
            const classId = document.getElementById('classFilter').value;
            const url = new URL(window.location.href);
            url.searchParams.set('term_id', termId);
            url.searchParams.set('class_id', classId);
            window.location.href = url.toString();
        }

        function resetFilters() {
            const url = new URL(window.location.href);
            url.searchParams.delete('term_id');
            url.searchParams.delete('class_id');
            window.location.href = url.toString();
        }

        // ApexCharts
        const barOptions = {
            chart: {
                type: 'bar',
                height: 220,
                toolbar: { show: false },
                zoom: { enabled: false },
                animations: { enabled: true, easing: 'easeinout', speed: 600 }
            },
            series: [{
                name: '<?php echo e($currentTerm); ?> <?php echo e($currentYear); ?>',
                data: <?php echo json_encode($gradeData, 15, 512) ?>
            }],
            xaxis: {
                categories: <?php echo json_encode($subjects ?: ['No Subjects Available'], 15, 512) ?>,
                labels: { style: { fontFamily: 'Inter', fontSize: '11px', colors: 'var(--gray-400)' } }
            },
            yaxis: {
                max: 100,
                labels: { 
                    formatter: val => `${val}%`,
                    style: { fontFamily: 'Inter', fontSize: '11px', colors: 'var(--gray-400)' }
                }
            },
            colors: ['var(--blue-200)'],
            plotOptions: {
                bar: { columnWidth: '35%', borderRadius: 5 }
            },
            tooltip: {
                y: { formatter: val => `${val}%` },
                style: { fontFamily: 'Inter', fontSize: '12px' }
            },
            responsive: [{
                breakpoint: 768,
                options: {
                    chart: { height: 180 },
                    plotOptions: { bar: { columnWidth: '45%' } },
                    xaxis: { labels: { style: { fontSize: '10px' } } },
                    yaxis: { labels: { style: { fontSize: '10px' } } }
                }
            }, {
                breakpoint: 576,
                options: {
                    chart: { height: 160 },
                    plotOptions: { bar: { columnWidth: '50%' } },
                    xaxis: { labels: { style: { fontSize: '9px' } } },
                    yaxis: { labels: { style: { fontSize: '9px' } } }
                }
            }]
        };
        const barChart = new ApexCharts(document.querySelector('#barChart'), barOptions);
        barChart.render();
    </script>
</body>
</html><?php /**PATH /home/apexgnoa/plus.apexjets.org/resources/views/student/dashboard.blade.php ENDPATH**/ ?>