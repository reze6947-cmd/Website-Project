@extends('layouts.accapp')

@section('title', 'Archived Batches')

@section('content')
<div class="container-fluid">
    <div class="mb-2">
        <div class="row mb-1">
            <div class="col-12">
                <a href="{{ route('admin.batches') }}" class="back-link d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Batches
                </a>
            </div>
        </div>
    </div>

    <div class="page-header-row mb-3">
        <div class="row mb-1">
            <div class="col-12">
                <h1 class="h5 fw-bold text-primary page-title">Archived Batches</h1>
                <p class="text-muted mb-0">Manage archived batch records</p>
            </div>
        </div>
    </div>

    <!-- Batches Archive -->
    <div class="mb-5" id="batches">
        <h4 class="mb-3">Batches</h4>
        <input type="text" class="form-control mb-3" placeholder="Search Batches..." id="searchBatches">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="batchesTable">
                <thead class="table-primary">
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Archived At</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($batches as $batch)
                    <tr>
                        <td>{{ $batch->name }}</td>
                        <td>
                            @if($batch->status)
                                <span class="badge bg-secondary">{{ ucfirst($batch->status) }}</span>
                            @else
                                <span class="badge bg-secondary">Active</span>
                            @endif
                        </td>
                        <td>
                            @if($batch->archived_at)
                                <small>{{ $batch->archived_at->format('M d, Y') }}</small><br>
                                <small class="text-muted">{{ $batch->archived_at->format('H:i') }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <!-- Restore -->
                                <form action="{{ route('admin.batches.restore', $batch->id) }}" method="POST" class="d-inline restore-batch-form">
                                    @csrf
                                    <button type="button" class="btn btn-sm btn-outline-success restore-batch-btn">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                    </button>
                                </form>

                                <!-- Permanent Delete -->
                                <form action="{{ route('admin.batches.destroy', $batch->id) }}" method="POST" class="d-inline delete-batch-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger delete-batch-btn">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            No archived batches found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-end mt-3">
                {{ $batches->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<!-- Confirm Modal (same as teachers) -->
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Search functionality
    const searchInput = document.getElementById('searchBatches');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const filter = this.value.toLowerCase();
            document.querySelectorAll('#batchesTable tbody tr').forEach(row => {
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
        if (e.target.closest('.restore-batch-btn')) {
            e.preventDefault();
            formToSubmit = e.target.closest('.restore-batch-form');
            modalTitle.textContent = 'Restore Batch';
            modalBody.textContent = 'Are you sure you want to restore this batch?';
            confirmBtn.textContent = 'Restore';
            confirmBtn.className = 'btn btn-success';
            modal.show();
        }

        if (e.target.closest('.delete-batch-btn')) {
            e.preventDefault();
            formToSubmit = e.target.closest('.delete-batch-form');
            modalTitle.textContent = 'Delete Batch Permanently';
            modalBody.textContent = 'Are you sure you want to permanently delete this batch? This action cannot be undone.';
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
@endpush

@endsection