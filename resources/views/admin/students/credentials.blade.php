<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Student Login Details</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; padding: 24px 16px; font-family: system-ui, Arial, sans-serif; color: #111827; background: #f3f4f6; }
    .wrap { max-width: 960px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px; }
    h1 { margin: 0 0 6px; font-size: 22px; }
    p { margin: 0 0 16px; color: #4b5563; }
    .warning { background: #fef3c7; border: 1px solid #f59e0b; color: #78350f; padding: 12px; border-radius: 8px; margin-bottom: 16px; }
    .actions { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
    .btn { display: inline-block; padding: 10px 16px; border: 1px solid #d1d5db; border-radius: 6px; background: #fff; color: #111827; font-size: 14px; text-decoration: none; cursor: pointer; }
    .btn-primary { background: #1d4ed8; border-color: #1d4ed8; color: #fff; }
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th, td { border: 1px solid #d1d5db; padding: 8px 10px; text-align: left; }
    th { background: #f9fafb; }
    .password { font-family: Consolas, "Courier New", monospace; font-size: 15px; font-weight: bold; white-space: nowrap; }

    @media print {
      body { background: #fff; padding: 0; }
      .wrap { max-width: none; padding: 0; }
      .actions, .warning { display: none; }
      .table-wrap { overflow: visible; }
      tr { page-break-inside: avoid; }
    }
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Student Login Details</h1>
    <p>
      {{ count($credentials) }} account(s) generated on {{ now()->timezone('Africa/Lagos')->format('d M Y, h:i A') }}.{{ $note }}
    </p>

    <div class="warning">
      <strong>Print or download these now.</strong>
      They are shown only once. Leaving or refreshing this page will remove them.
    </div>

    <div class="actions">
      <button type="button" class="btn btn-primary" onclick="window.print()">Print</button>
      <button type="button" class="btn" id="downloadCsv">Download CSV</button>
      <a class="btn" href="{{ route('portal.admin.students') }}">Back to Students</a>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Class</th>
            <th>Admission No.</th>
            <th>Email</th>
            <th>Password</th>
          </tr>
        </thead>
        <tbody>
          @foreach($credentials as $c)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $c['name'] }}</td>
              <td>{{ $c['class'] ?: '-' }}</td>
              <td>{{ $c['admission'] ?: '-' }}</td>
              <td>{{ $c['email'] }}</td>
              <td class="password">{{ $c['password'] }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <script>
    const credentials = @json($credentials);

    document.getElementById('downloadCsv').addEventListener('click', () => {
      // Quote every value, and stop spreadsheet apps reading one as a formula
      const cell = (value) => {
        let text = String(value ?? '');
        if (/^[=+\-@\t\r]/.test(text)) text = "'" + text;
        return '"' + text.replace(/"/g, '""') + '"';
      };

      const rows = [['Name', 'Class', 'Admission No.', 'Email', 'Password']]
        .concat(credentials.map(c => [c.name, c.class, c.admission, c.email, c.password]));

      const csv = rows.map(row => row.map(cell).join(',')).join('\r\n');

      // The BOM makes Excel read the file as UTF-8
      const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);

      const link = document.createElement('a');
      link.href = url;
      link.download = 'student-logins-{{ now()->format('Y-m-d') }}.csv';
      document.body.appendChild(link);
      link.click();
      link.remove();
      setTimeout(() => URL.revokeObjectURL(url), 1000);
    });
  </script>
</body>
</html>