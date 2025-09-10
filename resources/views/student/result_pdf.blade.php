<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Result Sheet - {{ $student->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 18px; margin: 0; }
        .header p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Hidden Treasures High School</h1>
        <p>Student Result Sheet</p>
        <p>Student: {{ $student->name }} ({{ $student->registration_number }})</p>
        <p>Term: {{ $term->name }}</p>
        <p>Class: {{ $results->first()->class->name ?? 'N/A' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>1st CA</th>
                <th>2nd CA</th>
                <th>Exam</th>
                <th>Total</th>
                <th>Class Avg</th>
                <th>Grade</th>
                <th>Remark</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $result)
                <tr>
                    <td>{{ $result->subject->name }}</td>
                    <td>{{ $result->first_ca ?? '-' }}</td>
                    <td>{{ $result->second_ca ?? '-' }}</td>
                    <td>{{ $result->exam ?? '-' }}</td>
                    <td>{{ $result->total ?? '-' }}</td>
                    <td>{{ $result->class_avg ?? '-' }}</td>
                    <td>{{ $result->grade ?? '-' }}</td>
                    <td>{{ $result->remark ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Generated on {{ now()->format('d M Y') }}</p>
    </div>
</body>
</html>