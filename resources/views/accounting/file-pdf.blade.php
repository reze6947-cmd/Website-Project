<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222 }
        .header { text-align: center; margin-bottom: 8px }
        .meta { margin-bottom: 6px; font-size: 10px; color: #444 }
        .table { width: 100%; border-collapse: collapse }
        .table th, .table td { border: 1px solid #ddd; padding: 6px; text-align: left }
        h3 { margin-bottom: 6px }
    </style>
</head>
<body>
    <div class="header">
        <h2>Uploaded File: {{ $file->original_name }}</h2>
        <div class="meta">
            Batch: {{ $file->batch_name ?? '-' }} | Uploaded: {{ $file->created_at->format('M d, Y H:i') }} | Archived: {{ $file->archived_at ? $file->archived_at->format('M d, Y H:i') : '-' }}
        </div>
        <div class="meta">
            Students: {{ $file->student_count }} | Payments: {{ $file->payment_count }} | Total: ₱{{ number_format($file->total_amount,2) }}
        </div>
    </div>

    <h3 style="margin-top:8px">Payments</h3>

<table class="table">
    <thead>
        <tr>
            <th style="width:160px">Student Name</th>
            <th>Payment Key</th>
            <th style="width:90px">Amount</th>
            <th style="width:110px">Date</th>
            <th style="width:100px">OR #</th>
            <th>Notes</th>
        </tr>
    </thead>
    <tbody>

    @php
        $groupedPayments = $file->payments->groupBy(function ($payment) {
            return optional($payment->student)->name ?? $payment->student_name ?? 'Unknown';
        });
    @endphp

    @foreach($groupedPayments as $studentName => $payments)

        {{-- Student separator row --}}
        <tr style="background:#f5f5f5;">
            <td colspan="6">
                <strong>{{ strtoupper($studentName) }}</strong>
            </td>
        </tr>

        @foreach($payments as $payment)
            <tr>
                <td></td>
                <td>{{ $payment->payment_key }}</td>
                <td>₱{{ number_format($payment->amount, 2) }}</td>
                <td>{{ optional($payment->payment_date ?? $payment->created_at)->format('M d, Y') }}</td>
                <td>{{ $payment->or_number ?? '-' }}</td>
                <td>{{ $payment->notes ?? '' }}</td>
            </tr>
        @endforeach

    @endforeach

    </tbody>
</table>


</body>
</html>
