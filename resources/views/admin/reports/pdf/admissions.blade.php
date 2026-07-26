<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admission Register</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        h2 { font-size: 12px; margin: 0 0 12px; font-weight: normal; color: #444; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>{{ $school->name }} — Admission Register</h1>
    <h2>Applications</h2>
    <table>
        <thead>
            <tr>
                <th>Application</th>
                <th>Name</th>
                <th>DOB</th>
                <th>Class</th>
                <th>Session</th>
                <th>Status</th>
                <th>Reviewed</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row->application_no }}</td>
                    <td>{{ $row->full_name }}</td>
                    <td>{{ $row->dob?->format('Y-m-d') }}</td>
                    <td>{{ $row->appliedClass?->name }}</td>
                    <td>{{ $row->academicSession?->name }}</td>
                    <td>{{ $row->status->label() }}</td>
                    <td>{{ $row->reviewed_at?->format('Y-m-d') ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
