<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Marksheet — {{ $exam->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #111; }
        h1 { font-size: 14px; margin: 0 0 4px; }
        h2 { font-size: 11px; margin: 0 0 10px; font-weight: normal; color: #444; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 3px 4px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>{{ $school->name }} — Marksheet</h1>
    <h2>{{ $exam->name }} · {{ $exam->academicSession->name }}</h2>
    <table>
        <thead>
            <tr>
                <th>Roll</th>
                <th>Name</th>
                <th>Sec</th>
                @foreach ($schedules as $schedule)
                    <th>{{ $schedule->subject->code ?: $schedule->subject->name }}</th>
                @endforeach
                <th>Total</th>
                <th>%</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $row)
                <tr>
                    <td>{{ $row['enrollment']->roll_no }}</td>
                    <td>{{ $row['enrollment']->student->full_name }}</td>
                    <td>{{ $row['enrollment']->section->name }}</td>
                    @foreach ($schedules as $schedule)
                        <td>{{ $row['marks'][$schedule->id] ?? '—' }}</td>
                    @endforeach
                    <td>{{ $row['total_obtained'] }}</td>
                    <td>{{ $row['percent'] }}</td>
                    <td>{{ $row['grade'] ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
