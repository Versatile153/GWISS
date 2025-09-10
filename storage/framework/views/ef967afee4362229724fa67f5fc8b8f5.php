<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Student Login - Hidden Treasures High School</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #A2522B; /* Warm brown */
            --primary-dark: #854229; /* Darker brown for hover */
            --gradient: linear-gradient(135deg, #A2522B, #D47B4F); /* Gradient for button */
            --background: #F0FBFC; /* Light cyan */
            --white: #FFFFFF; /* White */
            --dark: #1f2937; /* Dark gray text */
        }
        body {
            background: var(--background);
            font-family: 'Inter', sans-serif;
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            margin: 0;
            padding: 1rem;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://i.imgur.com/P31yVhJ.png'), 
                            url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200"><text x="10" y="100" font-family="Inter, sans-serif" font-size="16" fill="rgba(162, 82, 43, 0.15)" transform="rotate(-45)">Hidden Treasures High School</text></svg>');
            background-position: 10% 10%, center;
            background-repeat: repeat;
            background-size: 80px, 200px;
            opacity: 0.1;
            z-index: -1;
            pointer-events: none;
        }
        .login-card {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            max-width: 400px;
            width: 100%;
            z-index: 2;
        }
        .input-group {
            position: relative;
        }
        .input-group i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 1rem;
        }
        .input-group input {
            padding-left: 36px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            width: 100%;
            height: 40px;
            font-size: 0.9rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .input-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(162, 82, 43, 0.15);
        }
        .input-group input.is-invalid {
            border-color: #dc3545;
        }
        .btn-primary {
            background: var(--gradient);
            border: none;
            border-radius: 6px;
            padding: 0.65rem;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            width: 100%;
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        .alert-danger, .invalid-feedback {
            font-size: 0.85rem;
            padding: 0.5rem;
            border-radius: 6px;
        }
        .fab {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--primary);
            color: var(--white);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: background 0.3s ease, transform 0.2s ease;
            z-index: 10;
        }
        .fab:hover {
            background: var(--primary-dark);
            transform: scale(1.1);
        }
        .fab i {
            font-size: 1.2rem;
        }
        @media (max-width: 576px) {
            body::before {
                background-size: 60px, 150px;
                opacity: 0.08;
            }
            .login-card {
                padding: 1.25rem;
            }
            .input-group input {
                height: 38px;
                font-size: 0.85rem;
            }
            .btn-primary {
                padding: 0.6rem;
                font-size: 0.85rem;
            }
            .fab {
                width: 40px;
                height: 40px;
                bottom: 15px;
                right: 15px;
            }
            .fab i {
                font-size: 1rem;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .btn-primary, .fab {
                transition: none;
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <!-- School Branding -->
        <div class="text-center mb-4">
            <img src="https://i.imgur.com/sdFqLkN.jpeg" alt="Hidden Treasures High School Logo" class="img-fluid mb-2" style="width: 60px; height: 60px;">
            <h3 class="fw-bold text-primary mb-1">Hidden Treasures High School</h3>
            <p class="text-muted small">Student Portal Login</p>
        </div>

        <!-- Login Form -->
        <form id="loginForm" action="<?php echo e(route('student.login')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger text-center mb-3">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            <div class="mb-3">
                <label for="registration_number" class="form-label">Registration Number</label>
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="registration_number" id="registration_number" 
                           class="form-control <?php $__errorArgs = ['registration_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           placeholder="Registration Number" value="<?php echo e(old('registration_number')); ?>" 
                           required aria-label="Registration Number">
                </div>
                <?php $__errorArgs = ['registration_number'];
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
            <input type="hidden" name="school" value="hiddentreasures">
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>

    <!-- Floating Action Button -->
    <a href="/" class="fab" aria-label="Go to Home Page">
        <i class="fas fa-home"></i>
    </a>
</body>
</html><?php /**PATH /home/digihibr/hiddentreasureshighschool.com/resources/views/auth/student-login.blade.php ENDPATH**/ ?>