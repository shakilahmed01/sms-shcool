<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Report Card — {{ $enrollment->student->full_name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        h2 { font-size: 14px; margin: 0 0 12px; font-weight: normal; color: #444; }
        .meta { margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; }
        tfoot td { font-weight: bold; background: #f9fafb; }
    </style>
</head>
<body>
    <h1>{{ $exam->name }} — Report Card</h1>
    <h2>{{ $exam->academicSession->name }}</h2>

    <div class="meta">
        <div><strong>{{ $enrollment->student->full_name }}</strong> ({{ $enrollment->student->admission_no }})</div>
        <div>{{ $enrollment->schoolClass->name }}-{{ $enrollment->section->name }} · Roll {{ $enrollment->roll_no }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Full</th>
                <th>Obtained</th>
                <th>Pass</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row['schedule']->subject->name }}</td>
                    <td>{{ $row['schedule']->full_marks }}</td>
                    <td>{{ $row['mark']?->marks_obtained ?? '—' }}</td>
                    <td>{{ $row['schedule']->pass_marks }}</td>
                    <td>{{ $row['mark']?->grade ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td>Total</td>
                <td>{{ $total_full }}</td>
                <td>{{ $total_obtained }}</td>
                <td colspan="2">{{ $percent }}% · {{ $overall_grade ?? '—' }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
