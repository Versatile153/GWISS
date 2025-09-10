<!DOCTYPE html>
<html>
<head>
    <title>Import Students & Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        form {
            margin-bottom: 40px;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input[type="file"],
        select {
            display: block;
            margin-bottom: 15px;
            padding: 6px;
            width: 100%;
        }

        button {
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
        }

        p.success {
            color: green;
            font-weight: bold;
        }

        p.error {
            color: red;
        }

        h2 {
            color: #333;
        }
    </style>
</head>
<body>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li class="error">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2>Import Students</h2>
    <form action="{{ route('import.students') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="students_excel">Upload Excel File:</label>
        <input type="file" name="students_excel" id="students_excel" required>

        <button type="submit">Upload Students</button>
    </form>

    <h2>Import Results</h2>
    <form action="{{ route('import.results') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="subject_id">Select Subject:</label>
        <select name="subject_id" id="subject_id" required>
            <option value="">-- Select Subject --</option>
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
            @endforeach
        </select>

        <label for="classroom_id">Select Class:</label>
        <select name="classroom_id" id="classroom_id" required>
            <option value="">-- Select Class --</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}">{{ $class->name }}</option>
            @endforeach
        </select>

        <label for="results_excel">Upload Excel File:</label>
        <input type="file" name="results_excel" id="results_excel" required>

        <button type="submit">Upload Results</button>
    </form>

</body>
</html>
