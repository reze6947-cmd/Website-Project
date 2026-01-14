<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CARE GIVING NC II Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/accounting.css') }}">
    <style> 
    .delete-payment-btn {
    opacity: 0.6;
    transition: opacity 0.2s;
}
.delete-payment-btn:hover {
    opacity: 1;
}
        .border-black {
    border: 1px solid #000;
    border-radius: 12px; /* smooth edges */
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.57);
}
        .caregiving-nc2-header {
            background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .payment-column {
            min-width: 80px;
        }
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
.payment-box {
    background: #f9fafb;
    border-radius: 10px;
    padding: 8px 10px;
    margin-bottom: 6px;
    cursor: pointer;
}

.payment-box:hover {
    background: #eef2ff;
}

/* ---------- SPECIAL STATES ---------- */
.vc-detected {
    border-left: 4px solid #f59e0b;
    background: #fff7ed;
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
</head>
<body>
    <x-loading />
    
    <!-- Top Header -->
    <div class="container-fluid py-3 border-bottom bg-white">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Left: Logo + School Name -->
            @php
                $site = null;
                if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
                    try {
                        $site = \App\Models\SiteSetting::first();
                    } catch (\Exception $e) {
                        $site = null;
                    }
                }
            @endphp
            <div class="d-flex align-items-center">
                @if(!empty($site->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($site->logo))
                    <img src="{{ route('avatar.show', ['file' => basename($site->logo)]) }}?v={{ \Illuminate\Support\Facades\Storage::disk('public')->lastModified($site->logo) }}" alt="Site Logo" class="site-logo me-3" onerror="this.style.display='none';">
                @else
                    <img src="/images/logo.png" alt="School Logo" class="site-logo me-3">
                @endif
                <div>
                    <h5 class="mb-0 fw-bold">{{ $site->site_name ?? 'Everbright International Academy Inc.' }}</h5>
                    <small class="text-muted">Accounting System - CARE GIVING NC II</small>
                </div>
            </div>

            <!-- Right: Navigation and User -->
            <div class="d-flex align-items-center gap-3">
                @auth('hr')
                    @php $user = Auth::guard('hr')->user(); @endphp
                    <a href="{{ route('accounting.profile.edit') }}" class="d-flex align-items-center text-decoration-none text-dark">
                        @if($user->avatar)
                            <img src="{{ route('avatar.show', ['file' => basename($user->avatar)]) }}?v={{ \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar) ? \Illuminate\Support\Facades\Storage::disk('public')->lastModified($user->avatar) : time() }}" alt="Avatar" class="rounded-circle me-2" style="width:40px;height:40px;object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                            <i class="bi bi-person-circle fs-4 me-2" style="display:none;"></i>
                        @else
                            <i class="bi bi-person-circle fs-4 me-2"></i>
                        @endif
                        <div>
                            <span class="fw-semibold">{{ $user->name ?? 'HR User' }}</span>
                            <small class="d-block text-muted">Accounting Department</small>
                        </div>
                    </a>
                    
                    <div class="vr" style="height: 30px;"></div>
                    <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>

    <div class="container-fluid py-4">
        <!-- CARE GIVING NC II Header -->
        <div class="caregiving-nc2-header mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 fw-bold mb-2">
                        <i class="bi bi-heart-fill me-2"></i>CARE GIVING NC II
                    </h1>
                    <p class="mb-0">Payment tracking for Care Giving NC II students</p>
                    <small><i class="bi bi-info-circle me-1"></i>Payment Structure: Downpayment + 6 Monthly Payments + Misc Fee</small>
                </div>
                <div class="text-end d-flex flex-column align-items-end gap-2">
                    <span class="badge bg-light text-dark fs-6">
                        Total Students: {{ $students->total() }}
                    </span>

                    <x-accounting-actions />
                    
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="glass-card p-4 mb-4">
            <form method="GET" action="{{ route('accounting.caregiving.nc2') }}">
                <div class="row g-3 align-items-end">
                    <!-- Search -->
                    <div class="col-md-4">
                        <label for="search" class="form-label fw-semibold mb-1">Search Students</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control form-control-modern border-start-0" 
                                   id="search" name="search" value="{{ request('search') }}" 
                                   placeholder="Name, VC info, OR #...">
                        </div>
                    </div>

                    <!-- Batch Filter -->
                    <div class="col-md-2">
                        <label for="batch" class="form-label fw-semibold mb-1">Batch</label>
                        <select class="form-select form-control-modern" id="batch" name="batch">
                            <option value="all">All Batches</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch }}" {{ request('batch') == $batch ? 'selected' : '' }}>
                                    {{ preg_replace('/\s*[-–—]\s*.*$/', '', $batch) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Course Filter -->
                    <div class="col-md-2">
                        <label for="course" class="form-label fw-semibold mb-1">Course</label>
                        <select class="form-select form-control-modern" id="course" name="course">
                            <option value="all">All Courses</option>
                            @php
                                $seenCourses = [];
                                $reqNorm = strtoupper(str_replace(['–','—'], '-', trim(preg_replace('/\s+/', ' ', request('course') ?? ''))));
                            @endphp
                            @foreach($courses ?? [] as $course)
                                @php
                                    $norm = strtoupper(str_replace(['–','—'], '-', trim(preg_replace('/\s+/', ' ', $course))));
                                    if(in_array($norm, $seenCourses)) continue;
                                    $seenCourses[] = $norm;
                                @endphp
                                <option value="{{ $course }}" {{ ($reqNorm !== '' && $reqNorm === $norm) || request('course') == $course ? 'selected' : '' }}>
                                    {{ str_replace('CAREGIVING', 'CARE GIVING', $course) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Payment Date Filter -->
                    <div class="col-md-2">
                        <label for="payment_date" class="form-label fw-semibold mb-1">Payment Date</label>
                        <input type="date" 
                               class="form-control form-control-modern" 
                               id="payment_date" 
                               name="payment_date" 
                               value="{{ request('payment_date') }}">
                    </div>

                    <!-- Buttons -->
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-modern flex-fill">
                            <i class="bi bi-funnel me-1"></i> Apply
                        </button>
                        <a href="{{ route('accounting.caregiving.nc2') }}" class="btn btn-outline-secondary flex-fill">
                            <i class="bi bi-x-circle me-1"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Students Table -->
        <div class="glass-card overflow-hidden mb-5">
            <div class="p-4 border-bottom bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0" style="color: var(--primary-color);">
                        <i class="bi bi-table me-2"></i>Student Payments - CARE GIVING NC II
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-pill">{{ $students->total() }} Students</span>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="table-responsive" style="overflow-x: auto;">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th style="border-radius: 12px 0 0 12px; width: 20%; min-width: 200px;">Student Information</th>
                                <th style="width: 10%; min-width: 120px;">Batch & Course</th>
                                <th class="payment-column">Downpayment</th>
                                @for($i = 1; $i <= 6; $i++)
                                    <th class="payment-column">{{ $i }}{{ $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th')) }}</th>
                                @endfor
                                <th style="border-radius: 0 12px 12px 0; width: 8%; min-width: 100px;">Misc Fee</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                @php
                                    $paymentsByType = $student->payments->groupBy('payment_key');
                                    $hasVC = !empty($student->vc_info);
                                @endphp
                                <tr class="student-row {{ $hasVC ? 'vc-detected' : '' }}" 
                                    onclick="viewCaregivingNC2StudentDetails({{ $student->id }})"
                                    style="cursor: pointer;">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px; color: white; font-weight: bold;">
                                                    {{ substr($student->name, 0, 2) }}
                                                </div>
                                            </div>
                                            <div>
                                                <strong class="d-block">{{ $student->name }}</strong>
                                                <div class="text-muted small">
                                                    @if($hasVC)
                                                        <span class="vc-badge">
                                                            <i class="bi bi-person-vcard me-1"></i>{{ $student->vc_info }}
                                                        </span>
                                                    @else
                                                        <i class="bi bi-info-circle me-1"></i>No VC info
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="batch-badge mb-2">
                                            {{ preg_replace('/\s*[-–—]\s*.*$/', '', $student->batch) }}
                                        </div>
                                        <span class="badge bg-secondary">
                                            {{ $student->uploadedFile->course ?? 'CARE GIVING NC II' }}
                                        </span>
                                    </td>
                                    
                                    <!-- Downpayment Column -->
                                    <td class="text-center align-middle payment-column">
                                        @if(isset($paymentsByType['downpayment']))
                                            @foreach($paymentsByType['downpayment'] as $payment)
                                                <div class="d-flex flex-column align-items-center mb-2">
                                                    <div class="payment-amount text-success">
                                                        ₱{{ number_format($payment->amount, 2) }}
                                                    </div>
                                                    @if($payment->or_number)
                                                        <span class="or-badge mt-1">
                                                            {{ $payment->or_number }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        @else
                                            <span class="text-muted fst-italic">No payment</span>
                                        @endif
                                    </td>
                                    
                                    <!-- 1st to 6th Payment Columns -->
                                    @for($i = 1; $i <= 6; $i++)
                                        @php
                                            $suffix = $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th'));
                                            $paymentKey = $i . $suffix;
                                        @endphp
                                        <td class="text-center align-middle payment-column">
                                            @if(isset($paymentsByType[$paymentKey]))
                                                @foreach($paymentsByType[$paymentKey] as $payment)
                                                    <div class="d-flex flex-column align-items-center mb-2">
                                                        <div class="payment-amount text-primary">
                                                            ₱{{ number_format($payment->amount, 2) }}
                                                        </div>
                                                        @if($payment->or_number)
                                                            <span class="or-badge mt-1">
                                                                {{ $payment->or_number }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            @else
                                                <span class="text-muted fst-italic">No payment</span>
                                            @endif
                                        </td>
                                    @endfor
                                    
                                    <!-- Misc Fee Column -->
                                    <td class="text-center align-middle">
                                        @if(isset($paymentsByType['misc_fee']) && $paymentsByType['misc_fee']->count() > 0)
                                            @php $miscTotal = $paymentsByType['misc_fee']->sum('amount'); @endphp
                                            <div class="payment-amount text-warning fw-bold">
                                                ₱{{ number_format($miscTotal, 2) }}
                                            </div>
                                            <small class="text-muted">
                                                ({{ $paymentsByType['misc_fee']->count() }} payment{{ $paymentsByType['misc_fee']->count() > 1 ? 's' : '' }})
                                            </small>
                                        @else
                                            <span class="text-muted fst-italic">No fee</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-5">
                    {{ $students->links('vendor.pagination.custom-modern') }}
                </div>
            </div>
        </div>
    </div>

    <!-- CARE GIVING NC II Student Details Modal -->
    <div class="modal fade" id="caregivingNC2StudentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content border-black">
                <div class="modal-header">
                    <h5 class="modal-title text-white">
                        <i class="bi bi-heart-fill me-2"></i>
                        <span id="caregivingNC2StudentName">Student Details</span>
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button"
                            class="btn btn-sm btn-danger me-2 btn-pdf-download"
                            id="caregivingNC2DownloadPdfBtn"
                            onclick="downloadCaregivingNC2Pdf(this.getAttribute('data-student-id'))"
                            style="display:none;"
                            title="Download CARE GIVING NC II PDF">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF (A4)
                        </button>

                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body p-0">
                    <!-- Content will be loaded here -->
                    <div id="caregivingNC2StudentContent" class="p-4">
                        <!-- Loading -->
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-3 text-muted">Loading student details...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Payment Modal for CARE GIVING NC II -->
    <div class="modal fade" id="caregivingNC2PaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-black">
                <div class="modal-header">
                    <h5 class="modal-title text-white" id="caregivingNC2PaymentTitle">
                        <i class="bi bi-cash-coin me-2"></i>Add Payment
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="caregivingNC2PaymentForm" novalidate>
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="caregivingNC2StudentId">
                        <input type="hidden" id="caregivingNC2PaymentId">
                        <input type="hidden" id="caregivingNC2PaymentTypeKey">
                        <input type="hidden" id="caregivingNC2PaymentTypeLabel">
                        <input type="hidden" id="caregivingNC2MaxPayments">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Payment Type</label>
                            <div class="form-control bg-light" id="caregivingNC2SelectedType">
                                <span class="fw-bold">Downpayment</span>
                                <small class="text-muted d-block">Max: 1 payment</small>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="caregivingNC2Amount" class="form-label fw-semibold">Amount (₱) <span class="text-danger">*</span></label>
                                <input type="number"
                                    class="form-control form-control-modern"
                                    id="caregivingNC2Amount"
                                    step="0.01"
                                    min="0.01"
                                    placeholder="0.00"
                                    required>
                                <div class="invalid-feedback">Please enter a valid amount greater than 0.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="caregivingNC2OrNumber" class="form-label fw-semibold">O.R. Number</label>
                                <input type="text" class="form-control form-control-modern" id="caregivingNC2OrNumber" placeholder="Optional">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="caregivingNC2PaymentDate" class="form-label fw-semibold">
                                Payment Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                class="form-control form-control-modern" 
                                id="caregivingNC2PaymentDate" 
                                required>
                            <div class="invalid-feedback">Please select a payment date.</div>
                        </div>

                        <div class="mb-3">
                            <label for="caregivingNC2Notes" class="form-label fw-semibold">Notes (Optional)</label>
                            <textarea class="form-control form-control-modern" id="caregivingNC2Notes" rows="2" placeholder="e.g., VC payment, installment, etc."></textarea>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <small>For monthly payments, you can add up to <span id="caregivingNC2MaxPaymentsCount">1</span> separate payment(s).</small>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-modern">Save Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<!-- //new -->
 <!-- Custom Payment Modal for CARE GIVING NC II -->
<div class="modal fade" id="caregivingNC2CustomPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-black">
            <div class="modal-header">
                <h5 class="modal-title text-white" id="caregivingNC2CustomPaymentModalTitle">
                    <i class="bi bi-plus-circle me-2"></i>Add Custom Payment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="caregivingNC2CustomPaymentForm" novalidate>
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="caregivingNC2CustomStudentId">
                    <input type="hidden" id="caregivingNC2CustomPaymentId">

                    <div class="mb-3">
                        <label for="caregivingNC2CustomPaymentType" class="form-label fw-semibold">
                            Payment Type <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                            class="form-control form-control-modern" 
                            id="caregivingNC2CustomPaymentType" 
                            placeholder="e.g., Red Cross, Uniform, Books, etc."
                            required>
                        <div class="invalid-feedback">Please enter a payment type.</div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="caregivingNC2CustomPaymentAmount" class="form-label fw-semibold">Amount (₱) <span class="text-danger">*</span></label>
                            <input type="number"
                                class="form-control form-control-modern"
                                id="caregivingNC2CustomPaymentAmount"
                                step="0.01"
                                min="0.01"
                                placeholder="0.00"
                                required>
                            <div class="invalid-feedback">Please enter a valid amount greater than 0.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="caregivingNC2CustomPaymentOrNumber" class="form-label fw-semibold">O.R. Number</label>
                            <input type="text" class="form-control form-control-modern" id="caregivingNC2CustomPaymentOrNumber" placeholder="Optional">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="caregivingNC2CustomPaymentDate" class="form-label fw-semibold">
                            Payment Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                            class="form-control form-control-modern" 
                            id="caregivingNC2CustomPaymentDate" 
                            value="{{ date('Y-m-d') }}"
                            required>
                        <div class="invalid-feedback">Please select a payment date.</div>
                    </div>

                    <div class="mb-3">
                        <label for="caregivingNC2CustomPaymentNotes" class="form-label fw-semibold">Notes (Optional)</label>
                        <textarea class="form-control form-control-modern" id="caregivingNC2CustomPaymentNotes" rows="3" placeholder="Additional details about this payment..."></textarea>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <small>This will add a custom payment record that appears in the Recent Payments list.</small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Custom Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Course Modal (CARE GIVING NC II) -->
<div class="modal fade" id="addCourseModalCaregiving" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-white">Add New Course (CARE GIVING NC II)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">New Course Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-modern" id="new_course_name_caregiving" placeholder="e.g., First Aid" required>
                    <div id="new_course_error_caregiving" class="text-danger small mt-1 d-none"></div>
                </div>

                <div class="alert alert-info small">This course will be connected to <strong>CARE GIVING NC II</strong>.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="saveCourseBtnCaregiving" class="btn btn-modern">
                    <i class="bi bi-plus-circle me-1"></i>Save Course
                </button>
            </div>
        </div>
    </div>
</div>
<!-- modal  -->
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-danger shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold" id="deleteConfirmModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Confirm Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p class="fs-5 mb-3">Are you sure you want to <strong>DELETE</strong> this payment?</p>
                <p class="text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger px-4" id="confirmDeleteBtn">
                    <i class="bi bi-trash3 me-1"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div> 
<script>
    // Save new course connected to CARE GIVING NC II
    document.getElementById('saveCourseBtnCaregiving')?.addEventListener('click', function () {
        var nameEl = document.getElementById('new_course_name_caregiving');
        var name = nameEl.value.trim();
        var errorEl = document.getElementById('new_course_error_caregiving');
        errorEl.classList.add('d-none'); errorEl.textContent = '';

        if (!name) {
            errorEl.textContent = 'Course name is required.';
            errorEl.classList.remove('d-none');
            return;
        }

        var token = document.querySelector('meta[name="csrf-token"]').content;

        var btn = document.getElementById('saveCourseBtnCaregiving');
        var originalBtnHtml = btn ? btn.innerHTML : null;
        if (btn) { btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...'; btn.disabled = true; }

        fetch("{{ route('accounting.courses.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ name: name, parent_course: 'CARE GIVING NC II' })
        })
        .then(function (response) {
            if (!response.ok) return response.json().then(function (err) { throw err; });
            return response.json();
        })
        .then(function (data) {
            // Add to all course dropdowns to make it selectable when uploading and adding students
            document.querySelectorAll('select[name="course[]"]').forEach(function (select) {
                if (![...select.options].some(function (opt) { return opt.value === data.course.name; })) {
                    select.add(new Option(data.course.name, data.course.name));
                }
            });

            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('addCourseModalCaregiving'));
            if (modal) modal.hide();

            // Show toast (re-uses showToast defined on this page)
            if (typeof showToast === 'function') {
                showToast('Success', '"' + data.course.name + '" added and connected to "CARE GIVING NC II"', 'success');
            } else {
                const t = document.createElement('div');
                t.className = 'alert alert-success position-fixed';
                t.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                t.innerHTML = '<strong>Success!</strong> "' + data.course.name + '" added and connected to "CARE GIVING NC II".';
                document.body.appendChild(t);
                setTimeout(function(){ t.remove(); }, 4000);
            }
        })
        .catch(function (err) {
            console.error('Course add error:', err);
            let message = 'Failed to add course. Please try again.';
            if (err && err.errors && err.errors.name && err.errors.name[0]) {
                message = err.errors.name[0];
            } else if (err && err.message) {
                message = err.message;
            }
            errorEl.textContent = message;
            errorEl.classList.remove('d-none');
        })
        .finally(function() {
            if (btn) { btn.innerHTML = originalBtnHtml; btn.disabled = false; }
        });
    });
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentCaregivingNC2StudentId = null;
        const caregivingNC2StudentModal = document.getElementById('caregivingNC2StudentModal');
        if (caregivingNC2StudentModal) {
            caregivingNC2StudentModal.addEventListener('hidden.bs.modal', () => {
                if (sessionStorage.getItem('reloadAfterModalClose') === 'true') {
                    sessionStorage.removeItem('reloadAfterModalClose');
                    location.reload();
                }
            });
        }
        // View CARE GIVING NC II Student Details
        function viewCaregivingNC2StudentDetails(studentId) {
            currentCaregivingNC2StudentId = studentId;//news
            document.getElementById('caregivingNC2StudentName').textContent = 'Loading...';

            const modalPdfBtn = document.getElementById('caregivingNC2DownloadPdfBtn');
            if (modalPdfBtn) {
                modalPdfBtn.style.display = 'none';
                modalPdfBtn.removeAttribute('data-student-id');
            }

            const modal = new bootstrap.Modal(document.getElementById('caregivingNC2StudentModal'));
            modal.show();

            fetch(`/accounting/student/${studentId}/caregiving-nc2-details`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('caregivingNC2StudentName').textContent = data.student.name;
                        document.getElementById('caregivingNC2StudentContent').innerHTML = data.html;

                        if (modalPdfBtn) {
                            modalPdfBtn.setAttribute('data-student-id', studentId);
                            modalPdfBtn.style.display = 'inline-block';
                        }
                    } else {
                        document.getElementById('caregivingNC2StudentContent').innerHTML =
                            '<div class="alert alert-danger">Error loading details</div>';
                        if (modalPdfBtn) modalPdfBtn.style.display = 'none';
                    }
                })
                .catch(() => {
                    document.getElementById('caregivingNC2StudentContent').innerHTML =
                        '<div class="alert alert-danger">Failed to load student details</div>';
                    if (modalPdfBtn) modalPdfBtn.style.display = 'none';
                });
        }

        // Download / Generate CARE GIVING NC II PDF
        function downloadCaregivingNC2Pdf(studentId) {
            if (!studentId) return showToast('Error', 'No student selected', 'danger');

            const btn = document.getElementById('caregivingNC2DownloadPdfBtn');
            const original = btn ? btn.innerHTML : null;
            if (btn) { btn.innerHTML = 'Generating...'; btn.disabled = true; }

            fetch(`/accounting/student/${studentId}/caregiving-nc2-pdf`)
                .then(res => res.ok ? res.blob() : Promise.reject())
                .then(blob => {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `caregiving-nc2-student-${studentId}.pdf`;
                    a.click();
                    URL.revokeObjectURL(url);
                    showToast('Success', 'PDF downloaded!', 'success');
                })
                .catch(() => showToast('Error', 'Failed to generate PDF', 'danger'))
                .finally(() => {
                    if (btn) { btn.innerHTML = original; btn.disabled = false; }
                });
        }

        // Open CARE GIVING NC II Payment Modal
        function openCaregivingNC2PaymentModal(studentId, paymentKey, paymentLabel, maxPayments, paymentId = null) {
            const isEdit = paymentId !== null;
            document.getElementById('caregivingNC2PaymentTitle').innerHTML = 
                `<i class="bi bi-cash-coin me-2"></i>${isEdit ? 'Edit' : 'Add'} Payment`;
            
            document.getElementById('caregivingNC2StudentId').value = studentId;
            document.getElementById('caregivingNC2PaymentId').value = paymentId || '';
            document.getElementById('caregivingNC2PaymentTypeKey').value = paymentKey;
            document.getElementById('caregivingNC2PaymentTypeLabel').value = paymentLabel;
            document.getElementById('caregivingNC2MaxPayments').value = maxPayments;
            
            // Update display
            document.getElementById('caregivingNC2SelectedType').innerHTML = `
                <span class="fw-bold">${paymentLabel}</span>
                <small class="text-muted d-block">Max: ${maxPayments} payment${maxPayments > 1 ? 's' : ''}</small>
            `;
            document.getElementById('caregivingNC2MaxPaymentsCount').textContent = maxPayments;
            
            // Clear form
            document.getElementById('caregivingNC2Amount').value = '';
            document.getElementById('caregivingNC2OrNumber').value = '';
            document.getElementById('caregivingNC2PaymentDate').value = '';
            document.getElementById('caregivingNC2Notes').value = '';
            
            // If editing, load payment data
            if (isEdit) {
                fetch(`/accounting/student/${studentId}/payment/${paymentId}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const p = data.payment;
                            document.getElementById('caregivingNC2Amount').value = p.amount || '';
                            document.getElementById('caregivingNC2OrNumber').value = p.or_number || '';
                            document.getElementById('caregivingNC2PaymentDate').value = p.payment_date || '';
                            document.getElementById('caregivingNC2Notes').value = p.notes || '';
                        }
                    });
            }
            
            new bootstrap.Modal(document.getElementById('caregivingNC2PaymentModal')).show();
        }
//ss
        // Save CARE GIVING NC II Payment
        document.getElementById('caregivingNC2PaymentForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Reset validation
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            
            // Validate
            let hasError = false;
            const amountInput = document.getElementById('caregivingNC2Amount');
            const dateInput = document.getElementById('caregivingNC2PaymentDate');
            
            if (!amountInput.value || parseFloat(amountInput.value) <= 0) {
                amountInput.classList.add('is-invalid');
                hasError = true;
            }
            
            if (!dateInput.value) {
                dateInput.classList.add('is-invalid');
                hasError = true;
            }
            
            if (hasError) {
                showToast('Validation Error', 'Please fill in all required fields', 'danger');
                return;
            }
            
            // Prepare data
            const studentId = document.getElementById('caregivingNC2StudentId').value;
            const paymentId = document.getElementById('caregivingNC2PaymentId').value;
            const isNew = !paymentId;
            
            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            formData.append('payment_type', document.getElementById('caregivingNC2PaymentTypeKey').value);
            formData.append('payment_label', document.getElementById('caregivingNC2PaymentTypeLabel').value);
            formData.append('amount', document.getElementById('caregivingNC2Amount').value);
            formData.append('or_number', document.getElementById('caregivingNC2OrNumber').value || '');
            formData.append('payment_date', document.getElementById('caregivingNC2PaymentDate').value || '');
            formData.append('notes', document.getElementById('caregivingNC2Notes').value || '');
            formData.append('is_caregiving_nc2', 'true');
            
            if (!isNew) formData.append('payment_id', paymentId);
            
            const btn = this.querySelector('button[type="submit"]');
            const original = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';
            btn.disabled = true;
            
            const url = isNew 
                ? `/accounting/student/${studentId}/payment` 
                : `/accounting/student/${studentId}/payment/update`;
            
            fetch(url, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(res => res.ok ? res.json() : Promise.reject(res))
            //added
            .then(data => {
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('caregivingNC2PaymentModal')).hide();
                    showToast('Success', data.message || 'Payment saved!', 'success');
                    
                    if (document.getElementById('caregivingNC2StudentModal').classList.contains('show')) {
                        sessionStorage.setItem('reloadAfterModalClose', 'true');
                        setTimeout(() => viewCaregivingNC2StudentDetails(studentId), 300);
                    } else {
                        location.reload();
                    }
                } else {
                    showToast('Error', data.message || 'Failed to save', 'danger');
                }
            })
            .catch(() => showToast('Error', 'Failed to save payment', 'danger'))
            .finally(() => {
                btn.innerHTML = original;
                btn.disabled = false;
            });
        });

        // Toast notification
        function showToast(title, message, type = 'success') {
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'position-fixed bottom-0 end-0 p-3';
                container.style.zIndex = '9999';
                document.body.appendChild(container);
            }

            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type} border-0`;
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <strong>${title}:</strong> ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;

            container.appendChild(toast);
            const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
            bsToast.show();
            toast.addEventListener('hidden.bs.toast', () => toast.remove());
        }

        // Open Custom Payment Modal
function openCaregivingNC2CustomPaymentModal(studentId) {
    document.getElementById('caregivingNC2CustomPaymentModalTitle').innerHTML = 
        '<i class="bi bi-plus-circle me-2"></i>Add Custom Payment';
    
    document.getElementById('caregivingNC2CustomStudentId').value = studentId;
    document.getElementById('caregivingNC2CustomPaymentId').value = '';
    
    // Clear form
    document.getElementById('caregivingNC2CustomPaymentType').value = '';
    document.getElementById('caregivingNC2CustomPaymentAmount').value = '';
    document.getElementById('caregivingNC2CustomPaymentOrNumber').value = '';
    document.getElementById('caregivingNC2CustomPaymentDate').value = '{{ date("Y-m-d") }}';
    document.getElementById('caregivingNC2CustomPaymentNotes').value = '';
    
    // Reset validation
    document.querySelectorAll('#caregivingNC2CustomPaymentForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    
    new bootstrap.Modal(document.getElementById('caregivingNC2CustomPaymentModal')).show();
}

// Edit Custom Payment
function editCaregivingNC2CustomPayment(paymentId) {
    document.getElementById('caregivingNC2CustomPaymentModalTitle').innerHTML = 
        '<i class="bi bi-pencil me-2"></i>Edit Custom Payment';
    
    // Fetch payment details
    fetch(`/accounting/student/payment/${paymentId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.payment) {
                const p = data.payment;
                document.getElementById('caregivingNC2CustomStudentId').value = p.student_id;
                document.getElementById('caregivingNC2CustomPaymentId').value = p.id;
                document.getElementById('caregivingNC2CustomPaymentType').value = p.payment_type || '';
                document.getElementById('caregivingNC2CustomPaymentAmount').value = p.amount || '';
                document.getElementById('caregivingNC2CustomPaymentOrNumber').value = p.or_number || '';
                document.getElementById('caregivingNC2CustomPaymentDate').value = p.payment_date || '{{ date("Y-m-d") }}';
                document.getElementById('caregivingNC2CustomPaymentNotes').value = p.notes || '';
                
                new bootstrap.Modal(document.getElementById('caregivingNC2CustomPaymentModal')).show();
            } else {
                showToast('Error', 'Failed to load payment details', 'danger');
            }
        })
        .catch(() => showToast('Error', 'Failed to load payment details', 'danger'));
}
//ss
// Save Custom Payment
document.getElementById('caregivingNC2CustomPaymentForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Reset validation
    document.querySelectorAll('#caregivingNC2CustomPaymentForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    
    // Validate
    let hasError = false;
    const typeInput = document.getElementById('caregivingNC2CustomPaymentType');
    const amountInput = document.getElementById('caregivingNC2CustomPaymentAmount');
    const dateInput = document.getElementById('caregivingNC2CustomPaymentDate');
    
    if (!typeInput.value.trim()) {
        typeInput.classList.add('is-invalid');
        hasError = true;
    }
    
    if (!amountInput.value || parseFloat(amountInput.value) <= 0) {
        amountInput.classList.add('is-invalid');
        hasError = true;
    }
    
    if (!dateInput.value) {
        dateInput.classList.add('is-invalid');
        hasError = true;
    }
    
    if (hasError) {
        showToast('Validation Error', 'Please fill in all required fields', 'danger');
        return;
    }
    
    // Prepare data
    const studentId = document.getElementById('caregivingNC2CustomStudentId').value;
    const paymentId = document.getElementById('caregivingNC2CustomPaymentId').value;
    const isNew = !paymentId;
    
    const formData = new FormData();
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    formData.append('payment_type', document.getElementById('caregivingNC2CustomPaymentType').value);
    formData.append('amount', document.getElementById('caregivingNC2CustomPaymentAmount').value);
    formData.append('or_number', document.getElementById('caregivingNC2CustomPaymentOrNumber').value || '');
    formData.append('payment_date', document.getElementById('caregivingNC2CustomPaymentDate').value || '');
    formData.append('notes', document.getElementById('caregivingNC2CustomPaymentNotes').value || '');
    formData.append('is_custom', 'true');
    formData.append('is_caregiving_nc2', 'true');
    
    if (!isNew) formData.append('payment_id', paymentId);
    
    const btn = this.querySelector('button[type="submit"]');
    const original = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';
    btn.disabled = true;
    
    const url = isNew 
        ? `/accounting/student/${studentId}/payment/custom` 
        : `/accounting/student/${studentId}/payment/update`;
    
    fetch(url, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(res => res.ok ? res.json() : Promise.reject(res))
    //added
    .then(data => {
    if (data.success) {
        bootstrap.Modal.getInstance(document.getElementById('caregivingNC2CustomPaymentModal')).hide();
        showToast('Success', data.message || 'Custom payment saved!', 'success');
        
        if (document.getElementById('caregivingNC2StudentModal').classList.contains('show')) {
            sessionStorage.setItem('reloadAfterModalClose', 'true');
            setTimeout(() => viewCaregivingNC2StudentDetails(studentId), 300);
        } else {
            location.reload();
        }
    } else {
        showToast('Error', data.message || 'Failed to save custom payment', 'danger');
    }
    })
    .catch(() => showToast('Error', 'Failed to save custom payment', 'danger'))
    .finally(() => {
        btn.innerHTML = original;
        btn.disabled = false;
    });
});

//for delete
// Global to store which payment to delete
let paymentIdToDelete = null;

function confirmDeletePayment(paymentId) {
    paymentIdToDelete = paymentId;

    // Show confirmation modal
    const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    modal.show();
}

// Handle actual delete when user confirms
document.getElementById('confirmDeleteBtn')?.addEventListener('click', function() {
    if (!paymentIdToDelete) return;

    const studentId = currentCaregivingNC2StudentId;

    if (!studentId) {
        showToast('Error', 'Cannot find student ID. Please reopen the modal.', 'danger');
        return;
    }

    // Close confirmation modal
    bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal')).hide();

    const url = `/accounting/student/${studentId}/payment/${paymentIdToDelete}`;

    // Show loading
    const content = document.getElementById('caregivingNC2StudentContent');
    if (content) {
        content.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-3 text-muted">Deleting payment...</p>
            </div>
        `;
    }

    fetch(url, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
    })
    .then(response => {
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        return response.json();
    })
    .then(data => {
        if (data.success) {
            sessionStorage.setItem('reloadAfterModalClose', 'true');
            setTimeout(() => viewCaregivingNC2StudentDetails(studentId), 300);
            showToast('Success', 'Payment deleted successfully!', 'success');
        } else {
            showToast('Error', data.message || 'Failed to delete payment', 'danger');
        }
    })
    .catch(error => {
        console.error('Delete error:', error);
        showToast('Error', 'Failed to delete payment: ' + error.message, 'danger');
    })
    .finally(() => {
        paymentIdToDelete = null;
    });
});
    </script>
</body>
</html>