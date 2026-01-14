<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Health Care Services NC II - Payment Report</title>
    <style>
        @page { size: A4 landscape; margin: 20mm; }
        body { font-family: Arial, sans-serif; color: #000; font-size: 12px; }
        .header { text-align: center; margin-bottom: 18px; }
        .header h2 { margin: 0 0 6px 0; font-size: 16px; letter-spacing: 0.6px; }
        .header h3 { margin: 0; font-size: 12px; font-weight: normal; }
        .student-info { margin-bottom: 10px; display:flex; justify-content:space-between; align-items:flex-start; gap:12px; }
        .student-info .left{max-width:65%;}
        .student-info .right{ text-align:right; font-weight:600; }
        .payment-table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        .payment-table th, .payment-table td { border: 1px solid #000; padding: 8px; text-align: center; }
        .payment-table th { font-weight: bold; }
        .payment-table th:first-child, .payment-table td:first-child { text-align: left; }
        .total-row { font-weight: bold; border-top:2px solid #000; }
        .no-payment { font-style: italic; color: #000; }
    </style>
</head>
<body>
    <div class="header">
        <h2>HEALTH CARE SERVICES NC II - PAYMENT REPORT</h2>
        <h3>Everbright International Academy Inc.</h3>
        
    </div>
    
    <div class="student-info" style="margin-bottom:10px;">
        <h4 style="margin:0 0 6px 0;">Student Information</h4>

        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <td style="text-align:left; padding:0;">
                    <strong>Name:</strong>
                    <span style="font-weight:normal;">{{ $student->name }}</span>
                </td>
                <td style="text-align:right; padding:0;">
                    <strong>Batch:</strong>
                    <span style="font-weight:normal;">{{ $student->batch }}</span>
                </td>
            </tr>
        </table>

        @if($student->vc_info)
            <p style="margin:6px 0 0 0;">
                <strong>VC Info:</strong>
                <span style="font-weight:normal;">{{ $student->vc_info }}</span>
            </p>
        @endif
    </div>


    
    @php
        $customPayments = $student->payments->filter(function($p) {
            $key = $p->payment_key ?? '';
            $standard = ['downpayment','misc_fee','1st','2nd','3rd','4th','5th','6th','7th','8th','9th','1st_month','2nd_month','3rd_month','1st_month','2nd_month','3rd_month'];
            return ($p->is_custom ?? false) || str_starts_with($key, 'custom_') || !in_array($key, $standard);
        })->values();
    @endphp

    <table class="payment-table">
        <thead>
            <tr>
                <th style="text-align:left;">Payment Type</th>
                <th style="width:18%;">Amount</th>
                <th style="width:22%;">OR Number</th>
                <th style="width:22%;">Payment Date</th>
            </tr>
        </thead>
        <tbody>
            <!-- Downpayment -->
            <tr>
                <td style="text-align:left;"><strong>Downpayment</strong></td>
                <td>
                    @if(isset($paymentsByType['downpayment']) && $paymentsByType['downpayment']->count() > 0)
                        @foreach($paymentsByType['downpayment'] as $payment)
                            <div>{{ number_format($payment->amount, 2) }}</div>
                        @endforeach
                    @else
                        <span class="no-payment">No payment</span>
                    @endif
                </td>
                <td>
                    @if(isset($paymentsByType['downpayment']))
                        @foreach($paymentsByType['downpayment'] as $payment)
                            <div>{{ $payment->or_number ?? '-' }}</div>
                        @endforeach
                    @endif
                </td>
                <td>
                    @if(isset($paymentsByType['downpayment']))
                        @foreach($paymentsByType['downpayment'] as $payment)
                            <div>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') : '-' }}</div>
                        @endforeach
                    @endif
                </td>
            </tr>
            
            <!-- 1st to 9th Payments -->
            @for($i = 1; $i <= 9; $i++)
                @php
                    $suffix = $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th'));
                    $paymentKey = $i . $suffix;
                @endphp
                <tr>
                    <td style="text-align:left;"><strong>{{ $i }}{{ $suffix }} Payment</strong></td>
                    <td>
                        @if(isset($paymentsByType[$paymentKey]) && $paymentsByType[$paymentKey]->count() > 0)
                            @foreach($paymentsByType[$paymentKey] as $payment)
                                <div>{{ number_format($payment->amount, 2) }}</div>
                            @endforeach
                        @else
                            <span class="no-payment">No payment</span>
                        @endif
                    </td>
                    <td>
                        @if(isset($paymentsByType[$paymentKey]))
                            @foreach($paymentsByType[$paymentKey] as $payment)
                                <div>{{ $payment->or_number ?? '-' }}</div>
                            @endforeach
                        @endif
                    </td>
                    <td>
                        @if(isset($paymentsByType[$paymentKey]))
                            @foreach($paymentsByType[$paymentKey] as $payment)
                                <div>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') : '-' }}</div>
                            @endforeach
                        @endif
                    </td>
                </tr> 
            @endfor
            
            <!-- Misc Fee -->
            <tr>
                <td style="text-align:left;"><strong>Miscellaneous Fee</strong></td>
                <td>
                    @if(isset($paymentsByType['misc_fee']) && $paymentsByType['misc_fee']->count() > 0)
                        @foreach($paymentsByType['misc_fee'] as $payment)
                            <div>{{ number_format($payment->amount, 2) }}</div>
                        @endforeach
                    @else
                        <span class="no-payment">No fee</span>
                    @endif
                </td>
                <td>
                    @if(isset($paymentsByType['misc_fee']))
                        @foreach($paymentsByType['misc_fee'] as $payment)
                            <div>{{ $payment->or_number ?? '-' }}</div>
                        @endforeach
                    @endif
                </td>
                <td>
                    @if(isset($paymentsByType['misc_fee']))
                        @foreach($paymentsByType['misc_fee'] as $payment)
                            <div>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') : '-' }}</div>
                        @endforeach
                    @endif
                </td>
            </tr>

            @if($customPayments->count() > 0)
                @foreach($customPayments as $p)
                    <tr>
                        <td style="text-align:left;"><strong>{{ $p->payment_type }}</strong></td>
                        <td>{{ number_format($p->amount, 2) }}</td>
                        <td>{{ $p->or_number ?? '-' }}</td>
                        <td>{{ $p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->format('M d, Y') : '-' }}</td>
                    </tr>
                @endforeach
            @endif

            <!-- Totals -->
            <tr class="total-row">
                <td colspan="3" style="text-align: right;"><strong>Total Regular Payments:</strong></td>
                <td><strong>{{ number_format($regularTotal, 2) }}</strong></td>
            </tr>
            <tr class="total-row">
                <td colspan="3" style="text-align: right;"><strong>GRAND TOTAL PAID:</strong></td>
                <td><strong>{{ number_format($totalPaid, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>


    <div style="margin-top: 20px; text-align: center; font-size: 11px; color: #000;">
        <p style="margin:2px 0;">This is a computer-generated report. No signature required.</p>
        <p style="margin:2px 0;">HEALTH CARE SERVICES NC II - Payment Tracking System</p>
        <p style="margin:2px 0;">Generated on: {{ $generatedDate }}</p>
    </div>
</body>
</html>