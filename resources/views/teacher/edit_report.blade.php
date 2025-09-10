<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Report Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary-blue: #1E40AF;
            --primary-brown: #BD5B1F;
            --white: #FFFFFF;
            --dark-grey: #1F2937;
            --light-grey: #EDF2F7;
            --shadow: rgba(0, 0, 0, 0.12);
            --font-family: 'Inter', sans-serif;
            --transition: all 0.3s ease;
        }

        body {
            font-family: var(--font-family);
            background: linear-gradient(to bottom, #F7FAFC, #E2E8F0);
            padding: 2rem;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .edit-container {
            max-width: 800px;
            width: 100%;
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 10px 30px var(--shadow);
            padding: 2.5rem;
            border: 2px solid var(--primary-brown);
        }

        .edit-container h2 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark-grey);
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--light-grey);
            border-radius: 8px;
            font-size: 1rem;
            color: var(--dark-grey);
            font-family: var(--font-family);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-container {
            text-align: center;
            margin-top: 2rem;
        }

        .btn-custom {
            padding: 0.8rem 2rem;
            margin: 0 1rem;
            background: linear-gradient(to right, var(--primary-blue), #3B82F6);
            color: var(--white);
            border: 2px solid var(--primary-brown);
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .btn-custom:hover {
            background: linear-gradient(to right, var(--primary-brown), #E6955A);
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(189, 91, 31, 0.4);
        }

        @media screen and (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .edit-container {
                padding: 1.5rem;
            }

            .edit-container h2 {
                font-size: 1.75rem;
            }

            .form-group input, .form-group textarea {
                font-size: 0.9rem;
            }

            .btn-custom {
                padding: 0.7rem 1.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <h2>Edit Report Settings for {{ $student->name }}</h2>
        <form id="report-settings-form" action="{{ route('student.update_report_settings', ['id' => $student->id, 'term_id' => $reportSetting->term_id]) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label for="session">Session</label>
                <input type="text" id="session" name="session" value="{{ $reportSetting->session ?? '2024/2025' }}" placeholder="Enter session (e.g., 2024/2025)">
            </div>
            <div class="form-group">
                <label for="next_term_begins">Next Term Begins</label>
                <input type="date" id="next_term_begins" name="next_term_begins" value="{{ $reportSetting->next_term_begins ?? now()->addMonths(3)->format('Y-m-d') }}">
            </div>
            <div class="form-group">
                <label for="form_teacher_comment">Form Teacher's Comment</label>
                <textarea id="form_teacher_comment" name="form_teacher_comment">{{ $reportSetting->form_teacher_comment ?? $formTeacherComment }}</textarea>
            </div>
            <div class="form-group">
                <label for="principal_comment">Principal's Comment</label>
                <textarea id="principal_comment" name="principal_comment">{{ $reportSetting->principal_comment ?? $principalComment }}</textarea>
            </div>
            <div class="btn-container">
                <button type="submit" class="btn-custom">Save Changes</button>
                <a href="{{ route('student.report', ['id' => $student->id, 'term_id' => $reportSetting->term_id]) }}" class="btn-custom">View Report</a>
                <a href="{{ route('all') }}" class="btn-custom">Back to Students</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('report-settings-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: 'Confirm Changes',
                text: 'Are you sure you want to save the changes to this report?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, save!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6'
            });
        @endif
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ session('error') }}',
                confirmButtonColor: '#3085d6'
            });
        @endif
    </script>
</body>
</html>