@extends('layouts.accapp')

@section('title', 'Archived Teachers')

@section('content')
<div class="container-fluid">
    <div class="mb-2">
        <div class="row mb-1">
            <div class="col-12">
                <a href="{{ route('admin.teachers') }}" class="back-link d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Teachers
                </a>
            </div>
        </div>
    </div>

    <div class="page-header-row mb-3">
        <div class="row mb-1">
            <div class="col-12">
                <h1 class="h5 fw-bold text-primary page-title">Archived Teachers</h1>
                <p class="text-muted mb-0">These accounts are suspended and cannot log in</p>
            </div>
        </div>
    </div>

    <!-- Teachers Archive -->
    <div class="mb-5" id="teachers">
        <h4 class="mb-3">Teachers</h4>
        <input type="text" class="form-control mb-3" placeholder="Search Teachers..." id="searchTeachers">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="teachersTable">
                <thead class="table-primary">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Archived At</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                    <tr>
                        <td>{{ $teacher->name }}</td>
                        <td>{{ $teacher->email }}</td>
                        <td>
                            @if($teacher->archived_at)
                                <small>{{ $teacher->archived_at->format('M d, Y') }}</small><br>
                                <small class="text-muted">{{ $teacher->archived_at->format('H:i') }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <form action="{{ route('admin.teachers.restore', $teacher->id) }}" method="POST" class="d-inline restore-teacher-form">
                                    @csrf
                                    <button type="button" class="btn btn-sm btn-outline-success restore-teacher-btn">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                    </button>
                                </form>
                                <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST" class="d-inline delete-teacher-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger delete-teacher-btn">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-end mt-3">
                {{ $teachers->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<!-- Confirm Modal -->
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
                <button type="button" class="btn btn-primary" id="confirmModalBtn">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Search
    const searchInput = document.getElementById('searchTeachers');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const filter = this.value.toLowerCase();
            document.querySelectorAll('#teachersTable tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        });
    }

    // Confirmation modal
    const modalElement = document.getElementById('confirmModal');
    const modal = new bootstrap.Modal(modalElement);
    const modalTitle = document.getElementById('confirmModalTitle');
    const modalBody = document.getElementById('confirmModalBody');
    const confirmBtn = document.getElementById('confirmModalBtn');

    let formToSubmit = null;

    document.addEventListener('click', function (e) {
        if (e.target.closest('.restore-teacher-btn')) {
            e.preventDefault();
            formToSubmit = e.target.closest('.restore-teacher-form');
            modalTitle.textContent = 'Restore Teacher';
            modalBody.innerHTML = 'Are you sure you want to restore this teacher?<br><small class="text-muted">They will regain login access.</small>';
            confirmBtn.textContent = 'Restore';
            confirmBtn.className = 'btn btn-success';
            modal.show();
        }

        if (e.target.closest('.delete-teacher-btn')) {
            e.preventDefault();
            formToSubmit = e.target.closest('.delete-teacher-form');
            modalTitle.textContent = 'Delete Teacher Permanently';
            modalBody.textContent = 'Are you sure you want to permanently delete this teacher? This action cannot be undone.';
            confirmBtn.textContent = 'Delete';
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
});
</script>
@endsection