@extends('layouts.accapp')

@section('title', 'Archived Students')

@section('content')
<div class="container-fluid">
    <div class="mb-2">
        <div class="row mb-1">
            <div class="col-12">
                <a href="{{ route('admin.students') }}" class="back-link d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Students
                </a>
            </div>
        </div>
    </div>

    <div class="page-header-row mb-3">
        <div class="row mb-1">
            <div class="col-12">
                <h1 class="h5 fw-bold text-primary page-title">Archived Students</h1>
                <p class="text-muted mb-0">Manage archived student records</p>
            </div>
        </div>
    </div>

    <!-- Students Archive -->
    <div class="mb-5" id="students">
        <h4 class="mb-3">Students</h4>
        <input type="text" class="form-control mb-3 form-control-sm" placeholder="Search Students..." id="searchStudents">
        <div class="card shadow-sm">
            <div class="card-body p-2 p-md-3">
                <style>
                    .archive-table { border-collapse: collapse; }
                    .archive-table th:nth-child(1), .archive-table td:nth-child(1) { border-right: 1px solid #dee2e6; width: 18%; min-width: 180px; }
                    .archive-table th:nth-child(2), .archive-table td:nth-child(2) { border-right: 1px solid #dee2e6; width: 12%; min-width: 100px; }
                    .archive-table th:nth-child(3), .archive-table td:nth-child(3) { border-right: 1px solid #dee2e6; width: 12%; min-width: 100px; }
                    .archive-table th:nth-child(4), .archive-table td:nth-child(4) { border-right: 1px solid #dee2e6; width: 12%; min-width: 100px; }
                    .archive-table th:nth-child(5), .archive-table td:nth-child(5) { border-right: 1px solid #dee2e6; width: 10%; min-width: 80px; }
                    .archive-table th:nth-child(6), .archive-table td:nth-child(6) { border-right: 1px solid #dee2e6; width: 15%; min-width: 150px; }
                    .archive-table th:nth-child(7), .archive-table td:nth-child(7) { border-right: 1px solid #dee2e6; width: 10%; min-width: 120px; }
                    .archive-table th:nth-child(8), .archive-table td:nth-child(8) { width: 11%; }

                    @media (max-width: 768px) {
                        .table-compact { font-size: 0.85rem !important; }
                        .table-compact td, .table-compact th { padding: 0.4rem !important; }
                        .action-btn-group { flex-direction: column; gap: 0.3rem !important; }
                        .action-btn-group .btn { width: 100%; }
                    }
                </style>
                <div style="overflow-x: auto;">
                    <table class="table table-striped table-hover mb-0 table-compact archive-table" id="studentsTable" style="min-width: 1000px;">
                        <thead class="table-primary" style="position: sticky; top: 0;">
                            <tr>
                                <th>Name</th>
                                <th>Student No.</th>
                                <th>Batch</th>
                                <th>Program</th>
                                <th>Class Time</th>
                                <th>Email</th>
                                <th>Archived At</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                            <tr style="vertical-align: middle;">
                                <td><strong>{{ $student->name }}</strong></td>
                                <td>{{ $student->student_no ?? '-' }}</td>
                                <td>
                                    @if($student->batch)
                                        <span class="badge bg-primary">{{ $student->batch->name }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($student->program_id && $student->program)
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
                                <td style="font-size: 0.9rem;">{{ $student->email ?? '-' }}</td>
                                <td>
                                    @if($student->archived_at)
                                        <small>{{ $student->archived_at->format('M d, Y') }}</small><br>
                                        <small class="text-muted">{{ $student->archived_at->format('H:i') }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="action-btn-group d-flex gap-1 justify-content-center flex-wrap">
                                        <!-- Restore Button -->
                                        <form action="{{ route('admin.students.restore', $student->id) }}" method="POST" class="d-inline restore-student-form">
                                            @csrf
                                            <button type="button" class="btn btn-sm btn-outline-success restore-student-btn">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                            </button>
                                        </form>

                                        <!-- Permanent Delete Button -->
                                        <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="d-inline delete-student-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger delete-student-btn" title="Permanently Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $students->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Modal (Shared for Restore & Delete) -->
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalTitle">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="confirmModalBody">
                Are you sure?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmModalBtn">Confirm</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('confirmModal');
    const modal = new bootstrap.Modal(modalElement);
    const modalTitle = document.getElementById('confirmModalTitle');
    const modalBody = document.getElementById('confirmModalBody');
    const confirmBtn = document.getElementById('confirmModalBtn');

    let formToSubmit = null;

    // Search functionality
    const searchInput = document.getElementById('searchStudents');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#studentsTable tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }

    // Handle Restore
    document.addEventListener('click', function (e) {
        if (e.target.closest('.restore-student-btn')) {
            e.preventDefault();
            formToSubmit = e.target.closest('.restore-student-form');
            modalTitle.textContent = 'Restore Student';
            modalBody.textContent = 'Are you sure you want to restore this student?';
            confirmBtn.textContent = 'Restore';
            confirmBtn.className = 'btn btn-success';
            modal.show();
        }

        // Handle Permanent Delete
        if (e.target.closest('.delete-student-btn')) {
            e.preventDefault();
            formToSubmit = e.target.closest('.delete-student-form');
            modalTitle.textContent = 'Permanently Delete Student';
            modalBody.innerHTML = '<strong>Warning:</strong> This action cannot be undone. The student will be permanently deleted.';
            confirmBtn.textContent = 'Delete Permanently';
            confirmBtn.className = 'btn btn-danger';
            modal.show();
        }
    });

    confirmBtn.addEventListener('click', function () {
        if (formToSubmit) {
            modal.hide();
            formToSubmit.submit();
        }
    });

    // Disable button on submit
    document.querySelectorAll('#studentsTable form').forEach(form => {
        form.addEventListener('submit', () => {
            form.querySelector('button').disabled = true;
        });
    });
});
</script>
@endsection