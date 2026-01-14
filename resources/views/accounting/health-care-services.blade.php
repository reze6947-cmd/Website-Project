<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HEALTH CARE SERVICES NC II Dashboard</title>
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
        .healthcare-header {
            background: linear-gradient(135deg, #0d6efd 0%, #198754 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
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
        .payment-column {
            min-width: 80px;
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
                    <small class="text-muted">Accounting System - HEALTH CARE SERVICES NC II</small>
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
        <!-- Health Care Services Header -->
        <div class="healthcare-header mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 fw-bold mb-2">
                        <i class="bi bi-heart-pulse me-2"></i>HEALTH CARE SERVICES NC II
                    </h1>
                    <p class="mb-0">Payment tracking for health care services students</p>
                    <small><i class="bi bi-info-circle me-1"></i>Payment Structure: Downpayment + 9 Monthly Payments + Misc Fee</small>
                </div>
                <div class="text-end d-flex flex-column align-items-end gap-2">
                    <span class="badge bg-light text-dark fs-6">
                        Total Students: {{ $students->total() }}
                    </span>

                    <div class="d-flex align-items-center gap-2">
                        
                        <x-accounting-actions />
                    </div>
                </div>
                
            </div>
        </div>

        <!-- Search and Filter -->
<div class="glass-card p-4 mb-4">
    <form method="GET" action="{{ route('accounting.healthcare.services') }}">
        <div class="row g-3 align-items-end">

            <!-- Search -->
            <div class="col-md-4">
                <label class="form-label fw-semibold mb-1">Search Students</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text"
                           class="form-control form-control-modern border-start-0"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Name, VC info, OR #...">
                </div>
            </div>

            <!-- Batch -->
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1">Batch</label>
                <select class="form-select form-control-modern" name="batch">
                    <option value="all">All Batches</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch }}" {{ request('batch') == $batch ? 'selected' : '' }}>
                            {{ preg_replace('/\s*[-–—]\s*.*$/', '', $batch) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Course -->
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1">Course</label>
                <select class="form-select form-control-modern" name="course">
                    <option value="all">All Courses</option>
                    @foreach($courses ?? [] as $course)
                        <option value="{{ $course }}" {{ request('course') == $course ? 'selected' : '' }}>
                            {{ str_replace('HEALTHCARE', 'HEALTH CARE', $course) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Payment Date -->
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1">Payment Date</label>
                <input type="date"
                       class="form-control form-control-modern"
                       name="payment_date"
                       value="{{ request('payment_date') }}">
            </div>

            <!-- Buttons -->
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-modern w-100">
                    <i class="bi bi-funnel me-1"></i> Apply
                </button>
                <a href="{{ route('accounting.healthcare.services') }}"
                   class="btn btn-outline-secondary w-100">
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
                        <i class="bi bi-table me-2"></i>Student Payments - HEALTH CARE SERVICES NC II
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
                                @for($i = 1; $i <= 9; $i++)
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
                                    onclick="window.parent.viewHealthCareStudentDetails({{ $student->id }})"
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
                                            <i class="bi bi-book me-1"></i> {{ $student->uploadedFile->course ?? 'HEALTH CARE SERVICES NC II' }}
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
                                    
                                    <!-- 1st to 9th Payment Columns -->
                                    @for($i = 1; $i <= 9; $i++)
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

    <!-- Health Care Student Details Modal -->
    <div class="modal fade" id="healthCareStudentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content border-black">
                <div class="modal-header">
                    <h5 class="modal-title text-white">
                        <i class="bi bi-heart-pulse me-2"></i>
                        <span id="healthCareStudentName">Student Details</span>
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button"
                            class="btn btn-sm btn-danger me-2 btn-pdf-download"
                            id="healthCareDownloadPdfBtn"
                            onclick="downloadHealthCarePdf(this.getAttribute('data-student-id'))"
                            style="display:none;"
                            title="Download Health Care PDF">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF (A4)
                        </button>

                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body p-0">
                    <!-- Content will be loaded here -->
                    <div id="healthCareStudentContent" class="p-4">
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

    <!-- Payment Modal for Health Care (reuse the same modal from caregiving with different ID) -->
    <div class="modal fade" id="healthCarePaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-black">
                <div class="modal-header">
                    <h5 class="modal-title text-white" id="healthCarePaymentTitle">
                        <i class="bi bi-cash-coin me-2"></i>Add Payment
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="healthCarePaymentForm" novalidate>
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="healthCareStudentId">
                        <input type="hidden" id="healthCarePaymentId">
                        <input type="hidden" id="healthCarePaymentTypeKey">
                        <input type="hidden" id="healthCarePaymentTypeLabel">
                        <input type="hidden" id="healthCareMaxPayments">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Payment Type</label>
                            <div class="form-control bg-light" id="healthCareSelectedType">
                                <span class="fw-bold">Downpayment</span>
                                <small class="text-muted d-block">Max: 1 payment</small>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="healthCareAmount" class="form-label fw-semibold">Amount (₱) <span class="text-danger">*</span></label>
                                <input type="number"
                                    class="form-control form-control-modern"
                                    id="healthCareAmount"
                                    step="0.01"
                                    min="0.01"
                                    placeholder="0.00"
                                    required>
                                <div class="invalid-feedback">Please enter a valid amount greater than 0.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="healthCareOrNumber" class="form-label fw-semibold">O.R. Number</label>
                                <input type="text" class="form-control form-control-modern" id="healthCareOrNumber" placeholder="Optional">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="healthCarePaymentDate" class="form-label fw-semibold">
                                Payment Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                class="form-control form-control-modern" 
                                id="healthCarePaymentDate" 
                                required>
                            <div class="invalid-feedback">Please select a payment date.</div>
                        </div>

                        <div class="mb-3">
                            <label for="healthCareNotes" class="form-label fw-semibold">Notes (Optional)</label>
                            <textarea class="form-control form-control-modern" id="healthCareNotes" rows="2" placeholder="e.g., VC payment, installment, etc."></textarea>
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
 <!-- Custom Payment Modal for Health Care Services -->
<div class="modal fade" id="healthCareCustomPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-black">
            <div class="modal-header">
                <h5 class="modal-title text-white" id="healthCareCustomPaymentModalTitle">
                    <i class="bi bi-plus-circle me-2"></i>Add Custom Payment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="healthCareCustomPaymentForm" novalidate>
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="healthCareCustomStudentId">
                    <input type="hidden" id="healthCareCustomPaymentId">

                    <div class="mb-3">
                        <label for="healthCareCustomPaymentType" class="form-label fw-semibold">
                            Payment Type <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                            class="form-control form-control-modern" 
                            id="healthCareCustomPaymentType" 
                            placeholder="e.g., Red Cross, Uniform, Books, etc."
                            required>
                        <div class="invalid-feedback">Please enter a payment type.</div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="healthCareCustomPaymentAmount" class="form-label fw-semibold">Amount (₱) <span class="text-danger">*</span></label>
                            <input type="number"
                                class="form-control form-control-modern"
                                id="healthCareCustomPaymentAmount"
                                step="0.01"
                                min="0.01"
                                placeholder="0.00"
                                required>
                            <div class="invalid-feedback">Please enter a valid amount greater than 0.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="healthCareCustomPaymentOrNumber" class="form-label fw-semibold">O.R. Number</label>
                            <input type="text" class="form-control form-control-modern" id="healthCareCustomPaymentOrNumber" placeholder="Optional">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="healthCareCustomPaymentDate" class="form-label fw-semibold">
                            Payment Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                            class="form-control form-control-modern" 
                            id="healthCareCustomPaymentDate" 
                            value="{{ date('Y-m-d') }}"
                            required>
                        <div class="invalid-feedback">Please select a payment date.</div>
                    </div>

                    <div class="mb-3">
                        <label for="healthCareCustomPaymentNotes" class="form-label fw-semibold">Notes (Optional)</label>
                        <textarea class="form-control form-control-modern" id="healthCareCustomPaymentNotes" rows="3" placeholder="Additional details about this payment..."></textarea>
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

<!-- Add Course Modal (HEALTH CARE SERVICES NC II) -->
<div class="modal fade" id="addCourseModalHealthCare" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-white">Add New Course (HEALTH CARE SERVICES NC II)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">New Course Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-modern" id="new_course_name_health" placeholder="e.g., First Aid" required>
                    <div id="new_course_error_health" class="text-danger small mt-1 d-none"></div>
                </div>

                <div class="alert alert-info small">This course will be connected to <strong>HEALTH CARE SERVICES NC II</strong>.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="saveCourseBtnHealth" class="btn btn-modern">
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
    // Save new course connected to HEALTH CARE SERVICES NC II
    document.getElementById('saveCourseBtnHealth')?.addEventListener('click', function () {
        var nameEl = document.getElementById('new_course_name_health');
        var name = nameEl.value.trim();
        var errorEl = document.getElementById('new_course_error_health');
        errorEl.classList.add('d-none'); errorEl.textContent = '';

        if (!name) {
            errorEl.textContent = 'Course name is required.';
            errorEl.classList.remove('d-none');
            return;
        }

        var token = document.querySelector('meta[name="csrf-token"]').content;

        var btn = document.getElementById('saveCourseBtnHealth');
        var originalBtnHtml = btn ? btn.innerHTML : null;
        if (btn) { btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...'; btn.disabled = true; }

        fetch("{{ route('accounting.courses.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ name: name, parent_course: 'HEALTH CARE SERVICES NC II' })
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
            const modal = bootstrap.Modal.getInstance(document.getElementById('addCourseModalHealthCare'));
            if (modal) modal.hide();

            // Show success toast
            if (typeof showToast === 'function') {
                showToast('Success', '"' + data.course.name + '" added and connected to "HEALTH CARE SERVICES NC II"', 'success');
            } else {
                const t = document.createElement('div');
                t.className = 'alert alert-success position-fixed';
                t.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                t.innerHTML = '<strong>Success!</strong> "' + data.course.name + '" added and connected to "HEALTH CARE SERVICES NC II".';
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
        let currentHealthCareStudentId = null;
        const healthCareStudentModal = document.getElementById('healthCareStudentModal');
        if (healthCareStudentModal) {
            healthCareStudentModal.addEventListener('hidden.bs.modal', () => {
                if (sessionStorage.getItem('reloadAfterModalClose') === 'true') {
                    sessionStorage.removeItem('reloadAfterModalClose');
                    location.reload();
                }
            });
        }
        // View Health Care Student Details
        function viewHealthCareStudentDetails(studentId) {
            currentHealthCareStudentId = studentId;
            document.getElementById('healthCareStudentName').textContent = 'Loading...';

            const modalPdfBtn = document.getElementById('healthCareDownloadPdfBtn');
            if (modalPdfBtn) {
                modalPdfBtn.style.display = 'none';
                modalPdfBtn.removeAttribute('data-student-id');
            }

            const modal = new bootstrap.Modal(document.getElementById('healthCareStudentModal'));
            modal.show();

            fetch(`/accounting/student/${studentId}/healthcare-details`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('healthCareStudentName').textContent = data.student.name;
                        document.getElementById('healthCareStudentContent').innerHTML = data.html;

                        if (modalPdfBtn) {
                            modalPdfBtn.setAttribute('data-student-id', studentId);
                            modalPdfBtn.style.display = 'inline-block';
                        }
                    } else {
                        document.getElementById('healthCareStudentContent').innerHTML =
                            '<div class="alert alert-danger">Error loading details</div>';
                        if (modalPdfBtn) modalPdfBtn.style.display = 'none';
                    }
                })
                .catch(() => {
                    document.getElementById('healthCareStudentContent').innerHTML =
                        '<div class="alert alert-danger">Failed to load student details</div>';
                    if (modalPdfBtn) modalPdfBtn.style.display = 'none';
                });
        }

        // Download / Generate health care PDF
        function downloadHealthCarePdf(studentId) {
            if (!studentId) return showToast('Error', 'No student selected', 'danger');

            const btn = document.getElementById('healthCareDownloadPdfBtn');
            const original = btn ? btn.innerHTML : null;
            if (btn) { btn.innerHTML = 'Generating...'; btn.disabled = true; }

            fetch(`/accounting/student/${studentId}/healthcare-pdf`)
                .then(res => res.ok ? res.blob() : Promise.reject())
                .then(blob => {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `health-care-student-${studentId}.pdf`;
                    a.click();
                    URL.revokeObjectURL(url);
                    showToast('Success', 'PDF downloaded!', 'success');
                })
                .catch(() => showToast('Error', 'Failed to generate PDF', 'danger'))
                .finally(() => {
                    if (btn) { btn.innerHTML = original; btn.disabled = false; }
                });
        }

        // Open Health Care Payment Modal
        function openHealthCarePaymentModal(studentId, paymentKey, paymentLabel, maxPayments, paymentId = null) {
            const isEdit = paymentId !== null;
            document.getElementById('healthCarePaymentTitle').innerHTML = 
                `<i class="bi bi-cash-coin me-2"></i>${isEdit ? 'Edit' : 'Add'} Payment`;
            
            document.getElementById('healthCareStudentId').value = studentId;
            document.getElementById('healthCarePaymentId').value = paymentId || '';
            document.getElementById('healthCarePaymentTypeKey').value = paymentKey;
            document.getElementById('healthCarePaymentTypeLabel').value = paymentLabel;
            document.getElementById('healthCareMaxPayments').value = maxPayments;
            
            // Update display
            document.getElementById('healthCareSelectedType').innerHTML = `
                <span class="fw-bold">${paymentLabel}</span>
                <small class="text-muted d-block">Max: ${maxPayments} payment${maxPayments > 1 ? 's' : ''}</small>
            `;
            
            // Clear form
            document.getElementById('healthCareAmount').value = '';
            document.getElementById('healthCareOrNumber').value = '';
            document.getElementById('healthCarePaymentDate').value = '';
            document.getElementById('healthCareNotes').value = '';
            
            // If editing, load payment data
            if (isEdit) {
                fetch(`/accounting/student/${studentId}/payment/${paymentId}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const p = data.payment;
                            document.getElementById('healthCareAmount').value = p.amount || '';
                            document.getElementById('healthCareOrNumber').value = p.or_number || '';
                            document.getElementById('healthCarePaymentDate').value = p.payment_date || '';
                            document.getElementById('healthCareNotes').value = p.notes || '';
                        }
                    });
            }
            
            new bootstrap.Modal(document.getElementById('healthCarePaymentModal')).show();
        }

        // Save Health Care Payment
        document.getElementById('healthCarePaymentForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Reset validation
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            
            // Validate
            let hasError = false;
            const amountInput = document.getElementById('healthCareAmount');
            const dateInput = document.getElementById('healthCarePaymentDate');
            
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
            const studentId = document.getElementById('healthCareStudentId').value;
            const paymentId = document.getElementById('healthCarePaymentId').value;
            const isNew = !paymentId;
            
            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            formData.append('payment_type', document.getElementById('healthCarePaymentTypeKey').value);
            formData.append('payment_label', document.getElementById('healthCarePaymentTypeLabel').value);
            formData.append('amount', document.getElementById('healthCareAmount').value);
            formData.append('or_number', document.getElementById('healthCareOrNumber').value || '');
            formData.append('payment_date', document.getElementById('healthCarePaymentDate').value || '');
            formData.append('notes', document.getElementById('healthCareNotes').value || '');
            formData.append('is_caregiving', 'false');
            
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
                bootstrap.Modal.getInstance(document.getElementById('healthCarePaymentModal')).hide();
                showToast('Success', data.message || 'Payment saved!', 'success');
                
                if (document.getElementById('healthCareStudentModal').classList.contains('show')) {
                    sessionStorage.setItem('reloadAfterModalClose', 'true');
                    setTimeout(() => viewHealthCareStudentDetails(studentId), 300);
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
        window.parent.viewHealthCareStudentDetails = viewHealthCareStudentDetails;
        window.parent.openHealthCarePaymentModal = openHealthCarePaymentModal;
        //new
        // Open Custom Payment Modal for Health Care Services
function openHealthCareCustomPaymentModal(studentId) {
    document.getElementById('healthCareCustomPaymentModalTitle').innerHTML = 
        '<i class="bi bi-plus-circle me-2"></i>Add Custom Payment';
    
    document.getElementById('healthCareCustomStudentId').value = studentId;
    document.getElementById('healthCareCustomPaymentId').value = '';
    
    // Clear form
    document.getElementById('healthCareCustomPaymentType').value = '';
    document.getElementById('healthCareCustomPaymentAmount').value = '';
    document.getElementById('healthCareCustomPaymentOrNumber').value = '';
    document.getElementById('healthCareCustomPaymentDate').value = '{{ date("Y-m-d") }}';
    document.getElementById('healthCareCustomPaymentNotes').value = '';
    
    // Reset validation
    document.querySelectorAll('#healthCareCustomPaymentForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    
    new bootstrap.Modal(document.getElementById('healthCareCustomPaymentModal')).show();
}

// Edit Custom Payment for Health Care Services
function editHealthCareCustomPayment(paymentId) {
    document.getElementById('healthCareCustomPaymentModalTitle').innerHTML = 
        '<i class="bi bi-pencil me-2"></i>Edit Custom Payment';
    
    // Fetch payment details
    fetch(`/accounting/student/payment/${paymentId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.payment) {
                const p = data.payment;
                document.getElementById('healthCareCustomStudentId').value = p.student_id;
                document.getElementById('healthCareCustomPaymentId').value = p.id;
                document.getElementById('healthCareCustomPaymentType').value = p.payment_type || '';
                document.getElementById('healthCareCustomPaymentAmount').value = p.amount || '';
                document.getElementById('healthCareCustomPaymentOrNumber').value = p.or_number || '';
                document.getElementById('healthCareCustomPaymentDate').value = p.payment_date || '{{ date("Y-m-d") }}';
                document.getElementById('healthCareCustomPaymentNotes').value = p.notes || '';
                
                new bootstrap.Modal(document.getElementById('healthCareCustomPaymentModal')).show();
            } else {
                showToast('Error', 'Failed to load payment details', 'danger');
            }
        })
        .catch(() => showToast('Error', 'Failed to load payment details', 'danger'));
}

// Save Custom Payment for Health Care Services
document.getElementById('healthCareCustomPaymentForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Reset validation
    document.querySelectorAll('#healthCareCustomPaymentForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    
    // Validate
    let hasError = false;
    const typeInput = document.getElementById('healthCareCustomPaymentType');
    const amountInput = document.getElementById('healthCareCustomPaymentAmount');
    const dateInput = document.getElementById('healthCareCustomPaymentDate');
    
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
    const studentId = document.getElementById('healthCareCustomStudentId').value;
    const paymentId = document.getElementById('healthCareCustomPaymentId').value;
    const isNew = !paymentId;
    
    const formData = new FormData();
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    formData.append('payment_type', document.getElementById('healthCareCustomPaymentType').value);
    formData.append('amount', document.getElementById('healthCareCustomPaymentAmount').value);
    formData.append('or_number', document.getElementById('healthCareCustomPaymentOrNumber').value || '');
    formData.append('payment_date', document.getElementById('healthCareCustomPaymentDate').value || '');
    formData.append('notes', document.getElementById('healthCareCustomPaymentNotes').value || '');
    formData.append('is_custom', 'true');
    formData.append('is_healthcare', 'true');
    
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
    //addded
    .then(data => {
    if (data.success) {
        bootstrap.Modal.getInstance(document.getElementById('healthCareCustomPaymentModal')).hide();
        showToast('Success', data.message || 'Custom payment saved!', 'success');
        
        if (document.getElementById('healthCareStudentModal').classList.contains('show')) {
            sessionStorage.setItem('reloadAfterModalClose', 'true');
            setTimeout(() => viewHealthCareStudentDetails(studentId), 300);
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
window.parent.openHealthCareCustomPaymentModal = openHealthCareCustomPaymentModal;
window.parent.editHealthCareCustomPayment = editHealthCareCustomPayment;
//deelete
// Delete Payment Confirmation & Refresh
let paymentIdToDelete = null;
function confirmDeletePayment(paymentId) {
    paymentIdToDelete = paymentId;  // Store the ID for later use

    // Show the confirmation modal
    const modalEl = document.getElementById('deleteConfirmModal');
    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}

// Handle actual delete when user clicks "Delete" button
document.getElementById('confirmDeleteBtn')?.addEventListener('click', function() {
    if (!paymentIdToDelete) return;

    const studentId = currentHealthCareStudentId;

    if (!studentId) {
        alert("Error: Cannot find student ID. Please reopen the student details.");
        return;
    }

    const url = `/accounting/student/${studentId}/payment/${paymentIdToDelete}`;

    // Close confirmation modal immediately
    bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal')).hide();

    // Show loading spinner
    const content = document.getElementById('healthCareStudentContent');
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
        console.log('Delete response status:', response.status);
        if (!response.ok) {
            return response.text().then(text => {
                throw new Error(`HTTP ${response.status}: ${text}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Delete response:', data);

        if (data.success) {
            // Reload modal after success
            sessionStorage.setItem('reloadAfterModalClose', 'true');
            setTimeout(() => viewHealthCareStudentDetails(studentId), 300);
            showToast('Success', 'Payment deleted! All details refreshed.', 'success');
        } else {
            showToast('Error', data.message || 'Failed to delete payment', 'danger');
        }
    })
    .catch(error => {
        console.error('Delete error:', error);
        showToast('Error', 'Failed to delete payment: ' + error.message, 'danger');
    })
    .finally(() => {
        // Reset stored ID
        paymentIdToDelete = null;
    });
});
    </script>

    
    <script src="{{ asset('js/idle-logout.js') }}"></script>
</body>
</html>