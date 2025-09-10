<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Results - Hidden Treasures High School</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .success, .warning, .error { font-size: 0.875rem; }
        .success { color: #38a169; }
        .warning { color: #d69e2e; }
        .error { color: #e53e3e; }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <div class="container mx-auto p-4 max-w-4xl">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Upload Student Results</h2>

        @if (session('success'))
            <div class="success bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if (session('warning'))
            <div class="warning bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                <pre>{{ session('warning') }}</pre>
            </div>
        @endif
        @if ($errors->any())
            <div class="error bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('teacher.upload') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md">
            @csrf
            <div class="mb-4">
                <label for="class_id" class="block text-gray-700 font-medium mb-2">Select Class</label>
                <select name="class_id" id="class_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">Select a class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="term_id" class="block text-gray-700 font-medium mb-2">Select Term</label>
                <select name="term_id" id="term_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">Select a term</option>
                    @foreach($terms as $term)
                        <option value="{{ $term->id }}">{{ $term->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="excel_file" class="block text-gray-700 font-medium mb-2">Upload Excel File</label>
                <input type="file" name="excel_file" id="excel_file" class="w-full border-gray-300 rounded-md" accept=".xlsx,.xls" required>
                <p class="text-sm text-gray-500 mt-1">
                    <a href="{{ route('download.template') }}" class="text-indigo-600 hover:underline">Download template</a>
                </p>
            </div>

            <div class="text-center">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                    Upload Results
                </button>
            </div>
        </form>
    </div>
</body>
</html>