@extends('layouts.teacher')

@section('title', 'Staff Portal')

@section('content')
    <!-- Main Content -->
    <main id="main-content" class="pt-20 md:pt-16 md:ml-64 p-4 sm:p-6 lg:p-8 transition-all duration-300 min-h-screen" style="margin-top:4rem;">
        <div class="max-w-5xl mx-auto space-y-8">
            <!-- Welcome Section -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl p-6 shadow-lg animate-slide-in card-hover">
                <h6 class="text-blue-600 font-semibold mb-2 text-sm sm:text-base">Teacher Dashboard</h6>
                <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900 mb-3">Welcome, {{ session('teacher_name', 'Teacher') }}</h1>
                <p class="text-gray-600 text-sm sm:text-base">School: Hidden Treasures High School, Okwojo Ngwo, Enugu State</p>
            </div>

            <!-- SVG Section Divider -->
            <svg class="w-full h-12 -mt-4" viewBox="0 0 1440 60" preserveAspectRatio="none">
                <path fill="#00d4ff" fill-opacity="0.05" d="M0,60 C320,40,520,80,720,60 C920,40,1120,80,1440,60 V0 H0 V60 Z"></path>
            </svg>

            <!-- Curriculum Section -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl p-6 shadow-lg animate-slide-in card-hover" id="curriculum">
                <h3 class="text-lg sm:text-xl md:text-2xl font-semibold text-gray-900 mb-4">Upload Curriculum</h3>
                <form action="{{ route('curriculum.store') }}" method="POST" enctype="multipart/form-data" id="curriculum-form" class="space-y-4">
                    @csrf
                    <div>
                        <label for="curriculum_file" class="block text-sm font-medium text-gray-700">Curriculum File (PDF)</label>
                        <input type="file" id="curriculum_file" name="curriculum_file" accept=".pdf" required
                               class="mt-1 block w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm">
                        @error('curriculum_file')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="e.g., Mathematics" required
                               class="mt-1 block w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm"
                               value="{{ old('subject') }}">
                        @error('subject')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <input type="hidden" name="teacher_name" value="{{ Auth::guard('teacher')->user()->name ?? '' }}">
                    <button type="submit" class="bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-semibold py-2 px-6 rounded-lg hover:-translate-y-1 hover:shadow-lg transition-all ripple flex items-center space-x-2" id="curriculum-submit-btn">
                        <span>Upload Curriculum</span>
                        <i class="fas fa-spinner fa-spin hidden" id="curriculum-spinner"></i>
                    </button>
                </form>
                <div id="curriculum-error-modal" class="modal fixed inset-0 flex items-center justify-center bg-black/50 modal-backdrop hidden" aria-labelledby="curriculum-error-modal-title">
                    <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-xl animate-fade-in">
                        <h3 id="curriculum-error-modal-title" class="text-lg font-semibold text-red-600">Error</h3>
                        <p id="curriculum-error-message" class="text-gray-700 mt-2"></p>
                        <button onclick="closeModal('curriculum-error-modal')" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors">OK</button>
                    </div>
                </div>
                <div class="mt-6">
                    <h5 class="text-base sm:text-lg font-semibold text-gray-900 mb-3">Uploaded Curricula</h5>
                    @if (isset($curricula) && $curricula->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full table-auto text-sm">
                                <thead>
                                    <tr class="bg-gradient-to-r from-blue-500 to-cyan-400 text-white">
                                        <th class="p-2 sm:p-3 text-left rounded-tl-lg">Subject</th>
                                        <th class="p-2 sm:p-3 text-left">File</th>
                                        <th class="p-2 sm:p-3 text-left">Uploaded By</th>
                                        <th class="p-2 sm:p-3 text-left rounded-tr-lg">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($curricula as $curriculum)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="p-2 sm:p-3">{{ $curriculum->subject }}</td>
                                            <td class="p-2 sm:p-3"><a href="{{ asset('storage/curricula/' . $curriculum->file) }}" target="_blank" class="text-blue-600 hover:underline">View</a></td>
                                            <td class="p-2 sm:p-3">{{ $curriculum->teacher_name }}</td>
                                            <td class="p-2 sm:p-3">{{ $curriculum->created_at->format('d M, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-600 text-sm animate-fade-in">No curricula uploaded yet.</p>
                    @endif
                </div>
            </div>

            <!-- SVG Section Divider -->
            <svg class="w-full h-12 -mt-4" viewBox="0 0 1440 60" preserveAspectRatio="none">
                <path fill="#00d4ff" fill-opacity="0.05" d="M0,60 C320,40,520,80,720,60 C920,40,1120,80,1440,60 V0 H0 V60 Z"></path>
            </svg>

            <!-- Results Section -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl p-6 shadow-lg animate-slide-in card-hover" id="results">
                <h3 class="text-lg sm:text-xl md:text-2xl font-semibold text-gray-900 mb-4">Upload Student Results</h3>
                <form action="{{ route('results.store') }}" method="POST" enctype="multipart/form-data" id="results-form" class="space-y-4">
                    @csrf
                    <div>
                        <label for="results_file" class="block text-sm font-medium text-gray-700">Results File (Excel)</label>
                        <input type="file" id="results_file" name="results_file" accept=".xlsx,.csv" required
                               class="mt-1 block w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm">
                        @error('results_file')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="term" class="block text-sm font-medium text-gray-700">Term</label>
                        <select id="term" name="term" required class="mt-1 block w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm">
                            <option value="">Select Term</option>
                            <option value="First Term">First Term</option>
                            <option value="Second Term">Second Term</option>
                            <option value="Third Term">Third Term</option>
                        </select>
                        @error('term')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-semibold py-2 px-6 rounded-lg hover:-translate-y-1 hover:shadow-lg transition-all ripple flex items-center space-x-2" id="results-submit-btn">
                        <span>Upload Results</span>
                        <i class="fas fa-spinner fa-spin hidden" id="results-spinner"></i>
                    </button>
                </form>
                <div id="results-error-modal" class="modal fixed inset-0 flex items-center justify-center bg-black/50 modal-backdrop hidden" aria-labelledby="results-error-modal-title">
                    <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-xl animate-fade-in">
                        <h3 id="results-error-modal-title" class="text-lg font-semibold text-red-600">Error</h3>
                        <p id="results-error-message" class="text-gray-700 mt-2"></p>
                        <button onclick="closeModal('results-error-modal')" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors">OK</button>
                    </div>
                </div>
                <div class="mt-6">
                    <h5 class="text-base sm:text-lg font-semibold text-gray-900 mb-3">Uploaded Results</h5>
                    @if (isset($results) && $results->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full table-auto text-sm">
                                <thead>
                                    <tr class="bg-gradient-to-r from-blue-500 to-cyan-400 text-white">
                                        <th class="p-2 sm:p-3 text-left rounded-tl-lg">Term</th>
                                        <th class="p-2 sm:p-3 text-left">File</th>
                                        <th class="p-2 sm:p-3 text-left">Uploaded By</th>
                                        <th class="p-2 sm:p-3 text-left rounded-tr-lg">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($results as $result)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="p-2 sm:p-3">{{ $result->term }}</td>
                                            <td class="p-2 sm:p-3"><a href="{{ asset('storage/results/' . $result->file) }}" target="_blank" class="text-blue-600 hover:underline">View</a></td>
                                            <td class="p-2 sm:p-3">{{ $result->teacher_name }}</td>
                                            <td class="p-2 sm:p-3">{{ $result->created_at->format('d M, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-600 text-sm animate-fade-in">No results uploaded yet.</p>
                    @endif
                </div>
            </div>

            <!-- SVG Section Divider -->
            <svg class="w-full h-12 -mt-4" viewBox="0 0 1440 60" preserveAspectRatio="none">
                <path fill="#00d4ff" fill-opacity="0.05" d="M0,60 C320,40,520,80,720,60 C920,40,1120,80,1440,60 V0 H0 V60 Z"></path>
            </svg>

            <!-- E-Learning Section -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl p-6 shadow-lg animate-slide-in card-hover" id="e-learning">
                <h3 class="text-lg sm:text-xl md:text-2xl font-semibold text-gray-900 mb-4">E-Learning Portal</h3>
                <form action="{{ route('elearning.store') }}" method="POST" enctype="multipart/form-data" id="elearning-form" class="space-y-4">
                    @csrf
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700">Assignment Title</label>
                        <input type="text" id="title" name="title" placeholder="e.g., Algebra Basics Video" required
                               class="mt-1 block w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="assignment_file" class="block text-sm font-medium text-gray-700">Upload File (PDF/Video)</label>
                        <input type="file" id="assignment_file" name="assignment_file" accept=".pdf,.mp4" required
                               class="mt-1 block w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm">
                        @error('assignment_file')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="external_link" class="block text-sm font-medium text-gray-700">External Link (Optional)</label>
                        <input type="url" id="external_link" name="external_link" placeholder="e.g., https://example.com"
                               class="mt-1 block w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm">
                        @error('external_link')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="desc" class="block text-sm font-medium text-gray-700">Description (Optional)</label>
                        <textarea id="desc" name="description" placeholder="Assignment details"
                                  class="mt-1 block w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm"></textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="due_date" class="block text-sm font-medium text-gray-700">Due Date (Optional)</label>
                        <input type="date" id="due_date" name="due_date"
                               class="mt-1 block w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm">
                        @error('due_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <input type="hidden" name="teacher_name" value="{{ Auth::guard('teacher')->user()->name ?? '' }}">
                    <button type="submit" class="bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-semibold py-2 px-6 rounded-lg hover:-translate-y-1 hover:shadow-lg transition-all ripple flex items-center space-x-2" id="elearning-submit-btn">
                        <span>Create Assignment</span>
                        <i class="fas fa-spinner fa-spin hidden" id="elearning-spinner"></i>
                    </button>
                </form>
                <div id="elearning-error-modal" class="modal fixed inset-0 flex items-center justify-center bg-black/50 modal-backdrop hidden" aria-labelledby="elearning-error-modal-title">
                    <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-xl animate-fade-in">
                        <h3 id="elearning-error-modal-title" class="text-lg font-semibold text-red-600">Error</h3>
                        <p id="elearning-error-message" class="text-gray-700 mt-2"></p>
                        <button onclick="closeModal('elearning-error-modal')" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors">OK</button>
                    </div>
                </div>
                <div class="mt-6">
                    <h5 class="text-base sm:text-lg font-semibold text-gray-900 mb-3">E-Learning Assignments</h5>
                    @if (isset($assignments) && $assignments->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full table-auto text-sm">
                                <thead>
                                    <tr class="bg-gradient-to-r from-blue-500 to-cyan-400 text-white">
                                        <th class="p-2 sm:p-3 text-left rounded-tl-lg">Title</th>
                                        <th class="p-2 sm:p-3 text-left">File/Link</th>
                                        <th class="p-2 sm:p-3 text-left">Due Date</th>
                                        <th class="p-2 sm:p-3 text-left rounded-tr-lg">Date Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($assignments as $assignment)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="p-2 sm:p-3">{{ $assignment->title }}</td>
                                            <td class="p-2 sm:p-3">
                                                @if ($assignment->file_path)
                                                    <a href="{{ asset('storage/' . $assignment->file_path) }}" target="_blank" class="text-blue-600 hover:underline">View File</a>
                                                @elseif ($assignment->external_link)
                                                    <a href="{{ $assignment->external_link }}" target="_blank" class="text-blue-600 hover:underline">Open Link</a>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td class="p-2 sm:p-3">{{ $assignment->due_date ? $assignment->due_date->format('d M, Y') : 'No Due Date' }}</td>
                                            <td class="p-2 sm:p-3">{{ $assignment->created_at->format('d M, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-600 text-sm animate-fade-in">No assignments created yet.</p>
                    @endif
                </div>
            </div>

            <!-- SVG Section Divider -->
            <svg class="w-full h-12 -mt-4" viewBox="0 0 1440 60" preserveAspectRatio="none">
                <path fill="#00d4ff" fill-opacity="0.05" d="M0,60 C320,40,520,80,720,60 C920,40,1120,80,1440,60 V0 H0 V60 Z"></path>
            </svg>

            <!-- Quick Links -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl p-6 shadow-lg animate-slide-in card-hover">
                <h3 class="text-lg sm:text-xl md:text-2xl font-semibold text-gray-900 mb-4">Quick Links</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <a href="/teacher/students" class="block p-4 rounded-lg bg-white shadow-md hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white hover:scale-105 transition-all ripple text-center text-sm sm:text-base">
                        Student Profiles
                    </a>
                    <a href="/teacher/schedules" class="block p-4 rounded-lg bg-white shadow-md hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white hover:scale-105 transition-all ripple text-center text-sm sm:text-base">
                        View Schedules
                    </a>
                    <a href="#e-learning" class="block p-4 rounded-lg bg-white shadow-md hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white hover:scale-105 transition-all ripple text-center text-sm sm:text-base">
                        E-Learning Portal
                    </a>
                </div>
            </div>
        </div>
    </main>
@endsection