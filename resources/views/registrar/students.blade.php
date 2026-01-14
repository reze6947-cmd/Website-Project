@extends('layouts.accapp')

@section('title', 'Students')

@section('content')
<div class="container-fluid">
    <div class="mb-2">
        <div class="row mb-1">
            <div class="col-12">
                <a href="{{ route('admin.dashboard') }}" class="back-link d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="page-header-row mb-3">
        <div class="row mb-1 w-100">
            <div class="col-12">
                <h1 class="h2 fw-bold text-primary page-title">Manage Students</h1>
                <p class="text-muted mb-0" style="font-size: 0.875rem;">Manage student records and batches</p>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-12 text-right">
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                    <i class="bi bi-plus-lg"></i> Add Student
                </button>
                <a href="{{ route('admin.students.archived') }}" class="btn btn-outline-secondary btn-sm ms-2">
                    View Archived Students
                </a>
            </div>
        </div>
    </div>

    <!-- Add Student Modal -->
    <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('admin.students.store') }}">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addStudentModalLabel">Add New Student</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Student Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="Enter student name" value="{{ old('name') }}" required minlength="2">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Student No.</label>
                            <input type="text" name="student_no" class="form-control @error('student_no') is-invalid @enderror" 
                                   placeholder="e.g. 2023-001 or S12345" value="{{ old('student_no') }}">
                            @error('student_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Batch <span class="text-danger">*</span></label>
                            <select name="batch_id" class="form-select @error('batch_id') is-invalid @enderror" required>
                                <option value="">Select Batch</option>
                                @foreach($batches as $batch)
                                    <option value="{{ $batch->id }}" {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                                        {{ $batch->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('batch_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Program / Qualification (optional)</label>
                            <select name="program_id" class="form-select @error('program_id') is-invalid @enderror">
                                <option value="">-- Select Program --</option>
                                @foreach($programs as $program)
                                    <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>
                                        {{ $program->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('program_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Class Schedule (optional)</label>
                            <select name="class_time" class="form-select @error('class_time') is-invalid @enderror">
                                <option value="">-- Select Class Schedule --</option>
                                <option value="AM" {{ old('class_time') == 'AM' ? 'selected' : '' }}>AM</option>
                                <option value="PM" {{ old('class_time') == 'PM' ? 'selected' : '' }}>PM</option>
                                <option value="M-W-F" {{ old('class_time') == 'M-W-F' ? 'selected' : '' }}>M-W-F</option>
                                <option value="Saturday Class" {{ old('class_time') == 'Saturday Class' ? 'selected' : '' }}>Saturday Class</option>
                                <option value="Sunday Class" {{ old('class_time') == 'Sunday Class' ? 'selected' : '' }}>Sunday Class</option>
                                <option value="Sat & Sun Class" {{ old('class_time') == 'Sat & Sun Class' ? 'selected' : '' }}>Sat & Sun Class</option>
                            </select>
                            @error('class_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   placeholder="Enter email address" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Student</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-3 p-3 shadow-sm">
        <div class="row align-items-center">
            <div class="col-md-6">
                <form method="GET" class="mb-0">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control form-control-sm"
                               placeholder="Search by name, student no., batch, program, class schedule, or email..."
                               value="{{ request('search') }}">
                        <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i> Search</button>
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-md-end mt-2 mt-md-0">
                <form method="GET" class="mb-0">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    <select name="batch" class="form-select form-select-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
                        <option value="">-- All Batches --</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ request('batch') == $batch->id ? 'selected' : '' }}>
                                {{ $batch->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </div>

    <!-- Students Table -->
    <div class="card shadow-sm">
        <div class="card-body p-2 p-md-3">
            <style>
                .students-table { border-collapse: collapse; }
                .students-table th:nth-child(1), .students-table td:nth-child(1) { border-right: 1px solid #dee2e6; width: 18%; min-width: 180px; }
                .students-table th:nth-child(2), .students-table td:nth-child(2) { border-right: 1px solid #dee2e6; width: 12%; min-width: 100px; }
                .students-table th:nth-child(3), .students-table td:nth-child(3) { border-right: 1px solid #dee2e6; width: 12%; min-width: 100px; }
                .students-table th:nth-child(4), .students-table td:nth-child(4) { border-right: 1px solid #dee2e6; width: 12%; min-width: 150px; }
                .students-table th:nth-child(5), .students-table td:nth-child(5) { border-right: 1px solid #dee2e6; width: 12%; min-width: 120px; }
                .students-table th:nth-child(6), .students-table td:nth-child(6) { border-right: 1px solid #dee2e6; }
                @media (max-width: 768px) {
                    .table-compact { font-size: 0.85rem !important; }
                    .table-compact td, .table-compact th { padding: 0.4rem !important; }
                    .action-btn-group { flex-direction: column; gap: 0.3rem !important; }
                    .action-btn-group .btn { width: 100%; }
                }
            </style>
            <div style="overflow-x: auto; max-height: 600px; overflow-y: auto;">
                <table class="table table-striped table-hover mb-0 table-compact students-table" id="studentsTable" style="min-width: 900px;">
                    <thead class="table-primary" style="position: sticky; top: 0;">
                        <tr>
                            <th>Name</th>
                            <th>Student No.</th>
                            <th>Batch</th>
                            <th style="min-width: 150px;">Program</th>
                            <th style="min-width: 120px;">Class Schedule</th>
                            <th style="min-width: 150px;">Email</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students->sortBy('name') as $student)
                            <tr style="vertical-align: middle;">
                                <td><strong>{{ $student->name }}</strong></td>
                                <td>{{ $student->student_no ?? '-' }}</td>
                                <td><span class="badge bg-primary">{{ $student->batch ? $student->batch->name : 'N/A' }}</span></td>
                                <td>
                                    @if($student->program)
                                        <span class="badge bg-secondary">{{ $student->program->name }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($student->class_time)
                                        <span class="badge bg-info">{{ $student->class_time }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td style="font-size: 0.9rem;">{{ $student->email }}</td>
                                <td class="text-center">
                                    <div class="action-btn-group d-flex gap-1 justify-content-center flex-wrap">
                                        <a href="{{ route('admin.students.grades', $student->id) }}"
                                           class="btn btn-sm btn-info" title="View Grades">
                                            <i class="bi bi-eye"></i> <span class="d-none d-lg-inline">Grades</span>
                                        </a>

                                        @if(auth()->guard('hr')->check())
                                            <a href="{{ route('admin.students.grades.pdf', $student->id) }}"
                                               class="btn btn-sm btn-outline-success pdf-download"
                                               data-student-id="{{ $student->id }}"
                                               data-student-no="{{ $student->student_no ?? '' }}"
                                               title="Download Grades PDF">
                                                <i class="bi bi-file-pdf pdf-icon"></i> <span class="d-none d-lg-inline">PDF</span>
                                            </a>
                                        @endif

                                        <button type="button" class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editStudentModal{{ $student->id }}"
                                                title="Edit Student">
                                            <i class="bi bi-pencil"></i> <span class="d-none d-lg-inline">Edit</span>
                                        </button>

                                        <form action="{{ route('admin.students.archive', $student->id) }}" method="POST" class="d-inline archive-student-form">
                                            @csrf
                                            @method('POST')
                                            <button type="button" class="btn btn-sm btn-warning archive-student-btn" title="Archive Student">
                                                <i class="bi bi-archive"></i> <span class="d-none d-lg-inline">Archive</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Student Modal -->
                            <div class="modal fade" id="editStudentModal{{ $student->id }}" tabindex="-1"
                                 aria-labelledby="editStudentModalLabel{{ $student->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form method="POST" action="{{ route('admin.students.update', $student->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editStudentModalLabel{{ $student->id }}">
                                                    Edit Student: {{ $student->name }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Name <span class="text-danger">*</span></label>
                                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                                           value="{{ old('name', $student->name) }}" required minlength="2">
                                                    @error('name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Student No.</label>
                                                    <input type="text" name="student_no" class="form-control @error('student_no') is-invalid @enderror"
                                                           value="{{ old('student_no', $student->student_no ?? '') }}">
                                                    @error('student_no')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Batch <span class="text-danger">*</span></label>
                                                    <select name="batch_id" class="form-select @error('batch_id') is-invalid @enderror" required>
                                                        <option value="">-- Select Batch --</option>
                                                        @foreach($batches as $batch)
                                                            <option value="{{ $batch->id }}"
                                                                    {{ old('batch_id', $student->batch_id) == $batch->id ? 'selected' : '' }}>
                                                                {{ $batch->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('batch_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Program (optional)</label>
                                                    <select name="program_id" class="form-select @error('program_id') is-invalid @enderror">
                                                        <option value="">-- Select Program --</option>
                                                        @foreach($programs as $program)
                                                            <option value="{{ $program->id }}"
                                                                    {{ old('program_id', $student->program_id ?? '') == $program->id ? 'selected' : '' }}>
                                                                {{ $program->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('program_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Class Schedule (optional)</label>
                                                    <select name="class_time" class="form-select @error('class_time') is-invalid @enderror">
                                                        <option value="">-- Select --</option>
                                                        <option value="AM" {{ old('class_time', $student->class_time) == 'AM' ? 'selected' : '' }}>AM</option>
                                                        <option value="PM" {{ old('class_time', $student->class_time) == 'PM' ? 'selected' : '' }}>PM</option>
                                                        <option value="M-W-F" {{ old('class_time', $student->class_time) == 'M-W-F' ? 'selected' : '' }}>M-W-F</option>
                                                        <option value="Saturday Class" {{ old('class_time', $student->class_time) == 'Saturday Class' ? 'selected' : '' }}>Saturday Class</option>
                                                        <option value="Sunday Class" {{ old('class_time', $student->class_time) == 'Sunday Class' ? 'selected' : '' }}>Sunday Class</option>
                                                        <option value="Sat & Sun Class" {{ old('class_time', $student->class_time) == 'Sat & Sun Class' ? 'selected' : '' }}>Sat & Sun Class</option>
                                                    </select>
                                                    @error('class_time')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                                           value="{{ old('email', $student->email) }}" required>
                                                    @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2" style="font-size: 0.75rem;">
                <div class="text-muted">
                    Showing {{ $students->firstItem() ?? 0 }} to {{ $students->lastItem() ?? 0 }} of {{ $students->total() }}
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ $students->previousPageUrl() ?? '#' }}"
                       class="btn btn-sm btn-secondary {{ $students->onFirstPage() ? 'disabled' : '' }}">Prev</a>
                    <div class="text-muted">Page {{ $students->currentPage() }} of {{ $students->lastPage() }}</div>
                    <a href="{{ $students->nextPageUrl() ?? '#' }}"
                       class="btn btn-sm btn-primary {{ $students->hasMorePages() ? '' : 'disabled' }}">Next</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PDF Progress Modal -->
<div class="modal fade" id="pdfProgressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content p-3">
            <div class="modal-body text-center">
                <div class="mb-2">Generating PDF — please wait</div>
                <div class="progress" style="height:10px;">
                    <div class="progress-bar" role="progressbar" style="width:0%" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="mt-2"><small id="pdfProgressText">0%</small></div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal for Archive -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalTitle">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="confirmModalBody">
                Are you sure you want to perform this action?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="confirmModalBtn">Confirm</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Keep modal open on validation error
    @if($errors->any())
        const addModal = document.getElementById('addStudentModal');
        if (addModal) {
            const bsModal = new bootstrap.Modal(addModal);
            bsModal.show();
        }
    @endif

    // PDF Download with progress bar
    function extractFilename(header) {
        if (!header) return null;
        const match = /filename\*?=(?:UTF-8'')?"?([^";]+)/i.exec(header);
        return match && match[1] ? decodeURIComponent(match[1].replace(/"/g, '')) : null;
    }

    const pdfButtons = document.querySelectorAll('.pdf-download');
    const pdfModal = document.getElementById('pdfProgressModal');
    if (pdfModal) {
        const progressBar = pdfModal.querySelector('.progress-bar');
        const progressText = pdfModal.querySelector('#pdfProgressText');
        const bsModal = new bootstrap.Modal(pdfModal, { backdrop: 'static', keyboard: false });

        pdfButtons.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const url = this.href;
                const studentNo = this.dataset.studentNo || '';
                const studentId = this.dataset.studentId;

                this.classList.add('disabled');
                const icon = this.querySelector('.pdf-icon');
                if (icon) icon.classList.add('bi-spinner', 'bi-spin');

                progressBar.style.width = '0%';
                progressText.textContent = '0%';
                bsModal.show();

                let fakeInterval = null;

                const xhr = new XMLHttpRequest();
                xhr.open('GET', url, true);
                xhr.responseType = 'blob';

                xhr.onprogress = function (event) {
                    if (event.lengthComputable) {
                        const percent = Math.round((event.loaded / event.total) * 100);
                        progressBar.style.width = percent + '%';
                        progressText.textContent = percent + '%';
                    } else if (!fakeInterval) {
                        let val = 0;
                        fakeInterval = setInterval(() => {
                            val = Math.min(90, val + Math.random() * 6);
                            progressBar.style.width = val + '%';
                            progressText.textContent = Math.floor(val) + '%';
                        }, 400);
                    }
                };

                xhr.onload = function () {
                    if (fakeInterval) clearInterval(fakeInterval);

                    let filename = extractFilename(xhr.getResponseHeader('Content-Disposition')) ||
                                   `grades-${studentNo || studentId}.pdf`;

                    const blob = xhr.response;
                    const blobUrl = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = blobUrl;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    URL.revokeObjectURL(blobUrl);

                    progressBar.style.width = '100%';
                    progressText.textContent = '100%';

                    setTimeout(() => {
                        bsModal.hide();
                        btn.classList.remove('disabled');
                        if (icon) icon.classList.remove('bi-spinner', 'bi-spin');
                    }, 500);
                };

                xhr.onerror = function () {
                    if (fakeInterval) clearInterval(fakeInterval);
                    progressText.textContent = 'Failed';
                    progressBar.classList.add('bg-danger');
                    setTimeout(() => {
                        bsModal.hide();
                        btn.classList.remove('disabled');
                        if (icon) icon.classList.remove('bi-spinner', 'bi-spin');
                        progressBar.classList.remove('bg-danger');
                    }, 1200);
                };

                xhr.send();
            });
        });
    }

    // Archive confirmation modal
    const confirmModalEl = document.getElementById('confirmModal');
    if (confirmModalEl) {
        const confirmModal = new bootstrap.Modal(confirmModalEl);
        let formToSubmit = null;

        document.addEventListener('click', function (e) {
            const archiveBtn = e.target.closest('.archive-student-btn');
            if (archiveBtn) {
                e.preventDefault();
                formToSubmit = archiveBtn.closest('form');
                document.getElementById('confirmModalTitle').textContent = 'Archive Student';
                document.getElementById('confirmModalBody').innerHTML =
                    'Are you sure you want to archive this student?<br>They will be moved to the archived list.';
                document.getElementById('confirmModalBtn').textContent = 'Archive';
                document.getElementById('confirmModalBtn').className = 'btn btn-warning';
                confirmModal.show();
            }
        });

        document.getElementById('confirmModalBtn')?.addEventListener('click', function () {
            if (formToSubmit) formToSubmit.submit();
        });
    }
});
</script>
@endpush

@endsection