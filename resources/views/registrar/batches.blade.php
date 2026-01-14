@extends('layouts.accapp')

@section('title', 'Manage Batches')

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
                <h1 class="h2 fw-bold text-primary page-title">Manage Batches</h1>
                <p class="text-muted mb-0" style="font-size: 0.875rem;">Manage student batches and their assigned subjects</p>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-12 text-end">
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addBatchModal">
                    <i class="bi bi-plus-lg"></i> Add Batch
                </button>
                <a href="{{ route('admin.batches.archived') }}" class="btn btn-outline-secondary btn-sm ms-2">View Archived</a>
            </div>
        </div>
    </div>

    <style>
        .batch-card {
            border-left: 4px solid #0d6efd;
            transition: all 0.3s ease;
        }
        .batch-card:hover {
            box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.1) !important;
            transform: translateY(-1px);
        }
        .batch-card .card-header { padding: 0.75rem !important; }
        .batch-card .card-body { padding: 1rem !important; }
        .batch-card h5 { font-size: 1.1rem; margin-bottom: 0; }
        @media (max-width: 768px) {
            .action-btn-group { flex-direction: row; gap: 0.2rem !important; }
            .action-btn-group .btn { padding: 0.25rem 0.5rem; font-size: 0.75rem; }
        }
    </style>

    <!-- Add Batch Modal -->
    <div class="modal fade" id="addBatchModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.batches.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Batch</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Batch Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g. Batch 08">
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Batch</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Batches Grid -->
    <div class="row g-3">
        @forelse($batches as $batch)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm batch-card">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ $batch->name }}</h5>
                        <div class="action-btn-group" style="display: flex; gap: 0.2rem;">
                            <button class="btn btn-sm btn-primary"
                                    data-id="{{ $batch->id }}"
                                    data-name="{{ $batch->name }}"
                                    data-status="{{ $batch->status ?? 'active' }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editBatchModal"
                                    title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.batches.archive', $batch->id) }}" method="POST" class="d-inline archive-batch-form">
                                @csrf
                                <button type="button" class="btn btn-sm btn-warning archive-btn" title="Archive">
                                    <i class="bi bi-archive"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-2">ID: <strong>{{ $batch->id }}</strong></p>
                        <p class="mb-0">
                            <span class="badge {{ $batch->status === 'completed' ? 'bg-success' : 'bg-info' }}">
                                {{ ucfirst($batch->status ?? 'active') }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    No batches yet. <a href="#" data-bs-toggle="modal" data-bs-target="#addBatchModal">Create one now</a>.
                </div>
            </div>
        @endforelse
    </div>

    @if($batches->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $batches->links('pagination::bootstrap-5') }}
        </div>
    @endif

    <!-- Edit Batch Modal -->
    <div class="modal fade" id="editBatchModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="editBatchForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Batch</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Batch Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="editBatchName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="editBatchStatus" class="form-select">
                                <option value="active">Active</option>
                                <option value="completed">Completed</option>
                            </select>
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
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Archive</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <strong>Warning:</strong> This will archive the batch and <strong>all students</strong> in it.<br>
                    Are you sure?
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" id="confirmArchiveBtn">Yes, Archive</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editModal = document.getElementById('editBatchModal');
    const editForm = document.getElementById('editBatchForm');

    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.dataset.id;
        const name = button.dataset.name;
        const status = button.dataset.status || 'active';

        editForm.action = `/admin/batches/${id}`;
        document.getElementById('editBatchName').value = name;
        document.getElementById('editBatchStatus').value = status;
    });

    // Archive confirmation
    const archiveModal = new bootstrap.Modal('#confirmArchiveModal');
    let formToSubmit = null;

    document.querySelectorAll('.archive-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            formToSubmit = this.closest('form');
            archiveModal.show();
        });
    });

    document.getElementById('confirmArchiveBtn').addEventListener('click', function () {
        if (formToSubmit) formToSubmit.submit();
    });
});
</script>
@endpush

@endsection