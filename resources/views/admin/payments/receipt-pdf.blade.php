<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Receipt — {{ $payment->invoice->invoice_no }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        h2 { font-size: 13px; margin: 0 0 16px; font-weight: normal; color: #444; }
        .meta { margin-bottom: 18px; }
        .row { margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; }
        .total { font-size: 14px; font-weight: bold; margin-top: 16px; }
    </style>
</head>
<body>
    <h1>{{ $school->name }}</h1>
    <h2>
        @if ($school->address){{ $school->address }} · @endif
        @if ($school->phone){{ $school->phone }} · @endif
        {{ $school->email }}
    </h2>

    <div class="meta">
        <div class="row"><strong>Payment Receipt</strong></div>
        <div class="row">Invoice: {{ $invoice->invoice_no }}</div>
        <div class="row">Student: {{ $invoice->enrollment->student->full_name }} ({{ $invoice->enrollment->student->admission_no }})</div>
        <div class="row">Class: {{ $invoice->enrollment->schoolClass->name }}-{{ $invoice->enrollment->section->name }} · Roll {{ $invoice->enrollment->roll_no }}</div>
        <div class="row">Session: {{ $invoice->academicSession->name }}</div>
        <div class="row">Paid at: {{ $payment->paid_at->format('Y-m-d H:i') }}</div>
        <div class="row">Received by: {{ $payment->receiver->name }}</div>
        <div class="row">Method: {{ $payment->method->label() }}@if($payment->transaction_ref) ({{ $payment->transaction_ref }})@endif</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Fee item</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description ?: $item->feeType->name }}</td>
                    <td>{{ number_format($item->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">Amount paid this receipt: {{ number_format($payment->amount, 2) }}</div>
    <div>Invoice total: {{ number_format($invoice->total, 2) }} · Paid to date: {{ number_format($invoice->paid, 2) }} · Remaining due: {{ number_format($invoice->due, 2) }}</div>
</body>
</html>
