@extends('layouts.accapp')

@section('title', 'Programs & Subjects')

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
                <h1 class="h2 fw-bold text-primary page-title">Programs & Subjects</h1>
                <p class="text-muted mb-0" style="font-size: 0.875rem;">Manage programs and their assigned subjects</p>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-12 text-end">
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProgramModal">
                    <i class="bi bi-plus-lg"></i> Add Program
                </button>
                <a href="{{ route('admin.programs.archived') }}" class="btn btn-outline-secondary btn-sm ms-2">View Archived</a>
            </div>
        </div>
    </div>

    <!-- Success & Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <style>
        .program-card {
            border-left: 4px solid #0d6efd;
            transition: all 0.3s ease;
        }
        .program-card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            transform: translateY(-2px);
        }
        .category-header {
            font-size: 0.95rem;
            font-weight: 600;
            color: #495057;
            margin: 1rem 0 0.5rem 0;
            padding-bottom: 0.35rem;
            border-bottom: 2px solid #dee2e6;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .category-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-weight: bold;
        }
        .subject-badge {
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 0.35rem;
            transition: background 0.2s;
        }
        .subject-badge:hover {
            background: #e9ecef;
        }
        .subject-actions {
            display: flex;
            gap: 0.3rem;
            opacity: 0;
            transition: opacity 0.2s;
        }
        .subject-badge:hover .subject-actions {
            opacity: 1;
        }
        .subjects-container {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 0.5rem;
        }
        @media (max-width: 768px) {
            .subject-actions {
                opacity: 1;
            }
        }
    </style>

    <div class="row g-3">
        @forelse($programs as $program)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm program-card h-100">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ $program->name }}</h5>
                        <div class="action-btn-group" style="display: flex; gap: 0.2rem;">
                            <button class="btn btn-sm btn-primary"
                                    data-id="{{ $program->id }}"
                                    data-name="{{ $program->name }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editProgramModal"
                                    title="Edit Program">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.programs.archive', $program->id) }}" method="POST" class="d-inline archive-program-form" style="margin: 0;">
                                @csrf
                                <button type="button" class="btn btn-sm btn-warning archive-btn" title="Archive Program">
                                    <i class="bi bi-archive"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        @if($program->subjects && $program->subjects->count() > 0)
                            <p class="text-muted small mb-3">Subjects ({{ $program->subjects->count() }}):</p>
                            <div class="subjects-container">
                                @php
                                    $grouped = $program->subjects->sortBy('category')->groupBy('category');
                                    $order = ['basic', 'common', 'core', 'other'];
                                @endphp

                                @foreach($order as $cat)
                                    @if($grouped->has($cat) && $grouped[$cat]->count() > 0)
                                        <div class="category-header">
                                            <span class="category-badge
                                                {{ $cat == 'basic' ? 'bg-info text-white' : '' }}
                                                {{ $cat == 'common' ? 'bg-secondary text-white' : '' }}
                                                {{ $cat == 'core' ? 'bg-primary text-white' : '' }}
                                                {{ $cat == 'other' ? 'bg-dark text-white' : '' }}">
                                                {{ ucfirst($cat) }}
                                            </span>
                                            <span>{{ $grouped[$cat]->count() }} subject{{ $grouped[$cat]->count() > 1 ? 's' : '' }}</span>
                                        </div>

                                        @foreach($grouped[$cat] as $subject)
                                            <div class="subject-badge">
                                                <span title="{{ $subject->name }}">
                                                    <strong>{{ $subject->unit_code ?? substr($subject->name, 0, 15) }}</strong> - {{ Str::limit($subject->name, 30) }}
                                                </span>
                                                <div class="subject-actions">
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-primary edit-subject-btn"
                                                            data-id="{{ $subject->id }}"
                                                            data-name="{{ $subject->name }}"
                                                            data-unit-code="{{ $subject->unit_code ?? '' }}"
                                                            data-category="{{ $subject->category }}"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editSubjectModal"
                                                            title="Edit Subject">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <form action="{{ route('admin.programs.subjects.destroy', $subject->id) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove from program" onclick="return confirm('Remove this subject from the program?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                @endforeach
                            </div>

                            <button class="btn btn-sm btn-outline-secondary mt-4 w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#addSubjectModal"
                                    data-program-id="{{ $program->id }}"
                                    data-program-name="{{ $program->name }}">
                                <i class="bi bi-plus-circle"></i> Add Subject
                            </button>
                        @else
                            <p class="text-muted text-center py-5">No subjects assigned yet</p>
                            <button class="btn btn-sm btn-outline-primary w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#addSubjectModal"
                                    data-program-id="{{ $program->id }}"
                                    data-program-name="{{ $program->name }}">
                                <i class="bi bi-plus-circle"></i> Add Subject
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    No programs created yet. <a href="#" data-bs-toggle="modal" data-bs-target="#addProgramModal">Create one now</a>.
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Add Program Modal -->
<div class="modal fade" id="addProgramModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.programs.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Program</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Program Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter program name" value="{{ old('name') }}" required>
                        @error('name') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Program</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Program Modal -->
<div class="modal fade" id="editProgramModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editProgramForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Program</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Program Name</label>
                        <input type="text" name="name" id="editProgramName" class="form-control" required>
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

<!-- Add Subject Modal -->
<div class="modal fade" id="addSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="addSubjectForm" method="POST" action="{{ route('admin.programs.subjects.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Subject to <span id="programNameDisplay"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="programIdHidden" name="program_id">
                    <div class="mb-3">
                        <label class="form-label">Subject Name</label>
                        <input type="text" name="name" id="subjectName" class="form-control" placeholder="Enter subject name" value="{{ old('name') }}" required>
                        @error('name') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unit Code</label>
                        <input type="text" name="unit_code" id="subjectUnitCode" class="form-control" placeholder="e.g., NC II-01" value="{{ old('unit_code') }}">
                        @error('unit_code') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="basic" {{ old('category') == 'basic' ? 'selected' : '' }}>Basic</option>
                            <option value="common" {{ old('category') == 'common' ? 'selected' : '' }}>Common</option>
                            <option value="core" {{ old('category') == 'core' ? 'selected' : '' }}>Core</option>
                            <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('category') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Subject</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Reusable Edit Subject Modal -->
<div class="modal fade" id="editSubjectModal" tabindex="-1" aria-labelledby="editSubjectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editSubjectForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editSubjectModalLabel">Edit Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Subject Name</label>
                        <input type="text" name="name" id="editSubjectName" class="form-control" required>
                        @error('name') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unit Code</label>
                        <input type="text" name="unit_code" id="editSubjectUnitCode" class="form-control">
                        @error('unit_code') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" id="editSubjectCategory" class="form-select" required>
                            <option value="basic">Basic</option>
                            <option value="common">Common</option>
                            <option value="core">Core</option>
                            <option value="other">Other</option>
                        </select>
                        @error('category') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Confirm Archive Modal -->
<div class="modal fade" id="confirmArchiveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmArchiveTitle">Confirm Archive</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="confirmArchiveBody">
                Are you sure?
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
document.addEventListener('DOMContentLoaded', function() {
    // Edit Program Modal
    const editProgramModal = document.getElementById('editProgramModal');
    if (editProgramModal) {
        editProgramModal.addEventListener('show.bs.modal', function(e) {
            const btn = e.relatedTarget;
            const id = btn.dataset.id;
            const name = btn.dataset.name;
            
            document.getElementById('editProgramName').value = name;
            document.getElementById('editProgramForm').action = `/admin/programs/${id}`;
        });
    }

    // Add Subject Modal
    const addSubjectModal = document.getElementById('addSubjectModal');
    if (addSubjectModal) {
        addSubjectModal.addEventListener('show.bs.modal', function(e) {
            const btn = e.relatedTarget;
            const programId = btn.dataset.programId;
            const programName = btn.dataset.programName;
            
            document.getElementById('programIdHidden').value = programId;
            document.getElementById('programNameDisplay').textContent = programName;
            document.getElementById('subjectName').value = '';
            document.getElementById('subjectUnitCode').value = '';
        });
    }

    // Edit Subject Modal (reusable)
    const editSubjectModalEl = document.getElementById('editSubjectModal');
    if (editSubjectModalEl) {
        editSubjectModalEl.addEventListener('show.bs.modal', function(e) {
            const button = e.relatedTarget;
            const id = button.dataset.id;
            const name = button.dataset.name;
            const unitCode = button.dataset.unitCode;
            const category = button.dataset.category;

            document.getElementById('editSubjectName').value = name;
            document.getElementById('editSubjectUnitCode').value = unitCode;
            document.getElementById('editSubjectCategory').value = category;
            document.getElementById('editSubjectForm').action = `/admin/programs/subjects/${id}`;
        });
    }
});

// Archive confirmation
document.addEventListener('click', function (e) {
    if (e.target.closest('.archive-btn')) {
        e.preventDefault();
        const form = e.target.closest('form');
        const modal = new bootstrap.Modal(document.getElementById('confirmArchiveModal'));
        const title = document.getElementById('confirmArchiveTitle');
        const body = document.getElementById('confirmArchiveBody');
        const confirmBtn = document.getElementById('confirmArchiveBtn');

        title.textContent = 'Archive Program';
        body.textContent = 'Are you sure you want to archive this program and all its subjects?';
        confirmBtn.textContent = 'Archive Program';
        confirmBtn.onclick = () => {
            modal.hide();
            form.submit();
        };
        modal.show();
    }
});
</script>
@endpush

@endsection