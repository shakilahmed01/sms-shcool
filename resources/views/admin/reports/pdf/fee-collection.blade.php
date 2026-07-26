<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Fee Collection</title>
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
    <h1>{{ $school->name }} — Fee Collection</h1>
    <h2>
        {{ ucfirst($period) }}
        · {{ $from->format('Y-m-d') }}
        @if ($period === 'monthly')
            — {{ $to->format('Y-m-d') }}
        @endif
    </h2>
    <table>
        <thead>
            <tr>
                <th>Paid At</th>
                <th>Invoice</th>
                <th>Student</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Received By</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payments as $payment)
                <tr>
                    <td>{{ $payment->paid_at?->format('Y-m-d H:i') }}</td>
                    <td>{{ $payment->invoice?->invoice_no }}</td>
                    <td>{{ $payment->invoice?->enrollment?->student?->full_name }}</td>
                    <td>{{ number_format((float) $payment->amount, 2) }}</td>
                    <td>{{ $payment->method?->label() }}</td>
                    <td>{{ $payment->receiver?->name }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Total</td>
                <td colspan="3">{{ number_format($total, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
