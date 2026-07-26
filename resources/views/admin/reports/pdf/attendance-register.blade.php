<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Attendance Register</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 8px; color: #111; }
        h1 { font-size: 14px; margin: 0 0 4px; }
        h2 { font-size: 11px; margin: 0 0 10px; font-weight: normal; color: #444; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 2px 3px; text-align: center; }
        th { background: #f3f4f6; }
        .name { text-align: left; white-space: nowrap; }
    </style>
</head>
<body>
    <h1>{{ $school->name }} — Attendance Register</h1>
    <h2>{{ $month->format('F Y') }} · {{ $session->name }} · {{ $class->name }}-{{ $section->name }}</h2>
    <table>
        <thead>
            <tr>
                <th class="name">Student</th>
                @foreach ($days as $day)
                    <th>{{ \Carbon\Carbon::parse($day)->format('d') }}</th>
                @endforeach
                <th>%</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $row)
                <tr>
                    <td class="name">{{ $row['enrollment']->roll_no }}. {{ $row['enrollment']->student->full_name }}</td>
                    @foreach ($days as $day)
                        @php $att = $row['by_date']->get($day); @endphp
                        <td>{{ $att ? strtoupper(substr($att->status->value, 0, 1)) : '' }}</td>
                    @endforeach
                    <td>{{ $row['percent'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
