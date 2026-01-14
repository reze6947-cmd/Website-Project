<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accounting Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/accounting.css') }}">
    <link rel="stylesheet" href="{{ asset('css/studentmodal.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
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
                <small class="text-muted">Accounting System</small>
            </div>
        </div>

        <!-- Right: User with Logout -->
        <div class="d-flex align-items-center gap-3">
            <!-- User Info (click avatar/name to edit) -->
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
                        <small class="d-block text-muted">
                            {{ $user->role === 'accounting' ? 'Accounting Department' : 'HR Department' }}
                        </small>
                    </div>
                </a>
            @else
                <div class="d-flex align-items-center">
                    <i class="bi bi-person-circle fs-4 me-2"></i>
                    <span class="fw-semibold">Guest User</span>
                </div>
            @endauth
            
            <!-- Logout Button (Simple) -->
            @auth('hr')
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
        <!-- Header -->
         
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h2 fw-bold" style="color: var(--primary-color);">Accounting Dashboard</h1>
                        <p class="text-muted mb-0">Manage student payment records with ease</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- CENTER ACTIONS (card-style, no color changes to program backgrounds) -->
        <div class="center-actions-card mb-4">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 p-3">
                <div>
                    <h5 class="mb-0 fw-bold" style="color:var(--primary-color);">Quick Actions</h5>
                    <small class="text-muted">Common actions for managing students and uploads</small>
                </div>

                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <button class="btn action-btn btn-success" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                        <i class="bi bi-plus-circle me-1"></i>
                        <span class="d-none d-md-inline">Add Student</span>
                    </button>

                    <button class="btn action-btn btn-success" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                        <i class="bi bi-journal-plus me-1"></i>
                        <span class="d-none d-md-inline">Add New Course</span>
                    </button>

                    <button class="btn action-btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                        <i class="bi bi-upload me-1"></i>
                        <span class="d-none d-md-inline">Upload Excel File</span>
                    </button>
                </div>
            </div>
        </div>
            
        <!-- PROGRAMS / COURSES (card grid) - colors preserved via existing bg-* classes -->
        <div class="programs-wrapper mb-4">
            <div class="row g-3 justify-content-center programs-grid">
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('accounting.caregiving.elderly') }}" class="course-card bg-caregiving d-flex flex-column align-items-center justify-content-center text-center p-3">
                        <div class="course-icon mb-2"><i class="bi bi-heart-pulse"></i></div>
                        <h6 class="mb-0 fw-semibold text-white">CAREGIVING NC II – ELDERLY</h6>
                        <small class="text-white-50">Payment tracking</small>
                        
                        @php
                            // Support both en-dash and hyphen variants just in case of subtle punctuation differences
                            $parentKey1 = 'CAREGIVING NC II – ELDERLY';
                            $parentKey2 = 'CAREGIVING NC II - ELDERLY';
                            $children = $groupedCourses[$parentKey1] ?? ($groupedCourses[$parentKey2] ?? collect());
                        @endphp

                        @if($children->isNotEmpty())
                            <div class="mt-2 text-start w-100">
                                @foreach($children as $child)
                                    <span class="badge bg-white text-dark small me-1 mb-1">{{ $child->name }}</span>
                                @endforeach
                            </div>
                        @endif
                    </a>
                </div>

                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('accounting.caregiving.nc2') }}" class="course-card bg-brown d-flex flex-column align-items-center justify-content-center text-center p-3">
                        <div class="course-icon mb-2"><i class="bi bi-heart-fill"></i></div>
                        <h6 class="mb-0 fw-semibold text-white">CARE GIVING NC II</h6>
                        <small class="text-white-50">Payment tracking</small>
                    </a>
                </div>

                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('accounting.healthcare.services') }}" class="course-card bg-healthcare d-flex flex-column align-items-center justify-content-center text-center p-3">
                        <div class="course-icon mb-2"><i class="bi bi-heart"></i></div>
                        <h6 class="mb-0 fw-semibold text-white">HEALTH CARE SERVICES NC II</h6>
                        <small class="text-white-50">Payment tracking</small>
                    </a>
                </div>
            </div>
        </div>




<!-- Quick Guide: Upload / Add Student / Add Course (design update, no buttons) -->
<div class="card shadow-sm mb-4">
    <div class="card-body p-3 d-flex gap-3 flex-wrap align-items-start">
        <div class="me-3 d-flex align-items-center" style="min-width:70px;">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;">
                <i class="bi bi-info-lg fs-4"></i>
            </div>
        </div>

        <div class="flex-fill">
            <div class="d-flex justify-content-between mb-2">
                <h6 class="mb-0 fw-bold">Quick Guide: Upload &amp; Manage</h6>
                <small class="text-muted">Concise instructions</small>
            </div>

            <div class="row gy-2">
                <div class="col-md-7">
                    <p class="mb-1 small"><strong>Upload Excel — Quick Steps</strong></p>
                    <ul class="mb-2 small">
                        <li><strong>Row 1 (A1):</strong> Batch name &amp; schedule (e.g., <code>BATCH 516 - 8:00</code>).</li>
                        <li><strong>Row 2 (A2):</strong> Course name (optional). If empty, you'll be asked to pick one after upload.</li>
                        <li><strong>Headers:</strong> Keep headers on row 4 (e.g., <code>DOWNPAYMENT</code>, <code>1ST PAYMENT</code>, <code>MISC_FEE</code>).</li>
                        <li><strong>Student rows:</strong> Start from row 5: Column B = Student name, Column C = Downpayment, then OR#, Date, monthly payments.</li>
                    </ul>
                </div>

                <div class="col-md-5">
                    <div class="p-2 border rounded bg-light small text-muted">
                        <strong>Format Checklist</strong>
                        <ul class="mb-0 mt-2">
                            <li>Batch in A1</li>
                            <li>Course (optional) in A2</li>
                            <li>Headers in row 4</li>
                            <li>Students from row 5</li>
                        </ul>
                    </div>
                    <div class="mt-2 small text-muted"><strong>Note:</strong> To add a single student or a new course, use the <em>Add Student</em> or <em>Add New Course</em> actions above.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Student & Add New Course Guide (no buttons) -->
<div class="card mb-4" style="border: 1px solid #eef2f7;">
    <div class="card-body p-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap">
            <div style="min-width:240px; max-width:60%;">
                <h6 class="mb-1 fw-bold">Add Student — Quick Tips</h6>
                <ul class="small mb-2">
                    <li><strong>Name:</strong> Enter the student's full name as in the class roster.</li>
                    <li><strong>Batch:</strong> Use the same batch format as uploads (e.g., <code>BATCH 516 - 8:00</code>).</li>
                    <li><strong>Course:</strong> Choose the exact course; if not listed, create it using <em>Add New Course</em>.</li>
                    <li><strong>VC Info:</strong> Optional field for video conference ID or notes (visible in student modal).</li>
                </ul>
            </div>

            <div style="min-width:220px; max-width:35%;">
                <h6 class="mb-1 fw-bold">Add New Course — Quick Tips</h6>
                <ul class="small mb-2 text-muted">
                    <li><strong>Course name:</strong> Clear and concise (e.g., <code>First Aid</code>).</li>
                    <li><strong>Connected to:</strong> Select a main program (Caregiving or Healthcare) so students appear in the correct table.</li>
                    <li><strong>After creating:</strong> New course will appear in dropdowns for uploads and Add Student immediately.</li>
                </ul>
                <div class="small text-muted"><strong>Tip:</strong> Use descriptive names to avoid duplicate course entries.</div>
            </div>
        </div>
    </div>
</div>
                    <div class="p-4 border-bottom bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0" style="color: var(--primary-color);">
                                <i class="bi bi-gear me-2"></i>Settings
                            </h5>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="toggleSettings">
                                <i class="bi bi-chevron-down" id="settingsIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="p-4 d-none" id="settingsContent">
                        <!-- Uploaded Files Management -->
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h6 class="fw-bold mb-0" style="color: var(--primary-color);">
                                    <i class="bi bi-folder me-2"></i>Uploaded Files
                                </h6>
                                <div>
                                    <a href="{{ route('accounting.files.archived') }}" class="btn btn-outline-secondary btn-sm me-2">
                                        <i class="bi bi-archive me-1"></i>View Archived
                                    </a>
                                    <button type="button" class="btn btn-outline-dark btn-sm me-2" id="archiveSelectedBtn" disabled>
                                        <i class="bi bi-archive me-1"></i>
                                        Archive Selected (<span id="selectedCount">0</span>)
                                    </button>
                                    <span class="badge bg-primary rounded-pill">{{ $uploadedFiles->total() }} files</span>
                                </div>
                            </div>
                            
                            @if($uploadedFiles->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-modern">
                                    <thead>
                                        <tr>
                                            <th style="width:1%"><input type="checkbox" id="selectAllFiles"></th>
                                            <th>File Name</th>
                                            <th>Batch</th>
                                            <th>Course</th>
                                            <th>Upload Date</th>
                                            <th>Records</th>
                                            <th>Total Amount</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($uploadedFiles as $file)
                                        <tr>
                                            <td><input type="checkbox" class="fileSelectCheckbox" value="{{ $file->id }}"></td>
                                            <td>
                                                <i class="bi bi-file-earmark-excel text-success me-2"></i>
                                                <strong class="small">{{ Str::limit($file->original_name, 25) }}</strong>
                                            </td>
                                            <td>
                                                @if($file->batch_name)
                                                <span class="badge bg-info">{{ $file->batch_name }}</span>
                                                @else
                                                <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($file->course)
                                                    <span class="badge bg-secondary">{{ $file->course }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small>{{ $file->created_at->format('M d, Y') }}</small><br>
                                                <small class="text-muted">{{ $file->created_at->format('H:i') }}</small>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <span class="badge bg-primary" data-bs-toggle="tooltip" title="Students">
                                                        <i class="bi bi-people me-1"></i>{{ $file->student_count }}
                                                    </span>
                                                    <span class="badge bg-success" data-bs-toggle="tooltip" title="Payments">
                                                        <i class="bi bi-cash me-1"></i>{{ $file->payment_count }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-success">₱{{ number_format($file->total_amount, 2) }}</span>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-warning" 
                                                        onclick="confirmArchiveFile('{{ $file->id }}', '{{ addslashes($file->original_name) }}')">
                                                    <i class="bi bi-archive"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="mt-3">
                                    {{ $uploadedFiles->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                            @else
                            <div class="text-center py-4">
                                <i class="bi bi-folder" style="font-size: 2.5rem; color: var(--primary-color); opacity: 0.5;"></i>
                                <h6 class="mt-2 text-muted">No Uploaded Files</h6>
                                <p class="text-muted small">Upload Excel files to see them here</p>
                            </div>
                            @endif
                        </div>
                        <div class="mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h6 class="fw-bold mb-0" style="color: var(--primary-color);">
            <i class="bi bi-journal-text me-2"></i>Courses Management
        </h6>
        <span class="badge bg-primary rounded-pill">{{ $allCourses->count() }} courses</span>
    </div>
    
    @if($allCourses->count() > 0)
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Parent Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allCourses as $course)
                <tr>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->parent_course ?? '-' }}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-primary edit-course-btn" 
                                data-id="{{ $course->id }}" 
                                data-name="{{ $course->name }}" 
                                data-parent="{{ $course->parent_course }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-center py-4">
        <i class="bi bi-journal" style="font-size: 2.5rem; color: var(--primary-color); opacity: 0.5;"></i>
        <h6 class="mt-2 text-muted">No Courses</h6>
    </div>
    @endif
</div>

<!-- Add this modal at the end of the modals section, similar to addCourseModal -->

<div class="modal fade" id="editCourseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-white">Edit Course</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_course_id">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Course Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-modern" id="edit_course_name" required>
                    <div id="edit_course_error" class="text-danger small mt-1 d-none"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Connected To (Main Course) <span class="text-danger">*</span></label>
                    <select class="form-select form-control-modern" id="edit_parent_course_select" required>
                        <option value="">Choose main course...</option>
                        <option value="CAREGIVING NC II – ELDERLY">CAREGIVING NC II – ELDERLY</option>
                        <option value="CARE GIVING NC II">CARE GIVING NC II</option>
                        <option value="HEALTH CARE SERVICES NC II">HEALTH CARE SERVICES NC II</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="updateCourseBtn" class="btn btn-modern">
                    <i class="bi bi-save me-1"></i>Update Course
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Add this JavaScript at the end of the <script> tags in index.blade.php -->

<script>
document.querySelectorAll('.edit-course-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const name = this.dataset.name;
        const parent = this.dataset.parent;
        
        document.getElementById('edit_course_id').value = id;
        document.getElementById('edit_course_name').value = name;
        document.getElementById('edit_parent_course_select').value = parent || '';
        
        const errorEl = document.getElementById('edit_course_error');
        errorEl.textContent = '';
        errorEl.classList.add('d-none');
        
        const modal = new bootstrap.Modal(document.getElementById('editCourseModal'));
        modal.show();
    });
});

document.getElementById('updateCourseBtn').addEventListener('click', function () {
    const id = document.getElementById('edit_course_id').value;
    const name = document.getElementById('edit_course_name').value.trim();
    const parent = document.getElementById('edit_parent_course_select').value;
    const errorEl = document.getElementById('edit_course_error');
    
    errorEl.classList.add('d-none');
    errorEl.textContent = '';
    
    if (!name) {
        errorEl.textContent = 'Course name is required.';
        errorEl.classList.remove('d-none');
        return;
    }
    
    if (!parent) {
        errorEl.textContent = 'Please select a main course.';
        errorEl.classList.remove('d-none');
        return;
    }
    
    const token = document.querySelector('meta[name="csrf-token"]').content;
    
    fetch(`/accounting/courses/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            name: name,
            parent_course: parent
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(errData => { throw errData; });
        }
        return response.json();
    })
    .then(data => {
        // Update table row
        const row = document.querySelector(`.edit-course-btn[data-id="${id}"]`).closest('tr');
        if (row) {
            row.querySelector('td:nth-child(1)').textContent = data.course.name;
            row.querySelector('td:nth-child(2)').textContent = data.course.parent_course || '-';
        }
        
        // Update all course dropdowns with new name (replace old name with new)
        document.querySelectorAll('select[name="course[]"] option').forEach(opt => {
            if (opt.value === name) {  // This checks the old name, but since we're updating, adjust if needed
                opt.value = data.course.name;
                opt.textContent = data.course.name;
            }
        });
        
        const modal = bootstrap.Modal.getInstance(document.getElementById('editCourseModal'));
        modal.hide();
        
        // Show success toast
        const toast = document.createElement('div');
        toast.className = 'alert alert-success position-fixed';
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `<strong>Success!</strong> Course updated to "${data.course.name}".`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 5000);
    })
    .catch(error => {
        console.error('Course update error:', error);
        let message = 'Failed to update course.';
        if (error?.errors?.name?.[0]) {
            message = error.errors.name[0];
        } else if (error?.message) {
            message = error.message;
        }
        errorEl.textContent = message;
        errorEl.classList.remove('d-none');
    });
});
</script>
                    </div>


                </div>
            </div>
        </div>














<!-- //MODAL -->
<!-- Delete Payment Type Confirmation Modal -->
<div class="modal fade" id="deletePaymentTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">
                    <i class="bi bi-archive me-2"></i>Archive Payment Type
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="bi bi-archive text-warning" style="font-size: 3rem;"></i>
                </div>
                <p>Are you sure you want to archive the payment type <strong id="deletePaymentTypeName"></strong>?</p>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Note:</strong> Archived payment types can be restored from the Archived section.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deletePaymentTypeForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-archive me-1"></i>Archive Payment Type
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Payment Type Modal -->
<div class="modal fade" id="editPaymentTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-white">Edit Payment Type</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editPaymentTypeForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="editTypeId" name="id">
                    
                    <div class="mb-3">
                        <label for="editLabel" class="form-label fw-semibold">Payment Label *</label>
                        <input type="text" class="form-control form-control-modern" id="editLabel" name="label" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editPaymentKey" class="form-label fw-semibold">Payment Key *</label>
                        <input type="text" class="form-control form-control-modern" id="editPaymentKey" name="payment_key" required>
                        <div class="form-text">Unique identifier (cannot be changed)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editDueDate" class="form-label fw-semibold">Due Date</label>
                        <input type="text" class="form-control form-control-modern" id="editDueDate" name="due_date" 
                               placeholder="e.g., JUN 2026">
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="editIsActive" name="is_active" value="1">
                            <label class="form-check-label" for="editIsActive">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-modern">
                        <i class="bi bi-save me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Payment Type Modal (Updated) -->
<div class="modal fade" id="addPaymentTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-white">Add Custom Payment Type</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('accounting.addPaymentType') }}" method="POST" data-loading-message="Adding payment type...">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="label" class="form-label fw-semibold">Payment Label *</label>
                        <input type="text" class="form-control form-control-modern" id="label" name="label" 
                               placeholder="e.g., 7th Payment" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_key" class="form-label fw-semibold">Payment Key *</label>
                        <input type="text" class="form-control form-control-modern" id="payment_key" name="payment_key" 
                               placeholder="e.g., payment_7" required>
                        <div class="form-text">Unique identifier (no spaces, use underscores)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="due_date" class="form-label fw-semibold">Due Date</label>
                        <input type="text" class="form-control form-control-modern" id="due_date" name="due_date" 
                               placeholder="e.g., JUN 2026">
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <small>After adding, Excel files must include columns for this payment type</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-modern">
                        <i class="bi bi-plus-circle me-2"></i>Add Payment Type
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- modal -->
    

    <!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('accounting.upload') }}" enctype="multipart/form-data" id="uploadForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">
                        <i class="bi bi-upload me-2"></i>Upload Excel File(s)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Drag & Drop Area -->
                    <div class="upload-area" id="uploadArea">
                        <input type="file" name="excel_files[]" id="excel_files" multiple accept=".xlsx,.xls" required style="display: none;">
                        <div class="text-center py-2">
                            <i class="bi bi-cloud-upload display-4 text-muted"></i>
                            <p class="mt-3 mb-1 fw-semibold">Drag & drop Excel files here</p>
                            <p class="text-muted small">or click to browse</p>
                            <small class="text-muted">Supports .xlsx and .xls files (max 10MB each)</small>
                        </div>
                    </div>

                    <!-- Selected Files Preview -->
                    <div id="fileName" class="mt-3"></div>
                    <!-- Course Selection - Shown only when needed -->
                    <div id="courseSelectionContainer" class="mt-4" style="display: none;">
                        <!-- <label class="form-label fw-semibold">Select Course <span class="text-danger">(required)</span></label> -->
                        <div class="course-row d-flex align-items-center mb-2">
                            <select name="course[]" class="form-select form-control-modern me-2" required>
                                <option value="">Select Course...<span class="text-danger">            (required)</span></option>
                                @foreach($courses ?? [] as $c)
                                    <option value="{{ $c }}">{{ $c }}</option>
                                @endforeach
                            </select>
                            <!-- <button type="button" class="btn btn-sm btn-outline-primary add-new-course-btn" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                                <i class="bi bi-plus-circle me-1"></i> New
                            </button> -->
                        </div>
                    </div>
                    <!-- Upload Guide -->
                    <div class="alert alert-info mt-4" role="alert">
                        <h6 class="alert-heading">
                            <i class="bi bi-info-circle me-2"></i>Excel File Format Guide
                        </h6>
                        <hr class="my-2">
                        <ul class="mb-2 small">
                            <li><strong>Row 1 (A1):</strong> Batch name and schedule<br>
                                <em>Example: <code>BATCH 516 - 8:00-1:00 AM CLASS</code></em></li>
                            <li><strong>Row 2 (A2):</strong> Course name (optional)<br>
                                <em>Example: <code>CAREGIVING NC II - ELDERLY</code><br>
                                <small class="text-muted">If empty, you will be asked to select the course below.</small></em></li>
                            <li><strong>Row 4:</strong> Headers (DOWNPAYMENT, 1ST PAYMENT, etc.)</li>
                            <li><strong>Student rows:</strong> Start from row 5<br>
                                <em>Column A: Student number (e.g., 1, 2, 3...)<br>
                                Column B: Student name<br>
                                Column C: Downpayment amount (usually 500)<br>
                                Then OR#, Date, followed by monthly payments</em></li>
                            <li><strong>VC Row:</strong> Write <code>VC [date]</code> in column B, misc fee (6000/5000/1000) in column C</li>
                            <li>Multiple sheets allowed — each sheet will be treated as a separate batch</li>
                        </ul>
                        <small class="text-muted d-block">
                            <i class="bi bi-lightbulb"></i> Tip: Keep the format consistent for fastest processing.
                        </small>
                    </div>

                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-modern" id="uploadSubmitBtn">Upload File(s)</button>
                </div>
            </div>
        </form>
    </div>
</div>



    <!-- Add Student Modal -->
    <div class="modal fade" id="addStudentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-white">Add Student</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="addStudentForm" action="{{ route('accounting.students.store') }}" method="POST" data-loading-message="Adding student...">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="student_name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="student_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="batch_input" class="form-label">Batch</label>
                            <input type="text" class="form-control" id="batch_input" name="batch" required placeholder="e.g., BATCH 520 - 8:00">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Course <span class="text-danger">*</span></label>
                            <div id="course-container-add">
                                <div class="input-group mb-2 course-row">
                                    <select name="course[]" class="form-select form-control-modern" required>
                                        <option value="">Select course</option>
                                        @foreach($courses ?? [] as $c)
                                            <option value="{{ $c }}">{{ $c }}</option>
                                        @endforeach
                                    </select>
                                    <!-- <button type="button" class="btn btn-outline-success ms-2 add-new-course-btn" data-bs-toggle="modal" data-bs-target="#addCourseModal" title="Add new course">New</button> -->
                                </div>
                            </div>
                            <div id="courseHelpAdd" class="form-text">Required. Choose a course. You can add a new course using the <strong>New</strong> button.</div>
                        </div>
                        <div class="mb-3">
                            <label for="vc_info" class="form-label">VC Info (optional)</label>
                            <input type="text" class="form-control" id="vc_info" name="vc_info" placeholder="e.g., VC123, Zoom ID, etc.">
                        </div>

                        

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-modern" id="addStudentSubmit">
                            <i class="bi bi-plus-circle me-2"></i>Add Student
                        </button>
                    </div>
                </form>
                <script>
                    (function(){
                        const form = document.getElementById('addStudentForm');
                        if (!form) return;
                        form.addEventListener('submit', function(e){
                            const btn = document.getElementById('addStudentSubmit');
                            if (btn) {
                                btn.disabled = true;
                                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
                            }
                        });

                        // Auto-generate payment due fields based on Downpayment Due
                        function parseMonthYear(text) {
                            if (!text) return null;
                            // Try parsing using '1 ' + text (e.g., '1 Jan 2025')
                            try {
                                const d = new Date('1 ' + text);
                                if (isNaN(d)) return null;
                                return d;
                            } catch (e) {
                                return null;
                            }
                        }

                        function formatMonthYear(date) {
                            const month = date.toLocaleString('en-US', { month: 'short' }).toUpperCase();
                            return `${month} ${date.getFullYear()}`;
                        }

                        const downInput = document.getElementById('downpayment_due');
                        if (downInput) {
                            function generateDueMonths() {
                                const base = parseMonthYear(downInput.value.trim());
                                if (!base) {
                                    // clear generated fields if input invalid/empty
                                    for (let i = 1; i <= 6; i++) {
                                        const el = document.getElementById('payment_' + i + '_due');
                                        if (el) el.value = '';
                                    }
                                    return;
                                }

                                for (let i = 1; i <= 6; i++) {
                                    const d = new Date(base);
                                    d.setMonth(d.getMonth() + i); // 1st is +1 month
                                    const formatted = formatMonthYear(d);
                                    const el = document.getElementById('payment_' + i + '_due');
                                    if (el) el.value = formatted;
                                }
                            }

                            // Update on change and blur
                            downInput.addEventListener('change', generateDueMonths);
                            downInput.addEventListener('blur', generateDueMonths);

                            // Also update if user presses Enter
                            downInput.addEventListener('keydown', function (e) {
                                if (e.key === 'Enter') {
                                    setTimeout(generateDueMonths, 0);
                                }
                            });
                        }

                    })();
                </script>
            </div>
        </div>
    </div>

    <!-- Student Details Modal -->
    <div class="modal fade" id="studentDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-white">
                        <i class="bi bi-person-circle me-2"></i>
                        <span id="studentName">Student Details</span>
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-pdf-download" id="downloadPdfBtn" title="Download PDF Report">
                            <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF (A4)
                        </button>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body p-0">
                    <!-- Content will be loaded here -->
                    <div id="studentDetailsContent" class="p-4">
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

    <!-- Payment Breakdown Modal (for Payment Boxes - Edit/Add with typeable) -->
    <div class="modal fade" id="paymentBreakdownModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered ">
            <div class="modal-content ">
                <div class="modal-header">
                    <h5 class="modal-title text-white" id="paymentBreakdownTitle">
                        <i class="bi bi-cash-stack me-2"></i>Edit Payment
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <!-- here -->
                <form id="paymentBreakdownForm" novalidate>
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="breakdownStudentId">
                        <input type="hidden" id="breakdownPaymentId">

                        <!-- Payment Type -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Payment Type <span class="text-danger">*</span></label>
                            <div class="input-group mb-2">
                                <select class="form-select form-control-modern" id="breakdownPaymentTypeSelect">
                                    <option value="">Select from list</option>
                                    @foreach($paymentTypes as $type)
                                        <option value="{{ $type->payment_key }}">{{ preg_replace('/\\s*\\(.+\\)$/', '', $type->label) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="text-center text-muted small my-2">OR</div>
                            <input type="text" class="form-control form-control-modern" id="breakdownPaymentTypeCustom" placeholder="Type custom payment type...">
                            <div class="invalid-feedback" id="paymentTypeError">Please select or enter a payment type.</div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <!-- Amount -->
                                <label for="breakdownAmount" class="form-label fw-semibold">Amount (₱) <span class="text-danger">*</span></label>
                                <input type="number"
                                    class="form-control form-control-modern"
                                    id="breakdownAmount"
                                    step="0.01"
                                    min="0.01"
                                    placeholder="0.00"
                                    required>
                                <div class="invalid-feedback">Please enter a valid amount greater than 0.</div>
                            </div>

                            <div class="col-md-6">
                                <!-- OR Number -->
                                <label for="breakdownOrNumber" class="form-label fw-semibold">O.R. Number</label>
                                <input type="text" class="form-control form-control-modern" id="breakdownOrNumber" placeholder="Optional">
                            </div>
                        </div>

                        <!-- Payment Date -->
                        <div class="mb-4">
                            <label for="breakdownPaymentDate" class="form-label fw-semibold">
                                Payment Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                class="form-control form-control-modern" 
                                id="breakdownPaymentDate" 
                                required>
                            <div class="invalid-feedback">Please select a payment date.</div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-3">
                            <label for="breakdownNotes" class="form-label fw-semibold">Notes (Optional)</label>
                            <textarea class="form-control form-control-modern" id="breakdownNotes" rows="3"></textarea>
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

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <p>Are you sure you want to delete <strong id="deleteFileName"></strong>?</p>
                    <p class="text-danger fw-semibold">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        This will delete all student and payment records from this file!
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>



<!-- Archive File Confirmation Modal -->
<div class="modal fade" id="archiveFileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">
                    <i class="bi bi-archive me-2"></i>Archive Uploaded File
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="bi bi-archive text-warning" style="font-size: 3rem;"></i>
                </div>
                <p>Are you sure you want to archive the file <strong id="archiveFileName"></strong>?</p>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Note:</strong> This will:
                    <ul class="mb-0 mt-2">
                        <li>Archive the file from the list</li>
                        <li>Archive all students from this file</li>
                        <li>Archive all payments from this file</li>
                    </ul>
                    <p class="mt-2 mb-0">Archived files can be restored from the Archived Files section.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="archiveFileForm" method="POST" style="display: inline;" data-loading-message="Archiving...">
                    @csrf
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-archive me-1"></i>Archive File
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Bulk Archive Confirmation Modal -->
    <div class="modal fade" id="archiveSelectedModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="archiveSelectedForm">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-archive me-1"></i>Archive Selected Files</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to archive <strong id="archiveSelectedCount">0</strong> selected files? This will archive all related students and payments for each file.</p>
                        <input type="hidden" name="ids" id="archiveSelectedIds">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Archive</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .upload-area { border: 2px dashed #e9ecef; padding: 30px; text-align: center; border-radius: 8px; cursor: pointer; }
        .upload-area.drag-over { background: #f1f5ff; border-color: var(--primary-color); box-shadow: 0 2px 8px rgba(67,97,238,0.08); }
        #fileName { word-break: break-word; }

        /* Clickable row styles */
        .clickable-row { cursor: pointer; }
        .clickable-row:hover { background: #f8fbff; }
        .clickable-row:focus { outline: 2px solid rgba(67,97,238,0.12); }

        /* Center Actions Card */
        .center-actions-card { border: 1px solid #eef2f7; border-radius: 8px; box-shadow: 0 1px 4px rgba(16,24,40,0.04); background: #fff; }
        .center-actions-card .action-btn { min-width: 130px; display: inline-flex; align-items: center; gap: .5rem; padding: .55rem .9rem; border-radius: 6px; }
        .center-actions-card .action-btn i { font-size: 1.05rem; }

        /* Programs / Course cards (DO NOT override bg-caregiving/bg-brown/bg-healthcare colors) */
        .programs-wrapper .course-card { border-radius: 8px; color: #fff; text-decoration: none; transition: transform .12s ease, box-shadow .12s ease; min-height: 112px; display: block; }
        .programs-wrapper .course-card:hover { transform: translateY(-4px); box-shadow: 0 6px 18px rgba(16,24,40,0.08); text-decoration: none; }
        .programs-wrapper .course-card .course-icon { font-size: 1.6rem; opacity: .95; }
        .programs-wrapper .course-card h6 { margin-bottom: 0.25rem; }
        .programs-wrapper .course-card small { opacity: .92; }

        /* Responsive tweaks */
        @media (max-width: 767.98px) {
            .center-actions-card .d-flex { gap: .6rem; }
            .center-actions-card .action-btn { min-width: 100px; }
        }
    </style>

    <script>
        // Update file names display for one or multiple files
        function updateFileName(input) {
            var fileList = input.files;
            var fileNameDiv = document.getElementById('fileName');
            if (!fileList || fileList.length === 0) {
                fileNameDiv.innerHTML = '<small class="text-muted">No file chosen</small>';
                return;
            }

            var names = Array.from(fileList).map(function(f) {
                var sizeKB = (f.size / 1024).toFixed(1);
                return '<strong>' + f.name + '</strong> <small class="text-muted">(' + sizeKB + ' KB)</small>';
            });

            fileNameDiv.innerHTML = names.join('<br>');
        }

        (function() {
            var uploadArea = document.getElementById('uploadArea');
            var fileInput = document.getElementById('excel_files');

            if (!uploadArea || !fileInput) return;

            ['dragenter', 'dragover'].forEach(function(evt) {
                uploadArea.addEventListener(evt, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    uploadArea.classList.add('drag-over');
                });
            });

            ['dragleave', 'drop'].forEach(function(evt) {
                uploadArea.addEventListener(evt, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    uploadArea.classList.remove('drag-over');
                });
            });

            uploadArea.addEventListener('drop', function(e) {
                var files = e.dataTransfer.files;
                if (!files || files.length === 0) return;

                var dt = new DataTransfer();
                for (var i = 0; i < files.length; i++) {
                    var f = files[i];
                    if (/\.(xlsx|xls)$/i.test(f.name)) {
                        dt.items.add(f);
                    }
                }

                // If no valid files were dropped, keep previous selection
                if (dt.files.length === 0) return;

                fileInput.files = dt.files;
                updateFileName(fileInput);
            });

            // Allow clicking the upload area to open file dialog
            uploadArea.addEventListener('click', function() {
                fileInput.click();
            });

            // If user selects files via file picker
            fileInput.addEventListener('change', function() {
                updateFileName(this);
            });
        })();
    </script>

    <!-- Add Course Modal (Updated with Connected Course) -->
<div class="modal fade" id="addCourseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-white">Add New Course</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">New Course Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-modern" id="new_course_name" placeholder="e.g., P.E" required>
                    <div id="new_course_error" class="text-danger small mt-1 d-none"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Connected To (Main Course) <span class="text-danger">*</span></label>
                    <select class="form-select form-control-modern" id="parent_course_select" required>
                        <option value="">Choose main course...</option>
                        <option value="CAREGIVING NC II – ELDERLY">CAREGIVING NC II – ELDERLY</option>
                        <option value="CARE GIVING NC II">CARE GIVING NC II</option>
                        <option value="HEALTH CARE SERVICES NC II">HEALTH CARE SERVICES NC II</option>
                        <!-- You can make this dynamic later if needed -->
                    </select>
                    <div class="form-text">Students in this course will appear in the selected main course table.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="saveCourseBtn" class="btn btn-modern">
                    <i class="bi bi-plus-circle me-1"></i>Save Course
                </button>
            </div>
        </div>
    </div>
</div>

    <script>
    (function() {
        var targetSelect = null; // Stores which dropdown triggered the "New" button

        // Setup "New" button click for both Add Student and Upload modals
        function setupCourseContainer(containerId) {
            var container = document.getElementById(containerId);
            if (!container) return;

            container.addEventListener('click', function (e) {
                var btn = e.target.closest('.add-new-course-btn');
                if (btn) {
                    var row = btn.closest('.course-row');
                    if (row) {
                        targetSelect = row.querySelector('select[name="course[]"]');
                    }
                    // Clear modal fields
                    document.getElementById('new_course_name').value = '';
                    document.getElementById('parent_course_select').value = '';
                    var errorEl = document.getElementById('new_course_error');
                    errorEl.textContent = '';
                    errorEl.classList.add('d-none');
                }
            });
        }

        // Apply to both places where "New" button exists
        setupCourseContainer('course-container-add');        // Add Student modal
        // If you ever add course selection in upload modal, uncomment:
        // setupCourseContainer('courseSelectionContainer');

        // Save new course with parent connection
        document.getElementById('saveCourseBtn').addEventListener('click', function () {
            var name = document.getElementById('new_course_name').value.trim();
            var parent = document.getElementById('parent_course_select').value;
            var errorEl = document.getElementById('new_course_error');

            // Reset error
            errorEl.classList.add('d-none');
            errorEl.textContent = '';

            if (!name) {
                errorEl.textContent = 'Course name is required.';
                errorEl.classList.remove('d-none');
                return;
            }

            if (!parent) {
                errorEl.textContent = 'Please select a main course to connect to.';
                errorEl.classList.remove('d-none');
                return;
            }

            var token = document.querySelector('meta[name="csrf-token"]').content;

            fetch("{{ route('accounting.courses.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: name,
                    parent_course: parent
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(errData => { throw errData; });
                }
                return response.json();
            })
            .then(data => {
                // Add the new course to ALL course dropdowns
                document.querySelectorAll('select[name="course[]"]').forEach(select => {
                    // Prevent duplicates
                    if ([...select.options].some(opt => opt.value === data.course.name)) return;
                    const option = new Option(data.course.name, data.course.name);
                    select.add(option);
                });

                // Auto-select it in the dropdown that opened the modal
                if (targetSelect) {
                    targetSelect.value = data.course.name;
                }

                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('addCourseModal'));
                modal.hide();

                // Optional: Show success feedback (better than alert)
                const toast = document.createElement('div');
                toast.className = 'alert alert-success position-fixed';
                toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                toast.innerHTML = `<strong>Success!</strong> "${data.course.name}" added and connected to "${parent}".`;
                document.body.appendChild(toast);
                setTimeout(() => toast.remove(), 5000);
            })
            .catch(error => {
                console.error('Course add error:', error);
                let message = 'Failed to add course. Please try again.';
                if (error?.errors?.name?.[0]) {
                    message = error.errors.name[0];
                } else if (error?.message) {
                    message = error.message;
                }
                errorEl.textContent = message;
                errorEl.classList.remove('d-none');
            });
        });

        // Clean up modal backdrops (defensive)
        ['addCourseModal', 'studentDetailsModal'].forEach(modalId => {
            const modalEl = document.getElementById(modalId);
            if (!modalEl) return;

            modalEl.addEventListener('hidden.bs.modal', () => {
                document.body.classList.remove('modal-open');
                document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
            });

            modalEl.querySelectorAll('.btn-close, [data-bs-dismiss="modal"]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                });
            });
        });
    })();
</script>

    @if(session('success'))
    <div class="position-fixed top-0 end-0 p-3" style="z-index:1080">
        <div id="uploadToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">{{ session('upload_success') ? 'Upload Successfully' : session('success') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toastEl = document.getElementById('uploadToast');
            if (!toastEl) return;
            try {
                var t = new bootstrap.Toast(toastEl, { delay: 3000, autohide: true });
                t.show();
            } catch (e) { console.warn('Bootstrap toast unavailable', e); }
        });
    </script>
    <script src="{{ asset('js/accounting.js') }}"></script>
    <script src="{{ asset('js/idle-logout.js') }}"></script>
</body>
</html>