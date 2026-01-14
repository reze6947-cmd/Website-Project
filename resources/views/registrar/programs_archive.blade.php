@extends('layouts.accapp')

@section('title', 'Archived Programs')

@section('content')
<div class="container-fluid">
    <div class="mb-2">
        <div class="row mb-1">
            <div class="col-12">
                <a href="{{ route('admin.programs') }}" class="back-link d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Programs
                </a>
            </div>
        </div>
    </div>

    <div class="page-header-row mb-3">
        <div class="row mb-1">
            <div class="col-12">
                <h1 class="h5 fw-bold text-primary page-title">Archived Programs</h1>
                <p class="text-muted mb-0">Manage archived program records</p>
            </div>
        </div>
    </div>

    <!-- Programs Archive -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <input type="text" class="form-control mb-3" placeholder="Search Programs..." id="searchPrograms">
                <table class="table table-striped table-hover" id="programsTable">
                    <thead class="table-primary">
                        <tr>
                            <th>Name</th>
                            <th>Archived At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($programs as $program)
                        <tr>
                            <td>{{ $program->name }}</td>
                            <td>
                                @if($program->archived_at)
                                    <small>{{ $program->archived_at->format('M d, Y') }}</small><br>
                                    <small class="text-muted">{{ $program->archived_at->format('H:i') }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                    <form action="{{ route('admin.programs.restore', $program->id) }}" method="POST" class="d-inline restore-program-form">
                                        @csrf
                                        <button type="button" class="btn btn-sm btn-outline-success restore-program-btn" data-id="{{ $program->id }}"><i class="bi bi-arrow-counterclockwise me-1"></i> Restore</button>
                                    </form>
                                    <form action="{{ route('admin.programs.destroy', $program->id) }}" method="POST" class="d-inline delete-program-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger delete-program-btn" data-id="{{ $program->id }}">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-end mt-3">
                    {{ $programs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* small highlight used when jumping to a section from Manage pages */
.arch-highlight {
    background-color: #fff9e6;
    box-shadow: 0 0 0 6px rgba(255,193,7,0.16);
    border-radius: 4px;
}
</style>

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
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    let pendingForm = null;

    // Search functionality
    const searchInput = document.getElementById('searchPrograms');
    const table = document.getElementById('programsTable');
    const rows = table.querySelectorAll('tbody tr');

    searchInput.addEventListener('keyup', function () {
        const searchTerm = this.value.toLowerCase();
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            const text = Array.from(cells).map(cell => cell.textContent).join(' ').toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Restore button
    document.querySelectorAll('.restore-program-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            pendingForm = this.closest('form');
            document.getElementById('confirmModalTitle').textContent = 'Restore Program';
            document.getElementById('confirmModalBody').textContent = 'Restore this program?';
            document.getElementById('confirmModalBtn').textContent = 'Restore';
            document.getElementById('confirmModalBtn').className = 'btn btn-primary';
            confirmModal.show();
        });
    });

    // Delete button
    document.querySelectorAll('.delete-program-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            pendingForm = this.closest('form');
            document.getElementById('confirmModalTitle').textContent = 'Delete Program';
            document.getElementById('confirmModalBody').textContent = 'Are you sure you want to permanently delete this program? This action cannot be undone.';
            document.getElementById('confirmModalBtn').textContent = 'Delete';
            document.getElementById('confirmModalBtn').className = 'btn btn-danger';
            confirmModal.show();
        });
    });

    // Confirm button
    document.getElementById('confirmModalBtn').addEventListener('click', function () {
        if (pendingForm) {
            confirmModal.hide();
            pendingForm.submit();
        }
    });
});
</script>
@endsection
