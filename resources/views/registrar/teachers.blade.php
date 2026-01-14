@extends('layouts.accapp')

@section('title', 'Manage Teachers')

@section('content')
<x-loading />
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

    <div class="page-header-row mb-2">
        <div class="row mb-1 w-100">
            <div class="col-12">
                <h1 class="h2 fw-bold text-primary page-title">Manage Teachers</h1>
                <p class="text-muted mb-0" style="font-size: 0.875rem;">Manage teacher records and their batch/program/subject assignments</p>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-12 text-end">
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
                    <i class="bi bi-plus-lg"></i> Add Teacher
                </button>
                <a href="{{ route('admin.teachers.archived') }}" class="btn btn-outline-secondary btn-sm ms-2">View Archived Teachers</a>
            </div>
        </div>
    </div>

    <!-- Teachers Table -->
    <div class="card shadow-sm">
        <div class="card-body p-2 p-md-3">
            <style>
                .teachers-table { border-collapse: collapse; }
                .teachers-table th:nth-child(1), .teachers-table td:nth-child(1) { border-right: 1px solid #dee2e6; width: 18%; min-width: 180px; }
                .teachers-table th:nth-child(2), .teachers-table td:nth-child(2) { border-right: 1px solid #dee2e6; width: 15%; min-width: 150px; }
                .teachers-table th:nth-child(3), .teachers-table td:nth-child(3) { border-right: 1px solid #dee2e6; }
                @media (max-width: 768px) {
                    .table-compact { font-size: 0.85rem !important; }
                    .table-compact td, .table-compact th { padding: 0.4rem !important; }
                    .action-btn-group { flex-direction: column; gap: 0.3rem !important; }
                    .action-btn-group .btn { width: 100%; }
                }
            </style>
            <div style="overflow-x: auto; max-height: 600px; overflow-y: auto;">
                <table class="table table-striped table-hover mb-0 table-compact teachers-table" style="min-width: 700px;">
                    <thead class="table-primary" style="position: sticky; top: 0;">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th style="min-width: 250px;">Batch Assignments</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $teacher)
                        <tr style="vertical-align: middle;">
                            <td><strong>{{ $teacher->name }}</strong></td>
                            <td style="font-size: 0.9rem;">{{ $teacher->email }}</td>
                            <td style="max-width: 350px; overflow-x: auto; overflow-y: hidden; padding: 0.5rem;">
                                @php
                                    $assignments = $teacher->subjectBatches ?? [];
                                    $grouped = [];
                                    foreach($assignments as $assignment) {
                                        $batchKey = $assignment->batch_id;
                                        if (!isset($grouped[$batchKey])) {
                                            $grouped[$batchKey] = [
                                                'batch' => $assignment->batch,
                                                'subjects' => []
                                            ];
                                        }
                                        $grouped[$batchKey]['subjects'][] = $assignment->subject?->name ?? 'Unknown';
                                    }
                                @endphp
                                @if(count($grouped) > 0)
                                    <div style="display: flex; flex-wrap: nowrap; gap: 0.5rem;">
                                        @foreach($grouped as $item)
                                            <span class="badge bg-primary text-white" 
                                                  style="padding: 0.5rem 0.75rem; font-size: 0.85rem; border-radius: 0.4rem; cursor: help; flex-shrink: 0; white-space: nowrap;"
                                                  title="Subjects: {{ implode(', ', $item['subjects']) }}">
                                                {{ $item['batch']?->name ?? 'Unknown Batch' }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted small">No assignments</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="action-btn-group" style="display: flex; gap: 0.2rem; justify-content: center;">
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editTeacherModal" data-teacher-id="{{ $teacher->id }}">
                                        <i class="bi bi-pencil"></i> <span class="d-none d-lg-inline">Edit</span>
                                    </button>
                                    <form action="{{ route('admin.teachers.archive', $teacher->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="button" class="btn btn-sm btn-warning archive-btn" title="Archive (suspend login access)">
                                            <i class="bi bi-archive"></i> <span class="d-none d-lg-inline">Archive</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $teachers->firstItem() ?? 0 }} to {{ $teachers->lastItem() ?? 0 }} of {{ $teachers->total() }} teachers
                </div>
                {{ $teachers->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<!-- Hidden Program-Subject Data -->
<div id="programSubjectsData" style="display: none;">
    @foreach($programs as $program)
        <div data-program-id="{{ $program->id }}">
            @foreach($program->subjects as $subject)
                <span data-subject-id="{{ $subject->id }}" data-subject-name="{{ $subject->name }}"></span>
            @endforeach
        </div>
    @endforeach
</div>

<!-- Add Teacher Modal -->
<div class="modal fade" id="addTeacherModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('admin.teachers.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Basic Information</h6>
                        <div class="mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Login Credentials</h6>
                        <div class="mb-3">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="password" id="addTeacherPassword" class="form-control @error('password') is-invalid @enderror" required>
                                <button type="button" class="btn btn-outline-secondary" id="addTeacherGenerateBtn">Generate</button>
                                <button type="button" class="btn btn-outline-secondary" id="addTeacherToggleBtn"><i class="bi bi-eye"></i></button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Repeat Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" id="addTeacherPasswordConfirm" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Assign to Batch → Program → Subjects <small class="text-muted">(Optional)</small></h6>
                        <div id="addTeacherAssignmentRows">
                            <div class="text-center text-muted py-4 standby-message">
                                <i class="bi bi-info-circle fs-1 mb-3 text-primary"></i>
                                <p>No assignments added yet.<br><small>You can add them now or later.</small></p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addAssignmentRow('add')">
                            <i class="bi bi-plus-circle"></i> Add Assignment
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Teacher</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Teacher Modal -->
<div class="modal fade" id="editTeacherModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="editTeacherId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Basic Information</h6>
                        <div class="mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="editTeacherName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="editTeacherEmail" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Change Password (Optional)</h6>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="editTeacherPassword" class="form-control" placeholder="Leave blank to keep current">
                                <button type="button" class="btn btn-outline-secondary" id="editTeacherGenerateBtn">Generate</button>
                                <button type="button" class="btn btn-outline-secondary" id="editTeacherToggleBtn"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Repeat Password</label>
                            <input type="password" name="password_confirmation" id="editTeacherPasswordConfirm" class="form-control">
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Assign to Batch → Program → Subjects</h6>
                        <div id="editTeacherAssignmentRows">
                            <div class="text-center text-muted py-4 standby-message">
                                <i class="bi bi-info-circle fs-1 mb-3 text-primary"></i>
                                <p>Loading assignments...</p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addAssignmentRow('edit')">
                            <i class="bi bi-plus-circle"></i> Add Assignment
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Confirm Archive Modal -->
<div class="modal fade" id="confirmArchiveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Archive</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to archive this teacher?<br>
                <small class="text-muted">This will suspend their login access.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="confirmArchiveBtn">Archive</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Program → Subjects mapping
    const programSubjects = {};
    document.querySelectorAll('#programSubjectsData [data-program-id]').forEach(el => {
        const pid = el.dataset.programId;
        programSubjects[pid] = [];
        el.querySelectorAll('[data-subject-id]').forEach(sub => {
            programSubjects[pid].push({
                id: parseInt(sub.dataset.subjectId),
                name: sub.dataset.subjectName
            });
        });
    });

    function createAssignmentRow() {
        return `
            <div class="assignment-row card p-3 mb-3 border position-relative">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Batch <span class="text-danger">*</span></label>
                        <select class="form-select batch-select" required>
                            <option value="">-- Select Batch --</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Program <span class="text-danger">*</span></label>
                        <select class="form-select program-select" required>
                            <option value="">-- Select Batch First --</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-danger btn-sm remove-row w-100">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <label class="form-label">Subjects <span class="text-danger">(Select at least one)</span></label>
                        <div class="subjects-checkboxes border rounded p-3" style="max-height: 200px; overflow-y: auto; background: #f8f9fa; min-height: 80px;">
                            <p class="text-muted small">Select a batch and program first to see subjects</p>
                        </div>
                        <div class="alert alert-danger mt-2 subject-required-alert" style="display: none;">
                            Please select at least one subject for this assignment.
                        </div>
                        <div class="alert alert-warning mt-2 duplicate-warning" style="display: none;">
                            <strong>Warning:</strong> This Batch + Program combination is already assigned.
                        </div>
                    </div>
                </div>
            </div>`;
    }

    window.addAssignmentRow = function(type) {
        const container = document.getElementById(type + 'TeacherAssignmentRows');
        container.insertAdjacentHTML('beforeend', createAssignmentRow());
        updateStandbyMessage(container);
        validateAssignments(container);
    };

    function getAssignmentKey(row) {
        const batchId = row.querySelector('.batch-select')?.value || '';
        const programId = row.querySelector('.program-select')?.value || '';
        return batchId && programId ? `${batchId}-${programId}` : null;
    }

    function validateAssignments(container) {
        const rows = container.querySelectorAll('.assignment-row');
        const keysSeen = new Set();
        let hasError = false;

        rows.forEach(row => {
            const key = getAssignmentKey(row);
            const duplicateWarning = row.querySelector('.duplicate-warning');
            const subjectAlert = row.querySelector('.subject-required-alert');
            const checkboxes = row.querySelectorAll('input[name="assignments[]"]');
            const hasSubjectChecked = Array.from(checkboxes).some(cb => cb.checked);

            if (key && keysSeen.has(key)) {
                duplicateWarning.style.display = 'block';
                hasError = true;
            } else {
                duplicateWarning.style.display = 'none';
                if (key) keysSeen.add(key);
            }

            if (checkboxes.length > 0 && !hasSubjectChecked) {
                subjectAlert.style.display = 'block';
                hasError = true;
            } else {
                subjectAlert.style.display = 'none';
            }
        });

        const modal = container.closest('.modal');
        const submitBtn = modal?.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = hasError;
        }
    }

    async function loadPrograms(batchSelect) {
        const row = batchSelect.closest('.assignment-row');
        const programSelect = row.querySelector('.program-select');
        const subjectsDiv = row.querySelector('.subjects-checkboxes');

        programSelect.innerHTML = '<option value="">-- Select Program --</option>';
        programSelect.disabled = true;
        subjectsDiv.innerHTML = '<p class="text-muted small">Loading programs...</p>';

        const batchId = batchSelect.value;
        if (!batchId) {
            programSelect.innerHTML = '<option value="">-- Select Batch First --</option>';
            subjectsDiv.innerHTML = '<p class="text-muted small">Select a batch first</p>';
            validateAssignments(row.closest('[id$="AssignmentRows"]'));
            return;
        }

        try {
            const response = await fetch(`/admin/programs/by-batch/${batchId}`);
            const programs = await response.json();

            programSelect.innerHTML = '<option value="">-- Select Program --</option>';
            programs.forEach(p => {
                const option = document.createElement('option');
                option.value = p.id;
                option.textContent = p.name;
                programSelect.appendChild(option);
            });
            programSelect.disabled = false;
            subjectsDiv.innerHTML = '<p class="text-muted small">Now select a program to load subjects</p>';
        } catch (err) {
            subjectsDiv.innerHTML = '<p class="text-danger small">Failed to load programs.</p>';
        }

        validateAssignments(row.closest('[id$="AssignmentRows"]'));
    }

    function updateSubjects(row, programId) {
        const subjectsDiv = row.querySelector('.subjects-checkboxes');
        const batchSelect = row.querySelector('.batch-select');
        const batchId = batchSelect.value;

        if (!programId || !batchId) {
            subjectsDiv.innerHTML = '<p class="text-muted small">Select a program to load subjects</p>';
            validateAssignments(row.closest('[id$="AssignmentRows"]'));
            return;
        }

        const subjects = programSubjects[programId] || [];
        if (subjects.length === 0) {
            subjectsDiv.innerHTML = '<p class="text-muted small">No subjects available for this program</p>';
            validateAssignments(row.closest('[id$="AssignmentRows"]'));
            return;
        }

        subjectsDiv.innerHTML = subjects.map(s => `
            <div class="form-check">
                <input class="form-check-input subject-checkbox" type="checkbox" name="assignments[]" value="${batchId}:${s.id}" id="subject-${batchId}-${programId}-${s.id}">
                <label class="form-check-label" for="subject-${batchId}-${programId}-${s.id}">
                    ${s.name}
                </label>
            </div>
        `).join('');

        validateAssignments(row.closest('[id$="AssignmentRows"]'));
    }

    function updateStandbyMessage(container) {
        const rows = container.querySelectorAll('.assignment-row');
        const standby = container.querySelector('.standby-message');

        if (rows.length === 0 && !standby) {
            container.innerHTML = `
                <div class="text-center text-muted py-4 standby-message">
                    <i class="bi bi-info-circle fs-1 mb-3 text-primary"></i>
                    <p>No assignments added yet.<br><small>You can add them now or later.</small></p>
                </div>`;
        } else if (rows.length > 0 && standby) {
            standby.remove();
        }
    }

    // Event Listeners
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('batch-select')) {
            loadPrograms(e.target);
        }
        if (e.target.classList.contains('program-select')) {
            const row = e.target.closest('.assignment-row');
            updateSubjects(row, e.target.value);
        }
        if (e.target.classList.contains('subject-checkbox')) {
            validateAssignments(e.target.closest('[id$="AssignmentRows"]'));
        }
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            const row = e.target.closest('.assignment-row');
            const container = row.closest('[id$="AssignmentRows"]');
            row.remove();
            validateAssignments(container);
            updateStandbyMessage(container);
        }
    });

    // ==================== EDIT MODAL LOADING (FIXED) ====================
    document.getElementById('editTeacherModal').addEventListener('show.bs.modal', async function(e) {
        const teacherId = e.relatedTarget.dataset.teacherId;

        try {
            const response = await fetch(`/admin/teachers/${teacherId}`, { headers: { 'Accept': 'application/json' } });
            const data = await response.json();

            document.getElementById('editTeacherId').value = data.teacher.id;
            document.getElementById('editTeacherName').value = data.teacher.name;
            document.getElementById('editTeacherEmail').value = data.teacher.email;

            const container = document.getElementById('editTeacherAssignmentRows');
            container.innerHTML = '';

            if (data.assignments.length === 0) {
                updateStandbyMessage(container);
                this.querySelector('form').action = `/admin/teachers/${data.teacher.id}`;
                return;
            }

            // Group assignments by batch + program
            const grouped = {};
            data.assignments.forEach(a => {
                const key = `${a.batch_id}-${a.program_id || 'null'}`;
                if (!grouped[key]) grouped[key] = { batch_id: a.batch_id, program_id: a.program_id, subjects: [] };
                grouped[key].subjects.push(a.subject_id);
            });

            // Create rows one by one and populate them sequentially
            for (const g of Object.values(grouped)) {
                container.insertAdjacentHTML('beforeend', createAssignmentRow());
                const row = container.lastElementChild;
                const batchSelect = row.querySelector('.batch-select');
                const programSelect = row.querySelector('.program-select');

                // Set batch
                batchSelect.value = g.batch_id;

                // Load programs for this batch
                await loadPrograms(batchSelect);

                // Now set program (if exists)
                if (g.program_id) {
                    programSelect.value = g.program_id;
                    updateSubjects(row, g.program_id);

                    // Small delay to ensure subjects are rendered
                    await new Promise(resolve => setTimeout(resolve, 100));

                    // Check the correct subject checkboxes
                    g.subjects.forEach(sid => {
                        const checkbox = row.querySelector(`input[value="${g.batch_id}:${sid}"]`);
                        if (checkbox) checkbox.checked = true;
                    });
                }

                validateAssignments(container);
            }

            updateStandbyMessage(container);
            this.querySelector('form').action = `/admin/teachers/${data.teacher.id}`;

        } catch (err) {
            console.error('Error loading teacher data:', err);
            alert('Failed to load teacher assignments.');
        }
    });

    // Password Generator (fixed loop)
    function generatePassword() {
        const chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
        let pwd = '';
        for (let i = 0; i < 12; i++) {  // Fixed: was "i = 12"
            pwd += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return pwd;
    }

    document.getElementById('addTeacherGenerateBtn')?.addEventListener('click', () => {
        const pwd = generatePassword();
        document.getElementById('addTeacherPassword').value = pwd;
        document.getElementById('addTeacherPasswordConfirm').value = pwd;
    });

    document.getElementById('editTeacherGenerateBtn')?.addEventListener('click', () => {
        const pwd = generatePassword();
        document.getElementById('editTeacherPassword').value = pwd;
        document.getElementById('editTeacherPasswordConfirm').value = pwd;
    });

    // Toggle Password Visibility
    ['addTeacherToggleBtn', 'editTeacherToggleBtn'].forEach(id => {
        document.getElementById(id)?.addEventListener('click', function() {
            const inputGroup = this.closest('.input-group');
            const passwordField = inputGroup.querySelector('input');
            const confirmField = document.getElementById(this.id.includes('add') ? 'addTeacherPasswordConfirm' : 'editTeacherPasswordConfirm');
            const isPassword = passwordField.type === 'password';
            passwordField.type = isPassword ? 'text' : 'password';
            if (confirmField) confirmField.type = isPassword ? 'text' : 'password';
            this.querySelector('i').classList.toggle('bi-eye', !isPassword);
            this.querySelector('i').classList.toggle('bi-eye-slash', isPassword);
        });
    });

    // Archive Confirmation
    let archiveForm = null;
    document.addEventListener('click', e => {
        if (e.target.closest('.archive-btn')) {
            e.preventDefault();
            archiveForm = e.target.closest('form');
            const modal = new bootstrap.Modal(document.getElementById('confirmArchiveModal'));
            modal.show();
        }
    });

    document.getElementById('confirmArchiveBtn')?.addEventListener('click', () => {
        if (archiveForm) archiveForm.submit();
    });
});
</script>
@endpush

@endsection