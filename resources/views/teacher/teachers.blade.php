@extends('layouts.dashboard')

@section('title', 'Results Upload')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<div class="container max-w-7xl mx-auto px-4 py-8 font-inter">
    <!-- Success/Error Messages -->
    @if (session('success') || session('error'))
        <div id="session-message" class="hidden"
             data-success="{{ session('success') }}"
             data-error="{{ session('error') }}">
        </div>
    @endif

    <!-- Teacher Bio Data Form -->
    <div class="bg-gradient-to-br from-white to-gray-50 shadow-xl rounded-xl p-8 mb-8 border-2 border-[#BD5B1F] transform transition-all duration-300 hover:shadow-2xl">
        <h2 class="text-3xl font-extrabold text-[#1E40AF] mb-8 border-b-2 border-[#BD5B1F] pb-4">Add Teacher Bio Data</h2>
        <form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            <div class="relative">
                <input type="text" name="name" id="name" required value="{{ old('name') }}"
                       class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                       placeholder=" ">
                <label for="name"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Name</label>
                @error('name')
                    <span class="text-red-500 text-sm mt-1 animate-pulse">{{ $message }}</span>
                @enderror
            </div>
            <div class="relative">
                <input type="email" name="email" id="email" required value="{{ old('email') }}"
                       class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                       placeholder=" ">
                <label for="email"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Email</label>
                @error('email')
                    <span class="text-red-500 text-sm mt-1 animate-pulse">{{ $message }}</span>
                @enderror
            </div>
            <div class="relative">
                <input type="text" name="phone" id="phone" required value="{{ old('phone') }}"
                       class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                       placeholder=" ">
                <label for="phone"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Phone</label>
                @error('phone')
                    <span class="text-red-500 text-sm mt-1 animate-pulse">{{ $message }}</span>
                @enderror
            </div>
            <div class="relative">
                <input type="text" name="subject" id="subject" required value="{{ old('subject') }}"
                       class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                       placeholder=" ">
                <label for="subject"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Subject</label>
                @error('subject')
                    <span class="text-red-500 text-sm mt-1 animate-pulse">{{ $message }}</span>
                @enderror
            </div>
            <div class="relative">
                <select name="gender" id="gender" required
                        class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300 appearance-none">
                    <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Select Gender</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                <label for="gender"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Gender</label>
                @error('gender')
                    <span class="text-red-500 text-sm mt-1 animate-pulse">{{ $message }}</span>
                @enderror
            </div>
            <div class="relative">
                <input type="date" name="dob" id="dob" required value="{{ old('dob') }}"
                       class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                       placeholder=" ">
                <label for="dob"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Date of Birth</label>
                @error('dob')
                    <span class="text-red-500 text-sm mt-1 animate-pulse">{{ $message }}</span>
                @enderror
            </div>
            <div class="md:col-span-2 relative">
                <textarea name="address" id="address" required
                          class="peer mt-1 block w-full border-2 border-gray-300 rounded-lg p-3 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300"
                          placeholder=" ">{{ old('address') }}</textarea>
                <label for="address"
                       class="absolute left-3 -top-2.5 bg-white px-1 text-sm font-medium text-gray-500 transition-all duration-300 peer-focus:text-[#BD5B1F] peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400">Address</label>
                @error('address')
                    <span class="text-red-500 text-sm mt-1 animate-pulse">{{ $message }}</span>
                @enderror
            </div>
            <div class="relative">
                <label for="picture" class="block text-sm font-medium text-gray-700 mb-2">Passport Photo</label>
                <div class="flex items-center space-x-4">
                    <input type="file" name="picture" id="picture" accept="image/jpeg,image/png"
                           class="mt-1 block w-full border-2 border-gray-300 rounded-lg p-2 focus:border-[#BD5B1F] focus:ring-2 focus:ring-[#BD5B1F] transition-all duration-300">
                    <img id="picture-preview"
                         src="{{ old('picture') ?: 'https://e7.pngegg.com/pngimages/456/735/png-clipart-student-computer-icons-school-illustration-student-angle-people.png' }}"
                         alt="Passport Preview" class="w-20 h-20 rounded-lg border-2 border-[#BD5B1F] object-cover">
                </div>
                @error('picture')
                    <span class="text-red-500 text-sm mt-1 animate-pulse">{{ $message }}</span>
                @enderror
            </div>
            <div class="md:col-span-2 text-center">
                <button type="submit" style="background:#BD5B1F ! important; color:white;"
                        class="bg-[#BD5B1F ] text-white border-2 border-[#BD5B1F] rounded-lg px-8 py-3 font-semibold text-lg hover:bg-[#BD5B1F] hover:shadow-xl hover:scale-105 transition-all duration-300 transform">Submit Bio Data</button>
            </div>
        </form>
    </div>

    <!-- Teachers Album -->
    <div class="bg-white shadow-lg rounded-lg p-6 border-2 border-[#BD5B1F]">
        <h2 class="text-2xl font-bold text-[#1E40AF] mb-6 border-b-2 border-[#BD5B1F] pb-3">Teachers Album</h2>
        @if ($teachers->isEmpty())
            <p class="text-center text-gray-500">No teachers found.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($teachers as $teacher)
                    <div class="bg-gradient-to-br from-white to-gray-50 shadow-md rounded-lg p-4 border-2 border-[#BD5B1F] transform transition-all duration-300 hover:shadow-xl hover:scale-105">
                        <img src="{{ $teacher->picture ? Storage::url($teacher->picture) : asset('images/default-passport.jpg') }}"
                             alt="{{ $teacher->name }}'s Picture" class="w-full h-48 object-cover rounded-lg border-2 border-[#BD5B1F] mb-4">
                        <h3 class="text-lg font-semibold text-[#1E40AF]">{{ $teacher->name }}</h3>
                        <p class="text-sm text-gray-600"><strong>Email:</strong> {{ $teacher->email }}</p>
                        <p class="text-sm text-gray-600"><strong>Phone:</strong> {{ $teacher->phone }}</p>
                        <p class="text-sm text-gray-600"><strong>Subject:</strong> {{ $teacher->subject }}</p>
                        <p class="text-sm text-gray-600"><strong>Gender:</strong> {{ $teacher->gender }}</p>
                        <p class="text-sm text-gray-600"><strong>DOB:</strong> {{ \Carbon\Carbon::parse($teacher->dob)->format('d M Y') }}</p>
                        <p class="text-sm text-gray-600"><strong>Address:</strong> {{ Str::limit($teacher->address, 50) }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<style>
    .object-cover {
        object-fit: cover;
    }

    /* Floating label styles */
    .peer:focus ~ label,
    .peer:not(:placeholder-shown) ~ label {
        top: -2.5rem;
        font-size: 0.75rem;
        color: #BD5B1F;
    }

    /* Enhanced responsive design */
    @media screen and (max-width: 768px) {
        .container {
            padding: 1rem;
        }

        .text-3xl {
            font-size: 1.75rem;
        }

        button {
            padding: 0.75rem 2rem;
            font-size: 1rem;
        }

        .grid-cols-2 {
            grid-template-columns: 1fr;
        }
    }

    @media screen and (max-width: 640px) {
        .text-2xl {
            font-size: 1.5rem;
        }

        .grid-cols-3, .grid-cols-4 {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }
    }

    @media print {
        .container {
            padding: 0;
            max-width: 100%;
        }

        .bg-white, .bg-gradient-to-br {
            background: none;
            box-shadow: none;
            border: none;
        }

        form {
            display: none;
        }

        .grid > div {
            border: 0.5px solid #000;
            page-break-inside: avoid;
        }

        .grid img {
            width: 80px;
            height: 80px;
        }

        .grid h3 {
            color: #000;
            font-size: 0.85rem;
        }

        .grid p {
            font-size: 0.65rem;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Image preview for passport photo
    document.getElementById('picture').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('picture-preview');
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = '{{ asset('images/default-passport.jpg') }}';
        }
    });

    // SweetAlert2 for session messages
    document.addEventListener('DOMContentLoaded', function() {
        const sessionMessage = document.getElementById('session-message');
        if (sessionMessage) {
            const success = sessionMessage.dataset.success;
            const error = sessionMessage.dataset.error;

            if (success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: success,
                    confirmButtonColor: '#1E40AF',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: true,
                    backdrop: `
                        rgba(0,0,123,0.4)
                        url("https://sweetalert2.github.io/images/nyan-cat.gif")
                        left top
                        no-repeat
                    `
                });
            } else if (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error,
                    confirmButtonColor: '#1E40AF',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: true
                });
            }
        }
    });
</script>
@endsection