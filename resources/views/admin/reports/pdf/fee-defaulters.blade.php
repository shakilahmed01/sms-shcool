<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Fee Defaulters</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        h2 { font-size: 12px; margin: 0 0 12px; font-weight: normal; color: #444; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; text-align: left; }
        th { background: #f3f4f6; }
        tfoot td { font-weight: bold; background: #f9fafb; }
    </style>
</head>
<body>
    <h1>{{ $school->name }} — Fee Defaulters</h1>
    <h2>Overdue unpaid / partial invoices</h2>
    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Student</th>
                <th>Class</th>
                <th>Due</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->invoice_no }}</td>
                    <td>{{ $invoice->enrollment->student->full_name }}</td>
                    <td>{{ $invoice->enrollment->schoolClass->name }}-{{ $invoice->enrollment->section->name }}</td>
                    <td>{{ number_format((float) $invoice->due, 2) }}</td>
                    <td>{{ $invoice->due_date?->format('Y-m-d') ?? '—' }}</td>
                    <td>{{ $invoice->status->label() }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Total due</td>
                <td colspan="3">{{ number_format($total_due, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
