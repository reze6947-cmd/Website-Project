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
                        <i class="bi bi-book me-1"></i>{{ optional($student->uploadedFile)->course ?? '-' }}
                    </span>
                    @if($student->vc_info)
                        <span class="badge bg-warning text-dark">
                            <i class="bi bi-info-circle me-1"></i>{{ $student->vc_info }}
                        </span>
                    @endif
                    <span class="badge bg-success fw-bold text-uppercase">
                        <i class="bi bi-file-earmark-text me-1"></i>{{ $student->uploadedFile->original_name ?? 'Unknown' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="row mb-4">
        <div class="col-12 mb-3">
            <div class="info-card">
                <div class="info-card-header">
                    <i class="bi bi-cash-stack"></i>
                    <span class="ms-2">Payment Summary</span>
                </div>
                <div class="info-card-body">
                    @php
                        $regularPaid = max(0, ($totalPaid ?? 0) - ($miscTotal ?? 0));
                    @endphp
                    <div class="summary-stats">
                        <div class="stat-item">
                            <div class="stat-number">{{ $student->payments->count() }}</div>
                            <div class="stat-label">Payment Records</div>
                        </div>

                        <div class="stat-item">
                            <div class="stat-number text-success">₱{{ number_format($regularPaid, 2) }}</div>
                            <div class="stat-label">Regular Paid</div>
                        </div>

                        @if($miscTotal > 0)
                            <div class="stat-item">
                                <div class="stat-number text-warning">₱{{ number_format($miscTotal, 2) }}</div>
                                <div class="stat-label">Misc Fees</div>
                            </div>
                        @endif

                        <div class="stat-item">
                            <div class="stat-number fw-bold text-success">₱{{ number_format($totalPaid, 2) }}</div>
                            <div class="stat-label">Total Paid</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PAYMENT BREAKDOWN -->
    <div class="section-header mb-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-grid-3x3-gap"></i>
            <span class="ms-2">PAYMENT BREAKDOWN</span>
        </h5>
        <button type="button" class="btn btn-add-payment" onclick="window.parent.addPaymentForStudent({{ $student->id }})">
            <i class="bi bi-plus-circle me-1"></i>Add Payment
        </button>
    </div>

    <div class="row g-3 mb-4">
        @foreach($paymentTypes as $type)
            @php
                $payments = $paymentsByType[$type->payment_key] ?? collect([]);
                $typeTotal = $payments->sum('amount');
                $paymentCount = $payments->count();
                $firstPaymentId = $payments->isNotEmpty() ? $payments->first()->id : null;
            @endphp
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="payment-card 
                    {{ $type->is_misc_fee ? 'misc-card' : '' }} 
                    {{ $type->is_custom ? 'custom-card' : '' }}"
                    onclick="window.parent.openPaymentBreakdownModal(
                        {{ $student->id }}, 
                        '{{ $type->payment_key }}', 
                        {{ $firstPaymentId ? $firstPaymentId : 'null' }}
                    )"
                    style="cursor: pointer;">
                    <div class="payment-card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            {{-- Show label without trailing parenthetical (e.g., remove " (DEC 2025)") --}}
                            <span class="payment-type">{{ preg_replace('/\s*\(.+\)$/', '', $type->label) }}</span>
                            <span class="payment-count">{{ $paymentCount }}</span>
                        </div>
                        @php
                            // Prefer showing payment-level due date, then uploaded file per-file map, then the payment type due date
                            $dueText = null;
                            if ($payments->isNotEmpty()) {
                                $firstWithDue = $payments->firstWhere('due_date', '!=', null);
                                if ($firstWithDue) {
                                    $dueText = $firstWithDue->due_date;
                                }
                            }
                            if (empty($dueText)) {
                                $dueText = $student->uploadedFile->payment_due_map[$type->payment_key] ?? $type->due_date ?? null;
                            }
                        @endphp
                        @if(!empty($dueText))
                            <div class="payment-due">Due: {{ $dueText }}</div>
                        @endif
                    </div>
                    
                    <div class="payment-card-body p-2">
                        <div class="payment-amount {{ $type->is_misc_fee ? 'text-warning' : ($type->is_custom ? 'text-info' : 'text-success') }}">
                            ₱{{ number_format($typeTotal, 2) }}
                        </div>
                        
                        @if($payments->isNotEmpty())
                            <div class="payment-details mt-3">
                                @foreach($payments as $payment)
                                    <div class="payment-detail-item">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small>Amount:</small>
                                            <small class="fw-semibold">₱{{ number_format($payment->amount, 2) }}</small>
                                        </div>
                                        @if($payment->or_number)
                                            <div class="d-flex justify-content-between mb-1">
                                                <small>O.R. #:</small>
                                                <small class="badge or-badge">{{ $payment->or_number }}</small>
                                            </div>
                                        @endif
                                        @if($payment->payment_date)
                                            <div class="d-flex justify-content-between mb-1">
                                                <small>Date:</small>
                                                <small>{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d') }}</small>
                                            </div>
                                        @endif
                                        @if($payment->notes)
                                            <div class="payment-notes">
                                                <small class="d-block text-truncate">{{ $payment->notes }}</small>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="no-payments">
                                <small class="text-muted">No payments</small>
                                <div class="mt-1">
                                    <small class="text-primary">Click to add payment</small>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="payment-card-footer">
                        <span class="click-hint">
                            <i class="bi bi-pencil-square me-1"></i>Click to edit / add
                        </span>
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->payments->sortByDesc('payment_date')->take(10) as $payment)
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
                                    {{ $payment->is_misc_fee ? 'bg-warning text-dark' : 'bg-light text-dark' }}">
                                    {{ preg_replace('/\\s*\\(.+\\)$/', '', $payment->payment_type) }}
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
                            <td class="text-truncate" style="max-width: 150px;">{{ $payment->notes ?? '-' }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                                        onclick="window.parent.openPaymentBreakdownModal(
                                            {{ $student->id }}, 
                                            '{{ $payment->payment_key }}', 
                                            {{ $payment->id }}
                                        )">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                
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