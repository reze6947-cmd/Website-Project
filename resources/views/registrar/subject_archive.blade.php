@extends('layouts.accapp')

@section('title', 'Archived Subjects')

@section('content')
<div class="container-fluid">
    <div class="mb-2">
        <div class="row mb-1">
            <div class="col-12">
                <a href="{{ route('admin.programs') }}" class="back-link d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Subjects
                </a>
            </div>
        </div>
    </div>

    <div class="page-header-row mb-3">
        <div class="row mb-1">
            <div class="col-12">
                <h1 class="h5 fw-bold text-primary page-title">Archived Subjects</h1>
                <p class="text-muted mb-0">Manage permanently deleted subjects from here</p>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <input type="text" class="form-control mb-3" placeholder="Search Subjects..." id="searchSubjects">
                <table class="table table-striped table-hover" id="subjectsTable">
                    <thead class="table-primary">
                        <tr>
                            <th>Name</th>
                            <th>Archived At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subjects as $subject)
                        <tr>
                            <td>{{ $subject->name }}</td>
                            <td>
                                @if($subject->archived_at)
                                    <small>{{ $subject->archived_at->format('M d, Y') }}</small><br>
                                    <small class="text-muted">{{ $subject->archived_at->format('H:i') }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                    <form action="{{ route('admin.programs.subjects.restore', $subject->id) }}" method="POST" class="d-inline restore-subject-form">
                                        @csrf
                                        <button type="button" class="btn btn-sm btn-outline-success restore-subject-btn" data-id="{{ $subject->id }}"><i class="bi bi-arrow-counterclockwise me-1"></i> Restore</button>
                                    </form>
                                    <form action="{{ route('admin.programs.subjects.destroy', $subject->id) }}" method="POST" class="d-inline delete-subject-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger delete-subject-btn" data-id="{{ $subject->id }}">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-end mt-3">
                    {{ $subjects->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>

    <style>
    .arch-highlight { background-color: #fff9e6; box-shadow: 0 0 0 6px rgba(255,193,7,0.16); transition: background-color 1.5s, box-shadow 1.5s; }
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

    <style>
    .arch-highlight { background-color: #fff9e6; box-shadow: 0 0 0 6px rgba(255,193,7,0.16); transition: background-color 1.5s, box-shadow 1.5s; }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('confirmModal');
        const modal = new bootstrap.Modal(modalElement);
        const modalTitle = document.getElementById('confirmModalTitle');
        const modalBody = document.getElementById('confirmModalBody');
        const confirmBtn = document.getElementById('confirmModalBtn');

        let formToSubmit = null;

        // Search functionality
        const searchInput = document.getElementById('searchSubjects');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const filter = this.value.toLowerCase();
                const rows = document.querySelectorAll('#subjectsTable tbody tr');
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(filter) ? '' : 'none';
                });
            });
        }

        // Event delegation for buttons (works after pagination)
        document.addEventListener('click', function (e) {
            if (e.target.closest('.restore-subject-btn')) {
                e.preventDefault();
                formToSubmit = e.target.closest('.restore-subject-form');
                modalTitle.textContent = 'Restore Subject';
                modalBody.textContent = 'Are you sure you want to restore this subject?';
                confirmBtn.textContent = 'Restore';
                confirmBtn.className = 'btn btn-success';
                modal.show();
            }

            if (e.target.closest('.delete-subject-btn')) {
                e.preventDefault();
                formToSubmit = e.target.closest('.delete-subject-form');
                modalTitle.textContent = 'Delete Subject Permanently';
                modalBody.textContent = 'Are you sure you want to permanently delete this subject? This action cannot be undone.';
                confirmBtn.textContent = 'Delete';
                confirmBtn.className = 'btn btn-danger';
                modal.show();
            }
        });

        // Confirm action
        confirmBtn.addEventListener('click', function () {
            if (formToSubmit) {
                modal.hide();
                formToSubmit.submit();
            }
        });

        // Disable buttons on form submit to prevent doubles
        document.querySelectorAll('#subjectsTable form').forEach(form => {
            form.addEventListener('submit', () => {
                form.querySelectorAll('button').forEach(b => b.disabled = true);
            });
        });
    });
    </script>
</div>
@endsection