<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Student Payment Report - {{ $student->name }}</title>
    <style>
        /* Use system fonts that work with PDF generation */
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 15px;
        }
        
        .header {
            border-bottom: 2px solid #4361ee;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        .header h1 {
            color: #4361ee;
            margin: 0 0 5px 0;
            font-size: 24px;
        }
        
        .header h2 {
            margin: 0 0 10px 0;
            font-size: 18px;
            color: #333;
        }
        
        .info-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            padding: 8px;
            font-weight: bold;
            color: #4361ee;
            width: 25%;
            border-bottom: 1px solid #eee;
        }
        
        .info-value {
            display: table-cell;
            padding: 8px;
            border-bottom: 1px solid #eee;
        }
        
        .stats-grid {
            display: table;
            width: 100%;
            margin-top: 15px;
        }
        
        .stat-box {
            display: table-cell;
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
            background: white;
        }
        
        .stat-number {
            font-size: 16px;
            font-weight: bold;
            display: block;
        }
        
        .stat-label {
            font-size: 10px;
            color: #666;
            display: block;
            margin-top: 2px;
        }
        
        .section-title {
            color: #4361ee;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
            margin: 10px 0 6px 0;
            font-size: 16px;
        }
        
        .payment-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        
        .payment-card {
            display: table-cell;
            width: 25%;
            vertical-align: top;
            border: 1px solid #ddd;
            padding: 10px;
            page-break-inside: avoid;
        }
        
        .payment-header {
            font-weight: bold;
            color: #333;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
            margin-bottom: 8px;
            font-size: 10px;
        }
        
        .payment-total {
            font-weight: bold;
            font-size: 14px;
            text-align: center;
            margin: 8px 0;
            padding: 5px;
            border-radius: 3px;
        }
        
        .payment-detail {
            font-size: 9px;
            margin-bottom: 4px;
            padding: 3px 0;
            border-bottom: 1px dashed #eee;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 10px;
        }
        
        .table th {
            background: #4361ee;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        
        .table td {
            padding: 6px 8px;
            border-bottom: 1px solid #ddd;
        }
        
        .table tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        .total-row {
            font-weight: bold;
            background: #e9ecef !important;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #666;
            text-align: center;
        }
        
        /* Colors */
        .text-success { color: #28a745; }
        .text-warning { color: #ffc107; }
        .text-info { color: #17a2b8; }
        
        .bg-success-light { background: #d4edda; }
        .bg-warning-light { background: #fff3cd; }
        .bg-info-light { background: #d1ecf1; }
        
        /* Page setup for landscape */
        @page {
            size: A4 landscape;
            margin: 15mm;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Student Payment Report</h1>
        <h2>{{ $student->name }}</h2>
        <div style="clear: both;"></div>
    </div>
    
    
    
    <!-- Payment Breakdown -->
    <div class="section-title">Payment Breakdown</div>
    
    <div class="payment-grid">
        @foreach($paymentTypes as $type)
            @php
                // Mirror dashboard header logic: show standard payments (no misc) and include custom types
                $showInHeader = !$type->is_misc_fee && (
                    $type->payment_key === 'downpayment' || preg_match('/^[1-6](st|nd|rd|th)/', $type->payment_key) || ($type->is_custom ?? false)
                );
            @endphp
            @if($showInHeader)
                @php
                    $payments = $paymentsByType[$type->payment_key] ?? collect([]);
                    $typeTotal = $payments->sum('amount');
                    $paymentCount = $payments->count();
                    $bgColor = $type->is_misc_fee ? 'bg-warning-light' : ($type->is_custom ? 'bg-info-light' : 'bg-success-light');
                    $textColor = $type->is_misc_fee ? 'text-warning' : ($type->is_custom ? 'text-info' : 'text-success');
                @endphp
                <div class="payment-card">
                    <div class="payment-header">
                        {{-- Use same label formatting as dashboard (strip parenthetical due-date) --}}
                        {{ preg_replace('/\\s*\\(.+\\)$/', '', $type->label) }}
                        
                    </div>
                    
                    <div class="payment-total {{ $textColor }} {{ $bgColor }}">
                        ₱{{ number_format($typeTotal, 2) }}
                    </div>
                    
                    @if($payments->isNotEmpty())
                        <div style="margin-top: 5px;">
                            @foreach($payments as $payment)
                                <div class="payment-detail">
                                    <div><strong>₱{{ number_format($payment->amount, 2) }}</strong></div>
                                    @if($payment->or_number)
                                        <div>OR#: {{ $payment->or_number }}</div>
                                    @endif
                                    @if($payment->payment_date)
                                        <div>Date: {{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</div>
                                    @endif
                                    @if($payment->notes)
                                        <div><em>Note: {{ $payment->notes }}</em></div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="text-align: center; color: #999; padding: 10px 0; font-size: 10px;">
                            No payments recorded
                        </div>
                    @endif
                </div>
            @endif
        @endforeach

        {{-- Render Misc card separately to match dashboard --}}
        @php
            $miscPayments = $paymentsByType['misc_fee'] ?? collect([]);
            $miscTotal = $miscPayments->sum('amount');
            $miscCount = $miscPayments->count();
        @endphp
        <div class="payment-card">
            <div class="payment-header">
                Misc Fee
                <span style="float: right; background: #eee; padding: 1px 6px; border-radius: 3px; font-size: 5px;">
                    
                </span>
            </div>
            <div class="payment-total text-warning bg-warning-light">
                ₱{{ number_format($miscTotal, 2) }}
            </div>
            @if($miscPayments->isNotEmpty())
                <div style="margin-top: 5px;">
                    @foreach($miscPayments as $payment)
                        <div class="payment-detail">
                            <div><strong>₱{{ number_format($payment->amount, 2) }}</strong></div>
                            @if($payment->or_number)
                                <div>OR#: {{ $payment->or_number }}</div>
                            @endif
                            @if($payment->payment_date)
                                <div>Date: {{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</div>
                            @endif
                            @if($payment->notes)
                                <div><em>Note: {{ $payment->notes }}</em></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; color: #999; padding: 10px 0; font-size: 5px;">
                    No misc payments
                </div>
            @endif
        </div>
    </div>
    
    <!-- Payment Transactions -->
    <div class="section-title">Payment Transactions</div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Payment Type</th>
                <th>Amount</th>
                <th>OR Number</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @forelse($student->payments->sortByDesc('payment_date') as $payment)
                <tr>
                    <td>
                        @if($payment->payment_date)
                            {{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <span style="background: {{ $payment->is_misc_fee ? '#fff3cd' : ($payment->is_custom ? '#d1ecf1' : '#d4edda') }}; 
                              color: {{ $payment->is_misc_fee ? '#856404' : ($payment->is_custom ? '#0c5460' : '#155724') }};
                              padding: 2px 6px; border-radius: 3px; font-size: 9px;">
                            {{ preg_replace('/\\s*\\(.+\\)$/', '', $payment->payment_type) }}
                        </span>
                    </td>
                    <td style="font-weight: bold; {{ $payment->is_misc_fee ? 'color: #856404' : 'color: #155724' }}">
                        ₱{{ number_format($payment->amount, 2) }}
                    </td>
                    <td>
                        @if($payment->or_number)
                            <span style="background: #f8f9fa; padding: 2px 6px; border-radius: 3px; font-family: monospace;">
                                {{ $payment->or_number }}
                            </span>
                        @else
                            -
                        @endif
                    </td>
                    <td style="font-size: 9px;">{{ $payment->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px; color: #999;">
                        No payment records found
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="2"><strong>Total Payments:</strong></td>
                <td><strong>₱{{ number_format($totalPaid, 2) }}</strong></td>
                <td colspan="2">
                    <strong>Breakdown:</strong> 
                    Regular: ₱{{ number_format($regularTotal, 2) }} | 
                    Misc: ₱{{ number_format($miscTotal, 2) }}
                </td>
            </tr>
        </tfoot>
    </table>
    <div style="text-align: center; font-size: 9px; color: #666; margin-top: 10px">
        Generated: {{ $generatedDate }}<br>
        Report ID: {{ time() }}
    </div>

    
</body>
</html>