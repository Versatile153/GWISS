<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Portal Login - Hidden Treasures</title>
    <script src="https://cdn.tailwindcss.com"></script>
      <!-- Form -->
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;600;700&display=swap" rel="stylesheet">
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
            animation: slideIn 0.8s ease-out;
        }
        .animate-fade-in {
            animation: fadeIn 1.2s ease-out;
        }
        .watermark {
            position: fixed;
            opacity: 0.03;
            font-size: clamp(1.5rem, 5vw, 3rem);
            color: #00d4ff;
            transform: rotate(-45deg);
            pointer-events: none;
            z-index: 0;
            font-family: 'Poppins', sans-serif;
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
            background: rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
            z-index: -1;
        }
        .ripple:hover::before {
            width: 400px;
            height: 400px;
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        .input-focus {
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .input-focus:focus {
            border-color: #00d4ff;
            box-shadow: 0 0 12px rgba(0, 212, 255, 0.2);
        }
        .fab {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .fab:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(0, 212, 255, 0.4);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 to-yellow-50 font-poppins text-gray-900 relative overflow-x-hidden flex items-center justify-center">
    <!-- Watermarks -->
    <div class="watermark top-[20%] left-[10%]">Hidden Treasures</div>
    <div class="watermark top-[60%] left-[30%]">HTHS</div>
    <div class="watermark top-[40%] right-[20%]">Hidden Treasures</div>
    <div class="watermark bottom-[10%] right-[10%]">HTHS</div>

    <!-- SVG Wave Background -->
    <svg class="absolute top-0 left-0 w-full h-24 z-0" viewBox="0 0 1440 80" preserveAspectRatio="none">
        <path fill="#00d4ff" fill-opacity="0.1" d="M0,80 C320,60,520,100,720,80 C920,60,1120,100,1440,80 V0 H0 V80 Z"></path>
    </svg>
    <svg class="absolute bottom-0 left-0 w-full h-24 z-0" viewBox="0 0 1440 80" preserveAspectRatio="none">
        <path fill="#00d4ff" fill-opacity="0.1" d="M0,0 C320,20,520,-20,720,0 C920,20,1120,-20,1440,0 V80 H0 V0 Z"></path>
    </svg>

    <!-- Login Container -->
    <div class="login-container w-full max-w-md mx-4 p-6 sm:p-8 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl animate-slide-in card-hover z-10">
        <div class="text-center mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Staff Login</h1>
            <p class="text-sm text-gray-600">Hidden Treasures High School</p>
        </div>

        <!-- SweetAlert2 Notifications -->
        @if (session('success'))
            <script>
                document.addEventListener("DOMContentLoaded", () => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: '{{ session("success") }}',
                        confirmButtonColor: '#00d4ff',
                        customClass: { popup: 'rounded-2xl shadow-2xl animate-fade-in' }
                    });
                });
            </script>
        @endif

      

<form id="loginForm" action="{{ route('teacher.login') }}" method="POST" class="space-y-6">
    @csrf

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg text-sm animate-fade-in">
            <ul class="mb-0 list-none">
                @foreach ($errors->all() as $error)
                    <li class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i> {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div>
        <label for="teacher_name" class="block text-sm font-medium text-gray-700 mb-1">
            Your Name (Optional)
        </label>
        <input type="text"
            class="w-full px-4 py-3 rounded-lg border border-gray-300 text-sm input-focus"
            id="teacher_name"
            name="teacher_name"
            placeholder="Enter your full name"
            value="{{ old('teacher_name') }}">
    </div>

    <div>
        <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
            Username
        </label>
        <input type="text"
            class="w-full px-4 py-3 rounded-lg border border-gray-300 text-sm input-focus @error('username') border-red-500 @enderror"
            id="username"
            name="username"
            placeholder="Username"
            required
            value="{{ old('username') }}"
            aria-describedby="username-error">

        @error('username')
            <p class="text-red-500 text-xs mt-1 animate-fade-in" id="username-error">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div>
<label for="password" class="block text-sm font-medium text-gray-700 mb-1">
Password
</label>

<div class="relative">
<input type="password"
class="w-full px-4 py-3 pr-12 rounded-lg border border-gray-300 text-sm input-focus @error('password') border-red-500 @enderror"
id="password"
name="password"
placeholder="Password"
required>

<button type="button"
onclick="togglePassword()"
class="absolute right-4 top-3 text-gray-500 hover:text-gray-700">

<i class="fa-solid fa-eye" id="toggleIcon"></i>

</button>
</div>

@error('password')
<p class="text-red-500 text-xs mt-1 animate-fade-in">
{{ $message }}
</p>
@enderror
</div>
    <input type="hidden" name="school" value="hiddentreasures">

    <button type="submit"
        class="w-full bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-semibold py-3 px-6 rounded-lg hover:-translate-y-1 hover:shadow-lg transition-all ripple flex items-center justify-center space-x-2">
        <span>Login</span>
        <i class="fas fa-spinner fa-spin hidden" id="login-spinner"></i>
    </button>

    <p class="text-center text-sm text-gray-600 mt-4">
        Need help? Contact
        <a href="mailto:support@hiddentreasures.edu"
            class="text-blue-600 hover:text-cyan-400 transition-colors">
            support@hiddentreasures.edu
        </a>
    </p>
</form>


<script>
function togglePassword() {
    const password = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");

    if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        password.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>
    </div>

    <!-- Floating Action Button -->
    <a href="/" class="fixed bottom-6 right-6 bg-gradient-to-r from-blue-500 to-cyan-400 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg z-20 fab animate-slide-in ripple" title="Back to Home">
        <i class="fas fa-home text-lg"></i>
    </a>

    <script>
        // Form Validation and Spinner
        document.getElementById('loginForm')?.addEventListener('submit', function (e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            const spinner = document.getElementById('login-spinner');
            if (!username) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Username',
                    text: 'Please enter your username.',
                    confirmButtonColor: '#00d4ff',
                    customClass: { popup: 'rounded-2xl shadow-2xl animate-fade-in' }
                });
            } else if (!password) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Password',
                    text: 'Please enter your password.',
                    confirmButtonColor: '#00d4ff',
                    customClass: { popup: 'rounded-2xl shadow-2xl animate-fade-in' }
                });
            } else {
                spinner.classList.remove('hidden');
                this.querySelector('button').disabled = true;
            }
        });

        // Keyboard Navigation
        document.getElementById('loginForm').addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && document.activeElement.tagName !== 'BUTTON') {
                e.preventDefault();
                document.querySelector('button[type="submit"]').click();
            }
        });
    </script>
</body>
</html>