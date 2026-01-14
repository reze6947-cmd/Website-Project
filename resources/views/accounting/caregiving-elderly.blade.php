<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAREGIVING NC II - ELDERLY Dashboard</title>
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
        .caregiving-header {
            background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .payment-limit-badge {
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 10px;
            background: #6c757d;
            color: white;
        }
        .month-payment-box {
            border-left: 4px solid #28a745;
            background: #f8fff9;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 6px;
            cursor: pointer;
            position: relative;
        }
        .month-payment-box:hover {
            background: #e8f7ec;
            transform: translateY(-2px);
            transition: all 0.2s;
        }
        .payment-count-indicator {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ffc107;
            color: #000;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .vc-detected {
            border-left: 4px solid #ffc107 !important;
            background: #fff8e1 !important;
        }
        .vc-badge {
            background: #ffc107;
            color: #000;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 10px;
        }
        .misc-card {
            border: 2px solid #ffc107;
        }
    </style>
</head>
<body>
    
    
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
                    <small class="text-muted">Accounting System - CAREGIVING NC II - ELDERLY</small>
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
        <!-- Caregiving Header -->
        <div class="caregiving-header mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 fw-bold mb-2">
                        <i class="bi bi-heart-pulse me-2"></i>CAREGIVING NC II - ELDERLY
                    </h1>
                    <p class="mb-0">Specialized payment tracking for elderly caregiving students</p>
                    <small><i class="bi bi-info-circle me-1"></i>Payment Structure: Downpayment + 3 Monthly Installments + Misc Fee</small>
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
    <form method="GET" action="{{ route('accounting.caregiving.elderly') }}">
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
                <a href="{{ route('accounting.caregiving.elderly') }}" class="btn btn-outline-secondary flex-fill">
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
                        <i class="bi bi-table me-2"></i>Student Payments - CAREGIVING NC II - ELDERLY
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-pill">{{ $students->total() }} Students</span>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th style="border-radius: 12px 0 0 12px; width: 25%;">Student Information</th>
                                <th style="width: 15%;">Batch & Course</th>
                                <th style="width: 12%;">Downpayment</th>
                                <th style="width: 12%;">1st Month</th>
                                <th style="width: 12%;">2nd Month</th>
                                <th style="width: 12%;">3rd Month</th>
                                <th style="border-radius: 0 12px 12px 0; width: 12%;">Misc Fee</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                @php
                                    $paymentsByType = $student->payments->groupBy('payment_key');
                                    
                                    // Check if student has VC info
                                    $hasVC = !empty($student->vc_info);
                                @endphp
                                <tr class="student-row {{ $hasVC ? 'vc-detected' : '' }}" 
                                    onclick="window.parent.viewCaregivingStudentDetails({{ $student->id }})"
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
                                            {{ $student->uploadedFile->course ?? 'CAREGIVING NC II - ELDERLY' }}
                                        </span>
                                    </td>
                                    
                                    <!-- Downpayment Column -->
                                    <td class="text-center align-middle">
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
                                    
                                    <!-- 1st Month Column -->
                                    <td class="text-center align-middle">
                                        @if(isset($paymentsByType['1st_month']))
                                            @php $total = $paymentsByType['1st_month']->sum('amount'); @endphp
                                            <div class="payment-amount text-primary">
                                                ₱{{ number_format($total, 2) }}
                                            </div>
                                            <small class="text-muted">({{ $paymentsByType['1st_month']->count() }} payments)</small>
                                        @else
                                            <span class="text-muted fst-italic">No payment</span>
                                        @endif
                                    </td>
                                    
                                    <!-- 2nd Month Column -->
                                    <td class="text-center align-middle">
                                        @if(isset($paymentsByType['2nd_month']))
                                            @php $total = $paymentsByType['2nd_month']->sum('amount'); @endphp
                                            <div class="payment-amount text-primary">
                                                ₱{{ number_format($total, 2) }}
                                            </div>
                                            <small class="text-muted">({{ $paymentsByType['2nd_month']->count() }} payments)</small>
                                        @else
                                            <span class="text-muted fst-italic">No payment</span>
                                        @endif
                                    </td>
                                    
                                    <!-- 3rd Month Column -->
                                    <td class="text-center align-middle">
                                        @if(isset($paymentsByType['3rd_month']))
                                            @php $total = $paymentsByType['3rd_month']->sum('amount'); @endphp
                                            <div class="payment-amount text-primary">
                                                ₱{{ number_format($total, 2) }}
                                            </div>
                                            <small class="text-muted">({{ $paymentsByType['3rd_month']->count() }} payments)</small>
                                        @else
                                            <span class="text-muted fst-italic">No payment</span>
                                        @endif
                                    </td>
                                    
                                    <!-- Misc Fee Column - Show only TOTAL -->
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

    <!-- Caregiving Student Details Modal -->
    <div class="modal fade" id="caregivingStudentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content border-black">
                <div class="modal-header">
                    <h5 class="modal-title text-white">
                        <i class="bi bi-person-heart me-2"></i>
                        <span id="caregivingStudentName">Student Details</span>
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button"
                            class="btn btn-sm btn-danger me-2 btn-pdf-download"
                            id="caregivingDownloadPdfBtn"
                            onclick="downloadCaregivingPdf(this.getAttribute('data-student-id'))"
                            style="display:none;"
                            title="Download Caregiving PDF">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF (A4)
                        </button>

                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body p-0">
                    <!-- Content will be loaded here -->
                    <div id="caregivingStudentContent" class="p-4">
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

    <!-- Add Payment Modal for Caregiving -->
    <div class="modal fade" id="caregivingPaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-black">
                <div class="modal-header">
                    <h5 class="modal-title text-white" id="caregivingPaymentTitle">
                        <i class="bi bi-cash-coin me-2"></i>Add Payment
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="caregivingPaymentForm" novalidate>
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="caregivingStudentId">
                        <input type="hidden" id="caregivingPaymentId">
                        <input type="hidden" id="caregivingPaymentTypeKey">
                        <input type="hidden" id="caregivingPaymentTypeLabel">
                        <input type="hidden" id="caregivingMaxPayments">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Payment Type</label>
                            <div class="form-control bg-light" id="caregivingSelectedType">
                                <span class="fw-bold">Downpayment</span>
                                <small class="text-muted d-block">Max: 1 payment</small>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="caregivingAmount" class="form-label fw-semibold">Amount (₱) <span class="text-danger">*</span></label>
                                <input type="number"
                                    class="form-control form-control-modern"
                                    id="caregivingAmount"
                                    step="0.01"
                                    min="0.01"
                                    placeholder="0.00"
                                    required>
                                <div class="invalid-feedback">Please enter a valid amount greater than 0.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="caregivingOrNumber" class="form-label fw-semibold">O.R. Number</label>
                                <input type="text" class="form-control form-control-modern" id="caregivingOrNumber" placeholder="Optional">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="caregivingPaymentDate" class="form-label fw-semibold">
                                Payment Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                class="form-control form-control-modern" 
                                id="caregivingPaymentDate" 
                                required>
                            <div class="invalid-feedback">Please select a payment date.</div>
                        </div>

                        <div class="mb-3">
                            <label for="caregivingNotes" class="form-label fw-semibold">Notes (Optional)</label>
                            <textarea class="form-control form-control-modern" id="caregivingNotes" rows="2" placeholder="e.g., VC payment, installment, etc."></textarea>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <small>For monthly payments (1st/2nd/3rd Month), you can add up to <span id="maxPaymentsCount">4</span> separate payments.</small>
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
 <!-- Add Custom Payment Modal for Caregiving Elderly -->
<div class="modal fade" id="caregivingCustomPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-black">
            <div class="modal-header">
                <h5 class="modal-title text-white" id="caregivingCustomPaymentModalTitle">
                    <i class="bi bi-plus-circle me-2"></i>Add Custom Payment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="caregivingCustomPaymentForm" novalidate>
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="caregivingCustomStudentId">
                    <input type="hidden" id="caregivingCustomPaymentId">

                    <div class="mb-3">
                        <label for="caregivingCustomPaymentType" class="form-label fw-semibold">
                            Payment Type <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                            class="form-control form-control-modern" 
                            id="caregivingCustomPaymentType" 
                            placeholder="e.g., Red Cross, Uniform, Books, etc."
                            required>
                        <div class="invalid-feedback">Please enter a payment type.</div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="caregivingCustomPaymentAmount" class="form-label fw-semibold">Amount (₱) <span class="text-danger">*</span></label>
                            <input type="number"
                                class="form-control form-control-modern"
                                id="caregivingCustomPaymentAmount"
                                step="0.01"
                                min="0.01"
                                placeholder="0.00"
                                required>
                            <div class="invalid-feedback">Please enter a valid amount greater than 0.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="caregivingCustomPaymentOrNumber" class="form-label fw-semibold">O.R. Number</label>
                            <input type="text" class="form-control form-control-modern" id="caregivingCustomPaymentOrNumber" placeholder="Optional">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="caregivingCustomPaymentDate" class="form-label fw-semibold">
                            Payment Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                            class="form-control form-control-modern" 
                            id="caregivingCustomPaymentDate" 
                            value="{{ date('Y-m-d') }}"
                            required>
                        <div class="invalid-feedback">Please select a payment date.</div>
                    </div>

                    <div class="mb-3">
                        <label for="caregivingCustomPaymentNotes" class="form-label fw-semibold">Notes (Optional)</label>
                        <textarea class="form-control form-control-modern" id="caregivingCustomPaymentNotes" rows="3" placeholder="Additional details about this payment..."></textarea>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentCaregivingStudentId = null;
        const caregivingStudentModal = document.getElementById('caregivingStudentModal');
        if (caregivingStudentModal) {
            caregivingStudentModal.addEventListener('hidden.bs.modal', () => {
                if (sessionStorage.getItem('reloadAfterModalClose') === 'true') {
                    sessionStorage.removeItem('reloadAfterModalClose');
                    location.reload();
                }
            });
        }
        // View Caregiving Student Details
        function viewCaregivingStudentDetails(studentId) {
            currentCaregivingStudentId = studentId;
            document.getElementById('caregivingStudentName').textContent = 'Loading...';

            // Hide PDF button while loading
            const modalPdfBtn = document.getElementById('caregivingDownloadPdfBtn');
            if (modalPdfBtn) {
                modalPdfBtn.style.display = 'none';
                modalPdfBtn.removeAttribute('data-student-id');
            }

            const modal = new bootstrap.Modal(document.getElementById('caregivingStudentModal'));
            modal.show();

            fetch(`/accounting/student/${studentId}/caregiving-details`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('caregivingStudentName').textContent = data.student.name;
                        document.getElementById('caregivingStudentContent').innerHTML = data.html;

                        // Show and set PDF button
                        if (modalPdfBtn) {
                            modalPdfBtn.setAttribute('data-student-id', studentId);
                            modalPdfBtn.style.display = 'inline-block';
                        }
                    } else {
                        document.getElementById('caregivingStudentContent').innerHTML =
                            '<div class="alert alert-danger">Error loading details</div>';
                        if (modalPdfBtn) modalPdfBtn.style.display = 'none';
                    }
                })
                .catch(() => {
                    document.getElementById('caregivingStudentContent').innerHTML =
                        '<div class="alert alert-danger">Failed to load student details</div>';
                    if (modalPdfBtn) modalPdfBtn.style.display = 'none';
                });
        }

        // Download / Generate caregiving PDF
        function downloadCaregivingPdf(studentId) {
            if (!studentId) return showToast('Error', 'No student selected', 'danger');

            const btn = document.getElementById('caregivingDownloadPdfBtn');
            const original = btn ? btn.innerHTML : null;
            if (btn) { btn.innerHTML = 'Generating...'; btn.disabled = true; }

            fetch(`/accounting/student/${studentId}/caregiving-pdf`)
                .then(res => res.ok ? res.blob() : Promise.reject())
                .then(blob => {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `caregiving-student-${studentId}.pdf`;
                    a.click();
                    URL.revokeObjectURL(url);
                    showToast('Success', 'PDF downloaded!', 'success');
                })
                .catch(() => showToast('Error', 'Failed to generate PDF', 'danger'))
                .finally(() => {
                    if (btn) { btn.innerHTML = original; btn.disabled = false; }
                });
        }

        // Open Caregiving Payment Modal
        function openCaregivingPaymentModal(studentId, paymentKey, paymentLabel, maxPayments, paymentId = null) {
            const isEdit = paymentId !== null;
            document.getElementById('caregivingPaymentTitle').innerHTML = 
                `<i class="bi bi-cash-coin me-2"></i>${isEdit ? 'Edit' : 'Add'} Payment`;
            
            document.getElementById('caregivingStudentId').value = studentId;
            document.getElementById('caregivingPaymentId').value = paymentId || '';
            document.getElementById('caregivingPaymentTypeKey').value = paymentKey;
            document.getElementById('caregivingPaymentTypeLabel').value = paymentLabel;
            document.getElementById('caregivingMaxPayments').value = maxPayments;
            
            // Update display
            document.getElementById('caregivingSelectedType').innerHTML = `
                <span class="fw-bold">${paymentLabel}</span>
                <small class="text-muted d-block">Max: ${maxPayments} payment${maxPayments > 1 ? 's' : ''}</small>
            `;
            document.getElementById('maxPaymentsCount').textContent = maxPayments;
            
            // Clear form
            document.getElementById('caregivingAmount').value = '';
            document.getElementById('caregivingOrNumber').value = '';
            document.getElementById('caregivingPaymentDate').value = '';
            document.getElementById('caregivingNotes').value = '';
            
            // If editing, load payment data
            if (isEdit) {
                fetch(`/accounting/student/${studentId}/payment/${paymentId}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const p = data.payment;
                            document.getElementById('caregivingAmount').value = p.amount || '';
                            document.getElementById('caregivingOrNumber').value = p.or_number || '';
                            document.getElementById('caregivingPaymentDate').value = p.payment_date || '';
                            document.getElementById('caregivingNotes').value = p.notes || '';
                        }
                    });
            }
            
            new bootstrap.Modal(document.getElementById('caregivingPaymentModal')).show();
        }

        // Save Caregiving Payment
        document.getElementById('caregivingPaymentForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Reset validation
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            
            // Validate
            let hasError = false;
            const amountInput = document.getElementById('caregivingAmount');
            const dateInput = document.getElementById('caregivingPaymentDate');
            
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
            const studentId = document.getElementById('caregivingStudentId').value;
            const paymentId = document.getElementById('caregivingPaymentId').value;
            const isNew = !paymentId;
            
            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            formData.append('payment_type', document.getElementById('caregivingPaymentTypeKey').value);
            formData.append('payment_label', document.getElementById('caregivingPaymentTypeLabel').value);
            formData.append('amount', document.getElementById('caregivingAmount').value);
            formData.append('or_number', document.getElementById('caregivingOrNumber').value || '');
            formData.append('payment_date', document.getElementById('caregivingPaymentDate').value || '');
            formData.append('notes', document.getElementById('caregivingNotes').value || '');
            formData.append('is_caregiving', 'true');
            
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
            //aded
            .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('caregivingPaymentModal')).hide();
                showToast('Success', data.message || 'Payment saved!', 'success');
                
                if (document.getElementById('caregivingStudentModal').classList.contains('show')) {
                    sessionStorage.setItem('reloadAfterModalClose', 'true');
                    setTimeout(() => viewCaregivingStudentDetails(studentId), 300);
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

        // Make functions available to iframe
        window.parent.viewCaregivingStudentDetails = viewCaregivingStudentDetails;
        window.parent.openCaregivingPaymentModal = openCaregivingPaymentModal;

        //new
        // Open Custom Payment Modal for Caregiving Elderly
function openCaregivingCustomPaymentModal(studentId) {
    document.getElementById('caregivingCustomPaymentModalTitle').innerHTML = 
        '<i class="bi bi-plus-circle me-2"></i>Add Custom Payment';
    
    document.getElementById('caregivingCustomStudentId').value = studentId;
    document.getElementById('caregivingCustomPaymentId').value = '';
    
    // Clear form
    document.getElementById('caregivingCustomPaymentType').value = '';
    document.getElementById('caregivingCustomPaymentAmount').value = '';
    document.getElementById('caregivingCustomPaymentOrNumber').value = '';
    document.getElementById('caregivingCustomPaymentDate').value = '{{ date("Y-m-d") }}';
    document.getElementById('caregivingCustomPaymentNotes').value = '';
    
    // Reset validation
    document.querySelectorAll('#caregivingCustomPaymentForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    
    new bootstrap.Modal(document.getElementById('caregivingCustomPaymentModal')).show();
}

// Edit Custom Payment for Caregiving Elderly
function editCaregivingCustomPayment(paymentId) {
    document.getElementById('caregivingCustomPaymentModalTitle').innerHTML = 
        '<i class="bi bi-pencil me-2"></i>Edit Custom Payment';
    
    // Fetch payment details
    fetch(`/accounting/student/payment/${paymentId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.payment) {
                const p = data.payment;
                document.getElementById('caregivingCustomStudentId').value = p.student_id;
                document.getElementById('caregivingCustomPaymentId').value = p.id;
                document.getElementById('caregivingCustomPaymentType').value = p.payment_type || '';
                document.getElementById('caregivingCustomPaymentAmount').value = p.amount || '';
                document.getElementById('caregivingCustomPaymentOrNumber').value = p.or_number || '';
                document.getElementById('caregivingCustomPaymentDate').value = p.payment_date || '{{ date("Y-m-d") }}';
                document.getElementById('caregivingCustomPaymentNotes').value = p.notes || '';
                
                new bootstrap.Modal(document.getElementById('caregivingCustomPaymentModal')).show();
            } else {
                showToast('Error', 'Failed to load payment details', 'danger');
            }
        })
        .catch(() => showToast('Error', 'Failed to load payment details', 'danger'));
}

// Save Custom Payment for Caregiving Elderly
document.getElementById('caregivingCustomPaymentForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Reset validation
    document.querySelectorAll('#caregivingCustomPaymentForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    
    // Validate
    let hasError = false;
    const typeInput = document.getElementById('caregivingCustomPaymentType');
    const amountInput = document.getElementById('caregivingCustomPaymentAmount');
    const dateInput = document.getElementById('caregivingCustomPaymentDate');
    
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
    const studentId = document.getElementById('caregivingCustomStudentId').value;
    const paymentId = document.getElementById('caregivingCustomPaymentId').value;
    const isNew = !paymentId;
    
    const formData = new FormData();
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    formData.append('payment_type', document.getElementById('caregivingCustomPaymentType').value);
    formData.append('amount', document.getElementById('caregivingCustomPaymentAmount').value);
    formData.append('or_number', document.getElementById('caregivingCustomPaymentOrNumber').value || '');
    formData.append('payment_date', document.getElementById('caregivingCustomPaymentDate').value || '');
    formData.append('notes', document.getElementById('caregivingCustomPaymentNotes').value || '');
    formData.append('is_custom', 'true');
    formData.append('is_caregiving', 'true');
    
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
        bootstrap.Modal.getInstance(document.getElementById('caregivingCustomPaymentModal')).hide();
        showToast('Success', data.message || 'Custom payment saved!', 'success');
        
        if (document.getElementById('caregivingStudentModal').classList.contains('show')) {
            sessionStorage.setItem('reloadAfterModalClose', 'true');
            setTimeout(() => viewCaregivingStudentDetails(studentId), 300);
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

// Make function available globally
window.parent.openCaregivingCustomPaymentModal = openCaregivingCustomPaymentModal;
window.parent.editCaregivingCustomPayment = editCaregivingCustomPayment;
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

    const studentId = currentCaregivingStudentId;

    if (!studentId) {
        showToast('Error', 'Cannot find student ID. Please reopen the modal.', 'danger');
        return;
    }

    // Close confirmation modal
    bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal')).hide();

    const url = `/accounting/student/${studentId}/payment/${paymentIdToDelete}`;

    // Show loading
    const content = document.getElementById('caregivingStudentContent');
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
            setTimeout(() => viewCaregivingStudentDetails(studentId), 300);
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

    
    <script src="{{ asset('js/idle-logout.js') }}"></script>
</body>
</html>