<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Student List</title>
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
    <h1>{{ $school->name }} — Student List</h1>
    <h2>
        {{ $rows->first()?->academicSession?->name }}
        · {{ $rows->first()?->schoolClass?->name }}
        @if ($section_id)
            · {{ $rows->first()?->section?->name }}
        @endif
    </h2>
    <table>
        <thead>
            <tr>
                <th>Roll</th>
                <th>Admission No</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Section</th>
                <th>DOB</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row->roll_no }}</td>
                    <td>{{ $row->student->admission_no }}</td>
                    <td>{{ $row->student->full_name }}</td>
                    <td>{{ $row->student->gender?->label() }}</td>
                    <td>{{ $row->section->name }}</td>
                    <td>{{ $row->student->dob?->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
