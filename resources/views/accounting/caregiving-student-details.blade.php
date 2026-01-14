<div class="student-details">
    <!-- Student Header -->
    <div class="student-header mb-4">
        <div class="d-flex align-items-center">
            <div class="student-avatar me-3">
                <div class="avatar-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                     style="width: 60px; height: 60px; border-radius: 12px; font-size: 24px; font-weight: bold;">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>
            </div>
            <div class="student-info">
                <h4 class="fw-bold mb-1">{{ $student->name }}</h4>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-primary">
                        <i class="bi bi-people me-1"></i>{{ preg_replace('/\s*[-–—]\s*.*$/', '', $student->batch) }}
                    </span>
                    <span class="badge bg-secondary">
                        <i class="bi bi-book me-1"></i>{{ $student->uploadedFile->course ?? 'CAREGIVING NC II - ELDERLY' }}
                    </span>
                    @if($student->vc_info)
                        <span class="badge bg-warning text-dark">
                            <i class="bi bi-person-vcard me-1"></i>VC: {{ $student->vc_info }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="info-card">
                <div class="info-card-header">
                    <i class="bi bi-cash-stack"></i>
                    <span class="ms-2 fw-bold">Payment Summary</span>
                    <small class="text-muted ms-2">{{ $student->uploadedFile->course ?? 'CAREGIVING NC II - ELDERLY' }}</small>
                </div>
                <div class="info-card-body">
                    @php
                        $regularPaid = max(0, ($totalPaid ?? 0) - ($miscTotal ?? 0));
                    @endphp
                    <div class="summary-stats">
                        <div class="stat-item">
                            <div class="stat-number">{{ $student->payments->count() }}</div>
                            <div class="stat-label">Total Payments</div>
                        </div>

                        <div class="stat-item">
                            <div class="stat-number text-success">₱{{ number_format($regularPaid, 2) }}</div>
                            <div class="stat-label">Regular Payments</div>
                        </div>

                        @if($miscTotal > 0)
                            <div class="stat-item">
                                <div class="stat-number text-warning">₱{{ number_format($miscTotal, 2) }}</div>
                                <div class="stat-label">Misc Fees</div>
                            </div>
                        @endif

                        <div class="stat-item bg-success text-white">
                            <div class="stat-number">₱{{ number_format($totalPaid, 2) }}</div>
                            <div class="stat-label text-white">Total Paid</div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PAYMENT BREAKDOWN with Custom Payment Button -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="section-header">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-grid-3x3-gap"></i>
            <span class="ms-2">PAYMENT BREAKDOWN - {{ $student->uploadedFile->course ?? 'CAREGIVING NC II - ELDERLY' }}</span>
        </h5>
    </div>
    <button type="button" class="btn btn-success" onclick="window.parent.openCaregivingCustomPaymentModal({{ $student->id }})">
        <i class="bi bi-plus-circle me-1"></i> Add Custom Payment
    </button>
</div>

    <div class="row g-3 mb-4">
        @foreach($caregivingPaymentTypes as $type)
            @php
                $payments = $paymentsByType[$type->payment_key] ?? collect([]);
                $typeTotal = $payments->sum('amount');
                $paymentCount = $payments->count();
                $maxPayments = $type->max_payments ?? 1;
                $canAddMore = $paymentCount < $maxPayments;
                $isMonthPayment = in_array($type->payment_key, ['1st_month', '2nd_month', '3rd_month']);
            @endphp
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="payment-card 
                    {{ $type->is_misc_fee ? 'misc-card' : '' }} 
                    {{ $isMonthPayment ? 'month-card' : '' }}"
                    style="cursor: default; height: 100%;">
                    
                    <div class="payment-card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="payment-type">{{ $type->label }}</span>
                            <div class="d-flex align-items-center gap-2">
                                @if($maxPayments > 1)
                                    <span class="payment-count">{{ $paymentCount }}/{{ $maxPayments }}</span>
                                @endif
                                @if($canAddMore)
                                    <button type="button" class="btn btn-sm btn-outline-success"
                                            onclick="window.parent.openCaregivingPaymentModal(
                                                {{ $student->id }}, 
                                                '{{ $type->payment_key }}', 
                                                '{{ $type->label }}', 
                                                {{ $maxPayments }}
                                            )">
                                        <i class="bi bi-plus"></i> Add
                                    </button>
                                @else
                                    <span class="badge bg-success">Full</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="payment-card-body p-2" style="min-height: 150px;">
                        <div class="payment-amount {{ $type->is_misc_fee ? 'text-warning' : ($isMonthPayment ? 'text-primary' : 'text-success') }}">
                            ₱{{ number_format($typeTotal, 2) }}
                        </div>
                        
                        @if($payments->isNotEmpty())
                            <div class="payment-details mt-3">
                                @foreach($payments as $payment)
                                    <div class="month-payment-box position-relative {{ str_contains(strtoupper($payment->notes ?? ''), 'VC') ? 'vc-detected' : '' }}"
                                        onclick="window.parent.openCaregivingPaymentModal(
                                            {{ $student->id }}, 
                                            '{{ $type->payment_key }}', 
                                            '{{ $type->label }}', 
                                            {{ $maxPayments }},
                                            {{ $payment->id }}
                                        )">

                                        <!-- Delete Button (top-right) -->
                                        <button type="button"
                                                class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-1 me-1 px-1 py-0 delete-payment-btn"
                                                style="font-size: 0.75rem; line-height: 1; width: 20px; height: 20px; z-index: 10;"
                                                title="Delete this payment"
                                                data-bs-toggle="tooltip"
                                                data-payment-id="{{ $payment->id }}"
                                                onclick="event.stopPropagation(); event.preventDefault(); confirmDeletePayment({{ $payment->id }});">
                                            ×
                                        </button>

                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <small class="fw-semibold">₱{{ number_format($payment->amount, 2) }}</small>
                                                @if($payment->or_number)
                                                    <small class="ms-2 badge bg-info">{{ $payment->or_number }}</small>
                                                @endif
                                            </div>
                                            @if(str_contains(strtoupper($payment->notes ?? ''), 'VC'))
                                                <span class="vc-badge">VC</span>
                                            @endif
                                        </div>

                                        @if($payment->payment_date)
                                            <small class="text-muted d-block">
                                                {{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}
                                            </small>
                                        @endif

                                        @if($payment->notes && !str_contains(strtoupper($payment->notes), 'VC'))
                                            <small class="text-muted d-block text-truncate" style="max-width: 200px;">
                                                {{ $payment->notes }}
                                            </small>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="no-payments text-center py-4">
                                <small class="text-muted d-block">No payments yet</small>
                                @if($canAddMore)
                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2"
                                            onclick="window.parent.openCaregivingPaymentModal(
                                                {{ $student->id }}, 
                                                '{{ $type->payment_key }}', 
                                                '{{ $type->label }}', 
                                                {{ $maxPayments }}
                                            )">
                                        <i class="bi bi-plus-circle me-1"></i> Add First Payment
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                    
                    <div class="payment-card-footer d-flex justify-content-center">
                        <small class="text-muted">
                            @if($type->payment_key === 'misc_fee')
                                <i class="bi bi-info-circle me-1"></i>Located under downpayment
                            @elseif($isMonthPayment)
                                <i class="bi bi-calendar-check me-1"></i>Monthly installment
                            @else
                                <i class="bi bi-credit-card me-1"></i>{{ $maxPayments > 1 ? 'Multiple payments allowed' : 'Single payment' }}
                            @endif
                        </small>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    <!-- Recent Payments -->
    <div class="section-header mb-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-clock-history"></i>
            <span class="ms-2">RECENT PAYMENTS</span>
        </h5>
    </div>

    <div class="recent-payments">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>OR #</th>
                        <th>Notes</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->payments->sortByDesc('payment_date') as $payment)
                        @php
                            $isVC = str_contains(strtoupper($payment->notes ?? ''), 'VC') || $payment->payment_key === 'misc_fee';
                        @endphp
                        <tr>
                            <td>
                                @if($payment->payment_date)
                                    {{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge 
                                    {{ $payment->is_misc_fee ? 'bg-warning text-dark' : 
                                       (in_array($payment->payment_key, ['1st_month', '2nd_month', '3rd_month']) ? 'bg-primary' : 'bg-light text-dark') }}">
                                    {{ $payment->payment_type }}
                                </span>
                            </td>
                            <td class="fw-bold {{ $payment->is_misc_fee ? 'text-warning' : 'text-success' }}">
                                ₱{{ number_format($payment->amount, 2) }}
                            </td>
                            <td>
                                @if($payment->or_number)
                                    <span class="badge bg-info">{{ $payment->or_number }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-truncate" style="max-width: 150px;">
                                {{ $payment->notes ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No payment records found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
/* ---------- STUDENT HEADER ---------- */
.student-header {
    background: #f8f9fa;
    padding: 16px 20px;
    border-radius: 12px;
}

.avatar-circle {
    box-shadow: 0 6px 16px rgba(0,0,0,.15);
}
/* ---------- INFO CARD ---------- */
.info-card {
    border-radius: 14px;
    border: 1px solid #e5e7eb;
    background: #fff;
}

.info-card-header {
    font-weight: 700;
    padding: 14px 18px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
}

.info-card-body {
    padding: 18px;
}
/* ---------- SUMMARY STATS ---------- */
.summary-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 16px;
}

.stat-item {
    text-align: center;
    background: #f9fafb;
    padding: 14px;
    border-radius: 12px;
}

.stat-number {
    font-size: 1.4rem;
    font-weight: 800;
}

.stat-label {
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: #004eebff;
}
/* ---------- PAYMENT CARDS ---------- */
.payment-card {
    border-radius: 16px;
    background: #fff;
    border: 1px solid #e5e7eb;
    transition: transform .15s ease, box-shadow .15s ease;
}

.payment-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(0,0,0,.08);
    border: 1px solid #0061cfff;
}

.payment-card-header {
    padding: 12px 16px;
    font-weight: 700;
    border-bottom: 1px solid #e5e7eb;
}

.payment-type {
    font-size: .9rem;
}

.payment-count {
    font-size: .75rem;
    background: #e5e7eb;
    padding: 2px 8px;
    border-radius: 999px;
}

/* ---------- PAYMENT BOX ---------- */
.month-payment-box {
    background: #f9fafb;
    border-radius: 10px;
    padding: 8px 10px;
    margin-bottom: 6px;
    cursor: pointer;
}

.month-payment-box:hover {
    background: #eef2ff;
}

/* ---------- SPECIAL STATES ---------- */
.vc-detected {
    border-left: 4px solid #f59e0b;
    background: #fff7ed;
}

.month-card {
    border: 2px solid #6366f1;
}

.misc-card {
    border: 2px solid #f59e0b;
}

/* ---------- VC BADGE ---------- */
.vc-badge {
    background: #f59e0b;
    color: #000;
    font-size: .65rem;
    padding: 2px 6px;
    border-radius: 999px;
}

/* ---------- RECENT TABLE ---------- */
.table thead th {
    font-size: .75rem;
    text-transform: uppercase;
    color: #6b7280;
}

.table tbody td {
    vertical-align: middle;
}


</style>
